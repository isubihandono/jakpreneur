<template>
  <section>
    <b-container>
      <b-row>

        <b-card>

          <!-- Filter Start -->
          <b-col lg="12">
            <b-card>
              <div class="d-flex align-items-center">
                <div class="mr-3 small">
                  Filter Tahun :
                </div>
                <b-form-select
                  v-model="selectedFilter"
                  :options="filters"
                  value-field="value"
                  class="w-25"
                  text-field="name"
                ></b-form-select>
              </div>
            </b-card>
          </b-col>
          <!-- Filter END -->

          <!-- Omset Indikator EOrder START -->
          <b-col lg="12">
            <omset-indikator-eorder :tahun="tahun"></omset-indikator-eorder>
          </b-col>
          <!-- Omset Indikator EOrder END -->
        </b-card>
        <hr>

        <!-- <b-card>
          <b-card-title><h4 class="text-center">Statistik Data E-order</h4></b-card-title>
          <template>
            <b-tabs class="mt-4 tabs-tahapan d-md-down-none" lazy>

              <b-tab title="Indikator" class="classification m-0">
                <div class="tab-actions">
                  <div class="filter d-flex align-items-center">
                    <b-row>
                      <b-col lg="7" md="12" sm="12">
                        <b-form-checkbox-group
                          v-model="selectedFilters"
                          :options="filter"
                          value-field="value"
                          text-field="name"
                          :disabled="loadingIndikator"
                        ></b-form-checkbox-group>
                      </b-col>
                     </b-row>
                  </div>
                </div>

                <b-tabs content-class="mt-3" align="left" class="mt-5 dshbrd-indikator" pills lazy>
                  <b-tab title="Omset" active>
                    <div class="text-center">
                      <statistic-chart :loading="loadingIndikator" :tahun="selectedFilters"></statistic-chart>
                    </div>
                  </b-tab>

                </b-tabs>
              </b-tab>
            </b-tabs>
          </template>
        </b-card>
        <hr> -->

        <b-card class="p-3">
          <b-card-title><h4>E-Order</h4></b-card-title>
          <b-row>
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartTopEorder" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Omset E-Order PerSKPD</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingTopEorder" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="chart_top_eorder"
                      :init-options="initOptions"
                      ref="barTopEorder"
                      :theme="theme"
                      autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col>
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartTopUmkm" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Top 5 Peserta E-Order / UMKM</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingTopUmkm" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="chart_top_umkm"
                      :init-options="initOptions"
                      ref="barTopUmkm"
                      :theme="theme"
                      autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col>
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartSkpdPembina" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">SKPD Pembina E-Order</h4></b-card-title>
                <div class="d-flex flex-row-reverse">

                  <b-dropdown size="sm" class="mt-n1 mb-0" right no-caret variant="link" toggle-class="text-decoration-none">
                    <template slot="text">
                      <span v-b-tooltip.hover title="Export">
                        <i class="fe fe-more-vertical"></i>
                      </span>
                    </template>
                    <b-dropdown-item-button @click.prevent="exportDataSkpdPembinaEorder">
                      <span>
                        <i class="fe fe-download"></i> Export SKPD Pembina E-Order
                      </span>
                    </b-dropdown-item-button>
                  </b-dropdown>
                </div>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingSKPDPembina" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="pie_skpd_event"
                      :init-options="initOptions"
                      ref="pieSkpdPembina"
                      :theme="theme"
                      autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col>
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartPesertaEvent" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Peserta E-Order PKT dan Non PKT</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingPktNonPkt" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="pie_peserta_event"
                      :init-options="initOptions"
                      ref="piePesertaEvent"
                      :theme="theme"
                      autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col>
          </b-row>
        </b-card>

        <!-- INDIKATOR KEBERHASILAN -->
        <b-card class="p-3 width-max" v-if="false">
          <b-card-title><h4>Indikator Keberhasilan</h4></b-card-title>
          <b-row>
            <b-col lg="12">
              <b-card ref="chartPesertaEvent" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Omset</h4></b-card-title>
                <ve-loading :active="loadingSeriesIndikatorOmset" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_omset"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
            <b-col lg="6">
              <b-card ref="chartIndikatorAset" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Aset</h4></b-card-title>
                <ve-loading :active="loadingSeriesIndikatorAset" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_aset"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
            <b-col lg="6">
              <b-card ref="chartIndikatorTK" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Tenaga Kerja</h4></b-card-title>
                <ve-loading :active="loadingSeriesIndikatorTK" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_tk"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
          </b-row>
        </b-card>
      </b-row>
    </b-container>
  </section>
</template>

<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/theme/shine'
import * as chartEorder from '../../../frontend/data/eorder'
// import DashboardIndikator from './DashboardIndikator'
import moment from 'moment'
import _ from 'lodash'

import Pivot from '../Plugins/PivotTable/Pivot'
import PivotTable from '../Plugins/PivotTable/PivotTable'
import Hashids from 'hashids'
import OmsetIndikatorEorder from '@/backend/components/dashboard/_indikator/OmsetIndikatorEorder.vue'
import StatisticChart from '@/backend/components/dashboard/_indikator/_statisticChart.vue'

