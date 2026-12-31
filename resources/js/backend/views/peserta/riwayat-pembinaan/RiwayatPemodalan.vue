<template>
  <div>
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
        <template slot="nomor" slot-scope="row">
          <span>{{ row.index + 1 }}</span>
        </template>
        <template slot="nama" slot-scope="row">
          <h6>{{ row.item.peserta.nama }}</h6>
          <p class="m-0">NIK: {{ row.item.peserta.nik }}</p>
          <p class="m-0">Alamat: {{ row.item.peserta.alamat }}</p>
        </template>
        <template slot="jangka_waktu" slot-scope="row">
          {{ row.item.tenor_pengajuan }} Bulan
        </template>
        <template slot="asal_modal" slot-scope="row">
          <p>{{ row.item.investor }}</p>
          <p>{{ row.item.nomor_pengajuan }}</p>
        </template>
        <template slot="nilai_modal" slot-scope="row">
          {{ formatRupiah(row.item.nominal_pengajuan) }}
        </template>
        <template slot="status" slot-scope="row">
          <b-badge
            pill
            :class="{
              'p-2': true,
              shadow: true
            }"
          >
            {{ row.item.statusPemodalan.label }} ({{ row.item.statusPemodalan.status }})
          </b-badge>
          <br>
          <b-button
            variant="info"
            size="sm"
            v-b-tooltip.hover.top="'Cek Status'"
            class="text-uppercase mt-1 shadow"
            @click="cekStatusPengajuan(row.item)"
          >
            <template v-if="!loadingStatus">
              Cek Status
            </template>
            <template v-else>
              Proses...
            </template>
          </b-button>
        </template>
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
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')
const pemodalanStore = createNamespacedHelpers('pemodalanIntegrasi')

export default {
  name: 'RiwayatPemodalan',
  props: {
    pesertaId: {
      type: [String, Number],
      default: null
    },
  },
  data(){
    return {
      stacked: false,
      fields: [
        { key: 'nomor', label: '#', sortable: false },
        {
          key: 'status',
          label: 'Tahapan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'asal_modal',
          label: 'Asal Modal',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'nilai_modal',
          label: 'Nominal',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'jangka_waktu',
          label: 'Jangka Waktu',
          class: 'text-left',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Pengajuan',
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
    ...pemodalanStore.mapState({
      dataItems: 'items',
      loading: 'loading',
      periode: 'periode',
      pagination: 'pagination',
      loadingValidasi: state => model => {
        return state['loadingValidasi' + model]
      }
    }),
  },
  created() {
    if (_.isEmpty(this.pksLatest)) this.getPksLatest()
    if (_.isEmpty(this.dataItems)) this.reloadData()
  },
  methods: {
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pemodalanStore.mapActions({
      getDataList: 'queryItemsPemodalan',
      validasiInput: 'validasiInput'
    }),
    ...pemodalanStore.mapMutations({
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
      let peserta_id = !this.$app.user.is_peserta ? this.pesertaId : _.get(this.pksLatest, 'peserta_id')
      this.getDataList({
        search: this.searchText,
        peserta_id: peserta_id,
      })
    },
    searchData() {
      this.setPage(1)
      this.reloadData()
    },
    async showDetailPengajuan(item) {
      const param = {
        id: item.id
      }
      this.showDetail = true
      try {
        this.loadingDetail = true
        let url = `/api/pemodalan/get-status?id=${item.id}`
        let { data } = await this.$http.get(url)
        if(data.status){
          this.detailPengajuan = data.data
        }
        this.loadingDetail = false
      } catch (error) {
        this.loadingDetail = false
        this.showDetail = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    async cekStatusPengajuan(item) {
      const param = {
        id: item.id
      }
      try {
        this.loadingStatus = true
        let url = `/api/pemodalan/update-status`
        let { data } = await this.$http.post(url, param)
        if(data.status){
          this.reloadData()
        }
        this.loadingStatus = false
      } catch (error) {
        this.loadingStatus = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    formatRupiah(angka, prefix) {
      let number_string = angka.replace(/[^,\d]/g, "").toString(),
      split = number_string.split(","),
      sisa = split[0].length % 3,
      rupiah = split[0].substr(0, sisa),
      ribuan = split[0].substr(sisa).match(/\d{3}/gi),
      separator = sisa;

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if (ribuan) {
        separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
      }

      rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
      return prefix == undefined ? `Rp. ${rupiah}` : rupiah ? `Rp. ${rupiah}` : ``;
    },
  },
}
</script>

