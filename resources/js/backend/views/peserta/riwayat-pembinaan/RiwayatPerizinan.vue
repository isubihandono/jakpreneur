<template>
  <div>
    <template v-if="!isMobile">
      <b-card no-body>
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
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
        </b-table>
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
            variant="success"
            class="btn-pill mt-n4 mr-n1"
            @click="cekPerizinanPtsp()"
            style="transform:scale(.9)"
          >
            <i class="fe fe-check"></i> Cek Perizinan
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
import mobilelist from '@/backend/mixins/mobilelist'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const perizinanStore = createNamespacedHelpers('pesertaperizinan')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'RiwayatPerizinan',
  mixins: [mobilelist],
  props: {
    pesertaId: {
      type: [String, Number],
      default: null
    },
    userId:{
      type: String
    }
  },
  data() {
    return {
      stacked: false,
      searchText: '',
      fields: [
        // { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'no', label: '#' },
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
      cekPtsp: 'cekPerizinanPtsp'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...perizinanStore.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),
    cekPerizinanPtsp() {
      this.cekPtsp({ pks: this.pksLatest.slug_path }).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          this.$app.noty.success(_.get(response, 'message'))
          this.reloadData()
        }
      })
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      let peserta_id = !this.$app.user.is_peserta ? this.pesertaId : _.get(this.pksLatest, 'peserta_id')
    //  alert(peserta_id);
      this.getDataList({
        search: this.searchText,
        peserta_id: peserta_id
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
