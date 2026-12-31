<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">History Permohonan Sertifikat</h3>
      </template>
      <b-button variant="danger" size="sm" @click="back">
        Kembali
      </b-button>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.facility.hasilVerifikasiPeserta"
        :args-route="{
          id_sertifikasi: id
        }"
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
            <th>Daftar Pertayaan</th>
            <th>Jawaban</th>
          </tr>
          <tr v-for="(result, index) in detailPertanyaanPeserta" :key="index">
            <td>{{ getRowNumber(index) }}</td>
            <td>{{ result.pertanyaan }}</td>
            <td>{{ result.jawaban }}</td>
          </tr>
          <tr>
            <td colspan="4">Catatan : Ditindak Lanjuti</td>
          </tr>
        </table>
      </template>
    </b-card>
  </div>
</template>
<script>
import table from '../../../mixins/table'

export default {
  name: 'HasilVerifikasi',
  mixins: [table],
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      modelName: 'sertifikasi',
      resourceRoute: 'sertifikasi',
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
          key: 'jadwal_pendaftaran',
          label: 'Jadwal Pendaftaran ',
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
          key: 'no_daftar',
          label: 'No Daftar',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null,
      detailPertanyaanPeserta: []
    }
  },
  created() {
    this.getDetailPertanyaan()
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
  width: 60%;
  border: 1px solid #f2f5f7;
  margin-left: auto;
  margin-right: auto;
}

.tabel tr th {
  background: #e56f0e;
  color: #fff;
}

.tabel,
th,
td {
  padding: 8px 20px;
  text-align: left;
}

.tabel tr:hover {
  background-color: #f5f5f5;
}

.tabel tr:nth-child(even) {
  background-color: #f2f2f2;
}
</style>
