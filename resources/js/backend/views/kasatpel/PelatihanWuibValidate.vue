<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card overlay-auto>
      <template slot="header">
        <h3 class="card-title">Validasi Pelatihan Wuib</h3>
        <div class="card-options">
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
        search-route="admin.pelatihan-wuib.search-pelatihan"
        delete-route="admin.facility.destroyPengumuman"
        action-route="admin.event.batch_action"
        :args-route="{ kode_skpd: $app.user.profil.kode_skpd }"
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
          <template slot="barang" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jenis Usaha
              </div>
              <small>
                {{ row.item.jenis_usaha_detail != null ? row.item.jenis_usaha_detail.nama : '' }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">
                Jenis Barang
              </div>
              <small>
                {{ row.item.jenis_barang }}
              </small>
            </div>
            <h6
              v-b-toggle="'collapse-barang-' + row.item.slug_path"
              style="cursor: pointer"
            >
              <b-badge variant="light">
                Lihat Detail <i class="fe fe-chevron-down"></i>
              </b-badge>
            </h6>
            <b-collapse
              :id="`collapse-barang-${row.item.slug_path}`"
              class="collapse-barang mt-2"
            >
              <b-list-group>
                <b-list-group-item style="border: transparent">
                  <div class="font-weight-bold small mb-0 text-dark">
                    Jenis Barang
                  </div>
                  <small>
                    {{ row.item.nama_barang_detail != null ? row.item.nama_barang_detail.nama_barang : '' }}
                  </small>
                </b-list-group-item>
              </b-list-group>
            </b-collapse>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pendaftaran
              </div>
              <small>
                {{ row.item.tanggal_mulai_pendaftaran | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pendaftaran | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="status" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Pendaftaran
              </div>
              <b-badge variant="info">
                {{ row.item.status }}
              </b-badge>
            </div>
          </template>
          <template slot="penanggung_jawab" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Nama</div>
              <small>
                {{ row.item.penanggung_jawab }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">Ponsel</div>
              <small>
                {{ row.item.ponsel_pj }}
              </small>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              @click="formAngkatan(row.item.slug_path)"
              variant="info"
              class="mr-1"
              size="sm"
              v-b-tooltip.hover
              title="List Pelatihan Angkatan"
            >
              <i class="fe fe-list"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal v-model="showAngkatan" size="xl" hide-footer>
        <modal-angkatan :slug-path="slugPath"></modal-angkatan>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
export default {
  name: 'PelatihanWuibValidate',
  components: {
    modalAngkatan: () =>
      import('@/backend/views/kasatpel/_partWuib/modalAngkatan')
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      showAngkatan: false,
      slugPath: null,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'barang',
          label: 'Barang',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'kuota_peserta',
          label: 'Kuota Peserta',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          sortable: true,
          thStyle: 'width: 15%'
        }
      ]
    }
  },
  methods: {
    formAngkatan(data) {
      this.showAngkatan = true
      this.slugPath = data
    }
  }
}
</script>
