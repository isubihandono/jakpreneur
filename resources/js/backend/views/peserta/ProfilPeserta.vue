<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col lg="4" md="6" sm="12">
          <div v-if="model">
            <b-card :title="model.nama" :img-src="model.photo" img-top v-cloak>
              <label class="custom-switch">
                <input type="checkbox" class="custom-switch-input" :checked="model.active" disabled />
                <span class="custom-switch-indicator"></span>
                <span class="custom-switch-description">{{ model.active ? 'Aktif' : 'Non Aktif' }}</span>
              </label>
            </b-card>
            <b-card title="QR Code Anda" v-cloak>
              <b-card-body class="text-center mt-1">
                <div>
                  <div ref="qrcode"></div>
                </div>
                <b-button variant="success" class="mt-3" v-b-modal.previewQr>
                  <fa-icon icon="eye" class="mr-1"></fa-icon>Preview
                </b-button>
              </b-card-body>
            </b-card>
          </div>
        </b-col>
        <b-col lg="8" md="6" sm="12">
          <b-card>
            <b-row class="justify-content-center">
              <b-col xl="12">
                <b-form-group label="NIK/Nomor KTP" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.nik"></b-form-input>
                </b-form-group>
                <b-form-group label="Nomor KK" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.kk"></b-form-input>
                </b-form-group>
                <b-form-group label="Nama Lengkap" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.nama"></b-form-input>
                </b-form-group>
                <b-form-group label="Jenis Kelamin" :label-cols="3" horizontal>
                  <b-form-input readonly :value="jkString(model.jenis_kelamin)"></b-form-input>
                </b-form-group>
                <b-form-group label="Tempat Lahir" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.tempat_lahir"></b-form-input>
                </b-form-group>
                <b-form-group label="Tanggal Lahir" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.tgl_lahir"></b-form-input>
                </b-form-group>
                <b-form-group label="Agama" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.agama"></b-form-input>
                </b-form-group>
                <b-form-group label="Status Perkawinan" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.status_kawin"></b-form-input>
                </b-form-group>
                <b-form-group label="Status Hubungan Keluarga" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.status_keluarga"></b-form-input>
                </b-form-group>
                <b-form-group label="Pendidikan Terakhir" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.pendidikan"></b-form-input>
                </b-form-group>
                <b-form-group label="Pekerjaan" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.pekerjaan"></b-form-input>
                </b-form-group>
                <b-form-group label="Alamat" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.alamat"></b-form-input>
                </b-form-group>
                <b-form-group label="Nomor RT" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.no_rt"></b-form-input>
                </b-form-group>
                <b-form-group label="Nomor RW" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.no_rw"></b-form-input>
                </b-form-group>
                <b-form-group label="Kelurahan" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.kelurahan"></b-form-input>
                </b-form-group>
                <b-form-group label="Kecamatan" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.kecamatan"></b-form-input>
                </b-form-group>
                <b-form-group label="Kabupaten/Kotamadya" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.kabupaten"></b-form-input>
                </b-form-group>
                <b-form-group label="Provinsi" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.provinsi"></b-form-input>
                </b-form-group>
                <b-form-group label="Kode Pos" :label-cols="3" horizontal>
                  <b-form-input readonly :value="model.kode_pos"></b-form-input>
                </b-form-group>
                <b-form-group label :label-cols="3" horizontal>
                  <b-form-checkbox
                    id="domisili_ktp"
                    v-model="model.domisili_ktp"
                    :value="true"
                    :unchecked-value="false"
                  >Alamat Domisili sama dengan Alamat KTP</b-form-checkbox>
                </b-form-group>
                <div v-if="domisiliTidakSamaKtp">
                  <b-form-group label="Alamat Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_alamat"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Nomor RT Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_rt" v-mask="'##'"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Nomor RW Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_rw" v-mask="'##'"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Kelurahan Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_kelurahan"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Kecamatan Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_kecamatan"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Kab/Kotamadya Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_kabupaten"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Provinsi Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_provinsi"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Kode Pos Domisili" :label-cols="3" horizontal>
                    <b-form-input v-model="model.domisili_kodepos" v-mask="'#####'"></b-form-input>
                    <!-- <v-select2
                      id="domisili_kodepos"
                      label="kode_pos"
                      v-model="model.domisili_kodepos"
                      :options="dataKodePos"
                      @search:focus="startSearchKodePos"
                      @search:blur="closeSearchKodePos"
                      @search="onSearchKodePos"
                      :filterable="false"
                    >
                      <template slot="no-options">Ketik Kodepos/Nama Kelurahan</template>
                      <template slot="option" slot-scope="option">
                        <div class="d-center">{{ option.kode_pos }} {{ option.nama_kel }}</div>
                      </template>
                      <template slot="selected-option" slot-scope="option">
                        <div class="selected d-center text-dark">{{ option.kode_pos }}</div>
                      </template>
                    </v-select2>-->
                  </b-form-group>
                </div>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
                  :disabled="loading"
                >Update</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
      <b-modal
        id="previewQr"
        title="Preview"
        size="lg"
        hide-footer
        @shown="generateQr('previewQrcode')"
      >
        <div class="modal-container">
          <b-card
            class="text-center border-0 bg-card-orange d-flex pb-5 hw-card mx-auto"
            ref="printQrcode"
          >
            <b-card-header class="justify-content-center mb-5 mt-4 border-0">
              <h1>
                <b-img src="/assets/pkt/logo-warna.png" :width="285" fluid alt="Logo"></b-img>
              </h1>
            </b-card-header>
            <div class="b-radius qr-bg bg-white mx-auto shadow p-6 mb-5">
              <div ref="previewQrcode" class="mb-5"></div>
              <strong class="mt-4 text-dark">{{ model.nama }}</strong>
            </div>
            <b-card-footer class="b-radius txt-info shadow mt-5 border-0 bg-fire text-white">
              <h4 class="m-0">SCAN FOR MORE INFORMATION</h4>
            </b-card-footer>
          </b-card>
          <div class="text-center mb-4 btn-cetak">
            <b-button variant="primary" size="lg" @click="printQr">
              <fa-icon icon="print" class="mr-1"></fa-icon>Cetak
            </b-button>
          </div>
        </div>
      </b-modal>
    </form>
  </div>
