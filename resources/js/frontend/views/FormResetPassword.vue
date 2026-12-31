<template>
  <div class="container">
    <div class="row col-12 mb-5">
      <ve-loading :active="isLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <div class="col-sm-6 offset-md-3 background-light bb-radius-left shadow">
        <div class="wrapper p-40 p-t-20 p-xs-20">
          <h3><i class="fa fa-lock"></i> Reset Password</h3>
          <blockquote>
            <p class="ml-2">
              Mohon untuk dipersiapkan <b>NIK</b> dan <b>Nomor KK</b> yang
              terdaftar di JakPreneur. Jika sobat memiliki kendala silahkan
              dapat menghubungi kami melalui
              <span>
                <router-link to="/contact-us" class="btn btn-sm">
                  Hubungi Kami
                </router-link>
              </span>
            </p>
          </blockquote>
          <b-form
            @submit.prevent="onSubmit"
            class="form-grey-fields"
            v-if="!otpSuccess"
          >
            <b-form-group
              id="nik"
              label="NIK Terdaftar"
              label-for="nik"
              class="text-left"
            >
              <b-form-input
                type="number"
                id="nik"
                name="nik"
                @keypress="isNumber($event)"
                maxlength="16"
                v-validate="'required'"
                data-vv-name="nik"
                data-vv-delay="600"
                v-model.trim="nik"
                :class="{ 'is-invalid': errors.has('nik') }"
                required
              ></b-form-input>
              <div v-show="errors.has('nik')" class="invalid-feedback" v-cloak>
                {{ errors.first('nik') }}
              </div>
            </b-form-group>

            <b-form-group
              id="nomor_kk"
              label="Nomor KK"
              label-for="nomor_kk"
              class="text-left"
            >
              <b-form-input
                type="number"
                id="nomor_kk"
                name="nomor_kk"
                @keypress="isNumber($event)"
                maxlength="16"
                v-validate="'required'"
                data-vv-name="nomor_kk"
                data-vv-delay="600"
                v-model.trim="nomor_kk"
                :class="{ 'is-invalid': errors.has('nomor_kk') }"
                required
              ></b-form-input>
              <div v-show="errors.has('nomor_kk')" class="invalid-feedback" v-cloak>
                {{ errors.first('nomor_kk') }}
              </div>
            </b-form-group>

            <b-form-group
              id="nomor_wa"
              label="Nomor Whatsapp"
              label-for="nomor_wa"
              class="text-left"
            >
              <b-form-input
                type="number"
                id="nomor_wa"
                name="nomor_wa"
                @keypress="isNumber($event)"
                maxlength="16"
                v-validate="'required'"
                data-vv-name="nomor_wa"
                data-vv-delay="600"
                v-model.trim="nomor_wa"
                :class="{ 'is-invalid': errors.has('nomor_wa') }"
                required
              ></b-form-input>
              <div v-show="errors.has('nomor_wa')" class="invalid-feedback" v-cloak>
                {{ errors.first('nomor_wa') }}
              </div>
            </b-form-group>

            <b-button type="submit" variant="primary" class="btn-sm" :disabled="isLoading">
              <i class="fa fa-send"></i> Kirim
            </b-button>
          </b-form>

          <!-- Form Ganti Password -->
          <b-form
            @submit.prevent="onSubmitPassword"
            class="form-grey-fields"
            v-if="otpSuccess"
          >
            <b-form-group label="Password" label-for="password">
              <vue-password
                name="password"
                type="password"
                id="password"
                v-validate="'required'"
                v-model.trim="password"
                minlength="6"
                required
              ></vue-password>
            </b-form-group>

            <b-form-group label="Ulangi Password" label-for="retype_password">
              <vue-password
                name="retype_password"
                type="password"
                id="retype_password"
                minlength="6"
                v-validate="'required'"
                v-model.trim="retype_password"
                required
              ></vue-password>
              <!-- show field error -->
              <div v-show="errors.has('retype_password')" class="invalid-feedback" v-cloak>
                {{ errors.first('retype_password') }}
              </div>
            </b-form-group>

            <b-button type="submit" variant="primary" class="btn-sm" :disabled="isLoading">
              <i class="fa fa-send"></i> Ganti Password
            </b-button>
          </b-form>

        </div>
      </div>
    </div>
    <!-- Modal OTP -->
    <V2Otp :phone="nomor_wa" :showotp="otpShow" :deskripsi="deskripsiOtp" ref="sendotp" @resultotp="resultOtpAct($event)"></V2Otp>
    <!-- End Modal OTP -->
  </div>
</template>

