<template>
  <div>
    <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
    <b-form @submit.stop.prevent="onSubmit">
      <b-row class="justify-content-center pendaftaran">
        <b-col xl="12">
          <b-card style="border: hidden">
            <WizardStepPra
              :steps="pages"
              :current-step="currentStep"
              ref="wizardStep"
            >
            </WizardStepPra>
            <keep-alive>
              <component
                :is="PesertaPraDaftar"
                :model="model"
                :selected-page="currentStep"
                :pages="pages"
                :page-name="pageName"
                :fieldErrors="fieldErrors"
                @nextPage="nextPage()"
                @goGaleriUsaha="goGaleriUsaha()"
              ></component>
            </keep-alive>

            <b-row slot="footer" class="mb-2">
              <b-col
                :class="isPopup ? 'text-center' : ''"
                style="
                  background: #f46a46;
                  padding: 2%;
                  margin-top: -15px;
                  margin-bottom: -15px;
                  border-radius: 1em;
                "
              >
                <span>
                  <template v-if="currentStep === 1">
                    <b-button
                      type="button"
                      class="float-left btn-rounded btn-sm"
                      size="md"
                      @click="homePage()"
                      style="
                        background-color: #fff !important;
                        color: #f46a46 !important;
                        border: 1px solid #f46a46 !important;
                      "
                      ><i class="fe fe-home"></i> Kembali</b-button
                    >
                     <b-button
                      type="button"
                      class="float-right btn-rounded btn-sm"
                      size="md"
                      style="
                        background-color: #fff !important;
                        color: #f46a46 !important;
                        border: 1px solid #f46a46 !important;
                      "
                      @click="nextPage()"
                      >Selanjutnya<i class="fe fe-chevron-right"></i
                    ></b-button>
                  </template>
                  <b-button
                    type="button"
                    class="float-left btn-rounded btn-sm"
                    v-else-if="currentStep === 99"
                    size="md"
                    @click="goPilihJenisUsaha()"
                    style="
                      background-color: #fff !important;
                      color: #f46a46 !important;
                      border: 1px solid #f46a46 !important;
                    "
                    >Kembali</b-button
                  >
                  <template v-else>
                    <b-button
                      type="button"
                      class="float-left mr-1 btn-rounded btn-sm"
                      v-if="currentStep !== firstStep"
                      size="md"
                      style="
                        background-color: #fff !important;
                        color: #f46a46 !important;
                        border: 1px solid #f46a46 !important;
                      "
                      @click="prevPage()"
                      ><i class="fe fe-chevron-left"></i> Sebelumnya</b-button
                    >
                    <b-button
                      type="button"
                      class="float-right btn-rounded btn-sm"
                      v-if="currentStep !== lastStep"
                      size="md"
                      style="
                        background-color: #fff !important;
                        color: #f46a46 !important;
                        border: 1px solid #f46a46 !important;
                      "
                      @click="nextPage()"
                      >Selanjutnya<i class="fe fe-chevron-right"></i
                    ></b-button>
                  </template>
                </span>
                <b-button
                  type="submit"
                  variant="success"
                  v-if="currentStep === lastStep"
                  size="md"
                  class="float-right mr-1 btn-rounded btn-sm"
                  :disabled="loading"
                  >Simpan</b-button
                >
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </b-form>
  </div>
</template>

<script>
import PesertaPraDaftar from '../form/FormPraDaftar'
import WizardStepPra from '../V2/WizardStepPra'

