<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="restroom"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Jenis Kelamin</div>
      </div>
      <div class="d-flex flex-row-reverse">
        <b-button variant="light" pill class="btn-more" @click.prevent="exportDataGender" v-b-tooltip.hover title="Export">
          <i class="fe fe-download"></i>
        </b-button>
      </div>
    </div>
    <div class="gender d-flex flex-column mt-2">
      <loading
      v-if="loading"
      :loading="loading"
      :counts="1"
      class="mt-n2"
      width="300"
      height="412"
      type="single-full2">
    </loading>
    <template v-else>
      <chart
      :options="seriesGender"
      :init-options="initOptions"
      ref="seriesGender"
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
import {getGender} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'Gender',
  components: {
    chart:ECharts,
    Loading
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      tahun: '2021',
      seriesGender: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchGender()
  },
  methods: {
    async fetchGender() {
      this.loading = true
      this.$http.get(
      route('admin.dashboard.peserta_by_genderv2')
      ).then(gender => {
        this.seriesGender = getGender(gender.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },

    exportDataGender() 
    {
      window.location = this.$app.route('admin.dashboard.export-peserta_by_genderv2')
    },
  }
}
</script>

<style lang="scss">
.gender {
  .echarts {
    width: auto;
    height: 380px;
    margin-top: -8%;
  }
}
</style>
