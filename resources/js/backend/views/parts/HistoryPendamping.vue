<template>
  <div v-if="adaDatanya">
    <h3>Daftar Pendampingan yang pernah dilakukan:</h3>
    <b-table bordered small :fields="fields" :items="items" responsive>
      <template slot="nomor" slot-scope="row">{{ row.index + 1 }}.</template>
      <template slot="actions" slot-scope="row">
        <b-button
          size="sm"
          variant="info"
          :to="{name: 'penilaian_pendamping_show', params: {id: row.item.slug_path}}"
          v-b-tooltip.hover.left
          title="Lihat Penilaian Pendamping"
          class="mr-1"
        >
          <i class="fe fe-user-check"></i>
        </b-button>
      </template>
      <!-- <template slot="tgl_mulai" slot-scope="row">{{ row.value | formatDate }}</template>
      <template slot="tgl_selesai" slot-scope="row">{{ row.value | formatDate }}</template>-->
    </b-table>
    <hr />
  </div>
</template>

<script>
export default {
  name: 'HistoryPendamping',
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
        {
          key: 'actions',
          label: 'Aksi'
        }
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
          this.$app.route('admin.pendamping-histori.search_all', {
            record: this.pendampingId
          })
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
