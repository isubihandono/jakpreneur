<template>
  <div class="mx-n3" v-if="model">
    <div class="ml-3 h4 mb-2 brand-color"><i class="fe fe-user mr-1"></i> Informasi Akun Anda</div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>

    <div>
      <h5 class="mb-0 ml-3">Apakah anda Penyandang Disabilitas?</h5>
      <div :class="`wrap-item ${isMobile ? 'w-100' : 'w-25'} pl-0`">
        <b-form-group class="radio-warga">
          <template v-for="(status, key) in optionDisabilitas">
            <b-form-radio
              v-model="model.disabilitas"
              name="disabilitas-radios"
              :value="status.value"
              :key="key"
            >
              <span class="radio-content ripple">
                <div class="desc">{{ status.text }}</div>
                <div class="circle">
                  <i class="fe fe-check"></i>
                </div>
              </span>
            </b-form-radio>
          </template>
        </b-form-group>
      </div>
    </div>

    <h4 class="mb-0 ml-3 mt-4">Informasi data diri</h4>
    <b-row class="px-3 mb-3">


      <b-col sm="12" xl="6">
        <b-form-group id="field2" label="No Kartu Keluarga" label-for="kk">
          <b-form-input
            v-validate="'required|numeric'"
            data-vv-name="kk"
            data-vv-as="Nomor Kartu Keluarga"
            id="kk"
            v-mask="'################'"
            v-model.trim="model.kk"
            :class="{'is-invalid': errors.has('kk')}"
            required></b-form-input>
          <div v-show="errors.has('kk')" class="invalid-feedback" v-cloak>{{ errors.first('kk') }}</div>
        </b-form-group>
      </b-col>

      <b-col sm="12" xl="6">
        <b-form-group
          id="field3"
          label="Email (Tidak Wajib)"
          label-for="email"
          description="">
          <b-form-input
            id="email"
            type="email"
            v-model="model.email"
            name="email"
            data-vv-name="email"
            data-vv-as="Email"
            data-vv-delay="900"
            class=""
            required></b-form-input>
        </b-form-group>
      </b-col>

      <b-col sm="12" xl="6">
        <b-form-group
          id="field3"
          label="Passsword"
          label-for="Password">
          <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
            <b-form-input
              id="password"
              v-validate="'required'"
              :type="showPassword ? `text` : `password`"
              v-model="model.password"
              name="password"
              data-vv-name="password"
              data-vv-as="password"
              data-vv-delay="900"
              :class="{'is-invalid': errors.has('password')}"
              style="border-radius: .4rem 0 0 .4rem !important;"
              required>
            </b-form-input>
            <div
              v-show="errors.has('password')"
              class="invalid-feedback"
              v-cloak
            >{{ errors.first('password') }}</div>
            <b-input-group-append v-show="!errors.has('password')">
              <b-button
                variant="light"
                @click="togglePassword"
                class="mb-0"
                style="padding:.38rem 1rem;border-radius: 0 .4rem .4rem 0 !important"
              >
                <i :class="`fe fe-${showPassword ? 'eye-off' : 'eye'} fa-lg`"></i>
              </b-button>
            </b-input-group-append>
          </b-input-group>
        </b-form-group>
      </b-col>

      <b-col sm="12" xl="6">
        <b-form-group id="field4" label="Nomor Handphone/Whatsapp" label-for="ponsel">
          <b-form-input
            id="ponsel"
            type="text"
            min="0"
            maxlength="13"
            v-model="model.ponsel"
            v-validate="'required|numeric|validPhone'"
            name="ponsel"
            data-vv-name="ponsel"
            data-vv-as="Nomor Handphone/Whatsapp"
            data-vv-delay="900"
            :class="{'is-invalid': errors.has('ponsel')}"
            required></b-form-input>
          <div
            v-show="errors.has('ponsel')"
            class="invalid-feedback"
            v-cloak>{{ errors.first('ponsel') }}</div>
        </b-form-group>
      </b-col>
    </b-row>

    <b-form-group>
      <vue-recaptcha v-if="showRecaptcha" ref="recaptcha" @verify="onVerify" @expired="onExpired" :sitekey="sitekey"></vue-recaptcha>
    </b-form-group>
  </div>
