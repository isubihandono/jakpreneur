<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center">
      <b-col>
        <b-card>
          <profil-peserta-pra-pkt v-if="model" :model="model" v-cloak></profil-peserta-pra-pkt>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import ProfilPesertaPraPkt from './parts/ProfilPesertaPraPkt'

export default {
  name: 'PesertaPraPktShow',
  components: {
    ProfilPesertaPraPkt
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
      this.$app.route('admin.peserta-prapkt.show', { peserta: this.id })
    )
    this.model = data
    this.loading = false
  }
}
</script>

<style>
</style>
