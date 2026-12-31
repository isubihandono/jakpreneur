<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div v-cloak>
      <realisasi-card :id="$app.profil.slug_path" :urutan="2" :actions="actions"></realisasi-card>
    </div>
  </div>
</template>

<script>
import RealisasiCard from '../tahapan/RealisasiCard'
import moment from 'moment'

export default {
  name: 'PelatihanList',
  components: {
    RealisasiCard
  },
  data() {
    return {
      loading: false,
      kelompokSasaranActive: {},
      actions: []
    }
  },
  async created() {
    await this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.kelompok_sasaran_terakhir')
        )
        this.kelompokSasaranActive = data

        //bikin tombol aksi untuk tahapan pelatihan
        if (! this.isEmptyObject(this.kelompokSasaranActive)) {
          this.actions = [
            {
              type: 'route',
              title: 'Lihat pelatihan yang anda ikuti!',
              label: 'Lihat Pelatihan',
              link: {
                name: 'peserta_pelatihan_card',
                params: { pks: this.kelompokSasaranActive.slug_path }
              }
            }
          ]
          if (this.kelompokSasaranActive.pelatihan !== null) {
            let p = this.kelompokSasaranActive.pelatihan.pelatihan
            let angkatan = this.kelompokSasaranActive.pelatihan.angkatan
            let infoPelatihan =
              angkatan !== null
                ? 'Dari tanggal: <strong>' +
                  moment(angkatan.mulai).format("DD MMM YYYY HH:mm") +
                  ' s/d ' +
                  moment(angkatan.selesai).format("DD MMM YYYY HH:mm") +
                  '</strong><br />' +
                  ' Bertempat di: <strong>' +
                  p.berkas_lokasi +
                  '</strong><br />'
                : 'Belum Ada.'

            this.actions = [
              {
                type: 'route',
                title: 'Saat ini Anda terdaftar sebagai peserta pelatihan',
                label: p.nama,
                link: {
                  name: 'peserta_pelatihan_card',
                  params: { pks: this.kelompokSasaranActive.slug_path }
                }
              },
              {
                type: 'text',
                title: null,
                label: infoPelatihan
              }
            ]
          }
        }

        this.loading = false
      } catch (error) {
        this.$app.error('ERROR load kelompok sasaran aktif. ' + error)
        this.loading = false
      }
    }
  }
}
</script>

