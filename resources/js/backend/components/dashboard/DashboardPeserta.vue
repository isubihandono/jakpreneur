<template>
  <div>
    <div class="text-left pb-3 greeting">
      <b-card class="mt-4 jakpreneur-bg text-white">
        <div class="float-right">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Reload All"
            @click.stop="reloadAll"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
        <b-row>
          <b-col xl="2" lg="2" md="4" sm="4">
            <div :class="`maskot-${gender}`"></div>
          </b-col>
          <b-col xl="10" lg="10" md="8" sm="8">
            <div class="info-skpd pl-4">
              <ve-loading
                :active="loading"
                :is-full-screen="false"
                spinner="spinner"
                color="#fff"
                background-color="rgba(244, 106, 70, .9)"
                size="65"></ve-loading>
              <h4 class="font-weight-normal mb-3">
                Selamat Datang di <span class="font-weight-bold">Jakpreneur</span> Pemprov DKI Jakarta <br>
              </h4>
              <h4 class="font-weight-normal mb-2">Saat ini anda terdaftar sebagai :</h4>
              <h2 class="mb-2">
                {{ namaKelompokSasaran }}
              </h2>
              <h4 class="mb-0">
                {{ namaSkpd }}
              </h4>
            </div>
          </b-col>
        </b-row>
      </b-card>
    </div>

    <b-row class="justify-content-center dashboard">
      <b-col xl="6" md="12" sm="12">
        <b-card
          class="general-info"
        >
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <template slot="header">
            <h2 class="card-title font-weight-bold">Info Umum</h2>
            <div class="card-options">
              <b-button
                size="sm"
                variant="secondary"
                pill
                v-b-tooltip.hover
                title="History Tahapan"
                @click="showHistory()"
              >
                <i class="fe fe-book-open"></i>
              </b-button>
            </div>
          </template>
          <b-tabs align="center">
            <template v-if="kelompokSasaranActive">
              <b-tab active>
                <template slot="title">
                  <i class="fe fe-trending-up mr-2"></i>Tahapan
                </template>
                <TahapanCard
                  :kelompok-sasaran="kelompokSasaranActive"
                  :tahapan-now="urutanNow"
                  :peserta-tahapan="pesertaTahapans"
                  :tahapan="tahapans">
                </TahapanCard>
              </b-tab>
              <b-tab>
                <template slot="title">
                  <i class="fe fe-users mr-2"></i>Pendamping
                </template>
                <MiniProfile :profile="kelompokSasaranActive.pendamping" type="1"></MiniProfile>
              </b-tab>
              <b-tab>
                <template slot="title">
                  <i class="fe fe-user-check mr-2"></i>Kasatpel
                </template>
                <MiniProfile :profile="kelompokSasaranActive.kasatpel" type="2"></MiniProfile>
              </b-tab>
            </template>
          </b-tabs>
        </b-card>
      </b-col>
      <b-col xl="6" md="12" sm="12">
        <b-card
          class="general-info"
        >
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <template slot="header">
            <h2 class="card-title font-weight-bold">Profil Usaha</h2>
          </template>
          <b-tabs align="center">
            <b-tab>
              <template slot="title">
                <i class="fe fe-home mr-2"></i>Profil Usaha
              </template>
              <div>
                <ProfilUsaha ref="profilUsaha" v-if="!loading" :peserta-id="pesertaId"></ProfilUsaha>
              </div>
            </b-tab>
            <b-tab>
              <template slot="title">
                <i class="fe fe-box mr-2"></i>Produk Usaha
              </template>
              <div>
                <ProdukUsaha ref="produkUsaha" v-if="!loading" :kelompok-sasaran="kelompokSasaranActive"></ProdukUsaha>
              </div>
            </b-tab>
          </b-tabs>
        </b-card>
      </b-col>
      <b-col xl="12" md="12" sm="12">
        <b-card>
          <template slot="header">
            <h2 class="card-title font-weight-bold">Statistik</h2>
          </template>
          <b-row>
            <b-col xl="4" md="12" sm="12" ref="chartOmset">
              <p class="h4 text-center pb-3">Omset</p>
              <!-- <ErrorMessage
                message="Under Development"
                :font-size="20"
                image="/assets/jakpreneur/under_development.svg"
                :image-size="200"
              ></ErrorMessage> -->
              <ve-loading :active="loadingSeriesOmset" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <figure style="margin-top: -60px;">
                <chart
                  :options="series_omset"
                  :init-options="initOptions"
                  ref="lineOmset"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-col>
            <b-col xl="4" md="12" sm="12" ref="chartAset">
              <p class="h4 text-center pb-3">Aset</p>
              <!-- <ErrorMessage
                message="Under Development"
                :font-size="20"
                image="/assets/jakpreneur/under_development.svg"
                :image-size="200"
              ></ErrorMessage> -->
              <ve-loading :active="loadingSeriesAset" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <figure style="margin-top: -60px;">
                <chart
                  :options="series_aset"
                  :init-options="initOptions"
                  ref="lineAmset"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-col>
            <b-col xl="4" md="4" sm="6">
              <p class="h4 text-center pb-3">Tenaga Kerja</p>
              <!-- <ErrorMessage
                message="Under Development"
                :font-size="20"
                image="/assets/jakpreneur/under_development.svg"
                :image-size="200"
              ></ErrorMessage> -->
              <ve-loading :active="loadingSeriesTenagaKerja" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <figure style="margin-top: -60px;">
                <chart
                  :options="series_tenaga_kerja"
                  :init-options="initOptions"
                  ref="lineTenagaKerja"
                  :theme="theme"
                  autoresize
                ></chart>
              </figure>
            </b-col>
          </b-row>
        </b-card>
      </b-col>

      <b-col xl="12" v-if="false">
        <b-card class="mt-2 info-pelatihan" v-if="(typeof kelompokSasaran[0] !== 'undefined' && !isEmptyObject(kelompokSasaran[0].pelatihan))">
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <h3 class="text-left" v-b-tooltip.hover.left title="Nama Pelatihan">
            <strong>{{ kelompokSasaran[0].pelatihan.pelatihan.nama }}</strong>
          </h3>
          <h5 class="text-left" v-b-tooltip.hover.left title="SKPD Penyelenggara">
            <fa-icon icon="building" class="mr-2"></fa-icon>
            <strong>{{ kelompokSasaran[0].pelatihan.pelatihan.skpd.nama }}</strong>
          </h5>
          <h5 class="text-left" v-b-tooltip.hover.left title="Lokasi Pelatihan">
            <fa-icon icon="map-marker" class="mr-2"></fa-icon>
            <strong>{{ kelompokSasaran[0].pelatihan.pelatihan.lokasi }}</strong>
          </h5>
        </b-card>
      </b-col>
      <b-col xl="12" v-if="true">
        <b-card v-if="false">
          <span class="card-title" slot="header">
            <h3 class="text-middle">
              Posisi Tahapan Peserta :
              <strong>{{ namaKelompokSasaran }}</strong>
            </h3>
          </span>
          <progress-stepper :steps="tahapans" :user-steps="pesertaTahapans" :current-step="tahapNow"></progress-stepper>
        </b-card>
        <b-jumbotron v-if="completed">
          <template slot="header">
            <span
              class="text-uppercase"
            >SELAMAT ANDA TELAH MENYELESAIKAN TAHAPAN JAKPRENEUR DKI JAKARTA UNTUK KELOMPOK SASARAN {{ namaKelompokSasaran }} PERIODE {{ kelompokSasaranActive.periode }}, SALAM SUKSES SELALU</span>
          </template>
        </b-jumbotron>
        <realisasi-card v-if="urutanNow !== null" :id="$app.profil.slug_path" :urutan="urutanNow"></realisasi-card>
      </b-col>
      <b-modal
        id="pendaftaran-peserta"
        class="pendaftaran-peserta"
        v-model="showPopUp"
        :size="!hasKelompokSasaran && !hasPendamping ? 'xl' : 'lg'"
        centered
        no-close-on-backdrop
        no-close-on-esc
        hide-header
        hide-footer
        title="Pendaftaran Peserta Jakpreneur"
      >
        <div :class="hasKelompokSasaran && !hasPendamping ? 'p-5' : ''">
          <div class="button-action">
            <b-button
              pill
              size="sm"
              variant="danger"
              v-if="hasKelompokSasaran"
              v-b-tooltip.hover.left
              @click="hapusKelompokSasaran"
              title="Ganti Harapan Bergabung"><i class="fe fe-file-minus"></i></b-button>
            <b-button
              pill
              size="sm"
              variant="secondary"
              v-b-tooltip.hover.left
              @click="handleLogout"
              title="Logout"><i class="fe fe-log-out"></i></b-button>
          </div>
          <PendaftaranForm :is-popup="true" v-if="!hasKelompokSasaran && !hasPendamping"></PendaftaranForm>
          <div v-else class="text-center">
            <div class="h3 font-weight-normal">
              <b-row class="pb-0 pt-0 pl-4 pr-4">
                <b-col lg="2" md="2" sm="12" class="d-none d-lg-block d-md-block">
                  <img class="maskot-img" src="/assets/jakpreneur/maskot-male.png" width="160px">
                </b-col>
                <b-col lg="10" md="10" sm="12" class="ml-n3">
                  <div class="w-100 mx-auto mt-0 mb-4 text-left pl-1 pb-1">
                    <div class="h4 mb-3">Hai, {{ $app.user.name }}</div>
                    <p class="h6 font-weight-normal" style="line-height: 1.6rem">
                      Mohon ditunggu,<br>Tim <span class="jakpreneur-color">Jakpreneur</span> akan mencarikan pendamping untuk membantu anda dalam mengikuti program <span class="jakpreneur-color">Jakpreneur</span>. Laman informasi <span class="jakpreneur-color">Jakpreneur</span> anda akan bisa diakses setelah Anda mendapatkan pendamping. Terima Kasih
                    </p>
                  </div>
                  <p class="h6 font-weight-bold mt-2 text-left">Untuk informasi lebih lanjut silahkan hubungi narahubung berikut : </p>
                  <div class="contact-kasatpel text-left mt-2">
                    <div class="h5 mb-3">Narahubung</div>
                    <div class="h6 font-weight-normal mb-2">{{ kasatpel ? kasatpel.nama : null }}</div>
                    <div class="h6 font-weight-normal mb-2">{{ kasatpel ? kasatpel.ponsel : null }}</div>
                    <div class="h6 font-weight-normal mb-0">{{ kasatpel ? kasatpel.nama_skpd : null }}</div>
                    <div class="mb-0 icon-phone">
                      <i class="fe fe-phone"></i>
                    </div>
                  </div>
                </b-col>
              </b-row>
            </div>
          </div>
        </div>
      </b-modal>
    </b-row>

    <!-- modal showHistoryTahapan -->
    <b-modal size="lg" id="form-filter-tanggal" hide-footer scrollable v-model="showHistoryTahapan">
      <template slot="modal-title">History Tahapan Peserta</template>
      <b-row>
        <b-col v-if="(typeof kelompokSasaran[0] !== 'undefined')">
          <b-card class="shadow-none" v-for="histories in orderedUrutan" :key="histories.id">
            <li class="media">
              <div class="media-body">
                <div class="media-title">
                  {{ histories.tahapan.urutan+'. '+histories.tahapan.nama }}
                  <b-badge
                    v-if="histories.selesai == 1"
                    v-b-tooltip.hover
                    variant="success"
                    title="Tahapan Sudah Selesai"
                  >
                    <i class="fe fe-check"></i>
                  </b-badge>
                  <b-badge
                    v-if="histories.selesai == 0"
                    v-b-tooltip.hover
                    variant="primary"
                    title="Anda Sedang Berada Ditahapan Ini"
                  >
                    <i class="fe fe-info"></i>
                  </b-badge>
                </div><hr>
                <span class="text-small text-muted">Tanggal Verifikasi : {{ histories.tgl_verifikasi | formatDateFull }}</span>
                <span class="text-small text-muted">Tanggal Validasi : {{ histories.tgl_validasi | formatDateFull }}</span>
              </div>
            </li>
          </b-card>
        </b-col>
        <b-col>
          <li class="media">
            <div class="media-body" v-if="(typeof kelompokSasaran[0] !== 'undefined')">
              <div v-if="kelompokSasaran[0].pelatihan">
                <div class="media-title">
                  Pelatihan Peserta
                </div><hr>
                <b-row>
                  <b-col md="3">
                    <span class="text-small">Nama Pelatihan</span>
                  </b-col>
                  <b-col md="9" class="mb-6">
                    <span class="text-small">{{ kelompokSasaran[0].pelatihan.pelatihan.nama }}</span>
                  </b-col>
                  <b-col md="3">
                    <span class="text-small">Lokasi</span>
                  </b-col>
                  <b-col md="9" class="mb-5">
                    <span class="text-small">{{ kelompokSasaran[0].pelatihan.pelatihan.lokasi }}</span>
                  </b-col>
                  <b-col md="3">
                    <span class="text-small">Keterangan</span>
                  </b-col>
                  <b-col md="9" class="mb-5">
                    <span class="text-small">{{ kelompokSasaran[0].pelatihan.pelatihan.keterangan }}</span>
                  </b-col>
                </b-row>
              </div>
              <div v-if="kelompokSasaran[0].pelatihan_kolaborator[0]">
                <div class="media-title">
                  Pelatihan Kolaborasi
                </div><hr>
                <div v-for="pelatihan_kolaborasi in orderedPelatihanKolab" :key="pelatihan_kolaborasi.id">
                  <b-row>
                    <b-col md="3">
                      <span class="text-small">Nama Pelatihan</span>
                    </b-col>
                    <b-col md="9" class="mb-3">
                      <span class="text-small">{{ pelatihan_kolaborasi.pelatihan_kolaborasi.nama_pelatihan }}</span>
                    </b-col>
                    <b-col md="3">
                      <span class="text-small">Lokasi</span>
                    </b-col>
                    <b-col md="9" class="mb-3">
                      <span class="text-small">{{ pelatihan_kolaborasi.pelatihan_kolaborasi.lokasi_pelatihan }}</span>
                    </b-col>
                    <b-col md="3">
                      <span class="text-small">Keterangan</span>
                    </b-col>
                    <b-col md="9" class="mb-3">
                      <span class="text-small">{{ pelatihan_kolaborasi.pelatihan_kolaborasi.keterangan_pelatihan }}</span>
                    </b-col>
                    <b-col md="3">
                      <span class="text-small">Tanggal Pelatihan</span>
                    </b-col>
                    <b-col md="9" class="mb-3">
                      <span class="text-small">{{ pelatihan_kolaborasi.pelatihan_kolaborasi.tanggal_pelatihan | formatDateFull }}</span>
                    </b-col>
                  </b-row>
                  <hr class="mt-3 mb-3">
                </div>
              </div>
            </div>
          </li>
        </b-col>
      </b-row>
    </b-modal>
  </div>
