<template>
  <div class="dashboard-rating">
    <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-danger align-self-center">
          <i class="fe fe-bar-chart-2"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Rating Kurasi</div>
        </div>
        
      </div>
    <div class="rating d-flex flex-column mt-2">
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
      :options="seriesRating"
      :init-options="initOptions"
      ref="seriesRating"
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
import {getRating} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'RatingKurasi',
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
      filterRating:null,
      seriesRating: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchRating(this.filterSelected)
  },
  methods: {
    async fetchRating(filterSelected) {
      if(filterSelected == null){
        this.filterRating= '2023'
      }else{
        this.filterRating = filterSelected
      }
      this.loading = true
      this.$http.get(
      route('admin.kurasi.kurasi_rating', {filter: this.filterRating})
      ).then(rating => {
        this.seriesRating = getRating(rating.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },

    exportDataRamahLingkungan()
     {
    window.location = this.$app.route('admin.kurasi.export-ramah-lingkungan', {filter: this.filterRating})
      },
  }
  
 
}
</script>

<style lang="scss">
.rating {
  .echarts {
    width: auto;
    height: 440px;
    margin-top: -8%;
  }
}
</style>
