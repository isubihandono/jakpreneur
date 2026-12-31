<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <!-- @fix perlu dicek syarat (jika sudah ikut ditahun tersebut maka tidak bisa ikut) -->
    <b-card v-if="belumPernahIkutPkt" v-cloak>
      <b-row class="justify-content-center text-center">
        <b-col>
          <b-button
            :to="{name: 'peserta_pendaftaran_create'}"
            variant="primary"
          ><span class="display-4">Ikut Program PKT</span></b-button>
        </b-col>
      </b-row>
    </b-card>
    <b-card v-if="sudahIkutPkOrWp" v-cloak>
      <b-row class="justify-content-center text-center">
        <b-col>
          <b-button
            :to="{name: 'peserta_pendaftaran_wnk_create'}"
            variant="primary"
          >Daftar Baru Wirausaha Naik Kelas</b-button>
        </b-col>
      </b-row>
    </b-card>
    <div v-if="sedangIkutProgramPkt" v-cloak>
      <b-card v-if="allowDeleteKelompokSasaran">
        <div class="d-flex w-100 justify-content-between">
          <h5 class="mb-1">Harapan Bergabung : {{ kelompokSasaranActive.kelompok_sasaran.nama }}</h5>
          <b-button variant="danger" @click="hapusKelompokSasaran">Ganti Harapan Bergabung</b-button>
        </div>
      </b-card>
      <realisasi-card :id="$app.profil.slug_path" :urutan="1" :actions="actions"></realisasi-card>
      <!-- <v-modal
        v-if="kelompokSasaranActive.pelatihan !== null"
        :name="'uploadBerkas'"
        transition="pop-out"
        classes="upload-modal-class"
        :min-width="200"
        :min-height="200"
        :pivot-y="0.5"
        :adaptive="true"
        :scrollable="true"
        :reset="true"
        width="60%"
        height="auto"
      >
        <pelatihan-dokumen-form
          :id="kelompokSasaranActive.pelatihan.berkas !== null ? kelompokSasaranActive.pelatihan.berkas.slug_path : null"
          :pelatihan="kelompokSasaranActive.pelatihan"
          @on-cancel="cancelUpload()"
          @on-success="closeUploadForm()"
        ></pelatihan-dokumen-form>
      </v-modal>-->
    </div>
    <KelompokSasaranDone :pks-aktif="kelompokSasaranActive"></KelompokSasaranDone>
  </div>
</template>

<script>
import RealisasiCard from '../tahapan/RealisasiCard'
import KelompokSasaranDone from './KelompokSasaranDone'
import moment from 'moment'

import { PENCARI_KERJA, WIRAUSAHA_NAIK_KELAS, WIRAUSAHA_BARU  } from '../../reference/enum.js'

