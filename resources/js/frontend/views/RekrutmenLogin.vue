<template>
  <div class="container">
    <template v-if="$app.recruitment">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <section class="pt-3 pb-2">
        <div class="fulscreen login">
          <b-row class="justify-content-center">
            <div class="col-lg-5 background-light bb-radius-left">
              <div class="p-30 p-t-20 p-xs-20">
                <h3 class="jakpreneur-color">Login Rekrutmen</h3>
                <b-form @submit.prevent="login" class="form-grey-fields">
                  <b-form-group id="field1" label="NIK" label-for="username">
                    <b-form-input
                      type="text"
                      id="username"
                      name="username"
                      v-model.trim="model.username"
                      required
                    ></b-form-input>
                  </b-form-group>
                  <b-form-group id="field2" label="Password" label-for="password">
                    <vue-password
                      name="password"
                      type="password"
                      id="password"
                      v-model.trim="model.password"
                      required
                      disable-strength
                    ></vue-password>
                  </b-form-group>
                  <b-form-group id="field3" class="form-inline text-left m-b-10">
                    <div @click="showResetPassword = !showResetPassword" class="right float-none">
                      <span class="text-danger" style="cursor:pointer;">Lupa Password?</span>
                    </div>
                    <b-form-checkbox
                      id="chk1"
                      v-model="model.remember"
                      value="true"
                      class="remember-me pt-4"
                      unchecked-value="false"
                    >Ingat Saya</b-form-checkbox>
                  </b-form-group>
                  <b-form-group>
                    <vue-recaptcha
                      v-if="showRecaptcha"
                      ref="recaptcha"
                      @verify="onVerify"
                      @expired="onExpired"
                      :sitekey="sitekey"
                    ></vue-recaptcha>
                  </b-form-group>
                  <b-form-group class="text-left">
                    <b-button
                      type="submit"
                      v-if="!showRecaptcha || (showRecaptcha && captchaOk)"
                      variant="success"
                      class="btn-rounded btn-sm btn-login"
                    >MASUK</b-button>
                  </b-form-group>
                </b-form>
              </div>
            </div>
            <div class="col-lg-2 background-light bb-radius-left mt-4 hide-on-small">
              <b-img src="/assets/jakpreneur/male-mask.png" width="140"></b-img>
            </div>
          </b-row>
        </div>
      </section>
    </template>
    <template v-else>
      <section id="page-content" class="page-title-center">
        <b-container>
          <div class="text-center pb-4">
            <error-message
              code="Mohon maaf"
              message="Saat ini, Rekrutment Pendamping Jakpreneur belum di buka"
              :font-size="20"
              image="/assets/jakpreneur/male-mask.png"
              :image-size="95"
            ></error-message>
          </div>
        </b-container>
      </section>
    </template>
    <Pengumuman announcement-code="rekrutmen" type-modal="1"></Pengumuman>
    <b-modal
      id="modal-reset"
      size="lg"
      centered
      hide-footer
      no-close-on-backdrop
      title="Reset Password"
      v-model="showResetPassword"
    >
      <div>
        <reset-password-form :nik="model.username"></reset-password-form>
      </div>
    </b-modal>
  </div>
</template>

<script>
import VueRecaptcha from 'vue-recaptcha'
import VuePassword from 'vue-password'
import Pengumuman from './modals/Pengumuman'

export default {
  name: 'RekrutmenLogin',
  components: {
    Pengumuman,
    'vue-recaptcha': VueRecaptcha,
    'vue-password': VuePassword
  },
  props: {
    authRoute: {
      type: String,
      default: 'auth.login_post'
    },
    sid: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      loading: false,
      showResetPassword: false,
      announcement: this.$app.announcement,
      model: {
        username: '',
        password: '',
        remember: false,
        recruitment: true,
        'g-recaptcha-response': ''
      },
      showRecaptcha: false,
      captchaOk: false,
      sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR'
    }
  },
  mounted() {
    let winsize = window.innerWidth
    if (winsize < 430) {
      this.stacked = true
    }
  },
  methods: {
    login(e) {
      e.preventDefault()

      // check apakah showRecaptcha
      // jika ya maka verifikasi captcha harus oke baru bisa login
      if (this.showRecaptcha && !this.captchaOk) {
        return
      }
      try {
        let vm = this
        vm.loading = true
        vm.$emit('onLogin', true)
        vm.$http
          .post(vm.$app.route(vm.authRoute), vm.model)
          .then(async res => {
            let home = '/' + vm.$app.admin_path
            //jika proses rekrutmen buka
            if(this.$app.recruitment){
              if(res.data.status == 'error') {
                vm.$app.error(res.data.message)
                vm.loading = false
                return false
              }

              let rekrutmenHome = 'rekrutmen-seleksi/list-saya'
              vm.setRedirectTo(rekrutmenHome)
              vm.setLoginView('rekrutmen')
              vm.loading = false
            }

            vm.$app.noty.success(
              'Login sukses! Anda akan diarahkan ke halaman backend.'
            )
            vm.loading = false
            //set custom redirect seperti pada kasus mendaftar seleksi via login
            if (typeof vm.$route.query.redirect !== 'undefined' && vm.$route.query.redirect !== null) {
              vm.setRedirectTo(vm.$route.query.redirect)
            }

            //harus redirect refresh ke backend karena beda vue app untuk backend
            location.href = home
          })
          .catch(error => {
            if (error && error.status === 422) {
              //validation failed
              // vm.showRecaptcha =
              //   vm.showRecaptcha ||
              //   error.response.data.errors.hasOwnProperty(
              //     'g-recaptcha-response'
              //   )
              vm.$app.errorAlert(
                'Username atau Password tidak sesuai! Silahkan ulangi lagi.'
              )
            } else if (error && error.status === 419) {
              // vm.$app.error('Session Expire! Try refresh this page.')
              location.href = '/rekrutmen/login'
            } else {
              vm.$app.errorAlert(
                'Password tidak sesuai! Silahkan ulangi lagi.'
              )
            }
            vm.loading = false
          })
          .finally(() => {
            vm.$emit('onLogin', false)
            this.resetRecaptcha()
          })
      } catch (error) {
        this.$app.error(error)
      }
    },
    setRedirectTo: function(to) {
      let d = new Date()
      d.setTime(d.getTime() + 1 * 60 * 60 * 1000)
      let expires = 'expires=' + d.toUTCString()
      document.cookie =
        'RedirectTo=' + encodeURIComponent(to) + ';' + expires + ';path=/'
    },
    setLoginView: function(vw) {
      let d = new Date()
      d.setTime(d.getTime() + 24 * 60 * 60 * 1000)
      let expires = 'expires=' + d.toUTCString()
      document.cookie =
        'LoginView=' + vw + ';' + expires + ';path=/'
    },
    onVerify: function(response) {
      this.captchaOk = true
      this.model['g-recaptcha-response'] = response
    },
    onExpired: function() {
      this.model['g-recaptcha-response'] = ''
    },
    resetRecaptcha() {
      if (this.showRecaptcha && this.captchaOk) {
        this.$refs.recaptcha.reset() // Direct call reset method
        this.model['g-recaptcha-response'] = ''
        this.captchaOk = false
      }
    }
  }
}
</script>

<style>
.w1 {
  min-width: 132px !important;
}
.w2 {
  min-width: 244px !important;
}
.w3 {
  min-width: 296px !important;
}
@media (max-width: 768px){
  .hide-on-small {
    display: none;
  }
}
</style>
