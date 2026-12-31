<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">Audit Lembaga Pemeriksa Halal (LPH)</h4>
          </template>
          <form ref="formLph" @submit.prevent="submitLph" :novalidate="true">
            <b-form-group label-cols="6" label="Nama Fasilitasi">
              <strong>{{ model.nama_fasilitas }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nomor Daftar">
              <strong>{{ model.no_daftar }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nama Peserta">
              <strong>{{ model.nama_peserta }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="NIK Peserta">
              <strong>{{ model.nik }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Nomor STTD">
              <strong>{{ model.nomor_sttd }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Tanggal Permohonan">
              <strong>{{ model.tanggal_permohonan | formatDateNoTime }}</strong>
            </b-form-group>

            <b-form-group label-cols="10">
              <template slot="label">
                <h5 class="text-left">
                  Jadwal Pendaftaran
                </h5>
              </template>
            </b-form-group>
            <b-form-group label-cols="6" label="Mulai">
              <strong>{{
                model.jadwal_pendaftaran_mulai | formatDateNoTime
              }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Selesai">
              <strong>{{
                model.jadwal_pendaftaran_selesai | formatDateNoTime
              }}</strong>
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
            <template v-if="selectedStatus">
              <!-- <b-form-group label-cols="6" label="Auditor">
                <template slot="label">
                  Auditor
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  v-model="model.auditor"
                  cols="1"
                  autocomplete="off"
                  required
                ></b-form-input>
              </b-form-group> -->
              <b-form-group
                label="Tanggal Audit"
                label-for="tanggal_audit"
                label-cols="6"
              >
                <template slot="label">
                  Tanggal Audit
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-input-group>
                  <template>
                    <p-datetimepicker
                      v-model="model.tgl_audit"
                      id="tgl_audit"
                      name="tgl_audit"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="tgl_audit"
                      data-vv-as="Tanggal Audit"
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

            <b-form-group label-cols="6" label="Catatan" label-for="catatan">
              <b-form-textarea
                v-model="model.catatan"
                required
                placeholder="Catatan Isi Disini"
                v-validate="'required'"
                data-vv-name="catatan"
                data-vv-as="Catatan"
              ></b-form-textarea>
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
  name: 'Lph',
  comments: {},
  props: {
    idSertifikasi: {
      type: String
    }
  },
  data() {
    return {
      OptStatus: [
        { value: true, text: 'Lanjut' },
        { value: false, text: 'Mundur' }
      ],
      model: {
        status: null
      },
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
          vm.$app.route('admin.facility.getDataLPH', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async submitLph() {
      this.loading = true
      let action = this.$app.route('admin.facility.storeLph')
      this.model.status = this.selectedStatus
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
