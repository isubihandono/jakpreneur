<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sitemap"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Peserta Kurasi binaan</div>
      </div>
      <div class="d-flex flex-row-reverse" v-if="type == 'dashboard_identifikasi'">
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
    <div class="study d-flex flex-column justify-content-center mt-2 pt-4">
      <loading
        v-if="loading"
        :loading="loading"
        :counts="1"
        class="mt-n5"
        width="700"
        height="525"
        type="single-full2">
      </loading>
      <template v-else>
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

import "@/vendor/echart/theme/walden"
import {getPendidikan} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'Education',
  components: {
    chart:ECharts,
    Loading
  },
  props:{
    type: {
      type: String,
      default: null
    },
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      tahun: '2021',
      seriesEducation: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchEducation()
  },
   methods: {
    async fetchEducation() {
      this.loading = true
      if (this.type == 'dashboard_general') {
        this.$http.get(
          route('admin.kurasi.peserta_kurasi_pendidikan')
        ).then(education => {
          this.seriesEducation = getPendidikan(education.data)
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      }
      if (this.type == 'dashboard_identifikasi') {
        this.$http.get(
          route('admin.dashboard-identifikasi.identifikasi_by_pendidikan')
        ).then(education => {
          this.seriesEducation = getPendidikan(education.data)
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      }
    },
    exportData(){
      window.location = this.$app.route('admin.dashboard-identifikasi.export-pendidikan', {
        exportData: true,
      })
    }
  }
}
</script>

<style lang="scss">
.study {
  .echarts {
    width: auto;
    height: 420px;
    margin-top: -6%;
  }
}
</style>
