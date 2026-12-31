<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Event</h3>
        <div class="card-options">
          <b-button
            v-if="this.$app.user.is_admin_skpd"
            :to="{name: 'event_create'}"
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
        search-route="admin.event.search"
        delete-route="admin.event.destroy"
        action-route="admin.event.batch_action"
        :args-route="{status: selectedFilter ? selectedFilter.value : null}"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
        :selected.sync="selected"
      >
        <template slot>
          <div no-gutters class="d-flex justify-content-end align-items-center mt-n3 mb-3">
            <b-dropdown
              size="md"
              id="dropdown-right"
              right
              pill
              variant="outline-muted"
              class="mb-2"
            >
              <template slot="text">
                <span class="small pl-1 pr-3"><i class="fe fe-filter"></i>
                  {{ selectedFilter ? (selectedFilter.value ? selectedFilter.text : 'Filter') : null }}
                </span>
              </template>
              <template v-for="(filter, idx) in filters">
                <b-dropdown-item :active="filter == selectedFilter" :key="idx" @click="setFilter(filter)">{{ filter.text }}</b-dropdown-item>
              </template>
            </b-dropdown>
          </div>
        </template>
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
          sort-by="ref_events.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope="data">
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
                <!-- {{ row.item.jenis_pemasaran_id.nama == 'Event Umum' ? 'Event Umum' : 'Event Terbatas' }} -->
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
          <template slot="pembiayaan" slot-scope="row">
            {{ row.item.pembiayaan | uppercase }}
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            <small>
              {{ row.item.penyelenggara_detail ? row.item.penyelenggara_detail.nama : row.item.nama_penyelenggara }}
            </small>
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
            <div class="mb-2" v-if="row.item.pendaftaran_mulai">
              <div class="font-weight-bold small mb-0 text-dark">Pendaftaran</div>
              <small>
                {{ row.item.pendaftaran_mulai | formatDateNoTime }} s/d
                {{ row.item.pendaftaran_selesai | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0 text-dark">Pelaksanaan Event</div>
              <small>
                {{ row.item.jadwal_pelaksanaan_mulai | formatDateNoTime }} s/d
                {{ row.item.jadwal_pelaksanaan_selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="dibuat" slot-scope="row">
            {{ row.item.nama_admin }}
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
              :to="{name: 'event_peserta', params: {id: row.item.slug_path}}"
              v-b-tooltip.hover
              title="Peserta Event"
              class="mr-1"
            >
              <i class="fe fe-users"></i>
            </b-button>
            <b-button
              v-if="row.item.can_edit && !$app.user.is_super_admin"
              size="sm"
              variant="primary"
              :to="{name: 'event_edit', params: {id: row.item.slug_path}}"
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
import table from '../../mixins/table'
import moment from 'moment'
import _ from 'lodash'

export default {
  name: 'Event',
  filters: {
    uppercase: function (value) {
      if (!value) return ''
      value = value.toString()
      return value.toUpperCase()
    }
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      modelName: 'event',
      resourceRoute: 'event',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_event',
          label: 'Nama Event',
          sortable: true
        },
        {
          key: 'nama_penyelenggara',
          label: 'Penyelenggara',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          sortable: true
        },
        {
          key: 'dibuat',
          label: 'Dibuat Oleh',
          sortable: true
        },
        {
          key: 'lokasi',
          label: 'Lokasi Event',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status Event',
          sortable: false
        },
        {
          key: 'image_banner',
          label: 'Banner',
          sortable: false
        },
        {
          key: 'jumlah_tenan',
          label: 'Jumlah Tenan',
          sortable: false
        },
        {
          key: 'sisa_tenan',
          label: 'Sisa Tenan',
          sortable: false
        },
        {
          key: 'pembiayaan',
          label: 'Pembiayaan',
          sortable: false
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          sortable: false
        },
        {
          key: 'kasatpel',
          label: 'Kasatpel',
          sortable: false
        },
        {
          key: 'pendamping',
          label: 'Pendamping',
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
  watch: {
    checkPenyelenggara: function(){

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
