<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Input Lanjut ke Wirausaha Pemula' : 'Edit Lanjut ke Wirausaha Pemula' }}</h3>
            <b-form-group
              v-if="pesertaKelompokSasaran !== null"
              label="Kelompok Sasaran saat ini"
              horizontal
              :label-cols="3"
              class="p-0"
            >
              <p class="border rounded p-3">{{ pesertaKelompokSasaran.kelompok_sasaran.nama }}</p>
            </b-form-group>
            <b-form-group
              label="Kelompok Sasaran baru yang ingin dituju"
              horizontal
              :label-cols="3"
              class="p-0"
            >
              <b-form-radio-group
                id="new_ks"
                v-model="model.new_ks_id"
                required
                stacked
                name="new_ks_id"
              >
                <b-form-radio
                  v-for="ks in pilihKelompokSasaran"
                  :key="ks.nama"
                  :value="ks.id"
                >{{ ks.nama }}</b-form-radio>
              </b-form-radio-group>
            </b-form-group>
            <b-form-group
              label="SKPD yang dituju"
              label-for="skpd"
              horizontal
              :label-cols="3"
              description="diutamakan memlilih lokasi sesuai tempat domisili."
            >
              <p v-if="isValidator" class="border p-2">{{ model.skpd.nama }}</p>
              <div v-else>
                <b-input class="hide-me" :required="!model.skpd_id"></b-input>
                <v-select2
                  id="skpd"
                  label="nama"
                  v-model="model.skpd"
                  :options="dataSkpd"
                  :filterable="false"
                  @search="onSearchSkpd"
                  @search:focus="startSearchSkpd"
                >
                  <template slot="spinner">
                    <ve-loading :active="loadSkpd" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                  </template>
                  <template slot="no-options">Ketik Nama/Kode</template>
                  <template slot="option" slot-scope="option">
                    <div
                      class="d-center"
                      v-if="option !== undefined"
                    >{{ option.nama }} ({{ option.kode }})</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div
                      v-if="option !== undefined"
                      class="selected d-center text-dark"
                    >{{ option.nama }}</div>
                  </template>
                </v-select2>
              </div>
            </b-form-group>

            <div v-if="isValidator">
              <hr>
              <h3>Validasi Permintaan Penggantian Kelompok Sasaran</h3>
              <b-form-group
                label="Permintaan Penggantian Kelompok Sasaran"
                horizontal
                :label-cols="3"
              >
                <b-form-radio-group
                  id="status"
                  required
                  stacked
                  v-model="model.status"
                  name="status"
                >
                  <b-form-radio value="disetujui">Disetujui</b-form-radio>
                  <b-form-radio value="ditolak">Ditolak</b-form-radio>
                </b-form-radio-group>
              </b-form-group>
              <b-form-group
                v-if="validasiDisetujui"
                label="Set Pendamping"
                horizontal
                :label-cols="3"
              >
                <b-form-radio-group
                  id="pendamping"
                  v-if="adaPendamping"
                  required
                  stacked
                  v-model="model.pendamping_id"
                  name="pendamping"
                >
                  <b-form-radio
                    v-for="item in daftarPendamping"
                    :key="item.nama"
                    :value="item.id"
                    :disabled="!adaKuotaPendamping(item)"
                  >{{ item.nama }} (Kuota Peserta: {{ item.kuota_peserta }} sisa {{ item.sisa_kuota }})</b-form-radio>
                </b-form-radio-group>
                <p v-else>
                  <b-input class="hide-me" required name="pendamping_id" title="Pendamping harus ada."></b-input>
                  Tidak tersedia pendamping di SKPD yang dituju.
                </p>
              </b-form-group>
              <b-form-group
                label="Catatan Validasi"
                label-for="catatan_validasi"
                horizontal
                :label-cols="3"
                :feedback="feedback('catatan_validasi')"
              >
                <b-form-textarea
                  id="catatan_validasi"
                  name="catatan_validasi"
                  required
                  v-model="model.catatan_validasi"
                  :state="state('catatan_validasi')"
                  :rows="5"
                  :max-rows="15"
                ></b-form-textarea>
              </b-form-group>
            </div>

            <b-row slot="footer">
              <b-col>
                <b-button
                  @click.stop="$router.go(-1)"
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
                  :disabled="pending"
                >{{ isNew ? 'Save' : 'Update' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'

export default {
  name: 'GantiKelompokSasaranForm',
  mixins: [form],
  props: ['id', 'pks'],
  data() {
    return {
      pending: false,
      loadSkpd: false,
      dataSkpd: [],
      daftarPendamping: [],
      pilihKelompokSasaran: [],
      pesertaKelompokSasaran: null,
      modelName: 'model',
      resourceRoute: 'ganti-sasaran',
      // listPath: '/ganti-sasaran',
      skpdSearch: '',
      model: {
        id: null,
        pks_id: null,
        old_ks_id: null,
        new_ks_id: null,
        skpd_id: null,
        skpd: null,
        pks: null,
        status: 'diajukan',
        catatan_validasi: null,
        pendamping_id: null
      }
    }
  },
  computed: {
    adaPendamping() {
      return this.daftarPendamping.length > 0
    },
    validasiDisetujui() {
      return this.model.status == 'disetujui'
    },
    isValidator() {
      if (this.$app.user.is_kasatpel || this.$app.user.is_admin_skpd) {
        return true
      }
      return false
    }
  },
  watch: {
    'model.skpd': function(newValue, oldValue) {
      // if (this.isValidator()) this.getPendamping(newValue.slug_path)
      if (!this.isEmptyObject(newValue)) {
        this.model.skpd_id = newValue.id
        if (this.isValidator) this.getPendamping(newValue)
      }
    },
    'model.status': function(newValue, oldValue) {
      if (newValue == 'disetujui' && !this.isEmptyObject(this.pesertaKelompokSasaran)) {
        this.model.pendamping_id = this.pesertaKelompokSasaran.pendamping_id
      }else{
        this.model.pendamping_id = null
      }
    }
  },
  async created() {
    await this.fetchData()
    await this.prepareData()
  },
  methods: {
    adaKuotaPendamping(data) {
      return data.sisa_kuota > 0
    },
    async prepareData() {
      this.pending = true
      try {
        let param = this.isNew
          ? {
              kelompok_sasaran: this.pks
            }
          : {
              kelompok_sasaran: this.model.pks.slug_path
            }
        let { data } = await this.$http.get(
          this.$app.route(
            'admin.peserta-profil.peserta_kelompok_sasaran',
            param
          )
        )
        this.pesertaKelompokSasaran = data
        this.model.pendamping_id = data.pendamping_id
        let ks = await this.$http.get(
          this.$app.route('admin.ganti-sasaran.kelompok_sasaran_pengganti')
        )
        this.pilihKelompokSasaran = ks.data

        if (this.isNew) {
          this.model.pks_id = data.id
          this.model.old_ks_id = data.kelompok_sasaran.id
          this.model.new_ks_id = ks.data[0].id
        }
      } catch (error) {
        this.pending = false
        this.$app.error(error)
      }
      this.pending = false
    },
    async fetchData() {
      this.pending = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              [this.modelName]: this.id
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
          await this.onModelChanged()
        }
      } catch (error) {
        this.pending = false
        this.$app.error(error)
      }

      this.pending = false
    },
    async onModelChanged() {
      await this.getPendamping(this.model.skpd)
    },
    onSearchSkpd(search, loading) {
      this.skpdSearch = search
      loading(true)
      this.searchSkpd(loading, search, this)
    },
    searchSkpd: _.debounce((loading, search, vm) => {
      vm.loadSkpd = true
      vm.$http
        .get(vm.$app.route('api.skpd.search_nondisnaker', { q: search }))
        .then(res => {
          vm.dataSkpd = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataSkpd = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadSkpd = false
        })
    }, 750),
    startSearchSkpd() {
      this.onSearchSkpd(this.skpdSearch, () => {})
    },
    async getPendamping(skpd) {
      this.pending = true
      // try {
      let { data } = await this.$http.get(
        this.$app.route('admin.pendamping.list_by_skpd', {
          skpd: skpd.slug_path
        })
      )
      this.daftarPendamping = data
      // } catch (error) {
      //   this.pending = false
      //   this.$app.error('Error Load Data Pendamping. ' + error)
      // }
      this.pending = false
    }
  }
}
</script>

<style scoped>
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
