<template>
  <b-card>
    <template slot="header">
      <h3 class="card-title">Daftar Peserta Waiting List</h3>
      <div class="card-options">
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
      search-route="admin.peserta-kurasi.search"
      :args-route="{
        kurasi,
        waiting:true
      }"
      :length-change="true"
      :paging="true"
      :infos="true"
      :search="true"
      :export-data="false"
    >
      <b-table
        ref="datatable"
        striped
        bordered
        show-empty
        responsive
        no-local-sorting
        :empty-text="$t('labels.datatables.no_results')"
        :empty-filtered-text="$t('labels.datatables.no_matched_results')"
        :fields="fields"
        :items="dataLoadProvider"
        sort-by="peserta_kurasi.created_at"
        :sort-desc="true"
        v-model="showedItems"
      >
        <template slot="nomor" slot-scope="row">
          <span>{{ getRowNumber(row.index) }}</span>
        </template>
        <!-- <template slot="actions" slot-scope="row">
          <b-button
            size="sm"
            variant="info"
            @click="showDetailPeserta(row.item)"
            v-b-tooltip.hover
            title="Lihat Peserta"
            class="mr-1"
          >
            <i class="fe fe-box"></i>
          </b-button>
        </template> -->
        <template slot="status_keikutsertaan" slot-scope="row">
          <template v-if="row.item.status_keikutsertaan">
            <b-badge
              size="sm"
              :variant="row.item.status_keikutsertaan.color"
            >
              {{ row.item.status_keikutsertaan.nama }}
            </b-badge>
          </template>
          <template v-else>-</template>
        </template>
      </b-table>
    </b-datatables>
  </b-card>
</template>

<script>
import table from '@/backend/mixins/table'

export default {
  name: 'WaitingList',
  mixins: [table],
  props: {
    kurasi: {
      type: [Number, String],
      default: null
    }
  },
  data() {
    return {
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'status_keikutsertaan',
          label: 'Status Keikutsertaan',
          class: 'text-center',
          sortable: false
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
          key: 'kabupaten',
          label: 'Kabupaten',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'email',
          label: 'Email',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'ponsel',
          label: 'Telepon',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'tgl_daftar',
          label: 'Tanggal Daftar',
          class: 'text-center',
          sortable: true
        },
      ],
    }
  }
}
</script>

<style>

</style>
