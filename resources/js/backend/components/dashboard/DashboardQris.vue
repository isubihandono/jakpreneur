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

                <div class="ml-auto">
                  <b-dropdown
                  v-if="!$app.user.is_admin_bpk"
                  size="sm"
                  class="mt-n1 mb-0"
                  right
                  no-caret
                  variant="link"
                  toggle-class="text-decoration-none"
                  >
                  <template slot="text">
                    <b-button variant="light" class="mr-n2 btn-more x-close" pill v-b-tooltip.hover title="Exsport"><i class="fe fe-more-vertical"></i></b-button>
                  </template>
                  <b-dropdown-item-button @click.prevent="exportDataTransaksi">
                    <span>
                      <i class="fe fe-download"></i> Export Transaksi QRIS
                    </span>
                  </b-dropdown-item-button>
                  <b-dropdown-item-button @click.prevent="exportDataDaftar">
                    <span>
                      <i class="fe fe-download"></i> Export User QRIS
                    </span>
                  </b-dropdown-item-button>

                </b-dropdown>
              </div>



            </div>

          </b-card>
        </b-col>
        <!-- <b-col lg="12" md="12" sm="12">
          <b-card> -->
            <div id="dashboard-verifikasi" class="dashboard-jakpreneur">
              <b-row no-gutters>
                <ve-loading :active="loadingCardOrange" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <!-- <b-col lg="3" md="3" sm="12">
                  <b-card class="bg-gradient-danger card-img-holder text-white card--orange">
                    <div class="d-flex justify-content-start align-content-center align-items-center">

                      <div class="pl-3 align-self-center flex-grow-1">
                        <div class="content-dashboard">
                          <div class="total-peserta mb-2">
                            <h1>
                              {{ seriesTotalPesertaPra.total_peserta_pra_qris | numeral('0,0.') }}
                              <p style="font-size: 15px;" class="title-suffix">Orang</p>
                            </h1>
                          </div>
                        </div>
                        <div style="font-size: 18px;" class="title small text-white">Total Peserta QRIS</div>
                      </div>

                      <h3 class="mb-0">
                        <i class="fe fe-arrow-right"></i>
                      </h3>
                    </div>
                  </b-card>
                </b-col> -->
                <b-col sm="12" md="12" lg="12">
                  <b-row no-gutters>
                    <b-col lg="6" md="6" sm="6" style="text-align: center;">
                      <b-button class="card--orange" variant="outline-primary w-75 p-3 mb-1 danger" @click="FilterStatus('total_peserta_qris')">
                        <div class="d-flex justify-content-start align-content-center">
                          <div class="dashb-icon dashb-icon--orange align-self-center"   >
                            <fa-icon icon="chevron-circle-up"></fa-icon>
                          </div>
                          <div class="pl-3 align-self-center flex-grow-1">
                            <div class="content-dashboard">
                              <div class="total-peserta mb-0">
                                {{ seriesTotalPesertaPra.total_peserta_pra_qris | numeral('0,0.') }}
                                <span class="title-suffix">Orang</span>
                              </div>
                            </div>
                            <div class="title small text-white">
                                Total Peserta QRIS
                            </div>
                          </div>
                        </div>
                      </b-button>
                    </b-col>
                    <b-col lg="6" md="6" sm="6" style="text-align: center;">
                      <b-button class="card--orange" variant="outline-primary w-75 p-3 mb-1 danger" @click="FilterStatus('total_peserta_qris')">
                        <div class="d-flex justify-content-start align-content-center">
                          <div class="dashb-icon dashb-icon--orange align-self-center"  @click.prevent="exportDataDaftar" >
                            <fa-icon icon="user"></fa-icon>
                          </div>
                          <div class="pl-3 align-self-center flex-grow-1">
                            <div class="content-dashboard">
                              <div class="total-peserta mb-0">
                                {{seriesTotalPesertaQris.total_peserta_qris | numeral('0,0.')}}
                                <span class="title-suffix">Orang</span>
                              </div>
                            </div>
                            <div class="title small text-white">
                              Peserta Terdaftar Qris
                            </div>
                          </div>
                        </div>
                      </b-button>
                    </b-col>
                  </b-row>

                  <b-row no-gutters>
                    <b-col lg="6" md="6" sm="6" style="text-align: center;">
                      <b-button class="card--orange" variant="outline-primary w-75 p-3 mb-1 danger" @click="FilterStatus('total_qris')">
                        <div class="d-flex justify-content-start align-content-center">
                          <div class="dashb-icon dashb-icon--orange align-self-center" >
                            <fa-icon icon="envelope"></fa-icon>
                          </div>
                          <div class="pl-3 align-self-center flex-grow-1">
                            <div class="content-dashboard">
                              <div class="total-peserta mb-0">
                                {{ seriesTotalQris.total_qris | numeral('0,0.') }}

                                <span class="title-suffix">Transaksi</span>
                              </div>
                            </div>
                            <div class="title small text-white">Keseluruhan Transaksi Qris</div>
                          </div>
                        </div>
                      </b-button>
                    </b-col>
                    <b-col lg="6" md="6" sm="6" style="text-align: center;">
                      <b-button class="card--orange" variant="outline-primary w-75 p-3 mb-1 danger" @click="FilterStatus('total_peserta_qris')">
                        <div class="d-flex justify-content-start align-content-center">
                          <div class="dashb-icon dashb-icon--orange align-self-center"   >
                            <fa-icon icon="chevron-circle-up"></fa-icon>
                          </div>
                          <div class="pl-3 align-self-center flex-grow-1">
                            <div class="content-dashboard">
                              <div class="total-peserta mb-0">
                                {{seriesTotalQrisTrans.total_transaksi_qris | numeral('0,0.')}}
                                <span class="title-suffix">Rupiah</span>
                              </div>
                            </div>
                            <div class="title small text-white">
                              Total Value Transaksi
                            </div>
                          </div>
                        </div>
                      </b-button>
                    </b-col>
                  </b-row>
                </b-col>
              </b-row>
            </div>
            <!-- </b-card>
            </b-col> -->
            <!-- Filter END -->
          </b-card>

          <b-card>
            <!-- Tab Chart Qris START -->
            <b-col lg="12">
              <tab-chart-qris :tahun="this.monthYear"></tab-chart-qris>
            </b-col>
            <!-- Tab Chart Qris END -->
          </b-card>
          <hr>
          <b-row>
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartTopEorder" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Top 5 Transaksi QRIS</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingTopTransaksi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                    :options="chart_top_transaksi"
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
                <b-card-title><h4 class="text-center">Top 5 Merchant QRIS</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingTopMerchant" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                    :options="chart_top_merchant"
                    :init-options="initOptions"
                    ref="barTopUmkm"
                    :theme="theme"
                    autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col>

            <b-col lg="12" md="12" sm="12">
              <b-card>
                <top5-event :tahun="this.monthYear"></top5-event>
              </b-card>
            </b-col>

            <b-col lg="12" md="12" sm="12">
              <b-card>
                <event-qris></event-qris>
              </b-card>
            </b-col>

            <b-col lg="12" md="12" sm="12">
              <b-card>
                <active-qris-user></active-qris-user>
              </b-card>
            </b-col>

            <b-col lg="12" md="12" sm="12">
              <b-card>
                <list-peserta-qris :filter_message="filter_message"></list-peserta-qris>
              </b-card>
            </b-col>



          </b-row>
          <!-- </b-card> -->

        </b-row>
      </b-container>
    </section>
  </template>

  <script>
  import ECharts from 'vue-echarts'
  import 'echarts/lib/chart/pie'
  import 'echarts/theme/shine'
  import * as chartQris from '../../../frontend/data/qris'
  // import DashboardIndikator from './DashboardIndikator'
  import moment from 'moment'
  import _ from 'lodash'
  import table from '../../mixins/table'

  // import Pivot from '../Plugins/PivotTable/Pivot'
  // import PivotTable from '../Plugins/PivotTable/PivotTable'
  import Hashids from 'hashids'
  import TabChartQris from '@/backend/components/dashboard/parts/qris/TabChartQris'
  import EventQris from '@/backend/components/dashboard/parts/qris/EventQris'
  import ListPesertaQris from '@/backend/components/dashboard/parts/qris/ListPesertaQris'
  import StatisticChartQris from '@/backend/components/dashboard/parts/qris/statisticChartQris'
  import Top5Event from '@/backend/components/dashboard/parts/qris/Top5Event'
  import ActiveQrisUser from '@/backend/components/dashboard/parts/qris/ActiveQrisUser'

  export default {
    name: 'DashboardQris',
    components: {
      chart: ECharts,
      TabChartQris,
      EventQris,
      ListPesertaQris,
      ActiveQrisUser,
      StatisticChartQris,
      Top5Event
    },
    mixins: [table],
    data() {
      return {
        filter_message : null,
        seriesTotalPesertaQris: [],
        seriesTotalPesertaPra: [],
        seriesTotalQrisTrans: [],
        seriesTotalQrisBelumAktivasi: [],
        seriesTotalQris: [],
        seriesTotalBelumQris: [],
        theme: 'shine',
        sumData: null,
        monthYear: '',
        // tahun: new Date().getFullYear(),
        tahun: null,
        loadingAllEvent: false,
        loadingIndikator: false,
        loadingIndikatorEvent: false,
        loadingTopTransaksi: false,
        loadingTopMerchant: false,
        loadingCardOrange: false,
        // loadingJenisUsaha: false,
        // loadingSKPDPembina: false,
        // loadingPktNonPkt: false,
        loadingSeriesIndokatorOmset: false,
        loadingSeriesIndikatorAset: false,
        loadingSeriesIndikatorTK: false,
        loadingSeriesOmset: false,
        series_omset: [],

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
        chart_top_transaksi: {},
        chart_top_merchant: {},
        pie_jenis_usaha: {},
        // pie_skpd_event: {},
        // pie_peserta_event: {},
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

          loading: false,
        }
      },
      watch: {
        selectedFilter(newVal) {
          this.monthYear = this.selectedFilter
          this.loadChartEvent(true)
        },
        selectedFilters(newVal) {
          this.startFilterIndikator()
        },
      },
      created() {
        // this.totalPesertaQris()
        // this.totalQris()
        // this.totalBelumQris()
        this.getFilters()
        this.getFilter()
        this.loadChartEvent()
      },

      methods:
      {
        onSubmit() {
          this.loadChartEvent(true)
        },
        onFilter() {
          this.monthYear = this.selectedFilter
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

          //top 5 Transaksi
          // -----------------------------------------------------
          vm.loadingTopTransaksi = true
          this.$http.get(
          route('admin.dashboard.statistik_top5_transaksi', {tahun:this.monthYear})
          ).then(data => {
            vm.chart_top_transaksi = chartQris.getTop5Transaksi(data.data, this.monthYear)
          }).catch(error => {
            vm.$app.error(error)
          }).finally(()=> vm.loadingTopTransaksi = false)


          //top 5 merchant
          // -----------------------------------------------------
          vm.loadingTopMerchant = true
          this.$http.get(
          route('admin.dashboard.statistik_top5_merchant', {tahun:this.monthYear})
          ).then(data => {
            vm.chart_top_merchant = chartQris.getTop5Merchant(data.data, this.monthYear)
          }).catch(error => {
            vm.$app.error(error)
          }).finally(()=> vm.loadingTopMerchant = false)

          this.loadingCardOrange = true
          this.$http.get(
          route('admin.dashboard.statistik_total_qris', {tahun:this.monthYear})
          ).then(data => {
            this.seriesTotalQris = data.data
          }).catch(error => {
            this.$app.error(error)
          }).finally(() => (this.loadingCardOrange = false))

          this.loadingCardOrange = true
          this.$http
          .get(route('admin.dashboard.statistik_total_peserta_qris', {tahun:this.monthYear}))
          .then(data => {
            this.seriesTotalPesertaQris = data.data
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loadingCardOrange = false))

          this.loadingCardOrange = true
          this.$http
          .get(route('admin.dashboard.statistik_total_transaksi_qris', {tahun:this.monthYear}))
          .then(data => {
            this.seriesTotalQrisTrans = data.data
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loadingCardOrange = false))

          //total peserta qris pra / data netzme
          this.loadingCardOrange = true
          this.$http
          .get(route('admin.dashboard.statistik_total_peserta_qris_pra', {tahun:this.monthYear}))
          .then(data => {
            this.seriesTotalPesertaPra = data.data
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loadingCardOrange = false))

          // total data belum aktivasi
          this.loadingCardOrange = true
          this.$http
          .get(route('admin.dashboard.statistik_total_peserta_qris_belum_aktivasi', {tahun:this.monthYear}))
          .then(data => {
            this.seriesTotalQrisBelumAktivasi = data.data
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loadingCardOrange = false))

          this.loadingCardOrange = true
          this.$http
          .get(route('admin.dashboard.statistik_total_belum_qris', {tahun:this.monthYear}))
          .then(data => {
            this.seriesTotalBelumQris = data.data
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loadingCardOrange = false))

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

          async FilterStatus(filter_message) {
            this.filter_message = filter_message
          },
          async exportDataTransaksi() {
            window.location = this.$app.route('admin.dashboard.export_total_qris', {tahun:this.monthYear})
          },
          async exportDataDaftar() {
            window.location = this.$app.route('admin.dashboard.export_total_peserta_qris', {tahun:this.monthYear})
          },
          async exportDataBelum() {
            window.location = this.$app.route('admin.dashboard.export_total_belum_qris')
          },


        }
      }
    </script>

    <style lang="scss" scoped>

    .dashboard-jakpreneur {
      .bg-gradient-danger{
      background: linear-gradient(to right, #ffbf96, #fe7096) !important;
    }
      .dashb-icon {
        position: relative;
        overflow: hidden;
        &.slashed-right {
          &::before {
            position: absolute;
            bottom: 0;
            left: -18px;
            content: '';
            height: 100%;
            width: 100%;
            border-right: 5.5px solid rgb(220, 220, 220);
            transform: skew(45deg);
          }
        }
        &.slashed-left {
          &::after {
            position: absolute;
            bottom: 0;
            left: -18px;
            content: '';
            height: 100%;
            width: 100%;
            border-right: 5.5px solid rgb(220, 220, 220);
            transform: skew(-45deg);
          }
        }

        &--gray {
          color: rgb(195, 195, 195);
        }
        &--gray-light {
          color: rgb(220, 220, 220);
        }
      }
    }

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

    .card {
      &--orange {
        color: var(--white);
        background: rgba(var(--brand-color), 0.85);
      }
    }
  </style>

