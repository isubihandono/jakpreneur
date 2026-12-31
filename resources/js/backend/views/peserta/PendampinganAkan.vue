<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Jadwal Pendampingan yang akan diselenggarakan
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
        <ve-loading :active="loadingMendaftar" :is-full-screen="false">
          <b-card bg-variant="danger" no-body>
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
              :disabled="pksLatest == null"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Ikuti Pendampingan"
              @click.stop="mendaftarPendampingan(row.item)"
            >
              <i class="fe fe-check-circle"></i> Pilih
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
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pendampinganStore = createNamespacedHelpers('pesertapendampingan')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PendampinganAkan',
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
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    ...pendampinganStore.mapState({
      dataItems: 'pendampinganAkan',
      loading: 'loadingPendampinganAkan',
      loadingMendaftar: 'loadingMendaftar',
      pagination: 'paginationPendampinganAkan'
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
    ...pendampinganStore.mapActions({
      getDataList: 'queryPendampinganAkan',
      mendaftar: 'mendaftarPendampingan'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pendampinganStore.mapMutations({
      setPage: 'setPagePendampinganAkan',
      setPerPage: 'setItemsPerPagePendampinganAkan'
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
    async mendaftarPendampingan(item) {
      //hapus peserta kelompok sasaran aktif
      const { value: accept } = await this.$app.swal({
        text:
          'Anda akan mendaftar untuk mengikuti pendampingan "' +
          item.nama +
          '" di ' +
          item.lokasi,
        // type: 'warning',
        input: 'checkbox',
        inputValue: 0,
        inputPlaceholder:
          'Dengan ini menyatakan bahwa saya setuju untuk mengikuti pendampingan tersebut.',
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
        confirmButtonText: 'Ya! Ikuti.'
      })

      if (accept) {
        //mendaftar pendampingan tersebut
        const model = {
          peserta_id: this.pksLatest.peserta_id,
          peserta_kelompok_sasaran_id: this.pksLatest.id,
          pendampingan_id: item.id
        }
        this.mendaftar(model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$emit('mendaftar', true)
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
