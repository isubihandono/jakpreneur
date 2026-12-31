<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit" enctype="multipart/form-data">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Tambah Pengumuman Rekrutmen' : 'Edit Pengumuman Rekrutmen' }}</h3>
            <h5 class="mb-4">{{ $app.profil.skpd.nama }}</h5>
            <b-form-group
              label="Judul Rekrutmen"
              label-for="nama"
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-form-input
                id="nama"
                name="nama"
                ref="nama"
                required
                v-model="model.nama"
                :state="state('nama')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Isi Pengumuman"
              label-for="isi"
              :label-cols="3"
              :feedback="feedback('isi')"
            >
              <!-- <b-form-textarea
                id="isi"
                name="isi"
                required
                v-model="model.isi"
                :state="state('isi')"
                :rows="5"
                :max-rows="10"
              ></b-form-textarea> -->
              <p-richtexteditor
                name="isi"
                required
                v-model="model.isi"
              ></p-richtexteditor>
            </b-form-group>
            <b-form-group
              label="Upload File Pengumuman (PDF)"
              label-for="file"
              description="Seluruh gambar maksimum total size 10MB."
              :label-cols="3"
              :feedback="feedback('file')"
            >
              <b-row>
                <b-col md="12">
                  <b-card v-if="model.has_upload" border-variant="primary" bg-variant="light">
                    <b-button @click.stop="deleteUpload()" variant="danger" class="float-right">
                      <i class="fe fe-trash"></i>
                    </b-button>
                    <a :href="model.file_url">
                      <i class="fe fe-file"></i>
                      {{ model.file_name }}
                    </a>
                    <p class="card-text">({{ model.file_size | formatSize }})</p>
                  </b-card>
                </b-col>
                <b-col md="12">
                  <b-form-file
                    v-if="!model.has_upload"
                    id="file"
                    ref="file"
                    accept="application/pdf"
                    :capture="true"
                    :required="!model.has_upload"
                    v-model="model.file_upload"
                  ></b-form-file>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <!-- <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea> -->
              <p-richtexteditor
                name="keterangan"
                v-model="model.keterangan"
              ></p-richtexteditor>
            </b-form-group>
            <b-form-group
              label="Tanggal Mulai Ditampilkan"
              label-for="mulai"
              :label-cols="3"
            >
              <b-row>
                <b-col sm="6">
                  <b-input-group>
                    <p-datetimepicker
                      id="mulai"
                      name="mulai"
                      :config="configDate"
                      v-model="model.mulai"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearMulai">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Tanggal Selesai Ditampilkan"
              label-for="selesai"
              :label-cols="3"
            >
              <b-row>
                <b-col sm="6">
                  <b-input-group>
                    <p-datetimepicker
                      id="selesai"
                      name="selesai"
                      :config="configDate"
                      v-model="model.selesai"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearSelesai">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right mr-1"
                  :disabled="pending"
                  v-if="!isNew && this.$app.user.can('Manage Rekrutmen Pendamping SKPD')"
                >Simpan dan Selesai</b-button>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right mr-3"
                  :disabled="pending"
                  @click="afterSubmit='input_tahapan'"
                  v-if="this.$app.user.can('Manage Rekrutmen Pendamping SKPD') && isNew"
                >{{ 'Simpan lalu Set Tahapan Seleksi' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'
import _ from 'lodash'
import moment from 'moment'

export default {
  name: 'SeleksiForm',
  mixins: [form],
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        // minDate: 'today'
      },
      afterSubmit: 'selesai',
      loading: false,
      modelName: 'record',
      resourceRoute: 'rekrutmen-seleksi',
      model: {
        id: null,
        slug_path: null,
        nama: null,
        isi: null,
        keterangan: null,
        mulai: null,
        tgl_published: null,
        selesai: null,
        tgl_unpublished: null,
        file_upload: null,
        has_upload: false,
        file_name: null,
        file_size: null,
        file_url: null
      }
    }
  },
  watch: {
    'model.selesai': function(n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'DD-MM-YYYY HH:mm');
      if (this.isEmptyObject(this.model.mulai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (
        tgl.isBefore(
          moment(this.model.mulai, 'DD-MM-YYYY HH:mm')
        )
      ) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Tanggal Selesai Harus Lebih Akhir dari Tanggal Mulai!'
        )
      }else{
        this.setSelesai(n)
      }
    },
    'model.mulai': function(n, o) {
      if (this.pending || this.loading) return
      if (this.isEmptyObject(this.model.selesai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (
        moment(n, 'DD-MM-YYYY HH:mm').isAfter(
          moment(this.model.selesai, 'DD-MM-YYYY HH:mm')
        )
      ) {
        this.setMulai(o)
        this.$app.alert.warning(
          'Tanggal Mulai Harus Lebih Awal dari Tanggal Selesai!'
        )
      }else{
        this.setMulai(n)
      }
    },
    'model.file_upload': function(vNew, vOld) {
      if (vNew && vNew.size > 1024 * 1024 * 10) {
        this.$refs.file.reset()
        this.$app.alert.warning('File pengumuman ukuran maksimum 10MB!')
        return false
      }
    },
  },
  methods: {
    async fetchData() {
      this.pending = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.${this.resourceRoute}.show`, {
              [this.modelName]: this.id
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }
        this.onModelChanged()
      } catch (error) {
        this.$app.error(error)
      }

      this.pending = false
    },
    onModelChanged() {
      this.pending = true
      this.model.mulai = this.model.tgl_published
      this.model.selesai = this.model.tgl_unpublished
      // if (mulai !== null) {
      //   this.model.mulai = moment(mulai, 'YYYY-MM-DD HH:mm:ss').format('DD-MM-YYYY HH:mm')
      //   // this.model.mulai = moment(mulai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
      // }
      // if (selesai !== null) {
      //   this.model.selesai = moment(selesai, 'YYYY-MM-DD HH:mm:ss').format('DD-MM-YYYY HH:mm')
      //   // this.model.selesai = moment(selesai, 'DD MMM YYYY HH:mm').format('DD-MM-YYYY HH:mm')
      // }
      this.pending = false
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.id
          })

      let frm = new FormData()

      if (!this.isNew) {
        frm.append('_method', 'PATCH')  //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // sessionStorage.setItem(btoa(this.$app.user.username)+"_unfinishedSubmissionRekrutmen", JSON.stringify(data.data))
          if (this.afterSubmit == 'selesai'){
            router.go(-1)
          }else{
            router.push({name: 'seleksi_tahapan_create', params: {sid: data.data.slug_path}})
          }
        }
      } catch (e) {
        this.pending = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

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

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    },
    setSelesai(tgl) {
      let vm = this
      vm.model.tgl_unpublished = moment(tgl, 'DD-MM-YYYY HH:mm').format('YYYY-MM-DD HH:mm:ss')
      this.$nextTick(() => {
        //using nextTick is necessary because new data was set then we revert back to old one
        vm.model.selesai = tgl
      })
    },
    setMulai(tgl) {
      let vm = this
      vm.model.tgl_published = moment(tgl, 'DD-MM-YYYY HH:mm').format('YYYY-MM-DD HH:mm:ss')
      this.$nextTick(() => {
        vm.model.mulai = tgl
      })
    },
    // resetModel() {
    //   //reset semua kecuali pelatihan
    //   this.model.nama = null
    //   this.model.mulai = null
    //   this.model.selesai = null
    //   this.model.kuota = null
    //   this.model.keterangan = null
    //   this.$refs.nama.$el.focus()
    // },
    clearMulai() {
      let vm = this
      this.$nextTick(() => {
        vm.model.mulai = null
      })
    },
    clearSelesai() {
      let vm = this
      this.$nextTick(() => {
        vm.model.selesai = null
      })
    },
    deleteUpload() {
      this.model.has_upload = false
    },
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
