<template>
  <div v-if="model">

    <h4>Dokumen Tambahan</h4>

    <div>
        <template v-if="!isDki">
          <hr>
          <b-form-group
            label="Upload KTP **"
            label-for="upload_ktp"
          >
            <b-form-file
              id="upload_ktp"
              name="upload_ktp"
              ref="uploadKtpInput"
              accept="application/pdf, image/jpeg, image/png, image/gif"
              placeholder="Foto atau File PDF"
              v-model="model.upload_ktp"
              v-validate="'required|size:1024'"
              data-vv-name="upload_ktp"
              data-vv-as="KTP"
              required
              :class="{'is-invalid': errors.has('upload_ktp')}"
            ></b-form-file>
            <div
              v-show="errors.has('upload_ktp')"
              class="error-feedback"
              v-cloak
            >{{ errors.first('upload_ktp') }}</div>
          </b-form-group>
          <b-form-group
            label="Upload KK **"
            label-for="upload_kk"
          >
            <b-form-file
              id="upload_kk"
              name="upload_kk"
              ref="uploadKkInput"
              accept="application/pdf, image/jpeg, image/png, image/gif"
              placeholder="Foto atau File PDF"
              v-model="model.upload_kk"
              v-validate="'required|size:1024'"
              data-vv-name="upload_kk"
              data-vv-as="Kartu Keluarga"
              required
              :class="{'is-invalid': errors.has('upload_kk')}"
            ></b-form-file>
            <div
              v-show="errors.has('upload_kk')"
              class="error-feedback"
              v-cloak
            >{{ errors.first('upload_kk') }}</div>
          </b-form-group>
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
            ** Masing-masing file yang diperbolehkan hanya PDF dan gambar dengan ukuran maksimum 1MB.
          </div>
        </template>

        <template v-if="!isDki">
          <hr>
          <h4 class="mt-4 mb-2">
            <i class="fe fe-book-open mr-1"></i>SKPD yang anda minati
          </h4>
          <b-form-group
            label-for="skpd_id"
          >
            <div v-if="dipilihSkpd">
              <b-card class="skpd-selected">
                <div class="info-skpd">
                  <p class="label-skpd">
                    <span v-text="skpd.nama"></span>
                  </p>
                  <span
                    class="more-detail"
                    v-b-toggle.collapse-1
                  >
                    <i class="fe fe-chevrons-right mr-1"></i>
                    Informasi Detil Tentang SKPD
                  </span>
                </div>
                <b-collapse
                  id="collapse-1"
                  class="mt-2 detail-skpd"
                >
                  <div class="p-2">
                    <h5 class="mb-0">
                      <i class="fe fe-map-pin mr-1"></i>Lokasi
                    </h5>
                    <p>
                      <span v-if="skpd.alamat" v-text="skpd.alamat"></span>
                      <template v-else>
                        -
                      </template>
                    </p>
                    <h5 class="mb-0">
                      <i class="fe fe-align-justify mr-1"></i>
                      Deskripsi SKPD
                    </h5>
                    <p>
                      <span v-html="skpd.description"></span>
                    </p>
                    <h5 class="mb-0">
                      <i class="fe fe-book mr-1"></i>Program yang di jalankan
                    </h5>
                    <p class="mb-0">
                      <span v-html="skpd.program"></span>
                    </p>
                  </div>
                </b-collapse>
              </b-card>
            </div>

            <div class="mt-1">
              <b-input
                class="hide-me"
                v-model="model.skpd_id"
                :required="!model.ktp_jakarta"
                v-validate="'required'"
                data-vv-name="skpd_id"
                data-vv-as="SKPD"
                :class="{'is-invalid': errors.has('skpd_id')}"
              ></b-input>
              <div
                v-show="errors.has('skpd_id')"
                class="invalid-feedback"
                v-cloak
              >{{ errors.first('skpd_id') }}</div>
              <b-button
                size="sm"
                v-b-modal.modal-skpd-pendaftaran
                class="choose-skpd ripple"
                id="btnPilihSkpd"
                ref="btnPilihSkpd">
                <i class="fe fe-check-circle ml-2"></i>
                Pilih SKPD
              </b-button>
              <b-modal
                id="modal-skpd-pendaftaran"
                size="lg"
                title="Pilih SKPD yang diminati"
                cancel-variant="light"
                ok-variant="success"
                ok-title="Pilih SKPD"
                @ok="handlePilihSkpdOk"
              >
                <div>
                  <selector-skpd @pilih="pilih" @dipilih="dipilih" @onDoubleClick="onDoubleClick"></selector-skpd>
                </div>
              </b-modal>
            </div>
          </b-form-group>
        </template>
      </div>

      <b-form-group>
        <vue-recaptcha
          v-if="showRecaptcha"
          ref="recaptcha"
          @verify="onVerify"
          @expired="onExpired"
          :sitekey="sitekey"
        ></vue-recaptcha>
      </b-form-group>


  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormAkun',
  mixins: [form],
  inject: ["getParentValidator"],
  props: {
    peserta: {
      type: String,
      default: null
    },
    id: {
      type: String,
      default: null
    },
    colLabel: {
      type: [Number, String],
      default: 3
    },
    model: {
      type: Object,
      default: () => {}
    },
    profilPeserta: {
      type: Object,
      default: () => {}
    },
  },
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      loadingReference: false,
      showRecaptcha: false,
      data: {
        pelatihan: null,  //ini diperlukan untuk mengatasi reset model onChange event
      },
      acceptedFile: ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'],
      selectedPelatihan: null,
      selectedJenisUsaha: null,
      decimalLength: 0,
      dataSkpd: [],
      jenisUsaha: [],
      jenisPerizinan: [],
      showSelectorSkpd: false,
      selectedSkpd: null,
      haveUsaha: false,
      skpd: null,
      optionHaveUsaha: [
        { value: true, text: 'Punya' },
        { value: false, text: 'Tidak' }
      ],
      optionTahapan: [
        { value: 4, text: 'PERIJINAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' }
      ],
      optionTahapanDki: [
        { value: 2, text: 'PELATIHAN' },
        { value: 3, text: 'PENDAMPINGAN' },
        { value: 4, text: 'PERIJINAN' },
        { value: 5, text: 'PEMASARAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' }
      ],
      skpdId: null
    }
  },
  computed: {
    dipilihSkpd() {
      return this.skpd !== null
    },
    isDki() {
      if(!this.model.provinsi) return true
      let status = this.model.provinsi['id'] == 31 ? true : false
      this.model.ktp_jakarta = status
      // this.statusDki = status
      return status
    }
  },
  watch: {
    'model.upload_ktp': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadKtpInput', 'KTP')
    },
    'model.upload_kk': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadKkInput', 'Kartu Keluarga')
    },
    'model.upload_domisili': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadDomisiliInput', 'Surat Domisili')
    },
  },
  async created() {

  },
  methods: {
    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if(!isValid) return false

      this.loading = true
      this.$emit('loading', true)
      this.model.identitas_pengusaha.bantuan = _.map(this.model.identitas_pengusaha.bantuans, 'id').join(',')


    },


    async handleFileChange(e) {
      this.$validator.validate().then(success => {
        // Do something!
      })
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
    handlePilihSkpdOk(event) {
      this.model.skpd_id = this.selectedSkpd.id
      this.skpd = this.selectedSkpd
    },
    dipilih(item) {
      this.model.skpd_id = item.id
      this.skpd = item
    },
    onDoubleClick() {
      this.$nextTick(() => {
        this.$bvModal.hide('modal-skpd-pendaftaran')
      })
    },
    pilih(item) {
      this.selectedSkpd = item
    },

  }
}
</script>

<style>

</style>
