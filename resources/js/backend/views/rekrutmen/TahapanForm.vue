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
            >{{ isNew ? 'Tambah Tahapan Seleksi' : 'Edit Tahapan Seleksi' }} {{ seleksi.nama }}</h3>
            <b-form-group
              label="Nama Tahapan"
              label-for="tahapan"
              horizontal
              :label-cols="3"
              :feedback="feedback('tahapan')"
            >
              <!-- <b-form-select
                :key="selectorTahapanKey"
                v-if="isNew"
                v-model="model.tahapan_seleksi_id"
                :options="tahapans"
                value-field="id"
                text-field="nama"
                class="mb-3"
                required
              >
                <template slot="first">
                  <option :value="null" disabled>-- Pilih Tahapan Seleksi --</option>
                </template>
              </b-form-select>-->
              <div v-if="isNew">
                <b-input class="hide-me" :required="!model.tahapan"></b-input>
                <v-select2
                  :key="selectorTahapanKey"
                  id="tahapan"
                  label="nama"
                  v-model="model.tahapan"
                  :options="tahapans"
                  :searchable="false"
                >
                  <template slot="no-option">Pilih Tahapan Seleksi</template>
                  <template slot="option" slot-scope="option">
                    <div
                      v-if="! isEmptyObject(option)"
                      class="d-flex w-100 justify-content-between"
                    >
                      <h5 class="mb-1">{{ option.nama }}</h5>
                    </div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div
                      v-if="! isEmptyObject(option)"
                      class="d-flex justify-content-between text-dark"
                    >
                      <h5 class="mb-1">{{ option.nama }}</h5>
                    </div>
                  </template>
                </v-select2>
              </div>
              <p class="border rounded p-3 text-uppercase" v-else>
                <span v-if="model.tahapan" v-text="model.tahapan.nama"></span>
              </p>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              horizontal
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
              ></b-form-textarea>-->
              <p-richtexteditor name="keterangan" v-model="model.keterangan"></p-richtexteditor>
            </b-form-group>
            <b-form-group label="Tanggal Mulai" label-for="mulai" horizontal :label-cols="3">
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
            <b-form-group label="Tanggal Selesai" label-for="selesai" horizontal :label-cols="3">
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
            <b-form-group
              label="Tanggal Pengumuman Kelulusan Tahapan"
              label-for="pengumuman"
              horizontal
              :label-cols="3"
            >
              <b-row>
                <b-col sm="6">
                  <b-input class="hide-me" :required="!model.pengumuman"></b-input>
                  <b-input-group>
                    <p-datetimepicker
                      id="pengumuman"
                      name="pengumuman"
                      :config="configDate"
                      v-model="model.pengumuman"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear @click.stop="clearPengumuman">
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              v-if="!isNew"
              label="Upload File Kelulusan (PDF)"
              label-for="file"
              horizontal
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
                    v-validate="'size:10000'"
                    v-model="model.file_upload"
                  ></b-form-file>
                </b-col>
              </b-row>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="goBack()"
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
                  @click="afterSubmit='selesai'"
                  v-if="$app.user.can('Manage Rekrutmen Pendamping SKPD') && !bisaLanjut"
                >Simpan dan Selesai</b-button>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right mr-3"
                  :disabled="pending"
                  @click="afterSubmit='input_tahapan'"
                  v-if="bisaLanjut"
                >{{ 'Simpan dan Lanjut Isi Tahapan Lainnya' }}</b-button>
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
// import _ from 'lodash'
import moment from 'moment'

