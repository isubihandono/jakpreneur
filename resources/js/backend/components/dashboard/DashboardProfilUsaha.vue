<template>
  <div id="dashboard-profil-usaha">
    <b-container fluid>
      <b-row>
        <b-col>

          <b-card body-class="p-3">

            <span class="float-left">
              <b-form inline @submit.prevent="onSubmit">
                <b-form-radio-group
                  id="filter"
                  v-model="filterSelected"
                  :options="filterOptions"
                  buttons
                  button-variant="outline-primary"
                  name="filter"
                  class="mx-auto"
                  @input="onFilter()"
                >

                </b-form-radio-group>
              </b-form>
            </span>

            <span class="float-right">
              <b-button pill size="sm" variant="success" @click="loadData()">
                <small>
                  <i class="fe fe-refresh-cw"></i> Refresh
                </small>
              </b-button>
            </span>

          </b-card>
        </b-col>
      </b-row>
      <b-row>
        <b-col lg="5">
          <b-card ref="chartProfUsaha" :style="`min-height:${chartHeight}px`">
            <b-card-title>
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon sm text-danger align-self-center">
                  <i class="fe fe-pie-chart"></i>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="h5 mb-0 title">Persentase Profil Usaha</div>
                </div>
              </div>

            </b-card-title>

            <ve-loading :active="loadingSeriesProfUsaha" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <figure>
              <chart
                :options="series_by_ProfUsaha"
                :init-options="initOptions"
                ref="pieProfUsaha"
                :theme="theme"
                autoresize
              ></chart>
            </figure>
          </b-card>
        </b-col>

        <b-col lg="7">
          <b-card ref="chartJenisUsaha" :style="`min-height:${chartHeight+20}px;max-height:${chartHeight+20}px`">
            <b-card-title>
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon sm text-secondary align-self-center">
                  <i class="fe fe-shopping-bag"></i>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="h5 mb-0 title">Berdasarkan Jenis Usaha </div>
                </div>
                <div class="d-flex flex-row-reverse">
                  <b-dropdown size="sm" class="mt-n1 mb-0" right no-caret variant="link" toggle-class="text-decoration-none">
                    <template slot="text">
                      <span v-b-tooltip.hover title="Export">
                        <i class="fe fe-more-vertical"></i>
                      </span>
                    </template>
                    <b-dropdown-item-button @click.prevent="exportDataByJenisUsaha">
                      <span>
                        <i class="fe fe-download"></i> Export Peserta
                      </span>
                    </b-dropdown-item-button>
                  </b-dropdown>
                </div>
              </div>
            </b-card-title>
            <ve-loading :active="loadingSeriesJenisUsaha" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <ul class="list-unstyled list-unstyled-border chart-jenis-usaha" :style="`min-height:${chartHeight-85}px;max-height:${chartHeight-85}px`">
              <li class="media" v-for="jenisUsahas in series_by_JenisUsaha" :key="jenisUsahas.nama">
                <div class="media-body">
                  <div class="float-right"><div class="font-weight-600 text-muted text-small">{{ jenisUsahas.jumlah }} Total Usaha</div></div>
                  <div class="media-title">{{ jenisUsahas.jenis_usaha }}</div>
                  <div class="mt-1">
                    <div class="budget-price">
                      <b-progress
                        :value="(parseInt(jenisUsahas.jumlah) / totalUsaha)*100"
                        class="budget-price-square"
                        animated>
                      </b-progress>
                      <div class="budget-price-label">{{ (parseInt(jenisUsahas.jumlah) / totalUsaha)*100 | numeral('0,0.[00]') }}%</div>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </b-card>
        </b-col>


      <b-col lg="3" class="d-flex align-items-stretch">
        <b-card bg-variant="info" class="card2 " >
          <ve-loading :active="loadingSeriesJenisUsaha" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h7 text-center">Jumlah Usaha Yang Dimiliki Peserta :</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h3 text-margin"
            >{{ totalUsaha | numeral('0,0.') }} Usaha</span>&nbsp;&nbsp;&nbsp;
            
          </b-card-body>
        </b-card>
      </b-col>

      <b-col lg="3" class="d-flex align-items-stretch">
        <b-card bg-variant="success" class="card2">
          <ve-loading :active="loadingSudahInputUsaha" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h7 text-center">Peserta Yang Sudah Input Profil Usaha :</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h3 text-margin"
            >{{ seriesSudahInput[0].total | numeral('0,0.') }} Orang</span>&nbsp;&nbsp;&nbsp;
            
          </b-card-body>
        </b-card>
      </b-col>

      <b-col lg="3" class="d-flex align-items-stretch">
        <b-card bg-variant="danger" class="card2">
          <ve-loading :active="loadingBelumPunyaUsaha" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h7 text-center">Peserta Yang Belum Input Profil Usaha :</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h3 text-margin"
            >{{ seriesBelumPunyaUsaha[0].total | numeral('0,0.') }} Orang</span>&nbsp;&nbsp;&nbsp;
            
          </b-card-body>
        </b-card>
      </b-col>

      <b-col lg="3" class="d-flex align-items-stretch">
        <b-card bg-variant="warning" class="card2">
          <ve-loading :active="loadingBelumInputUsaha" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-card-header class="h7 text-center">Peserta Yang Memiliki Profil Usaha Belum Verifikasi :</b-card-header>
          <b-card-body class="text-center">
            <span
              class="text-nowrap font-weight-bold h3 text-margin"
            >{{ seriesBelumInputUsaha[0].total_belum_input | numeral('0,0.') }} Orang</span>&nbsp;&nbsp;&nbsp;
           
          </b-card-body>
        </b-card>
      </b-col>



        <b-col>
          <b-card ref="statistikGoDigital" class="shadow rounded-card">
            <go-digital ref="goDigital"></go-digital>
          </b-card>
        </b-col>

        <b-col lg="12">
          <b-card ref="chartWilayah" class="shadow rounded-card">
            <b-card-title>
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon sm text-danger align-self-center">
                  <i class="fe fe-bar-chart-2"></i>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="h5 mb-0 title">Persebaran Usaha Jakpreneur Per Kecamatan</div>
                </div>
              </div>
            </b-card-title>
            <ve-loading :active="loadingSeriesWilayah" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <figure>
              <chart
                :options="series_by_wilayah"
                :init-options="initOptions"
                ref="barWilayah"
                :theme="theme"
                autoresize
              ></chart>
              
            </figure>
          </b-card>
        </b-col>
        <b-col>
          <b-card>
            <b-card-title>
              <div class="d-flex justify-content-start align-content-center">
                <div class="dashb-icon sm text-info align-self-center">
                  <i class="fe fe-box"></i>
                </div>
                <div class="pl-3 align-self-center flex-grow-1">
                  <div class="h5 mb-0 title">Tiap SKPD</div>
                </div>
              </div>
            </b-card-title>
            <pivot
              ref="pvtProfilUsaha"
              table-id="tablePivotProfilUsaha"
              :data="asyncDataProfilUsaha"
              :fields="fieldProfilUsaha"
              :row-fields="rowFieldProfilUsaha"
              :col-fields="colFieldProfilUsaha"
              :reducer="reducerProfilUsaha"
              :default-show-settings="defaultShowSettings"
              :is-data-loading="loadingPivotProfilUsaha"
              :show-total="showTotalProfilUsaha"
              available-fields-label-text="Daftar Dimensi"
              rows-label-text="Baris"
              cols-label-text="Kolom"
              hide-settings-text="Tutup Setting"
              show-settings-text="Tampilkan Setting Profil Usaha"
            >
              <template slot="loading" slot-scope="loading">
                <div class="d-flex justify-content-center overflow-hidden">
                  <div class="spinner-border jakpreneur-color m-5" style="width: 3rem; height: 3rem;" role="status">
                    <span class="sr-only">Loading...</span>
                  </div>
                </div>
              </template>
              <template slot="skpd_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
                <!-- <b-link @click.stop="pilihSkpd(value)" :disabled="linkStatus">{{ getNama(value) }}</b-link> -->
              </template>
              <template slot="totalHEADER" slot-scope="{ value }">
                {{ value }}
              </template>
              <template slot="totalFOOTER" slot-scope="{ value }">
                {{ value }}
              </template>
              <template slot="rowTOTAL" slot-scope="{ value }">
                <b-link @click.stop="lihatPeserta(value)">{{ value.value.toLocaleString() }}</b-link>
              </template>
              <template slot="colTOTAL" slot-scope="{ value }">
                {{ value.value }}
              </template>
              <template slot="status_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <template slot="usaha_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <!-- <template slot="jumlah_usaha_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template> -->
              <template slot="tahun_aktif_HEADER" slot-scope="{ value }">
                {{ getNama(value) }}
              </template>
              <template slot="value" slot-scope="{ value }">
                <b-link @click.stop="lihatPeserta(value)">{{ value.value.toLocaleString() }}</b-link>
              </template>
            </pivot>
          </b-card>
        </b-col>
      </b-row>
   
      
   
     
    </b-container>
  </div>
