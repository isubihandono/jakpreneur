<template>
  <div :class="`${isMobile ? 'p-4' : ''} vh-100 bg-white`">
    <div class="beranda-mobile d-lg-none">
      <b-card class="mb-3">
        <tahapan-selector
          v-if="pksLatest !== null"
          :tahapan-now="tahapanNow"
          :kelompok-sasaran="pksLatest"
          :peserta-tahapan="pesertaTahapans"
          :with-title="true"
          :with-description="true"
          :tahapan-except="[1]"
        >
        </tahapan-selector>
      </b-card>
    </div>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
import moment from 'moment'
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'Programs',
  components: {
    TahapanSelector: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/parts/modals/TahapanSelectorNew'),
  },
  data() {
    return {
    }
  },
  computed: {
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    pesertaTahapans: function() {
      moment.locale('en')
      if (this.pksLatest === null) return []
      let items = this.pksLatest.peserta_tahapan.map(item => {
        return {
          id: item.tahapan_id,
          urutan: item.tahapan.urutan,
          label: item.tahapan.nama,
          title: item.tahapan.urutan,
          selesai: item.selesai ? item.selesai : null,
          active: item.active,
          tgl_validasi: item.tgl_validasi,
          tgl_verifikasi: item.tgl_verifikasi,
        }
      })

      return items
    },
    tahapanNow() {
      //ambil tahapan saat ini
      return _.get(this.pksLatest, 'urutan_tahapan', 0)
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  async created() {
    if (this.pksLatest == null) await this.getPKSLatest()
  },
  methods: {
    ...pesertaStore.mapActions({
      getPKSLatest: 'queryKelompokSasaranTerakhir',
    }),
    reloadAll() {
      this.getPKSLatest()
    },
    getDesc(urutan) {
      if(urutan == 2) {
        return 'Ikut pelatihan. Buat kamu yang ingin menambah/melatih skill.'
      }
      if(urutan == 3) {
        return 'Buat kamu yang butuh pendampingan dengan para ahlinya silahkan mengikuti pendampingan yang tersedia.'
      }
      if(urutan == 4) {
        return 'Butuh Perizinan? Silahkan ajukan disini!'
      }
      if(urutan == 5) {
        return 'Bingung memasarkan produk kamu? Yuk pasarkan produk kamu disini.'
      }
      if(urutan == 6) {
        return 'Butuh info terkait dengan Pelaporan Keuangan? Cuss, langsung kesini.'
      }
      if(urutan == 7) {
        return 'Butuh modal? Yuk, ajukan modal disini sekarang juga'
      }
    },
  }
}
</script>
