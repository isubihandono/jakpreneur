<template>
  <div>
    <div class="d-flex justify-content-center align-self-center">
      <div class="flex-grow-1 text-center align-self-center">
        <img :src="`/assets/jakpreneur/tahapan/3.svg`" width="90px" class="align-self-center">
        <div class="align-self-center title title-fasilitas text-uppercase">
          Pelaporan Keuangan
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
            <b-button variant="light" class="mr-n2 btn-more x-close" pill v-b-tooltip.hover title="Ekspor"><i class="fe fe-more-vertical"></i></b-button>
          </template>
          <b-dropdown-item-button @click.prevent="beforeExport('peserta-pelaporan-keuangan')">
            <span>
              <i class="fe fe-download"></i> Export Dengan Detail
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="exportPelaporanKeuanganHasNoDetail">
            <span>
              <i class="fe fe-download"></i> Export Pelaporan Keuangan Tidak Punya Detail
            </span>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div class="mb-4 title medium">Peserta Pelaporan Keuangan</div>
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
          :options="seriesPelaporanKeuangan"
          :init-options="initOptions"
          ref="seriesPelaporanKeuangan"
          :theme="theme"
          autoresize
        ></chart>
      </template>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center mt-2">
      <div class="mb-4 title medium">Peserta Pelaporan Keuangan Tiap Bulan</div>
      <table-per-month route-url="admin.dashboard.pelaporan_keuangan_tiap_bulan"></table-per-month>
    </div>
    <br><br>
    <!-- =========================== ======================== -->
    <!-- This Chart For Table Peserta Keuangan Has No Details -->
    <!-- =========================== ======================== -->
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div class="mb-4 title medium">Peserta Pelaporan Keuangan Tidak Punya Detal</div>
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
          :options="seriesPelaporanKeuanganHasNoDetails"
          :init-options="initOptions"
          ref="seriesPelaporanKeuanganHasNoDetails"
          :theme="theme"
          autoresize
        ></chart>
      </template>
    </div>
    <!-- =========================== ======================== -->
    <!-- End Of This Chart For Table Peserta Keuangan Has No Details -->
    <!-- =========================== ======================== -->

    <!-- =========================== ======================== -->
    <!-- This Table SKPD for Peserta Keuangan Has No Details -->
    <!-- =========================== ======================== -->
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center mt-2">
      <div class="mb-4 title medium">Peserta Pelaporan Keuangan Tiap Bulan Tidak Punya Detail</div>
      <table-peserta-tidak-ada-detail route-url="admin.dashboard.pelaporan_keuangan_tiap_bulan_has_no_details"></table-peserta-tidak-ada-detail>
    </div>
    <!-- =========================== ======================== -->
    <!-- End OF This Table SKPD for Peserta Keuangan Has No Details -->
    <!-- =========================== ======================== -->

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
import {getPesertaPelaporanKeuangan, getPesertaPelaporanKeuanganHasNoDetails} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: "PelaporanKeuangan",
  components: {
    chart:ECharts,
    Loading,
    Konfirmasi: () => import('@/backend/components/dashboard/parts/details/Konfirmasi.vue'),
    TablePerMonth: () => import('@/backend/components/dashboard/parts/details/_DetailTablePerMonth'),
    TablePesertaTidakAdaDetail: () => import('@/backend/components/dashboard/parts/details/_DetailDataPeserta'),
  },
  data() {
    return {
      loading: false,
      seriesPelaporanKeuangan: {},
      seriesPelaporanKeuanganHasNoDetails: {},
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
    this.fetchData(),
    this.fetchDataHasNoDetails()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.pelaporan_keuangan_details')
      ).then(data => {
        this.seriesPelaporanKeuangan = getPesertaPelaporanKeuangan(data.data)
        this.setOptionYear(data.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async fetchDataHasNoDetails() {
       this.loading = true
      this.$http.get(
        route('admin.dashboard.pemodalan_has_no_details')
      ).then(data => {
        this.seriesPelaporanKeuanganHasNoDetails = getPesertaPelaporanKeuanganHasNoDetails(data.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async exportPelaporanKeuanganHasNoDetail(){
      window.location = this.$app.route('admin.dashboard.export_peserta_pelaporan_has_no_detail')
    },
    setOptionYear(data) {
      this.optYear = !_.isEmpty(data) ? _.map(data, function(el){
        return {
          'text' : el.tahun,
          'value' : el.tahun
        }
      }) : []
      this.optYear.unshift({
        'text' : 'Semua Tahun',
        'value': 'All'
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
      this.exportUrl = prefix+'export_peserta_pelaporan_keuangan'
    },
  }
}
</script>

<style>

</style>
