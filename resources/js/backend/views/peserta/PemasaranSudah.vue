<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Event Pemasaran yang diikuti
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
          <template slot="banner_event" slot-scope="row">
            <!-- <b-img thumbnail fluid :src="row.item.thumbnail_image_path"></b-img> -->
            <lightbox
              v-if="row.item.event.has_image_banner"
              :images="[row.item.event.original_image_banner]"
              :thumbnail="row.item.event.thumbnail_image_path"
              :ref="'lightbox' + row.item.id"
              :show-caption="false"
              :show-light-box="true"
            >
            </lightbox>
            <b-img
              v-else
              thumbnail
              fluid
              src="/images/placeholder-landscape.png"
              width="280"
            ></b-img>
          </template>
          <template slot="lokasi" slot-scope="row">
            <small>{{ row.item.event.lokasi }}</small>
          </template>
          <template slot="nama_event" slot-scope="row">
            <h5>
              {{ row.item.event.nama_event }}
            </h5>
            <b-button
              v-if="row.item.event.has_upload"
              size="sm"
              pill
              class="btn-blue"
              @click="tampilkanBrosur(row.item.event)"
            >
              Brosur/Undangan
            </b-button>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div>
              <div class="font-weight-bold small mb-0">Pelaksanaan Event</div>
              <small>
                {{ row.item.event.mulai | formatDateNoTime }} s/d
                {{ row.item.event.selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            <div class="font-weight-bold small mb-0">
              {{ !_.isEmpty(row.item.event.penyelenggara) ? _.get(row.item.event, 'penyelenggara.nama') : _.get(row.item.event, 'nama_penyelenggara') }}
            </div>
          </template>
          <template slot="penanggung_jawab" slot-scope="row">
            <div class="font-weight-bold small mb-0">{{ row.item.event.pj }}</div>
            <small><i class="fe fe-smartphone"></i>{{ row.item.event.phone_pj }}</small>
          </template>
          <!-- <template slot="omset" slot-scope="row">
            <small> {{ _.get(row.item, 'indicator.omset') | currency }} </small>
          </template>
          <template slot="transaksi" slot-scope="row">
            <small>
              {{ _.get(row.item, 'indicator.jumlah_transaksi') | numeral('0,0') }}
            </small>
          </template> -->
          <template slot="indikator" slot-scope="row">
            <div class="mb-3">
              <div class="font-weight-bold small mb-0">Omset</div>
              <small> {{ _.get(row.item, 'total_omset') | numeral('$0,0') }} </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Jumlah Transaksi</div>
              <small> {{ _.get(row.item, 'total_trx') | numeral('0,0') }} </small>
            </div>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              v-if="_.get(row.item, 'is_validated') == null"
              variant="secondary"
              class="text-uppercase btn-bitbucket"
              pill
            >
              menunggu
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 1"
              variant="success"
              class="text-uppercase btn-green"
              pill
            >
              tervalidasi
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 0"
              variant="danger"
              class="text-uppercase btn-youtube"
              pill
            >
              selesai
            </b-badge>
            <div
              v-if="_.get(row.item, 'indicator.catatan_validasi')"
              class="text-left mt-1"
            >
              <small>
                <strong>Catatan:</strong>
                {{ _.get(row.item, 'indicator.catatan_validasi') }}
              </small>
            </div>
          </template>
          <template slot="kurasi" slot-scope="row">
            <b-badge
              v-if="_.get(row.item, 'is_validated') == null"
              variant="secondary"
              class="text-uppercase btn-bitbucket"
              pill
            >
              menunggu
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 1"
              variant="success"
              class="text-uppercase btn-green"
              pill
            >
              lolos
            </b-badge>
            <b-badge
              v-if="_.get(row.item, 'is_validated') == 0"
              variant="danger"
              class="text-uppercase btn-youtube"
              pill
            >
              tidak lolos
            </b-badge>
            <div
              v-if="_.get(row.item, 'catatan_validasi')"
              class="text-left mt-1"
            >
              <small>
                <strong>Catatan:</strong>
                {{ _.get(row.item, 'catatan_validasi') }}
              </small>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="bisaIsiIndikator(row.item)"
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Input Indikator Pemasaran"
              @click.stop="inputIndikator(row.item)"
            >
              <i class="fe fe-box"></i>
            </b-button>
            <b-button
              :disabled="pksLatest == null || row.item.is_validated == 0"
              v-if="bisaDihapus(row.item)"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Hapus Pemasaran"
              @click.stop="hapusPendaftaran(row.item)"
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
    <b-modal
      size="xl"
      centered
      hide-footer
      title="Brosur/Undangan Event Pemasaran"
      v-model="showBrosurEvent"
      content-class="shadow p-0 m-0"
    >
      <b-card no-body class="m-0 p-0">
        <b-card-body class="m-0 p-0">
          <div class="text-center" v-html="selectedBrosur"></div>
        </b-card-body>
      </b-card>
    </b-modal>
    <b-modal
      size="lg"
      centered
      hide-header
      hide-footer
      title="Data Event Indikator"
      v-model="showInputForm"
      content-class="shadow p-0"
      id="modal-pemasaran-sudah"
    >
      <!-- <event-peserta-indikator-form
        :key="inputFormKey"
        :peserta-event="selectedItem"
        @submitted="submittedInputForm"
        @cancelled="closeInputForm"
      ></event-peserta-indikator-form> -->
      <b-col lg="12">
        <insert-omset-harian
          :key="inputFormKey"
          :peserta-event="selectedItem"
          @submitted="submittedInputForm"
          @cancelled="closeInputForm"></insert-omset-harian>
      </b-col>
    </b-modal>
  </div>
</template>

<script>
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
import InsertOmsetHarian from '@/backend/views/parts/InsertOmsetHarian.vue'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pesertapemasaran')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PemasaranSudah',
  components: {
    EventPesertaIndikatorForm: () =>
      import(/* webpackChunkName: "admin-ref" */ './EventPesertaIndikatorForm'),
      InsertOmsetHarian
  },
  props: {
    forceReload: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      stacked: false,
      inputFormKey: 0,
      selectedItem: {},
      showInputForm: false,
      searchText: '',
      showBrosurEvent: false,
      selectedBrosur: '',
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        // { key: 'nomor', label: '#' },
        {
          key: 'banner_event',
          label: 'Banner Event',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_event',
          label: 'Nama Event',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'lokasi',
          label: 'Lokasi Event',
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
          key: 'nama_penyelenggara',
          label: 'Penyelenggara',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          class: 'text-left',
          sortable: true
        },
        // {
        //   key: 'omset',
        //   label: 'Omset',
        //   class: 'text-right nowrap',
        //   sortable: false
        // },
        // {
        //   key: 'transaksi',
        //   label: 'Jumlah Transaksi',
        //   class: 'text-right nowrap',
        //   sortable: false
        // },
        {
          key: 'indikator',
          label: 'Indikator',
          class: 'text-right nowrap',
          sortable: false
        },
        {
          key: 'kurasi',
          label: 'Verifikasi',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-left',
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
    ...pemasaranStore.mapState({
      dataItems: 'pemasaranSudah',
      loading: 'loadingPemasaranSudah',
      pagination: 'paginationPemasaranSudah'
    })
  },
  async created() {
    if (_.isEmpty(this.pksLatest)) await this.getPksLatest()
    if (_.isEmpty(this.dataItems) || this.forceReload) this.reloadData()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pemasaranStore.mapActions({
      getDataList: 'queryPemasaranSudah',
      hapus: 'delete'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pemasaranStore.mapMutations({
      setPage: 'setPagePemasaranSudah',
      setPerPage: 'setItemsPerPagePemasaranSudah'
    }),
    inputIndikator(item) {
      //tampilkan popup form input indikator event
      this.selectedItem = item
      this.inputFormKey += 1
      this.showInputForm = true
    },
    closeInputForm() {
      this.showInputForm = false
    },
    submittedInputForm(indikator) {
      this.showInputForm = false
      this.selectedItem.indicator = indikator
      // this.reloadData()
    },
    tampilkanBrosur(item) {
      this.selectedBrosur = item.file_viewer
      this.showBrosurEvent = true
    },
    bisaIsiIndikator(item) {
      if (item.is_validated != 1 || _.get(item.event.indicator, 'is_validated')) return false
      return true
    },
    bisaDihapus(item) {
      let event = item.event
      //jika indikator event sudah divalidasi maka tidak bisa dihapus
      if (item.is_validated == 1 || _.get(event.indicator, 'is_validated')) return false
      //bisa dibatalkan jika pelatihan belum mulai
      const sudah = moment().isSameOrAfter(
        moment(event.mulai.date, 'YYYY-MM-DD')
      )
      return !sudah
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        peserta_id: _.get(this.pksLatest, 'peserta_id')
      })
    },
    searchData() {
      this.reloadData()
    },
    async hapusPendaftaran(item) {
      //hapus peserta kelompok sasaran aktif
      const { value: accept } = await this.$app.swal({
        title:
          'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        text:
          'Anda akan menghapus pendaftaran event pemasaran "' +
          item.event.nama_event +
          '" di ' +
          item.event.lokasi,
        // type: 'warning',
        input: 'checkbox',
        inputValue: 0,
        inputPlaceholder:
          'Dengan ini menyatakan bahwa saya setuju untuk MENGHAPUS pendaftaran event pemasaran tersebut.',
        inputValidator: result => {
          return !result && 'Anda harus mencentang pernyataan persetujuan!'
        },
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
        //hapus pendaftaran pemasaran tersebut
        const model = {
          model: item.slug_path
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
#modal-pemasaran-sudah .modal-body {
  padding: 0;
}
.lightbox,
.lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.lightbox__thumbnail > img {
  max-width: 120px !important;
  /* height: auto; */
}
</style>
