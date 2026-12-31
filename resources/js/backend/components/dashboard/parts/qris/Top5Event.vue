<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Top 5 Event</div>
      </div>

      <!-- start colom for filter -->
      <b-col lg="5" >

        <div class="d-flex align-items-center">
          <div class="mr-3 small">
            Filter Tahun :
          </div>

          <b-form-select
          v-model="filterYears"
          :options="filters"
          value-field="value"
          class="w-25"
          text-field="name"
          ></b-form-select>

        </div>

      </b-col>

      <b-col lg="2" md="2" sm="2">
        <template
        size="sm"
        class="mt-n1 mb-0"
        right no-caret
        variant="link"
        toggle-class="text-decoration-none"
        v-if="!$app.user.is_admin_bpk"
        >
        <template slot="text">
          <i class="fe fe-more-vertical"></i>
        </template>
        <b-button @click.prevent="exportData1">
          <i class="fe fe-download"></i> <small>Export</small>
        </b-button>
      </template>
    </b-col>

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
  <template v-else>
    <b-table bordered :items="items" :fields="fields">
      <template slot="nm_status" slot-scope="row">
        <span>Belum Proses</span>
      </template>
    </b-table>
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
        key: 'nama_event',
        label: 'Nama Event',
        class: 'text-left'
      },
      {
        key: 'nama_penyelenggara',
        label: 'Nama Penyelenggara',
        class: 'text-left'
      },
      {
        key: 'periode_event',
        label: 'Periode Event',
        class: 'text-center'
      },
      {
        key: 'jml_trx',
        label: 'Jml Trx',
        class: 'text-right'
      },
      {
        key: 'nominal_trans',
        label: 'Jml Nominal',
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
      .get(route('admin.dashboard.statistik_top5_event', {year:tahun}))
      .then(data => {
        this.items = data.data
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