export default {
  name: 'PraPendaftaranForm',
  components: {
    WizardStepPra,
    PesertaPraDaftar,
  },
  props: {
    isPopup: {
      type: Boolean,
      default: false,
    },
    model: {
      type: Object,
      default: () => {},
    },
    fieldErrors: {
      type: Object,
      default: () => {},
    },
  },
  provide() {
    return {
      ['getParentValidator']: this.$validator,
    }
  },
  data() {
    return {
      resetError: this.fieldErrors,
      loading: false,
      PesertaPraDaftar: PesertaPraDaftar,
      currentStep: 1,
      pageName: 'Peserta',
      modelName: 'peserta_pendaftaran',
      resourceRoute: 'peserta-pendaftaran',
      // listPath: '/peserta-pendaftaran',
      pages: [
        {
          id: 1,
          title: 'Info Jakpreneur',
          icon: 'fe-user',
        },
        {
          id: 2,
          title: 'Form Pertanyaan',
          icon: 'fe-book',
        },
        // {
        //   id: 3,
        //   title: 'Galeri Jenis Usaha',
        //   icon: 'fe-book',
        // },
        {
          id: 3,
          title: 'Pilih Jenis Usaha',
          icon: 'fe-trending-up',
        },
        {
          id: 4,
          title: 'Pilih SKPD Pengampu',
          icon: 'fe-book-open',
        },
        {
          id: 5,
          title: 'Pilih Wilayah Pendamping',
          icon: 'fe-book-open',
        },
      ],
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
  methods: {
    validationStepPertanyaan() {
      if (this.model.punyaUsaha === null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Silakan jawab pertanyaan mempunyai usaha terlebih dahulu',
        })
        return false
      }
      if (this.model.ktp_jakarta === null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Silakan jawab pertanyaan KTP DKI Jakarta atau bukan terlebih dahulu',
        })
        return false
      }

      if (!this.model.ktp_jakarta && this.model.upload_domisili == null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Silakan upload surat keterangan domisili terlebih dahulu',
        })
        return false
      }

      if (this.model.info_jakpreneur === null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Pilih info tentang Jakpreneur terlebih dahulu',
        })
        return false
      }
      // if (
      //   this.model.info_jakpreneur.value === 'Lainnya' &&
      //   (this.model.info_jakpreneur_other === null ||
      //     this.model.info_jakpreneur_other === '')
      // ) {
      //   this.$app.swal({
      //     type: 'error',
      //     title: 'Periksa Kembali',
      //     text: 'Info Lainnya mohon diisi',
      //   })
      //   return false
      // }
      return true
    },
    validationStepJenisUsaha() {
      if (this.model.jenis_usaha.length == 0) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Pilih Jenis Usaha terlebih dahulu',
        })
        return false
      }
      return true
    },
    validationStepSkpdPengampu() {
      if (this.model.skpd_pengampu === null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Pilih SKPD Pengampu terlebih dahulu',
        })
        return false
      }
      return true
    },
    validationStepLokasiUsaha() {
      if (this.model.skpd_pengampu === null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Pilih SKPD Pengampu terlebih dahulu',
        })
        return false
      }
      return true
    },
    validationStepWilayahPendamping() {
      if (this.model.wilayah_pendamping.kabupaten === null) {
        this.$app.swal({
          type: 'error',
          title: 'Periksa Kembali',
          text: 'Pilih Lokasi Usaha terlebih dahulu',
        })
        return false
      }
      return true
    },
    async nextPage() {
      if(this.currentStep === 2) {
        if (!this.validationStepPertanyaan()) {
          return
        }
      }
      if(this.currentStep === 3) {
        if (!this.validationStepJenisUsaha()) {
          return
        }
      }
      if(this.currentStep === 4) {
        if (!this.validationStepSkpdPengampu()) {
          return
        }
      }
      const vm = this
      let error = vm.$validator.validate()
      error.then((result) => {
        if (result) {
          if (vm.currentStep) {
            // vm.currentStep = vm.lastStep
            vm.currentStep = vm.currentStep + 1
            const name = _.filter(vm.pages, ['id', vm.currentStep]).pop()
            vm.pageName = name.title
          }
        }
      })
    },
    async prevPage() {
      if (this.currentStep != this.firstStep) {
        this.currentStep = this.currentStep - 1
        const name = await _.filter(this.pages, ['id', this.currentStep]).pop()
        this.pageName = name.title
      }
    },
    feedback(name) {
      if (this.state(name)) {
        return this.validation.errors[name][0]
      }
    },
    state(name) {
      return this.validation.errors !== undefined &&
        this.validation.errors.hasOwnProperty(name)
        ? 'invalid'
        : null
    },
    async onSubmit() {
      // console.log(this.model)
      if (!this.validationStepWilayahPendamping()) {
        return
      }
      this.$emit('close')
    },
    homePage() {
      this.$router.push('/')
    },
    goGaleriUsaha() {
      this.currentStep = 99
    },
    goPilihJenisUsaha() {
      this.currentStep = 3
    }
  },
}
</script>

<style>
@media (max-width: 734px) {
  .tooltip {
    display: none;
  }
  .tooltip-arrow {
    display: none;
  }
}
</style>
<style lang="scss">
#kelompok_sasaran {
  label {
    cursor: pointer;
  }
}

.wizard {
  .wizard-item {
    padding: 2rem;
  }
}

#pendaftaran-peserta {
  @media (min-width: 1280px) {
    .modal-xl {
      max-width: 1140px !important;
    }
  }
  // @media (min-width: 576px) {
  //   padding-left: 0 !important;
  //   .modal-dialog {
  //     max-width: 550px;
  //   }
  // }
}

.btn-login {
  // box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
  // background-color: rgba(var(--brand-color),1) !important;
  // border: 1px solid rgba(var(--brand-color),1) !important;
  // color: #ffffff !important;
  color: rgba(var(--brand-color), 1) !important;
  background-color: #fff !important;
  border: 1px solid rgba(var(--brand-color), 1) !important;
}
</style>
