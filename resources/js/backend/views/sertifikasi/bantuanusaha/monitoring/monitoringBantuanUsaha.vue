<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-container fluid>
      <b-card>
        <b-card-title slot="header"
        >Monitoring Peserta Bantuan Usaha</b-card-title
        >
        <b-card-body>
          <div>
            <div class="d-flex justify-content-center mt-0 pt-0">
              <b-row :hidden="scanner == true">
                <b-col
                ><b-img
                  src="/assets/jakpreneur/gambar-qrCode.jpg"
                  style="width: 250px; height: 250px"
                ></b-img
                ></b-col>
              </b-row>
              <b-row v-if="scanner">
                <p class="error">{{ error }}</p>

                <!-- <p class="decode-result">
                  Last result: <b>{{ result }}</b>
                </p> -->
                <qrcode-stream
                  @decode="onDecode"
                  @init="onInit"
                ></qrcode-stream>
              </b-row>
            </div>
            <div class="d-flex justify-content-center">
              <b-row :hidden="scanner == true">
                <b-col>
                  <b-button @click="onCamera" variant="outline-primary"
                  >Scan Barcode</b-button
                  >
                </b-col>
              </b-row>
            </div>
            <div class="d-flex justify-content-center mt-2">
              <b-row>
                <b-col>
                  <b-button disabled variant="outline-primary">Atau</b-button>
                </b-col>
              </b-row>
            </div>
          </div>
          <div class="col-lg-12 mt-6">
            <b-row class="col-lg-6">
              <form @submit.prevent="onSubmit()">
                <b-form-group
                  label="Kode Barang"
                  label-for="kode_barang"
                  :label-cols="4"
                >
                  <b-form-input
                    id="kode_barang"
                    name="kode_barang"
                    v-model="model.kode_barang"
                    v-validate="'required'"
                    data-vv-name="kode_barang"
                    data-vv-as="Kode Barang"
                    data-vv-delay="600"
                    required
                    autocomplete="off"
                  >
                  </b-form-input>
                </b-form-group>
                <b-form-group
                  label="Kode Bantuan"
                  label-for="kode_bantuan"
                  :label-cols="4"
                >
                  <b-form-input
                    id="kode_bantuan"
                    name="kode_bantuan"
                    v-model="model.kode_bantuan"
                    v-validate="'required'"
                    data-vv-name="kode_bantuan"
                    data-vv-as="Kode Bantuan"
                    data-vv-delay="600"
                    required
                    autocomplete="off"
                  >
                  </b-form-input>
                </b-form-group>
                <div class="d-flex justify-content-end">
                  <div class="mr-2">
                    <b-button
                      variant="outline-danger"
                      :to="{ name: 'list_monitoring' }"
                    >
                      Data Monitoring
                    </b-button>
                  </div>
                  <div>
                    <b-button type="submit" variant="outline-secondary">
                      Search
                    </b-button>
                  </div>
                </div>
              </form>
            </b-row>
          </div>
        </b-card-body>
      </b-card>
    </b-container>
  </div>
</template>
<script>
import { QrcodeStream } from 'vue-qrcode-reader'
export default {
  name: 'MonitoringBantuanUsaha',
  components: {
    QrcodeStream,
  },
  data() {
    return {
      loading: false,
      scanner: false,
      result: '',
      error: '',
      model: {
        kode_barang: null,
        kode_bantuan: null,
      },
    }
  },
  methods: {
    onCamera() {
      this.scanner = true
    },
    onDecode(result) {
      // this.result = result
      window.location = `${result}`
    },
    onSubmit() {
      let vm = this
      let model = vm.model

      vm.$router.push({
        name: 'form_monitoring',
        params: {
          kodeBantuan: model.kode_bantuan,
          kodeBarang: model.kode_barang,
        },
      })
    },
    async onInit(promise) {
      try {
        await promise
      } catch (error) {
        if (error.name === 'NotAllowedError') {
          this.error = 'ERROR: you need to grant camera access permission'
        } else if (error.name === 'NotFoundError') {
          this.error = 'ERROR: no camera on this device'
        } else if (error.name === 'NotSupportedError') {
          this.error = 'ERROR: secure context required (HTTPS, localhost)'
        } else if (error.name === 'NotReadableError') {
          this.error = 'ERROR: is the camera already in use?'
        } else if (error.name === 'OverconstrainedError') {
          this.error = 'ERROR: installed cameras are not suitable'
        } else if (error.name === 'StreamApiNotSupportedError') {
          this.error = 'ERROR: Stream API is not supported in this browser'
        } else if (error.name === 'InsecureContextError') {
          this.error =
            'ERROR: Camera access is only permitted in secure context. Use HTTPS or localhost rather than HTTP.'
        } else {
          this.error = `ERROR: Camera error (${error.name})`
        }
      }
    },
  },
}
</script>

<style>
</style>
