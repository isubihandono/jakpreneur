<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Tambah Kelompok Sasaran' : 'Edit Kelompok Sasaran' }}</h3>
            <b-form-group
              label="Nama Kelompok Sasaran"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-form-input
                id="nama"
                name="nama"
                required
                v-model="model.nama"
                :state="state('nama')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Jenis Input Profil Saat Perserta Mendaftar Kelompok Sasaran Tersebut"
              label-for="jenis_profil"
              horizontal
              :label-cols="3"
              :feedback="feedback('jenis_profil')"
            >
              <b-form-radio-group
                id="jenis_profil"
                v-model="model.jenis_profil"
                :options="jenisProfil"
                stacked
                name="jenis_profil"
              ></b-form-radio-group>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              horizontal
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <div class="form-group">
              <b-row>
                <label class="col-sm-3 col-form-label">Tahapan di kelompok sasaran ini</label>
                <b-col sm="9">
                  <b-form-checkbox-group stacked v-model="model.tahapan" name="tahapan[]">
                    <b-form-checkbox
                      v-for="tahapan in tahapans"
                      :key="tahapan.id"
                      v-b-tooltip.right
                      :title="tahapan.keterangan"
                      :value="tahapan.id"
                    >{{ tahapan.nama }}</b-form-checkbox>
                  </b-form-checkbox-group>
                </b-col>
              </b-row>
            </div>
            <b-form-group
              label="Verifikator Pemberkasan"
              label-for="verifikator"
              horizontal
              description="Jika Jenis Pelatihan Wirausaha maka verifikasi pemberkasan pendaftaran oleh Pendamping, dan Non Wirausaha oleh Kasatpel."
              :label-cols="3"
              :feedback="feedback('verifikator')"
            >
              <b-form-radio-group id="verifikator" v-model="model.verifikator" name="verifikator">
                <b-form-radio value="pendamping">Pendamping</b-form-radio>
                <b-form-radio value="kasatpel">Kasatpel</b-form-radio>
              </b-form-radio-group>
            </b-form-group>
            <b-form-group
              label="Ceklis Dokumen Pemberkasan"
              label-for="ceklis"
              horizontal
              description="Daftar ceklis berkas pendaftaran pelatihan yang harus dipenuhi oleh peserta"
              :label-cols="3"
              :feedback="feedback('ceklis')"
            >
              <b-input class="hide-me" :required="!model.dokumen"></b-input>
              <v-select2
                id="ceklis"
                label="nama"
                required
                v-model="model.dokumen"
                :options="dataCeklis"
                @search="onSearchCeklis"
                @search:focus="startSearchCeklis"
              >
                <template slot="spinner">
                  <ve-loading :active="selectLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik...</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  to="/kelompok-sasaran"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Referensi')"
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
  name: 'KelompokSasaranForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      selectLoading: false,
      dataCeklis: [],
      tahapans: [],
      jenisProfil: [],
      modelName: 'kelompok_sasaran',
      resourceRoute: 'kelompok-sasaran',
      listPath: '/kelompok-sasaran',
      model: {
        nama: null,
        jenis_profil: 'ProfilMulaiUsaha',
        keterangan: null,
        tahapan: [],
        verifikator: null,
        dokumen: null
      }
    }
  },
  async created() {
    this.loading = true

    await this.fetchData()

    let { data } = await this.$http.get(this.$app.route(`admin.tahapan.all`))
    this.tahapans = data

    let dataProfil = await this.$http.get(
      this.$app.route(`api.config.pkt`, { config: 'jenis_profil_kelompok' })
    )
    this.jenisProfil = dataProfil.data

    this.startSearchCeklis()

    this.loading = false
  },
  methods: {
    onSearchCeklis(search, loading) {
      loading(true)
      this.searchCeklis(loading, search, this)
    },
    searchCeklis: _.debounce((loading, search, vm) => {
      vm.selectLoading = true
      vm.$http
        .get(vm.$app.route('admin.pelatihan-dokumen.search_all', { q: search }))
        .then(res => {
          vm.dataCeklis = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataCeklis = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectLoading = false
        })
    }, 350),
    startSearchCeklis() {
      this.onSearchCeklis('',()=>{})
    }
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
