<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Verifikasi Aktifitas Peserta</h3>
            <b-form-group label="Nama Aktifitas" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ aktifitas.nama_aktifitas }}</p>
            </b-form-group>
            <b-form-group label label-for="selesai" horizontal :label-cols="3">
              <b-form-checkbox
                id="selesai"
                name="selesai"
                value="1"
                unchecked-value="0"
                v-model="model.selesai"
                :state="state('selesai')"
              >Sudah Dikerjakan</b-form-checkbox>
            </b-form-group>
            <b-form-group
              label="Catatan"
              label-for="keterangan"
              horizontal
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                required
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button @click.stop="$emit('on-cancel')" exact variant="danger" size="sm">Batal</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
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
  name: 'VerifikasiAktifitasForm',
  props: {
    id: {
      //slug_path peserta_realisasi_tahapan
      type: String,
      default: null,
      required: false
    },
    aktifitas: {
      //aktifitas tahapan
      type: Object,
      default: () => {},
      required: true
    }
  },
  data() {
    return {
      validation: {},
      pending: false,
      realisasiAktifitas: {},
      model: {
        id: null,
        peserta_tahapan_id: null,
        aktifitas_tahapan_id: null,
        selesai: 0,
        keterangan: null
      }
    }
  },
  computed: {
    isNew() {
      return this.id === undefined || this.id === null
    }
  },
  created() {
    this.fetchData()
    if (this.isNew) {
      this.model.peserta_tahapan_id = this.aktifitas.peserta_tahapan_id
      this.model.aktifitas_tahapan_id = this.aktifitas.aktifitas_tahapan_id
    }
  },
  methods: {
    async fetchData() {
      this.pending = true

      if (!this.isNew) {
        try {
          let { data } = await this.$http.get(
            this.$app.route('admin.peserta-realisasi.show', {
              peserta_realisasi: this.id
            })
          )

          Object.keys(data).forEach(key => {
            // this.$set(this.model, key, data[key])
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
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
      let action = this.isNew
        ? this.$app.route('admin.peserta-realisasi.store')
        : this.$app.route('admin.peserta-realisasi.update', {
            peserta_realisasi: this.id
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
        }
        this.$emit('on-success', true)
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
    }
  }
}
</script>

<style>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
