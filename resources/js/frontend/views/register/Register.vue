<template>
  <div class="register">
    <div id="formRegister" class="form-register">
      <wizard-step
        :steps="pages"
        :current-step="currentStep"
        ref="wizardStep"
        :no-label="isMobile ? true : false"
      >
      </wizard-step>
      <div :class="`${isMobile ? 'px-4 pb-1 mb-3' : 'px-5 pb-3 mb-5'}`">

        <template v-if="currentStep == 1">
          <info-umum
            :model="model"
            class="mt-n5"
            :pages="pages"
          ></info-umum>
        </template>

        <template v-if="currentStep == 2">
          <jenis-usaha
            :model="model"
            :pages="pages"
            @input="onInput"
          ></jenis-usaha>
        </template>

        <template v-if="currentStep == 3">
          <skpd-pengampu
            :model="model"
            :pages="pages"
            @input="onInput"
          ></skpd-pengampu>
        </template>

        <template v-if="currentStep == 4">
          <lokasi-usaha
            :model="model"
            :pages="pages"
          ></lokasi-usaha>
        </template>

        <template v-if="currentStep == 4">
          <info-akun
            :model="model"
            :pages="pages"
          ></info-akun>
        </template>

        <template v-if="currentStep == 5">
          <info-pribadi
            :model="model"
            :loading="loading"
            :pages="pages"
          ></info-pribadi>
        </template>

        <div class="d-flex justify-content-between mb-3">
          <b-button
            type="button"
            v-if="currentStep === 1"
            class="btn-rounded btn-sm"
            size="md"
            @click="homePage()"
            variant="jakpreneur"
          >
            <i class="fe fe-home"></i> Kembali
          </b-button>
          <b-button
            type="button"
            class="mr-1 btn-rounded btn-sm btn-next-prev"
            v-if="currentStep !== firstStep && currentStep !== 1"
            size="md"
            @click="prevPage()"
            style="margin-bottom: 55px;"
          >
            <i class="fe fe-chevron-left"></i> Sebelumnya</b-button>
          <b-button
            type="button"
            class="btn-rounded btn-sm btn-next-prev"
            v-if="currentStep !== lastStep"
            size="md"
            @click="nextPage()"
          >Selanjutnya<i class="fe fe-chevron-right"></i></b-button>
          <b-button
            type="button"
            class="btn-rounded btn-sm btn-finish"
            v-if="currentStep === lastStep"
            size="md"
            variant="jakpreneur"
            @click="confirmForOtp"
          >Daftar</b-button>
        </div>
      </div>
    </div>

    <b-modal
      title=""
      size="md"
      class=""
      id="info-rekrutmen"
      hide-header
      hide-footer
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
      centered
      v-model="popupConfirmation"
      body-class="p-0"
    >
      <confirmation
        @cancel="onCancel"
        @verified="onVerifyProcess()"
        @change="onChangePhone"
        @finish="tryLogin"
        :ponsel="model.ponsel"
        :loading-register="register.loading"
        :message-register="register.message"
        :register-status="register.status"
        :register-code="register.code"
      ></confirmation>
    </b-modal>
  </div>
</template>

<script>
import WizardStep from '@/backend/components/Plugins/stepper/WizardStepNew'
import InfoUmum from './_InfoUmum.vue'
import JenisUsaha from './_JenisUsaha.vue'
import SkpdPengampu from './_SkpdPengampu.vue'
import LokasiUsaha from './_LokasiUsaha.vue'
import InfoAkun from './_InfoAkun.vue'
import InfoPribadi from './_InfoPribadi.vue'
import UploadDocument from './_UploadDocument.vue'
import Confirmation from './_Confirmation.vue'
import Countdown from '@/vendor/polo/components/V2/Countdown.vue'
import moment from 'moment'

