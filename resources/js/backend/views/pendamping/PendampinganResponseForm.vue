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
                    ? 'Tindaklanjut Pengajuan Pendampingan'
                    : 'Edit Tindaklanjut Pengajuan Pendampingan'
                }}
              </h3>
            </template>
            <b-form-group :label-cols="4">
              <template slot="label">
                Tanggal Permohonan <span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p class="rounded border px-3 py-2">
                    {{ pendampingan.created_at }}
                  </p>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="4">
              <template slot="label">
                Jenis Pendampingan<span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p class="rounded border px-3 py-2">
                    {{ pendampingan.jenis.nama }}
                  </p>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="4">
              <template slot="label">
                Keterangan Permohonan<span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p class="rounded border px-3 py-2">
                    {{ _.get(pendampingan, 'deskripsi') }}
                  </p>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label-for="deskripsi" :label-cols="4">
              <template slot="label">
                Tindaklanjut Pendamping
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-row>
                <b-col md="12">
                  <b-form-textarea
                    id="deskripsi"
                    v-validate="'max:4000'"
                    data-vv-name="deskripsi"
                    :state="errors.has('deskripsi') ? 'invalid' : null"
                    name="deskripsi"
                    placeholder
                    rows="8"
                    v-model="model.deskripsi"
                    @:keyup="liveCountDown"
                  ></b-form-textarea>
                  <p
                    class="text-right text-small"
                    v-bind:class="{ 'text-danger': generateErr }"
                  >
                    {{ totalRemainCount }}
                  </p>
                  <span
                    v-show="errors.has('deskripsi')"
                    class="text-danger font-size-10 font-italic"
                  >{{ errors.first('deskripsi') }}</span
                  >
                </b-col>
              </b-row>
            </b-form-group>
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
import { createNamespacedHelpers } from 'vuex'
const pendampinganStore = createNamespacedHelpers('pendampinganresponse')

export default {
  name: 'PendampinganRequestForm',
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
      limitmaxCount: 4000,
      totalRemainCount: 4000,
      generateErr: false,
      model: {
        slug_path: '',
        peserta_id: '',
        pendampingan_id: '',
        pendamping_id: '',
        deskripsi: ''
      },
      pendampingan: {}
    }
  },
  computed: {
    ...pendampinganStore.mapState({
      loading: 'loadingSimpan'
    })
  },
  async created() {
    this.prepareForm()
    this.liveCountDown()
  },
  methods: {
    ...pendampinganStore.mapActions({
      addData: 'add',
      editData: 'edit'
    }),
    prepareForm() {
      this.model.slug_path = this.item.slug_path
      this.model.peserta_id = this.item.peserta_id
      if (this.isNew) {
        this.pendampingan = this.item
        this.model.pendampingan_id = this.item.id
        this.model.pendamping_id = _.get(this.$app.user, 'profil.id')
      } else {
        this.pendampingan = this.item.pendampingan
        this.model.pendampingan_id = this.item.pendampingan_id
        this.model.pendamping_id = _.get(this.item, 'pendamping_id')
        this.model.deskripsi = _.get(this.item, 'deskripsi')
      }
    },
    liveCountDown: function() {
      this.totalRemainCount = this.limitmaxCount - this.model.deskripsi.length
      this.generateErr = this.totalRemainCount < 0
    },
    async onSubmit() {
      let valid = await this.$validator.validateAll().then(result => {
        if (result) {
          return true
        }
        return false
      })
      if (!valid) return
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
