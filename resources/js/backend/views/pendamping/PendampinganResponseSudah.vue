<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Pengajuan Pendampingan yang SUDAH Ditindaklanjuti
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
              <!-- <b-nav-item-dropdown :text="'Status: ' + selectedStatus" left>
                <b-dropdown-item
                  v-for="st in status"
                  :key="st"
                  @click="pilihStatus(st)"
                >
                  {{ st }}
                </b-dropdown-item>
              </b-nav-item-dropdown> -->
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
            <span>{{ row.index + 1 }}.</span>
          </template>
          <template slot="peserta" slot-scope="row">
            <b-img
              rounded
              thumbnail
              fluid
              :src="row.item.peserta.photo"
              :alt="row.item.peserta.nama"
            ></b-img>
            <h6 class="p-2">{{ row.item.peserta.nama }}</h6>
          </template>
          <template slot="pendamping" slot-scope="row">
            {{ row.item.peserta ? (row.item.peserta.pendamping ? row.item.peserta.pendamping.nama : null) : null }}
          </template>
          <template slot="kode" slot-scope="row">
            <b-button
              class="p-0 m-0"
              variant="link"
              @click="tampilkanDetail(row.item)"
            >
              <span class="font-weight-bold">
                #{{ _.get(row, 'item.pendampingan.id') }}
              </span>
            </b-button>
          </template>
          <template slot="created_at" slot-scope="row">
            {{ _.get(row, 'item.pendampingan.created_at') }}
          </template>
          <template slot="jenis" slot-scope="row">
            <span>
              {{ _.get(row, 'item.pendampingan.jenis.nama') }}
            </span>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              pill
              v-if="row.item.pendampingan.status == 'menunggu'"
              class="text-uppercase p-2 shadow btn-bitbucket"
            >
              {{ row.item.pendampingan.status }}
            </b-badge>
            <b-badge
              pill
              v-if="row.item.pendampingan.status == 'ditindaklanjuti'"
              class="text-uppercase p-2 shadow btn-green"
            >
              Sudah ditindaklanjuti
            </b-badge>
            <b-badge
              pill
              v-if="row.item.pendampingan.status == 'selesai'"
              class="text-uppercase p-2 shadow btn-grey"
            >
              Selesai
            </b-badge>
          </template>
          <template slot="rating" slot-scope="row">
            <star-rating
              :rating="parseInt(row.item.rating)"
              :read-only="true"
              :increment="1"
              :show-rating="false"
              :star-size="30"
            ></star-rating>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Detail Pengajuan"
              @click.stop="tampilkanDetail(row.item)"
            >
              <i class="fe fe-eye"></i>
            </b-button>
            <b-button
              v-if="bisaEdit(row.item)"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Edit Tindaklanjut"
              @click.stop="editResponse(row.item)"
            >
              <i class="fe fe-check"></i>
            </b-button>
            <b-button
              v-if="bisaHapus(row.item)"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Hapus Tindaklanjut"
              @click.stop="hapusResponse(row.item)"
            >
              <i class="fe fe-x"></i>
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
      <pendampingan-response-form
        :key="inputFormKey"
        :item="selectedItem"
        :is-new="isNew"
        @submitted="closeInputForm"
        @cancelled="closeInputForm"
      ></pendampingan-response-form>
    </b-modal>
    <b-modal
      size="xl"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Data Pendampingan"
      v-model="showDetail"
      content-class="shadow p-0"
    >
      <pendampingan-response-show
        :key="showDetailKey"
        :item="selectedItem"
        @submitted="closeDetail"
        @cancelled="closeDetail"
      ></pendampingan-response-show>
    </b-modal>
  </div>
</template>

<script>
import StarRating from 'vue-star-rating'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pendampinganStore = createNamespacedHelpers('pendampinganresponse')

export default {
  name: 'PendampinganResponseSudah',
  components: {
    PendampinganResponseForm: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './PendampinganResponseForm'
      ),
    PendampinganResponseShow: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './PendampinganResponseShow'
      ),
    StarRating
  },
  data() {
    return {
      stacked: false,
      inputFormKey: 0,
      selectedItem: {},
      selectedPeriode: new Date().getFullYear(),
      selectedStatus: 'menunggu',
      status: ['menunggu', 'ditindaklanjuti', 'selesai'],
      isNew: false,
      showInputForm: false,
      showDetail: false,
      showDetailKey: 0,
      searchText: '',
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: 'No.', class: 'text-right' },
        {
          key: 'peserta',
          label: 'Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'kode',
          label: 'Nomor Pengajuan',
          class: 'text-center text-wrap',
          sortable: true
        },
        {
          key: 'created_at',
          label: 'Tanggal Permohonan',
          class: 'text-center text-wrap',
          sortable: true
        },
        {
          key: 'jenis',
          label: 'Jenis Pengajuan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'pendamping',
          label: 'Pendamping',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'rating',
          label: 'Rating',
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
    ...pendampinganStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      periode: 'periode',
      pagination: 'pagination'
    }),
    tahuns: () => _.range(2020, new Date().getFullYear() + 1)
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
      getDataList: 'querySudahItems',
      hapusData: 'delete'
    }),
    ...pendampinganStore.mapMutations({
      setPage: 'setPage',
      setPeriode: 'setPeriode',
      setPerPage: 'setItemsPerPage'
    }),
    bisaEdit(item) {
      //bisa edit tindak lanjut jika status pengajuan belum selesai
      if (item.pendampingan.status == 'selesai') return false
      return true
    },
    bisaHapus(item) {
      //bisa edit tindak lanjut jika status pengajuan belum selesai
      if (item.pendampingan.status == 'selesai') return false
      return true
    },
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
        // skpd: _.get(this.$app.user, 'profil.skpd.id'),
        tahun: this.selectedPeriode,
        pendamping: _.get(this.$app.user, 'profil.id')
      })
    },
    searchData() {
      this.reloadData()
    },
    inputResponse() {
      //popup dialog input pendampingan
      this.isNew = true
      this.selectedItem = {}
      this.inputFormKey += 1
      this.showInputForm = true
    },
    editResponse(item) {
      //popup edit item
      this.isNew = false
      this.selectedItem = item
      this.inputFormKey = item.id
      this.showInputForm = true
    },
    tampilkanDetail(item) {
      //tampilkan popup daftar peserta pendampingan
      this.selectedItem = item
      this.showDetailKey = item.id
      this.showDetail = true
    },
    closeDetail() {
      this.showDetail = false
    },
    closeInputForm() {
      this.showInputForm = false
    },
    async hapusResponse(item) {
      const { value: accept } = await this.$app.swal({
        text: 'Anda akan menghapus tindaklanjut pengajuan pendampingan nomor #' + item.pendampingan.id,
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
        const deleteItem = {
          model: item.slug_path
        }
        this.hapusData(deleteItem).then(response => {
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
