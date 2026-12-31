<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <SeleksiDetail :model="data" jenis="partisipan"></SeleksiDetail>
  </div>
</template>

<script>
import SeleksiDetail from '../parts/SeleksiDetail'

export default {
  name: 'SeleksiShow',
  components: {
    SeleksiDetail
  },
  props: ['id'],
  data() {
    return {
      loading: false,
      data: null,
    }
  },
  async created() {
    await this.fetchData()
  },
  methods: {
    // Our method to GET results from a Laravel endpoint
    async fetchData() {
      this.loading = true
      try {
        let routing = this.$app.route('admin.rekrutmen-seleksi.show', {
          record: this.id
        })
        let { data } = await this.$http.get(routing)
        this.data = data
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    }
  }
}
</script>
