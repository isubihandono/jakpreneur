<template>
  <div class="mobile-wrapper p-6 bg-white">
    <div class="float-right mt-n7">
      <b-button
        size="sm"
        variant="success"
        class="btn-pill"
        @click.stop="reloadData()"
        style="transform: scale(0.9)"
      >
        <i class="fe fe-refresh-cw"></i>
      </b-button>
    </div>

    <div class="search mb-3 with-icon">
      <div class="d-flex align-items-center no-gutters">
        <div :class="`search-group col-12`">
          <i class="icon fe fe-search"></i>
          <b-form-input
            placeholder="Search"
            class="b-radius"
            v-model="searchText"
            @keyup.enter="searchData"
          ></b-form-input>
        </div>
      </div>
    </div>

    <data-list-mobile
      ref="datasourceMobile"
      @context-mobile-changed="onContextMobileChanged"
      title="Event Yang Di Ikuti"
      :paging="true"
      :pagination="pagination"
      :filter="false"
      :items="dataItems"
      :search="true"
      sort-by="created_at"
      :sort-desc="true"
      :loading="loading"
    >
      <template slot="extras" slot-scope="row">
        <lightbox
          v-if="row.item.event.has_image_banner"
          :images="[row.item.event.original_image_banner]"
          :thumbnail="row.item.event.thumbnail_image_path"
          :ref="'lightbox' + row.item.event.id"
          :show-caption="false"
          :show-light-box="true"
        >
        </lightbox>
        <b-img
          v-else
          fluid
          src="/images/placeholder-landscape.png"
          width="60"
        ></b-img>
      </template>
      <template slot="title" slot-scope="row">
        <div class="mb-0">
          {{ row.item.event.nama_event }}
        </div>
        <div
          class="text-muted small mb-0"
          v-html="row.item.event.deskripsi"
        ></div>
      </template>
      <template slot="detail" slot-scope="row">
        <b-row no-gutters class="mt-4">
          <b-col cols="12">
            <div class="h6 font-weight-bold mb-1">
              {{ _.get(row.item.event, 'penyelenggara.nama') }}
            </div>
          </b-col>
          <b-col cols="6">
            <div class="mb-1" v-if="row.item.event.pendaftaran_mulai">
              <div class="font-weight-bold small mb-0">Pendaftaran</div>
              <small>
                {{ row.item.event.pendaftaran_mulai | formatDateNoTime }} s/d
                {{ row.item.event.pendaftaran_selesai | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Pelaksanaan Event</div>
              <small>
                {{ row.item.event.mulai | formatDateNoTime }} s/d
                {{ row.item.event.selesai | formatDateNoTime }}
              </small>
            </div>
          </b-col>
          <b-col cols="6">
            <div class="mb-1">
              <div class="font-weight-bold small mb-0">Lokasi</div>
              {{ row.item.event.lokasi }}
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Penanggung Jawab</div>
              {{ row.item.event.pj }} - <i class="fe fe-smartphone"></i>
              {{ row.item.event.phone_pj }}
            </div>
          </b-col>
          <b-col cols="12" class="mt-2">
            <b-button
              v-if="bisaIsiIndikator(row.item)"
              size="sm"
              variant="info"
              block
              pill
              @click.stop="inputIndikator(row.item)"
            >
              <i class="fe fe-box"></i> Input Indikator
            </b-button>
            <b-button
              :disabled="pksLatest == null"
              v-if="bisaDihapus(row.item)"
              size="sm"
              block
              pill
              variant="outline-danger"
              @click.stop="beforeDelete(row.item)"
            >
              <i class="fe fe-trash"></i> Batal Mengikuti Event
            </b-button>
            <!-- <b-button
              block
              pill
              variant="danger"
              size="sm"
              @click.stop="mendaftarEventPemasaran(row.item.event)"
            >
              <i class="fe fe-check-circle"></i> Pilih
            </b-button> -->
          </b-col>
        </b-row>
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

    <vue-bottom-sheet ref="deleteConfirmEvent" @closed="clearSelection">
      <ve-loading
        :active="loadingBatal"
        :is-full-screen="false"
        color="#f46a46"
      ></ve-loading>
      <div class="delete-confirm">
        <h5 class="mb-3">Konfirmasi Pembatalan Event</h5>
        <div class="mb-4">
          <small
          >Anda akan membatalkan event
            <strong>{{
              selectedRow ? selectedRow.event.nama_event : '$event_name'
            }}</strong
            >, Apakah anda yakin?</small
          >
        </div>
        <b-button
          block
          pill
          variant="danger"
          class="mb-3"
          @click.stop="batalIkutEvent(selectedRow)"
        >
          Hapus
        </b-button>
        <b-button block pill variant="light" @click.stop="cancelDelete()"
        >Batal</b-button
        >
      </div>
    </vue-bottom-sheet>

    <b-modal
      size="lg"
      centered
      hide-header
      hide-footer
      hide-header-close
      no-close-on-backdrop
      title="Data Event Indikator"
      v-model="showInputForm"
      content-class="modal-mobile p-0"
    >
      <event-peserta-indikator-form
        :key="inputFormKey"
        :peserta-event="selectedItem"
        @submitted="submittedInputForm"
        @cancelled="closeInputForm"
      ></event-peserta-indikator-form>
    </b-modal>
  </div>
</template>

<script>
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
import mobilelist from '../../mixins/mobilelist'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pesertapemasaran')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PemasaranSudahMobile',
  components: {
    EventPesertaIndikatorForm: () =>
      import(
        /* webpackChunkName: "admin-ref" */ '@/backend/views/peserta/EventPesertaIndikatorForm'
      ),
  },
  mixins: [mobilelist],
  props: {
    forceReload: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      stacked: false,
      loadingBatal: false,
      inputFormKey: 0,
      selectedItem: {},
      selectedRow: null,
      showInputForm: false,
      searchText: '',
      showBrosurEvent: false,
      selectedBrosur: '',
    }
  },
  computed: {
    ...appStore.mapGetters({
      getStackedStatus: 'getStackedView',
    }),
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir',
    }),
    ...pemasaranStore.mapState({
      dataItems: 'pemasaranSudah',
      loading: 'loadingPemasaranSudah',
      pagination: 'paginationPemasaranSudah',
    }),
  },
  async created() {
    if (_.isEmpty(this.pksLatest)) await this.getPksLatest()
    if (_.isEmpty(this.dataItems) || this.forceReload) this.reloadData()
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pemasaranStore.mapActions({
      getDataList: 'queryPemasaranSudah',
      hapus: 'delete',
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir',
    }),
    ...pemasaranStore.mapMutations({
      setPage: 'setPagePemasaranSudah',
      setPerPage: 'setItemsPerPagePemasaranSudah',
    }),
    inputIndikator(item) {
      //tampilkan popup form input indikator event
      this.selectedItem = item
      this.inputFormKey += 1
      this.showInputForm = true
    },
    closeInputForm() {
      this.showInputForm = false
    },
    submittedInputForm(indikator) {
      this.showInputForm = false
      this.selectedItem.indicator = indikator
      // this.reloadData()
    },
    tampilkanBrosur(item) {
      this.selectedBrosur = item.file_viewer
      this.showBrosurEvent = true
    },
    bisaIsiIndikator(item) {
      if (item.is_validated != 1 || _.get(item.event.indicator, 'is_validated'))
        return false
      return true
    },
    bisaDihapus(item) {
      let event = item.event
      //jika indikator event sudah divalidasi maka tidak bisa dihapus
      if (item.is_validated == 1 || _.get(event.indicator, 'is_validated'))
        return false
      //bisa dibatalkan jika pelatihan belum mulai
      const sudah = moment().isSameOrAfter(
        moment(event.mulai.date, 'YYYY-MM-DD')
      )
      return !sudah
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        peserta_id: _.get(this.pksLatest, 'peserta_id'),
      })
    },
    searchData() {
      this.reloadData()
    },
    beforeDelete(params) {
      this.$refs.deleteConfirmEvent.open()
      this.selectedRow = params
    },
    cancelDelete() {
      this.$refs.deleteConfirmEvent.close()
      this.selectedRow = null
    },
    clearSelection() {
      this.selectedRow = null
    },
    async batalIkutEvent(item) {
      this.loadingBatal = true
      //hapus peserta kelompok sasaran aktif
      //hapus pendaftaran pemasaran tersebut
      const model = {
        model: item.slug_path,
      }
      this.hapus(model).then((response) => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
          this.$refs.deleteConfirmEvent.close()
          this.loadingBatal = false
        } else {
          this.$app.noty.success(_.get(response, 'message'))
          this.$emit('hapus-pendaftaran', true)
          this.$refs.deleteConfirmEvent.close()
          this.loadingBatal = false
        }
      })
    },
  },
}
</script>

