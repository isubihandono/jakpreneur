<template>
  <section>
    <b-container>
      <!-- <b-card>
        <b-card-title><h4>Event</h4></b-card-title>
      </b-card> -->
      <b-row>
        <b-col lg="12" md="12" sm="12" v-if="filterStatus">
          <b-card ref="chartIndikatorEvent">
            <b-card-title><h4>Filter</h4></b-card-title>
            <b-card-body class="pt-1">
              <b-form inline>
                <b-input-group class="mr-4">
                  <p-datetimepicker
                    id="filter_start"
                    name="filter_start"
                    :config="configDate"
                    v-model="model.filter_start"
                    class="col-12"
                    required
                  ></p-datetimepicker>
                  <b-input-group-append>
                    <b-input-group-text data-toggle>
                      <i class="fe fe-calendar"></i>
                    </b-input-group-text>
                    <b-input-group-text data-clear @click.stop="clearMulai">
                      <i class="fe fe-x-circle"></i>
                    </b-input-group-text>
                  </b-input-group-append>
                </b-input-group>
                sampai
                <b-input-group class="ml-4 mr-4">
                  <p-datetimepicker
                    id="filter_end"
                    name="filter_end"
                    :config="configDate"
                    v-model="model.filter_end"
                    class="col-12"
                    required
                  ></p-datetimepicker>
                  <b-input-group-append>
                    <b-input-group-text data-toggle>
                      <i class="fe fe-calendar"></i>
                    </b-input-group-text>
                    <b-input-group-text data-clear @click.stop="clearMulai">
                      <i class="fe fe-x-circle"></i>
                    </b-input-group-text>
                  </b-input-group-append>
                </b-input-group>
                <span class="text-danger">atauuu</span>
                <b-input-group class="ml-4">
                  <p-datepicker
                    id="tahun"
                    name="tahun"
                    input-class="form-control"
                    :required="false"
                    v-validate="'required'"
                    v-model="model.tahun"
                    minimum-view="year"
                    maximum-view="year"
                    :format="formatDateTahun"
                    :calendar-button="false"
                    calendar-button-icon="fe fe-calendar"
                    :clear-button="true"
                    clear-button-icon="fe fe-x-circle"
                    :bootstrap-styling="true"
                  ></p-datepicker>
                </b-input-group>
                <b-button variant="primary" class="ml-5">Filter</b-button>
              </b-form>
            </b-card-body>
          </b-card>
        </b-col>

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
                  <b-form-input v-model="monthYear" type="number" placeholder="Tahun" required></b-form-input>
                  <b-input-group-append>
                    <b-button type="submit" variant="primary">Cari</b-button>
                  </b-input-group-append>
                </b-input-group>
              </b-form-radio-group>
            </b-form>
          </div>
        </b-card>
        <hr>

        <b-card class="p-3">
          <b-card-title><h4>Event</h4></b-card-title>
          <b-row>
            <!-- <b-col lg="12" md="12" sm="12">
              <b-card ref="chartAllEvent">
                <b-card-title><h4 class="text-center">Seluruh Event</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingAllEvent" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="chart_all_event"
                      :init-options="initOptions"
                      ref="barAllEvent"
                      :theme="theme"
                      autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col> -->
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartIndikatorEvent" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Indikator Event</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingIndikatorEvent" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="chart_indikator_event"
                      :init-options="initOptions"
                      ref="barIndikatorEvent"
                      @click="clickDetailEvent"
                      :theme="theme"
                      autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col>
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartJenisUsaha" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Jenis Usaha</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingJenisUsaha" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="pie_jenis_usaha"
                      :init-options="initOptions"
                      ref="pieJenisUsaha"
                      :theme="theme"
                      autoresize
                    ></chart>
                  </figure>
                </b-card-body>
              </b-card>
            </b-col>
            <b-col lg="6" md="12" sm="12">
              <b-card ref="chartTopEvent" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Top 5 Event</h4></b-card-title>
                <b-card-body class="text-center">
                  <ve-loading :active="loadingTopEvent" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                  <figure>
                    <chart
                      :options="chart_top_event"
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
              <b-card ref="chartTopUmkm" class="shadow rounded-card">
                <b-card-title><h4 class="text-center">Top 5 Peserta Event / UMKM</h4></b-card-title>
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
                <b-card-title><h4 class="text-center">SKPD Pembina Event</h4></b-card-title>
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
                <b-card-title><h4 class="text-center">Peserta PKT dan Non PKT</h4></b-card-title>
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
import * as chartEvent from '../../../frontend/data/event'
// import DashboardIndikator from './DashboardIndikator'
import moment from 'moment'

