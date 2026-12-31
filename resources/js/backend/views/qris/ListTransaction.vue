<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">List Transaksi QRIS</h3>
        <div class="card-options">
          <b-form inline @submit.prevent="onSubmit" v-if="$app.user.is_super_admin">
            <b-form-radio-group
              id="filter"
              buttons
              button-variant="outline-primary"
              name="filter"
              class="mx-auto"
            >
              <b-input-group class="ml-3">

                <p-datepicker
                  ref="dateSelected"
                  id="dateSelected"
                  name="dateSelected"
                  input-class="form-control"
                  :required="true"
                  :typeable="false"
                  :calendar-button="true"
                  v-model="dateSelected" 
                  value-format="yyyy-dd-MM"
                  calendar-button-icon="fe fe-calendar"
                  :bootstrap-styling="true"
                  :md-model-type="String"
                  :format="formatDate"
                  value-type="formatDate"
                  :clear-button="true"
                  clear-button-icon="fe fe-x-circle"
                  @input="setFilter()"
                >
                </p-datepicker>

                <b-input-group-append>
                  <b-button type="submit" variant="primary">Sync Data</b-button>
                </b-input-group-append>
              </b-input-group>
            </b-form-radio-group>
          </b-form>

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

          <b-button
            v-if="$app.user.is_super_admin"
            to="/qris/upload-trx"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Upload CSV Transaksi QRIS"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
          
        </div>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.qris.search"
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
  name: 'ListTransaction',
  mixins: [table],
  data() {
    return {
      dateSelected: '',
      syncLoading: false,
      modelName: 'qris',
      resourceRoute: 'qris',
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
    },
    onSubmit(){
      if (this.dateSelected == undefined || this.dateSelected === '') {
        this.$app.alert.error('Tanggal tidak boleh kosong')
        return;
      } 
      this.syncLoading = true;
      this.resp = null;
      this.$http.post(this.$app.route('admin.qris.sync', {date : moment(this.dateSelected).format('yyyy-MM-DD')}))
        .then(res => {
          this.resp = res;
          this.syncLoading = false;
          if (res.data.status === true) {
              this.onContextChanged();
              this.$app.alert.success(res.data.message)
            } else {
              this.$app.alert.warning(res.data.message)
            }
        })
        .catch(error => {
          this.syncLoading = false;
          this.$app.alert.error(this.resp.data.message);
          })
        .finally(() => {
          this.syncLoading = false;
          if (this.resp.data.status == true) {
            this.onContextChanged();
            this.$app.alert.success(this.resp.data.message)
          } else {
            this.$app.alert.warning(this.resp.data.message)
          }
        })
    },
  }
}
</script>