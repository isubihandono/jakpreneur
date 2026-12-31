<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">List Pendamping per SKPD</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Kpi Target')">
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.kpi-target.searchPendamping"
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
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="idphl" slot-scope="row">
            <span v-text="row.value"></span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              @click="addTarget(row.item)"
              variant="success"
              v-b-tooltip.hover
              id="modal-detail"
              title="Buat KPI Indikator"
              size="sm"
            >
              <i class="fe fe-plus"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <b-modal v-if="selectedPendamping" id="modal-1" hide-footer size="xl" :title="selectedPendamping.nama" v-model="showDetail">
      <form @submit.prevent="onSubmit">
        <b-card>
          <b-row class="my-3">
            <b-col>
              <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <div>
                <b-table
                  striped
                  hover
                  responsive
                  :items="pertanyaan"
                  :fields="fieldsModal"
                >
                  <template slot="indikator" slot-scope="row">
                    <span v-text="row.value"></span>
                  </template>
                  <template slot="kpi" slot-scope="row">
                    <span v-text="row.value" class="col-md-2"></span>
                  </template>
                  <!-- <template slot="bobot_kpi" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.value" :disabled="true"></b-form-input>
                  </template> -->
                  <template slot="target_tw1" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.target_tw1" :disabled="row.item.target_active == 0" placeholder="Target"></b-form-input>
                  </template>
                  <template slot="target_tw2" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.target_tw2" :disabled="row.item.target_active == 0" placeholder="Target"></b-form-input>
                  </template>
                  <template slot="target_tw3" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.target_tw3" :disabled="row.item.target_active == 0" placeholder="Target"></b-form-input>
                  </template>
                  <template slot="target_tw4" slot-scope="row">
                    <b-form-input class="col-md-6" v-model="row.item.target_tw4" :disabled="row.item.target_active == 0" placeholder="Target"></b-form-input>
                  </template>
                </b-table>
              </div>
            </b-col>
          </b-row>
        </b-card>
        <b-col md>
          <b-button
            class="mt-3"
            variant="outline-danger"
            block @click="hideModal"
          >{{ $t('buttons.back') }}
          </b-button>
        </b-col>
        <b-col md>
          <b-button
            type="submit"
            class="mt-2"
            variant="outline-success"
            block
            v-if="this.$app.user.can('Manage Kpi Target')"
          >{{ 'Save' }}
          </b-button>
        </b-col>
      </form>
    </b-modal>

  </div>
</template>

<script>
import table from '../../mixins/table'
import moment from 'moment'
import _ from 'lodash'

export default {
  name: 'KpiTargetPendamping',
  mixins: [table],
  props: ['id'],
  data(){
    return{
      modelName: 'kpitarget',
      resourceRoute: 'kpi-target',
      showDetail: false,
      selectedPendamping: null,
      loading: false,
      pendamping: null,
      pertanyaan:[],
      filter:{
        bulan: null,
        selected: null,
      },
      fields:[
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {key: 'nomor', label: '#'},
        {
          key: 'nama',
          label: 'Nama Lengkap',
          sortable: true
        },
        {
          key: 'idphl',
          label: 'idphl',
          class: 'text-center',
          sortable: true
        }
      ],
      fieldsModal: [
        {
          key: 'indikator',
          label: 'Indikator',
          class: 'nowrap align-left'
        },
        {
          key: 'kpi',
          label: 'KPI',
          class: 'wrap',
          sortable: true,
          size: 'sm'
        },
        // {
        //   key: 'bobot_kpi',
        //   label: 'Bobot KPI',
        //   class: 'justify-content-center',
        // },
        {
          key: 'target_tw1',
          label: 'Target TW 1',
          class: 'justify-content-center'
        },
        {
          key: 'target_tw2',
          label: 'Target TW 2',
          class: 'justify-content-center'
        },
        {
          key: 'target_tw3',
          label: 'Target TW 3',
          class: 'justify-content-center'
        },
        {
          key: 'target_tw4',
          label: 'Target TW 4',
          class: 'justify-content-center'
        },

      ],
      model: {
        id: null,
        pendamping_id: null,

        kpi_id: null,
        ref_kpi_pertanyaan_det_id: null,
        target: null,
      },
      actions: null,
    }
  },
  methods:{
    filterByMonth: _.debounce(function(date) {
      // console.log({date});
      this.filter.selected = moment(date).format('MMYYYY');
      // console.log('filter', this.filter.selected);
      setTimeout(() => this.onContextChanged(), 500);
    }, 100),
    async addTarget(item){
      this.selectedPendamping = item
      // this.model.pendamping_id = item.id
      this.fetchPertanyaan()
      return this.showDetail = true
    },
    async fetchPertanyaan(){
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.kpi-target.pertanyaan', { pendamping: this.selectedPendamping.slug_path })
      )
      this.pertanyaan = data
      this.loading = false
    },
    hideModal() {
      this.showDetail = false
    },
    async onSubmit(){
      this.loading = true
      let router = this.$router
      let action = this.$app.route(`admin.kpi-target.storeTarget`)
      // console.log(this.pertanyaan);
      // return false

      let params = {
        pendamping: {
          id: this.selectedPendamping.id,
          idphl: this.selectedPendamping.idphl
        },
        pertanyaan: this.pertanyaan
      }
      // console.log(params);
      // return false
      try {
        let { data } = await this.$http.post(action, params)
        // console.log(data);
        this.loading = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.loading = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    }

  },

}
</script>
