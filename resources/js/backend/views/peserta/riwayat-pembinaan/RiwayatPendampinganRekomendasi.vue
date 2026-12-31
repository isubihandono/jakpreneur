<template>
  <div>
    <template>
      <template v-if="!isMobile">
        <b-card no-body>
          <b-card-body class="p-0">
            <ve-loading
              :active="loading"
              :is-full-screen="false"
              spinner="spinner"
              color="#f46a46"
              size="35"
            ></ve-loading>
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
            </b-table>
          </b-card-body>
          <b-card-footer v-if="pagination.total > pagination.perPage">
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
              <i class="fe fe-plus-square"></i> Ajukan Pendampingan Rekomendasiii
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
            search-route="admin.pendampingan-request.listrekomendasi"
            :args-route="{peserta: user_profil_id}"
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
    </template>
  </div>
</template>

<script>
import mobilelist from '@/backend/mixins/mobilelist'
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pendampinganStore = createNamespacedHelpers('pendampinganrekomendasi')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'RiwayatPendampingan',
  mixins: [mobilelist],
  props: {
    forceReload: {
      type: Boolean,
      default: false
    },
    pesertaSlug: {
      type: String,
      default: null
    },
    userId:{
      type: String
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
        { key: 'nomor', label: '#', sortable: false },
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
      //let peserta_slug = !this.$app.user.is_peserta ? this.pesertaSlug : _.get(this.$app, 'user.profil.slug_path')
      let peserta_slug = !this.$app.user.is_peserta ? this.user_id : _.get(this.$app, 'user.profil.slug_path')
     // alert('pendampingan')
      //alert(peserta_slug)
      this.getDataList({
        search: this.searchText,
        peserta: peserta_slug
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
