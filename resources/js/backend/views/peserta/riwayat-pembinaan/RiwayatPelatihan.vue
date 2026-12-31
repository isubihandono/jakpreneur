<template>
  <div>
    <b-tabs
      nav-class="font-weight-normal"
      pills
      active-nav-item-class="font-weight-normal btn-google"
    >
      <b-tab
        title="Pelatihan APBD"
        active
        title-link-class="btn-outline-danger"
      >
        <pelatihan-apbd-sudah :peserta-id="pesertaId"></pelatihan-apbd-sudah>
      </b-tab>
      <b-tab
        title="Pelatihan Kolaborator"
        title-link-class="btn-outline-danger"
      >
        <pelatihan-kolaborator-sudah :peserta-id="pesertaId"></pelatihan-kolaborator-sudah>
      </b-tab>
      <b-tab
        title="Pelatihan WUIB"
        title-link-class="btn-outline-danger"
      >
        <pelatihan-kolaborator-sudah :peserta-id="pesertaId"></pelatihan-kolaborator-sudah>
      </b-tab>
    </b-tabs>
  </div>
</template>

<script>
import PelatihanApbdSudah from '@/backend/views/peserta/riwayat-pembinaan/_Apbd'
import PelatihanKolaboratorSudah from '@/backend/views/peserta/riwayat-pembinaan/_Kolaborasi'
import PelatihanWuib from '@/backend/views/peserta/riwayat-pembinaan/_Wuib'
export default {
  name: 'RiwayatPelatihan',
  components: {
    PelatihanApbdSudah,
    PelatihanKolaboratorSudah,
    PelatihanWuib
  },
  props: {
    pesertaId: {
      type: [String, Number],
      default: null
    }
  },
  data() {
    return {}
  },
 
}
</script>

<style></style>
