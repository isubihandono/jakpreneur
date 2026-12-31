<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">Daftar Pelatihan Wuib yang diikuti</h3>
        <div class="card-options">
          <b-button
            size="sm"
            class="btn-pill btn-youtube"
            v-b-tooltip.hover
            title="Refresh Data"
            @click="reloadData()"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-card-body class="p-0">
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <b-navbar toggleable="sm" type="light" variant="white">
          <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>

          <b-collapse id="nav-collapse" is-nav>
            <!-- Right aligned nav items -->
            <b-navbar-nav class="ml-auto">
              <b-nav-form @submit.prevent>
                <b-form-input
                  size="sm"
                  class="mr-sm-2"
                  placeholder="Search"
                  v-model="searchText"
                  @keyup.enter="searchData"
                ></b-form-input>
                <b-button
                  size="sm"
                  class="my-2 my-sm-0 btn-google"
                  @click.stop="searchData"
                >
                  Search
                </b-button>
              </b-nav-form>
            </b-navbar-nav>
          </b-collapse>
        </b-navbar>
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataItems"
        >
          <template slot="banner_pelatihan" slot-scope="row">
            <b-img
              thumbnail
              fluid
              :src="row.item.pelatihan.thumbnail_image_path"
            ></b-img>
          </template>
          <template slot="lokasi" slot-scope="row">
            <small>{{ row.item.pelatihan.lokasi }}</small>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <h5>
              {{ row.item.pelatihan.nama_pelatihan }}
            </h5>
            <b-button
              v-if="row.item.pelatihan.has_upload"
              size="sm"
              pill
              class="btn-blue"
              @click="tampilkanBrosur(row.item.pelatihan)"
            >
              Brosur/Undangan
            </b-button>
          </template>
          <template slot="jadwaldaftar" slot-scope="row">
            <div>
              <div class="font-weight-bold small mb-0">Pendaftaran</div>
              <small>
                {{
                  row.item.pelatihan.tanggal_mulai_pendaftaran
                    | formatDateNoTime
                }}
                s/d
                {{
                  row.item.pelatihan.tanggal_mulai_pendaftaran
                    | formatDateNoTime
                }}
              </small>
              <div class="font-weight-bold small mb-0">Pemberkasan</div>
              <small>
                {{ row.item.tanggal_mulai_pemberkasan | formatDateNoTime }}
                s/d
                {{ row.item.tanggal_selesai_pemberkasan | formatDateNoTime }}
              </small>
              <div class="font-weight-bold small mb-0">Pelatihan</div>
              <small>
                {{ row.item.tanggal_mulai_pelatihan | formatDateNoTime }}
                s/d
                {{ row.item.tanggal_selesai_pelatihan | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            <div class="font-weight-bold small mb-0">
              {{ row.item.penyelenggara }}
            </div>
          </template>
          <template slot="penanggung_jawab" slot-scope="row">
            <div class="font-weight-bold small mb-0">
              {{ row.item.penanggung_jawab }}
            </div>
            <small
              ><i class="fe fe-smartphone"></i>{{ row.item.ponsel_pj }}</small
            >
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              v-if="_.get(row.item, 'is_validated') == null"
              variant="secondary"
              class="text-uppercase btn-bitbucket"
              pill
            >
              menunggu
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 1"
              variant="success"
              class="text-uppercase btn-green"
              pill
            >
              tervalidasi
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 0"
              variant="danger"
              class="text-uppercase btn-youtube"
              pill
            >
              selesai
            </b-badge>
          </template>
          <template slot="verifikasi" slot-scope="row">
            <b-badge
              v-if="_.get(row.item, 'is_validated') == null"
              variant="secondary"
              class="text-uppercase btn-bitbucket"
              pill
            >
              menunggu
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 1"
              variant="success"
              class="text-uppercase btn-green"
              pill
            >
              lolos
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 0"
              variant="danger"
              class="text-uppercase btn-youtube"
              pill
            >
              tidak lolos
            </b-badge>
            <div
              v-if="_.get(row.item, 'catatan_validasi')"
              class="text-left mt-1"
            >
              <small>
                <strong>Catatan:</strong>
                {{ _.get(row.item, 'catatan_validasi') }}
              </small>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="bisaDihapus(row.item)"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Hapus Pendaftaran"
              @click.stop="hapusPendaftaran(row.item.slug_path)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Verifikasi Kehadiran"
              @click.prevent="kehadiranForm(row.item.slug_path)"
              :disabled="
                row.item.pelatihanAngkatan == null ||
                  row.item.ikut_pelatihan == 2
              "
            >
              <i class="fe fe-check"></i>
            </b-button>
            <b-button
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Upload Surat Pernyataan"
              class="mr-1"
              @click="uploadSuratPernyataan(row.item)"
              ><i class="fe fe-upload"></i
            ></b-button>
          </template>
        </b-table>
      </b-card-body>
      <b-card-footer>
        <b-pagination
          v-if="pagination.total > pagination.perPage"
          :total-rows="pagination.total"
          :per-page="pagination.perPage"
          v-model="pagination.page"
          class="justify-content-center"
          @input="gantiPage"
        ></b-pagination>
      </b-card-footer>
    </b-card>
    <b-modal
      size="md"
      centered
      hide-footer
      title="Verifikasi kehadiran"
      v-model="showKehadiranForm"
      content-class="shadow p-0 m-0"
    >
      <ve-loading
        :active="loadingForm"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <form @submit.prevent="onSubmit()" :novalidate="true">
        <b-row>
          <b-col xl="12" class="mr-auto">
            <b-card>
              <b-form-radio-group
                name="verif"
                v-model="selected.verif"
                :options="options"
                class="mb-3"
                value-field="item"
                text-field="name"
                v-validate="'required'"
                required
                :class="{ 'is-invalid': errors.has('kuota') }"
                disabled-field="notEnabled"
              ></b-form-radio-group>
              <invalid-feedback
                :error="errors.first('verif')"
              ></invalid-feedback>
            </b-card>
          </b-col>
        </b-row>
        <b-row slot="footer">
          <b-col md class="text-center">
            <b-button
              @click="closeModal()"
              exact
              variant="danger"
              class="mr-1"
              size="sm"
              >{{ $t('buttons.back') }}</b-button
            >
            <b-button
              type="submit"
              variant="success"
              size="sm"
              :disabled="loading"
              >{{ isNew ? 'Simpan' : 'Update' }}</b-button
            >
          </b-col>
        </b-row>
      </form>
    </b-modal>
    <b-modal
      v-if="modalUploadSurat"
      v-model="modalUploadSurat"
      hide-footer
      size="xl"
    >
      <form @submit.prevent="UploadSuratPernyataan">
        <b-card overflow-auto>
          <template slot="header">
            <h3 class="card-title">Form Upload Surat Pernyataan</h3>
          </template>
          <div mb-2 mr-auto>
            <b-form-group
              label="Berkas Surat Pernyataan"
              label-for="upload"
              horizontal
              :label-cols="3"
            >
              <b-form-file
                accept="application/pdf, .docx"
                v-model="surat_pernyataan"
                :state="Boolean(surat_pernyataan)"
                placeholder="Piih file surat pernyataan..."
                drop-placeholder="Drop file here..."
              ></b-form-file>
            </b-form-group>
          </div>
          <div class="mt-5 m-4 footer">
            <b-button variant="success" size="md" @click="UploadSurat()"
              >Upload Sekarang</b-button
            >
          </div>
        </b-card>
      </form>
    </b-modal>
  </div>
</template>

<script>
import form from '../../mixins/form'
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
import InsertOmsetHarian from '@/backend/views/parts/InsertOmsetHarian.vue'
const appStore = createNamespacedHelpers('app')
const pelatihanWuibStore = createNamespacedHelpers('pesertapelatihanwuib')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PemasaranSudah',
  mixins: [form],
  props: {
    forceReload: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      slugPelatihan: null,
      stacked: false,
      loadingForm: false,
      inputFormKey: 0,
      selected: {
        verif: null
      },
      searchText: '',
      modalUploadSurat: false,
      showKehadiranForm: false,
      slug: null,
      selectedBrosur: '',
      surat_pernyataan: null,
      file: null,
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        // { key: 'nomor', label: '#' },
        {
          key: 'banner_pelatihan',
          label: 'Banner Pelatihan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'jadwaldaftar',
          label: 'Jadwal',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'nama_penyelenggara',
          label: 'Penyelenggara',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'verifikasi',
          label: 'Verifikasi',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-left',
          sortable: false
        }
      ],
      options: [
        { item: '1', name: 'Ikut Pelatihan' },
        { item: '2', name: 'Tidak Ikut Pelatihan' }
      ]
    }
  },
  computed: {
    ...appStore.mapGetters({
      getStackedStatus: 'getStackedView'
    }),
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    ...pelatihanWuibStore.mapState({
      dataItems: 'pelatihanWuibSudah',
      loading: 'loadingPelatihanWuibSudah',
      pagination: 'paginationPelatihanWuibSudah'
    })
  },
  async created() {
    if (_.isEmpty(this.pksLatest)) await this.getPksLatest()
    if (_.isEmpty(this.dataItems) || this.forceReload) this.reloadData()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pelatihanWuibStore.mapActions({
      getDataList: 'queryPelatihanWuibSudah',
      hapus: 'delete'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pelatihanWuibStore.mapMutations({
      setPage: 'queryPelatihanWuibSudah',
      setPerPage: 'setItemsPerPagePemasaranSudah'
    }),
    inputIndikator(item) {
      //tampilkan popup form input indikator pelatihan
      this.selectedItem = item
      this.inputFormKey += 1
      this.showInputForm = true
    },
    closeInputForm() {
      this.showInputForm = false
    },
    submittedInputForm(indikator) {
      this.showInputForm = false
      // this.reloadData()
    },
    bisaDihapus(item) {
      let pelatihan = item
      //jika indikator pelatihan sudah divalidasi maka tidak bisa dihapus
      if (item.is_validated == 1) return false
      //bisa dibatalkan jika pelatihan belum mulai
      const sudah = moment().isSameOrAfter(
        moment(pelatihan.tanggal_mulai_pendaftaran, 'YYYY-MM-DD')
      )
      return !sudah
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        peserta_id: _.get(this.pksLatest, 'peserta_id')
      })
    },
    searchData() {
      this.reloadData()
    },
    async uploadSuratPernyataan(data) {
      let konfirm = await this.$app.swal({
        title: 'Apakah anda sebelumnya belum upload surat pernyataan ?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Belum.'
      })
      if (konfirm.value) {
        this.modalUploadSurat = true
        this.slugPelatihan = data
      }
    },
    kehadiranForm(data) {
      this.showKehadiranForm = true
      this.slug = data
    },
    closeModal() {
      this.showKehadiranForm = false
    },
    async hapusPendaftaran(id) {
      let verif = await this.$app.swal({
        title: 'Anda menghapus pendaftaran ini. Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#e55400',
        confirmButtonText: 'Ya! Setuju.'
      })
      if (verif.value) {
        let slug = id
        let router = this.$app.route
        let action = router('admin.pelatihan-wuib-peserta.hapus-pendaftaran', {
          slug_path: slug
        })
        try {
          let { data } = await this.$http.post(action)
          this.$app.noty[data.status](data.message)
          if (data.status == 'success') {
            // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
            this.$router.push('/peserta-pelatihan-wuib')
          } else {
            this.$router.go(-0)
          }
        } catch (e) {
          if (e.response.status === 422) {
            this.validation = e.response.data
            return
          }
          // session expire errors
          if (e.response.status === 419) {
            this.$app.error('auth session has expire, refreshing the page...')
            window.location.href = '/login'
            return
          }
          this.$app.error(e)
        }
      }
    },
    async onSubmit() {
      let isVerif = await this.$validator.validate()
      if (!isVerif) return false
      this.loadingForm = true

      let slugPath = this.slug
      let router = this.$app.route
      let action = router('admin.pelatihan-wuib-peserta.verif-pelatihan', {
        slug_path: slugPath
      })

      let formData = this.$app.objectToFormData(this.selected)
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
          this.$router.go(-0)
        } else {
          this.$router.go(-0)
        }
      } catch (e) {
        // Validation errors
        // if (e.status === 400) {
        //   this.$app.error(e.message)
        //   this.loading = false
        //   return
        // }
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }
        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }
        this.$app.error(e)
      }
    },
    async UploadSurat() {
      const modelData = {
        id: this.slugPelatihan.id,
        file: this.surat_pernyataan
      }
      let data = await this.$http
        .post(
          this.$app.route('admin.pelatihan-wuib-peserta.uploadSuratPernyataan'),
          modelData
        )
        .catch(error => {
          if (error.response && error.response.status === 422) {
            //validation failed
            this.$app.error(
              'Ada isian yang harus diperbaiki! ' + error.response.message
            )
          } else if (error.response.status === 419) {
            this.$app.error(
              'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
            )
          } else {
            this.$app.error(error)
          }
        })
        .finally(() => {
          this.loading = false
        })

      if (data.data.status == 'success') {
        let result = await this.$app.swal({
          title: 'Succes',
          text: 'Selamat, Surat Pernyataan Berhasil Terupload',
          type: 'success',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'OKE',
          allowOutsideClick: false
        })
        if (result) {
          this.modalUploadSurat = false
          // this.$router.push('/peserta-pelatihan-wuib')
        }
      }
    }
  }
}
</script>
<style lang="css">
#modal-pemasaran-sudah .modal-body {
  padding: 0;
}
.lightbox,
.lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.lightbox__thumbnail > img {
  max-width: 120px !important;
  /* height: auto; */
}
</style>
