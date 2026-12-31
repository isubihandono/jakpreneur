<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Dashboard QRIS Peserta Jakpreneur
        </h3>
        <div class="card-options">
          <b-button
            :to="{name: 'qris_existing', params: {id: pksLatest.slug_path}}"
            class="btn-pill text-uppercase mr-1 btn-blue shadow"
            style="color: white !important;"
            v-b-tooltip.hover
            title="Data QRIS"
            size="sm"
            pill
          >
            <i class="fe fe-grid"></i> Data QRIS
          </b-button>
          <b-button
            :to="{name: 'qris_form', params: {id: pksLatest.slug_path}}"
            class="btn-pill text-uppercase mr-1 btn-youtube shadow"
            style="color: white !important;"
            v-b-tooltip.hover
            title="Tambah"
            size="sm"
            pill
          >
            <i class="fe fe-plus-circle"></i> Tambah
          </b-button>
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
      <b-card-body>
        <b-alert show variant="info">
          <h4 class="alert-heading">
            <i class="fe fe-info-circle"></i> Informasi
          </h4>
          <p>
            Silahkan klik tombol 'DATA QRIS' jika anda sudah mempunyai QRIS sebelumnya.
            Dan untuk pengajuan Qris Baru silahkan klik Tombol 'TAMBAH'
          </p>
        </b-alert>
        <ve-loading
          :active="loadingCekStatus"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <!-- <permohonan-pemodalan :pks="pksLatest.slug_path"></permohonan-pemodalan> -->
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
          <template slot="nomor" slot-scope="row">
            <span>{{ row.index + 1 }}</span>
          </template>
          <template slot="user" slot-scope="row">
            <h6>{{ row.item.user.name }}</h6>
            <p class="m-0">NIK: {{ row.item.user.profil.nik }}</p>
          </template>
          <template slot="usaha" slot-scope="row">
            <h6>{{ row.item.profil_usaha.nama_lengkap_perusahaan }}</h6>
            <p class="m-0">{{ row.item.profil_usaha.nama_komersil }}</p>
          </template>

          <template slot="bank" slot-scope="row">
            <h6>{{ row.item.name_bank }}</h6>
            <p class="m-0">{{ row.item.account_number }}</p>
          </template>

          <template slot="status" slot-scope="row">
            <b-badge
              :variant="setVariant(row.item.status)"
              pill
              :class="{
                'p-2': true,
                shadow: true
              }"
            >
              {{ row.item.status }}
            </b-badge>
          </template>

          <template slot="url_qris" slot-scope="row">
            <button class="btn btn-success btn-sm" @click="showQris(row.item.image_url_large)" v-if="row.item.image_url_large != null">QRIS</button>
            <p v-else>-</p>
          </template>

          <template slot="owner_phone_number" slot-scope="row">
            <p class="m-0">{{ row.item.owner_phone_number }}</p>
          </template>

          <template slot="last_check_at" slot-scope="row">
            <p class="m-0">{{ row.item.last_check_at }}</p>
          </template>

          <template slot="actions" slot-scope="row">
            <div>
              <b-button
                variant="primary"
                size="sm"
                v-b-tooltip.hover.top="'Cek Status'"
                class="text-uppercase mr-1 shadow"
                @click="cekStatusPengajuan(row.item)"
              >
                <i class="fe fe-info"></i> Cek Status
              </b-button>
            </div>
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
      <b-modal
        v-model="showDetail"
        id="modal-detail"
        hide-footer
        size="md"
        centered
      >
        <ve-loading :active="loadingDetail" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <div v-if="loading" id="wrapper-loading">

        </div>
        <div class="peserta-qr-code text-center" v-else>
          <b-card
            class="qr-container border-0 shadow-none d-flex pb-0 hw-card mx-auto"
            ref="printQrcode"
          >
            <!-- <b-img src="/images/visualisasi-qris.jpeg" fluid alt="Visualisasi QRIS"></b-img> -->
            <b-card-header class="justify-content-center mb-0 mt-0 border-0">
              <div>
                <b-img :src="selectedQris" style="margin-top: 14rem;" :width="200" fluid alt="QRIS"></b-img>
              </div>

            </b-card-header>
            <b-card-footer class="b-radius more jakpreneur-bg m-5 border-0 text-white">
              <h4 class="m-0">SCAN FOR MORE INFORMATION</h4>
            </b-card-footer>
            <div class="footer-copyright">&copy; {{ new Date().getFullYear() }} Jakpreneur - DKI Jakarta</div>
          </b-card>
          <div class="text-center mb-5 btn-cetak">
            <b-button variant="primary" size="md" @click="printQr" :disabled="loadingDownload">
              <fa-icon icon="print" class="mr-1"></fa-icon>Cetak QRIS
            </b-button>
          </div>
        </div>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')
