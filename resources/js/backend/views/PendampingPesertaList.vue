<template>
  <div>
    <b-card v-if="model.pendamping" v-cloak>
      <h3 class="card-title">Profil Pendamping</h3>
      <profil-pendamping :model="model.pendamping" :short-view="true"></profil-pendamping>
    </b-card>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Pendamping SKPD')">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-card v-if="this.$app.user.can('Manage Pendamping SKPD') && this.$app.user.is_kasatpel">
        <form inline @submit.prevent="onTambahPeserta">
          <b-row class="my-1">
            <b-col lg="2">
              <label for="tambah_peserta">Cari Peserta</label>
            </b-col>
            <b-col lg="8">
              <v-select2
                id="tambah_peserta"
                label="nama"
                multiple
                v-model="model.tambah_peserta"
                :options="dataPeserta"
                @search:focus="startSearchPeserta"
                @search="onSearchPeserta"
              >
                <template slot="spinner">
                  <ve-loading :active="loadPeserta" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik Nama/NIK</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }} (NIK:{{ option.nik }})</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-light">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-col>
            <b-col lg="2">
              <b-button type="submit" variant="primary">Save</b-button>
            </b-col>
          </b-row>
        </form>
      </b-card>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pendamping-peserta.search"
        delete-route="admin.pendamping-peserta.destroy"
        action-route="admin.pendamping-peserta.batch_action"
        :args-route="{pendamping: id}"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.peserta.photo" :alt="row.item.peserta.nama"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <router-link
              v-if="row.item.can_view"
              :to="{name: 'profil_peserta_show', params: {id: row.item.slug_path}}"
              v-text="row.value"
            ></router-link>
            <span v-else v-text="row.value"></span>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import ProfilPendamping from './parts/ProfilPendamping'
import _ from 'lodash'
import table from '../mixins/table'

export default {
  name: 'PendampingPesertaList',
  components: {
    ProfilPendamping
  },
  mixins: [table],
  props: ['id'],
  data() {
    return {
      loading: false,
      loadPeserta: false,
      modelName: 'pendamping',
      resourceRoute: 'pendamping-peserta',
      dataPeserta: [],
      model: {
        pendamping: null,
        tambah_peserta: []
      },
      fields: [
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'peserta.nama',
          label: 'Nama Peserta',
          sortable: true
        },
        {
          key: 'peserta.nik',
          label: 'NIK',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'peserta.kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'peserta.email',
          label: 'Email',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'peserta.ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kelompok_sasaran.nama',
          label: 'Kelompok Sasaran',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'peserta.created_at',
          label: 'Tanggal Mendaftar',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Hapus Peserta dari Pendamping tersebut'
      // }
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      let { data } = await this.$http.get(
        this.$app.route('admin.pendamping.show', { pendamping: this.id })
      )
      this.model.pendamping = data
    },
    onSearchPeserta(search, loading) {
      loading(true)
      this.searchPeserta(loading, search, this)
    },
    searchPeserta: _.debounce((loading, search, vm) => {
      vm.loadPeserta = true
      try {
        vm.$http
          .get(
            vm.$app.route('admin.pendamping-peserta.search_peserta', {
              q: search
            })
          )
          .then(res => {
            vm.dataPeserta = res.data.items
            return res.data.items
          })
          .then(data => {
            vm.dataPeserta = data
          })
          .catch(error => {})
          .finally(() => {
            vm.loadPeserta = false
            loading(false)
          })
      } catch (error) {
        vm.loadPeserta = false
        vm.$app.error(error)
      }
    }, 350),
    async onTambahPeserta() {
      if (this.model.tambah_peserta.length == 0) return
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.pendamping-peserta.store')
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.alert[data.status](data.message)
        this.model.tambah_peserta = []
        this.onContextChanged()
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
    startSearchPeserta() {
      this.onSearchPeserta('', () => {})
    },
    formatDate(tgl) {
      return tgl.date
    }
  }
}
</script>
