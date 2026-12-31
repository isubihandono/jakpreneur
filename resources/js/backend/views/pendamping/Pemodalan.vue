<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Pemodalan Peserta Jakpreneur
        </h3>
        <div class="card-options">
          <b-button
            size="sm"
            class="btn-pill btn-youtube"
            v-b-tooltip.hover
            title="Refresh Data"
            @click="reloadData()"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-card-body class="p-0">
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <b-navbar toggleable="sm" type="light" variant="white">
          <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>

          <b-collapse id="nav-collapse" is-nav>
            <b-navbar-nav>
              <b-nav-item-dropdown :text="'Periode: ' + selectedPeriode" left>
                <b-dropdown-item
                  v-for="th in tahuns"
                  :key="th"
                  @click="pilihPeriode(th)"
                >
                  {{ th }}
                </b-dropdown-item>
              </b-nav-item-dropdown>
            </b-navbar-nav>
            <!-- Right aligned nav items -->
            <b-navbar-nav class="ml-auto">
              <b-nav-form @submit.prevent>
                <b-form-input
                  size="sm"
                  class="mr-sm-2"
                  placeholder="Search"
                  v-model="searchText"
                  @keyup.enter="searchData"
                ></b-form-input>
                <b-button
                  size="sm"
                  class="my-2 my-sm-0 btn-google"
                  @click.stop="searchData"
                >
                  Search
                </b-button>
              </b-nav-form>
            </b-navbar-nav>
          </b-collapse>
        </b-navbar>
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
          <!-- <template slot="asal_modal" slot-scope="row">
            <p>{{ row.item.investor }}</p>
            <p>{{ row.item.nomor_pengajuan }}</p>
          </template> -->
          <!-- <template slot="nilai_modal" slot-scope="row">
            {{ formatRupiah(row.item.nominal_pengajuan) }}
          </template> -->
          <!-- <template slot="status" slot-scope="row">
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
          </template> -->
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
      </b-card-body>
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
      <ve-loading
        :active="loadingDetail"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <div v-if="loading" id="wrapper-loading"></div>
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
          <hr />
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
            {{ formatRupiah(detailPengajuan.nominal_pengajuan) }} -
            {{ detailPengajuan.tenor_pengajuan }} Bulan
          </div>
          <div class="col-md-3">
            Tanggal Pengajuan
          </div>
          <div class="col-md-9">
            {{ detailPengajuan.tanggal_pengajuan }}
          </div>
          <hr />
          <div class="col-md-12">
            <Timeline :timelines="detailPengajuan.status_pemodalan"> </Timeline>
          </div>
        </div>
      </template>
    </b-modal>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pemodalanStore = createNamespacedHelpers('pemodalan')
import Timeline from '../../components/Timeline'
export default {
  name: 'ManagePemodalan',
  components: { Timeline },
  data() {
    return {
      stacked: false,
      inputFormKey: 0,
      selectedItem: {},
      selectedPeriode: new Date().getFullYear(),
      isNew: false,
      showInputForm: false,
      showPesertaList: false,
      showPesertaKey: 0,
      showAbsensiPesertaList: false,
      showAbsensiPesertaKey: 0,
      selectedPendampingan: {},
      searchText: '',
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: '#', sortable: false },

        {
          key: 'nama',
          label: 'Nama Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'asal_modal',
          label: 'Asal Modal',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nilai_modal',
          label: 'Nominal',
          class: 'text-right',
          sortable: false
        },

        // {
        //   key: 'jangka_waktu',
        //   label: 'Jangka Waktu',
        //   class: 'text-left',
        //   sortable: false
        // },
        {
          key: 'created_at',
          label: 'Tanggal Pengajuan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          class: 'text-left',
          sortable: false
        }
      ],
      showDetail: false,
      detailPengajuan: null,
      loadingDetail: false,
      loadingStatus: false
    }
  },
  computed: {
    ...appStore.mapGetters({
      getStackedStatus: 'getStackedView'
    }),
    ...pemodalanStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      periode: 'periode',
      pagination: 'pagination',
      loadingValidasi: state => model => {
        return state['loadingValidasi' + model]
      }
    }),
    tahuns: () => _.range(2019, new Date().getFullYear() + 1)
  },
  watch: {
    searchText(vNew, vOld) {
      if (vNew == '') return this.searchData()
    }
  },
  created() {
    if (_.isEmpty(this.dataItems)) this.reloadData()
    this.selectedPeriode = this.periode
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pemodalanStore.mapActions({
      getDataList: 'queryItems',
      validasiInput: 'validasiInput'
    }),
    ...pemodalanStore.mapMutations({
      setPage: 'setPage',
      setPeriode: 'setPeriode',
      setPerPage: 'setItemsPerPage'
    }),
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    pilihPeriode(tahun) {
      this.selectedPeriode = tahun
      this.setPeriode(tahun)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        skpd: _.get(this.$app.user, 'profil.skpd.id'),
        tahun: this.selectedPeriode
      })
    },
    searchData() {
      this.setPage(1)
      this.reloadData()
    },
    async showDetailPengajuan(item) {
      const param = {
        id: item.id
      }
      this.showDetail = true
      try {
        this.loadingDetail = true
        let url = `/api/pemodalan/get-status?id=${item.id}`
        let { data } = await this.$http.get(url)
        if (data.status) {
          this.detailPengajuan = data.data
        }
        this.loadingDetail = false
      } catch (error) {
        this.loadingDetail = false
        this.showDetail = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    async cekStatusPengajuan(item) {
      const param = {
        id: item.id
      }
      try {
        this.loadingStatus = true
        let url = `/api/pemodalan/update-status`
        let { data } = await this.$http.post(url, param)
        if (data.status) {
          this.reloadData()
        }
        this.loadingStatus = false
      } catch (error) {
        this.loadingStatus = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    formatRupiah(angka, prefix) {
      let number_string = angka.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi),
        separator = sisa

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if (ribuan) {
        separator = sisa ? '.' : ''
        rupiah += separator + ribuan.join('.')
      }

      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah
      return prefix == undefined
        ? `Rp. ${rupiah}`
        : rupiah
        ? `Rp. ${rupiah}`
        : ``
    }
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
#wrapper-loading {
  height: 300px;
}
</style>
