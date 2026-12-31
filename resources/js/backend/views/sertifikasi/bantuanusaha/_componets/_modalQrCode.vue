<template>
  <div class="peserta-qr-code text-center">
    <b-card ref="printQrcode">
      <b-card-header>
        <b-row class="col-lg-12">
          <b-col class="col-lg-2 mt-2">
            <b-img
              src="/assets/pkt/logo-dki.png"
              style="width: 120px; height: 110px"
              fluid
              alt="Logo"
            >
            </b-img>
          </b-col>
          <b-col class="col-lg-8 align-center mt-6">
            <h3>BUKTI PENERIMAAN BANTUAN USAHA</h3>
          </b-col>
          <b-col class="col-lg-2 align-center mt-2">
            <div ref="qrCodeBU" class="qrCode"></div>
          </b-col>
        </b-row>
      </b-card-header>
      <b-card-body>
        <!-- <b-col> <div ref="qrCodeBU" class="qrCode"></div></b-col> -->
        <b-container class="bv-example-row">
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Nama Penerima</strong></b-col>
            <b-col class="mb-1">: {{ peserta.nama }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>NIK KTP</strong></b-col>
            <b-col class="mb-1">: {{ peserta.nik }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>NIK KK</strong></b-col>
            <b-col class="mb-1">: {{ peserta.kk }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Nomor HP</strong></b-col>
            <b-col class="mb-1">: {{ peserta.ponsel }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Jenis Usaha</strong></b-col>
            <b-col class="mb-1">: {{ peserta.jenis_usaha }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Nama Usaha</strong></b-col>
            <b-col class="mb-1">: {{ peserta.nama_usaha }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Alamat Usaha</strong></b-col>
            <b-col class="mb-1"
            >:
              {{
                peserta.alamat_usaha
                  ? peserta.alamat_usaha
                  : 'Belum Mengisi Alamat Usaha'
              }}</b-col
            >
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Jenis Barang</strong></b-col>
            <b-col class="mb-1">: {{ peserta.jenis_barang }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Nama Barang</strong></b-col>
            <b-col class="mb-1">: {{ peserta.nama_barang }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Penyelenggara</strong></b-col>
            <b-col class="mb-1">: {{ peserta.penyelenggara }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Nama Pelatihan</strong></b-col>
            <b-col class="mb-1">: {{ peserta.nama_pelatihan }}</b-col>
          </b-row>
          <b-row class="text-left">
            <b-col cols="4" class="mb-1"><strong>Tahun</strong></b-col>
            <b-col class="mb-1">: {{ peserta.tahun }}</b-col>
          </b-row>
        </b-container>
      </b-card-body>
    </b-card>
    <b-card-footer>
      <b-button variant="primary" size="md" @click="printQr">
        <fa-icon icon="print" class="mr-1"></fa-icon>Cetak QR Code
      </b-button>
    </b-card-footer>
  </div>
</template>

<script>
import EzQrCode from 'easyqrcodejs'
import { jsPDF } from 'jspdf'

export default {
  name: 'ModalQrCode',
  props: {
    slug: {
      type: String,
      default: () => {},
      required: true,
    },
    bantuan: {
      type: String,
      default: () => {},
      required: true,
    },
    barang: {
      type: String,
      default: () => {},
      required: true,
    },
    peserta: {
      type: Object,
      default: () => {},
      required: true,
    },
  },
  data() {
    return {
      urlQr: null,
      sizeQr: {
        width: 110,
        height: 110,
      },
      loading: false,
      listPath: '/peserta-profil',
    }
  },
  created() {
    // this.generateQr()
  },
  mounted() {
    this.geturlQr()
  },
  methods: {
    async geturlQr() {
      let url = window.location.origin
      let slug = this._props.slug
      let bantuan = this._props.bantuan
      let barang = this._props.barang
      this.urlQr =
        url +
        '/backend/monitoring-bantuan-usaha-peserta/' +
        bantuan +
        '/' +
        barang +
        '/form'
      // { params: bantuan, barang }
      this.generateQr()
    },
    async generateQr(ref = 'qrCodeBU') {
      var qrcode = new EzQrCode(this.$refs[ref], {
        text: this.urlQr,
        width: this.sizeQr.width,
        height: this.sizeQr.height,
      })
    },
    async printQr() {
      this.loading = true
      var pdf = new jsPDF('P', 'mm', 'a4')
      var contentQr = this.$refs.printQrcode
      // var scaleup = 1.3
      // var width = pdf.internal.pageSize.getWidth() * scaleup
      // var height = pdf.internal.pageSize.getHeight() * scaleup
      var width = pdf.internal.pageSize.getWidth()
      var height = pdf.internal.pageSize.getHeight()

      const options = {
        type: 'dataURL',
        width: 800,
        height: 900,
        quality: 1.65,
        // scale: 1,
      }
      var canvasQr = await this.$html2canvas(contentQr, options)
      pdf.addImage(canvasQr, 'JPEG', 0, 18, width, height)
      pdf.save('BANTUAN_USAHA_' + this.peserta.nama + '.pdf')

      this.loading = false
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
    border-radius: 0.5rem !important;
  }
  .more {
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
  }
  .footer-copyright {
    font-size: 77%;
    margin-top: 3rem;
  }
}
</style>
