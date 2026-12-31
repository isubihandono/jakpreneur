<template>
    <div class="dashboard-pemilikusaha">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <fa-icon icon="restroom"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Kehadiran pada saat kurasi</div>
          
        </div>
        <div class="d-flex flex-row-reverse">
                 
                </div>
       </div>
      <div class="pemilikusaha d-flex flex-column mt-2">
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
        :options="seriesPemilikUsaha"
        :init-options="initOptions"
        ref="seriesPemilikUsaha"
        :theme="theme"
        autoresize
        ></chart>
      </template>
    </div><div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataByPemilikUsaha" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
  </div>
  </template>
  
  <script>
  import ECharts from 'vue-echarts'
  
  import "@/vendor/echart/theme/westeros"
  import {getPemilikUsaha} from '@/frontend/data/jakpreneur';
  import Loading from "@/backend/components/Loading"
  
  export default {
    name: 'PemilikUsaha',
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
      filterPemilikUsaha:null,
        seriesPemilikUsaha: {},
        initOptions: {
          renderer: 'canvas',
        },
      }
    },
    created() {
      this.fetchDataPemilikUsaha(this.filterSelected)
    },
    methods:
     {
     
      async fetchDataPemilikUsaha(filterSelected) {
        
        if(filterSelected == null){
        this.filterPemilikUsaha = '2023'
      }else{
        this.filterPemilikUsaha = filterSelected
      }
        this.loading = true
        this.$http.get(
        route('admin.kurasi.kurasi_pemilik_usaha', {filter: this.filterPemilikUsaha})
        ).then(pemilikusaha => {
          this.seriesPemilikUsaha = getPemilikUsaha(pemilikusaha.data)
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      },

      exportDataByPemilikUsaha() 
    {
      window.location = this.$app.route('admin.kurasi.export_pemilik_usaha', {filter: this.filterPemilikUsaha})
    },
    }
    
   
  }
  </script>
  
  <style lang="scss">
  .pemilikusaha {
    .echarts {
      width: auto;
      height: 380px;
      margin-top: -8%;
    }
  }
  </style>
  