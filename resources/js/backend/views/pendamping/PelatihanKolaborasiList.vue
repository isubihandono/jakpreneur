<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Jadwal Pelatihan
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
        <ve-loading :active="loadingSimpan" :is-full-screen="false">
          <b-card bg-variant="danger" no-body>
            <b-card-body class="p-0">
              <b-progress class="m-3">
                <b-progress-bar variant="danger" :value="100" animated>
                  <span class="px-5 py-5 text-white">Sedang diproses...</span>
                </b-progress-bar>
              </b-progress>
            </b-card-body>
          </b-card>
        </ve-loading>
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
          <template slot="lokasi" slot-scope="row">
            {{ row.item.lokasi }}
          </template>
          <template slot="nama" slot-scope="row">
            <h5>
              {{ row.item.nama }}
            </h5>
            <b-badge pill class="p-2 btn-orange">{{ row.item.nama }}</b-badge>
          </template>
          <template slot="jadwal" slot-scope="row">
            <span>
              {{ row.item.mulai | formatDateNoTime }}
            </span>
          </template>
          <template slot="skpd" slot-scope="row">
            <h6>
              {{ row.item.skpd.nama }}
            </h6>
            <span>Berkolaborasi dengan:</span>
            <template v-for="penyelenggara in row.item.penyelenggara_detail">
              <b-badge
                pill
                variant="warning"
                :key="penyelenggara.id"
                class="mt-1 mr-1 px-2 py-1 btn-reddit"
              >
                {{ penyelenggara.nama_penyelenggara }}
              </b-badge>
            </template>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="List & Absensi Peserta"
              @click.stop="tampilkanAbsensiPeserta(row.item)"
            >
              <i class="fe fe-user-check"></i>
            </b-button>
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
      size="xl"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Daftar Peserta Pelatihan"
      v-model="showPesertaList"
      content-class="shadow p-0"
    >
      <peserta-pelatihan-kolaborasi-list
        :key="showPesertaKey"
        :pelatihan="selectedPelatihan"
        @cancelled="closePesertaList"
      ></peserta-pelatihan-kolaborasi-list>
    </b-modal>
    <b-modal
      size="xl"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Daftar Absensi Peserta Pelatihan"
      v-model="showAbsensiPesertaList"
      content-class="shadow p-0"
    >
      <absensi-peserta-pelatihan-kolaborasi-list
        :key="'absensi' + showAbsensiPesertaKey"
        :pelatihan="selectedPelatihan"
        @cancelled="closeAbsensiPesertaList"
      ></absensi-peserta-pelatihan-kolaborasi-list>
    </b-modal>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pelatihanStore = createNamespacedHelpers('pelatihankolaborasi')

export default {
  name: 'PelatihanKolaborasiList',
  components: {
    PesertaPelatihanKolaborasiList: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './PesertaPelatihanKolaborasiList'
      ),
    AbsensiPesertaPelatihanKolaborasiList: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './AbsensiPesertaPelatihanKolaborasiList'
      )
  },
  data() {
    return {
      stacked: false,
      searchText: '',
      showPesertaList: false,
      showPesertaKey: 0,
      showAbsensiPesertaList: false,
      showAbsensiPesertaKey: 0,
      selectedPelatihan: {},
      selectedPeriode: new Date().getFullYear(),
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        // { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Pelatihan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'lokasi',
          label: 'Lokasi',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'kuota',
          label: 'Kuota Peserta',
          class: 'text-center',
          sortable: false
        },
        // {
        //   key: 'sum_peserta',
        //   label: 'Jumlah Peserta',
        //   class: 'text-center',
        //   sortable: false
        // },
        {
          key: 'skpd',
          label: 'Penyelenggara',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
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
    ...pelatihanStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      periode: 'periode',
      loadingSimpan: 'loadingSimpan',
      pagination: 'pagination'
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
    ...pelatihanStore.mapActions({
      getDataList: 'queryItems',
      mendaftar: 'addPeserta',
      absensi: 'absensiPeserta',
      hapus: 'deletePeserta'
    }),
    ...pelatihanStore.mapMutations({
      setPage: 'setPage',
      setPeriode: 'setPeriode',
      setPerPage: 'setItemsPerPage'
    }),
    pilihPeriode(tahun) {
      this.selectedPeriode = tahun
      this.setPeriode(tahun)
      this.reloadData()
    },
    tampilkanAbsensiPeserta(item) {
      //tampilkan popup daftar absensi peserta pendampingan
      this.selectedPelatihan = item
      this.showAbsensiPesertaKey = item.id
      this.showAbsensiPesertaList = true
    },
    tampilkanDaftarPeserta(item) {
      //tampilkan popup daftar peserta pendampingan
      this.selectedPelatihan = item
      this.showPesertaKey = item.id
      this.showPesertaList = true
    },
    closePesertaList() {
      this.showPesertaList = false
    },
    closeAbsensiPesertaList() {
      this.showAbsensiPesertaList = false
    },
    gantiPage(item) {
      this.setPage(item)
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
    }
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
