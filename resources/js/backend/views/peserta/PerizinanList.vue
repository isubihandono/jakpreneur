<template>
  <div>
    <template v-if="!isMobile">
      <b-card no-body>
        <template slot="header">
          <h3 class="card-title px-0">
            Daftar Perizinan
          </h3>
          <div class="card-options">
            <!-- <b-button
              size="sm"
              class="btn-pill btn-youtube mr-1"
              v-b-tooltip.hover
              title="Cek Perizinan PTSP"
              @click="cekPerizinanPtsp()"
            >
              <i class="fe fe-check"></i> Cek Perizinan
            </b-button> -->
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
        <b-card-body>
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
            <!-- <template slot="no" slot-scope="row">
              <span>{{ row.index + 1 }}</span>
            </template> -->
            <!-- <template slot="lokasi" slot-scope="row">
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
            </template> -->
            <!-- <template slot="actions" slot-scope="row">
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
            </template> -->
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
          <!-- <b-button
            size="sm"
            variant="success"
            class="btn-pill mt-n4 mr-n1"
            @click="cekPerizinanPtsp()"
            style="transform:scale(.9)"
          >
            <i class="fe fe-check"></i> Cek Perizinan
          </b-button> -->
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
          search-route="admin.peserta-perizinan.list_perizinan"
          :args-route="{peserta_id: this.$app.user.profil.id}"
          title="Daftar Perizinan"
          :paging="true"
          :filter="false"
          :items="dataLoadProviderMobile"
          :search="true"
          sort-by="peserta_perizinan.created_at"
          :sort-desc="false"
          :mobile-view="true"
          :skpd="false"
          :peserta-id="false"
        >
          <template slot="title" slot-scope="row">
            <div class="mb-0">
              <span v-text="row.item.nama_usaha"></span>
            </div><br>
            <div class="text-muted small mb-0">
              {{ row.item.jenis_usaha }}
            </div>
          </template>

          <!-- <template slot="action-delete" slot-scope="row">
            <b-dropdown-item class="text-danger" @click.stop="onDeleteMobile(row.item.slug_path)">Hapus</b-dropdown-item>
          </template> -->
          <!-- <template slot="action-edit" slot-scope="row">
            <b-dropdown-item
              v-b-tooltip.hover
              title="Cek Perizinan PTSP"
              @click="cekPerizinanPtsp()"
            >
              <i class="fe fe-check"></i> Cek Perizinan
            </b-dropdown-item>
          </template> -->
          <template slot="jenis_usaha" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Jenis Perizinan</strong>
              {{ row.item.jenis_perizinan }}
            </div>
          </template>
          <template slot="alamat_usaha" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Alamat usaha</strong>
              {{ row.item.alamat_usaha }}
            </div>
          </template>
          <template slot="tanggal_sk" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Tanggal Izin Usaha</strong>
              {{ row.item.tanggal_sk }}
            </div>
          </template>
          <template slot="nomor" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Nomor Izin Usaha</strong>
              {{ row.item.nomor }}
            </div>
          </template>
        </data-list-mobile>
      </div>
    </template>
  </div>
</template>

<script>
import mobilelist from '../../mixins/mobilelist'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const perizinanStore = createNamespacedHelpers('pesertaperizinan')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PesertaPerizinanList',
  mixins: [mobilelist],
  data() {
    return {
      stacked: false,
      searchText: '',
      fields: [
        // { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        // { key: 'no', label: '#' },
        {
          key: 'nomor',
          label: 'Nomor Izin Usaha',
          sortable: false
        },
        {
          key: 'tanggal_sk',
          label: 'Tanggal Perizinan',
          sortable: false
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: true
        },
        {
          key: 'jenis_perizinan',
          label: 'Jenis Perizinan',
          sortable: true
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: false
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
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
    ...perizinanStore.mapState({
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
    ...perizinanStore.mapActions({
      getDataList: 'queryItems',
      // cekPtsp: 'cekPerizinanPtsp'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...perizinanStore.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),
    // cekPerizinanPtsp() {
    //   this.cekPtsp({ pks: this.pksLatest.slug_path }).then(response => {
    //     if (!response.status) {
    //       this.$app.errorAlert(_.get(response, 'message'))
    //     } else {
    //       this.$app.noty.success(_.get(response, 'message'))
    //       this.reloadData()
    //     }
    //   })
    // },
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
    }
  }
}
</script>
<style lang="css">
/* .modal-body {
  padding: 0;
} */
</style>
