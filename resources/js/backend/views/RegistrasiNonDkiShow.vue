<template>
  <div>
    <b-card class="p-2">
      <h3>Data Registrasi Peserta</h3>
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <reg-peserta :model="model"></reg-peserta>
      <hr>
      <b-row class="p-5">
        <b-col md>
          <b-button
            @click.stop="$router.go(-1)"
            exact
            variant="danger"
            size="sm"
          >{{ $t('buttons.back') }}</b-button>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
import PesertaRegistrasiNonDki from './parts/PesertaRegistrasiNonDki'

export default {
  name: 'RegistrasiShow',
  components: {
    'reg-peserta': PesertaRegistrasiNonDki
  },
  props: ['id'],
  data() {
    return {
      loading: false,
      model: {}
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        let url = this.$app.route('admin.registrasi.show', {
          registrasi: this.id
        })
        let { data } = await this.$http.get(url)

        Object.keys(data).forEach(key => {
          this.$set(this.model, key, data[key])
          // if (key in this.model) {
          //   this.model[key] = data[key]
          // }
        })

      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
      this.loading = false
    }
  }
}
</script>

<style scoped>
</style>
