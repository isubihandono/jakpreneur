<template>
  <div>
    <b-card v-if="$app.user.can('Lihat Peserta Pendamping')" class="mb-0">
      <template slot="header">
        <h3 class="card-title">Daftar Peserta</h3>
        <div
          class="card-options"
          v-if="$app.user.can('Lihat Peserta Pendamping')"
        >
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.kurasi.list-peserta-punya-usaha"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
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
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="kelompok_sasaran" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_view"
              size="sm"
              variant="primary"
              @click="selectPeserta(row.item)"
              v-b-tooltip.hover
              title="Lihat Peserta"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <!-- modal -->
    <b-modal
      size="xl"
      id="kriteria-peserta"
      hide-footer
      centered
      v-model="showModal"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <template slot="modal-title">Pre Kurasi</template>
      <pilih-kriteria :peserta="selectedData.peserta" :kurasi="kurasi"></pilih-kriteria>
    </b-modal>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'

export default {
  name: 'PesertaOnPendamping',
  components: {
    PilihKriteria: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/PilihKriteria'),
  },
  mixins: [table],
  props: {
    kurasi: {
      type: [String, Number],
      default: null
    }
  },
  data() {
    return {
      modelName: 'lihat_peserta',
      resourceRoute: 'lihat-peserta',
      loadingNonAktif: false,
      kategoriNonAktif: null,
      showModal: false,
      selectedData: {
        peserta: null,
        kriteria: null
      },
      optionsKategori: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          class: 'text-left',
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
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          sortable: false
        },
      ]
    }
  },
  async created(){},
  methods: {
    selectPeserta(peserta) {
      this.showModal = true
      this.selectedData.peserta = peserta
    }
  }
}
</script>
