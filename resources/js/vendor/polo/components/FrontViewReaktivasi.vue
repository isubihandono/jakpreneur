<template>
  <div id="formLogin" class="row no-padding bb-radius">
    <div class="col-sm-12 background-light bb-radius-left" v-if="showConfirm">
      <div class="wrapper p-40 p-t-60 p-xs-20 text-center">
        <h2>Verifikasi Akun</h2><br>
        <h4>Untuk aktifasi akun, kode OTP akan dikirim melalui Whatsapp ke {{ model.ponsel }}</h4>
        <p>
          <b-button pill variant="outline-jakpreneur" @click="onSendOTP">Lanjut</b-button>
        </p>
      </div>
    </div>

    <div class="col-sm-6 background-light bb-radius-left" v-if="showForm">
      <div class="wrapper p-40 p-t-60 p-xs-20">
        <h3>LUPA PASSWORD ?</h3>
        <h5> Jika Akun Sobat sudah pernah Reaktivasi maka password sobat bisa melihat password pada histori chat whatsapp nomor OTP Jakpreneur.</h5>
        <b-form @submit.prevent="onSubmit" class="form-grey-fields" :novalidate="true">

          <b-form-group id="field1" label="Masukan NIK" label-for="nik">
            <b-form-input
              v-validate="'required|numeric'"
              data-vv-name="nik"
              data-vv-as="Nomor Induk Kependudukan"
              data-vv-delay="900"
              id="nik"
              v-mask="'################'"
              v-model.trim="model.username"
              :class="{'is-invalid': errors.has('nik')}"
              required></b-form-input>
            <div
              v-show="errors.has('nik')"
              class="invalid-feedback"
              v-cloak>{{ errors.first('nik') }}</div>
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
              class="btn-rounded btn-sm btn-login">RESET PASSWORD</b-button>
          </b-form-group>
        </b-form>
      </div>
    </div>

    <div
      v-if="$app.can_register && showForm"
      class="col-sm-6 hidden-xs no-padding p-40 p-t-60 p-xs-20 bb-radius-right already">
      <h3>Belum Mempunyai Akun?</h3>
      <p
        class="lead m-b-40 m-t-40 "
      >Silahkan mendaftar dan jadilah peserta program Jakpreneur</p>
      <router-link to="/daftar" class="btn btn-rounded btn-sm btn-orange btn-daftar">DAFTAR</router-link>
    </div>

    <b-modal
      title="Verifikasi OTP"
      size="lg"
      id="info-rekrutmen"
      hide-header
      hide-footer
      no-enforce-focus
      centered
      v-model="showRekrutmenPopup"
    >
      <div class="info-rekrutmen text-center m-3">
        <div class="d-flex justify-content-center align-items-center">
          <div class="p-2">
            <h4 class="mb-1">Verifikasi OTP</h4>
            <h4 class="jakpreneur-color mb-1">Masukkan Kode OTP yang telah dikirim ke {{model.ponsel}}</h4>
            <br>
            <v-otp-input
              style="margin-left: 50px; margin-top: 20px;"
              ref="otpInput"
              input-classes="otp-input"
              separator="-"
              :num-inputs="6"
              :should-auto-focus="true"
              :is-input-num="true"
              @on-change="handleOnChange"
              @on-complete="handleOnComplete"
            />
          </div>
        </div>
        <div class="">
          <b-button style="margin-top: 50px;" pill variant="outline-jakpreneur" @click="CancelOTP">Batal</b-button>
          <!-- <b-button pill variant="jakpreneur" :to="{name:'rekrutmen_login'}">Verifikasi</b-button> -->
        </div>
      </div>
    </b-modal>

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
        <h4 class="card-title h4" slot="header"></h4>

        <b-button
          pill
          size="sm"
          class="float-right"
          style=" margin-top: -2% !important; margin-right: 3px !important; z-index:100;"
          variant="danger"
          v-b-tooltip.hover.left
          @click="$bvModal.hide('modal-pendaftaran-peserta')"
          title="Logout"><i class="fe fe-x"></i></b-button>
      </div>

      <div class="col-sm-12 background-light bb-radius-left" v-if="showForm">
        <div class="wrapper p-20 p-xs-20">
          <h3>Raktivasi</h3>
          <b-form @submit.prevent="onSubmitReaktivasi" class="form-grey-fields" :novalidate="true">
            <b-form-group id="field1" label="NIK" label-for="username">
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



  </div>
