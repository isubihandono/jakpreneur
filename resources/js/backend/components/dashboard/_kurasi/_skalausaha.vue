<template>
    <div class="dashboard-skalausaha">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <fa-icon icon="user"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Skala Usaha</div>
                    
        </div>
        
       
              </div>
      <div class="skalausaha d-flex flex-column mt-2">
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
        :options="seriesSkalaUsaha"
        :init-options="initOptions"
        ref="seriesSkalaUsaha"
        :theme="theme"
        autoresize
        ></chart>
      </template>
    </div><div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataBySkalaUsaha" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
       </div>
  </div>
  </template>
  
  <script>
  import ECharts from 'vue-echarts'
  
  import "@/vendor/echart/theme/westeros"
  import {GetSkalaUsaha} from '@/frontend/data/jakpreneur';
  import Loading from "@/backend/components/Loading"
  
  export default {
    name: 'Skalausaha',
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
      filterSkalaUsaha:null,
        seriesSkalaUsaha: {},
        initOptions: {
          renderer: 'canvas',
        },
      }
    },
    created() {
      this.fetchDataSkalaUsaha(this.filterSelected)
    },
    methods:
     {
     
      async fetchDataSkalaUsaha(filterSelected) {
        
        if(filterSelected == null){
        this.filterSkalaUsaha = '2023'
      }else{
        this.filterSkalaUsaha = filterSelected
      }
        this.loading = true
        this.$http.get(
        route('admin.kurasi.kurasi_skala_usaha', {filter: this.filterSkalaUsaha})
        ).then(skalausaha => {
          this.seriesSkalaUsaha = GetSkalaUsaha(skalausaha.data)
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      },

      exportDataBySkalaUsaha() 
    {
      window.location = this.$app.route('admin.kurasi.export_skala_usaha', {filter: this.filterSkalaUsaha})
    },
    
      }
    
   
  }
  </script>
  
  <style lang="scss">
  .skalausaha {
    .echarts {
      width: auto;
      height: 380px;
      margin-top: -8%;
    }
  }
  </style>
  