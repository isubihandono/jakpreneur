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
      title="Event Akan Datang"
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
          v-if="row.item.has_image_banner"
          :images="[row.item.original_image_banner]"
          :thumbnail="row.item.thumbnail_image_path"
          :ref="'lightbox' + row.item.id"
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
          {{ row.item.nama_event }}
        </div>
        <div class="text-muted small mb-0" v-html="row.item.deskripsi"></div>
      </template>
      <template slot="detail" slot-scope="row">
        <b-row no-gutters class="mt-4">
          <b-col cols="12">
            <div class="h6 font-weight-bold mb-1">
              {{ _.get(row.item, 'penyelenggara.nama') }}
            </div>
          </b-col>
          <b-col cols="6">
            <div class="mb-1" v-if="row.item.pendaftaran_mulai">
              <div class="font-weight-bold small mb-0">Pendaftaran</div>
              <small>
                {{ row.item.pendaftaran_mulai | formatDateNoTime }} s/d
                {{ row.item.pendaftaran_selesai | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Pelaksanaan Event</div>
              <small>
                {{ row.item.mulai | formatDateNoTime }} s/d
                {{ row.item.selesai | formatDateNoTime }}
              </small>
            </div>
          </b-col>
          <b-col cols="6">
            <div class="mb-1">
              <div class="font-weight-bold small mb-0">Lokasi</div>
              {{ row.item.lokasi }}
            </div>
            <div>
              <div class="font-weight-bold small mb-0">Penanggung Jawab</div>
              {{ row.item.pj }} - <i class="fe fe-smartphone"></i>
              {{ row.item.phone_pj }}
            </div>
          </b-col>
          <b-col cols="12" class="mt-2">
            <b-button
              block
              pill
              variant="info"
              size="sm"
              @click.stop="mendaftarEventPemasaran(row.item)"
            >
              <i class="fe fe-check-circle"></i> Ikuti Event
            </b-button>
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

    <b-modal
      size="md"
      centered
      hide-footer
      title="Ajukan"
      v-model="beforeSubmit"
      class="modal-ajukan"
      content-class="shadow p-0 m-0"
    >
      <div class="p-0 text-center">
        <ve-loading :active="loadingDaftar" :is-full-screen="false">
          <b-card bg-variant="danger" no-body>
            <b-card-body class="p-0">
              <b-progress class="m-3">
                <b-progress-bar variant="danger" :value="100" animated>
                  <span class="px-5 py-5 text-white">Sedang mengajukan...</span>
                </b-progress-bar>
              </b-progress>
            </b-card-body>
          </b-card>
        </ve-loading>
        <div class="confirmation-title mb-2">
          <small class="font-weight-normal mt-2">
            Anda akan mendaftar untuk mengikuti pemasaran
            <strong>{{ selectedEvent.nama_event }}</strong> di
            <strong>{{ selectedEvent.lokasi }}</strong>
          </small>
        </div>
        <div>
          <small
          >Silahan pilih usaha anda yang akan didaftarkan event pemasaran
          </small>
        </div>
        <div class="your-profil-usaha d-flex justify-content-center flex-wrap">
          <div class="wrap-item">
            <b-form-group class="radio-profilusaha">
              <template v-for="(pu, key) in profil_usaha">
                <b-form-radio
                  v-model="selectedProfilUsaha"
                  name="some-radios"
                  :value="pu"
                  :key="key"
                >
                  <span>
                    <h6 class="mb-2">{{ pu.nama_usaha }}</h6>
                    <small class="desc">
                      <div class="email">{{ pu.email }}</div>
                      <div class="phone">{{ pu.ponsel }}</div>
                    </small>
                  </span>
                </b-form-radio>
              </template>
            </b-form-group>
          </div>
          <div class="profil-usaha-error small mt-2" v-if="emptyProfilUsaha">
            <i class="fe fe-alert-circle"></i>
            Anda belum memilih profil usaha!
          </div>
        </div>
        <div class="m-3 tnc">
          <b-form-checkbox
            id="checkbox-1"
            v-model="tNc"
            name="checkbox-1"
            value="accepted"
            unchecked-value="not_accepted"
            class="text-left"
          >
            <small
            >Dengan ini menyatakan bahwa saya setuju untuk mengikuti event
              pemasaran tersebut.</small
              >
            <div class="tnc-error mt-2 p-2" v-if="errorTnC">
              <i class="fe fe-alert-circle"></i>
              Anda harus mencentang pernyataan kesungguhan untuk mengikuti
              pelatihan!
            </div>
          </b-form-checkbox>
        </div>
        <div class="m-3 footer">
          <b-button
            class="mr-2"
            variant="danger"
            size="sm"
            @click="beforeSubmit = !beforeSubmit"
          >Batal</b-button
          >
          <b-button variant="success" size="sm" @click="ajukanPemasaran()"
          >Ajukan</b-button
          >
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import mobilelist from '../../mixins/mobilelist'
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pesertapemasaran')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PemasaranAkanMobile',
  mixins: [mobilelist],
  data() {
    return {
      stacked: false,
      loadMore: false,
      loadingDaftar: false,
      searchText: '',
      showBrosurEvent: false,
      selectedBrosur: '',
      beforeSubmit: false,
      tNc: 'not_accepted',
      errorTnC: false,
      emptyProfilUsaha: false,
      selectedEvent: {},
      selectedProfilUsaha: {},
      profilUsahaOptions: [],
    }
  },
  computed: {
    ...appStore.mapGetters({
      getStackedStatus: 'getStackedView',
    }),
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir',
      profil_usaha: 'profilUsaha',
    }),
    ...pemasaranStore.mapState({
      dataItems: 'pemasaranAkan',
      loading: 'loadingPemasaranAkan',
      loadingMendaftar: 'loading',
      pagination: 'paginationPemasaranAkan',
    }),
  },
  watch: {
    tNc() {
      if (this.tNc === 'accepted' && this.errorTnC == true)
        return (this.errorTnC = false)
    },
    selectedProfilUsaha() {
      if (!_.isEmpty(this.selectedProfilUsaha) && this.emptyProfilUsaha == true)
        return (this.emptyProfilUsaha = false)
    },
  },
  created() {
    if (_.isEmpty(this.dataItems)) this.reloadData()
    if (_.isEmpty(this.pksLatest)) this.getPksLatest()
    if (_.isEmpty(this.profil_usaha))
      this.getProfilUsaha(this.$app.profil.slug_path)
  },
  mounted() {
    this.stacked = this.getStackedStatus
  },
  methods: {
    ...pemasaranStore.mapActions({
      getDataList: 'queryPemasaranAkan',
      mendaftar: 'mendaftarPemasaran',
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir',
    }),
    ...pemasaranStore.mapMutations({
      setPage: 'setPagePemasaranAkan',
      setPerPage: 'setItemsPerPagePemasaranAkan',
    }),
    ...pesertaStore.mapActions({
      getProfilUsaha: 'queryProfilUsaha',
    }),
    tampilkanBrosur(item) {
      this.selectedBrosur = item.file_viewer
      this.showBrosurEvent = true
    },
    gantiPage(item) {
      this.setPage(item)
      this.reloadData()
    },
    reloadData() {
      this.getDataList({
        search: this.searchText,
        skpd: _.get(this.$app.user, 'profil.skpd.id'),
      })
    },
    searchData() {
      this.reloadData()
    },
    async mendaftarEventPemasaran(item) {
      this.tNc = 'not_accepted'
      this.loadingDaftar = false
      this.errorTnC = false
      this.emptyProfilUsaha = false
      this.selectedProfilUsaha = {}
      this.selectedEvent = item
      this.beforeSubmit = true
    },
    async ajukanPemasaran() {
      if (this.tNc === 'not_accepted' || _.isEmpty(this.selectedProfilUsaha)) {
        if (this.tNc === 'not_accepted') {
          this.errorTnC = true
        }
        if (_.isEmpty(this.selectedProfilUsaha)) {
          this.emptyProfilUsaha = true
        }
        return false
      }
      this.errorTnC = false
      this.loadingDaftar = true

      //mendaftar pemasaran tersebut
      //cari stakeholder yg sesuai skpd
      let skpd_baru = _.get(this.$app, 'user.profil.skpd.skpd_baru.id')
      let skpd = skpd_baru ? skpd_baru : _.get(this.$app, 'user.profil.skpd.id')
      let item = this.selectedEvent
      let s = item.stakeholders.filter((itm) => itm.stakeholder == skpd)
      if (_.isEmpty(s)) s = item.stakeholders
      const model = {
        peserta_id: this.pksLatest.peserta_id,
        stakeholder_id: s[0].id,
        event_id: item.id,
        profil_usaha_id: this.selectedProfilUsaha.id,
      }
      this.mendaftar(model).then((response) => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
          this.loadingDaftar = false
        } else {
          this.$emit('mendaftar', true)
          this.$app.noty.success(_.get(response, 'message'))
          this.beforeSubmit = false
          if (response.status) {
            this.askForUpdate(this.selectedProfilUsaha)
          }
          this.loadingDaftar = false
        }
      })
    },
    async askForUpdate(data) {
      const { value: accept } = await this.$app.swal({
        html: "<h3 class='mb-2'>Pendaftaran pemasaran berhasil!</h3>Apakah anda ingin update produk-produk anda?",
        width: 500,
        imageUrl: '/assets/jakpreneur/no-product.svg',
        imageWidth: '175',
        imageHeight: '175',
        reverseButtons: true,
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        confirmButtonColor: '#DB4437',
        confirmButtonText: 'Ya! Update Produk.',
      })

      if (accept) {
        this.$router.push({
          name: 'katalog_produk',
          params: { id: data.slug_path },
        })
      }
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
</style>
