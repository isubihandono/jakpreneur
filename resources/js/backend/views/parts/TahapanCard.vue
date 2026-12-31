<template>
  <b-row class="text-center">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-col lg="12" md="12" sm="12">
      <div class="mb-2 mt-2">Tahapan saat ini / terakhir dipilih</div>
      <div class="display-4">
        <b-badge
          pill
          variant="primary"
          v-if="!loading"
          class="text-uppercase jakpreneur-bg scale-min-btn"
        >{{ statusTahapan ? statusTahapan.tahapan.nama : null }}</b-badge>
      </div>
      <div v-if="belumAdaTahapan" v-cloak>
        <p
          class="mt-3 mb-3"
          v-if="adaTahapanActive"
        >
          Anda harus menyelesaikan tahapan <strong>{{ tahapanActive[0].tahapan.nama }}</strong> terlebih dahulu.
        </p>
        <div class="description mt-3" v-if="adaPksActive && !adaTahapanActive">
          <div v-if="dalamPengajuanPelatihan">
            Anda sedang dalam pengajuan <strong>Pelatihan APBD</strong>. Lengkapi berkas anda dan tunggu alokasi jadwal pelatihan dari SKPD terkait.
            <div class="mt-1">
              <b-button pill variant="red-light" size="sm" class="scale-min-btn pr-3 pl-3" @click.stop="cancelPelatihan(true)">
                <i class="fe fe-x"></i> Batalkan Pengajuan
              </b-button>
            </div>
          </div>
          <div v-else-if="dalamPengajuanPelatihanKolab">
            Anda sedang dalam pengajuan pelatihan kolaborasi.
            <div class="mt-1">
              <b-button pill variant="red-light" size="sm" class="scale-min-btn pr-3 pl-3" @click.stop="cancelPelatihan(false)">
                <i class="fe fe-x"></i> Batalkan Pengajuan
              </b-button>
            </div>
          </div>
          <div v-else>
            <p v-if="!loading">
              Anda telah menyelesaikan tahapan ini, klik <b-badge variant="info" pill class="btn-show-tahapan font-weight-bolder" @click="showTahapan = true">disini</b-badge> <br>untuk mengajukan tahapan lain
            </p>
          </div>
        </div>
      </div>
      <div class="mt-2 mb-2">
        <p
          v-if="tahapanNow == 4"
        >
          <b-link class="font-weight-bolder jakpreneur-color" @click="gotoPerizinanList">
            <i class="fe fe-plus"></i> Tambah Perizinan
          </b-link>
        </p>
      </div>
    </b-col>
    <b-col lg="12" md="12" sm="12">
      <div class="d-flex d-flex justify-content-around align-items-end">
        <div>
          <div class="text-small font-weight-bold mb-2">
            Status Verifikasi
          </div>
          <span
            :class="`${getStatus(statusTahapan.status_verifikasi)} text-capitalize`"
          >
            <i :class="`fe fe-${getStatusIcon(statusTahapan.status_verifikasi)}`"></i>
            {{ statusTahapan.status_verifikasi != 'verifikasi_diterima' ? statusTahapan.status_verifikasi : 'Terverifikasi' }}
          </span>
        </div>
        <div>
          <div class="text-small font-weight-bold mb-2">
            Status Validasi
          </div>
          <span
            :class="`${getStatus(statusTahapan.status_validasi)} text-capitalize`"
          >
            <i :class="`fe fe-${getStatusIcon(statusTahapan.status_validasi)}`"></i>
            {{ statusTahapan.status_validasi != 'validasi_diterima' ? statusTahapan.status_validasi : 'Tervalidasi' }}
          </span>
        </div>
      </div>
    </b-col>

    <b-modal
      id="modalTahapan"
      ref="modalTahapan"
      v-model="showTahapan"
      size="xl"
      centered
      no-close-on-esc
      no-close-on-backdrop
      hide-header
    >
      <tahapan-selector
        :tahapan="refTahapans"
        :tahapan-now="tahapanNow"
        :kelompok-sasaran="kelompokSasaran"
        @hide-modal="handleModal"
        @reload="reload"
        :peserta-tahapan="pesertaTahapan">
      </tahapan-selector>
      <template slot="modal-footer">
        <div class="pr-3 pb-3">
          <b-button class="button-later" size="md" variant="link" @click="showTahapan = false">
            Nanti Saja
          </b-button>
        </div>
      </template>
    </b-modal>
  </b-row>
</template>

<script>
import TahapanSelector from './modals/TahapanSelector'

