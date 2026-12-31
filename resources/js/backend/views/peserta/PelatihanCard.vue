<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card v-if="noActivePelatihan" v-cloak class="p-3">
      <b-row class="justify-content-center text-center">
        <b-col>
          <p class="h1 font-weight-normal">Belum ada pelatihan yang anda ikuti</p>
          <p class="h2 font-weight-normal">Silakan pilih pelatihan terlebih dahulu</p>
          <b-button
            :to="{name: 'peserta_pelatihan_create', params: {pks: pks}}"
            variant="primary"
            size="lg"
            pill
            class="mt-5 shadow text-uppercase"
          >Ikut Pelatihan</b-button>
        </b-col>
      </b-row>
    </b-card>
    <div v-else>
      <template v-if="jenisPelatihan == 'apbd'">
        <b-card
          v-for="ks in [pesertaPelatihan]"
          :key="ks.id"
        >
          <template slot="header">
            <div class="d-flex w-100 justify-content-between">
              <h3><i class="fe fe-chevrons-right"></i></h3>
              <h3 class="text-left">
                {{ ks.pelatihan.nama }}
              </h3>
              <b-button
                pill
                :variant="getStatusVariant(ks.status)"
                v-text="getStatusLabel(ks.status)"
                class="status-badge"
              >
              </b-button>
            </div>
          </template>
          <template slot="footer">
            <b-button
              v-b-tooltip.hover.top
              :title="ks.berkas !== null ? ks.berkas.catatan_verifikasi : 'Upload dokumen persaratan pendaftaran pelatihan tersebut.'"
              variant="warning"
              class="shadow text-dark"
              @click="openUpload(ks)"
            >
              <span v-if="ks.berkas !== null">
                <i class="fe fe-file"></i> Status Berkas:
                <strong class="text-uppercase">{{ ks.berkas.status }}</strong>
              </span>
              <span v-else>Upload Dokumen</span>
            </b-button>
            <b-button
              v-if="ks.berkas !== null && allowModifyBerkas(ks.berkas)"
              variant="danger"
              @click="hapusBerkas(ks.berkas)"
            >Hapus Berkas</b-button>

            <b-button v-if="ks.absensi !== null" variant="warning">Lihat Absensi</b-button>
          </template>
          <v-modal
            :name="'upload'+ks.id"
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
              :id="ks.berkas !== null ? ks.berkas.slug_path : null"
              :pelatihan="ks"
              @on-cancel="cancelUpload(ks.id)"
              @on-success="closeUploadForm(ks.id)"
            ></pelatihan-dokumen-form>
          </v-modal>

          <v-modal
            :name="'dokumen'+ks.id"
            transition="pop-out"
            classes="upload-modal-class"
            :min-width="200"
            :min-height="200"
            :pivot-y="0.5"
            :adaptive="true"
            :scrollable="true"
            :reset="true"
            width="80%"
            height="auto"
          >
            <dokumen-form @upload-success="closeDokumenForm(ks.id)"></dokumen-form>
          </v-modal>

          <v-modal
            :name="'lihat_upload'+ks.id"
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
            <pelatihan-dokumen-show
              :id="ks.berkas !== null ? ks.berkas.slug_path : null"
              :pelatihan="ks"
              @on-close="closLihatUpload(ks.id)"
            ></pelatihan-dokumen-show>
          </v-modal>

          <form>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Jenis Pelatihan</label>
              <div class="col-md-9">
                <p class="border rounded p-3 text-uppercase">{{ jenisPelatihan }}</p>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Lokasi Pelatihan</label>
              <div class="col-md-9">
                <p class="border rounded p-3">{{ ks.pelatihan.lokasi }}</p>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">SKPD Penyelenggara</label>
              <div class="col-md-9">
                <p class="border rounded p-3">{{ ks.pelatihan.skpd.nama }}</p>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Keterangan</label>
              <div class="col-md-9">
                <p class="border rounded p-3">{{ ks.pelatihan.keterangan }}</p>
              </div>
            </div>
          </form>
          <b-card bg-variant="light" text-variant="dark">
            <h4 class="card-header">Jadwal Pelatihan</h4>
            <b-row v-if="ks.angkatan === null" class="justify-content-center">
              <b-col xl="12">
                <h5 class="m-3">Belum dialokasikan jadwal pelatihan.</h5>
              </b-col>
            </b-row>
            <b-row v-else class="justify-content-center my-3">
              <b-col xl="12">
                <div class="form-group row">
                  <label class="col-md-3 col-form-label">Angkatan</label>
                  <div class="col-md-9">
                    <p class="border rounded p-3">{{ ks.angkatan.nama }}</p>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-3 col-form-label">Jadwal Pelatihan</label>
                  <div class="col-md-9">
                    <p class="border rounded p-3">{{ ks.angkatan.mulai }} s/d {{ ks.angkatan.selesai }}</p>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-3 col-form-label">Keterangan</label>
                  <div class="col-md-9">
                    <p class="border rounded p-3">{{ ks.angkatan.keterangan }}</p>
                  </div>
                </div>
              </b-col>
            </b-row>
          </b-card>
          <b-btn v-b-toggle="'dok'+ks.id" variant="info" class="btn-pill my-1">
            {{ ks.pelatihan.dokumen.nama }}:
            <i class="fe fe-chevrons-down"></i>
          </b-btn>
          <b-collapse visible :id="'dok'+ks.id" class="mt-2">
            <b-card text-variant="dark">
              <ul>
                <li v-for="d in ks.pelatihan.dokumen.ceklis" :key="d.id">
                  {{ d.nama_dokumen }}
                  <b-badge>{{ d.wajib ? 'wajib' : 'opsional' }}</b-badge>
                </li>
              </ul>
            </b-card>
          </b-collapse>
        </b-card>
      </template>
      <template v-else>
        <b-card
          v-for="ks in [pesertaPelatihan]"
          :key="ks.id"
          class="p-3"
        >
          <template slot="header">
            <div class="d-flex w-100 justify-content-between">
              <h3><i class="fe fe-chevrons-right"></i></h3>
              <h3 class="text-left text-uppercase">
                {{ ks.pelatihan.nama_pelatihan }}
              </h3>
              <b-button
                pill
                :variant="getStatusVariant(ks.status)"
                v-text="getStatusLabel(ks.status)"
                class="status-badge"
              >
              </b-button>
            </div>
          </template>
          <form>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Jenis Pelatihan</label>
              <div class="col-md-9">
                <p class="border rounded p-3 text-uppercase">{{ jenisPelatihan }}</p>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Lokasi Pelatihan</label>
              <div class="col-md-9">
                <p class="border rounded p-3">{{ ks.pelatihan.lokasi_pelatihan }}</p>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Penyelenggara</label>
              <div class="col-md-9">
                <template v-for="penyelenggara in ks.pelatihan.penyelenggara_detail">
                  <b-badge :key="penyelenggara.id" pill variant="success" class="mr-1 p-2">{{ penyelenggara.nama_penyelenggara }}</b-badge>
                </template>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Keterangan</label>
              <div class="col-md-9">
                <p class="border rounded p-3">{{ ks.pelatihan.keterangan_pelatihan }}</p>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-3 col-form-label">Jadwal Pelatihan</label>
              <div class="col-md-9">
                <template v-if="hasEndDate(ks.pelatihan.tanggal_pelatihan_selesai)">
                  <p class="border rounded p-3">{{ ks.pelatihan.tanggal_pelatihan }} s/d {{ ks.pelatihan.tanggal_pelatihan_selesai }}</p>
                </template>
                <template v-else>
                  <p class="border rounded p-3">{{ ks.pelatihan.tanggal_pelatihan }}</p>
                </template>
              </div>
            </div>
          </form>
        </b-card>
      </template>
    </div>
  </div>
