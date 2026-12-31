<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="graduation-cap"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Peralatan Utama Yang Digunakan Dalam Menjalankan Usaha</div>
      </div>
    </div>
    <div class="d-flex flex-column justify-content-center mt-2 pt-4">
      <loading
        v-if="loading"
        :loading="loading"
        :counts="1"
        class="mt-n5"
        width="700"
        height="425"
        type="single-full2"
      >
      </loading>
      <template v-else>
        <chart
          :options="peralatanUsaha"
          :init-options="initOptions"
          ref="peralatanUsaha"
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

import '@/vendor/echart/theme/walden'
import { getPeralatanUsaha } from '@/frontend/data/pkt'
import Loading from '@/backend/components/Loading'

export default {
  name: 'Education',
  components: {
    chart: ECharts,
    Loading
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      tahun: '2021',
      peralatanUsaha: {},
      initOptions: {
        renderer: 'canvas'
      }
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
        this.$http
          .get(route('admin.dashboard-identifikasi.identifikasi_peralatan_usaha'))
          .then(data => {
            this.peralatanUsaha = getPeralatanUsaha(data.data)
          })
          .catch(error => {
            this.$app.error(error)
          })
          .finally(() => (this.loading = false))
    }
  }
}
</script>

<style lang="scss">
</style>
