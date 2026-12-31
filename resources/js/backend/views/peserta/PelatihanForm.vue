<template>
  <div>
    <form @submit.prevent="onSubmit" class="form-pelatihan">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <div>
              <h3 class="card-title" slot="header">Pendaftaran Pelatihan</h3>
              <b-form-group
                v-if="pesertaKelompokSasaran.kelompok_sasaran"
                label="Kelompok Sasaran"
                :label-cols="3"
              >
                <p class="border rounded p-2">{{ pesertaKelompokSasaran.kelompok_sasaran.nama }}</p>
              </b-form-group>
              <b-form-group :label-cols="3">
                <template slot="label">
                  Pilih pelatihan yang akan anda ikuti:
                  <i class="fe fe-check-square text-danger"></i>
                </template>
                <div v-if="dipilihPelatihan">
                  <template v-if="!jenisPelatihanDipilih">
                    <b-card bg-variant="info" text-variant="white">
                      <b-card-text>
                        <h4 v-text="pelatihanDipilih.nama"></h4>
                        <b-row class="mt-4">
                          <b-col cols="4">
                            <h5>SKPD Penyelenggara:</h5>
                          </b-col>
                          <b-col>
                            <p v-text="pelatihanDipilih.skpd ? pelatihanDipilih.skpd.nama : null"></p>
                          </b-col>
                        </b-row>
                        <b-row>
                          <b-col cols="4">
                            <h5>Lokasi:</h5>
                          </b-col>
                          <b-col>
                            <p v-text="pelatihanDipilih.lokasi"></p>
                          </b-col>
                        </b-row>
                      </b-card-text>
                    </b-card>
                  </template>
                  <template v-else>
                    <b-card bg-variant="success" text-variant="white">
                      <b-card-text>
                        <h4 v-text="pelatihanDipilih.nama_pelatihan"></h4>
                        <b-row class="mt-4">
                          <b-col cols="2">
                            <h5>Penyelenggara</h5>
                          </b-col>
                          <b-col cols="10">
                            <template v-for="penyelenggara in pelatihanDipilih.penyelenggara_detail">
                              <b-badge :key="penyelenggara.id" pill variant="light" class="mt-1 mb-1 p-2">{{ penyelenggara.nama_penyelenggara }}</b-badge>
                            </template>
                          </b-col>
                          <b-col cols="2">
                            <h5>Lokasi</h5>
                          </b-col>
                          <b-col cols="10">
                            <p v-text="pelatihanDipilih.lokasi_pelatihan"></p>
                          </b-col>
                        </b-row>
                      </b-card-text>
                    </b-card>
                  </template>
                </div>
                <div class="mt-1">
                  <b-input class="hide-me" :required="!model.pelatihan"></b-input>
                  <div
                    v-show="errors.has('pelatihan')"
                    class="invalid-feedback"
                    v-cloak
                  >{{ errors.first('pelatihan') }}</div>
                  <b-row class="pilih-pelatihan">
                    <b-col
                      lg="6" md="6" sm="12"
                      @click.prevent="handleShowModal($event, 'pilih-pelatihan')"
                      v-if="this.$app.profil.ktp_jakarta"
                      class="choose-pelatihan p-2"
                      v-b-tooltip.hover.left
                      :title="!dalamPengajuanPelatihan ? 'Klik untuk memilih Pelatihan APBD' : 'Mohon maaf, Pelatihan APBD hanya bisa dilakukan sekali'"
                      id="btnPilihPelatihan"
                      ref="btnPilihPelatihan"
                    >
                      <b-card
                        border-variant="primary"
                        :class="dalamPengajuanPelatihan ? 'disabled' : ''"
                        :style="`height:${heightBtnChooser-15}px`"
                      >
                        <div class="h3 font-weight-normal text-primary"><i class="fe fe-layers"></i> Pelatihan APBD</div>
                        <small>Pelatihan APBD merupakan Pelatihan Kewirausahaan yang diselenggarakan oleh Perangkat Daerah Penyelenggara Jakpreneur menggunakan dana APBD yang meliputi pelatihan teknis maupun pelatihan non-teknis. Setiap peserta hanya dapat mengikuti Pelatihan APBD satu kali.</small>
                      </b-card>
                    </b-col>
                    <b-col
                      lg="6" md="6" sm="12"
                      @click.prevent="handleShowModal($event, 'pilih-pelatihan-kolab')"
                      class="choose-pelatihan p-2"
                      v-b-tooltip.hover.right
                      title="Klik untuk memilih Pelatihan Kolaborasi"
                      id="btnPilihPelatihanKolab"
                      ref="btnPilihPelatihanKolab"
                    >
                      <b-card border-variant="success" :style="`height:${heightBtnChooser-15}px`">
                        <div class="h3 font-weight-normal text-success"><i class="fe fe-copy"></i> Pelatihan Kolaborasi</div>
                        <small>Pelatihan Kolaborasi merupakan Pelatihan Kewirausahaan yang diselenggarakan dengan hasil kolaborasi antara Perangkat Daerah Penyelenggara Jakpreneur dengan para kolaborasi meliputi pelatihan teknis maupun pelatihan non-teknis. Peserta Jakpreneur dapat mengikuti setiap pelatihan kolaborasi.</small>
                      </b-card>
                    </b-col>
                  </b-row>
                  <!-- <b-button
                    variant="outline-primary"
                    v-b-modal.pilih-pelatihan
                    ref="btnPilihPelatihan"
                  >Pelatihan APBD</b-button> -->
                  <b-modal
                    id="pilih-pelatihan"
                    size="xl"
                    title="Pilih Pelatihan yang akan anda ikuti"
                    @ok="handlePilihPelatihanOk"
                  >
                    <div>
                      <selector-pelatihan
                        modal-id="pilih-pelatihan"
                        :skpd-id="model.skpd_id"
                        @pilih="pilih"
                        @dipilih="dipilih"
                      ></selector-pelatihan>
                    </div>
                  </b-modal>
                  <!-- <b-button
                    variant="outline-success"
                    v-b-modal.pilih-pelatihan-kolab
                    ref="btnPilihPelatihanKolab"
                  >Pelatihan Kolaborasi</b-button> -->
                  <b-modal
                    id="pilih-pelatihan-kolab"
                    size="xl"
                    title="Pilih Pelatihan Kolaborasi yang akan anda ikuti"
                    @ok="handlePilihPelatihanOk"
                  >
                    <div>
                      <selector-pelatihan-kolaborator
                        modal-id="pilih-pelatihan-kolab"
                        :skpd-id="model.skpd_id"
                        @pilih="pilih"
                        @dipilih="dipilih"
                      ></selector-pelatihan-kolaborator>
                    </div>
                  </b-modal>
                </div>
              </b-form-group>
              <b-form-group
                label-for="pernyataan"
                style="margin-bottom: 4rem;"
                :label-cols="3"
              >
                <template slot="label">
                  Pernyataan
                  <i class="fe fe-check-square text-danger"></i>
                </template>
                <b-form-checkbox
                  id="pernyataan"
                  v-model="model.pernyataan"
                  required
                  size="lg"
                  value="accepted"
                  unchecked-value="not_accepted"
                >
                  <p>Dengan ini saya menyatakan bahwa saya setuju untuk mengikuti pelatihan ini.</p>
                  <!-- <p class="text-muted">
                    Anda hanya diperbolehkan memilih 1 (satu) pelatihan.
                    Anda tidak diperkenankan mengganti pelatihan jika sudah menyatakan setuju.
                  </p> -->
                </b-form-checkbox>
              </b-form-group>
              <p>
                <ins>
                  <strong>
                    <em>
                      <i class="fe fe-check-square text-danger"></i>Isian tersebut harus diisi / dipilih / dicentang!
                    </em>
                  </strong>
                </ins>
              </p>
              <b-row slot="footer">
                <b-col>
                  <b-button
                    @click="goBack()"
                    exact
                    class="float-right"
                    variant="danger"
                    size="sm"
                  >{{ $t('buttons.back') }}</b-button>
                </b-col>
                <b-col>
                  <b-button
                    type="submit"
                    variant="success"
                    size="sm"
                    class="float-left"
                    :disabled="loading"
                  >Simpan</b-button>
                </b-col>
              </b-row>
            </div>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import ErrorMessage from '../../../components/error/ErrorMessage'