</template>

<script>
import VueRecaptcha from 'vue-recaptcha'
import VuePassword from 'vue-password'
import { Validator } from 'vee-validate'
import {id} from 'vuejs-datepicker/dist/locale'
import moment from 'moment'
import _ from 'lodash'
import PhoneNumber from 'awesome-phonenumber'

export default {
  props: {
    authRoute: {
      type: String,
      default: 'auth.login_post'
    }
  },
  name: 'FrontViewReaktivasi',
  data() {
    return {
      model: {
        username: null,
        ponsel: null,
        'g-recaptcha-response': ''
      },
      showRekrutmenPopup:false,
      loading: false,
      captchaOk: false,
      sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR',
      showRecaptcha: false,

      popUpOTP: false,
      showFormReaktivasi: false,
      showForm: true,
      showConfirm: false,
      showOTP: false,
    }
  },
  components: {
    'vue-recaptcha': VueRecaptcha,
    'vue-password': VuePassword
  },
  created() {
    // console.log('REDIR:'+encodeURIComponent(this.$route.query.redirect))
    // let vm = this
    // vm.showRekrutmenPopup = vm.$app.recruitment
    let vm = this

  },
  methods: {
    async onSubmit(e) {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false
      e.preventDefault()

      // check apakah showRecaptcha
      // jika ya maka verifikasi captcha harus oke baru bisa login
      if (this.showRecaptcha && !this.captchaOk) {
        return
      }


      //////////////////////////////
      //Check Peserta Reaktivasi
      this.$emit('onLogin', true)
      let dataReaktivasi = await this.$http.post(this.$app.route('api.reaktivasi.check'), this.model).catch(error => {
        this.$emit('onLogin', false)
        if (error.response && error.response.status === 422) {
          //validation failed
          this.$app.error(
            'Ada isian yang harus diperbaiki! ' + error.response.message
          )
        } else if (error.response.status === 419) {
          this.$app.error(
            'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
          )
        } else {
          this.$app.error(error)
        }
      })
      .finally(() => {
        this.$emit('onLogin', false)
      })

      if(dataReaktivasi.data.reaktivasi == false){
        let confirmReaktivasi

        confirmReaktivasi = await this.$app.swal({
            html: '<h5>Anda Belum Melakukan Reaktivasi, silahkan lakukan Reaktivasi dengan klik tombol dibawah ini </h5>',
            width: 500,
            imageUrl: '/assets/jakpreneur/question.svg',
            imageWidth: 110,
            showCloseButton: false,
            showCancelButton: false,
            confirmButtonText: 'Reaktivasi',
            confirmButtonColor: '#8dc659',
            allowOutsideClick: false,
          })

        if(confirmReaktivasi.value){
            // vm.$emit('onLogin', false)
            this.showFormReaktivasi = true
        }

      } else if(dataReaktivasi.data.reaktivasi == true){


        let result = await this.$app.swal({
          title: 'Terima Kasih',
          text: 'Akun anda sudah teraktivasi.',
          type: 'success',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Login',
          allowOutsideClick: false
        })

        if (result) {
          // await this.save()
          location.href = '/login'
        }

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

        //Data
        let dataReaktivasi = await this.$http.post(this.$app.route('api.reaktivasi.update'), this.model).catch(error => {
        })
        .finally(() => {
        })

        //Check Data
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
          await this.UpdateUserData()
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
    async UpdateUserData() {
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
          //Update Telepon dan Password Kirim Whatsapp
          const response = await this.$http.get(
          this.$app.route('api.reaktivasi.update.data', { username: this.model.username, ponsel: this.model.ponsel })
          );

          this.loginOnVerify();

        } catch (error) {
          this.$app.error(error)
        }
      },


      //Login
    async loginOnVerify() {
        try {
          let vm = this
          let modelData = {
            username: vm.model.username,
            password: '1234567890'
          }
          vm.$emit('onLogin', true)
          vm.$http
            .post(vm.$app.route(vm.authRoute), modelData)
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

.otp-input {
    width: 40px;
    height: 40px;
    padding: 5px;
    margin: 0 10px;
    font-size: 20px;
    border-radius: 4px;
    border: 1px solid rgba(0, 0, 0, 0.3);
    text-align: center;
    &.error {
      border: 1px solid red !important;
    }
  }
  .otp-input::-webkit-inner-spin-button,
  .otp-input::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
</style>
