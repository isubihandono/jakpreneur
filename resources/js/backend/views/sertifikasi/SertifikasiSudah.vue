<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Perizinan Sertifikasi yang sedang diikuti
        </h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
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
        <ve-loading :active="loadingMendaftar" :is-full-screen="false">
          <b-card bg-variant="danger" no-body>
            <b-card-body class="p-0">
              <b-progress class="m-3">
                <b-progress-bar variant="danger" :value="100" animated>
                  <span class="px-5 py-5 text-white">Sedang diproses...</span>
                </b-progress-bar>
              </b-progress>
            </b-card-body>
          </b-card>
        </ve-loading>
        <b-datatable
          ref="datasource"
          @context-changed="onContextChanged"
          search-route="admin.facility.SertifikasiPeserta"
          delete-route="admin.facility.destroySertifikasi"
          :actions="actions"
          :length-change="true"
          :paging="true"
          :infos="true"
          :search="true"
          :export-data="false"
          :selected.sync="selected"
        >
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
            :items="dataLoadProvider"
            sort-by="created_at"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="HEAD_checkbox" slot-scope="data">
              <b-form-checkbox
                :value="true"
                @click.native.stop
                @change="checkedAll($event)"
              ></b-form-checkbox>
            </template>
            <template slot="checkbox" slot-scope="row">
              <b-form-checkbox
                class="selector"
                :value="row.item.id"
                v-model="selected"
              ></b-form-checkbox>
            </template>
            <template slot="nomor" slot-scope="row">
              <span>{{ getRowNumber(row.index) }}</span>
            </template>
            <template slot="verifikasi" slot-scope="row">
              <template v-if="row.item.verifikasi == 1">
              <b-badge pill variant="success">Terverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 2">
              <b-badge pill variant="danger">Ditolak</b-badge><br>
              <b-badge pill variant="danger">{{row.item.catatan}}</b-badge>
              <hr>
            </template>
            <template v-else-if="row.item.verifikasi == 7">
              <b-badge pill variant="danger">Ditolak Berkas</b-badge><br>
              <hr>
              <b-button
                variant="info"
                size="sm"
                v-b-tooltip.hover.top="'Upload Persyaratan'"
                class="text-uppercase mr-1 shadow"
                @click="modalUploadPersyaratan(row.item.no_daftar)"
              >
              <i class="fe fe-upload"></i>
              </b-button>
            </template>
            <template v-else-if="row.item.verifikasi == 8">
              <b-badge pill variant="info">Mundur</b-badge><br>
              <b-badge pill variant="info">{{row.item.catatan}}</b-badge>
            </template>
            <template v-else>
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
            </template>
            <template slot="url" slot-scope="row">
              <a :href=row.item.url_desain target="_blank"> <span>{{ row.item.url_desain }}</span></a>
            </template>
            <template slot="jadwal" slot-scope="row">
              <template v-if="row.item.nama_kegiatan == 492">
                <template v-if="row.item.tanggal_pertemuan == null">
                  <b-button
                    size="sm"
                    variant="danger"
                    v-b-tooltip.hover
                    disabled
                    class="mr-1"
                    style="color: white !important;"
                  >
                    Jadwal anda belum keluar
                  </b-button>
                </template>
                  <template v-if="row.item.tanggal_pertemuan">
                    Pertemuan :
                  {{ row.item.tanggal_pertemuan | formatDateNoTime }}
                </template>
              </template>
              <template v-if="row.item.nama_kegiatan != 492">
                <template v-if="row.item.tanggal_bimbingan_mulai == null">
                  <b-button
                    size="sm"
                    variant="danger"
                    v-b-tooltip.hover
                    disabled
                    class="mr-1"
                    style="color: white !important;"
                  >
                    Jadwal anda belum keluar
                  </b-button>
                </template>
                  <template v-if="row.item.tanggal_bimbingan_mulai">
                    Pelatihan :
                  {{ row.item.tanggal_bimbingan_mulai | formatDateNoTime }} s/d {{ row.item.tanggal_bimbingan_selesai | formatDateNoTime }}
                </template>
              </template>
              
              
            </template>
            <template slot="actions" slot-scope="row">
              <b-button
                size="sm"
                variant="secondary"
                :to="{
                  name: 'sertifikasi_detail',
                  params: { id: row.item.no_daftar }
                }"
                v-b-tooltip.hover
                title="Detail Sertifikasi"
                class="mr-1"
              >
                <i class="fe fe-eye"></i>
              </b-button>

              <b-button
                v-if="row.item.verifikasi == 0 || row.item.verifikasi == 2"
                size="sm"
                variant="danger"
                v-b-tooltip.hover
                :title="$t('buttons.delete')"
                @click.stop="onDelete(row.item.no_daftar)"
              >
                <i class="fe fe-trash"></i>
              </b-button>
              <b-button
                variant="success"
                size="sm"
                v-b-tooltip.hover.top="'Detail'"
                class="text-uppercase mr-1 shadow"
                @click="showDetailPengajuan(row.item.no_daftar)"
              >
                <i class="fe fe-info"></i> Status
              </b-button>
              <b-button
              v-if="row.item.nama_kegiatan == 492 && row.item.berkas_persyaratan == 0"
                variant="info"
                size="sm"
                v-b-tooltip.hover.top="'Upload Persyaratan'"
                class="text-uppercase mr-1 shadow"
                @click="modalUploadPersyaratan(row.item.no_daftar)"
              >
              <i class="fe fe-upload"></i>
              </b-button>
            </template>
          </b-table>
        </b-datatable>
      </b-card-body>
      <b-modal  v-if="showModalReupload"
        v-model="showModalReupload"
        hide-footer
        hide-heder
        size="lg"
        centered>
        <div class="pt-3 pb-3 pl-3 pr-3">
          <form @submit.prevent="onSave"
          enctype="multipart/form-data"
          :novalidate="true">
            <b-row>
              <b-col xl="12" class="mr-auto">
                <b-card>
                  <template slot="header">
                  <h3 class="card-title">
                    Upload Ulang Persyaratan disini
                  </h3>
                </template>
                <b-col lg="12" md="12" sm="12" >
                  <b-form-group label="Upload File Syarat" label-cols="3">
                    <b-form-file
                      accept="application/pdf, .docx"
                      v-model="upload_berkas"
                      :state="Boolean(upload_berkas)"
                      id='upload_berkas'
                      name='upload_berkas'
                      placeholder="Piih file Berkas Anda"
                      drop-placeholder="Drop file here..."
                    ></b-form-file>
                  </b-form-group>
                  <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                    :disabled="loading"
                  >
                    <i class="fe fe-check-circle"></i> Upload Sekarang
                  </b-button>
                </div>
                </b-col>
                </b-card>
              </b-col>
            </b-row>
          </form>
        </div>
        </b-modal>
      <b-modal
        title="Status Pengajuan Anda"
        v-model="showDetail"
        id="modal-detail"
        hide-footer
        size="lg"
        centered
      >
        <ve-loading
          :active="loadingDetail"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        
        <template v-if="detailPengajuan">
          <div class="row px-4 mx-4 mt-2">
            <div class="col-md-3">
              Nama
            </div>
            <div class="col-md-9">
              {{ detailPengajuan.nama }}
            </div>
            <div class="col-md-3">
              NIK
            </div>
            <div class="col-md-9">
              {{ detailPengajuan.nik }}
            </div>
            <div class="col-md-3">
              Nama Perusahaan
            </div>
            <div class="col-md-9">
              {{ detailPengajuan.nama_perusahaan }}
            </div>

            <hr />
            <div class="col-md-12">
              <template
                v-if="
                  detailPengajuan.penilaian == 0 && detailPengajuan.absen == 0
                "
              >
                <h3
                  style="text-align: center; background-color: greenyellow; color: white;"
                >
                  Status Anda Sedang di proses pendamping
                </h3>
              </template>
              <template v-if="detailPengajuan.penilaian == 1">
                <h3
                  style="text-align: center; background-color: rgb(255, 0, 0); color: white;"
                >
                  Status Anda Sudah Tidak Terdaftar Lagi
                </h3>
              </template>
              <template
                v-if="detailPengajuan.absen == 1
                "
              >
                <status-pengajuan
                  :timelines="detailPengajuan.status_pengajuan"
                ></status-pengajuan>
              </template>
            </div>
          </div>
        </template>
      </b-modal>
    </b-card>
  </div>
