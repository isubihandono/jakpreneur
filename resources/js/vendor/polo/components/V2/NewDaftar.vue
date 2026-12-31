<template>
  <div>
    <b-modal
      id="modal-pendaftaran-peserta"
      class="pendaftaran-peserta"
      v-model="PopUPPraPendaftaranPeserta"
      size="xl"
      centered
      no-close-on-backdrop
      no-close-on-esc
      hide-header
      hide-footer
      @close="closeModal"
      title="Pra Registrasi"
    >
      <PraPendaftaranForm
        :is-popup="true"
        :current-step-pra="currentStepPra"
        v-if="PopUPPraPendaftaranPeserta"
        :model="model"
        @close="closeModal"
      ></PraPendaftaranForm>
    </b-modal>
<!-- Form OTP Whatsapp -->
 <b-modal
      title=""
      size="lg"
      class=""
      id="info-rekrutmen"
      hide-header
      hide-footer
      no-enforce-focus
      centered
      v-model="popUpOTP"
    >
      <div class="info-rekrutmen text-center m-3 shadow">
        <div class="d-flex justify-content-center align-items-center">
          <div class="p-2">
            <h4 class="mb-1">Verifikasi OTP Whatsapp</h4>
            <!-- <b-img src="/assets/jakpreneur/illustration/ui.svg" width="300"></b-img> -->
            <h4 class="jakpreneur-color mb-1">
              Masukkan Kode OTP yang telah dikirim ke {{ model.ponsel }}
            </h4>
            <!-- <h5>Untuk melakukan login rekrutmen silahkan login melalui menu rekrutmen</h5> -->
            <br />
            <div style="display: flex; flex-direction: row">
              <v-otp-input
                ref="otpInput"
                input-classes="otp-input"
                separator="-"
                :num-inputs="6"
                :should-auto-focus="true"
                :is-input-num="true"
                @on-change="handleOnChange"
                @on-complete="handleOnComplete"
              />
              <button @click="handleClearInput()" class="btn btn-md btn-success"> <i class="fe fe-trash"></i> Reset</button>
              <button @click="resendOTP()" v-show="countDownOver" class="btn btn-md btn-primary"><i class="fe fe-send"></i> Resend OTP</button>
            </div>
          </div>
        </div>
        <div class="mt-4">
          <Countdown :date="end" @onFinish="finish()" v-if="!countDownOver"></Countdown>
          <i class="text-warning">Mohon untuk menunggu, jika kode OTP belum anda terima.</i>
          <br/>
          <b-button
            class="mt-4"
            pill
            variant="outline-jakpreneur"
            @click="CancelOTP"
            >Batal</b-button
          >
          <!-- <b-button pill variant="jakpreneur" :to="{name:'rekrutmen_login'}">Verifikasi</b-button> -->
        </div>
      </div>
    </b-modal>

    <b-card>
      <ve-loading
        :active="loading"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <b-form @submit.stop.prevent="onSubmit">
        <div>
          <WizardStep
            :steps="pages"
            :current-step="currentStep"
            ref="wizardStep"
          >
          </WizardStep>
          <keep-alive>
            <component
              :is="pesertaDaftar"
              :model="model"
              :selected-page="currentStep"
              :pages="pages"
              :page-name="pageName"
              :attr-page="attrPage"
            ></component>
          </keep-alive>
          <b-row slot="footer">
            <b-col>
              <span>
                <b-button
                  type="button"
                  variant="success"
                  class="float-left m-l-40"
                  v-if="currentStep === 1"
                  size="md"
                  @click="setPopUpPra()"
                  ><i class="fe fe-chevron-left"></i> Sebelumnya</b-button
                >
                <b-button
                  type="button"
                  variant="success"
                  class="float-left m-l-40"
                  v-if="currentStep !== firstStep"
                  size="md"
                  @click="prevPage()"
                  ><i class="fe fe-chevron-left"></i> Sebelumnya</b-button
                >
                <b-button
                  type="button"
                  variant="success"
                  class="float-right m-r-40"
                  v-if="currentStep === 1"
                  size="md"
                  @click="nextPage()"
                  >Selanjutnya <i class="fe fe-chevron-right"></i
                ></b-button>
              </span>
              <b-button
                type="submit"
                variant="success"
                v-if="currentStep === 2"
                size="md"
                class="float-right m-r-40 btn-rounded btn-sm btn-login"
                :disabled="loading"
                >Submit</b-button
              >
            </b-col>
          </b-row>
        </div>
      </b-form>
    </b-card>
  </div>
