<template>
  <div class="p-4">
    <div class="header-of-peserta-kurasi">
      <div class="fs-xl fw-600 jakpreneur-color">Info Peserta</div>
      <div class="detail-info mt-3">
        <b-row>
          <b-col lg="3">
            <div class="fs-nano fw-600">Nama Peserta</div>
            <div class="fs-md">{{ peserta.nama | nullOrDash }}</div>
          </b-col>
          <b-col lg="2">
            <div class="fs-nano fw-600">NIK</div>
            <div class="fs-md">{{ peserta.nik | nullOrDash }}</div>
          </b-col>
          <b-col lg="3">
            <div class="fs-nano fw-600">Alamat Usaha</div>
            <div class="fs-md">{{ peserta.alamat | nullOrDash }}</div>
          </b-col>
          <b-col lg="2">
            <div class="fs-nano fw-600">Usia</div>
            <div class="fs-md">{{ peserta.age | nullOrDash }} Tahun</div>
          </b-col>
          <b-col lg="2">
            <div class="fs-nano fw-600">Jenis Kelamin</div>
            <div class="fs-md">{{ peserta.sex | nullOrDash }}</div>
          </b-col>
        </b-row>
        <br/>
        <b-row>
          <b-col lg="3">
            <div class="fs-nano fw-600">Email</div>
            <div class="fs-md">{{ peserta.email | nullOrDash }}</div>
          </b-col>
          <b-col lg="2">
            <div class="fs-nano fw-600">Tgl Kurasi</div>
            <div class="fs-md">{{ peserta.tgl_kurasi | nullOrDash }}</div>
          </b-col>
          <b-col lg="3">
            <div class="fs-nano fw-600">Nama Kurator</div>
            <div class="fs-md">{{ peserta.nama_kurator | nullOrDash }}</div>
          </b-col>

          <b-col lg="2">
            <div class="fs-nano fw-600">Wilayah Binaan</div>
            <div class="fs-md">
              {{ kasatpel.wilayah_binaan | nullOrDash }}
            </div>
          </b-col>

          <b-col lg="2">
            <div class="fs-nano fw-600">Omset Usaha</div>
            <div class="fs-md">
              {{ formatRupiah(profilUsaha.omset) }}
            </div>
          </b-col>

        </b-row>
        <br/>
        <b-row>
          <b-col lg="3">
            <div class="fs-nano fw-600">Nama Produk</div>
            <div class="fs-md">
              <template v-for="(produk, key) in produks">
                {{ produk.produk.nama_produk | nullOrDash }}
              </template>
            </div>
          </b-col>
          <b-col lg="3">
            <div class="fs-nano fw-600">Kategori Produk</div>
            <div class="fs-md">
              <template v-for="(produk, key) in produks">
                {{ produk.produk.profil_usaha.jenis_usaha | nullOrDash}}
              </template>
            </div>
          </b-col>
          <b-col lg="2">
            <div class="fs-nano fw-600">Tanggal Mulai Usaha</div>
            <div class="fs-md">
              {{ profilUsaha.tgl_mulai_usaha | nullOrDash }}
            </div>
          </b-col>
          <b-col lg="2">
            <div class="fs-nano fw-600">Ponsel</div>
            <div class="fs-md">
              {{ profilUsaha.ponsel | nullOrDash }}
            </div>
          </b-col>
          <b-col lg="2">
            <div class="fs-nano fw-600">Instagram</div>
            <div class="fs-md">
              {{ profilUsaha.media_sosial | nullOrDash }}
            </div>
          </b-col>
        </b-row>
      </div>
    </div>
    <hr>
    <div class="body-of-peserta-kurasi">
      <template v-if="page == 1">
        <b-row>
          <b-col lg="7">
            <div class="fw-600 jakpreneur-color mb-2">List Produk yang dikurasi</div>
            <div class="lists-prdk mt-2">
              <vue-perfect-scrollbar class="scroll-area" :settings="psSettings" @ps-scroll-y="scrollHandle">
                <b-row>
                  <template v-if="!loading">
                    <template v-if="produks.length">
                      <template v-for="(produk, key) in produks">
                        <div :key="key" class="col-3 produk-items" @click="selectProduct(produk)">
                          <b-form-checkbox
                          :id="`${produk.id}`"
                          :name="`${produk.id}`"
                          :value="`${produk.id}`"
                          v-model="model.multiples">
                          <div
                            class="items d-flex justify-content-center flex-column"
                            :class="{
                              'selected':selectedProduk.id == produk.id,
                            }"
                          >
                            <!-- <div v-if="produk.status_kurasi !== null" :class="`status-produk color-${produk.status_kurasi}`">{{ produk.status_kurasi_txt }}</div> -->

                            <div v-if="produk.status_kurasi == 5" :class="`grade-produk`" v-b-tooltip.hover :title="`Grade ${produk.nilai_akhir}`">
                              <i class="fe fe-award"></i> {{ produk.nilai_akhir }}
                            </div>

                            <div :class="`items--image`">
                              <b-img :src="produk.produk.photos[0].image_url" fluid></b-img>
                              <!-- {{ produk.produk.photos[0].image_url }} -->
                            </div>
                            <div class="items--detail text-left p-2">
                              <div class="items--label text-truncate">
                                {{ produk.produk.nama_produk }}
                              </div>
                              <div class="fw-600 items--price">
                                Rp. {{ produk.produk.harga_asli | separator }}
                              </div>
                              <template v-if="produk.produk.profil_usaha">
                                <hr class="my-2">
                                <i class="fe fe-shopping-bag mr-2"></i> {{ produk.produk.profil_usaha.jenis_usaha }}
                              </template>
                            </div>
                          </div>
                        </b-form-checkbox>
                          <hr class="my-2">
                          <b-button size="sm" variant="info" @click="onViewImage(produk)" >
                            <i class="fe fe-eye"> Lihat Image</i>
                          </b-button>
                        </div>
                      </template>
                    </template>
                    <template v-else>
                      <b-col cols="12" class="text-center my-6 fs-sm">
                        Produk Tidak Ditemukan
                      </b-col>
                    </template>
                  </template>
                  <template v-else>
                    <b-col cols="12" class="text-center my-6 fs-sm">
                      Memuat Produk...
                    </b-col>
                  </template>
                </b-row>
              </vue-perfect-scrollbar>
            </div>
          </b-col>
          <b-col lg="5" class="border-left">
            <div class="fw-600 jakpreneur-color mb-2">Detail Informasi</div>
            <div class="fs-nano fw-600 mt-4">Jenis Usaha</div>
            <div class="fs-md">{{ jenisUsaha | nullOrDash }}</div>
            <div class="kriteria-quest py-2 fs-sm">
              <template v-if="selectedQuest.length">
                <template v-for="(quest, key) in selectedQuest">
                  <div :key="key" class="p-1"><i class="fe fe-check-square mr-1"></i>{{ quest.nama }}</div>
                </template>
              </template>
            </div>

            <!-- CAN Pilih Jenis Dan Kriteria -->
            <div
              class="form-manual-kurasi"
              v-if="selectedProduk.diajukan_sendiri && selectedProduk.status_kurasi == 0 && selectedProduk.kriteria_quest.length == 0 && !proses.hideBtn && (!$app.user.is_peserta && $app.user.can('Manage Kurasi Pendamping'))"
            >
              <b-form-group
                class="mb-0 text-right mt-4"
              >
                <b-button
                  variant="info"
                  block
                  size="md"
                  @click="prosesProduk"
                  :disabled="!hasProduk"
                >
                  <i class="fe fe-align-justify mr-1"></i> Proses Produk Peserta
                </b-button>
              </b-form-group>
            </div>

            <!-- CAN VALIDASI PENDAMPING KHUSUS KURASI TERBUKA -->
            <div
              class="form-validasi"
              v-if="($app.user.is_pendamping) && selectedProduk.is_pendamping == 0"
            >
              <hr class="my-2">
              <div class="fw-600 jakpreneur-color mb-2">Proses Validasi Pendamping</div>
              <b-alert show class="my-2 p-2" variant="warning" dismissible>
                <div class="fw-600 fs-sm">Note:</div>
                <div class="fs-nano">- Pilih produk yang akan divalidasi</div>
              </b-alert>
              <b-form @submit.prevent="onProcess('validasi_pendamping')" :novalidate="true">
                <b-form-group>
                  <template slot="label">
                    <div class="fs-nano fw-600">Status Validasi</div>
                  </template>
                  <b-form-radio-group
                    id="status_validasi"
                    v-model="validasi_pendamping.status"
                    :options="validasi_pendamping.options"
                    value-field="value"
                    text-field="name"
                    name="status_validasi"
                    v-validate="'required'"
                    data-vv-name="status_validasi"
                    data-vv-as="Status Validasi"
                    required
                    :class="{'is-invalid': errors.has('status_validasi')}"
                  ></b-form-radio-group>
                  <invalid-feedback :error="errors.first('status_validasi')"></invalid-feedback>
                </b-form-group>

                <b-form-group
                  class="mb-0 text-right mt-4"
                >
                  <b-button
                    type="submit"
                    variant="info"
                    block
                    size="md"
                    :disabled="!hasProduk"
                  >
                    <i class="fe fe-check-circle mr-1"></i>Validasi
                  </b-button>
                </b-form-group>
              </b-form>
            </div>

            <!-- CAN Validasi Peserta Kurasi -->
            <div
              class="form-validasi"
              v-if="($app.user.can('Validasi Peserta Kurasi') && $app.profil.is_tugas == 0) && selectedProduk.is_kecamatan == 0"
            >
              <hr class="my-2">
              <div class="fw-600 jakpreneur-color mb-2">Proses Validasi</div>
              <b-alert show class="my-2 p-2" variant="warning" dismissible>
                <div class="fw-600 fs-sm">Note:</div>
                <div class="fs-nano">- Pilih produk yang akan divalidasi</div>
              </b-alert>
              <b-form @submit.prevent="onProcess('validasi')" :novalidate="true">
                <b-form-group>
                  <template slot="label">
                    <div class="fs-nano fw-600">Status Validasi</div>
                  </template>
                  <b-form-radio-group
                    id="status_validasi"
                    v-model="validasi.status"
                    :options="validasi.options"
                    value-field="value"
                    text-field="name"
                    name="status_validasi"
                    v-validate="'required'"
                    data-vv-name="status_validasi"
                    data-vv-as="Status Validasi"
                    required
                    :class="{'is-invalid': errors.has('status_validasi')}"
                  ></b-form-radio-group>
                  <invalid-feedback :error="errors.first('status_validasi')"></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label-for="catatan_validasi"
                  class="mb-0"
                >
                  <template slot="label">
                    <div class="fs-nano fw-600">Catatan Validasi</div>
                  </template>
                  <b-form-textarea
                    id="catatan_validasi"
                    v-model="validasi.catatan"
                    name="catatan_validasi"
                    v-validate="'required'"
                    data-vv-name="catatan_validasi"
                    data-vv-as="Catatan Validasi"
                  ></b-form-textarea>
                  <invalid-feedback :error="errors.first('catatan_validasi')"></invalid-feedback>
                </b-form-group>
                <b-form-group
                  class="mb-0 text-right mt-4"
                >
                  <b-button
                    type="submit"
                    variant="info"
                    block
                    size="md"
                    :disabled="!hasProduk"
                  >
                    <i class="fe fe-check-circle mr-1"></i>Validasi
                  </b-button>
                </b-form-group>
              </b-form>
            </div>

            <!-- VALIDASI SUDIN TERUSKAN KE DINAS -->
            <div
              class="form-validasi"
              v-if="($app.user.roles[0].name == 'kepala' && $app.user.is_admin_skpd) && selectedProduk.is_kasudin== 0 "
            >
              <hr class="my-2">
              <div class="fw-600 jakpreneur-color mb-2">Proses Validasi Sudin</div>
              <b-alert show class="my-2 p-2" variant="warning" dismissible>
                <div class="fw-600 fs-sm">Note:</div>
                <div class="fs-nano">- Pilih produk yang akan divalidasi</div>
              </b-alert>
              <b-form @submit.prevent="onProcess('validasi_sudin')" :novalidate="true">
                <b-form-group>
                  <template slot="label">
                    <div class="fs-nano fw-600">Status Validasi</div>
                  </template>
                  <b-form-radio-group
                    id="status_validasi"
                    v-model="validasi_sudin.status"
                    :options="validasi_sudin.options"
                    value-field="value"
                    text-field="name"
                    name="status_validasi"
                    v-validate="'required'"
                    data-vv-name="status_validasi"
                    data-vv-as="Status Validasi"
                    required
                    :class="{'is-invalid': errors.has('status_validasi')}"
                  ></b-form-radio-group>
                  <invalid-feedback :error="errors.first('status_validasi')"></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label-for="catatan_validasi"
                  class="mb-0"
                >
                  <template slot="label">
                    <div class="fs-nano fw-600">Catatan Validasi</div>
                  </template>
                  <b-form-textarea
                    id="catatan_validasi"
                    v-model="validasi_sudin.catatan"
                    name="catatan_validasi"
                    v-validate="'required'"
                    data-vv-name="catatan_validasi"
                    data-vv-as="Catatan Validasi"
                  ></b-form-textarea>
                  <invalid-feedback :error="errors.first('catatan_validasi')"></invalid-feedback>
                </b-form-group>
                <b-form-group
                  class="mb-0 text-right mt-4"
                >
                  <b-button
                    type="submit"
                    variant="info"
                    block
                    size="md"
                    :disabled="!hasProduk"
                  >
                    <i class="fe fe-check-circle mr-1"></i>Validasi
                  </b-button>
                </b-form-group>
              </b-form>
            </div>

            <!-- CAN Teruskan Peserta Kurasi -->
            <!-- STATUS KURASI GANTI 7 -->
            <div
              class="form-teruskan"
              v-if="($app.user.can('Teruskan Peserta Kurasi') && $app.profil.is_tugas == '1') && selectedProduk.is_dinas == 0"
            >
              <hr class="my-2">
              <!-- {{ selectedProduk }} -->
              <div class="fw-600 jakpreneur-color mb-2">Proses Kurasi</div>
              <b-form @submit.prevent="onProcess('teruskan')" :novalidate="true">
                <b-form-group>
                  <template slot="label">
                    <div class="fs-nano fw-600">Tanggal Kurasi</div>
                  </template>
                  <b-form-select v-model="teruskan.tanggal_kurasi" :options="optionsTanggal" size="sm" class="w-50"></b-form-select>
                  <invalid-feedback :error="errors.first('tanggal')"></invalid-feedback>
                </b-form-group>
                <b-form-group>
                  <template slot="label">
                    <div class="fs-nano fw-600">Status</div>
                  </template>
                  <b-form-radio-group
                    id="status_teruskan"
                    v-model="teruskan.status"
                    :options="teruskan.options"
                    value-field="value"
                    text-field="name"
                    name="status_teruskan"
                    v-validate="'required'"
                    data-vv-name="status_teruskan"
                    data-vv-as="Status Teruskan"
                    required
                    :class="{'is-invalid': errors.has('status_teruskan')}"
                  ></b-form-radio-group>
                  <invalid-feedback :error="errors.first('status_teruskan')"></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label-for="catatan_teruskan"
                  class="mb-0"
                >
                  <template slot="label">
                    <div class="fs-nano fw-600">Catatan</div>
                  </template>
                  <b-form-textarea
                    id="catatan_teruskan"
                    v-model="teruskan.catatan"
                    v-validate="'required'"
                    data-vv-name="catatan_teruskan"
                    data-vv-as="Catatan Teruskan"
                  ></b-form-textarea>
                  <invalid-feedback :error="errors.first('catatan_teruskan')"></invalid-feedback>
                </b-form-group>
                <b-form-group
                  class="mb-0 text-right mt-4"
                >
                  <b-button
                    variant="info"
                    block
                    size="md"
                    type="submit"
                    :disabled="!hasProduk"
                  >
                    <i class="fe fe-external-link mr-1"></i>Teruskan
                  </b-button>
                </b-form-group>
              </b-form>
            </div>

            <!-- CAN Kurasi Peserta -->
            <div
              class="form-kurasi"
              v-if="$app.user.can('Kurasi Peserta') && selectedProduk.is_dinas == 1"
            >
              <hr class="my-2">
              <div class="fw-600 jakpreneur-color mb-2">Proses Kurasi</div>
              <b-form>
                <b-form-group
                  class="mb-0 text-right mt-4"
                >
                  <b-button
                    :variant="selectedProduk.status_kurasi == 5 ? 'success' : 'info'"
                    block
                    size="md"
                    @click="cekLoop(page)"
                    :disabled="!hasProduk"
                  >
                    <template v-if="selectedProduk.is_dinas == 1">
                      Selanjutnya<i class="fe fe-chevron-right ml-1"></i>
                    </template>
                    <template v-else>
                      Lihat Penilaian<i class="fe fe-chevron-right ml-1"></i>
                    </template>
                  </b-button>
                  <b-button
                    v-if="selectedProduk.status_kurasi != 5 && selectedProduk.is_dinas == 1"
                    variant="danger"
                    block
                    size="md"
                    @click="confirmKurasi()"
                    :disabled="!hasProduk"
                  >Batal Kurasi<i class="fe fe-chevron-right ml-1"></i>
                  </b-button>
                </b-form-group>
              </b-form>
            </div>
          </b-col>
        </b-row>
      </template>
      <template v-if="page == 2">
        <penilaian-form @onBack="onBack" :produk="selectedProduk" @done="onDoneKurasi" :idMultiple="multiple"></penilaian-form>
      </template>
    </div>
    <b-modal
        v-model="showConfirmKurasi"
        size="lg"
        title="Konfirmasi Kurasi"
        hide-footer
    >
      <form>
        <b-row>
          <b-col xl="12" class="mr-auto">
            <b-card>
                <b-form-group
                  label-cols="3"
                  label="Silahkan Isi Catatan disini"
                  label-for="Catatan"
                >
                <b-form-textarea
                    v-model="model.alasan"
                    required
                    placeholder="Isikan Catatan Disini"
                    v-validate="'required'"
                    data-vv-name="catatan"
                    data-vv-as="catatan"
                  ></b-form-textarea>
                </b-form-group>
            </b-card>
          </b-col>
        </b-row>
        <b-row slot="footer">
            <b-col md class="text-center">
              <b-button variant="danger" size="sm" @click="BatalKurasi()"
                >BATAL KURASI</b-button
              >
            </b-col>
          </b-row>
      </form>
    </b-modal>
    <b-modal
    v-if="modalImageView"
      size="lg"
      id="modal-banner"
      hide-footer
      hide-header
      no-enforce-focus
      centered
    >
    </b-modal>
    <b-modal
      size="xl"
      id="lihat-peserta"
      hide-footer
      centered
      body-class="p-0"
      v-model="proses.modal"
      title="Pilih Jenis Usaha dan Kriteria"
      no-enforce-focus
      no-close-on-backdrop
      no-close-on-esc
    >
      <step-terbuka
        v-if="proses.modal"
        :user-slug="userSlug"
        :kurasi-id="kurasiId"
        :selected-produk="selectedProduk"
        @close-modal="onCloseModal"
      ></step-terbuka>
    </b-modal>
    <b-modal v-model="modalImageView" hide-footer size="xl">
        <modal-image-view :foto_produks="produkss"></modal-image-view>
    </b-modal>
  </div>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import moment from 'moment'

