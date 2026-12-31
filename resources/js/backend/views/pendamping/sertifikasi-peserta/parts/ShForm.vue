<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">Form Pengisian Data Sertifikat Halal</h4>
          </template>
          <form ref="formSh" @submit.prevent="submitSh" :novalidate="true">
            <b-form-group label-cols="6" label="Nama Fasilitasi">
              <strong>{{ model.nama_fasilitas }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nomor Daftar">
              <strong>{{ model.no_daftar }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nama Peserta">
              <strong>{{ model.nama_peserta }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nik Peserta">
              <strong>{{ model.nik }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nomor STTD">
              <strong>{{ model.nomor_sttd }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Tanggal Audit">
              <strong>{{ model.tanggal_audit | formatDateNoTime }}</strong>
            </b-form-group>
            <!-- <b-form-group label-cols="6" label="Nama Auditor">
              <strong>{{ model.auditor }}</strong>
            </b-form-group> -->
            <b-form-group label-cols="6" label="Tanggal Sidang Fatwa Komisi">
              <strong>{{
                model.tanggal_sidang_fatwa | formatDateNoTime
              }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nomor Ketetapan Surat">
              <strong>{{ model.nomor_ketetapan_surat }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Tanggal Sidang Fatwa Komisi">
              <strong>{{
                model.tanggal_ketetapan_halal | formatDateNoTime
              }}</strong>
            </b-form-group>
            <b-form-group
              label="Tanggal Terbit"
              label-for="tgl_sidang"
              label-cols="6"
            >
              <template slot="label">
                Tanggal Terbit
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-input-group>
                <template>
                  <p-datetimepicker
                    v-model="model.tgl_terbit_halal"
                    id="tgl_terbit"
                    name="tgl_terbit"
                    class="col-10"
                    v-validate="'required'"
                    data-vv-name="tgl_terbit"
                    data-vv-as="Tanggal Terbit"
                    data-vv-delay="600"
                    required
                  ></p-datetimepicker>
                </template>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                  <b-input-group-text data-clear>
                    <i class="fe fe-x-circle"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group label-cols="6" label="no_sttd">
              <template slot="label">
                Nomor Sertifikasi Halal
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                v-model="model.no_sertifikat"
                cols="1"
                autocomplete="off"
                required
              ></b-form-input>
            </b-form-group>

            <b-form-group>
              <h5 class="text-header fw-bold">
                Pilih Beberapa Produk Yang Halal
              </h5>
            </b-form-group>
            <b-form-group
              label="Produk Usaha"
              label-for="produk_usaha"
              :label-cols="6"
            >
              <v-multiselect
                v-model="model.id_produk"
                :options="produkUsaha"
                :multiple="true"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="false"
                track-by="nama_produk"
                label="nama_produk"
                v-validate="'required'"
                data-vv-delay="600"
                required
              >
              </v-multiselect>
            </b-form-group>
            <b-form-group>
              <b-button variant="success" type="submit" size="sm">
                Submit
              </b-button>
            </b-form-group>
          </form>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>
<script>
export default {
  name: 'ShForm',
  comments: {},
  props: {
    idSertifikasi: {
      type: String
    }
  },
  data() {
    return {
      OptStatus: [
        { value: 1, text: 'Selesai' },
        { value: 0, text: 'Proses' }
      ],
      produkUsaha: [],
      model: {
        id_produk: []
      }
    }
  },
  created() {
    this.getDataInformasi()
    this.getProdukUsaha()
  },
  methods: {
    async getDataInformasi() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getDataSh', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async getProdukUsaha() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getProdukUsahaSertifikasi', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.produkUsaha = res.data
        })
    },
    async submitSh() {
      this.loading = true
      let action = this.$app.route('admin.facility.storeSh')
      let formData = this.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.$router.push('/perizinan-sertifikasi-peserta')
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
