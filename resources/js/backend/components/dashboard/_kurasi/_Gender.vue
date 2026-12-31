<template>
  <div class="dashboard-gender">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="restroom"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="h5 mb-0 title">Jenis Kelamin</div>
        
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
      <div class="fasilitas-title mt-1"> {{ this.filterSelected }}</div>
      <chart
      :options="seriesGender"
      :init-options="initOptions"
      ref="seriesGender"
      :theme="theme"
      autoresize
      ></chart>
    </template>
  </div> <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataGender" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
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

import "@/vendor/echart/theme/westeros"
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
      filter:null,
      filterSelected:null,
      filterGender:null,
      seriesGender: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchDataGender(this.filterSelected)
   },
  methods: {
    async fetchDataGender(filterSelected) {

      if(filterSelected == null){
        this.filterGender = '2023'
      }else{
        this.filterGender = filterSelected
      }
      this.loading = true
      this.$http.get(
      route('admin.kurasi.peserta_by_gender_kurasi', {filter: this.filterGender})
      ).then(gender => {
        this.seriesGender = getGender(gender.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    exportDataGender() {

  window.location = this.$app.route('admin.kurasi.export_peserta_kurasi_gender', {filter: this.filterGender})
},
  }
  
 
}
</script>

<style lang="scss">
.gender {
  .echarts {
    width: auto;
    height: 480px;
    margin-top: -8%;
  }
}
</style>
