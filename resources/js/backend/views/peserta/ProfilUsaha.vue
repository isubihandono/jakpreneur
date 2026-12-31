<template>
  <div v-if="adaDatanya">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row>
      <b-col lg="8">
        <h3>Profil Usaha</h3>
      </b-col>
      <b-col lg="4" class="text-right">
        <b-button
          size="sm"
          variant="success"
          class="btn-pill mr-1"
          v-b-tooltip.hover
          title="Tambah Usaha"
          @click="showModal = !showModal"
        >
          <i class="fe fe-plus-circle"></i>
        </b-button>
        <b-button
          size="sm"
          variant="success"
          class="btn-pill"
          v-b-tooltip.hover
          title="Refresh Data"
          @click.stop="onContextChanged"
        >
          <i class="fe fe-refresh-cw"></i>
        </b-button>
      </b-col>
      <b-col lg="12">
        <b-table small :fields="fields" :items="pks" responsive>
          <template slot="nomor" slot-scope="row">{{ row.index + 1 }}.</template>
          <template slot="kelompok_sasaran" slot-scope="row">{{ row.item.kelompok_sasaran.nama }}.</template>
          <template slot="pelatihan" slot-scope="row">{{ row.item.pelatihan.pelatihan.nama }}.</template>
          <template slot="skpd" slot-scope="row">{{ row.item.pelatihan.pelatihan.skpd.nama }}.</template>
          <template slot="tahapan_terakhir" slot-scope="row">{{ row.item.tahapan_terakhir }}.</template>
          <template slot="status" slot-scope="row">{{ statusLabel(row.item.status) }}.</template>
        </b-table>
      </b-col>
    </b-row>
    <hr />
    <b-modal
      v-model="showModal"
      size="lg"
      ok-only
      no-enforce-focus
      centered
      @ok="simpanProfilUsaha"
      ok-title="Simpan"
    >
      <div> wkwkwkwk</div>
    </b-modal>
  </div>
</template>

<script>
import { getStatusVariant, getStatusLabel } from '../../reference/status'

export default {
  name: 'ProfilUsaha',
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
      showModal: false,
      fields: [
        {
          key: 'nomor',
          label: 'No.',
          class: 'text-center'
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          class: 'text-center'
        },
        {
          key: 'tahun_operasi_usaha',
          label: 'Tahun',
          class: 'text-center'
        },
        {
          key: 'sektor_usaha',
          label: 'Sektor Usaha'
        },
        {
          key: 'komoditi_usaha',
          label: 'SKPD'
        },
        {
          key: 'alamat',
          label: 'Tahapan Terakhir'
        },
        {
          key: 'status', //ongoing: sedang diikuti, done:sudah selesai
          label: 'Status',
          class: 'text-center'
        }
      ],
      model: {
        nama_usaha: null,
        tahun_operasi_usah: null,
        sektor_usaha: null,
        link_i: null,
        komoditi_usaha_usaha: null,
        alamat_usaha_provins: null,
        alamat_usaha_kabupaten: null,
        alamat_usaha_kecamatan: null,
        alamat_usaha_kelurahan: null,
        alamat_usaha: null,
      }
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
    simpanProfilUsaha() {
    },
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
