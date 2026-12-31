<template>
  <div class="dashboard-components">
    <b-row>
      <b-col sm="12" md="6">
        <b-card>
          <pelaporan-keuangan></pelaporan-keuangan>
        </b-card>
      </b-col>
      <b-col sm="12" md="6">
        <b-card>
          <eorder></eorder>
        </b-card>
      </b-col>
    </b-row>
    <b-row>
      <b-col sm="12" lg="4" md="6">
        <b-card>
          <kios-bumd></kios-bumd>
        </b-card>
      </b-col>
      <b-col sm="12" lg="4" md="6">
        <b-card>
          <sarana-prasarana></sarana-prasarana>
        </b-card>
      </b-col>
      <b-col sm="12" lg="4" md="6">
        <b-card>
          <pemodalan></pemodalan>
        </b-card>
      </b-col>
      <b-col sm="12">
        <b-card>
          <peralatan-utama></peralatan-utama>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'StatistikPangsaPasar',
  components: {
    PelaporanKeuangan: () => import('@/backend/components/dashboard/parts/identifikasi/PelaporanKeuangan.vue'),
    Eorder: () => import('@/backend/components/dashboard/parts/identifikasi/Eorder.vue'),
    KiosBumd: () => import('@/backend/components/dashboard/parts/identifikasi/KiosBumd.vue'),
    SaranaPrasarana: () => import('@/backend/components/dashboard/parts/identifikasi/SaranaPrasarana.vue'),
    Pemodalan: () => import('@/backend/components/dashboard/parts/identifikasi/Pemodalan.vue'),
    PeralatanUtama: () => import('@/backend/components/dashboard/parts/identifikasi/PeralatanUtama.vue')
  },
}
</script>

<style lang="scss">
</style>
