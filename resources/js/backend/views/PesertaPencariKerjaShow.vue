<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center">
      <b-col>
        <b-card class="p-3">
          <ProfilPesertaPencariKerja v-if="model" :model="model" v-cloak></ProfilPesertaPencariKerja>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import ProfilPesertaPencariKerja from './parts/ProfilPesertaPencariKerja'

export default {
  name: 'PesertaPencariKerjaShow',
  components: {
    ProfilPesertaPencariKerja
  },
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      loading: false,
      model: null
    }
  },
  async created() {
    this.loading = true
    let { data } = await this.$http.get(
      this.$app.route('admin.peserta-pencari-kerja.show', { peserta: this.id })
    )
    this.model = data
    this.loading = false
  }
}
</script>

<style>
</style>
