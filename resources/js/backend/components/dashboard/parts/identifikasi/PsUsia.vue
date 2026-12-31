<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <i class="fe fe-users"></i>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Pangsa Pasar Berdasarkan <br>Usia</div>
      </div>
      <div class="d-flex flex-row-reverse" style="height: 30px; margin-top: 8px;">
        <b-button
          variant="outline-primary"
          pill
          @click.prevent="exportData()"
          size="sm"
          v-b-tooltip.hover.left
          title="Export CSV"
        >
          <i class="fe fe-download"></i>
        </b-button>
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
          :options="psUsia"
          :init-options="initOptions"
          ref="psUsia"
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
import { getPsUsia } from '@/frontend/data/pkt'
import Loading from '@/backend/components/Loading'

export default {
  name: 'PangsaPasarUsia',
  components: {
    chart: ECharts,
    Loading
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      psUsia: {},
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
        .get(route('admin.dashboard-identifikasi.identifikasi_psusia'))
        .then(usia => {
          this.psUsia = getPsUsia(usia.data)
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },
    exportData(){
      window.location = this.$app.route('admin.dashboard-identifikasi.export-ps-usia', {
        exportData: true,
      })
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
