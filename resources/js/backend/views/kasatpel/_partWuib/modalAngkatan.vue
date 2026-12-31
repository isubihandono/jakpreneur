<template>
  <div>
    <b-card overflow-auto>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Angkatan Wuib</h3>
        <div class="card-options">
          <!-- <b-button
            @click="formAngkatan()"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="List Angkatan"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button> -->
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
        search-route="admin.pelatihan-wuib.show-angkatan"
        delete-route="admin.facility.destroyPengumuman"
        action-route="admin.event.batch_action"
        :args-route="{ slug_path: slugPath }"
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
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          :sort-desc="true"
          v-model="showedItems"
          sort-by="ref_pelatihan_wuib_angkatan.created_at"
        >
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pemberkasan
              </div>
              <small>
                {{ row.item.tanggal_mulai_pemberkasan | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pemberkasan | formatDateNoTime }}
              </small>
            </div>
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pelatihan
              </div>
              <small>
                {{ row.item.tanggal_mulai_pelatihan | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pelatihan | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="status" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Pemberkasan
              </div>
              <b-badge variant="info">
                {{ row.item.status_pemberkasan }}
              </b-badge>
            </div>
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Pelatihan</div>
              <b-badge variant="success">
                {{ row.item.status_pelatihan }}
              </b-badge>
            </div>
          </template>
          <template slot="lokasi" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Pemberkasan
              </div>
              <span>
                {{ row.item.lokasi_pemberkasan }}
              </span>
            </div>
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Pelatihan</div>
              <span>
                {{ row.item.lokasi_pelatihan }}
              </span>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="success"
              v-b-tooltip.hover
              title="Lihat Peserta Angkatan Wuib"
              class="mr-1"
              @click="showPeserta(row.item.slug_path)"
            >
              <i class="fe fe-users"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-model="modalPeserta"
        size="xl"
        hide-footer
        hide-header
        centered
      >
        <modal-list-peserta :slug="slug"></modal-list-peserta>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
let URL = window.URL || window.webkitURL

export default {
  name: 'ModalAngkatan',
  components: {
    modalListPeserta: () =>
      import('@/backend/views/kasatpel/_partWuib/modalPeserta'),
  },
  mixins: [table, form],

  props: {
    slugPath: {
      type: String,
      default: null,
    },
  },
  data() {
    return {
      loading: false,
      modalPeserta: false,
      slug: null,
      namaModal: 'pelatihan_id',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nama',
          label: 'Angkatan',
          sortable: true,
          thStyle: 'width: 20%',
        },
        {
          key: 'jadwal',
          label: 'jadwal',
          sortable: true,
          thStyle: 'width: 20%',
        },
        {
          key: 'lokasi',
          label: 'lokasi',
          sortable: true,
          thStyle: 'width: 20%',
        },
        {
          key: 'kuota',
          label: 'kuota',
          sortable: true,
        },
        {
          key: 'status',
          label: 'status',
          sortable: true,
          thStyle: 'width: 20%',
        },
      ],
    }
  },
  methods: {
    showPeserta(data, id) {
      this.modalPeserta = true
      this.slug = data
    },
  },
}
</script>

<style>
</style>
