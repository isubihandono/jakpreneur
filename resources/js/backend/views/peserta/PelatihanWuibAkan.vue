<template>
  <div>
    <b-card no-body>
      <template slot="header">
        <h3 class="card-title px-0">
          Daftar Pelatihan Wuib yang akan diselenggarakan
        </h3>
        <div class="card-options">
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
      <b-card-body class="p-0">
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
        <b-navbar toggleable="sm" type="light" variant="white">
          <b-navbar-toggle target="nav-collapse"></b-navbar-toggle>

          <b-collapse id="nav-collapse" is-nav>
            <!-- Right aligned nav items -->
            <b-navbar-nav class="ml-auto">
              <b-nav-form @submit.prevent>
                <b-form-input
                  size="sm"
                  class="mr-sm-2"
                  placeholder="Search"
                  v-model="searchText"
                  @keyup.enter="searchData"
                ></b-form-input>
                <b-button
                  size="sm"
                  class="my-2 my-sm-0 btn-google"
                  @click.stop="searchData"
                >
                  Search
                </b-button>
              </b-nav-form>
            </b-navbar-nav>
          </b-collapse>
        </b-navbar>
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
          <template slot="banner_wuib" slot-scope="row">
            <b-img thumbnail fluid :src="row.item.thumbnail_image_path"></b-img>
            <!-- <lightbox
              :images="[row.item.image_banner]"
              :thumbnail="row.item.thumbnail_image_path"
              :ref="'lightbox' + row.item.id"
              :show-caption="false"
              :show-light-box="true"
            >
            </lightbox> -->
          </template>
          <!-- <template slot="nama_skpd" slot-scope="row">
            <span class="font-weight-bold small mb-0">
              {{ row.item.nama_skpd.akronim }}
            </span>
          </template> -->
          <template slot="penanggung_jawab" slot-scope="row">
            <div class="font-weight-bold small mb-0">
              {{ row.item.penanggung_jawab }}
            </div>
            <small
              ><i class="fe fe-smartphone"></i>{{ row.item.ponsel_pj }}</small
            >
          </template>
          <template slot="nama_pelatihan" slot-scope="row">
            <h5>
              {{ row.item.nama_pelatihan }}
            </h5>
            <b-button
              v-if="row.item.has_upload"
              size="sm"
              pill
              class="btn-blue"
              @click="tampilkanBrosur(row.item)"
            >
              Brosur/Undangan
            </b-button>
          </template>
          <template slot="jadwaldaftar" slot-scope="row">
            <div class="mb-2" v-if="row.item.tanggal_mulai_pendaftaran">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pendaftaran
              </div>
              <small>
                {{ row.item.tanggal_mulai_pendaftaran | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pendaftaran | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="jadwalpelaksanaan" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pemberkasan
              </div>
              <small>
                {{ row.item.tanggal_mulai_pemberkasan | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pemberkasan | formatDateNoTime }}
              </small>
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pelatihan
              </div>
              <small>
                {{ row.item.tanggal_mulai_pelatihan | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pelatihan | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="fasilitas" slot-scope="row">
            <template v-if="row.item.nama_barang_detail">
              <div>
                <span>
                  {{
                    row.item.nama_barang_detail.nama_paket
                      ? row.item.nama_barang_detail.nama_paket
                      : row.item.nama_barang_detail.nama_barang
                  }} </span
                ><br />
                <b-badge
                  type="button"
                  v-if="row.item.nama_barang_detail.nama_paket != null"
                  v-b-toggle="'collapse' + row.index"
                  variant="secondary"
                  >Lihat Barang
                </b-badge>
                <b-collapse :id="'collapse' + row.index" class="mt-2">
                  <b-card>
                    <p class="card-text">
                      {{ row.item.nama_barang_detail.nama_barang }}
                    </p>
                  </b-card>
                </b-collapse>
              </div>
            </template>
          </template>
          <!-- <template slot="nama_penyelenggara" slot-scope="row">
            <div class="font-weight-bold small mb-0">
              {{ _.get(row.item, 'penyelenggara.nama') }}
            </div>
          </template> -->
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="
                hasNoDate(row.item.pendaftaran_mulai) &&
                  !hasLewatDate(row.item.pendaftaran_selesai)
              "
              :disabled="
                pksLatest == null ||
                  profil_usaha == null ||
                  !hasNoDate(row.item.pendaftaran_mulai)
              "
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              title="Ikuti Pelatihan Wuib"
              @click.stop="mendaftarPelatihanWuib(row.item)"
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

    <b-modal
      size="xl"
      centered
      hide-footer
      title="Brosur/Undangan Event Pemasaran"
      v-model="showBrosurEvent"
      content-class="shadow p-0 m-0"
    >
      <b-card no-body class="m-0 p-0">
        <b-card-body class="m-0 p-0">
          <div class="text-center" v-html="selectedBrosur"></div>
        </b-card-body>
      </b-card>
    </b-modal>

    <b-modal
      size="xl"
      id="modal-pemasaran-akan"
      centered
      hide-footer
      title="Ajukan"
      v-model="beforeSubmit"
      content-class="shadow p-0 m-0"
    >
      <div class="p-3 text-center">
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
        <ve-loading :active="loadingProfilUsaha" :is-full-screen="false">
          <b-card bg-variant="danger" no-body>
            <b-card-body class="p-0">
              <b-progress class="m-3">
                <b-progress-bar variant="danger" :value="100" animated>
                  <span class="px-5 py-5 text-white">Loading...</span>
                </b-progress-bar>
              </b-progress>
            </b-card-body>
          </b-card>
        </ve-loading>
        <div class="confirmation-title mb-4">
          <h4 class="font-weight-normal mt-2">
            Anda akan mendaftar untuk mengikuti pelatihan
            <strong>{{ selectedPelatihan.nama_pelatihan }}</strong> di
            <strong>{{ selectedPelatihan.lokasi_pelatihan }}</strong>
          </h4>
        </div>
        <h5>Silahkan upload data yang diminta dibawah ini !</h5>
        <div class="your-profil-usaha d-flex justify-content-center flex-wrap">
          <div class="wrap-item">
            <b-form-group class="radio-profilusaha">
              <template v-for="(pu, key) in profil_usaha.data">
                <b-form-radio
                  v-model="selectedProfilUsaha"
                  name="some-radios"
                  :value="pu"
                  :key="key"
                  @change="handleOnChange"
                >
                  <span>
                    <h5 class="mb-2 mt-2 mr-auto">
                      {{ pu.nama_komersil }}
                    </h5>
                    <template>
                      <b-button
                        v-if="pu.verifikasi != null"
                        size="sm"
                        class="btn btn-info btn-pill btn-verified"
                        v-b-tooltip.hover
                        title="Di Verifikasi"
                        ><i class="fe fe-check-circle"></i>
                      </b-button>
                      <b-button
                        v-else
                        size="sm"
                        class="btn btn-secondary btn-pill btn-verified"
                        v-b-tooltip.hover
                        title="Belum Verifikasi"
                        ><i class="fe fe-check-circle"></i>
                      </b-button>
                    </template>
                    <h6 class="mb-2">NIB - {{ pu.nib }}</h6>
                    <!-- <SliderProductProfil
                      :product-all="pu.produk"
                    ></SliderProductProfil> -->
                  </span>
                </b-form-radio>
              </template>
            </b-form-group>
            <div mb-2 mr-auto>
              <b-form-group
                label="Berkas Surat Pernyataan"
                label-for="upload"
                horizontal
                :label-cols="3"
              >
                <b-form-file
                  accept="application/pdf, .docx"
                  v-model="surat_pernyataan"
                  :state="Boolean(surat_pernyataan)"
                  placeholder="Piih file surat pernyataan..."
                  drop-placeholder="Drop file here..."
                ></b-form-file>
              </b-form-group>
            </div>
          </div>
          <div class="profil-usaha-error small mt-2" v-if="emptyProfilUsaha">
            <i class="fe fe-alert-circle"></i>
            Anda belum memilih profil usaha!
          </div>
          <div class="profil-usaha-error small mt-2" v-if="emptyNIB">
            <i class="fe fe-alert-circle"></i>
            Anda belum mengisi NIB pada profil usaha!
          </div>
          <div class="profil-usaha-error small mt-2" v-if="verifikasiCheck">
            <i class="fe fe-alert-circle"></i>
            Profil Usaha Anda Belum diverifikasi
          </div>
          <div class="profil-usaha-error small mt-2" v-if="emptySurat">
            <i class="fe fe-alert-circle"></i>
            Anda belum mengisi surat pernyataan!
          </div>
        </div>
        <div class="text-left mx-5">
          Syarat dan Ketentuan :
          <ul>
            <li>
              <span
                >Sudah mengisi data <b>NIB</b> pada sistem
                <i>Jakpreneur.</i></span
              >
              <!-- <b-img style="object-fit: cover; object-position: center; height: 50% !important;" :src="qris.url_qris" class="img-fluid w-50"></b-img> -->
            </li>
            <li>
              <span>Belum pernah mendapatkan bantuan usaha sebelumnya</span>
            </li>
            <li>
              <span
                >Bantuan usaha hanya diberikan satu orang dalam
                <b><i>1 Kartu Keluarga</i></b
                >.</span
              >
            </li>
            <li>
              <span
                ><b>Surat pernyataan</b> untuk <b><i>tidak menjual</i></b> atau
                <b><i>menghilangkan barang</i></b
                >, <b><i>ditanda tangani oleh Peserta</i></b> dan
                <b><i>dibubuhi materai 22</i></b
                >.</span
              >
            </li>
          </ul>
        </div>
        <div class="text-left mx-5">
          Download Surat Pernyataan Peserta Pelatihan :
          <ul>
            <li>
              <span
                >Format surat pernyataan komitmen bisa <b>di download</b>
                <i
                  ><a
                    href="https://docs.google.com/document/d/1WCxKveM3YlB0JGcbN9Eq_dpjkfVrdNzi/edit?usp=sharing&ouid=115493265676980461606&rtpof=true&sd=true"
                    target="_blank"
                    >disini</a
                  ></i
                ></span
              >
            </li>
          </ul>
        </div>

        <div class="mt-3 tnc">
          <b-form-checkbox
            id="checkbox-1"
            v-model="tNc"
            name="checkbox-1"
            value="accepted"
            unchecked-value="not_accepted"
          >
            <span
              >Dengan ini menyatakan bahwa saya setuju untuk mengikuti pelatihan
              tersebut.</span
            >
            <div class="tnc-error small mt-2 p-1" v-if="errorTnC">
              <i class="fe fe-alert-circle"></i>
              Anda harus mencentang pernyataan kesungguhan untuk mengikuti
              pelatihan!
            </div>
            <div class="tnc-error small mt-2 p-1" v-if="verifikasiCheckSubmit">
              <i class="fe fe-alert-circle"></i>
              Profil usaha anda belum diverifikasi!
            </div>
          </b-form-checkbox>
        </div>
        <div class="mt-5 m-4 footer">
          <b-button
            class="mr-2"
            variant="danger"
            size="md"
            @click="beforeSubmit = !beforeSubmit"
            >Batal</b-button
          >
          <b-button
            variant="success"
            size="md"
            :disabled="!hasNoDate(selectedPelatihan.pendaftaran_mulai)"
            @click="ajukanPelatihanWuib()"
            >Ajukan</b-button
          >
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
import moment from 'moment'
import carousel from 'vue-owl-carousel'
const appStore = createNamespacedHelpers('app')
const pelatihanWuibStore = createNamespacedHelpers('pesertapelatihanwuib')
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PelatihanWuibAkan',
  // components: {
  //   SliderProductProfil: () =>
  //     import(
  //       /* webpackChunkName: "backend-peserta" */ './beranda/SliderProductProfil'
  //     ),
  // },
  data() {
    return {
      verifikasiCheck: false,
      verifikasiCheckSubmit: false,
      stacked: false,
      loadingDaftar: false,
      searchText: '',
      showBrosurEvent: false,
      selectedBrosur: '',
      beforeSubmit: false,
      tNc: 'not_accepted',
      errorTnC: false,
      emptyProfilUsaha: false,
      emptyNIB: false,
      emptySurat: false,
      selectedPelatihan: {},
      selectedProfilUsaha: {},
      profilUsahaOptions: [],
      surat_pernyataan: null,
      configDate: {
        dateFormat: 'd-m-Y'
      },
      fields: [
        { key: 'actions', label: 'Aksi', class: 'text-center nowrap' },
        // { key: 'nomor', label: '#' },
        {
          key: 'banner_wuib',
          label: 'Banner Pelatihan',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_pelatihan',
          label: 'Nama Pelatihan',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'fasilitas',
          label: 'Fasilitas Wuib',
          class: 'text-left',
          sortable: true
        },

        {
          key: 'jadwaldaftar',
          label: 'Jadwal Pendaftaran',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'penanggung_jawab',
          label: 'Penanggung Jawab',
          class: 'text-left text-wrap',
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
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir',
      profil_usaha: 'profilUsaha',
      loadingProfilUsaha: 'loadingProfilUsaha'
    }),
    ...pelatihanWuibStore.mapState({
      dataItems: 'pelatihanWuibAkan',
      loading: 'loadingPelatihanWuibAkan',
      loadingMendaftar: 'loading',
      pagination: 'paginationPelatihanWuibAkan'
    })
  },
  watch: {
    tNc() {
      if (this.tNc === 'accepted' && this.errorTnC == true)
        return (this.errorTnC = false)
    },
    selectedProfilUsaha() {
      if (!_.isEmpty(this.selectedProfilUsaha) && this.emptyProfilUsaha == true)
        return (this.emptyProfilUsaha = false)
    }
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
    ...pelatihanWuibStore.mapActions({
      getDataList: 'queryPelatihanWuibAkan',
      mendaftar: 'mendaftarPelatihanWuib'
    }),
    ...pesertaStore.mapActions({
      getPksLatest: 'queryKelompokSasaranTerakhir'
    }),
    ...pelatihanWuibStore.mapMutations({
      setPage: 'setPagePelatihanWuibAkan',
      setPerPage: 'setItemsPerPagePelatihanWuibAkan'
    }),
    ...pesertaStore.mapActions({
      getProfilUsaha: 'queryProfilUsaha'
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
        skpd: _.get(this.$app.user, 'profil.skpd.id')
      })
    },
    searchData() {
      this.reloadData()
    },
    hasNoDate(data) {
      const date = new Date()
      const yyyy = date.getFullYear()
      let mm = date.getMonth() + 1 // Months start at 0!
      let dd = date.getDate()

      if (dd < 10) dd = '0' + dd
      if (mm < 10) mm = '0' + mm

      const today = yyyy + '-' + mm + '-' + dd

      let temp = moment(data)
      let tglPendaftaran = temp.format('YYYY-MM-DD')

      return (
        moment(today).isSame(tglPendaftaran) ||
        moment(today).isAfter(tglPendaftaran)
      )
    },
    hasLewatDate(data) {
      const date = new Date()
      const yyyy = date.getFullYear()
      let mm = date.getMonth() + 1 // Months start at 0!
      let dd = date.getDate()

      if (dd < 10) dd = '0' + dd
      if (mm < 10) mm = '0' + mm

      const today = yyyy + '-' + mm + '-' + dd

      let temp = moment(data)
      let tglPendaftaran = temp.format('YYYY-MM-DD')

      return moment(today).isAfter(tglPendaftaran)
    },
    async mendaftarPelatihanWuib(item) {
      this.getProfilUsaha(this.$app.profil.slug_path)
      this.verifikasiCheckSubmit = false
      this.verifikasiCheck = false
      this.tNc = 'not_accepted'
      this.loadingDaftar = false
      this.errorTnC = false
      this.emptyProfilUsaha = false
      this.emptyNIB = false
      this.emptySurat = false
      this.selectedProfilUsaha = {}
      this.selectedPelatihan = item
      this.beforeSubmit = true
    },
    async ajukanPelatihanWuib() {
      if (this.tNc === 'not_accepted') {
        this.errorTnC = true
        return
      }
      if (_.isEmpty(this.selectedProfilUsaha)) {
        this.emptyProfilUsaha = true
        return
      }
      if (this.selectedProfilUsaha.verifikasi == null) {
        this.verifikasiCheckSubmit = true
        this.verifikasiCheck = false
        return
      }
      // if (
      //   this.selectedProfilUsaha.nib == 0 ||
      //   _.isEmpty(this.selectedProfilUsaha.nib)
      // ) {
      //   this.emptyNIB = true
      //   return
      // }
      // if (this.surat_pernyataan == null) {
      //   this.emptySurat = true
      //   return
      // }

      // if(this.tNc === 'not_accepted' || _.isEmpty(this.selectedProfilUsaha || _.isEmpty(this.selectedProfilUsaha.qris ))) {
      //   if (this.tNc === 'not_accepted'){
      //     this.errorTnC = true
      //   }
      //   if (_.isEmpty(this.selectedProfilUsaha)){
      //     this.emptyProfilUsaha = true
      //   }
      //   if (_.isEmpty(this.selectedProfilUsaha.qris)){
      //     console.log(this.emptyNIB);
      //     this.emptyNIB = true
      //   }
      //   return false
      // }

      this.errorTnC = false
      this.loadingDaftar = true

      //mendaftar pemasaran tersebut
      //cari stakeholder yg sesuai skpd
      let item = this.selectedPelatihan
      const model = {
        peserta_id: this.pksLatest.peserta_id,
        file: this.surat_pernyataan,
        // stakeholder_id: s[0].id,
        pelatihan_wuib_id: item.id,
        profil_usaha_id: this.selectedProfilUsaha.id
      }
      this.mendaftar(model).then(response => {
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
        html: "<h3 class='mb-2'>Pendaftaran pelatihan berhasil!</h3>",
        width: 500,
        imageUrl: '/assets/jakpreneur/no-product.svg',
        imageWidth: '175',
        imageHeight: '175',
        reverseButtons: true,
        showCancelButton: true,
        // cancelButtonText: 'Tidak',
        confirmButtonColor: '#DB4437',
        confirmButtonText: 'Oke !.'
      })

      if (accept) {
        // this.$router.push({name: 'katalog_produk', params: {id: data.slug_path}})
        this.$router.go(-0)
      }
    },
    handleOnChange(itemChecked) {
      this.verifikasiCheck = itemChecked.verifikasi == null ? true : false
      // $('.namaproduk').css('color', 'red');
      var namaproduk = document.getElementsByClassName('namaproduk')
      for (var i = 0; i < namaproduk.length; i++) {
        namaproduk[i].style.color = 'grey'
      }
      var deskripsiproduk = document.getElementsByClassName('deskripsiproduk')
      for (var i = 0; i < deskripsiproduk.length; i++) {
        deskripsiproduk[i].style.color = 'grey'
      }
      // document.getElementsByClassName('namaproduk').style.color = 'gray !important';
      // document.getElementsByClassName('deskripsiproduk').style.color = 'gray !important';
    }
  }
  //   async mendaftarEventPemasaran(item) {
  //     //hapus peserta kelompok sasaran aktif
  //     const { value: accept } = await this.$app.swal({
  //       html:
  //         'Anda akan mendaftar untuk mengikuti pemasaran "<strong>' +
  //         item.nama_pelatihan +
  //         '</strong>" di <strong>' +
  //         item.lokasi+'</strong>',
  //       // type: 'warning',
  //       input: 'checkbox',
  //       inputValue: 0,
  //       inputPlaceholder:
  //         '<div class="tnc">Dengan ini menyatakan bahwa saya setuju untuk mengikuti event pemasaran tersebut.</div>',
  //       inputValidator: result => {
  //         return !result && 'Anda harus mencentang pernyataan persetujuan!'
  //       },
  //       width: 500,
  //       imageUrl: 'https://image.flaticon.com/icons/svg/1786/1786650.svg',
  //       imageWidth: '128',
  //       imageHeight: '128',
  //       showCancelButton: true,
  //       cancelButtonText: 'Batal',
  //       confirmButtonColor: '#DB4437',
  //       confirmButtonText: 'Ya! Ikuti.'
  //     })

  //     if (accept) {
  //       //mendaftar pemasaran tersebut
  //       //cari stakeholder yg sesuai skpd
  //       console.log(item.stakeholder);
  //       let s = item.stakeholders.filter(
  //         itm => itm.stakeholder == _.get(this.$app, 'user.profil.skpd.id')
  //       )
  //       if (_.isEmpty(s)) s = item.stakeholders
  //       const model = {
  //         peserta_id: this.pksLatest.peserta_id,
  //         stakeholder_id: s[0].id,
  //         event_id: item.id
  //       }
  //       this.mendaftar(model).then(response => {
  //         if (!response.status) {
  //           this.$app.errorAlert(_.get(response, 'message'))
  //         } else {
  //           this.$emit('mendaftar', true)
  //           this.$app.noty.success(_.get(response, 'message'))
  //         }
  //       })
  //     }
  //   }
  // }
}
</script>
<style lang="css">
#modal-pemasaran-akan .modal-body {
  padding: 0;
}
.lightbox,
.lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.lightbox__thumbnail > img {
  max-width: 120px !important;
  /* height: auto; */
}
.tnc {
  font-size: 0.9rem;
  font-style: italic;
  line-height: 1.3;
}
</style>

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
  .custom-checkbox {
    .custom-control-label {
      padding-top: 3px;

      .tnc-error {
        color: var(--white);
        background-color: rgba(205, 32, 31, 0.65);
        border-radius: 10px;
      }
    }
  }
}
.profil-usaha-error {
  font-size: 0.8rem;
  padding: 3px 15px;
  color: var(--white);
  background-color: rgba(205, 32, 31, 0.65);
  border-radius: 10px;
  font-style: italic;
}
</style>
<style lang="scss">
@import '@sass/backend/_variables.scss';
@import '@sass/backend/_breakpoint.scss';

#modal-pendaftaran-peserta {
  .v-select .dropdown-toggle {
    border: 1px solid rgba(0, 40, 100, 0.12);
    border-radius: 3px;
    line-height: 1.5;
  }

  .modal-header {
    border-bottom: none !important;
  }

  .modal-content {
    .button-action {
      position: absolute;
      right: 30px;
      top: 30px;
      z-index: 99;

      @include for-size(phone-only) {
        // display: block;
        // padding-bottom: 2px !important;
      }
    }

    border: none !important;
  }

  .modal-body {
    padding: 0;
    .card {
      box-shadow: none;

      .card-footer {
        border-top: none;
      }
    }
  }
}

