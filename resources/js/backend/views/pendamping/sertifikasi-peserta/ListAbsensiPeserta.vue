<template>
  <div>
    <b-card>
      <b-tabs content-class="border-0" active-tab-class="p-0 mt-4">
        <b-tab title="Pertemuan 1" lazy active>
          <b-card>
            <template slot="header">
              <h3 class="card-title">
                History Permohonan Sertifikat Pertemuan ke 1
              </h3>
            </template>
            <b-button
              variant="info"
              size="sm"
              :to="{
                name: 'daftar_absensi',
                params: { id_angkatan: id }
              }"
            >
              Daftar Absensi
            </b-button>
            <form>
              <b-datatable
                ref="datasource"
                @context-changed="onContextChanged"
                search-route="admin.facility.listAbsensiSertifikasi"
                :args-route="{
                  id_angkatan: id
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
                  :empty-filtered-text="
                    $t('labels.datatables.no_matched_results')
                  "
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
                    {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }}
                    s/d
                    {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
                  </template>
                  <template slot="absensi" slot-scope="row">
                    <template v-if="row.item.absen == 0">
                      <c-switch
                        @change="onActiveToggle(row.item.no_daftar)"
                      ></c-switch>
                    </template>
                    <template>
                      <b-button
                        v-if="row.item.absen == 1"
                        size="sm"
                        variant="info"
                        v-b-tooltip.hover
                        disabled
                        class="mr-1"
                        style="color: white !important;"
                      >
                        hadir
                      </b-button>
                    </template>
                  </template>
                </b-table>
              </b-datatable>
            </form>
          </b-card>
        </b-tab>
        <b-tab title="Pertemuan 2" lazy>
          <b-card>
            <template slot="header">
              <h3 class="card-title">
                History Permohonan Sertifikat Pertemuan ke 2
              </h3>
            </template>
            <b-button
              variant="info"
              size="sm"
              :to="{
                name: 'daftar_absensi',
                params: { id_angkatan: id }
              }"
            >
              Daftar Absensi
            </b-button>
            <form>
              <b-datatable
                ref="datasource"
                @context-changed="onContextChanged"
                search-route="admin.facility.listAbsensiSertifikasi"
                :args-route="{
                  id_angkatan: id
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
                  :empty-filtered-text="
                    $t('labels.datatables.no_matched_results')
                  "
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
                    {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }}
                    s/d
                    {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
                  </template>
                  <template
                    slot="absensi"
                    slot-scope="row"
                    v-if="
                      row.item.absen == 1 && row.item.nama_fasilitasi == 'Md'
                    "
                  >
                    <template v-if="row.item.absen2 == 0">
                      <c-switch
                        @change="onActiveToggle2(row.item.no_daftar)"
                      ></c-switch>
                    </template>
                    <template>
                      <b-button
                        v-if="row.item.absen2 == 1"
                        size="sm"
                        variant="info"
                        v-b-tooltip.hover
                        disabled
                        class="mr-1"
                        style="color: white !important;"
                      >
                        hadir
                      </b-button>
                    </template>
                  </template>
                </b-table>
              </b-datatable>
            </form>
          </b-card>
        </b-tab>
      </b-tabs>
    </b-card>
  </div>
</template>
<script>
import axios from 'axios'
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
      model: {
        items: []
      },
      OptJawaban: [
        { value: '1', text: 'Hadir' },
        { value: '0', text: 'Tidak Hadir' }
      ],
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
        { key: 'absensi', label: 'Absensi', class: 'nowrap' }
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
    },
    onActiveToggle(no_daftar) {
      axios
        .post(this.$app.route('admin.facility.active', { id: no_daftar }))
        .catch(error => {
          this.$app.error(error)
        })
    },
    onActiveToggle2(no_daftar) {
      axios
        .post(this.$app.route('admin.facility.active2', { id: no_daftar }))
        .catch(error => {
          this.$app.error(error)
        })
    }
  }
}
</script>
