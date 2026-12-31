<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center" style="z-index: 99;position: relative;">
      <div class="dashb-icon dashb-icon--orange sm align-self-center">
        <fa-icon icon="user-check"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Peserta Verifikasi</div>
      </div>
      <div class="ml-auto">
        <b-button
          size="sm"
          variant="light"
          v-b-tooltip.hover
          title="Export Data Peserta Perorang Berdasarkan Status Verifikasinya"
          @click.prevent="exportData"
        >
          <i class="fe fe-download"></i>
        </b-button>
      </div>
    </div>
    <div class="verifikasi d-flex flex-column mt-2" style="min-height: 350px !important;">
      <loading
        v-if="loading"
        :loading="loading"
        :counts="1"
        class="mt-n2"
        width="330"
        height="191"
        type="single-full2">
      </loading>
      <template v-else>
        <chart
          :options="seriesVerifikasi"
          :init-options="initOptions"
          ref="seriesVerifikasi"
          :theme="theme"
          autoresize
        ></chart>
      </template>
    </div>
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
import {getVerifikasi} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'PesertaVerifikasi',
  components: {
    chart:ECharts,
    Loading
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      tahun: '2021',
      seriesVerifikasi: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.peserta_verifikasi')
      ).then(data => {
        this.seriesVerifikasi = getVerifikasi(data.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async exportData() {
      window.location = this.$app.route('admin.dashboard.export_peserta_verify')
    },
  }
}
</script>

<style lang="scss">
.verifikasi {
  .echarts {
    width: auto;
    height: 380px;
    margin-top: -8%;
  }
}
</style>
