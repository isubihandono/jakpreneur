<template>
  <div v-if="model">
    <h2>IDENTITAS PENGUSAHA</h2>

    <b-form-group
      label-for="Nama"
      :label-cols="colLabel"
      :feedback="feedback('nama')"
    >
      <template slot="label">
        Nama
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-input
        id="nama"
        name="nama"
        required
        placeholder
        v-model="model.identitas_pengusaha.nama"
        :class="{ 'is-invalid': errors.has('nama') }"
        v-validate="'required'"
        data-vv-name="nama"
        data-vv-as="Nama Lengkap"
      ></b-form-input>
      <invalid-feedback :error="errors.first('nama')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="Jenis Kelamin"
      :label-cols="colLabel"
      :feedback="feedback('jenis_kelamin')"
      for="jenis_kelamin"
    >
      <template slot="label" for="jenis_kelamin">
        Jenis Kelamin
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-radio-group
        id="jenis_kelamin"
        name="jenis_kelamin"
        class="pt-2"
        v-model="model.identitas_pengusaha.jenis_kelamin"
        :options="optionJenisKelamin"
        v-validate="'required'"
        data-vv-name="jenis_kelamin"
        data-vv-as="Jenis Kelamin"
      ></b-form-radio-group>
      <invalid-feedback
        :error="errors.first('jenis_kelamin')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="Disabilitas"
      :label-cols="colLabel"
      :feedback="feedback('disabilitas')"
      for="disabilitas"
    >
      <template slot="label" for="disabilitas">
        Disabilitas
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-radio-group
        id="disabilitas"
        name="disabilitas"
        class="pt-2"
        v-model="model.identitas_pengusaha.disabilitas"
        :options="optionDisabilitas"
        v-validate="'required'"
        data-vv-name="disabilitas"
        data-vv-as="Disabilitas"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('disabilitas')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="tanggal_lahir"
      :label-cols="colLabel"
      :feedback="feedback('tanggal_lahir')"
    >
      <template slot="label">
        Tanggal Lahir
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-input
        class="hide-me"
        :required="!model.identitas_pengusaha.tgl_lahir"
      ></b-input>
      <b-input-group>
        <p-datetimepicker
          id="tgl_lahir"
          name="tgl_lahir"
          :config="configDate"
          class="col-4"
          :required="true"
          v-model="model.identitas_pengusaha.tgl_lahir"
          :typeable="false"
          :class="{ 'is-invalid': errors.has('tgl_lahir') }"
          v-validate="'required'"
          data-vv-name="tgl_lahir"
          data-vv-as="Tanggal Lahir"
        ></p-datetimepicker>
        <b-input-group-append>
          <b-input-group-text data-toggle>
            <i class="fe fe-calendar"></i>
          </b-input-group-text>
          <b-input-group-text data-clear>
            <i class="fe fe-x-circle"></i>
          </b-input-group-text>
        </b-input-group-append>
      </b-input-group>
      <invalid-feedback :error="errors.first('tgl_lahir')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="status_pengusaha"
      :label-cols="colLabel"
      :feedback="feedback('status_pengusaha')"
    >
      <template slot="label">
        Status Pengusaha
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.identitas_pengusaha.status_pengusaha"
        :options="optionStatusPengusaha"
        name="status_pengusaha"
        id="status_pengusaha"
        v-validate="'required'"
        data-vv-name="status_pengusaha"
        data-vv-as="Status Pengusaha"
      ></b-form-radio-group>
      <invalid-feedback
        :error="errors.first('status_pengusaha')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="nik"
      :label-cols="colLabel"
      :feedback="feedback('nik')"
    >
      <template slot="label">
        NIK
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-input
        v-mask="'##.##.##.######.####'"
        placeholder="11.22.33.444444.0000"
        v-model="model.identitas_pengusaha.nik"
        :class="{ 'is-invalid': errors.has('nik') }"
        v-validate="'required'"
        data-vv-name="nik"
        data-vv-as="NIK"
        name="nik"
      ></b-form-input>
      <invalid-feedback :error="errors.first('nik')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="npwp"
      :label-cols="colLabel"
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
        v-model="model.identitas_pengusaha.npwp"
        :class="{ 'is-invalid': errors.has('npwp') }"
        v-validate="'required'"
        data-vv-name="npwp"
        data-vv-as="NPWP"
        name="npwp"
      ></b-form-input>
      <invalid-feedback :error="errors.first('npwp')"></invalid-feedback>
      <b-form-checkbox
        id="check-npwp-usaha"
        v-model="checkStatusNpwp"
        name="check-npwp-usaha"
        value="1"
        unchecked-value="0"
        @change="changeCheckboxNpwp"
      >
        Saya tidak mempunyai NPWP Pribadi
      </b-form-checkbox>
    </b-form-group>

    <b-form-group :label-cols="colLabel">
      <ve-loading
        :active="loadingAlamat"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <template slot="label">
        Alamat Rumah
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <div>
          <b-row>
            <b-col lg="6" md="6" sm="12" v-if="false">
              <b-form-group label="Provinsi">
                <b-input
                  class="hide-me"
                  :required="!model.identitas_pengusaha.provinsi"
                ></b-input>
                <v-select2
                  id="provinsi"
                  label="nama"
                  required
                  v-model="model.identitas_pengusaha.provinsi"
                  :options="dataProvinsi"
                  @search="onSearchProvinsi"
                  @search:focus="startSearchProvinsi"
                  :class="{ 'is-invalid': errors.has('provinsi') }"
                  v-validate="'required'"
                  data-vv-name="provinsi"
                  data-vv-as="Provinsi"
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
                    <div class="selected d-center text-dark">
                      {{ option.nama }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback
                  :error="errors.first('provinsi')"
                ></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="6" md="6" sm="12">
              <b-form-group label="Kabupaten">
                <b-input
                  class="hide-me"
                  :required="!model.identitas_pengusaha.kabupaten"
                ></b-input>
                <v-select2
                  id="kabupaten"
                  label="nama"
                  required
                  v-model="model.identitas_pengusaha.kabupaten"
                  :options="dataKabupaten"
                  @search="onSearchKabupaten"
                  @search:focus="startSearchKabupaten"
                  :class="{ 'is-invalid': errors.has('kabupaten') }"
                  v-validate="'required'"
                  data-vv-name="kabupaten"
                  data-vv-as="Kabupaten"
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
                  <template slot="no-options">
                    Ketik Nama Kabupaten/Kota
                  </template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">
                      {{ option.nama }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback
                  :error="errors.first('kabupaten')"
                ></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="6" md="6" sm="12">
              <b-form-group label="Kecamatan">
                <b-input
                  class="hide-me"
                  :required="!model.identitas_pengusaha.kecamatan"
                ></b-input>
                <v-select2
                  id="kecamatan"
                  label="nama"
                  required
                  v-model="model.identitas_pengusaha.kecamatan"
                  :options="dataKecamatan"
                  @search="onSearchKecamatan"
                  @search:focus="startSearchKecamatan"
                  :class="{ 'is-invalid': errors.has('kecamatan') }"
                  v-validate="'required'"
                  data-vv-name="kecamatan"
                  data-vv-as="Kecamatan"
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
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">
                      {{ option.nama }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback
                  :error="errors.first('kecamatan')"
                ></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="6" md="6" sm="12">
              <b-form-group label="Kelurahan">
                <b-input
                  class="hide-me"
                  :required="!model.identitas_pengusaha.kelurahan"
                ></b-input>
                <v-select2
                  id="kelurahan"
                  label="nama"
                  required
                  v-model="model.identitas_pengusaha.kelurahan"
                  :options="dataKelurahan"
                  @search="onSearchKelurahan"
                  @search:focus="startSearchKelurahan"
                  :class="{ 'is-invalid': errors.has('kelurahan') }"
                  v-validate="'required'"
                  data-vv-name="kelurahan"
                  data-vv-as="Kelurahan"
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
                  <template slot="no-options">
                    Ketik Nama Kelurahan/Desa
                  </template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">
                      {{ option.nama }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback
                  :error="errors.first('kelurahan')"
                ></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="2" md="2" sm="12">
              <b-form-group label="RT">
                <b-form-input
                  required
                  v-model="model.identitas_pengusaha.no_rt"
                  min="1"
                  max="99"
                  type="number"
                  :no-wheel="true"
                  v-mask="'##'"
                  :class="{ 'is-invalid': errors.has('no_rt') }"
                  v-validate="'required'"
                  data-vv-name="no_rt"
                  data-vv-as="RT"
                ></b-form-input>
                <invalid-feedback
                  :error="errors.first('no_rt')"
                ></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="2" md="2" sm="12">
              <b-form-group label="RW">
                <b-form-input
                  required
                  v-model="model.identitas_pengusaha.no_rw"
                  type="number"
                  min="1"
                  max="99"
                  :no-wheel="true"
                  v-mask="'##'"
                  :class="{ 'is-invalid': errors.has('no_rw') }"
                  v-validate="'required'"
                  data-vv-name="no_rw"
                  data-vv-as="RW"
                ></b-form-input>
                <invalid-feedback
                  :error="errors.first('no_rw')"
                ></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="2" md="2" sm="12">
              <b-form-group label="Kode Pos">
                <b-form-input
                  required
                  v-model="model.identitas_pengusaha.kode_pos"
                  type="number"
                  min="1"
                  max="99999"
                  :no-wheel="true"
                  v-mask="'#####'"
                  :class="{ 'is-invalid': errors.has('kode_pos') }"
                  v-validate="'required'"
                  data-vv-name="kode_pos"
                  data-vv-as="Kode Pos"
                ></b-form-input>
                <invalid-feedback
                  :error="errors.first('kode_pos')"
                ></invalid-feedback>
              </b-form-group>
            </b-col>
          </b-row>
          <b-form-group
            description="Di isi nama gedung/tempat, nama jalan, nomor"
          >
            <b-form-textarea
              required
              v-model="model.identitas_pengusaha.alamat"
              placeholder="Alamat Rumah"
              :class="{ 'is-invalid': errors.has('alamat') }"
              v-validate="'required'"
              data-vv-name="alamat"
              data-vv-as="Alamat Usaha"
            ></b-form-textarea>
            <invalid-feedback
              :error="errors.first('alamat')"
            ></invalid-feedback>
          </b-form-group>
        </div>
      </div>
    </b-form-group>

    <b-form-group
      label="Whatsapp"
      label-for="whatsapp"
      :label-cols="colLabel"
      :feedback="feedback('whatsapp')"
      description="Nomor Ponsel diharapkan Nomor WA (WhatsApp)"
    >
      <template slot="label">
        Nomor Whatsapp
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-input
        id="whatsapp"
        name="whatsapp"
        required
        v-model="model.identitas_pengusaha.whatsapp"
        v-mask="'################'"
        :class="{ 'is-invalid': errors.has('whatsapp') }"
        v-validate="'required'"
        data-vv-name="whatsapp"
        data-vv-as="Whatsapp"
      ></b-form-input>
      <invalid-feedback :error="errors.first('whatsapp')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label="Email"
      label-for="email"
      :label-cols="colLabel"
      :feedback="feedback('email')"
    >
      <template slot="label">
        Email (Tidak Wajib)
        <!-- <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge> -->
      </template>
      <b-form-input
        id="email"
        name="email"
        type="email"
        v-model="model.identitas_pengusaha.email"
      ></b-form-input>
    </b-form-group>

    <b-form-group :label-cols="colLabel">
      <template slot="label">
        Jenjang Pendidikan Terakhir
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-input
        class="hide-me"
        :required="!model.identitas_pengusaha.pendidikan"
      ></b-input>
      <v-select2
        id="pendidikan"
        label="nama"
        required
        class="style-chooser p-0 col"
        v-model="model.identitas_pengusaha.pendidikan"
        :options="dataJenjangPendidikan"
        :class="{ 'is-invalid': errors.has('pendidikan') }"
        v-validate="'required'"
        data-vv-name="pendidikan"
        data-vv-as="Jenjang Pendidikan Terakhir"
      >
        <template slot="no-options">- Pilih Jenjang -</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('pendidikan')"></invalid-feedback>
    </b-form-group>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormIdentitasPengusaha',
  mixins: [form],
  inject: ['getParentValidator'],
  props: {
    peserta: {
      type: String,
      default: null,
    },
    id: {
      type: String,
      default: null,
    },
    colLabel: {
      type: [Number, String],
      default: 3,
    },
    model: {
      type: Object,
      default: () => {},
    },
    profilPeserta: {
      type: Object,
      default: () => {},
    },
  },
  data() {
    return {
      loading: false,
      checkStatusNpwp: 0,
      loadingAlamat: false,
      loadingReference: false,
      pesertaKelompokSasaran: {},
      modelName: 'id',
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
      dataJenisUsaha: [],
      dataStatusBadanUsaha: [
        { id: 'PT', nama: 'PT' },
        { id: 'Yayasan', nama: 'Yayasan' },
        { id: 'CV', nama: 'CV' },
        { id: 'Firma', nama: 'Firma' },
        { id: 'NV', nama: 'NV' },
        { id: 'Dana Pensiun', nama: 'Dana Pensiun' },
        { id: 'Koperasi', nama: 'Koperasi' },
        { id: 'Perorangan', nama: 'Perorangan' },
        { id: 'Lainnya', nama: 'Lainnya' },
      ],
      dataTempatUsaha: [
        { id: 'Bangunan Khusus Usaha', nama: 'Bangunan Khusus Usaha' },
        { id: 'Bangunan Campuran', nama: 'Bangunan Campuran' },
        { id: 'Kaki lima', nama: 'Kaki lima' },
        { id: 'Keliling', nama: 'Keliling' },
        { id: 'Lainnya', nama: 'Lainnya' },
      ],
      optionJenisKelamin: [
        { value: 1, text: 'Laki-Laki' },
        { value: 2, text: 'Perempuan' },
      ],
      optionDisabilitas: [
        { value: 1, text: 'Ya' },
        { value: 0, text: 'Tidak' },
      ],
      optionStatusPengusaha: [
        { value: 'pemilik', text: 'Pemilik' },
        {
          value: 'pemilik_penanggungjawab',
          text: 'Pemilik dan Pengelola',
        },
      ],
      dataJenjangPendidikan: [
        { id: 'no_SD', nama: 'Tidak Tamat SD' },
        { id: 'SD', nama: 'SD dan Sederajat' },
        { id: 'SMP', nama: 'SMP dan Sederajat' },
        { id: 'SMA', nama: 'SMA dan Sederajat' },
        { id: 'DIII', nama: 'Diploma I/II/III' },
        { id: 'Diploma IV/Strata I', nama: 'Diploma IV/Strata I' },
        { id: 'S2', nama: 'Magister (S2)' },
        { id: 'S3', nama: 'Doktoral (S3)' },
      ],
      dataBantuan: [],
      dataWeb: [],
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        maxDate: 'today',
      },
      optionsStatusOperasional: [
        { value: 1, text: 'Beroperasi' },
        { value: 0, text: 'Tidak Beroperasi' },
      ],
    }
  },
  computed: {},
  watch: {
    'model.identitas_pengusaha.provinsi': function () {
      if (!this.model.identitas_pengusaha.provinsi) {
        this.model.identitas_pengusaha.kabupaten = null
      }
    },
    'model.identitas_pengusaha.kabupaten': function () {
      if (!this.model.identitas_pengusaha.kabupaten) {
        this.model.identitas_pengusaha.kecamatan = null
      }
    },
    'model.identitas_pengusaha.kecamatan': function () {
      if (!this.model.identitas_pengusaha.kecamatan) {
        this.model.identitas_pengusaha.kelurahan = null
      }
    },
    'model.identitas_pengusaha.alamat_rumah': function () {
      if (this.model.identitas_pengusaha.alamat_rumah) {
        this.fetchDataPeserta()
      } else {
        this.clearAlamat()
      }
    },
  },
  async created() {
    this.model.identitas_pengusaha.peserta_id = this.peserta
    this.$validator = this.getParentValidator
    await this.fetchDataPeserta()
    await this.loadAllReference()
    if (this.$app.profil.ktp_jakarta) {
      this.model.identitas_pengusaha.provinsi = { id: '31', nama: 'DKI JAKARTA' }
    } else {
      this.model.identitas_pengusaha.provinsi = { id: '31', nama: 'DKI JAKARTA' }
    }
    if (!this.isNew) {
      if (this.model.identitas_pengusaha.websites.length == 0) {
        this.model.identitas_pengusaha.websites = [
          { id: null, jenis: null, nama: null, url: null },
        ]
      }
    }
  },
  methods: {
    changeCheckboxNpwp(){
      return this.model.identitas_pengusaha.npwp = this.checkStatusNpwp == 0 ? '00.000.000.0-000.000' : ''
    },
    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if (!isValid) return false

      this.loading = true
      this.$emit('loading', true)
      this.model.identitas_pengusaha.bantuan = _.map(
        this.model.identitas_pengusaha.bantuans,
        'id'
      ).join(',')

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.peserta-profil-usaha.store')
        : this.$app.route('admin.peserta-profil-usaha.update', {
            id: this.id,
          })

      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false
        this.$emit('loading', false)

        this.$app.noty[data.status](data.message)

        router.go(-1)
      } catch (error) {
        this.loading = false
        this.$emit('loading', false)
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
    async loadAllReference() {
      await this.getReaktivasi()
      await this.getGeneralReferensi()
    },
    async clearAlamat() {
      this.model.identitas_pengusaha.alamat_rumah = null
      this.model.identitas_pengusaha.kelurahan = null
      this.model.identitas_pengusaha.kabupaten = null
      this.model.identitas_pengusaha.kecamatan = null
      this.model.identitas_pengusaha.no_rt = null
      this.model.identitas_pengusaha.no_rw = null
      this.model.identitas_pengusaha.provinsi = {
        id: '31',
        nama: 'DKI JAKARTA',
      }
    },
    async getGeneralReferensi() {
      this.loadingReference = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search_multi`, { jenis: '1,2' })
        )
        this.dataWeb = _.filter(data.items, { jenis_referensi: 1 })
        this.dataBantuan = _.filter(data.items, { jenis_referensi: 2 })

        this.loadingReference = false
        return data.items
      } catch (error) {
        this.$app.error(error)
        this.loadingReference = false
      }
    },
    async getReaktivasi() {
      let nik = this.model.identitas_pengusaha.nik.replace('.', '')
      this.$http
        .get(`/api/reaktivasi/get-user?nik=${nik}`)
        .then((response) => {
          this.model.identitas_pengusaha.whatsapp = response.data.data?.nomor_whatsapp
        })
        .catch((error) => {
          this.$app.error(error)
        })
    },
    async fetchDataPeserta() {
      this.$emit('loading', true)

      let peserta = this.$app.user.is_peserta
        ? this.$app.user.profil.slug_path
        : this.peserta
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.profilpeserta.get`, {
            user_id: this.$app.user.profil.id,
          })
        )
        //to model
        var dataModel = data.data
        // this.model.identitas_pengusaha.whatsapp = dataModel.ponsel
        this.model.identitas_pengusaha.disabilitas = dataModel.disabilitas

        Object.keys(dataModel).forEach((key) => {
          if (key in this.model.identitas_pengusaha) {
            this.model.identitas_pengusaha[key] = dataModel[key]
          }
        })
        this.onModelChanged()
      } catch (error) {
        this.$app.error(error)
      }

      this.$emit('loading', false)
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.peserta-profil-usaha.show`, {
              id: this.id,
            })
          )

          Object.keys(data).forEach((key) => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    onModelChanged() {},
    onSearchProvinsi(search, loading) {
      loading(true)
      this.searchProvinsi(loading, search, this)
    },
    searchProvinsi: _.debounce((loading, search, vm) => {
      vm.selectProvinsiLoading = true
      vm.$http
        .get(vm.$app.route('admin.provinsi.search_all', { q: search }))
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
      let prov =
        vm.model.identitas_pengusaha.provinsi !== null
          ? vm.model.identitas_pengusaha.provinsi.id
          : null
      vm.selectKabupatenLoading = true
      vm.$http
        .get(
          vm.$app.route('admin.kabupaten.search_all', { q: search, prov: prov })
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
      let kab =
        vm.model.identitas_pengusaha.kabupaten !== null
          ? vm.model.identitas_pengusaha.kabupaten.id
          : null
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
    onSearchKelurahan(search, loading) {
      loading(true)
      this.searchKelurahan(loading, search, this)
    },
    searchKelurahan: _.debounce((loading, search, vm) => {
      let kec =
        vm.model.identitas_pengusaha.kecamatan !== null
          ? vm.model.identitas_pengusaha.kecamatan.id
          : null
      vm.selectKelurahanLoading = true
      vm.$http
        .get(
          vm.$app.route('admin.kelurahan.search_all', { q: search, kec: kec })
        )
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
    getPlaceholder(selected) {
      if (selected.jenis) {
        return selected.jenis.nama.toLowerCase()
      }
      return ''
    },
    getDescription(selected) {
      if (selected.jenis) {
        return selected.jenis.description.toLowerCase()
      }
      return 'url.com'
    },
    hasPrepend(selected) {
      let type = ['ecommerce', 'socialmedia', 'website']
      if (selected.jenis) {
        return type.includes(selected.jenis.code.toLowerCase()) ? true : false
      }
      return true
    },
  },
}
</script>

<style>
</style>
