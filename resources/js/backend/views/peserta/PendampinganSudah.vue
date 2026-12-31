<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Jadwal Pendampingan yang diikuti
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
          <template slot="lokasi" slot-scope="row">
            {{ _.get(row, 'item.pendampingan.lokasi') }}
          </template>
          <template slot="nama" slot-scope="row">
            <b-btn
              variant="light"
              v-b-toggle="'p' + row.index"
              class="m-0 pb-0 text-left"
            >
              <h5 class="nowrap">
                {{ _.get(row, 'item.pendampingan.nama') }}
                <i class="fe fe-chevrons-down"></i>
              </h5>
            </b-btn>
            <b-collapse :id="'p' + row.index">
              <b-badge pill class="p-2 btn-orange">{{
                _.get(row, 'item.pendampingan.cara')
              }}</b-badge>
              <p>
                {{ _.get(row, 'item.pendampingan.keterangan') }}
              </p>
            </b-collapse>
          </template>
          <template slot="jadwal" slot-scope="row">
            <span>
              {{
                _.get(row, 'item.pendampingan.mulai.date') | formatDateNoTime
              }}
            </span>
          </template>
          <template slot="skpd" slot-scope="row">
            <h6>
              {{ _.get(row, 'item.pendampingan.skpd.nama') }}
            </h6>
          </template>
          <template slot="status_absensi" slot-scope="row">
            <b-badge
              pill
              :class="{
                'p-2': true,
                'btn-bitbucket': row.value == 'menunggu' ? true : false,
                'btn-green': row.value == 'hadir' ? true : false,
                'btn-red': row.value == 'absen' ? true : false,
                shadow: true
              }"
            >
              {{ row.item.status_absensi }}
            </b-badge>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              :disabled="pksLatest == null"
              v-if="bisaDihapus(row.item.pendampingan)"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Hapus Pendampingan"
              @click.stop="hapusPendaftaran(row.item)"
            >
              <i class="fe fe-x-circle"></i> Batal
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
  </div>
</template>

<script>
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pendampinganStore = createNamespacedHelpers('pesertapendampingan')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PendampinganSudah',
  props: {
    forceReload: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
      stacked: false,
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
          key: 'status_absensi',
          label: 'Status Absensi',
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
      dataItems: 'pendampinganSudah',
      loading: 'loadingPendampinganSudah',
      pagination: 'paginationPendampinganSudah'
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
    ...pendampinganStore.mapActions({
      getDataList: 'queryPendampinganSudah',
      hapus: 'delete'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pendampinganStore.mapMutations({
      setPage: 'setPagePendampinganSudah',
      setPerPage: 'setItemsPerPagePendampinganSudah'
    }),
    bisaDihapus(item) {
      if (item.status_absensi != 'menunggu') return false
      //bisa dibatalkan jika pelatihan belum mulai
      const sudah = moment().isSameOrAfter(moment(item.mulai.date,'YYYY-MM-DD'))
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
        title: 'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        text:
          'Anda akan menghapus pendaftaran pendampingan "' +
          item.pendampingan.nama +
          '" di ' +
          item.pendampingan.lokasi,
        // type: 'warning',
        input: 'checkbox',
        inputValue: 0,
        inputPlaceholder:
          'Dengan ini menyatakan bahwa saya setuju untuk MENGHAPUS pendaftaran pendampingan tersebut.',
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
        //hapus pendaftaran pendampingan tersebut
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
.modal-body {
  padding: 0;
}
</style>
