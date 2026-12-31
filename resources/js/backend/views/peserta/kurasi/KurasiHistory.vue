<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card class="shadow-none">
      <template slot="header">
        <h3 class="card-title">Riwayat Kurasi</h3>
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
        search-route="admin.peserta-kurasi.history-produk-kurasi"
        :args-route="{peserta: $app.user.profil.slug_path}"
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
          sort-by="peserta_kurasi.created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="HEAD_checkbox" slot-scope>
            <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
          </template>
          <template slot="checkbox" slot-scope="row">
            <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
          </template>
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="produk" slot-scope="{ item }">
            <div class="d-flex">
              <b-img :src="item.produk.image" class="rounded" width="55px"></b-img>
              <div>
                <div class="produk-details px-3">
                  <div class="fs-sm">{{ item.produk.nama_produk }}</div>
                  <div class="fw-600">Rp. {{ item.produk.harga_asli | separator }}</div>
                </div>
              </div>
            </div>
          </template>
          <template slot="kurasi" slot-scope="{ item }">
            <div class="fw-600">{{ item.kurasi.nama_kurasi }}</div>
            <div class="fs-nano fw-600 mt-1">Penyelenggara</div>
            <div class="fs-sm">{{ item.kurasi.penyelenggara }}</div>
            <div class="fs-nano fw-600">Pelaksanaan</div>
            <div class="fs-sm">{{ item.kurasi.pelaksanaan }}</div>
          </template>
          <template slot="status_kurasi" slot-scope="{ item }">
            <template v-if="item.is_pendamping == 0 && item.is_kecamatan == 0 && item.is_kasudin == 0 && item.is_dinas == 0 && item.status_kurasi != 5 && item.is_batal == 0">
              <b-badge variant="info">Baru registrasi</b-badge>
            </template>
            <template v-if="item.is_pendamping == 1 && item.is_kecamatan == 0 && item.is_kasudin == 0 && item.is_dinas == 0 && item.status_kurasi != 5 && item.is_batal == 0">
              <b-badge variant="info">Baru validasi pendamping</b-badge>
            </template>
            <template v-if="item.is_pendamping == 1 && item.is_kecamatan == 1 && item.is_kasudin == 0 && item.is_dinas == 0 && item.status_kurasi != 5 && item.is_batal == 0">
              <b-badge variant="info">Baru validasi kasatpel kecamatan</b-badge>
            </template>
            <template v-if="item.is_pendamping == 1 && item.is_kecamatan == 1 && item.is_kasudin == 1 && item.is_dinas == 0 && item.status_kurasi != 5 && item.is_batal == 0">
              <b-badge variant="info">Baru validasi kepala suku dinas</b-badge>
            </template>
            <template v-if="item.is_pendamping == 1 && item.is_kecamatan == 1 && item.is_kasudin == 1 && item.is_dinas == 1 && item.status_kurasi != 5 && item.is_batal == 0">
              <b-badge variant="info">teruskan kurator</b-badge>
            </template>
            <template v-if="item.is_pendamping == 1 && item.is_kecamatan == 1 && item.is_kasudin == 1 && item.is_dinas == 1 && item.status_kurasi == 5 && item.is_batal == 0">
              <b-badge variant="info">selesai kurasi</b-badge>
            </template>
            <template v-if="item.is_pendamping == 1 && item.is_kecamatan == 1 && item.is_kasudin == 1 && item.is_dinas == 1 && item.status_kurasi == 5 && item.is_batal == 1">
              <b-badge variant="warning">tolak kurasi</b-badge>
              <b-badge pill variant="warning">{{item.catatan_batal_kurasi}}</b-badge>
            </template>
            <!-- <template v-if="item.nilai_akhir">
              <div class="fs-nano fw-600 mt-2">Nilai Akhir</div>
              <div class="fs-lg fw-600"><b-badge variant="info" pill class="px-2 py-1">{{ item.hasil_akhir }}</b-badge></div>
            </template> -->
          </template>
          <!-- <template slot="kriteria" slot-scope="{ item }">
            <div class="fs-sm">{{ item.nama_kriteria ? item.nama_kriteria : null }}</div>
          </template> -->
          <template slot="kriteria" slot-scope="{ item }">
                  <b-list-group>
                  <template v-for="(kat, key) in item.kategori_name">
                    <b-list-group-item style="border: transparent;" :key="key">
                      <h5 :key="key">
                        
                          <b-badge variant="info">{{ kat.nama }}</b-badge>
                      </h5>
                    </b-list-group-item>
                  </template>
                </b-list-group>
                </template>
          <template slot="actions" slot-scope="{ item }">
            <b-button
              size="sm"
              :variant="`${item.nilai_akhir ? 'info' : 'secondary'}`"
              @click="cetakSertifikat(item)"
              v-b-tooltip.hover
              title="Cetak Sertifikat"
              :disabled="!item.nilai_akhir"
              class="mr-1"
            >
              <i class="fe fe-award"></i>
            </b-button>
            <b-button
              size="sm"
              variant="primary"
              @click="showDetail(item)"
              v-b-tooltip.hover
              title="Detail"
              class="mr-1"
            >
              <i class="fe fe-list"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
    </b-card>

    <b-modal
      size="md"
      id="penilaian-produk-peserta"
      hide-footer
      centered
      v-model="modal.show"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <template slot="modal-title">Detail Penilaian</template>
      <detail-penilaian :selected="modal.selected"></detail-penilaian>
    </b-modal>
  </div>
</template>

<script>
import table from '@/backend/mixins/table'
import _ from 'lodash'

export default {
  name: 'KurasiHistory',
  components: {
    DetailPenilaian: () =>
      import(/* webpackChunkName: "kurasi-history" */ '@/backend/views/peserta/kurasi/DetailPenilaian'),
  },
  mixins: [table],
  data() {
    return {
      loading: false,
      modelName: 'kurasi',
      resourceRoute: 'kurasi',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap w-2' },
        { key: 'nomor', label: '#' },
        {
          key: 'produk',
          label: 'Nama Produk',
          sortable: true
        },
        {
          key: 'kurasi',
          label: 'Nama Kurasi',
          sortable: true
        },
        {
          key: 'kriteria',
          label: 'Kriteria',
          sortable: true
        },
        {
          key: 'status_kurasi',
          label: 'Status Kurasi',
          class: 'text-center',
          sortable: true
        },
      ],
      modal: {
        show: false,
        selected: null
      },
      actions: null,
    }
  },
  methods: {
    cetakSertifikat(item) {
      if(!item.nilai_akhir) return false

      return window.open(this.$app.route('admin.peserta-kurasi.cetak-produk-kurasi', {produk:item.slug_path}), '_blank');
    },
    showDetail(item) {
      let {produk, kriteria, penilaian, kurasi, tgl_kurasi, hasil_akhir} = item
      this.modal.selected = {produk, kriteria, penilaian, kurasi, tgl_kurasi, hasil_akhir}
      this.modal.show = true
    }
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
  .w-2 {
    width: 2% !important;
  }
</style>
