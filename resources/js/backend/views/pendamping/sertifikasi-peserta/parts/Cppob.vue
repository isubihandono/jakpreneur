<template>
  <div>
    <b-row>
      <b-col lg="12">
        <b-card class="p-4">
          <template slot="header">
            <h4 class="card-title">
              Cara Produksi Pangan Olahan yang Baik (CPPOB)
            </h4>
          </template>

          <b-form-group label-cols="6" label="Nama Fasilitasi">
            <strong>{{ model.nama_fasilitas }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Tahun">
            <strong>{{ model.tahun }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Penyelenggara">
            <strong>{{ model.penyelenggara }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Lokasi Pelatihan">
            <strong>{{ model.lokasi_pelatihan }}</strong>
          </b-form-group>

          <b-form-group label-cols="6" label="Nama Peserta">
            <strong>{{ model.nama_peserta }}</strong>
          </b-form-group>

          <b-form-group label-cols="6" label="NIK KTP">
            <strong>{{ model.nik }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="No HP">
            <strong>{{ model.ponsel }}</strong>
          </b-form-group>
          <b-form-group label-cols="6" label="Nomor Daftar">
            <strong>{{ model.no_daftar }}</strong>
          </b-form-group>
        </b-card>
      </b-col>
      <b-col lg="12">
        <b-card class="p-4">
          <form ref="formSttd" @submit.prevent="submitCppob" :novalidate="true">
            <b-form-group label-cols="10" label="omset">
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
            <b-form-group label-cols="6" label="no_cppob">
              <template slot="label">
                Nomor CPPOB
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                id="cppob"
                nama="cppob"
                v-model="model.noCppob"
                v-validate="'required'"
                cols="1"
                autocomplete="off"
                required
                :class="{ 'is-invalid': errors.has('cppob') }"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('cppob')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Tanggal Terbit"
              label-for="tgl_terbit"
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
                    v-model="model.tgl_terbit"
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
  name: 'CppobForm',
  components: {},
  props: {
    idSertifikasi: {
      type: String
    }
  },
  data() {
    return {
      model: {
        noCppob: null,
        tgl_terbit: null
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
          vm.$app.route('admin.facility.getDataCppob', {
            id: this.idSertifikasi
          })
        )
        .then(res => {
          this.model = res.data
        })
    },
    async submitCppob() {
      this.loading = true
      let action = this.$app.route('admin.facility.storeCppob')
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
