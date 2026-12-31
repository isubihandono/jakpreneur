<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card v-for="pks in pksDone" :key="pks.id">
      <template slot="header">
        <div class="d-flex w-100 justify-content-between">
          <span class="font-weight-bold text-middle h3">
            <i class="fe fe-grid"></i>
            {{ pks.kelompok_sasaran.nama }}
          </span>
          <b-button
            v-if="allowGanti(pks)"
            @click="gantiKelompokSasaran(pks)"
            variant="info"
          >{{ isGantiKelompokSasaran(pks) ? 'Edit Lanjut ke Wirausaha Pemula' : 'Lanjut ke Wirausaha Pemula' }}</b-button>
        </div>
      </template>
      <div class="card-text">
        <form>
          <b-row class="justify-content-center">
            <b-col xl="12">
              <b-form-group label="Periode:" :label-cols="3" horizontal>
                <p
                  class="border rounded p-3"
                >{{ pks.periode }}</p>
              </b-form-group>
              <b-form-group label="Pelatihan yang diikuti:" :label-cols="3" horizontal>
                <p
                  class="border rounded p-3"
                >{{ pks.pelatihan.pelatihan.nama }}</p>
              </b-form-group>
              <b-form-group label="Penyelenggara pelatihan:" :label-cols="3" horizontal>
                <p
                  class="border rounded p-3"
                >{{ pks.pelatihan.pelatihan.skpd.nama }}</p>
              </b-form-group>
            </b-col>
          </b-row>
        </form>
      </div>
      <template slot="footer">
        <div class="d-flex w-100 justify-content-between">
          <span class="h5 font-weight-bold text-middle px-3">
            <i class="fe fe-chevrons-right"></i>
            STATUS: {{ statusLabel(pks) }}
          </span>
        </div>
      </template>
    </b-card>
  </div>
</template>

<script>
import { PENCARI_KERJA } from '../../reference/enum'
import { getStatusLabel } from '../../reference/status'

export default {
  name: 'KelompokSasaranDone',
  props: ['pksAktif'],
  data() {
    return {
      loading: false,
      pksDone: [] //program pkt yg sudah selesai
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        let pks = await this.$http.get(
          this.$app.route('admin.peserta-profil.kelompok_sasaran_done')
        )
        this.pksDone = pks.data
      } catch (error) {
        this.loading = false
      }
      this.loading = false
    },
    allowGanti(pks) {
      //jika tidak ada pks aktif
      if (!this.isEmptyObject(this.pksAktif)) return false
      //sudah ganti kelompok sasaran tapi belum divalidasi maka boleh diganti
      if (this.isGantiKelompokSasaran(pks) && pks.ganti_kelompok_sasaran.status == 'diajukan') return true
      //saat ini sebagai pencari kerja dan belum ganti kelompok sasaran
      if (this.isPencariKerja(pks) && !this.isGantiKelompokSasaran(pks)) return true
      return false
    },
    isPencariKerja(item) {
      if (item.kelompok_sasaran_id == PENCARI_KERJA) return true
      return false
    },
    isGantiKelompokSasaran(pks) {
      return pks.is_ganti_kelompok_sasaran
    },
    gantiKelompokSasaran(pks) {
      if (this.isGantiKelompokSasaran(pks)) {
        this.$router.push({
          name: 'ganti_kelompok_sasaran_edit',
          params: { id: pks.ganti_kelompok_sasaran.slug_path }
        })
        return
      }
      this.$router.push({
        name: 'ganti_kelompok_sasaran_input',
        params: { pks: pks.slug_path }
      })
    },
    statusLabel(pks) {
      //jika telah diajukan penggantanian kelompok sasaran maka ganti statusnya dengan status ganti sasaran
      if (this.isGantiKelompokSasaran(pks)) {
        return getStatusLabel(pks.ganti_kelompok_sasaran.status) + ' Ganti Kelompok Sasaran -> ' + pks.ganti_kelompok_sasaran.baru.nama
      }
      return getStatusLabel(pks.status)
    }
  }
}
</script>

<style scoped>
</style>
