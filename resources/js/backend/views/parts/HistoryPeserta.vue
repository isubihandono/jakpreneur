<template>
  <div v-if="adaDatanya">
    <h4>Daftar Program Kewirausahaan yang diikuti:</h4>
    <b-table small :fields="fields" :items="pks" responsive>
      <template slot="nomor" slot-scope="row">{{ row.index + 1 }}.</template>
      <template slot="kelompok_sasaran" slot-scope="row">{{ row.item.kelompok_sasaran.nama }}.</template>
      <template slot="pelatihan" slot-scope="row">{{ _.get('row.item','pelatihan.pelatihan.nama') }}.</template>
      <template slot="skpd" slot-scope="row">{{ _.get(row.item,'peserta.skpd.nama') }}.</template>
      <template slot="tahapan_terakhir" slot-scope="row">{{ row.item.tahapan_terakhir }}.</template>
      <template slot="status" slot-scope="row">{{ statusLabel(row.item.status) }}.</template>
    </b-table>
    <hr />
  </div>
</template>

<script>
import { getStatusVariant, getStatusLabel } from '../../reference/status'

export default {
  name: 'HistoryPeserta',
  props: {
    pesertaId: {
      //id peserta dalam format slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      pks: null, //peserta kelompok sasaran yang diikuti oleh peserta tersebut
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
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          class: 'text-center'
        },
        // {
        //   key: 'pelatihan',
        //   label: 'Pelatihan'
        // },
        {
          key: 'skpd',
          label: 'SKPD'
        },
        // {
        //   key: 'tahapan_terakhir',
        //   label: 'Tahapan Terakhir'
        // },
        // {
        //   key: 'status', //ongoing: sedang diikuti, done:sudah selesai
        //   label: 'Status',
        //   class: 'text-center'
        // }
      ]
    }
  },
  computed: {
    adaDatanya: function() {
      if (this.pks != null && this.pks.length > 0) return true
      return false
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    statusLabel(item) {
      return getStatusLabel(item)
    },
    async fetchData() {
      this.loading = true

      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.kelompok_sasaran', {
            peserta_profil: this.pesertaId
          })
        )
        this.pks = data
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
