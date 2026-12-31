<template>
  <b-card>
    <div class="text-center">
      <h5>Tenaga Kerja</h5>
    </div>
    <b-tabs id="tabs-tk-indikator" content-class="mt-3">
      <b-tab active>
        <template slot="title">
          <i class="fe fe-bar-chart-2"></i> Chart
        </template>
        <tenaga-kerja-chart :tahun="tahun"></tenaga-kerja-chart>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Peserta
        </template>
        <tenaga-kerja-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-tk-perbulan"
          :can-export="true"
        ></tenaga-kerja-table>
      </b-tab>
      <b-tab lazy>
        <template slot="title">
          <i class="fe fe-grid"></i> Nilai Tenaga Kerja
        </template>
        <tenaga-kerja-table
          :tahun="tahun"
          url="admin.dashboard.pivot.indikator-nilai-tk-perbulan"
          :filter-number="true"
        ></tenaga-kerja-table>
      </b-tab>
    </b-tabs>
  </b-card>
</template>

<script>
export default {
  name: 'TenagaKerjaIndikator',
  components: {
    TenagaKerjaChart: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_indikator/_TenagaKerjaChart.vue'),
    TenagaKerjaTable: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/dashboard/_indikator/_TenagaKerjaTable.vue'),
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
#tabs-tk-indikator {
  .tab-content {
    border: none;

    .tab-pane {
      padding: 0;
    }
  }
}
</style>
