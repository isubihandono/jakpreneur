<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="12">
          <b-card v-if="typeof model.peserta !== 'undefined'">
            <h3
              class="card-title"
              slot="header"
            >Verifikasi Tahapan: {{ model.tahapan.urutan }} - {{ model.tahapan.nama }}</h3>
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
                    <b-button v-if="row.value == true" variant="success" class="btn-pill">
                      <i class="fe fe-check"></i>
                    </b-button>
                    <b-button v-else variant="warning" class="btn-pill">
                      <i class="fe fe-x"></i>
                    </b-button>
                  </template>
                  <!-- <template slot="status_realisasi" slot-scope="row">
                    <b-badge
                      v-if="row.value == 'selesai'"
                      variant="success"
                      class="text-uppercase"
                    >{{ row.item.status_realisasi }}</b-badge>
                    <b-badge
                      v-else
                      variant="warning"
                      class="text-uppercase"
                    >{{ row.item.status_realisasi }}</b-badge>
                  </template>
                  <template slot="file_bukti" slot-scope="row">
                    <b-img v-if="row.item.has_image" fluid :src="row.item.thumbnail_image_url"></b-img>
                    <b-link v-if="row.item.has_file" :href="row.item.file_url">
                      <i
                        class="fe fe-file"
                      >{{ row.item.file_name }} ({{ row.item.file_size | formatSize }})</i>
                    </b-link>
                  </template>
                  <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>-->
                  <template slot="actions" slot-scope="row">
                    <b-button
                      size="sm"
                      variant="info"
                      v-b-tooltip.hover
                      title="Verifikasi Aktifitas"
                      @click.stop="openVerifikasiAktifitas('aktifitas'+row.item.aktifitas_tahapan_id)"
                    >
                      <i class="fe fe-check"></i> Verifikasi
                    </b-button>
                    <v-modal
                      :name="'aktifitas'+row.item.aktifitas_tahapan_id"
                      transition="pop-out"
                      classes="upload-modal-class"
                      :min-width="200"
                      :min-height="200"
                      :pivot-y="0.5"
                      :adaptive="true"
                      :scrollable="true"
                      :reset="true"
                      width="60%"
                      height="auto"
                    >
                      <verifikasi-aktifitas-form
                        :id="row.item.realisasi_slug !== null ? row.item.realisasi_slug : null"
                        :aktifitas="row.item"
                        @on-cancel="cancelVerifikasiAktifitas('aktifitas'+row.item.aktifitas_tahapan_id)"
                        @on-success="closeVerifikasiAktifitas('aktifitas'+row.item.aktifitas_tahapan_id)"
                      ></verifikasi-aktifitas-form>
                    </v-modal>
                  </template>
                </b-table>
              </b-col>
            </b-row>

            <b-form-group label="Status Verifikasi" horizontal :label-cols="3">
              <b-form-radio-group
                id="status"
                required
                v-model="model.status_verifikasi"
                :disabled="statusVerifikasi"
                name="status_verifikasi"
              >
                <b-form-radio value="verifikasi_diterima">Diterima</b-form-radio>
                <b-form-radio value="verifikasi_ditolak">Ditolak</b-form-radio>
              </b-form-radio-group>
            </b-form-group>

            <b-form-group
              label="Catatan Verifikator (Pendamping)"
              label-for="catatan_verifikasi"
              horizontal
              :label-cols="3"
              :feedback="feedback('catatan_verifikasi')"
            >
              <b-form-textarea
                id="catatan_verifikasi"
                name="catatan_verifikasi"
                required
                v-model="model.catatan_verifikasi"
                :state="state('catatan_verifikasi')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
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
import VerifikasiAktifitasForm from './VerifikasiAktifitasForm'

export default {
  name: 'VerifikasiTahapanForm',
  components: {
    VerifikasiAktifitasForm
  },
  props: ['id'],
  data() {
    return {
      validation: {},
      pending: false,
      statusVerifikasi: false,
      model: {},
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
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
          label: 'Keterangan Pendamping',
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
            this.$app.route('admin.verifikasi-tahapan.show', {
              peserta_tahapan: this.id
            })
          )

          Object.keys(data).forEach(key => {
            this.$set(this.model, key, data[key])
            // if (key in this.model) {
            //   this.model[key] = data[key]
            // }
          })

          this.statusVerifikasi = this.model.status_verifikasi == 'belum' ? false : true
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
      let action = this.$app.route('admin.verifikasi-tahapan.update', {
        verifikasi_tahapan: this.id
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
    },
    closeVerifikasiAktifitas(frm) {
      //close the upload form on success event
      this.$modal.hide(frm)
      this.$refs.datatable.refresh()
    },
    cancelVerifikasiAktifitas(frm) {
      this.$modal.hide(frm)
    },
    openVerifikasiAktifitas(frm) {
      this.$modal.show(frm)
    }
  }
}
</script>
<style>
.text-middle {
  text-align: center;
  vertical-align: middle;
  line-height: 42px;
  margin-bottom: 0px;
}
.size-modal-content {
  padding: 0px;
  font-style: 13px;
}
.v--modal-overlay {
  z-index: 9999;
  background: rgba(0, 0, 0, 0.5);
}
.upload-modal-class {
  border-radius: 5px;
  background: #f7f7f7;
  box-shadow: 5px 5px 30px 0px rgba(46, 61, 73, 0.6);
}
.pop-out-enter-active,
.pop-out-leave-active {
  transition: all 0.5s;
}
.pop-out-enter,
.pop-out-leave-active {
  opacity: 0;
  transform: translateY(24px);
}
</style>
