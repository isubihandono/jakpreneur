<template>
  <div>
    <template v-if="$app.user.profil.ktp_jakarta">
      <template v-if="!isMobile">
        <b-card no-body>
          <template slot="header">
            <h3 class="card-title px-0">
              Daftar Pengajuan Pendampingan
            </h3>
            <div class="card-options">
              <b-button
                size="sm"
                pill
                variant="outline-danger"
                class="mr-2"
                v-b-tooltip.hover
                title="Input Pengajuan Pendampingan"
                @click="inputData()"
              >
                <i class="fe fe-plus-square"></i> Ajukan Pendampingan
              </b-button>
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
              <template slot="kode" slot-scope="row">
                <b-button
                  class="p-0 m-0"
                  variant="link"
                  @click="lihatData(row.item)"
                >
                  <span class="font-weight-bold">
                    #{{ _.get(row, 'item.id') }}
                  </span>
                </b-button>
              </template>
              <template slot="created_at" slot-scope="row">
                {{ _.get(row, 'item.created_at') }}
              </template>
              <template slot="jenis" slot-scope="row">
                <span>
                  {{ _.get(row, 'item.jenis.nama') }}
                </span>
              </template>
              <template slot="status" slot-scope="row">
                <b-badge
                  pill
                  v-if="row.value == 'menunggu'"
                  class="text-uppercase p-2 shadow btn-bitbucket"
                >
                  {{ row.value }}
                </b-badge>
                <b-badge
                  pill
                  v-if="row.value == 'ditindaklanjuti'"
                  class="text-uppercase p-2 shadow btn-green"
                >
                  Sudah ditindaklanjuti
                </b-badge>
                <b-badge
                  pill
                  v-if="row.value == 'selesai'"
                  class="text-uppercase p-2 shadow btn-grey"
                >
                  Selesai
                </b-badge>
              </template>
              <template slot="actions" slot-scope="row">
                <b-button
                  v-if="row.item.status == 'ditindaklanjuti'"
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  title="Selesai"
                  @click.stop="sudahSelesai(row.item)"
                >
                  <i class="fe fe-check"></i>
                </b-button>
                <b-button
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  title="Lihat"
                  @click.stop="lihatData(row.item)"
                >
                  <i class="fe fe-eye"></i>
                </b-button>
                <b-button
                  v-if="bisaDiedit(row.item)"
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  title="Edit"
                  @click.stop="editData(row.item)"
                >
                  <i class="fe fe-edit"></i>
                </b-button>
                <b-button
                  v-if="bisaDihapus(row.item)"
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  title="Hapus"
                  @click.stop="hapusData(row.item)"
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
      </template>
      <template v-if="isMobile">
        <div class="p-6 bg-white">
          <div class="text-right">
            <b-button
              size="sm"
              pill
              variant="outline-success"
              class="mr-2 mt-n4"
              v-b-tooltip.hover
              title="Input Pengajuan Pendampingan"
              @click="inputData()"
            >
              <i class="fe fe-plus-square"></i> Ajukan Pendampingan
            </b-button>
            <b-button
              size="sm"
              variant="success"
              class="btn-pill mt-n4"
              @click.stop="onContextMobileChanged"
              style="transform:scale(.9)"
            >
              <i class="fe fe-refresh-cw"></i>
            </b-button>
          </div>
          <data-list-mobile
            ref="datasourceMobile"
            @context-mobile-changed="onContextMobileChanged"
            search-route="admin.pendampingan-request.list"
            :args-route="{peserta: $app.user.profil.slug_path}"
            title="Daftar Pengajuan Pendampingan"
            :paging="true"
            :filter="false"
            :items="dataLoadProviderMobile"
            :search="false"
            sort-by="created_at"
            :sort-desc="false"
            :mobile-view="true"
            :skpd="false"
            :peserta-id="false"
          >
            <template slot="title" slot-scope="row">
              <div class="mb-0">
                <span>Nomor Pengajuan : </span>
                <b-button
                  class="p-0 m-0"
                  variant="link"
                  @click="lihatData(row.item)"
                >
                  <span class="font-weight-bold">
                    #{{ _.get(row, 'item.id') }}
                  </span>
                </b-button>
              </div>
              <div class="text-muted small mb-0">
                <span>Jenis Pengajuan : </span>
                {{ _.get(row, 'item.jenis.nama') }}
              </div>
            </template>

            <template slot="action-delete" slot-scope="row">
              <b-dropdown-item
                class="text-danger"
                @click.stop="hapusData(row.item)"
                v-if="bisaDihapus(row.item)"
                v-b-tooltip.hover
                title="Hapus"
              >
                <i class="fe fe-x"></i> Hapus
              </b-dropdown-item>
            </template>
            <template slot="action-edit" slot-scope="row">
              <b-dropdown-item
                v-if="row.item.status == 'ditindaklanjuti'"
                v-b-tooltip.hover
                title="Selesai"
                @click.stop="sudahSelesai(row.item)"
              >
                <i class="fe fe-check"></i> Selesai
              </b-dropdown-item>
              <b-dropdown-item
                v-b-tooltip.hover
                title="Lihat"
                @click.stop="lihatData(row.item)"
              >
                <i class="fe fe-eye"></i> Lihat Data
              </b-dropdown-item>
              <b-dropdown-item
                v-if="bisaDiedit(row.item)"
                v-b-tooltip.hover
                title="Edit"
                @click.stop="editData(row.item)"
              >
                <i class="fe fe-edit"></i> Edit Data
              </b-dropdown-item>
            </template>
            <template slot="detail" slot-scope="row">
              <div class="small">
                <strong class="small d-block">Tanggal Permohonan</strong>
                {{ _.get(row, 'item.created_at') }}
              </div>
              <div class="small">
                <strong class="small d-block">Status</strong>
                <b-badge
                  pill
                  v-if="row.item.status == 'menunggu'"
                  class="text-uppercase p-2 shadow btn-bitbucket"
                >
                  {{ row.item.status }}
                </b-badge>
                <b-badge
                  pill
                  v-if="row.item.status == 'ditindaklanjuti'"
                  class="text-uppercase p-2 shadow btn-green"
                >
                  Sudah ditindaklanjuti
                </b-badge>
                <b-badge
                  pill
                  v-if="row.item.status == 'selesai'"
                  class="text-uppercase p-2 shadow btn-grey"
                >
                  Selesai
                </b-badge>
              </div>
            </template>
          </data-list-mobile>
        </div>
      </template>
      <b-modal
        size="lg"
        centered
        hide-header
        hide-footer
        hide-header-close
        no-close-on-backdrop
        title="Form Input Pengajuan Pendampingan"
        v-model="showInputForm"
        content-class="shadow p-0"
      >
        <pendampingan-request-form
          :key="inputFormKey"
          :item="selectedItem"
          :is-new="isNew"
          @submitted="closeInputForm"
          @cancelled="closeInputForm"
        ></pendampingan-request-form>
      </b-modal>
      <b-modal
        size="lg"
        centered
        hide-header
        hide-footer
        hide-header-close
        no-close-on-backdrop
        title="Detail Pengajuan Pendampingan"
        v-model="showDetail"
        content-class="shadow p-0"
      >
        <pendampingan-request-show
          :key="showDetailKey"
          :item="selectedItem"
          @submitted="closeLihatDetail"
          @cancelled="closeLihatDetail"
        ></pendampingan-request-show>
      </b-modal>
      <b-modal
        size="lg"
        centered
        hide-header
        hide-footer
        hide-header-close
        no-close-on-backdrop
        title="Pengajuan Pendampingan Sudah Selesai"
        v-model="showSelesai"
        content-class="shadow p-0"
      >
        <pendampingan-request-selesai
          :key="showSelesaiKey"
          :item="selectedItem"
          @submitted="closeSelesai"
          @cancelled="closeSelesai"
        ></pendampingan-request-selesai>
      </b-modal>
    </template>
    <template v-else>
      <b-card>
        <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <b-row class="justify-content-center text-center">
          <b-col lg="12" md="12" sm="12" class="mb-4">
            <b-img src="/assets/jakpreneur/tahapan/3.svg" width="425" alt="Forbidden"></b-img>
          </b-col>
          <b-col v-if="!loading" lg="12" md="12" sm="12" class="mt-4">
            <div class="h2">Anda tidak diperkenankan mengakses halaman ini!</div>
            <div class="h3 font-weight-normal">Hanya untuk peserta yg memiliki KTP DKI Jakarta</div>
          </b-col>
        </b-row>
      </b-card>
    </template>
  </div>
