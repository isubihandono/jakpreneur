<template>
  <div>
    <div class="d-flex justify-content-center align-self-center">
      <div class="flex-grow-1 text-center align-self-center">
        <img :src="`/assets/jakpreneur/tahapan/3.svg`" width="90px" class="align-self-center">
        <div class="align-self-center title title-fasilitas text-uppercase">
          Perijinan
        </div>
      </div>
      <div class="ml-auto">
        <b-dropdown
          v-if="!$app.user.is_admin_bpk"
          size="sm"
          class="mt-n1 mb-0"
          right
          no-caret
          variant="link"
          toggle-class="text-decoration-none"
        >
          <template slot="text">
            <b-button variant="light" class="mr-n2 btn-more x-close" pill v-b-tooltip.hover title="Ekspor"><i class="fe fe-more-vertical"></i></b-button>
          </template>
          <b-dropdown-item-button @click.prevent="beforeExport('peserta-perijinan')">
            <span>
              <i class="fe fe-download"></i> Export Peserta Perizinan Punya Detail
            </span>
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="beforeExportPerizinan('jenis-perijinan')">
            <i class="fe fe-download"></i> Export Jenis Perizinan
          </b-dropdown-item-button>
          <b-dropdown-item-button @click.prevent="ExportPesertaPerizinanHasNoDetails">
            <i class="fe fe-download"></i> Export Peserta Perizinan Tidak Punya Detail
          </b-dropdown-item-button>
        </b-dropdown>
      </div>
    </div>
    <div class="line-divider w-75 mx-auto"></div>
    <div class="realisasi text-center">
      <div>
        <div class="mb-4 title medium">Peserta Perijinan</div>
        <loading
          v-if="loading"
          :loading="loading"
          :counts="1"
          class="mt-n4"
          width="700"
          height="300"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesPerijinan"
            :init-options="initOptions"
            ref="seriesPerijinan"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </div>
      <div>
        <div :class="`mb-4 title medium ${loadingJenis ? 'mt-5' : ''}`">Jenis Perijinan</div>
        <loading
          v-if="loadingJenis"
          :loading="loadingJenis"
          :counts="1"
          class="mt-n4"
          width="700"
          height="300"
          type="single-full2">
        </loading>
        <template v-else>
          <chart
            :options="seriesJenisPerijinan"
            :init-options="initOptions"
            ref="seriesJenisPerijinan"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </div>
      <div class="line-divider w-75 mx-auto"></div>
      <div class="realisasi text-center mt-2">
        <div class="mb-4 title medium">Peserta Perijinan Tiap Bulan</div>
        <table-per-month route-url="admin.dashboard.perijinan_tiap_bulan"></table-per-month>
      </div>
      <!-- ================================ -->
      <!-- This Start Chart For Peserta Perijinan Has No Details -->
      <br><br>
      <div class="line-divider w-75 mx-auto"></div>
      <div class="realisasi">
        <div class="mb-4 title medium">
          Peserta Perijinan Tidak Punya Detail
        </div>
        <loading
          v-if="loadingHasNoDetails"
          :loading="loadingHasNoDetails"
          :counts="1"
          class="nt-4"
          width="700"
          height="300"
          type="single-full2"
        ></loading>
        <template v-else>
          <chart
            :options="seriesPesertaPerizinanHasNoDetails"
            :init-options="initOptions"
            ref="seriesPesertaPerizinanHasNoDetails"
            :theme="theme"
            autoresize
          ></chart>
        </template>
      </div>
      <!-- ================================ -->
      <!-- This End Chart For Peserta Perijinan Has No Details -->

      <!-- ================================ -->
      <!-- This Start Table For Peserta Perijinan Tiap Bulan Has No Details -->
      <div class="line-divider w-75 mx-auto"></div>
      <div class="realiasi text-center mt-2">
        <div class="mb-4 title medium">Peserta Perijinan Tiap Bulan Tidak Punya Detail</div>
        <table-peserta-tidak-ada-detail route-url="admin.dashboard.peserta_perizinan_tiap_bulan_has_no_details"></table-peserta-tidak-ada-detail>
      </div>
      <!-- ================================ -->
      <!-- This End Table For Peserta Perijinan Tiap Bulan Has No Details -->
    </div>

    <b-modal
      v-model="confirmExport"
      id="modal-show-confirm"
      size="sm"
      title="Pilih Tahun"
      hide-footer
      centered
    >
      <konfirmasi
        :url="exportUrl"
        :type="exportType"
        :tahun="exportYear"
        :opt-year="optYear"
      ></konfirmasi>
    </b-modal>
    <b-modal
      v-model="perizinanExport"
      id="modal-show-confirm"
      size="sm"
      title="Pilih Perizinan"
      hide-footer
      centered
    >
      <konfirm
        :url="exportUrl"
        :type="exportType"
        :jenis="exportJenis"
        :opt-perizinan="optPerizinan"
      ></konfirm>
    </b-modal>
  </div>
</template>

<script>
import ECharts from 'vue-echarts'
import 'echarts/lib/chart/pie'
import 'echarts/lib/component/tooltip'
import 'echarts/lib/component/legend'
import 'echarts/lib/component/title'
import 'echarts/lib/component/dataset'

