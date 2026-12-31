<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Pengajuan Eorder
        </h3>
        <div class="card-options">
          <b-button
            :to="{
              name: 'pengajuan_eorder_create',
              params: { pks: pksLatest.slug_path }
            }"
            class="btn-pill text-uppercase mr-1 btn-youtube shadow"
            v-b-tooltip.hover
            title="Ajukan Eorder"
            size="sm"
            pill
          >
            <i class="fe fe-plus-circle"></i> Ajukan Eorder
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
      <b-card-body>
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>
        <!-- <permohonan-pemodalan :pks="pksLatest.slug_path"></permohonan-pemodalan> -->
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
        </b-table>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')
const eorderStore = createNamespacedHelpers('pemodalanIntegrasi')
import Timeline from '../../components/Timeline'

export default {
  name: 'EorderList',
  components: {
    Timeline
  },
  data() {
    return {
      stacked: false,
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        { key: 'nomor', label: '#', sortable: false },
        {
          key: 'nik',
          label: 'Nik Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Pemilik',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'ponsel',
          label: 'Ponsel Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'tanggal_daftar',
          label: 'Tanggal Daftar Peserta',
          class: 'text-left',
          sortable: true
        }
      ],
      showDetail: false,
      detailPengajuan: null,
      loadingDetail: false,
      loadingStatus: false
    }
  },
  computed: {
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    ...eorderStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      periode: 'periode',
      pagination: 'pagination',
      loadingValidasi: state => model => {
        return state['loadingValidasi' + model]
      }
    })
  },
  created() {
    if (_.isEmpty(this.pksLatest)) this.getPksLatest()
    if (_.isEmpty(this.dataItems)) this.reloadData()
  },
  methods: {
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...eorderStore.mapActions({
      getDataList: 'queryItemsEorder',
      validasiInput: 'validasiInput'
    }),
    ...eorderStore.mapMutations({
      setPage: 'setPage',
      setPeriode: 'setPeriode',
      setPerPage: 'setItemsPerPage'
    }),
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    pilihPeriode(tahun) {
      this.selectedPeriode = tahun
      this.setPeriode(tahun)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        id_profil: _.get(this.$app.user, 'profil.id')
      })
    },
    searchData() {
      this.setPage(1)
      this.reloadData()
    }
  }
}
</script>
