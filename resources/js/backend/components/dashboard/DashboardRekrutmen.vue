<template>
  <section>
    <!-- <b-container> -->
    <b-row>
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
      <hr>
      <b-col lg="12" md="6" sm="6">
        <b-card ref="chartRekrutmenTahapan">
          <b-card-title><h5 class="text-center">Jumlah Peserta Rekrutmen Tiap Tahapan</h5></b-card-title>
          <b-card-body class="text-center">
            <ve-loading :active="loadingRekrutmenTahapan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <figure>
              <chart
                :options="chart_rekrutmen_tahapan"
                :init-options="initOptions"
                ref="barRekrutmenTahapan"
                :theme="theme"
                autoresize
                @click="onClickBarTahapan"
              ></chart>
            </figure>
          </b-card-body>
        </b-card>
      </b-col>
      <b-col lg="12" md="6" sm="6">
        <b-card ref="chartRekrutmenSkpd">
          <b-card-title><h5 class="text-center">Jumlah Peserta Rekrutmen Tiap SKPD</h5></b-card-title>
          <b-card-body class="text-center">
            <ve-loading :active="loadingRekrutmenSkpd" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <figure>
              <chart
                :options="chart_rekrutmen_skpd"
                :init-options="initOptions"
                ref="barRekrutmenSkpd"
                :theme="theme"
                autoresize
                @click="onClickBarSkpd"
              ></chart>
            </figure>
          </b-card-body>
        </b-card>
      </b-col>
    </b-row>
    <b-row class="mt-3">
      <b-col>
        <b-card class="p-4">
          <pivot
            ref="pvtSkpd"
            table-id="tablePivotSkpd"
            :data="asyncDataSkpd"
            :fields="fieldSkpd"
            :row-fields="rowFieldSkpd"
            :col-fields="colFieldSkpd"
            :reducer="reducerSkpd"
            :default-show-settings="defaultShowSettings"
            :is-data-loading="loadingPivot"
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
            <template slot="lulus_HEADER" slot-scope="{ value }">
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
        </b-card>
      </b-col>
    </b-row>
    <!-- </b-container> -->
  </section>
</template>

<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/theme/roma'
import * as series from '../../../frontend/data/rekrutmen'
import moment from 'moment'
import Pivot from '../Plugins/PivotTable/Pivot'

export default {
  name: 'DashboardRekrutmen',
  components: {
    chart: ECharts,
    Pivot
  },
  data() {
    return {
      theme: 'roma',
      tahun: '',
      initOptions: {
        renderer: 'canvas'
      },
      loadingRekrutmenTahapan: false,
      loadingRekrutmenSkpd: false,
      chart_rekrutmen_tahapan: {},
      chart_rekrutmen_skpd: {},
      filterStatus: false,
      // filter ====
      filterSelected: 'filter',
      filterOptions: [
        { text: 'Semua', value: 'all'},
        { text: 'Penyaringan berdasarkan tahun', value: 'filter'}
      ],
      isProses: true,

      // --pivot---
      showUkpd: false,
      linkStatus:false,
      defaultShowSettings: false,
      showTotalSkpd: false,
      loadingPivot: false,
      asyncDataSkpd: [],
      fieldSkpd: [],
      rowFieldSkpd: [
        {
          getter: item => {
            return JSON.stringify({ tipe:'skpd', kode: item.sid, nama: item.skpd })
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
          label: 'Tahapan Rekrutmen',
          headerSlotName: 'tahapan_HEADER'
        },
        {
          getter: item =>{
            var status = item.lulus
            status = _.startCase(status)
            return JSON.stringify({ tipe:'lulus', kode: item.lulus, nama: status })
          },
          label: 'Status Kelulusan',
          headerSlotName: 'lulus_HEADER'
        },
      ],
      reducerSkpd: (sum, item) => {
        return sum + parseInt(item.jumlah)
      },
    }
  },
  created() {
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
    onSubmit(){
      this.isProses = true
      this.loadData(true);
    },
    setFilter: function(filter) {
      this.currentFilter = filter;
		},
    onClickBarTahapan: function(params) {
      let urutan = params.dataIndex + 1;
      this.$router.push({name: 'seleksi_peserta_detail', params: {jenis: 'tahapan', param: urutan, tahun: this.tahun}})
    },
    onClickBarSkpd: function(params) {
      let skpd = params.data.kode;
      this.$router.push({name: 'seleksi_peserta_detail', params: {jenis: 'skpd', param: skpd, tahun: this.tahun}})
    },
    loadData(submit=false) {
      let vm = this
      if (submit == false) {
        this.tahun = this.filterSelected=='all' ? this.filterSelected : moment().format('YYYY')
      }

      // this.tahun = moment().format('YYYY')
      // Tahapan
      vm.loadingRekrutmenTahapan = true
      this.$http.get(
        route('admin.dashboard.rekrutmen_tahapan', {
          tahun: this.tahun,
        })
      ).then(data => {
        vm.chart_rekrutmen_tahapan = series.getRekrutmenTahapan(data.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingRekrutmenTahapan = false)

      //SKPD
      vm.loadingRekrutmenSkpd = true
      this.$http.get(
        route('admin.dashboard.rekrutmen_skpd', {
          tahun: this.tahun,
        })
      ).then(data => {
        vm.chart_rekrutmen_skpd = series.getRekrutmenSkpd(data.data, this.tahun)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingRekrutmenSkpd = false)

      this.loadingPivot = true
      this.$http.get(
        route('admin.dashboard.rekrutmen_pivot_skpd', this.tahun)
      ).then(pivot_skpd => {
        vm.asyncDataSkpd = pivot_skpd.data
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingPivot = false)
    },
    async pilihSkpd(item) {
      var skpd = JSON.parse(item)
      this.loadingPivot = true

      let { data } = await this.$http.get(this.$app.route('admin.dashboard.rekrutmen_pivot_skpd', {
        skpd: skpd.kode,
        tahun:this.tahun
      }))

      this.asyncDataSkpd = data
      this.loadingPivot = false
      this.showUkpd = true
    },
    async tampilkanSkpd() {
      this.loadingPivot = true

      let { data } = await this.$http.get(
        route('admin.dashboard.rekrutmen_pivot_skpd', this.tahun)
      )

      this.asyncDataSkpd = data
      this.loadingPivot = false
      this.showUkpd = false
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
  }
}
</script>

<style>
  .card {
    border-radius: .3rem;
  }
</style>