</template>

<script>
// import UploadFile from '../parts/UploadFile'
import DokumenForm from './DokumenForm'
import PelatihanDokumenForm from './PelatihanDokumenForm'
import PelatihanDokumenShow from './PelatihanDokumenShow'
import moment from 'moment'

export default {
  name: 'PelatihanCard',
  components: {
    DokumenForm,
    PelatihanDokumenForm,
    PelatihanDokumenShow
  },
  props: ['pks'], //passing to PelatihanForm
  data() {
    return {
      loading: false,
      jenisPelatihan: null,
      pesertaPelatihan: null
    }
  },
  computed: {
    noActivePelatihan: function() {
      //pelatihan aktif itu yang statusnya berlum divalidasi dan didaftarkan pada periode saat ini

      // if (this.pesertaPelatihan.length == 0) return true
      // let active = this.pesertaPelatihan.filter(item => {
      //   let now = new Date().getFullYear()
      //   let periode = new Date(item.created_at).getFullYear()
      //   if (item.angkatan !== null) {
      //     //jika angkatan sudah diset maka periode yg dipake yg di jadwal pelatihan mulai
      //     periode = new Date(item.angkatan.mulai).getFullYear()
      //   }
      //   return item.status !== 'validasi_diterima' && now == periode
      // })

      //jika peserta belum mendaftar pelatihan
      if (this.pesertaPelatihan === null || _.isEmpty(this.pesertaPelatihan)) return true
      // //jika pelatihan tersebut sudah selesai
      // if (this.pesertaPelatihan.status === 'validasi_diterima') return true

      // //jika pelatihan tersebut sudah lewat tahun anggaran
      // let now = new Date().getFullYear()
      // let periode = new Date(this.pesertaPelatihan.created_at).getFullYear()
      // if (this.pesertaPelatihan.angkatan !== null) {
      //   //jika angkatan sudah diset maka periode yg dipake yg di jadwal pelatihan mulai
      //   periode = new Date(this.pesertaPelatihan.angkatan.mulai).getFullYear()
      // }
      // if (periode !== now) return true

      return false
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    hasEndDate(date) {
      return moment(date).isValid()
    },
    async fetchData() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.peserta_pelatihan', {
            kelompok_sasaran: this.pks
          })
        )

        this.loading = false
        this.jenisPelatihan = data.jenis_pelatihan
        this.pesertaPelatihan = data.peserta_pelatihan
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
      this.loading = false
    },
    getStatusVariant(msg) {
      if (msg == 'verifikasi_diterima') return 'primary'
      if (msg == 'validasi_diterima') return 'success'
      if (msg == 'verifikasi_ditolak') return 'danger'
      if (msg == 'validasi_ditolak') return 'danger'
      return 'info'
    },
    getStatusLabel(msg) {
      if (msg == 'verifikasi_diterima') return 'Verifikasi Ok'
      if (msg == 'validasi_diterima') return 'Selesai'
      if (msg == 'verifikasi_ditolak') return 'Verifikasi Ditolak'
      if (msg == 'validasi_ditolak') return 'Validasi Ditolak'
      return 'Dalam Proses'
    },
    closeUploadForm(id) {
      //close the upload form on success event
      this.$modal.hide('upload' + id)
      this.fetchData()
    },
    closeDokumenForm(id) {
      //close the upload form on success event
      this.$modal.hide('dokumen' + id)
      this.$app.noty.success('File Dokumen Telah Diupload.')
      this.$router.push({ name: 'peserta_dokumen_list' })
    },
    cancelUpload(id) {
      this.$modal.hide('upload' + id)
    },
    closLihatUpload(id) {
      this.$modal.hide('lihat_upload' + id)
    },
    openUpload(ks) {
      //upload dokumen semua disatukan di dokumen peserta
      this.$modal.show('dokumen' + ks.id)
      // this.$router.push({ name: 'peserta_dokumen_list' })
      return

      // //jika sudah diverifikasi maka tampilkan berkas dalam mode view
      // if (this.allowModifyBerkas(ks.berkas)) {
      //   this.$modal.show('upload' + ks.id)
      // } else {
      //   this.$modal.show('lihat_upload' + ks.id)
      // }
    },
    allowModifyBerkas(berkas) {
      //berkas boleh dihapus jika status bukan verifikasi_diterima
      if (berkas === null) return true
      if (berkas.status !== 'verifikasi_diterima') return true
      return false
    },
    async hapusBerkas(berkas) {
      //hapus peserta kelompok sasaran aktif
      let result = await this.$app.swal({
        title:
          'Anda yakin akan menghapus berkas pendaftaran pelatihan tersebut?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#39d2dd',
        confirmButtonText: 'Ya! Hapus.'
      })

      if (result.value) {
        try {
          let { data } = await this.$http.delete(
            this.$app.route('admin.pelatihan-pemberkasan.destroy', {
              pelatihan_pemberkasan: berkas.slug_path
            })
          )
          this.$app.noty[data.status](data.message)
          //refresh data on success
          if (data.status == 'success') this.fetchData()
        } catch (e) {
          this.$app.error(e)
        }
      }
    }
  }
}
</script>

<style>
.text-middle {
  text-align: center;
  vertical-align: middle;
  line-height: 42px;
  margin-bottom: 0px;
}
.size-modal-content {
  padding: 0px;
  font-style: 13px;
}
.v--modal-overlay {
  z-index: 9999;
  background: rgba(0, 0, 0, 0.5);
}
.upload-modal-class {
  border-radius: 5px;
  background: #f7f7f7;
  box-shadow: 5px 5px 30px 0px rgba(46, 61, 73, 0.6);
}
.pop-out-enter-active,
.pop-out-leave-active {
  transition: all 0.5s;
}
.pop-out-enter,
.pop-out-leave-active {
  opacity: 0;
  transform: translateY(24px);
}
.status-badge {
  cursor:default !important;
}
</style>
