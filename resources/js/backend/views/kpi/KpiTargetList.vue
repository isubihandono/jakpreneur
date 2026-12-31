<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Target Pendamping</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Kpi Target')">
          <b-button
            :to="{name: 'kpi_target_pendamping'}"
            class="btn-pill mr-1"
            variant="success"
            size="sm"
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.kpi-target.index"
        :args-route="{bulan: filter.selected}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="true"
        :selected.sync="selected"
        :filters="false"
      >
        <b-col md="4" class="mb-4 float-lg-right">
          <template>
            <p-datepicker
              ref="datasource"
              id="month"
              name="month"
              class="d-flex justify-content-end"
              input-class="form-control"
              :required="true"
              v-validate="'required'"
              v-model="filter.bulan"
              minimum-view="month"
              maximum-view="month"
              format="MMMM yyyy"
              :calendar-button="true"
              calendar-button-icon="fe fe-calendar"
              :bootstrap-styling="true"
              @input="filterByMonth"
            >
            </p-datepicker>
          </template>
        </b-col>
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
          :actions="actions"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <!-- {{ row }} -->
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.item.pendamping.nama"></span>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              pill
              :variant="getStatusVariant(row.item.is_approve)"
            >{{ getStatusLabel(row.item.is_approve) }}
            </b-badge>
          </template>
          <template slot="created_at" slot-scope="row">
            <span v-text="row.value"></span>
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
  name: 'KpiTargetList',
  mixins: [table],
  props: ['id'],
  data() {
    return{
      modelName: 'kpitarget',
      resourceRoute: 'kpi-target',
      filter: {
      bulan: null,
      selected: null,
    },
    fields: [
      {key: 'nomor', label: '#'},
      {
        key: 'nama',
        label: 'Nama Lengkap',
        sortable: true
      },
      {
        key: 'status',
        label: 'Status',
        class: 'justify-content-center'
      },
      {
        key: 'created_at',
        label: 'Created At'
      }
    ],
    actions: null,
    }
  },
  methods: {
    filterByMonth: _.debounce(function(date) {
      // console.log({date});
      this.filter.selected = moment(date).format('MMYYYY');
      // console.log('filter', this.filter.selected);
      setTimeout(() => this.onContextChanged(), 500);
    }, 100),
    getStatusVariant(msg) {
      if (msg == '1') return 'primary'
      if (msg == '2') return 'success'
        return 'warning'
    },
    getStatusLabel(msg) {
      if (msg == '1') return 'Sudah Input Realisasi'
      if (msg == '2') return 'Verifikasi Ok'
        return 'Belum Input Realisasi'
    }
  },
}
</script>
