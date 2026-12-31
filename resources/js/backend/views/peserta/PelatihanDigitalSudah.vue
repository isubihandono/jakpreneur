
<template>
  <div>

    <b-card>

      <template slot="header">
        <h3 class="card-title">Pelatihan Digital Yang Diikuti</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage User')">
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
    search-route="admin.peserta-pelatihan.pelatihan-digital-sudah"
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
    <template slot="tanggal_mulai_pendaftaran" slot-scope="row">
      <div class="mb-2" v-if="row.item.tanggal_mulai_pendaftaran">
        <div class="font-weight-bold small mb-0 text-dark">
          Jadwal Pendaftaran
        </div>
        <small>
          {{ row.item.tanggal_mulai_pendaftaran | formatDateNoTime }} s/d
          {{ row.item.tanggal_selesai_pendaftaran | formatDateNoTime }}
        </small>
      </div>
    </template>
</b-table>
</b-datatables>
</b-card>
</div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'

export default {

  name: 'PelatihanDigitalSudah',
  components: {
    Stat: () => import('@/backend/components/dashboard/parts/Stat.vue'),
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  mixins: [table],
  data() {
    return {
      modelName: 'pelatihan_digital_sudah',
      resourceRoute: 'pelatihan-digital-sudah',
      dataCounting : [],
      filtersMonth : null,
      fields: [
      { key: 'nomor', label: '#' },
      {
        key: 'nama_pelatihan',
        label: 'Pelatihan',
        class: 'text-center'
      },
      {
        key: 'tanggal_mulai_pendaftaran',
        label: 'Jadwal Daftar',
        sortable: true
      },
      {
        key: 'penanggung_jawab',
        label: 'Penanggung Jawab',
        sortable: true
      },
      // {
      //   key: 'kecamatan',
      //   label: 'Lokasi Kecamatan',
      //   sortable: true
      // },
      ],
      args: {}
    }
  },
  methods: {

  }
}
</script>
