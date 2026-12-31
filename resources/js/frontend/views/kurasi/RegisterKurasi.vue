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
            <profil-usaha
              :model="model"
              class="mt-n5"
              :pages="pages"
            ></profil-usaha>
          </template>
          <template v-if="currentStep == 3">
            <template>
    <div>
      <div class="ml-n1 mt-5 h4 mb-2 brand-color"><i class="fe fe-help-circle mr-1"></i>Pertanyaan Data Produk Usaha</div>
      <b-row class="px-3 mb-3">
        <b-col sm="6" xl="12" class="mt-2 bg-white rounded px-0 py-2">
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group
              label="Masukkan Produk / Merk Anda"
              label-class="mt-1 font-weight-bold"
              class="mb-4"
              label-for="nama"
            >
              <b-form-input
                id="nama_produk"
                type="text"
                v-model="model.nama_produk"
                v-validate="'required'"
                name="nama_produk"
                data-vv-name="nama_produk"
                data-vv-as="Nama Produk"
                class="text-uppercase"
              >
              </b-form-input>
              <div v-show="errors.has('nama_produk')" class="invalid-feedback" v-cloak>
                {{ errors.first('nama_produk') }}
              </div>
            </b-form-group>
            </b-col>
            
  
  
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
              <b-form-group
                label="Masukkan Deskripsi Produk Anda"
                label-class="mt-1 font-weight-bold"
                class="mb-4"
              >
                <b-form-input
                  v-validate="'required'"
                  data-vv-name="deskripsi_produk"
                  data-vv-as="Deskripsi Produk"
                  data-vv-delay="900"
                  id="deskripsi_produk"
                  v-model="model.deskripsi_produk"
                  :class="{'is-invalid': errors.has('deskripsi_produk')}"
                  required></b-form-input>
                <div
                  v-show="errors.has('deskripsi_produk')"
                  class="invalid-feedback"
                  v-cloak>{{ errors.first('deskripsi_produk') }}</div>
              </b-form-group>
            </b-col>
            <b-col sm="12" xl="6" class="mt-2 bg-white rounded px-0 py-2">
              <b-form-group
                label="Masukkan Harga Produk Anda"
                label-class="mt-1 font-weight-bold"
                class="mb-4"
              >
              <currency-input
                class="form-control"
                required
                :decimal-length="0"
                v-model="model.harga_produk"
                autocomplete="off"
                currency="IDR"
                locale="id"
              >
              </currency-input>
                <div
                  v-show="errors.has('harga_produk')"
                  class="invalid-feedback"
                  v-cloak>{{ errors.first('harga_produk') }}</div>
              </b-form-group>
            </b-col>
            <b-col sm="3" xl="3" class="mt-2 bg-white rounded px-0 py-2">
                <b-form-group
              label="Foto Produk"
              label-for="foto_produk"
              :label-cols="3"
            >
              <b-input class="hide-me" :required="!imagePreview"></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="1 / 1"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <small class="text-muted">Rasio gambar 1 : 1</small>
            </b-form-group>
            </b-col>
        </b-col>
      </b-row>
    </div>
  </template>
          </template>
  
          
          <form
      @submit.prevent="onSave"
      enctype="multipart/form-data"
      :novalidate="true"
      class="sertifikasi-form">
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
              type="submit"
              class="btn-rounded btn-sm btn-finish"
              v-if="currentStep === lastStep"
              size="md"
              variant="jakpreneur"
            >Daftar</b-button>
          </div>
        </form>
          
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

      </b-modal>
    </div>
  </template>
  
  <script>
  import ImageCropper from '@/backend/components/ImageCropper'
  import WizardStep from '@/backend/components/Plugins/stepper/WizardStepNew'
  import InfoUmum from '@/frontend/views/kurasi/ProfilPeserta.vue'
  import ProfilUsaha from '@/frontend/views/kurasi/ProfilUsaha.vue'
  //import ProdukUsaha from '@/frontend/views/kurasi/ProdukUsaha.vue'
  import moment from 'moment'
  
  export default {
    name: 'Register',
    components: {
      WizardStep,
      InfoUmum,
      ProfilUsaha,
      ImageCropper,
    },
    provide() {
      return {
        ["getParentValidator"]: this.$validator,
      }
    },
    data() {
      return {
        selectedComponent: 'ProfilUsaha',
        pages: [
          {
            id: 1,
            title: '1. Profil Peserta',
            icon: 'fe-help-circle'
          },
          {
            id: 2,
            title: '2. Profil Usaha',
            icon: 'fe-book'
          },
          {
            id: 3,
            title: '3. Produk Usaha',
            icon: 'fe-grid'
          },
        ],
        selectKabupatenLoading: false,
        selectKecamatanLoading: false,
        selectKelurahanLoading: false,
        dataKabupaten: [],
        dataKecamatan: [],
        dataKelurahan: [],
        image: null,
        imagePreview: null,
        foto_produk: null,
        model: {
            //profil peserta
          nama : null,
          nik:null,
          kk:null,
          ponsel : null,
          instagram : null,
          jenis_kelamin:null,
          provinsi:31,
          kabupaten:null,
          kecamatan:null,
          kelurahan:null,
          alamat:null,
            // profil usaha
          jenis_usaha:null,
          nib:null,
          nama_lengkap_usaha:null,
          komersil:null,
          modal_usaha:null,
          kabupaten_usaha:null,
          kecamatan_usaha:null,
          kelurahan_usaha:null,
          alamat_usaha:null,
            // produk usaha
          nama_produk:null,
          deskripsi_produk: null,
          harga_produk: null,
          foto_produk:null,
          has_foto_produk:null,
          foto_prodak:null,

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
    watch: {
        image: function(n, o) {
            if (n) {
                this.imagePreview = n.inputURL
            }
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
    created() {
        this.onModelChanged()
        this.imagePreview = '/images/placeholder-landscape.png'
    },
    methods: {
    async onProcess(result) {
      this.image = result
    },
    onModelChanged() {
      this.imagePreview = this.model.has_foto_produk
        ? this.model.foto_produk
        : '/images/placeholder-landscape.png'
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
      
     
      //Process register to BE
      async onSave() {
        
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

        let frm = new FormData()
        
        let formData = vm.$app.objectToFormData(vm.model, frm)
        formData.append('data', vm.data)
        if (this.image) {
        formData.append(
          'foto_produk',
          this.image.output,
          this.image.output.name
        )
      }
        let { data } = await vm.$http
          .post(vm.$app.route('api.registrasi.register_kurasi'), formData)
          .catch((error) => {
            vm.register.status = 'error'
          })
          .finally(() => {
            vm.loading = false
            vm.register.loading = false
          })

          this.$app.swal({
            type: data.type,
            title: data.title,
            text: data.message  
            })
           // return this.$router.push('/')
        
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
  <style lang="scss">
  .image-preview {
    border-radius: 0.35rem;
    margin: 0.7rem 0;
    width: 200px;
    height: auto;
    transition: ease-in-out 0.3s;
    img {
      border-radius: 0.35rem;
      width: 350px;
      height: auto;
      &.image-cover {
        object-fit: cover;
        object-position: right top;
      }
    }
  }
  </style>
  