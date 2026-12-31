<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-form @submit.prevent="onSubmit">
      <b-row class="justify-content-center pendaftaran">
        <b-col xl="12">
          <b-card>
            <div class="">
              <h4 class="card-title h4" slot="header">Silahkan lengkapi isian form untuk mendapatkan program-program menarik dari kita</h4>

              <b-button
                pill
                size="sm"
                class="float-right"
                style=" margin-top: -5% !important; "
                variant="danger"
                v-b-tooltip.hover.left
                @click="handleLogout"
                title="Logout"><i class="fe fe-log-out"></i></b-button>
            </div>

            <div class="text-center h4">
              {{ model.kelompok_sasaran ? model.kelompok_sasaran.nama : null }}
            </div>
            <div class="mt-0 text-center" v-if="model.kelompok_sasaran && model.kelompok_sasaran.id == 2">
              <small class="jakpreneur-color w-50">
                Peserta Wirausaha Pemula diwajibkan mengikuti pelatihan terlebih dahulu
              </small>
            </div>
            <!-- <div class="h3 text-center">
              Pilih harapan bergabung?
            </div>
            <b-form-group label-for="kelompok_sasaran" class="text-center">
              <b-form-radio-group
                id="kelompok_sasaran"
                v-model="model.kelompok_sasaran"
                name="kelompok_sasaran"
                size="sm"
                required
                buttons
                button-variant="outline-info"
              >
                <b-form-radio
                  v-for="ks in kelompokSasaran"
                  :key="ks.id"
                  :value="ks"
                >{{ ks.nama }}</b-form-radio>
              </b-form-radio-group>
              <div class="mt-2" v-if="model.kelompok_sasaran">
                <small class="text-muted w-50">
                  {{ model.kelompok_sasaran ? model.kelompok_sasaran.keterangan : null }}
                </small>
              </div>
            </b-form-group> -->
            <WizardStep
              :steps="pages"
              :current-step="currentStep"
              ref="wizardStep"
            >
            </WizardStep>
            <keep-alive>
              <component
                v-if="model.kelompok_sasaran"
                :is="harapanBergabung"
                :model="model"
                :selected-page="currentStep"
                :pages="pages"
                :page-name="pageName"
                @have-usaha="haveUsaha"
              ></component>
            </keep-alive>
            <b-form-group
              label-for="pernyataan"
              v-if="currentStep == lastStep || !model.is_have_usaha"
              style="margin-bottom: 4rem;"
              :label-cols="3"
            >
              <template slot="label">
                Surat Pernyataan
                <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
              </template>
              <b-form-checkbox
                id="pernyataan"
                v-model="model.pernyataan"
                size="lg"
                value="accepted"
                unchecked-value="not_accepted"
              >
                <p style="font-size:1rem">Dengan ini menyatakan kesungguhan untuk mengikuti program pengembangan kewirausahaan terpadu dan memiliki rencana membuka usaha.</p>
              </b-form-checkbox>
            </b-form-group>
            <p
              v-if="currentStep == lastStep"
            >
              <ins>
                <strong>
                  <em>
                    <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge> Isian tersebut harus diisi / dipilih / dicentang!
                  </em>
                </strong>
              </ins>
            </p>
            <b-row slot="footer">
              <b-col v-if="!isPopup">
                <b-button
                  to="/peserta-pendaftaran"
                  exact
                  class="float-right"
                  variant="danger"
                  size="md"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col :class="isPopup ? 'text-center' : ''">
                <span v-if="model.is_have_usaha">
                  <b-button
                    type="button"
                    variant="success"
                    class="float-left mr-1"
                    v-if="model.is_have_usaha && currentStep !== firstStep"
                    size="md"
                    @click="prevPage()"
                  ><i class="fe fe-chevron-left"></i> Sebelumnya</b-button>
                  <b-button
                    type="button"
                    variant="success"
                    class="float-right mr-1"
                    v-if="model.is_have_usaha && currentStep !== lastStep"
                    size="md"
                    @click="nextPage()"
                  >Selanjutnya <i class="fe fe-chevron-right"></i></b-button>
                </span>
                <b-button
                  @click="onSubmit()"
                  type="button"
                  variant="success"
                  v-if="!model.is_have_usaha || currentStep === lastStep"
                  size="md"
                  class="float-right"
                  :disabled="loading"
                >Simpan</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </b-form>
  </div>
