<template>
  <div>
    <b-col lg="12">
      <b-card>
        <div class="d-flex align-items-center">
          <b-col lg="4">
            <div class="mr-3 small">
              Filter Fasilitasi :
            </div>
            <b-form-select
              v-model="IsFasilitasi"
              :options="OptIsFasilitasi"
              size="sm"
              class="mt-2"
              value-field="is_fasilitasi"
            >
              <template slot="first">
                <option :value="null" selected>Pilih Fasilitasi</option>
              </template></b-form-select
            ></b-col
            >

          <b-col lg="4">
            <div class="mr-3 small">
              Filter Tahun :
            </div>
            <b-form-select
              v-model="filterIsTahun"
              :options="filtersOptIsTahun"
              size="sm"
              class="mt-2"
              value-field="is_tugas"
            >
              <template slot="first">
                <option :value="null" selected>Pilih Tahun</option>
              </template></b-form-select
            ></b-col
          >
        </div>
      </b-card>
    </b-col>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Detail Permohonan Sertifikat Halal</h3>
      </template>
      <b-button variant="danger" size="sm" @click="back">
        Kembali
      </b-button>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.facility.searchSertifikasi"
        :actions="actions"
        :length-change="true"
        :paging="true"
        :infos="true"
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
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="jadwal_pendaftaran" slot-scope="row">
            {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }} s/d
            {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
          </template>
        </b-table>
      </b-datatable>
    </b-card>
    <b-card>
      <template>
        <table class="tabel">
          <tr>
            <th>No</th>
            <th>Keterangan</th>
            <th>Tanggal</th>
            <th>Nomor Surat</th>
            <th>Catatan</th>
            <th>Status</th>
          </tr>
        </table>
      </template>
    </b-card>
  </div>
</template>
<script>
import table from '../../mixins/table'

export default {
  name: 'SertifikasiDetail',
  mixins: [table],
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      modelName: 'facility',
      resourceRoute: 'facility',
      fields: [
        { key: 'nomor', label: 'No.' },
        {
          // photo
          key: 'nama_fasilitasi',
          label: 'Nama Fasilitasi'
        },
        {
          // nama
          key: 'tahun',
          label: 'Tahun',
          sortable: true
        },
        {
          // ponsel
          key: 'tgl_sertifikat',
          label: 'Tanggal Sertifikat ',
          class: 'text-center',
          sortable: true
        },
        {
          // ponsel
          key: 'nama_peserta',
          label: 'Nama Peserta',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nik',
          label: 'NIK KTP',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Nomor HP',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jenis_produk',
          label: 'Jenis Produk',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_produk',
          label: 'Nama Produk',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_perusahaan',
          label: 'Nama Perusahaan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Perusahaan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'lokasi_terbit',
          label: 'Lokasi Terbit',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null,
      detailPertanyaanPeserta: null
    }
  },
  created() {
    this.getDetailPertanyaan()
    // this.getFasilitasi()
  },
  methods: {
    async getDetailPertanyaan() {
      vm.$http
        .get(
          vm.$app.route('admin.facility.getPertanyaanPeserta', { id: this.id })
        )
        .then(res => {
          this.detailPertanyaanPeserta = res.data
        })
    },
    async back() {
      let router = this.$router
      router.go(-1)
    }
  }
}
</script>

<style scoped>
.tabel {
  font-family: sans-serif;
  color: #444;
  border-collapse: collapse;
  width: 50%;
  border: 1px solid #f2f5f7;
  margin-left: auto;
  margin-right: auto;
}

.tabel tr th {
  background: #e56f0e;
  color: #fff;
  font-weight: normal;
}

.tabel,
th,
td {
  padding: 8px 20px;
  text-align: center;
}

.tabel tr:hover {
  background-color: #f5f5f5;
}

.tabel tr:nth-child(even) {
  background-color: #f2f2f2;
}
</style>
