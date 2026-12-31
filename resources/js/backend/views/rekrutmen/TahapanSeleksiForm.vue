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
            >{{ isNew ? 'Tambah Tahapan Seleksi' : 'Edit Tahapan Seleksi' }}</h3>
            <b-form-group
              label="Nama Tahapan"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-form-input
                id="nama"
                name="nama"
                required
                v-model="model.nama"
                :state="state('nama')"
              ></b-form-input>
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
                :max-rows="10"
              ></b-form-textarea>-->
              <p-richtexteditor name="keterangan" v-model="model.keterangan"></p-richtexteditor>
            </b-form-group>
            <b-form-group label="Tanggal Mulai" label-for="mulai" horizontal :label-cols="3">
              <b-row>
                <b-col sm="6">
                  <!-- <b-input class="hide-me" :required="!model.mulai"></b-input> -->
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
                  <!-- <b-input class="hide-me" :required="!model.selesai"></b-input> -->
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
              label-for="mulai"
              horizontal
              :label-cols="3"
            >
              <b-row>
                <b-col sm="6">
                  <!-- <b-input class="hide-me" :required="!model.pengumuman"></b-input> -->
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
            <div class="form-group">
              <b-row>
                <label class="col-sm-3 col-form-label"></label>
                <b-col sm="9">
                  <b-form-checkbox
                    v-b-tooltip.left
                    v-model="model.active"
                    :title="Aktif"
                    :value="true"
                    :unchecked-value="false"
                  >Aktif</b-form-checkbox>
                </b-col>
              </b-row>
            </div>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  to="/tahapan-seleksi"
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
                  class="float-right"
                  :disabled="pending"
                  v-if="allowed"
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
import moment from 'moment'

export default {
  name: 'TahapanSeleksiForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      modelName: 'record',
      resourceRoute: 'tahapan-seleksi',
      listPath: '/tahapan-seleksi',
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        minDate: 'today',
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      },
      model: {
        id: null,
        nama: null,
        keterangan: null,
        mulai: null,
        tgl_mulai: null,
        selesai: null,
        tgl_selesai: null,
        pengumuman: null,
        tgl_pengumuman: null,
        active: true
      }
    }
  },
  computed: {
    allowed() {
      return (
        this.$app.user.can('Manage Rekrutmen Pendamping') ||
        this.$app.user.can('Manage Referensi')
      )
    }
  },
  watch: {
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
        this.$app.alert.warning('Tanggal Mulai harus sebelum Tanggal Selesai!')
      } else {
        this.setMulai(n)
      }
    },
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
    clearPengumuman() {
      let vm = this
      this.$nextTick(() => {
        vm.model.pengumuman = null
      })
    }
  }
}
</script>