</template>

<script>
// import ProfilMencariKerja from '../parts/ProfilMencariKerja'
// import ProfilMulaiUsaha from '../parts/ProfilMulaiUsaha'
// import ProfilMeningkatkanUsaha from '../parts/ProfilMeningkatkanUsahaV2'
import HarapanBergabung from '../parts/HarapanBergabung'
import WizardStep from '../../components/Plugins/stepper/WizardStep'
import { Validator } from 'vee-validate'

export default {
  name: 'PendaftaranForm',
  components: {
    // ProfilMencariKerja,
    // ProfilMeningkatkanUsaha,
    HarapanBergabung,
    WizardStep,
  },
  props: {
    isPopup: {
      type: Boolean,
      default: false
    }
  },
  provide() {
    return {
      ["getParentValidator"]: this.$validator,
    }
  },
  data() {
    return {
      loading: false,
      harapanBergabung: HarapanBergabung,
      loadPelatihan: false,
      kelompokSasaran: [],
      pelatihans: [],
      currentStep: 1,
      pageName: 'Peserta',
      modelName: 'peserta_pendaftaran',
      resourceRoute: 'peserta-pendaftaran',
      // listPath: '/peserta-pendaftaran',
      listPath: '/peserta/beranda', //arahkan ke beranda setelah daftar kelompok sasaran
      pages: [
        {
          id: 1,
          title: 'Peserta',
          icon: 'fe-user'
        },
        {
          id: 2,
          title: 'Profil Usaha',
          icon: 'fe-book'
        },
        {
          id: 3,
          title: 'Data Usaha',
          icon: 'fe-trending-up'
        },
        {
          id: 4,
          title: 'Katalog Produk',
          icon: 'fe-book-open'
        },
      ],
      memilikiUsahaOpt: [
        {val: true, name: 'Ya'},
        {val: false, name: 'Tidak'}
      ],
      model: {
        kelompok_sasaran: null,
        pelatihan: null,
        antrian: null,
        npwp: null,
        pernyataan: 'not_accepted',
        punya_usaha: true,
        jenis_usaha: null,
        is_have_usaha: false,
        haveOmset: false,
        haveAsset: false,
        haveTenagaKerja: false,
        profil_usaha: {
          id: null,
          slug_path: null,
          peserta_id: null,
          nama_usaha: null,
          jenis_usaha: null,
          email: null,
          ponsel: null,
          websites: [
            { id: null, jenis: null, url: null}
          ],
          mulai_beroperasi: null,
          keterangan: null,
          alamat_usaha: null,
          kelurahan: null,
          kabupaten: null,
          kecamatan: null,
          provinsi: null,
          no_rt: null,
          no_rw: null,
          geotagging: null,
          bantuans: null,
          bantuan: null,
          bantuan_desc: null,
          alamat_rumah:false
        },
        katalog_usaha: {
          id: null,
          peserta_id: null,
          peserta_kelompok_sasaran_id: null,
          profil_usaha_id: null,
          nama_produk: null,
          foto_produk: [
            {id: null, file: null},
            {id: null, file: null},
            {id: null, file: null},
            {id: null, file: null},
            {id: null, file: null}
          ],
          images: [],
          harga_min: 0,
          keterangan: null,
          status: true,
          diskon:false,
          fielddiskon: 0,
          harga_diskon: 0
        },
      },
      images: [],
    }
  },
  computed: {
    firstStep: function() {
      return _.first(this.pages).id
    },
    lastStep: function() {
      return _.last(this.pages).id
    },
    doneStep: function() {
      return _.last(this.pages).id
    },
    selectedTahapans: function() {
      if (this.pagesS === null) return []
      let items = this.pagesS.map(
        item => {
          return {
            id: item.id,
            title: item.title,
            icon: item.icon
          }
        }
      )
      return items
    },
    kuotaKosong: function() {
      //jika user belum memilih pelatihan maka asumsi kuota ada agar tidak tampil cek ikut antrian
      let ada =
        this.model.pelatihan === null ||
        this.model.pelatihan.sisa_kuota_aktif > 0
      return !ada
    },
  },
  watch: {
    'model.kelompok_sasaran': function(vnew, vold) {
      this.model.pelatihan = null
      this.pelatihans = []
    },
    'pages': function(vnew, vold) {
      this.pages = vnew
    }
  },
  async created() {
    this.currentStep = 1
    this.fetchData()
    this.pagesTemp = this.pages
  },
  methods: {
    haveUsaha(variable) {
      this.model.is_have_usaha = variable
      this.$refs.wizardStep.haveUsaha(variable)
      this.model.kelompok_sasaran = variable ? this.filterKs(3) : this.filterKs(2)
    },
    filterKs(ks) {
      return _.filter(this.kelompokSasaran, {'id': ks}).pop()
    },
    async nextPage() {
      const vm = this
      let error = vm.$validator.validateAll()
      error.then(result => {
        if(result) {
          if(vm.currentStep) {
            // vm.currentStep = vm.lastStep
            vm.currentStep = vm.currentStep+1
            const name = _.filter(vm.pages, ['id', vm.currentStep]).pop();
            vm.pageName = name.title
          }
        }
      })
    },
    async prevPage() {
      if(this.currentStep != this.firstStep) {
        this.currentStep = this.currentStep-1
        const name = await _.filter(this.pages, ['id', this.currentStep]).pop();
        this.pageName = name.title
      }
    },
    async fetchData() {
      this.loading = true

      let { data } = await this.$http.get(
        this.$app.route(`api.kelompok-sasaran.all`)
      )

      this.kelompokSasaran = data

      const selected = _.filter(data, { 'id': 2 });
      this.model.kelompok_sasaran = selected.pop()

      this.loading = false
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
      const vm = this
      this.images = this.model.katalog_usaha.foto_produk
      this.model.profil_usaha.bantuan = _.map(this.model.profil_usaha.bantuans, 'id').join(',')
      let error = vm.$validator.validateAll()
      error.then(async result => {
        if(result) {
          if (this.model.pernyataan == 'not_accepted'){
            this.$app.alert.info('Silahkan centang (√) pada kolom yang disediakan untuk mendapat program-program menarik Jakprenur')
            return false
          }

          //@fix filter post model berdasarkan kelompok sasaran yg dipilih biar gak poluted
          this.loading = true
          let router = this.$router
          let action = this.$app.route(`admin.${this.resourceRoute}.store`)
          let formData = this.$app.objectToFormData(this.model)

          if(this.images) {
            this.images.forEach((data) => {
              if(data.id !== null) {
                formData.append('katalog_usaha[foto_produk][][file]', this.images[data.id].file.output, this.images[data.id].file.output.name)
              }
            })
          }

          try {
            let { data } = await this.$http.post(action, formData)
            this.loading = false

            this.$app.noty[data.status](data.message)
            if (this.listPath) {
              router.push(this.listPath)
              location.reload();
            }
          } catch (e) {
            this.loading = false

            if (typeof e == 'undefined') return
            if (this.isEmptyObject(e.response)) return

            // Validation errors
            if (e.response.status === 422) {
              this.validation = e.response.data
              return
            }

            this.$app.errorAlert(e)
          }
        }
      })

    },
    onSearchPelatihan(search, loading) {
      // if (search && search.length > 2){
      setTimeout(() => {
        loading(true)
        this.searchPelatihan(loading, search, this)
      }, 500)
      // }
    },
    searchPelatihan: _.debounce((loading, search, vm) => {
      vm.loadPelatihan = true
      vm.$http
        .get(
          vm.$app.route(`admin.peserta-pelatihan.kelompok_pelatihan`, {
            pks: vm.model.kelompok_sasaran.slug_path,
            q: search
          })
        )
        .then(res => {
          // vm.pelatihans = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.pelatihans = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadPelatihan = false
        })
    }, 350),
    startSearchPelatihan() {
      if (this.pelatihans.length > 0) return
      this.onSearchPelatihan('', () => {})
    },
    async handleLogout() {
      let result = await this.$app.swal({
        title: 'Apakah Anda yakin ingin keluar?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#cd201f',
        confirmButtonText: 'Ya, Logout'
      })
      if (result.value) {
        return window.location.replace(this.$app.route('auth.admin.logout'));
      }
    },

  }
}
</script>

<style>
@media (max-width: 734px){
  .tooltip{
    display: none;
  }
  .tooltip-arrow{
    display: none;
  }
}
</style>
<style lang="scss">
  #kelompok_sasaran {
    label {
      cursor: pointer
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
</style>
