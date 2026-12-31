<template>
  <div>
    <b-card no-body class="m-0">
      <template slot="header">
        <h3 class="card-title px-0">
          Pengaturan Peserta Event - {{ pemasaran.nama_event }}
        </h3>
        <div class="card-options">
          <b-button
            size="sm"
            class="btn-pill btn-youtube mr-1"
            v-b-tooltip.hover
            title="Tambah Peserta"
            @click="tambahPeserta()"
          >
            <i class="fe fe-plus"></i>
          </b-button>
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
            <div v-if="this.$app.user.profil.skpd.is_ukpd == 0 ">
              Pendamping Dinas: {{ pendampingDinas }}
            </div>
            <div v-if="this.$app.user.profil.skpd.is_ukpd == 1 ">
              Pendamping: {{ pendamping }}
            </div>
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
            <span>
              {{ row.index + 1 + (pagination.page - 1) * pagination.perPage }}
            </span>
          </template>
          <template slot="photo" slot-scope="row">
            <b-img fluid :src="row.item.peserta.photo" width="96"></b-img>
          </template>
          <template slot="nama" slot-scope="row">
            <h5>
              {{ row.item.nama }}
            </h5>
          </template>
          <template slot="usaha" slot-scope="row">
            <template>
              <div class="mb-2">
                <div class="font-weight-bold small mb-0">Nama Usaha</div>
                <small>{{ row.item.nama_komersil ? row.item.nama_komersil : null }}</small>
              </div>
              <div class="mb-2">
                <div class="font-weight-bold small mb-0">Alamat</div>
                <small>{{ row.item.alamat_usaha ? row.item.alamat_usaha : null }}</small>
              </div>
              <div class="mb-2">
                <div class="font-weight-bold small mb-0">Jenis Usaha</div>
                <small>{{ row.item.jenis_usaha ? row.item.jenis_usaha : null }}</small>
              </div>
            </template>
          </template>
          <template slot="pendamping" slot-scope="row">
            <small>
              {{ row.item.pendamping ? row.item.pendamping.nama : '' }}
            </small>
          </template>
          <template slot="nik" slot-scope="row">
            <small>
              {{ row.item.nik }}
            </small>
          </template>
          <template slot="nama" slot-scope="row">
            <small>
              {{ row.item.nama }}
            </small>
          </template>
          <template slot="pemasaran" slot-scope="row">
            <small>
              {{ row.item.pemasaran }} Kali
            </small>
          </template>
          <template slot="terdaftar_pkt" slot-scope="row">
            <b-badge
              pill
              :variant="row.item.terdaftar_pkt == '1' ? 'success' : 'danger'"
              class="text-uppercase shadow"
            >
              {{ row.item.terdaftar_pkt == '1' ? 'Ya' : 'Tidak' }}
            </b-badge>

            <div class="mt-2 small">
              <read-more more-str="read more" :text="row.item.skpd ? row.item.skpd.nama : row.item.nama_skpd" link="#" less-str="read less" :max-chars="25"></read-more>
            </div>
          </template>
          <template slot="validasi_peserta" slot-scope="row">
            <div>
              <b-badge
                v-if="row.item.is_validated == '1'"
                pill
                variant="success"
                class="text-uppercase shadow"
              >
                Lolos
              </b-badge>
              <b-badge
                v-if="row.item.is_validated == '0'"
                pill
                variant="danger"
                class="text-uppercase shadow"
              >
                Tidak Lolos
              </b-badge>
              <b-badge
                v-if="row.item.is_validated == null"
                pill
                variant="dark"
                class="text-uppercase shadow"
              >
                Belum Diproses
              </b-badge>
            </div>
          </template>
          <template slot="validasi" slot-scope="row">
            <b-badge
              v-if="row.item.indicator == null"
              pill
              :class="{
                'text-uppercase': true,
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
                class="text-uppercase shadow"
              >
                Tervalidasi
              </b-badge>
              <b-badge
                v-if="row.item.indicator.is_validated == '0'"
                pill
                variant="danger"
                class="text-uppercase shadow"
              >
                Ditolak
              </b-badge>
              <b-badge
                v-if="row.item.indicator.is_validated == null"
                pill
                variant="dark"
                class="text-uppercase shadow"
              >
                Belum Divalidasi
              </b-badge>
            </div>
          </template>
          <template slot="created_at" slot-scope="row">
            <span> {{ row.item.created_at }} </span>
          </template>
          <template slot="actions" slot-scope="row">
            <!-- kondisi button hide code di bawah size -->
            <!-- v-if="row.item.can_input_indikator || row.item.is_tugas" -->
            <b-button
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Produk & Verifikasi Peserta"
              @click.stop="showDetailPeserta(row.item)"
            >
              <i class="fe fe-shield"></i>
            </b-button>
            <!-- kondisi button hide code di bawah size -->
            <!-- v-if="row.item.can_input_indikator || row.item.is_tugas" -->
            <b-button
              size="sm"
              variant="primary"
              :disabled="row.item.is_validated !== '1'"
              v-b-tooltip.hover.top="'Input Indikator Event'"
              @click.stop="row.item.is_validated === '1' ? inputIndikator(row.item) : ''"
            >
              <i class="fe fe-bar-chart-2"></i>
            </b-button>
            <!-- kondisi button hide code di bawah size -->
            <!-- v-if="row.item.can_input_indikator || row.item.is_tugas" -->
            <b-button
              size="sm"
              variant="danger"
              :disabled="row.item.is_validated == '1'"
              @click.stop="deletePeserta(row.item)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
            <b-button
              size="sm"
              variant="info"
              v-b-tooltip.hover
              title="Input Indikator Pemasaran"
              @click.stop="inputOmsetIndikator(row.item)"
            >
              <i class="fe fe-box"></i>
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
      title="Tambah Peserta Event Pemasaran"
      size="xl"
      id="peserta-pp"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
      v-model="showTambahPesertaForm"
    >
      <EventFormPeserta
        :key="showTambahPesertaFormKey"
        :eventid="pemasaran.slug_path"
        @submitted="submittedTambahPeserta"
      ></EventFormPeserta>
    </b-modal>
    <b-modal
      title="Detail Peserta"
      size="lg"
      id="dtl-pp"
      hide-footer
      no-close-on-backdrop
      no-close-on-esc
      no-enforce-focus
      centered
      v-model="showDetail"
    >
      <DetailPeserta :pemasarans="pemasaran" :peserta-event="selectedPeserta.slug_path" :peserta-id="selectedPeserta.peserta_id"></DetailPeserta>
    </b-modal>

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
        :peserta="this.selectedPeserta"
        @cancelled="closeEventIndikatorForm"
        @submitted="submitedEventIndikatorForm"
      ></event-indikator-form>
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
import { createNamespacedHelpers } from 'vuex'
import InsertOmsetHarian from '@/backend/views/parts/InsertOmsetPesertaEvent.vue'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pemasaranpeserta')