const pesertaQris = createNamespacedHelpers('pesertaqris')
import { jsPDF } from 'jspdf'

export default {
  name: 'PemodalanList',
  components: {
    PermohonanPemodalan: () =>
      import(/* webpackChunkName: "backend-peserta" */ '../aktivitas/PengajuanPemodalanUsahaList'),
    SumberPemodalan: () =>
      import(/* webpackChunkName: "backend-peserta" */ '../aktivitas/PemodalanUsahaList')
  },
  data(){
    return {
      stacked: false,
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: '#', sortable: false },
        {
          key: 'user',
          label: 'Peserta',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'usaha',
          label: 'Profil Usaha',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'bank',
          label: 'Bank',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'name_business_criteria',
          label: 'Tipe Usaha',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Pengajuan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'url_qris',
          label: 'QRIS',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'owner_phone_number',
          label: 'Phone Number',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'last_check_at',
          label: 'Last Check',
          class: 'text-left',
          sortable: true
        }
      ],
      showDetail: false,
      detailPengajuan: null,
      loadingDetail: false,
      loadingStatus: false,
      loadingCekStatus: false,
      selectedQris: null,
      loadingDownload: false
    }
  },
  computed: {
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    ...pesertaQris.mapState({
      dataItems: 'items',
      loading: 'loading',
      periode: 'periode',
      pagination: 'pagination',
      loadingValidasi: state => model => {
        return state['loadingValidasi' + model]
      }
    }),
  },
  created() {
    if (_.isEmpty(this.pksLatest)) this.getPksLatest()
    if (_.isEmpty(this.dataItems)) this.reloadData()
  },
  methods: {
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pesertaQris.mapActions({
      getDataList: 'queryItems',
      validasiInput: 'validasiInput'
    }),
    ...pesertaQris.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    pilihPeriode(tahun) {
      this.selectedPeriode = tahun
      this.setPeriode(tahun)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        id_profil: _.get(this.$app.user, 'profil.id'),
      })
    },
    searchData() {
      this.setPage(1)
      this.reloadData()
    },
    async showQris(url) {
      this.selectedQris = url
      this.showDetail = true
    },
    async cekStatusPengajuan(item) {
      const param = {
        id: item.id,
        nik: item.user.profil.nik,
        phone: item.owner_phone_number
      }
      try {
        this.loadingCekStatus = true
        let url = `/api/qris/check-status`
        let { data } = await this.$http.post(url, param)
        if(data.status){
          this.$app.noty['success'](data.message)
          this.reloadData()
        }
        this.loadingCekStatus = false
        this.$app.noty['falied'](data.message)
      } catch (error) {
        this.loadingCekStatus = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    formatRupiah(angka, prefix) {
      let number_string = angka.replace(/[^,\d]/g, "").toString(),
      split = number_string.split(","),
      sisa = split[0].length % 3,
      rupiah = split[0].substr(0, sisa),
      ribuan = split[0].substr(sisa).match(/\d{3}/gi),
      separator = sisa;

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if (ribuan) {
        separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
      }

      rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
      return prefix == undefined ? `Rp. ${rupiah}` : rupiah ? `Rp. ${rupiah}` : ``;
    },
    setVariant(status) {
      let variant = ``
      if(status == `Menunggu Verifikasi`) {
        variant = `secondary`
      } else if(status == `Approved`) {
        variant = `success`
      } else {
        variant = `danger`
      }

      return variant
    },
    async printQr() {
      this.loadingDownload = true
      var pdf = new jsPDF('P', 'mm', 'b5')
      var contentQr = this.$refs.printQrcode
      var scaleup = 1.27
      var width = pdf.internal.pageSize.getWidth()*scaleup
      var height = pdf.internal.pageSize.getHeight()*scaleup

      const options = {
        type: 'dataURL',
        width: 591,
        height: 822,
        quality: 1.65,
        scale: 1.4,
        useCORS: true
      }
      var canvasQr = await this.$html2canvas(contentQr, options)
      pdf.addImage(canvasQr, 'JPEG', 0, 18, width, height)
      pdf.save('QRIS-' + Date.now() + '.pdf')

      this.loadingDownload = false
    },
  },
}
</script>

<style lang="scss">
  .peserta-qr-code {
    .modal-header {
      border-bottom: none;
    }
    .card-body {
      padding-top: 0rem;
      padding-bottom: 0rem;
    }
    .b-radius {
      border-radius: .5rem !important;
    }
    .more {
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
    }
    .footer-copyright {
      font-size: 77%;
      margin-top: 3rem;
    }
  }

  #wrapperQris {
    background: url('/images/visualisasi-qris.jpeg');
    background-repeat: no-repeat;
    background-size: 360px;
    height: 40rem;
    width: 27rem;
  }
</style>