<script>
import VuePassword from 'vue-password'
import V2Otp from '../../vendor/polo/components/V2/V2Otp'
export default {
  name: 'FormResetPassword',
  components: {
    VuePassword,
    V2Otp
  },
  props: {
    token: {
      type: String,
      default: '',
    },
  },
  data() {
    return {
      deskripsiOtp : "Kode OTP akan dikirimkan ke nomor Whatsapp yang terdaftar",
      otpShow : false,
      otpSuccess : false,
      nik: '',
      nomor_kk: '',
      password: '',
      nomor_wa : '',
      passwordStrength: 0,
      retype_password: '',
      scores: {
        'Very Weak': 0,
        Weak: 1,
        Medium: 2,
        Strong: 3,
        'Very Strong': 4,
      },
      isLoading: false,
    }
  },
  watch: {
    password: function (val, old) {
      let status = document.getElementsByClassName('VuePassword__Message')[0]
        .innerHTML
      this.passwordStrength = this.scores[status]
    },
    retype_password(val, old) {
      if (val !== this.password) {
        this.$validator.errors.add({
          field: 'retype_password',
          msg: 'Password tidak sama',
        })
      } else {
        this.$validator.errors.remove('retype_password')
      }
    },
  },
  methods: {
    resultOtpAct(data){
      if(data.valid == "success"){
        //flow 1
        // this.otpSuccess = true
        // this.otpShow = false
        // this.$refs.sendotp.CancelOTP()
        //flow 2 : data user reset default password and redirect login
        this.autoLogin()

      }else if(data.valid == "expired"){
        this.$app.swal({
          title: 'Expired !',
          text: response.data.message,
          type: 'error',
        })
        this.$refs.sendotp.GenerateOTP(true)
      }else{
        this.$app.swal({
          title: 'Invalid !',
          text: response.data.message,
          type: 'error',
        })
      }
    },
    async autoLogin() {
      this.isLoading = true
      try{
        const dataPost = {
          nik: this.nik,
          phone: this.nomor_wa
        }
        let frm = new FormData()
        let formData = this.$app.objectToFormData(dataPost, frm)
        let { data } = await this.$http.post(
          '/auth/password/auto-reset-password',
          formData
        )
        this.isLoading = false
        if(data.status == "success"){
          const pass = data.data.birth+data.data.token;
          //auto login
          try {
            this.isLoading = true
            let vm = this
            let post = {
              username: this.nik,
              password: pass
            }
            vm.$emit('onLogin', true)
            vm.$http
              .post(vm.$app.route('auth.login_post'), post)
              .then(async res => {
                this.isLoading = false
                let home = '/' + vm.$app.admin_path
                vm.$app.noty.success(
                  'Login sukses! Anda akan diarahkan ke halaman backend.'
                )
                //harus redirect refresh ke backend karena beda vue app untuk backend
                location.href = home
              })
              .finally(() => {
                this.isLoading = false
              })
          } catch (error) {
              this.$app.error(error)
          }

        }else{
          this.$app.swal({
            title: 'Gagal !',
            text: data.message,
            type: 'error',
          })
          return;
        }

      }catch(error){
        this.isLoading = false
        this.$app.swal({
          title: 'Gagal !',
          text: error,
          type: 'error',
        })
        return;
      }

    },
    popUpOTP(){
      //change value props showotp
      this.otpShow = true
      this.$refs.sendotp.onShow();
    },
    isNumber: function(evt) {
      evt = (evt) ? evt : window.event;
      var charCode = (evt.which) ? evt.which : evt.keyCode;
      if ((charCode > 31 && (charCode < 48 || charCode > 57)) && charCode !== 46) {
        evt.preventDefault();;
      } else {
        return true;
      }
    },
    async onSubmit(e) {
      this.isLoading = true

      let isValid = await this.$validator.validateAll()

      if (!isValid) {
        this.$app.alert.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi. ' +
            this.errors.first('nik') +
            ' ' +
            this.errors.first('nomor_kk') +
            ' ' +
            this.errors.first('password')
        )
        this.isLoading = false
        return
      }

      try {
        //inisial nik, nomor_kk, nomor_wa
        const dataPost = {
          nik: this.nik,
          nomor_kk: this.nomor_kk
        }
        let frm = new FormData()
        let formData = this.$app.objectToFormData(dataPost, frm)

        //check validasi nik dan kk
        let { data } = await this.$http.post(
          '/auth/password/validasi',
          formData
        )
        this.isLoading = false
        if(data.status == "success"){
          //get nomor wa
          this.popUpOTP()
        }else{
          this.$app.swal({
            title: 'Gagal !',
            text: data.message,
            type: 'error',
          })
          return;
        }

      } catch (error) {
        this.isLoading = false;
        this.$app.swal({
            title: 'Gagal !',
            text: error,
            type: 'error',
          })
          return;
      }
    },
    async onSubmitPassword(e){
      this.isLoading = true
      let isValid = this.$validator.validateAll()
      if (!isValid) {
        this.$app.alert.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi. '
        )
        this.isLoading = false
        return
      }
      if(this.password !== this.retype_password){
        this.$app.swal({
          title: 'Gagal !',
          text: 'Password tidak sama',
          type: 'error',
        })
        this.isLoading = false
        return
      }
      try{
        const dataPost = {
          nik: this.nik,
          no_kk: this.nomor_kk,
          password: this.password,
          phone: this.nomor_wa
        }
        let frm = new FormData()
        let formData = this.$app.objectToFormData(dataPost, frm)
        let { data } = await this.$http.post(
          '/auth/password/new-reset-password',
          formData
        )
        this.isLoading = false
        if(data.status == "success"){
          this.$app.swal({
            title: 'Berhasil !',
            text: data.message,
            type: 'success',
          })
          this.$router.push('/login')
        }else{
          this.$app.swal({
            title: 'Gagal !',
            text: data.message,
            type: 'error',
          })
          return;
        }

      }catch(error){
        this.isLoading = false
        this.$app.swal({
          title: 'Gagal !',
          text: error,
          type: 'error',
        })
        return;
      }

      // this.isLoading = false
      //proses reset password

    }
  },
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
.remember-me .custom-control-label {
  justify-content: left !important;
}
.btn-confirm-cust,
.btn-cancel-cust {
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
  color: #ffffff !important;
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

  .remember-me {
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
  background-color: rgba(var(--brand-color), 1) !important;
  border: 1px solid rgba(var(--brand-color), 1) !important;
  color: #ffffff !important;
}

.already {
  .btn-daftar {
    color: rgba(var(--brand-color), 1) !important;
    background-color: var(--white) !important;
    border: 1px solid rgba(var(--brand-color), 1) !important;
  }
}
</style>
