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
    <ve-loading
      :active="loadingJenis"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card class="m-0">
            <template slot="header">
              <h3 class="card-title px-0">
                <i class="fe fe-edit"></i>
                {{
                  isNew
                    ? 'Tambah Pengajuan Pendampingan'
                    : 'Edit Pengajuan Pendampingan'
                }}
              </h3>
            </template>
            <b-form-group label-for="nama" :label-cols="3">
              <template slot="label">
                Jenis Pendampingan
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-row>
                <b-col md="12">
                  <b-form-select
                    v-model="model.pendampingan_jenis_id"
                    :options="optJenisPendampingan"
                    required
                    autocomplete="off"
                  >
                  </b-form-select>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group label-for="deskripsi" :label-cols="3">
              <template slot="label">
                Keterangan Detail Pendampingan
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
const pendampinganStore = createNamespacedHelpers('pendampinganrequest')
const jenisStore = createNamespacedHelpers('pendampinganjenis')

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
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false
      },
      optJenisPendampingan: [],
      limitmaxCount: 4000,
      totalRemainCount: 4000,
      generateErr: false,
      model: {
        slug_path: '',
        peserta_id: '',
        pendampingan_jenis_id: '',
        jenis_lainnya: '',
        deskripsi: ''
      }
    }
  },
  computed: {
    ...pendampinganStore.mapState({
      loading: 'loadingSimpan'
    }),
    ...jenisStore.mapState({
      jenisPendampingan: 'items',
      loadingJenis: 'loading'
    })
  },
  async created() {
    if (_.isEmpty(this.jenisPendampingan)) {
      await this.getJenisPendampingan({ page: null, column: 'id' })
    }
    this.prepareForm()
    this.liveCountDown()
  },
  methods: {
    ...pendampinganStore.mapActions({
      addData: 'add',
      editData: 'edit'
    }),
    ...jenisStore.mapActions({
      getJenisPendampingan: 'queryItems'
    }),
    prepareForm() {
      this.optJenisPendampingan = this.jenisPendampingan.map(item => {
        return { text: item.nama, value: item.id }
      })
      this.optJenisPendampingan
      if (this.isNew) {
        this.model.peserta_id = this.$app.user.profil.id
      } else {
        this.model.slug_path = this.item.slug_path
        this.model.peserta_id = this.item.peserta_id
        this.model.pendampingan_jenis_id = this.item.pendampingan_jenis_id
        this.model.jenis_lainnya = this.item.jenis_lainnya
        this.model.deskripsi = this.item.deskripsi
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
