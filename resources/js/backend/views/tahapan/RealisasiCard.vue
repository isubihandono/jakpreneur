<template>
  <div id="realisasi">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card v-if="belumAdaTahapan" v-cloak>
      <template v-if="adaPksActive" slot="header">
        <div class="d-flex w-100 justify-content-between p-3">
          <span class="h2 font-weight-bold text-middle">
            <i class="fe fe-grid"></i>
            {{ pksActive.kelompok_sasaran.nama }}
          </span>
          <b-badge
            :variant="statusVariant(pksActive.status)"
            class="badge-pill text-middle shadow pl-4 pr-4"
            v-text="statusLabel(pksActive.status)"
          ></b-badge>
        </div>
      </template>
      <b-row class="justify-content-center text-center">
        <b-col>
          <p class="display-4">Tahapan tersebut belum tersedia untuk anda.</p>
          <p
            class="h3"
            v-if="adaTahapanActive"
          >Anda harus menyelesaikan tahapan {{ tahapanActive[0].tahapan.nama }} terlebih dahulu.</p>
          <div v-if="adaPksActive && !adaTahapanActive">
            <div v-if="dalamPengajuanPelatihan">
              <p class="h3">Anda sedang dalam pengajuan pelatihan. Lengkapi berkas anda dan tunggu alokasi jadwal pelatihan dari SKPD terkait.</p>
            </div>
            <div v-else-if="dalamPengajuanPelatihanKolab">
              <p class="h3">Anda sedang dalam pengajuan pelatihan kolaborasi.</p>
            </div>
            <b-button
              v-else
              size="lg"
              variant="warning"
              class="shadow"
              @click.stop="ajukanTahapan(tahapanIni)"
            >Ajukan Ikuti Tahapan {{ tahapanIni.nama }}</b-button>
            <p class="small mt-5 font-italic">
              <b>Catatan:</b> untuk tahapan PEMODALAN harus memiliki izin terlebih dahulu. Input perizinan melalui menu Tambah Data.
            </p>
          </div>
        </b-col>
      </b-row>
    </b-card>
    <div v-else>
      <b-card
        v-for="t in tahapan"
        :key="t.id"
        :text-variant="t.status !== 'validasi_diterima' ? 'dark' : 'light'"
      >
        <template slot="header">
          <h2 class="card-title">
            Aktifitas Tahapan
          </h2>
          <div class="d-flex w-100 justify-content-between p-3" v-if="false">
            <span class="h2 font-weight-bold text-middle">
              <i class="fe fe-grid"></i>
              {{ t.kelompok_sasaran.nama }}
            </span>
            <b-button
              :variant="statusVariant(t.kelompok_sasaran.status)"
              pill
              style="cursor:auto"
            >
              <i :class="`fe ${t.kelompok_sasaran.status == 'ongoing' ? 'fe-activity' : 'fe-check'}`"></i> {{ statusLabel(t.kelompok_sasaran.status) }}
            </b-button>
          </div>
        </template>
        <div class="p-3">
          <p class="h3" v-if="false">
            Tahapan Kewirausahaan:
            <strong>{{ t.tahapan.urutan }} - {{ t.tahapan.nama }}</strong>
          </p>
          <b-card-group deck v-if="false">
            <b-card v-if="adaActions">
              <b-form-row align-v="center">
                <b-col align-self="center" sm="12" v-for="(action,index) in actions" :key="index">
                  <b-card
                    bg-variant="primary"
                    text-variant="white"
                    class="text-center my-1 shadow"
                    :title="action.title"
                  >
                    <b-button
                      v-if="action.type == 'route'"
                      variant="light"
                      class="shadow ellipses"
                      :to="actionLink(action.link,t)"
                      v-b-tooltip.hover.top
                      :title="action.label"
                    >{{ action.label }}</b-button>
                    <b-button
                      variant="light"
                      v-if="action.type == 'url'"
                      :href="action.link"
                    >{{ action.label }}</b-button>
                    <transition name="bounce" appear v-if="action.type == 'text'">
                      <b-alert variant="warning" class="text-left shadow" show>
                        <span v-html="action.label"></span>
                      </b-alert>
                    </transition>
                  </b-card>
                </b-col>
              </b-form-row>
            </b-card>
            <b-card title="Verifikasi oleh Pendamping">
              <b-row>
                <b-col cols="6">Hasil Verifikasi</b-col>
                <b-col cols="1">:</b-col>
                <b-col>
                  <b-badge
                    :variant="statusVariant(t.status_verifikasi)"
                    class="text-uppercase shadow p-2"
                  >{{ statusLabel(t.status_verifikasi) }}</b-badge>
                </b-col>
              </b-row>
              <b-row>
                <b-col cols="6">Catatan Pendamping</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.catatan_verifikasi }}</b-col>
              </b-row>
              <p class="h5 text-underline mt-5">Pendamping</p>
              <b-row>
                <b-col cols="3">Nama</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.pendamping.nama }}</b-col>
              </b-row>
              <b-row>
                <b-col cols="3">ID PHL</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.pendamping.idphl }}</b-col>
              </b-row>
              <b-row>
                <b-col cols="3">Email</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.pendamping.email }}</b-col>
              </b-row>
              <b-row>
                <b-col cols="3">Ponsel</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.pendamping.ponsel }}</b-col>
              </b-row>
              <div slot="footer" v-if="t.tgl_verifikasi !== null">
                <small class="text-muted">Diverifikasi tanggal {{ t.tgl_verifikasi }}</small>
              </div>
            </b-card>
            <b-card title="Validasi oleh Kasatpel">
              <b-row>
                <b-col cols="6">Hasil Validasi</b-col>
                <b-col cols="1">:</b-col>
                <b-col>
                  <b-badge
                    :variant="statusVariant(t.status_validasi)"
                    class="text-uppercase shadow p-2"
                  >{{ statusLabel(t.status_validasi) }}</b-badge>
                </b-col>
              </b-row>
              <b-row>
                <b-col cols="6">Catatan Kasatpel</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.catatan_validasi }}</b-col>
              </b-row>
              <p class="h5 text-underline mt-5">Kasatpel</p>
              <b-row>
                <b-col cols="3">Nama</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.kasatpel.nama }}</b-col>
              </b-row>
              <b-row>
                <b-col cols="3">NRK</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.kasatpel.nrk }}</b-col>
              </b-row>
              <b-row>
                <b-col cols="3">Email</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.kasatpel.email }}</b-col>
              </b-row>
              <b-row>
                <b-col cols="3">Ponsel</b-col>
                <b-col cols="1">:</b-col>
                <b-col>{{ t.kasatpel.ponsel }}</b-col>
              </b-row>
              <div slot="footer" v-if="t.tgl_validasi !== null">
                <small class="text-muted">Divalidasi tanggal {{ t.tgl_validasi }}</small>
              </div>
            </b-card>
          </b-card-group>
          <b-row class="my-3">
            <b-col>
              <b-table
                ref="datatable"
                v-show="adaAktifitas"
                striped
                bordered
                show-empty
                responsive
                no-local-sorting
                :empty-text="$t('labels.datatables.no_results')"
                :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                :fields="fields"
                :items="loadDataAktifitas"
                :filter="t.slug_path"
              >
                <template slot="nomor" slot-scope="row">
                  <span>{{ row.index + 1 }}.</span>
                </template>
                <template slot="nama" slot-scope="row">
                  <span v-text="row.value"></span>
                </template>
                <template slot="selesai" slot-scope="row">
                  <b-button v-if="row.value == true" variant="success" class="btn-pill shadow">
                    <i class="fe fe-check"></i>
                  </b-button>
                  <b-button v-else variant="warning" class="btn-pill shadow">
                    <i class="fe fe-x"></i>
                  </b-button>
                </template>
                <template slot="status_realisasi" slot-scope="row">
                  <b-badge
                    v-if="row.value == 'selesai'"
                    variant="success"
                    class="text-uppercase"
                  >{{ row.item.status_realisasi }}</b-badge>
                  <b-badge
                    v-else
                    variant="warning"
                    class="text-uppercase"
                  >{{ row.item.status_realisasi }}</b-badge>
                </template>
                <template slot="file_bukti" slot-scope="row">
                  <b-img v-if="row.item.has_image" fluid :src="row.item.thumbnail_image_url"></b-img>
                  <b-link v-if="row.item.has_file" :href="row.item.file_url">
                    <i
                      class="fe fe-file"
                    >{{ row.item.file_name }} ({{ row.item.file_size | formatSize }})</i>
                  </b-link>
                </template>
                <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
                <template slot="actions" slot-scope="row">
                  <b-button
                    size="sm"
                    :to="getInputLink(row.item)"
                    variant="info"
                    v-b-tooltip.hover
                    title="Input Aktifitas"
                    class="mr-1"
                  >
                    <i class="fe fe-edit"></i> Input
                  </b-button>
                </template>
              </b-table>
            </b-col>
          </b-row>
        </div>
        <template slot="footer">
          <div class="d-flex w-100 justify-content-between" v-if="false">
            <span class="h5 font-weight-bold text-middle px-3">
              <i class="fe fe-chevrons-right"></i>
              {{ statusLabel(t.status) }}
            </span>
            <!-- <b-button
              v-if="!t.selesai"
              @click="naikTahapan(t)"
              variant="info"
            >Naik ke tahap berikutnya</b-button>-->
          </div>
        </template>
      </b-card>
    </div>
  </div>
