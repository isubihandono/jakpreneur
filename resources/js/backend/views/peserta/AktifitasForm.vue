<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Input Aktifitas</h3>
            <b-form-group label="Nama Aktifitas" label-for="nama" horizontal :label-cols="3">
              <b-form-input id="nama" name="nama" readonly v-model="model.nama_aktifitas"></b-form-input>
            </b-form-group>
            <b-form-group label="Penjelasan" label-for="keterangan" horizontal :label-cols="3">
              <b-form-textarea
                id="description"
                name="description"
                :rows="5"
                readonly
                v-model="model.penjelasan"
              ></b-form-textarea>
            </b-form-group>
            <b-form-group label="Rencana" label-for="rencana" horizontal :label-cols="3">
              <b-input-group>
                <p-datetimepicker
                  id="rencana"
                  name="rencana"
                  :required="true"
                  :config="configDate"
                  v-model="model.rencana"
                ></p-datetimepicker>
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
            <b-form-group label="Realisasi" label-for="rencana" horizontal :label-cols="3">
              <b-input-group>
                <p-datetimepicker
                  id="realisasi"
                  name="realisasi"
                  :config="configDate"
                  v-model="model.realisasi"
                ></p-datetimepicker>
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
              label="Upload Bukti"
              label-for="upload"
              horizontal
              :label-cols="3"
              :feedback="feedback('upload')"
            >
              <div class="media">
                <img
                  class="mr-2"
                  v-if="model.has_image"
                  :src="model.image_url"
                  alt
                >
                <b-link v-if="model.has_file" :href="model.file_url">{{ model.file_name }} ({{ model.file_size }})</b-link>
                <div class="media-body">
                  <h6>File yang dibolehkan hanya PDF dan gambar dengan ukuran maksimum 10MB.</h6>
                  <b-form-file
                    id="upload"
                    name="upload"
                    ref="upload"
                    v-model="model.upload"
                    :state="state('upload')"
                  ></b-form-file>
                  <a
                    class="btn btn-warning mt-1"
                    v-if="model.has_upload || model.upload"
                    @click.prevent="deleteFileUpload"
                  >Hapus File</a>
                </div>
              </div>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              horizontal
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-form-group label="Status Aktifitas" horizontal :label-cols="3">
              <b-form-radio-group id="status" required v-model="model.status" name="status">
                <b-form-radio value="belum mulai">Belum Mulai</b-form-radio>
                <b-form-radio value="berproses">Sedang Dikerjakan</b-form-radio>
                <b-form-radio value="selesai">Selesai</b-form-radio>
              </b-form-radio-group>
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
  name: 'AktifitasForm',
  props: {
    id: {
      type: String,
      default: null,
      required: false
    },
    tahapan: {
      type: String,
      default: null,
      required: false
    }
  },
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true
      },
      validation: {},
      pending: false,
      model: {
        aktifitas_tahapan_id: null,
        peserta_tahapan_id: null,
        nama_aktifitas: null,
        penjelasan: null,
        rencana: null,
        realisasi: null,
        keterangan: null,
        status: 'belum mulai',
        has_upload: false,
        has_image: false,
        has_file: false,
        image_url: null,
        file_url: null,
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
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        } catch (error) {
          this.pending = false
          this.$app.error(error)
        }
      } else {
        // let { data } = await this.$http.get(
        //   this.$app.route('admin.aktifitas-tahapan.show', {
        //     aktifitas_tahapan: this.tahapan
        //   })
        // )
        // this.model.aktifitas_tahapan_id = data.id
        // this.model.nama_aktifitas = data.nama
        // this.model.penjelasan = data.keterangan

        this.model.nama_aktifitas = this.$route.params.nama_aktifitas
        this.model.penjelasan = this.$route.params.penjelasan
        this.model.aktifitas_tahapan_id = this.$route.params.aktifitas_tahapan_id
        this.model.peserta_tahapan_id = this.$route.params.peserta_tahapan_id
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
    deleteFileUpload() {
      this.$refs.upload.reset()
      this.model.file_url = null
      this.model.image_url = null
      this.model.has_upload = false
    }
  }
}
</script>
