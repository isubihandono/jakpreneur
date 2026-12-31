<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-if="series_aset.length <= 0">
      <ErrorMessage
        message="Anda belum memiliki data aset!"
        :font-size="20"
        image="/assets/jakpreneur/report.svg"
        :image-size="256"
      ></ErrorMessage>
    </div>
    <div v-else>
      <ve-loading :active="loadingSeriesAset" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <figure>
        <chart
          :options="series_aset"
          :init-options="initOptions"
          ref="lineAset"
          :theme="theme"
          autoresize
        ></chart>
      </figure>
    </div>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
import ErrorMessage from "@/components/error/ErrorMessage";
const pesertaStore = createNamespacedHelpers('peserta')

// chart for statistic
import ECharts from 'vue-echarts'

import 'echarts/lib/chart/line'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'
import 'echarts/theme/infographic'

import * as series from '@/frontend/data/pkt'

export default {
  name: 'AsetChart',
  components: {
    ErrorMessage,
    chart: ECharts,
  },
  props: {
    tahun: {
      type: Array,
      default: () => []
    },
    owner_nik: {
      type: [Number, String],
      default: null,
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
      loadingSeriesAset: false,
      series_aset: {},
    }
  },
  watch: {
    tahun() {
      this.getSeriesAset()
    }
  },
  created() {
    if(!_.isEmpty(this.tahun)) {
      this.getSeriesAset()
    }
  },
  methods: {
    getSeriesAset() {
      let vm = this
      let tahun = this.tahun
      let owner_nik = this.owner_nik

      this.loadingSeriesAset = true
      this.$http.get(
        route('admin.dashboard.aset-chart', {
          tahun:tahun,
          owner_nik:owner_nik
        })
      ).then(aset => {
        vm.series_aset = series.getAset(tahun,aset.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesAset = false)
    }
  }
}
</script>

<style lang="scss" scoped>
</style>
