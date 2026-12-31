<template>
  <div v-if="model">
    <div>
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <div class="mb-4 h5 mt-n2 text-muted">
        Terakhir lengkapi Form Informasi Data Diri dibawah ini ya...
      </div>
      <h4 class="text-left">
        <i class="fe fe-credit-card mr-1"></i>Harus diisi sesuai data di
        KTP/Kartu Keluarga
      </h4>

      <b-form-group
        label="Nama Lengkap"
        label-class="mt-4 font-weight-bold"
        label-for="nama"
        :class="`${isMobile ? 'w-100' : 'w-25'}`"
      >
        <b-input-group>
          <b-form-input
            id="nama"
            type="text"
            v-model="model.nama"
            v-validate="'required'"
            name="nama"
            data-vv-name="nama"
            :plaintext="!editNama"
            data-vv-as="Nama Lengkap"
            class="text-uppercase w-50"
            :class="{ 'is-invalid': errors.has('nama') }"
            style="border-radius: .4rem 0 0 .4rem !important;"
          >
          </b-form-input>
          <div
            v-show="errors.has('nama')"
            class="invalid-feedback"
            v-cloak
          >{{ errors.first('nama') }}</div>
          <b-input-group-append v-show="!errors.has('nama')">
            <b-button
              variant="light"
              @click="editNama = !editNama"
              class="mb-0"
              :style="`
                padding:.38rem 1rem;border-radius: 0 .4rem .4rem 0 !important;
                ${!editNama ? 'border:none !important' : ''};
              `"
            >
              <i :class="`fe fe-${editNama ? 'save' : 'edit'} fa-lg`"></i>
            </b-button>
          </b-input-group-append>
        </b-input-group>
      </b-form-group>
      <small class="mt-n1">
        Jika ada kesalahan mengisi Nama anda, silakan klik pada <i class="fe fe-edit"></i> untuk mengubah
      </small>

      <b-form-group
        label="Jenis Kelamin"
        label-class="mt-4 font-weight-bold"
        label-for="jenis_kelamin"
      >
        <b-form-radio-group
          id="jenis_kelamin"
          v-validate="'required'"
          data-vv-name="jenis_kelamin"
          data-vv-as="Jenis Kelamin"
          v-model="model.jenis_kelamin"
          :class="`${
            errors.has('jenis_kelamin') ? 'is-invalid' : ''
          }`"
          name="jenis_kelamin"
        >
          <b-form-radio value="1">Laki-laki</b-form-radio>
          <b-form-radio value="2">Perempuan</b-form-radio>
        </b-form-radio-group>
        <div
          v-show="errors.has('jenis_kelamin')"
          class="invalid-feedback"
          v-cloak
        >
          {{ errors.first('jenis_kelamin') }}
        </div>
      </b-form-group>

      <b-row>
        <b-col sm="12" xl="6">
          <b-form-group
            label="Tempat Lahir"
            label-class="font-weight-bold"
            label-for="tempat_lahir"
          >
            <b-form-input
              id="tempat_lahir"
              type="text"
              v-model="model.tempat_lahir"
              :class="{ 'is-invalid': errors.has('tempat_lahir') }"
              v-validate="'required'"
              name="tempat_lahir"
              data-vv-name="tempat_lahir"
              data-vv-as="Tempat Lahir"
            ></b-form-input>
            <div
              v-show="errors.has('tempat_lahir')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('tempat_lahir') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="3">
          <b-form-group
            label="Tanggal Lahir"
            label-class="font-weight-bold"
            description=""
            label-for="tgl_lahir"
          >
            <v-datepicker
              id="tgl_lahir"
              name="tgl_lahir"
              :class="`form-control ${errors.has('tgl_lahir') ? 'is-invalid' : ''}`"
              :language="id"
              :format="formatTglLahir"
              initial-view="year"
              :disabled-dates="disabledDates"
              v-model="model.tgl_lahir"
              v-validate="'required'"
              data-vv-name="tgl_lahir"
              data-vv-as="Tanggal Lahir"
              :open-date="onOpenDate()"></v-datepicker>
            <div
              v-show="errors.has('tgl_lahir')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('tgl_lahir') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6">
          <b-form-group
            label="Agama/Kepercayaan"
            label-class="font-weight-bold"
            label-for="agama"
          >
            <v-select2
              id="agama"
              label="text"
              :class="`form-control ${errors.has('agama') ? 'is-invalid' : ''}`"
              v-model="model.agama"
              :options="agama"
              name="agama"
              v-validate="'required'"
              data-vv-name="agama"
              data-vv-as="Agama"
              transition="none"
            >
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.text }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.text }}</div>
              </template>
            </v-select2>
            <div v-show="errors.has('agama')" class="invalid-feedback" v-cloak>
              {{ errors.first('agama') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6">
          <b-form-group
            label="Status Perkawinan"
            label-class="font-weight-bold"
            label-for="status_kawin"
          >
            <v-select2
              id="status_kawin"
              label="text"
              :class="`form-control ${
                errors.has('status_kawin') ? 'is-invalid' : ''
              }`"
              v-model="model.status_kawin"
              :options="perkawinan"
              name="status_kawin"
              v-validate="'required'"
              data-vv-name="status_kawin"
              data-vv-as="Status Kawin"
              transition="none"
            >
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.text }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.text }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('status_kawin')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('status_kawin') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6">
          <b-form-group
            label="Status dalam Keluarga"
            label-class="font-weight-bold"
            label-for="status_keluarga"
          >
            <v-select2
              id="status_keluarga"
              label="text"
              :class="`form-control ${
                errors.has('status_keluarga') ? 'is-invalid' : ''
              }`"
              v-model="model.status_keluarga"
              :options="statusKeluarga"
              name="status_keluarga"
              v-validate="'required'"
              data-vv-name="status_keluarga"
              data-vv-as="Status Keluarga"
              transition="none"
            >
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.text }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.text }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('status_keluarga')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('status_keluarga') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6">
          <b-form-group
            label="Pendidikan Terakhir"
            label-class="font-weight-bold"
            label-for="pendidikan"
          >
            <v-select2
              id="pendidikan"
              label="text"
              :class="`form-control ${
                errors.has('pendidikan') ? 'is-invalid' : ''
              }`"
              v-model="model.pendidikan"
              :options="pendidikan"
              name="pendidikan"
              v-validate="'required'"
              data-vv-name="pendidikan"
              data-vv-as="Pendidikan"
              transition="none"
            >
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.text }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.text }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('pendidikan')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('pendidikan') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6">
          <b-form-group
            label="Pekerjaan"
            label-for="pekerjaan"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="pekerjaan"
              label="nama"
              :class="`form-control ${
                errors.has('pekerjaan') ? 'is-invalid' : ''
              }`"
              v-validate="'required'"
              name="pekerjaan"
              data-vv-name="pekerjaan"
              data-vv-as="Pekerjaan"
              v-model="model.pekerjaan"
              :options="dataPekerjaan"
              @search="onSearchPekerjaan"
              @search:focus="startSearchPekerjaan"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectPekerjaanLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Pekerjaan</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('pekerjaan')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('pekerjaan') }}
            </div>
          </b-form-group>
        </b-col>
      </b-row>

      <b-form-group
        label="Alamat"
        label-for="alamat"
        label-class="font-weight-bold"
      >
        <b-form-textarea
          id="alamat"
          type="text"
          v-model="model.alamat"
          v-validate="'required'"
          name="alamat"
          data-vv-name="alamat"
          data-vv-as="Alamat"
          :class="{ 'is-invalid': errors.has('alamat') }"
        ></b-form-textarea>
        <div v-show="errors.has('alamat')" class="invalid-feedback" v-cloak>
          {{ errors.first('alamat') }}
        </div>
      </b-form-group>

      <b-row>
        <b-col sm="4" xl="4">
          <b-form-group
            label="No. RT"
            label-for="no_rt"
            label-class="font-weight-bold"
          >
            <b-form-input
              id="no_rt"
              type="text"
              v-model="model.no_rt"
              v-mask="'##'"
              name="no_rt"
              data-vv-name="no_rt"
              data-vv-as="No RT"
              :class="{ 'is-invalid': errors.has('no_rt') }"
            ></b-form-input>
            <div v-show="errors.has('no_rt')" class="invalid-feedback" v-cloak>
              {{ errors.first('no_rt') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="4" xl="4">
          <b-form-group
            label="No. RW"
            label-for="no_rw"
            label-class="font-weight-bold"
          >
            <b-form-input
              id="no_rw"
              type="text"
              v-model="model.no_rw"
              name="no_rw"
              data-vv-name="no_rw"
              data-vv-as="No RW"
              :class="{ 'is-invalid': errors.has('no_rw') }"
            ></b-form-input>
            <div v-show="errors.has('no_rw')" class="invalid-feedback" v-cloak>
              {{ errors.first('no_rw') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="4" xl="4">
          <b-form-group
            label="Kode Pos"
            label-for="kode_pos"
            label-class="font-weight-bold"
          >
            <b-form-input
              id="kode_pos"
              type="text"
              v-model="model.kode_pos"
              v-mask="'#####'"
              v-validate="'required'"
              name="kode_pos"
              data-vv-name="kode_pos"
              data-vv-as="Kode Pos"
              :class="{ 'is-invalid': errors.has('kode_pos') }"
            ></b-form-input>
            <div v-show="errors.has('kode_pos')" class="error-feedback" v-cloak>
              {{ errors.first('kode_pos') }}
            </div>
          </b-form-group>
        </b-col>
      </b-row>

      <b-row>
        <b-col sm="12" xl="6">
          <b-form-group
            label="Provinsi"
            label-for="provinsi"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="provinsi"
              label="nama"
              :class="`form-control ${
                errors.has('provinsi') ? 'is-invalid' : ''
              }`"
              v-validate="'required'"
              name="provinsi"
              data-vv-name="provinsi"
              :disabled="model.ktp_jakarta ? true : false"
              data-vv-as="Provinsi"
              v-model="model.provinsi"
              :options="dataProvinsi"
              @search="onSearchProvinsi"
              @search:focus="startSearchProvinsi"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectProvinsiLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Provinsi</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('provinsi')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('provinsi') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6">
          <b-form-group
            label="Kabupaten/Kota"
            label-class="font-weight-bold"
            label-for="kabupaten"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kabupaten"
              label="nama"
              :class="`form-control ${
                errors.has('kabupaten') ? 'is-invalid' : ''
              }`"
              v-validate="'required'"
              :disabled="!model.provinsi ? true : false"
              name="kabupaten"
              data-vv-name="kabupaten"
              data-vv-as="Kabupaten"
              v-model="model.kabupaten"
              :options="dataKabupaten"
              @search="onSearchKabupaten"
              @search:focus="startSearchKabupaten"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectKabupatenLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Kabupaten/Kota</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kabupaten')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kabupaten') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6" style="margin-bottom: 70px;">
          <b-form-group
            label="Kecamatan"
            label-for="kecamatan"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kecamatan"
              label="nama"
              :class="`form-control ${
                errors.has('kecamatan') ? 'is-invalid' : ''
              }`"
              v-validate="'required'"
              :disabled="!model.kabupaten ? true : false"
              name="kecamatan"
              data-vv-name="kecamatan"
              data-vv-as="Kecamatan"
              v-model="model.kecamatan"
              :options="dataKecamatan"
              @search="onSearchKecamatan"
              @search:focus="startSearchKecamatan"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectKecamatanLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Kecamatan</template>
              <template slot="option" slot-scope="option">
                <div class="d-center" style="position: relative;">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kecamatan')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kecamatan') }}
            </div>
          </b-form-group>
        </b-col>

        <b-col sm="12" xl="6">
          <b-form-group
            label="Kelurahan"
            label-for="kelurahan"
            label-class="font-weight-bold"
          >
            <b-input class="hide-me"></b-input>
            <v-select2
              id="kelurahan"
              label="nama"
              :class="`form-control ${
                errors.has('kelurahan') ? 'is-invalid' : ''
              }`"
              :disabled="!model.kecamatan ? true : false"
              v-validate="'required'"
              name="kelurahan"
              data-vv-name="kelurahan"
              data-vv-as="Kelurahan"
              v-model="model.kelurahan"
              :options="dataKelurahan"
              @search="onSearchKelurahan"
              @search:focus="startSearchKelurahan"
              transition="none"
            >
              <template slot="spinner">
                <ve-loading
                  :active="selectKelurahanLoading"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="36"
                ></ve-loading>
              </template>
              <template slot="no-options">Ketik Nama Kelurahan/Desa</template>
              <template slot="option" slot-scope="option">
                <div class="d-center">{{ option.nama }}</div>
              </template>
              <template slot="selected-option" slot-scope="option">
                <div class="selected d-center text-dark">{{ option.nama }}</div>
              </template>
            </v-select2>
            <div
              v-show="errors.has('kelurahan')"
              class="invalid-feedback"
              v-cloak
            >
              {{ errors.first('kelurahan') }}
            </div>
          </b-form-group>
        </b-col>
      </b-row>
    </div>

    <b-form-group>
      <vue-recaptcha
        v-if="showRecaptcha"
        ref="recaptcha"
        @verify="onVerify"
        @expired="onExpired"
        :sitekey="sitekey"
      ></vue-recaptcha>
    </b-form-group>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'
import _ from 'lodash'
import VueRecaptcha from 'vue-recaptcha'
import { Validator } from 'vee-validate'
import DatePicker from 'vuejs-datepicker'
import moment from 'moment'

export default {
  name: 'InfoPribadi',
  components: {
    'vue-recaptcha': VueRecaptcha,
    'v-datepicker': DatePicker,
  },
  mixins: [form],
  inject: ['getParentValidator'],
  props: {
    loading: {
      type: Boolean,
      default: false
    },
    model: {
      type: Object,
      default: () => {},
    },
    attrPage: {
      type: Object,
      default: () => {},
    },
    pages: {
      type: Array,
      default: () => {
        return []
      },
    },
  },
  data() {
    let vm = this
    return {
      // id:id,
      statusDki: false,
      // loading: false,
      loadingAlamat: false,
      loadingReference: false,
      showRecaptcha: false,
      configDate: {
        wrap: true,
        dateFormat: 'd-m-Y',
        enableTime: false,
      },
      selectedSkpd: null,
      skpd: null,
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      acceptedFile: ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'],
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
      // OTP
      otpValue: 909090,
      showForm: true,
      showConfirm: false,
      showRekrutmenPopup: false,
      captchaOk: false,
      sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR',
      agama: [
        { value: 'Islam', text: 'Islam' },
        { value: 'Kristen Protestan', text: 'Kristen Protestan' },
        { value: 'Katolik', text: 'Katolik' },
        { value: 'Hindu', text: 'Hindu' },
        { value: 'Buddha', text: 'Buddha' },
        { value: 'Kong Hu Cu', text: 'Kong Hu Cu' },
      ],
      perkawinan: [
        { value: 'Belum Kawin', text: 'Belum Kawin' },
        { value: 'Kawin', text: 'Kawin' },
        { value: 'Cerai Hidup', text: 'Cerai Hidup' },
        { value: 'Cerai Mati', text: 'Cerai Mati' },
      ],
      statusKeluarga: [
        { value: 'Kepala Keluarga', text: 'Kepala Keluarga' },
        { value: 'Suami', text: 'Suami' },
        { value: 'Isteri', text: 'Isteri' },
        { value: 'Anak', text: 'Anak' },
        { value: 'Menantu', text: 'Menantu' },
        { value: 'Cucu', text: 'Cucu' },
        { value: 'Orang Tua', text: 'Orang Tua' },
        { value: 'Mertua', text: 'Mertua' },
        { value: 'Famili Lain', text: 'Famili Lain' },
        { value: 'Pembantu', text: 'Pembantu' },
        { value: 'Lainnya', text: 'Lainnya' },
      ],
      pendidikan: [
        { value: 'Tidak/Belum Sekolah', text: 'Tidak/Belum Sekolah' },
        { value: 'Belum Tamat SD/Sederajat', text: 'Belum Tamat SD/Sederajat' },
        { value: 'Tamat SD/Sederajat', text: 'Tamat SD/Sederajat' },
        { value: 'SLTP/Sederajat', text: 'SLTP/Sederajat' },
        { value: 'SLTA/Sederajat', text: 'SLTA/Sederajat' },
        { value: 'Diploma I/II', text: 'Diploma I/II' },
        {
          value: 'Akademi/Diploma III/Sarjana Muda',
          text: 'Akademi/Diploma III/Sarjana Muda',
        },
        { value: 'Diploma IV/Strata I', text: 'Diploma IV/Strata I' },
        { value: 'Strata-II', text: 'Strata-II' },
        { value: 'Strata-III', text: 'Strata-III' },
      ],
      data: null,
      registering: false,
      statusWarga: [
        { value: true, text: 'DKI Jakarta', desc: 'Warga DKI Jakarta' },
        { value: false, text: 'Non DKI', desc: 'Warga Non DKI Jakarta' },
      ],
      dataPekerjaan: [],
      selectPekerjaanLoading: false,
      disabledDates: {
        from: new Date(
          moment(vm.$app.current_date)
            .subtract(vm.$app.age_limit, 'years')
            .format('YYYY-MM-DD')
        ),
      },
      optionTahunLahir: [...Array(80)].map(
        (a, b) => new Date().getFullYear() - b
      ),
      optionTanggalLahir: [...Array(31)].map((a, b) => 1 + b),
      editNama: false,
    }
  },
  computed: {
    dipilihSkpd() {
      return this.skpd !== null
    },
    isDki() {
      if (!this.model.provinsi) {
        return true
      }

      let status = this.model.provinsi['id'] == 31 ? true : false
      return status
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  watch: {
    'model.provinsi': function (n, o) {
      if (!this.model.provinsi || o != n) {
        this.model.kabupaten = null
      }
    },
    'model.kabupaten': function (n, o) {
      if (!this.model.kabupaten || o != n) {
        this.model.kecamatan = null
      }
    },
    'model.kecamatan': function (n, o) {
      if (!this.model.kecamatan || o != n) {
        this.model.kelurahan = null
      }
    },
    'model.upload_ktp': function (vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadKtpInput', 'KTP')
    },
    'model.upload_kk': function (vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadKkInput', 'Kartu Keluarga')
    },
    'model.upload_domisili': function (vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadDomisiliInput', 'Surat Domisili')
    },
  },
  async created() {
    this.$validator = this.getParentValidator
    this.model.provinsi = this.model.ktp_jakarta ? {id:31, nama: 'DKI JAKARTA'} : null
    Validator.localize('id')
  },
  methods: {
    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if (!isValid) return false

      this.loading = true
      this.$emit('loading', true)
      this.model.identitas_pengusaha.bantuan = _.map(
        this.model.identitas_pengusaha.bantuans,
        'id'
      ).join(',')
    },

    onVerify: function (response) {
      this.captchaOk = true
      this.model['g-recaptcha-response'] = response
    },
    onExpired: function () {
      this.model['g-recaptcha-response'] = ''
    },
    resetRecaptcha() {
      if (this.showRecaptcha && this.captchaOk) {
        this.$refs.recaptcha.reset() // Direct call reset method
        this.model['g-recaptcha-response'] = ''
        this.captchaOk = false
      }
    },
    onOpenDate() {
      let vm = this
      return new Date(
        moment(vm.$app.current_date)
          .subtract(vm.$app.age_limit, 'years')
          .format('YYYY-MM-DD')
      )
    },
    async handleFileChange(e) {
      this.$validator.validate().then((success) => {
        // Do something!
      })
    },
    checkFileUpload(file, refName, text) {
      if (file && !this.acceptedFile.includes(file.type)) {
        this.$refs[refName].reset()
        this.$app.swal({
          title: 'Peringatan!',
          text: 'File yang diperbolehkan hanya PDF, JPG/JPEG, PNG, GIF!',
          imageUrl: '/assets/jakpreneur/illustration/file_reject.svg',
          imageWidth: 200,
        })
        return false
      } else {
        if (file && file.size > 1024 * 1024 * 1) {
          this.$refs[refName].reset()
          this.$app.swal({
            title: 'Peringatan!',
            text: 'File ' + text + ' ukuran maksimum 1MB!',
            imageUrl: '/assets/jakpreneur/illustration/file_reject.svg',
            imageWidth: 200,
          })
          return false
        }
      }
    },
    handlePilihSkpdOk(event) {
      this.model.skpd_id = this.selectedSkpd.id
      this.skpd = this.selectedSkpd
    },
    dipilih(item) {
      this.model.skpd_id = item.id
      this.skpd = item
    },
    onDoubleClick() {
      this.$nextTick(() => {
        this.$bvModal.hide('modal-skpd-pendaftaran')
      })
    },
    pilih(item) {
      this.selectedSkpd = item
    },
    formatTglLahir(date) {
      return moment(date).format('DD-MMM-YYYY')
    },
    clearTglLahir() {
      let vm = this
      this.$nextTick(() => {
        vm.model.tgl_lahir = null
      })
    },
    formatParams(model) {
      return {
        nik: nik,
        no_kk: kk,
        nama_lgkp: nama,
        tmpt_lhr: tempat_lahir,
        tgl_lhr: tgl_lahir,
        jenis_klmin: jenis_kelamin,
        alamat: alamat,
        no_rt: no_rt,
        no_rw: no_rw,
        no_kel: kelurahan.id,
        no_kec: kecamatan.id,
        no_kab: kabupaten.id,
        no_prop: provinsi.id,
        kel_name: kelurahan.nama,
        kec_name: kecamatan.nama,
        kab_name: kabupaten.nama,
        prop_name: provinsi.nama,
        status_kawin: status_kawin.value,
        jenis_pkrjn: pekerjaan,
        disabilitas: disabilitas,
      }
    },
    async isKtpDki() {
      let vm = this
      let this_page = window.location.pathname.split('/').pop()
      //call api check email if exist
      let { data } = await this.$http.post(
        this.$app.route('api.registrasi.check-nik-dki'),
        vm.model
      )

      if (data && data.valid) {
        this.data = data.data.data
        return {
          valid: data.valid,
          match: data.match,
          message: data.data.message,
        }
      } else if (data && !data.valid && data.match) {
        this.data = data.data.data
        return {
          valid: data.valid,
          match: data.match,
          message: data.data.message,
        }
      }
      return false
    },
    resetForm() {
      let vm = this
      this.model.nik = null
      this.model.kk = null
      this.model.email = null
      this.model.ponsel = null
      /** Clear native browser form validation state */
      this.show = false
      this.$nextTick(() => {
        vm.show = true
      })
    },
    onSearchProvinsi(search, loading) {
      loading(true)
      this.searchProvinsi(loading, search, this)
    },
    searchProvinsi: _.debounce((loading, search, vm) => {
      vm.selectProvinsiLoading = true
      vm.$http
        .get(vm.$app.route('api.provinsi.search_all', { q: search, notDki: !vm.model.ktp_jakarta }))
        .then((res) => {
          vm.dataProvinsi = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataProvinsi = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectProvinsiLoading = false
        })
    }, 850),
    startSearchProvinsi() {
      this.onSearchProvinsi('', () => {})
    },
    onSearchKabupaten(search, loading) {
      loading(true)
      this.searchKabupaten(loading, search, this)
    },
    searchKabupaten: _.debounce((loading, search, vm) => {
      let prov = vm.model.provinsi !== null ? vm.model.provinsi.id : null
      vm.selectKabupatenLoading = true
      vm.$http
        .get(
          vm.$app.route('api.kabupaten.search_all', { q: search, prov: prov })
        )
        .then((res) => {
          vm.dataKabupaten = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKabupaten = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKabupatenLoading = false
        })
    }, 850),
    startSearchKabupaten() {
      this.onSearchKabupaten('', () => {})
    },
    onSearchKecamatan(search, loading) {
      loading(true)
      this.searchKecamatan(loading, search, this)
    },
    searchKecamatan: _.debounce((loading, search, vm) => {
      let kab = vm.model.kabupaten !== null ? vm.model.kabupaten.id : null
      vm.selectKecamatanLoading = true
      vm.$http
        .get(vm.$app.route('api.kecamatan.search_all', { q: search, kab: kab }))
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
    onSearchKelurahan(search, loading) {
      loading(true)
      this.searchKelurahan(loading, search, this)
    },
    searchKelurahan: _.debounce((loading, search, vm) => {
      let kec = vm.model.kecamatan !== null ? vm.model.kecamatan.id : null
      vm.selectKelurahanLoading = true
      vm.$http
        .get(vm.$app.route('api.kelurahan.search_all', { q: search, kec: kec }))
        .then((res) => {
          vm.dataKelurahan = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKelurahan = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKelurahanLoading = false
        })
    }, 850),
    startSearchKelurahan() {
      this.onSearchKelurahan('', () => {})
    },
    onSearchPekerjaan(search, loading) {
      loading(true)
      this.searchPekerjaan(loading, search, this)
    },
    searchPekerjaan: _.debounce((loading, search, vm) => {
      vm.selectPekerjaanLoading = true
      vm.$http
        .get(vm.$app.route('api.pekerjaan.search_all', { q: search }))
        .then((res) => {
          vm.dataPekerjaan = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataPekerjaan = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectPekerjaanLoading = false
        })
    }, 850),
    startSearchPekerjaan() {
      this.onSearchPekerjaan('', () => {})
    },
    setTglLahir() {
      this.model.tgl_lahir = moment(
        `${this.model.tahun_lahir}-${this.model.bulan_lahir.value}-${this.model.tanggal_lahir}`
      ).format('DD-MMM-YYYY')
    },
  },
}
</script>

<style>
.form-datepicker input {
  display: block;
  width: 100%;
  height: calc(1.5em + 0.75rem + 2px);
  padding: 0.375rem 0.75rem;
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.5;
  color: #495057;
  background-color: #fff;
  background-clip: padding-box;
  border: 1px solid #ced4da;
  border-radius: 0;
}
</style>
