<template>
  <b-card>
    <div class="text-center">
      <h5>Transaksi CloseLoop</h5>
    </div>
    <b-tabs id="tabs-trx-closeloop" content-class="mt-3">
      <!-- <b-tab active>
        <template slot="title">
          <i class="fe fe-bar-chart-2"></i> Chart
        </template>
        <trx-chart :tahun="tahun"></trx-chart>
      </b-tab> -->
      <b-tab title="Statistik Closeloop" class="classification m-0">
        <div class="tab-actions">
          <div class="filter d-flex align-items-center">
            <b-row>
              <b-col lg="7" md="12" sm="12">
                <b-form-checkbox-group
                  v-model="selectedCheckbox"
                  :options="checkbox"
                  value-field="value"
                  text-field="name"
                  :disabled="loadingStatistikCloseloop"
                >

                </b-form-checkbox-group>
              </b-col>
            </b-row>
          </div>
        </div>
        <b-tabs content-class="mt-3" align="left" class="mt-5 dshbrd-indikator" pills lazy>
          <statistic-closeloop :loading="loadingStatistikCloseloop" :tahun="selectedCheckbox"></statistic-closeloop>
        </b-tabs>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Peserta
        </template>
        <trx-table
          :tahun="tahun"
          url="admin.dashboard.pivot.closeloop-transaksi-perbulan"
          :can-export="true"
        ></trx-table>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Nilai Transaksi
        </template>
        <trx-table
          :tahun="tahun"
          url="admin.dashboard.pivot.closeloop-nilai-trx-perbulan"
          :filter-number="true"
        ></trx-table>
      </b-tab>
    </b-tabs>
  </b-card>
</template>

<script>

import StatisticCloseloop from '@/backend/components/dashboard/_closeloop/_statisticCloseloop.vue'
export default {
  name: 'TrxCloseLoop',
  components: {
    TrxChart: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_closeloop/_TrxCart.vue'),
    TrxTable: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_closeloop/_TrxTable.vue'),
    StatisticCloseloop
  },
  props: {
    tahun: {
      type: [Number,String],
      default: null
    },
  },
  data() {
    return {
      loadingStatistikCloseloop: false,
      selectedCheckbox: [],
    }
  },
  created() {
    this.getCheckbox()
  },
  methods: {
    async getCheckbox(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.filters`)
      )

      this.checkbox = data
      let cy = _.filter(data, { 'cy': true }).map(v => v.value)
      this.selectedCheckbox = cy
    },
    startCheckboxCloseloop() {
      this.onCheckboxCloseloop('', () => {})
    },
    onCheckboxCloseloop(search, loading) {
      this.loadingStatistikCloseloop = true
      this.checkboxCloseloop(loading, search, this)
    },
    checkboxCloseloop: _.debounce((loading, search, vm) => {
      vm.loadingStatistikCloseloop = false
    }, 400),
  }
}
</script>

<style lang="scss">
#tabs-trx-closeloop {
  .tab-content {
    border: none;

    .tab-pane {
      padding: 0;
    }
  }
}
</style>