</template>

<script>
import PesertaDaftar from '../form/FormDaftar'
import WizardStep from '../V2/WizardStepDaftar'
import PraPendaftaranForm from '../V2/PraPendaftaranForm'
import Countdown from './Countdown.vue'

export default {
  props: {
    authRoute: {
      type: String,
      default: 'auth.login_post',
    },
  },
  name: 'NewDaftar',
  components: {
    WizardStep,
    PesertaDaftar,
    PraPendaftaranForm,
    Countdown
  },
  provide() {
    return {
      ['getParentValidator']: this.$validator,
    }
  },
  data() {
    return {
      countDownOver: false,
      end: null,
      loading: false,
      pesertaDaftar: PesertaDaftar,
      currentStep: 1,
      currentStepPra: 1,
      pageName: 'PesertaDaftar',
      pages: [
        {
          id: 1,
          title: 'INFORMASI AKUN',
          icon: 'fe-at-sign',
        },
        {
          id: 2,
          title: 'PROFIL PESERTA',
          icon: 'fe-user',
        },
        // {
        //   id: 3,
        //   title: 'DOKUMEN TAMBAHAN',
        //   icon: 'fe-book'
        // },
      ],
      model: {
        nik: null,
        kk: null,
        email: null,
        password: null,
        ponsel: null,
        type_otp: 'pendaftaran',
        'g-recaptcha-response': '',
        ktp_jakarta: null, //true jika memiliki ktp jakarta, false jika bukan ktp jakarta
        nama: null,
        alamat: null,
        jenis_kelamin: null,
        tempat_lahir: null,
        tahun_lahir: null,
        bulan_lahir: null,
        tanggal_lahir: null,
        tgl_lahir: null,
        agama: null,
        status_kawin: null,
        status_keluarga: null,
        pendidikan: null,
        pekerjaan: null,
        kewarganegaraan: 'wni',
        no_rt: null,
        no_rw: null,
        kelurahan: null,
        kecamatan: null,
        kabupaten: null,
        provinsi: null,
        kode_pos: null,
        upload_ktp: null,
        upload_kk: null,
        upload_domisili: null,
        skpd_id: null,
        disabilitas: 0,
        info_jakpreneur: null,
        info_jakpreneur_other: null,
        jenis_usaha: [],
        skpd_pengampu: null,
        wilayah_pendamping: {
          kecamatan: null,
          kabupaten: null,
        },
        punyaUsaha: null,
        omset: 0
      },
      attrPage: {
        btnNext: true,
        btnPrev: false,
        btnSubmit: false,
      },
      data: null,
      dataOTP: null,
      popUpOTP: false,
      captchaOk: false,
      showRecaptcha: false,

      PopUPPraPendaftaranPeserta: true,
    }
  },
  computed: {
    firstStep: function () {
      return _.first(this.pages).id
    },
    lastStep: function () {
      return _.last(this.pages).id
    },
    doneStep: function () {
      return _.last(this.pages).id
    },
    isDki() {
      if (!this.model.provinsi) return false
      let status = this.model.provinsi['id'] == 31 ? true : false
      this.model.ktp_jakarta = status
      // this.statusDki = status
      return status
    },
  },
  watch: {
    pages: function (vnew, vold) {
      this.pages = vnew
    },
  },
  async created() {
    this.currentStep = 1
    this.pagesTemp = this.pages
  },
  // components: {
  //   'vue-recaptcha': VueRecaptcha,
  //   'v-datepicker': DatePicker
  // },
  methods: {
    async login() {
        // Mulai Login
        try {
          let vm = this
          vm.$emit('onLogin', true)
          vm.model.username = this.model.nik;
          vm.$http
            .post(vm.$app.route(vm.authRoute), vm.model)
            .then(async res => {
              let home = '/' + vm.$app.admin_path
              // console.log(res)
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
    finish() {
      this.countDownOver = true;
    },
    closeModal() {
      this.PopUPPraPendaftaranPeserta = false
    },
    async nextPage() {
      const vm = this
      let isValid = await this.$validator.validateAll()
      if (!isValid) return false

      if (vm.currentStep) {
        vm.currentStep = vm.currentStep + 1
        const name = _.filter(vm.pages, ['id', vm.currentStep]).pop()
        vm.pageName = name.title
      }
    },
    async prevPage() {
      if (this.currentStep != this.firstStep) {
        this.currentStep = this.currentStep - 1
        const name = await _.filter(this.pages, ['id', this.currentStep]).pop()
        this.pageName = name.title
      }
    },

    async onSubmit(e) {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false

      let mail = this.model.email ?? ''
      let ponsel = this.model.ponsel ?? ''
      let confirmEmail
      let confirmPonsel
      //jika pilih ktp dki maka di cek dulu kebenarannya (service kemendagari 377-417)
      this.loading = true
      let ktpDki = await this.isKtpDki()
      this.loading = false
      if(ktpDki.valid === 'error') {
        this.registering = false
        this.$emit('onRegister', false)
        this.$app.swal({
          title: 'Error',
          type: 'error',
          html: ktpDki.message,
        })
        return false
      }

      if (this.model.ktp_jakarta && !ktpDki.valid) {
        this.registering = false
        this.$emit('onRegister', false)

        if(ktpDki.match) {
          this.$app.alert.error(
            'Maaf kami tidak bisa memproses data pendaftaran tersebut! Usia belum memenuhi syarat! Usia minimal 15 tahun!'
          )
        }
        else {
          this.$app.alert.error(
            'NIK anda tidak terdaftar di DUKCAPIL DKI Jakarta! Silahkan mendaftar sebagai Warga Non DKI Jakarta.'
          )
          this.model.ktp_jakarta = false
        }
        return false
      }

      if (this.model.ktp_jakarta && ktpDki.valid && !ktpDki.match) {
        this.registering = false
        this.$emit('onRegister', false)
        this.$app.alert.error(
          'NIK dan KK yang anda masukkan tidak cocok.'
        )
        return false
      }

      // confirmEmail = await this.$app.swal({
      //   html:
      //     '<h4>' +
      //     mail +
      //     '</h4><h5>Apakah email yang Anda masukkan sudah benar?</h5>',
      //   width: 500,
      //   imageUrl: '/assets/jakpreneur/illustration/mail.svg',
      //   imageWidth: 110,
      //   showCloseButton: false,
      //   showCancelButton: true,
      //   confirmButtonText: 'Ya, Sudah Benar',
      //   confirmButtonColor: '#8dc659',
      //   cancelButtonText: 'Tidak',
      //   cancelButtonColor: '#dc3545',
      // })

      // if (confirmEmail.value) {
        confirmPonsel = await this.$app.swal({
          html:
            '<h4>' +
            ponsel +
            '</h4><h5>Apakah Nomor Handphone/Whatsapp yang Anda masukkan sudah benar?</h5>',
          width: 500,
          imageUrl: '/assets/jakpreneur/whatsapp.svg',
          imageWidth: 110,
          showCloseButton: false,
          showCancelButton: true,
          confirmButtonText: 'Ya, Sudah Benar',
          confirmButtonColor: '#8dc659',
          cancelButtonText: 'Tidak',
          cancelButtonColor: '#dc3545',
        })

        if (confirmPonsel.value) {
          //Generate Awal OTP
          this.clickOtp(true)
          this.GenerateOTP(0)
          //Show Pop OTP
          this.popUpOTP = true
        }
      // }
    },

    //Generate OTP
    async GenerateOTP(resend) {
      this.countDownOver = false
      this.end = new Date(new Date().getTime() + 5 * 60 * 1000)
      let modelData = { resend: resend, ponsel: this.model.ponsel }

      let { data } = await this.$http
        .post(this.$app.route('api.otp.whatsapp'), modelData)
        .catch((error) => {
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
        .finally(() => {})

      // console.log(data);
    },

    //Resend OTP
    resendOTP() {
      this.clickOtp(true)
      this.GenerateOTP(true)
      this.countDownOver = false
    },

    //OTP
    async CancelOTP(e) {
      // $bvModal.hide('info-rekrutmen')
      let vm = this
      this.popUpOTP = false
    },

    async clickOtp(e) {
      try {
        let modelData = {
          nik: this.model.nik,
          ponsel: this.model.ponsel,
          type : this.model.type_otp
        }

        let { data } = await this.$http
        .post(this.$app.route('api.click.whatsapp-otp'), modelData)
        .catch(error => {})
        .finally(() => {})
      } catch (error) {
        this.$app.error(error)
      }
    },

    async handleOnComplete(value) {
      let vm = this
      const response = await this.$http.get(
        this.$app.route('api.otp.verify.whatsapp', {
          ponsel: this.model.ponsel,
          token: value,
        })
      )
      // JSON responses are automatically parsed.

      if (response.data.valid == 'success') {
        this.loading = false

        let result = await this.$app.swal({
          title: 'Terima Kasih',
          text: 'Selamat! Akun anda sudah berhasil terverifikasi. Klik tombol dibawah untuk Login',
          type: 'success',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Masuk',
        })

        if (result) {
          await this.save()
          // await this.login()
        }
      } else if (response.data.valid == 'expired') {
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
      this.$refs.otpInput.clearInput()
    },

    //POST
    async isKtpDki() {
      let vm = this
      let this_page = window.location.pathname.split('/').pop()
      //call api check nik ktp DKI
      let { data } = await this.$http.post(
        this.$app.route('api.registrasi.check-nik-dki'),
        vm.model
      )

      if (data && data.valid) {
        this.data = data.data.data
        return {
          valid: data.valid,
          match: data.match,
          message: data.data.message,
        }
      } else if (data && !data.valid && data.match) {
        this.data = data.data.data
        return {
          valid: data.valid,
          match: data.match,
          message: data.data.message,
        }
      }
      return false
    },
    async save() {
      let isSuccess = await this.$validator.validate()
      if (!isSuccess) return false

      // e.preventDefault()
      let vm = this

      //validate data
      let isValid = await this.$validator.validateAll()
      if (!isValid) {
        // this.registering = false
        // this.$emit('onRegister', false)

        this.$app.alert.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi.'
        )
        return
      }

      // check apakah showRecaptcha
      // jika ya maka verifikasi captcha harus oke baru bisa login
      if (this.showRecaptcha && !this.captchaOk) {
        // this.registering = false
        // this.$emit('onRegister', false)

        this.$app.alert.error('Recapcha tidak valid! Silahkan perbaiki lagi.')
        return
      }

      let frm = new FormData()
      let formData = this.$app.objectToFormData(this.model, frm)
      formData.append('data', this.data)

      let { data } = await this.$http
        .post(this.$app.route('api.registrasi.register_post'), formData)
        .catch((error) => {
          // this.registering = false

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
          // this.registering = false
          // vm.$emit('onRegister', false)
          this.resetRecaptcha()
        })

      //cek dulu apa responya register success atau yg lainnya
      if (data && data.success) {
        // data.message + ' Pendaftaran anda akan kami validasi terlebih dahulu dengan data dukcapil Provinsi DKI Jakarta. Jika data anda valid maka akan mendapatkan username dan password melalui akun email anda, silahkan untuk mengecek kotak masuk/Inbox atau pada folder spam.'
          let pesan = vm.model.ktp_jakarta
            ? 'Kami akan mengirimkan username dan password melalui akun email anda, silahkan untuk mengecek kotak masuk/Inbox atau pada folder spam dalam waktu 1x24 jam.'
            : 'Kami akan melakukan validasi data anda terlebih dahulu'

          vm.$app.swal({
            title: 'Terimakasih',
            type: 'success',
            text: data.message + pesan,
          })
          //redirect ke function login
          this.login()
          vm.$emit('onRegister', true)

          return
        }
    },
    onVerify: function (response) {
      this.captchaOk = true
      this.model['g-recaptcha-response'] = response
    },
    onExpired: function () {
      this.model['g-recaptcha-response'] = null
    },
    resetRecaptcha() {
      if (this.showRecaptcha && this.captchaOk) {
        this.$refs.recaptcha.reset() // Direct call reset method
        this.model['g-recaptcha-response'] = null
        this.captchaOk = false
      }
    },
    async setPopUpPra() {
      this.PopUPPraPendaftaranPeserta = true
    }
  },
}
</script>

<style lang="scss">
.otp-input {
  width: 40px;
  height: 40px;
  padding: 5px;
  margin: 5px;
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
