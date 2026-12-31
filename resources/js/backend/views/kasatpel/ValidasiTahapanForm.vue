<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="12">
          <b-card v-if="typeof model.peserta !== 'undefined'">
            <h3 class="card-title" slot="header">Validasi Tahapan</h3>
            <b-form-group label="Nama Peserta" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.peserta.nama }}</p>
            </b-form-group>
            <b-form-group label="NIK" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.peserta.nik }}</p>
            </b-form-group>
            <b-form-group label="Email" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.peserta.email }}</p>
            </b-form-group>
            <b-form-group label="Ponsel" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.peserta.ponsel }}</p>
            </b-form-group>
            <b-form-group label="Kelompok Sasaran" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.kelompok_sasaran.nama }}</p>
            </b-form-group>
            <b-form-group label="Tahapan" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.tahapan.nama }}</p>
            </b-form-group>

            <b-row class="my-3">
              <b-col>
                <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <b-table
                  ref="datatable"
                  striped
                  bordered
                  show-empty
                  responsive
                  no-local-sorting
                  :empty-text="$t('labels.datatables.no_results')"
                  :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                  :fields="fields"
                  :items="loadDataAktifitas"
                  :filter="model.slug_path"
                >
                  <template slot="nomor" slot-scope="row">
                    <span>{{ row.index + 1 }}.</span>
                  </template>
                  <template slot="nama" slot-scope="row">
                    <span v-text="row.value"></span>
                  </template>
                  <template slot="selesai" slot-scope="row">
                    <b-button v-if="row.value" variant="success" class="btn-pill">
                      <i class="fe fe-check"></i>
                    </b-button>
                    <b-button v-else variant="warning" class="btn-pill">
                      <i class="fe fe-x"></i>
                    </b-button>
                  </template>
                </b-table>
              </b-col>
            </b-row>
            <b-form-group label="Tanggal Verifikasi" horizontal :label-cols="3">
              <p class="border rounded p-3">{{ model.tgl_verifikasi }}</p>
            </b-form-group>

            <b-form-group label="Pendamping yang melakukan Verifikasi" horizontal :label-cols="3">
              <p
                class="border rounded p-3"
              >{{ model.verifikator.nama }} ({{ model.verifikator.idphl }})</p>
            </b-form-group>

            <b-form-group label="Catatan Verifikasi" horizontal :label-cols="3">
              <p class="border rounded p-3">{{ model.catatan_verifikasi }}</p>
            </b-form-group>

            <hr>

            <b-form-group label="Status Validasi" horizontal :label-cols="3">
              <b-form-radio-group
                id="status"
                required
                v-model="model.status_validasi"
                :disabled="statusValidasi"
                name="status_validasi"
              >
                <b-form-radio value="validasi_diterima">Setuju Naik Tahapan</b-form-radio>
                <b-form-radio value="validasi_ditolak">Tolak Naik Tahapan</b-form-radio>
              </b-form-radio-group>
            </b-form-group>

            <b-form-group
              label="Catatan Validator (Kasatpel)"
              label-for="catatan_validasi"
              horizontal
              :label-cols="3"
              :feedback="feedback('catatan_validasi')"
            >
              <b-form-textarea
                id="catatan_validasi"
                name="catatan_validasi"
                required
                v-model="model.catatan_validasi"
                :state="state('catatan_validasi')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                >{{ isNew ? 'Save' : 'Update' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ValidasiTahapanForm',
  props: ['id'],
  data() {
    return {
      validation: {},
      statusValidasi: false,
      pending: false,
      model: {},
      fields: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama_aktifitas',
          label: 'Nama Aktifitas',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'penjelasan',
          label: 'Penjelasan',
          sortable: true
        },
        {
          key: 'selesai',
          label: 'Sudah Dikerjakan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'keterangan',
          label: 'Catatan Pendamping',
          class: 'text-left',
          sortable: false
        }
      ]
    }
  },
  computed: {
    isNew() {
      return this.id === undefined || this.id === null
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.pending = true

      if (!this.isNew) {
        try {
          let { data } = await this.$http.get(
            this.$app.route('admin.validasi-tahapan.show', {
              peserta_tahapan: this.id
            })
          )

          Object.keys(data).forEach(key => {
            this.$set(this.model, key, data[key])
            // if (key in this.model) {
            //   this.model[key] = data[key]
            // }
          })

          this.statusValidasi = this.model.status_validasi == 'belum' ? false : true
        } catch (error) {
          this.pending = false
          this.$app.error(error)
        }
      }
      this.pending = false
    },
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
      this.pending = true
      let router = this.$router
      let action = this.$app.route('admin.validasi-tahapan.update', {
        validasi_tahapan: this.id
      })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
        }
      } catch (e) {
        this.pending = false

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
    loadDataAktifitas(tahapan) {
      let vm = this
      this.pending = true
      let routing = this.$app.route('admin.realisasi-card.aktifitas', {
        peserta_tahapan: tahapan.filter
      })
      let promise = this.$http.get(routing)

      return promise
        .then(data => {
          vm.pending = false
          return data.data
        })
        .catch(error => {
          vm.pending = false
          vm.$app.error(error)
          return []
        })
    }
  }
}
</script>