.greeting {
  margin-top: 0rem;

  @include for-size(phone-only) {
    margin-top: 5px !important;
    padding-bottom: 2px !important;
  }
  .card {
    min-height: 133px;
    margin-bottom: 2px;
    @include for-size(phone-only) {
      margin-top: 2px !important;
      margin-bottom: 2px !important;
    }
  }
  .card-body {
    padding: 0.5rem;
  }
  .pendamping {
    &--namentitle {
      .name {
        font-size: 1rem;
        font-weight: 600;
      }
      .title {
        padding: 0.3rem 0.8rem;
        font-size: 0.7rem;
        font-weight: 500;
        color: var(--secondary);
        background: rgba($color: #767676, $alpha: 0.1);
      }
      .name-skpd {
        font-size: 1.2rem;
        font-weight: bold;
      }
    }
    .ponsel-skpd {
      font-size: 1rem;
    }
  }
  .maskot {
    width: 165px;
    margin-right: 1rem;
    .maskot-female {
      background-image: url('/assets/jakpreneur/maskot-female.png');
      background-repeat: no-repeat;
      background-size: 140px auto;
      width: 140px;
      height: 140px;
      position: absolute;
      bottom: -7px;
      transform: scale(0.9);

      @include for-size(phone-only) {
        // display: none;
        width: 190px;
        // height: 100%;
        position: relative;
        bottom: 0;
      }
    }

    .maskot-male {
      background-image: url('/assets/jakpreneur/maskot-male.png');
      background-repeat: no-repeat;
      background-size: 140px auto;
      width: 140px;
      height: 140px;
      position: absolute;
      bottom: -6px;
      transform: scale(0.9);
      @include for-size(phone-only) {
        // display: none;
        width: 190px;
        // height: 100%;
        position: relative;
        bottom: 0;
      }
    }
  }

  .info-skpd {
    padding: 0.3rem 0;
    min-height: 100px;

    @include for-size(phone-only) {
      padding: 0.5rem;
      padding-left: 0.5rem !important;
    }

    h6 {
      @include for-size(phone-only) {
        font-size: 0.7rem;
      }
    }
    h5 {
      @include for-size(phone-only) {
        font-size: 0.8rem;
      }
    }
    h3 {
      @include for-size(phone-only) {
        font-size: 1.1rem;
      }
    }
  }
}

.beranda {
  &.mt-50 {
    margin-top: 50px;
  }
  #info-umum {
    .nav-pills .nav-link {
      padding: 0.3rem 0.8rem;
      font-size: 0.85rem;
    }
    .nav-pills .nav-link.active,
    .nav-pills .show > .nav-link {
      color: white;
      background-color: $brand-color;
      border-radius: 10px !important;
      margin: 0 2px;
    }
    // background-color: rgba($color: #fff, $alpha: .2) !important;
    .tabs {
      .tab-actions {
        float: right;
        max-width: 65%;
        .filter {
          font-size: 0.8rem;
          background: rgba(233, 237, 242, 0.4);
          padding: 14px;
          padding-bottom: 12px;
          border-radius: $radius;
          margin-bottom: 10px;
          box-shadow: $box-shadow-hover-sm;

          .custom-checkbox {
            min-width: 55px;
            margin-right: 0.6rem;
          }
        }
      }
      .nav-tabs {
        border-bottom: none;
        background-color: rgba(#e9edf2, 0.4);
        margin-bottom: 15px;
        padding: 5px 8px;
        border-radius: $radius;
        transition: all 0.3s ease-in;
        justify-content: left;

        @include for-size(phone-only) {
          position: relative;
          z-index: 2;
          height: 3rem;
          overflow-y: hidden;
          display: flex;
          flex-wrap: nowrap;
          justify-content: flex-start;
        }
        // .nav-item {
        //   @include for-size(phone-only) {
        //     width: 135px;
        //   }
        // }

        .nav-link {
          color: rgb(73, 80, 87);
          transition: all 0.3s ease-in;
          border-radius: $radius;
          margin: 5px 5px;
          font-weight: 500;
          font-size: 0.85rem;
          // border: 2px solid $brand-color;

          @include for-size(phone-only) {
            padding: 0.4rem 0.5rem;
            white-space: nowrap;
          }

          &:hover {
            border-color: transparent;
            color: $brand-color;
            background-color: $white;
            box-shadow: $box-shadow-hover-sm;
            background-color: rgba(#e9edf2, 0.3);
          }
          &.active {
            background-color: lighten($brand-color, 2%);
            color: var(--white);
            border-color: transparent;
            box-shadow: $box-shadow-smooth-sm;
          }
        }
      }
      .tab-content {
        align-items: center;
        justify-content: center;
        min-height: 225px;
        border: none;
        border-radius: $radius;

        .tab-pane {
          padding-left: 0;
          padding-right: 0;
        }

        .btn-tambah-profil {
          top: 33px;
          position: absolute;
          right: 25px;
          color: $brand-color;
          border-color: transparent;
          box-shadow: $box-shadow-hover-sm;
          transform: scale(1.15);
          transition: all 0.3s ease-in;

          &:hover {
            transform: scale(0.98);
            // box-shadow: $box-shadow-hover-sm;
            background-color: rgba(#e9edf2, 0.5);
          }
        }
      }
    }

    .btn-rounded-color {
      background: $brand-color;
      border: none;
      padding: 7px 10px;
      box-shadow: $box-shadow-smooth-sm;
      transition: all 0.3s ease-in;
      transform: scale(0.98);
      color: var(--white);

      &:hover {
        background: lighten($brand-color, 3%);
        border: none;
        box-shadow: $box-shadow-hover-sm;
        transform: scale(0.96);
      }
      &:focus {
        box-shadow: none;
      }

      &.small {
        padding: 5px 8px;
        font-size: 0.65rem;
        min-width: 122px;
      }
    }

    .tabs-tahapan {
      .tab-content {
        background-color: transparent;
        @include for-size(phone-only) {
          margin-top: 2px !important;
        }

        .tab-pane {
          padding: 0;
        }
      }

      // .nav-pills{
      //   // background-color: transparent;
      // }
    }
    .img-avatar {
      box-shadow: $box-shadow-smooth-sm;
    }

    .card {
      .card-body {
        @include for-size(phone-only) {
          padding: 1.8rem !important;
          figure {
            transform: scale(0.97);
          }
        }
      }
    }

    .row-klasifikasi {
      @include for-size(phone-only) {
        margin-right: 0;
        margin-left: 0;

        > .col,
        > [class*='col-'] {
          padding-right: 0;
          padding-left: 0;
        }
      }

      .last-info {
        @include for-size(phone-only) {
          height: auto;
        }
      }
    }
  }

  .last-info {
    text-align: center;
    color: $white;
    padding: 1rem;
    border-radius: $radius;
    z-index: 9;
    height: 130px;
    box-shadow: $box-shadow-md;
    transition: all 0.2s ease-in;
    background: #36d1dc; /* fallback for old browsers */
    // background: -webkit-linear-gradient(to top, #5B86E5, #36D1DC);  /* Chrome 10-25, Safari 5.1-6 */
    // background: linear-gradient(to top, #5B86E5, #36D1DC); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */

    &:hover {
      box-shadow: $box-shadow-hover-md;
    }

    &.klasifikasi {
      position: relative;
      z-index: 1;
      overflow: hidden; /*if you want to crop the image*/

      &::before {
        content: url('/assets/jakpreneur/bg-flow.png');
        z-index: -1;
        position: absolute;
        left: 12.5%;
        top: -75px;
        opacity: 0.3;
        transform: scale(0.7);
      }

      .progress-desc {
        font-size: 0.65rem;
      }

      .help-btn {
        transform: scale(1.2);
        transition: all 0.2s ease-in;
        margin-top: -1.8rem;
        &:hover {
          cursor: pointer;
          transform: scale(1);
        }
      }

      $colors: (
        'klasifikasi-1': #36d1dc,
        'klasifikasi-2': #00b09b,
        'klasifikasi-3': #f7b733,
        'klasifikasi-4': lighten(#777e87, 10%),
        'klasifikasi-5': #777e87
      );
      @each $order, $color in $colors {
        &.#{$order} {
          background-color: $color;
        }
      }

      .pendamping-show-btn {
        font-size: 0.6rem;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 8px;
        color: #fff;
        border: 1px solid #fff;
        background: rgba($color: #fff, $alpha: 0);
      }

      .pendamping {
        .intitle {
          font-size: 0.6rem;
        }
        &--namentitle {
          .name {
            font-size: 1rem;
            font-weight: 600;
          }
          .title {
            padding: 0.3rem 0.8rem;
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--secondary);
            background: rgba($color: #767676, $alpha: 0.1);
          }
          .name-skpd {
            font-size: 1.2rem;
            font-weight: bold;
          }
        }
        .ponsel-skpd {
          font-size: 1rem;
        }
      }
    }
  }

  .tahapan-all {
    zoom: 0.85;
    .tahapan-item {
      width: 33%;
      //shared style
      %item-title {
        border-radius: $radius;
        padding: 0.4rem;
        font-size: 0.75rem;
        font-weight: 600;
        background-color: #fff;
        height: 55px;
      }
      .item {
        padding: 1.2rem;
        margin: 15px;
        // height:175px;
        // border: 1px solid #000;
        border-radius: $radius;
        text-align: center;
        background-color: rgba(#fff, 1);
        box-shadow: $box-shadow-smooth-md;
        transition: all 0.3s ease-in;

        .item-title {
          @extend %item-title;
          font-size: 1.1rem;
          color: $brand-color;
        }

        &.can-hover {
          &:hover {
            cursor: pointer;
            box-shadow: $box-shadow-hover-sm;
            transform: scale(0.99);
          }
        }

        &--history {
          padding: 1.2rem;
          margin: 10px 10px 30px 10px;
          border-radius: $radius;
          text-align: center;
          background-color: rgba(#fff, 1);
          box-shadow: $box-shadow-hover-lg;
          // height:145px !important;
          transition: all 0.3s ease-in;

          &:hover {
            cursor: pointer;
            transform: scale(0.97);
          }

          .item-title {
            @extend %item-title;
            font-size: 0.88rem;
            box-shadow: $box-shadow-smooth-lg;
          }
        }

        .status-tahapan {
          padding: 0.4rem;
        }
      }
    }
  }
  //asdasd
  .all-tahapan {
    position: relative;
    top: -20px;

    .tabs {
      .nav-tabs {
        border-bottom: none;
        background-color: rgba(#e9edf2, 0.5);
        padding: 0 5px;
        border-radius: $radius;
        transition: all 0.3s ease-in;

        .nav-link {
          color: rgb(73, 80, 87);
          transition: all 0.3s ease-in;
          border-radius: $radius;
          margin: 10px 5px;
          font-weight: 500;

          &:hover {
            border-color: transparent;
            color: $brand-color;
            background-color: $white;
            box-shadow: $box-shadow-hover-sm;
          }
          &.active {
            color: $brand-color;
            border-color: $white;
            box-shadow: $box-shadow-smooth-sm;
          }
        }
      }
      .tab-content {
        border: none;
        border-radius: $radius;

        .tahapan-item {
          border-radius: $radius;
          margin: 0.7rem 0;
          background-color: rgba(#5b86e5, 0.1);
          color: #5b86e5;
          // box-shadow: $box-shadow-hover-sm;
          padding: 0.8rem;
        }
      }
    }
  }
}

.beranda-mobile {
  color: rgb(49, 38, 81);
  #info-umum {
    position: relative;
    .filter-icon {
      position: absolute;
      top: 25px;
      padding: 3px 8px;
      right: 25px;
      background: rgb(230, 228, 230);
      color: rgb(49, 38, 81);
      border-radius: $radius;
      transition: all 0.3s ease-in;

      &:not(.collapsed) {
        background: rgb(49, 38, 81);
        color: rgb(230, 228, 230);
      }
    }
    .tabs {
      .nav {
        margin-bottom: 15px;
        .nav-item {
          font-size: 0.8rem;
          // font-weight: 600;
          position: relative;
          .nav-link {
            color: var(--secondary);
            padding: 0.3rem 0.6rem;
            transition: all 0.3s ease-in;
            border-radius: $radius;
            margin-right: 10px;
            background-color: rgb(230, 228, 230);

            &.active {
              color: rgb(230, 228, 230);
              transition: all 0.3s ease-in;
              background-color: rgb(49, 38, 81);
            }
          }
        }
      }
      .tab-content {
        border: none;

        .filter {
          font-size: 0.8rem;
          background: rgba(233, 237, 242, 0.4);
          padding: 14px;
          padding-bottom: 12px;
          border-radius: $radius;
          margin-bottom: 10px;

          .custom-checkbox {
            min-width: 55px;
            margin-right: 0.6rem;
          }
        }
        .tab-pane {
          padding: 0;
        }
      }
    }
  }
}

// info slider
.card-classification {
  background-color: transparent;
  box-shadow: none;

  &:hover {
    cursor: pointer;
  }

  .inner {
    box-shadow: $box-shadow-lg;
    border-radius: 0.5rem;
    padding: 35px;
    color: #fff;
    height: 180px;
    transition: all 0.2s ease-in;

    &:hover {
      transform: scale(0.99);
      box-shadow: $box-shadow-hover-lg;
    }

    &.image {
      position: relative;
      z-index: 1;
      overflow: hidden; /*if you want to crop the image*/

      &::before {
        content: url('/assets/jakpreneur/bg-flow.png');
        z-index: -1;
        position: absolute;
        left: 15px;
        top: 5px;
        opacity: 0.3;
      }

      .logo {
        background: #fff;
        width: 70px;
        height: 70px;
        float: right;
        bottom: 0;
        border-radius: 10px;
        box-shadow: $box-shadow-md;

        .image {
          background: url('/assets/jakpreneur/logo-jakpreneur-box.png');
          background-size: 70px;
          width: 70px;
          height: 70px;
        }
      }
    }

    $colors: (
      'classification-1': #36d1dc,
      'classification-2': #00b09b,
      'classification-3': #f7b733,
      'classification-4': #777e87
    );
    @each $order, $color in $colors {
      &.#{$order} {
        background-color: $color;
      }
    }
  }

  $images: (
    'image-1': 'revenue1.svg',
    'image-2': 'revenue2.svg',
    'image-3': 'revenue3.svg'
  );

  .image-classification {
    @each $order, $image in $images {
      &.#{$order} {
        position: relative;
        z-index: 1;

        &::before {
          content: url('/assets/jakpreneur/illustration/#{$image}');
          z-index: -1;
          position: absolute;
          right: 15px;
          top: -30px;
          transform: scale(0.6);
        }
      }
    }
  }
}

.slider-classification {
  .owl-stage {
    min-width: 10317px;
  }
  .owl-theme {
    padding: 10px;
    &:hover {
      .owl-nav {
        .owl-prev,
        .owl-next {
          opacity: 1 !important;
        }
      }
    }
    .owl-dots {
      position: absolute;
      left: 21%;
      bottom: 8px;

      .owl-dot {
        span {
          border-radius: 0.1rem;
          width: 20px;
          height: 4px;
          margin: 4px 5px;
          background: rgba(255, 255, 255, 0.6);
        }
        &.active {
          span {
            background: rgba(255, 255, 255, 1);
          }
        }
      }
    }

    .owl-stage {
      .owl-item {
        border-radius: 0.5rem;
        overflow: hidden;
      }
    }

    .owl-nav {
      .owl-prev,
      .owl-next {
        &:hover {
          background-color: rgba(255, 255, 255, 1) !important;
        }
        width: 35px;
        height: 35px;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        display: block !important;
        border-radius: 50%;
        color: #343a40 !important;
        opacity: 0;
        transition: all 0.25s ease 0s;
        box-shadow: rgba(49, 53, 59, 0.12) 0px 1px 6px 0px;
        padding: 0px !important;
        background-color: rgba(255, 255, 255, 0.8);
        background-image: url('/assets/jakpreneur/chevron-up.svg') !important;
        background-repeat: no-repeat !important;
        background-position: center center !important;
        background-size: 40px !important;
      }
      .owl-prev {
        left: -20px;
        transform: translateY(-50%) rotate(-90deg);
      }
      .owl-next {
        right: -20px;
        transform: translateY(-50%) rotate(90deg);
      }
      .owl-prev i,
      .owl-next i {
        transform: scale(2, 5);
        color: #ccc;
      }
    }
  }

  @media (max-width: 479px) {
    .slider-classification {
      min-height: unset !important;
    }
  }
  @media screen and (max-width: 990px) {
    .owl-theme {
      .owl-nav {
        position: absolute;
        top: 35%;
        display: none;
      }
      .owl-dots {
        top: 87%;
        left: 50%;
        transform: translate(-50%, -50%);
      }
    }
  }

  .info-klasifikasi-detail {
    padding: 1rem;
  }
}

.otp-input {
  width: 40px;
  height: 40px;
  padding: 5px;
  margin: 0 10px;
  font-size: 20px;
  border-radius: 4px;
  border: 1px solid rgba(0, 0, 0, 0.3);
  text-align: center;
  &.error {
    border: 1px solid red !important;
  }
}
.otp-input::-webkit-inner-spin-button,
.otp-input::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
.btn-verified {
  position: absolute;
  top: 6px;
  right: 6px;
}
</style>
