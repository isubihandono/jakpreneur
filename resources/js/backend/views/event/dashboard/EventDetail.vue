<template>
  <section>
    <b-card>
      <template slot="header">
        <h3 class="card-title">List Event</h3>
        <div class="card-options">
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            :to="{ name: 'event_create' }"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Event"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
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
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.event-dashboard.search_event"
        :args-route="{ tahun: this.$route.params.tahun }"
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
          <template slot="jadwal" slot-scope="row">
            {{ row.item.jadwal_pelaksanaan_mulai | formatDateNoTime }} -
            {{ row.item.jadwal_pelaksanaan_selesai | formatDateNoTime }}
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            {{
              row.item.penyelenggara_detail
                ? row.item.penyelenggara_detail.nama
                : row.item.nama_penyelenggara
            }}
          </template>
          <template slot="pengunjung" slot-scope="row">
            {{ row.item.jumlah_pengunjung ? row.item.jumlah_pengunjung : 0 }}
          </template>
          <template slot="tenan" slot-scope="row">
            {{
              row.item.jumlah_peserta_event ? row.item.jumlah_peserta_event : 0
            }}
          </template>
          <template slot="omset" slot-scope="row">
            {{ row.item.total_omset_event | currency }}
          </template>
          <template slot="transaksi" slot-scope="row">
            {{ row.item.total_transaksi_event }}
          </template>
        </b-table>
      </b-datatable>
      <b-row>
        <b-col md>
          <b-button
            @click.stop="$router.go(-1)"
            exact
            variant="danger"
            size="md"
          >{{ $t('buttons.back') }}</b-button
          >
        </b-col>
      </b-row>
    </b-card>
  </section>
</template>

<script>
import table from '../../../mixins/table'
export default {
  name: 'DashboardEventDetail',
  mixins: [table],
  data() {
    return {
      fields: [
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_event',
          label: 'Nama Event',
          sortable: true,
        },
        {
          key: 'nama_penyelenggara',
          label: 'Penyelenggara',
          sortable: true,
        },
        {
          key: 'jadwal',
          label: 'Jadwal Pelaksanaan',
          sortable: true,
        },
        {
          key: 'lokasi',
          label: 'Lokasi Event',
          sortable: true,
        },
        {
          key: 'tenan',
          label: 'Jumlah Tenan',
          sortable: false,
        },
        {
          key: 'pengunjung',
          label: 'Pengunjung',
          sortable: false,
        },
        {
          key: 'omset',
          label: 'Omset',
          sortable: false,
        },
        {
          key: 'transaksi',
          label: 'Transaksi',
          sortable: false,
        },
      ],
    }
  },
}
</script>

<style>
</style>