</template>

<script>
import { getStatusVariant, getStatusLabel } from '../../reference/status'
export default {
  name: 'RealisasiCard',
  props: {
    id: {
      //profil_peserta id in slug_path
      type: String,
      required: true,
      default: null
    },
    urutan: {
      //ref_tahapan urutan in number
      type: Number,
      required: true,
      default: 0
    },
    actions: {
      //action yg bisa dilakukan pada tahapan ini
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      loading: false,
      tahapan: [], //tahapan peserta sesuai urutan sortby created_at desc
      tahapanActive: null, //tahapan peserta yang sedang aktif
      pksActive: null, //peserta kelompok sasaran active
      tahapanIni: null, //tahapan kelompok sasaran saat ini
      aktifitas: [], //aktifitas di tahapan tersebut
      adaAktifitas: false,
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama_aktifitas',
          label: 'Nama Aktifitas',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'penjelasan',
          label: 'Penjelasan',
          sortable: true
        },
        {
          key: 'selesai',
          label: 'Sudah Dikerjakan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'keterangan',
          label: 'Keterangan Pendamping',
          class: 'text-left',
          sortable: false
        }
      ]
    }
  },
  computed: {
    belumAdaTahapan: function() {
      if (this.tahapan.length == 0) return true
      return false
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
      if (this.isEmptyObject(this.pksActive.pelatihan_kolaborator)) return false
      return null
    },
    adaActions() {
      return this.actions.length > 0
    },
    adaPksActive() {
      return !this.isEmptyObject(this.pksActive)
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      let vm = this
      try {
        let tahapan = this.$app.tahapan_pkt.find(t => {
          return t.urutan === vm.urutan
        })
        let url = this.$app.route('admin.realisasi-card.tahapan', {
          peserta: this.id,
          tahapan: tahapan.slug_path
        })
        let urlTahapanActive = this.$app.route(
          'admin.peserta-tahapan.tahapan_active',
          {
            peserta: this.id
          }
        )
        let urlPksActive = this.$app.route(
          'admin.peserta-profil.kelompok_sasaran_active'
        )
        let { data } = await this.$http.get(url)
        this.tahapan = data
        this.tahapanIni = tahapan
        let dataTahapanActive = await this.$http.get(urlTahapanActive)
        this.tahapanActive = dataTahapanActive.data
        let dataPksActive = await this.$http.get(urlPksActive)
        this.pksActive = dataPksActive.data
        this.loading = false
      } catch (error) {
        this.loading = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
          return
        }
        this.$app.error('ERROR load tahapan peserta. ' + error)
      }
    },
    loadDataAktifitas(tahapan) {
      let vm = this
      this.loading = true
      let routing = this.$app.route('admin.realisasi-card.aktifitas', {
        peserta_tahapan: tahapan.filter
      })
      let promise = this.$http.get(routing)

      return promise
        .then(data => {
          vm.loading = false
          if (data.data.length > 0) vm.adaAktifitas = true
          return data.data
        })
        .catch(error => {
          vm.loading = false
          vm.$app.error(error)
          return []
        })
    },
    statusVariant(msg) {
      return getStatusVariant(msg)
    },
    statusLabel(msg) {
      return getStatusLabel(msg)
    },
    getInputLink: function(item) {
      if (item.realisasi_id !== null) {
        return {
          name: 'peserta_aktifitas_update',
          params: {
            id: item.realisasi_slug
          }
        }
      }

      return {
        name: 'peserta_aktifitas_input',
        params: {
          tahapan: item.aktifitas_tahapan_slug,
          nama_aktifitas: item.nama_aktifitas,
          penjelasan: item.penjelasan,
          aktifitas_tahapan_id: item.aktifitas_tahapan_id,
          peserta_tahapan_id: item.peserta_tahapan_id
        }
      }
    },
    async ajukanTahapan(t) {
      //jika tahapan permodalan harus sudah input perizinan dahulu
      if (t.urutan == 7) {
        //permodalan
        //cek apakah sudah input perizinan
        if (this.pksActive !== null) {
          let url = this.$app.route('admin.peserta-perizinan.list', {
            pks: this.pksActive.slug_path
          })
          let izin = await this.$http.get(url)
          if (izin.data == null || izin.data.length == 0) {
            this.$app.alert.error('Untuk dapat mengikuti tahapan PEMODALAN anda harus memiliki izin usaha terlebih dahulu. Input perizinan usaha melalui menu Tambah Data Perizinan.')
            return false
          }
        }
      }
      //jika tahapan pelatihan maka harus pilih pelatihan terlebih dahulu
      if (t.urutan == 2) {
        // //cek apakah sudah input perizinan
        // if (this.pksActive !== null) {
        //   let url = this.$app.route('admin.peserta-perizinan.list', {
        //     pks: this.pksActive.slug_path
        //   })
        //   let izin = await this.$http.get(url)
        //   if (izin.data == null || izin.data.length == 0) {
        //     this.$app.alert.error('Untuk dapat mengikuti tahapan PEMODALAN anda harus memiliki izin usaha terlebih dahulu. Input perizinan usaha melalui menu Tambah Data Perizinan.')
        //     return false
        //   }
        // }
        this.$router.push({name: 'peserta_pelatihan_create', params:{pks: this.pksActive.slug_path}})
        return false
      }
      //peserta_tahapan
      let result = await this.$app.swal({
        title: 'Apakah benar anda akan mengikuti tahapan ' + t.nama + '?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#39d2dd',
        confirmButtonText: 'Ya!'
      })

      if (result.value) {
        try {
          let { data } = await this.$http.post(
            this.$app.route('admin.realisasi-card.ikut_tahapan', {
              pks: this.pksActive.slug_path,
              tahapan: t.slug_path
            })
          )
          this.$app.noty[data.status](data.message)
          if (data.status == 'success') this.fetchData()
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    actionLink(link, args) {
      return Object.assign(
        { params: { pks: args.kelompok_sasaran.slug_path } },
        link
      )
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
.dont-break {
  display: block;

  /* These are technically the same, but use both */
  overflow-wrap: break-word;
  word-wrap: break-word;

  -ms-word-break: break-all;
  /* This is the dangerous one in WebKit, as it breaks things wherever */
  word-break: break-all;
  /* Instead use this non-standard one: */
  word-break: break-word;

  /* Adds a hyphen where the word breaks, if supported (No Blink) */
  -ms-hyphens: auto;
  -moz-hyphens: auto;
  -webkit-hyphens: auto;
  hyphens: auto;
}
.hyphenate {
  display: block;

  /* Careful, this breaks the word wherever it is without a hyphen */
  overflow-wrap: break-word;
  word-wrap: break-word;

  /* Adds a hyphen where the word breaks */
  -webkit-hyphens: auto;
  -ms-hyphens: auto;
  -moz-hyphens: auto;
  hyphens: auto;
}
.ellipses {
  display: block;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
}
#realisasi .card-title {
  font-size: 22.5px;
  font-weight: bold;
  padding-top: .7rem;
  padding-left: 1.1rem;
}
</style>
