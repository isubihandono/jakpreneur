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
        <h3 class="card-title">Daftar Peserta Pelatihan Wuib Final</h3>
      </template>
      
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.pelatihan-wuib-pendamping.monitoring-peserta"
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
          <template slot="berita_acara" slot-scope="row">
            <span><i
                  ><a
                    href="https://drive.google.com/file/d/1QFbcV7sQpL0gilUh0DH98XLZ7AR80pRS/view?usp=drive_link"
                    target="_blank"
                    >Download disini</a
                  ></i
                ></span>
          </template>
          <template slot="spesifikasi" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jenis Usaha
              </div>
              <small>
                {{ row.item.nama_usaha }}
              </small>
            </div>

            <!-- <b-list-group>
              <b-list-group-item style="border: transparent">
                <div class="font-weight-bold small mb-0 text-dark">
                  Jenis Barang
                </div>
                <small>
                  <template
                    v-for="(result, key) in row.item.detail_nama_barang"
                  >
                    {{ result.nama_barang }}
                  </template>
                </small>
              </b-list-group-item>
            </b-list-group> -->
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="monitoring"
              class="mr-1"
              @click="showMonitoring(row.item)"
              ><i class="fe fe-list"></i
            ></b-button>
            <b-button
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Lihat Detail"
              class="mr-1"
              ><i class="fe fe-eye"></i
            ></b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-if="modalMonitoring"
        centered
        hide-footer
        v-model="modalMonitoring"
        size="xl"
        :title="`Input Monitoring -${slugPelatihan.nama_angkatan}`"
      >
        <modal-monitoring :slug="slugPelatihan"></modal-monitoring>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'
let URL = window.URL || window.webkitURL
export default {
  name: 'MonitoringPeserta',
  components: {
    modalMonitoring: () =>
      import('@/backend/views/pendamping/_partWuib/modalMonitoring.vue')
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      modalMonitoring: false,
      slugPelatihan: null,
      itemsData: [],
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_angkatan',
          label: 'Nama Pelatihan Angkatan',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'spesifikasi',
          label: 'Spesifikasi',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'nik',
          label: 'Nik Peserta',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'nama_peserta',
          label: 'Nama Peserta',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'is_gelombang',
          label: 'Gelombang',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'berita_acara',
          label: 'Format Berita Acara',
          sortable: true,
          thStyle: 'width: 20%'
        }
      ],
      fields1: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'kode_bantuan_usaha',
          label: 'Kode Barang',
          sortable: true,
          thStyle: 'width: 10%'
        },
        {
          key: 'nama_barang',
          label: 'Nama Barang',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'jenis_barang',
          label: 'Jenis Barang',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'nama_paket',
          label: 'Nama Paket',
          sortable: true,
          thStyle: 'width: 20%'
        }
      ],
      pertanyaan: [
        { val: 'pertanyaan1', txt: 'Apakah pelaku usaha aktif berproduksi' },
        {
          val: 'pertanyaan2',
          txt:
            'Bagaimana kondisi sarana dan prasarana produksi yang diberikan ?'
        },
        {
          val: 'pertanyaan3',
          txt:
            'Apakah pelaku usaha menggunakan sarana dan prasarana produk untuk keperluan usaha?'
        },
        {
          val: 'pertanyaan4',
          txt:
            'Bagaimana kondisi sarana dan prasarana produksi yang diberikan ?'
        }
      ]
    }
  },
  methods: {
    showMonitoring(data) {
      this.modalMonitoring = true
      this.slugPelatihan = data
    }
  }
}
</script>

<style></style>