export default {
  name: 'DashboardEvent',
  components: {
    chart: ECharts
    // , DashboardIndikator
  },
  data() {
    return {
      theme: 'shine',
      monthYear: '',
      loadingAllEvent: false,
      loadingIndikatorEvent: false,
      loadingTopEvent: false,
      loadingTopUmkm: false,
      loadingJenisUsaha: false,
      loadingSKPDPembina: false,
      loadingPktNonPkt: false,
      loadingSeriesIndokatorOmset: false,
      loadingSeriesIndikatorAset: false,
      loadingSeriesIndikatorTK: false,

      filterSelected: 'filter',
      filterOptions: [
        { text: 'Semua', value: 'all'},
        { text: 'Penyaringan berdasarkan tahun', value: 'filter'}
      ],

      chart_all_event: {},
      chart_indikator_event: {},
      chart_top_event: {},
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
      filterStatus: false,
      model: {
        filter_start: '',
        filter_end: '',
        filter_year: ''
      },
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
  created() {
    this.loadChartEvent()
  },
  methods:
  {
    onSubmit() {
      this.loadChartEvent(true)
    },
    onFilter() {
      if(this.filterSelected == 'all') {
        this.loadChartEvent()
      }
      else {
        this.monthYear = moment().format('YYYY')
      }
    },
    async clickDetailEvent(params) {
      this.$router.push({name: 'dashboard_detail_event', params: {tahun: params.value.date}})
    },
    async loadChartEvent(submit=false) {
      let vm = this
      if (submit == false) {
        this.monthYear = this.filterSelected=='all' ? this.filterSelected : moment().format('YYYY')
      }

      // BAR
      // All Event
      // -----------------------------------------------------
      // vm.loadingAllEvent = true
      // this.$http.get(
      //   route('admin.event-dashboard.all_event', this.monthYear)
      // ).then(data => {
      //   vm.chart_all_event = chartEvent.getAllEvent(data.data, this.monthYear)
      // }).catch(error => {
      //   vm.$app.error(error)
      // }).finally(()=> vm.loadingAllEvent = false)

      //indikator event
      // -----------------------------------------------------
      vm.loadingIndikatorEvent = true
      this.$http.get(
        route('admin.event-dashboard.indikator_event', this.monthYear)
      ).then(data => {
        vm.chart_indikator_event = chartEvent.getIndikatorEvent(data.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingIndikatorEvent = false)

      //top event
      // -----------------------------------------------------
      vm.loadingTopEvent = true
      this.$http.get(
        route('admin.event-dashboard.top_event', this.monthYear)
      ).then(data => {
        vm.chart_top_event = chartEvent.getTopEvent(data.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingTopEvent = false)

      //top umkm
      // -----------------------------------------------------
      vm.loadingTopUmkm = true
      this.$http.get(
        route('admin.event-dashboard.top_umkm', this.monthYear)
      ).then(data => {
        vm.chart_top_umkm = chartEvent.getTopUmkm(data.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingTopUmkm = false)


      // PIE
      //Jenis Usaha
      // -----------------------------------------------------
      vm.loadingJenisUsaha = true
      this.$http.get(
        route('admin.event-dashboard.jenis_usaha', this.monthYear)
      ).then(data => {
        vm.pie_jenis_usaha = chartEvent.getJenisUsaha(data.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingJenisUsaha = false)

      // SKPD event
      // -----------------------------------------------------
      vm.loadingSKPDPembina = true
      this.$http.get(
        route('admin.event-dashboard.skpd_pembina', this.monthYear)
      ).then(data => {
        vm.pie_skpd_event = chartEvent.getSkpdPembina(data.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSKPDPembina = false)

      //Peserta Event
      // -----------------------------------------------------
      vm.loadingPktNonPkt = true
      this.$http.get(
        route('admin.event-dashboard.peserta_event', this.monthYear)
      ).then(data => {
        vm.pie_peserta_event = chartEvent.getPesertaEvent(data.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingPktNonPkt = false)

      // indikator keberhasilan omset
      // -----------------------------------------------------
      vm.loadingSeriesIndikatorOmset = true
      this.$http.get(
        route('admin.dashboard.indikator_keberhasilan_omset', this.monthYear)
      ).then(data_omset => {
        vm.series_by_omset = chartEvent.getIndikatorOmset(data_omset.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesIndikatorOmset = false)

      //aset
      // -----------------------------------------------------
      vm.loadingSeriesIndikatorAset = true
      this.$http.get(
        route('admin.dashboard.indikator_keberhasilan_aset', this.monthYear)
      ).then(data_aset => {
        vm.series_by_aset = chartEvent.getIndikatorAset(data_aset.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesIndikatorAset = false)

      // tenaga kerja
      // -----------------------------------------------------
      vm.loadingSeriesIndikatorTK = true
      this.$http.get(
        route('admin.dashboard.indikator_keberhasilan_tenaga_kerja', this.monthYear)
      ).then(data_tk => {
        vm.series_by_tk = chartEvent.getIndikatorTK(data_tk.data, this.monthYear)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesIndikatorTK = false)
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
.rounded-card {
  border-radius:1rem !important;
}
.width-max{
  max-width: 100% !important;
}
</style>

