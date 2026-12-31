<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <i class="fe fe-home"></i>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Peserta Yang Sudah Menjual Dikios BUMD</div>
      </div>
    </div>
    <div class="tahun-bergabung d-flex flex-column mt-2">
      <loading
        v-if="loading"
        :loading="loading"
        :counts="1"
        class="mt-n2"
        width="300"
        height="412"
        type="single-full2"
      >
      </loading>
      <template v-else>
        <chart
          :options="dataKios"
          :init-options="initOptions"
          ref="dataKios"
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
import { PiePangsaPasar } from '@/frontend/data/pkt'
import Loading from '@/backend/components/Loading'

export default {
  name: 'KiosBUMD',
  components: {
    chart: ECharts,
    Loading
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      dataKios: {},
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
        .get(route('admin.dashboard-identifikasi.identifikasi_pskios_bumd'))
        .then(data => {
          this.dataKios = PiePangsaPasar(data.data)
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
.tahun-bergabung {
  .echarts {
    width: auto;
    height: 380px;
    margin-top: -8%;
  }
}
</style>
