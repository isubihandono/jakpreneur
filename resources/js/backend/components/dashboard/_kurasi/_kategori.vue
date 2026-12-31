<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="h5 mb-0 title">Legadalitas Usaha</div>
      </div>
      
      
      <!-- start colom for filter -->
      <div class="d-flex flex-row-reverse">
        <b-button variant="light" pill class="btn-more" @click.prevent="exportDataLegalitasUsaha" v-b-tooltip.hover title="Export">
          <i class="fe fe-download"></i>
        </b-button>
      </div>
      
    </div>
    <div class="gender d-flex flex-column mt-4">
      <loading
      v-if="loading"
      :loading="loading"
      :counts="8"
      width="400"
      height="295"
      type="dashboard-wilayah"
      >
      
    </loading>
    <template>
      <table class="table table-bordered table-responsive" style="width:100%">
        <tr>
          <th>Name</th>
          <th>Kategori</th>
          <th>Jumlah</th>
          <th>Eligible</th>
          <th>Total</th>
        </tr>
        <!-- <tr v-for="item in items" :key="item.id">
          <th>{{ item.rating }}</th>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr> -->

        <tr>
          <th rowspan="2">B</th>
          <td>Food</td>
          <td>1</td>
          <td></td>
          <td>13</td>
        </tr>
        
        <tr>
          <td>Craft</td>
          <td>0</td>
          <td></td>
          <td>17</td>
        </tr>
        
        <tr>
          <th rowspan="2">C</th>
          <td>Food</td>
          <td>1</td>
          <td></td>
          <td>13</td>
        </tr>
        
        <tr>
          <td>Craft</td>
          <td>0</td>
          <td></td>
          <td>17</td>
        </tr>
        
        <tr>
          <th rowspan="2">D</th>
          <td>Food</td>
          <td>1</td>
          <td></td>
          <td>13</td>
        </tr>
        
        <tr>
          <td>Craft</td>
          <td>0</td>
          <td></td>
          <td>17</td>
        </tr>
        
        
      </table>
      <!-- <table class="table table-bordered table-responsive">
        <thead>
          <tr>
            <th>Rating</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Eligible</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in items" :key="item.id">
            <td>{{ item.rating }}</td>
            <td>{{ item.datas }}</td>
            <td>{{ item.jumlah }}</td>
            <td>{{ item.eligible }}</td>
            <td>{{ item.total }}</td>
          </tr>
        </tbody>
      </table> -->
    </template>
  </div>
</div>
</template>

<script>
import moment from 'moment'
import enc from '@/backend/mixins/enc'

export default {
  name: 'Umur',
  components: {
    Loading: () => import('@/backend/components/Loading.vue')
  },
  props: {
    tahun: {
      type: [Number, String],
      default: null
    }
  },
  mixins: [enc],
  data() {
    return {
      loading: false,
      filters: [],
      filterYears : null,
      // tahun: null,
      fields: [
      {
        key: 'rating',
        label: 'Rating',
        class: 'text-left'
      },
      {
        key: 'kategori',
        label: 'Kategori',
        class: 'text-center'
      },
      {
        key: 'jumlah',
        label: 'Jumlah',
        class: 'text-right'
      },
      {
        key: 'eligible',
        label: 'Eligible',
        class: 'text-right'
      },
      {
        key: 'total',
        label: 'Total',
        class: 'text-right'
      }
      ],
      items: []
    }
  },
  watch: {
    filterYears: {
      handler(data){
        this.onFiltersYer(data);
        this.fetchData(true)
      }
    }
  },
  created() {
    this.getFilters()
    this.fetchData()
  },
  methods: {
    onFiltersYer(data){
      this.filtersYer = data
    },
    
    async getFilters() {
      let { data } = await this.$http.get(this.$app.route(`admin.filters`))
      // let { data } = await this.$http.get(this.$app.route(`admin.dashboard.transaction_years`))
      
      this.filter = data
      let cy = _.filter(data).map((v) => v.value)
      this.filters = cy
      this.filters.unshift({
        'name' : 'Semua Tahun',
        'value' : 'all'
      })
      
    },
    async fetchData() {
      let vm = this
      this.loading = true
      let tahun = 'all';
      if(this.filtersYer){
        tahun = this.filtersYer
      }else{
        tahun = 'all'
      }
      
      this.$http
      .get(route('admin.kurasi.kriteria-kategori'))
      .then(data => {
        this.items = data.data
        // console.log(this.items)
      })
      .catch(error => {
        this.$app.error(error)
      })
      .finally(() => (this.loading = false))
    },
    async exportData1() {
      let tahun = 'all';
      if(this.filtersYer){
        tahun = this.filtersYer
      }else{
        tahun = 'all'
      }
      window.location = this.$app.route('admin.dashboard.export_top5_event', {year:tahun})
    },
  }
}
</script>

<style lang="scss">
.w-25 {
  width: 25%;
}

.centering-label {
  position: relative;
  top: -22px;
}
</style>
