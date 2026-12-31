<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Rekapitulasi Keikutsertaan Kurasi</h3>
        <div class="card-options">
          <b-button
            v-if="$app.user.can('Manage Kurasi SKPD')"
            :to="{name: 'kurasi_create'}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Event"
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
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.kurasi.keikutsertaan_kurasi"
        delete-route="admin.kurasi.destroy"
        :args-route="{status: selectedFilter ? selectedFilter.value : null}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="false"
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
          sort-by="ref_kurasi.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope>
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="status" slot-scope="row">
            <template v-if="row.item.jenis_pemasaran_id">
              <b-badge
                :variant="`${row.item.jenis_pemasaran_id == 444 ? 'primary' : 'dark'}`"
                class="text-capitalize pl-2 pr-2"
                pill
              >
                {{ row.item.jenis_pemasaran_nama }}
              </b-badge> -
            </template>
            <template v-else></template>
            <b-badge
              :variant="`${row.item.status_event == 'belum' ? 'success' : 'secondary'}`"
              class="text-capitalize pl-2 pr-2"
              pill
            >
              {{ row.item.status_event == 'belum' ? 'Sedang Berjalan' : 'Selesai' }}
            </b-badge>
          </template>
          <template slot="image_banner" slot-scope="row">
            <b-img :src="row.item.thumbnail_image_path" fluid></b-img>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            <small>
              {{ row.item.penyelenggara_detail ? row.item.penyelenggara_detail.nama : row.item.nama_penyelenggara }}
            </small>
          </template>
          <template slot="jenis_usaha" slot-scope="row">
            <template v-for="(jenis, key) in row.item.jenis_usaha_id">
              <b-badge variant="primary" pill :key="key">
                {{ jenis.nama }}
              </b-badge>
            </template>
          </template>
          <template slot="kasatpel" slot-scope="row">
            <div class="people-label">{{ row.item.kasatpel_detail ? row.item.kasatpel_detail.nama : null | uppercase }} ({{ row.item.kasatpel_detail ? row.item.kasatpel_detail.nrk : null }})</div>
            <div class="skpd-small mt-1">{{ row.item.kasatpel_detail ? row.item.kasatpel_detail.skpd.nama : null | uppercase }}</div>
          </template>

          <!-- Pendamping Start -->
          <template slot="pendamping" slot-scope="row">
            <div v-if="(!$app.user.is_super_admin && $app.profil.skpd.is_ukpd==0) || (row.item.jenis_pemasaran_id == 444 || row.item.jenis_pemasaran_id == 445)">
              <h6 v-b-toggle="'collapse-pendamping-'+row.item.slug_path" style="cursor:pointer;">
                <b-badge variant="light">
                  Lihat Pendamping <i class="fe fe-chevron-down"></i>
                </b-badge>
              </h6>
              <b-collapse :id="`collapse-pendamping-${row.item.slug_path}`" class="collapse-pendamping mt-2">
                <b-list-group>
                  <template v-for="(kasatpelIsTugas2, idx) in row.item.kasatpel_is_tugas2">
                    <b-list-group-item :key="idx">
                      <small>
                        <div class="people-label">{{ kasatpelIsTugas2.nama }} ({{ kasatpelIsTugas2.nrk }})</div>
                        <div class="skpd-small mt-1">{{ kasatpelIsTugas2.nama_skpd }}</div>
                      </small>
                    </b-list-group-item>
                  </template>
                </b-list-group>
              </b-collapse>
            </div>
            <div v-if="(!$app.user.is_super_admin && $app.profil.skpd.is_ukpd == 1) || row.item.jenis_pemasaran_id == null">
              <h6 v-b-toggle="'collapse-pendamping-'+row.item.slug_path" style="cursor:pointer;">
                <b-badge variant="light">
                  Lihat Pendamping <i class="fe fe-chevron-down"></i>
                </b-badge>
              </h6>
              <b-collapse :id="`collapse-pendamping-${row.item.slug_path}`" class="collapse-pendamping mt-2">
                <b-list-group>
                  <template v-for="(pendamping, idx) in row.item.pendamping_detail">
                    <b-list-group-item :key="idx">
                      <small>
                        <div class="people-label">{{ pendamping.nama }} ({{ pendamping.idphl }})</div>
                        <div class="skpd-small mt-1">{{ pendamping.skpd ? pendamping.skpd.nama : '-' }}</div>
                      </small>
                    </b-list-group-item>
                  </template>
                </b-list-group>
              </b-collapse>
            </div>
          </template>
          <!-- Pendamping End -->

          <template slot="penanggung_jawab" slot-scope="row">
            <small>
              <div class="font-weight-bold small mb-0">{{ row.item.penanggung_jawab }}</div>
              <i class="fe fe-smartphone"></i> {{ row.item.phone_penanggung_jawab }}
            </small>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2" v-if="row.item.jadwal_pendaftaran_mulai">
              <div class="font-weight-bold small mb-0 text-dark">Pendaftaran</div>
              <small>
                {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }} s/d
                {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0 text-dark">Pelaksanaan Kurasi</div>
              <small>
                {{ row.item.jadwal_pelaksanaan_mulai | formatDateNoTime }} s/d
                {{ row.item.jadwal_pelaksanaan_selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="jenis_kurasi" slot-scope="row">
            <b-badge :variant="`${row.item.jenis_kurasi == 1 ? 'info' : 'success'}`">{{ row.item.jenis_kurasi == 1 ? 'Tertutup' : 'Terbuka' }}</b-badge>
          </template>
          <template slot="actions" slot-scope="row">
            <!-- <b-button
              size="sm"
              variant="warning"
              :to="{name: 'event_stakeholder', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Ubah Stakeholder"
              class="mr-1"
            >
              <i class="fe fe-layers"></i>
            </b-button> -->
            <b-button
              size="sm"
              variant="info"
              :to="{name: 'kurasi_peserta', params: {kurasi: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Peserta Kurasi"
              class="mr-1"
            >
              <i class="fe fe-users"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{name: 'kurasi_edit', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              :title="$t('buttons.edit')"
              :disabled="row.item.is_validated===1"
              class="mr-1"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              v-if="row.item.can_delete && !$app.user.is_super_admin"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              :disabled="row.item.is_validated===1"
              @click.stop="row.item.is_validated!==1 ? onDelete(row.item.slug_path) : ''"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import _ from 'lodash'

export default {
  name: 'IkutSertaanKurasi',
  mixins: [table],
  data() {
    return {
      loading: false,
      modelName: 'kurasi',
      resourceRoute: 'kurasi',
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_kurasi',
          label: 'Nama Kurasi',
          sortable: true
        },
        {
          key: 'penyelenggara',
          label: 'Penyelenggara',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: false
        },
        {
          key: 'lokasi',
          label: 'Lokasi',
          sortable: true
        },
        {
          key: 'jumlah_pendamping',
          label: 'Total Verifikasi Pendamping',
          sortable: false
        },
        {
          key: 'jumlah_terdaftar',
          label: 'Total Peserta Yang Mendaftar',
          sortable: false
        },
        {
          key: 'jumlah_kasatpel_kecamatan',
          label: 'Total Peserta Validasi Kasatpel Kecamatan',
          sortable: false
        },
        {
          key: 'jumlah_sudin',
          label: 'Total Peserta Validasi Suku Dinas',
          sortable: false
        },
        {
          key: 'jumlah_dinas',
          label: 'Total Peserta Validasi Dinas',
          sortable: false
        },
        {
          key: 'jumlah_peserta',
          label: 'Jumlah Peserta belum kurasi',
          sortable: false
        },
        {
          key: 'jumlah',
          label: 'Jumlah Peserta terkurasi',
          sortable: false
        },
        // {
        //   key: 'image_banner',
        //   label: 'Banner',
        //   sortable: false
        // },
        // {
        //   key: 'penanggung_jawab',
        //   label: 'Penanggung Jawab',
        //   sortable: false
        // },
        // {
        //   key: 'kasi_dinas',
        //   label: 'Kasi Dinas',
        //   sortable: false
        // },
        // {
        //   key: 'pendamping_dinas',
        //   label: 'Pendamping Dinas',
        //   sortable: false
        // },
        {
          key: 'jenis_kurasi',
          label: 'Jenis Kurasi',
          sortable: false
        },
      ],
      actions: null,
      selectedFilter: 'Pilih Filter',
      filters: [
        {
          value: null,
          text: 'Semua'
        },
        {
          value: 'berjalan',
          text: 'Berjalan'
        },
        {
          value: 'selesai',
          text: 'Selesai'
        }
      ]
    }
  },
  methods: {
    mapPendamping(data){
      let pendamping = _.map(data, function(el){
        return el.nama+' ('+el.idphl+')'
      })
      return pendamping.join()
    },
    setFilter(item) {
      this.selectedFilter = item
      this.onContextChanged();
    },
  }
}
</script>

<style scoped>
  .card .card {
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    -webkit-box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    margin: 0;
  }

  .card .card .card-body{
    padding: 0.75rem 0.75rem;
  }
  .b-radius {
    border-radius: 1rem;
  }
  .btn, .btn:hover {
    color: white !important;
  }
  .people-label {
    font-size: .7rem;
    font-weight: bold;
  }
  .skpd-small {
    font-size: .66rem;
  }
</style>
<style lang="scss">
  .collapse-pendamping {
    .list-group-item {
      padding: .4rem .5rem;
    }
  }
</style>
