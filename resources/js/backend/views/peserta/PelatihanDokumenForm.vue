<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Input Berkas Dokumen</h3>
            <b-form-group label="Nama Pelatihan" label-for="nama" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ pelatihan.pelatihan.nama }}</p>
            </b-form-group>
            <b-form-group label="Ceklis Dokumen" label-for="keterangan" horizontal :label-cols="3">
              <ul>
                <li v-for="d in pelatihan.pelatihan.dokumen.ceklis" :key="d.id">
                  {{ d.nama_dokumen }}
                  <b-badge>{{ d.wajib ? 'wajib' : 'opsional' }}</b-badge>
                </li>
              </ul>
            </b-form-group>
            <!-- <b-form-group label="Status Verifikasi Berkas" label-for="nama" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.status }}</p>
            </b-form-group>
            <b-form-group label="Catatan Verifikasi" label-for="nama" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.catatan_verifikasi }}</p>
            </b-form-group> -->
            <b-form-group
              label="Dokumen Pemberkasan"
              label-for="dokumen_pemberkasan"
              horizontal
              :label-cols="3"
            >
              <b-input class="hide-me" :required="!model.dokumen_pemberkasan"></b-input>
              <v-select2
                id="dokumen_pemberkasan"
                label="nama"
                required
                multiple
                v-model="model.dokumen_pemberkasan"
                :options="pesertaDokumen"
                @search="onSearchPesertaDokumen"
                @search:focus="startSearchPesertaDokumen"
              >
                <template slot="no-options">Ketik Nama Dokumen</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              label="Berkas Tambahan"
              label-for="upload"
              horizontal
              :label-cols="3"
              :feedback="feedback('upload')"
            >
              <div class="media">
                <div class="media-body">
                  <b-row fluid>
                    <b-col>
                      <img class="mr-2" v-if="model.has_image" :src="model.image_url" alt>
                      <b-link v-if="model.has_file" :href="model.file_url">
                        <i class="fe fe-file"></i>
                        {{ model.file_name }} ({{ model.file_size | formatSize }})
                      </b-link>
                    </b-col>
                  </b-row>
                  <b-form-file
                    id="upload"
                    name="upload"
                    ref="upload"
                    accept="application/pdf,image/*"
                    v-model="model.upload"
                    :state="state('upload')"
                  ></b-form-file>
                  <h6>File yang dibolehkan hanya PDF dan gambar dengan ukuran maksimum 10MB.</h6>
                  <a
                    class="btn btn-warning mt-1"
                    v-if="model.has_upload || model.upload"
                    @click.prevent="deleteFileUpload"
                  >Hapus File</a>
                </div>
              </div>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button @click.stop="$emit('on-cancel')" exact class="float-right" variant="danger" size="sm">Batal</b-button>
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
  name: 'PelatihanDokumenForm',
  props: {
    id: {
      //slug_path pelatihan_pemberkasan
      type: String,
      default: null,
      required: false
    },
    pelatihan: {
      //peserta_pelatihan
      type: Object,
      default: () => {},
      required: true
    }
  },
  data() {
    return {
      validation: {},
      pending: false,
      pesertaDokumen: [],
      model: {
        id: null,
        peserta_pelatihan_id: null,
        pelatihan_dokumen_id: null,
        dokumen_pemberkasan: null,
        peserta_pelatihan: null,
        upload: null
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
    this.model.peserta_pelatihan = this.pelatihan
  },
  methods: {
    async fetchData() {
      this.pending = true

      if (!this.isNew) {
        try {
          let { data } = await this.$http.get(
            this.$app.route('admin.pelatihan-pemberkasan.show', {
              pelatihan_pemberkasan: this.id
            })
          )

          Object.keys(data).forEach(key => {
            this.$set(this.model, key, data[key])
            // if (key in this.model) {
            //   this.model[key] = data[key]
            // }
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
        ? this.$app.route('admin.pelatihan-pemberkasan.store')
        : this.$app.route('admin.pelatihan-pemberkasan.update', {
            pelatihan_pemberkasan: this.id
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
    },
    deleteFileUpload() {
      this.$refs.upload.reset()
      this.model.has_file = false
      this.model.has_image = false
      this.model.has_upload = false
    },
    onSearchPesertaDokumen(search, loading) {
      loading(true)
      this.searchPesertaDokumen(loading, search, this)
    },
    searchPesertaDokumen: _.debounce((loading, search, vm) => {
      vm.$http
        .get(vm.$app.route('admin.peserta-dok.search_all', {
          peserta: vm.pelatihan.peserta.slug_path,
          q: search
          }))
        .then(res => {
          vm.pesertaDokumen = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.pesertaDokumen = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
    startSearchPesertaDokumen() {
      this.onSearchPesertaDokumen('', () => {})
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
