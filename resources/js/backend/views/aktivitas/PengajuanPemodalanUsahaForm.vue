<template>
  <div>
    <ve-loading
      :active="loading || pending"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-row>
      <b-col lg="12" md="12" sm="12">
        <b-card>
          <h3>PEMODALAN DARI - BANK DKI</h3>
          <b-img
            src="/assets/jakpreneur/logo-bankdki.png"
            width="150px"
            style="position: absolute; right: 50px; top: 25px;"
          ></b-img>
        </b-card>
      </b-col>
      <b-col cols="12">
        <b-alert show variant="info">
          <h4 class="alert-heading">
            <i class="fe fe-info-circle"></i>Informasi
          </h4>
          <p>
            Silahkan anda mengisi form pengajuan pemodalan Bank DKI dengan
            benar, lengkap dan sesuai dengan data yang anda miliki.
          </p>
          <hr />
          <p class="mb-0">
            *). Pilih Profil Usaha yang sudah di verifikasi oleh pendamping.
            <br />
            *). Pastikan Nama Bank dan Nomor Rekening di isi dengan benar.
            <br />
            *). Pastikan Foto KTP dan Foto Selfie dengan KTP dengan terlihat
            dengan jelas. <br />
            *). Nama dan Nomor Rekening wajib Atas Nama Peserta Akun Jakpreneur.
          </p>
        </b-alert>
      </b-col>

      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-4">
          <template slot="header">
            <h3 class="card-title">Data Peserta</h3>
            <div class="card-options">
              <b-button
                class="shadow"
                variant="warning"
                v-b-tooltip.hover
                title="Periksa kembali data yang di inputkan, pastikan sudah sesuai"
                pill
              >
                <i class="fe fe-info"></i>
              </b-button>
            </div>
          </template>
          <hr />
          <b-form-group label-cols="3" label="NIK">
            <strong>{{ model.nik }}</strong>
          </b-form-group>
          <b-form-group label-cols="3" label="Nama">
            <strong>{{ model.nama }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="Tempat Lahir">
            <strong>{{ model.tempat_lahir }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="Tanggal Lahir">
            <strong>{{ model.tgl_lahir }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="Email Aktif">
            <strong>{{ model.email }}</strong>
          </b-form-group>
          <b-form-group label-cols="3" label="Ponsel Aktif">
            <strong>{{ model.no_hp }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="Jenis Kelamin">
            <strong>{{ model.jenis_kelamin.label }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="Agama">
            <strong>{{ model.agama.label }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="Status Perkawinan">
            <strong>{{ model.status_kawin.label }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="SKPD Pembina" class="pb-3">
            <strong>{{ model.skpd }}</strong>
          </b-form-group>
        </b-card>
      </b-col>
      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-4" ref="profilUsaha">
          <form ref="formPengajuan" @submit.prevent="ajukanPemodalan">
            <template v-if="selectedPage == 1">
              <template v-if="model.status_kawin.id == 1">
                <h3 class="card-title">Identitas Pasangan Suami/Istri</h3>
                <b-alert show variant="info">
                  <h4 class="alert-heading">
                    <i class="fe fe-info-circle"></i> Informasi
                  </h4>
                  <p>
                    Silahkan isi identitas pasangan suami/istri untuk proses
                    verifikasi pihak Bank DKI
                  </p>
                </b-alert>
                <b-form-group label-cols="3" label="NIK Pasangan">
                  <template slot="label">
                    NIK Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-input
                    v-validate="'required|numeric'"
                    v-model="model.nik_pasangan"
                    cols="3"
                    type="number"
                    autocomplete="off"
                    required
                    v-mask="'################'"
                  ></b-form-input>
                  <span style="color: red;">Nik pasangan harus sesuai</span>
                </b-form-group>

                <b-form-group label-cols="3" label="Nama Pasangan">
                  <template slot="label">
                    Nama Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-input
                    v-model="model.nama_pasangan"
                    cols="3"
                    autocomplete="off"
                    required
                  ></b-form-input>
                </b-form-group>

                <b-form-group label-cols="3" label="Jenis Kelamin Pasangan">
                  <template slot="label">
                    Jenis Kelamin Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-select
                    v-model="model.jenis_kelamin_pasangan"
                    value-field="id"
                    text-field="label"
                    required
                    :options="optionsJenisKelamin"
                  >
                  </b-form-select>
                </b-form-group>

                <b-form-group label-cols="3" label="Tempat Lahir Pasangan">
                  <template slot="label">
                    Tempat Lahir Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-input
                    v-model="model.tempat_lahir_pasangan"
                    cols="3"
                    autocomplete="off"
                    required
                  ></b-form-input>
                </b-form-group>

                <b-form-group
                  label-cols="3"
                  label="Tanggal Lahir Pasangan"
                  label-for="tgl_lahir"
                >
                  <template slot="label">
                    Tanggal Lahir Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>

                  <v-datepicker
                    id="tgl_lahir"
                    name="tgl_lahir"
                    class="form-control"
                    :language="localeDate"
                    :format="formatTglLahir"
                    initial-view="year"
                    :disabled-dates="disabledDates"
                    v-model="model.tgl_lahir_pasangan"
                    v-validate="'required'"
                    data-vv-name="tgl_lahir"
                    data-vv-as="Tanggal Lahir"
                  >
                  </v-datepicker>
                </b-form-group>

                <b-form-group label-cols="3" label="No HP Pasangan">
                  <template slot="label">
                    No HP Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-input
                    v-model="model.no_hp_pasangan"
                    cols="3"
                    type="number"
                    autocomplete="off"
                    required
                  ></b-form-input>
                </b-form-group>

                <b-form-group label-cols="3" label="Agama Pasangan">
                  <template slot="label">
                    Agama Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-select
                    v-model="model.agama_pasangan"
                    value-field="id"
                    text-field="label"
                    required
                    :options="optionsAgama"
                  >
                  </b-form-select>
                </b-form-group>

                <b-form-group
                  label-for="npwp"
                  label-cols="3"
                  :feedback="feedback('npwp')"
                >
                  <template slot="label">
                    NPWP Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-input
                    v-mask="'##.###.###.#-###.###'"
                    placeholder="00.111.222.3-444.000"
                    v-model="model.npwp_pasangan"
                    name="npwp_pasangan"
                    required
                    :class="{ 'is-invalid': errors.has('npwp_pasangan') }"
                    v-validate="'required'"
                    data-vv-name="npwp_pasangan"
                    data-vv-as="NPWP Pasangan"
                  ></b-form-input>
                  <invalid-feedback
                    :error="errors.first('npwp_pasangan')"
                  ></invalid-feedback>
                </b-form-group>

                <b-form-group label-cols="3" label="Alamat Pasangan">
                  <template slot="label">
                    Alamat Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-input
                    v-model="model.alamat_pasangan"
                    cols="3"
                    autocomplete="off"
                    required
                  ></b-form-input>
                </b-form-group>

                <b-form-group
                  label="Foto KTP Pasangan"
                  label-for="ktp-pasangan"
                  :label-cols="3"
                  :feedback="feedback('ktp-pasangan')"
                >
                  <template slot="label">
                    Foto KTP Pasangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      Wajib
                    </b-badge>
                  </template>
                  <b-form-file
                    v-model="model.foto_ktp_pasangan"
                    :state="Boolean(model.foto_ktp_pasangan)"
                    placeholder="Klik untuk Upload foto KTP pasangan..."
                    drop-placeholder="Drop file here..."
                  ></b-form-file>
                </b-form-group>

                <hr />
              </template>
              <h3 class="card-title">Profil Usaha</h3>
              <b-form-group label-cols="3" label="No HP Aktif">
                <template slot="label">
                  No HP Aktif
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  v-model="model.no_hp"
                  cols="3"
                  type="number"
                  autocomplete="off"
                  required
                ></b-form-input>
              </b-form-group>

              <b-form-group
                label-for="npwp"
                label-cols="3"
                :feedback="feedback('npwp')"
              >
                <template slot="label">
                  NPWP
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  v-mask="'##.###.###.#-###.###'"
                  placeholder="00.111.222.3-444.000"
                  v-model="model.npwp"
                  name="npwp"
                  required
                  :class="{ 'is-invalid': errors.has('npwp') }"
                  v-validate="'required'"
                  data-vv-name="npwp"
                  data-vv-as="NPWP"
                ></b-form-input>
                <invalid-feedback
                  :error="errors.first('npwp')"
                ></invalid-feedback>
              </b-form-group>

              <!-- <b-form-group label-cols="3" label="Pilih Perizinan">
                <template slot="label">
                  Pilih Perizinan
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-select
                  v-model="selectedPerizinan"
                  value-field="id"
                  text-field="nama_usaha"
                  required
                  :options="perizinans"
                >
                </b-form-select>
              </b-form-group> -->

              <b-form-group label-cols="3" label="Pilih Profil Usaha">
                <template slot="label">
                  Pilih Profil Usaha
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-select
                  v-model="selectedProfilUsaha"
                  value-field="id"
                  text-field="nama_komersil"
                  :options="profilUsaha"
                >
                </b-form-select>
              </b-form-group>
              <b-form-group label-cols="3" label="Nomor Perizinan">
                <strong>{{ model.profil_usaha?.nib }}</strong>
              </b-form-group>
              <b-form-group label-cols="3" label="Nama Usaha">
                <strong>{{ model.profil_usaha?.nama_usaha }}</strong>
              </b-form-group>
              <b-form-group label-cols="3" label="Alamat Usaha">
                <strong>{{
                  model.profil_usaha
                    ? model.profil_usaha.alamat_usaha
                    : model.profil_usaha.peserta.alamat
                }}</strong>
              </b-form-group>
              <b-form-group label-cols="3" label="Mulai Beroperasi">
                <strong>{{
                  model.profil_usaha
                    ? model.profil_usaha.mulai_beroperasi
                    : null | formatDateFull
                }}</strong>
              </b-form-group>
            </template>
            <template v-if="selectedPage == 2">
              <h3 class="card-title">Pengajuan</h3>
              <b-form-group label-cols="3" label="Pilih Sub Produk">
                <template slot="label">
                  Pilih Sub Produk
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-select
                  v-model="model.subProduk"
                  value-field="id"
                  text-field="label"
                  required
                  :options="optionsSubProduk"
                >
                </b-form-select>
              </b-form-group>
              <b-form-group label-cols="3" label="Nomor Rekening">
                <template slot="label">
                  Nomor Rekening
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  v-model="model.nomor_rekening"
                  cols="3"
                  type="number"
                  autocomplete="off"
                  required
                ></b-form-input>
                <small class="text-danger"
                  >Pastikan Nomor Rekening sudah benar ketika melakukan
                  pengajuan</small
                >
              </b-form-group>
              <b-form-group label-cols="3" label="Pilih Cabang">
                <template slot="label">
                  Pilih Cabang
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-select
                  v-model="model.cabang"
                  value-field="id_cabang"
                  text-field="nama_cabang"
                  required
                  :options="masterCabang"
                >
                </b-form-select>
              </b-form-group>

              <b-form-group label-cols="3" label="Nominal">
                <template slot="label">
                  Nominal
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <currency-input
                  class="form-control"
                  required
                  :decimal-length="0"
                  v-model="model.plafond"
                  autocomplete="off"
                  currency="IDR"
                  locale="id"
                >
                </currency-input>
              </b-form-group>

              <b-form-group label-cols="3" label="Tenor">
                <template slot="label">
                  Tenor
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <div class="d-flex align-items-center">
                  <b-form-input
                    v-model="model.tenor"
                    cols="3"
                    v-mask="'##'"
                    autocomplete="off"
                    required
                    style="max-width: 80px !important"
                  ></b-form-input>
                  <span class="pl-3 pr-3">
                    Bulan
                  </span>
                </div>
              </b-form-group>

              <b-form-group
                label="KTP"
                label-for="ktp"
                :label-cols="3"
                :feedback="feedback('ktp')"
              >
                <template slot="label">
                  Foto KTP
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-file
                  v-model="model.ktp"
                  :state="Boolean(model.ktp)"
                  placeholder="Klik untuk Upload foto KTP..."
                  accept="image/*"
                  drop-placeholder="Drop file here..."
                ></b-form-file>
              </b-form-group>

              <b-form-group
                label="Foto Selfie"
                label-for="foto_selfie"
                :label-cols="3"
                :feedback="feedback('foto_selfie')"
              >
                <template slot="label">
                  Foto Selfie
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                  <img
                    src="/images/sample-foto-ktp.jpg"
                    alt="contoh foto"
                    class="img-fluid"
                    width="200"
                  />
                </template>
                <div class="camera-button">
                  <button
                    type="button"
                    class="button btn rounded"
                    :class="{
                      'btn-primary': !isCameraOpen,
                      'btn-danger': isCameraOpen
                    }"
                    @click="toggleCamera"
                  >
                    <span v-if="!isCameraOpen">Open Camera</span>
                    <span v-else>Close Camera</span>
                  </button>
                </div>

                <div
                  v-show="isCameraOpen && isCameraLoading"
                  class="camera-loading"
                >
                  <span class="loader-circle"></span> Loading Camera...
                </div>

                <div
                  v-if="isCameraOpen"
                  v-show="!isCameraLoading"
                  class="camera-box"
                  :class="{ flash: isShotPhoto }"
                >
                  <div
                    class="camera-shutter"
                    :class="{ flash: isShotPhoto }"
                  ></div>

                  <video
                    v-show="!isPhotoTaken"
                    ref="camera"
                    :width="450"
                    :height="337.5"
                    autoplay
                  ></video>

                  <canvas
                    v-show="isPhotoTaken"
                    id="photoTaken"
                    ref="canvas"
                    :width="450"
                    :height="337.5"
                  ></canvas>
                </div>

                <div
                  v-if="isCameraOpen && !isCameraLoading && !isPhotoTaken"
                  class="camera-shoot"
                >
                  <button
                    type="button"
                    class="button text-center"
                    @click="takePhoto"
                  >
                    <img
                      src="https://img.icons8.com/material-outlined/50/000000/camera--v2.png"
                    />
                  </button>
                </div>
                <div>
                  <span
                    v-if="isPhotoTaken && isCameraOpen"
                    class="camera-download"
                  >
                    <a
                      id="downloadPhoto"
                      download="my-photo.jpg"
                      class="button btn btn-danger text-white"
                      role="button"
                      @click="resetPhoto"
                    >
                      Foto Ulang
                    </a>
                  </span>
                </div>
                <div class="small text-muted">
                  Pastikan wajah terlihat jelas dan tidak ada objek yang
                  menghalangi, untuk mempermudah Tim Verifikasi.
                </div>
              </b-form-group>
            </template>
            <div
              :class="
                `d-flex ${
                  selectedPage == 1
                    ? 'justify-content-end'
                    : 'justify-content-between'
                }`
              "
            >
              <b-button
                v-if="selectedPage != 1"
                variant="warning"
                @click="selectedPage = selectedPage - 1"
                size="sm"
              >
                <i class="fe fe-chevron-left"></i>
                Sebelumnya
              </b-button>
              <b-button
                :disabled="
                  !sudahPilihProfilUsaha ||
                    !model.npwp 
                "
                v-if="selectedPage != maxPage"
                variant="warning"
                @click="selectedPage = selectedPage + 1"
                size="sm"
              >
                Selanjutnya
                <i class="fe fe-chevron-right"></i>
              </b-button>
              <b-button
                variant="success"
                type="submit"
                size="sm"
                v-if="selectedPage == maxPage"
              >
                Ajukan Pemodalan
                <i class="fe fe-chevron-up"></i>
              </b-button>
            </div>
          </form>
        </b-card>
      </b-col>
    </b-row>
    <b-modal v-model="showFrame" hide-footer hide-header size="xl" centered>
      <b-embed
        type="iframe"
        aspect="16by9"
        src="https://eform.bankdki.co.id/mikroloan"
        allowfullscreen
      ></b-embed>
    </b-modal>
    <b-modal
      v-model="showMessage"
      id="modal-message"
      hide-footer
      size="lg"
      centered
    >
      <template v-if="finishResult">
        <div class="text-center">
          <b-img
            src="/assets/jakpreneur/illustration/personal_data.svg"
            height="200"
          ></b-img>
          <div
            :class="
              `message d-flex align-items-center justify-content-center ${
                finishResult.code == 'success' ? 'text-success' : 'text-danger'
              }`
            "
          >
            <i
              :class="
                `fe fe-${
                  finishResult.code == 'success' ? 'check-circle' : 'x-circle'
                }`
              "
            ></i>
            <span class="pl-2">
              {{ finishResult.message }}
            </span>
          </div>
          <div>
            <h3>
              {{ finishResult.subMessage }}
            </h3>
            <router-link
              class="btn btn-success"
              v-if="finishResult.redirect"
              to="/peserta-pemodalan"
              >OK</router-link
            >
          </div>
        </div>
      </template>
    </b-modal>
  </div>
</template>

<script>
import form from '../../mixins/form'
import ImageCropper from '../../components/ImageCropper'
import { id } from 'vuejs-datepicker/dist/locale'
import DatePicker from 'vuejs-datepicker'
import moment from 'moment'

export default {
  name: 'PengajuanPemodalanUsahaForm',
  components: {
    ImageCropper,
    'v-datepicker': DatePicker
  },
  mixins: [form],
  props: {
    id: {
      type: String,
      default: null
    },
    pks: {
      //tahapan peserta perizinan
      type: String,
      default: null
    }
  },
  data() {
    let vm = this
    return {
      localeDate: id,
      loading: false,
      pesertaKelompokSasaran: {},
      modelName: 'pemodalan_usaha',
      resourceRoute: 'pemodalan-usaha',
      peserta_dokumen: [],
      perizinans: [],
      selectedPerizinan: null,
      profilUsaha: [],
      selectedProfilUsaha: null,
      showFrame: false,
      showMessage: false,
      image: null,
      ktpDokId: null,
      image_selfie: null,
      fotoSelfieDokId: null,
      imagePreview: null,
      imagePreviewFotoSelfie: null,
      finishResult: null,
      messageResult: null,
      hasKTP: false,
      hasFotoSelfie: false,
      selectedPage: 1,
      maxPage: 2,
      // listPath: '/pemodalan-usaha',
      model: {
        nik: null,
        nama: null,
        tempat_lahir: null,
        tgl_lahir: null,
        no_hp: null,
        npwp: null,
        email: null,
        jenis_kelamin: {
          id: null,
          label: null
        },
        agama: {
          id: null,
          label: null
        },
        alamat: null,
        status_kawin: {
          id: null,
          label: null
        },

        // pasangan
        nik_pasangan: null,
        nama_pasangan: null,
        jenis_kelamin_pasangan: null,
        tempat_lahir_pasangan: null,
        tgl_lahir_pasangan: null,
        alamat_pasangan: null,
        no_hp_pasangan: null,
        agama_pasangan: null,
        npwp_pasangan: null,
        foto_ktp_pasangan: null,

        ktp: null,
        foto_selfie: null,
        foto_selfie_fr: null,

        plafond: 0,
        tenor: null,
        cabang: null,

        id: null,
        slug_path: null,
        peserta_id: null,
        jenis_dokumen: 1,
        peserta_kelompok_sasaran_id: null,
        nomor_rekening: null,
        skpd: null,
        perizinan: [],
        profil_usaha: [],
        image: null,
        subProduk: null
      },
      height: '600',
      masterCabang: [],
      optionsJenisKelamin: [
        { id: 1, label: 'Laki-laki' },
        { id: 2, label: 'Perempuan' }
      ],
      optionsAgama: [
        { id: 1, label: 'Islam' },
        { id: 2, label: 'Kristen' },
        { id: 3, label: 'Katolik' },
        { id: 4, label: 'Hindu' },
        { id: 5, label: 'Budha' },
        { id: 6, label: 'Konghucu' }
      ],
      optionsSubProduk: [
        { id: 1, label: 'MIKRO' },
        { id: 3, label: 'KUR' }
      ],
      disabledDates: {
        from: new Date(
          moment(vm.$app.current_date)
            .subtract(vm.$app.age_limit, 'years')
            .format('YYYY-MM-DD')
        )
      },

      // set camera
      isCameraOpen: false,
      isPhotoTaken: false,
      isShotPhoto: false,
      isCameraLoading: false
    }
  },
  computed: {
    sudahPilihPerizinan() {
      return !_.isEmpty(this.model.perizinan)
    },
    sudahPilihProfilUsaha() {
      return !_.isEmpty(this.model.profil_usaha)
    }
  },
  watch: {

    selectedProfilUsaha(value) {
      let filtered = _.filter(this.profilUsaha, ['id', value]).pop()
      this.model.profil_usaha = filtered
    },
    image: function(n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    },
    image_selfie: function(n, o) {
      if (n) {
        this.imagePreviewFotoSelfie = n.inputURL
      }
    },
    peserta_dokumen: {
      deep: true,
      handler(val) {
        let ktp = _.filter(this.peserta_dokumen, [
          'jenis_dokumen_id',
          '1'
        ]).pop()
        this.hasKTP = Boolean(ktp)
        if (ktp) this.ktpDokId = ktp.slug_path

        let foto_selfie = _.filter(this.peserta_dokumen, [
          'jenis_dokumen_id',
          '15'
        ]).pop()
        this.hasFotoSelfie = Boolean(foto_selfie)
        if (foto_selfie) this.fotoSelfieDokId = foto_selfie.slug_path
      }
    },
    hasKTP: function(n, o) {
      if (n) {
        let ktp = _.filter(this.peserta_dokumen, [
          'jenis_dokumen_id',
          '1'
        ]).pop()
        if (ktp) {
          this.imagePreview = ktp.image_url
          this.ktpDokId = ktp.slug_path
        }
      }
    },
    hasFotoSelfie: function(n, o) {
      if (n) {
        let foto_selfie = _.filter(this.peserta_dokumen, [
          'jenis_dokumen_id',
          '15'
        ]).pop()
        if (foto_selfie) {
          this.imagePreviewFotoSelfie = foto_selfie.image_url
          this.fotoSelfieDokId = foto_selfie.slug_path
        }
      }
    },
    selectedPage: {
      deep: true,
      handler(val) {
        this.$nextTick(() => {
          this.calculateHeight()
        })
      }
    }
  },
  async created() {
    this.imagePreview = '/images/placeholder-landscape.png'
    this.imagePreviewFotoSelfie = '/images/placeholder-landscape.png'
    await this.getPeserta()
    this.calculateHeight()
    await this.getMasterCabangBankDki()
  },
  methods: {
    calculateHeight() {
      this.height = this.$refs.profilUsaha.clientHeight
    },
    async onProcess(result) {
      this.image = result
      await this.uploadKTP()
    },
    async onProcessSelfie(result) {
      this.image_selfie = result
      await this.uploadKTP(false)
    },
    async removeKTP(params, foto_selfie = false) {
      let result = await window.swal({
        title: this.$t('labels.are_you_sure'),
        type: 'warning',
        showCancelButton: true,
        cancelButtonText: this.$t('buttons.cancel'),
        confirmButtonColor: '#dd4b39',
        confirmButtonText: this.$t('buttons.delete')
      })

      if (result.value) {
        try {
          let { data } = await this.$http.delete(
            this.$app.route('admin.peserta-dok.destroy', params)
          )
          if (!foto_selfie) {
            this.hasKTP = false
            this.imagePreview = '/images/placeholder-landscape.png'
          } else {
            this.hasFotoSelfie = false
            this.imagePreviewFotoSelfie = '/images/placeholder-landscape.png'
          }
          this.$app.noty[data.status](data.message)
        } catch (e) {
          this.$app.error(e)
        }
      }
    },
    async getMasterCabangBankDki() {
      let { data } = await this.$http.get(
        this.$app.route('api.getDataCabangDKI')
      )
      this.masterCabang = data.data
    },
    async getPeserta() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.peserta_kelompok_sasaran', {
            kelompok_sasaran: this.pks
          })
        )
        this.pesertaKelompokSasaran = data
        this.model.slug_path = this.pesertaKelompokSasaran.peserta.slug_path //peserta slug
        this.model.peserta_id = this.pesertaKelompokSasaran.peserta_id
        this.model.peserta_kelompok_sasaran_id = this.pesertaKelompokSasaran.id
        this.model.nik = this.pesertaKelompokSasaran.peserta.nik
        this.model.nama = this.pesertaKelompokSasaran.peserta.nama
        this.model.tempat_lahir = this.pesertaKelompokSasaran.peserta.tempat_lahir
        this.model.tgl_lahir = this.pesertaKelompokSasaran.peserta.tgl_lahir
        this.model.email = this.pesertaKelompokSasaran.peserta.email
        this.model.no_hp = this.pesertaKelompokSasaran.peserta.ponsel
        this.model.npwp = this.pesertaKelompokSasaran.peserta.npwp
        this.model.status_kawin = this.pesertaKelompokSasaran.peserta.status_kawin
        this.model.skpd = this.pesertaKelompokSasaran.peserta.skpd_id
          ? this.pesertaKelompokSasaran.peserta.skpd.nama
          : this.pesertaKelompokSasaran.pelatihan
          ? this.pesertaKelompokSasaran.pelatihan.pelatihan.skpd.nama
          : null

        // set jenis kelamin
        this.model.jenis_kelamin = this.pesertaKelompokSasaran.peserta.jenis_kelamin
        // set agama
        this.model.agama = this.pesertaKelompokSasaran.peserta.agama
        // set status perkawinan
        this.model.status_kawin = this.pesertaKelompokSasaran.peserta.status_perkawinan

        this.perizinans = this.pesertaKelompokSasaran.perizinan
        this.getPesertaDokumen(this.pesertaKelompokSasaran.peserta.slug_path)
        this.getProfilUsaha(this.pesertaKelompokSasaran.peserta_id)
      } catch (error) {
        this.$app.error(error)
        this.loading = false
      }
      this.loading = false
    },
    async getPesertaDokumen(slug) {
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta.peserta_dokumen', {
          peserta: slug
        })
      )
      this.peserta_dokumen = data
    },
    async getProfilUsaha(peserta_id) {
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta-profil-usaha.all-profil-usaha', {
          id: peserta_id
        })
      )

      this.profilUsaha = data.data
    },
    async ajukanPemodalan() {
      //this.loading = true
      let formData = this.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(
          '/backend/pemodalan-usaha-integrasi/process',
          formData
        )

        this.loading = false
        if (data.status == 1) {
          this.showMessage = true
          let result = data.data
          let code,
            message,
            subMessage = ''
          let redirect = false
          if (result) {
            if (result.responseCode == '200') {
              // berhasil
              code = 'success'
              message = 'Pengajuan anda berhasil dikirim'
              subMessage = 'Silakan tunggu, Anda akan dihubungi pihak Bank DKI'
              redirect = true
            } else {
              // 01 gagal
              code = 'failed'
              message = 'Pengajuan anda gagal dikirim'
              subMessage = 'Anda telah melakukan pengajuan sebelumnya'
              redirect = false
            }
          }
          this.finishResult = {
            code: code,
            message: message,
            subMessage: subMessage,
            redirect: redirect
          }
        } else {
          this.finishResult = {
            code: 'error',
            message: 'Error',
            subMessage: 'Koneksi ke backend bermasalah',
            redirect: false
          }
        }
      } catch (error) {
        this.$app.error(error)
        this.loading = false
      }
    },
    formatTglLahir(date) {
      return moment(date).format('DD-MMM-YYYY')
    },
    // camera selfie
    toggleCamera() {
      if (this.isCameraOpen) {
        this.isCameraOpen = false
        this.isPhotoTaken = false
        this.isShotPhoto = false
        this.stopCameraStream()
      } else {
        this.isCameraOpen = true
        this.createCameraElement()
      }
    },
    createCameraElement() {
      this.isCameraLoading = true

      const constraints = (window.constraints = {
        audio: false,
        video: true
      })

      navigator.mediaDevices
        .getUserMedia(constraints)
        .then(stream => {
          this.isCameraLoading = false
          this.$refs.camera.srcObject = stream
        })
        .catch(error => {
          this.isCameraLoading = false
          alert("May the browser didn't support or there is some errors.")
        })
    },

    stopCameraStream() {
      let tracks = this.$refs.camera.srcObject.getTracks()

      tracks.forEach(track => {
        track.stop()
      })
    },

    takePhoto() {
      if (!this.isPhotoTaken) {
        this.isShotPhoto = true

        const FLASH_TIMEOUT = 50

        setTimeout(() => {
          this.isShotPhoto = false
        }, FLASH_TIMEOUT)
      }
      this.isPhotoTaken = !this.isPhotoTaken

      const context = this.$refs.canvas.getContext('2d')
      context.drawImage(this.$refs.camera, 0, 0, 450, 337.5)
      this.model.foto_selfie = this.$refs.canvas.toDataURL('image/jpeg', 1.0)
    },
    resetPhoto() {
      this.isPhotoTaken = false
      this.isShotPhoto = false
      this.stopCameraStream()
      this.createCameraElement()
    }
  }
}
</script>

<style>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type='number'] {
  -moz-appearance: textfield;
}
</style>
<style lang="scss">
.form-group {
  .form-row {
    .col {
      padding-top: calc(0.375rem + 1px);
      padding-bottom: calc(0.375rem + 1px);
      margin-bottom: 0;
      font-size: inherit;
      line-height: 1.5;
    }
  }
}

.card-header {
  border-bottom: none;
}

.data-peserta {
  .image-preview {
    border-radius: 0.35rem;
    width: 145px;
    transition: ease-in-out 0.3s;
  }
}

#modal-message {
  .modal-header {
    border-bottom: none !important;
  }

  .message {
    margin-bottom: 0.7rem;

    i {
      font-size: 2.4rem;
    }

    span {
      font-size: 1.6rem;
    }
  }
}
</style>
