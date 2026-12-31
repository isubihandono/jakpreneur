<template>
  <div class="no-gutters">
    <div class="dashboard-jakpreneur">
      <b-row>
        <b-col cols="12">
          <statistik></statistik>
        </b-col>
      </b-row>
      <b-row>
        <b-col lg="8" sm="12">
          <b-card>
            <pendidikan :type="'dashboard_identifikasi'"></pendidikan>
          </b-card>
        </b-col>
        <b-col lg="4" sm="12">
          <b-card>
            <tahun-bergabung></tahun-bergabung>
          </b-card>
        </b-col>
      </b-row>
      <b-row>
        <b-col lg="8" sm="12">
          <b-card>
            <jenis-usaha></jenis-usaha>
          </b-card>
        </b-col>
        <b-col lg="4" sm="12">
          <b-card>
            <status-usaha></status-usaha>
          </b-card>
        </b-col>
      </b-row>
      <b-row>
        <b-col sm="12">
          <b-card>
            <indikator></indikator>
          </b-card>
        </b-col>
      </b-row>
      <b-row>
        <b-col sm="4">
          <b-card>
            <ps-jk></ps-jk>
          </b-card>
        </b-col>
        <b-col sm="4">
          <b-card>
            <ps-usia></ps-usia>
          </b-card>
        </b-col>
        <b-col sm="4">
          <b-card>
            <ps-ekomoni></ps-ekomoni>
          </b-card>
        </b-col>
      </b-row>
      <b-row>
        <b-col sm="12">
          <statistik-ps></statistik-ps>
        </b-col>
      </b-row>
      <b-row>
        <b-col sm="12">
          <b-card>
            <pivot-skpd></pivot-skpd>
          </b-card>
        </b-col>
      </b-row>
      <b-row>
        <b-col sm="12">
          <b-card>
            <pivot-wilayah></pivot-wilayah>
          </b-card>
        </b-col>
      </b-row>
    </div>
  </div>
</template>

<script>
export default {
  name:'DashboardIdentifikasi',
  components: {
    Statistik: () => import('@/backend/components/dashboard/parts/identifikasi/Statistik.vue'),
    Pendidikan: () => import('@/backend/components/dashboard/parts/Education.vue'),
    TahunBergabung: () => import('@/backend/components/dashboard/parts/identifikasi/TahunBergabung.vue'),
    JenisUsaha: () => import('@/backend/components/dashboard/parts/identifikasi/JenisUsaha.vue'),
    StatusUsaha: () => import('@/backend/components/dashboard/parts/identifikasi/StatusUsaha.vue'),
    Indikator: () => import('@/backend/components/dashboard/parts/identifikasi/Indikator.vue'),
    PsJk: () => import('@/backend/components/dashboard/parts/identifikasi/PsJk.vue'),
    PsUsia: () => import('@/backend/components/dashboard/parts/identifikasi/PsUsia.vue'),
    PsEkomoni: () => import('@/backend/components/dashboard/parts/identifikasi/PsEkomoni.vue'),
    StatistikPs: () => import('@/backend/components/dashboard/parts/identifikasi/StatistikPs.vue'),
    PivotSkpd: () => import('@/backend/components/dashboard/parts/identifikasi/PivotSkpd.vue'),
    PivotWilayah: () => import('@/backend/components/dashboard/parts/identifikasi/PivotWilayah.vue'),
  },
  data() {
    return {
      height: 'auto'
    }
  },
}
</script>

<style lang="scss">
</style>
