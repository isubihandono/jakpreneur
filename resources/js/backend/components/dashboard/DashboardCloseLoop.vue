<template>
  <section class="width-max">

    <!-- <b-row>
      <b-col lg="12">
        <b-card>
          <b-card-title>
            <h4 class="text-center">Statistik Data Closeloop</h4>
          </b-card-title>
          <template>
            <b-tabs class="mt-4 tabs-closeloop d-md-down-none" lazy>
              <b-tab title="Statistik Closeloop" class="classification m-0">
                <div class="tab-actions">
                  <div class="filter d-flex align-items-center">
                    <b-row>
                      <b-col lg="7" md="12" sm="12">
                        <b-form-checkbox-group
                         v-model="selectedCheckbox"
                         :options="checkbox"
                         value-field="value"
                         text-field="name"
                         :disabled="loadingStatistikCloseloop"
                        >

                        </b-form-checkbox-group>
                      </b-col>
                    </b-row>
                  </div>
                </div>
                <b-tabs content-class="mt-3" align="left" class="mt-5 dshbrd-indikator" pills lazy>
                  <b-tab title="Statistik" active>
                    <div class="text-center">
                      <statistic-closeloop :loading="loadingStatistikCloseloop" :tahun="selectedCheckbox"></statistic-closeloop>
                    </div>
                  </b-tab>
                </b-tabs>
              </b-tab>
            </b-tabs>
          </template>
        </b-card>
      </b-col>
    </b-row> -->

    <b-row>
      <!-- start colom for filter -->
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
      <!-- end for colom filter -->
      <b-col lg="12">
        <closeloop :tahun="tahun"></closeloop>
      </b-col>
    </b-row>


    <b-card class="p-3">
      <!-- <b-card-title><h4>Event</h4></b-card-title> -->
      <b-row>
        <b-col lg="6" md="12" sm="12">
          <b-card ref="chartTopEvent" class="shadow rounded-card">
            <b-card-title><h4 class="text-center">Gerai Penjualan Terbanyak</h4></b-card-title>
            <b-card-body class="text-center text-uppercase pb-2 mb-4">
              <ve-loading :active="loadingCLoseloop" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <figure>
                <chart
                  :options="chart_closeLoop"
                  :init-options="initOptions"
                  ref="barTopEvent"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-card-body>
          </b-card>
        </b-col>
        <b-col lg="6" md="12" sm="12">
          <b-card ref="chartTopEvent" class="shadow rounded-card">
            <b-card-title><h4 class="text-center">Jumlah Transaksi 6 SKPD</h4></b-card-title>
            <b-card-body class="text-center">
              <ve-loading :active="loadingTrxCloseloopSkpd" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <figure>
                <chart
                  :options="chart_trx_skpd"
                  :init-options="initOptions"
                  ref="barTopEvent"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-card-body>
          </b-card>
        </b-col>
        <b-col lg="6" md="12" sm="12">
          <b-card ref="chartTopEvent" class="shadow rounded-card">
            <b-card-title><h4 class="text-center">Nilai Transaksi 6 SKPD</h4></b-card-title>
            <b-card-body class="text-center">
              <ve-loading :active="loadingNilaiTrxCloseloop" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <figure>
                <chart
                  :options="chart_nilai_trx"
                  :init-options="initOptions"
                  ref="barTopEvent"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-card-body>
          </b-card>
        </b-col>
        <!-- <b-col lg="6" md="12" sm="12">
          <b-card ref="chartTopUmkm" class="shadow rounded-card">
            <b-card-title><h4 class="text-center">Produk Penjualan Terbanyak</h4></b-card-title>
            <b-card-body class="text-center">
              <ve-loading :active="loadingTopPenjualan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <figure>
                <chart
                  :options="chart_top_penjualan"
                  :init-options="initOptions"
                  ref="barTopUmkm"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-card-body>
          </b-card>
        </b-col> -->

        <b-col lg="6" md="12" sm="12">
          <b-card ref="chartTopUmkm" :style="`min-height:${chartHeight+20}px;max-height:${chartHeight+20}px`" class="shadow rounded-card">
            <b-card-title>
              <div class="d-flex justify-content-start align-content-center ">
                <div class="dashb-icon sm text-secondary align-self-center">
                  <i class="fe fe-shopping-bag"></i>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="h5 mb-0 title">Produk Penjualan Terbanyak</div>
                </div>
                <div class="d-flex flex-row-reverse">
                  <b-dropdown size="sm" class="mt-n1 mb-0" right no-caret variant="link" toggle-class="text-decoration-none">
                    <template slot="text">
                      <span v-b-tooltip.hover title="Export">
                        <i class="fe fe-more-vertical"></i>
                      </span>
                    </template>
                    <b-dropdown-item-button @click.prevent="exportDataByTopProduk">
                      <span>
                        <i class="fe fe-download"></i> Export Top Produk
                      </span>
                    </b-dropdown-item-button>
                  </b-dropdown>
                </div>
              </div>
            </b-card-title>
            <ve-loading :active="loadingTopPenjualan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <ul class="list-unstyled list-unstyled-border chart-jenis-usaha" :style="`min-height:${chartHeight-85}px;max-height:${chartHeight-85}px`">
              <li class="media" v-for="topProducts in series_by_TopProduct" :key="topProducts.nama">
                <div class="media-body">
                  <div class="float-right"><div class="font-weight-600 text-muted text-small">{{ topProducts.transaksi }} Total Transaksi</div></div>
                  <div class="media-title">{{ topProducts.material }}</div>
                  <div class="mt-1">
                    <div class="budget-price">
                      <b-progress
                        :value="(parseInt(topProducts.transaksi) / totalTransaksi) * 100"
                        class="budget-price-square"
                        animated>
                      </b-progress>
                      <!-- <div class="budget-price-label">{{ (parseInt(topProducts.transaksi) / totalTransaksi)*100 | numeral('0,0.[00]') }}%</div> -->
                      <br>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </b-card>
        </b-col>

      </b-row>
    </b-card>
  </section>
