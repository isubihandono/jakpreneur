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
          <template slot="no" slot-scope="row">
            <span>{{ row.index + 1 }}</span>
          </template>
          <template slot="periode" slot-scope="row">
            {{ row.item.bulan | namaBulan }} {{ row.item.tahun }}
          </template>
          <template slot="aset" slot-scope="row">
            {{ row.item.aset | numeral('0,0') }}
          </template>
          <template slot="kewajiban" slot-scope="row">
            {{ row.item.kewajiban | numeral('0,0') }}
          </template>
          <template slot="laba" slot-scope="row">
            {{ row.item.laba | numeral('0,0') }}
          </template>
          <template slot="modal" slot-scope="row">
            <span> {{ row.item.modal | numeral('0,0') }} </span>
          </template>
          <template slot="status" slot-scope="row">
            <b-badge
              pill
              v-if="row.value == 'menunggu'"
              variant="secondary"
              class="text-uppercase p-2 shadow btn-bitbucket"
            >
              {{ row.value }}
            </b-badge>
            <b-badge
              pill
              v-if="row.value == 'tervalidasi'"
              variant="success"
              class="text-uppercase p-2 shadow btn-green"
            >
              {{ row.value }}
            </b-badge>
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
    </template>
    <template v-if="isMobile">
      <div class="p-6 bg-white">
        <data-list-mobile
          ref="datasourceMobile"
          @context-mobile-changed="onContextMobileChanged"
          search-route="admin.laporan-keuangan.list"
          :args-route="{pks: this.$app.user.profil.pks.slug_path}"
          title="Laporan Keuangan"
          :paging="true"
          :filter="false"
          :items="dataLoadProviderMobile"
          :search="true"
          sort-by="created_at"
          :sort-desc="false"
          :mobile-view="true"
          :skpd="false"
          :peserta-id="false"
        >
          <template slot="title" slot-scope="row">
            <div class="mb-0">
              <span>Pariode : </span>
              {{ row.item.bulan | namaBulan }} {{ row.item.tahun }}
            </div>
          </template>
          <template slot="detail" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Aset</strong>
              {{ row.item.aset | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Kewajiban</strong>
              {{ row.item.kewajiban | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Laba</strong>
              {{ row.item.laba | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Modal</strong>
              {{ row.item.modal | numeral('0,0') }}
            </div>
            <div class="small">
              <strong class="small d-block">Status</strong>
              <b-badge
                pill
                v-if="row.item.status == 'menunggu'"
                variant="secondary"
                class="text-uppercase p-2 shadow btn-bitbucket"
              >
                Menunggu
              </b-badge>
              <b-badge
                pill
                v-if="row.item.status == 'tervalidasi'"
                variant="success"
                class="text-uppercase p-2 shadow btn-green"
              >
                Tervalidasi
              </b-badge>
            </div>
          </template>
        </data-list-mobile>
      </div>
    </template>
    <b-modal
      size="lg"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Data Pendampingan"
      v-model="showInputForm"
      content-class="shadow p-0"
    >
      <laporan-keuangan-form
        :key="inputFormKey"
        :item="selectedItem"
        :pks="pksLatest"
        :is-new="isNew"
        @submitted="closeInputForm"
        @cancelled="closeInputForm"
      ></laporan-keuangan-form>
    </b-modal>
  </div>
</template>

<script>
import mobilelist from '@/backend/mixins/mobilelist'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const keuanganStore = createNamespacedHelpers('pesertalaporankeuangan')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PesertaLaporanKeuanganList',
  mixins: [mobilelist],
  props: {
    pksSlug: {
      type: String,
      default: null
    },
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
      inputFormKey: 0,
      selectedItem: {},
      isNew: false,
      showInputForm: false,
      stacked: false,
      searchText: '',
      fields: [
        { key: 'no', label: '#', class: 'text-right' },
        {
          key: 'periode',
          label: 'Periode',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'aset',
          label: 'Aset',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'kewajiban',
          label: 'Kewajiban/Hutang',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'modal',
          label: 'Modal',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'laba',
          label: 'Saldo Laba',
          class: 'text-right',
          sortable: false
        },
        {
          key: 'status',
          label: 'Status Approval',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Input',
          class: 'text-center',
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
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    ...keuanganStore.mapState({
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
    ...keuanganStore.mapActions({
      getDataList: 'queryItemsKeuangan',
      hapus: 'delete'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...keuanganStore.mapMutations({
      setPage: 'setPage',
      setPerPage: 'setItemsPerPage'
    }),
    bisaEdit(item) {
      //jika sudah divalidasi maka tidak bisa diedit
      if (item.status != 'menunggu') return false
      return true
    },
    bisaHapus(item) {
      //jika sudah divalidasi maka tidak bisa dihapus
      if (item.status != 'menunggu') return false
      return true
    },
    inputData() {
      //popup dialog input
      this.isNew = true
      this.selectedItem = {}
      this.inputFormKey += 1
      this.showInputForm = true
    },
    closeInputForm() {
      this.showInputForm = false
    },
    editData(item) {
      //popup edit item
      this.isNew = false
      this.selectedItem = item
      this.inputFormKey = item.id
      this.showInputForm = true
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      let peserta_id = !this.$app.user.is_peserta ? this.pesertaId : _.get(this.pksLatest, 'peserta_id')
      //alert('Laporan Keuangan');
      this.getDataList({
        search: this.searchText,
        peserta_id: peserta_id,
      })
    },
    searchData() {
      this.reloadData()
    },
    async hapusData(item) {
      const { value: accept } = await this.$app.swal({
        title:
          'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        text:
          'Anda akan menghapus data laporan keuangan periode ' +
          item.bulan +
          '-' +
          item.tahun,
        // type: 'warning',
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
          laporan_keuangan: item.slug_path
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
/* .modal-body {
  padding: 0;
} */
</style>
