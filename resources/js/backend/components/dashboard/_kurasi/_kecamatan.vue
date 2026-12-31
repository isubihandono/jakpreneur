<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
        <div class="dashb-icon sm text-danger align-self-center">
          <i class="fe fe-bar-chart-2"></i>
        </div>
        <div class="pl-3 align-self-center flex-grow-1">
          <div class="h5 mb-0 title">Persebaran Kurasi Jakpreneur Per Kecamatan</div>
        </div>
        <div class="d-flex flex-row-reverse">
                <b-button variant="light" pill class="btn-more" @click.prevent="exportDataKecamatan" v-b-tooltip.hover title="Export">
                  <i class="fe fe-download"></i>
                </b-button>
              </div>
      </div>
    <div class="place d-flex flex-column justify-content-center mt-2 pt-4">
      <loading
        v-if="loading"
        :loading="loading"
        :counts="1"
        class="mt-n5"
        width="700"
        height="525"
        type="single-full2">
      </loading>
      <template v-else>
        <div class="fasilitas-title mt-1"> {{ this.filterSelected }}</div>
        <chart
          :options="seriesPlace"
          :init-options="initOptions"
          ref="seriesPlace"
          :theme="theme"
          autoresize
        ></chart>
      </template>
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

import "@/vendor/echart/theme/walden"
import {getPlace} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: 'Wilayah',
  components: {
    chart:ECharts,
    Loading
  },
  props:{
    type: {
      type: String,
      default: null
    },
  },
  data() {
    return {
      loading: false,
      theme: 'walden',
      tahun: '2021',
      filter:null,
      filterSelected:null,
      filterPlace:null,
      seriesPlace: {},
      initOptions: {
        renderer: 'canvas',
      },
    }
  },
  created() {
    this.fetchDataPlace(this.filterSelected)
  },
   methods: {
    async fetchDataPlace(filterSelected) {
      if(filterSelected == null){
        this.filterPlace = '2023'
      }else{
        this.filterPlace = filterSelected
      }
      this.loading = true
      
        this.$http.get(
          route('admin.kurasi.peserta_kurasi_kecamatan', {filter: this.filterPlace})
        ).then(place => {
          this.seriesPlace = getPlace(place.data)
        }).catch(error => {
          this.$app.error(error)
        }).finally(()=> this.loading = false)
      
     },
    exportDataKecamatan(){
      window.location = this.$app.route('admin.kurasi.export_peserta_kurasi_place',  {filter: this.filterPlace})
    }
  }
}
</script>

<style lang="scss">
.place {
  .echarts {
    width: auto;
    height: 450px;
    margin-top: -3%;
  }
}
</style>
