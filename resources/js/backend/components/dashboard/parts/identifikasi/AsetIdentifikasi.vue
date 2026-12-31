<template>
  <div>
    <loading
      v-if="loadingSeriesAset"
      :loading="loadingSeriesAset"
      :counts="1"
      class="mt-n2"
      width="700"
      height="300"
      type="single-full2"
    >
    </loading>
    <template v-else>
      <figure>
        <chart
          :options="series_aset"
          :init-options="initOptions"
          ref="lineAset"
          :theme="theme"
          autoresize
        ></chart>
      </figure>
    </template>
  </div>
</template>

<script>
import Loading from '@/backend/components/Loading'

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
  name: 'AsetIdentifikasi',
  components: {
    Loading,
    chart: ECharts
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
    this.getSeriesAset()
  },
  methods: {
    getSeriesAset() {
      let vm = this
      let tahun = this.tahun
      this.loadingSeriesAset = true
      this.$http
        .get(route('admin.dashboard-identifikasi.identifikasi_aset', { tahun: tahun }))
        .then(aset => {
          vm.series_aset = series.getAset(tahun, aset.data)
        })
        .catch(error => {
          vm.$app.error(error)
        })
        .finally(() => (vm.loadingSeriesAset = false))
    }
  }
}
</script>

<style lang="scss" scoped></style>