export default {
  name: 'PendaftaranList',
  components: {
    RealisasiCard,
    KelompokSasaranDone
  },
  data() {
    return {
      loading: false,
      kelompokSasaranActive: {},
      kelompokSasaranTerakhir: {},
      pksDone: [],
      actions: []
    }
  },
  computed: {
    sedangIkutProgramPkt() {
      if (this.isEmptyObject(this.kelompokSasaranActive)) return false
      return true
    },
    belumPernahIkutPkt() {
      if (this.isEmptyObject(this.kelompokSasaranTerakhir)) {
        return true
      }
      return false
    },
    sudahIkutPencariKerja() {
      if (this.isEmptyObject(this.kelompokSasaranTerakhir)) return false
      if (this.kelompokSasaranTerakhir.active) return false
      if (this.kelompokSasaranTerakhir.kelompok_sasaran_id == PENCARI_KERJA) return true
      return false
    },
    sudahIkutWirausahaPemula() {
      if (this.isEmptyObject(this.kelompokSasaranTerakhir)) return false
      if (this.kelompokSasaranTerakhir.active) return false
      if (this.kelompokSasaranTerakhir.kelompok_sasaran_id == WIRAUSAHA_BARU) return true
      return false
    },
    sudahIkutPkOrWp() {
      if (this.isEmptyObject(this.kelompokSasaranTerakhir)) return false
      if (this.kelompokSasaranTerakhir.active) return false
      if (this.kelompokSasaranTerakhir.kelompok_sasaran_id == PENCARI_KERJA || this.kelompokSasaranTerakhir.kelompok_sasaran_id == WIRAUSAHA_BARU) return true
      return false
    },
    allowDeleteKelompokSasaran() {
      let pks = this.kelompokSasaranActive
      if (this.isEmptyObject(pks)) return false
      //jika sudah diset pendamping maka tidak boleh ganti harapan bergabung
      if (pks.pendamping !== null) return false
      //untuk peserta non dki boleh pindah kelompok sasaran selama belum di set pendamping
      if (pks.peserta.ktp_jakarta == 0) {
        if (pks.pendamping == null) return true
        return false
      }
      //jika berkas pelatihan belum di verifikasi
      //maka masih boleh hapus kelompok sasaran tersebut
      if (pks.profil_type == 'App\\Models\\ProfilMulaiUsaha') {
        if (pks.pelatihan == null) return true
        if (pks.pelatihan.berkas == null) return true
        if (pks.pelatihan.berkas.status == 'menunggu') return true
        if (pks.pendamping == null) return true
        if (pks.pelatihan.angkatan == null) return true
      }

      if (pks.profil_type == 'App\\Models\\ProfilMeningkatkanUsaha') {
        if(!pks.urutan_tahapan && !pks.pendamping) return true
      }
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
          this.$app.route('admin.peserta-profil.kelompok_sasaran_terakhir')
        )

        this.kelompokSasaranTerakhir = data
        if (data.active) this.kelompokSasaranActive = data

        // this.allowDeleteKelompokSasaran = this.allowDelete(
        //   this.kelompokSasaranActive
        // )

        let pks = await this.$http.get(
          this.$app.route('admin.peserta-profil.kelompok_sasaran_done')
        )
        this.pksDone = pks.data

        // if (this.belumInputPelatihan()) {
        //   // this.$app.swal(
        //   //   'Anda belum ikut pelatihan! Silahkan pilih pelatihan yang ingin anda ikuti melalui form berikut ini.'
        //   // )
        //   // this.$router.push({
        //   //   name: 'peserta_pelatihan_card',
        //   //   params: { pks: this.kelompokSasaranActive.slug_path }
        //   // })
        // } else if (this.belumInputBerkasPendaftaran()) {
        //   // this.$app.swal(
        //   //   'Anda belum upload dokumen berkas pendaftaran! Silahkan upload berkas pendaftaran melalui form berikut ini.'
        //   // )
        //   // this.$router.push({ name: 'peserta_dokumen_list' })
        // }

        //jika sudah mengikuti pelatihan maka link ikut pelatihan diganti dengan link buka pelatihan tersebut
        // this.actions = [
        //   {
        //     type: 'route',
        //     title: 'Silahkan pilih pelatihan yang ingin anda ikuti!',
        //     label: 'Ikut Pelatihan',
        //     link: {
        //       name: 'peserta_pelatihan_card',
        //       params: { pks: this.kelompokSasaranActive.slug_path }
        //     }
        //   }
        // ]
        if (this.kelompokSasaranActive.pelatihan !== null) {
          let p = this.kelompokSasaranActive.pelatihan.pelatihan
          let infoBerkas =
            p.berkas_mulai !== null
              ? 'Dari tanggal: <strong>' +
                moment(p.berkas_mulai).format("DD MMM YYYY HH:mm") +
                ' s/d ' +
                moment(p.berkas_selesai).format("DD MMM YYYY HH:mm") +
                '</strong><br />' +
                ' Bertempat di: <strong>' +
                p.berkas_lokasi +
                '</strong><br />' +
                ' Keterangan: <em>' +
                p.berkas_keterangan + '</em>'
              : 'Belum Ada.'
          this.actions = [
            {
              type: 'route',
              title: 'Anda terdaftar sebagai calon peserta pelatihan',
              label: p.nama,
              link: {
                name: 'peserta_pelatihan_card',
                params: { pks: this.kelompokSasaranActive.slug_path }
              }
            },
            {
              type: 'text',
              title:
                'Tahapan selanjutnya adalah pemberkasan, silahkan datang sesuai jadwal dan lokasi sesuai keterangan dibawah',
              label: infoBerkas
            }
          ]
        }else if(!this.isEmptyObject(this.kelompokSasaranActive.pelatihan_antrian)) {
          let antrian = this.kelompokSasaranActive.pelatihan_antrian
          let pelatihan = this.kelompokSasaranActive.pelatihan_antrian.pelatihan
          let info = 'Anda saat ini berada di antrian dengan nomor urut ' + antrian.urutan
          this.actions = [
            {
              type: 'text',
              title:
                'Status kepesertaan anda di pelatihan "'+pelatihan.nama +'" masih dalam antrian',
              label: info
            }
          ]
        }else{
          this.actions = [
            {
              type: 'text',
              title:
                this.kelompokSasaranActive.pendamping !== null
                ? 'Selamat bergabung di Jakpreneur, untuk bantuan silahkan berkoordinasi dengan pendamping anda.'
                : 'Selamat bergabung di Jakpreneur, kami sedang mencarikan pendamping untuk anda.',
              label: ''
            }
          ]
        }
        this.loading = false
      } catch (error) {
        this.loading = false
      }
    },
    belumInputPelatihan() {
      if (
        this.kelompokSasaranActive.pelatihan === null
      ) {
        return true
      }

      return false
    },
    belumInputBerkasPendaftaran() {
      if (this.belumInputPelatihan()) return true
      //satu peserta hanya boleh satu pelatihan di kelompok sasaran tersebut,
      if (this.kelompokSasaranActive.pelatihan.berkas === null) return true
      return false
    },
    async hapusKelompokSasaran() {
      //hapus peserta kelompok sasaran aktif
      let result = await this.$app.swal({
        title:
          'Untuk mengubah harapan bergabung anda harus melakukan pengisian ulang form pendaftaran dan menghapus form pendaftarn sebelumnya.  Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#39d2dd',
        confirmButtonText: 'Ya! Ganti.'
      })

      if (result.value) {
        try {
          let { data } = await this.$http.delete(
            this.$app.route('admin.peserta-profil.hapus_kelompok_sasaran', {
              kelompok_sasaran: this.kelompokSasaranActive.slug_path
            })
          )
          this.$app.noty[data.status](data.message)
          if (data.status == 'success') {
            // this.fetchData()
            // jika belum pernah ikut program pkt maka bisa daftar baru
            if (this.pksDone.length > 0) {
              this.$router.go({ name: 'peserta_pendaftaran_list' })  //refresh
            } else {
              this.$router.push({ name: 'peserta_pendaftaran_create' })
            }
            // jika sudah pernah ikut program pkt maka hanya hapus
          }
        } catch (e) {
          this.$app.error(e)
        }
      }
    }
  }
}
</script>

