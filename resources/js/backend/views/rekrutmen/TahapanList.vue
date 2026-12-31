<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Tahapan {{ seleksi.nama }}</h3>
        <div class="card-options" v-if="this.$app.user.can('Manage Rekrutmen Pendamping SKPD')">
          <b-button
            :to="{name: 'seleksi_tahapan_create', params:{sid: sid}}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Tahapan Rekrutmen"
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
      </template>
      <b-table
        ref="datatable"
        striped
        bordered
        show-empty
        responsive
        no-local-sorting
        :stacked="stacked"
        :empty-text="$t('labels.datatables.no_results')"
        :empty-filtered-text="$t('labels.datatables.no_matched_results')"
        :fields="fields"
        :items="dataLoadProvider"
        sort-by="urutan"
        :sort-desc="true"
      >
        <template slot="nomor" slot-scope="row">
          <span>{{ getRowNumber(row.index) }}</span>
        </template>
        <template slot="nama" slot-scope="row">
          <b-button class="text-left" v-b-toggle="'collapse-'+row.index" variant="light">
            <span v-text="row.value"></span>
            <b-badge variant="light" size="xs" class="text-info">
              lihat detail
              <i class="fe fe-chevron-down"></i>
            </b-badge>
          </b-button>
          <b-collapse :id="'collapse-' + row.index" class="mt-2">
            <b-list-group>
              <b-list-group-item>
                <b-badge variant="light">Keterangan:</b-badge>
                <p v-html="row.item.keterangan"></p>
              </b-list-group-item>
            </b-list-group>
          </b-collapse>
        </template>
        <template slot="tgl_mulai" slot-scope="row">{{ row.value | formatDate }}</template>
        <template slot="tgl_selesai" slot-scope="row">{{ row.value | formatDate }}</template>
        <template slot="tgl_pengumuman" slot-scope="row">{{ row.value | formatDate }}</template>
        <template slot="aktif" slot-scope="row">
          <!-- <c-switch :checked="row.value" :disabled="true"></c-switch> -->
          <b-badge v-if="row.item.aktif" variant="success">
            <i class="fe fe-check-square" style="font-size: 2em;"></i>
          </b-badge>
          <b-badge v-else variant="danger">
            <i class="fe fe-x-square" style="font-size: 2em;"></i>
          </b-badge>
        </template>
        <template slot="file" slot-scope="row">
          <div v-if="row.item.has_upload">
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Hapus File Pengumuman Kelulusan"
              class="p-1"
              @click.stop="deleteFilePengumuman(row.item)"
            >
              <i class="fe fe-trash text-white"></i>
            </b-button>
            <a
              class="btn btn-lg btn-info"
              :href="row.item.file_url"
              :title="row.item.file_name"
              role="button"
            >
              <i class="fe fe-file-text text-white"></i>
            </a>
          </div>

          <b-button
            size="sm"
            variant="warning"
            v-b-tooltip.hover
            title="Upload File Pengumuman Kelulusan"
            class="p-1 m-1"
            @click.stop="openUploadForm(row.item.id)"
          >
            <i class="fe fe-upload text-white"></i> Upload
          </b-button>
          <!-- FORM UPLOAD -->
          <b-modal
            :ref="'uploadForm'+row.item.id"
            centered
            :title="'Upload Pengumuman '+seleksi.nama+' Tahapan '+row.item.nama"
            size="lg"
            header-bg-variant="dark"
            header-text-variant="white"
            body-bg-variant="light"
            body-text-variant="dark"
            footer-bg-variant="warning"
            footer-text-variant="light"
          >
            <upload-file
              name="file_upload"
              :multiple="false"
              :data="{_method: 'PATCH', has_upload: row.item.has_upload}"
              :extensions="fileExtension"
              :max-size="fileSize"
              :post-route="getUploadRoute(row.item)"
              @on-success="closeUploadForm(row.item.id)"
            ></upload-file>
            <div slot="modal-footer" class="w-100 text-dark">
              <small>Hanya file pdf dan gambar yang boleh diupload --Kecuali dinyatakan lain.</small>
            </div>
          </b-modal>
        </template>
        <template slot="actions" slot-scope="row">
          <b-button
            v-if="row.item.can_edit"
            size="sm"
            variant="warning"
            :to="{name:'seleksi_pendaftar_list', params:{id:row.item.slug_path}}"
            v-b-tooltip.hover
            title="Daftar Partisipan"
            class="mr-1"
          >
            <i class="fe fe-users text-white"></i>
          </b-button>
          <b-button
            v-if="row.item.can_edit"
            size="sm"
            variant="primary"
            :to="{name: 'seleksi_tahapan_edit', params: {id: row.item.slug_path}}"
            v-b-tooltip.hover
            :title="$t('buttons.edit')"
            class="mr-1"
          >
            <i class="fe fe-edit text-white"></i>
          </b-button>
          <b-button
            v-if="row.item.can_delete"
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
    </b-card>
  </div>
