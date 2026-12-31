<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">Penerbitan Ketetapan Halal</h4>
          </template>
          <form ref="formSttd" @submit.prevent="submitPkh" :novalidate="true">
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
            <b-form-group
              label="Tanggal Ketetapan Halal"
              label-for="tgl_sidang"
              label-cols="6"
            >
              <template slot="label">
                Tanggal Ketetapan Halal
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-input-group>
                <template>
                  <p-datetimepicker
                    v-model="model.tgl_ketetapan_halal"
                    id="tgl_ketetapan_halal"
                    name="tgl_ketetapan_halal"
                    class="col-10"
                    v-validate="'required'"
                    data-vv-name="tgl_ketetapan_halal"
                    data-vv-as="Tanggal Ketetapan Halal"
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
            <!-- <b-form-group label-cols="6">
              <template slot="label">
                Nomor Ketetapan Halal
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                v-model="model.nomor_ketetapan_surat"
                cols="1"
                autocomplete="off"
                required
              ></b-form-input>
            </b-form-group> -->
            <b-form-group label-cols="6" label="Catatan" label-for="catatan">
              <template slot="label">
                Catatan
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-textarea
                v-model="model.catatan"
                required
                placeholder="Catatan"
                v-validate="'required'"
                data-vv-name="catatan"
                data-vv-as="Catatan"
              ></b-form-textarea>
            </b-form-group>
            <b-form-group label-cols="6" label-for="status">
              <template slot="label">
                Status
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-select
                v-model="model.status"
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
          </form>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>
<script>
export default {
  name: 'Pkh',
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
      model: []
    }
  },
  created() {
    this.getDataInformasi()
  },
  methods: {
    async getDataInformasi() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getDataPkh', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async submitPkh() {
      this.loading = true
      let action = this.$app.route('admin.facility.storePkh')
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
