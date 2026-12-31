<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Jadwal Pendampingan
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
                <b-dropdown-item v-for="th in tahuns" :key="th" @click="pilihPeriode(th)"> {{ th }} </b-dropdown-item>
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
            <b-badge pill class="p-2 btn-orange">{{ row.item.cara }}</b-badge>
          </template>
          <template slot="jadwal" slot-scope="row">
            <span> {{ row.item.mulai.date | formatDateNoTime }} </span>
          </template>
          <template slot="skpd" slot-scope="row">
            <h6>
              {{ row.item.skpd.nama }}
            </h6>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Peserta Pendampingan"
              @click.stop="tampilkanDaftarPeserta(row.item)"
            >
              <i class="fe fe-users"></i>
            </b-button>
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Absensi Peserta"
              @click.stop="tampilkanAbsensiPeserta(row.item)"
            >
              <i class="fe fe-user-check"></i>
            </b-button>
            <!-- <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Edit Pendampingan"
              @click.stop="editData(row.item)"
            >
              <i class="fe fe-edit"></i>
            </b-button>
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Hapus Pendampingan"
              @click.stop="deleteData(row.item)"
            >
              <i class="fe fe-trash"></i>
            </b-button> -->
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
      size="lg"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Data Pendampingan"
      v-model="showInputForm"
      content-class="shadow p-0"
    >
      <pendampingan-form
        :key="inputFormKey"
        :item="selectedItem"
        :is-new="isNew"
        @submitted="closeInputForm"
        @cancelled="closeInputForm"
      ></pendampingan-form>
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
      <peserta-pendampingan-list
        :key="showPesertaKey"
        :pendampingan="selectedPendampingan"
        @cancelled="closePesertaList"
      ></peserta-pendampingan-list>
    </b-modal>
    <b-modal
      size="xl"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Daftar Absensi Peserta Pendampingan"
      v-model="showAbsensiPesertaList"
      content-class="shadow p-0"
    >
      <absensi-peserta-pendampingan-list
        :key="'absensi'+showAbsensiPesertaKey"
        :pendampingan="selectedPendampingan"
        @cancelled="closeAbsensiPesertaList"
      ></absensi-peserta-pendampingan-list>
    </b-modal>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pendampinganStore = createNamespacedHelpers('pendampingan')

export default {
  name: 'PendampinganList',
  components: {
    PendampinganForm: () =>
      import(/* webpackChunkName: "backend-pendamping" */ '../refs/PendampinganForm'),
    PesertaPendampinganList: () =>
      import(/* webpackChunkName: "backend-pendamping" */ '../refs/PesertaPendampinganList'),
    AbsensiPesertaPendampinganList: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ '../refs/AbsensiPesertaPendampinganList'
      )
  },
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
        // { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Pendampingan',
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
    ...pendampinganStore.mapState({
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
    ...pendampinganStore.mapActions({
      getDataList: 'queryItems',
      hapusData: 'delete'
    }),
    ...pendampinganStore.mapMutations({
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
    inputData() {
      //popup dialog input pendampingan
      this.isNew = true
      this.selectedItem = {}
      this.inputFormKey += 1
      this.showInputForm = true
    },
    editData(item) {
      //popup edit item
      this.isNew = false
      this.selectedItem = item
      this.inputFormKey = item.id
      this.showInputForm = true
    },
    tampilkanAbsensiPeserta(item) {
      //tampilkan popup daftar absensi peserta pendampingan
      this.selectedPendampingan = item
      this.showAbsensiPesertaKey = item.id
      this.showAbsensiPesertaList = true
    },
    tampilkanDaftarPeserta(item) {
      //tampilkan popup daftar peserta pendampingan
      this.selectedPendampingan = item
      this.showPesertaKey = item.id
      this.showPesertaList = true
    },
    closePesertaList() {
      this.showPesertaList = false
    },
    closeAbsensiPesertaList() {
      this.showAbsensiPesertaList = false
    },
    closeInputForm() {
      this.showInputForm = false
    },
    async deleteData(item) {
      const { value: accept } = await this.$app.swal({
        text: 'Anda akan menghapus jadwal pendampingan "' + item.nama + '"',
        // type: 'warning',
        title:
          'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        width: 500,
        imageUrl: 'https://image.flaticon.com/icons/svg/3014/3014246.svg',
        imageWidth: '128',
        imageHeight: '128',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#DB4437',
        confirmButtonText: 'Ya! Hapus.'
      })

      if (accept) {
        //mendaftar pelatihan tersebut
        const model = {
          slug_path: item.slug_path
        }
        this.hapusData(model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
          }
        })
      }
    }
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