</template>

<script>
import _ from 'lodash'
import { jsPDF } from 'jspdf'
import EzQrCode from 'easyqrcodejs'

export default {
  name: 'ProfilPeserta',
  props: ['id'],
  data() {
    return {
      validation: {},
      urlQr: '',
      sizeQr: 200,
      loading: false,
      dataKodePos: [],
      listPath: '/peserta-profil',
      model: {}
    }
  },
  computed: {
    domisiliTidakSamaKtp() {
      return !this.model.domisili_ktp
    }
  },
  async created() {
    await this.fetchData()
    await this.geturlQr()
    await this.generateQr()
  },
  methods: {
    async geturlQr() {
      let url = window.location.origin
      let slug = this.model.slug_path
      this.urlQr = url + '/peserta-detail/' + slug
    },
    async generateQr(ref = 'qrcode') {
      var qrcode = new EzQrCode(this.$refs[ref], {
        text: this.urlQr,
        width: this.sizeQr,
        height: this.sizeQr,
        logo: "/assets/jakpreneur/logo-jakpreneur.png",
        logoWidth: undefined,
        logoHeight: undefined,
        logoBackgroundColor: '#ffffff',
        logoBackgroundTransparent: false
      })
    },
    async printQr() {
      this.loading = true
      var pdf = new jsPDF('P', 'mm', 'b5')
      var contentQr = this.$refs.printQrcode
      var width = pdf.internal.pageSize.getWidth()
      var height = pdf.internal.pageSize.getHeight()

      const options = {
        type: 'dataURL',
        width: 591,
        height: 822
      }
      var canvasQr = await this.$html2canvas(contentQr, options)
      pdf.addImage(canvasQr, 'JPEG', 0, 0, width, height)
      pdf.save('PKT_QRCode_' + this.model.nama + '.pdf')

      this.$bvModal.hide('previewQr')
      this.loading = false
    },
    async fetchData() {
      this.loading = true

      let { data } = await this.$http.get(
        this.$app.route(`admin.peserta-profil.show`)
      )

      Object.keys(data).forEach(key => {
        this.$set(this.model, key, data[key])
        // if (key in this.model) {
        //   this.model[key] = data[key]
        // }
      })

      this.onModelChanged()
      // this.geturlQr()
      // this.generateQr()
      this.loading = false
    },
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      if (parseInt(jk) !== 'NaN') return jk
      return 'Perempuan'
    },
    onModelChanged() {},
    feedback(name) {
      if (this.state(name)) {
        return this.validation.errors[name][0]
      }
    },
    state(name) {
      return this.validation.errors !== undefined &&
        this.validation.errors.hasOwnProperty(name)
        ? 'invalid'
        : null
    },
    async onSubmit() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('admin.peserta-profil.update', {
        peserta_profil: this.model.slug_path
      })
      let formData = this.$app.objectToFormData(this.model)

      formData.append('_method', 'PUT')

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        }
      } catch (e) {
        this.loading = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

        // Validation errors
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
    onSearchKodePos(search, loading) {
      loading(true)
      this.searchKodePos(loading, search, this)
    },
    searchKodePos: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('api.kodepos.search_all', { q: search }))
        .then(res => {
          vm.dataKodePos = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKodePos = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
    startSearchKodePos() {
      if (this.model.domisili_kelurahan !== null) {
        this.onSearchKodePos(this.model.domisili_kelurahan, () => {})
      }
    },
    closeSearchKodePos() {
      // console.log('close')
    }
  }
}
</script>

<style scoped>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
.bg-card-orange {
  background: #f2994a; /* fallback for old browsers */
  background: -webkit-linear-gradient(
    to right,
    #f2c94c,
    #f2994a
  ); /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(
    to right,
    #f2c94c,
    #f2994a
  ); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
}
.hw-card {
  min-width: 591px;
  max-width: 591px;
  height: 822px;
  transition: 0.5s ease;
  backface-visibility: hidden;
}
.qr-bg {
  width: fit-content;
}
.b-radius {
  border-radius: 1rem;
  -webkit-border-radius: 1rem;
  -moz-border-radius: 1rem;
}
.txt-info {
  margin-top: 3rem !important;
}
.bg-fire {
  background: #cb2d3e; /* fallback for old browsers */
  background: -webkit-linear-gradient(
    to right,
    #ef473a,
    #cb2d3e
  ); /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(
    to right,
    #ef473a,
    #cb2d3e
  ); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
}
.btn-cetak {
  transition: 0.5s ease;
  opacity: 0;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  text-align: center;
}
.modal-container:hover .hw-card {
  cursor: pointer;
  opacity: 0.4;
}
.modal-container:hover .btn-cetak {
  opacity: 1 !important;
}
</style>
