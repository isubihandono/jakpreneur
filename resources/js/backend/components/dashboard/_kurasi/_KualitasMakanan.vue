<template>
  <div class="dashboard-kualitasmakanan">
    <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-danger align-self-center">
          <i class="fe fe-bar-chart-2"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Kualitas Makanan (Food)</div>
        </div>
       
      </div>
    <div class="kualitasmakanan d-flex flex-column mt-2">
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
      :options="seriesKualitasMakanan"
      :init-options="initOptions"
      ref="seriesKualitasMakanan"
      :theme="theme"
      autoresize
      ></chart>
    </template>
  </div>
  <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataRamahLingkungan" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
</div>
</template>

<script>
import ECharts from 'vue-echarts'

import "@/vendor/echart/theme/westeros"
import {getKualitasmakanan} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'KualitasMakanan',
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
      filterKualitasMakanan:null,
      seriesKualitasMakanan: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchKualitasMakanan(this.filterSelected)
  },
  methods: {
    async fetchKualitasMakanan(filterSelected) {
      if(filterSelected == null){
        this.filterKualitasMakanan= '2023'
      }else{
        this.filterKualitasMakanan = filterSelected
      }
      this.loading = true
      this.$http.get(
      route('admin.kurasi.kualitas_makanan', {filter: this.filterKualitasMakanan})
      ).then(kualitasmakanan => {
        this.seriesKualitasMakanan = getKualitasmakanan(kualitasmakanan.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    exportDataRamahLingkungan() {

  window.location = this.$app.route('admin.kurasi.export_kualitas_makanan', {filter: this.filterKualitasMakanan})
}
  }
  
 
}
</script>

<style lang="scss">
.kualitasmakanan {
  .echarts {
    width: auto;
    height: 440px;
    margin-top: -8%;
  }
}
</style>
