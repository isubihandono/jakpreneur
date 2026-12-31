<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Riwayat Pendampingan</h3>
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
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pendamping-histori.search"
        :args-route="{record: id}"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="false"
        :search="false"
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
          sort-by="created_at"
          :sort-desc="true"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <!-- <template slot="checkbox" slot-scope="row">
            <b-form-checkbox :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>-->
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="skpd" slot-scope="row">
            <span v-text="row.item.nama_skpd"></span>
          </template>
          <template slot="kasatpel" slot-scope="row">
            <span v-text="row.item.nama_kasatpel"></span>
          </template>
          <template slot="created_at" slot-scope="row">{{ row.item.created_at | formatDate }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'penilaian_pendamping_form', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Penilaian Pendamping"
              class="mr-1"
            >
              <i class="fe fe-user-check"></i>
            </b-button>
            <b-button
              v-else
              size="sm"
              variant="info"
              :to="{name: 'penilaian_pendamping_show', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Lihat Penilaian Pendamping"
              class="mr-1"
            >
              <i class="fe fe-user-check"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'PendampingHistoriList',
  mixins: [table],
  props: ['id'],
  data() {
    return {
      loading: false,
      modelName: 'record',
      resourceRoute: 'pendamping-histori',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap text-center' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'tgl_mulai',
          label: 'Tanggal Mulai',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tgl_selesai',
          label: 'Tanggal Selesai',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: false
        },
        {
          key: 'kasatpel',
          label: 'Kasatpel Penanggungjawab',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Delete selected Jenis Usaha',
      //   activate: 'Activate selected Jenis Usaha',
      //   deactivate: 'Deactivate selected Jenis Usaha'
      // }
    }
  }
}
</script>