</template>

<script>
import ProgressStepper from '../Plugins/stepper/ProgressStepper'
import RealisasiCard from '../../views/tahapan/RealisasiCard'
import PendaftaranForm from '../../views/peserta/PendaftaranForm'
import MiniProfile from '../../views/parts/MiniProfile'
import TahapanCard from '../../views/parts/TahapanCard'
import ProfilUsaha from '../../components/ProfilUsaha'
import ProdukUsaha from '../../components/ProdukUsaha'
import ErrorMessage from '../../../components/error/ErrorMessage'

// chart for statistic
import ECharts from 'vue-echarts'

import 'echarts/lib/chart/line'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'
import 'echarts/theme/shine'

import * as series from '../../../frontend/data/pkt'

export default {
  name: 'DashboardPeserta',
  components: {
    ProgressStepper,
    RealisasiCard,
    PendaftaranForm,
    MiniProfile,
    TahapanCard,
    ProfilUsaha,
    ProdukUsaha,
    ErrorMessage,
    chart: ECharts,
  },
  data() {
    return {
      theme: 'shine',
      loading: false,
      loadingSeriesOmset: false,
      loadingSeriesAset: false,
      loadingSeriesTenagaKerja: false,
      showHistoryTahapan: false,
      kelompokSasaran: [],
      urutanNow: null,
      tahapNow: null,
      completed: false,
      showPopUp: false,
      isMounted: false,
      kasatpel: null,

      initOptions: {
        renderer: 'canvas'
      },
      series_omset: {},
      series_aset: {},
      series_tenaga_kerja: {},
      // pesertaId: null
    }
  },
  computed: {
    orderedUrutan: function () {
      return _.orderBy(this.kelompokSasaran[0].peserta_tahapan, ['tahapan.urutan'], ['desc'])
    },
    orderedPelatihanKolab: function () {
      return _.orderBy(this.kelompokSasaran[0].pelatihan_kolaborator, ['pelatihan_kolaborasi.tanggal_pelatihan'], ['desc'])
    },
    pesertaId() {
      return this.$app.user.profil.slug_path
    },
    kelompokSasaranActive: function() {
      if (this.kelompokSasaran.length == 0) return null
      let active = this.kelompokSasaran.filter(item => {
        return item.active
      })
      return active.length == 0 ? this.kelompokSasaran[0] : active[0] //ambil hanya active pertama saja
    },
    tahapans: function() {
      if (this.kelompokSasaranActive === null) return []
      let items = this.kelompokSasaranActive.kelompok_sasaran.tahapans.map(
        item => {
          return {
            id: item.id,
            urutan: item.urutan,
            label: item.nama,
            title: item.urutan,
          }
        }
      )
      return items
    },
    pesertaTahapans: function() {
      if (this.kelompokSasaranActive === null) return []
      let items = this.kelompokSasaranActive.peserta_tahapan.map(
        item => {
          return {
            id: item.tahapan_id,
            urutan: item.tahapan.urutan,
            label: item.tahapan.nama,
            title: item.tahapan.urutan,
            selesai: item.selesai,
            active: item.active
          }
        }
      )

      return items
    },
    namaKelompokSasaran: function() {
      //hanya peserta tahapan yang sudah selesai (active false)
      if (this.kelompokSasaranActive === null) return ''
      return this.kelompokSasaranActive.kelompok_sasaran.nama
    },
    hasPendamping: function() {
      let pendamping = this.kelompokSasaran.filter(item => {
        return item.pendamping
      })

      if(pendamping.length === 0) return false
      return true
    },
    hasKelompokSasaran: function() {
      return !this.isEmptyObject(this.kelompokSasaranActive)
    },
    namaSkpd() {
      if(this.kelompokSasaranActive) {
        if(this.kelompokSasaranActive.pelatihan) {
          return this.kelompokSasaranActive.pelatihan.pelatihan.skpd.nama
        }
        if(this.kelompokSasaranActive.peserta.skpd) {
          return this.kelompokSasaranActive.peserta.skpd.nama
        }
      }

      return ''
    },
    gender() {
      if(this.$app.user) {
        return this.$app.user.profil.jenis_kelamin == 2 ? 'male' : 'female'
      }

      return 'female'
    }
  },
  async created() {
    await this.fetchData()
    this.tahapNow = this.getTahapNow()

    // this.pesertaId = this.$app.user.profil.slug_path
    if((this.tahapNow == 1 || this.tahapNow == 0) && !this.hasPendamping) {
      this.showPopUp = true
    }

    if(this.hasKelompokSasaran && !this.hasPendamping) {
      this.fetchKasatpel()
    }
  },
  methods: {
    showHistory() {
      this.showHistoryTahapan = true
    },
    async reloadAll() {
      this.kelompokSasaran = []
      this.pesertaTahapan = []

      this.tahapanNow = null
      await this.fetchData()
      this.tahapNow = await this.getTahapNow()

      if((this.tahapNow == 1 || this.tahapNow == 0) && !this.hasPendamping) {
        this.fetchKasatpel()
        this.showPopUp = true
      }
    },
    async handleLogout() {
      let result = await this.$app.swal({
        title: 'Apakah Anda yakin ingin keluar?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#cd201f',
        confirmButtonText: 'Ya, Logout'
      })
      if (result.value) {
        return window.location.replace(this.$app.route('auth.admin.logout'));
      }
    },
    async hapusKelompokSasaran() {
      //hapus peserta kelompok sasaran aktif
      let result = await this.$app.swal({
        title: 'Apakah Anda yakin?',
        text: 'Setelah ganti harapan bergabung, anda harus melakukan pengisian ulang form pendaftaran dan menghapus form pendaftaran sebelumnya',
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
            window.location.reload()
            // this.fetchData()
            // jika belum pernah ikut program pkt maka bisa daftar baru
            // if (this.pksDone.length > 0) {
            //   this.$router.go({ name: 'peserta_pendaftaran_list' })  //refresh
            // } else {
            //   this.$router.push({ name: 'peserta_pendaftaran_create' })
            // }
            // jika sudah pernah ikut program pkt maka hanya hapus
          } else {
            if(data.data == 'has_pendamping') {
              window.location.reload()
            }
          }
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    async fetchData() {
      let vm = this

      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.kelompok_sasaran')
        )
        this.kelompokSasaran = data
        this.loading = false
      } catch (error) {
        this.loading = false
      }

      this.loadingSeriesOmset = true
      this.$http.get(
        route('admin.dashboard.statistik_omset')
      ).then(Omset => {
        vm.series_omset = series.getOmset(Omset.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesOmset = false)

      this.loadingSeriesAset = true
      this.$http.get(
        route('admin.dashboard.statistik_aset')
      ).then(Aset => {
        vm.series_aset = series.getAset(Aset.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesAset = false)

      this.loadingSeriesTenagaKerja = true
      this.$http.get(
        route('admin.dashboard.statistik_tenaga_kerja')
      ).then(TenagaKerja => {
        vm.series_tenaga_kerja = series.getTenagaKerja(TenagaKerja.data)
      }).catch(error => {
        vm.$app.error(error)
      }).finally(()=> vm.loadingSeriesTenagaKerja = false)

    },
    async fetchKasatpel() {
      this.loading = true
      try {
        let ks = this.kelompokSasaran[0]
        let skpd_id = ks.peserta.skpd_id
        let { data } = await this.$http.get(
          this.$app.route('admin.kasatpel.random', {skpd:skpd_id})
        )
        this.kasatpel = data
        this.loading = false
      } catch (error) {
        this.loading = false
      }
    },
    getTahapNow() {
      //ambil tahapan saat ini
      if (this.kelompokSasaranActive === null) return 0

      //jika tidak ada kelompoksasaran aktif coba ambil kelompoksasaran terakhir
      let kelompokSasaran = this.kelompokSasaranActive
      // if (this.kelompokSasaranActive === null) {
        //   if (this.kelompokSasaran.length == 0) return 0
      //   kelompokSasaran = this.kelompokSasaran[0]
      // }
      let tahap = _.map(kelompokSasaran.peserta_tahapan, function(item) {
        return item
      })
      // let length = tahap.length
      if (
        // kelompokSasaran.kelompok_sasaran.tahapans.length == length
        kelompokSasaran.status === 'done'
      ) {
        this.completed = true //tampilkan ucapan selamat
        this.urutanNow = null //hide realisasi card
      } else {
        // this.urutanNow = length + 1
        // if(!_.isEmpty(tahap)) {
        let thpn = _.maxBy(tahap, function(o) { return o.created_at_original; })
        this.urutanNow = thpn.tahapan.urutan
        // this.urutanNow = tahap[0].tahapan.urutan
        // }
        // this.urutanNow = 1
      }

      // return length
      // return this.urutanNow - 1
      return tahap[0].tahapan.urutan
      // return tahap[0].tahapan.urutan - 1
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
.card-header {
  border-bottom: none !important;
}
.info-pelatihan {
  padding: 0.5rem !important;
  border-radius: 0.5rem;
}

#form-filter-tanggal___BV_modal_body_ .card.shadow-none
.card-body {
  padding: 0 .5rem;
}

#form-filter-tanggal___BV_modal_body_ hr{
  margin-top: .3rem;
  margin-bottom: .2rem;
}

#form-filter-tanggal___BV_modal_body_ .media-body .text-small{
  display: block;
  /* color: rgb(236, 234, 234) !important; */
  font-size: 14px;
}

/* #form-filter-tanggal___BV_modal_body_ .card.shadow-none
.card-body > .media > .media-body .media-title{
  font-size: 20px;
  font-weight: 500;
} */

#form-filter-tanggal___BV_modal_body_ .media-title{
  font-size: 20px;
  font-weight: 500;
}

.text-history-tahapan{
  display: block;
  background-color:  rgba(244, 106, 70, .8);
  padding: .5rem;
  color: #fff;
  /* text-align: center; */
  border-radius: 10px;
}
</style>

<style lang="scss">
  #pendaftaran-peserta {
    .v-select .dropdown-toggle {
      border: 1px solid rgba(0, 40, 100, 0.12) !important;
      border-radius: 3px;
      line-height: 1.5;
    }
    .modal-header {
      border-bottom: none !important;
    }
    .modal-content {
      .button-action {
        position: absolute;
        right: 30px;
        top: 30px;
        z-index: 99;
      }
      border: none !important;
    }
    .modal-body {
      .card {
        box-shadow: none;
        .card-footer {
          border-top: none;
        }
      }
    }
  }
</style>
<style lang="scss">
  .greeting {
    margin-top: 3rem;
    .maskot-female {
      background-image: url('/assets/jakpreneur/maskot-female.png');
      background-repeat: no-repeat;
      width: 170px;
      height: 210px;
      position: absolute;
      bottom: -24px;
    }
    .maskot-male {
      background-image: url('/assets/jakpreneur/maskot-male.png');
      background-repeat: no-repeat;
      width: 190px;
      height: 210px;
      position: absolute;
      bottom: -24px;
    }
    .info-skpd {
      padding: .3rem 0;
      min-height: 122px;
    }
  }
  #pendaftaran-peserta {
    .v-select .dropdown-toggle {
      border: 1px solid rgba(0, 40, 100, 0.12) !important;
      border-radius: 3px;
      line-height: 1.5;
    }
    .modal-header {
      border-bottom: none !important;
    }
    .modal-content {
      border: none !important;
    }
    .modal-body {
      min-height: 250px;
      .card {
        box-shadow: none;
        .card-footer {
          border-top: none;
        }
      }
      .maskot-img {
        position: absolute;
        bottom: -35px;
        left: -99px;
      }
      .contact-kasatpel {
        background-color: rgba(244, 106, 70, .8);
        color: rgb(255, 255, 255);
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        border-radius: .5rem;
        padding: 1.25rem 1.5rem ;
        position: relative;

        .icon-phone {
          position: absolute;
          top: 15px;
          right: 20px;
          font-size: 100px;
          transform: scaleX(-1);
          opacity: .2;
        }
      }
    }
  }

  .dashboard {
    color: rgb(52, 58, 64);

    .img-avatar {
      margin-top: 0px;
      width: 115px;
      height: 115px;
      object-fit: cover;
      object-position: center top;
    }
    .card {
      &.general-info {
        min-height: 27.8rem;
        max-height: 30rem;
        .card-title {
          font-size: revert;
          padding-top: .7rem;
          padding-left: 1.1rem;
        }
        .card-body {
          padding-top: 0;
        }
      }

      // &.dashboard-info {
      //   .card-title {
      //     padding-top: .7rem;
      //     padding-left: 1.1rem;
      //   }
      //   .card-body {
      //     padding-top: 0;
      //   }
      // }

      .tabs {
        .nav-tabs {
          border-bottom: 1px solid rgb(255, 255, 255);

          .nav-link {
            color: rgb(52, 58, 64);
            &:hover {
              border-color: rgb(255, 255, 255);
            }
            &.active {
              border-color: rgb(255, 255, 255);
              color: rgb(244, 106, 70);
            }
          }
        }

        .tab-content {
          border: 1px solid rgb(255, 255, 255);

          .profile-info {
            .text-small {
              font-size: .7rem;
            }
          }
        }
      }
    }
  }
</style>
