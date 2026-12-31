<template>
  <b-card>
    <div class="text-center">
      <h5>Omset QRIS</h5>
    </div>
    <b-tabs id="tabs-omset-indikator" content-class="mt-3">
      <b-tab active>
        <template slot="title">
          <i class="fe fe-bar-chart-2"></i> Chart
        </template>
        <omset-chart :tahun="tahun"></omset-chart>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Peserta
        </template>
        <omset-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-peserta-omset-perbulan"
          :can-export="true"
        ></omset-table>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Nilai Omset
        </template>
        <omset-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-nilai-omset-perbulan"
          :filter-number="true"
        ></omset-table>
      </b-tab>
    </b-tabs>
  </b-card>
</template>

<script>
export default {
  name: 'OmsetIndikator',
  components: {
    OmsetChart: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_indikator/_OmsetChart.vue'),
    OmsetTable: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_indikator/_OmsetTable.vue'),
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
#tabs-omset-indikator {
  .tab-content {
    border: none;

    .tab-pane {
      padding: 0;
    }
  }
}
</style>