</template>
<script>
import table from '../../mixins/table'
import StatusPengajuan from '../../components/StatusPengajuan'

export default {
  name: 'SertifikasiSudah',
  components: {
    StatusPengajuan
  },
  mixins: [table],
  data() {
    return {
      upload_berkas: null,
      showModalReupload:false,
      loadingMendaftar:null,
      loading:null,
      modelName: 'sertifikasi',
      fields: [
        { key: 'nomor', label: '#' },
        {
          // photo
          key: 'nama_fasilitasi',
          label: 'Nama Fasilitasi',
          class: 'text-center'
        },
        {
          // ponsel
          key: 'jadwal',
          label: 'Jadwal ',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'no_permohonan',
          label: 'No Permohonan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'no_sertifikat',
          label: 'No Sertifikat',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'url',
          label: 'Link Download',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'verifikasi',
          label: 'Status Verifikasi',
          class: 'text-center',
          sortable: true
        },
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' }
      ],
      actions: null,
      showDetail: false,
      detailPengajuan: null,
      loadingDetail: false,
      slugData:[],
      model:{
        file_berkas:null,
        slug:null
      }
    }
  },
  methods: {
    async showDetailPengajuan(item) {
      this.showDetail = true
      this.loadingDetail = true
      // let url = `/api/sertifikasi/get-status-pengajuan?id=${item}`

      let { data } = await this.$http.get(
        this.$app.route('sertifikasi.getstatusPengajuan', { id: item })
      )
      if (data.status) {
        this.detailPengajuan = data.data
      }
      this.loadingDetail = false
    },
    async modalUploadPersyaratan(item) {
      this.showModalReupload = true
      this.loadingDetail = true
      this.slugData = item
    },
    async onSave(){
      this.model.file_berkas = this.upload_berkas
      this.model.slug = this.slugData
      //this.loading = true
      let action = this.$app.route('admin.facility.upload-berkas-ulang')
      let formData = this.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.onContextChanged()
          this.loading = false
          this.showModalReupload = false
          
        } else {
          this.showModalReupload = false
          this.onContextChanged()
          //alert('gagal')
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
  }
}
</script>