export default {
  name: 'PelatihanForm',
  components: {ErrorMessage},
  props: ['pks'], //slug_path of peserta_kelompok_sasaran
  data() {
    return {
      loading: false,
      data: {
        pelatihan: null,  //ini diperlukan untuk mengatasi reset model onChange event
      },
      pelatihans: [],
      tahapan: [],
      selectedPelatihan: null,
      pelatihanDipilih: null,
      jenisPelatihanDipilih: null,
      pksActive: null,
      tahapanNow: null,
      pesertaKelompokSasaran: {},
      modelName: 'peserta_pelatihan',
      resourceRoute: 'peserta-pelatihan',
      listPath: '/peserta/beranda',
      // listPath: '/peserta-pelatihan',
      jenisUsaha: [],
      model: {
        is_kolaborator: false,
        skpd_id: '',
        jenis_usaha: null,
        jenis_usaha_id: null,
        kelompok_sasaran: null,
        pelatihan: null,
        antrian: false,
        pernyataan: 'not_accepted'
      },
      belumAdaTahapan: false,
      dalamPengajuanPelatihan: false,
      dalamPengajuanPelatihanKolab: false,
      heightBtnChooser:266
    }
  },
  computed: {
    dipilihPelatihan() {
      return this.data.pelatihan !== null
    },
    isQuotaAvailabel: function() {
      return (
        this.model.pelatihan === null ||
        this.model.pelatihan.total_kuota - this.model.pelatihan.total_peserta >
          0
      )
    },
  },
  watch: {
    'model.pelatihan': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue == null) this.model.pelatihan = this.data.pelatihan
    }
  },
  async created() {
    this.fetchData()
    this.getPksActive()

    // this.searchJenisUsaha(() => {}, '', this)
  },
 mounted () {
   this.heightKolab()
 },
  methods: {
    heightKolab() {
      this.heightBtnChooser = this.$refs.btnPilihPelatihanKolab.clientHeight;
    },
    goBack() {
      let self = this;
      return self.$nextTick(() => self.$router.go(-1));
    },
    async getPksActive() {
      this.loading = true

      let urlPksActive = this.$app.route(
        'admin.peserta-profil.kelompok_sasaran_active'
      )

      let dataPksActive = await this.$http.get(urlPksActive)
      this.pksActive = dataPksActive.data

      let tahapan_max = _.maxBy(this.pksActive.peserta_tahapan, function(o) { return o.tahapan_id; })
      this.tahapanNow = tahapan_max.tahapan.urutan
      this.getTahapan()

      this.dalamPengajuanPelatihan = this.isEmptyObject(this.pksActive.pelatihan) ? false : true
      this.dalamPengajuanPelatihanKolab = this.isEmptyObject(this.pksActive.pelatihan_kolaborator) ? false : true
      this.loading = false
    },
    async getTahapan() {
      this.loading = true
      let peserta_id = this.$app.user.profil.slug_path
      let tahap_all = await this.$http.get(
        this.$app.route('admin.tahapan.all')
      )

      let tahapan = tahap_all.data.find(t => {
        return t.urutan === this.tahapanNow
      })

      let url = this.$app.route('admin.realisasi-card.tahapan', {
        peserta: peserta_id,
        tahapan: tahapan.slug_path
      })

      let { data } = await this.$http.get(url)
      this.tahapan = data
      this.belumAdaTahapan = this.tahapan.length == 0 ? false : true
      this.loading = false
    },
    handleShowModal(e, modalId) {
      e.preventDefault()
      if(modalId == 'pilih-pelatihan'){
        if(this.dalamPengajuanPelatihan) {
          this.$app.alert.info('Mohon maaf, Pelatihan APBD hanya bisa dilakukan sekali')
          return false
        }
      }
      this.$bvModal.show(modalId)
    },
    handlePilihPelatihanOk(event) {
      this.data.pelatihan = this.selectedPelatihan
      this.pelatihanDipilih = this.selectedPelatihan
      this.jenisPelatihanDipilih = this.model.is_kolaborator
      this.model.pelatihan = this.selectedPelatihan['id']
    },
    dipilih(item, isKolab = false) {
      this.data.pelatihan = item
      this.model.pelatihan = item['id']
      this.model.is_kolaborator = isKolab
    },
    pilih(item, isKolab = false) {
      this.selectedPelatihan = item
      this.model.is_kolaborator = isKolab
    },
    async fetchData() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.peserta_kelompok_sasaran', {
            kelompok_sasaran: this.pks
          })
        )
        this.pesertaKelompokSasaran = data
        this.model.kelompok_sasaran = data.id
        // this.model.jenis_usaha_id = this.isEmptyObject(data.profil) ? null :  data.profil.jenis_usaha_id;
        this.model.skpd_id = this.isEmptyObject(data.peserta) ? '' :  data.peserta.skpd_id + "";
        // Object.keys(data).forEach(key => {
        //   this.$set(this.pesertaKelompokSasaran, key, data[key])
        // })
      } catch (error) {
        this.loading = false

        this.$app.error(error)
      }

      // this.searchPelatihan(() => {}, '', this)
      // this.onSearchPelatihan('', () => {})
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
      if (this.model.pernyataan === 'not_accepted'){
        this.$app.alert.info('Anda harus mencentang pernyataan kesungguhan untuk mengikuti pelatihan!')
        return false
      }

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
        }
      } catch (e) {
        this.loading = false

        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        this.$app.error(e)
      }
    },
    onSearchPelatihan(search, loading) {
      loading(true)
      this.searchPelatihan(loading, search, this)
    },
    searchPelatihan: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route(`admin.peserta-pelatihan.kelompok_pelatihan`, {
            pks: vm.pks,
            q: search
          })
        )
        .then(res => {
          vm.pelatihans = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.pelatihans = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
    startSearchPelatihan() {
      this.onSearchPelatihan('', () => {})
    },
    onSearchJenisUsaha(search, loading) {
      loading(true)
      this.searchJenisUsaha(loading, search, this)
    },
    searchJenisUsaha: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('api.jenis-usaha.search_all', { q: search }))
        .then(res => {
          vm.jenisUsaha = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.jenisUsaha = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
  }
}
</script>

<style>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
<style lang="scss">
  .form-pelatihan {
    .pilih-pelatihan {
      .choose-pelatihan {
        .card {
          border: 1px solid;
          margin-bottom: 0;
          min-height: 219px;
          transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);

          &.disabled {
            cursor: not-allowed;
            filter: grayscale(1);
          }

          &:hover {
            border: 1px solid rgb(255,255,255) !important;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
          }
        }
        cursor: pointer;
      }
    }

    #jenis_usaha {
      .dropdown-toggle {
        border: 1px solid rgba(0, 40, 100, 0.12) !important;
        border-radius: 3px;
      }
    }
  }
</style>