export default {
  name: 'TahapanForm',
  mixins: [form],
  props: ['sid', 'id'],
  data() {
    return {
      selectorTahapanKey: 0,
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
      resourceRoute: 'rekrutmen-tahapan',
      tahapans: [],
      prevTahapan: null,
      nextTahapan: null,
      model: {
        id: null,
        slug_path: null,
        seleksi_id: null,
        tahapan_seleksi_id: null,
        tahapan: null,
        urutan: null,
        keterangan: null,
        mulai: null,
        tgl_mulai: null,
        selesai: null,
        tgl_selesai: null,
        pengumuman: null,
        tgl_pengumuman: null,
        file_upload: null,
        has_upload: false,
        file_name: null,
        file_size: null,
        file_url: null
      },
      seleksi: {
        id: null,
        slug_path: null,
        nama: null,
        tgl_published: null,
        tgl_unpublished: null,
        published: false
      }
    }
  },
  computed: {
    bisaLanjut() {
      if (this.tahapans.length <= 1) return false
      return (
        this.isNew && this.$app.user.can('Manage Rekrutmen Pendamping SKPD')
      )
    }
  },
  watch: {
    'model.tahapan': async function(n, o) {
      //abaikan jika mode edit
      if (!this.isNew) return
      if (n == null) return
      // this.$nextTick(function() {
      this.model.tahapan_seleksi_id = n.id
      this.model.keterangan = n.keterangan !== null ? n.keterangan : ''
      if (n.tgl_mulai !== null)
        this.model.mulai = moment(n.tgl_mulai, 'YYYY-MM-DD HH:mm:ss').format(
          'DD-MM-YYYY HH:mm'
        )
      if (n.tgl_selesai !== null)
        this.model.selesai = moment(
          n.tgl_selesai,
          'YYYY-MM-DD HH:mm:ss'
        ).format('DD-MM-YYYY HH:mm')
      if (n.tgl_pengumuman !== null)
        this.model.pengumuman = moment(
          n.tgl_pengumuman,
          'YYYY-MM-DD HH:mm:ss'
        ).format('DD-MM-YYYY HH:mm')
      this.model.tgl_mulai = n.tgl_mulai
      this.model.tgl_selesai = n.tgl_selesai
      this.model.tgl_pengumuman = n.tgl_pengumuman
      // })

      //ambil seleksi tahapan sebelum dan sesudahnya jika ada
      this.loadPrevNextTahapan(n.urutan)
    },
    'model.mulai': function(n, o) {
      if (this.pending || this.loading) return
      if (!this.isEmptyObject(this.prevTahapan)) {
        //tgl mulai tidak boleh sebelum tanggal pengumuman di tahapan sebelumnya
        if (
          moment(n, 'DD-MM-YYYY HH:mm').isBefore(
            moment(this.prevTahapan.tgl_pengumuman, 'YYYY-MM-DD HH:mm:ss')
          )
        ) {
          let tglPrev = moment(
            this.prevTahapan.tgl_pengumuman,
            'YYYY-MM-DD HH:mm:ss'
          ).format('DD-MM-YYYY HH:mm')
          this.setMulai(o)
          this.$app.alert.warning(
            'Tanggal Mulai harus sesudah tanggal pengumuman di tahap sebelumnya (' +
              this.prevTahapan.nama +
              ', Tgl Pengumuman: ' +
              tglPrev +
              ').'
          )
          return
        }
      } else {
        //tgl mulai tidak boleh sebelum tanggal mulai tayang seleksi
        if (this.seleksi.tgl_published != null) {
          let tglTayang = moment(
            this.seleksi.tgl_published,
            'DD-MM-YYYY HH:mm'
          )
          if (moment(n, 'DD-MM-YYYY HH:mm').isBefore(tglTayang)) {
            this.setMulai(o)
            this.$app.alert.warning(
              'Tanggal Mulai harus didalam tanggal tayang pengumuman seleksi (' +
                tglTayang.format('DD MMM YYYY HH:mm') +
                ').'
            )
            return
          }
        }

        //tanggal pengumuman tidak boleh melebihi tanggal selesai tayang seleksi
        if (this.seleksi.tgl_unpublished != null) {
          let tglNext = moment(
            this.seleksi.tgl_unpublished,
            'DD-MM-YYYY HH:mm'
          )
          if (moment(n, 'DD-MM-YYYY HH:mm').isAfter(tglNext)) {
            this.setMulai(o)
            this.$app.alert.warning(
              'Tanggal Mulai harus sebelum tanggal selesai tayang seleksi (' +
                tglNext.format('DD MMM YYYY HH:mm') +
                ').'
            )
            return
          }
        }
      }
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
        this.$app.alert.warning('Tanggal Mulai harus sebelum Tanggal Selesai!')
        return
      }
      this.setMulai(n)
    },
    'model.selesai': function(n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'DD-MM-YYYY HH:mm')
      if (this.seleksi.tgl_unpublished != null) {
        //tanggal pengumuman tidak boleh melebihi tanggal selesai tayang seleksi
        let tglNext = moment(
          this.seleksi.tgl_unpublished,
          'DD-MM-YYYY HH:mm'
        )
        if (moment(n, 'DD-MM-YYYY HH:mm').isAfter(tglNext)) {
          this.setSelesai(o)
          this.$app.alert.warning(
            'Tanggal Selesai harus sebelum tanggal selesai tayang seleksi (' +
              tglNext.format('DD MMM YYYY HH:mm') +
              ').'
          )
          return
        }
      }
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
        return
      }
      // if (this.isEmptyObject(this.model.pengumuman)) {
      //   this.setPengumuman(n)
      //   this.setSelesai(n)
      //   return
      // }
      if (tgl.isAfter(moment(this.model.pengumuman, 'DD-MM-YYYY HH:mm'))) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Tanggal Selesai harus sebelum Tanggal Pengumuman!'
        )
        return
      }
      this.setSelesai(n)
    },
    'model.pengumuman': function(n, o) {
      if (this.pending || this.loading || n == null) return
      if (!this.isEmptyObject(this.nextTahapan)) {
        //tgl mulai di tahapan sebelumnya tidak boleh sebelum tanggal pengumuman
        if (
          moment(n, 'DD-MM-YYYY HH:mm').isAfter(
            moment(this.nextTahapan.tgl_mulai, 'YYYY-MM-DD HH:mm:ss')
          )
        ) {
          let tglNext = moment(
            this.nextTahapan.tgl_mulai,
            'YYYY-MM-DD HH:mm:ss'
          ).format('DD-MM-YYYY HH:mm')
          this.setPengumuman(o)
          this.$app.alert.warning(
            'Tanggal Pengumuman harus sebelum tanggal mulai di tahap berikutnya (' +
              this.nextTahapan.nama +
              ', Tgl Mulai: ' +
              tglNext +
              ').'
          )
          return
        }
      } else {
        if (this.seleksi.tgl_unpublished != null) {
          //tanggal pengumuman tidak boleh melebihi tanggal selesai tayang seleksi
          let tglNext = moment(
            this.seleksi.tgl_unpublished,
            'DD-MM-YYYY HH:mm'
          )
          if (moment(n, 'DD-MM-YYYY HH:mm').isAfter(tglNext)) {
            this.setPengumuman(o)
            this.$app.alert.warning(
              'Tanggal Pengumuman harus sebelum tanggal selesai tayang seleksi (' +
                tglNext.format('DD MMM YYYY HH:mm') +
                ').'
            )
            return
          }
        }
      }
      if (this.isEmptyObject(this.model.selesai)) {
        this.setSelesai(n)
        this.setPengumuman(n)
        return
      }
      if (
        moment(n, 'DD-MM-YYYY HH:mm').isBefore(
          moment(this.model.selesai, 'DD-MM-YYYY HH:mm')
        )
      ) {
        this.setPengumuman(o)
        this.$app.alert.warning(
          'Tanggal Pengumuman harus sesudah Tanggal Selesai!'
        )
        return
      }

      this.setPengumuman(n)
    }
  },
  methods: {
    goBack() {
      this.$router.go(-1)
    },
    async fetchData() {
      this.loading = true
      try {
        //jika edit maka load existing data
        if (!this.isNew) {
          //jika mode edit maka minDate tidak diset agar tanggal lewat hari ini tetap nampil
          this.configDate.minDate = null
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
          Object.keys(data.seleksi).forEach(key => {
            if (key in this.seleksi) {
              this.seleksi[key] = data.seleksi[key]
            }
          })
          this.onModelChanged()

          this.loadPrevNextTahapan(this.model.urutan)
        } else {
          if (this.isEmptyObject(this.sid)) {
            await this.$app.alert.warning(
              'Parameter Seleksi yang anda maksud kosong.'
            )
            this.$router.go(-1)
            return
          }
          let { data } = await this.$http.get(
            this.$app.route(`admin.rekrutmen-seleksi.show`, {
              [this.modelName]: this.sid
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.seleksi) {
              this.seleksi[key] = data[key]
            }
          })
          this.model.seleksi_id = this.seleksi.id

          //ambil daftar tahapan seleksi aktif
          let tahapanSeleksi = await this.$http.get(
            this.$app.route(`admin.tahapan-seleksi.all`)
          )
          //ambil daftar tahapan yang sudah diinput
          let seleksiTahapan = await this.$http.get(
            this.$app.route(`admin.rekrutmen-tahapan.list`, {
              record: this.seleksi.slug_path
            })
          )
          //filter tahapan yang sudah diinput agar tidak diinput ulang
          let tahapan = tahapanSeleksi.data.filter(item => {
            let ada = seleksiTahapan.data.find(t => {
              return t['urutan'] == item['urutan']
            })

            return this.isEmptyObject(ada)
          })

          this.tahapans = tahapan
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    async loadPrevNextTahapan(urutan) {
      if (urutan > 1) {
        let prev = await this.$http.get(
          this.$app.route(`admin.${this.resourceRoute}.prev`, {
            record: this.seleksi.slug_path,
            urutan: urutan
          })
        )
        this.prevTahapan = prev.data
      }

      let next = await this.$http.get(
        this.$app.route(`admin.${this.resourceRoute}.next`, {
          record: this.seleksi.slug_path,
          urutan: urutan
        })
      )
      this.nextTahapan = next.data
    },
    onModelChanged() {
      this.pending = true
      let mulai = this.model.tgl_mulai
      let selesai = this.model.tgl_selesai
      let pengumuman = this.model.tgl_pengumuman
      if (mulai !== null) {
        this.model.mulai = moment(mulai, 'YYYY-MM-DD HH:mm:ss').format(
          'DD-MM-YYYY HH:mm'
        )
      }
      if (selesai !== null) {
        this.model.selesai = moment(selesai, 'YYYY-MM-DD HH:mm:ss').format(
          'DD-MM-YYYY HH:mm'
        )
      }
      if (pengumuman !== null) {
        this.model.pengumuman = moment(
          pengumuman,
          'YYYY-MM-DD HH:mm:ss'
        ).format('DD-MM-YYYY HH:mm')
      }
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
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          if (this.afterSubmit == 'selesai') {
            router.push({
              name: 'seleksi_tahapan_list',
              params: { sid: this.seleksi.slug_path }
            })
          } else {
            this.simpanUlangi()
            // router.push({name: 'seleksi_tahapan_create', params: {sid: this.sid}})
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

        // file upload terlalu besar
        if (e.response.status === 413) {
          this.$app.error('upload file melebihi ukuran yang dibolehkan.')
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
      vm.model.tgl_selesai = moment(tgl, 'DD-MM-YYYY HH:mm').format(
        'YYYY-MM-DD HH:mm:ss'
      )
      this.$nextTick(() => {
        //using nextTick is necessary because new data was set then we revert back to old one
        vm.model.selesai = tgl
      })
    },
    setMulai(tgl) {
      let vm = this
      vm.model.tgl_mulai = moment(tgl, 'DD-MM-YYYY HH:mm').format(
        'YYYY-MM-DD HH:mm:ss'
      )
      this.$nextTick(() => {
        vm.model.mulai = tgl
      })
    },
    setPengumuman(tgl) {
      let vm = this
      vm.model.tgl_pengumuman = moment(tgl, 'DD-MM-YYYY HH:mm').format(
        'YYYY-MM-DD HH:mm:ss'
      )
      this.$nextTick(() => {
        vm.model.pengumuman = tgl
      })
    },
    simpanUlangi() {
      //hapus tahapan dari daftar yang bisa diinput
      let t = this.tahapans.filter(item => {
        return item['id'] != this.model.tahapan_seleksi_id
      })
      this.tahapans = t

      //trigger recreate selection list
      this.selectorTahapanKey += 1
      this.prevTahapan = null
      this.nextTahapan = null

      //reset semua field
      // this.$nextTick(function() {
      Object.keys(this.model).forEach(key => {
        this.model[key] = null
      })
      this.model.keterangan = ''
      this.model.seleksi_id = this.seleksi.id
      // })

      // this.$refs.nama.$el.focus()
    },
    clearMulai() {
      let vm = this
      // this.$nextTick(() => {
      vm.model.mulai = null
      // })
    },
    clearSelesai() {
      let vm = this
      // this.$nextTick(() => {
      vm.model.selesai = null
      // })
    },
    clearPengumuman() {
      let vm = this
      // this.$nextTick(() => {
      vm.model.pengumuman = null
      // })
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
