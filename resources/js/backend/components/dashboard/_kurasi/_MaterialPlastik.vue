<template>
    <div class="dashboard-gender">
      <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-info align-self-center">
          <fa-icon icon="restroom"></fa-icon>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="title">Apakah Menggunakan Material Plastik</div>
        </div>
        <div class="d-flex flex-row-reverse">
                  <b-dropdown size="sm" class="mt-n1 mb-0" right no-caret variant="link" toggle-class="text-decoration-none">
                    <template slot="text">
                      <span v-b-tooltip.hover title="Export">
                        <i class="fe fe-more-vertical"></i>
                      </span>
                    </template>
                    <b-dropdown-item-button @click.prevent="exportDataByGenderKurasi">
                      <span>
                        <i class="fe fe-download"></i> Export Peserta
                      </span>
                    </b-dropdown-item-button>
                  </b-dropdown>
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
        <chart
        :options="seriesGender"
        :init-options="initOptions"
        ref="seriesGender"
        :theme="theme"
        autoresize
        ></chart>
      </template>
    </div>
  </div>
  </template>
  
  <script>
  import ECharts from 'vue-echarts'
  
  import "@/vendor/echart/theme/westeros"
  import {getMaterialPlastik} from '@/frontend/data/jakpreneur';
  import Loading from "@/backend/components/Loading"
  
  export default {
    name: 'Materialplastik',
    components: {
      chart:ECharts,
      Loading
    },
    data() {
      return {
        loading: false,
        theme: 'walden',
        tahun: '2021',
        seriesGender: {},
        initOptions: {
          renderer: 'canvas',
        },
      }
    },
    created() {
      this.fetchPlastik()
    },
    methods: {
      async fetchPlastik() {
        this.loading = true
        this.$http.get(
        route('admin.kurasi.kurasi_by_material_plastik')
        ).then(gender => {
          this.seriesGender = getMaterialPlastik(gender.data)
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      },
      exportDataByGenderKurasi() {
  
    window.location = this.$app.route('admin.kurasi.by-peserta-kurasi', {filter: 'all'})
  }
    }
    
   
  }
  </script>
  
  <style lang="scss">
  .gender {
    .echarts {
      width: auto;
      height: 380px;
      margin-top: -8%;
    }
  }
  </style>
  