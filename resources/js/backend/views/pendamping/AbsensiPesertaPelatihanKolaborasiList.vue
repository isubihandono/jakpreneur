<template>
  <div>
    <b-card no-body class="m-0">
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Absensi Peserta Pelatihan
        </h3>
        <div class="card-options">
          <b-button
            size="sm"
            class="btn-pill btn-youtube mr-1"
            v-b-tooltip.hover
            title="Tambah Peserta Pelatihan"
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
              {{ row.item.peserta.nama }}
            </h5>
            <b-badge pill class="p-2 btn-orange">{{ row.item.cara }}</b-badge>
          </template>
          <template slot="alamat" slot-scope="row">
            <span> {{ getAlamat(row.item.peserta) }} </span>
          </template>
          <template slot="status_absensi" slot-scope="row">
            <b-badge
              pill
              :class="{
                'text-uppercase': true,
                'p-2': true,
                'btn-bitbucket': row.value == 'menunggu' ? true : false,
                'btn-green': row.value == 'hadir' ? true : false,
                'btn-youtube': row.value == 'absen' ? true : false,
                shadow: true
              }"
            >
              {{ row.item.status_absensi }}
            </b-badge>
          </template>
          <template slot="created_at" slot-scope="row">
            <span> {{ row.item.created_at }}</span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-spinner
              v-if="loadingAbsensi(row.item.slug_path)"
              variant="primary"
              label="danger"
            ></b-spinner>
            <div v-else>
              <b-button
                size="sm"
                variant="outline-danger"
                class="mr-2"
                v-b-tooltip.hover
                title="Hapus Peserta"
                @click.stop="deletePeserta(row.item)"
              >
                <i class="fe fe-trash"></i>
              </b-button>
              <b-button
                size="sm"
                variant="success"
                @click.stop="absensiHadir(row.item)"
              >
                <i class="fe fe-user-check"></i> hadir
              </b-button>
              <b-button
                size="sm"
                variant="danger"
                @click.stop="absensiAbsen(row.item)"
              >
                <i class="fe fe-user-x"></i> absen
              </b-button>
            </div>
          </template>
        </b-table>
      </b-card-body>
      <b-card-footer>
        <!-- <b-button size="sm" variant="success" @click.stop="absensiHadirSemua()">
          <i class="fe fe-user-check"></i> hadir semua
        </b-button> -->
        <b-pagination
          v-if="pagination.total > pagination.perPage"
          :total-rows="pagination.total"
          :per-page="pagination.perPage"
          v-model="pagination.page"
          class="justify-content-center"
          @input="gantiPage"
        ></b-pagination>
      </b-card-footer>
      <b-modal
        size="xl"
        centered
        hide-header
        hide-footer
        hide-header-close
        no-close-on-backdrop
        title="Tambah Peserta"
        v-model="showSelectorPeserta"
        content-class="shadow p-0"
      >
        <selector-peserta
          :key="showSelectorPesertaKey"
          :skpd="selectedSkpd"
          select-mode="multi"
          @cancelled="closeSelectorPeserta"
          @submitted="tambahSelectedPeserta"
        ></selector-peserta>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pelatihanStore = createNamespacedHelpers('pesertapelatihankolaborasi')

export default {
  name: 'AbsensiPesertaPelatihanKolaborasiList',
  components: {
    SelectorPeserta: () =>
      import(
        /* webpackChunkName: "backend-pendamping" */ '../parts/SelectorPeserta'
      )
  },
  props: {
    pelatihan: {
      type: Object,
      default: () => {},
      required: true
    }
  },
  // components: {
  //   PelatihanForm: () =>
  //     import(/* webpackChunkName: "admin-ref" */ './PelatihanForm')
  // },
  data() {
    return {
      stacked: false,
      searchText: '',
      showSelectorPeserta: false,
      showSelectorPesertaKey: 0,
      selectedSkpd: {},
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: '#' },
        {
          key: 'photo',
          label: 'Foto',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'status_absensi',
          label: 'Status Absensi',
          class: 'text-center nowrap',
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
    ...pelatihanStore.mapState({
      dataItems(state) {
        return state['items' + this.pelatihan.slug_path]
      },
      loading: 'loading',
      // loadingSimpan: 'loadingSimpan',
      pagination(state) {
        return state['pagination' + this.pelatihan.slug_path]
      },
      loadingAbsensi: state => model => {
        return state['loadingAbsensi' + model]
      }
    }),
    ...pelatihanStore.mapGetters({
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
    ...pelatihanStore.mapActions({
      getDataList: 'queryItems',
      addPeserta: 'addPesertaMulti',
      absensiPeserta: 'absensiPeserta',
      hapusPeserta: 'deletePeserta'
    }),
    ...pelatihanStore.mapMutations({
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
      this.setPage({ payload: item, model: this.pelatihan.slug_path })
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        model: this.pelatihan.slug_path,
        search: this.searchText
      })
    },
    searchData() {
      this.reloadData()
    },
    tambahPeserta(item) {
      //tampilkan popup daftar peserta yang bisa ditambahkan sebagai peserta pelatihan
      this.showSelectorPesertaKey += 1
      this.selectedSkpd = _.get(this.$app, 'user.profil.skpd')
      this.showSelectorPeserta = true
    },
    absensiHadir(item) {
      const param = {
        model: this.pelatihan.slug_path,
        slug_path: item.slug_path,
        status_absensi: 'hadir'
      }
      this.absensiPeserta(param).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          // this.$app.noty.success(_.get(response, 'message'))
        }
      })
    },
    absensiHadirSemua() {
      //set status_absensi hadir
    },
    absensiAbsen(item) {
      //set status_absensi absen
      const param = {
        model: this.pelatihan.slug_path,
        slug_path: item.slug_path,
        status_absensi: 'absen'
      }
      this.absensiPeserta(param).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          // this.$app.noty.success(_.get(response, 'message'))
        }
      })
    },
    closeInputForm() {
      this.showInputForm = false
    },
    async deletePeserta(item) {
      const { value: accept } = await this.$app.swal({
        text:
          'Anda akan menghapus peserta pelatihan "' +
          item.peserta.nama +
          '"',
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
        //menghapus peserta pelatihan tersebut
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
    closeSelectorPeserta() {
      this.showSelectorPeserta = false
    },
    tambahSelectedPeserta(items) {
      //post tambah peserta
      const args = {
        model: this.pelatihan.slug_path,
        peserta_id: items,
        pelatihan_kolab_id: _.get(this.pelatihan, 'id'),
      }
      this.addPeserta(args).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          this.$app.noty.success(_.get(response, 'message'))
        }
      })

      this.showSelectorPeserta = false
    },
  }
}
</script>
<style lang="css">
.modal-body {
  padding: 0;
}
</style>