export default {
  name: 'LihatPeserta',
  components: {
    VuePerfectScrollbar,
    PenilaianForm: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/PenilaianForm'),
    StepTerbuka: () =>
      import(/* webpackChunkName: "admin-ref" */ '@/backend/views/kurasi/peserta/StepTerbuka'),
      modalImageView: () =>
      import(
        '@/backend/views/kurasi/peserta/ImageView'
      ),
  },
  props: {
    userSlug: {
      type: String,
      default: ''
    },
    kurasiId: {
      type: [String, Number],
      default: null
    },
    kurasi: {
      type: Object,
      default: () => {}
    },
    detailKurasiId: {
      type: String,
      default: ''
    },
  },
  data() {
    let vm = this
    return {
      produkss:null,
      showConfirmKurasi:false,
      modalImageView:false,
      loading: false,
      page: 1,
      pesertaKurasi: {
        status_kurasi: {
          nama: null,
          deskripsi: null
        },
        slug_path: null
      },
      peserta: {
        nama: null,
        nik: null,
        alamat: null
      },
      kasatpel: {
        wilayah_binaan: null
      },
      produks: [],
      profilUsaha: [],
      selectedQuest: [],

      selectedProduk: {
        id:null
      },
      multiple: [],
      validasi_pendamping: {
        status: null,
        options: [
          { value: 1, name: 'Diterima' },
          { value: 2, name: 'Ditolak' },
        ],
      },
      validasi: {
        status: null,
        catatan: null,
        options: [
          { value: 1, name: 'Diterima' },
          { value: 2, name: 'Ditolak' },
        ],
      },
      validasi_sudin: {
        status: null,
        catatan: null,
        options: [
          { value: 1, name: 'Diterima' },
          { value: 2, name: 'Ditolak' },
        ],
      },
      teruskan: {
        status: null,
        catatan: null,
        kurasi_id: vm.kurasi.id,
        tanggal_kurasi: null,
        lokasi: vm.kurasi.lokasi,
        message: 'Ingin meneruskan peserta kurasi kepada kurator?',
        options: [
          { value: 1, name: 'Teruskan Ke Kurator' },
          { value: 2, name: 'Waiting List' },
        ]
      },
      model:{
        alasan:null,
        multiples:[],
      },
      psSettings: {
        maxScrollbarLength: 200,
        minScrollbarLength: 40,
        suppressScrollX: true,
        wheelPropagation: false,
        interceptRailY: (styles) => ({ ...styles, height: 0 })
      },
      proses: {
        modal: false,
        hideBtn: false
      }
    }
  },
  computed: {
    jenisUsaha() {
      return this.selectedQuest ? _.first(this.selectedQuest)?.kriteria : '-'
    },
    hasProduk() {
      return this.selectedProduk.id
    },
    optionsTanggal() {
      var startDate = moment(this.kurasi.mulai);
      var endDate = moment(this.kurasi.selesai);
      return this.getDaysBetweenDates(startDate, endDate)
    }
  },
  created() {
    this.fetchProduk()
    this.fetchKasatpel()
  },
  methods: {
    async cekLoop(page){
      this.page = page + 1
      this.multiple = this.model.multiples
    },
    async lanjutKurasi(page){
      this.page = page + 1
      this.showConfirmKurasi = false
    },
    async confirmKurasi(){
      this.multiple = this.model.multiples
      //this.page = page + 1
      this.showConfirmKurasi = true
    },
    async BatalKurasi(selectedProduk){
      this.multiple = this.model.multiples
      let router = this.$router
      let action = this.$app.route(
        'admin.peserta-kurasi.batal-kurasi',
        {
          detail_kurasi_id : this.multiple
        }
      )
      let formData = this.$app.objectToFormData(this.model)
      let { data } = await this.$http.post(action, formData)
      this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.showConfirmKurasi = false
          this.$router.push('/kurasi')
        }
    },
    getDaysBetweenDates(startDate, endDate) {
      var now = startDate.clone(), dates = [];

      moment.locale('id')
      while (now.isSameOrBefore(endDate)) {
        dates.push({value:now.format('YYYY-MM-DD'), text:moment(now).format('DD MMMM YYYY')});
        now.add(1, 'days');
      }
      return dates;
    },
    async fetchProduk(){
      this.loading = true
      let url = this.$app.route('admin.peserta-kurasi.produk-peserta-kurasi', {
        peserta:this.userSlug,
        kurasi:this.kurasiId,
        detailId:this.detailKurasiId
      })
      this.$http.get(url)
      .then(result => {
        let res = result.data.data
        this.peserta = res.peserta
        this.produks = res.detail
        this.profilUsaha = res.profil_usaha

        this.pesertaKurasi = _.pick(res, ['status_kurasi', 'slug_path'])
      })
      .finally(() => {
        this.loading = false
      })

    },
    async fetchKasatpel(){
      this.loading = true
      let url = this.$app.route('admin.peserta-kurasi.kasatpel-peserta-kurasi', {
        peserta:this.userSlug
      })
      this.$http.get(url)
      .then(result => {
        this.kasatpel = result.data.data

      })
      .finally(() => {
        this.loading = false
      })

    },
    selectProduct(produk) {
      this.proses.hideBtn = false
      this.selectedQuest = produk.kriteria_quest
      this.selectedProduk = produk
    },
    scrollHandle (evt) {
    },
    async onProcess(type) {
      let vm = this
      vm.multiple = vm.model.multiples
      let produk = vm.selectedProduk?.produk
      let isSuccess = await vm.$validator.validate()
      if(!isSuccess) return false

      let question = type == 'validasi' || 'validasi_sudin' || 'validasi_pendamping' ?
        `Ingin memvalidasi produk <br>
        <div class="fw-600">${produk.nama_produk}</div>`
      : vm[type].message
      let confirmation = await vm.$app.swal({
        title:'Apakah anda yakin?',
        html: question,
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.'
      })

      let params = {
        peserta: vm.pesertaKurasi?.slug_path,
        produk: vm.selectedProduk.slug_path,
        detailPesertaKurasi : vm.multiple
      }
      if (confirmation.value) {
        try {
          vm.loading = true
          let { data } = await vm.$http.post(
            vm.$app.route(`admin.peserta-kurasi.${type}-kurasi`, params),
              _.pick(vm[type], ['status', 'catatan', 'tanggal_kurasi', 'lokasi', 'kurasi_id']
            )
          )

          vm.loading = false
          vm.$app.noty[data.status](data.message)
          vm.fetchProduk()
          vm.clearInput(type)
        } catch (e) {
          vm.$app.error(e)
        }
      }
    },
    clearInput(type) {
      this[type].status = null
      this[type].catatan = null
      this.selectedQuest = []
      this.selectedProduk.id = null

      this.$validator.reset()
      if(type != 'validasi') {
        this.$emit('close-modal')
      }
    },
    onBack() {
      this.page = this.page - 1
    },
    onDoneKurasi() {
      this.$emit('close-modal')
    },
    prosesProduk() {
      this.proses.modal = true
    },
    onCloseModal(id) {
      this.proses.modal = false
      this.fetchProduk()

      this.$nextTick(() => {
        this.selectedQuest = []
        this.selectedProduk.id = null
        this.proses.hideBtn = true
      })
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
    },
    async onViewImage(produk) {
      this.modalImageView = true
      this.produkss = produk.foto_produk
    }
  }
}
</script>

