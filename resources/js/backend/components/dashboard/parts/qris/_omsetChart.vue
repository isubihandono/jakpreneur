<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-if="series_omset.length <= 0">
      <ErrorMessage
      message="Anda belum memiliki data Omset!"
      :font-size="20"
      image="/assets/jakpreneur/report.svg"
      :image-size="256"
      ></ErrorMessage>
    </div>
    <div>
      <ve-loading :active="loadingSeriesOmset" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <figure>
        <chart
        :options="series_omset"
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
  name: 'OmsetChart',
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
      loadingSeriesOmset: false,
      series_omset: {},
    }
  },
  watch: {
    tahun() {
      this.getSeriesOmset()
    }
  },
  created() {
    if(!_.isEmpty(this.tahun)) {
      this.getSeriesOmset()
    }
  },
  methods: {
    getSeriesOmset() {
      let vm = this
      let tahun = this.tahun
      let owner_nik = this.owner_nik

      this.loadingSeriesOmset = true
      this.$http.get(
      route('admin.dashboard.omset-chart', {
        tahun:tahun,
        owner_nik:owner_nik
      })
      ).then(omset => {
        vm.series_omset = series.getOmset(tahun, omset.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesOmset = false)
    }
  }
}
</script>

<style lang="scss" scoped>
</style>
