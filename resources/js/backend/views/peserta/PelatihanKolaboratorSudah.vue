<template>
  <div>
    <template v-if="!isMobile">
      <ve-loading
        :active="loadingKolaboratorSudah"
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
            <template slot="nama" slot-scope="row">
              <h5>
                {{ _.get(row.item, 'pelatihan_kolaborasi.nama_pelatihan') }}
              </h5>
            </template>
            <template slot="lokasi" slot-scope="row">
              {{ _.get(row.item, 'pelatihan_kolaborasi.lokasi_pelatihan') }}
            </template>
            <template slot="jadwal" slot-scope="row">
              <span>
                {{
                  row.item.pelatihan_kolaborasi.tanggal_pelatihan
                    | formatDateNoTime
                }}
              </span>
            </template>
            <template slot="kolaborator" slot-scope="row">
              <h6>
                <template
                  v-for="penyelenggara in row.item.pelatihan_kolaborasi
                    .penyelenggara_detail"
                >
                  <b-badge
                    pill
                    variant="warning"
                    :key="penyelenggara.id"
                    class="mt-1 mr-1 px-2 py-1 btn-reddit"
                  >
                    {{ penyelenggara.nama_penyelenggara }}
                  </b-badge>
                </template>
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
          title="Pelatihan Kolaborasi yang diikuti"
          :paging="true"
          :pagination="pagination"
          :filter="false"
          :items="dataItems"
          :search="false"
          sort-by="created_at"
          :sort-desc="true"
          :loading="loadingKolaboratorSudah"
        >
          <template slot="title" slot-scope="row">
            <div class="mb-0">
              <span v-text="row.item.nama_pelatihan"></span>
            </div>
          </template>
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
          <!-- <template slot="action-delete" slot-scope="row">
            <b-dropdown-item class="text-danger" @click.stop="onDeleteMobile(row.item.slug_path)">Hapus</b-dropdown-item>
          </template> -->
          <!-- <template slot="action-edit" slot-scope="row">
          </template> -->
          <template slot="detail" slot-scope="row">
            <div class="small">
              <strong class="small d-block">Lokasi</strong>
              {{ row.item.lokasi_pelatihan }}
            </div>
            <div class="small">
              <strong class="small d-block">Jadwal</strong>
              {{ row.item.tanggal_pelatihan | formatDateNoTime }}
            </div>
            <div class="small">
              <strong class="small d-block">Kolaborator</strong>
              <template v-for="penyelenggara in row.item.penyelenggara_detail">
                <b-badge
                  pill
                  variant="success"
                  :key="penyelenggara.id"
                  class="mt-1 mr-1 pl-2 pr-2"
                >
                  {{ penyelenggara.nama_penyelenggara }}
                </b-badge>
              </template>
            </div>
            <div class="small">
              <strong class="small d-block">Status Absensi</strong>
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
        { key: 'nomor', label: '#' },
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
          key: 'kolaborator',
          label: 'Kolaborator',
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
    ...pelatihanStore.mapState({
      dataItems: 'pelatihanKolaboratorSudah',
      loadingKolaboratorSudah: 'loadingPelatihanKolaboratorSudah',
      pagination: 'paginationPelatihanKolaboratorSudah'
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
    if (_.isEmpty(this.dataItems))
      this.getPelatihanKolaboratorSudah({
        peserta_id: this.pksLatest.peserta_id,
      })
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pelatihanStore.mapActions({
      getPelatihanKolaboratorSudah: 'queryPelatihanKolaboratorSudah',
      batalkan: 'batalkanIkutPelatihanKolaborasi'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pelatihanStore.mapMutations({
      setPage: 'setPagePelatihanKolaboratorSudah',
      setPerPage: 'setItemsPerPagePelatihanKolaboratorSudah'
    }),

    reloadDataPelatihan() {
      this.getPelatihanKolaboratorSudah({
        peserta_id: this.pksLatest.peserta_id,
      })
    },
    bisaDibatalkan(item) {
      if (item.status_absensi != 'menunggu') return false
      const sudah = moment().isSameOrAfter(moment(item.pelatihan_kolaborasi.tanggal_pelatihan,'YYYY-MM-DD'))
      return !sudah
    },
    async hapusPendaftaran(item) {
      const { value: accept } = await this.$app.swal({
        title: 'Data yang sudah dihapus tidak bisa dikembalikan lagi. Anda yakin?',
        text:
          'Anda akan menghapus pendaftaran pelatihan "' +
          item.pelatihan_kolaborasi.nama_pelatihan +
          '" di ' +
          item.pelatihan_kolaborasi.lokasi_pelatihan,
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
        confirmButtonText: 'Ya! Hapus.'
      })

      if (accept) {
        //hapus pendaftaran pelatihan
        const model = {
          model: item.slug_path
        }
        this.batalkan(model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('hapus-pendaftaran', true)
            this.reloadDataPelatihan()
          }
        })
      }
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadDataPelatihan()
    },

  }
}
</script>

<style lang="scss" scoped></style>
