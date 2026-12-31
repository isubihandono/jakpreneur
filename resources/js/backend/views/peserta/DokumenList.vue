<template>
  <div>
    <div v-if="$app.user.active=='1'">
      <b-card>
        <template slot="header">
          <h3 class="card-title">Upload Dokumen/Berkas {{ $app.user.active }}</h3>
          <div class="card-options" v-if="$app.user.can('Upload Dokumen Sendiri')">
            <b-button
              variant="success"
              class="btn-pill mr-1"
              size="sm"
              v-b-tooltip.hover
              :disabled="$app.user.rekrutmen[0].lolos_admin !== false && $app.user.rekrutmen[0].seleksi >= $app.currentDate "
              title="Tambah Dokumen"
              @click.stop="openUploadForm"
              v-if="getFirstTahapanRekrutmen()"
            >
              <i class="fe fe-plus-circle"></i>
            </b-button>
            <b-button
              size="sm"
              variant="success"
              class="btn-pill"
              v-b-tooltip.hover
              title="Refresh Data"
              @click.stop="onContextChanged"
            >
              <i class="fe fe-refresh-cw"></i>
            </b-button>
          </div>

          <!-- FORM UPLOAD -->
          <b-modal
            ref="uploadForm"
            centered
            title="Upload Dokumen Peserta"
            size="lg"
            header-bg-variant="dark"
            header-text-variant="white"
            body-bg-variant="light"
            body-text-variant="dark"
            footer-bg-variant="warning"
            footer-text-variant="light"
          >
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
            <b-form-group
              label="Nama Dokumen"
              label-for="nama"
              horizontal
              :label-cols="3"
            >
              <b-form-input
                id="nama"
                name="nama"
                required
                v-model="model.nama"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              horizontal
              :label-cols="3"
            >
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
              :post-route="$app.route('admin.peserta-dok.store')"
              @on-success="closeUploadForm"
            ></upload-file>
            <div slot="modal-footer" class="w-100 text-dark">
              <small>Hanya file pdf dan gambar yang boleh diupload --Kecuali dinyatakan lain.</small>
            </div>
          </b-modal>
        </template>
        <b-datatable
          ref="datasource"
          @context-changed="onContextChanged"
          search-route="admin.peserta-dok.search"
          delete-route="admin.peserta-dok.destroy"
          action-route="admin.peserta-dok.batch_action"
          :args-route="{peserta: $app.profil.slug_path}"
          :actions="actions"
          :length-change="true"
          :paging="true"
          :infos="false"
          :search="true"
          :export-data="false"
          :selected.sync="selected"
        >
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
            :items="dataLoadProvider"
            sort-by="created_at"
            :sort-desc="true"
            v-model="showedItems"
          >
            <template slot="HEAD_checkbox" slot-scope="data">
              <b-form-checkbox :value="true" :disabled="!getFirstTahapanRekrutmen()" @click.native.stop @change="getFirstTahapanRekrutmen() ? checkedAll($event) : null"></b-form-checkbox>
            </template>
            <template slot="checkbox" slot-scope="row">
              <b-form-checkbox class="selector" :value="row.item.id" v-model="selected" v-if="getFirstTahapanRekrutmen()"></b-form-checkbox>
            </template>
            <template slot="nomor" slot-scope="row">
              <span>{{ getRowNumber(row.index) }}</span>
            </template>
            <template slot="nama" slot-scope="row">
              <span v-text="row.value"></span>
            </template>
            <template slot="file" slot-scope="row">
              <b-list-group>
                <b-list-group-item v-for="f in row.item.media" :key="f.id"><b-link :href="$app.route('admin.download.show',{media: f.slug_path})" target="_blank"><i class="fe fe-file"></i> {{ f.file_name }} ({{ f.size | formatSize }})</b-link></b-list-group-item>
              </b-list-group>
            </template>
            <template slot="active" slot-scope="row">
              <c-switch :disabled="!getFirstTahapanRekrutmen()" :checked="row.value" @change="getFirstTahapanRekrutmen() ?onActiveToggle(row.item.slug_path) : null"></c-switch>
            </template>
            <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
            <template slot="actions" slot-scope="row">
              <b-button
                v-if="row.item.can_delete && getFirstTahapanRekrutmen()"
                size="sm"
                variant="danger"
                v-b-tooltip.hover
                :title="$t('buttons.delete')"
                @click.stop="onDelete(row.item.slug_path)"
              >
                <i class="fe fe-trash"></i>
              </b-button>
            </template>
          </b-table>
        </b-datatable>
      </b-card>
    </div>
    <div v-else>
      <b-card>
        <template slot="header">
          <h3 class="card-title">Silahkan Untuk Reaktivasi</h3>
        </template>
      </b-card>
    </div>
  </div>
</template>

<script>
import UploadFile from '../parts/UploadFile'
import table from '../../mixins/table'
import moment from 'moment'

export default {
  // props:['user'],
  name: 'DokumenList',
  components: {
    UploadFile
  },
  mixins: [table],
  data() {
    return {
      modelName: 'peserta_dok',
      resourceRoute: 'peserta-dok',
      currentYear: '',
      jenisDokumens: [],
      model: {},
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Dokumen',
          sortable: true
        },
        {
          key: 'file',
          label: 'File',
          sortable: false
        },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Upload',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: {
        destroy: 'Delete selected Dokumen',
        activate: 'Activate selected Dokumen',
        deactivate: 'Deactivate selected Dokumen'
      }
    }
  },
  computed: {
    fileSize: function() {
      //default allowed size is 1MB
      if (this.model.jenis_dokumen === null || typeof this.model.jenis_dokumen == 'undefined') return 1024 * 1024
      return this.model.jenis_dokumen.max_size
    },
    fileExtension: function() {
      //default allowed ext file is pdf and image
      if (this.model.jenis_dokumen === null || typeof this.model.jenis_dokumen == 'undefined')
        return ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'tiff', 'svg']
      return this.model.jenis_dokumen.extension.split(',')
    }
  },
  created() {
    this.checkCreateDate()
  },
  methods: {
    onSearchJenisDokumen(search, loading) {
      loading(true)
      this.searchJenisDokumen(loading, search, this)
    },
    async checkCreateDate() {
      var sysdate = await this.$http.get(this.$app.route('admin.peserta-indikator.getsysdate'))
      sysdate = moment(sysdate.data.date).format('Y')

      this.currentYear = sysdate
    },
    getFirstTahapanRekrutmen() {
      var tahapanRekrutmen = this.$app.user.rekrutmen
      tahapanRekrutmen = _.filter(tahapanRekrutmen, { 'tahun_seleksi': this.currentYear });
      if(this.$app.recruitment) {
        let hasTahapan = !_.isEmpty(tahapanRekrutmen)
        if(hasTahapan) {
          let first = _.head(tahapanRekrutmen)
          return first.lulus != null ? first.lulus : true
        }
        return true
      }
      // jika rekrutmen tutup maka set true
      return true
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
    closeUploadForm() { //close the upload form on success event
      this.model = {}
      this.$refs.uploadForm.hide()
      this.onContextChanged()
    },
    openUploadForm() {
      this.$refs.uploadForm.show()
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
