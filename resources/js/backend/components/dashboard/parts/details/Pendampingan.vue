<template>
  <div>
    <div class="d-flex justify-content-center align-self-center">
      <div class="flex-grow-1 text-center align-self-center">
        <img :src="`/assets/jakpreneur/tahapan/3.svg`" width="90px" class="align-self-center">
        <div class="align-self-center title title-fasilitas text-uppercase">
          Pendampingan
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
          <b-dropdown-item-button @click.prevent="beforeExport('peserta-pendampingan')">
            <span>
              <i class="fe fe-download"></i> Export Peserta Pendampingan Punya Detail
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="exportPesertaPendampingHasNoDetails">
            <span>
              <i class="fe fe-download"></i> Export Peserta Pendampingan Tidak Punya Detail
            </span>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div class="mb-4 title medium">Peserta Pendampingan</div>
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
          :options="seriesPendampingan"
          :init-options="initOptions"
          ref="seriesPendampingan"
          :theme="theme"
          autoresize
        ></chart>
      </template>
    </div>
    <div class="realisasi text-center mt-2">
      <div class="mb-4 title medium">Peserta Pendampingan Tiap Bulan</div>
      <table-per-month route-url="admin.dashboard.pendampingan_tiap_bulan"> </table-per-month>
    </div>
    <br><br>
    <!-- ============================================= -->
    <!-- This Start For Chart Peserta Pendampingan Has No Details -->
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div class="mb-4 title medium">
        Peserta Pendamping Tidak Punya Detail 
      </div>
      <loading
        v-if="loadingHasNoDetails"
        :loading="loadingHasNoDetails"
        :counts="1"
        class="mt-n4"
        width="700"
        height="300"
        type="single-full2"
      >
      </loading>
      <template v-else>
        <chart
          :options="seriesPesertaPendampinganHasNoDetails"
          :init-options="initOptions"
          ref="seriesPesertaPendampinganHasNoDetails"
          :theme="theme"
          autoresize
        ></chart>
      </template>
    </div>
    <!-- This End For Chart Peserta Pendampingan Has No Details -->
    <!-- ============================================= -->
    <!-- ============================================= -->

    <!-- This Start For Table Peserta Pendampingan Has No Details -->
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div class="mb-4 title medium">Peserta Pendampingan Tidak Punya Detail Tiap Bulan </div>
      <table-peserta-tidak-ada-detail route-url="admin.dashboard.peserta_pendampingan_tiap_bulan_has_no_details"></table-peserta-tidak-ada-detail>
    </div>
    <!-- This End For Table Peserta Pendampingan Has No Details -->
    <!-- ============================================= -->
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
import {getPesertaPendampingan, getPesertaPendampinganHasNoDetails} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: "Pendampingan",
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
      loadingHasNoDetails: false,
      seriesPendampingan: {},
      seriesPesertaPendampinganHasNoDetails: {},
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
    this.fetchDataPesertaPendampingHasNoDetails()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.pendampingan_details')
      ).then(pendampingan => {
        this.seriesPendampingan = getPesertaPendampingan(pendampingan.data)
        this.setOptionYear(pendampingan.data.pop())
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async fetchDataPesertaPendampingHasNoDetails(){
      this.loadingHasNoDetails = true
      this.$http.get(
        route('admin.dashboard.peserta_pendampingan_has_no_details')
      ).then(pesertaPendampingHasNoDetails => {
        this.seriesPesertaPendampinganHasNoDetails = getPesertaPendampinganHasNoDetails(pesertaPendampingHasNoDetails.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingHasNoDetails = false)
    },
    async exportPesertaPendampingHasNoDetails(){
      window.location = this.$app.route('admin.dashboard.export_peserta_pendampingan_has_no_detail')
    },
    setOptionYear(data) {
      this.optYear = !_.isEmpty(data) ? _.map(data, function(el){
        return {
          'text' : el.tahun,
          'value' : el.tahun
        }
      }) : []
      this.optYear.unshift({
        'text' : 'Pilih Tahun',
        'value' : null
      }),
      this.optYear.unshift({
        'text' : 'Semua Tahun',
        'value' : 'all'
      })
    },
    beforeExport(type) {
      this.confirmExport = true
      this.exportType = type
      this.exportUrl = 'admin.dashboard.export_peserta_pendampingan'
    },
  }
}
</script>

<style>

</style>
