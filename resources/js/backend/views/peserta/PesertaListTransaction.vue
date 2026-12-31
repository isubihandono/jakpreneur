<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">List Transaksi QRIS</h3>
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
        search-route="admin.peserta.search-trx-peserta"
        :args-route="{ selectedDate: formatDate(dateSelected)}"
        :length-change="true"
        :paging="true"
        :infos="false"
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
          sort-by="id"
          :sort-desc="true"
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
          <template slot="trx_time" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="trx_id" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="trx_amount" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="merchant_name" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="terminal_id" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="phone_no" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="owner_nik" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
        </b-table>
      </b-datatable>
    </b-card>
    <ve-loading :active="syncLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
  </div>
</template>

<script>
import table from '../../mixins/table'
import DatePicker from 'vuejs-datepicker'
import moment from 'moment'

export default {
  name: 'GeneralListTransaction',
  mixins: [table],
  data() {
    return {
      dateSelected: '',
      syncLoading: false,
      modelName: 'peserta',
      resourceRoute: 'peserta',
      fields: [
        { key: 'nomor', label: '#' },
        {
          key: 'trx_id',
          label: 'ID Transaksi',
          sortable: false
        },
        {
          key: 'trx_time',
          label: 'Tanggal Transaksi',
          sortable: false
        },
        {
          key: 'trx_amount',
          label: 'Nominal Transaksi',
          sortable: false,
        },
        {
          key: 'merchant_name',
          label: 'Nama Merchant',
          sortable: false,
        },
        {
          key: 'terminal_id',
          label: 'Terminal ID',
          sortable: false
        },
        {
          key: 'phone_no',
          label: 'No. Telepon',
          sortable: false
        },
        {
          key: 'owner_nik',
          label: 'NIK',
          sortable: false
        }
      ],
      actions: null
    }
  },
  methods: {
    setFilter() {
      
    },
    formatDate(date) {
      if (date == '') {
        return '';
      }
      return moment(date).format('yyyy-MM-DD')
    }
  }
}
</script>