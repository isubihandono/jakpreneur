<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="justify-content-center">
      <b-col lg="4" md="6" sm="12">
        <b-card v-if="model" :title="model.nama" :img-src="model.photo" img-top v-cloak>
          <label class="custom-switch">
            <input type="checkbox" class="custom-switch-input" :checked="model.active" disabled>
            <span class="custom-switch-indicator"></span>
            <span class="custom-switch-description">{{ model.active ? 'Aktif' : 'Non Aktif' }}</span>
          </label>
          <b-badge class="float-right" variant="info" v-if="!model.ktp_jakarta">Peserta Non DKI</b-badge>
          <b-card-body class="text-center mt-1">
            <h4 class="mb-4">QR Code Anda</h4>
            <div>
              <div ref="qrcode"></div>
            </div>
            <!-- <b-button variant="success" class="mt-3" v-b-modal.previewQr>
              <fa-icon icon="eye" class="mr-1"></fa-icon> Preview
            </b-button> -->
          </b-card-body>
        </b-card>
      </b-col>
      <b-col lg="8" md="6" sm="12">
        <b-card>
          <ProfilDukcapil v-if="model" :model="model" v-cloak></ProfilDukcapil>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import ProfilDukcapil from './parts/ProfilDukcapil'
import EzQrCode from 'easyqrcodejs'
import { log } from 'util'

export default {
  name: 'PesertaShow',
  components: {
    ProfilDukcapil
  },
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      loading: false,
      model: {},
      urlQr: '',
      sizeQr: 200,
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    geturlQr() {
      let vm = this
      let url = window.location.origin
      let slug = this.model.slug_path
      this.urlQr = url+'/peserta-detail/'+slug
    },
    generateQr(ref='qrcode') {
      var qrcode = new EzQrCode(this.$refs[ref], {
        text: this.urlQr,
        width: this.sizeQr,
        height: this.sizeQr,
        logo: "/assets/jakpreneur/logo-jakpreneur.png",
        logoWidth: undefined,
        logoHeight: undefined,
        logoBackgroundColor: '#ffffff',
        logoBackgroundTransparent: false
      });
    },
    async fetchData() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta.show', { peserta: this.id })
      )
      this.model = data
      this.onModelChanged()
      this.loading = false
    },
    onModelChanged() {
      this.geturlQr()
      this.generateQr()
    }
  }
}
</script>

<style>
</style>
