<template>
  <div>
    <section id="page-content" class="page-title-center">
      <div class="container">
        <b-card v-if="model" header-text-variant="white" header-bg-variant="orange-pkt">
          <template slot="header">
            <h4 class="card-title text-dark float-left font-weight-500" v-text="model.nama"></h4>
          </template>
          <b-row>
            <b-col sm="2" class="font-weight-bold">Nama SKPD</b-col>
            <b-col sm="1" class="text-right">:</b-col>
            <b-col>
              <span v-text="namaSkpd"></span>
            </b-col>
          </b-row>
          <div class="dropdown-divider"></div>
          <b-row>
            <b-col sm="2" class="font-weight-bold">Isi Pengumuman</b-col>
            <b-col sm="1" class="text-right">:</b-col>
            <b-col>
              <span v-html="model.isi"></span>
            </b-col>
          </b-row>
          <div class="dropdown-divider"></div>
          <b-row>
            <b-col sm="2" class="font-weight-bold">Keterangan</b-col>
            <b-col sm="1" class="text-right">:</b-col>
            <b-col>
              <span v-html="model.keterangan"></span>
            </b-col>
          </b-row>
          <div class="dropdown-divider"></div>
          <b-row>
            <b-col sm="2" class="font-weight-bold">File Pengumuman</b-col>
            <b-col sm="1" class="text-right">:</b-col>
            <b-col>
              <b-card v-if="model.has_upload" border-variant="primary" bg-variant="light">
                <a :href="model.file_url">
                  <i class="fe fe-file-text"></i>
                  Download
                </a>
                <p class="card-text">({{ model.file_size | formatSize }})</p>
              </b-card>
            </b-col>
          </b-row>
          <div class="dropdown-divider"></div>
          <h3 class="card-title font-weight-bold">Jadwal dan Tahapan Seleksi</h3>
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
            :items="tahapans"
            sort-by="urutan"
            :sort-desc="false"
          >
            <template slot="nomor" slot-scope="row">
              <span>{{ getRowNumber(row.index) }}</span>
            </template>
            <template slot="nama" slot-scope="row">
              <span v-text="row.value"></span>
            </template>
            <template slot="keterangan" slot-scope="row">
              <p v-html="row.item.keterangan"></p>
            </template>
            <template slot="tgl_mulai" slot-scope="row">{{ row.item.tgl_mulai | formatDate }}</template>
            <template slot="tgl_selesai" slot-scope="row">{{ row.item.tgl_selesai | formatDate }}</template>
            <template
              slot="tgl_pengumuman"
              slot-scope="row"
            >{{ row.item.tgl_pengumuman | formatDate }}</template>
            <template slot="aktif" slot-scope="row">
              <c-switch :checked="row.value" :disabled="true"></c-switch>
            </template>
            <template slot="status_saya" slot-scope="row">
              <b-badge class="p-2 shadow" pill v-if="row.item.status_saya == null && row.item.status_tahap_pertama !== false">MENUNGGU DIUMUMKAN </b-badge>
              <b-badge class="p-2 shadow" pill variant="success" v-else-if="row.item.status_saya == true">LULUS</b-badge>
              <b-badge class="p-2 shadow" pill variant="danger" v-else-if="row.item.status_saya == false || row.item.status_tahap_pertama === false">TIDAK LULUS</b-badge>
            </template>
            <template slot="file" slot-scope="row">
              <a
                v-if="row.item.has_upload"
                class="btn btn-lg btn-info"
                :href="row.item.file_url"
                :title="row.item.file_name"
                role="button"
              >
                <i class="fe fe-file-text text-white"></i>
              </a>
              <b-badge class="p-2" variant="info" v-else>Belum Ada</b-badge>
            </template>
          </b-table>
        </b-card>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'SeleksiDetail',
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          id: null,
          slug_path: null,
          skpd: null,
          nama: null,
          isi: null,
          keterangan: null,
          tgl_published: null,
          tgl_unpublished: null,
          file_upload: null,
          has_upload: false,
          file_name: null,
          file_size: null,
          file_url: null,
          tahapan: null,
          status_registrasi: null,
          status_saya: null
        }
      }
    },
    jenis: {
      type: String,
      default: 'info'
    }
  },
  data() {
    return {
      stacked: false,
      fields_buka: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama',
          label: 'Nama Tahapan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'tgl_mulai',
          label: 'Tanggal Mulai',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'tgl_selesai',
          label: 'Tanggal Selesai',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'tgl_pengumuman',
          label: 'Tanggal Pengumuman',
          class: 'text-center nowrap',
          sortable: true
        }
      ],
      fields_tutup: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama',
          label: 'Nama Tahapan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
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
          label: 'File Pengumuman',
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
        }
      ],
      fields_partisipan: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama',
          label: 'Nama Tahapan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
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
          label: 'File Pengumuman',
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
          key: 'status_saya',
          label: 'Status Saya',
          class: 'text-center',
          sortable: false
        }
      ]
    }
  },
  computed: {
    namaSkpd: function() {
      return this.model.skpd ? this.model.skpd.nama : ''
    },
    fields: function() {
      if (this.isEmptyObject(this.model)) return null
      if (this.jenis == 'partisipan') return this.fields_partisipan
      if (this.model.status_registrasi == 'Tutup') {
        return this.fields_tutup
      }
      return this.fields_buka
    },
    tahapans: function() {
      if (this.isEmptyObject(this.model)) return []
      return this.model.tahapan
    }
  },
  methods: {
    getRowNumber(index) {
      return index + 1
    }
  }
}
</script>

<style scoped>
.bg-orange-pkt {
  background-color: #ff6600;
}
.nowrap {
  white-space: nowrap;
}
</style>