export default {
  name: 'DashboardEorder',
  components: {
    chart: ECharts,
    Pivot,
    PivotTable,
    OmsetIndikatorEorder,
    StatisticChart
    // , DashboardIndikator
  },
  data() {
    return {
      theme: 'shine',
      sumData: null,
      monthYear: '',
      // tahun: new Date().getFullYear(),
      tahun: null,
      loadingAllEvent: false,
      loadingIndikator: false,
      loadingIndikatorEvent: false,
      loadingTopEorder: false,
      loadingTopUmkm: false,
      loadingJenisUsaha: false,
      loadingSKPDPembina: false,
      loadingPktNonPkt: false,
      loadingSeriesIndokatorOmset: false,
      loadingSeriesIndikatorAset: false,
      loadingSeriesIndikatorTK: false,

      filterSelected: 'filter',
      selectedFilter: null,
      selectedFilters: [],
      filters: [],
      filter: [],
      filterStatus: true,
      filterOptions: [
        { text: 'Semua', value: 'all'},
        { text: 'Penyaringan berdasarkan tahun', value: 'filter'}
      ],

      chart_all_event: {},
      chart_indikator_eorder: {},
      chart_top_eorder: {},
      chart_top_umkm: {},
      pie_jenis_usaha: {},
      pie_skpd_event: {},
      pie_peserta_event: {},
      series_by_omset: {},
      series_by_aset: {},
      series_by_tk: {},

      initOptions: {
        renderer: 'canvas'
      },
      // filterStatus: false,
      // model: {
      //   filter_start: '',
      //   filter_end: '',
      //   filter_year: ''
      // },
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
      },
      formatDateTahun(date) {
        return moment(date).format('YYYY');
      },
    }
  },
  watch: {
    selectedFilter(newVal) {
      this.monthYear = this.selectedFilter
       this.tahun = this.selectedFilter
      // this.filterChartEvent()
      this.loadChartEvent(true)
    },
    selectedFilters(newVal) {
      this.startFilterIndikator()
    },
  },
  created() {
    this.getFilters()
    this.getFilter()
    this.loadChartEvent()
  },
  methods:
  {
    // onSubmit() {
    //   this.loadChartEvent('submit')
    // },
    // onFilter() {
    //   if(this.filterSelected == 'all') {
    //     this.loadChartEvent('filter')
    //   }
    //   else {
    //     this.monthYear = moment().format('YYYY')
    //   }
    // },
    onSubmit() {
      this.loadChartEvent(true)
    },
    onFilter() {
      this.tahun = this.selectedFilter
      this.loadChartEvent(true)
    },
    async clickDetailEvent(params) {
      this.$router.push({name: 'dashboard_detail_event', params: {tahun: params.value.date}})
    },
    async loadChartEvent(submit=false) {
      let vm = this
      // alert(submit);
      if (submit == false) {
        // this.monthYear = this.filterSelected=='all' ? this.filterSelected :'all'
        this.monthYear = this.filterSelected=='all' ? this.filterSelected : moment().format('YYYY')
      }

      // if (submit == 'created') {
        //top eorder/SKPD
        // -----------------------------------------------------
        vm.loadingTopEorder = true
        this.$http.get(
          route('admin.event-dashboard.top_eorder', this.monthYear)
        ).then(data => {
          vm.chart_top_eorder = chartEorder.getTopEorder(data.data, this.monthYear)
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingTopEorder = false)

        //top umkm
        // -----------------------------------------------------
        vm.loadingTopUmkm = true
        this.$http.get(
          route('admin.event-dashboard.top_umkm_eorder', this.monthYear)
        ).then(data => {
          vm.chart_top_umkm = chartEorder.getTopUmkmEorder(data.data, this.monthYear)
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingTopUmkm = false)


        // SKPD E-Order
        // -----------------------------------------------------
        vm.loadingSKPDPembina = true
        this.$http.get(
          route('admin.event-dashboard.skpd_pembina_eorder', this.monthYear)
        ).then(data => {
          let sumData = _.sumBy(data.data, 'jumlah')
          // let sumData = data.data.reduce((accum, obj) => accum + parseInt(obj.jumlah), 0)

          vm.pie_skpd_event = chartEorder.getSkpdPembina(data.data, this.monthYear, sumData)
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingSKPDPembina = false)

        //Peserta E-Order
        // -----------------------------------------------------
        vm.loadingPktNonPkt = true
        this.$http.get(
          route('admin.event-dashboard.peserta_event_eorder', this.monthYear)
        ).then(data => {
          vm.pie_peserta_event = chartEorder.getPesertaEvent(data.data, this.monthYear)
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingPktNonPkt = false)
      // }
    },
    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },
    exportDataSkpdPembinaEorder() {
      // const encParam = this.encryptParams(JSON.stringify({
      //   monthYear: 'all',
      // }))
      this.loadingExport=true
      // window.location = this.$app.route('admin.dashboard.exportDataSkpdPembinaEorder', {monthYear:encParam})
      window.location = this.$app.route('admin.dashboard.exportDataSkpdPembinaEorder')
      setTimeout(() => {
        this.loadingExport=false
      }, 3500);
    },
    async getFilters(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.filters`)
      )

      this.filters = data
      let cy = _.filter(data, { 'cy': true }).map(v => v.value)
      this.selectedFilter = cy?.pop()
      this.tahun = cy?.pop()
       this.filters.unshift({
        'name' : 'Semua Tahun',
        'value' : 'all'
      })
    },
    async getFilter(){
    let { data } = await this.$http.get(
        this.$app.route(`admin.filters`)
      )

      this.filter = data
      let cy = _.filter(data, { 'cy': true }).map(v => v.value)
      this.selectedFilters = cy
    },
    startFilterIndikator() {
      this.onFilterIndikator('', () => {})
    },
    onFilterIndikator(search, loading) {
      this.loadingIndikator = true
      this.filterIndikator(loading, search, this)
    },
    filterIndikator: _.debounce((loading, search, vm) => {
      vm.loadingIndikator = false
    }, 400),
  }
}
</script>

<style scoped>
.echarts {
  width: auto;
  height: 380px;
}
a.disabled:hover {
  text-decoration: none;
}
.rounded-card {
  border-radius:1rem !important;
}
.width-max{
  max-width: 100% !important;
}
</style>

