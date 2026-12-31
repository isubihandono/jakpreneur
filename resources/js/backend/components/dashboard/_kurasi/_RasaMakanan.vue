<template>
  <div class="dashboard-rasamakanan">
    <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-danger align-self-center">
          <i class="fe fe-bar-chart-2"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Rasa Makanan</div>
        </div>
        
      </div>
    <div class="rasamakanan d-flex flex-column mt-2">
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
      :options="seriesRasaMakanan"
      :init-options="initOptions"
      ref="seriesRasaMakanan"
      :theme="theme"
      autoresize
      ></chart>
    </template>
  </div>
  <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataRasaMakanan" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
</div>
</template>

<script>
import ECharts from 'vue-echarts'

import "@/vendor/echart/theme/westeros"
import {getRasamakanan} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'RasaMakanan',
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
      filterRasaMakanan:null,
      seriesRasaMakanan: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchRasaMakanan(this.filterSelected)
  },
  methods: {
    async fetchRasaMakanan(filterSelected) {
      if(filterSelected == null){
        this.filterRasaMakanan= '2023'
      }else{
        this.filterRasaMakanan = filterSelected
      }
      this.loading = true
      this.$http.get(
      route('admin.kurasi.kurasi_rasa_makanan', {filter: this.filterRasaMakanan})
      ).then(rasamakanan => {
        this.seriesRasaMakanan = getRasamakanan(rasamakanan.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    exportDataRasaMakanan() {

  window.location = this.$app.route('admin.kurasi.export_rasa_makanan', {filter: this.filterRasaMakanan})
},
  }
  
 
}
</script>

<style lang="scss">
.rasamakanan {
  .echarts {
    width: auto;
    height: 440px;
    margin-top: -8%;
  }
}
</style>
