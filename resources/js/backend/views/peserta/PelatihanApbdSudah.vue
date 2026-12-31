<template>
  <div>
    <template v-if="!isMobile">
      <ve-loading
        :active="loadingApbdSudah"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <b-card>
        <template slot="header">
          <h3 class="card-title px-0">Daftar pelatihan yang diikuti</h3>
          <div class="card-options">
            <b-button
              size="sm"
              class="btn-pill btn-google"
              v-b-tooltip.hover
              title="Refresh Data"
              @click="reloadDataPelatihan()"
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
              <div v-text="row.item.pelatihan.nama"></div>
              <small class="font-weight-bold">Angkatan</small>
              <div
                v-text="row.item.angkatan ? row.item.angkatan.nama : '-'"
                class="text-small font-italic"
              ></div>
            </template>
            <template slot="jadwal" slot-scope="row">
              <template v-if="row.item.angkatan">
                {{ row.item.angkatan.mulai | formatDateNoTime }} s/d
                {{ row.item.angkatan.selesai | formatDateNoTime }}
              </template>
            </template>
            <template slot="status" slot-scope="row">
              <b-badge
                pill
                :class="{
                  'text-uppercase': true,
                  'p-2': true,
                  'btn-bitbucket': row.value == 'menunggu' ? true : false,
                  'btn-green': row.value == 'hadir' ? true : false,
                  'btn-red': row.value == 'absen' ? true : false,
                  shadow: true
                }"
              >
                {{ row.item.status }}
              </b-badge>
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
                v-if="bisaDibatalkan(row.item)"
                size="sm"
                variant="danger"
                v-b-tooltip.hover
                :title="$t('buttons.delete')"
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
    </template>
    <template v-if="isMobile">
      <div class="pt-0 pl-3 pr-3 pb-3 bg-white">
        <div class="float-right">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill mt-n8 mr-2"
            @click.stop="reloadDataPelatihan()"
            style="transform:scale(.9)"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
        <data-list-mobile
          ref="datasourceMobile"
          @context-mobile-changed="onContextMobileChanged"
          title="Pelatihan APBD yang diikuti"
          :paging="true"
          :pagination="pagination"
          :filter="false"
          :items="dataItems"
          :search="false"
          sort-by="created_at"
          :sort-desc="true"
          :loading="loadingApbdSudah"
        >
          <template slot="title" slot-scope="row">
            <div class="mb-0">
              <span v-text="row.item.pelatihan.nama"></span> (<span
                v-text="row.item.angkatan.nama"
                class="text-small font-italic"
              ></span
              >)
            </div>
            <div class="text-muted small mb-0">
              {{ row.item.pelatihan.skpd.nama }}
            </div>
          </template>

          <!-- <template slot="action-delete" slot-scope="row">
            <b-dropdown-item class="text-danger" @click.stop="onDeleteMobile(row.item.slug_path)">Hapus</b-dropdown-item>
          </template> -->
          <template slot="extras" slot-scope="row">
            <b-button
              pill
              size="sm"
              variant="danger"
              v-if="bisaDibatalkan(row.item)"
              @click.stop="hapusPendaftaran(row.item)"
            >
              <i class="fe fe-x"></i>
            </b-button>
          </template>
          <template slot="detail" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Lokasi</strong>
              {{ row.item.pelatihan.lokasi }}
            </div>
            <div class="small">
              <strong class="small d-block">Jadwal</strong>
              {{ row.item.angkatan.mulai | formatDateNoTime }} s/d
              {{ row.item.angkatan.selesai | formatDateNoTime }}
            </div>
            <div class="small">
              <strong class="small d-block">Status Absensi</strong>
              <b-badge
                pill
                :class="{
                  'p-2': true,
                  'btn-bitbucket': row.item.status == 'menunggu' ? true : false,
                  'btn-green': row.item.status == 'hadir' ? true : false,
                  'btn-red': row.item.status == 'absen' ? true : false,
                  shadow: true,
                  'text-capitalize':true
                }"
              >
                {{ row.item.status }}
              </b-badge>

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
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pesertaStore = createNamespacedHelpers('peserta')
const pelatihanStore = createNamespacedHelpers('pesertaPelatihan')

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
        },
        {
          key: 'status',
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
    ...pelatihanStore.mapState({
      dataItems: 'pelatihanApbdSudah',
      loadingApbdSudah: 'loadingPelatihanApbdSudah',
      pagination: 'paginationPelatihanApbdSudah'
    }),
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir'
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
    if (_.isEmpty(this.dataItems)) this.reloadDataPelatihan()
    // console.log(this.$app.user);
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pelatihanStore.mapActions({
      getPelatihanApbdSudah: 'queryPelatihanApbdSudah',
      batalkan: 'batalkanIkutPelatihanApbd'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pelatihanStore.mapMutations({
      setPage: 'setPagePelatihanApbdSudah',
      setPerPage: 'setItemsPerPagePelatihanApbdSudah'
    }),
    reloadDataPelatihan() {
      this.getPelatihanApbdSudah({
        peserta_id: this.pksLatest.peserta_id,
      })
    },
    bisaDibatalkan(item) {
      if (item.status != 'menunggu') return false
      // bisa dibatalkan jika angkatan kosong
      if(!item.angkatan) {
        return true
      }
      else {
        //bisa dibatalkan jika pelatihan belum mulai
        const sudah = moment().isSameOrAfter(
          moment(item.angkatan.mulai, 'YYYY-MM-DD')
        )
        return !sudah
      }
    },
    async hapusPendaftaran(item) {
      const { value: accept } = await this.$app.swal({
        title:
          'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        text:
          'Anda akan menghapus pendaftaran pelatihan "' +
          item.pelatihan.nama +
          '" di ' +
          item.pelatihan.lokasi,
        // type: 'warning',
        input: 'checkbox',
        inputValue: 0,
        inputPlaceholder:
          'Dengan ini menyatakan bahwa saya setuju untuk MENGHAPUS pendaftaran pelatihan tersebut.',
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
        confirmButtonText: 'Ya! Batalkan.'
      })

      if (accept) {
        //hapus pendaftaran pendampingan tersebut
        const model = {
          model: item.slug_path
        }
        this.batalkan(model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('batalkan-pendaftaran', true)
            this.reloadDataPelatihan()
          }
        })
      }
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadDataPelatihanAkan()
    },

  }
}
</script>

<style lang="scss" scoped></style>
