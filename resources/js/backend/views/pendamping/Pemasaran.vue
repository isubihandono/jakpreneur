<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Event Pemasaran
        </h3>
        <div class="card-options">
          <!-- <b-button
            size="sm"
            class="btn-pill btn-youtube mr-1"
            v-b-tooltip.hover
            title="Input Data"
            @click="inputData()"
          >
            <i class="fe fe-plus"></i>
          </b-button> -->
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
          <template slot="kuota" slot-scope="row">
            <!-- {{ row.item }} -->
            {{ row.item.kuota_tenan_terpakai }}
          </template>
          <template slot="jumlah_peserta" slot-scope="row">
            {{ row.item.jumlah_peserta_event }}
          </template>
          <template slot="jumlah_peserta_lolos" slot-scope="row">
            {{ row.item.jumlah_peserta_lolos }}
          </template>
          <template slot="lokasi" slot-scope="row">
            {{ row.item.lokasi }}
          </template>
          <template slot="nama" slot-scope="row">
            <h5>
              {{ row.item.nama_event }}
            </h5>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2" v-if="row.item.pendaftaran_mulai">
              <div class="font-weight-bold small mb-0">Pendaftaran</div>
              <small>
                {{ row.item.pendaftaran_mulai | formatDateNoTime }} s/d
                {{ row.item.pendaftaran_selesai | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Pelaksanaan Event</div>
              <small>
                {{ row.item.jadwal_pelaksanaan_mulai | formatDateNoTime }} s/d
                {{ row.item.jadwal_pelaksanaan_selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="penyelenggara" slot-scope="row">
            <div class="small font-weight-bold">
              {{ row.item.penyelenggara_detail ? row.item.penyelenggara_detail.nama : row.item.nama_penyelenggara }}
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="info"
              v-b-tooltip.hover.top="'Pengaturan Peserta Event'"
              @click.stop="tampilkanPesertaEventList(row.item)"
            >
              <i class="fe fe-users"></i>
            </b-button>
            <!-- <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover.top="'Indikator Peserta'"
              @click.stop="tampilkanPesertaEventIndikatorList(row.item)"
            >
              <i class="fe fe-box"></i>
            </b-button> -->
            <b-button
              :disabled="!row.item.can_input_indikator == !row.item.is_tugas"
              size="sm"
              :variant="row.item.can_input_indikator || row.item.is_tugas ? 'primary' : 'secondary'"
              v-b-tooltip.hover.top="'Indikator Event'"
              @click.stop="row.item.can_input_indikator || row.item.is_tugas ? inputEventIndikator(row.item) : null"
            >
              <i class="fe fe-target"></i>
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
      title="Event Indikator"
      size="lg"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
      v-model="showEventIndikatorForm"
    >
      <div class="p-4 pt-5">
        <event-indikator-form
          :key="showEventIndikatorKey"
          :slug="selectedEvent.slug_path"
        ></event-indikator-form>
      </div>
    </b-modal>
    <b-modal
      size="xl"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Daftar Peserta Pendampingan"
      v-model="showPesertaList"
      content-class="shadow p-0"
    >
      <peserta-event-list
        :key="showPesertaKey"
        :pemasaran="selectedEvent"
        @cancelled="closePesertaList"
      ></peserta-event-list>
    </b-modal>
    <b-modal
      size="xl"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Daftar Indikator Event Peserta"
      v-model="showPesertaIndikatorList"
      content-class="shadow p-0"
    >
      <peserta-event-indikator-list
        :key="'indikator' + showPesertaIndikatorKey"
        :pemasaran="selectedEvent"
        @cancelled="closePesertaIndikatorList"
      ></peserta-event-indikator-list>
    </b-modal>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pemasaran')

export default {
  name: 'ManagePemasaran',
  components: {
    PesertaEventList: () =>
      import(/* webpackChunkName: "backend-pendamping" */ './PesertaEventList'),
    PesertaEventIndikatorList: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './PesertaEventIndikatorList'
      ),
    EventIndikatorForm: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ '../event/EventIndikator'
      )
  },
  data() {
    return {
      stacked: false,
      selectedEvent: {},
      selectedPeriode: new Date().getFullYear(),
      showEventIndikatorForm: false,
      showEventIndikatorKey: 0,
      showPesertaList: false,
      showPesertaKey: 0,
      showPesertaIndikatorList: false,
      showPesertaIndikatorKey: 0,
      searchText: '',
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Event',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kuota',
          label: 'Kuota Peserta',
          class: 'text-left text-wrap',
          sortable: true
        },
        {
          key: 'jumlah_peserta',
          label: 'Peserta Terdaftar',
          class: 'text-left text-wrap',
          sortable: true
        },
        {
          key: 'jumlah_peserta_lolos',
          label: 'Peserta Lolos',
          class: 'text-left text-wrap',
          sortable: true
        },
        {
          key: 'jadwal',
          label: 'Jadwal',
          class: 'text-left nowrap',
          sortable: true
        },
        {
          key: 'penyelenggara',
          label: 'Penyelenggara',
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
    ...pemasaranStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      periode: 'periode',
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
    ...pemasaranStore.mapActions({
      getDataList: 'queryItems',
      hapusData: 'delete'
    }),
    ...pemasaranStore.mapMutations({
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
    inputEventIndikator(item) {
      //popup dialog input event indikator
      this.selectedEvent = item
      this.showEventIndikatorKey += 1
      this.showEventIndikatorForm = true
    },
    tampilkanPesertaEventList(item) {
      //tampilkan popup daftar absensi peserta pemasaran
      this.selectedEvent = item
      this.showPesertaKey = item.id
      this.showPesertaList = true
    },
    tampilkanPesertaEventIndikatorList(item) {
      //tampilkan popup daftar peserta pemasaran
      this.selectedEvent = item
      this.showPesertaIndikatorKey = item.id
      this.showPesertaIndikatorList = true
    },
    closePesertaList() {
      this.showPesertaList = false
    },
    closePesertaIndikatorList() {
      this.showPesertaIndikatorList = false
    },
    // async deleteData(item) {
    //   const { value: accept } = await this.$app.swal({
    //     text: 'Anda akan menghapus jadwal pemasaran "' + item.nama + '"',
    //     // type: 'warning',
    //     title:
    //       'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
    //     width: 500,
    //     imageUrl: 'https://image.flaticon.com/icons/svg/3014/3014246.svg',
    //     imageWidth: '128',
    //     imageHeight: '128',
    //     showCancelButton: true,
    //     cancelButtonText: 'Batal',
    //     confirmButtonColor: '#DB4437',
    //     confirmButtonText: 'Ya! Hapus.'
    //   })

    //   if (accept) {
    //     //mendaftar pelatihan tersebut
    //     const model = {
    //       slug_path: item.slug_path
    //     }
    //     this.hapusData(model).then(response => {
    //       if (!response.status) {
    //         this.$app.errorAlert(_.get(response, 'message'))
    //       } else {
    //         this.$app.noty.success(_.get(response, 'message'))
    //       }
    //     })
    //   }
    // }
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
