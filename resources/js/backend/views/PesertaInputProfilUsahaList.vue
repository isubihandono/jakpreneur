<template>
  <div>
    <MiniDashboard ref="miniDashboard"></MiniDashboard>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Peserta Profil Usaha </h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="reloadDashboard"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.peserta-input-profil-usaha.search"
        filter-route="admin.peserta-input-profil-usaha.filter_kecamatan"
        filter-route-sudin="admin.peserta-input-profil-usaha.filter_sudin"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
        :filtersprofil="(this.$app.user.profil ? true : false) && (this.$app.user.is_admin_umkm ? false : true)"
        :filterskecamatan="true && this.$app.user.profil ? this.$app.user.profil.skpd.is_ukpd == 1 : false"
        :filterssudin="(true && this.$app.user.profil ? this.$app.user.profil.skpd.is_skpd == 1 : false) && (this.$app.user.is_admin_umkm ? false : true)"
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
          sort-by="profil_peserta.created_at"
          :sort-desc="false"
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
            <b-img fluid :src="row.item.photo" :alt="row.item.nama" width="60"></b-img>
          </template>
          <template slot="skpd" slot-scope="row">
            <small>
              <read-more more-str="read more" :text="row.item.skpd ? row.item.skpd.nama : row.item.nama" link="#" less-str="read less" :max-chars="25"></read-more>
            </small>
          </template>
          <template slot="profil_usaha" slot-scope="row">
            <div v-if="!isEmptyObject(row.item.nama_usaha)">
              <span> Sudah </span>
            </div>
            <div v-else>
              <span> Belum </span>
            </div>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '../mixins/table'
import moment from 'moment'
import MiniDashboard from '../views/parts/MiniDashboardProfilUsaha'

export default {
  name: 'PesertaInputProfilUsahaList',
  components: {
    MiniDashboard
  },
  mixins: [table],
  data() {
    return {
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto Profil',
          class: 'text-center'
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'skpd',
          label: 'SKPD',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'profil_usaha',
          label: 'Profil Usaha',
          class: 'text-center',
          sortable: false
        },
      ],
      actions: null
    }
  },
  async created() {
    // this.loadData()
  },
  methods: {
    reloadDashboard() {
      this.$refs.miniDashboard.reloadDashboard()
      this.onContextChanged()
    },
  }
}
</script>
