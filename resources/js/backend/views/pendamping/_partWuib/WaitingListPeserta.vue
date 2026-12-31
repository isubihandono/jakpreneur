<template>
  <!-- 13 juli 2023 -->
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
      search-route="admin.pelatihan-wuib-pendamping.waiting-list-peserta"
      delete-route="admin.facility.destroyPengumuman"
      action-route="admin.event.batch_action"
      :length-change="true"
      :paging="true"
      :infos="false"
      :search="true"
      :export-data="false"
      :selected.sync="selected.peserta_id"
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
        sort-by="peserta_pelatihan_wuib.created_at"
        :sort-desc="true"
        v-model="showedItems"
      >
        <template slot="status" slot-scope="row">
          <b-badge v-if="row.item.status == 'belum_validasi'" variant="info">
            <span>Belum Validasi</span>
          </b-badge>
          <b-badge v-if="row.item.status == 'ikut'" variant="info">
            <span>Ikut</span>
          </b-badge>
          <b-badge v-if="row.item.status == 'tidak_ikut'" variant="danger">
            <span>Tidak Ikut</span>
          </b-badge>
        </template>
        <template slot="actions" slot-scope="row">
          <!-- {{ row.item }} -->
          <b-button
            type="button"
            size="sm"
            :href="row.item.original_file"
            variant="primary"
            v-b-tooltip.hover
            title="Surat Pernyataan"
            class="mr-1"
            download
          >
            <i class="fe fe-download"></i>
          </b-button>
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
        // { key: 'checkbox' },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kk',
          label: 'KK',
          sortable: true
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'status',
          label: 'status',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true
        }
      ]
    }
  }
}
</script>

<style></style>