<style lang="scss">
  .scroll-area {
    position: relative;
    height: calc(66vh - 55px);
    margin: auto;
  }
  .body-of-peserta-kurasi {
    .produk-items {
      padding: .8rem;
      .items {
        font-size: .7rem;
        border-radius: .6rem;
        transition: all ease-in .3s;
        box-shadow: rgba(0, 0, 0, 0.06) 0px 1px 8px 1px;

        &--image {
          aspect-ratio: 3 / 2;
          border-radius: .6rem .6rem 0 0;
          opacity: .8;
          overflow: hidden;

          img {
            object-fit: cover;
            object-position: top;
            aspect-ratio: 3 / 2;
          }
        }

        .status-produk {
          padding: .3rem;
          font-size: .5rem;
          position: absolute;
          color: #000;
          border-radius: .4rem;
          background: #fff;
          top: 20px;
          right: 20px;
          z-index: 9;

          &.color-0 {
            background: #ffae00;
          }
          &.color-1 {
            background: #2DEA8F;
          }
          &.color-2 {
            background: #e5ff00;
          }
          &.color-3 {
            background: #28C7FA;
          }
          &.color-4 {
            background: #0d00ff;
          }
          &.color-5 {
            background: #2DEA8F;
          }
          &.color-7 {
            background: rgb(183, 255, 0);
          }
        }

        .grade-produk {
          padding: .2rem .3rem;
          font-size: .65rem;
          position: absolute;
          color: #fff;
          border-radius: .4rem;
          background: #fbbc05;
          top: 20px;
          left: 20px;
          z-index: 9;
        }

        &--label {
          font-size: .7rem;
        }

        &:hover, &.selected {
          cursor: pointer;
          background: #f46a46;
          color: #fff;

          .items--image {
            opacity: 1;
          }
        }
      }
    }
  }
</style>
