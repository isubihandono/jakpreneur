<template>
  <div>
    <b-tabs
      nav-class="font-weight-normal"
      pills
      active-nav-item-class="font-weight-normal btn-google"
    >
      <b-tab title="Pelatihan APBD" active title-link-class="btn-outline-danger">
        <pelatihan-apbd-sudah :peserta-id="user_id"></pelatihan-apbd-sudah>
      </b-tab>
      <b-tab title="Pelatihan Kolaborator" title-link-class="btn-outline-danger">
        <pelatihan-kolaborator-sudah :peserta-id="user_id"></pelatihan-kolaborator-sudah>
      </b-tab>
    </b-tabs>
  </div>
</template>

<script>
import PelatihanApbdSudah from '@/backend/views/peserta/riwayat-pembinaan/_ApbdRekomendasi'
import PelatihanKolaboratorSudah from '@/backend/views/peserta/riwayat-pembinaan/_KolaborasiRekomendasi'
export default {
  name: 'RiwayatPelatihan',
  components: {
    PelatihanApbdSudah,
    PelatihanKolaboratorSudah
  },
  props: {
    pesertaId: {
      type: [String, Number],
      default: null
    },
    userId:{
      type: String
    }
  },
  data() {
    return {

    }
  },
  created(){
    
  }
}
</script>

<style>

</style>
