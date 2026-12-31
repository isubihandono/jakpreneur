<template>
  <div>
    <div class="d-flex justify-content-center align-self-center">
      <div class="flex-grow-1 text-center align-self-center">
        <img :src="`/assets/jakpreneur/tahapan/1.svg`" width="90px" class="align-self-center">
        <div class="align-self-center title title-fasilitas text-uppercase">
          Pendaftaran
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
            <b-button variant="light" class="mr-n2 btn-more x-close" pill v-b-tooltip.hover title="Eksport"><i class="fe fe-more-vertical"></i></b-button>
          </template>
          <b-dropdown-item-button @click.prevent="beforeExport('realisasi-capaian')">
            <span>
              <i class="fe fe-download"></i> Export Capaian Realisasi
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="beforeExport('belum-set-pendamping')">
            <span>
              <i class="fe fe-download"></i> Export Peserta Belum Set
            </span>
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi row mt-4">
      <b-col lg="8" sm="12" class="text-center">
        <div class="mb-4 title small">Realisasi Capaian Pendaftaran Per Tahun </div>
        <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          class="mt-n4"
          width="700"
          height="335"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesRealisasi"
            :init-options="initOptions"
            ref="seriesRealisasi"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </b-col>
      <b-col lg="4" sm="12" class="text-center">
        <div class="mb-4 title small">Peserta yang belum di set Pendamping</div>
        <loading
          v-if="loadingPendamping"
          :loading="loadingPendamping"
          class="mt-n3"
          :counts="1"
          width="400"
          height="390"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesDoesntHavePendamping"
            :init-options="initOptions"
            ref="seriesDoesntHavePendamping"
            :theme="theme"
            autoresize
            class="mt-n4"
          ></chart>
        </template>
      </b-col>
      <b-col cols="12" lg="12" class="text-center">
        <div class="mt-6 mb-6">
          <h6 class="text-left"><i class="fe fe-grid"></i> Pendaftaran</h6>
          <table-per-month route-url="admin.dashboard.realisasi_tiap_bulan"></table-per-month>
        </div>
      </b-col>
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
import {getDetailRealisasi, getSeriesPendamping} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: "Pendaftaran",
  components: {
    chart:ECharts,
    Loading,
    Konfirmasi: () => import('@/backend/components/dashboard/parts/details/Konfirmasi.vue'),
    TablePerMonth: () => import('@/backend/components/dashboard/parts/details/_DetailTablePerMonth'),
  },
  data() {
    return {
      loading: false,
      loadingPendamping: false,
      confirmExport: false,
      exportYear: null,
      exportType: null,
      exportUrl: null,
      optYear: [],
      seriesRealisasi: {},
      seriesDoesntHavePendamping: {},
      dataRealisasi: {},
      dataDoesntHavePendamping: {},
      theme: 'walden',
      tahun: null,
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchRealisasi()
    this.fetchDoesntHavePendamping()
  },
  methods: {
    async fetchRealisasi() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.details_realisasi')
      ).then(realisasi => {
        this.seriesRealisasi = getDetailRealisasi(realisasi.data)
        this.dataRealisasi = realisasi.data.pop()
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async fetchDoesntHavePendamping() {
      this.loadingPendamping = true
      this.$http.get(
        route('admin.dashboard.have_pendamping')
      ).then(data => {
        this.seriesDoesntHavePendamping = getSeriesPendamping(data.data)
        // this.dataDoesntHavePendamping = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingPendamping = false)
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
      })
    },
    beforeExport(type) {
      this.confirmExport = true
      this.exportType = type
      let filter = type == 'realisasi-capaian' ? this.dataRealisasi : this.dataRealisasi
      this.setOptionYear(filter)
      this.exportUrl = type == 'realisasi-capaian' ? 'admin.dashboard.export_peserta_pendaftaran' : 'admin.dashboard.export_peserta_belum_set'
    },
  }
}
</script>

<style>

</style>
