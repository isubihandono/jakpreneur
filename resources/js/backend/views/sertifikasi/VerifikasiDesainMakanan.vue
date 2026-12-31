<!-- eslint-disable vue/html-indent -->
<template>
    <div>
      
      <b-card>
        <template slot="header">
          <h3 class="card-title">Verifikasi HKI dan Desain Makanan</h3>
          <div class="card-options">
            <b-button
              size="sm"
              variant="success"
              class="btn-pill"
              v-b-tooltip.hover
              title="Refresh Data"
              @click.stop="onRefresh"
            >
              <i class="fe fe-refresh-cw"></i>
            </b-button>
          </div>
        </template>
        <b-datatables
          ref="datasource"
          @context-changed="onContextChanged"
          :args-route="args"
          search-route="admin.facility.all-data"
          delete-route="admin.katalog-usaha.destroy"
          :length-change="true"
          :paging="true"
          :infos="true"
          :search="true"
          :export-data="true"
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
            sort-by="user_id"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="nomor" slot-scope="row">
              <span>{{ getRowNumber(row.index) }}</span>
            </template>
            <template slot="desain_logo" slot-scope="row">
              <b-img :src="row.item.thumbnail_image_desain_makanan" fluid></b-img>
            </template>
            <template slot="status" slot-scope="row">
            <template v-if="row.item.verifikasi == 1">
              <b-badge pill variant="success">Terverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 3">
              <b-badge pill variant="info">Sedang pembuatan desain</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 4">
              <b-badge pill variant="primary">Verifikasi Berkas</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 5">
              <b-badge pill variant="primary">Terbit Sertifikat</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 6">
              <b-badge pill variant="primary">Pembayaran Billing</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 7">
              <b-badge pill variant="danger">Tolak Berkas</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 9">
              <b-badge pill variant="primary">Selesai</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 2">
              <b-badge pill variant="danger">Ditolak</b-badge>
            </template>
            <template v-else>
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
          </template>
            <template slot="actions" slot-scope="row">
              <b-button
              v-if="row.item.verifikasi == 0 && $app.profil.is_tugas == 0"
                size="sm"
                variant="primary"
                v-b-tooltip.hover
                title="Verifikasi"
                @click="showDialog(row.item)"
                class="mr-1"
              >
                <i class="fe fe-check-circle"></i>
              </b-button>
              <b-button
              v-if="row.item.verifikasi == 1 && $app.profil.is_tugas == 1"
                size="sm"
                variant="success"
                v-b-tooltip.hover
                title="Tambah Catatan"
                @click="addCatatanDesainMakanan(row.item)"
                class="mr-1"
              >
                <i class="fe fe-edit"></i>
              </b-button>
              <b-button
              v-if="row.item.verifikasi == 3 && $app.profil.is_tugas == 1"
                size="sm"
                variant="info"
                v-b-tooltip.hover
                title="Upload Desain"
                @click="sendUrl(row.item)"
                class="mr-1"
              >
                <i class="fe fe-upload"></i>
              </b-button>
              <b-button
              v-if="row.item.verifikasi == 6 && $app.profil.is_tugas == 0"
                size="sm"
                variant="info"
                v-b-tooltip.hover
                title="Input No Billing"
                @click="addBilling(row.item)"
                class="mr-1"
              >
                <i class="fe fe-file-text"></i>
              </b-button>
              <b-button
              v-if="row.item.verifikasi == 5 && $app.profil.is_tugas == 0"
                size="sm"
                variant="success"
                v-b-tooltip.hover
                title="Upload Sertifikat"
                @click="sendSertifikat(row.item)"
                class="mr-1"
              >
                <i class="fe fe-upload"></i>
              </b-button>
              <b-button
                v-if="row.item.verifikasi == 0"
                size="sm"
                variant="danger"
                v-b-tooltip.hover
                :title="$t('buttons.delete')"
                @click.stop="onDelete(row.item.id)"
              >
                <i class="fe fe-trash"></i>
              </b-button>
              <b-button
                v-if="row.item.berkas_persyaratan == 1 && row.item.verifikasi == 4"
                type="button"
                size="sm"
                :href="row.item.original_file_persyaratan"
                variant="primary"
                v-b-tooltip.hover
                title="Surat Persyaratan"
                class="mr-1"
                download
              >
                <i class="fe fe-download"></i>
              </b-button>
              <b-button
              v-if="row.item.berkas_persyaratan == 1 && $app.profil.is_tugas == 0 && row.item.verifikasi == 4"
                size="sm"
                variant="success"
                v-b-tooltip.hover
                title="Verifikasi"
                @click="verifBerkas(row.item)"
                class="mr-1"
              >
                <i class="fe fe-check-circle"></i>
              </b-button>
            </template>
          </b-table>
        </b-datatables>
        <!-- MODAL UPLOAD DESAIN -->
        <b-modal  v-if="modalUploadDesain"
        v-model="modalUploadDesain"
        hide-footer
        hide-heder
        size="lg"
        centered>
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading
            :active="loadingCatatan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <form @submit.prevent="onSubmitUrl"
          enctype="multipart/form-data"
          :novalidate="true">
            <b-row>
              <b-col xl="12" class="mr-auto">
                <b-card>
                  <template slot="header">
                  <h3 class="card-title">
                    Form kirim URL Disini
                  </h3>
                </template>
                <b-col lg="12" md="12" sm="12" >
                  <b-form-group label="Bagikan Link (URL DESAIN)" label-cols="6">
                  <b-form-textarea
                    id="url"
                    name="url"
                    required
                    v-model="model.url"
                    :rows="3"
                    :max-rows="15"
                  ></b-form-textarea>
                </b-form-group>
                <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                    :disabled="loading"
                  >
                    <i class="fe fe-check-circle"></i> Submit
                  </b-button>
                </div>
                </b-col>
                </b-card>
              </b-col>
            </b-row>
          </form>
        </div>
        </b-modal>
        <!-- MODAL TAMBAH SPESIFIKASI -->
        <b-modal v-if="modalAddCatatanDesainMakanan"
        v-model="modalAddCatatanDesainMakanan"
        hide-footer
        hide-heder
        size="lg"
        centered>
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading
            :active="loadingCatatan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <form
          @submit.prevent="onSubmitCatatanKonsultasi"
          enctype="multipart/form-data"
          :novalidate="true">
          <b-row>
            <b-col xl="12" class="mr-auto">
              <b-card>
                <template slot="header">
                  <h3 class="card-title">
                    Form Catatan Hasil Konsultasi
                  </h3>
                </template>
                <b-col lg="12" md="12" sm="12" >
                <b-form-group label="Mulai Pertemuan" label-for="tanggal_mulai_pertemuan">
                <template slot="label">
                  <small><i class="fe fe-chevrons-up font-weight-bold"></i>
                  Catatan Hasil Konsultasi</small>
                </template>
                <b-form-textarea
                    id="catatan"
                    name="catatan"
                    required
                    v-model="model.catatan"
                    :rows="3"
                    :max-rows="15"
                  ></b-form-textarea>
                </b-form-group>
                  
                <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                    :disabled="loading"
                  >
                    <i class="fe fe-check-circle"></i> Submit
                  </b-button>
                </div>
                </b-col>
              </b-card>
            </b-col>
          </b-row>
        </form>
          
        </div>
      </b-modal>
      <!-- MODAL VERIFIKASI DESAIN MAKANAN -->
        <b-modal
        v-if="showModal"
        v-model="showModal"
        hide-header
        hide-footer
        size="lg"
        centered
      >
      <div class="pt-3 pb-3 pl-3 pr-3">
        <ve-loading
            :active="loading"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
        <form
          @submit.prevent="onSubmit"
          enctype="multipart/form-data"
          :novalidate="true">
        <b-row>
          <b-col xl="12" class="mr-auto">
            <b-card>  
              <template slot="header">
                <h3 class="card-title">
                  Form verifikasi HKI dan desain Kemasan
                </h3>
              </template>
              <b-col lg="12" md="12" sm="12" >
              <b-form-group label="Mulai Pertemuan" label-for="tanggal_mulai_pertemuan">
                <template slot="label">
                  <small><i class="fe fe-chevrons-up font-weight-bold"></i>
                  Tanggal Pertemuan</small>
                </template>
              <b-input-group>
                <p-datetimepicker
                  id="tanggal_pertemuan"
                  name="tanggal_pertemuan"
                  :config="configDate"
                  v-model="model.tanggal_pertemuan"
                  class="col-10"
                  v-validate="'required'"
                  data-vv-name="tanggal_pertemuan"
                  data-vv-as="Mulai Pertemuan"
                  data-vv-delay="600"
                  :class="{
                    'is-invalid': errors.has(
                      'tanggal_pertemuan'
                    )
                  }"
                  required
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                  <b-input-group-text data-clear>
                    <i class="fe fe-x-circle"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            <invalid-feedback
              :error="errors.first('tanggal_pertemuan')"
            ></invalid-feedback>
          </b-form-group>
          
              <b-form-group label="Status Verifikasi" :label-cols="3">
                <b-form-radio-group
                  id="status"
                  required
                  v-model="model.verifikasi"
                  name="verifikasi"
                >
                  <b-form-radio value="1">Diterima</b-form-radio>
                  <b-form-radio value="2">Ditolak</b-form-radio>
                </b-form-radio-group>
              </b-form-group>
              <template v-if="model.verifikasi == 1">
                <b-form-group label="Pilih Desainer" label-cols="3">
                  <b-form-select
                  v-model="selectedDesainer"
                  value-field="id"
                  text-field="nama_desainer"
                  :options="profilDesainer"
                >
                </b-form-select>
                </b-form-group>
              </template>
              <template v-if="model.verifikasi == 2">
                <b-form-group label="Alasan Tidak Terverifikasi" label-cols="3">
                  <b-form-textarea
                    id="note_verif"
                    name="note_verif"
                    required
                    v-model="model.noteVerifikasi"
                    :rows="3"
                    :max-rows="15"
                  ></b-form-textarea>
                </b-form-group>
              </template>
              
              
                <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                    :disabled="loading"
                  >
                    <i class="fe fe-check-circle"></i> Submit
                  </b-button>
                </div>
              </b-col>
            </b-card>
          </b-col>
        </b-row>
      </form>
      </div>
    </b-modal>
    <!-- MODAL VERIFIKASI BERKAS -->
    <b-modal
        v-if="modalVerifBerkas"
        v-model="modalVerifBerkas"
        hide-header
        hide-footer
        size="lg"
        centered
      >
      <div class="pt-3 pb-3 pl-3 pr-3">
        <ve-loading
            :active="loading"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
        <form
          @submit.prevent="onVerifyBerkas"
          enctype="multipart/form-data"
          :novalidate="true">
        <b-row>
          <b-col xl="12" class="mr-auto">
            <b-card>  
              <template slot="header">
                <h3 class="card-title">
                  Form verifikasi Berkas
                </h3>
              </template>
              <b-col lg="12" md="12" sm="12" >
              
          
              <b-form-group label="Status Verifikasi" :label-cols="3">
                <b-form-radio-group
                  id="status"
                  required
                  v-model="model.verifikasiBerkas"
                  name="verifikasiBerkas"
                >
                  <b-form-radio value="6">Diterima</b-form-radio>
                  <b-form-radio value="7">Ditolak</b-form-radio>
                </b-form-radio-group>
              </b-form-group>
              
                <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                    :disabled="loading"
                  >
                    <i class="fe fe-check-circle"></i> Submit
                  </b-button>
                </div>
              </b-col>
            </b-card>
          </b-col>
        </b-row>
      </form>
      </div>

    </b-modal>

    <!-- MODAL TAMBAH NO BILLING DAN NO PERMOHONAN -->
    <b-modal v-if="modalAddBilling"
        v-model="modalAddBilling"
        hide-footer
        hide-heder
        size="lg"
        centered>
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading
            :active="loadingCatatan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <form
          @submit.prevent="onSubmitAddBilling"
          enctype="multipart/form-data"
          :novalidate="true">
          <b-row>
            <b-col xl="12" class="mr-auto">
              <b-card>
                <template slot="header">
                  <h3 class="card-title">
                    Form Input No Permohonan dan No Billing
                  </h3>
                </template>
                <b-col lg="12" md="12" sm="12" >
                <b-form-group label="Mulai Pertemuan" label-for="tanggal_mulai_pertemuan">
                  <template slot="label">
                    <small><i class="fe fe-chevrons-up font-weight-bold"></i>
                    No. Permohonan</small>
                  </template>
                <b-form-input
                    id="no_permohonan"
                    name="no_permohonan"
                    v-model="model.no_permohonan"
                    v-validate="'required'"
                    data-vv-name="no_permohonan"
                    data-vv-as="No Permohonan"
                    data-vv-delay="600">
                  </b-form-input>
                </b-form-group>
                <b-form-group label="Mulai Pertemuan" label-for="tanggal_mulai_pertemuan">
                  <template slot="label">
                    <small><i class="fe fe-chevrons-up font-weight-bold"></i>
                    No. Billing</small>
                  </template>
                <b-form-input
                    id="no_billing"
                    name="no_billing"
                    v-model="model.no_billing"
                    v-validate="'required'"
                    data-vv-name="no_billing"
                    data-vv-as="No Billing"
                    data-vv-delay="600">
                  </b-form-input>
                </b-form-group>
                <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                    :disabled="loading"
                  >
                    <i class="fe fe-check-circle"></i> Submit
                  </b-button>
                </div>
                </b-col>
              </b-card>
            </b-col>
          </b-row>
        </form>
      </div>
      </b-modal>

      <b-modal  v-if="modalUploadSertifikat"
        v-model="modalUploadSertifikat"
        hide-footer
        hide-heder
        size="lg"
        centered>
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading
            :active="loadingCatatan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <form @submit.prevent="onSubmitSertifikat"
          enctype="multipart/form-data"
          :novalidate="true">
            <b-row>
              <b-col xl="12" class="mr-auto">
                <b-card>
                  <template slot="header">
                  <h3 class="card-title">
                    Upload Sertifikat HKI
                  </h3>
                </template>
                <b-col lg="12" md="12" sm="12" >
                  <b-form-group label="Nomor Sertifikat" label-cols="6">
                    <b-form-input
                      id="no_sertifikat"
                      name="no_sertifikat"
                      v-model="model.no_sertifikat"
                      v-validate="'required'"
                      data-vv-name="no_sertifikat"
                      data-vv-as="No Sertifikat"
                      data-vv-delay="600">
                    </b-form-input>
                  </b-form-group>
                  <b-form-group label="Total Omset Peserta" label-cols="6">
                    <currency-input
                    disabled
                      id="total_omset"
                      name="total_omset"
                      :class="{ 'is-invalid': errors.has('total_omset') }"
                      class="form-control"
                      required
                      :decimal-length="0"
                      v-model="model.omsetPeserta"
                      currency="IDR"
                      locale="id"
                      v-validate="'required'"
                      data-vv-name="total_omset"
                      data-vv-as="Total Omset keseluruhan">
                    </currency-input>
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
        
      </b-card>
    </div>
  </template>
  
  <script>
  import table from '../../mixins/table'
  
  export default {
    name: 'VerifikasiDesainMakanan',
    mixins: [table],
    data() {
      return {
        tabIndex: 1,
        modelName: 'verifikasi_desain_makanan',
        resourceRoute: 'verifikasi-desain-makanan',
        loading: false,
        loadingCatatan:false,
        showModal: false,
        modalAddCatatanDesainMakanan: false,
        modalAddBilling:false,
        modalUploadDesain:false,
        modalUploadSertifikat:false,
        modalVerifBerkas:false,
        args: {},
        slugData: [],
        selectedDesainer:null,
        profilDesainer:[],
        fields: [
          { key: 'actions', label: 'Act', class: 'nowrap' },
          // { key: 'checkbox' },
          { key: 'nomor', label: '#' },
          {
            key: 'nama_event',
            label: 'Nama Pengumuman',
            sortable: false,
            class: 'text-left'
          },
          {
            key: 'desain_logo',
            label: 'Desain Logo',
            sortable: false,
            class: 'text-center'
          },
          
          {
            key: 'nik',
            label: 'NIK Peserta',
            sortable: false,
            class: 'text-center'
          },
          {
            key: 'nama',
            label: 'Nama Peserta',
            sortable: false,
            class: 'text-center'
          },
          {
            key: 'status',
            label: 'Status',
            class: 'text-center',
            sortable: true
          }
        ],
        model:{
          tanggal_pertemuan: null,
          verifikasi: null,
          noteVerifikasi:null,
          catatan:null,
          url:null,
          no_permohonan:null,
          no_billing:null,
          no_sertifikat:null,
          nama_desainer:null,
          omsetPeserta:null,
          verifikasiBerkas:null,
          slug:null
        },
        configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      },
      actions: {},      
        
      }
    },
    created(){
      this.getDesainer()
    },
    methods:{
      onRefresh() {
        this.onContextChanged()
      },
      async getDesainer(){
        vm.$http
        .get(vm.$app.route('admin.facility.get-desainer'))
        .then(res => {
          this.profilDesainer = res.data
        })
      },
      async sendUrl(item) {
        this.model.url = null
        this.modalUploadDesain = true
        this.slugData = item
      },
      async addCatatanDesainMakanan(item) {
        this.modalAddCatatanDesainMakanan = true
        this.slugData = item
      },
      async addBilling(item) {
        this.modalAddBilling = true
        this.slugData = item
      },
      async sendSertifikat(item) {
        this.modalUploadSertifikat = true
        vm.$http
        .get(vm.$app.route('admin.facility.get-omset-peserta-sertifikat', { id_peserta: item.peserta_id }))
        .then(res => {
          this.model.omsetPeserta = res.data
        }) 
        this.slugData = item
      },
      async showDialog(item) {
        this.model.tanggal_pertemuan = null
        this.model.noteVerifikasi = null
        this.showModal = true
        this.slugData = item
      },
      async verifBerkas(item) {
        this.modalVerifBerkas = true
        this.slugData = item
      },
      async onSubmitUrl(){
        this.model.slug = this.slugData
        let router = this.$router
        let action = this.$app.route(
        'admin.facility.url-ikm'
      )
        let formData = this.$app.objectToFormData(this.model)
        try {
          let { data } = await this.$http.post(action, formData)
          
          if (data.status == 'success') {
            this.modalUploadDesain = false
            router.go(0)
            this.$app.noty[data.status](data.message)
          } else {
            router.go(-1)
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
      },
      async onSubmit() {
        this.model.slug = this.slugData
        this.model.nama_desainer = this.selectedDesainer
        let router = this.$router
        let action = this.$app.route(
        'admin.facility.verifikasi-ikm'
      )
        let formData = this.$app.objectToFormData(this.model)
        try {
          let { data } = await this.$http.post(action, formData)
          
          if (data.status == 'success') {
            this.showModal = false
            router.go(0)
            this.$app.noty[data.status](data.message)
          } else {
            router.go(-1)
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
      },
      async onVerifyBerkas() {
        this.model.slug = this.slugData
        let router = this.$router
        let action = this.$app.route(
        'admin.facility.verifikasi-berkas-ikm'
      )
        let formData = this.$app.objectToFormData(this.model)
        try {
          let { data } = await this.$http.post(action, formData)
          
          if (data.status == 'success') {
            this.modalVerifBerkas = false
            router.go(0)
            this.$app.noty[data.status](data.message)
          } else {
            router.go(-1)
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
      },
      async onSubmitCatatanKonsultasi(){
        this.model.slug = this.slugData
        let router = this.$router
        let action = this.$app.route(
        'admin.facility.hasil-konsultasi-ikm'
      )
        let formData = this.$app.objectToFormData(this.model)
        try {
          let { data } = await this.$http.post(action, formData)
          
          if (data.status == 'success') {
            this.showModal = false
            router.go(0)
            this.$app.noty[data.status](data.message)
          } else {
            router.go(-1)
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
      },
      async onSubmitAddBilling(){
        this.model.slug = this.slugData
        let router = this.$router
        let action = this.$app.route(
        'admin.facility.store-billing-ikm'
      )
        let formData = this.$app.objectToFormData(this.model)
        try {
          let { data } = await this.$http.post(action, formData)
          
          if (data.status == 'success') {
            this.modalAddBilling = false
            router.go(0)
            this.$app.noty[data.status](data.message)
          } else {
            router.go(-1)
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
      },
      async onSubmitSertifikat(){
        this.model.slug = this.slugData
        let router = this.$router
        let action = this.$app.route(
        'admin.facility.upload-sertifikat-hki'
      )
        let formData = this.$app.objectToFormData(this.model)
        try {
          let { data } = await this.$http.post(action, formData)
          
          if (data.status == 'success') {
            this.modalUploadSertifikat = false
            router.go(0)
            this.$app.noty[data.status](data.message)
          } else {
            router.go(-1)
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
  
  
  