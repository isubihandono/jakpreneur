<template>
  <div class="peserta-qr-code text-center">
    <b-card
      class="qr-container border-0 shadow-none d-flex pb-0 hw-card mx-auto"
      ref="printQrcode"
    >
      <b-card-header v-if="!qrOnly" class="justify-content-center mb-3 mt-0 border-0">
        <h1>
          <b-img src="/assets/pkt/logo-warna2.png" :width="265" fluid alt="Logo"></b-img>
        </h1>
      </b-card-header>
      <div class="b-radius qr-bg bg-white mx-auto p-2">
        <div ref="qrcode" class="mb-5"></div>
        <strong class="mt-4 text-dark">{{ peserta.nama }}</strong>
      </div>
      <b-card-footer v-if="!qrOnly" class="b-radius more jakpreneur-bg m-5 border-0 text-white">
        <h4 class="m-0">SCAN FOR MORE INFORMATION</h4>
      </b-card-footer>
      <div class="footer-copyright">&copy; {{ new Date().getFullYear() }} Jakpreneur - DKI Jakarta</div>
    </b-card>
    <div v-if="!qrOnly" class="text-center mb-5 btn-cetak">
      <b-button variant="primary" size="md" @click="printQr">
        <fa-icon icon="print" class="mr-1"></fa-icon>Cetak QR Code
      </b-button>
    </div>
  </div>
</template>

<script>
import EzQrCode from 'easyqrcodejs'
import { jsPDF } from 'jspdf'

export default {
  name: 'PesertaQrCode',
  props: {
    peserta: {
      type: Object,
      default: () => {},
      required: true
    },
    qrOnly: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      urlQr: null,
      sizeQr: {
        width: 200,
        height: 200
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
      let slug = this.peserta.slug_path
      this.urlQr = url + '/peserta-detail/' + slug
      this.generateQr()
    },
    async generateQr(ref = 'qrcode') {
      var qrcode = new EzQrCode(this.$refs[ref], {
        text: this.urlQr,
        width: this.sizeQr.width,
        height: this.sizeQr.height,
        logo: "/assets/jakpreneur/logo-jakpreneur-box.png",
        logoWidth: undefined,
        logoHeight: undefined,
        logoBackgroundColor: '#ffffff',
        logoBackgroundTransparent: false,
      })
    },
    async printQr() {
      this.loading = true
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
      }
      var canvasQr = await this.$html2canvas(contentQr, options)
      pdf.addImage(canvasQr, 'JPEG', 0, 18, width, height)
      pdf.save('PKT_QRCode_' + this.peserta.nama + '.pdf')

      this.loading = false
    },
  }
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
</style>
