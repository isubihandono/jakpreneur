<template>
  <div>
    <loading
      v-if="loading"
      :loading="loading"
      :counts="1"
      class="mt-n5"
      width="700"
      height="425"
      type="single-full2">
    </loading>
    <template v-else>
      <figure>
        <chart
          :options="series_data"
          :init-options="initOptions"
          ref="barTahapan"
          :theme="theme"
          autoresize
        ></chart>
      </figure>
    </template>
  </div>
</template>

<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/line'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'
import "@/vendor/echart/theme/walden"
import * as series from '@/frontend/data/eorder'
export default {
  name: 'OmsetChartEorder',
  components: {
    chart: ECharts,
    Loading: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/Loading'),
  },
  props: {
    tahun: {
      type: [Number,String],
      default: null
    },
  },
  data() {
    return {
      loading: false,
      series_data: {}, //omset
      initOptions: {
        renderer: 'canvas'
      },
      theme: 'walden',
    }
  },
  watch: {
    tahun(newVal) {
      this.fetchOmset()
    }
  },
  created() {
    this.fetchOmset()
  },
  methods: {
    async fetchOmset() {
      let vm = this
      vm.loading = true
      this.$http.get(
        route('admin.dashboard.indikator_keberhasilan_omset_eorder', {
          tahun: this.tahun
        })
      ).then(data => {
        vm.series_data = series.getOmsetEorder(this.tahun, data.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loading = false)
    }
  }
}
</script>

<style>

</style>
