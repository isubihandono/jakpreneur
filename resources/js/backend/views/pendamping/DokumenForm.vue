<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form>
      <b-row>
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Input Berkas/Dokumen Saya</h3>
            <b-form-group
              label-for="jenis_usaha"
              horizontal
              :label-cols="3"
            >
              <template slot="label">
                Pilih Jenis Dokumen yang akan diupload <i class="fe fe-check-square text-danger"></i>
              </template>
              <b-input class="hide-me" :required="!model.jenis_dokumen"></b-input>
              <v-select2
                id="jenis_dokumen"
                label="nama"
                required
                v-model="model.jenis_dokumen"
                :options="jenisDokumens"
                @search:focus="startSearchJenisDokumen"
                @search="onSearchJenisDokumen"
              >
                <template slot="no-options">Pilih...</template>
                <template slot="option" slot-scope="option">
                  <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">{{ option.nama }}</h5>
                    <small>Maximum Ukuran File: {{ option.max_size | formatSize }}</small>
                  </div>
                  <p class="mb-1">Jenis File: {{ option.extension }}</p>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="d-flex justify-content-between text-dark">
                    <h5 class="mb-1">{{ option.nama }}</h5>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group label="Nama Dokumen" label-for="nama" horizontal :label-cols="3">
              <b-form-input id="nama" name="nama" required v-model="model.nama"></b-form-input>
            </b-form-group>
            <b-form-group label="Keterangan" label-for="keterangan" horizontal :label-cols="3">
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <upload-file
              :multiple="false"
              :data="model"
              :extensions="fileExtension"
              :max-size="fileSize"
              :post-route="$app.route('admin.pendamping-dokumen.store')"
              @on-success="onUploadSuccess"
            ></upload-file>
            <b-row slot="footer">
              <b-col md>
                <small>Hanya file pdf dan gambar yang boleh diupload --Kecuali dinyatakan lain.</small>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import UploadFile from '../parts/UploadFile'

export default {
  name: 'DokumenForm',
  components: {
    UploadFile
  },
  data() {
    return {
      validation: {},
      loading: false,
      jenisDokumens: [],
      model: {
        jenis_dokumen: null,
        nama: null,
        keterangan: null
      }
    }
  },
  methods: {
    onSearchJenisDokumen(search, loading) {
      loading(true)
      this.searchJenisDokumen(loading, search, this)
    },
    searchJenisDokumen: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route(`admin.jenis-dok.search_all`, {
            q: search
          })
        )
        .then(res => {
          vm.jenisDokumens = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.jenisDokumens = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
        })
    }, 350),
    startSearchJenisDokumen() {
      this.onSearchJenisDokumen('', () => {})
    },
    onUploadSuccess() {
      //close the upload form on success event
      this.model = {}
      this.$emit('upload-success', true)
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
