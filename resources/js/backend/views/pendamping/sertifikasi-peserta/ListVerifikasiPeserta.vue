<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">History Permohonan Sertifikat</h3>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.facility.listPesertaSertifikasi"
        delete-route="admin.facility.destroy-peserta-angkatan"
        :args-route="{
          id_fasilitas: id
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
          <template slot="ket_status" slot-scope="row">
            <b-button
              disabled
              size="sm"
              variant="success"
              v-b-tooltip.hover
              class="mr-1"
            >
              {{ row.item.ket_status }}
            </b-button>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.verifikasi == 0"
              size="sm"
              variant="success"
              :to="{
                name: 'sertifikasi_verifikasi',
                params: { id: row.item.no_daftar }
              }"
              v-b-tooltip.hover
              title="verifikasi peserta"
              class="mr-1"
            >
              <i class="fe fe-check"></i>
            </b-button>
            <b-button
              v-if="row.item.verifikasi == 1"
              size="sm"
              variant="success"
              :to="{
                name: 'hasil_verifikasi_peserta',
                params: { id: row.item.no_daftar }
              }"
              v-b-tooltip.hover
              title="Lihat Verifikasi"
              class="mr-1"
            >
              <i class="fe fe-eye"></i>
            </b-button>

            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.no_daftar)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
            <b-button
              v-if="
                row.item.nama_kegiatan == 490 &&
                  row.item.is_kasatpel == 1 &&
                  row.item.penilaian != 1 &&
                  row.item.verifikasi == 1
              "
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Pendaftaran"
              :to="{
                name: 'pendaftaran_sertifikat_halal',
                params: { id: row.item.no_daftar }
              }"
            >
              Pendaftaran
            </b-button>
            <!-- <b-button
              v-if="
                row.item.nama_kegiatan == 492 &&
                row.item.is_kasatpel == 1 &&
                  row.item.penilaian != 1
              "
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Pendaftaran"
              :to="{
                name: 'pendaftaran_sertifikat_merk',
                params: { id: row.item.no_daftar }
              }"
            >
              Pendaftaran
            </b-button> -->
            <b-button
              v-if="
                row.item.nama_kegiatan == 494 &&
                row.item.is_kasatpel == 1 &&
                  row.item.penilaian != 1 &&
                  row.item.verifikasi == 1
              "
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Pendaftaran"
              :to="{
                name: 'pendaftaran_sertifikat_md',
                params: { id: row.item.no_daftar }
              }"
            >
              Pendaftaran
            </b-button>
          </template>
        </b-table>
      </b-datatable>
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
        },
        {
          key: 'ket_status',
          label: 'Status Pengajuan',
          class: 'text-center',
          sortable: true
        },
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' }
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
    }
  }
}
</script>
