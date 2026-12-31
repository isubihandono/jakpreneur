<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">
              Form Pengisian Data Sertifikat Izin Edar Makanan (Nomor Izin Edar)
            </h4>
          </template>
          <b-form-group label-cols="6" label="Nomor CPPOB">
            <strong>{{ model.nomor_cppob }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tanggal Terbit">
            <strong>{{ model.tgl_terbit | formatDateNoTime }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tanggal Uji Laboratorium">
            <strong>{{ model.tgl_uji_lab | formatDateNoTime }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nomor Bukti Pembayaran">
            <strong>{{ model.nomor_bukti_pembayaran }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tanggal Pembayaran">
            <strong>{{ model.tanggal_pembayaran }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nama Peserta">
            <strong>{{ model.nama_peserta }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="NIK Peserta">
            <strong>{{ model.nik_peserta }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="No Daftar">
            <strong>{{ model.no_daftar }}</strong>
          </b-form-group>
        </b-card>
      </b-col>
      <b-col lg="12">
        <b-card class="p-4">
          <b-form
            ref="sertifikatNMd"
            @submit.prevent="submitSertifikat"
            :novalidate="true"
          >
            <b-form-group label-cols="6" label="Nomor Izin Edar">
              <strong>{{ model.nomor_izin_edar }}</strong>
            </b-form-group>
            <b-form-group
              label="Tanggal Terbit"
              label-for="tgl_terbit_sertifikat"
              label-cols="6"
            >
              <template slot="label">
                Tanggal Terbit Sertifikat
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-input-group>
                <template>
                  <p-datetimepicker
                    v-model="model.tgl_terbit_sertifikat"
                    id="tgl_terbit_sertifikat"
                    name="tgl_terbit_sertifikat"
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
            <b-form-group
              label="Tanggal Kadaluarsa Sertifikat"
              label-for="tgl_kadaluarsa_sertifikat"
              label-cols="6"
            >
              <template slot="label">
                Tanggal Kadaluarsa Sertifikat
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-input-group>
                <template>
                  <p-datetimepicker
                    v-model="model.tgl_kadaluarsa_sertifikat"
                    id="tgl_kadaluarsa_sertifikat"
                    name="tgl_kadaluarsa_sertifikat"
                    class="col-10"
                    v-validate="'required'"
                    data-vv-name="tgl_kadaluarsa_sertifikat"
                    data-vv-as="Tanggal Kadaluarsa Sertifikat"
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
                Jenis Pangan
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                v-model="model.jenis_pangan"
                cols="1"
                autocomplete="off"
                required
              ></b-form-input>
            </b-form-group>
            <b-form-group label-cols="6" label="no_sttd">
              <template slot="label">
                Nama Dagang
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                v-model="model.nama_dagang"
                cols="1"
                autocomplete="off"
                required
              ></b-form-input>
            </b-form-group>
            <b-form-group>
              <b-button variant="success" type="submit" size="sm">
                Submit
              </b-button>
            </b-form-group>
          </b-form>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>
<script>
export default {
  name: 'SertifikatMd',
  comments: {},
  props: {
    idSertifikasi: {
      type: String
    }
  },
  data() {
    return {
      model: {
        tgl_terbit_sertifikat: null,
        tgl_kadaluarsa_sertifikat: null,
        jenis_pangan: null,
        nama_dagang: null
      }
    }
  },
  created() {
    this.getDataInformasi()
  },
  methods: {
    async getDataInformasi() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getDataNie', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async submitSertifikat() {
      this.loading = true
      let action = this.$app.route('admin.facility.storeSertifikatMd')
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
