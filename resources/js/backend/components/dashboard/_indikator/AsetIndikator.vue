<template>
  <b-card>
    <div class="text-center">
      <h5>Aset</h5>
    </div>
    <b-tabs id="tabs-aset-indikator" content-class="mt-3">
      <b-tab active>
        <template slot="title">
          <i class="fe fe-bar-chart-2"></i> Chart
        </template>
        <aset-chart :tahun="tahun"></aset-chart>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Peserta
        </template>
        <aset-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-aset-perbulan"
          :can-export="true"
        ></aset-table>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Nilai Aset
        </template>
        <aset-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-nilai-aset-perbulan"
          :filter-number="true"
        ></aset-table>
      </b-tab>
    </b-tabs>
  </b-card>
</template>

<script>
export default {
  name: 'OmsetIndikator',
  components: {
    AsetChart: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_indikator/_AsetChart.vue'),
    AsetTable: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_indikator/_AsetTable.vue'),
  },
  props: {
    tahun: {
      type: [Number,String],
      default: null
    },
  },
  data() {
    return {

    }
  },
  created() {

  },
  methods: {

  }
}
</script>

<style lang="scss">
#tabs-aset-indikator {
  .tab-content {
    border: none;

    .tab-pane {
      padding: 0;
    }
  }
}
</style>