</template>

<script>
import _ from 'lodash'
import form from '@/backend/mixins/form'
import VueRecaptcha from 'vue-recaptcha'
import { Validator } from 'vee-validate'
import {id} from 'vuejs-datepicker/dist/locale'
import DatePicker from 'vuejs-datepicker'
import moment from 'moment'
import PhoneNumber from 'awesome-phonenumber'

export default {
  name: 'InfoAkun',
  components: {
    'vue-recaptcha': VueRecaptcha,
    'v-datepicker': DatePicker
  },
  mixins: [form],
  inject: ["getParentValidator"],
  props: {
    peserta: {
      type: String,
      default: null
    },
    // id: {
    //   type: String,
    //   default: null
    // },
    // colLabel: {
    //   type: [Number, String],
    //   default: 3
    // },
    model: {
      type: Object,
      default: () => {}
    },
    // profilPeserta: {
    //   type: Object,
    //   default: () => {}
    // },
    attrPage: {
      type: Object,
      default: () => {}
    },
    pages: {
      type: Array,
      default: () => {
        return []
      }
    },
  },
  data() {
    let vm = this
    return {
      // id:id,
      loading: false,
      loadingAlamat: false,
      loadingReference: false,
      showRecaptcha: false,
      configDate: {
        wrap: true,
        dateFormat: 'd-m-Y',
        enableTime: false
      },
      selectedSkpd: null,
      skpd: null,
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      acceptedFile: ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'],
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
       // OTP
        otpValue: 909090,
        showForm: true,
        showConfirm: false,
        showRekrutmenPopup: false,
        captchaOk: false,
        sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR',
      agama: [
        { value: 'Islam', text: 'Islam' },
        { value: 'Kristen Protestan', text: 'Kristen Protestan' },
        { value: 'Katolik', text: 'Katolik' },
        { value: 'Hindu', text: 'Hindu' },
        { value: 'Buddha', text: 'Buddha' },
        { value: 'Kong Hu Cu', text: 'Kong Hu Cu' }
      ],
      perkawinan: [
        { value: 'Belum Kawin', text: 'Belum Kawin' },
        { value: 'Kawin', text: 'Kawin' },
        { value: 'Cerai Hidup', text: 'Cerai Hidup' },
        { value: 'Cerai Mati', text: 'Cerai Mati' }
      ],
      statusKeluarga: [
        { value: 'Kepala Keluarga', text: 'Kepala Keluarga' },
        { value: 'Suami', text: 'Suami' },
        { value: 'Isteri', text: 'Isteri' },
        { value: 'Anak', text: 'Anak' },
        { value: 'Menantu', text: 'Menantu' },
        { value: 'Cucu', text: 'Cucu' },
        { value: 'Orang Tua', text: 'Orang Tua' },
        { value: 'Mertua', text: 'Mertua' },
        { value: 'Famili Lain', text: 'Famili Lain' },
        { value: 'Pembantu', text: 'Pembantu' },
        { value: 'Lainnya', text: 'Lainnya' }
      ],
      pendidikan: [
        { value: 'Tidak/Belum Sekolah', text: 'Tidak/Belum Sekolah' },
        { value: 'Belum Tamat SD/Sederajat', text: 'Belum Tamat SD/Sederajat' },
        { value: 'Tamat SD/Sederajat', text: 'Tamat SD/Sederajat' },
        { value: 'SLTP/Sederajat', text: 'SLTP/Sederajat' },
        { value: 'SLTA/Sederajat', text: 'SLTA/Sederajat' },
        { value: 'Diploma I/II', text: 'Diploma I/II' },
        {
          value: 'Akademi/Diploma III/Sarjana Muda',
          text: 'Akademi/Diploma III/Sarjana Muda'
        },
        { value: 'Diploma IV/Strata I', text: 'Diploma IV/Strata I' },
        { value: 'Strata-II', text: 'Strata-II' },
        { value: 'Strata-III', text: 'Strata-III' }
      ],
      data: null,
      registering: false,
      statusWarga: [
        { value: true, text: 'DKI Jakarta', desc: 'Warga DKI Jakarta' },
        { value: false, text: 'Non DKI', desc: 'Warga Non DKI Jakarta' },
      ],
      optionDisabilitas: [
        { value: 1, text: 'Ya' },
        { value: 0, text: 'Tidak' },
      ],
      dataPekerjaan: [],
      selectPekerjaanLoading: false,
      disabledDates: {
        from: new Date(moment(vm.$app.current_date).subtract(vm.$app.age_limit, 'years').format('YYYY-MM-DD')),
      },
      showPassword: false
    }
  },
  computed: {
    dipilihSkpd() {
      return this.skpd !== null
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
    // isDki() {
    //   if(!this.model.provinsi) return true
    //   let status = this.model.provinsi['id'] == 31 ? true : false
    //   this.model.ktp_jakarta = status
    //   // this.statusDki = status
    //   return status
    // }
  },
  watch: {

  },
  async created() {
    let vm = this
    let validCheck = null
    this.$validator = this.getParentValidator

    // const isExist = value => {
    //   if(value.length < 16) return false
    //   this.loading = true
    //   //call api check email if exist
    //   return this.$http
    //     .post(this.$app.route('api.registrasi.checknik'), {
    //       nik: vm.model.nik
    //     })
    //     .then(response => {
    //       this.loading = false
    //       return response.data
    //     })
    // }

    const isEmailExist = value => {
      this.loading = true
      //call api check email if exist
      return this.$http
        .post(this.$app.route('api.registrasi.checkemail'), {
          email: value
        })
        .then(response => {
          this.loading = false
          // if(response.data.valid == false){
          //   this.attrPage.btnNext = false
          // } else {
          //   this.attrPage.btnNext = true
          // }
          return response.data
        })
    }

    const isPhoneExist = value => {
      this.loading = true

      return new Promise(resolve => {
        let phone = new PhoneNumber(value, 'ID');
        resolve({ valid: phone.isValid() })
        // this.loading = false
      }).then(result => {
        if(result.valid) {
          return vm.$http
            .post(vm.$app.route('api.registrasi.checkphone'), {
              ponsel: value
            })
            .then(response => {
              this.loading = false
              // if(response.data.valid == false){
              //   this.attrPage.btnNext = false
              // } else {
              //   this.attrPage.btnNext = true
              // }
              return response.data
            })
        }
        else {
          this.loading = false
          return result
        }
      })
    }

    Validator.localize('id')
    // Validator.extend(
    //   'nikNotExist',
    //   {
    //     validate: isExist,
    //     getMessage: (field, params, data) =>
    //       (data && data.message) || 'Format NIK tidak sesuai'
    //   },
    //   {
    //     immediate: false
    //   }
    // )
    this.$validator.extend(
      'emailIsExist',
      {
        validate: isEmailExist,
        getMessage: (field, params, data) =>
          (data && data.message) || 'Format email tidak sesuai'
      },
      {
        immediate: false
      }
    )

    this.$validator.extend(
      'validPhone',
      {
        validate: isPhoneExist,
        getMessage: (field, params, data = null) =>
          (data && data.message) || 'Nomor '+field+' tidak valid'
      },
      {
        immediate: false
      }
    )
  },
  methods: {
    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if(!isValid) return false

      this.loading = true
      this.$emit('loading', true)
      this.model.identitas_pengusaha.bantuan = _.map(this.model.identitas_pengusaha.bantuans, 'id').join(',')
    },
    togglePassword () {
      this.showPassword = !this.showPassword
    }
  }
}
</script>

<style>

</style>
