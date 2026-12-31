<template>
  <div v-if="adaDatanya">
    <h5>History Pendamping :</h5>
    <b-table bordered small :fields="fields" :items="items" responsive v-if="items">
      <template slot="nomor" slot-scope="row">{{ row.index + 1 }}.</template>
      <template slot="nama_kasatpel" slot-scope="row">{{ row.item.kasatpel ? row.item.kasatpel.nama : null }} ({{ row.item.kasatpel ? row.item.kasatpel.nrk : null }})</template>
    </b-table>
  </div>
</template>

<script>
export default {
  name: 'PendampingHistory',
  props: {
    pendampingId: {
      //id peserta dalam format slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      items: null, //peserta kelompok sasaran yang diikuti oleh peserta tersebut
      fields: [
        {
          key: 'nomor',
          label: 'No.',
          class: 'text-center'
        },
        {
          key: 'periode',
          label: 'Periode',
          class: 'text-center'
        },
        {
          key: 'tgl_mulai',
          label: 'Tanggal Mulai',
          class: 'text-center'
        },
        {
          key: 'tgl_selesai',
          label: 'Tanggal Selesai',
          class: 'text-center'
        },
        {
          key: 'nama_skpd',
          label: 'SKPD',
          class: 'text-left'
        },
        {
          key: 'nama_kasatpel',
          label: 'Kasatpel Penanggungjawab'
        },
      ]
    }
  },
  computed: {
    adaDatanya: function() {
      if (this.items != null && this.items.length > 0) return true
      return false
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true

      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.pendamping.history', this.pendampingId)
        )
        this.items = data.items
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }

      this.loading = false
    }
  }
}
</script>

<style lang="css" scoped>
</style>
