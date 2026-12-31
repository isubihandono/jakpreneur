<template>
  <div id="formDaftarSeleksi" class="row no-padding">
    <div class="col-sm-8 background-light">
      <div class="p-40 p-xs-20">
        <h3>Registrasi Partisipan Seleksi Pendamping</h3>
        <b-form
          @submit.prevent="save"
          :novalidate="true"
          class="form-grey-fields"
        >
          <b-form-group
            v-if="false"
            label="Jenis KTP"
            label-for="ktp_jakarta"
            label-cols="4"
            label-cols-lg="3"
          >
            <!-- ditutup dulu sementara sampe jelas aturanya -->
            <b-form-radio-group
              id="ktp_jakarta"
              v-model="model.ktp_jakarta"
              name="ktp_jakarta"
            >
              <b-form-radio :value="true">KTP DKI Jakarta</b-form-radio>
              <b-form-radio :value="false">KTP Luar DKI Jakarta</b-form-radio>
            </b-form-radio-group>
          </b-form-group>
          <hr />

          <b-row>
            <b-col cols="6">
              <b-form-group id="field1" label="Masukan NIK" label-for="nik">
                <b-form-input
                  v-validate="'required|numeric|nikNotExist'"
                  data-vv-name="nik"
                  data-vv-as="Nomor Induk Kependudukan"
                  data-vv-delay="600"
                  id="nik"
                  v-mask="'################'"
                  v-model.trim="model.nik"
                  :class="{'is-invalid': errors.has('nik')}"
                  required
                ></b-form-input>
                <div
                  v-show="errors.has('nik')"
                  class="invalid-feedback"
                  v-cloak
                >{{ errors.first('nik') }}</div>
              </b-form-group>
            </b-col>
            <b-col cols="6">
              <b-form-group id="field2" label="No Kartu Keluarga" label-for="kk">
                <b-form-input
                  v-validate="'required|numeric'"
                  data-vv-name="kk"
                  data-vv-as="Nomor Kartu Keluarga"
                  id="kk"
                  v-mask="'################'"
                  v-model.trim="model.kk"
                  :class="{'is-invalid': errors.has('kk')}"
                  required
                ></b-form-input>
                <div v-show="errors.has('kk')" class="invalid-feedback" v-cloak>{{ errors.first('kk') }}</div>
              </b-form-group>
            </b-col>
            <b-col cols="6">
              <b-form-group
                id="field3"
                label="Email"
                label-for="email"
                description="Untuk menerima notifikasi, password, dan status."
              >
                <b-form-input
                  id="email"
                  type="email"
                  v-model="model.email"
                  v-validate="'required|email|emailIsExist'"
                  name="email"
                  data-vv-name="email"
                  data-vv-as="Email"
                  data-vv-delay="850"
                  :class="{'is-invalid': errors.has('email')}"
                  required
                ></b-form-input>
                <div
                  v-show="errors.has('email')"
                  class="invalid-feedback"
                  v-cloak
                >{{ errors.first('email') }}</div>
              </b-form-group>
            </b-col>
            <b-col cols="6">
              <b-form-group id="field4" label="Nomor Handphone" label-for="ponsel">
                <b-form-input
                  id="ponsel"
                  type="text"
                  min="0"
                  maxlength="13"
                  v-model="model.ponsel"
                  v-validate="'required|numeric|validPhone'"
                  name="ponsel"
                  data-vv-name="ponsel"
                  data-vv-as="Ponsel"
                  data-vv-delay="850"
                  :class="{'is-invalid': errors.has('ponsel')}"
                  required
                ></b-form-input>
                <div
                  v-show="errors.has('ponsel')"
                  class="invalid-feedback"
                  v-cloak
                >{{ errors.first('ponsel') }}</div>
              </b-form-group>
            </b-col>
          </b-row>

          <b-form-group>
            <vue-recaptcha
              v-if="showRecaptcha"
              ref="recaptcha"
              @verify="onVerify"
              @expired="onExpired"
              :sitekey="sitekey"
            ></vue-recaptcha>
          </b-form-group>
          <div>
            <h4 class="text-left">
              <i class="fe fe-credit-card mr-1"></i>Harus diisi sesuai data di
              KTP/Kartu Keluarga
            </h4>

            <b-form-group
              label="Nama Lengkap"
              label-class="mt-4 font-weight-bold"
              label-for="nama"
            >
              <b-form-input
                id="nama"
                v-model="model.nama"
                v-validate="'required'"
                name="nama"
                data-vv-name="nama"
                data-vv-as="Nama Lengkap"
                class="text-uppercase"
                :class="`${
                  errors.has('nama') ? 'is-invalid' : ''
                }`"
              >
              </b-form-input>
              <div
                v-show="errors.has('nama')"
                class="invalid-feedback"
                v-cloak
              >
                {{ errors.first('nama') }}
              </div>
            </b-form-group>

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

              <b-col sm="12" xl="6">
                <b-form-group
                  label="Tanggal Lahir"
                  label-class="font-weight-bold"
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
                    :open-date="onOpenDate()"
                  >
                  </v-datepicker>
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

              <b-col sm="12" xl="12">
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
                    v-validate="'required'"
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
                    v-mask="'##'"
                    v-validate="'required'"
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
                    disabled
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

              <b-col sm="12" xl="6">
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
                      <div class="d-center">{{ option.nama }}</div>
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
          <b-form-group class="text-left">
            <b-form-checkbox
              id="checkbox-1"
              v-model="accepted"
              name="checkbox-1"
              :value="true"
              :unchecked-value="false"
            >
              <strong
                >Saya dengan ini menyatakan untuk mengikuti seleksi pendamping
                kewirausahaan Pemprov DKI Jakarta sesuai ketentuan dan prosedur yang
                berlaku.</strong
              >
            </b-form-checkbox>
          </b-form-group>
          <b-form-group class="text-left">
            <em>Catatan:</em>
            <span
              >Segera upload/perbarui dokumen pendukung melalui menu 'Dokumen
              Saya' agar bisa dinyatakan telah melengkapi berkas
              pendaftaran.</span
            >
          </b-form-group>
          <hr />
          <b-form-group class="text-right">
            <b-button
              type="submit"
              variant="success"
              class="btn-rounded btn-sm"
              :disabled="!accepted"
              >DAFTAR</b-button
            >
          </b-form-group>
        </b-form>
      </div>
    </div>
    <div
      class="text-left text-white col-sm-4 hidden-xs no-padding p-40 p-t-60 p-xs-20 jakpreneur-bg"
    >
      <h3 class="m-b-20 m-t-40 text-white">Sudah mempunyai akun Jakpreneur?</h3>
      <router-link :to="{ name: 'rekrutmen_login', query: { redirect: redirectTo }}" class="btn btn-rounded btn-sm btn-orange"
        >Masuk</router-link>
      <div>
        <h4 class="m-t-40 text-white">Lupa password?</h4>
        <b-button
          variant="danger"
          class="btn btn-rounded btn-sm btn-orange"
          pill
          @click="showResetPassword = !showResetPassword"
        >Reset Password</b-button>
      </div>
    </div>
    <b-modal
      id="modal-reset"
      size="lg"
      centered
      hide-footer
      no-close-on-backdrop
      title="Reset Password"
      v-model="showResetPassword"
    >
      <div>
        <reset-password-form :nik="model.nik" :kk="model.kk" :sid="sid"></reset-password-form>
      </div>
    </b-modal>
  </div>
</template>

<script>
import VueRecaptcha from 'vue-recaptcha'
import { Validator } from 'vee-validate'
import DatePicker from 'vuejs-datepicker'
import moment from 'moment'
import { id } from 'vuejs-datepicker/dist/locale'
import PhoneNumber from 'awesome-phonenumber'

export default {
  name: 'MendaftarSeleksiPendamping',
  props: ['sid'], //seleksi id
  data() {
    let vm = this
    return {
      id:id,
      configDate: {
        wrap: true,
        dateFormat: 'd-m-Y',
        enableTime: false
      },
      accepted: false,
      showResetPassword: false,
      model: {
        nik: null,
        kk: null,
        email: null,
        ponsel: null,
        partisipan_seleksi: true,
        // 'g-recaptcha-response': null
        ktp_jakarta: true, //true jika memiliki ktp jakarta, false jika bukan ktp jakarta
        nama: null,
        alamat: null,
        jenis_kelamin: 1,
        tempat_lahir: null,
        tgl_lahir: null,
        agama: null,
        status_kawin: null,
        status_keluarga: null,
        pendidikan: null,
        pekerjaan: null,
        kewarganegaraan: 'wni',
        no_rt: null,
        no_rw: null,
        kelurahan: null,
        kecamatan: null,
        kabupaten: null,
        provinsi: null,
        kode_pos: null,
        data: null
      },
      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],
      agama: [
        { value: 'Islam', text: 'Islam' },
        { value: 'Kristen Protestan', text: 'Kristen Protestan' },
        { value: 'Katolik', text: 'Katolik' },
        { value: 'Hindu', text: 'Hindu' },
        { value: 'Buddha', text: 'Buddha' },
        { value: 'Kong Hu Cu', text: 'Kong Hu Cu' }
      ],
      perkawinan: [
        { value: 'Belum Kawin', text: 'Belum Kawin' },
        { value: 'Kawin', text: 'Kawin' },
        { value: 'Cerai Hidup', text: 'Cerai Hidup' },
        { value: 'Cerai Mati', text: 'Cerai Mati' }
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
        { value: 'Lainnya', text: 'Lainnya' }
      ],
      pendidikan: [
        { value: 'Tidak/Belum Sekolah', text: 'Tidak/Belum Sekolah' },
        { value: 'Tidak Tamat SD/Sederajat', text: 'Tidak Tamat SD/Sederajat' },
        { value: 'Tamat SD/Sederajat', text: 'Tamat SD/Sederajat' },
        { value: 'SLTP/Sederajat', text: 'SLTP/Sederajat' },
        { value: 'SLTA/Sederajat', text: 'SLTA/Sederajat' },
        { value: 'Diploma I/II', text: 'Diploma I/II' },
        {
          value: 'Akademi/Diploma III/Sarjana Muda',
          text: 'Akademi/Diploma III/Sarjana Muda'
        },
        { value: 'Diploma IV/Strata I', text: 'Diploma IV/Strata I' },
        { value: 'Strata II', text: 'Strata II' },
        { value: 'Strata III', text: 'Strata III' }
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
      registering: false,
      showRecaptcha: false,
      captchaOk: false,
      sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR'
    }
  },
  created() {
    let vm = this

    this.model.provinsi = {id:31, nama:'DKI JAKARTA'}
    const isExist = value => {
      //call api check email if exist
      return this.$http
        .post(this.$app.route('api.registrasi.check_nik_recruitment'), {
          nik: vm.model.nik
        })
        .then(response => {
          return response.data
        })
    }

    const isEmailExist = value => {
      //call api check email if exist
      return this.$http
        .post(this.$app.route('api.registrasi.check-email'), {
          email: value
        })
        .then(response => {
          return response.data
        })
    }

    Validator.localize('id')
    Validator.extend(
      'nikNotExist',
      {
        validate: isExist,
        getMessage: (field, params, data) =>
          (data && data.message) || 'Something went wrong on validation'
      },
      {
        immediate: false
      }
    )

    this.$validator.extend(
      'emailIsExist',
      {
        validate: isEmailExist,
        getMessage: (field, params, data) =>
          (data && data.message) || 'Something went wrong on validation'
      },
      {
        immediate: false
      }
    )

    this.$validator.extend(
      'validPhone',
      {
        validate (value) {
          return new Promise(resolve => {
            let phone = new PhoneNumber(value, 'ID');
            resolve({ valid: phone.isValid() })
          }).then(result => {
            if(result.valid) {
              return vm.$http
                .post(vm.$app.route('api.registrasi.check-phone'), {
                  ponsel: value
                })
                .then(response => {
                  return response.data
                })
            }
            else {
              return result
            }
          })
        },
        getMessage: (field, params, data = null) => (data && data.message) || 'Nomor '+field+' tidak valid'
      },
      {
        immediate: false
      }
    )
  },
  components: {
    'vue-recaptcha': VueRecaptcha,
    'v-datepicker': DatePicker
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
  },
  computed: {
    redirectTo: function() {
      return 'rekrutmen-seleksi/mendaftar/'+this.sid
    }
  },
  methods: {
    onOpenDate() {
      let vm = this
      return new Date(
        moment(vm.$app.current_date)
          .subtract(vm.$app.age_limit, 'years')
          .format('YYYY-MM-DD')
      )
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
    async isKtpDki() {
      let vm = this
      let this_page = window.location.pathname.split('/').pop()
      //call api check email if exist
      let { data } = await this.$http.post(
        this.$app.route('api.registrasi.check-nik-dki'),
        vm.model
      )

      if (data && data.valid) {
        this.model.data = data.data.data
        return {valid: data.valid, match: data.match, message:data.data.message}
      }
      else if (data && !data.valid && data.match) {
        this.model.data = data.data.data
        return {valid: data.valid, match: data.match, message:data.data.message}
      }
      return false
    },
    async save(e) {
      e.preventDefault()
      let vm = this
      vm.model.tgl_lahir = vm.model.tgl_lahir ? moment(vm.model.tgl_lahir).format('DD-MMM-YYYY') : vm.model.tgl_lahir

      this.registering = true
      this.$emit('onRegister', true)
      //validate data
      let isValid = await this.$validator.validateAll()
      if (!isValid) {
        this.registering = false
        this.$emit('onRegister', false)
        this.$app.alert.error(
          'Isian belum bisa diproses! Silahkan perbaiki lagi.'
        )
        return
      }

      // check apakah showRecaptcha
      // jika ya maka verifikasi captcha harus oke baru bisa login
      if (this.showRecaptcha && !this.captchaOk) {
        this.registering = false
        this.$emit('onRegister', false)
        this.$app.alert.error('Recapcha tidak valid! Silahkan perbaiki lagi.')
        return
      }

      //jika pilih ktp dki maka di cek dulu kebenrarnnya
      // if(this.$app.validate_data) { enable/disable cek WS kemendagri via env
        let checkNik = await this.isKtpDki()
        this.loading = false
        if(checkNik.valid === 'error') {
          this.registering = false
          this.$emit('onRegister', false)
          this.$app.swal({
            title: 'Error',
            type: 'error',
            html: checkNik.message,
          })
          return false
        }
      // }

      let { data } = await this.$http
        .post(
          this.$app.route('api.registrasi.seleksi_pendamping', {
            seleksi: this.sid
          }),
          this.model
        )
        .catch(error => {
          this.registering = false
          if (error.response && error.response.status === 422) {
            //validation failed
            vm.$app.error(
              'Ada isian yang harus diperbaiki! ' + error.response.message
            )
          } else if (error.response.status === 419) {
            vm.$app.error(
              'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
            )
          } else {
            vm.$app.error(error)
          }
        })
        .finally(() => {
          this.registering = false
          vm.$emit('onRegister', false)
          this.resetRecaptcha()
        })

      //cek dulu apa responya register success atau yg lainnya
      if (data && data.status == 'success') {
        this.$app.swal({
            title: data.message,
            html: 'Silahkan cek email anda di <strong>Kotak Masuk/Inbox</strong> atau pada folder <strong>Spam</strong> untuk mendapatkan <strong>Username</strong> dan <strong>Password</strong>.<br><br><i>Jika Anda tidak mendapatkan email balasan, silahkan hubungi kontak bantuan.</i>',
            width: 500,
            imageUrl: '/assets/jakpreneur/illustration/new-mail.svg',
            imageWidth: 175,
            showCloseButton: false,
            showCancelButton: false,
            confirmButtonText: 'Tutup',
            confirmButtonColor: '#8dc659',
          })
        vm.$router.push('/')
        return
      }

      vm.$app.swal(data.message)
    },
    onVerify: function(response) {
      this.captchaOk = true
      this.model['g-recaptcha-response'] = response
    },
    onExpired: function() {
      this.model['g-recaptcha-response'] = null
    },
    resetRecaptcha() {
      if (this.showRecaptcha && this.captchaOk) {
        this.$refs.recaptcha.reset() // Direct call reset method
        this.model['g-recaptcha-response'] = null
        this.captchaOk = false
      }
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
        .get(vm.$app.route('api.provinsi.search_all', { q: search }))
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
  }
}
</script>

<style lang="scss">
#formDaftarSeleksi {
  border-radius: 15px !important;
  overflow: hidden;

  .form-row.form-group label {
    color: #444;
    cursor: pointer;
    display: inline-block;
    margin-top: 0;
    margin-bottom: 4px;
    text-transform: uppercase;
    font-size: 13px;
  }
  .col-form-label {
    padding-top: 0;
    padding-bottom: calc(0.375rem + 1px);
    margin-bottom: 0;
    font-size: inherit;
    line-height: 1.5;
  }
}
a.btn-orange {
  background-color: #ff6600;
  border: 2px solid white;
  color: #ffffff;
}


@media (min-width: 1200px) {
  .daftar {
    .container {
      max-width: 1140px !important;
    }
  }
}
</style>
