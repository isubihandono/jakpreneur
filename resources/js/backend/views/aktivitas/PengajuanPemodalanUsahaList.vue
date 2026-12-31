<template>
  <div>
    <b-card class="p-3">
      <template slot="header">
        <h3 class="card-title">Pengajuan Pemodalan</h3>
        <div class="card-options">
          <!-- <b-button
            variant="primary"
            class="text-uppercase mr-1 shadow"
            v-b-tooltip.hover
            title="Info"
            pill
            @click="showDetail = !showDetail"
          >
            <i class="fe fe-info"></i>
          </b-button> -->
          <!-- <b-button
            :to="{name: 'pemodalan_usaha_create', params: {pks: pks}}"
            variant="secondary"
            class="text-uppercase mr-1 shadow"
            v-b-tooltip.hover
            title="Input Pemodalan"
            pill
          >
            <i class="fe fe-plus-circle"></i> Input Pemodalan
          </b-button> -->
          <b-button
            :to="{name: 'pengajuan_pemodalan_usaha_create', params: {pks: pks}}"
            class="text-uppercase mr-1 btn-youtube shadow"
            v-b-tooltip.hover
            title="Ajukan Pemodalan"
            size="sm"
            pill
          >
            <i class="fe fe-plus-circle"></i> Ajukan Pemodalan
          </b-button>
          <b-button
            class="shadow modal-details btn-youtube"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
            size="sm"
            pill
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <div class="card-body">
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
          :items="dataItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ row.index + 1 }}</span>
          </template>
          <template slot="nama" slot-scope="row">
            <h6>{{ row.item.peserta.nama }}</h6>
            <p class="m-0">NIK: {{ row.item.peserta.nik }}</p>
            <p class="m-0">Alamat: {{ row.item.peserta.alamat }}</p>
          </template>
          <template slot="jangka_waktu" slot-scope="row">
            {{ row.item.tenor_pengajuan }} Bulan
          </template>
          <template slot="asal_modal" slot-scope="row">
            <p>{{ row.item.investor }}</p>
            <p>{{ row.item.nomor_pengajuan }}</p>
          </template>
          <template slot="nilai_modal" slot-scope="row">
            {{ formatRupiah(row.item.nominal_pengajuan) }}
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              pill
              :class="{
                'p-2': true,
                shadow: true
              }"
            >
              {{ row.item.statusPemodalan.label }} ({{ row.item.statusPemodalan.status }})
            </b-badge>
            <br>
            <b-button
              variant="info"
              size="sm"
              v-b-tooltip.hover.top="'Cek Status'"
              class="text-uppercase mt-1 shadow"
              @click="cekStatusPengajuan(row.item)"
            >
              <template v-if="!loadingStatus">
                Cek Status
              </template>
              <template v-else>
                Proses...
              </template>
            </b-button>
          </template>
          <template slot="actions" slot-scope="row">
            <div>
              <b-button
                variant="success"
                size="sm"
                v-b-tooltip.hover.top="'Detail'"
                class="text-uppercase mr-1 shadow"
                @click="showDetailPengajuan(row.item)"
              >
                <i class="fe fe-info"></i> Detail
              </b-button>
            </div>
          </template>
        </b-table>
      </div>
      <b-card-footer>
        <b-pagination
          v-if="pagination.total > pagination.perPage"
          :total-rows="pagination.total"
          :per-page="pagination.perPage"
          v-model="pagination.page"
          class="justify-content-center"
          @input="gantiPage"
        ></b-pagination>
      </b-card-footer>
    </b-card>
    <b-modal
      v-model="showDetail"
      id="modal-detail"
      hide-footer
      size="lg"
      centered
    >
      <ve-loading :active="loadingDetail" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <div v-if="loading" id="wrapper-loading">

      </div>
      <template v-if="detailPengajuan">
        <div class="row px-4 mx-4 mt-2">
          <div class="col-md-3">
            Nama
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.peserta.nama }}
          </div>
          <div class="col-md-3">
            NIK
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.peserta.nik }}
          </div>
          <div class="col-md-3">
            Email
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.peserta.email }}
          </div>
          <div class="col-md-3">
            Alamat
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.peserta.alamat }}
          </div>
          <hr>
          <div class="col-md-3">
            Cabang
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.asal_modal }}
          </div>
          <div class="col-md-3">
            Nomor Pengajuan
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.nomor_pengajuan }}
          </div>
          <div class="col-md-3">
            Nominal / Tenor Pengajuan
          </div>
          <div class="col-md-9">
            {{ formatRupiah(detailPengajuan.nominal_pengajuan) }} - {{ detailPengajuan.tenor_pengajuan }} Bulan
          </div>
          <div class="col-md-3">
            Tanggal Pengajuan
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.tanggal_pengajuan }}
          </div>
          <hr>
          <div class="col-md-12">
            <Timeline :timelines="detailPengajuan.status_pemodalan">
            </Timeline>
          </div>
        </div>
      </template>
    </b-modal>
    <b-modal
      v-model="showDetail"
      title="Indikator"
      size="md"
      hide-header
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      ok-only
      ok-title="Tutup"
      ok-variant="danger"
      centered>
      <div class="text-center">
        <div class="title-detail mt-4"><h5>DETAIL PENGAJUAN</h5></div>
        <b-img src="/assets/jakpreneur/logo-bankdki.png" style="left:-25px; position:relative"></b-img>
        <h4 class="mt-4">NOMOR PENGAJUAN 001/234/567/2020/2020</h4>
        <div class="status-pengajuan">
          <div class="item">
            <i class="fe fe-more-vertical"></i>
            STATUS : <b-badge pill variant="success">CAIR</b-badge>
          </div>
          <div class="item">
            <i class="fe fe-chevrons-right"></i>
            NOMINAL PENGAJUAN : Rp. 10.000.000,-
          </div>
          <div class="item">
            <i class="fe fe-chevrons-right"></i>
            TENOR PENGAJUAN : Rp. 10.000.000,-
          </div>
          <div class="item">
            <i class="fe fe-calendar"></i>
            TANGGAL PENCAIRAN : 13 Desember 2019
          </div>
          <div class="item">
            <i class="fe fe-chevrons-left"></i>
            NOMINAL APPROVAL : Rp. 10.000.000,-
          </div>
          <div class="item">
            <i class="fe fe-chevrons-left"></i>
            TENOR APPROVAL : Rp. 10.000.000,-
          </div>
          <div class="item">
            <i class="fe fe-info"></i>
            KETERANGAN : Mantap gan
          </div>
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'PengajuanPemodalanUsahaList',
  mixins: [table],
  props: {
    pks: {
      //peserta kelompok sasaran id in format slug_path
      type: String,
      default: null
    }
  },
  data() {
    return {
      modelName: 'pemodalan_usaha',
      resourceRoute: 'pemodalan-usaha-integrasi',
      showDetail: false,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'no', label: '#', class: 'text-right' },
        {
          key: 'nomor_pengajuan',
          label: 'Nomor Pengajuan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tanggal_pengajuan',
          label: 'Tanggal Pengajuan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'lembaga_pemodal',
          label: 'Lembaga Pemodal',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'nominal_pengajuan',
          label: 'Nominal Pengajuan',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'nominal_approval',
          label: 'Nominal Approval',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: false
        }
      ],
      actions: null
      // actions: {
      //   destroy: 'Hapus Data'
      // }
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

.card .card .card-body {
  padding: 0.75rem 0.75rem;
}
</style>
<style lang="scss">
.modal-footer {
  border-top: none;
}
.status-pengajuan {
  .item{
    padding-top: calc(0.475rem + 1px);
    padding-bottom: calc(0.475rem + 1px);
    margin-bottom: 0;
    font-size: inherit;
    line-height: 1.5;
    i {
      margin-right: .3rem;
    }
  }
}
</style>
