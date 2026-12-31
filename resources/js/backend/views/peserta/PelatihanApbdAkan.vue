<template>
  <div>
    <template v-if="!isMobile">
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
      <b-card>
        <template slot="header">
          <h3 class="card-title px-0">
            Daftar pelatihan yang akan diselenggarakan
          </h3>
          <div class="card-options">
            <b-button
              size="sm"
              class="btn-pill btn-google"
              v-b-tooltip.hover
              title="Refresh Data"
              @click="reloadDataPelatihanAktif()"
            >
              <i class="fe fe-refresh-cw"></i>
            </b-button>
          </div>
        </template>
        <b-card-body class="p-0">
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
              {{ row.item.pelatihan.lokasi }}
            </template>
            <template slot="nama" slot-scope="row">
              <span v-text="row.item.pelatihan.nama"></span> (<span
                v-text="row.item.nama"
                class="text-small font-italic"
              ></span
              >)
            </template>
            <template slot="jadwal" slot-scope="row">
              {{ row.item.mulai | formatDateNoTime }} s/d
              {{ row.item.selesai | formatDateNoTime }}
            </template>
            <template slot="skpd" slot-scope="row">
              {{ row.item.pelatihan.skpd.nama }}
              <b-badge
                v-if="!_.isEmpty(row.item.pelatihan.skpd.alamat)"
                v-text="row.item.pelatihan.skpd.alamat"
              ></b-badge>
            </template>
            <template slot="actions" slot-scope="row">
              <b-button
                :disabled="pksLatest == null"
                size="sm"
                variant="danger"
                v-b-tooltip.hover
                title="Ikuti Pelatihan"
                @click.stop="mendaftarPelatihan(row.item)"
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
    </template>
    <template v-if="isMobile">
      <div class="pt-0 pl-3 pr-3 pb-3 bg-white">
        <div class="float-right">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mt-n8 mr-2"
            @click.stop="reloadDataPelatihanAktif()"
            style="transform:scale(.9)"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
        <data-list-mobile
          ref="datasourceMobile"
          @context-mobile-changed="onContextMobileChanged"
          title="Pelatihan APBD yang akan diselenggarakan"
          :paging="true"
          :pagination="pagination"
          :filter="false"
          :items="dataItems"
          :search="false"
          sort-by="created_at"
          :sort-desc="true"
          :loading="loading"
        >
          <template slot="title" slot-scope="row">
            <div class="mb-0">
              <span v-text="row.item.pelatihan.nama"></span> (<span
                v-text="row.item.nama"
                class="text-small font-italic"
              ></span
              >)
            </div>
            <br />
            <div class="text-muted small mb-0">
              {{ row.item.pelatihan.skpd.nama }}
            </div>
          </template>

          <!-- <template slot="action-delete" slot-scope="row">
            <b-dropdown-item class="text-danger" @click.stop="onDeleteMobile(row.item.slug_path)">Hapus</b-dropdown-item>
          </template> -->
          <template slot="action-edit" slot-scope="row">
            <b-dropdown-item @click.stop="mendaftarPelatihan(row.item)"
              ><i class="fe fe-check-circle"></i> Pilih</b-dropdown-item
            >
          </template>
          <template slot="detail" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Lokasi</strong>
              {{ row.item.pelatihan.lokasi }}
            </div>
            <div class="small">
              <strong class="small d-block">Jadwal</strong>
              {{ row.item.mulai | formatDateNoTime }} s/d
              {{ row.item.selesai | formatDateNoTime }}
            </div>
          </template>
        </data-list-mobile>
        <b-pagination
          v-if="pagination.total > pagination.perPage"
          :total-rows="pagination.total"
          :per-page="pagination.perPage"
          v-model="pagination.page"
          class="justify-content-center pagination-mobile"
          @input="gantiPage"
        ></b-pagination>
      </div>
    </template>
  </div>
</template>

<script>
import mobilelist from '../../mixins/mobilelist'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pelatihanStore = createNamespacedHelpers('pesertaPelatihan')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PesertaPelatihanSudah',

  mixins: [mobilelist],
  data() {
    return {
      stacked: false,
      fields: [
        { key: 'actions', label: 'Aksi', class: 'nowrap' },
        // { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama Pelatihan',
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
          class: 'text-left',
          sortable: true
        },
        {
          key: 'skpd',
          label: 'Penyelenggara',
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
    ...pelatihanStore.mapState({
      dataItems: 'pelatihanApbdAkan',
      loading: 'loadingPelatihanApbdAkan',
      loadingMendaftar: 'loading',
      pagination: 'paginationPelatihanApbdAkan'
    }),
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
    }),
    isMobile() {
      if (this.$mq == 'tablet' || this.$mq == 'mobile') {
        return true
      }
      return false
    }
  },
  created() {
    if (_.isEmpty(this.dataItems)) this.reloadDataPelatihanAktif()
    if (_.isEmpty(this.pksLatest)) this.getPksLatest()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pelatihanStore.mapActions({
      getPelatihanApbdAkan: 'queryPelatihanApbdAkan',
      ikutPelatihanApbd: 'mendaftarPelatihanApbd'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pelatihanStore.mapMutations({
      setPage: 'setPagePelatihanApbdAkan',
      setPerPage: 'setItemsPerPagePelatihanApbdAkan'
    }),
    reloadDataPelatihanAktif() {
      this.getPelatihanApbdAkan({
        skpd: _.get(this.$app.user, 'profil.skpd.id'),
        peserta_id: this.pksLatest.peserta_id
      })
    },
    async mendaftarPelatihan(item) {
      //hapus peserta kelompok sasaran aktif
      const { value: accept } = await this.$app.swal({
        text:
          'Anda akan mendaftar untuk mengikuti pelatihan "' +
          item.nama +
          '" di ' +
          item.pelatihan.skpd.nama,
        // type: 'warning',
        input: 'checkbox',
        inputValue: 0,
        inputPlaceholder:
          'Dengan ini menyatakan bahwa saya setuju untuk mengikuti pelatihan tersebut.',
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
        //mendaftar pelatihan tersebut
        const model = {
          peserta_id: this.pksLatest.peserta_id,
          peserta_kelompok_sasaran_id: this.pksLatest.id,
          pelatihan_id: item.pelatihan.id,
          pelatihan_angkatan_id: item.id
        }
        this.ikutPelatihanApbd(model).then(value => {
          if (!value.status) {
            this.$app.errorAlert(_.get(value, 'message'))
          } else {
            this.$app.noty.success(_.get(value, 'message'))
            this.$emit('mendaftar', true)
          }
        })
      }
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadDataPelatihanAktif()
    }
  }
}
</script>

<style lang="scss" scoped></style>
