<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">Sidang Fatwa Komisi</h4>
          </template>
          <form ref="formSfk" @submit.prevent="submitSfk" :novalidate="true">
            <b-form-group label-cols="4" label="Nama Fasilitasi">
              <strong>{{ model.nama_fasilitas }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Nomor Daftar">
              <strong>{{ model.no_daftar }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Nama Peserta">
              <strong>{{ model.nama_peserta }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="NIK Peserta">
              <strong>{{ model.nik }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Nomor STTD">
              <strong>{{ model.nomor_sttd }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Tanggal Permohonan">
              <strong>{{ model.tanggal_permohonan | formatDateNoTime }}</strong>
            </b-form-group>
            <b-form-group label-cols="4" label="Tanggal Audit">
              <strong>{{ model.tanggal_audit | formatDateNoTime }}</strong>
            </b-form-group>
            <!-- <b-form-group label-cols="4" label="Nama Auditor">
              <strong>{{ model.auditor }}</strong>
            </b-form-group> -->
            <b-form-group label-cols="4" label="Status" label-for="status">
              <b-form-select
                v-model="selectedStatus"
                value-field="value"
                text-field="text"
                :options="OptStatus"
              >
              </b-form-select>
            </b-form-group>
            <template v-if="selectedStatus">
              <b-form-group
                label="Tanggal Sidang Fatwa Komisi"
                label-for="tgl_sidang"
                label-cols="4"
              >
                <template slot="label">
                  Tanggal Sidang Fatwa Komisi
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-input-group>
                  <template>
                    <p-datetimepicker
                      v-model="model.tgl_sidang"
                      id="tgl_sidang"
                      name="tgl_sidang"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="tgl_sidang"
                      data-vv-as="Tanggal Sidang Fatwa Komisi"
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
            </template>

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
  name: 'SfkForm',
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
      model: [],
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
          vm.$app.route('admin.facility.getDataSfk', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async submitSfk() {
      this.loading = true
      let action = this.$app.route('admin.facility.storeSfk')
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
