<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false">
      <b-card bg-variant="danger" no-body class="m-0">
        <b-card-body class="p-0">
          <b-progress class="m-3">
            <b-progress-bar variant="danger" :value="100" animated>
              <span class="px-5 py-5 text-white">Sedang diproses...</span>
            </b-progress-bar>
          </b-progress>
        </b-card-body>
      </b-card>
    </ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card class="m-0">
            <template slot="header">
              <h3 class="card-title px-0">
                <i class="fe fe-edit"></i>
                {{
                  isNew
                    ? 'Tambah Jadwal Pendampingan'
                    : 'Edit Jadwal Pendampingan'
                }}
              </h3>
              <!-- <div class="card-options">
                <b-button
                  size="sm"
                  class="btn-pill btn-youtube"
                  v-b-tooltip.hover
                  title="Batalkan"
                  @click="$emit('cancelled', true)"
                >
                  <i class="fe fe-x"></i>
                </b-button>
              </div> -->
            </template>
            <b-form-group label-for="nama" :label-cols="3">
              <template slot="label">
                Nama Pendampingan
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama"
                    name="nama"
                    required
                    placeholder
                    v-model="model.nama"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label-for="mulai" :label-cols="3">
              <template slot="label">
                Tanggal Pengampingan
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-input-group>
                <p-datetimepicker
                  id="mulai"
                  name="mulai"
                  :config="configDate"
                  v-model="model.mulai"
                  class="col-6"
                  required
                ></p-datetimepicker>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              :label-cols="3"
            >
              <b-row>
                <b-col md="12">
                  <b-form-textarea
                    id="keterangan"
                    name="keterangan"
                    placeholder
                    v-model="model.keterangan"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label-for="quota"
              :label-cols="3"
              description="Kuota Peserta Pelatihan"
            >
              <template slot="label">
                Kuota Peserta
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-input
                id="quota"
                name="quota"
                v-model="model.quota"
                required
                autocomplete="off"
                v-mask="'#####'"
              >
              </b-form-input>
            </b-form-group>
            <b-form-group label-for="cara" :label-cols="3">
              <template slot="label">
                Pelaksanaan
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-select
                v-model="model.cara"
                :options="optPelaksanaan"
                required
                autocomplete="off"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group label-for="lokasi" :label-cols="3">
              <template slot="label">
                Lokasi
                <span v-if="model.cara == 'offline'">
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </span>
              </template>
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="lokasi"
                    name="lokasi"
                    :required="model.cara == 'offline' ? true : false"
                    placeholder
                    v-model="model.lokasi"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <!-- <b-form-group
              label="Nama Penanggung Jawab"
              label-for="nama_penanggung"
              :label-cols="3"
              description="Nama Penanggung Jawab"
            >
              <b-form-input
                id="nama_penanggung"
                name="nama_penanggung"
                v-model="model.nama_penanggung"
                autocomplete="off"
              >
              </b-form-input>
            </b-form-group>
            <b-form-group
              label="CP Penanggung Jawab"
              label-for="phone"
              :label-cols="3"
              description="Narahubung/ContactPerson"
            >
              <b-form-input
                id="phone"
                name="phone"
                v-model="model.phone"
                autocomplete="off"
                v-mask="'#############'"
              >
              </b-form-input>
            </b-form-group> -->

            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$emit('cancelled', true)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >
                  Batal
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="loading"
                >
                  Simpan
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
const pendampinganStore = createNamespacedHelpers('pendampingan')

export default {
  name: 'PendampinganForm',
  props: {
    isNew: {
      type: Boolean,
      default: true
    },
    item: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false
      },
      optPelaksanaan: [
        { value: '', text: '-- Pilih Pelaksanaan --' },
        { value: 'offline', text: 'OFFLINE' },
        { value: 'online', text: 'ONLINE' }
      ],
      model: {
        slug_path: '',
        nama: '',
        cara: '',
        lokasi: '',
        keterangan: '',
        mulai: '',
        quota: '',
        skpd_id: ''
      }
    }
  },
  computed: {
    ...pendampinganStore.mapState({
      loading: 'loadingSimpan'
    })
  },
  created() {
    this.prepareForm()
  },
  methods: {
    ...pendampinganStore.mapActions({
      addData: 'add',
      editData: 'edit'
    }),
    prepareForm() {
      this.model.slug_path = this.item.slug_path
      this.model.nama = this.item.nama
      this.model.cara = this.item.cara
      this.model.lokasi = this.item.lokasi
      this.model.keterangan = this.item.keterangan
      const today = moment().format('YYYY-MM-DD');
      this.model.mulai = _.get(this.item,'mulai.date', today) 
      this.model.quota = this.item.quota
      this.model.skpd_id = this.$app.user.profil.skpd.id
    },
    onSubmit() {
      if (this.isNew) {
        this.addData(this.model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('submitted', true)
          }
        })
      } else {
        this.editData(this.model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('submitted', true)
          }
        })
      }
    }
  }
}
</script>

<style scoped>
.badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
</style>