export default {
  name: 'PesertaPemasaranList',
  components: {
    EventFormPeserta: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ '../event/pendamping/EventFormPeserta'
      ),
    DetailPeserta: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ '../event/pendamping/DetailPeserta'
      ),
    EventIndikatorForm: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ './EventPesertaIndikatorForm'
      ),
      InsertOmsetHarian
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
      showDetail: false,
      selectedPeserta: {},
      showTambahPesertaForm: false,
      showTambahPesertaFormKey: 0,
      showEventIndikatorForm: false,
      showEventIndikatorKey: 0,
      inputFormKey: 0,
      selectedItem: {},
      showInputForm: false,
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: '#' },
        // {
        //   key: 'photo',
        //   label: 'Foto',
        //   class: 'text-center',
        //   sortable: false
        // },
        {
          key: 'nik',
          label: 'NIK',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'nama',
          label: 'Nama',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'usaha',
          label: 'Usaha',
          class: 'text-left nowrap',
          sortable: true
        },
        {
          key: 'pendamping',
          label: 'Pendamping',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'pemasaran',
          label: 'Ikut Pemasaran',
          class: 'text-center text-wrap',
          sortable: true
        },
        {
          key: 'validasi_peserta',
          label: 'Verifikasi',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'validasi',
          label: 'Indikator',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'terdaftar_pkt',
          label: 'Peserta Jakpreneur',
          class: 'text-center text-wrap',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tgl Daftar',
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
      },
      pendamping() {
        let pendamping = _.map(this.pemasaran.pendamping_detail, 'nama').join(',')

        return pendamping
      },
      pendampingDinas(){
        let pendampingDinas = _.map(this.pemasaran.pendamping_dinas_detail, 'nama').join(',')

        return pendampingDinas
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
    tambahPeserta(item) {
      //tampilkan popup daftar peserta yang bisa ditambahkan sebagai peserta pemasaran
      this.showTambahPesertaFormKey += 1
      this.showTambahPesertaForm = true
    },
    submittedTambahPeserta() {
      this.showTambahPesertaForm = false
      this.reloadData()
    },
    async deletePeserta(item) {
      const { value: accept } = await this.$app.swal({
        text: 'Anda akan menghapus peserta pemasaran "' + item.nama + '"',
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
        //menghapus peserta pemasaran tersebut
        const model = {
          model: item.slug_path
        }
        this.hapusPeserta(model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.reloadData()
          }
        })
      }
    },
    async showDetailPeserta(item) {
      this.selectedPeserta = item;
      this.showDetail = true;
    },
    closeEventIndikatorForm() {
      this.showEventIndikatorForm = false
    },
    submitedEventIndikatorForm() {
      this.showEventIndikatorForm = false
      this.reloadData()
    },
    inputIndikator(item) {
      //buka form input indikator
      this.selectedPeserta = item
      this.showEventIndikatorKey += 1
      this.showEventIndikatorForm = true
    },
    inputOmsetIndikator(item) {
      //buka form input indikator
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
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
