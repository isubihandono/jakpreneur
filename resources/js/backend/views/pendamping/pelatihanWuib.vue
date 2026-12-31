<template>
  <!-- 13 JULY 2023 -->
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Wuib </h3>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pelatihan-wuib-pendamping.index"
        delete-route="admin.facility.destroyPengumuman"
        action-route="admin.event.batch_action"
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
          sort-by="ref_fasilitas_wuib.created_at"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <span class="font-weight-bold">
              {{ row.item.nama_pelatihan }}
            </span>
          </template>
          <template slot="spesifikasi" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jenis Usaha
              </div>
              <small>
                {{ row.item.jenis_usaha_detail.nama }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">
                Jenis Barang
              </div>
              <small>
                {{ row.item.jenis_barang }}
              </small>
            </div>
            <h6
              v-b-toggle="'collapse-spesifikasi-' + row.item.slug_path"
              style="cursor: pointer"
            >
              <b-badge variant="light">
                Lihat Detail <i class="fe fe-chevron-down"></i>
              </b-badge>
            </h6>
            <b-collapse
              v-if="row.item.nama_barang_detail"
              :id="`collapse-spesifikasi-${row.item.slug_path}`"
              class="collapse-spesifikasi mt-2"
            >
              <b-list-group>
                <b-list-group-item style="border: transparent">
                  <div class="font-weight-bold small mb-0 text-dark">
                    Jenis Barang
                  </div>
                  <small>
                    {{ row.item.nama_barang_detail.nama_barang }}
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
          <template slot="image_banner" slot-scope="row">
            <b-img :src="row.item.thumbnail_image_path" fluid></b-img>
          </template>
          <template slot="dibuat" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">Nama</div>
              <small>
                {{ row.item.nama_admin }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">Tanggal</div>
              <small>
                {{ row.item.created_at }}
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
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Lihat Pelatihan Angkatan Wuib"
              class="mr-1"
              @click="showAngkatan(row.item)"
            ><i class="fe fe-list"></i
            ></b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-if="modalAngkatan"
        v-model="modalAngkatan"
        hide-footer
        size="xl"
      >
        <modal-angkatan :slug-pelatihan="slugPelatihan"></modal-angkatan>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'PendampingWuib',
  components: {
    modalAngkatan: () =>
      import('@/backend/views/pendamping/_partWuib/modalAngkatan.vue')
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      modalAngkatan: false,
      slugPelatihan: null,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'spesifikasi',
          label: 'Spesifikasi',
          sortable: true,
          thStyle: 'width: 15%'
        },
        {
          key: 'image_banner',
          label: 'Banner',
          sortable: false
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'status',
          label: 'Status',
          sortable: true,
          thStyle: 'width: 15%'
        },
        {
          key: 'kuota_peserta',
          label: 'Kuota',
          sortable: false
        },
        {
          key: 'kuota_terpakai',
          label: 'Kuota Terpakai',
          sortable: false
        },
        {
          key: 'dibuat',
          label: 'Di Buat',
          sortable: false
        }
        // {
        //   key: 'sisa_peserta',
        //   label: 'Sisa Peserta',
        //   sortable: false,
        // },
      ]
    }
  },
  methods: {
    showAngkatan(data) {
      this.modalAngkatan = true
      this.slugPelatihan = data
    }
  }
}
</script>

<style></style>
