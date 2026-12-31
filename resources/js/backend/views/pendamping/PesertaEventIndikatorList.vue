<template>
  <div>
    <b-card no-body class="m-0">
      <template slot="header">
        <h3 class="card-title px-0">
          Pengaturan Indikator Peserta Event - {{ pemasaran.nama_event }}
        </h3>
        <div class="card-options">
          <b-button
            size="sm"
            class="btn-pill btn-youtube mr-3"
            v-b-tooltip.hover
            title="Refresh Data"
            @click="reloadData()"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
          <b-button
            size="sm"
            class="btn-pill btn-youtube mr-1"
            v-b-tooltip.hover
            title="Close Daftar Peserta"
            @click="$emit('cancelled', true)"
          >
            <i class="fe fe-x"></i>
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
          <b-card bg-variant="danger" no-body class="m-0">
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
            <span>{{
              row.index + 1 + (pagination.page - 1) * pagination.perPage
            }}</span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.peserta.photo" width="96"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <h5>
              {{ row.item.nama }}
            </h5>
          </template>
          <template slot="alamat" slot-scope="row">
            <span> {{ row.item.alamat }} </span>
          </template>
          <template slot="terdaftar_pkt" slot-scope="row">
            <b-badge
              pill
              :variant="row.item.terdaftar_pkt == '1' ? 'success' : 'danger'"
              class="p-2 shadow"
            >
              {{ row.item.terdaftar_pkt == '1' ? 'Terdaftar' : 'Tidak' }}
            </b-badge>
          </template>
          <template slot="validasi" slot-scope="row">
            <b-badge
              v-if="row.item.indicator == null"
              pill
              :class="{
                'p-2': true,
                'btn-bitbucket': true,
                shadow: true
              }"
            >
              Belum Input
            </b-badge>
            <div v-else>
              <b-badge
                v-if="row.item.indicator.is_validated == '1'"
                pill
                variant="success"
                class="p-2 shadow"
              >
                Tervalidasi
              </b-badge>
              <b-badge
                v-if="row.item.indicator.is_validated == '0'"
                pill
                variant="danger"
                class="p-2 shadow"
              >
                Ditolak
              </b-badge>
              <b-badge
                v-if="row.item.indicator.is_validated == null"
                pill
                variant="dark"
                class="p-2 shadow"
              >
                Belum Divalidasi
              </b-badge>
            </div>
          </template>
          <template slot="created_at" slot-scope="row">
            <span> {{ row.item.created_at }} </span>
          </template>
          <template slot="actions" slot-scope="row">
            <!-- <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover.top="'Validasi Indikator Event'"
              @click.stop="validasiIndikator(row.item)"
            >
              <i class="fe fe-check-circle"></i>
            </b-button> -->
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover.top="'Input Indikator Event'"
              @click.stop="inputIndikator(row.item)"
            >
              <i class="fe fe-edit"></i>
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
      title="Event Indikator Peserta"
      size="lg"
      hide-header
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
      v-model="showEventIndikatorForm"
    >
      <event-indikator-form
        :key="showEventIndikatorKey"
        :peserta="selectedPeserta"
        @cancelled="closeEventIndikatorForm"
        @submitted="submitedEventIndikatorForm"
      ></event-indikator-form>
    </b-modal>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pemasaranpeserta')

export default {
  name: 'PesertaPemasaranIndikatorList',
  components: {
    EventIndikatorForm: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './EventPesertaIndikatorForm'
      )
  },
  props: {
    pemasaran: {
      //event pemasaran
      type: Object,
      default: () => {},
      required: true
    }
  },
  data() {
    return {
      stacked: false,
      searchText: '',
      showEventIndikatorForm: false,
      showEventIndikatorKey: 0,
      selectedPeserta: {},
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'validasi',
          label: 'Validasi',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'nik',
          label: 'NIK',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'alamat',
          label: 'Alamat Domisili',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'terdaftar_pkt',
          label: 'Terdaftar PKT',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Mendaftar',
          class: 'text-center',
          sortable: true
        }
      ]
    }
  },
  computed: {
    ...appStore.mapGetters({
      getStackedStatus: 'getStackedView'
    }),
    ...pemasaranStore.mapState({
      // dataItems: 'items' ,
      dataItems(state) {
        return state['items' + this.pemasaran.slug_path]
      },
      loading: 'loading',
      loadingSimpan: 'loadingSimpan',
      pagination(state) {
        return state['pagination' + this.pemasaran.slug_path]
      }
      // pagination: 'pagination'
    }),
    ...pemasaranStore.mapGetters({
      getItems: 'getItems',
      getPagination: 'getPagination'
    })
  },
  created() {
    //jika masih kosong ambil data dari server
    if (_.isEmpty(this.dataItems)) this.reloadData()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pemasaranStore.mapActions({
      getDataList: 'queryItems',
      addPeserta: 'addPeserta',
      indikatorPeserta: 'indikatorPeserta',
      hapusPeserta: 'deletePeserta'
    }),
    ...pemasaranStore.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),
    getAlamat(item) {
      let alamat = item.alamat + ' RT ' + item.no_rt + ' RW ' + item.no_rw
      if (item.domisili_ktp) {
        alamat +=
          ', Kel. ' +
          item.kelurahan +
          ', Kec. ' +
          item.kecamatan +
          ', ' +
          item.kabupaten +
          ' ' +
          _.defaultTo(item.kode_pos, '')
      } else {
        alamat =
          item.domisili_alamat +
          ' RT ' +
          item.domisili_rt +
          ' RW ' +
          item.domisili_rw +
          ', Kel. ' +
          item.domisili_kelurahan +
          ', Kec. ' +
          item.domisili_kecamatan +
          ', ' +
          item.domisili_kabupaten +
          ', ' +
          item.domisili_provinsi +
          ' ' +
          _.defaultTo(item.domisili_kodepos, '')
      }
      return alamat
    },
    gantiPage(item) {
      this.setPage({ payload: item, model: this.pemasaran.slug_path })
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        model: this.pemasaran.slug_path,
        skpd_id: _.get(this.$app, 'user.profil.skpd.id'),
        search: this.searchText
      })
    },
    searchData() {
      this.reloadData()
    },
    closeEventIndikatorForm() {
      this.showEventIndikatorForm = false
    },
    submitedEventIndikatorForm() {
      this.showEventIndikatorForm = false
      this.reloadData()
    },
    validasiIndikator(item) {
      //buka form validasi indikator
    },
    inputIndikator(item) {
      //buka form input indikator
      this.selectedPeserta = item
      this.showEventIndikatorKey += 1
      this.showEventIndikatorForm = true
    }
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
