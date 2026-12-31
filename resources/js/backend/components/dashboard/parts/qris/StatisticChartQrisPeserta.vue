<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-if="series_qris.length <= 0">
      <ErrorMessage
        message="Anda belum memiliki data Omset!"
        :font-size="20"
        image="/assets/jakpreneur/report.svg"
        :image-size="256"
      ></ErrorMessage>
    </div>
    <div>
      <ve-loading :active="loadingSeriesQris" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <figure>
        <chart
          :options="series_qris"
          :init-options="initOptions"
          ref="lineOmset"
          :theme="theme"
          autoresize
        ></chart>
      </figure>
    </div>
  </div>
</template>

<script>
// import { createNamespacedHelpers } from 'vuex'
import ErrorMessage from "@/components/error/ErrorMessage";
// const pesertaStore = createNamespacedHelpers('peserta')

// chart for statistic
import ECharts from 'vue-echarts'

import 'echarts/lib/chart/line'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'
import 'echarts/theme/infographic'

// import * as series from '@/frontend/data/pkt'
import * as series from '@/frontend/data/qris'

export default {
  name: 'StatisticChartQrisPeserta',
  components: {
    ErrorMessage,
    chart: ECharts,
  },
  props: {
    tahun: {
      type: Array,
      default: () => []
    },
    loading: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      theme: 'infographic',
      initOptions: {
        renderer: 'canvas'
      },
      loadingSeriesQris: false,
      series_qris: {},
    }
  },
  watch: {
    tahun() {
      this.getSeriesQris()
    }
  },
  created() {
    if(!_.isEmpty(this.tahun)) {
      this.getSeriesQris()
    }
  },
  methods: {
    getSeriesQris() {
      let vm = this
      let tahun = this.tahun

      this.loadingSeriesQris = true
      this.$http.get(
        route('admin.dashboard.statistik_indikator_peserta', {tahun:tahun})
      ).then(nominal => {
        vm.series_qris = series.getCountPeserta(tahun, nominal.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesQris = false)
    }
  }
}
</script>

<style lang="scss" scoped>
</style>
