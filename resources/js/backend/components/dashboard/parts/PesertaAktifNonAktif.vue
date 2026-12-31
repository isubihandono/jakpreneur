<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div :class="`dashb-icon text-${active ? 'success' : 'secondary'}`">
        <fa-icon :icon="`${active ? 'user-check' : 'user-times'}`"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="content-dashboard">
          <div class="total-peserta mb-0">{{ jumlah | numeral('0,0.') }} <span class="title-suffix">Orang</span></div>
        </div>
        <div class="title small">{{ active ? 'Peserta Aktif' : 'Peserta Non Aktif' }}</div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PesertaAktifNonAktif',
  props: {
    active: {
      type: Boolean,
      default: true
    },
    jumlah: {
      type: [Number, String],
      default: 0
    }
  },
  data() {
    return {
      totalPeserta: 0
    }
  },
}
</script>

<style>

</style>
