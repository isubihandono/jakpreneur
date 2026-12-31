<template>
  <div>
    <div class="d-flex justify-content-center align-self-center">
      <div class="flex-grow-1 text-center align-self-center">
        <img :src="`/assets/jakpreneur/tahapan/3.svg`" width="90px" class="align-self-center">
        <div class="align-self-center title title-fasilitas text-uppercase">
          Pemasaran
        </div>
      </div>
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
          <b-dropdown-item-button @click.prevent="beforeExport('peserta-pemasaran')">
            <span>
              <i class="fe fe-download"></i> Export Peserta Pemasaran Punya Detail
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="beforeExport('event-pemasaran')">
            <span>
              <i class="fe fe-download"></i> Export Event Pemasaran
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="exportPemasaranHasNoDetails"> 
        <!--  <b-dropdown-item-button @click.prevent="beforeExport('peserta-noDetail')"> -->
            <span>
              <i class="fe fe-download danger"></i> Export Pemasaran Tidak Punya Detail
            </span>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div>
        <div class="mb-4 title medium">Peserta Pemasaran</div>
        <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          class="mt-n4"
          width="700"
          height="300"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesPemasaran"
            :init-options="initOptions"
            ref="seriesPemasaran"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </div>
      <div>
        <div :class="`mb-4 title medium ${loadingEvent ? 'mt-5' : ''}`">Event Yang Telah Dilaksanakan</div>
        <div class="line-divider w-75 mx-auto"></div>
        <loading
          v-if="loadingEvent"
          :loading="loadingEvent"
          :counts="1"
          class="mt-n4"
          width="700"
          height="300"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesEventPemasaran"
            :init-options="initOptions"
            ref="seriesEventPemasaran"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </div>
      <br><br>
      <div class="line-divider w-75 mx-auto"></div>
      <div class="realisasi text-center mt-2">
        <div class="mb-4 title medium">Peserta Pemasaran Tiap Bulan</div>
        <table-per-month route-url="admin.dashboard.pemasaran_tiap_bulan"></table-per-month>
      </div>
      <br><br>
      <div class="line-divider w-75 mx-auto"></div>
      <div class="realisasi text-center mt-2">
        <div class="mb-4 title medium">Peserta Terdaftar E-Order PerTahun</div>
        <table-per-year route-url="admin.dashboard.pemasaran_eorder_tiap_tahun"></table-per-year>
      </div>
      <br><br>
      <!-- Ths Chart For Pemasaran Has No Details -->
      <div class="line-divider w-75 mx-auto"></div>
      <div class="realisasi">
        <div class="mb-4 title medium">
          Peserta Pemasaran Tidak Punya Detail
        </div>
        <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          class="mt-n4"
          width="700"
          height="300"
          type="single-full2"
        >
        </loading>
        <template v-else>
          <chart
            :options="seriesPemasaranHasNoDetails"
            :init-options="initOptions"
            ref="seriesPemasaranHasNoDetails"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </div>
      <!-- End Of Chart Pemasaran Has No Details -->
      <!-- This Table For Pemasaran Has No Details -->
      <div class="line-divider w-75 mx-auto"></div>
      <div class="realisasi text-center mt-2">
        <div class="mb-4 title medium">Peserta Pemasaran Tiap Bulan Tidak Punya Detail</div>
        <table-pemasaran-tidak-ada-detail route-url="admin.dashboard.pemasaran_tiap_bulan_has_no_details"></table-pemasaran-tidak-ada-detail>
      </div>
      <!-- End Of Table Pemasaran Has no Details -->

    </div>
    <b-modal
      v-model="confirmExport"
      id="modal-show-confirm"
      size="sm"
      title="Pilih Tahun"
      hide-footer
      centered
    >
      <konfirmasi
        :url="exportUrl"
        :type="exportType"
        :tahun="exportYear"
        :opt-year="optYear"
      ></konfirmasi>
    </b-modal>
  </div>
</template>

<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'

import "@/vendor/echart/theme/walden"
import {getPesertaPemasaran, getPesertaEventPemasaran, getPesertaPemasaranHasNoDetails} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: "Pemasaran",
  components: {
    chart:ECharts,
    Loading,
    Konfirmasi: () => import('@/backend/components/dashboard/parts/details/Konfirmasi.vue'),
    TablePerMonth: () => import('@/backend/components/dashboard/parts/details/_DetailTablePerMonth'),
    TablePerYear: () => import('@/backend/components/dashboard/parts/details/_DetailTablePerYear'),
    TablePemasaranTidakAdaDetail: () => import('@/backend/components/dashboard/parts/details/_DetailDataPeserta'),
  },
  data() {
    return {
      loading: false,
      loadingEvent: false,
      seriesPemasaran: {},
      seriesEventPemasaran: {},
      seriesPemasaranHasNoDetails: {},
      dataPemasaran: {},
      dataPemasaranHasNoDetails: {},
      dataEventPemasaran: {},
      theme: 'walden',
      tahun: '2021',
      initOptions: {
        renderer: 'canvas',
      },
      confirmExport: false,
      exportYear: null,
      exportType: null,
      exportUrl: null,
      optYear: [],
    }
  },
  created() {
    this.fetchData()
    this.fetchDataEvents()
    this.fetchPemasaranHasNoDetails()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.pemasaran_details')
      ).then(pemasaran => {
        this.seriesPemasaran = getPesertaPemasaran(pemasaran.data)
        this.dataPemasaran = pemasaran.data.pop()
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async fetchDataEvents() {
      this.loadingEvent = true
      this.$http.get(
        route('admin.dashboard.event_pemasaran')
      ).then(event => {
        this.seriesEventPemasaran = getPesertaEventPemasaran(event.data)
        this.dataEventPemasaran = event.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingEvent = false)
    },
    async fetchPemasaranHasNoDetails() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.pemasaran_has_no_details')
      ).then(pemasaranHasNoDetails => {
        this.seriesPemasaranHasNoDetails = getPesertaPemasaranHasNoDetails(pemasaranHasNoDetails.data)
        this.dataPemasaranHasNoDetails = pemasaranHasNoDetails.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async exportPemasaranHasNoDetails(){
      window.location = this.$app.route('admin.dashboard.export_peserta_pemasaran_has_no_details')
    },
    async exportEventPemasaran(){
      window.location = this.$app.route('admin.dashboard.export_event_dilaksanakan')
    }
    ,
    setOptionYear(data) {
      this.optYear = !_.isEmpty(data) ? _.map(data, function(el){
        return {
          'text' : el.tahun,
          'value' : el.tahun
        }
      }) : []
      this.optYear.unshift({
        'text' : 'Semua Tahun',
        'value' : 'all'
      }),
      this.optYear.unshift({
        'text' : 'Pilih Tahun',
        'value' : null
      })
    },
    beforeExport(type) {
      this.confirmExport = true
      this.exportType = type
      let prefix = 'admin.dashboard.'
      let filter = type == 'peserta-pemasaran' ? this.dataPemasaran : this.dataEventPemasaran
      this.setOptionYear(filter)
      this.exportUrl = type == 'peserta-pemasaran' ? prefix+'export_peserta_pemasaran' : prefix+'export_event_dilaksanakan'
    },
  }
}
</script>

<style>

</style>