export default {
  name: "TahapanCard",
  components: {
    'tahapan-selector' : TahapanSelector
  },
  props: {
    kelompokSasaran: {
      type: Object
    },
    pesertaTahapan: {
      type: Array
    },
    tahapanNow: {
      type: Number,
      default: 0,
    }
  },
  data() {
    return {
      showTahapan: false,
      refTahapans: [],
      statusTahapan: {},
      tahapanActive: null,
      pksActive: null,
      lastTahapanSelected: null,
      tahapan: [],
      // belumAdaTahapan: false
    }
  },
  computed: {
    belumAdaTahapan: function() {
      if (this.tahapan.length === 0) return false
      return true
    },
    adaTahapanActive: function() {
      if (this.isEmptyObject(this.tahapanActive)) return false
      return this.tahapanActive.length > 0
    },
    dalamPengajuanPelatihan: function() {
      if (this.isEmptyObject(this.pksActive.pelatihan)) return false
      return this.pksActive.pelatihan.pelatihan_angkatan_id == null
    },
    dalamPengajuanPelatihanKolab: function() {
      let orderById =  _.orderBy(this.pksActive.pelatihan_kolaborator, ['id'], ['desc'])

      if (this.isEmptyObject(this.pksActive.pelatihan_kolaborator)
      || orderById[0].status_validasi == 2) return false
      return true
    },
    adaPksActive() {
      return !this.isEmptyObject(this.pksActive)
    }
  },
  async created() {
    this.reload()
  },
  methods: {
    async cancelPelatihan(isApbd) {
      let result = await this.$app.swal({
        title: 'Batalkan pengajuan?',
        text: 'Apakah Anda yakin ingin membatalkan pengajuan pelatihan?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonClass: 'btn-confirm-orange',
        confirmButtonColor: '#ffffff',
        confirmButtonText: 'Ya, Yakin'
      })
      if (result.value) {
        let params = {peserta:this.$app.user.profil.slug_path, is_apbd:isApbd}
        try {
          let { data } = await this.$http.delete(
            this.$app.route('admin.peserta-pelatihan.cancel', params)
          )
          this.$app.noty[data.status](data.message)
          this.reload()
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    checkStatus() {
      if(this.dalamPengajuanPelatihan || this.dalamPengajuanPelatihanKolab || this.adaTahapanActive){
        this.showTahapan = false
      }
      else {
        this.showTahapan = true
      }
    },
    gotoPerizinanList() {
      this.$router.push({name: 'perizinan_usaha_list', params: {pks: this.pksActive.slug_path}})
    },
    async reload() {
      await this.fetchAllTahapan()
      await this.getPksActive()
      await this.getTahapanActive()
      this.checkStatus()
    },
    handleModal(e) {
      this.$emit('reload-all')
      this.showTahapan = e;
    },
    async getPksActive() {
      let urlPksActive = this.$app.route(
        'admin.peserta-profil.kelompok_sasaran_active'
      )

      let dataPksActive = await this.$http.get(urlPksActive)
      this.pksActive = dataPksActive.data
      let lastTahapanSelected = await _.maxBy(this.pksActive.peserta_tahapan, function(o) { return o.created_at });
      this.lastTahapanSelected = lastTahapanSelected
    },
    async getTahapanActive() {
      // this.loading = true
      let peserta_id = this.$app.user.profil.slug_path
      let urlTahapanActive = this.$app.route(
        'admin.peserta-tahapan.tahapan_active',
        {
          peserta: peserta_id
        }
      )

      let dataTahapanActive = await this.$http.get(urlTahapanActive)
      this.tahapanActive = dataTahapanActive.data
      this.loading = false
    },
    getStatus(status) {
      if(status == 'belum') return 'text-secondary'
      return 'text-success'
    },
    getStatusIcon(status) {
      if(status == 'belum') return 'loader'
      return 'check-circle'
    },
    async fetchAllTahapan() {
      this.loading = true
      let {data} = await this.$http.get(
        this.$app.route('admin.tahapan.all')
      )
      this.refTahapans = data

      if(data) {
        let tahapan = await this.refTahapans.find(t => {
          return t.urutan == this.tahapanNow
        })

        this.tahapan = tahapan
        // this.belumAdaTahapan = this.tahapan.length == 0 ? false : true
        // let tahap = await _.filter(this.kelompokSasaran.peserta_tahapan, { 'tahapan_id': tahapan.id });
        let tahap = this.kelompokSasaran.peserta_tahapan.filter(e=>e.tahapan_id == tahapan.id);
        this.statusTahapan = tahap.pop();

        // this.loading = false
      }
    },
  }
}
</script>

<style lang="scss">
  .general-info {
    .btn-show-tahapan {
      cursor:pointer;
    }

    .scale-min-btn {
      transform: scale(.8, .8);
    }
  }
  #modalTahapan {
    .modal-content {
      border: none;
    }
    .modal-footer {
      border-top: none;

      .button-later {
        text-decoration: none;
        transition: all .2s ease;
      }
    }
  }

.btn-confirm-orange {
  border: 2px solid rgb(70, 127, 207) !important;
  font-size: 1rem !important;
  margin-bottom: 5px !important;
}
.btn-confirm-orange {
  color: #ffffff !important;
  background: #f46a46 !important;
  border-color: #f46a46 !important;
}
.btn-confirm-orange:hover {
  background: #fff !important;
  color: #f46a46 !important
}
</style>
