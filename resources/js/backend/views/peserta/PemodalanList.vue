<template>
  <div>
    <b-card no-body>
      <b-card-body>
        <b-tabs
        nav-class="font-weight-bold text-uppercase"
        pills
        active-nav-item-class="font-weight-bold text-uppercase btn-google"
        >
        <b-tab title="Input Pemodalan" active title-link-class="btn-outline-danger">
          <sumber-pemodalan :pks="this.pksLatest.slug_path"></sumber-pemodalan>
        </b-tab>
        <b-tab title="Ajukan Pemodalan" title-link-class="btn-outline-danger">
          <pemodalan-pengajuan-list :pks="this.pksLatest.slug_path"></pemodalan-pengajuan-list>
        </b-tab>
      </b-tabs>
    </b-card-body>
  </b-card>
</div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')
const pemodalanStore = createNamespacedHelpers('pemodalanIntegrasi')

export default {
  name: 'PemodalanList',
  components: {
    SumberPemodalan: () =>
    import(
    /* webpackChunkName: "backend-peserta" */ '../aktivitas/PemodalanUsahaList'
    ),
    PemodalanPengajuanList: () =>
    import(
    /* webpackChunkName: "backend-peserta" */ '../aktivitas/PemodalanPengajuanList'
    )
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
    ...pemodalanStore.mapActions({
      getDataList: 'queryItems',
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
      this.getDataList({
        search: this.searchText,
        id_profil: _.get(this.$app.user, 'profil.id')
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
        if (data.status) {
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
        if (data.status) {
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
      let number_string = angka.replace(/[^,\d]/g, '').toString(),
        split = number_string.split(','),
        sisa = split[0].length % 3,
        rupiah = split[0].substr(0, sisa),
        ribuan = split[0].substr(sisa).match(/\d{3}/gi),
        separator = sisa

      // tambahkan titik jika yang di input sudah menjadi angka ribuan
      if (ribuan) {
        separator = sisa ? '.' : ''
        rupiah += separator + ribuan.join('.')
      }

      rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah
      return prefix == undefined
        ? `Rp. ${rupiah}`
        : rupiah
        ? `Rp. ${rupiah}`
        : ``
    }
  }
}
</script>

<style lang="scss" scoped></style>
