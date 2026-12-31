<template>
  <div>
    <loading
      v-if="loadingSeriesTenagaKerja"
      :loading="loadingSeriesTenagaKerja"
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
          :options="series_tenaga_kerja"
          :init-options="initOptions"
          ref="lineTenagaKerja"
          :theme="theme"
          autoresize
        ></chart>
      </figure>
    </template>
  </div>
</template>


<script>
import Loading from "@/backend/components/Loading"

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
  name: 'TenagaKerjaIdentifikasi',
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
      loadingSeriesTenagaKerja: false,
      series_tenaga_kerja: {},
    }
  },
  watch: {
    tahun() {
      this.getSeriesTenagaKerja()
    }
  },
  created() {
    this.getSeriesTenagaKerja()
  },
  methods: {
    getSeriesTenagaKerja() {
      let vm = this
      let tahun = this.tahun
      this.loadingSeriesTenagaKerja = true
      this.$http
        .get(route('admin.dashboard-identifikasi.identifikasi_tenaga_kerja', { tahun: tahun }))
        .then(tenaga_kerja => {
          vm.series_tenaga_kerja = series.getTenagaKerja(
            tahun,
            tenaga_kerja.data
          )
        })
        .catch(error => {
          vm.$app.error(error)
        })
        .finally(() => (vm.loadingSeriesTenagaKerja = false))
    }
  }
}
</script>

<style lang="scss" scoped></style>
