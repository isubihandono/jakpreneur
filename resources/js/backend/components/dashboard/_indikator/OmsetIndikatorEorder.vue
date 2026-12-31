<template>
  <b-card>
    <div class="text-center">
      <h5>Peserta Jakpreneur di E-Order</h5>
    </div>
    <b-tabs id="tabs-omset-indikator-eorder" content-class="mt-3">
      <!-- <b-tab active>
        <template slot="title">
          <i class="fe fe-bar-chart-2"></i> Chart
        </template>
        <omset-chart-eorder :tahun="tahun"></omset-chart-eorder>
      </b-tab> -->
      <b-tab title="Indikator" class="classification m-0">
        <div class="tab-actions">
          <div class="filter d-flex align-items-center">
            <b-row>
              <b-col lg="7" md="12" sm="12">
                <b-form-checkbox-group
                  v-model="selectedFilters"
                  :options="filter"
                  value-field="value"
                  text-field="name"
                  :disabled="loadingIndikator"
                ></b-form-checkbox-group>
              </b-col>
            </b-row>
          </div>
        </div>

        <b-tabs
          content-class="mt-3"
          align="left"
          class="mt-5 dshbrd-indikator"
          pills
          lazy
        >
          <statistic-chart
            :loading="loadingIndikator"
            :tahun="selectedFilters"
          ></statistic-chart>
        </b-tabs>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-list"></i> Transaksi Peserta
        </template>
        <div class="d-flex flex-row-reverse">
          <b-dropdown
            size="sm"
            class="mt-n1 mb-0"
            right
            no-caret
            variant="link"
            toggle-class="text-decoration-none"
          >
            <template slot="text">
              <span v-b-tooltip.hover title="Export">
                <i class="fe fe-more-vertical"></i>
              </span>
            </template>
            <b-dropdown-item-button
              @click.prevent="exportDataTransaksiBySkpdTahun"
            >
              <span> <i class="fe fe-download"></i> Export Data </span>
            </b-dropdown-item-button>
          </b-dropdown>
        </div>
        <omset-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-peserta-omset-eorder-perbulan"
          :can-export="true"
          :filter-number="true"
        ></omset-table>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Nilai Omset
        </template>

        <div class="d-flex flex-row-reverse">
          <b-dropdown
            size="sm"
            class="mt-n1 mb-0"
            right
            no-caret
            variant="link"
            toggle-class="text-decoration-none"
          >
            <template slot="text">
              <span v-b-tooltip.hover title="Export">
                <i class="fe fe-more-vertical"></i>
              </span>
            </template>
            <b-dropdown-item-button @click.prevent="exportDataOmsetBySkpdTahun">
              <span> <i class="fe fe-download"></i> Export Data </span>
            </b-dropdown-item-button>
          </b-dropdown>
        </div>

        <omset-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-nilai-omset-eorder-perbulan"
          :filter-number="true"
        ></omset-table>
      </b-tab>
    </b-tabs>
  </b-card>
</template>

<script>
import StatisticChart from '@/backend/components/dashboard/_indikator/_statisticChart.vue'

export default {
  name: 'OmsetIndikatorEorder',
  components: {
    OmsetChartEorder: () =>
      import('@/backend/components/dashboard/_indikator/_OmsetChartEorder.vue'),
    OmsetTable: () =>
      import('@/backend/components/dashboard/_indikator/_OmsetTableEorder.vue'),
    StatisticChart,
  },
  props: {
    tahun: {
      type: [Number, String],
      default: null,
    },
  },
  data() {
    return {
      loadingIndikator: false,
      selectedFilters: [],
      filter: [],
    }
  },
  created() {
    this.getFilter()
  },
  methods: {
    async getFilter() {
      let { data } = await this.$http.get(this.$app.route(`admin.filters`))
     
      this.filter = data
      let cy = _.filter(data, { cy: true }).map((v) => v.value)
      this.selectedFilters = cy
      // console.log(this.selectedFilters)
    },
    startFilterIndikator() {
      this.onFilterIndikator('', () => {})
    },
    onFilterIndikator(search, loading) {
      this.loadingIndikator = true
      this.filterIndikator(loading, search, this)
    },
    filterIndikator: _.debounce((loading, search, vm) => {
      vm.loadingIndikator = false
    }, 400),
    exportDataOmsetBySkpdTahun() {
      window.location = this.$app.route(
        'admin.dashboard.exportOmsetby-skpd-tahun',
        { tahun: this.tahun }
      )
    },
    exportDataTransaksiBySkpdTahun() {
      window.location = this.$app.route(
        'admin.dashboard.exportTransaksiby-skpd-tahun',
        { tahun: this.tahun }
      )
    },
  },
}
</script>

<style lang="scss">
#tabs-omset-indikator-eorder {
  .tab-content {
    border: none;

    .tab-pane {
      padding: 0;
    }
  }
}
</style>