</template>

<script>
import UploadFile from '../parts/UploadFile'

export default {
  name: 'TahapanList',
  components: {
    UploadFile
  },
  props: ['sid'],
  data() {
    return {
      loading: false,
      stacked: false,
      seleksi: {
        id: null,
        slug_path: null,
        nama: null
      },
      fileSize: 10 * 1024 * 1024, //10 MB
      fileExtension: ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'tiff', 'svg'],
      modelName: 'record',
      resourceRoute: 'rekrutmen-tahapan',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Judul',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'tgl_mulai',
          label: 'Tanggal Mulai',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'tgl_selesai',
          label: 'Tanggal Selesai',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tgl_pengumuman',
          label: 'Tanggal Pengumuman',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'file',
          label: 'File Pengumuman Kelulusan',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'jumlah_partisipan',
          label: 'Jumlah Partisipan',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'jumlah_lulus',
          label: 'Jumlah Lulus',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'aktif',
          label: 'Tahapan Aktif',
          class: 'text-center',
          sortable: false
        }
      ],
      actions: null
    }
  },
  async created() {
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
  },
  mounted() {
    let winsize = window.innerWidth
    if (winsize < 430) {
      this.stacked = true
    }
  },
  methods: {
    getUploadRoute(itm) {
      let action = this.$app.route(`admin.rekrutmen-tahapan.update`, {
        record: itm.slug_path
      })
      return action
    },
    closeUploadForm(id) {
      //close the upload form on success event
      this.model = {}
      this.$refs['uploadForm' + id].hide()
      this.onContextChanged()
    },
    openUploadForm(id) {
      this.$refs['uploadForm' + id].show()
    },
    debounceInput: _.debounce(function() {
      this.onContextChanged()
    }, 600),
    dataLoadProvider(ctx) {
      return this.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      return this.$refs.datatable.refresh()
    },
    onDelete(id) {
      this.deleteRow({ [this.modelName]: id })
    },
    getRowNumber(index) {
      return index + 1
    },
    async loadData(sortBy, sortDesc) {
      try {
        this.loading = true
        let routing = this.$app.route('admin.rekrutmen-tahapan.list', {
          record: this.sid
        })
        let { data } = await this.$http.get(routing)

        this.loading = false
        return data
      } catch (e) {
        this.$app.error(e)
        this.loading = false
        return []
      }
    },
    async deleteFilePengumuman(item) {
      let result = await window.swal({
        title: 'Anda akan menghapus file pengumuman kelulusan di tahapan '+item.nama+'. Anda yakin?',
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Batalkan',
        confirmButtonColor: '#dd4b39',
        confirmButtonText: 'Ya, hapus!'
      })

      if (result.value) {
        this.loading = true
        try {
          let action = this.getUploadRoute(item)
          let frm = new FormData()

          frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
          let formData = this.$app.objectToFormData({has_upload: false}, frm)
          let { data } = await this.$http.post(action, formData)

          this.loading = false

          if (data.status == 'success') this.onContextChanged()
          this.$app.noty[data.status](data.message)
        } catch (e) {
          this.loading = false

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
      }
    },
    async deleteRow(params) {
      let result = await window.swal({
        title: this.$t('labels.are_you_sure'),
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: this.$t('buttons.cancel'),
        confirmButtonColor: '#dd4b39',
        confirmButtonText: this.$t('buttons.delete')
      })

      if (result.value) {
        try {
          let { data } = await this.$http.delete(
            this.$app.route('admin.rekrutmen-tahapan.destroy', params)
          )
          if (data.status == 'success') this.onContextChanged()
          this.$app.noty[data.status](data.message)
        } catch (e) {
          this.$app.error(e)
        }
      }
    }
  }
}
</script>

<style>
.w1 {
  min-width: 132px !important;
}
.w2 {
  min-width: 264px !important;
}
.w3 {
  min-width: 396px !important;
}
</style>
