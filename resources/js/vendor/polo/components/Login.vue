<template>
  <div id="formLogin" class="row no-padding bb-radius">
    <div class="col-sm-6 background-light bb-radius-left">
      <div class="wrapper p-40 p-t-60 p-xs-20">
        <h3>Login</h3>
        <b-form @submit.prevent="login" class="form-grey-fields" :novalidate="true">
          <b-form-group id="field1" label="NIK / NRK / IDPHL / username" label-for="username" class="text-left">
            <b-form-input
              type="text"
              id="username"
              name="username"
              v-validate="'required'"
              data-vv-name="username"
              data-vv-delay="600"
              v-model.trim="model.username"
              :class="{'is-invalid': errors.has('username')}"
              required></b-form-input>
            <div
              v-show="errors.has('username')"
              class="invalid-feedback"
              v-cloak>{{ errors.first('username') }}</div>
          </b-form-group>
          <b-form-group id="field2" label="Password" label-for="password">
            <vue-password
              name="password"
              type="password"
              id="password"
              v-validate="'required'"
              v-model.trim="model.password"
              required
              disableStrength></vue-password>
          </b-form-group>
          <template v-if="captchaShow">
            <b-form-group class="text-left">
            <div class="captcha">
              <span></span>
            </div>
          </b-form-group>
          <b-form-group>
            <b-form-input
              type="text"
              id="captcha"
              name="captcha"
              v-validate="'required'"
              data-vv-name="captcha"
              data-vv-delay="600"
              v-model.trim="model.captcha"
              :class="{'is-invalid': errors.has('captcha')}"
              required></b-form-input>
            <div
              v-show="errors.has('captcha')"
              class="invalid-feedback"
              v-cloak>{{ errors.first('captcha') }}</div>
            
          </b-form-group>
          </template>
          
          <b-form-group id="field3" class="form-inline text-left m-b-10">
            <router-link to="/reset-password" class="right">
              <p>
                <small class="text-bold">Lupa Password?</small>
              </p>
            </router-link>
            <b-form-checkbox
              id="chk1"
              v-model="model.remember"
              value="true"
              class="remember-me"
              unchecked-value="false">Ingat Saya</b-form-checkbox>
          </b-form-group>
          <b-form-group>
            <vue-recaptcha
              v-if="showRecaptcha"
              ref="recaptcha"
              @verify="onVerify"
              @expired="onExpired"
              :sitekey="sitekey"></vue-recaptcha>
          </b-form-group>
          <b-form-group class="text-left">
            <b-button
              type="submit"
              v-if="!showRecaptcha || (showRecaptcha && captchaOk)"
              variant="success"
              class="btn-rounded btn-sm btn-login">
                MASUK
              </b-button>
              <!-- <router-link to="/reaktivasi" variant="success" class="btn btn-rounded btn-sm btn-orange btn-daftar">LUPA PASSWORD</router-link> -->
          </b-form-group>
        </b-form>
      </div>
    </div>
    <div
      v-if="$app.can_register"
      class="col-sm-6 hidden-xs no-padding p-40 p-t-60 p-xs-20 bb-radius-right already">
      <b-tabs id="tabs-has-no-accnt" content-class="mt-3" active-nav-item-class="agus">
        <b-tab title="Daftar" class="classification m-0 tabs-bordered">
          <h3>Belum Mempunyai Akun?</h3>
          <p class="lead m-b-40 m-t-40">Silahkan mendaftar dan jadilah peserta program Jakpreneur</p>
          <router-link to="/daftar" class="btn btn-rounded btn-sm btn-orange btn-daftar">DAFTAR</router-link>
        </b-tab>
        <b-tab title="Reaktivasi" class="classification m-0 text-black">
          <div>
            <h3 class="text-orange my-1">
              <!-- <b>Nyok, Diliet tutorial Jakpreneur</b> -->
            </h3>
            <b-container class="bv-example-row">
              <b-row>
                <b-col sm="12" md="12" lg="12">
                  <h4 class="card-title mb-1"><a href="">Ini Die Video Tutorial Reaktivasi Jakpreneur</a></h4>
                  <div class="card-body px-0">
                    <iframe style="width:100%;height:300px" src="https://www.youtube.com/embed/2ISekKS3uUY"></iframe>
                  </div>
                </b-col>
              </b-row>
            </b-container>
          </div>
        </b-tab>
      </b-tabs>
    </div>
    <div
      v-else
      class="text-left text-white col-sm-6 hidden-xs no-padding cover"
      style="height: 470px;"
    >
      <img src="/images/login-bg.png" />
    </div>

    <b-modal
      id="modal-pendaftaran-peserta"
      class="pendaftaran-peserta"
      v-model="showFormReaktivasi"
      size="md"
      centered
      no-close-on-backdrop
      no-close-on-esc
      hide-header
      hide-footer
      title="Pendaftaran Peserta Jakpreneur">

      <div class="">
        <b-button
          pill
          size="sm"
          class="float-right"
          style=" margin-top: 5% !important; margin-right: 5% !important; z-index:100;"
          variant="danger"
          v-b-tooltip.hover.left
          @click="handleLogout"
          title="Logout"><i class="fe fe-log-out"></i></b-button>
      </div>

      <div class="col-sm-12 background-light bb-radius-left" v-if="showForm">
        <div class="wrapper p-20 p-xs-20">
          <h3>LUPA PASSWORD</h3>
          <b-form @submit.prevent="onSubmitReaktivasi" class="form-grey-fields" :novalidate="true">
            <b-form-group id="field1" label="Masukkan NIK" label-for="username">
              <b-form-input
                type="text"
                name="username"
                readonly
                v-validate="'required'"
                data-vv-name="username"
                data-vv-delay="1000"
                v-mask="'################'"
                v-model.trim="model.username"
                :class="{'is-invalid': errors.has('username')}"
                required></b-form-input>
              <div
                v-show="errors.has('username')"
                class="invalid-feedback"
                v-cloak>{{ errors.first('username') }}</div>
            </b-form-group>

            <b-form-group id="field4" label="Masukkan Nomor Handphone atau Whatsapp yang Aktif"  label-for="ponsel">
                <b-form-input id="ponsel" type="text" min="0" maxlength="13" v-model="model.ponsel" v-validate="'required|numeric'" name="ponsel" data-vv-name="ponsel" data-vv-as="Ponsel"
                data-vv-delay="850" :class="{'is-invalid': errors.has('ponsel')}" required></b-form-input>
                <div v-show="errors.has('ponsel')" class="invalid-feedback" v-cloak>
                    {{ errors.first('ponsel') }}
                </div>
            </b-form-group>

            <b-form-group>
              <vue-recaptcha
                v-if="showRecaptcha"
                ref="recaptcha"
                @verify="onVerify"
                @expired="onExpired"
                :sitekey="sitekey"></vue-recaptcha>
            </b-form-group>
            <b-form-group class="text-left">
              <b-button
                type="submit"
                v-if="!showRecaptcha || (showRecaptcha && captchaOk)"
                variant="success"
                class="btn-rounded btn-sm btn-login">SUBMIT</b-button>
            </b-form-group>
          </b-form>
        </div>
      </div>

      <div class="col-sm-12 background-light bb-radius-left" v-if="showConfirm">
        <div class="wrapper p-40 p-t-60 p-xs-20 text-center">
          <h2>Verifikasi Akun</h2><br>
          <h4>Untuk aktifasi akun, kode OTP akan dikirim melalui Whatsapp ke {{ model.ponsel }}</h4>
          <p>
            <b-button pill variant="outline-jakpreneur" @click="onSendOTP">Lanjut</b-button>
          </p>
        </div>
      </div>

    </b-modal>


    <b-modal
      title="Verifikasi OTP"
      size="lg"
      id="popup-otp"
      centered
      no-close-on-backdrop
      no-close-on-esc
      hide-header
      hide-footer
      v-model="popUpOTP">
      <div class="info-rekrutmen text-center m-3">
        <div class="d-flex justify-content-center align-items-center">
          <div class="p-2">
            <h4 class="mb-1">Verifikasi OTP</h4>
            <!-- <b-img src="/assets/jakpreneur/illustration/ui.svg" width="300"></b-img> -->
            <h4 class="jakpreneur-color mb-1">Masukkan Kode OTP yang telah dikirim ke {{model.ponsel}}</h4>
            <!-- <h5>Untuk melakukan login rekrutmen silahkan login melalui menu rekrutmen</h5> -->
            <br>
            <div style="display: flex; flex-direction: row;">
              <v-otp-input
                ref="otpInput"
                input-classes="otp-input"
                separator="-"
                :num-inputs="6"
                :should-auto-focus="true"
                :is-input-num="true"
                @on-change="handleOnChange"
                @on-complete="handleOnComplete"/>

              <button @click="handleClearInput()">Clear Input</button>
              <button @click="resendOTP()">Resend OTP</button>
            </div>
          </div>
        </div>
        <div class="">
          <b-button style="margin-top: 50px;" pill variant="outline-jakpreneur" @click="CancelOTP">Batal</b-button>
          <!-- <b-button pill variant="jakpreneur" :to="{name:'rekrutmen_login'}">Verifikasi</b-button> -->
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import VueRecaptcha from 'vue-recaptcha'
import VuePassword from 'vue-password'
import { Validator } from 'vee-validate'

