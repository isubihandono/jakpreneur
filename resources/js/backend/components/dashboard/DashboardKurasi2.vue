<template>
  <section class="width-max">
    <b-row>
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
      
          
      <b-col lg="12">
        <kurasi-stats :tahun="tahun"></kurasi-stats>
      </b-col>
      <b-col lg="6">
        <b-card>
          <div class="text-center">
            <h5>Kurasi</h5>
          </div>
          <kurasi-chart :tahun="tahun"></kurasi-chart>
        </b-card>
      </b-col>
      <b-col lg="6">
        <b-card>
          <div class="text-center">
            <h5>Jenis Kurasi</h5>
          </div>
          <kurasi-jenis-chart :tahun="tahun"></kurasi-jenis-chart>
        </b-card>
      </b-col>
    </b-row>
  </section>
</template>

<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/theme/macarons'
import moment from 'moment'

import Hashids from 'hashids'

export default {
  name: 'DashboardIndikator',
  components: {
    chart: ECharts,
    GoDigital: () => import('@/backend/components/dashboard/_kurasi/_rating.vue'),
    KurasiChart: () =>
    import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_kurasi/_KurasiChart.vue'),
    KurasiJenisChart: () =>
    import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_kurasi/_KurasiJenisChart.vue'),
    KurasiStats: () =>
    import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_kurasi/_KurasiStats.vue'),
  },
  data() {
    return {
      theme: 'shine',
      tahun: null,
      initOptions: {
        renderer: 'canvas'
      },
      loadingSeriesIK: false,
      loadingSeriesIndikatorPersentase: false,
      series_by_ik: {}, //ik
      series_indikator_persentase: {}, //persentase,
      
      linkStatus:false,
      visibleRows: [],
      filters: [],
      seriesBelumInputUsaha : [],
      selectedFilter: null,
      filterStatus: true,
    }
  },
  watch: {
    selectedFilter(newVal) {
      this.tahun = this.selectedFilter
      this.loadIndikator(true)
    }
  },
  created() {
    this.getFilters()
    this.loadIndikator()
    this.loadData()
  },
  methods: {
    onSubmit() {
      this.loadIndikator(true)
    },
    onFilter() {
      this.tahun = this.selectedFilter
      this.loadIndikator(true)
    },
    detailPeserta(item) {
      const tahun = { tahun:this.tahun }
      const param = { ...item, ...tahun }
      
      const encParam = this.encryptParams(JSON.stringify(param))
      
      this.$router.push({name: 'peserta_capaian_indikator', params: {args: encParam}})
    },
    toPercent(value, total_peserta) {
      let count = Math.floor(value/total_peserta*100)
      let percent = !isNaN(count) ? count.toFixed(0) : 0;
      return !isNaN(percent) ? percent + " %" : parseFloat(percent) + " %";
    },
    belumInput(value, total_peserta) {
      return !isNaN(total_peserta - value) ? total_peserta-value : 0
    },
    getNama(item) {
      var data = JSON.parse(item)
      return data.nama
    },
    loadIndikator(submit=false) {
      let vm = this
      if (submit == false) {
        vm.tahun = vm.filterSelected=='all' ? vm.filterSelected : moment().format('YYYY')
      }
    },
    encryptParams(str){
      let salt = btoa(this.$app.appName);
      const hashids = new Hashids(salt, 5) // pad to length 10
      var hex = Buffer(str).toString('hex');
      let encoded = hashids.encodeHex(hex)
      return encoded
    },

    async loadData() {
      //alert(this.filterSelected);
      let vm = this
      vm.loadingBelumInputUsaha = true
      this.$http
      .get(route('admin.dashboard.belum_input_usaha', {filter: 'reaktivasi'}))
      .then(data => {
        this.seriesBelumInputUsaha = data.data
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loadingBelumInputUsaha = false))
      // alert(this.filterSelected);
      vm.$refs.goDigital.fetchData()
      
    },
    
    
    async getFilters(){
      let { data } = await this.$http.get(
      this.$app.route(`admin.filters`)
      )
      
      this.filters = data
      let cy = _.filter(data, { 'cy': true }).map(v => v.value)
      this.selectedFilter = cy?.pop()
      this.tahun = cy?.pop()
    },
  }
}
</script>

<style>
.echarts {
  width: auto !important;
  height: 380px;
}
a.disabled:hover {
  text-decoration: none;
}
.rounded-card {
  border-radius: 1rem;
}
.width-max{
  max-width: 100% !important;
}
</style>