</template>

<script>
import moment from 'moment'
import ECharts from 'vue-echarts'

import 'echarts/lib/chart/bar'
import 'echarts/lib/chart/line'
import 'echarts/lib/chart/pie'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'
import "@/vendor/echart/theme/walden"


import * as series from '../../../frontend/data/pkt'
//import moment from 'moment'
import _ from 'lodash'
import table from '../../mixins/table'
import Pivot from '../Plugins/PivotTable/Pivot'
import PivotTable from '../Plugins/PivotTable/PivotTable'
import Hashids from 'hashids'
//import ListPesertaProfilUsaha from '@/backend/components/dashboard/parts/profil_usaha/ListPesertaProfilUsaha'

export default {
  name: 'DashboardProfilUsaha',
  components: {
    chart: ECharts,
    Pivot,
    PivotTable,
 
    GoDigital: () => import('@/backend/components/dashboard/parts/profil_usaha/GoDigital.vue'),
    
  },
  data() {
    return {
      theme: 'walden',
      linkStatus:false,
      filterMessage : null,
      kirim:'all',
    //  SudahInputUsaha:null,
      loadingPesertaProfilUsaha: false,
      loadingSeriesProfUsaha: false,
      loadingSeriesJenisUsaha: false,
      loadingSeriesWilayah: false,
      loadingPivotProfilUsaha: false,
      loadingJumlahUsaha: false,
      loadingSudahInputUsaha: false,
      loadingBelumInputUsaha: false,
      loadingBelumPunyaUsaha: false,
      total: false,
      filterSelected: 'all',
      filterOptions: [
        { text: 'Semua User', value: 'all'},
        { text: 'User Reaktivasi', value: 'reaktivasi'}
      ],
      asyncDataProfilUsaha: [],
      seriesSudahInput: [],
      seriesBelumPunyaUsaha: [],
      seriesBelumInputUsaha: [],
      seriesPesertaProfilUsaha: [],
      fieldProfilUsaha: [
        {
          getter: item => {
            return JSON.stringify({ tipe:'tahun_aktif', kode: item.tahun_aktif, nama: item.tahun_aktif })
          },
          label: 'Tahun Aktif',
          headerSlotName: 'tahun_aktif_HEADER'
        }
      ],
      rowFieldProfilUsaha: [
        {
          getter: item => {
            let skpd = item.new_induk != 0 ? item.skpd_baru : item.skpd
            let kode = item.new_induk != 0 ? item.new_kode_skpd : item.kode_skpd
            return JSON.stringify({ tipe:'skpd', kode: kode, nama: skpd })
          },
          label: 'SKPD',
          showHeader: true,
          headerSlotName: 'skpd_HEADER'
        },
      ],
      colFieldProfilUsaha: [
        {
          getter: item => {
            let nama = item.status === 'belum' ? '3. Belum Input' : item.status === 'tidak' ? '2. Belum Punya Usaha' : '1. Punya Usaha'
            let kode = item.status === 'belum' ? '3_belum' : item.status === 'tidak' ? '2_tidak' : '1_sudah'
            return JSON.stringify({ tipe:'status', kode: kode, nama: nama })
          },
          label: 'Status Profil Usaha',
          headerSlotName: 'status_HEADER'
        },
        {
          getter: item => {
            let nama = item.status === 'sudah' ? item.go_digital == '0' ? 'Belum' : 'Go Digital' : ''
            return JSON.stringify({ tipe:'go_digital', kode: item.go_digital, nama: nama })
          },
          label: 'Usaha',
          headerSlotName: 'usaha_HEADER'
        },
      ],
      reducerProfilUsaha: (sum, item) => {
        return sum + parseInt(item.jumlah)
      },
      defaultShowSettings: false,
      showTotalProfilUsaha: true,

      initOptions: {
        renderer: 'canvas'
      },
      series_by_ProfUsaha: [],
      series_by_JenisUsaha: [],
      series_by_wilayah: [],
      totPercent: 0,
      chartHeight: 465,
    //  checked: false,
    }
  },
  computed: {
    totalUsaha: function() {
      var sum = 0
      sum = this.series_by_JenisUsaha.reduce(function(accumulator, item) {
        return accumulator + parseInt(item.jumlah)
      }, 0)
      return sum
    },
  },
  created: async function() {
    moment.locale('id')
    this.loadData()
    this.SudahInput()
    this.BelumPunyaUsaha()
    this.BelumInputUsaha()

  },
  methods:{
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    async SudahInput() {
      this.loadingSudahInputUsaha = true
      this.$http
      .get(route('admin.dashboard.input_profil_usaha'))
      .then(data => {
        this.seriesSudahInput = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingSudahInputUsaha = false))
    },
    async BelumPunyaUsaha() {
      this.loadingBelumPunyaUsaha = true
      this.$http
      .get(route('admin.dashboard.belum_punya_usaha'))
      .then(data => {
        this.seriesBelumPunyaUsaha = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingBelumPunyaUsaha = false))
    },
    async BelumInputUsaha() {
      this.loadingBelumInputUsaha = true
      this.$http
      .get(route('admin.dashboard.belum_input_usaha'))
      .then(data => {
        this.seriesBelumInputUsaha = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingBelumInputUsaha = false))
    },

    async loadData() {
      //alert(this.filterSelected);
      let vm = this

      this.loadingSeriesProfUsaha = true
      this.$http.get(
        route('admin.dashboard.by_profUsaha', {filter: this.filterSelected})
      ).then(ProfUsaha => {
        vm.series_by_ProfUsaha = series.getProfUsaha(ProfUsaha.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesProfUsaha = false)

      vm.loadingSeriesJenisUsaha = true
      this.$http.get(
        route('admin.dashboard.profil_jenis_usaha', {filter: this.filterSelected})
      ).then(dataJenisUsaha => {
        vm.series_by_JenisUsaha = dataJenisUsaha.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesJenisUsaha = false)
      
      vm.loadingSeriesWilayah = true
      this.$http.get(
        route('admin.dashboard.profil_usaha_wilayah', {filter: this.filterSelected})
      ).then(dataWilayah => {
        vm.series_by_wilayah = series.getWilayah(dataWilayah.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesWilayah = false)

      
   
      vm.loadingPivotProfilUsaha = true
      this.$http.get(
        route('admin.dashboard.peserta_pivot_profil_usaha', {filter: this.filterSelected})
      ).then(profUsaha => {
        vm.asyncDataProfilUsaha = profUsaha.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingPivotProfilUsaha = false)

      vm.loadingSudahInputUsaha = true
      this.$http
      .get(route('admin.dashboard.input_profil_usaha', {filter: this.filterSelected}))
      .then(data => {
        this.seriesSudahInput = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingSudahInputUsaha = false))

      vm.loadingBelumPunyaUsaha = true
      this.$http
      .get(route('admin.dashboard.belum_punya_usaha', {filter: this.filterSelected}))
      .then(data => {
        this.seriesBelumPunyaUsaha = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingBelumPunyaUsaha = false))

      vm.loadingBelumInputUsaha = true
      this.$http
      .get(route('admin.dashboard.belum_input_usaha', {filter: this.filterSelected}))
      .then(data => {
        this.seriesBelumInputUsaha = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingBelumInputUsaha = false))
     // alert(this.filterSelected);
      vm.$refs.goDigital.fetchData()
     // vm.$refs.listPesertaProfilUsaha.fetchData(this.filterSelected)
    },
    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },
    onProcess() {
      window.location = this.$app.route('admin.dashboard.export_perorangan')
    },
    lihatPeserta(item) {
      var param =new Array({tipe:'tahun',kode:'all'})
      Object.keys(item).forEach(function(key) {
        let value = JSON.parse(item[key])
        if (key != 'value') {
          var can_split = value.kode.includes('_');
          let kode = can_split ? value.kode.split('_')[1] : value.kode
          param.push({tipe: value.tipe, kode:kode})
        }
      })
      const enc_param = this.encryptParams(JSON.stringify(param))
      this.$router.push({name: 'peserta_pivot_list', params: {args: enc_param}})
    },
    exportDataByJenisUsaha() {

      window.location = this.$app.route('admin.dashboard.by-jenis-usaha', {filter: this.filterSelected})
    },
    
    onFilter() {

      let vm = this

      this.loadingSeriesProfUsaha = true
      this.$http.get(
        route('admin.dashboard.by_profUsaha', {filter: this.filterSelected})
      ).then(ProfUsaha => {
        vm.series_by_ProfUsaha = series.getProfUsaha(ProfUsaha.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesProfUsaha = false)

      vm.loadingSeriesWilayah = true
      this.$http.get(
        route('admin.dashboard.profil_usaha_wilayah' , {filter: this.filterSelected})
      ).then(dataWilayah => {
        vm.series_by_wilayah = series.getWilayah(dataWilayah.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesWilayah = false)

      vm.loadingSeriesJenisUsaha = true
      this.$http.get(
        route('admin.dashboard.profil_jenis_usaha', {filter: this.filterSelected})
      ).then(dataJenisUsaha => {
        vm.series_by_JenisUsaha = dataJenisUsaha.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesJenisUsaha = false)

      // pivot profil usaha
      vm.loadingPivotProfilUsaha = true
      this.$http.get(
        route('admin.dashboard.peserta_pivot_profil_usaha', {filter: this.filterSelected})
      ).then(profUsaha => {
        vm.asyncDataProfilUsaha = profUsaha.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingPivotProfilUsaha = false)

      vm.loadingSudahInputUsaha = true
      this.$http
      .get(route('admin.dashboard.input_profil_usaha', {filter: this.filterSelected}))
      .then(data => {
        this.seriesSudahInput = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingSudahInputUsaha = false))

      vm.loadingBelumPunyaUsaha = true
      this.$http
      .get(route('admin.dashboard.belum_punya_usaha', {filter: this.filterSelected}))
      .then(data => {
        this.seriesBelumPunyaUsaha = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingBelumPunyaUsaha = false))

      vm.loadingBelumInputUsaha = true
      this.$http
      .get(route('admin.dashboard.belum_input_usaha', {filter: this.filterSelected}))
      .then(data => {
        this.seriesBelumInputUsaha = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingBelumInputUsaha = false))

    //  alert(this.filterSelected);
      vm.$refs.goDigital.fetchData()
     // vm.$refs.listPesertaProfilUsaha.fetchData(filterMessage,this.filterSelected)

    }
  }
}
</script>

<style scoped>
.list-unstyled-border li {
  border-bottom: 1px solid #f9f9f9;
  padding-bottom: 15px;
  margin-bottom: 15px; }
  .list-unstyled-border li .custom-checkbox {
    margin-right: 15px; }
  .list-unstyled-border li:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none; }

/* 3.13 Media */
.media .media-title {
  margin-top: 0;
  margin-bottom: 5px;
  font-weight: 600;
  font-size: 15px;
  color: #34395e; }

.budget-price {
  display: inline-block;
  width: 100%;
  display: flex;
  align-items: center;
  margin-bottom: 3px; }
  .budget-price .budget-price-square {
    width: 100%;
    height: 12px;
    background-color: #f9f9f9; }
  .budget-price .budget-price-label {
    font-size: 14px;
    font-weight: 600;
    margin-left: 30px; }
</style>

<style lang="scss">
  #dashboard-profil-usaha {
    .dashb-icon{
      background-color: #fff6e7;
      padding: .45rem .55rem;
      border-radius: 6px;
      text-align: center;
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
      -webkit-box-pack: center;
      -ms-flex-pack: center;
      justify-content: center;
      -ms-flex-line-pack: center;
      align-content: center;
    }
    .chart-jenis-usaha {
      overflow-x: hidden;
      overflow-y: scroll;
      padding-right: 15px;

      *:focus {
        outline: none;
      }

      &:hover {
        &::-webkit-scrollbar{
          background-color: rgba(230, 230, 230, .8);
          &:hover {
            background-color: rgba(230, 230, 230, 1);
          }
        }
        &::-webkit-scrollbar-track {
          box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
          background-color: rgba(230, 230, 230, .8);

          &:hover {
            background-color: rgba(230, 230, 230, 1);
          }
        }
        &::-webkit-scrollbar-thumb {
          box-shadow: inset 0 0 6px rgba(0, 0, 0, .1);
          background-color: rgba(115, 115, 115, .3);

          &:hover {
            background-color: rgba(115, 115, 115, .5);
          }
        }
      }

      &::-webkit-scrollbar {
        width: .6rem;
        background-color: rgba(230, 230, 230, 0);

        &:hover {
          background-color: rgba(230, 230, 230, 0);
        }
      }

      &::-webkit-scrollbar-track {
        border-radius: 1.5rem;
        background-color: rgba(230, 230, 230, 0);

        &:hover {
          background-color: rgba(230, 230, 230, 0);
        }
      }

      &::-webkit-scrollbar-thumb {
        border-radius: 1.5rem;
        background-color: rgba(115, 115, 115, 0);

        &:hover {
          background-color: rgba(115, 115, 115, 0);
        }
      }
    }
  }
</style>
