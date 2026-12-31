<template>
  <div>
    <b-col lg="12">
      <b-card>
        <b-form>
          <div class="d-flex align-items-center">
            <b-col lg="4">
              <div class="title">Pilih Fasilitas :</div>
              <b-form-select
                v-model="filterIsfasilitas"
                :options="dataJenisUsaha"
                size="sm"
                class="mt-2"
                text-field="description"
                value-field="id"
              >
                <template slot="first">
                  <option :value="null" selected>Semua Fasilitas</option>
                </template></b-form-select
              ></b-col
            >

            <b-col lg="4">
              <div class="title">Pilih Tahun :</div>
              <b-form-select
                v-model="filterIsTahun"
                :options="OptTahun"
                size="sm"
                class="mt-2"
                text-field="text"
                value-field="value"
              >
                <template slot="first">
                  <option :value="null" selected>Semua Tahun</option>
                </template></b-form-select
              ></b-col
            >
          </div>
        </b-form>
      </b-card>
    </b-col>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pengajuan Sertifikasi Peserta</h3>
      </template>
      <b-datatable
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.facility.searchSertifikasiPeserta"
        :actions="actions"
        :args-route="{
          is_fasilitas: filterIsfasilitas,
          is_tahun: filterIsTahun
        }"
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
          <template slot="banner" slot-scope="row">
            <b-img :src="row.item.thumbnail_image_path" fluid></b-img>
          </template>
          <template slot="manage" slot-scope="row">
            <b-button
              size="sm"
              variant="primary"
              title="Lihat Pelatihan Angkatan"
              class="mr-1"
              @click="showAngkatan(row.item.id)"
              ><i class="fe fe-list"></i
            ></b-button>
            <!-- <b-button
            v-if="row.item.nama_kegiatan == 493"
              size="sm"
              variant="info"
              title="Tambah Peserta Desain Makanan"
              class="mr-1"
              @click="showDesainMakanan(row.item.id)"
              ><i class="fe fe-plus"></i
            ></b-button> -->
          </template>
          <template slot="jadwal_pendaftaran" slot-scope="row">
            {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }} s/d
            {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
          </template>
          <!-- <template slot="actions" slot-scope="row"> -->
          <!-- <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.id)"
            >
              <i class="fe fe-trash"></i>
            </b-button> -->
          <!-- <b-button
              size="sm"
              variant="success"
              :to="{
                name: 'list_sertifikasi_verifikasi',
                params: { id: row.item.fasilitas_id }
              }"
              v-b-tooltip.hover
              title="verifikasi peserta"
              class="mr-1"
            >
              <i class="fe fe-check"></i>
            </b-button>
            <b-button
              size="sm"
              variant="secondary"
              :to="{
                name: 'list_sertifikasi_absensi',
                params: { id: row.item.fasilitas_id }
              }"
              v-b-tooltip.hover
              title="Absensi Kehadiran"
              class="mr-1"
            >
              <i class="fe fe-book-open"></i>
            </b-button> -->
          <!-- </template> -->
        </b-table>
      </b-datatable>
      <b-modal v-model="modalAngkatan" hide-footer size="xl">
        <modal-angkatan :idFasilitas="fasilitas_id"></modal-angkatan>
      </b-modal>
    </b-card>
  </div>
</template>
<script>
import table from '../../../mixins/table'
export default {
  name: 'HalalPeserta',
  components: {
    modalAngkatan: () =>
      import(
        '@/backend/views/pendamping/sertifikasi-peserta/ModalAngkatanSertifikasi.vue'
      )
  },
  mixins: [table],
  data() {
    return {
      modelName: 'sertifikasi',
      resourceRoute: 'sertifikasi',
      loading: false,
      modalAngkatan: false,
      modalDesainMakanan:false,
      fasilitas_id: null,
      filterIsfasilitas: null,
      filterIsTahun: null,
      fields: [
        { key: 'nomor', label: '#' },
        { key: 'manage', class: 'nowrap' },
        {
          // photo
          key: 'nama_pengumuman',
          label: 'Nama Fasilitasi',
          sortable: true
        },
        {
          key: 'banner',
          label: 'Banner',
          sortable: true
        },
        {
          key: 'tahun',
          label: 'Tahun',
          sortable: true
        },
        {
          key: 'description',
          label: 'Deskripsi',
          sortable: true
        },
        {
          key: 'jadwal_pendaftaran',
          label: 'Jadwal Pendaftaran ',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jumlah_peserta',
          label: 'Jumlah Kuota',
          class: 'text-center'
        }
      ],
      actions: null,
      OptTahun: [
        { value: '2023', text: '2023' },
        { value: '2022', text: '2022' }
      ],
      dataJenisUsaha: [],
      args: {}
    }
  },
  watch: {
    filterIsfasilitas: {
      handler(data) {
        this.onFilterIsFasilitas(data)
      }
    },
    filterIsTahun: {
      handler(data) {
        this.onFilterIsTahun(data)
      }
    }
  },
  created() {
    this.getFasilitas()
    // this.getFasilitasi()
  },
  methods: {
    async getFasilitas() {
      vm.$http.get(vm.$app.route('admin.facility.getFasilitas')).then(res => {
        this.dataJenisUsaha = res.data
      })
    },
    onFilterIsFasilitas(data) {
      this.filterIsfasilitas = data
      this.onContextChanged()
    },
    onFilterIsTahun(data) {
      this.filterIsTahun = data
      this.onContextChanged()
    },
    async showAngkatan(data) {
      this.modalAngkatan = true
      this.fasilitas_id = data
    }
  }
}
</script>
