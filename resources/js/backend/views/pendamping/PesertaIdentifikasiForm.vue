<template>
  <div>
    <b-card>
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-form @submit.prevent="onSubmit">
        <div>
          <WizardStep
            :steps="pages"
            :current-step="currentStep"
            ref="wizardStep"
          >
          </WizardStep>
          <keep-alive>
            <component
              :is="peserta"
              :model="model"
              :selected-page="currentStep"
              :pages="pages"
              :page-name="pageName"
            ></component>
          </keep-alive>
          <b-row slot="footer">
            <b-col>
              <span>
                <b-button
                  type="button"
                  variant="success"
                  class="float-left mr-1"
                  v-if="currentStep !== firstStep"
                  size="md"
                  @click="prevPage()"
                ><i class="fe fe-chevron-left"></i> Sebelumnya</b-button>
                <b-button
                  type="button"
                  variant="success"
                  class="float-right mr-1"
                  v-if="currentStep !== lastStep"
                  size="md"
                  @click="nextPage()"
                >Selanjutnya <i class="fe fe-chevron-right"></i></b-button>
              </span>
              <b-button
                @click="onSubmit()"
                type="button"
                variant="success"
                v-if="currentStep === lastStep"
                size="md"
                class="float-right"
                :disabled="loading"
              >Simpan</b-button>
            </b-col>
          </b-row>
        </div>
      </b-form>
    </b-card>
  </div>
</template>

<script>
import ProfilPeserta from '../parts/ProfilIdentifikasi'
import WizardStep from '../../components/Plugins/stepper/WizardStep'

  export default {
    name: 'PesertaIdentifikasiForm',
    components: {
      WizardStep,
      ProfilPeserta
    },
    provide() {
      return {
        ["getParentValidator"]: this.$validator,
      }
    },
    data() {
      return {
        loading: false,
        peserta: ProfilPeserta,
        currentStep: 1,
        pageName: 'Peserta',
        modelName: 'lihat_peserta',
        resourceRoute: 'peserta-identifikasi',
        listPath: '/identifikasi-peserta',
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
            title: 'Pangsa Pasar',
            icon: 'fe-trending-up'
          },
          {
            id: 4,
            title: 'Kesimpulan dan Saran',
            icon: 'fe-book-open'
          },
        ],
        model: {
          profil_usahas: {},
          identifikasiPeserta: {
            pendamping: {
              id: null,
              nama: null
            },
            tgl_lahir: {},
            nama: null,
            nik: null,
            pendidikan: null,
            ponsel: null,
            email: null,
            skpd: {
              nama: null
            },
            alamat: null,
            no_rt: null,
            no_rw: null,
            kelurahan: null,
            kecamatan: null,
            kabupaten: null,
            id: null,
            slug_path: null,
          },
          profil_usaha: {
            usaha_operasional: null,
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
            alamat_usaha: null,
            kelurahan: null,
            kabupaten: null,
            kecamatan: null,
            provinsi: null,
            no_rt: null,
            no_rw: null,
            alamat_rumah:false,
            operasional_usaha:null,
          },
          pangsa_pasar: {
            jk_pangsa_pasar: null,
            usia_pangsa_pasar: null,
            ekomoni_pangsa_pasar: null,
            belum_punya_izin: null,
            izin_edar_produk: null,
            laporan_keuangan: null,
            laporan_keuangan_digunakan: null,
            laporan_keuangan_digunakan_lainnya: null,
            regist_eorder: null,
            akun_eorder: null,
            jml_produk_eorder: null,
            join_kios: null,
            alamat_kios: null,
            fasilitas: null,
            detail_fasilitas: null,
            pemodalan: null,
            nama_pemodalan: null,
            nama_pemodalan_lainnya: null,
            jumlah_dana: null,
            platform_tambahan: null,
            peralatan_usaha: null,
            peralatan_usaha_lainnya: null,
          },
          kesimpulan_saran: {
            kesimpulan: null,
            kesimpulan_lainnya: null,
            rekomen_pelatihan: null,
            rekomen_pelatihans: null,
            rekomen_pelatihan_lainnya: null,
            rekomen_perizinan: null,
            rekomen_perizinans: null,
            rekomen_perizinan_lainnya: null,
            rekomen_pemasaran: null,
            pelaporan_keuangan: null,
            saran_pemodalan: null,
            saran_pemodalans: null,
            saran_pemodalan_lainnya: null,
            use_app_pkt: null,
            open_app_pkt: null,
            kendala: null,
            kendala_pengoprasian: null,
            saran_pengembangan_app: null,
          },
        },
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
    },
    watch: {
      'pages': function(vnew, vold) {
        this.pages = vnew
      }
    },
    async created() {
      this.currentStep = 1
      await this.fetchData()
      // await this.getProfilUsaha()
      this.pagesTemp = this.pages
    },
    methods: {
      async nextPage() {
        const vm = this
        let error = vm.$validator.validateAll()
        error.then(result => {
          if(result) {
            if(vm.currentStep) {
              // if (this.profil_usahas.id == null) {
              //   vm.currentStep = vm.currentStep+2
              // } else {
              //   vm.currentStep = vm.currentStep+1
              // }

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
      async fetchData() {
        this.loading = true

        try {
          let { data } = await this.$http.get(
            this.$app.route(`admin.lihat-peserta.identifikasiProfilPeserta`, {
              slug: this.$route.params.id
            })
          )
          // this.model.identifikasiPeserta = data.data

          Object.keys(data.data).forEach(key => {
            if (key in this.model.identifikasiPeserta) {
              this.model.identifikasiPeserta[key] = data.data[key]
            }
          })
          // this.getProfilUsaha(this.model.identifikasiPeserta.slug_path)

        } catch (error) {
          this.$app.error(error)
        }
        this.loading = false
      },
      async onSubmit() {
        this.model.kesimpulan_saran.rekomen_pelatihan = _.map(this.model.kesimpulan_saran.rekomen_pelatihans, 'id').join(',')
        this.model.kesimpulan_saran.rekomen_perizinan = _.map(this.model.kesimpulan_saran.rekomen_perizinans, 'id').join(',')
        this.model.kesimpulan_saran.saran_pemodalan = _.map(this.model.kesimpulan_saran.saran_pemodalans, 'value').join(',')

        const vm = this

        let error = vm.$validator.validateAll()
        error.then(async result => {
          if(result) {
            this.loading = true
            let router = this.$router
            let action = this.$app.route(`admin.${this.resourceRoute}.store`)
            let formData = this.$app.objectToFormData(this.model)

            try {
              let { data } = await this.$http.post(action, formData)
              this.loading = false

              this.$app.noty[data.status](data.message)
              if (this.listPath) {
                router.push(this.listPath)
                // location.reload();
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
      async getProfilUsaha() {
        this.loading = true
        try {
          let { data } = await this.$http.get(
            this.$app.route(`admin.peserta-profil-usaha.get-profil-usaha`, {
              id: this.model.identifikasiPeserta.slug_path
            })
          )
          this.profil_usahas = data

          this.loading = false
        } catch (error) {
          this.loading = false
          this.$app.error(error)
        }
      },
    },
  }
</script>

<style lang="scss" scoped>

</style>
