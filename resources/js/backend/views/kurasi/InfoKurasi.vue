<template>
  <div class="info-kurasi">
    <b-card>
      <b-row>
        <b-col cols="12">
          <div class="fs-nano fw-600">Nama Kurasi</div>
          <div>{{ infos.nama_kurasi }}</div>
        </b-col>
        <b-col cols="10">
          <div class="fs-nano fw-600 mt-3">Penyelenggara</div>
          <div>{{ infos.penyelenggara }}</div>
        </b-col>
        <b-col cols="2" class="text-right align-self-end" v-if="$app.user.is_kurator">
          <b-button variant="info" size="sm" @click="exportDataKurasi"><fa-icon icon="file-excel"></fa-icon> Export</b-button>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'InfoKurasi',
  props: {
    id: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      loading: false,
      infos: {
        id: null,
        nama_kurasi: null,
        penyelenggara: null,
        penyelenggara_id: null,
        deskripsi: null,
        jenis_usaha_id: null,
        jadwal_pendaftaran_mulai: null,
        jadwal_pendaftaran_selesai: null,
        jadwal_pelaksanaan_mulai: null,
        jadwal_pelaksanaan_selesai: null,
        lokasi: null,
        penanggung_jawab: null,
        phone_penanggung_jawab: null,
      },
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
          this.$app.route(`admin.kurasi.show`, {
            record: this.id
          })
        )
        let res = data.data

        Object.keys(res).forEach(key => {
          if (key in this.infos) {
            this.infos[key] = res[key]
          }
        })

        this.$emit('kurasi', data.data)
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async exportDataKurasi() {
      window.location = this.$app.route('admin.peserta-kurasi.export-data-kurasi', {kurasi:this.id})
    },
  }
}
</script>

<style>

</style>
