<template>
  <div>
    <b-card v-if="pksLatest == null" style="min-height: 200px">
      <ve-loading
        :active="pksLatest == null ? true : false"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
    </b-card>
    <div v-if="pksLatest">
      <ve-loading
        :active="loading"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <form @submit.prevent="onSubmit" enctype="multipart/form-data">
        <b-row class="justify-content-center">
          <b-col xl="12">
            <b-card>
              <h3 class="card-title font-weight-bold" slot="header">
                Pengajuan Pindah SKPD
              </h3>
              <div v-if="pksLatest.peserta.pindah_skpd">
                <b-alert
                  variant="warning"
                  show
                  class="pulse"
                  v-if="
                    pksLatest.peserta.pindah_skpd.status_pindah == 'menunggu'
                  "
                >
                  Anda Sedang Mengajukan Pindah SKPD ke :
                  {{ pksLatest.peserta.pindah_skpd.skpd_baru.nama }}
                </b-alert>

                <div v-if="pksLatest.peserta.pindah_skpd.tipe_pengajuan == 2">
                  <b-alert
                    variant="warning"
                    show
                    class="pulse"
                    v-if="
                      pksLatest.peserta.pindah_skpd.status_menyetujui == null
                    "
                  >
                    Menunggu Persetujuan SKPD lama anda sebelum disetujui SKPD
                    tujuan.
                  </b-alert>
                  <b-alert
                    variant="warning"
                    show
                    class="pulse"
                    v-if="
                      pksLatest.peserta.pindah_skpd.status_menyetujui == 1 &&
                        pksLatest.peserta.pindah_skpd.status_pindah !== 'diterima'
                    "
                  >
                    Pengajuan anda telah di verifikasi oleh SKPD lama, Silahkan
                    tunggu untuk disetujui SKPD baru anda.
                  </b-alert>
                </div>
                <div v-if="pksLatest.peserta.pindah_skpd.tipe_pengajuan == 1">
                  <b-alert
                    variant="warning"
                    show
                    class="pulse"
                    v-if="
                      pksLatest.peserta.pindah_skpd.status_pindah == 'menunggu'
                    "
                  >
                    Silahkan tunggu konfirmasi perpindahan anda ke SKPD Tujuan.
                  </b-alert>
                </div>
              </div>

              <b-form-group
                label="Nama"
                label-for="nama"
                horizontal
                :label-cols="3"
                :feedback="feedback('nama')"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="nama"
                      name="nama"
                      required
                      placeholder
                      plaintext
                      v-model="pksLatest.peserta.nama"
                      :state="state('nama')"
                    >
                    </b-form-input>
                    <!-- <span>
                  {{ pksLatest ? pksLatest.peserta.nama : null }}
                </span> -->
                  </b-col>
                </b-row>
              </b-form-group>
              <b-form-group
                label="NIK"
                label-for="nik"
                horizontal
                :label-cols="3"
                :feedback="feedback('nik')"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-input
                      id="nik"
                      name="nik"
                      required
                      placeholder
                      plaintext
                      v-model="pksLatest.peserta.nik"
                      :state="state('nik')"
                    ></b-form-input>
                    <!-- <span>
                {{ pksLatest ? pksLatest.peserta.nik : null }}
              </span> -->
                  </b-col>
                </b-row>
              </b-form-group>
              <b-form-group
                label="Alamat Usaha"
                label-for="alamat_usaha"
                horizontal
                :label-cols="3"
                :feedback="feedback('alamat_usaha')"
              >
                <b-row>
                  <b-col md="12">
                    <div v-if="profilUsaha[0]">
                      <div v-if="profilUsaha[0].alamat_rumah == true">
                        <!-- {{ profilUsaha[0] ? profilUsaha[0].peserta.alamat : 'Belum Punya Usaha' }} -->
                        <b-form-input
                          id="alamat_usaha"
                          name="alamat_usaha"
                          required
                          placeholder
                          disabled
                          v-model="profilUsaha[0].peserta.alamat"
                          :state="state('alamat_usaha')"
                        ></b-form-input>
                      </div>
                      <div v-else>
                        <b-form-input
                          id="alamat_usaha"
                          name="alamat_usaha"
                          required
                          disabled
                          placeholder
                          v-model="profilUsaha[0].alamat_usaha"
                          :state="state('alamat_usaha')"
                        ></b-form-input>
                        <!-- {{ profilUsaha[0] ? profilUsaha[0].alamat_usaha : 'Belum Punya Usaha' }} -->
                      </div>
                    </div>
                    <div v-else>
                      <b-form-input
                        id="jenis_usaha"
                        name="jenis_usaha"
                        required
                        placeholder
                        disabled
                        v-model="model.belum_punya_usaha"
                        :state="state('jenis_usaha')"
                      ></b-form-input>
                    </div>
                  </b-col>
                </b-row>
              </b-form-group>
              <b-form-group
                label="Jenis Usaha"
                label-for="jenis_usaha"
                horizontal
                :label-cols="3"
                :feedback="feedback('jenis_usaha')"
              >
                <b-row>
                  <b-col md="12">
                    <div v-if="profilUsaha[0]">
                      <b-form-input
                        id="jenis_usaha"
                        name="jenis_usaha"
                        required
                        placeholder
                        disabled
                        v-model="profilUsaha[0].jenis_usaha.nama"
                        :state="state('jenis_usaha')"
                      ></b-form-input>
                      <!-- {{ profilUsaha[0] ? profilUsaha[0].jenis_usaha.nama : 'Belum Punya Usaha' }} -->
                    </div>
                    <div v-else>
                      <b-form-input
                        id="jenis_usaha"
                        name="jenis_usaha"
                        required
                        placeholder
                        disabled
                        v-model="model.belum_punya_usaha"
                        :state="state('jenis_usaha')"
                      ></b-form-input>
                    </div>
                  </b-col>
                </b-row>
              </b-form-group>
              <span v-if="pksLatest.urutan_tahapan_terakhir > 1">
                <b-form-group :label-cols="3">
                  <template slot="label">
                    Fasilitasi yang sudah diperoleh sebelumnya
                  </template>
                  <b-form-textarea
                    :rows="5"
                    :max-rows="15"
                    id="fasilitas"
                    name="fasilitas"
                    type="fasilitas"
                    disabled
                    v-model="dataFasilitas"
                  ></b-form-textarea>
                </b-form-group>
              </span>
              <b-form-group
                label="SKPD Sebelumnya"
                label-for="skpd_sebelumnya"
                horizontal
                :label-cols="3"
                :feedback="feedback('skpd_sebelumnya')"
              >
                <b-row>
                  <b-col md="12">
                    <b-card bg-variant="primary" v-if="pksLatest.peserta.skpd">
                      <b-row no-gutters class="align-items-center">
                        <b-col lg="11" class="h5">
                          <p>
                            <span v-text="pksLatest.peserta.skpd.nama"></span>
                          </p>
                        </b-col>
                        <b-col lg="1" class="text-right">
                          <b-btn
                            class="btn-details"
                            variant="light"
                            pill
                            v-b-toggle.collapse-1
                          ><i class="fe fe-chevron-up"></i
                          ></b-btn>
                        </b-col>
                        <b-col cols="12" class="small">
                          <b-collapse id="collapse-1" class="mt-2">
                            <h5>Lokasi:</h5>
                            <p>
                              <span
                                v-text="pksLatest.peserta.skpd.alamat"
                              ></span>
                            </p>
                            <h5>Deskripsi SKPD:</h5>
                            <p>
                              <span
                                v-html="pksLatest.peserta.skpd.description"
                              ></span>
                            </p>
                            <h5>Program yang di jalankan:</h5>
                            <p>
                              <span
                                v-html="pksLatest.peserta.skpd.program"
                              ></span>
                            </p>
                          </b-collapse>
                        </b-col>
                      </b-row>
                    </b-card>
                    <template v-else>
                      <b-input value="-" plaintext></b-input>
                    </template>
                  </b-col>
                </b-row>
              </b-form-group>
              <b-form-group :label-cols="3">
                <template slot="label">
                  SKPD yang diminati
                  <b-badge pill variant="danger" class="ml-2 badge-required"
                  >Wajib</b-badge
                  >
                </template>
                <div v-if="dipilihSkpd">
                  <b-card bg-variant="primary">
                    <b-row no-gutters class="align-items-center">
                      <b-col lg="11" class="h5">
                        <p>
                          <span v-text="skpd.nama"></span>
                        </p>
                      </b-col>
                      <b-col lg="1" class="text-right">
                        <b-btn
                          class="btn-details"
                          variant="light"
                          pill
                          v-b-toggle.collapse-2
                        ><i class="fe fe-chevron-up"></i
                        ></b-btn>
                      </b-col>
                      <b-col cols="12" class="small">
                        <b-collapse id="collapse-2" class="mt-2">
                          <h5>Lokasi:</h5>
                          <p>
                            <span v-text="skpd.alamat"></span>
                          </p>
                          <h5>Deskripsi SKPD:</h5>
                          <p>
                            <span v-html="skpd.description"></span>
                          </p>
                          <h5>Program yang di jalankan:</h5>
                          <p>
                            <span v-html="skpd.program"></span>
                          </p>
                        </b-collapse>
                      </b-col>
                    </b-row>
                  </b-card>
                </div>
                <div class="mt-1">
                  <b-input
                    class="hide-me"
                    v-model="model.skpd_baru"
                    :required="!dipilihSkpd"
                    v-validate="'required'"
                    data-vv-name="skpd_id"
                    data-vv-as="SKPD"
                  ></b-input>
                  <b-button
                    variant="outline-info"
                    @click="showSelectorSkpd = !showSelectorSkpd"
                    ref="btnPilihSkpd"
                  >Pilih SKPD</b-button
                  >
                  <invalid-feedback
                    :error="errors.first('skpd_id')"
                  ></invalid-feedback>
                  <b-modal
                    id="pilihSkpd"
                    v-model="showSelectorSkpd"
                    size="xl"
                    title="Pilih SKPD yang diminati"
                    @ok="handlePilihSkpdOk"
                  >
                    <div>
                      <selector-skpd-custom
                        modal-id="pilihSkpd"
                        @pilih="skpdPilih"
                        @dipilih="skpdDipilih"
                        :skpd-id="skpdId"
                      >
                      </selector-skpd-custom>
                    </div>
                  </b-modal>
                </div>
              </b-form-group>
              <b-form-group
                label="Alasan Pindah SKPD"
                label-for="alasan"
                horizontal
                :label-cols="3"
                :feedback="feedback('alasan')"
              >
                <b-row>
                  <b-col md="12">
                    <b-form-textarea
                      id="alasan"
                      name="alasan"
                      v-model="model.alasan"
                      :state="state('alasan')"
                      :rows="5"
                      :max-rows="15"
                      required
                      :disabled="
                        pksLatest.peserta.pindah_skpd
                          ? pksLatest.peserta.pindah_skpd.status_pindah ==
                            'menunggu'
                            ? true
                            : false
                          : false
                      "
                    ></b-form-textarea>
                    <div
                      class="btn btn-warning mt-1"
                      v-if="model.alasan && model.skpd_baru"
                      @click="downloadPdf"
                      style="cursor: pointer"
                    >
                      Download File PDF
                    </div>
                  </b-col>
                </b-row>
              </b-form-group>

              <!-- jenis usaha -->
              <b-form-group :label-cols="3">
                <template slot="label">
                  Kategori ( Jenis Usaha )
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-input
                  class="hide-me"
                  :required="!model.jenis_usaha_tujuan"
                ></b-input>
                <v-select2
                  id="jenis_usaha"
                  label="jenis_usaha"
                  required
                  class="style-chooser p-0 col"
                  v-model="model.jenis_usaha_tujuan"
                  :options="dataJenisUsaha"
                  :class="{ 'is-invalid': errors.has('jenis_usaha_tujuan') }"
                  v-validate="'required'"
                  data-vv-name="jenis_usaha"
                  data-vv-as="Jenis Usaha"
                  :reduce="(jenis_usaha_tujuan) => model.jenis_usaha_tujuan"
                >
                  <template slot="no-options">Pilih Jenis Usaha</template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.jenis_usaha }}</div>
                  </template>
                  <template slot="spinner">
                    <ve-loading
                      :active="selectJenisLoading"
                      :is-full-screen="false"
                      spinner="spinner"
                      color="#f46a46"
                      size="35"
                    ></ve-loading>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">
                      {{ option.jenis_usaha }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback
                  :error="errors.first('jenis_usaha_tujuan')"
                ></invalid-feedback>
              </b-form-group>
              <!-- /end -->

              <!-- lokasi usaha -->
              <b-form-group :label-cols="3">
                <template slot="label">
                  Lokasi Usaha
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-row>
                  <b-col lg="6" md="6" sm="12">
                    <b-form-group
                      label="Kabupaten"
                      :feedback="feedback('kabupaten')"
                    >
                      <b-form-input
                        id="kabupaten"
                        name="kabupaten"
                        required
                        placeholder
                        disabled
                        v-model="model.wilayah_pendamping.kabupaten"
                        :state="state('kabupaten')"
                      ></b-form-input>
                    </b-form-group>
                  </b-col>
                  <b-col lg="6" md="6" sm="12">
                    <b-form-group label="Kecamatan">
                      <b-input
                        class="hide-me"
                        :required="!model.kecamatan"
                      ></b-input>
                      <v-select2
                        id="kecamatan"
                        label="nama"
                        required
                        v-model="model.kecamatan"
                        :options="dataKecamatan"
                        @search="onSearchKecamatan"
                        @search:focus="startSearchKecamatan"
                      >
                        <template slot="spinner">
                          <ve-loading
                            :active="selectKecamatanLoading"
                            :is-full-screen="false"
                            spinner="spinner"
                            color="#f46a46"
                            size="35"
                          ></ve-loading>
                        </template>
                        <template slot="no-options"
                        >Ketik Nama Kecamatan</template
                        >
                        <template slot="option" slot-scope="option">
                          <div class="d-center">{{ option.nama }}</div>
                        </template>
                        <template slot="selected-option" slot-scope="option">
                          <div class="selected d-center text-dark">
                            {{ option.nama }}
                          </div>
                        </template>
                      </v-select2>
                    </b-form-group>
                  </b-col>
                </b-row>
              </b-form-group>
              <!-- end -->

              <b-form-group
                label="Berkas Surat Pengajuan"
                label-for="upload"
                horizontal
                :label-cols="3"
                :feedback="feedback('upload')"
              >
                <div class="media">
                  <div class="media-body">
                    <b-input
                      class="hide-me"
                      :required="!model.upload"
                    ></b-input>
                    <b-form-file
                      id="upload"
                      name="upload"
                      ref="upload"
                      accept="application/pdf"
                      v-model="model.upload"
                      :state="state('upload')"
                      :disabled="
                        pksLatest.peserta.pindah_skpd
                          ? pksLatest.peserta.pindah_skpd.status_pindah ==
                            'menunggu'
                            ? true
                            : false
                          : false
                      "
                      required
                      v-validate="'required'"
                      data-vv-name="upload"
                      data-vv-as="Berkas Surat Pengajuan"
                    ></b-form-file>
                    <invalid-feedback
                      :error="errors.first('upload')"
                    ></invalid-feedback>
                    <div class="small font-italic pt-3">
                      File yang dibolehkan hanya PDF dengan ukuran maksimum 1MB.
                      <br />
                      format lampiran bisa klik link berikut :
                      <b-link
                        class="font-weight-bold"
                        :href="
                          pksLatest.pendamping_id !== null ||
                            pksLatest.urutan_tahapan_terakhir > 1
                            ? '/pedoman/PindahSKPDMandiriSudahMendapatkanFasilitas.doc'
                            : '/pedoman/PindahSKPDMandiriBelumSetPendamping.doc'
                        "
                      >Format Lampiran</b-link
                      >
                    </div>
                    <a
                      class="btn btn-warning mt-1"
                      v-if="model.has_upload || model.upload"
                      @click.prevent="deleteFileUpload"
                    >Hapus File</a
                    >
                  </div>
                </div>
              </b-form-group>
              <b-row slot="footer" class="text-center">
                <b-col md>
                  <b-button
                    type="submit"
                    class=""
                    variant="success"
                    size="md"
                    :disabled="
                      pksLatest.peserta.pindah_skpd
                        ? pksLatest.peserta.pindah_skpd.status_pindah ==
                          'menunggu'
                          ? true
                          : false
                        : false
                    "
                  >
                    Ajukan Pengajuan Pindah
                  </b-button>
                </b-col>
              </b-row>
            </b-card>
          </b-col>
        </b-row>
      </form>
    </div>
  </div>
</template>

<script>
// import { jsPDF } from 'jspdf'
import jsPDF from 'jspdf'
import moment from 'moment'

import axios from 'axios'
import form from '../mixins/form'
import _ from 'lodash'
import SelectorSkpdCustom from '@/components/SelectorSkpdCustom.vue'
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'PengajuanGantiSkpdForm',
  components: { SelectorSkpdCustom },
  mixins: [form],
  // inject: ['getParentValidator'],
  data() {
    return {
      loading: false,
      showSelectorSkpd: false,
      dataJenisUsaha: [],
      dataKecamatan: [],
      selectJenisLoading: false,
      selectKecamatanLoading: false,
      model: {
        skpd_baru: null,
        skpd_baru_nama: null,
        skpd_lama: null,
        nama_peserta: null,
        nik: null,
        alamat_usaha: null,
        jenis_usaha: null,
        alasan: null,
        id_peserta: null,
        belum_punya_usaha: 'Belum Punya Usaha',
        upload: null,
        pendamping_id: null,
        fasilitas_terakhir: null,
        jenis_usaha_tujuan: null,
        wilayah_pendamping: {
          kabupaten: null,
          kabupaten_id: null,
        },
      },
      selectedSkpd: null,
      skpd: null,
      skpdId: null,
      // profUsaha: []
    }
  },
  computed: {
    dipilihSkpd() {
      return this.skpd !== null
    },
    dataFasilitas() {
      if (this.pksLatest) {
        let item = this.pksLatest.peserta_tahapan
        let dataFasilitas = _.map(item, function (data) {
          return data.tahapan
        })
        return _.map(dataFasilitas, 'nama').join(', ')
      }
      return null
    },
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir',
      profilUsaha: 'profilUsaha',
    }),
  },
  watch: {
    'model.upload': function (vNew) {
      if (vNew) {
        if (vNew.size > 1024 * 1024 * 1) {
          this.$app.swal({
            title: 'Mohon maaf',
            type: 'warning',
            text: 'File lampiran maksimum total size 1MB!',
            showCloseButton: false,
            showCancelButton: false,
            reverseButtons: true,
          })
          this.$refs.upload.reset()
          return false
        }
        return true
      }
    },
  },
  async created() {
    this.selectJenisLoading = true
    await this.getJenisUsaha()
    if (this.pksLatest == null) this.getPKSLatest()
    if (_.isEmpty(this.profilUsaha))
      this.getProfilUsaha(_.get(this.$app, 'user.profil.slug_path'))
  },
  methods: {
    ...pesertaStore.mapActions({
      getPKSLatest: 'queryKelompokSasaranTerakhir',
      getProfilUsaha: 'queryProfilUsaha',
    }),

    async getJenisUsaha() {
      if (this.selectedSkpd == null) {
        this.selectJenisLoading = false
        return null
      }
      this.selectJenisLoading = true
      this.$http
        .get('/api/global/jenis-usaha-skpd/1', {
          params: { skpd: this.selectedSkpd.id },
        })
        .then((response) => {
          this.dataJenisUsaha = response.data
          this.selectJenisLoading = false
        })
        .catch((error) => {
          // console.log(error)
        })
    },

    async onSubmit() {
      this.loading = true

      this.model.id_peserta = this.pksLatest
        ? this.pksLatest.peserta
          ? this.pksLatest.peserta.id
          : null
        : null
      this.model.nama_peserta = this.pksLatest
        ? this.pksLatest.peserta
          ? this.pksLatest.peserta.nama
          : null
        : null
      this.model.nik = this.pksLatest
        ? this.pksLatest.peserta
          ? this.pksLatest.peserta.nik
          : null
        : null
      if (this.profilUsaha[0]) {
        if (this.profilUsaha[0].alamat_rumah == true) {
          this.model.alamat_usaha = this.pksLatest
            ? this.pksLatest.peserta.alamat
            : 'Belum Punya Usaha'
        } else {
          this.model.alamat_usaha = this.profilUsaha[0]
            ? this.profilUsaha[0].alamat_usaha
            : 'Belum Punya Usaha'
        }
        this.model.jenis_usaha = this.profilUsaha[0]
          ? this.profilUsaha[0].jenis_usaha.id
          : 'Belum Punya Usaha'
      } else {
        this.model.alamat_usaha = null
        this.model.jenis_usaha = null
      }
      this.model.skpd_lama = this.pksLatest
        ? this.pksLatest.peserta
          ? this.pksLatest.peserta.skpd.id
          : null
        : null
      this.model.pendamping_id = this.pksLatest
        ? this.pksLatest.pendamping_id
        : null
      this.model.fasilitas_terakhir = this.pksLatest
        ? this.pksLatest.urutan_tahapan_terakhir
        : null
      this.model.jenis_usaha_tujuan = this.model.jenis_usaha_tujuan.id
      this.model.kecamatan_usaha = this.model.kecamatan.id
      this.model.kabupaten_usaha = this.model.wilayah_pendamping.kabupaten_id

      let router = this.$router
      let action = this.$app.route('admin.peserta.pindahSkpd')
      let formData = this.$app.objectToFormData(this.model)

      // if (!this.isNew) {
      //   formData.append('_method', 'PATCH')
      // }
      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        router.go(0)
      } catch (error) {
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
    skpdDipilih(item) {
      this.model.skpd_baru = item.id
      this.model.skpd_baru_nama = item.nama
      this.skpd = item
    },
    skpdPilih(item) {
      this.selectedSkpd = item
      // this.model.skpd_baru_nama = item.nama
    },
    handlePilihSkpdOk(event) {
      this.model.skpd_baru = this.selectedSkpd.id
      this.model.skpd_baru_nama = this.selectedSkpd.nama
      this.skpd = this.selectedSkpd
      this.getJenisUsaha()
      this.valueHasChanged()
      // console.log(this.selectedSkpd);
    },
    deleteFileUpload() {
      this.$refs.upload.reset()
      this.model.has_upload = false
    },
    downloadPdf() {
      if (this.profilUsaha[0]) {
        if (this.profilUsaha[0].alamat_rumah == true) {
          this.model.alamat_usaha = this.pksLatest
            ? this.pksLatest.peserta.alamat
            : 'Belum Punya Usaha'
        } else {
          this.model.alamat_usaha = this.profilUsaha[0]
            ? this.profilUsaha[0].alamat_usaha
            : 'Belum Punya Usaha'
        }
        this.model.jenis_usaha = this.profilUsaha[0]
          ? this.profilUsaha[0].jenis_usaha.nama
          : 'Belum Punya Usaha'
      } else {
        this.model.alamat_usaha = 'Belum Punya Usaha'
        this.model.jenis_usaha = 'Belum Punya Usaha'
      }

      let pdfName = 'data-peserta'
      var doc = new jsPDF('p', 'mm', 'a4')

      let skpdLama = doc.splitTextToSize(this.pksLatest.peserta.skpd.nama, 150)
      let skpdBaru = doc.splitTextToSize(this.model.skpd_baru_nama, 150)
      let alasanPindah = doc.splitTextToSize(this.model.alasan, 150)
      let footer = doc.splitTextToSize(
        'Demikian surat permohonan ini dibuat, atas perhatian dan kesediaannya diucapkan terima kasih.',
        220
      )

      doc.setFontSize(12)
      doc.text('Jakarta,', 130, 20)
      doc.text(moment().format('DD MMMM YYYY'), 150, 20)
      doc.text('Hal : Permohonan Pindah SKPD', 20, 30)
      doc.text('Kepada Yth.', 120, 35)
      if (
        this.pksLatest.urutan_tahapan_terakhir > 1 ||
        this.pksLatest.pendamping_id !== null
      ) {
        doc.text(doc.splitTextToSize(this.model.skpd_baru_nama, 70), 120, 40)
      }
      if (
        this.pksLatest.urutan_tahapan_terakhir == 1 &&
        this.pksLatest.pendamping_id == null
      ) {
        doc.text('Yth. Kepala Dinas Perindustrian, ', 120, 40)
        doc.text('Perdagangan, Koperasi Usaha, ', 120, 45)
        doc.text('Kecil dan Menengah Provinsi ', 120, 50)
        doc.text('DKI Jakarta ', 120, 55)
      }
      doc.text('Di - ', 120, 60)
      doc.text('Jakarta', 120, 65)

      doc.text('Dengan hormat, ', 20, 80)
      doc.text(
        'Sehubungan dengan kurangnya pengetahuan dan kesalahan pemilihan SKPD pada ',
        30,
        85
      )
      doc.text(
        'awal bergabung pada portal jakpreneur.jakarta.go.id, dengan ini saya mengajukan',
        20,
        90
      )
      doc.text('permohonan SKPD dengan data sebagai berikut:', 20, 95)
      doc.text('Nama : ', 30, 105)
      doc.text(this.pksLatest.peserta.nama, 75, 105)
      doc.text('NIK :', 30, 115)
      doc.text(this.pksLatest.peserta.nik, 75, 115)
      doc.text('Alamat Usaha :', 30, 125)
      doc.text(this.model.alamat_usaha, 75, 125)
      doc.text('Jenis Usaha :', 30, 135)
      doc.text(this.model.jenis_usaha, 75, 135)
      if (this.pksLatest.urutan_tahapan_terakhir > 1) {
        doc.text('Fasilitas Sebelumnya :', 30, 145)
        doc.text(this.dataFasilitas, 75, 145)
      }
      doc.text(
        'SKPD Asal :',
        30,
        this.pksLatest.urutan_tahapan_terakhir > 1 ? 160 : 145
      )
      doc.text(
        skpdLama,
        75,
        this.pksLatest.urutan_tahapan_terakhir > 1 ? 160 : 145
      )
      doc.text(
        'SKPD Yang Dituju :',
        30,
        this.pksLatest.urutan_tahapan_terakhir > 1 ? 180 : 160
      )
      doc.text(
        skpdBaru,
        75,
        this.pksLatest.urutan_tahapan_terakhir > 1 ? 180 : 160
      )
      doc.text(
        'Alasan Pindah Skpd :',
        30,
        this.pksLatest.urutan_tahapan_terakhir > 1 ? 200 : 175
      )
      doc.text(
        alasanPindah,
        75,
        this.pksLatest.urutan_tahapan_terakhir > 1 ? 200 : 175
      )

      doc.text(footer, 30, 210)
      if (
        this.pksLatest.urutan_tahapan_terakhir > 1 ||
        this.pksLatest.pendamping_id !== null
      ) {
        doc.text('Yang Menyetujui, SKPD Asal', 30, 230)
        doc.text(
          doc.splitTextToSize(this.pksLatest.peserta.skpd.nama, 90),
          20,
          235
        )
        doc.text(
          doc.splitTextToSize(
            '............................................',
            90
          ),
          20,
          270
        )
        doc.text(
          doc.splitTextToSize('NIP : ...................................', 90),
          20,
          275
        )
      }
      doc.text('Pemohon', 145, 235)
      doc.text(doc.splitTextToSize(this.pksLatest.peserta.nama, 50), 130, 275)

      doc.save(pdfName + '-' + this.pksLatest.peserta.nama + '.pdf')
    },

    valueHasChanged(e) {
      let kodeSkpd = this.selectedSkpd.kode
      let string = kodeSkpd.toString()
      let finalString = string.substr(5, 4 - 3)
      // console.log('kode', kodeSkpd)
      // console.log('string', finalString)
      if (finalString == 4) {
        this.model.wilayah_pendamping.kabupaten = 'Jakarta Selatan'
        this.model.wilayah_pendamping.kabupaten_id = '3171'
      } else if (finalString == 5) {
        this.model.wilayah_pendamping.kabupaten = 'Jakarta Timur'
        this.model.wilayah_pendamping.kabupaten_id = '3172'
      } else if (finalString == 1) {
        this.model.wilayah_pendamping.kabupaten = 'Jakarta Pusat'
        this.model.wilayah_pendamping.kabupaten_id = '3173'
      } else if (finalString == 3) {
        this.model.wilayah_pendamping.kabupaten = 'Jakarta Barat'
        this.model.wilayah_pendamping.kabupaten_id = '3174'
      } else if (finalString == 5) {
        this.model.wilayah_pendamping.kabupaten = 'Jakarta Utara'
        this.model.wilayah_pendamping.kabupaten_id = '3175'
      } else if (finalString == 6) {
        this.model.wilayah_pendamping.kabupaten =
          'Administrasi Kepulauan Seribu'
        this.model.wilayah_pendamping.kabupaten_id = '3101'
      } else {
        this.model.wilayah_pendamping.kabupaten = 'Jakarta Utara'
        this.model.wilayah_pendamping.kabupaten_id = '3175'
      }
    },

    startSearchKabupaten() {
      this.onSearchKabupaten('', () => {})
    },
    onSearchKecamatan(search, loading) {
      loading(true)
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      let kab = vm.model.wilayah_pendamping.kabupaten_id
      vm.selectKecamatanLoading = true
      vm.$http
        .get(
          vm.$app.route('admin.kecamatan.search_all', { q: search, kab: kab })
        )
        .then((res) => {
          vm.dataKecamatan = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKecamatan = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKecamatanLoading = false
        })
    }, 850),
    startSearchKecamatan() {
      this.onSearchKecamatan('', () => {})
    },
  },
}
</script>

<style lang="scss" scoped>
.btn-details {
  width: 30px;
  height: 30px;
  box-shadow: 0 1px 4px -1px rgba(150, 170, 180, 0.5);
  text-align: center;
  padding: 6px 0;
  font-size: 16px;
  line-height: 1.5;
  border-radius: 15px;
  color: #aaa;
  transition: all 0.25s ease 0s;
  transform: rotate(0deg);
  &.collapsed {
    transform: rotate(180deg);
  }
  i {
    position: relative;
    top: -3px;
  }
}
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
</style>

