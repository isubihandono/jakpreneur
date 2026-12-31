<template>
  <div class="dashboard-kemasanplastik">
    <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-danger align-self-center">
          <i class="fe fe-bar-chart-2"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Kemasan Plastik</div>
        </div>
        
      </div>
    <div class="kemasanplastik d-flex flex-column mt-2">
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
      :options="seriesKemasanPlastik"
      :init-options="initOptions"
      ref="seriesKemasanPlastik"
      :theme="theme"
      autoresize
      ></chart>
    </template>
  </div>
  <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataKemasanPlastik" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
</div>
</template>

<script>
import ECharts from 'vue-echarts'

import "@/vendor/echart/theme/westeros"
import {getKemasanPlastik} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'KemasanPlastik',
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
      filterKemasanPlastik:null,
      seriesKemasanPlastik: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchKemasanPlastik(this.filterSelected)
  },
  methods: {
    async fetchKemasanPlastik(filterSelected) {
      if(filterSelected == null){
        this.filterKemasanPlastik= '2023'
      }else{
        this.filterKemasanPlastik = filterSelected
      }
      this.loading = true
      this.$http.get(
      route('admin.kurasi.kurasi_kemasan_plastik', {filter: this.filterKemasanPlastik})
      ).then(kemasanplastik => {
        this.seriesKemasanPlastik = getKemasanPlastik(kemasanplastik.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    exportDataKemasanPlastik() {

  window.location = this.$app.route('admin.kurasi.export_kemasan_plastik', {filter: this.filterKemasanPlastik})
},
  }
  
 
}
</script>

<style lang="scss">
.kemasanplastik {
  .echarts {
    width: auto;
    height: 440px;
    margin-top: -8%;
  }
}
</style>
