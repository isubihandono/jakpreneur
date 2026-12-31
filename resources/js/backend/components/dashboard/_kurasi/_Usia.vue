<template>
    <div class="dashboard-usia">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <fa-icon icon="user"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Usia</div>
                   
        </div>
        
       
       
              </div>
      <div class="usia d-flex flex-column mt-2">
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
        :options="seriesUsia"
        :init-options="initOptions"
        ref="seriesUsia"
        :theme="theme"
        autoresize
        ></chart>
      </template>
    </div> <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataByUsiaKurasi" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
       </div>
  </div>
  </template>
  
  <script>
  import ECharts from 'vue-echarts'
  
  import "@/vendor/echart/theme/westeros"
  import {GetUsia} from '@/frontend/data/jakpreneur';
  import Loading from "@/backend/components/Loading"
  
  export default {
    name: 'Usia',
    components: {
      chart:ECharts,
      Loading
    },
    data() {
      return {
        loading: false,
        theme: 'westeros',
        tahun: '2021',
        filter:null,
      filterSelected:null,
      filterUsia:null,
        seriesUsia: {},
        initOptions: {
          renderer: 'canvas',
        },
      }
    },
    created() {
      this.fetchDataUsia(this.filterSelected)
    },
    methods:
     {
     
      async fetchDataUsia(filterSelected) {
        
        if(filterSelected == null){
        this.filterUsia = '2023'
      }else{
        this.filterUsia = filterSelected
      }
        this.loading = true
        this.$http.get(
        route('admin.kurasi.peserta_by_usia_kurasi', {filter: this.filterUsia})
        ).then(usia => {
          this.seriesUsia = GetUsia(usia.data)
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      },

      exportDataByUsiaKurasi() {
  
    window.location = this.$app.route('admin.kurasi.export_peserta_kurasi_usia', {filter: this.filterUsia})
  },
    }
    
   
  }
  </script>
  
  <style lang="scss">
  .usia {
    .echarts {
      width: auto;
      height: 480px;
      margin-top: -8%;
    }
  }
  </style>
  