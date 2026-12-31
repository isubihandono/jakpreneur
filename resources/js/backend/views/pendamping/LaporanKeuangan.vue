<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Laporan Keuangan Peserta Jakpreneur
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
          <template slot="periode" slot-scope="row">
            {{ row.item.bulan | namaBulan }} {{ row.item.tahun }}
          </template>
          <template slot="aset" slot-scope="row">
            {{ row.item.aset | numeral('0,0') }}
          </template>
          <template slot="kewajiban" slot-scope="row">
            {{ row.item.aset | numeral('0,0') }}
          </template>
          <template slot="laba" slot-scope="row">
            {{ row.item.aset | numeral('0,0') }}
          </template>
          <template slot="modal" slot-scope="row">
            <span> {{ row.item.modal | numeral('0,0') }} </span>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              pill
              :class="{
                'p-2': true,
                'btn-bitbucket': row.value == 'menunggu' ? true : false,
                'btn-green': row.value == 'tervalidasi' ? true : false,
                shadow: true
              }"
            >
              {{ row.item.status }}
            </b-badge>
          </template>
          <template slot="actions" slot-scope="row">
            <b-spinner
              v-if="loadingValidasi(row.item.slug_path)"
              variant="primary"
              label="danger"
            ></b-spinner>
            <div v-else>
              <b-button
                variant="success"
                size="sm"
                v-b-tooltip.hover.top="'Sudah Divalidasi'"
                class="text-uppercase mr-1 shadow"
                @click="sudahDivalidasi(row.item)"
              >
                <i class="fe fe-check"></i>
              </b-button>
              <b-button
                size="sm"
                variant="danger"
                class="text-uppercase shadow"
                v-b-tooltip.hover.top="'Belum Divalidasi'"
                @click.stop="belumDivalidasi(row.item)"
              >
                <i class="fe fe-x"></i>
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
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const laporanStore = createNamespacedHelpers('laporankeuangan')

export default {
  name: 'ManageLaporanKeuangan',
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
          key: 'status',
          label: 'Status Validasi',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'periode',
          label: 'Periode',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'aset',
          label: 'aset',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'kewajiban',
          label: 'Kewajiban/Hutang',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'modal',
          label: 'Modal',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'laba',
          label: 'Saldo Laba',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          class: 'text-left',
          sortable: true
        }
      ]
    }
  },
  computed: {
    ...appStore.mapGetters({
      getStackedStatus: 'getStackedView'
    }),
    ...laporanStore.mapState({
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
  created() {
    if (_.isEmpty(this.dataItems)) this.reloadData()
    this.selectedPeriode = this.periode
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...laporanStore.mapActions({
      getDataList: 'queryItems',
      validasiInput: 'validasiInput'
    }),
    ...laporanStore.mapMutations({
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
      this.reloadData()
    },
    sudahDivalidasi(item) {
      //validasi input laporan keuangan peserta
      const param = {
        slug_path: item.slug_path,
        status: 'tervalidasi'
      }
      this.validasiInput(param).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          // this.$app.noty.success(_.get(response, 'message'))
        }
      })
    },
    belumDivalidasi(item) {
      //validasi input
      const param = {
        slug_path: item.slug_path,
        status: 'menunggu'
      }
      this.validasiInput(param).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          // this.$app.noty.success(_.get(response, 'message'))
        }
      })
    }
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
