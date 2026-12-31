<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >Permintaan Tampilkan Pengumuman Rekrutmen Pendamping</h3>
            <b-form-group label="Dari SKPD" horizontal :label-cols="3" class="font-weight-bold">
              <p
                class="border rounded p-2 font-weight-normal"
                v-if="model.skpd"
                v-text="model.skpd.nama"
              ></p>
            </b-form-group>
            <b-form-group
              label="Judul Rekrutmen"
              label-for="nama"
              :label-cols="3"
              class="font-weight-bold"
              :feedback="feedback('nama')"
            >
              <p class="border rounded p-2 font-weight-normal">{{ model.nama }}</p>
            </b-form-group>
            <b-form-group
              label="Tanggal Mulai Ditampilkan"
              label-for="mulai"
              :label-cols="3"
              class="font-weight-bold"
            >
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.mulai"></b-input>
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
              class="font-weight-bold"
            >
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.selesai"></b-input>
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
            <b-card bg-variant="light" title="Mohon agar ditampilkan ke Masyarakat">
              <hr>
              <div class="text-center">
                <b-form-group label>
                  <b-form-radio-group
                    id="optPublished"
                    required
                    v-model="model.published"
                    name="published"
                  >
                    <b-form-radio :value="true">Setuju, tampilkan!</b-form-radio>
                    <b-form-radio :value="false">Tolak, jangan tampilkan!</b-form-radio>
                  </b-form-radio-group>
                </b-form-group>
              </div>
              <b-form-group
                label="Catatan Persetujuan"
                label-for="catatan"
                horizontal
                :label-cols="3"
                :feedback="feedback('catatan')"
              >
                <!-- <b-form-textarea
                id="catatan"
                name="catatan"
                v-model="model.catatan"
                :state="state('catatan')"
                :rows="5"
                :max-rows="15"
                ></b-form-textarea>-->
                <p-richtexteditor name="catatan" v-model="model.catatan"></p-richtexteditor>
              </b-form-group>
            </b-card>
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
                >Simpan</b-button>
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
  name: 'SeleksiPublishingForm',
  mixins: [form],
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        // minDate: 'today',
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      },
      afterSubmit: 'selesai',
      loading: false,
      modelName: 'record',
      resourceRoute: 'rekrutmen-seleksi',
      model: {
        id: null,
        slug_path: null,
        skpd: null,
        nama: null,
        isi: null,
        keterangan: null,
        mulai: null,
        tgl_published: null,
        selesai: null,
        tgl_unpublished: null,
        published: null,
        file_upload: null,
        has_upload: false,
        file_name: null,
        file_size: null,
        file_url: null,
        tahapan: null,
        catatan: null
      }
    }
  },
  watch: {
    'model.selesai': function(n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'DD-MM-YYYY HH:mm')
      if (this.isEmptyObject(this.model.mulai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (tgl.isBefore(moment(this.model.mulai, 'DD-MM-YYYY HH:mm'))) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Tanggal Selesai Harus Lebih Akhir dari Tanggal Mulai!'
        )
      } else {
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
      } else {
        this.setMulai(n)
      }
    }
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

          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.pending = false
    },
    onModelChanged() {
      this.pending = true
      if (this.model.tgl_published !== null) {
        this.model.mulai = moment(
          this.model.tgl_published,
          'DD-MM-YYYY HH:mm'
        ).format('DD-MM-YYYY HH:mm')
      } else {
        //jika masih kosong maka ambil tgl_mulai dari tahapan pertama
        let urutan = this.model.tahapan.sort(this.asc)
        let tahapan = urutan.shift()
        this.model.mulai = moment(
          tahapan.tgl_mulai,
          'YYYY-MM-DD HH:mm:ss'
        ).format('DD-MM-YYYY HH:mm')
        this.model.tgl_published = tahapan.tgl_mulai
      }
      if (this.model.tgl_unpublished !== null) {
        this.model.selesai = moment(
          this.model.tgl_unpublished,
          'DD-MM-YYYY HH:mm'
        ).format('DD-MM-YYYY HH:mm')
      } else {
        // jika masih kosong maka ambil tgl_pengumuman dari tahapan pertama
        let urutan = this.model.tahapan.sort(this.asc)
        let tahapan = urutan.pop()
        this.model.selesai = moment(
          tahapan.tgl_pengumuman,
          'YYYY-MM-DD HH:mm:ss'
        ).format('DD-MM-YYYY HH:mm')
        this.model.tgl_unpublished = tahapan.tgl_pengumuman
      }
      this.pending = false
    },
    asc(a, b) {
      if (a.urutan < b.urutan) {
        return -1
      }
      if (a.urutan > b.urutan) {
        return 1
      }
      return 0
    },
    async onSubmit() {
      this.pending = true
      let router = this.$router
      let action = this.$app.route(
        `admin.${this.resourceRoute}.approve-publish`,
        {
          [this.modelName]: this.id
        }
      )

      let frm = new FormData()

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          router.go(-1)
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
      vm.model.tgl_unpublished = moment(tgl, 'DD-MM-YYYY HH:mm').format(
        'YYYY-MM-DD HH:mm:ss'
      )
      vm.model.selesai = tgl
    },
    setMulai(tgl) {
      let vm = this
      vm.model.tgl_published = moment(tgl, 'DD-MM-YYYY HH:mm').format(
        'YYYY-MM-DD HH:mm:ss'
      )
      vm.model.mulai = tgl
    },
    clearMulai() {
      let vm = this
      vm.model.mulai = null
    },
    clearSelesai() {
      let vm = this
      vm.model.selesai = null
    },
    deleteUpload() {
      this.model.has_upload = false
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
