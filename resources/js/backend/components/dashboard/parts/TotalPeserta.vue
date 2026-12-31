<template>
  <div class="dashboard-components">
    <div class="d-flex justify-content-start align-content-center">
      <div class="dashb-icon dashb-icon--orange align-self-center">
        <fa-icon icon="user"></fa-icon>
      </div>
      <div class="pl-3 align-self-center flex-grow-1">
        <div class="content-dashboard">
          <div class="total-peserta mb-0">{{ jumlah | numeral('0,0.') }} <span class="title-suffix">Orang</span></div>
        </div>
        <div class="title small">Total Peserta</div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'TotalPeserta',
  props: {
    jumlah: {
      type: [Number, String],
      default: 0,
    },
  },
  data() {
    return {

    }
  }
}
</script>

<style>

</style>
