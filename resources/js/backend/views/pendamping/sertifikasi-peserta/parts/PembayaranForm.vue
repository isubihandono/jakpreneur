<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">
              Pembayaran HAKI Merk
            </h4>
          </template>
          <b-form-group label-cols="6" label="Nama Fasilitasi">
            <strong>{{ model.nama_fasilitas }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nama Peserta">
            <strong>{{ model.nama_peserta }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="NIK KTP">
            <strong>{{ model.nik }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nomor Daftar">
            <strong>{{ model.no_daftar }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nomor Sertifikat Diklat">
            <strong>{{ model.nomor_sertifikat_diklat }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nomor Haki">
            <strong>{{ model.nomor_permohonan_haki }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tanggal Permohonan">
            <strong>{{ model.tanggal_permohonan }}</strong>
          </b-form-group>
        </b-card>
      </b-col>
      <b-col lg="12">
        <b-card class="p-4">
          <b-form
            ref="formSttd"
            @submit.prevent="submitPembayaran"
            :novalidate="true"
          >
            <b-form-group label-cols="6">
              <template slot="label">
                Nomor Bayar Resi
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                v-model="model.no_resi"
                cols="1"
                autocomplete="off"
                required
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Tanggal Pembayaran"
              label-for="tgl_pembayaran"
              label-cols="6"
            >
              <template slot="label">
                Tanggal Pembayaran
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-input-group>
                <template>
                  <p-datetimepicker
                    v-model="model.tgl_pembayaran"
                    id="tgl_pembayaran"
                    name="tgl_pembayaran"
                    class="col-10"
                    v-validate="'required'"
                    data-vv-name="tgl_pembayaran"
                    data-vv-as="Tanggal Pembayaran"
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
            <b-form-group label-cols="6" label="Catatan" label-for="catatan">
              <b-form-textarea
                v-model="model.catatan"
                required
                placeholder="Catatan"
                v-validate="'required'"
                data-vv-name="catatan"
                data-vv-as="Catatan"
              ></b-form-textarea>
            </b-form-group>
            <b-form-group label-cols="6" label="Status" label-for="status">
              <b-form-select
                v-model="selectedStatus"
                value-field="value"
                text-field="text"
                :options="OptStatus"
              >
              </b-form-select>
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
  name: 'PembayaranForm',
  components: {},
  props: {
    idSertifikasi: {
      type: String
    }
  },
  data() {
    return {
      model: {
        status: null
      },
      OptStatus: [
        { value: 1, text: 'Selesai' },
        { value: 0, text: 'Proses' }
      ],
      selectedStatus: null
    }
  },
  created() {
    this.getDataInformasi()
  },
  methods: {
    async getDataInformasi() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getPembayaranHaki', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async submitPembayaran() {
      this.loading = true
      this.model.status = this.selectedStatus
      let action = this.$app.route('admin.facility.storePembayaranHaki')
      let formData = this.$app.objectToFormData(this.model)

      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.$router.push('/perizinan-sertifikasi-peserta/')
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
