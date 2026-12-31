<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-cloak>
      <verifikasi-card v-if="typeof tahapan.slug_path !== 'undefined'" :tahapan="tahapan"></verifikasi-card>
    </div>
  </div>
</template>

<script>
import VerifikasiCard from '../tahapan/VerifikasiCard'

export default {
  name: 'PendampinganVerify',
  components: {
    VerifikasiCard
  },
  data() {
    return {
      loading: false,
      tahapan: {}
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      let vm = this
      try {
        let url = this.$app.route('admin.tahapan.tahap', {
          urutan: this.$app.urutan_tahapan['pendampingan'] //SET THIS ON EACH MENU ACCORDINGLY
        })
        let { data } = await this.$http.get(url)
        this.tahapan = data
        this.loading = false
      } catch (error) {
        this.loading = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    }
  }
}
</script>

