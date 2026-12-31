<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">
              Verifikasi Upload Berkas Pendaftaran Nomor Izin Edar (NIE)
            </h4>
          </template>
          <b-col cols="12">
            <b-alert show variant="info">
              <p class="mb-0">
                1. Apakah proses pendaftaran sudah selesai dilakukan ?
                <br /><br />
                2. Apakah berkas yang diunggah pada aplikasi udah sesuai ?
                <br /><br />
                3. Dengan sudah terisinya data pendaftaran Nomor Izin Edar
                (NIE), maka Peserta Jakpreneur harus mengikuti segala peraturan
                dan kesepakatan yang telah dibuat oleh Badan Pengawas Obat dan
                Makanan (BPOM) dan dan Dinas Perindustrian, Perdagangan,
                Koperasi, Usaha Kecial dan Menengah (DPPKUKM) Provinsi DKI
                Jakarta dan bersedia menerima konsekuensi dan resiko pidana jika
                terdapat pelanggaran pada produk yang dihasilkan suatu hari
                nanti..
              </p>
            </b-alert>
          </b-col>
          <form ref="pnpb" @submit.prevent="submitNie" :novalidate="true">
            <b-form-group label-cols="12" label="nomor_izin_edar">
              <template slot="label">
                Nomor Izin Edar
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                v-model="model.nie"
                cols="12"
                autocomplete="off"
                required
              ></b-form-input>
            </b-form-group>

            <b-button variant="success" type="submit" size="sm">
              Submit
            </b-button>
          </form>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>
<script>
export default {
  name: 'Nie',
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
      model: {
        nie: null,
        id_sertif: null
      }
    }
  },
  methods: {
    async submitNie() {
      this.loading = true
      this.model.id_sertif = this.idSertifikasi
      let action = this.$app.route('admin.facility.storeNie')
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
