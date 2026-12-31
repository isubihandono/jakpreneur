<template>
  <div v-if="model">
    <b-form-group
      label-for="nama_usaha"
      :label-cols="colLabel"
      :feedback="feedback('nama_usaha')"
      description="Nama UIMK (misal: Kue Wijaya, Warung Mpok Leha)"
    >
      <template slot="label">
        Nama Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-form-input
        id="nama_usaha"
        name="nama_usaha"
        required
        placeholder
        v-model="model.nama_usaha"
        :class="{'is-invalid': errors.has('nama_usaha')}"
        v-validate="'required'"
        data-vv-name="nama_usaha"
        data-vv-as="Nama Usaha"
      ></b-form-input>
      <invalid-feedback :error="errors.first('nama_usaha')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="colLabel">
      <template slot="label">
        Jenis Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.jenis_usaha"></b-input>
      <v-select2
        id="jenis_usaha"
        label="nama"
        required
        class="style-chooser p-0 col"
        v-model="model.jenis_usaha"
        :options="dataJenisUsaha"
        :class="{'is-invalid': errors.has('jenis_usaha')}"
        v-validate="'required'"
        data-vv-name="jenis_usaha"
        data-vv-as="Jenis Usaha"
      >
        <template slot="no-options">Pilih Jenis Usaha</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('jenis_usaha')"></invalid-feedback>
    </b-form-group>
    <b-form-group
      label-for="alamat_rumah"
      :label-cols="colLabel"
      :feedback="feedback('alamat_rumah')"
    >
      <b-form-checkbox
        v-if="$app.profil.ktp_jakarta == 1"
        v-model="model.alamat_rumah"
        switch
        size="lg">
        <span class="h5 text-primary">Apakah alamat usaha sama dengan alamat rumah?</span>
      </b-form-checkbox>
    </b-form-group>
    <b-form-group :label-cols="colLabel">
      <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <template slot="label">
        Alamat Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-if="model.alamat_rumah">
          <b-col lg="12" md="12" sm="12">
            <b-card
              bg-variant="primary"
              class="rounded alamat-rumah"
            >
              <b-row>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kabupaten</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kabupaten }}</div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kecamatan</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kecamatan }}</div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kelurahan</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kelurahan }}</div>
                </b-col>
                <b-col lg="12" md="12" sm="12" class="mt-2">
                  <div class="label-small">Alamat Lengkap</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.alamat+', RT .'+profilPeserta.no_rt+', RW.'+profilPeserta.no_rw }}</div>
                </b-col>
              </b-row>
            </b-card>
          </b-col>
        </b-row>
        <div v-else>
          <b-row>
            <b-col lg="6" md="6" sm="12" v-if="false">
              <b-form-group label="Provinsi">
                <b-input class="hide-me" :required="!model.provinsi"></b-input>
                <v-select2
                  id="provinsi"
                  label="nama"
                  required
                  v-model="model.provinsi"
                  :options="dataProvinsi"
                  @search="onSearchProvinsi"
                  @search:focus="startSearchProvinsi"
                  :class="{'is-invalid': errors.has('provinsi')}"
                  v-validate="'required'"
                  data-vv-name="provinsi"
                  data-vv-as="Provinsi"
                >
                  <template slot="spinner">
                    <ve-loading :active="selectProvinsiLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
                  </template>
                  <template slot="no-options">Ketik Nama Provinsi</template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">{{ option.nama }}</div>
                  </template>
                </v-select2>
                <invalid-feedback :error="errors.first('provinsi')"></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="6" md="6" sm="12">
              <b-form-group label="Kabupaten">
                <b-input class="hide-me" :required="!model.kabupaten"></b-input>
                <v-select2
                  id="kabupaten"
                  label="nama"
                  required
                  v-model="model.kabupaten"
                  :options="dataKabupaten"
                  @search="onSearchKabupaten"
                  @search:focus="startSearchKabupaten"
                  :class="{'is-invalid': errors.has('kabupaten')}"
                  v-validate="'required'"
                  data-vv-name="kabupaten"
                  data-vv-as="Kabupaten"
                >
                  <template slot="spinner">
                    <ve-loading :active="selectKabupatenLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
                  </template>
                  <template slot="no-options">Ketik Nama Kabupaten/Kota</template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">{{ option.nama }}</div>
                  </template>
                </v-select2>
                <invalid-feedback :error="errors.first('kabupaten')"></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="6" md="6" sm="12">
              <b-form-group label="Kecamatan">
                <b-input class="hide-me" :required="!model.kecamatan"></b-input>
                <v-select2
                  id="kecamatan"
                  label="nama"
                  required
                  v-model="model.kecamatan"
                  :options="dataKecamatan"
                  @search="onSearchKecamatan"
                  @search:focus="startSearchKecamatan"
                  :class="{'is-invalid': errors.has('kecamatan')}"
                  v-validate="'required'"
                  data-vv-name="kecamatan"
                  data-vv-as="Kecamatan"
                >
                  <template slot="spinner">
                    <ve-loading :active="selectKecamatanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
                  </template>
                  <template slot="no-options">Ketik Nama Kecamatan</template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">{{ option.nama }}</div>
                  </template>
                </v-select2>
                <invalid-feedback :error="errors.first('kecamatan')"></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="6" md="6" sm="12">
              <b-form-group label="Kelurahan">
                <b-input class="hide-me" :required="!model.kelurahan"></b-input>
                <v-select2
                  id="kelurahan"
                  label="nama"
                  required
                  v-model="model.kelurahan"
                  :options="dataKelurahan"
                  @search="onSearchKelurahan"
                  @search:focus="startSearchKelurahan"
                  :class="{'is-invalid': errors.has('kelurahan')}"
                  v-validate="'required'"
                  data-vv-name="kelurahan"
                  data-vv-as="Kelurahan"
                >
                  <template slot="spinner">
                    <ve-loading :active="selectKelurahanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
                  </template>
                  <template slot="no-options">Ketik Nama Kelurahan/Desa</template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">{{ option.nama }}</div>
                  </template>
                </v-select2>
                <invalid-feedback :error="errors.first('kelurahan')"></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="3" md="3" sm="12">
              <b-form-group label="RT">
                <b-form-input
                  required
                  v-model="model.no_rt"
                  min="1"
                  max="99"
                  type="number"
                  :no-wheel="true"
                  v-mask="'##'"
                  :class="{'is-invalid': errors.has('no_rt')}"
                  v-validate="'required'"
                  data-vv-name="no_rt"
                  data-vv-as="RT"
                ></b-form-input>
                <invalid-feedback :error="errors.first('no_rt')"></invalid-feedback>
              </b-form-group>
            </b-col>
            <b-col lg="3" md="3" sm="12">
              <b-form-group label="RW">
                <b-form-input
                  required
                  v-model="model.no_rw"
                  type="number"
                  min="1"
                  max="99"
                  :no-wheel="true"
                  v-mask="'##'"
                  :class="{'is-invalid': errors.has('no_rw')}"
                  v-validate="'required'"
                  data-vv-name="no_rw"
                  data-vv-as="RW"
                ></b-form-input>
                <invalid-feedback :error="errors.first('no_rw')"></invalid-feedback>
              </b-form-group>
            </b-col>
          </b-row>
          <b-form-group description="Di isi nama gedung/tempat, nama jalan, nomor">
            <b-form-textarea
              required
              v-model="model.alamat_usaha"
              placeholder="Alamat Tempat Usaha"
              :class="{'is-invalid': errors.has('alamat_usaha')}"
              v-validate="'required'"
              data-vv-name="alamat_usaha"
              data-vv-as="Alamat Usaha"
            ></b-form-textarea>
            <invalid-feedback :error="errors.first('alamat_usaha')"></invalid-feedback>
          </b-form-group>
        </div>
      </div>
    </b-form-group>
    <b-form-group
      label="Alamat Usaha Online"
      label-for="website"
      :label-cols="colLabel"
      :feedback="feedback('website')"
    >
      <ve-loading :active="loadingReference" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-for="(website, index) in model.websites" :key="index" class="mb-3">
          <b-col cols="12" lg="3">
            <b-form-group
              label="Jenis Usaha Online"
              label-for="jenis_web"
              :feedback="feedback('jenis_web')"
              class="mb-1"
            >
              <v-select2
                id="jenis_web"
                label="nama"
                required
                class="style-chooser p-0 col"
                v-model="website.jenis"
                :options="dataWeb"
              >
                <template slot="no-options">Pilih Jenis Website</template>
                <template slot="option" slot-scope="option">
                  <b-row no-gutters class="item-opt text-left">
                    <b-col lg="2">
                      <img :src="`/assets/ref-icon/${option.code}.png`" alt="" width="24px">
                    </b-col>
                    <b-col lg="10">
                      <div class="d-center pl-2 small">{{ option.nama }}</div>
                    </b-col>
                  </b-row>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <b-row no-gutters class="item-opt-selected text-left selected text-truncate">
                    <b-col lg="2">
                      <img :src="`/assets/ref-icon/${option.code}.png`" alt="" width="24px">
                    </b-col>
                    <b-col lg="10">
                      <div class="d-center pl-4 text-dark">{{ option.nama }}</div>
                    </b-col>
                  </b-row>
                </template>
              </v-select2>
            </b-form-group>
          </b-col>
          <b-col cols="12" lg="3">
            <b-form-group
              label="Nama Toko"
              label-for="nama_alamat_usaha"
              :feedback="feedback('nama_alamat_usaha')"
              class="mb-1"
            >
              <b-form-input
                id="nama_alamat_usaha"
                name="nama_alamat_usaha"
                type="text"
                v-model="website.nama"
                :state="state('nama_alamat_usaha')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>
          <b-col :cols="lebihDariSatu ? 10 : 12" :lg="lebihDariSatu ? 5 : 6">
            <b-form-group
              label="URL Toko"
              label-for="website"
              :feedback="feedback('website')"
              class="mb-1"
            >
              <template v-if="hasPrepend(website) || getPlaceholder(website) == ''">
                <b-form-input
                  id="website"
                  name="website"
                  type="url"
                  v-model="website.url"
                  :placeholder="`Masukkan link ${getPlaceholder(website)} anda`"
                  :state="state('website')"
                  autocomplete="off"
                ></b-form-input>
              </template>
              <template v-else>
                <b-input-group class="mb-2">
                  <b-input-group-prepend is-text>
                    <small>http://{{ getDescription(website) }}/</small>
                  </b-input-group-prepend>
                  <b-form-input
                    id="website"
                    name="website"
                    type="text"
                    v-model="website.url"
                    :state="state('website')"
                    autocomplete="off"
                  ></b-form-input>
                </b-input-group>
              </template>
            </b-form-group>
          </b-col>
          <b-col v-if="lebihDariSatu" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeWebsite(website)">
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge pill variant="success" size="md" @click="addWebsite" class="btn-add-market mt-2">
          <i class="fe fe-plus"></i> Tambah Alamat Usaha Online
        </b-badge>
        <div class="mt-6">
          <div class="info-pengisian-url text-primary">
            <h6 class="mb-1">Contoh :</h6>
            <b-row class="info-web small">
              <b-col lg="2" sm="4" class="small">
                Sosial Media
              </b-col>
              <b-col lg="10" sm="8" class="small">
                URL Toko (http://instagram.com/<b>namatoko</b>)
              </b-col>
              <b-col lg="2" sm="4" class="small">
                Website
              </b-col>
              <b-col lg="10" sm="8" class="small">
                URL Toko (http://website.com)
              </b-col>
              <b-col lg="2" sm="4" class="small">
                E-Commerce
              </b-col>
              <b-col lg="10" sm="8" class="small">
                URL Toko (http://tokopedia.com/<b>namatoko</b>)
              </b-col>
            </b-row>
          </div>
        </div>
      </div>
    </b-form-group>
    <b-form-group
      label="Telepon"
      label-for="ponsel"
      :label-cols="colLabel"
      :feedback="feedback('ponsel')"
      description="Nomor Ponsel diharapkan sama dengan Nomor WA (WhatsApp)"
    >
      <template slot="label">
        Ponsel
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-form-input
        id="ponsel"
        name="ponsel"
        required
        v-model="model.ponsel"
        v-mask="'################'"
        :class="{'is-invalid': errors.has('ponsel')}"
        v-validate="'required'"
        data-vv-name="ponsel"
        data-vv-as="Ponsel"
      ></b-form-input>
      <invalid-feedback :error="errors.first('ponsel')"></invalid-feedback>
    </b-form-group>
    <b-form-group
      label="Email"
      label-for="email"
      :label-cols="colLabel"
      :feedback="feedback('email')"
    >
      <template slot="label">
        Email
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-form-input
        id="email"
        name="email"
        type="email"
        required
        v-model="model.email"
        :class="{'is-invalid': errors.has('email')}"
        v-validate="'required|email'"
        data-vv-name="email"
        data-vv-as="Email"
      ></b-form-input>
      <invalid-feedback :error="errors.first('email')"></invalid-feedback>
    </b-form-group>
    <b-form-group
      label-for="mulai_beroperasi"
      :label-cols="colLabel"
      :feedback="feedback('mulai_beroperasi')"
    >
      <template slot="label">
        Mulai Beroperasi
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.mulai_beroperasi"></b-input>
      <b-input-group>
        <p-datetimepicker
          id="mulai_beroperasi"
          name="mulai_beroperasi"
          :config="configDate"
          class="col-4"
          :required="true"
          v-model="model.mulai_beroperasi"
          :typeable="false"
          :class="{'is-invalid': errors.has('mulai_beroperasi')}"
          v-validate="'required'"
          data-vv-name="mulai_beroperasi"
          data-vv-as="Mulai beroperasi"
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
      <invalid-feedback :error="errors.first('mulai_beroperasi')"></invalid-feedback>
    </b-form-group>
    <b-form-group
      label-for="mulai_beroperasi"
      :label-cols="colLabel"
      :feedback="feedback('mulai_beroperasi')"
      class="mb-5"
    >
      <template slot="label">
        Status Operasional
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-form-radio-group
        id="radio-group-operational"
        v-model="model.operasional_usaha"
        :options="optionsStatusOperasional"
        required
        name="operasional_usaha"
        :class="{'is-invalid': errors.has('operasional_usaha')}"
        v-validate="'required'"
        data-vv-name="operasional_usaha"
        data-vv-as="Status Operasional"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('operasional_usaha')"></invalid-feedback>
    </b-form-group>
    <b-form-group
      label="Geotagging"
      label-for="geotagging"
      :label-cols="colLabel"
      :feedback="feedback('geotagging')"
      v-if="false"
    >
      <b-form-input
        id="geotagging"
        name="geotagging"
        placeholder
        v-model="model.geotagging"
        :state="state('geotagging')"
      ></b-form-input>
    </b-form-group>
    <b-form-group
      :label-cols="colLabel"
    >
      <template slot="label">
        Program yang dibutuhkan
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <ve-loading :active="loadingReference" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
      <b-input class="hide-me" :required="!model.bantuans"></b-input>
      <v-multiselect
        v-model="model.bantuans"
        :options="dataBantuan"
        :multiple="true"
        :close-on-select="true"
        placeholder=""
        track-by="nama"
        label="nama"
        :class="{'is-invalid': errors.has('bantuans')}"
        v-validate="'required'"
        data-vv-name="bantuans"
        data-vv-as="Program yang dibutuhkan"
      >
        <template slot="noResult">Data tidak ditemukan</template>
      </v-multiselect>
      <invalid-feedback :error="errors.first('mulai_beroperasi')"></invalid-feedback>
    </b-form-group>
    <b-form-group
      label-for="bantuan_desc"
      :label-cols="colLabel"
      :feedback="feedback('bantuan_desc')"
      description="Keterangan untuk jenis bantuan yang dibutuhkan"
    >
      <b-form-textarea
        id="bantuan_desc"
        name="bantuan_desc"
        placeholder
        v-model="model.bantuan_desc"
        :state="state('bantuan_desc')"
        v-validate="'required|max:4000'"
        data-vv-name="bantuan_desc"
        data-vv-as="Keterangan"
        :class="{'is-invalid': errors.has('bantuan_desc')}"
      ></b-form-textarea>
      <div v-show="errors.has('bantuan_desc')" class="invalid-feedback" v-cloak>{{ errors.first('bantuan_desc') }}</div>
    </b-form-group>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormProfilUsaha',
  mixins: [form],
  inject: ["getParentValidator"],
  props: {
    peserta: {
      type: String,
      default: null
    },
    id: {
      type: String,
      default: null
    },
    colLabel: {
      type: [Number, String],
      default: 3
    },
    model: {
      type: Object,
      default: () => {}
    },
    profilPeserta: {
      type: Object,
      default: () => {}
    },
  },
  data() {
    return {
      loading: false,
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
      ]
    }
  },
  computed: {
    lebihDariSatu() {
      if(this.model.websites.length > 1) return true
      return false
    }
  },
  watch: {
    'model.provinsi': function() {
      if(!this.model.provinsi) {
        this.model.kabupaten = null
      }
    },
    'model.kabupaten': function() {
      if(!this.model.kabupaten) {
        this.model.kecamatan = null
      }
    },
    'model.kecamatan': function() {
      if(!this.model.kecamatan) {
        this.model.kelurahan = null
      }
    },
    'model.alamat_rumah': function() {
      if(this.model.alamat_rumah) {
        this.fetchDataPeserta()
      }
      else {
        this.clearAlamat()
      }
    },
  },
  async created() {
    this.model.peserta_id = this.peserta
    this.$validator = this.getParentValidator
    await this.loadAllReference()
    await this.fetchDataPeserta()
    if (this.$app.profil.ktp_jakarta) {
      this.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    } else {
      this.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    }
    if(!this.isNew) {
      if(this.model.websites.length == 0) {
        this.model.websites = [{ id: null, jenis: null, nama: null, url: null}]
      }
    }
  },
  methods: {
    removeWebsite(item) {
      let index = this.model.websites.indexOf(item)
      this.model.websites.splice(index, 1);
    },
    addWebsite() {
      this.model.websites.push({ jenis: null, nama: null, url: null });
    },
    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if(!isValid) return false

      this.loading = true
      this.$emit('loading', true)
      this.model.bantuan = _.map(this.model.bantuans, 'id').join(',')

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.peserta-profil-usaha.store')
        : this.$app.route('admin.peserta-profil-usaha.update',{
          id: this.id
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
      await this.getJenisUsaha()
      await this.getGeneralReferensi()
    },
    async clearAlamat() {
      this.model.alamat_usaha= null
      this.model.kelurahan= null
      this.model.kabupaten= null
      this.model.kecamatan= null
      this.model.no_rt= null
      this.model.no_rw= null
      this.model.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    },
    async getGeneralReferensi() {
      this.loadingReference = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search_multi`, {jenis:'1,2'})
        )
        this.dataWeb = _.filter(data.items, { 'jenis_referensi': 1 })
        this.dataBantuan = _.filter(data.items, { 'jenis_referensi': 2 })

        this.loadingReference = false
        return data.items
      } catch (error) {
        this.$app.error(error)
        this.loadingReference = false
      }
    },
    async getJenisUsaha() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.get-jenis-usaha`)
        )
        this.dataJenisUsaha = data.items

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async fetchDataPeserta() {
      this.loadingAlamat = true
      let peserta = this.$app.user.is_peserta ? this.$app.user.profil.slug_path : this.peserta
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.peserta.show`, {
            id: peserta
          })
        )
        Object.keys(data).forEach(key => {
          if (key in this.profilPeserta) {
            this.profilPeserta[key] = data[key]
          }
        })
      } catch (error) {
        this.$app.error(error)
      }

      this.loadingAlamat = false
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.peserta-profil-usaha.show`, {
              id: this.id
            })
          )

          Object.keys(data).forEach(key => {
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
        .then(res => {
          vm.dataProvinsi = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataProvinsi = data
        })
        .catch(error => {})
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
          vm.$app.route('admin.kabupaten.search_all', { q: search, prov: prov })
        )
        .then(res => {
          vm.dataKabupaten = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKabupaten = data
        })
        .catch(error => {})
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
        .get(
          vm.$app.route('admin.kecamatan.search_all', { q: search, kab: kab })
        )
        .then(res => {
          vm.dataKecamatan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKecamatan = data
        })
        .catch(error => {})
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
        .get(
          vm.$app.route('admin.kelurahan.search_all', { q: search, kec: kec })
        )
        .then(res => {
          vm.dataKelurahan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataKelurahan = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.selectKelurahanLoading = false
        })
    }, 850),
    startSearchKelurahan() {
      this.onSearchKelurahan('', () => {})
    },
    getPlaceholder(selected) {
      if(selected.jenis) {
        return selected.jenis.nama.toLowerCase()
      }
      return ''
    },
    getDescription(selected) {
      if(selected.jenis) {
        return selected.jenis.description.toLowerCase()
      }
      return 'url.com'
    },
    hasPrepend(selected) {
      let type = ['ecommerce', 'socialmedia', 'website']
      if(selected.jenis) {
        return type.includes(selected.jenis.code.toLowerCase()) ? true : false
      }
      return true
    }
  }
}
</script>

<style>

</style>
