<template>
  <div class="dashboard-foodgrade">
    <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-danger align-self-center">
          <i class="fe fe-bar-chart-2"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Food Grade</div>
        </div>
       
      </div>
    <div class="foodgrade d-flex flex-column mt-2">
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
      :options="seriesFoodGrade"
      :init-options="initOptions"
      ref="seriesFoodGrade"
      :theme="theme"
      autoresize
      ></chart>
    </template>
  </div>
  <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataFoodGrade" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
</div>
</template>

<script>
import ECharts from 'vue-echarts'

import "@/vendor/echart/theme/westeros"
import {getFoodGrade} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'FoodGrade',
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
      filterFoodGrade:null,
      seriesFoodGrade: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchFoodGrade(this.filterSelected)
  },
  methods: {
    async fetchFoodGrade(filterSelected) {
      if(filterSelected == null){
        this.filterFoodGrade= '2023'
      }else{
        this.filterFoodGrade = filterSelected
      }
      this.loading = true
      this.$http.get(
      route('admin.kurasi.kurasi_food_grade', {filter: this.filterFoodGrade})
      ).then(foodgrade => {
        this.seriesFoodGrade = getFoodGrade(foodgrade.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    exportDataFoodGrade() {

  window.location = this.$app.route('admin.kurasi.export_food_grade', {filter: this.filterFoodGrade})
},
  }
  
 
}
</script>

<style lang="scss">
.foodgrade {
  .echarts {
    width: auto;
    height: 440px;
    margin-top: -8%;
  }
}
</style>