export default {
  props: {
    authRoute: {
      type: String,
      default: 'auth.login_post'
    },
    authCaptcha:{
      type: String,
      default: 'auth.reload-captcha'
    },
    authRouteValidate:{
      type: String,
      default: 'auth.validate-captcha'
    }
  },
  name: 'LoginForm',
  data() {
    return {
      loop: 0,
      model: {
        username: null,
        password: null,
        ponsel: null,
        remember: false,
        captcha:null,
        'g-recaptcha-response': ''
      },
      captchaShow:false,
      showRecaptcha: false,

      popUpOTP: false,
      showFormReaktivasi: false,
      showForm: true,
      showConfirm: false,
      showOTP: false,
      loading: false,
      captchaOk: false,
      sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR'
    }
  },
  components: {
    'vue-recaptcha': VueRecaptcha,
    'vue-password': VuePassword
  },
  created() {
    // console.log('REDIR:'+encodeURIComponent(this.$route.query.redirect))
    let vm = this
    // vm.showRekrutmenPopup = vm.$app.recruitment
  },
  methods: {
    async showCaptcha(){
      let vm = this
      vm.$http
        .get(vm.$app.route(vm.authCaptcha))
        .then(res => {
          $(".captcha span").html(res.data.captcha);
        })
    },
    async ceklogin(e){
      let vm = this
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false
        e.preventDefault()

        vm.$http
            .post(vm.$app.route(vm.authRouteValidate), vm.model)
            .then(async res => {
              
            });

    },
    async login(e) {
        let isSuccess = await this.$validator.validate()
        if(!isSuccess) return false
        e.preventDefault()

        // check apakah showRecaptcha
        // jika ya maka verifikasi captcha harus oke baru bisa login

        // Mulai Login
        try {
          let vm = this
          vm.$emit('onLogin', true)
          vm.$http
            .post(vm.$app.route(vm.authRoute), vm.model)
            .then(async res => {
              let home = '/' + vm.$app.admin_path

              vm.setLoginView('normal')
              vm.setRedirectTo('null')  //jangan di kasih redirect

              //////////////////////////////LOGIN SUKSES//////////////////////////////
              vm.$app.noty.success(
                'Login sukses! Anda akan diarahkan ke halaman backend.'
              )

              //set custom redirect seperti pada kasus mendaftar seleksi via login
              if (typeof vm.$route.query.redirect !== 'undefined' && vm.$route.query.redirect !== null) {
                vm.setRedirectTo(vm.$route.query.redirect)
              }

              //harus redirect refresh ke backend karena beda vue app untuk backend
              location.href = home
              //////////////////////////////LOGIN SUKSES//////////////////////////////
            })
            .catch(error => {
              if (error.response && error.response.status === 422) {
                //validation failed
                // vm.showRecaptcha =
                //   vm.showRecaptcha ||
                //   error.response.data.errors.hasOwnProperty(
                //     'g-recaptcha-response'
                //   )
                vm.$app.errorAlert(
                  'Username atau Password tidak sesuai! Silahkan ulangi lagi.'
                )

                // this.model.password = ''
                // return false
              } else if (error.response && error.response.status === 419) {
                // vm.$app.error('Session Expire! Try refresh this page.')
                location.href = '/login'
              } else {
                this.loop = this.loop + 1
                if(this.loop > 3){
                  this.showCaptcha()
                  this.captchaShow = true
                }
                
                // vm.$app.error(error)
                vm.$app.errorAlert(
                  'Username atau Password tidak sesuai! Silahkan ulangi lagi.'
                )

                // this.model.password = ''
                // return false
              }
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
    },

    async handleLogout() {
      let result = await this.$app.swal({
        title: 'Apakah Anda yakin ingin Membatalkan?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#cd201f',
        confirmButtonText: 'Ya, Logout'
      })
      if (result.value) {
        return window.location.replace(this.$app.route('auth.admin.logout'));
      }
    },


    async onSubmitReaktivasi(e) {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false
      e.preventDefault()

      // check apakah showRecaptcha
      // jika ya maka verifikasi captcha harus oke baru bisa login
      if (this.showRecaptcha && !this.captchaOk) {
        return
      }
      try {
        let vm = this
        await vm.$emit('onLogin', true)

        const response = await this.$http.get(
        this.$app.route('api.reaktivasi.check.data', { username: this.model.username, ponsel: this.model.ponsel })
        );

        if(response.data.valid == false){
          await this.$app.swal({
            title: 'Invalid !',
            text: "Data NIK dan Nomor Whatsapp Tidak Sesuai dengan Database",
            type: 'error',
          })

          vm.$emit('onLogin', false)

        } else {
          // await vm.$emit('onLogin', false)
            this.showForm = false
            this.showConfirm = true
            vm.$emit('onLogin', false)
        }

      } catch (error) {
        this.$app.error(error)
      }
    },

    async onSendOTP(e){
      let vm = this
      await vm.$emit('onLogin', true)
      this.GenerateOTP(false)
      this.popUpOTP = true
    },
    //Resend OTP
    resendOTP(){
      this.GenerateOTP(true)
    },

    //Generate OTP
    async GenerateOTP(resend){
        let modelData = { "resend" : resend, ponsel : this.model.ponsel }

        let { data } = await this.$http
          .post(this.$app.route('api.otp.whatsapp'), modelData)
          .catch(error => {
            if (error.response && error.response.status === 422) {
              //validation failed
              vm.$app.error(
                'Ada isian yang harus diperbaiki! ' + error.response.message
              )
            } else if (error.response.status === 419) {
              vm.$app.error(
                'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
              )
            } else {
              vm.$app.error(error)
            }
          })
          .finally(() => {
          })

        // console.log(data);
    },

    async handleOnComplete(value) {

      let vm = this
      const response = await this.$http.get(
        this.$app.route('api.otp.verify.whatsappLogin', { nik: this.model.username, ponsel: this.model.ponsel, token: value })
      );
      // JSON responses are automatically parsed.


      if(response.data.valid == 'success'){

        this.loading = false

        let result = await this.$app.swal({
          title: 'Terima Kasih',
          text: 'Selamat! Akun anda sudah berhasil terverifikasi. Klik tombol dibawah untuk Login',
          type: 'success',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Masuk',
          allowOutsideClick: false
        })

        if (result) {
          // await this.save()
          await this.loginOnVerify()
        }
      } else if(response.data.valid == 'expired'){

        await this.$app.swal({
            title: 'Expired !',
            text: response.data.message,
            type: 'error',
        })

        await this.GenerateOTP(false)

      } else {
        // await vm.$emit('onLogin', false)

        await this.$app.swal({
          title: 'Invalid !',
          text: response.data.message,
          type: 'error',
        })

      }
    },
    handleOnChange(value) {
      // console.log('OTP changed: ', value);
    },

    handleClearInput() {
      this.$refs.otpInput.clearInput();
    },


    async CancelOTP(e){
      this.popUpOTP = false
    },


    //Login
    async loginOnVerify() {
        let isSuccess = await this.$validator.validate()
        if(!isSuccess) return false
        // e.preventDefault()

        // check apakah showRecaptcha
        // jika ya maka verifikasi captcha harus oke baru bisa login
        if (this.showRecaptcha && !this.captchaOk) {
          return
        }
        try {
          let vm = this
          vm.$emit('onLogin', true)
          vm.$http
            .post(vm.$app.route(vm.authRoute), vm.model)
            .then(async res => {
              let home = '/' + vm.$app.admin_path


              vm.setLoginView('normal')
              vm.setRedirectTo('null')
              vm.$app.noty.success(
                'Login sukses! Anda akan diarahkan ke halaman backend.'
              )

              //harus redirect refresh ke backend karena beda vue app untuk backend
              location.href = home
            })
            .finally(() => {
              // vm.$emit('onLogin', false)
              this.resetRecaptcha()
            })
        } catch (error) {
          this.$app.error(error)
        }
      },
  }
}
</script>

<style>
a.btn.btn-orange {
  background-color: #f46a46;
  border: 2px solid white;
  color: #ffffff;
}

#field3 > div:nth-child(1) {
  width: 100%;
}
.cover {
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
}
.cover img {
  flex-shrink: 0;
  min-width: 100%;
  min-height: 100%;
}
.remember-me .custom-control-label{
  justify-content: left !important;
}
.btn-confirm-cust, .btn-cancel-cust {
  border-style: solid !important;
  border-width: 2px !important;
  border-top-color: rgb(70, 127, 207) !important;
  border-bottom-color: rgb(70, 127, 207) !important;
  border-left-color: rgb(70, 127, 207) !important;
  border-right-color: rgb(70, 127, 207) !important;
  font-size: 1.6rem !important;
  margin-bottom: 15px !important;
}
.btn-confirm-cust {
  color: #f46a46 !important;
  border-top-color: #f46a46 !important;
  border-bottom-color: #f46a46 !important;
  border-left-color: #f46a46 !important;
  border-right-color: #f46a46 !important;
}
.btn-confirm-cust:hover {
  background: #f46a46 !important;
  color: #ffffff !important
}
.bb-radius {
  border-radius: 15px !important;
}
.bb-radius-left {
  border-top-left-radius: 15px;
  border-bottom-left-radius: 15px;
}
.bb-radius-right {
  border-top-right-radius: 15px;
  border-bottom-right-radius: 15px;
}
a.right > p {
  margin-top: -10px;
}
@media (max-width: 767px) {
  a.right {
    float: none !important;
  }

  .remember-me{
    float: right;
    margin-top: -45px;
  }
}
.error-feedback {
  width: 100%;
  margin-top: 0.25rem;
  font-size: 80%;
  color: #dc3545;
}
</style>

<style lang="scss">
.btn-login {
  box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
  background-color: rgba(var(--brand-color),1) !important;
  border: 1px solid rgba(var(--brand-color),1) !important;
  color: #ffffff !important;
}

.already {
  .btn-daftar {
    color: rgba(var(--brand-color),1) !important;
    background-color: var(--white) !important;
    border: 1px solid rgba(var(--brand-color),1) !important;
  }
}
#tabs-has-no-accnt  {
  .tab-content {
    border: none;
    background-color: transparent;
    .tab-pane {
      padding: 0;
    }
  }

   .agus{
      color: #495057;
      background-color: transparent !important;
      border-color: #dee2e6 #dee2e6 white;
    }
}
</style>
