<template>
  <div id="formDaftar" class="row no-padding bb-radius">
    <div class="col-sm-8 background-light bb-radius-left">
      <div class="wrapper p-40 p-t-40 p-xs-20">
        <h3 class="mb-3">Registrasi</h3>
        <!-- <b-form @submit.prevent="save" :novalidate="true" class="form-grey-fields"> -->
        <b-form @submit.prevent="onSubmit" class="form-grey-fields" :novalidate="true">
          <template>
            <b-row>
                <b-col cols="6">
                    <b-form-group
                label="Apakah anda Penyandang Disabilitas?"
                label-for="disabilitas"
              >
                <b-form-radio-group
                  id="disabilitas"
                  v-model="model.disabilitas"
                  name="disabilitas"
                >
                  <b-form-radio value="1">Ya</b-form-radio>
                  <b-form-radio value="2">Tidak</b-form-radio>
                </b-form-radio-group>
              </b-form-group>
                </b-col>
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
                  description=""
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
                <b-form-group
                  id="field3"
                  label="Passsword"
                  label-for="Password"
                >
                  <b-form-input
                    id="password"
                    type="password"
                    v-model="model.password"
                    name="password"
                    data-vv-name="password"
                    data-vv-as="password"
                    data-vv-delay="850"
                    :class="{'is-invalid': errors.has('password')}"
                    required
                  ></b-form-input>
                  <div
                    v-show="errors.has('password')"
                    class="invalid-feedback"
                    v-cloak
                  >{{ errors.first('password') }}</div>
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
              <hr>
              <h4 class="mt-4">
                <i class="fe fe-credit-card mr-1"></i>Harus diisi sesuai data di KTP/Kartu Keluarga
              </h4>
              <b-form-group
                label="Nama Lengkap"
                label-for="nama"
              >
                <b-form-input
                  id="nama"
                  type="text"
                  v-model="model.nama"
                  v-validate="'required'"
                  name="nama"
                  data-vv-name="nama"
                  data-vv-as="Nama Lengkap"
                  :class="{'is-invalid': errors.has('nama')}"
                  required
                ></b-form-input>
                <div
                  v-show="errors.has('nama')"
                  class="invalid-feedback"
                  v-cloak
                >{{ errors.first('nama') }}</div>
              </b-form-group>
              <b-form-group
                label="Jenis Kelamin"
                label-for="jenis_kelamin"
              >
                <b-form-radio-group
                  id="jenis_kelamin"
                  v-model="model.jenis_kelamin"
                  name="jenis_kelamin"
                >
                  <b-form-radio value="1">Laki-laki</b-form-radio>
                  <b-form-radio value="2">Perempuan</b-form-radio>
                </b-form-radio-group>
              </b-form-group>
              <b-row>
                <b-col cols="6">
                  <b-form-group
                    label="Tempat Lahir"
                    label-for="tempat_lahir"
                  >
                    <b-form-input
                      id="tempat_lahir"
                      type="text"
                      v-model="model.tempat_lahir"
                      :class="{'is-invalid': errors.has('tempat_lahir')}"
                      v-validate="'required'"
                      name="tempat_lahir"
                      data-vv-name="tempat_lahir"
                      data-vv-as="Tempat Lahir"
                    ></b-form-input>
                    <div
                      v-show="errors.has('tempat_lahir')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('tempat_lahir') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group
                    label="Tanggal Lahir"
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
                    ></v-datepicker>
                    <div
                      v-show="errors.has('tgl_lahir')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('tgl_lahir') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group
                    label="Agama/Kepercayaan"
                    label-for="agama"
                  >
                    <v-select2
                      id="agama"
                      label="text"
                      :class="`form-control ${errors.has('agama') ? 'is-invalid' : ''}`"
                      required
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
                    <div
                      v-show="errors.has('agama')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('agama') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group
                    label="Status Perkawinan"
                    label-for="status_kawin"
                  >
                    <v-select2
                      id="status_kawin"
                      label="text"
                      :class="`form-control ${errors.has('status_kawin') ? 'is-invalid' : ''}`"
                      required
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
                    >{{ errors.first('status_kawin') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group
                    label="Status Hubungan dlm Keluarga"
                    label-for="status_keluarga"
                  >
                    <v-select2
                      id="status_keluarga"
                      label="text"
                      :class="`form-control ${errors.has('status_keluarga') ? 'is-invalid' : ''}`"
                      required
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
                    >{{ errors.first('status_keluarga') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group
                    label="Pendidikan Terakhir"
                    label-for="pendidikan"
                  >
                    <v-select2
                      id="pendidikan"
                      label="text"
                      :class="`form-control ${errors.has('pendidikan') ? 'is-invalid' : ''}`"
                      required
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
                    >{{ errors.first('pendidikan') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="12">
                  <b-form-group label="Pekerjaan" label-for="pekerjaan">
                    <b-input class="hide-me" :required="!model.pekerjaan"></b-input>
                    <v-select2
                      id="pekerjaan"
                      label="nama"
                      :class="`form-control ${errors.has('pekerjaan') ? 'is-invalid' : ''}`"
                      required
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
                        <ve-loading :active="selectPekerjaanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="36"></ve-loading>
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
                    >{{ errors.first('pekerjaan') }}</div>
                  </b-form-group>
                </b-col>
              </b-row>
              <b-form-group label="Alamat" label-for="alamat">
                <b-form-input
                  id="alamat"
                  type="text"
                  v-model="model.alamat"
                  v-validate="'required'"
                  name="alamat"
                  data-vv-name="alamat"
                  data-vv-as="Alamat"
                  :class="{'is-invalid': errors.has('alamat')}"
                  required
                ></b-form-input>
                <div
                  v-show="errors.has('alamat')"
                  class="invalid-feedback"
                  v-cloak
                >{{ errors.first('alamat') }}</div>
              </b-form-group>
              <b-row>
                <b-col cols="6">
                  <b-form-group label="No. RT" label-for="no_rt">
                    <b-form-input
                      id="no_rt"
                      type="text"
                      v-model="model.no_rt"
                      v-mask="'##'"
                      name="no_rt"
                      data-vv-name="no_rt"
                      data-vv-as="No RT"
                      required
                      :class="{'is-invalid': errors.has('no_rt')}"
                    ></b-form-input>
                    <div
                      v-show="errors.has('no_rt')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('no_rt') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group label="No. RW" label-for="no_rw">
                    <b-form-input
                      id="no_rw"
                      type="text"
                      v-model="model.no_rw"
                      v-mask="'##'"
                      name="no_rw"
                      data-vv-name="no_rw"
                      data-vv-as="No RW"
                      required
                      :class="{'is-invalid': errors.has('no_rw')}"
                    ></b-form-input>
                    <div
                      v-show="errors.has('no_rw')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('no_rw') }}</div>
                  </b-form-group>
                </b-col>
              </b-row>

              <b-row>
                <b-col cols="6">
                  <b-form-group label="Provinsi" label-for="provinsi">
                    <b-input class="hide-me" :required="!model.provinsi"></b-input>
                    <v-select2
                      id="provinsi"
                      label="nama"
                      :class="`form-control ${errors.has('provinsi') ? 'is-invalid' : ''}`"
                      required
                      v-validate="'required'"
                      name="provinsi"
                      data-vv-name="provinsi"
                      data-vv-as="Provinsi"
                      v-model="model.provinsi"
                      :options="dataProvinsi"
                      @search="onSearchProvinsi"
                      @search:focus="startSearchProvinsi"
                      transition="none"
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
                    <div
                      v-show="errors.has('provinsi')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('provinsi') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group
                    label="Kabupaten/Kota"
                    label-for="kabupaten"
                  >
                    <b-input class="hide-me" :required="!model.kabupaten"></b-input>
                    <v-select2
                      id="kabupaten"
                      label="nama"
                      :class="`form-control ${errors.has('kabupaten') ? 'is-invalid' : ''}`"
                      required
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
                    <div
                      v-show="errors.has('kabupaten')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('kabupaten') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group label="Kecamatan" label-for="kecamatan">
                    <b-input class="hide-me" :required="!model.kecamatan"></b-input>
                    <v-select2
                      id="kecamatan"
                      label="nama"
                      :class="`form-control ${errors.has('kecamatan') ? 'is-invalid' : ''}`"
                      required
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
                    <div
                      v-show="errors.has('kecamatan')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('kecamatan') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group label="Kelurahan" label-for="kelurahan">
                    <b-input class="hide-me" :required="!model.kelurahan"></b-input>
                    <v-select2
                      id="kelurahan"
                      label="nama"
                      :class="`form-control ${errors.has('kelurahan') ? 'is-invalid' : ''}`"
                      required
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
                    <div
                      v-show="errors.has('kelurahan')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('kelurahan') }}</div>
                  </b-form-group>
                </b-col>
                <b-col cols="6">
                  <b-form-group label="Kode Pos" label-for="kode_pos">
                    <b-form-input
                      id="kode_pos"
                      type="text"
                      v-model="model.kode_pos"
                      v-mask="'#####'"
                      v-validate="'required'"
                      name="kode_pos"
                      data-vv-name="kode_pos"
                      data-vv-as="Kode Pos"
                      :class="{'is-invalid': errors.has('kode_pos')}"
                    ></b-form-input>
                    <div
                      v-show="errors.has('kode_pos')"
                      class="error-feedback"
                      v-cloak
                    >{{ errors.first('kode_pos') }}</div>
                  </b-form-group>
                </b-col>
              </b-row>

              <template v-if="!isDki">
                <hr>
                <h4 class="mt-4 mb-2">
                  <i class="fe fe-file-text mr-1"></i>Dokumen yang harus di Unggah
                </h4>
                <b-form-group
                  label="Upload KTP **"
                  label-for="upload_ktp"
                >
                  <b-form-file
                    id="upload_ktp"
                    name="upload_ktp"
                    ref="uploadKtpInput"
                    accept="application/pdf, image/jpeg, image/png, image/gif"
                    placeholder="Foto atau File PDF"
                    v-model="model.upload_ktp"
                    v-validate="'required|size:1024'"
                    data-vv-name="upload_ktp"
                    data-vv-as="KTP"
                    required
                    :class="{'is-invalid': errors.has('upload_ktp')}"
                  ></b-form-file>
                  <div
                    v-show="errors.has('upload_ktp')"
                    class="error-feedback"
                    v-cloak
                  >{{ errors.first('upload_ktp') }}</div>
                </b-form-group>
                <b-form-group
                  label="Upload KK **"
                  label-for="upload_kk"
                >
                  <b-form-file
                    id="upload_kk"
                    name="upload_kk"
                    ref="uploadKkInput"
                    accept="application/pdf, image/jpeg, image/png, image/gif"
                    placeholder="Foto atau File PDF"
                    v-model="model.upload_kk"
                    v-validate="'required|size:1024'"
                    data-vv-name="upload_kk"
                    data-vv-as="Kartu Keluarga"
                    required
                    :class="{'is-invalid': errors.has('upload_kk')}"
                  ></b-form-file>
                  <div
                    v-show="errors.has('upload_kk')"
                    class="error-feedback"
                    v-cloak
                  >{{ errors.first('upload_kk') }}</div>
                </b-form-group>
                <b-form-group
                  label="Upload Domisili **"
                  label-for="upload_domisili"
                >
                  <b-form-file
                    id="upload_domisili"
                    name="upload_domisili"
                    ref="uploadDomisiliInput"
                    accept="application/pdf, image/jpeg, image/png, image/gif"
                    placeholder="Foto atau File PDF"
                    v-model="model.upload_domisili"
                    v-validate="{required:true,size:1024}"
                    data-vv-name="upload_domisili"
                    data-vv-as="Surat Keterangan Domisili"
                    required
                    :class="{'is-invalid': errors.has('upload_domisili')}"
                  ></b-form-file>
                  <div
                    v-show="errors.has('upload_domisili')"
                    class="error-feedback"
                  >{{ errors.first('upload_domisili') }}</div>
                </b-form-group>

                <div class="info-file-upload">
                  ** Masing-masing file yang diperbolehkan hanya PDF dan gambar dengan ukuran maksimum 1MB.
                </div>
              </template>

              <template v-if="!isDki">
                <hr>
                <h4 class="mt-4 mb-2">
                  <i class="fe fe-book-open mr-1"></i>SKPD yang anda minati
                </h4>
                <b-form-group
                  label-for="skpd_id"
                >
                  <div v-if="dipilihSkpd">
                    <b-card class="skpd-selected">
                      <div class="info-skpd">
                        <p class="label-skpd">
                          <span v-text="skpd.nama"></span>
                        </p>
                        <span
                          class="more-detail"
                          v-b-toggle.collapse-1
                        >
                          <i class="fe fe-chevrons-right mr-1"></i>
                          Informasi Detil Tentang SKPD
                        </span>
                      </div>
                      <b-collapse
                        id="collapse-1"
                        class="mt-2 detail-skpd"
                      >
                        <div class="p-2">
                          <h5 class="mb-0">
                            <i class="fe fe-map-pin mr-1"></i>Lokasi
                          </h5>
                          <p>
                            <span v-if="skpd.alamat" v-text="skpd.alamat"></span>
                            <template v-else>
                              -
                            </template>
                          </p>
                          <h5 class="mb-0">
                            <i class="fe fe-align-justify mr-1"></i>
                            Deskripsi SKPD
                          </h5>
                          <p>
                            <span v-html="skpd.description"></span>
                          </p>
                          <h5 class="mb-0">
                            <i class="fe fe-book mr-1"></i>Program yang di jalankan
                          </h5>
                          <p class="mb-0">
                            <span v-html="skpd.program"></span>
                          </p>
                        </div>
                      </b-collapse>
                    </b-card>
                  </div>

                  <div class="mt-1">
                    <b-input
                      class="hide-me"
                      v-model="model.skpd_id"
                      :required="!model.ktp_jakarta"
                      v-validate="'required'"
                      data-vv-name="skpd_id"
                      data-vv-as="SKPD"
                      :class="{'is-invalid': errors.has('skpd_id')}"
                    ></b-input>
                    <div
                      v-show="errors.has('skpd_id')"
                      class="invalid-feedback"
                      v-cloak
                    >{{ errors.first('skpd_id') }}</div>
                    <b-button
                      size="sm"
                      v-b-modal.modal-skpd-pendaftaran
                      class="choose-skpd ripple"
                      id="btnPilihSkpd"
                      ref="btnPilihSkpd">
                      <i class="fe fe-check-circle ml-2"></i>
                      Pilih SKPD
                    </b-button>
                    <b-modal
                      id="modal-skpd-pendaftaran"
                      size="lg"
                      title="Pilih SKPD yang diminati"
                      cancel-variant="light"
                      ok-variant="success"
                      ok-title="Pilih SKPD"
                      @ok="handlePilihSkpdOk"
                    >
                      <div>
                        <selector-skpd @pilih="pilih" @dipilih="dipilih" @onDoubleClick="onDoubleClick"></selector-skpd>
                      </div>
                    </b-modal>
                  </div>
                </b-form-group>
              </template>
            </div>
            <!-- <b-form-group class="text-right pt-2">
              <b-button
                type="submit"
                block
                variant="success"
                class="btn-login ripple"
              >
                Daftar Sekarang
                <i class="fe fe-arrow-right-circle ml-2"></i>
              </b-button>
            </b-form-group> -->
             <b-form-group>
                <vue-recaptcha
                  v-if="showRecaptcha"
                  ref="recaptcha"
                  @verify="onVerify"
                  @expired="onExpired"
                  :sitekey="sitekey"
                ></vue-recaptcha>
              </b-form-group>
              <b-form-group class="text-left">
                <b-button
                  type="submit"
                  v-if="!showRecaptcha || (showRecaptcha && captchaOk)"
                  variant="success"
                  class="btn-rounded btn-sm btn-login"
                >SUBMIT</b-button>
              </b-form-group>


          </template>
        </b-form>
         <!-- <router-link to="/otp" class="btn-login ripple btn-daftar">Daftar</router-link> -->
        <!-- Notifikasi OTP -->
        <div class="col-sm-12 background-light bb-radius-left" v-if="showConfirm">
          <div class="wrapper p-40 p-t-60 p-xs-20 text-center">
            <h2>Verifikasi Akun</h2>
            <p><h4>Untuk aktifasi akun, kode OTP akan dikirim melalui Whatsapp ke {{model.ponsel}}</h4></p>
            <p>
              <b-button pill variant="outline-jakpreneur" @click="onSendOTP">Lanjut</b-button>
            </p>
          </div>
        </div>
      </div>
    </div>
    <div
      class="text-white col-sm-4 hidden-xs no-padding p-40 p-t-30 p-xs-20 bb-radius-right already"
    >
      <h3 class="teks m-b-40 m-t-10 text-white">Sudah Mendaftar?</h3>
      <router-link to="/login" class="btn btn-rounded btn-sm btn-orange btn-daftar ripple">MASUK</router-link>
    </div>
    <b-modal
      title="Informasi"
      size="lg"
      id="info-rekrutmen"
      hide-header
      hide-footer
      no-enforce-focus
      centered
      v-model="showRekrutmenPopup"
    >
      <div class="info-rekrutmen text-center m-4">
        <div class="d-flex justify-content-center align-items-center">
          <div class="p-2 pb-1">
            <h4 class="mb-1">Informasi</h4>
            <b-img src="/assets/jakpreneur/illustration/ui.svg" width="300"></b-img>
            <h3 class="jakpreneur-color mb-1">Halaman registrasi ini digunakan bagi peserta Jakpreneur</h3>
            <h5>Untuk melakukan registrasi rekrutmen silahkan buka menu pengumuman rekrutmen</h5>
          </div>
        </div>
        <div class="mt-4">
          <b-button pill variant="outline-jakpreneur" @click="$bvModal.hide('info-rekrutmen')">Lanjut Registrasi Jakpreneur</b-button>
          <b-button pill variant="jakpreneur" :to="{name:'rekrutmen_pengumuman'}">Pengumuman Rekrutmen</b-button>
        </div>
      </div>
    </b-modal>
    <b-modal
      title="Verifikasi OTP"
      size="lg"
      id="info-rekrutmen"
      hide-header
      hide-footer
      no-enforce-focus
      centered
      v-model="showRekrutmenPopup"
    >
      <div class="info-rekrutmen text-center m-3">
        <div class="d-flex justify-content-center align-items-center">
          <div class="p-2">
            <h4 class="mb-1">Verifikasi OTP</h4>
            <!-- <b-img src="/assets/jakpreneur/illustration/ui.svg" width="300"></b-img> -->
            <h4 class="jakpreneur-color mb-1">Masukkan Kode OTP yang telah dikirim ke {{model.ponsel}}</h4>
            <!-- <h5>Untuk melakukan login rekrutmen silahkan login melalui menu rekrutmen</h5> -->
            <br>
            <v-otp-input
              style="margin-left: 50px; margin-top: 20px;"
              ref="otpInput"
              input-classes="otp-input"
              separator="-"
              :num-inputs="6"
              :should-auto-focus="true"
              :is-input-num="true"
              @on-change="handleOnChange"
              @on-complete="handleOnComplete"
            />
          </div>
        </div>
        <div class="">
          <b-button style="margin-top: 50px;" pill variant="outline-jakpreneur" @click="CancelOTP">Batal</b-button>
          <!-- <b-button pill variant="jakpreneur" :to="{name:'rekrutmen_login'}">Verifikasi</b-button> -->
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
import VueRecaptcha from 'vue-recaptcha'
import { Validator } from 'vee-validate'
import DatePicker from 'vuejs-datepicker'
import {id} from 'vuejs-datepicker/dist/locale'
import moment from 'moment'
import _ from 'lodash'
import PhoneNumber from 'awesome-phonenumber'

export default {
  name: 'DaftarForm',
  data() {
    let vm = this
    return {
      id:id,
      configDate: {
        wrap: true,
        dateFormat: 'd-m-Y',
        enableTime: false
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
      model: {
        nik: null,
        kk: null,
        email: null,
        password: null,
        ponsel: null,
        'g-recaptcha-response': '',
        ktp_jakarta: null, //true jika memiliki ktp jakarta, false jika bukan ktp jakarta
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
        upload_ktp: null,
        upload_kk: null,
        upload_domisili: null,
        skpd_id: null,
        disabilitas:null,
      },
       // OTP
        otpValue: 909090,
        showForm: true,
        showConfirm: false,
        showRecaptcha: false,
        showRekrutmenPopup: false,
        loading: false,
        captchaOk: false,
        sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR',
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
        { value: 'Belum Tamat SD/Sederajat', text: 'Belum Tamat SD/Sederajat' },
        { value: 'Tamat SD/Sederajat', text: 'Tamat SD/Sederajat' },
        { value: 'SLTP/Sederajat', text: 'SLTP/Sederajat' },
        { value: 'SLTA/Sederajat', text: 'SLTA/Sederajat' },
        { value: 'Diploma I/II', text: 'Diploma I/II' },
        {
          value: 'Akademi/Diploma III/Sarjana Muda',
          text: 'Akademi/Diploma III/Sarjana Muda'
        },
        { value: 'Diploma IV/Strata I', text: 'Diploma IV/Strata I' },
        { value: 'Strata-II', text: 'Strata-II' },
        { value: 'Strata-III', text: 'Strata-III' }
      ],
      data: null,
      registering: false,
      showRecaptcha: false,
      captchaOk: false,
      sitekey: '6LeknncUAAAAAJ4Aw_wMYx4mMtlVK6xHR54DbLOR',
      showRekrutmenPopup: false,
      statusWarga: [
        { value: true, text: 'DKI Jakarta', desc: 'Warga DKI Jakarta' },
        { value: false, text: 'Non DKI', desc: 'Warga Non DKI Jakarta' },
      ],
      dataPekerjaan: [],
      selectPekerjaanLoading: false,
      disabledDates: {
        from: new Date(moment(vm.$app.current_date).subtract(vm.$app.age_limit, 'years').format('YYYY-MM-DD')),
      },
    }
  },
  computed: {
    dipilihSkpd() {
      return this.skpd !== null
    },
    isDki() {
      if(!this.model.provinsi) return true
      let status = this.model.provinsi['id'] == 31 ? true : false
      this.model.ktp_jakarta = status
      return status
    }
  },
  watch: {
    'model.provinsi': function(n, o) {
      if(!this.model.provinsi || o != n) {
        this.model.kabupaten = null
      }
    },
    'model.kabupaten': function(n, o) {
      if(!this.model.kabupaten || o != n) {
        this.model.kecamatan = null
      }
    },
    'model.kecamatan': function(n, o) {
      if(!this.model.kecamatan || o != n) {
        this.model.kelurahan = null
      }
    },
    'model.upload_ktp': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadKtpInput', 'KTP')
    },
    'model.upload_kk': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadKkInput', 'Kartu Keluarga')
    },
    'model.upload_domisili': function(vNew, vOld) {
      this.checkFileUpload(vNew, 'uploadDomisiliInput', 'Surat Domisili')
    },
  },
  created() {
    let vm = this

    vm.showRekrutmenPopup = vm.$app.recruitment
    const isExist = value => {
      //call api check email if exist
      return this.$http
        .post(this.$app.route('api.registrasi.check_nik'), {
          nik: vm.model.nik
        })
        .then(response => {
          return response.data
        })

    Validator.localize('id')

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
        getMessage: (field, params, data = null) => (data && data.message) || 'Nomor Handphone/Whatsapp tidak valid !'
      },
      {
        immediate: false
      }
    )
      // .catch(error => {
      //   console.log(error.response)
      // })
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
  methods: {
      async onSubmit(e) {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false
      e.preventDefault()

      // check apakah showRecaptcha
      // jika ya maka verifikasi captcha harus oke baru bisa login
      if (this.showRecaptcha && !this.captchaOk) {
        return
      }
      try {
        let vm = this
        await vm.$emit('onLogin', true)
        this.showForm = false
        this.showConfirm = true
        vm.$emit('onLogin', false)

      } catch (error) {
        this.$app.error(error)
      }
    },
    async onSendOTP(e){
      let vm = this
      await vm.$emit('onLogin', true)
      this.showRekrutmenPopup = true
    },

    async CancelOTP(e){
      // $bvModal.hide('info-rekrutmen')
      let vm = this
      await vm.$emit('onLogin', false)
      this.showRekrutmenPopup = false
    },


    async handleOnComplete(value) {
      let vm = this
      await vm.$emit('onLogin', true)

      if(value==this.otpValue){

        await vm.$emit('onLogin', false)

        let result = await this.$app.swal({
          title: 'Terima Kasih',
          text: 'Selamat! Akun anda sudah berhasil terverifikasi. Klik tombol dibawah untuk Login',
          type: 'success',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Masuk'
        })

        // console.log(result)
        if (result) {
          await vm.$router.push('/login')
        }
      } else {
        await vm.$emit('onLogin', false)

        await this.$app.swal({
          title: 'Kode OTP Salah',
          text: 'Kode OTP Yang dimasukkan salah',
          type: 'error',
          // showCancelButton: true,
        })
      }
    },
    handleOnChange(value) {
      // console.log('OTP changed: ', value);
    },

    setRedirectTo: function(to) {
      let d = new Date()
      d.setTime(d.getTime() + 1 * 60 * 60 * 1000)
      let expires = 'expires=' + d.toUTCString()
      document.cookie =
        'RedirectTo=' + encodeURIComponent(to) + ';' + expires + ';path=/'
    },
    setLoginView: function(vw) {
      let d = new Date()
      d.setTime(d.getTime() + 24 * 60 * 60 * 1000)
      let expires = 'expires=' + d.toUTCString()
      document.cookie =
        'LoginView=' + vw + ';' + expires + ';path=/'
    },
    onVerify: function(response) {
      this.captchaOk = true
      this.model['g-recaptcha-response'] = response
    },
    onExpired: function() {
      this.model['g-recaptcha-response'] = ''
    },
    resetRecaptcha() {
      if (this.showRecaptcha && this.captchaOk) {
        this.$refs.recaptcha.reset() // Direct call reset method
        this.model['g-recaptcha-response'] = ''
        this.captchaOk = false
      }
    },
// End OTP
    onOpenDate() {
      let vm = this
      return new Date(moment(vm.$app.current_date).subtract(vm.$app.age_limit, 'years').format('YYYY-MM-DD'))
    },
    async handleFileChange(e) {
      this.$validator.validate().then(success => {
        // Do something!
      })
    },
    checkFileUpload(file, refName, text) {
      if(file && !this.acceptedFile.includes(file.type)) {
        this.$refs[refName].reset()
        this.$app.swal({
          title: 'Peringatan!',
          text: 'File yang diperbolehkan hanya PDF, JPG/JPEG, PNG, GIF!',
          imageUrl: '/assets/jakpreneur/illustration/file_reject.svg',
          imageWidth: 200,
        })
        return false
      }
      else {
        if (file && file.size > 1024 * 1024 * 1) {
          this.$refs[refName].reset()
          this.$app.swal({
            title: 'Peringatan!',
            text: 'File '+text+' ukuran maksimum 1MB!',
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
        "nik" : nik,
        "no_kk" : kk,
        "nama_lgkp" : nama,
        "tmpt_lhr" : tempat_lahir,
        "tgl_lhr" : tgl_lahir,
        "jenis_klmin" : jenis_kelamin,
        "alamat" : alamat,
        "no_rt" : no_rt,
        "no_rw" : no_rw,
        "no_kel" : kelurahan.id,
        "no_kec" : kecamatan.id,
        "no_kab" : kabupaten.id,
        "no_prop" : provinsi.id,
        "kel_name" : kelurahan.nama,
        "kec_name" : kecamatan.nama,
        "kab_name" : kabupaten.nama,
        "prop_name" : provinsi.nama,
        "status_kawin" : status_kawin.value,
        "jenis_pkrjn" : pekerjaan,
        "disabilitas" : disabilitas,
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
        return {valid: data.valid, match: data.match, message:data.data.message}
      }
      else if (data && !data.valid && data.match) {
        this.data = data.data.data
        return {valid: data.valid, match: data.match, message:data.data.message}
      }
      return false
    },
    async save(e) {
      let isSuccess = await this.$validator.validate()
      if(!isSuccess) return false

      let mail = this.model.email ? this.model.email : ''
      let confirm = await this.$app.swal({
        html: '<h4>'+mail+'</h4><h5>Apakah email yang Anda masukkan sudah benar?</h5>',
        width: 500,
        imageUrl: '/assets/jakpreneur/illustration/mail.svg',
        imageWidth: 110,
        showCloseButton: false,
        showCancelButton: true,
        confirmButtonText: 'Ya, Sudah Benar',
        confirmButtonColor: '#8dc659',
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#dc3545',
      })

      if (confirm.value) {
        e.preventDefault()
        let vm = this
        this.registering = true
        this.$emit('onRegister', true)

        //jika pilih ktp dki maka di cek dulu kebenarannya
        let ktpDki = await this.isKtpDki()

        if(ktpDki.valid === 'error') {
          this.registering = false
          this.$emit('onRegister', false)
          vm.$app.swal({
            title: 'Error',
            type: 'error',
            html: ktpDki.message,
          })
          return false
        }

        if (vm.model.ktp_jakarta && !ktpDki.valid) {
          this.registering = false
          this.$emit('onRegister', false)

          if(ktpDki.match) {
            this.$app.alert.error(
              'Maaf kami tidak bisa memproses data pendaftaran tersebut! Usia belum memenuhi syarat! Usia minimal 15 tahun!'
            )
          }
          else {
            this.$app.alert.error(
              'NIK anda tidak terdaftar di DUKCAPIL DKI Jakarta! Silahkan mendaftar sebagai Warga Non DKI Jakarta.'
            )
            vm.model.ktp_jakarta = false
          }
          return false
        }

        if (vm.model.ktp_jakarta && ktpDki.valid && !ktpDki.match) {
          this.registering = false
          this.$emit('onRegister', false)
          this.$app.alert.error(
            'NIK dan KK yang anda masukkan tidak cocok.'
          )
          return false
        }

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

        let frm = new FormData()
        let formData = this.$app.objectToFormData(this.model, frm)
        formData.append('data', this.data)

        let { data } = await this.$http
          .post(this.$app.route('api.registrasi.register_post'), formData)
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
        if (data && data.success) {
          // data.message + ' Pendaftaran anda akan kami validasi terlebih dahulu dengan data dukcapil Provinsi DKI Jakarta. Jika data anda valid maka akan mendapatkan username dan password melalui akun email anda, silahkan untuk mengecek kotak masuk/Inbox atau pada folder spam.'
          let pesan = vm.model.ktp_jakarta ? 'Kami akan mengirimkan username dan password melalui akun email anda, silahkan untuk mengecek kotak masuk/Inbox atau pada folder spam dalam waktu 1x24 jam.' : 'Kami akan melakukan validasi data anda terlebih dahulu'

          vm.$app.swal({
            title: 'Terimakasih',
            type: 'success',
            text: data.message  + pesan ,
          })
          vm.$router.push('/')
          return
        }

        vm.$app.swal({
          title: 'Terimakasih',
          type: 'success',
          text: data.message,
        })
      }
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
          vm.$app.route('api.kabupaten.search_all', { q: search, prov: prov })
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
          vm.$app.route('api.kecamatan.search_all', { q: search, kab: kab })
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
          vm.$app.route('api.kelurahan.search_all', { q: search, kec: kec })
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
    onSearchPekerjaan(search, loading) {
      loading(true)
      this.searchPekerjaan(loading, search, this)
    },
    searchPekerjaan: _.debounce((loading, search, vm) => {
      vm.selectPekerjaanLoading = true
      vm.$http
        .get(
          vm.$app.route('api.pekerjaan.search_all', { q: search })
        )
        .then(res => {
          vm.dataPekerjaan = res.data.items
          return res.data.items
        })
        .then(data => {
          vm.dataPekerjaan = data
        })
        .catch(error => {})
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

<style scoped>
.error-feedback {
  width: 100%;
  margin-top: 0.25rem;
  font-size: 80%;
  color: #dc3545;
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
a.btn-orange {
  background-color: #f46a46;
  border: 2px solid white;
  color: #ffffff;
}
.form-row.form-group label {
  color: rgba(8, 60, 130, .6);
  cursor: pointer;
  display: inline-block;
  margin-top: 0;
  margin-bottom: 4px;
  text-transform: none !important;
  font-size: 13px;
}
.col-form-label {
  padding-top: 0;
  padding-bottom: calc(0.375rem + 1px);
  margin-bottom: 0;
  font-size: inherit;
  line-height: 1.5;
}
.form-datepicker input{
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

<style lang="scss">
  :root {
    --brand-color: 244, 106, 72;
  }
  @include for-size(phone-only) {
    :root {
      --brand-color: 29, 216, 163;
    }
  }
  .choose-text {
    font-size: 1.2rem;
    color: var(--dark);
  }
  .wrap-item {
    width: 100%;
    text-align: center;
    margin-bottom:1.2rem;

    .radio-warga {
      width: 100%;
      margin-top: 5px;
      margin-bottom: 5px;
      .custom-radio {
        display: inline-flex;
        width: 50%;
        margin: 0;
        padding-left: 5px;
        border: 1px solid hsl(0, 0%, 100%);
        .custom-control-input {
          border: 1px solid hsl(0, 0%, 100%);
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
            &+label {
              .radio-content {
                color: rgba(var(--brand-color),1);
                background: rgba(var(--brand-color), .07);

                .desc {
                  color: rgba(var(--brand-color), 1);
                }
                .circle {
                  background: rgba(var(--brand-color), 1);
                  i {
                    visibility:visible;
                  }
                }
              }
            }
          }
        }
        .custom-control-label {
          margin: 5px;
          width: 100%;
          .radio-content {
            position: relative;
            transition: all ease .3s;
            height: 100%;
            display: block;
            background: white;
            border-radius: 10px;
            padding: .7rem 1.5rem;
            text-align: center;
            box-shadow: 0px 8px 12px -6px hsla(0, 0%, 0%, 0.1);
            text-align: left;
            font-size: .88rem;

            .desc {
              text-align: left;
              color: var(--dark);
              font-size: 1.1rem;
              font-weight: 600;
            }

            .circle {
              background: hsl(0, 0%, 93%);
              width: 22px;
              height: 22px;
              position: absolute;
              top: 10px;
              right: 10px;
              border-radius: 25px;
              text-align: center;

              i {
                visibility: hidden;
                color: var(--white);
                font-weight: 600;
                position: relative;
                top: 1.8px;
                @include for-size(phone-only) {
                  position: relative;
                  top: 2.6px;
                }
              }
            }
          }
          &::after, &::before {
            display: none;
          }
        }
      }
    }


  }
  .btn-details{
    width: 30px;
    // height: 30px;
    box-shadow: 0 1px 4px -1px rgba(150,170,180,0.5);
    text-align: center;
    padding: 6px 0;
    font-size: 16px;
    line-height: 1.5;
    border-radius: 15px;
    color: #aaa;
    transition: all 0.25s ease 0s;
    transform: rotate(0deg);
    &.collapsed {
      transform: rotate(180deg)
    }
    i{
      position: relative;
      right: 6px;
      top: .5px;
    }
  }

  #formDaftar {
    .form-group {
      label {
        color: rgba(68, 68, 68, .78);
        font-size: .88rem;
        margin-top: 4px;
        margin-bottom: 4px;
      }
    }
    .info-file-upload {
      color: var(--primary);
      font-size: .88rem;
      font-weight: 500;
      padding: .6rem .9rem;
      border: 1px dashed rgba(8, 60, 130, .1);
      border-radius: .4rem;
      margin-bottom: 1.4rem;
      display: flex;
      align-items: center;
    }

    .skpd-selected {
      border-radius: .4rem;
      margin-bottom: 1rem;
      border: 1.5px dashed rgba(30, 126, 52, 0.1);
      background: rgba(30, 126, 52, 0.08);

      .info-skpd {
        position: relative;
        .label-skpd {
          color: var(--orange);
          font-size: 1.2rem;
          font-weight: 600;
          margin-bottom: .6rem;
          line-height: 1.25;
        }

        .more-detail {
          display: flex;
          align-items: center;
          i {
            font-size: 1rem;
          }
          font-size: .88rem;
          max-width: 14.3rem;
          padding: .1rem .8rem;
          border: 1px solid rgba(8, 60, 130, .1);
          border-radius: .8rem;
          transition: all 0.15s ease-in-out;

          &:hover {
            cursor: pointer;
            border: 1px solid var(--success);
            background: var(--success);
            color: var(--white);
          }
        }
      }
    }

    .choose-skpd {
      i {
        font-size: 1.12rem;
      }
      display: flex;
      align-items: center;
      background: var(--success);
      text-transform: capitalize;
      border-radius: 1rem;
      min-width: 12rem;
      max-width: 12rem;
      text-shadow: none;
      justify-content: center;

      &:hover {
        background: darken(#28a745, 10%);
        border-color: darken(#28a745, 10%);
      }
    }

    .btn-login {
      display: flex;
      margin-top: 1rem;
      align-items: center;
      justify-content: center;
      text-transform: capitalize;
      border-radius: 1.6rem;
      font-size: 1.2rem;
      padding: 1rem;
      text-shadow: none;
      line-height: unset;
      i {
        font-size: 1.6rem;
      }
      &:hover {
        background: darken(#f46a46, 8%) !important;
        border-color: darken(#f46a46, 8%) !important;
      }
    }
  }

  #modal-skpd-pendaftaran {
    .btn-refresh {
      border-radius: 50em;
      padding: 0.25rem 0.5rem;
      font-size: .875rem;
      line-height: 1.5;
      color: #fff;
      background-color: #5eba00;
      border-color: #5eba00;
      text-align: center;
      height: auto;
      transform: scale(1) !important;
      i {
        padding-top: 2px;
        margin-right: unset;
      }

      &::after {
        content: none;
      }
    }

    .data-table-list {
      padding: 0 2rem;
      .title-list {
        margin-top: 1rem !important;
        margin-bottom: 0rem !important;
      }
      .content-list {
        .item-list {
          border-radius: 1.4rem;
          padding: 1rem;
          display: grid;
          align-items: center;
          margin-top: 1.2rem;
          margin-bottom: 1.2rem;
          .title {
            padding-left: .4rem;
            padding-top: 0;
            cursor: pointer;

            .h5 {
              line-height: 1.35;
            }
          }
          .detail-desc {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
          }
          .more {
            .btn-detail {
              i {
                margin-right: 0;
              }
              &:hover {
                background: rgba(8, 60, 130, .1) !important;
              }
            }
          }

          &:hover {
            background: rgba(8, 60, 130, .03);
          }
        }
      }
      .loadmore-btn {
        text-transform: capitalize;
        font-weight: 500;
        font-size: 1.1rem;
        text-shadow: none;
        color: rgba(68, 68, 68, .8);
        border-color: rgba(68, 68, 68, .4);

        &:hover, &:focus {
          background: rgba(68, 68, 68, .8);
          border-color: rgba(68, 68, 68, .1);
          color: var(--white);
        }
      }
    }

    .modal-dialog {
      .modal-footer {
        .btn {
          text-transform: capitalize;
          text-shadow: none;
          border-radius: .85rem;

          &.btn-success {
            background: var(--success);

            &:hover {
              background: darken(#28a745, 10%);
            }
          }
        }
      }
    }
  }
</style>
