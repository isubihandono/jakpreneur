<template>
  <div>
    <b-row>
      <b-col
        sm="12"
        xl="12"
        style="background: #f46a46; padding: 10px; border-radius: 1em"
        class="d-flex justify-content-between"
      >
        <h5 class="text-center text-title text-white center text-wrap">
          Pertanyaan
        </h5>
      </b-col>
      <b-col
        sm="12"
        xl="12"
        style="padding: 1.5%; margin-top: -5px"
        class="shadow text-wrap"
      >
        <b-col sm="12" xl="8" class="mt-2 shadow center bg-white rounded p-3">
          <div class="">
            <h5 class="text-center">
              Apakah Anda sudah memiliki usaha ?
            </h5>
          </div>
          <b-form-group label="" label-for="info_jakpreneur">
            <b-form-radio-group
              class="pt-2"
              v-model="model.punyaUsaha"
              :options="optionHaveUsaha"
              name="radio-usaha"
              v-validate="'required'"
              data-vv-name="haveUsaha"
              data-vv-as="Pertanyaan"
            ></b-form-radio-group>
            <div
              v-show="errors.has('info_jakpreneur')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('info_jakpreneur') }}
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="12" xl="8" class="mt-2 shadow center bg-white rounded p-3">
          <div class="">
            <h5 class="text-center">
              Apakah KTP Anda KTP DKI Jakarta?
            </h5>
          </div>
          <b-form-group label="" label-for="info_jakpreneur">
            <b-form-radio-group
              class="pt-2"
              v-model="model.ktp_jakarta"
              :options="optionKtp"
              @change="changePertanyaanKtp"
              name="radio-ktp"
              v-validate="'required'"
              data-vv-name="haveUsaha"
              data-vv-as="Pertanyaan"
            ></b-form-radio-group>
            <div
              v-show="errors.has('info_jakpreneur')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('info_jakpreneur') }}
            </div>
          </b-form-group>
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
        <b-col sm="12" xl="8" class="mt-2 shadow center bg-white rounded p-3">
          <div class="">
            <h5 class="text-center">
              Darimanakah anda mendapatkan informasi/sosialisasi tentang Jakpreneur ?
            </h5>
          </div>
          <b-form-group label="" label-for="info_jakpreneur">
            <v-select2
              id="info_jakpreneur"
              label="text"
              :class="`form-control ${
                errors.has('info_jakpreneur') ? 'is-invalid' : ''
              }`"
              class="style-chooser p-0 col text-white"
              required
              v-model="model.info_jakpreneur"
              :options="optionInfo"
              name="info_jakpreneur"
              v-validate="'required'"
              transition="none"
              data-vv-as="Info Jakpreneur"
            >
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.text }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">
                  {{ option.text }}
                </div>
              </template>
            </v-select2>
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
              <!-- <label class="text-danger">{{
                this.error.info_jakpreneur_other == ''
                  ? ''
                  : this.error.info_jakpreneur_other
              }}</label> -->
            </b-form-group>
          </div>
        </b-col>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'FormPertanyaan',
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
          value: 'Kabupaten Kepulauan Seribu',
          text: '12. Kabupaten Kepulauan Seribu',
        },
        { value: 'Sosial Media Jakpreneur', text: '13. Sosial Media Jakpreneur' },
        { value: 'Lainnya', text: '14. Lainnya' },
      ],
      loadingAlamat: false,
      acceptedFile: ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'],
    }
  },
  computed: {},
  watch: {
    'model.upload_domisili': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadDomisiliInput', 'Surat Domisili')
    },
  },
  async created() {},
  components: {},
  methods: {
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
    changePertanyaanKtp(arg) {
      if(arg == true) {
        this.model.provinsi = {
          id: 31,
          nama: 'DKI JAKARTA'
        }
      } else {
        this.model.provinsi = null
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
