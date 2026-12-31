<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form>
      <b-row>
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Lihat Berkas Dokumen</h3>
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
            <b-form-group label="Status Verifikasi Berkas" label-for="nama" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.status }}</p>
            </b-form-group>
            <b-form-group label="Catatan Verifikasi" label-for="nama" horizontal :label-cols="3">
              <p class="border rounded p-2">{{ model.catatan_verifikasi }}</p>
            </b-form-group>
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
              :items="model.dokumen_pemberkasan"
            >
              <template slot="nama" slot-scope="row">
                <span v-text="row.value"></span>
              </template>
              <template slot="file" slot-scope="row">
                <b-list-group>
                  <b-list-group-item v-for="f in row.item.media" :key="f.id">
                    <b-link :href="$app.route('admin.download.show',{media: f.slug_path})">
                      <i class="fe fe-file"></i>
                      {{ f.file_name }} ({{ f.size | formatSize }})
                    </b-link>
                  </b-list-group-item>
                </b-list-group>
              </template>
              <template slot="created_at" slot-scope="row">{{ row.item.created_at }}</template>
            </b-table>
            <b-form-group
              label="Berkas Tambahan"
              label-for="upload"
              horizontal
              :label-cols="3"
            >
              <p>
                <b-button variant="light" v-if="model.has_upload" :href="model.file_url">
                  <i class="fe fe-file"></i> Unduh File Berkas Peserta
                </b-button>
                <span v-else>Tidak ada</span>
              </p>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button @click.stop="$emit('on-close')" exact variant="info" class="shadow text-uppercase">Tutup</b-button>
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
  name: 'PelatihanDokumenShow',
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
      pending: false,
      model: {},
      fields: [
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
          key: 'created_at',
          label: 'Tanggal Upload',
          class: 'text-center',
          sortable: true
        }
      ],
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
