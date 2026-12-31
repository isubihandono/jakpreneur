<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-if="series_tenaga_kerja.length <= 0">
      <ErrorMessage
      message="Anda belum memiliki data tenaga kerja!"
      :font-size="20"
      image="/assets/jakpreneur/report.svg"
      :image-size="256"
      ></ErrorMessage>
    </div>
    <div v-else>
      <ve-loading :active="loadingSeriesTenagaKerja" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <figure>
        <chart
        :options="series_tenaga_kerja"
        :init-options="initOptions"
        ref="lineTenagaKerja"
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
    if(!_.isEmpty(this.tahun)) {
      this.getSeriesTenagaKerja()
    }
  },
  methods: {
    getSeriesTenagaKerja() {
      let vm = this
      let tahun = this.tahun
      let owner_nik = this.owner_nik

      this.loadingSeriesTenagaKerja = true
      this.$http.get(
      route('admin.dashboard.tenaga-kerja-chart', {
        tahun:tahun,
        owner_nik:owner_nik
      })
      ).then(tenaga_kerja => {
        vm.series_tenaga_kerja = series.getTenagaKerja(tahun,tenaga_kerja.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesTenagaKerja = false)
    }
  }
}
</script>

<style lang="scss" scoped>
</style>
