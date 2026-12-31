<template>
  <div>
    <loading
      v-if="loadingSeriesOmset"
      :loading="loadingSeriesOmset"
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
          :options="series_omset"
          :init-options="initOptions"
          ref="lineOmset"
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
    name: 'OmsetIdentifikasi',
    components:{
      Loading,
      chart: ECharts,
    },
    props:{
      tahun: {
        type: Array,
        default: () => []
      },
      loading: {
        type: Boolean,
        default: false
      }
    },
    data(){
      return{
        loadingSeriesOmset: false,
        theme: 'infographic',
        initOptions: {
          renderer: 'canvas'
        },
        series_omset: {},
      }
    },
    watch: {
      tahun() {
        this.getSeriesOmset()
      }
    },
    created() {
      this.getSeriesOmset()
    },
    methods: {
      getSeriesOmset() {
        let vm = this
        let tahun = this.tahun

        this.loadingSeriesOmset = true
        this.$http.get(
          route('admin.dashboard-identifikasi.identifikasi_omset', {tahun:tahun})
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