import "@/vendor/echart/theme/walden"
import {getPesertaPerijinan, getPesertaJenisPerijinan, getPesertaPerizinanHasNoDetail} from '@/frontend/data/jakpreneur';
import Loading from "@/backend/components/Loading"

export default {
  name: "Perijinan",
  components: {
    chart:ECharts,
    Loading,
    Konfirmasi: () => import('@/backend/components/dashboard/parts/details/Konfirmasi.vue'),
    Konfirm: () => import('@/backend/components/dashboard/parts/details/Konfirm.vue'),
    TablePerMonth: () => import('@/backend/components/dashboard/parts/details/_DetailTablePerMonth'),
    TablePesertaTidakAdaDetail: () => import('@/backend/components/dashboard/parts/details/_DetailDataPeserta'),
  },
  data() {
    return {
      loading: false,
      loadingJenis: false,
      loadingGetJenis: false,
      loadingHasNoDetails: false,
      seriesPerijinan: {},
      seriesJenisPerijinan: {},
      seriesPesertaPerizinanHasNoDetails: {},
      theme: 'walden',
      tahun: '2021',
      initOptions: {
        renderer: 'canvas',
      },
      confirmExport: false,
      perizinanExport: false,
      exportYear: null,
      exportType: null,
      exportUrl: null,
      exportJenis: null,
      optYear: [],
      optPerizinan: [
        // {value: '1', text: 'Izin Usaha Mikro Kecil'},
        // {value: '2', text: 'Izin Pangan dan Industri Rumah Tangga'},
        // {value: '3', text: 'Tanda Daftar Usaha Pariwisata'},
        // {value: '4', text: 'Tanda Daftar Usaha Perikanan'},
        // {value: '5', text: 'Tanda Pencatatan Kegiatan Perikanan'},
        // {value: '6', text: 'Surat Izin Penangkapan Ikan'},
        // {value: '7', text: 'Izin Usaha Industri'},
        // {value: '8', text: 'SIUP Kecil'},
        // {value: '9', text: 'SIUP Menengah'},
        // {value: '10', text: 'SIUP Besar'},
        // {value: '11', text: 'Surat Keterangan Usaha'},
        // {value: '12', text: 'Nomor Izin Berusaha (NIB)'},
      ],
    }
  },
  created() {
    this.fetchData()
    this.fetchDataJenis()
    this.getJenisPerizinan()
    this.getPesertaPerizinanHasNoDetails()
  },
  methods: {
    async fetchData() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.perijinan_details')
      ).then(perijinan => {
        this.seriesPerijinan = getPesertaPerijinan(perijinan.data)
        this.setOptionYear(perijinan.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
    async fetchDataJenis() {
      this.loadingJenis = true
      this.$http.get(
        route('admin.dashboard.jenis_perijinan')
      ).then(jenis => {
        this.seriesJenisPerijinan = getPesertaJenisPerijinan(jenis.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingJenis = false)
    },
    async getJenisPerizinan(){
      this.loadingGetJenis = true
      this.$http.get(
        route('admin.dashboard.get_jenis_perijinan')
      ).then(getJenis => {
        this.setOptionPerizinan(getJenis.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loadingGetJenis = false)

    },
    async getPesertaPerizinanHasNoDetails(){
      this.loadingHasNoDetails = true
      this.$http.get(
        route('admin.dashboard.peserta_perizinan_has_no_details')
      ).then(getPesertaPerizinanHasNoDetails => {
        this.seriesPesertaPerizinanHasNoDetails = getPesertaPerizinanHasNoDetail(getPesertaPerizinanHasNoDetails.data)
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=>this.loadingHasNoDetails = false)
    },
    async ExportPesertaPerizinanHasNoDetails() {
      window.location = this.$app.route('admin.dashboard.export_peserta_perizinan_has_no_detail')
    },
    setOptionYear(data) {
      this.optYear = !_.isEmpty(data) ? _.map(data, function(el){
        return {
          'text' : el.tahun,
          'value' : el.tahun
        }
      }) : []
      this.optYear.unshift({
        'text' : 'Pilih Tahun',
        'value' : null
      }),
      this.optYear.unshift({
        'text' : 'Semua Tahun',
        'value' : 'all'
      })
    },
    setOptionPerizinan(getJenis) {
      this.optPerizinan = !_.isEmpty(getJenis) ? _.map(getJenis,function(el){
        return {
          'text' : el.nama,
          'value' : el.id
        }
      }) : []
      this.optPerizinan.unshift({
        'text' : 'PIRT',
        'value' : 2
      }),
       this.optPerizinan.unshift({
        'text' : 'Sertifikat Halal',
        'value' : 33
      }),

      this.optPerizinan.unshift({
        'text' : 'Pilih Perizinan',
        'value' : null
      })
    },
    beforeExport(type) {
      this.confirmExport = true
      this.exportType = type
      this.exportUrl = 'admin.dashboard.export_peserta_perijinan'
    },
    beforeExportPerizinan(type){
      // alert('ok')
      this.perizinanExport = true
      this.exportType = type
      // let filter = this.optPerizinan
      // this.setOptionPerizinan(filter)
      // console.log(this.setOptionPerizinan());
      this.exportUrl = 'admin.dashboard.export_by_jenis_perizinan'
    }
  }
}
</script>

<style>

</style>
