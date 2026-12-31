<template>
  <div>
    <template v-if="!isMobile">
      <b-card no-body>
        <template slot="header">
          <h3 class="card-title px-0">
            Laporan Keuangan
          </h3>
          <div class="card-options">
            <b-button
              size="sm"
              class="btn-pill btn-youtube mr-1"
              v-b-tooltip.hover
              title="Input Laporan Keungan"
              @click="inputData()"
            >
              <i class="fe fe-plus"></i>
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
            <template slot="no" slot-scope="row">
              <span>{{ row.index + 1 }}</span>
            </template>
            <template slot="periode" slot-scope="row">
              {{ row.item.bulan | namaBulan }} {{ row.item.tahun }}
            </template>
            <template slot="aset" slot-scope="row">
              {{ row.item.aset | numeral('0,0') }}
            </template>
            <template slot="kewajiban" slot-scope="row">
              {{ row.item.kewajiban | numeral('0,0') }}
            </template>
            <template slot="laba" slot-scope="row">
              {{ row.item.laba | numeral('0,0') }}
            </template>
            <template slot="modal" slot-scope="row">
              <span> {{ row.item.modal | numeral('0,0') }} </span>
            </template>
            <template slot="status" slot-scope="row">
              <b-badge
                pill
                v-if="row.value == 'menunggu'"
                variant="secondary"
                class="text-uppercase p-2 shadow btn-bitbucket"
              >
                {{ row.value }}
              </b-badge>
              <b-badge
                pill
                v-if="row.value == 'tervalidasi'"
                variant="success"
                class="text-uppercase p-2 shadow btn-green"
              >
                {{ row.value }}
              </b-badge>
            </template>
            <template slot="actions" slot-scope="row">
              <b-button
                v-if="bisaEdit(row.item)"
                variant="danger"
                size="sm"
                v-b-tooltip.hover
                :title="$t('buttons.edit')"
                class="text-uppercase mr-1 shadow"
                @click="editData(row.item)"
              >
                <i class="fe fe-edit"></i>
              </b-button>
              <b-button
                v-if="bisaHapus(row.item)"
                size="sm"
                variant="danger"
                class="text-uppercase shadow"
                v-b-tooltip.hover
                :title="$t('buttons.delete')"
                @click.stop="hapusData(row.item)"
              >
                <i class="fe fe-trash"></i>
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
            variant="success"
            class="btn-pill mt-n4"
            v-b-tooltip.hover
            title="Input Laporan Keungan"
            @click="inputData()"
            style="transform:scale(.9)"
          >
            <i class="fe fe-plus"></i>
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
          search-route="admin.laporan-keuangan.list"
          :args-route="{pks: this.$app.user.profil.pks.slug_path}"
          title="Laporan Keuangan"
          :paging="true"
          :filter="false"
          :items="dataLoadProviderMobile"
          :search="true"
          sort-by="created_at"
          :sort-desc="false"
          :mobile-view="true"
          :skpd="false"
          :peserta-id="false"
        >
          <template slot="title" slot-scope="row">
            <div class="mb-0">
              <span>Pariode : </span>
              {{ row.item.bulan | namaBulan }} {{ row.item.tahun }}
            </div>
          </template>

          <!-- <template slot="action-delete" slot-scope="row">
            <b-dropdown-item class="text-danger" @click.stop="onDeleteMobile(row.item.slug_path)">Hapus</b-dropdown-item>
          </template> -->
          <!-- <template slot="action-edit" slot-scope="row">
            <b-dropdown-item
              v-if="bisaDibatalkan(row.item)"
              @click.stop="hapusPendaftaran(row.item)"
            >
              <i class="fe fe-x-circle"></i> Batal
            </b-dropdown-item>
          </template> -->
          <template slot="detail" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Aset</strong>
              {{ row.item.aset | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Kewajiban</strong>
              {{ row.item.kewajiban | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Laba</strong>
              {{ row.item.laba | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Modal</strong>
              {{ row.item.modal | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Status</strong>
              <b-badge
                pill
                v-if="row.item.status == 'menunggu'"
                variant="secondary"
                class="text-uppercase p-2 shadow btn-bitbucket"
              >
                Menunggu
              </b-badge>
              <b-badge
                pill
                v-if="row.item.status == 'tervalidasi'"
                variant="success"
                class="text-uppercase p-2 shadow btn-green"
              >
                Tervalidasi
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
      title="Data Pendampingan"
      v-model="showInputForm"
      content-class="shadow p-0"
    >
      <laporan-keuangan-form
        :key="inputFormKey"
        :item="selectedItem"
        :pks="pksLatest"
        :is-new="isNew"
        @submitted="closeInputForm"
        @cancelled="closeInputForm"
      ></laporan-keuangan-form>
    </b-modal>
  </div>
</template>

<script>
import mobilelist from '../../mixins/mobilelist'
// import mobilelist from '../../mixins'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const keuanganStore = createNamespacedHelpers('pesertalaporankeuangan')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PesertaLaporanKeuanganList',
  components: {
    LaporanKeuanganForm: () =>
      import(/* webpackChunkName: "admin-ref" */ './LaporanKeuanganForm'),
  },
  mixins: [mobilelist],
  data() {
    return {
      inputFormKey: 0,
      selectedItem: {},
      isNew: false,
      showInputForm: false,
      stacked: false,
      searchText: '',
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        // { key: 'no', label: '#', class: 'text-right' },
        {
          key: 'periode',
          label: 'Periode',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'aset',
          label: 'Aset',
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
          key: 'status',
          label: 'Status Approval',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          class: 'text-center',
          sortable: false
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
    ...keuanganStore.mapState({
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
    if (_.isEmpty(this.pksLatest)) await this.getPksLatest()
    if (_.isEmpty(this.dataItems)) this.reloadData()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...keuanganStore.mapActions({
      getDataList: 'queryItems',
      hapus: 'delete'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...keuanganStore.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),
    bisaEdit(item) {
      //jika sudah divalidasi maka tidak bisa diedit
      if (item.status != 'menunggu') return false
      return true
    },
    bisaHapus(item) {
      //jika sudah divalidasi maka tidak bisa dihapus
      if (item.status != 'menunggu') return false
      return true
    },
    inputData() {
      //popup dialog input
      this.isNew = true
      this.selectedItem = {}
      this.inputFormKey += 1
      this.showInputForm = true
    },
    closeInputForm() {
      this.showInputForm = false
    },
    editData(item) {
      //popup edit item
      this.isNew = false
      this.selectedItem = item
      this.inputFormKey = item.id
      this.showInputForm = true
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        pks: _.get(this.pksLatest, 'slug_path')
      })
    },
    searchData() {
      this.reloadData()
    },
    async hapusData(item) {
      const { value: accept } = await this.$app.swal({
        title:
          'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        text:
          'Anda akan menghapus data laporan keuangan periode ' +
          item.bulan +
          '-' +
          item.tahun,
        // type: 'warning',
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
          laporan_keuangan: item.slug_path
        }
        this.hapus(model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('hapus-pendaftaran', true)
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
