<template>
  <div>

  </div>
</template>

<script>
import RealisasiCard from './RealisasiCard'
import PelatihanCard from '../peserta/PelatihanCard'
import KatalogUsahaList from '../aktivitas/KatalogUsahaList'
import PemasaranList from '../peserta/PemasaranList'
import PesertaPerizinanList from '../aktivitas/PesertaPerizinanList'
import PemodalanUsahaList from '../aktivitas/PemodalanUsahaList'
import LaporanKeuanganList from '../aktivitas/LaporanKeuanganList'

export default {
  name: 'TahapanShow',
  props: {
    tahapan: {  //peserta_tahapan_id in slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      peserta_tahapan: {},
      component_aktifitas: {}
    }
  },
  methods: {
    async fetchData() {
      this.loading = true

      try {
        let { data } = this.$http.get('admin.peserta-tahapan.show', {
          peserta_tahapan: this.tahapan
        })
  
        this.peserta_tahapan = data
      } catch (error) {
        this.$app.error(error)        
      }

      this.loading=false
    }
  }
}
</script>

<style>

</style>
