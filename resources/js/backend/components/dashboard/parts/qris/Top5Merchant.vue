<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon sm text-info align-self-center">
        <fa-icon icon="sort-numeric-up"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="title">Top 5 Merchant</div>
      </div>

      <!-- start colom for filter -->
      <b-col >

          <div class="d-flex align-items-center">
            <div class="mr-3 small">
              Filter Tahun :
            </div>

            <b-form-select
              v-model="filterYear"
              :options="filters"
              value-field="value"
              class="w-25"
              text-field="name"
            ></b-form-select>

          </div>
          <div class="d-flex align-items-center">
           
          </div>
          

      </b-col>
      <b-col align-content-right>
        <b-dropdown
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
        <b-dropdown-item-button @click.prevent="exportData">
            <i class="jakpreneur-color fe fe-download"></i> <small>Export</small>
        </b-dropdown-item-button>
        </b-dropdown>
      </b-col>
      <!-- end for colom filter -->
    </div>
    <div class="gender d-flex flex-column mt-4">
      <template>
        <b-table bordered :items="items" :fields="fields">
          <template slot="nm_status" slo lgt-scope="row">
            <span>Belum Proses</span>
          </template></b-table
        >
      </template>
    </div>
  </div>
</template>

<script>
import enc from '@/backend/mixins/enc'

export default {
  name: 'Umur',
  components: {
    Loading: () => import('@/backend/components/Loading.vue')
  },
  props: {
    routeUrl: {
      type: String,
      default: null,
      required: true
    },
  },
  mixins: [enc],
  data() {
    return {
      loading: false,
      visibleRows: null,
      filters: [],
      filterYear : null,
      confirmExport: false,
      exportYear: null,
      exportType: null,
      exportUrl: null,
      optYear: null,
      tahun: null,
      fields: [
        {
          key: 'Nama-Merchant',
          label: 'Nama Merchant',
          class: 'text-left'
        },
        {
          key: 'Jumlah-Amount',
          label: 'Jumlah',
          class: 'text-right'
        }
      ],
      items: []
    }
  },
  watch: {
    filterYear: {
      handler(data){
        this.onFiltersMonth(data);
        this.fetchData(true)
      }
    }
  },
  created() {
    this.getFilters()
    this.fetchData()

  },
  methods: {
    onFiltersMonth(data){
      this.filtersMonth = data
    },

    async getFilters() {
      let { data } = await this.$http.get(this.$app.route(`admin.filters`))
     // let { data } = await this.$http.get(this.$app.route(`admin.dashboard.transaction_years`))

      //console.log('data', data)
      this.filter = data
      let cy = _.filter(data).map((v) => v.value)
      this.filters = cy
      this.filters.unshift({
        'name' : 'Semua Tahun',
        'value' : 'all'
      })
      //console.log(this.filters)
    },

    async fetchData() {
      let vm = this
      this.loading = true

      let year = this.filtersMonth

      this.$http
        .get(
            route(this.routeUrl, {year:year})
        )
        .then(items => {
          vm.items = items.data
        })
        .catch(error => {
          this.$app.error(error)
        })
        .finally(() => (this.loading = false))
    },
    async exportData() {
      let tahun = 'All';
      if(this.filtersMonth){
        tahun = this.filtersMonth
      }else{
        tahun = 'All'
      }
      window.location = this.$app.route('admin.dashboard.export_top5_merchant',tahun)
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
