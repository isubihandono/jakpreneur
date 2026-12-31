<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Target</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Target')">
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            :to="{name: 'target_create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Target"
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
        search-route="admin.target.search"
        delete-route="admin.target.destroy"
        action-route="admin.target.batch_action"
        :length-change="true"
        :paging="true"
        :infos="false"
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

          <template slot="skpd" slot-scope="row">
            <span>{{ row.item.skpd.nama }}</span>
          </template>
          <template slot="target" slot-scope="row">
            <span>{{ row.item.target | numberFmt }}</span>
          </template>
          <template slot="targetangkatan" slot-scope="row">
            <span>{{ row.item.targetangkatan.nama }}</span>
          </template>

          <template slot="created_at" slot-scope="row">{{ row.item.created_at | dateFmt }}</template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'target_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              size="sm"
              variant="warning"
              v-b-tooltip.hover
              title="History"
              @click.stop="show_History(row.item)"
              class="mr-1"
            >
              <i class="fe fe-layers"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
    <b-modal
      v-model="showHistory"
      title="Data Target History"
      scrollable
      size="lg"
    >
      <div>
        <b-table striped bordered :items="dataHistory" :fields="fieldsHistory">
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="waktu" slot-scope="row">{{ row.waktu | dateFmt }}</template>
        </b-table>
      </div>
      <div slot="modal-footer" class="w-100">
        <b-btn size="sm" class="float-right" variant="primary" @click="showHistory=false">Close</b-btn>
      </div>
    </b-modal>
  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'
import { log } from 'util';

export default {
  name: 'TargetList',
  filters: {
    dateFmt: function (date, format = 'LL LT') {
      moment.locale('id')
      return moment(date).format(format);
    },
    numberFmt: function (value) {
      let val = (value/1).toFixed(0).replace('.', ',')
      return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
  },
  mixins: [table],
  data() {
    return {
      modelName: 'target',
      resourceRoute: 'target',
      showHistory: false,
      badgeColor: null,
      dataHistory: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'skpd',
          label: 'Nama skpd',
          sortable: false
        },
        {
          key: 'tahun',
          label: 'Tahun',
          sortable: true
        },
        {
          key: 'target',
          label: 'Target',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Ditambahkan',
          class: 'text-center',
          sortable: true
        }
      ],
      fieldsHistory: [
        { key: 'nomor', label: '#' },
        {
          key: 'jenis',
          label: 'Jenis',
          sortable: false
        },
        {
          key: 'waktu',
          label: 'Tanggal',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'tahun',
          label: 'Tahun',
          sortable: false
        },
        {
          key: 'target_sebelumnya',
          label: 'Target Sebelumnya',
          sortable: false
        },
        {
          key: 'target',
          label: 'Target',
          sortable: false
        },
      ],
      // actions: {
      //   destroy: 'Delete selected target',
      // }
    }
  },
  methods: {
    show_History(item) {
      this.dataHistory = item.history
      this.showHistory = true
    }
  }
}
</script>
<style>
  .modal-backdrop {
    opacity: 0.5;
  }
</style>