</template>

<script>
import mobilelist from '../../mixins/mobilelist'
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pendampinganStore = createNamespacedHelpers('pendampinganrequest')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PendampinganRequestList',
  components: {
    PendampinganRequestForm: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PendampinganRequestForm'
      ),
    PendampinganRequestShow: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PendampinganRequestShow'
      ),
    PendampinganRequestSelesai: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ './PendampinganRequestSelesai'
      ),
  },
  mixins: [mobilelist],
  props: {
    forceReload: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      stacked: false,
      isNew: false,
      selectedItem: {},
      inputFormKey: 0,
      showInputForm: false,
      showDetailKey: 0,
      showDetail: false,
      showSelesaiKey: 0,
      showSelesai: false,
      searchText: '',
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: 'No.', class: 'text-right' },
        { key: 'kode', label: 'Nomor Pengajuan', class: 'text-left' },
        {
          key: 'created_at',
          label: 'Tanggal Permohonan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'jenis',
          label: 'Jenis Pengajuan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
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
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    ...pendampinganStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      pagination: 'pagination'
    }),
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  async created() {
    // if (_.isEmpty(this.pksLatest)) await this.getPksLatest()
    if (_.isEmpty(this.dataItems) || this.forceReload) this.reloadData()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pendampinganStore.mapActions({
      getDataList: 'queryItems',
      selesai: 'selesai',
      hapus: 'delete'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pendampinganStore.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),
    bisaDihapus(item) {
      //bisa dihapus jika status menunggu
      if (item.status != 'menunggu') return false
      return true
    },
    inputData() {
      //popup dialog input pendampingan
      this.isNew = true
      this.selectedItem = {}
      this.inputFormKey += 1
      this.showInputForm = true
    },
    editData(item) {
      //popup dialog input pendampingan
      this.isNew = false
      this.selectedItem = item
      this.inputFormKey += 1
      this.showInputForm = true
    },
    lihatData(item) {
      //popup dialog lihat pendampingan
      this.selectedItem = item
      this.showDetailKey += 1
      this.showDetail = true
    },
    closeLihatDetail() {
      this.showDetail = false
    },
    sudahSelesai(item) {
      //popup dialog set status sudah selesai
      this.selectedItem = item
      this.showSelesai = true
    },
    closeSelesai() {
      this.showSelesai = false
    },
    bisaDiedit(item) {
      //bisa diedit jika status menunggu
      if (item.status != 'menunggu') return false
      return true
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        peserta: _.get(this.$app, 'user.profil.slug_path')
      })
    },
    closeInputForm() {
      this.showInputForm = false
    },
    searchData() {
      this.reloadData()
    },
    async hapusData(item) {
      //hapus peserta kelompok sasaran aktif
      const { value: accept } = await this.$app.swal({
        title:
          'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        text: 'Anda akan menghapus pengajuan pendampingan nomor #' + item.id,
        // type: 'warning',
        // input: 'checkbox',
        // inputValue: 0,
        // inputPlaceholder:
        //   'Dengan ini menyatakan bahwa saya setuju untuk MENGHAPUS pengajuan pendampingan tersebut.',
        // inputValidator: result => {
        //   return !result && 'Anda harus mencentang pernyataan persetujuan!'
        // },
        width: 500,
        imageUrl: 'https://image.flaticon.com/icons/svg/1786/1786650.svg',
        imageWidth: '128',
        imageHeight: '128',
        showCancelButton: true,
        cancelButtonText: 'Batal',
        confirmButtonColor: '#DB4437',
        confirmButtonText: 'Ya! Hapus.'
      })

      if (accept) {
        //hapus pendaftaran pendampingan tersebut
        const model = {
          model: item.slug_path
        }
        this.hapus(model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('hapus-pengajuan', true)
          }
        })
      }
    }
  }
}
</script>
<style lang="css">
/* .modal-body {
  padding: 0;
} */
</style>
