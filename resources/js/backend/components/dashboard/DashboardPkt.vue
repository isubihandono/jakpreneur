<template>
  <div>
    <b-button-toolbar class="mb-3 float-right d-none">
      <b-button-group class="mx-1">
        <b-button @click="downloadPdf">
          <i class="fe fe-file"></i> PDF
        </b-button>
      </b-button-group>
      <b-button-group class="mx-1">
        <b-button @click="downloadExcel">
          <i class="fe fe-grid"></i> Excel
        </b-button>
      </b-button-group>
    </b-button-toolbar>
    <b-container ref="dashboard">
      <section
        id="page-title"
        class="dark page-title-classic d-none"
        style="background: url(/images/pattern/pattern10.png)"
      >
        <div class="container">
          <div class="page-title" style="width: 100%;">
            <h2>Dashboard Jakpreneur Provinsi DKI Jakarta</h2>
          </div>
        </div>
      </section>
      <section>
        <!-- <b-container> -->
        <b-card>
          <div>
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
                <b-input-group v-if="filterSelected != 'all'" class="ml-3">
                  <b-form-input v-model="tahun" type="number" placeholder="Tahun" required></b-form-input>
                  <b-input-group-append>
                    <b-button type="submit" variant="primary">Cari</b-button>
                  </b-input-group-append>
                </b-input-group>
              </b-form-radio-group>
            </b-form>
          </div>
        </b-card>
        <!-- </b-container> -->
        <hr>
        <b-container>
          <b-row>
            <b-col lg="6" v-if="this.$app.user.is_admin_skpd && !this.$app.user.is_admin_umkm">
              <b-card>
                <b-card-header class="h4">TARGET PESERTA JAKPRENEUR DI SKPD TERSEBUT:</b-card-header>
                <b-card-body class="text-center">
                  <span
                    class="text-nowrap font-weight-bold display-4"
                  >{{ targetPeserta | numeral('0,0.') }} Orang</span>
                </b-card-body>
                <span class="small text-muted float-right">&nbsp;</span>
              </b-card>
            </b-col>
            <b-col :lg="getColSize()" class="d-flex align-items-stretch">
              <b-card>
                <b-card-header class="h4 text-center">JUMLAH PESERTA JAKPRENEUR DI SKPD TERSEBUT:</b-card-header>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingSeriesTahapanV3" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <span
                    class="text-nowrap font-weight-bold h1"
                  >{{ totalPesertaPktV3 | numeral('0,0.') }} Orang</span>
                </b-card-body>
                <span class="small text-muted float-right">Data per:&nbsp;{{ today }} WIB</span>
              </b-card>
            </b-col>
          </b-row>
        </b-container>
        <hr>
        <b-container ref="chart">
          <b-row>
            <b-col lg="12" v-if="filterSelected == 'all'">
              <b-card ref="chartTahun">
                <ve-loading :active="loadingSeriesTahun" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_tahun"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
            <b-col lg="8">
              <b-card ref="chartRealisasiV2">
                <ve-loading :active="loadingSeriesRealisasiV2" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_realisasi_v2"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                    @click="onClickBarRealisasiV2"
                  ></chart>
                </figure>
              </b-card>
            </b-col>
            <b-col lg="4">
              <b-card ref="chartSasaran">
                <ve-loading :active="loadingSeriesSasaran" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_sasaran"
                    :init-options="initOptions"
                    ref="pieSasaran"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
            <!-- <b-col lg="12">
              <b-card ref="chartRealisasi">
                <ve-loading :active="loadingSeriesRealisasi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_realisasi"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col> -->
            <!-- <b-col lg="12">
              <b-card ref="chartTahapanV2">
                <ve-loading :active="loadingSeriesTahapanV2" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_tahapan_v2"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                    @click="onClickBarTahapanV2"
                  ></chart>
                </figure>
              </b-card>
            </b-col> -->
            <b-col lg="8">
              <b-card ref="chartTahapanV3">
                <ve-loading :active="loadingSeriesTahapanV3" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_tahapan_v3"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    @click="onClickBarTahapanV3"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
            <b-col lg="4">
              <b-card ref="chartGender">
                <ve-loading :active="loadingSeriesGender" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_gender"
                    :init-options="initOptions"
                    ref="pieGender"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
            <!-- <b-col lg="8">
              <b-card ref="chartTahapan">
                <ve-loading :active="loadingSeriesTahapan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_tahapan"
                    :init-options="initOptions"
                    ref="barTahapan"
                    :theme="theme"
                    autoresize
                    @click="onClickBarTahapan"
                  ></chart>
                </figure>
              </b-card>
            </b-col> -->
          </b-row>
          <b-row>
            <b-col lg="12">
              <b-card ref="chartSkpd">
                <ve-loading :active="loadingSeriesSkpd" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <figure>
                  <chart
                    :options="series_by_skpd"
                    :init-options="initOptions"
                    ref="barSkpd"
                    :theme="theme"
                    autoresize
                  ></chart>
                </figure>
              </b-card>
            </b-col>
          </b-row>
        </b-container>
        <hr>
        <b-container ref="pivotSkpd">
          <b-row class="mt-3">
            <b-col>
              <pivot
                ref="pvtSkpd"
                table-id="tablePivotSkpd"
                :data="asyncDataSkpd"
                :fields="fieldSkpd"
                :row-fields="rowFieldSkpd"
                :col-fields="colFieldSkpd"
                :reducer="reducerSkpd"
                :default-show-settings="defaultShowSettings"
                :is-data-loading="loadingPivotSkpd"
                :show-total="showTotalSkpd"
                available-fields-label-text="Daftar Dimensi"
                rows-label-text="Baris"
                cols-label-text="Kolom"
                hide-settings-text="Tutup Setting"
                show-settings-text="Tampilkan Setting SKPD"
              >
                <template slot="loading" slot-scope="loading">
                  <div class="d-flex justify-content-center overflow-hidden">
                    <div class="spinner-border jakpreneur-color m-5" style="width: 3rem; height: 3rem;" role="status">
                      <span class="sr-only">Loading...</span>
                    </div>
                  </div>
                </template>
                <template slot="skpd_HEADER" slot-scope="{ value }">
                  <b-link @click.stop="pilihSkpd(value)" :disabled="linkStatus">{{ getNama(value) }}</b-link>
                </template>
                <template slot="kelompok_sasaran_HEADER" slot-scope="{ value }">
                  {{ getNama(value) }}
                </template>
                <template slot="gender_HEADER" slot-scope="{ value }">
                  {{ getNama(value) }}
                </template>
                <template slot="totalHEADER" slot-scope="{ value }">
                  {{ value }}
                </template>
                <template slot="totalFOOTER" slot-scope="{ value }">
                  {{ value }}
                </template>
                <template slot="rowTOTAL" slot-scope="{ value }">
                  {{ value.value }}
                </template>
                <template slot="colTOTAL" slot-scope="{ value }">
                  {{ value.value }}
                </template>
                <template slot="tahapan_HEADER" slot-scope="{ value }">
                  {{ getNama(value) }}
                </template>
                <template slot="value" slot-scope="{ value }">
                  <b-link @click.stop="lihatPeserta(value)">{{ value.value.toLocaleString() }}</b-link>
                </template>
              </pivot>
              <div v-if="showUkpd">
                <b-button @click.stop="tampilkanSkpd">&lt;&lt; Tampilkan SKPD</b-button>
              </div>
            </b-col>
          </b-row>
        </b-container>
        <hr>
        <!-- <b-container ref="pivotProfilUsaha">
          <b-row class="mt-3">
            <b-col>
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
                  <b-link @click.stop="pilihSkpd(value)" :disabled="linkStatus">{{ getNama(value) }}</b-link>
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
                <template slot="value" slot-scope="{ value }">
                  <b-link @click.stop="lihatPeserta(value)">{{ value.value.toLocaleString() }}</b-link>
                </template>
              </pivot>
              <div v-if="showUkpd">
                <b-button @click.stop="tampilkanSkpd">&lt;&lt; Tampilkan SKPD</b-button>
              </div>
            </b-col>
          </b-row>
        </b-container> -->
        <b-container ref="pivotWilayah" class="mb-4">
          <b-row class="mt-3">
            <b-col>
              <pivot
                table-id="tablePivotWilayah"
                :data="asyncDataWilayah"
                :fields="fieldWilayah"
                :row-fields="rowFieldWilayah"
                :col-fields="colFieldWilayah"
                :reducer="reducerWilayah"
                :default-show-settings="defaultShowSettings"
                :is-data-loading="loadingPivotWilayah"
                :show-total="showTotalWilayah"
                available-fields-label-text="Daftar Dimensi"
                rows-label-text="Baris"
                cols-label-text="Kolom"
                hide-settings-text="Tutup Setting"
                show-settings-text="Tampilkan Setting Wilayah"
              >
                <template slot="loading" slot-scope="loading">
                  <div class="d-flex justify-content-center overflow-hidden">
                    <div class="spinner-border jakpreneur-color m-5" style="width: 3rem; height: 3rem;" role="status">
                      <span class="sr-only">Loading...</span>
                    </div>
                  </div>
                </template>
                <template slot="wilayah_HEADER" slot-scope="{ value }">
                  <b-link @click.stop="pilihWilayah(value)">{{ getNama(value) }}</b-link>
                </template>
                <template slot="kelompok_sasaran_HEADER" slot-scope="{ value }">
                  {{ getNama(value) }}
                </template>
                <template slot="gender_HEADER" slot-scope="{ value }">
                  {{ getNama(value) }}
                </template>
                <template slot="tahapan_HEADER" slot-scope="{ value }">
                  {{ getNama(value) }}
                </template>
                <template slot="totalHEADER" slot-scope="{ value }">
                  {{ value }}
                </template>
                <template slot="totalFOOTER" slot-scope="{ value }">
                  {{ value }}
                </template>
                <template slot="rowTOTAL" slot-scope="{ value }">
                  {{ value.value }}
                </template>
                <template slot="colTOTAL" slot-scope="{ value }">
                  {{ value.value }}
                </template>
                <template slot="value" slot-scope="{ value }">
                  <b-link v-if="value.value > 0" @click.stop="lihatPeserta(value)">{{ value.value.toLocaleString() }}</b-link>
                  <span v-else>{{ value.value.toLocaleString() }}</span>
                </template>
              </pivot>
              <div v-if="showWilayah">
                <b-button @click.stop="tampilkanWilayah">&lt;&lt; Tampilkan Wilayah</b-button>
              </div>
            </b-col>
          </b-row>
        </b-container>
      </section>
    </b-container>
  </div>
