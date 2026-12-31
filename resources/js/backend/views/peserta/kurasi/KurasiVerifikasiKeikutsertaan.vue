<template>
  <div>
    <b-card no-body header-class="p-0">
      <template slot="header">
        <h3 class="card-title px-0">
          Verifikasi Keikutsertaan Kurasi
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
          <template slot="penyelenggara" slot-scope="row">
            <span>
              {{ row.item.penyelenggara ? row.item.penyelenggara.nama : '-' }}
            </span>
          </template>
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2" v-if="row.item.jadwal_pendaftaran_mulai">
              <div class="font-weight-bold small mb-0">Pendaftaran</div>
              <small>
                {{ row.item.jadwal_pendaftaran_mulai | formatDateNoTime }} s/d
                {{ row.item.jadwal_pendaftaran_selesai | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Pelaksanaan</div>
              <small>
                {{ row.item.jadwal_pelaksanaan_mulai | formatDateNoTime }} s/d
                {{ row.item.jadwal_pelaksanaan_selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="nama_penyelenggara" slot-scope="row">
            <div class="font-weight-bold small mb-0">{{ _.get(row.item, 'penyelenggara') }}</div>
          </template>
          <template slot="status_keikutsertaan" slot-scope="row">
            <template v-if="row.item.status_keikutsertaan">
              <b-badge
                size="sm"
                :variant="row.item.status_keikutsertaan.color"
              >
                {{ row.item.status_keikutsertaan.nama }}
              </b-badge>
            </template>
            <template v-else>-</template>
          </template>
          <template slot="actions" slot-scope="row">
            <template v-if="row.item.status_keikutsertaan.id == '0'">
              <b-button
                size="sm"
                variant="success"
                @click="prosesVerifikasi(row.item, 'accept')"
              >
                <i class="fe fe-check"></i> Ikut
              </b-button>
              <b-button
                size="sm"
                variant="danger"
                @click="prosesVerifikasi(row.item, 'reject')"
              >
                <i class="fe fe-x"></i> Tidak Ikut
              </b-button>
            </template>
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
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
import moment from 'moment'
const appStore = createNamespacedHelpers('app')
const kurasiStore = createNamespacedHelpers('pesertakurasi')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'KurasiVerifikasiKeikutsertaan',
  components: {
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
          key: 'nama_kurasi',
          label: 'Nama Kurasi',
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
          key: 'status_keikutsertaan',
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
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir',
      profil_usaha: 'profilUsaha',
      loadingProfilUsaha: 'loadingProfilUsaha'
    }),
    ...kurasiStore.mapState({
      dataItems: 'kurasiVerifikasi',
      loading: 'loadingKurasiVerifikasi',
      loadingMendaftar: 'loading',
      pagination: 'paginationKurasiVerifikasi'
    })
  },
  created() {
    if (_.isEmpty(this.dataItems)) this.reloadData()
    if (_.isEmpty(this.pksLatest)) this.getPksLatest()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...kurasiStore.mapActions({
      getDataList: 'queryKurasiVerifikasi',
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...kurasiStore.mapMutations({
      setPage: 'setPageKurasiVerifikasi',
      setPerPage: 'setItemsPerPageKurasiVerifikasi'
    }),
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        skpd: _.get(this.$app.user, 'profil.skpd.id')
      })
    },
    searchData() {
      this.reloadData()
    },
    async prosesVerifikasi(item, type) {
      let msg = type == 'accept' ? 'Mengikuti' : 'Menolak'
      let ask = await this.$app.swal({
        title:'Apakah anda yakin?',
        html:`Ingin <strong>${msg}</strong> kurasi <strong>${item.nama_kurasi}</strong>`,
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.'
      })

      if (ask.value) {
        try {
          // this.loading = true
          let { data } = await this.$http.post(
            this.$app.route('admin.peserta-kurasi.verifikasi-ikutserta', {id:item.slug_path}), {action:type}
          )
          // this.loading = false
          this.reloadData()
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    onCloseModal() {
      this.showModalDetail = false
    }
  },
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