<style lang="scss">
.your-profil-usaha {
  .wrap-item {
    width: 100%;
    .radio-profilusaha {
      width: 100%;
      margin-top: 5px;
      margin-bottom: 5px;
      .custom-radio {
        display: inline-flex;
        width: 33%;
        margin: 0;
        padding-left: 5px;
        .custom-control-input {
          display: none;
          &:not(:disabled) ~ label {
            cursor: pointer;
          }
          &:disabled ~ label {
            color: hsla(150, 5%, 75%, 1);
            border-color: hsla(150, 5%, 75%, 1);
            box-shadow: none;
            cursor: not-allowed;
          }

          &:checked {
            & + label {
              span {
                background: hsla(150, 75%, 50%, 1);
                color: hsla(215, 0%, 100%, 1);
                box-shadow: 0px 0px 20px hsla(150, 100%, 50%, 0.75);

                .desc {
                  color: var(--white);
                }
              }
            }
          }
        }
        .custom-control-label {
          margin: 5px;
          width: 100%;
          span {
            transform: scale(0.96);
            transition: all ease-in 0.2s;
            height: 100%;
            display: block;
            background: white;
            border: 2px solid hsla(150, 75%, 50%, 1);
            border-radius: 10px;
            padding: 0.7rem;
            text-align: center;
            box-shadow: 0px 3px 10px -2px hsla(150, 5%, 65%, 0.5);
            position: relative;

            .desc {
              text-align: left;
              color: var(--gray);

              .email {
                overflow: hidden;
                text-overflow: ellipsis;
              }
              .phone {
              }
            }
          }
          &::after,
          &::before {
            display: none;
          }
        }
      }
    }
  }
}
.tnc {
  margin: auto;
  .custom-checkbox {
    .custom-control-label {
      padding-top: 0;
      font-size: 0.9rem;

      .tnc-error {
        font-size: 0.7rem;
        color: var(--white);
        background-color: rgba(205, 32, 31, 0.65);
        border-radius: 10px;
      }
    }
  }
}
.profil-usaha-error {
  font-size: 0.7rem;
  padding: 3px 15px;
  color: var(--white);
  background-color: rgba(205, 32, 31, 0.65);
  border-radius: 10px;
  font-style: italic;
}
.modal-mobile {
  .modal-body {
    padding: 0;
  }
}
</style>
