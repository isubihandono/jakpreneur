<template>
  <b-card>
    <div class="text-center">
      <h5>Jumlah Transaksi QRIS</h5>
    </div>
    <b-tabs id="tabs-omset-indikator-eorder" content-class="mt-3">

      <b-tab title="Peserta Terdaftar QRIS" class="classification m-0">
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
        <statistic-chart-qris-peserta
        :loading="loadingIndikator"
        :tahun="selectedFilters"
        ></statistic-chart-qris-peserta>
      </b-tabs>
    </b-tab>

    <b-tab lazy>
      <template slot="title">
        <i class="fe fe-list"></i> Peserta Qris Sudin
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
        @click.prevent="exportJumlahQrisSudin"
        >
        <span> <i class="fe fe-download"></i> Export Data </span>
      </b-dropdown-item-button>
    </b-dropdown>
  </div>
  <jumlah-qris-sudin
  :tahun="tahun"
  route-url="admin.dashboard.jumlah-qris-sudin"
  :can-export="true"
  :filter-number="true"
  ></jumlah-qris-sudin>
</b-tab>

<b-tab title="Nominal Transaksi" class="classification m-0">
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
  <statistic-chart-qris
  :loading="loadingIndikator"
  :tahun="selectedFilters"
  ></statistic-chart-qris>
</b-tabs>
</b-tab>

<b-tab lazy>
  <template slot="title">
    <i class="fe fe-grid"></i> Trx Nominal Sudin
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
    <b-dropdown-item-button @click.prevent="exportTrxQrisSudin">
      <span> <i class="fe fe-download"></i> Export Data </span>
    </b-dropdown-item-button>
  </b-dropdown>
</div>

<transaksi-qris-event
:tahun="tahun"
route-url="admin.dashboard.transaksi-qris-event"
:filter-number="true"
></transaksi-qris-event>

</b-tab>



</b-tabs>
</b-card>
</template>

<script>
import StatisticChartQris from '@/backend/components/dashboard/parts/qris/statisticChartQris'
import StatisticChartQrisPeserta from '@/backend/components/dashboard/parts/qris/statisticChartQrisPeserta'



export default {
  name: 'TabChartQris',
  components: {
    TransaksiQrisEvent: () =>
    import('@/backend/components/dashboard/parts/qris/TransaksiQrisEvent'),
    JumlahQrisSudin: () =>
    import('@/backend/components/dashboard/parts/qris/JumlahSudinQris'),
    StatisticChartQris,
    StatisticChartQrisPeserta,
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
      loadingSeriesOmset: false,
      series_omset: [],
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
    async exportJumlahQrisSudin() {
      let tahun = this.tahun
      window.location = this.$app.route('admin.dashboard.export-jumlah-qris-sudin', {tahun:tahun})
    },
    async exportTrxQrisSudin() {
      let tahun = this.tahun
      window.location = this.$app.route('admin.dashboard.export-transaksi-qris-event', {tahun:tahun})
    },
  /*
    exportJumlahQrisSudin() {
      let vm = this
      let tahun = this.tahun

      this.loadingSeriesOmset = true
      this.$http.get(
      route('admin.dashboard.export-jumlah-qris-sudin', {tahun:tahun})
      ).then(omset => {
        vm.series_omset = series.getOmset(tahun, omset.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesOmset = false)

    },
   */
  /*
    exportTrxQrisSudin() {
      let vm = this
      let tahun = this.tahun

      this.loadingSeriesOmset = true
      this.$http.get(
      route('admin.dashboard.export-transaksi-qris-event', {tahun:tahun})
      ).then(omset => {
        vm.series_omset = series.getOmset(tahun, omset.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesOmset = false)

    },
    */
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
