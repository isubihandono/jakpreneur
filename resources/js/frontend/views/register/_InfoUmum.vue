<template>
  <div>
    <div class="ml-n1 mt-5 h4 mb-2 brand-color"><i class="fe fe-help-circle mr-1"></i>Pertanyaan Umum</div>
    <b-row class="px-3 mb-3">
      <b-col
        sm="12"
        xl="12"
      >

        <b-col sm="12" xl="12" class="mt-2 bg-white rounded px-0 py-2">
          <b-form-group
            label="Masukkan Nama Anda"
            label-class="mt-1 font-weight-bold"
            description="Masukkan Nama anda sesuai KTP"
            class="mb-4"
            label-for="nama"
          >
            <template slot="label">
              <h4 class="mb-0">Masukkan Nama Anda</h4>
            </template>
            <b-form-input
              id="nama"
              type="text"
              v-model="model.nama"
              v-validate="'required'"
              name="nama"
              data-vv-name="nama"
              data-vv-as="Nama Lengkap"
              class="text-uppercase"
              :class="{ 'is-invalid': errors.has('nama'), 'w-50' : !isMobile, 'w-100': isMobile }"
            >
            </b-form-input>
            <div v-show="errors.has('nama')" class="invalid-feedback" v-cloak>
              {{ errors.first('nama') }}
            </div>
          </b-form-group>


          <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
            <b-form-group
              label="Masukkan NIK Anda"
              label-class="mt-1 font-weight-bold"
              description="Masukkan NIK anda sesuai KTP"
              class="mb-4"
              label-for="Nik"
            >
              <template slot="label">
                <h4 class="mb-0">Masukkan NIK Anda</h4>
              </template>
              <b-form-input
                v-validate="'required|numeric|nikNotExist'"
                data-vv-name="nik"
                data-vv-as="Nomor Induk Kependudukan"
                data-vv-delay="900"
                id="nik"
                v-mask="'################'"
                v-model.trim="model.nik"
                :class="{'is-invalid': errors.has('nik')}"
                required></b-form-input>
              <div
                v-show="errors.has('nik')"
                class="invalid-feedback"
                v-cloak>{{ errors.first('nik') }}</div>
            </b-form-group>
          </b-col>

          <div class="">
            <h5 class="text-left">
              Apakah Anda sudah memiliki usaha ?
            </h5>
          </div>

          <div :class="`wrap-item ${isMobile ? 'w-100' : 'w-25'} pl-0 ml-n3`">
            <b-form-group class="radio-warga">
              <template v-for="(status, key) in optionHaveUsaha">
                <b-form-radio
                  v-model="model.punyaUsaha"
                  name="usaha-radios"
                  :value="status.value"
                  required
                  v-validate="'required'"
                  data-vv-name="usaha-radios"
                  data-vv-as="Status Mempunyai Usaha"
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
            <div
              v-if="errors.has('usaha-radios')"
              class="pl-3 small text-danger text-left"
              v-cloak
            >
              {{ errors.first('usaha-radios') }}
            </div>
          </div>
        </b-col>
        <b-col sm="12" xl="12" class="mt-2 bg-white rounded px-0">
          <div class="">
            <h5 class="text-left">
              Apakah KTP Anda KTP DKI Jakarta?
            </h5>
          </div>

          <div :class="`wrap-item ${isMobile ? 'w-100' : 'w-50'} pl-0 ml-n3`">
            <b-form-group class="radio-warga">
              <template v-for="(status, key) in optionKtp">
                <b-form-radio
                  v-model="model.ktp_jakarta"
                  name="ktp-radios"
                  required
                  v-validate="'required'"
                  data-vv-name="ktp-radios"
                  data-vv-as="Status KTP"
                  :value="status.value"
                  :key="key"
                >
                  <span class="radio-content ripple">
                    <template v-if="isMobile">
                      <div class="title font-weight-600">{{ status.text }}</div>
                    </template>
                    <template v-else>
                      <div class="desc">{{ status.text }}</div>
                    </template>
                    <div class="circle">
                      <i class="fe fe-check"></i>
                    </div>
                  </span>
                </b-form-radio>
              </template>
            </b-form-group>
            <div
              v-if="errors.has('ktp-radios')"
              class="pl-3 small text-danger text-left"
              v-cloak
            >
              {{ errors.first('ktp-radios') }}
            </div>
          </div>

          <template v-if="!model.ktp_jakarta && model.ktp_jakarta != null">
            <b-form-group
              label="Upload Domisili **"
              label-for="upload_domisili"
            >
              <b-form-file
                id="upload_domisili"
                name="upload_domisili"
                ref="uploadDomisiliInput"
                accept="application/pdf, image/jpeg, image/png, image/gif"
                placeholder="Foto atau File PDF"
                v-model="model.upload_domisili"
                v-validate="{required:true,size:1024}"
                data-vv-name="upload_domisili"
                data-vv-as="Surat Keterangan Domisili"
                required
                :class="{'is-invalid': errors.has('upload_domisili')}"
              ></b-form-file>
              <div
                v-show="errors.has('upload_domisili')"
                class="error-feedback"
              >{{ errors.first('upload_domisili') }}</div>
            </b-form-group>

            <div class="info-file-upload">
              ** File yang diperbolehkan hanya PDF dan gambar dengan ukuran maksimum 1MB.
            </div>
          </template>
        </b-col>
        <b-col sm="12" xl="12" class="mt-2 bg-white rounded px-0">
          <div class="">
            <h5 class="text-left">
              Darimanakah anda mendapatkan informasi/sosialisasi tentang Jakpreneur  ?
            </h5>
          </div>
          <b-form-group label="" label-for="info_jakpreneur" :class="`${isMobile ? 'w-100' : 'w-75'}`">
            <b-form-select
              v-model="model.info_jakpreneur"
              :class="`form-control text-left ${
                errors.has('info_jakpreneur') ? 'is-invalid' : ''
              }`"
              name="info_jakpreneur"
              v-validate="'required'"
              transition="none"
              data-vv-as="Info Jakpreneur"
              :options="optionInfo"
            >
            </b-form-select>
            <div
              v-show="errors.has('info_jakpreneur')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('info_jakpreneur') }}
            </div>
          </b-form-group>

          <div
            v-if="
              model.info_jakpreneur && model.info_jakpreneur.text == 'Lainnya'
            "
          >
            <b-form-group
              label="Info Lainnya"
              label-for="info_jakpreneur_other"
            >
              <b-form-input
                id="info_jakpreneur_other"
                type="text"
                v-model="model.info_jakpreneur_other"
                v-validate="'required'"
                name="info_jakpreneur_other"
                data-vv-as="Info Lainnya"
                required
                @input="cekfield($event)"
                :class="{
                  'is-invalid': errors.has('info_jakpreneur_other'),
                }"
              ></b-form-input>
              <div
                v-show="errors.has('info_jakpreneur_other')"
                class="invalid-feedback"
                v-cloak
              >
                {{ errors.first('info_jakpreneur_other') }}
              </div>
            </b-form-group>
          </div>
        </b-col>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import { Validator } from 'vee-validate'
export default {
  name: 'InfoUmum',
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    fieldErrors: {
      type: Object,
      default: () => {},
    },
  },
  inject: ["getParentValidator"],
  data() {
    return {
      error: this.fieldErrors,
      loading: false,
      showOther: false,
      optionHaveUsaha: [
        { value: true, text: 'Ya' },
        { value: false, text: 'Tidak' },
      ],
      optionKtp: [
        { value: true, text: 'Ya, KTP DKI' },
        { value: false, text: 'Tidak, Non DKI' },
      ],
      optionInfo: [
        { value: 'Dinas PPKUKM', text: '1. Dinas Perindustrian, Perdagangan, Koperasi, Usaha Kecil dan Menengah Provinsi DKI Jakarta' },
        { value: 'Dinas KPKP', text: '2. Dinas Ketahanan Pangan, Kelautan dan Pertanian Provinsi DKI Jakarta' },
        { value: 'Dinas TKTE', text: '3. Dinas Tenaga Kerja Transmigrasi dan Energi Provinsi DKI Jakarta' },
        { value: 'Dinas DPAPP', text: '4. Dinas Pemberdayaan Perlindungan Anak dan Pengendalian Penduduk Provinsi DKI Jakarta' },
        { value: 'Dinas Parekraf', text: '5. Dinas Pariwisata dan Ekonomi Kreatif Provinsi DKI Jakarta' },
        { value: 'Dinas Sosial', text: '6. Dinas Sosial Provinsi DKI Jakarta' },
        { value: 'Walikota Jakarta Pusat', text: '7. Walikota Jakarta Pusat' },
        { value: 'Walikota Jakarta Utara', text: '8. Walikota Jakarta Utara' },
        { value: 'Walikota Jakarta Barat', text: '9. Walikota Jakarta Barat' },
        { value: 'Walikota Jakarta Timur', text: '10. Walikota Jakarta Timur' },
        { value: 'Walikota Jakarta Selatan', text: '11. Walikota Jakarta Selatan' },
        {
          value: 'Kabupaten Kepupauan Seribu',
          text: '12. Kabupaten Kepupauan Seribu',
        },
        { value: 'Sosial Media Jakpreneur', text: '13. Sosial Media Jakpreneur' },
        { value: 'Lainnya', text: '14. Lainnya' },
      ],
      loadingAlamat: false,
      acceptedFile: ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'],
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  watch: {
    'model.upload_domisili': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadDomisiliInput', 'Surat Domisili')
    },
  },
  async created() {
    let vm = this
    let validCheck = null
    this.$validator = this.getParentValidator

    const isExist = value => {
      if(value.length < 16) return false
      this.loading = true
      //call api check email if exist
      return this.$http
        .post(this.$app.route('api.registrasi.checknik'), {
          nik: vm.model.nik
        })
        .then(response => {
          this.loading = false
          return response.data
        })
    }

    Validator.localize('id')
    Validator.extend(
      'nikNotExist',
      {
        validate: isExist,
        getMessage: (field, params, data) =>
          (data && data.message) || 'Format NIK tidak sesuai'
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
    cekfield(event) {
      if (event === '') {
        return
      }
    },
    checkFileUpload(file, refName, text) {
      if(file && !this.acceptedFile.includes(file.type)) {
        this.$refs[refName].reset()
        this.$app.swal({
          title: 'Peringatan!',
          text: 'File yang diperbolehkan hanya PDF, JPG/JPEG, PNG, GIF!',
          imageUrl: '/assets/jakpreneur/illustration/file_reject.svg',
          imageWidth: 200,
        })
        return false
      }
      else {
        if (file && file.size > 1024 * 1024 * 1) {
          this.$refs[refName].reset()
          this.$app.swal({
            title: 'Peringatan!',
            text: 'File '+text+' ukuran maksimum 1MB!',
            imageUrl: '/assets/jakpreneur/illustration/file_reject.svg',
            imageWidth: 200,
          })
          return false
        }
      }
    },
  },
}
</script>
<style scoped>
@media screen and (max-width: 575.98px) {
  .logo {
    display: none;
  }
}
</style>
<style lang="scss">
.daftar  {
  .custom-select {
    text-align: left;
    text-align-last: left;
  }
}
</style>
