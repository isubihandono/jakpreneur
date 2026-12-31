<template>
  <div>
    <div class="d-flex justify-content-center align-self-center">
      <div class="flex-grow-1 text-center align-self-center">
        <img :src="`/assets/jakpreneur/tahapan/3.svg`" width="90px" class="align-self-center">
        <div class="align-self-center title title-fasilitas text-uppercase">
          Pemodalan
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
          <b-dropdown-item-button @click.prevent="beforeExport('peserta-pemodalan')">
            <span>
              <i class="fe fe-download"></i> Export Dengan Detail
            </span>
          </b-dropdown-item-button>
          <!-- <b-dropdown-item-button @click.prevent="getExport">
            <span>
              <i class="fe fe-download"></i> Export data peserta tidak punya detail
            </span>
          </b-dropdown-item-button> -->
          <b-dropdown-item-button @click.prevent="exportDataPeserta">
            <span>
              <i class="fe fe-download"></i> Export data peserta tidak punya detail
            </span>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div class="mb-4 title medium">Peserta Pemodalan</div>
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
          :options="seriesPemodalan"
          :init-options="initOptions"
          ref="seriesPemodalan"
          :theme="theme"
          autoresize
        ></chart>
      </template>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center mt-2">
      <div class="mb-4 title medium">Peserta Pemodalan Tiap Bulan</div>
      <table-per-month route-url="admin.dashboard.pemodalan_tiap_bulan"></table-per-month>
    </div>
    <br><br>

    <!-- This Diagram Table for Peserta Has No Detail -->
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div class="mb-4 title medium">Peserta Pemodalan Tidak Ada Detail</div>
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
          :options="seriesPsrtaHasNoDet"
          :init-options="initOptions"
          ref="seriesPsrtaHasNoDet"
          :theme="theme"
          autoresize
        ></chart>
      </template>
    </div>
    <!-- End This Diagram Table for Peserta Has No Detail -->

    <!-- This Table Pivot for Peserta Has No Detail -->
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center mt-2">
      <div class="mb-4 title medium">Peserta Pemodalan yang tidak punya detail</div>
      <table-peserta-tidak-ada-detail route-url="admin.dashboard.peserta_tidak_ada_detail"></table-peserta-tidak-ada-detail>
    </div>
    <!-- End This Table Pivot for Peserta Has No Detail -->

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
import {getPesertaPemodalan, getPesertaHasNoDetail} from '@/frontend/data/jakpreneur';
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
      seriesPemodalan: {},
      seriesPsrtaHasNoDet: {},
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
    this.fetchDataHasNoDet()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.pemodalan_details')
      ).then(data => {
        this.seriesPemodalan = getPesertaPemodalan(data.data)
        this.setOptionYear(data.data.pop())
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async fetchDataHasNoDet() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.pesertaHasNotDetails')
      ).then(data => {
        this.seriesPsrtaHasNoDet = getPesertaHasNoDetail(data.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async exportDataPeserta() {
      window.location = this.$app.route('admin.dashboard.export_peserta_tidak_punya_detail')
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
        'value' : 'all'
      }),
      this.optYear.unshift({
        'text' : 'Pilih Tahun',
        'value' : null,
      })
    },
    beforeExport(type) {
      this.confirmExport = true
      this.exportType = type
      let prefix = 'admin.dashboard.'
      this.exportUrl = prefix+'export_peserta_pemodalan'
    },

  }
}
</script>

<style>

</style>
