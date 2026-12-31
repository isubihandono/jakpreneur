<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">Pembayaran PNPB</h4>
          </template>
          <form ref="pnpb" @submit.prevent="submitPNPB" :novalidate="true">
            <b-form-group label-cols="6" label="Nomor CPPOB">
              <strong>{{ model.nomor_cppob }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Tanggal Terbit">
              <strong>{{ model.tgl_terbit | formatDateNoTime }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Tanggal Uji Laboratorium">
              <strong>{{ model.tgl_uji_lab | formatDateNoTime }}</strong>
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
            <b-form-group label-cols="10" label="omset">
              <template slot="label">
                <h5 class="text-left">
                  Jadwal Pemberkasan
                </h5>
              </template>
            </b-form-group>
            <b-form-group label-cols="6" label="Mulai">
              <strong>{{
                model.tanggal_mulai_pemberkasan | formatDateNoTime
              }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Selesai">
              <strong>{{
                model.tanggal_selesai_pemberkasan | formatDateNoTime
              }}</strong>
            </b-form-group>
            <b-form-group label-cols="10" label="omset">
              <template slot="label">
                <h5 class="text-left">
                  Jadwal Bimbingan Teknis
                </h5>
              </template>
            </b-form-group>
            <b-form-group label-cols="6" label="Mulai">
              <strong>{{
                model.tanggal_bimbingan_mulai | formatDateNoTime
              }}</strong>
            </b-form-group>
            <b-form-group label-cols="6" label="Selesai">
              <strong>{{
                model.tanggal_bimbingan_selesai | formatDateNoTime
              }}</strong>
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
                    id="tgl_pembayaran"
                    name="tgl_pembayaran"
                    v-model="model.tgl_pembayaran"
                    class="col-10"
                    v-validate="'required'"
                    data-vv-name="tgl_pembayaran"
                    data-vv-as="Tanggal Pembayaran PNPB"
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
            <b-form-group label-cols="6" label="no_bukti_pembayaran">
              <template slot="label">
                Nomor Bukti Pembayaran
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                v-model="model.no_bukti"
                cols="1"
                autocomplete="off"
                required
              ></b-form-input>
            </b-form-group>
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
            <b-form-group label-cols="6" label="Status" label-for="status">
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
        { value: 1, text: 'Selesai' },
        { value: 0, text: 'Proses' }
      ],
      model: {
        tgl_pembayaran: null,
        no_bukti: null,
        catatan: null,
        status: null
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
          vm.$app.route('admin.facility.getDataPNPB', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async submitPNPB() {
      this.loading = true
      let action = this.$app.route('admin.facility.storePNPB')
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
