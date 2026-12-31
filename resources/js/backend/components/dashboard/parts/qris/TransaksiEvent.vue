<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <i class="fe fe-shopping-bag"></i>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Jumlah Transaksi Qris Di Event Bazzar</div>
      </div>
    </div>
    <div class="study d-flex flex-column justify-content-center mt-2 pt-4">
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
      <template>
        <chart
          :options="seriesEducation"
          :init-options="initOptions"
          ref="seriesEducation"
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
import { getTransaksiEvent } from '@/frontend/data/jakpreneur'
import Loading from '@/backend/components/Loading'

export default {
  name: 'Education',
  components: {
    chart: ECharts,
    Loading
  },
  props: {
    type: {
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      tahun: '2021',
      seriesEducation: {},
      initOptions: {
        renderer: 'canvas'
      }
    }
  },
  created() {
    this.fetchEducation()
  },
  methods: {
    async fetchEducation() {
      this.$http
        .get(route('admin.dashboard.peserta_transaksi_event_chart'))
        .then(education => {
          this.seriesEducation = getTransaksiEvent(education.data)
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
      this.loading = true
    },
    exportData() {
      window.location = this.$app.route(
        'admin.dashboard-identifikasi.export-pendidikan',
        {
          exportData: true
        }
      )
    }
  }
}
</script>

<style lang="scss">
.study {
  .echarts {
    width: auto;
    height: 380px;
    margin-top: -6%;
  }
}
</style>