</template>

<script>
// import jsPDF from 'jsPDF'
import moment from 'moment'

import ECharts from 'vue-echarts'
// import Echarts modules manually to reduce buidle size
// import 'echarts';
import 'echarts/lib/chart/bar'
import 'echarts/lib/chart/line'
import 'echarts/lib/chart/pie'
// echarts component
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'

// built-in theme
// import 'echarts/theme/dark'
// import 'echarts/theme/infographic'
// import 'echarts/theme/macarons'
// import 'echarts/theme/roma'
import 'echarts/theme/shine'
// import 'echarts/theme/vintage'

// custom theme
// import theme from '../themes/echarts/orange.json'

// registering custom theme
// ECharts.registerTheme('orange', theme)

import * as series from '../../../frontend/data/pkt'

import Pivot from '../Plugins/PivotTable/Pivot'
import PivotTable from '../Plugins/PivotTable/PivotTable'
import { log } from 'util';
// import DashboardPivot from './DashboardPivot'
import Hashids from 'hashids'

export default {
  name: 'DashboardPkt',
  components: {
    chart: ECharts,
    Pivot,
    PivotTable,
    // DashboardPivot
  },
  data() {
    return {
      theme: 'shine',
      tahun: '',
      linkStatus:false,
      targetPeserta: 0,
      today: '',
      showUkpd: false,
      showWilayah: false,
      loadingSeriesTahun: false,
      loadingSeriesTahapan: false,
      // loadingSeriesTahapanV2: false,
      loadingSeriesTahapanV3: false,
      // loadingSeriesRealisasi: false,
      loadingSeriesRealisasiV2: false,
      loadingSeriesSasaran: false,
      loadingSeriesGender: false,
      loadingSeriesSkpd: false,
      loadingPivotSkpd: false,
      // loadingPivotProfilUsaha: false,
      loadingPivotWilayah: false,
      showTotalSkpd: true,
      // showTotalProfilUsaha: true,
      showTotalWilayah: true,
      dataTahun: [],
      tahapan: [],
      tahapanV2: [],

      // loadingPivotSkpdRealisasi: false,
      // loadingPivotWilayahRealisasi: false,
      // showTotalSkpdRealisasi: true,
      // showTotalWilayahRealisasi: true,
      // asyncDataSkpdRealisasi: [],
      // asyncDataWilayahRealisasi: [],
      // showUkpdRealisasi: false,
      // showWilayahRealisasi: false,

      filterSelected: 'filter',
      filterOptions: [
        { text: 'Semua', value: 'all'},
        { text: 'Penyaringan berdasarkan tahun', value: 'filter'}
      ],
      series_by_tahun: {}, //semua tahun
      series_by_tahapan: {}, //tahapan kelompok sasaran
      series_by_tahapan_v2: {}, //tahapan kelompok sasaran v2
      series_by_tahapan_v3: {}, //tahapan kelompok sasaran v2
      series_by_realisasi: {}, //tahapan realisasi
      series_by_realisasi_v2: {}, //tahapan realisasi v2
      series_by_sasaran: {}, //kelompok sasaran
      series_by_gender: {},
      series_by_skpd: {},
      initOptions: {
        renderer: 'canvas'
      },
      asyncDataSkpd: [],
      asyncDataProfilUsaha: [],
      asyncDataWilayah: [],
      isProses: true,
      fieldSkpd: [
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
          getter: item => {
            let nama = item.urutan_tahapan + '.' + item.tahapan
            return JSON.stringify({ tipe:'tahapan', kode: item.urutan_tahapan, nama: nama })
          },
          label: 'Tahapan PKT',
          headerSlotName: 'tahapan_HEADER'
        }
      ],
      reducerSkpd: (sum, item) => {
        return sum + parseInt(item.jumlah)
      },

      // fieldProfilUsaha: [],
      // rowFieldProfilUsaha: [
      //   {
      //     getter: item => {
      //       return JSON.stringify({ tipe:'skpd', kode: item.skpd, nama: item.skpd })
      //     },
      //     label: 'SKPD',
      //     showHeader: true,
      //     headerSlotName: 'skpd_HEADER'
      //   }
      // ],
      // colFieldProfilUsaha: [
      //   {
      //     getter: item => {
      //       let nama = item.status === null ? '3. Belum Input Profil Usaha' : item.status === 0 ? '2. Belum Punya Usaha' : '1. Sudah Punya Usaha'
      //       return JSON.stringify({ tipe:'status', kode: nama, nama: nama })
      //     },
      //     label: 'Status Profil Usaha',
      //     headerSlotName: 'status_HEADER'
      //   }
      // ],
      // reducerProfilUsaha: (sum, item) => {
      //   return sum + item.jumlah
      // },


      fieldWilayah: [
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
      rowFieldWilayah: [
        {
          getter: item => {
            return JSON.stringify({ tipe:'lokasi', kode: item.sub_lokasi, nama: item.lokasi })
          },
          label: 'Wilayah',
          showHeader: true,
          headerSlotName: 'wilayah_HEADER'
        }
      ],
      colFieldWilayah: [
        {
          getter: item => {
            let nama = item.urutan_tahapan + '.' + item.tahapan
            return JSON.stringify({ tipe:'tahapan', kode: item.urutan_tahapan, nama: nama })
          },
          label: 'Tahapan PKT',
          headerSlotName: 'tahapan_HEADER'
        }
      ],
      reducerWilayah: (sum, item) => sum + parseInt(item.jumlah),
      defaultShowSettings: false,
      layout:{
        footer:true
      }
    }
  },
  computed: {
    totalPesertaPkt: function() {
      var sum = 0
      sum = this.tahapan.reduce(function(accumulator, item) {
        return accumulator + parseInt(item.jumlah)
      }, 0)

      return sum
    },
    totalPesertaPktV3: function() {
      var sum = 0
      sum = this.tahapan.reduce(function(accumulator, item) {
        return accumulator + parseInt(item.jumlah)
      }, 0)

      return sum
    }
  },
  created: async function() {
    moment.locale('id')
    this.loadData()
  },
  methods: {
    onFilter() {
      if(this.filterSelected == 'all') {
        this.loadData()
      }
      else {
        this.tahun = moment().format('YYYY')
      }
    },
    onClickBarTahapan: function(params) {
      let urutan = params.dataIndex + 1;
      this.$router.push({name: 'peserta_pertahapan_list', params: {urutan: urutan, tahun: this.tahun}})
    },
    onClickBarTahapanV2: function(params) {
      let urutan = params.dataIndex + 1;
      this.$router.push({name: 'peserta_pertahapan_list_v2', params: {urutan: urutan, tahun: this.tahun}})
    },
    onClickBarTahapanV3: function(params) {
      let urutan = params.dataIndex + 1;
      this.$router.push({name: 'peserta_pertahapan_list_v3', params: {urutan: urutan, tahun: this.tahun}})
    },
    onClickBarRealisasiV2: function(params) {
      let urutan = params.dataIndex + 1;
      this.$router.push({name: 'peserta_realisasi_list_v2', params: {urutan: urutan, tahun: this.tahun}})
    },
    getColSize() {
      return this.$app.user.is_admin_skpd && !this.$app.user.is_admin_umkm ? 6 : 12;
    },
    onSubmit(){
      this.isProses = true
      this.loadData(true);
    },
    setFilter: function(filter) {
      this.currentFilter = filter;
		},
    loadData(submit=false) {
      let vm = this
      if (submit == false) {
        this.tahun = this.filterSelected=='all' ? this.filterSelected : moment().format('YYYY')
      }

      if(this.$app.user.is_admin_skpd && !this.$app.user.is_admin_umkm){
        this.$http.get(
          route('admin.dashboard.target_peserta_by_skpd_tahun', this.tahun)
        ).then(target => {
          vm.targetPeserta = target.data.target
        }).catch(error => {
          vm.$app.error(error)
        })
      }

      if(this.tahun === 'all') {
        vm.loadingSeriesTahun = true
        this.$http.get(
          route('admin.dashboard.peserta_by_tahun', this.tahun)
        ).then(data_tahun => {
          vm.series_by_tahun = series.getTahun(data_tahun.data, this.tahun)
          vm.dataTahun = data_tahun.data
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingSeriesTahun = false)
      }

      // this.loadingSeriesTahapan = true
      // this.$http.get(
      //   route('admin.dashboard.peserta_by_tahapan_tahun', this.tahun)
      // ).then(tahapan => {
      //   vm.series_by_tahapan = series.getTahapan(tahapan.data, this.tahun)
      //   vm.tahapan = tahapan.data
      // }).catch(error => {
      //   vm.$app.error(error)
      // }).finally(()=> vm.loadingSeriesTahapan = false)

      // this.loadingSeriesTahapanV2 = true
      // this.$http.get(
      //   route('admin.dashboard.peserta_by_tahapan_v2', this.tahun)
      // ).then(tahapanV2 => {
      //   vm.series_by_tahapan_v2 = series.getTahapanV2(tahapanV2.data, this.tahun)
      //   vm.tahapanV2 = tahapanV2.data
      // }).catch(error => {
      //   vm.$app.error(error)
      // }).finally(()=> vm.loadingSeriesTahapanV2 = false)

      this.loadingSeriesTahapanV3 = true
      this.$http.get(
        route('admin.dashboard.peserta_by_tahapan_v3', this.tahun)
      ).then(tahapan => {
        vm.series_by_tahapan_v3 = series.getTahapanV3(tahapan.data, this.tahun)
        vm.tahapan = tahapan.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesTahapanV3 = false)

      // this.loadingSeriesRealisasi = true
      // this.$http.get(
      //   route('admin.dashboard.peserta_by_realisasi', this.tahun)
      // ).then(realisasi => {
      //   vm.series_by_realisasi = series.getRealisasi(realisasi.data, this.tahun)
      //   vm.realisasi = realisasi.data
      // }).catch(error => {
      //   vm.$app.error(error)
      // }).finally(()=> vm.loadingSeriesRealisasi = false)

      this.loadingSeriesRealisasiV2 = true
      this.$http.get(
        route('admin.dashboard.peserta_by_realisasi_v2', this.tahun)
      ).then(realisasi => {
        vm.series_by_realisasi_v2 = series.getRealisasiV2(realisasi.data, this.tahun)
        vm.realisasi = realisasi.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesRealisasiV2 = false)

      this.loadingSeriesSasaran = true
      this.$http.get(
        route('admin.dashboard.peserta_by_kelompok_sasaran_tahun', this.tahun)
      ).then(sasaran => {
        vm.series_by_sasaran = series.getKelompokSasaran(sasaran.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesSasaran = false)

      this.loadingSeriesSkpd = true
      this.$http.get(
        route('admin.dashboard.peserta_by_skpd_tahun', [15, this.tahun])
      ).then(series_skpd => {
        vm.series_by_skpd = series.getSkpd(series_skpd.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesSkpd = false)

      this.loadingSeriesGender = true
      this.$http.get(
        route('admin.dashboard.peserta_by_gender_tahun', this.tahun)
      ).then(gender => {
        vm.series_by_gender = series.getGender(gender.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesGender = false)

      if(this.$app.user.is_admin_skpd && !this.$app.user.is_admin_umkm){
        this.loadingPivotSkpd = true
        this.$http.get(
          route('admin.dashboard.peserta_pivot_ukpd_tahun', [this.$app.user.profil.skpd.kode, this.tahun])
        ).then(pivot_skpd => {
          vm.asyncDataSkpd = pivot_skpd.data
          if(!this.$app.user.profil.skpd.is_skpd){
            vm.linkStatus = true
          }
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingPivotSkpd = false)
      }
      else {
        this.loadingPivotSkpd = true
        this.$http.get(
          route('admin.dashboard.peserta_pivot_skpd_tahun', this.tahun)
        ).then(pivot_skpd => {
          vm.asyncDataSkpd = pivot_skpd.data
        }).catch(error => {
          vm.$app.error(error)
        }).finally(()=> vm.loadingPivotSkpd = false)
      }

      // this.loadingPivotProfilUsaha = true
      // this.$http.get(
      //   route('admin.dashboard.peserta_pivot_profil_usaha', this.tahun)
      // ).then(profUsaha => {
      //   vm.asyncDataProfilUsaha = profUsaha.data
      // }).catch(error => {
      //   vm.$app.error(error)
      // }).finally(()=> vm.loadingPivotProfilUsaha = false)

      this.loadingPivotWilayah = true
      this.$http.get(
        route('admin.dashboard.peserta_pivot_wilayah_tahun', ['prop', this.tahun])
      ).then(wilayah => {
        vm.asyncDataWilayah = wilayah.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingPivotWilayah = false)

      this.today = moment().format('DD MMMM YYYY, hh:mm')
    },
    async pilihSkpd(item) {
      var skpd = JSON.parse(item)
      this.loadingPivotSkpd = true

      let { data } = await this.$http.get(
        route('admin.dashboard.peserta_pivot_ukpd_tahun', [skpd.kode, this.tahun])
      )

      this.asyncDataSkpd = data
      this.loadingPivotSkpd = false
      this.showUkpd = true
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    async tampilkanSkpd() {
      this.loadingPivotSkpd = true

      let { data } = await this.$http.get(
        route('admin.dashboard.peserta_pivot_skpd_tahun', this.tahun)
      )

      this.asyncDataSkpd = data
      this.loadingPivotSkpd = false
      this.showUkpd = false
    },
    async pilihWilayah(item) {
      var wilayah = JSON.parse(item)
      this.loadingPivotWilayah = true

      let { data } = await this.$http.get(
        route('admin.dashboard.peserta_pivot_wilayah_tahun', {
          jenis: wilayah.kode,
          filter: wilayah.nama,
          tahun: this.tahun
        })
      )

      this.asyncDataWilayah = data
      this.loadingPivotWilayah = false
      this.showWilayah = true
      if (wilayah.kode == '') this.showWilayah = false
    },
    async tampilkanWilayah() {
      this.loadingPivotWilayah = true

      let url = '';
      if(this.$app.user.is_admin_skpd){
        url =
          route('admin.dashboard.peserta_pivot_wilayah_tahun', {
            kode: this.$app.user.profil.skpd.kode,
            jenis: 'prop',
            tahun: this.tahun
          })
      }
      else {
        url =
          route('admin.dashboard.peserta_pivot_wilayah_tahun', {
            jenis: 'prop',
            tahun: this.tahun
          })
      }

      let { data } = await this.$http.get(url)

      this.asyncDataWilayah = data
      this.loadingPivotWilayah = false
      this.showWilayah = false
    },

    // Realisasi Pivot
    async downloadPdf() {
      // var pdf = new jsPDF()
      // var contentHtml = this.$refs.dashboardSrc.innerHTML
      // var pdf = new jsPDF('p', 'mm', 'a4')
      var contentDashboard = this.$refs.dashboard
      // var contentChart = this.$refs.chart
      // var contentChartTahapan = this.$refs.chartTahapan
      // var contentChartSasaran = this.$refs.chartSasaran
      // var contentPivotSkpd = this.$refs.pivotSkpd
      // var contentPivotWilayah = this.$refs.pivotWilayah
      var canvasDashboard = await this.$html2canvas(contentDashboard)
      // var canvasChart = await this.$html2canvas(contentChart)
      // var canvasChartTahapan = await this.$html2canvas(contentChartTahapan)
      // var canvasChartSasaran = await this.$html2canvas(contentChartSasaran)
      // var canvasPivotSkpd = await this.$html2canvas(contentPivotSkpd)
      // var canvasPivotWilayah = await this.$html2canvas(contentPivotWilayah)
      // var dashboardImg = canvasDashboard.toDataURL('image/png')
      // var chartImg = canvasChart.toDataURL('image/png')
      // var chartTahapanImg = canvasChartTahapan.toDataURL('image/png')
      // var chartSasaranImg = canvasChartSasaran.toDataURL('image/png')
      // var pivotSkpdImg = canvasPivotSkpd.toDataURL('image/png')
      // var pivotWilayahImg = canvasPivotWilayah.toDataURL('image/png')
      // var pageWidth = 210
      // var pageHeight = 297
      // var pinchW = 2481/210
      // var pinchH = 3508/297
      // var marginW = 0
      // var marginH = 0
      // var imgWidth = canvasChart.width / pinchW
      // var imgHeight = canvasChart.height / pinchH
      // var heightLeft = pageHeight - imgHeight
      // var position = marginH
      // pdf.addImage(chartImg, 'PNG', marginW, position, imgWidth, imgHeight)
      // position = position + imgHeight
      // imgWidth = canvasPivotSkpd.width / pinchW
      // imgHeight = canvasPivotSkpd.height / pinchH
      // heightLeft = heightLeft - imgHeight
      // if (heightLeft < 0) {
      //   heightLeft = imgHeight
      //   position = marginH
      //   pdf.addPage()
      // }
      // pdf.addImage(pivotSkpdImg, 'PNG', marginW, position, imgWidth, imgHeight)
      // position = position + imgHeight
      // imgWidth = canvasPivotWilayah.width / pinchW
      // imgHeight = canvasPivotWilayah.height / pinchH
      // heightLeft = heightLeft - imgHeight
      // if (heightLeft < 0) {
      //   heightLeft = imgHeight
      //   position = marginH
      //   pdf.addPage()
      // }
      // pdf.addImage(pivotWilayahImg, 'PNG', marginW, position, imgWidth, imgHeight)

      // var pdf = new jsPDF('p', 'mm', 'a4')
      // this.$nextTick(function() {
      //   pdf.fromHTML(this.$refs.dashboard.innerHTML, 10, 10, {
      //     width: 210
      //   })
      //   pdf.save('dashboard.pdf')
      // })
    },
    downloadExcel() {},
    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },
    lihatPeserta(item) {
      var param =new Array({tipe:'tahun',kode:this.tahun})
      Object.keys(item).forEach(function(key) {
        let value = JSON.parse(item[key])
        if (key != 'value') {
          if (value.tipe == 'lokasi') {
            param.push({tipe: value.tipe, kode:value.kode, filter:value.nama})
          }else{
            param.push({tipe: value.tipe, kode:value.kode})
          }
        }
      })
      const enc_param = this.encryptParams(JSON.stringify(param))
      this.$router.push({name: 'peserta_pivot_list', params: {args: enc_param}})
    }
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
</style>