</template>
<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/theme/macarons'
import moment from 'moment'

import Pivot from '../Plugins/PivotTable/Pivot'
import PivotTable from '../Plugins/PivotTable/PivotTable'
import Hashids from 'hashids'
import Closeloop from '@/backend/components/dashboard/_closeloop/TrxCloseLoop.vue'
import StatisticCloseloop from '@/backend/components/dashboard/_closeloop/_statisticCloseloop.vue'
import * as chartCloseloop from '@/frontend/data/closeloop'


export default {
  name: 'DashboardCloseLoop',
  components: {
    chart: ECharts,
    Pivot,
    PivotTable,
    Closeloop,
    StatisticCloseloop
  },
  data() {
    return {
      theme: 'shine',
      tahun: null,
      initOptions: {
        renderer: 'canvas'
      },
      loadingStatistikCloseloop: false,
      loadingCLoseloop: false,
      loadingTrxCloseloopSkpd: false,
      loadingNilaiTrxCloseloop: false,
      loadingTopPenjualan: false,
      loadingPivotSkpd: false,
      loadingIndikatorEvent: false,

      series_by_ik: {}, //ik
      series_indikator_persentase: {}, //persentase,

      pivotActive: false,
      showTotalSkpd: true,
      showUkpd: false,
      asyncDataSkpd: [],
      linkStatus:false,

      chart_closeLoop: {},
      chart_trx_skpd: {},
      chart_nilai_trx: {},
      // chart_top_penjualan: {},
      series_by_TopProduct:[],
      visibleRows: [],
      filters: [],
      checkbox: [],
      selectedFilter: null,
      selectedCheckbox: [],
      filterStatus: true,
      totPercent: 0,
      chartHeight: 465,
      fieldSkpd: [
        {
          getter: item =>{
            let jumlah = 'Jumlah'
            return JSON.stringify({ tipe:'jumlah', kode: item.jumlah, nama: jumlah })
          },
          label: 'Jumlah',
          headerSlotName: 'jumlah_HEADER'
        },
        {
          getter: item =>{
            let jk = item.gender == 'L' || item.gender == 1 ? 'Laki-laki' : 'Perempuan'
            return JSON.stringify({ tipe:'gender', kode: item.gender, nama: jk })
          },
          label: 'Jenis Kelamin',
          headerSlotName: 'gender_HEADER'
        },
        {
          getter: item =>{
            let nama = item.kelompok_sasaran_urutan + '. ' + item.kelompok_sasaran
            return JSON.stringify({ tipe:'kelompok_sasaran', kode: item.kelompok_sasaran_urutan, nama: nama })
          },
          label: 'Harapan Bergabung',
          headerSlotName: 'kelompok_sasaran_HEADER'
        }
      ],
      rowFieldSkpd: [
        {
          getter: item => {
            return JSON.stringify({ tipe:'skpd', kode: item.kode_skpd, nama: item.skpd })
          },
          label: 'SKPD',
          showHeader: true,
          headerSlotName: 'skpd_HEADER'
        }
      ],
      colFieldSkpd: [
        {
          getter: item =>{
            let indikator = item.gender == 'L' || item.gender == 1 ? 'Laki-laki' : 'Perempuan'
            return JSON.stringify({ tipe:'gender', kode: item.gender, nama: indikator })
          },
          label: 'Jenis Kelamin',
          headerSlotName: 'gender_HEADER'
        },
        {
          getter: item => {
            let nama = item.urutan_tahapan + '.' + item.tahapan
            return JSON.stringify({ tipe:'tahapan', kode: item.urutan_tahapan, nama: nama })
          },
          label: 'Tahapan PKT',
          headerSlotName: 'tahapan_HEADER'
        }
      ],
      defaultShowSettings: false,
      reducerSkpd: (sum, item) => {
        return sum + item.jumlah
      },
      layout:{
        footer:true
      }
    }
  },
  computed: {
    totalPeserta: function() {
      return this.visibleRows.reduce((accum, item) => {
        return accum + parseFloat(item.total_trx)
      }, 0.00)
    },
    totalBelumInput: function() {
      return this.visibleRows.reduce((accum, item) => {
        let belum = parseFloat(item.total_trx) - parseFloat(item.sudah_input)
        return accum + parseFloat(belum)
      }, 0.00)
    },
    totalTransaksi: function() {
      var sum = 0
      sum = this.series_by_TopProduct.reduce(function(accumulator, item) {
        return accumulator + parseInt(item.transaksi)
      }, 0)
      return sum
    },
  },
  watch: {
    selectedFilter(newVal) {
      this.tahun = this.selectedFilter
      this.loadCloseloop(true)
    },
    selectedCheckbox(newVal){
      this.startCheckboxCloseloop()
    }
  },
  created() {
    this.getCheckbox()
    this.getFilters()
    this.loadCloseloop()
    // this.loadChartEvent()
  },
  methods: {
    onSubmit() {
      this.loadCloseloop(true)
    },
    onFilter() {
      this.tahun = this.selectedFilter
      this.loadCloseloop(true)
    },
    loadCloseloop(submit=false) {
      let vm = this
      if (submit == false) {
        this.tahun = this.filterSelected=='all' ? this.filterSelected : moment().format('YYYY')
      }

      // Chart Gerai Penjualan terbanyak

      vm.loadingCLoseloop = true
      this.$http.get(
        route('admin.dashboard.getGeraiTrxTop', this.tahun)
      ).then(data => {
        vm.chart_closeLoop = chartCloseloop.getTopTrxGerai(data.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingCLoseloop = false)

      // Chart jumlah transaksi 6 skpd
      vm.loadingTrxCloseloopSkpd = true
      this.$http.get(
        route('admin.dashboard.trxSkpd', this.tahun)
      ).then(data => {
        vm.chart_trx_skpd = chartCloseloop.getTotalTrxSkpd(data.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingTrxCloseloopSkpd = false)


      // Chart Nilai Transaksi 6 SKPD

      vm.loadingNilaiTrxCloseloop = true
      this.$http.get(
        route('admin.dashboard.nilaiTrxSkpd', this.tahun)
      ).then(data => {
        vm.chart_nilai_trx = chartCloseloop.getTopSkpd(data.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingNilaiTrxCloseloop = false)



      // chart Produk Penjualan Terbanyak
      // vm.loadingTopPenjualan = true
      // this.$http.get(
      //   route('admin.dashboard.trxTopProduct', this.tahun)
      // ).then(data => {
      //   vm.chart_top_penjualan = chartCloseloop.getTopProduct(data.data, this.tahun)
      // }).catch(error => {
      //   vm.$app.error(error)
      // }).finally(()=> vm.loadingTopPenjualan = false)

      vm.loadingTopPenjualan = true
      this.$http.get(
        route('admin.dashboard.trxTopProduct', this.tahun)
      ).then(data => {
        vm.series_by_TopProduct = data.data, this.tahun
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingTopPenjualan = false)
    },


    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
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
    async getCheckbox(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.filters`)
      )

      this.checkbox = data
      let cy = _.filter(data, { 'cy': true }).map(v => v.value)
      this.selectedCheckbox = cy
    },
    startCheckboxCloseloop() {
      this.onCheckboxCloseloop('', () => {})
    },
    onCheckboxCloseloop(search, loading) {
      this.loadingStatistikCloseloop = true
      this.checkboxCloseloop(loading, search, this)
    },
    checkboxCloseloop: _.debounce((loading, search, vm) => {
      vm.loadingStatistikCloseloop = false
    }, 400),
    exportDataByTopProduk() {
      const params = {
        tahun:this.tahun,
      }
      const encParam = this.encryptParams(JSON.stringify(params))
      this.loadingExport=true
      window.location = this.$app.route('admin.dashboard.top-sales-product', {params:encParam})
      setTimeout(() => {
        this.loadingExport=false
      }, 3500);
    },
  }
}
</script>