export default {
  name: 'Register',
  components: {
    WizardStep,
    InfoUmum,
    JenisUsaha,
    SkpdPengampu,
    LokasiUsaha,
    InfoAkun,
    InfoPribadi,
    UploadDocument,
    Countdown,
    Confirmation,
  },
  provide() {
    return {
      ["getParentValidator"]: this.$validator,
    }
  },
  data() {
    return {
      selectedComponent: 'WhatIsJakpreneur',
      pages: [
        {
          id: 1,
          title: '1. Pertanyaan Umum',
          icon: 'fe-help-circle'
        },
        {
          id: 2,
          title: '2. Jenis Usaha',
          icon: 'fe-book'
        },
        {
          id: 3,
          title: '3. SKPD Pengampu',
          icon: 'fe-grid'
        },
        {
          id: 4,
          title: '4. Lokasi Usaha & Akun',
          icon: 'fe-map-pin'
        },
        {
          id: 5,
          title: '5. Informasi Pribadi',
          icon: 'fe-lock'
        },
      ],
      model: {
        nik: null,
        kk: null,
        email: null,
        password: null,
        ponsel: null,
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
      register: {
        loading: false,
        code: null,
        status: null,
        message: null,
      },
      loading: false,
      currentStep: 1,
      pageName: null,
      popUpOTP: false,
      popupConfirmation: false,
      countDownOver: false,
      end: null,
      scTimer: 0,
      scY: 0,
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
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  mounted: function () {
    window.addEventListener('scroll', this.handleScroll);
  },
  beforeDestroy: function () {
    window.removeEventListener('scroll', this.handleScroll)
  },
  created() {},
  methods: {
    onChangePhone(num) {
      this.model.ponsel = num
    },
    onCancel(num) {
      this.model.ponsel = num
      this.popupConfirmation = false
      this.register.loading = false
      this.register.code = null
      this.register.status = null
      this.register.message = null
      this.loading = false
    },
    onVerifyProcess() {
      this.save()
    },
    handleScroll: function () {
      if (this.scTimer) return;
      this.scTimer = setTimeout(() => {
        this.scY = window.scrollY;
        clearTimeout(this.scTimer);
        this.scTimer = 0;
      }, 100);
    },
    scrollTop: function () {
      window.scrollTo({
        top: 80,
        behavior: "smooth"
      });
    },
    onInput(item) {
      this.model[item.type] = item.data
    },
    async nextPage() {
      const vm = this
      let valid = true
      if(vm.currentStep == 2) {
        valid = this.validationStepJenisUsaha()
      }
      if(vm.currentStep == 3) {
        valid = this.validationStepSkpdPengampu()
      }
      let error = vm.$validator.validate()
      error.then((result) => {
        if (result) {
          if (vm.currentStep && valid) {
            vm.currentStep = vm.currentStep + 1
            const name = _.filter(vm.pages, ['id', vm.currentStep]).pop()
            vm.pageName = name.title
            vm.scrollTop()
          }
        }
      })
    },
    async prevPage() {
      if (this.currentStep != this.firstStep) {
        this.currentStep = this.currentStep - 1
        const name = await _.filter(this.pages, ['id', this.currentStep]).pop()
        this.pageName = name.title
        this.scrollTop()
      }
    },
    validationStepJenisUsaha() {
      if (_.isEmpty(this.model.jenis_usaha)) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Silakan Pilih Jenis Usaha terlebih dahulu',
        })
        return false
      }
      return true
    },
    validationStepSkpdPengampu() {
      if (this.model.skpd_pengampu == null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Pilih SKPD Pengampu terlebih dahulu',
        })
        return false
      }
      return true
    },
    // ketika tombol daftar
    async confirmForOtp(e) {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false

      this.model.tgl_lahir = this.model.tgl_lahir ? moment(this.model.tgl_lahir).format('DD-MMM-YYYY') : this.model.tgl_lahir

      // set loading
      this.loading = true

      //jika pilih ktp dki maka di cek dulu kebenarannya
      // if true then check and validate to kemendagri ws
      if(this.$app.validate_data) {
        let checkNik = await this.isKtpDki()
        this.loading = false
        if(!checkNik.valid || !checkNik.match) {
          this.registering = false
          this.$emit('onRegister', false)
          this.$app.swal({
            title: 'Error',
            type: 'error',
            html: checkNik.message,
          })
          return false
        }
      }

      this.$nextTick(() => {
        this.popupConfirmation = true
      })
    },
    //Process register to BE
    async save() {
      let isSuccess = await this.$validator.validate()
      if (!isSuccess) return false

      let vm = this
      vm.register.loading = true
      //validate data
      let isValid = await this.$validator.validateAll()
      if (!isValid) {
        vm.register.loading = false
        this.$app.alert.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi.'
        )
        return
      }

      // check apakah showRecaptcha
      // jika ya maka verifikasi captcha harus oke baru bisa login
      if (vm.showRecaptcha && !vm.captchaOk) {
        vm.register.loading = false
        vm.loading = false
        vm.$app.alert.error('Recapcha tidak valid! Silahkan perbaiki lagi.')
        return
      }
      let frm = new FormData()
      let formData = vm.$app.objectToFormData(vm.model, frm)
      formData.append('data', vm.data)

      let { data } = await vm.$http
        .post(vm.$app.route('api.registrasi.register_post'), formData)
        .catch((error) => {
          vm.register.status = 'error'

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
            vm.register.message = error
            vm.$app.error(error)
          }
        })
        .finally(() => {
          vm.loading = false
          vm.register.loading = false
          vm.resetRecaptcha()
        })

      // generate random code
      vm.register.code = (Math.random() + 1).toString(36).substring(7)

      //cek dulu apa responya register success atau yg lainnya
      if (data && data.success) {
        vm.loading = false
        vm.register.loading = false
        vm.register.status = 'success'
        vm.register.message = 'Terima kasih telah mendaftar di Program <span class="jakpreneur-color fw-600">Jakpreneur</span>.<br>Klik tombol dibawah untuk melanjutkan.'
        //redirect ke function login
        vm.$emit('onRegister', true)

        return
      }
      else {
        vm.register.loading = false
        vm.register.status = 'error'
        vm.register.message = data.message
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
      vm.loading = false
      return false
    },
    async tryLogin() {
      try {
        let vm = this
        vm.$emit('onLogin', true)
        let {nik, password} = this.model;
        let form = {
          username: nik,
          password: password
        }
        vm.$http
          .post(vm.$app.route('auth.login_post'), form)
          .then(async res => {
            let home = '/' + vm.$app.admin_path
            //harus redirect refresh ke backend karena beda vue app untuk backend
            location.href = home
          })
          .catch(error => {
            if (error.response && error.response.status === 422) {
              vm.$app.errorAlert(
                'Username atau Password tidak sesuai! Silahkan ulangi lagi.'
              )
            } else if (error.response && error.response.status === 419) {
              location.href = '/login'
            } else {
              vm.$app.errorAlert(
                'Username atau Password tidak sesuai! Silahkan ulangi lagi.'
              )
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
    homePage() {
      this.$router.push('/')
    },
  }
}
</script>

<style lang="scss" scoped>
#formRegister {
  &.form-register {
    box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
    padding-bottom: 0;
    transition: all 0.3s ease;
    border-radius: .9rem;
    // min-height: 650px;
  }
}
</style>
