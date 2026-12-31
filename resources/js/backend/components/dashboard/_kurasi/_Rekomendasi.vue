<template>
  <div class="dashboard-rekomendasi">
    <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-danger align-self-center">
          <i class="fe fe-bar-chart-2"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Rekomendasi</div>
        </div>
        
      </div>
    <div class="rekomendasi d-flex flex-column mt-2">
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
      <div class="fasilitas-title mt-1"> {{ this.filterSelected }}</div>
      <chart
      :options="seriesRekomendasi"
      :init-options="initOptions"
      ref="seriesRekomendasi"
      :theme="theme"
      autoresize
      ></chart>
    </template>
  </div><div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataRamahLingkungan" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
</div>
</template>

<script>
import ECharts from 'vue-echarts'

import "@/vendor/echart/theme/westeros"
import {getRekomendasi} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'Rekomendasi',
  components: {
    chart:ECharts,
    Loading
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      tahun: '2021',
      filter:null,
      filterSelected:null,
      filterRekomendasi:null,
      seriesRekomendasi: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchRekomendasi(this.filterSelected)
  },
  methods: {
    async fetchRekomendasi(filterSelected) {
      if(filterSelected == null){
        this.filterRekomendasi= '2023'
      }else{
        this.filterRekomendasi = filterSelected
      }
      this.loading = true
      this.$http.get(
      route('admin.kurasi.kurasi_rekomendasi', {filter: this.filterRekomendasi})
      ).then(rekomendasi => {
        this.seriesRekomendasi = getRekomendasi(rekomendasi.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },

    exportDataRamahLingkungan()
     {
    window.location = this.$app.route('admin.kurasi.export-ramah-lingkungan', {filter: this.filterRekomendasi})
      },
  }
  
 
}
</script>

<style lang="scss">
.rekomendasi {
  .echarts {
    width: auto;
    height: 440px;
    margin-top: -8%;
  }
}
</style>
