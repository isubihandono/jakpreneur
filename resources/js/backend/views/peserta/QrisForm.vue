<template>
  <b-card>
    <div v-if="postData">
      <ve-loading
        :active="loading"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <form @submit.prevent="onSave">
        <h2>FORM PENGAJUAN QRIS</h2>
        <b-row>
          <b-col cols="12">
            <b-alert show variant="info">
              <h4 class="alert-heading">
                <i class="fe fe-info-circle"></i> Informasi
              </h4>
              <p>
                Silahkan anda mengisi form pengajuan QRIS dengan benar, lengkap
                dan sesuai dengan data yang anda miliki.
              </p>
              <hr />
              <p class="mb-0">
                *). Pilih Profil Usaha yang sudah di verifikasi oleh pendamping. <br />
                *). Pastikan Nama Bank dan Nomor Rekening di isi dengan benar. <br />
                *). Pastikan Foto KTP dan Foto Selfie dengan KTP dengan terlihat dengan jelas. <br />
                *). Nama dan Nomor Rekening wajib Atas Nama Peserta Akun Jakpreneur. <br />
                *). Setelah QRIS disetujui nama merchant bertambah otomatis diakhiri kode JP setelah nama merchant. <br />
                *). Proses persetujuan QRIS akan membutuhkan waktu Maksimal 2x24 jam. 
              </p>
            </b-alert>
          </b-col>
        </b-row>
        <!-- <h4>Untuk Pengajuan Qris Sobat harus memiliki profil usaha dan sudah di validasi oleh pendamping dengan status approve</h4> -->
        <b-row>
          <b-col md="6">
            <b-card header="Identitas Pemilik" class="mb-2 shadow">
              <b-form-group>
                <template slot="label" class="col-md-4">
                  <b>Nama Lengkap </b>
                </template>
                <b-form-input
                  id="owner_full_name"
                  name="owner_full_name"
                  v-model="postData.owner_full_name"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold"> <b>NIK</b> </template>
                <b-form-input
                  id="owner_identification_number"
                  name="owner_identification_number"
                  v-model="postData.owner_identification_number"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold"> <b>NPWP</b> </template>
                <b-form-input
                  id="owner_npwp"
                  name="owner_npwp"
                  v-model="postData.owner_npwp"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>No.Telp Owner</b>
                </template>
                <b-form-input
                  id="owner_npwp"
                  name="owner_npwp"
                  v-model="postData.owner_phone_number"
                  type="text"
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold"> <b>Email Owner</b> </template>
                <b-form-input
                  id="owner_npwp"
                  name="owner_npwp"
                  v-model="postData.owner_email"
                  type="text"
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>Alamat</b>
                </template>
                <b-form-input
                  id="owner_npwp"
                  name="owner_npwp"
                  v-model="postData.owner_address"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>
            </b-card>
          </b-col>

          <b-col md="6">
            <b-card header="Identitas Merchant / Usaha" class="mb-2 shadow">
              <b-form-group>
                <template slot="label" class="fw-bold">
                  Profil Usaha
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-input
                  class="hide-me"
                  :required="!postData.profil_usaha_id"
                ></b-input>
                <v-select2
                  id="profil_usaha"
                  label="nama_lengkap_perusahaan"
                  @change="changeProfilUsaha"
                  v-model="postData.profil_usaha_id"
                  :options="dataProfilUsaha"
                  :class="{
                    'is-invalid': errors.has('profil_usaha'),
                  }"
                  v-validate="'required'"
                  data-vv-name="profil_usaha"
                  data-vv-as="Profil Usaha"
                >
                  <template slot="no-options">
                    Pilih profil usaha
                  </template>
                  <template slot="option" slot-scope="option">
                    <div class="d-center">{{ option.nama_lengkap_perusahaan }}</div>
                  </template>
                  <template slot="selected-option" slot-scope="option">
                    <div class="selected d-center text-dark">
                      {{ option.nama_lengkap_perusahaan }}
                    </div>
                  </template>
                </v-select2>
                <invalid-feedback
                  :error="errors.first('profil_usaha')"
                ></invalid-feedback>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>Nama Merchant / Usaha</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  id="merchant_name"
                  name="merchant_name"
                  v-model="postData.merchant_name"
                  type="text"
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>Jenis Usaha</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  id="nama_jenis_usaha"
                  name="nama_jenis_usaha"
                  v-model="namaJenisUsaha"
                  disabled
                  plaintext
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>No.Telp</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge>
                </template>
                <b-form-input
                  id="merchant_phone_number"
                  name="merchant_phone_number"
                  v-model="postData.merchant_phone_number"                  
                  type="text"
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold"> <b>Email</b>
                  <b-badge pill variant="danger" class="ml-2 badge-required">
                    Wajib
                  </b-badge> </template>
                <b-form-input
                  id="merchant_email"
                  name="merchant_email"
                  v-model="postData.merchant_email"
                  type="text"
                ></b-form-input>
              </b-form-group>

              <b-form-group>
                <template slot="label" class="fw-bold">
                  <b>Alamat Merchant</b>
                </template>
                <b-form-input
                  id="merchant_address"
                  name="merchant_address"
                  v-model="postData.merchant_address"
                  type="text"
                ></b-form-input>
              </b-form-group>
            </b-card>
          </b-col>
        </b-row>

        <!-- <b-row>
          <b-col cols="12">
            <b-alert show variant="info">
              <h4 class="alert-heading">
                <i class="fe fe-info-circle"></i> Informasi
              </h4>
              <p>
                Silahkan anda mengisi form pengajuan QRIS dengan benar, lengkap
                dan sesuai dengan data yang anda miliki.
              </p>
              <hr />
              <p class="mb-0">
                *) Data yang dikirim adalah data yang sudah diverifikasi oleh masing-masing
                pendamping. <br />
                *). Proses persetujuan QRIS akan membutuhkan waktu 2x24 jam.
              </p>
            </b-alert>
          </b-col>
        </b-row> -->

        <b-row>
          <b-card header="Lengkapi Pengajuan" class="mb-2 shadow">
            <b-col cols="12">
              <div class="row mx-lg-n5">
                <div class="col-md-12">
                  <h6>Foto Produk</h6>
                  <div class="small text-muted">
                    Pilih foto produk di bawah ini
                  </div>
                </div>
                <div
                  class="col-md-2 rounded border m-3 text-center"
                  :class="{'bg-primary': photoProductCheck(photo)}"
                  style="height: 12rem;"
                  v-for="(photo, indexPhoto) in dataFotoProduk" :key="indexPhoto"
                >
                  <b-img
                    style="object-fit: cover; object-position: center; height: 75% !important;"
                    :src="photo.image_url_large"
                    class="img-fluid w-100">
                  </b-img>
                  <button
                    type="button"
                    @click="setSelectedFotoProduk(photo.id)"
                    class="btn btn-sm btn-orange mt-1 text-center"
                  >Pilih</button>
                </div>
              </div>

              <!-- Take Photo Selfie -->
              <b-form-group
                label="Foto Selfie + KTP"
                label-for="photo_selfie"
                :label-cols="3"
                :feedback="feedback('photo_selfie')"
              >
                <template slot="label">
                  <p>Foto Selfie + KTP</p>
                  <img src="/images/sample-foto-ktp.jpg" alt="contoh foto" class="img-fluid" width="200">
                </template>
                <div class="camera-button">
                  <button
                    type="button"
                    class="button btn btn-primary rounded"
                    :class="{
                      'is-primary': !isCameraOpen,
                      'is-danger': isCameraOpen,
                    }"
                    @click="toggleCamera"
                  >
                    <span v-if="!isCameraOpen">Open Camera</span>
                  </button>
                </div>

                <div v-show="isCameraOpen && isLoading" class="camera-loading">
                  <span class="loader-circle"></span> Loading Camera...
                </div>

                <div
                  v-if="isCameraOpen"
                  v-show="!isLoading"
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
                  v-if="isCameraOpen && !isLoading && !isPhotoTaken"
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
              <!-- Owner Address -->
              <b-form-group :label-cols="colLabel">
                <ve-loading
                  :active="loadingAlamat"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="65"
                ></ve-loading>
                <template slot="label">
                  Alamat Pemilik Sesuai KTP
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
                            :required="!postData.owner_provinsi_id"
                          ></b-input>
                          <v-select2
                            id="provinsi"
                            label="nama"
                            required
                            v-model="postData.owner_provinsi_id"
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
                            <template slot="no-options">
                              Ketik Nama Provinsi
                            </template>
                            <template slot="option" slot-scope="option">
                              <div class="d-center">{{ option.nama }}</div>
                            </template>
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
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
                            :required="!postData.owner_kabupaten_id"
                          ></b-input>
                          <v-select2
                            id="kabupaten"
                            label="nama"
                            required
                            v-model="postData.owner_kabupaten_id"
                            :options="dataKabupaten"
                            @search="onSearchKabupaten"
                            @search:focus="startSearchKabupaten"
                            :class="{ 'is-invalid': errors.has('kabupaten') }"
                            v-validate="'required'"
                            data-vv-name="kabupaten"
                            data-vv-as="Kabupaten"
                            :reduce="(kabupaten) => postData.owner_kabupaten_id"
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
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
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
                            :required="!postData.owner_kecamatan_id"
                          ></b-input>
                          <v-select2
                            id="kecamatan"
                            label="nama"
                            required
                            v-model="postData.owner_kecamatan_id"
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
                            <template slot="no-options">
                              Ketik Nama Kecamatan
                            </template>
                            <template slot="option" slot-scope="option">
                              <div class="d-center">{{ option.nama }}</div>
                            </template>
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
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
                            :required="!postData.owner_desa_id"
                          ></b-input>
                          <v-select2
                            id="kelurahan"
                            label="nama"
                            required
                            v-model="postData.owner_desa_id"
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
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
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
                    </b-row>

                    <b-form-group
                      description="Di isi nama gedung/tempat, nama jalan, nomor"
                    >
                      <b-form-textarea
                        required
                        v-model="postData.owner_address"
                        placeholder="Alamat Rumah"
                        :class="{ 'is-invalid': errors.has('owner_address') }"
                        v-validate="'required'"
                        data-vv-name="owner_address"
                        data-vv-as="Alamat Usaha"
                      ></b-form-textarea>
                      <invalid-feedback
                        :error="errors.first('owner_address')"
                      ></invalid-feedback>
                    </b-form-group>
                  </div>
                </div>
              </b-form-group>
              <!-- Merchant Address-->
              <b-form-group :label-cols="colLabel">
                <ve-loading
                  :active="loadingAlamatMerchant"
                  :is-full-screen="false"
                  spinner="spinner"
                  color="#f46a46"
                  size="65"
                ></ve-loading>
                <template slot="label">
                  Alamat Merchant / Usaha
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
                            :required="!postData.merchant_provinsi_id"
                          ></b-input>
                          <v-select2
                            id="provinsi_merchant"
                            label="nama"
                            required
                            v-model="postData.merchant_provinsi_id"
                            :options="dataProvinsiMerchant"
                            @search="onSearchProvinsiMerchant"
                            @search:focus="startSearchProvinsiMerchant"
                            :class="{
                              'is-invalid': errors.has('provinsi_merchant'),
                            }"
                            v-validate="'required'"
                            data-vv-name="provinsi_merchant"
                            data-vv-as="Provinsi Merchant"
                          >
                            <template slot="spinner">
                              <ve-loading
                                :active="selectProvinsiLoadingMerchant"
                                :is-full-screen="false"
                                spinner="spinner"
                                color="#f46a46"
                                size="36"
                              ></ve-loading>
                            </template>
                            <template slot="no-options">
                              Ketik Nama Provinsi
                            </template>
                            <template slot="option" slot-scope="option">
                              <div class="d-center">{{ option.nama }}</div>
                            </template>
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
                              <div class="selected d-center text-dark">
                                {{ option.nama }}
                              </div>
                            </template>
                          </v-select2>
                          <invalid-feedback
                            :error="errors.first('provinsi_merchant')"
                          ></invalid-feedback>
                        </b-form-group>
                      </b-col>
                      <b-col lg="6" md="6" sm="12">
                        <b-form-group label="Kabupaten">
                          <b-input
                            class="hide-me"
                            :required="!postData.merchant_kabupaten_id"
                          ></b-input>
                          <v-select2
                            id="kabupaten_merchant"
                            label="nama"
                            required
                            v-model="postData.merchant_kabupaten_id"
                            :options="dataKabupatenMerchant"
                            @search="onSearchKabupatenMerchant"
                            @search:focus="startSearchKabupatenMerchant"
                            :class="{
                              'is-invalid': errors.has('kabupaten_merchant'),
                            }"
                            v-validate="'required'"
                            data-vv-name="kabupaten_merchant"
                            data-vv-as="dataKabupatenMerchant"
                          >
                            <template slot="spinner">
                              <ve-loading
                                :active="selectKabupatenLoadingMerchant"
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
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
                              <div class="selected d-center text-dark">
                                {{ option.nama }}
                              </div>
                            </template>
                          </v-select2>
                          <invalid-feedback
                            :error="errors.first('kabupaten_merchant')"
                          ></invalid-feedback>
                        </b-form-group>
                      </b-col>
                      <b-col lg="6" md="6" sm="12">
                        <b-form-group label="Kecamatan">
                          <b-input
                            class="hide-me"
                            :required="!postData.merchant_kecamatan_id"
                          ></b-input>
                          <v-select2
                            id="kecamatan_merchant"
                            label="nama"
                            required
                            v-model="postData.merchant_kecamatan_id"
                            :options="dataKecamatanMerchant"
                            @search="onSearchKecamatanMerchant"
                            @search:focus="startSearchKecamatanMerchant"
                            :class="{
                              'is-invalid': errors.has('kecamatan_merchant'),
                            }"
                            v-validate="'required'"
                            data-vv-name="kecamatan_merchant"
                            data-vv-as="Kecamatan"
                          >
                            <template slot="spinner">
                              <ve-loading
                                :active="selectKecamatanLoadingMerchant"
                                :is-full-screen="false"
                                spinner="spinner"
                                color="#f46a46"
                                size="36"
                              ></ve-loading>
                            </template>
                            <template slot="no-options">
                              Ketik Nama Kecamatan
                            </template>
                            <template slot="option" slot-scope="option">
                              <div class="d-center">{{ option.nama }}</div>
                            </template>
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
                              <div class="selected d-center text-dark">
                                {{ option.nama }}
                              </div>
                            </template>
                          </v-select2>
                          <invalid-feedback
                            :error="errors.first('kecamatan_merchant')"
                          ></invalid-feedback>
                        </b-form-group>
                      </b-col>
                      <b-col lg="6" md="6" sm="12">
                        <b-form-group label="Kelurahan">
                          <b-input
                            class="hide-me"
                            :required="!postData.merchant_desa_id"
                          ></b-input>
                          <v-select2
                            id="kelurahan_merchant"
                            label="nama"
                            required
                            v-model="postData.merchant_desa_id"
                            :options="dataKelurahanMerchant"
                            @search="onSearchKelurahanMerchant"
                            @search:focus="startSearchKelurahanMerchant"
                            :class="{
                              'is-invalid': errors.has('kelurahan_merchant'),
                            }"
                            v-validate="'required'"
                            data-vv-name="kelurahan_merchant"
                            data-vv-as="Kelurahan"
                          >
                            <template slot="spinner">
                              <ve-loading
                                :active="selectKelurahanLoadingMerchant"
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
                            <template
                              slot="selected-option"
                              slot-scope="option"
                            >
                              <div class="selected d-center text-dark">
                                {{ option.nama }}
                              </div>
                            </template>
                          </v-select2>
                          <invalid-feedback
                            :error="errors.first('kelurahan_merchant')"
                          ></invalid-feedback>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    <b-form-group
                      description="Di isi nama gedung/tempat, nama jalan, nomor"
                    >
                      <b-form-textarea
                        required
                        v-model="postData.merchant_address"
                        placeholder="Alamat Usaha"
                        :class="{
                          'is-invalid': errors.has('merchant_address'),
                        }"
                        v-validate="'required'"
                        data-vv-name="merchant_address"
                        data-vv-as="Alamat Usaha"
                      ></b-form-textarea>
                      <invalid-feedback
                        :error="errors.first('merchant_address')"
                      ></invalid-feedback>
                    </b-form-group>
                  </div>
                </div>
              </b-form-group>
            </b-col>

            <b-row>
              <b-col cols="6">
                <!-- Master Bank -->
                <b-form-group
                  label="Bank"
                  label-for="master_bank"
                  description=""
                >
                  <b-input
                    class="hide-me"
                    :required="!postData.ms_bank_id"
                  ></b-input>
                  <v-select2
                    id="master_bank"
                    label="name"
                    required
                    v-model="postData.ms_bank_id"
                    :options="dataMasterBank"
                    :class="{
                      'is-invalid': errors.has('master_bank'),
                    }"
                    v-validate="'required'"
                    data-vv-name="master_bank"
                    data-vv-as="Master Bank"
                  >
                    <template slot="spinner">
                      <ve-loading
                        :active="selectMasterBankLoading"
                        :is-full-screen="false"
                        spinner="spinner"
                        color="#f46a46"
                        size="36"
                      ></ve-loading>
                    </template>
                    <template slot="no-options">
                      Ketik Nama Master Bank
                    </template>
                    <template slot="option" slot-scope="option">
                      <div class="d-center">{{ option.bank_name }}</div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">
                        {{ option.bank_name }}
                      </div>
                    </template>
                  </v-select2>
                  <invalid-feedback
                    :error="errors.first('master_bank')"
                  ></invalid-feedback>
                </b-form-group>
                <!-- Master Bisnis -->
                
                <div v-if="show_jenis_usaha_env">
                <b-form-group
                  label="Kriteria Usaha"
                  label-for="master_business"
                  description="Pilih Jenis / Kategori Usaha"
                  
                >
                  <b-input
                    class="hide-me"
                    :required="!postData.ms_business_criteria_id"
                  ></b-input>
                  <v-select2
                    id="master_business"
                    label="name"
                    required
                    v-model="postData.ms_business_criteria_id"
                    :options="dataMasterBusiness"
                    :class="{
                      'is-invalid': errors.has('master_business'),
                    }"
                    v-validate="'required'"
                    data-vv-name="master_business"
                    data-vv-as="Master Business"
                  >
                    <template slot="spinner">
                      <ve-loading
                        :active="selectMasterBusinessLoading"
                        :is-full-screen="false"
                        spinner="spinner"
                        color="#f46a46"
                        size="36"
                      ></ve-loading>
                    </template>
                    <template slot="no-options">
                      Ketik Nama Kriteria Usaha
                    </template>
                    <template slot="option" slot-scope="option">
                      <div class="d-center">
                        {{ option.name }}
                      </div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">
                        {{ option.name }}
                      </div>
                    </template>
                  </v-select2>
                  <invalid-feedback
                    :error="errors.first('master_business')"
                  ></invalid-feedback>
                </b-form-group>
                </div>
                <!-- Keterangan bisnis -->

                <b-form-group
                  label="Keterangan Usaha"
                  label-for="merchant_business_desc"
                  description="Di isi dengan deskripsi usaha"
                >
                  <b-form-textarea
                    required
                    v-model="postData.business_description"
                    placeholder="Keterangan Usaha"
                    :class="{
                      'is-invalid': errors.has('business_description'),
                    }"
                    v-validate="'required'"
                    data-vv-name="business_description"
                    data-vv-as="Keterangan Usaha"
                  ></b-form-textarea>
                  <invalid-feedback
                    :error="errors.first('business_description')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col cols="6">
                <!-- Account Number -->
                <b-form-group
                  label="Nomor Rekening"
                  label-for="account_number"
                  description=""
                >
                  <b-form-input
                    required
                    v-model="postData.account_number"
                    type="number"
                    placeholder="Nomor Rekening"
                    :class="{ 'is-invalid': errors.has('account_number') }"
                    v-validate="'required'"
                    data-vv-name="account_number"
                    data-vv-as="Nomor Rekening"
                  ></b-form-input>
                  <invalid-feedback
                    :error="errors.first('account_number')"
                  ></invalid-feedback>
                </b-form-group>
                <!-- Account Holder Name -->
                <b-form-group
                  label="Nama Pemilik Rekening"
                  label-for="account_holder_name"
                  description=""
                >
                  <b-form-input
                    required
                    type="text"
                    v-model="postData.account_holder_name"
                    placeholder="Nama Pemilik Rekening"
                    :class="{
                      'is-invalid': errors.has('account_holder_name'),
                    }"
                    v-validate="'required'"
                    data-vv-name="account_holder_name"
                    data-vv-as="Nama Pemilik Rekening"
                  ></b-form-input>
                  <invalid-feedback
                    :error="errors.first('account_holder_name')"
                  ></invalid-feedback>
                </b-form-group>
                <!-- Account holder info -->
                <b-form-group
                  label="Cabang Rekening Bank"
                  label-for="account_holder_info"
                  description="Di isi dengan cabang rekening bank"
                >
                  <b-form-textarea
                    required
                    v-model="postData.account_holder_info"
                    placeholder="Cabang Rekening Bank"
                    :class="{
                      'is-invalid': errors.has('account_holder_info'),
                    }"
                    v-validate="'required'"
                    data-vv-name="account_holder_info"
                    data-vv-as="Cabang Rekening Bank"
                  ></b-form-textarea>
                  <invalid-feedback
                    :error="errors.first('account_holder_info')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
          </b-card>
        </b-row>

        <div>
          <b-button
            type="button"
            variant="success"
            size="lg"
            :disabled="loading"
            class="float-right mt-3"
            @click="onSave()"
          >
            <i class="fe fe-send"></i> Ajukan QRIS
          </b-button>
        </div>
      </form>
    </div>
  </b-card>
</template>

<script>
import form from '@/backend/mixins/form'
import axios from 'axios'

export default {
  name: 'QrisForm',
  mixins: [form],
  // inject: ['getParentValidator'],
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
    profilPeserta: {
      type: Object,
      default: () => {},
    },
  },
  data() {
    return {
      show_jenis_usaha_env : true,
      dataPeserta: {
        peserta_id: null,
      },
      isDisable: false,
      isCameraOpen: false,
      isPhotoTaken: false,
      isShotPhoto: false,
      isLoading: false,
      link: '#',

      postData: {
        ktp: null,
        photo: null,
        product: null,
        email_confirmation: null,

        owner_provinsi_id: null,
        owner_kabupaten_id: null,
        owner_kecamatan_id: null,
        owner_desa_id: null,
        owner_phone_number: '-',
        owner_full_name: null,
        owner_email: '-',
        owner_address: null,
        owner_identification_number: null,
        owner_npwp: null,

        merchant_provinsi_id: null,
        merchant_kabupaten_id: null,
        merchant_kecamatan_id: null,
        merchant_desa_id: null,
        merchant_name: '-',
        merchant_address: '-',
        merchant_phone_number: '-',
        merchant_email: '-',

        ms_identification_number_type_id: 1,
        ms_bank_id: null,
        ms_business_type_id: 1,
        ms_business_criteria_id: null,
        ms_ownership_status_id: 1,

        account_holder_info: null,
        account_holder_name: null,
        account_number: null,
        business_description: null,
        registration_source: 'Jakpreneur',
        profil_usaha_id: null,
        user_id: null,
        selectFotoProduk: {
          id: null
        },
      },
      dataBank: [],
      namaJenisUsaha: '-',
      merchantId: null,
      loading: false,
      checkStatusNpwp: 0,
      loadingAlamat: false,
      loadingAlamatMerchant: false,
      loadingReference: false,
      modelName: 'id',

      selectProvinsiLoading: false,
      selectKabupatenLoading: false,
      selectKecamatanLoading: false,
      selectKelurahanLoading: false,

      selectProvinsiLoadingMerchant: false,
      selectKabupatenLoadingMerchant: false,
      selectKecamatanLoadingMerchant: false,
      selectKelurahanLoadingMerchant: false,

      dataProfilUsaha: [],
      dataProvinsi: [],
      dataKabupaten: [],
      dataKecamatan: [],
      dataKelurahan: [],

      dataProvinsiMerchant: [],
      dataKabupatenMerchant: [],
      dataKecamatanMerchant: [],
      dataKelurahanMerchant: [],
      dataMasterBank: [],
      dataMasterBusiness: [],
      selectMasterBankLoading: false,
      selectMasterBusinessLoading: false,

      dataFotoProduk: [],

      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        maxDate: 'today',
      },
    }
  },
  computed: {

  },
  watch: {
    'postData.owner_provinsi_id': function () {
      if (!this.postData.owner_provinsi_id) {
        this.postData.owner_kabupaten_id = null
      }
    },
    'postData.owner_kabupaten_id': function () {
      if (!this.postData.owner_kabupaten_id) {
        this.postData.owner_kecamatan_id = null
      }
    },
    'postData.owner_kecamatan_id': function () {
      if (!this.postData.owner_kecamatan_id) {
        this.postData.owner_desa_id = null
      }
    },
    'postData.owner_address': function () {
      if (this.postData.owner_address) {
        this.fetchDataPeserta()
      } else {
        this.clearAlamat()
      }
    },
    'postData.merchant_provinsi_id': function () {
      if (!this.postData.merchant_provinsi_id) {
        this.postData.merchant_kabupaten_id = null
      }
    },
    'postData.merchant_kabupaten_id': function () {
      if (!this.postData.merchant_kabupaten_id) {
        this.postData.merchant_kecamatan_id = null
      }
    },
    'postData.merchant_kecamatan_id': function () {
      if (!this.postData.merchant_kecamatan_id) {
        this.postData.merchant_desa_id = null
      }
    },
    // 'postData.merchant_address': function () {
    //   if (this.postData.merchant_address) {
    //     this.fetchDataPeserta()
    //   } else {
    //     this.clearAlamat()
    //   }
    // },
  },
  //===== CREATED =================================
  async created() {
    this.loading = true
    await this.fetchDataPeserta()
    await this.checkMappingStatusJenisUsaha()
    await this.loadAllReference()
    this.dataPeserta.peserta_id = this.peserta
    if (this.$app.profil.ktp_jakarta) {
      this.postData.owner_provinsi_id = {
        id: '31',
        nama: 'DKI JAKARTA',
      }
      this.postData.merchant_provinsi_id = {
        id: '31',
        nama: 'DKI JAKARTA',
      }
    } else {
      this.postData.owner_provinsi_id = {
        id: '31',
        nama: 'DKI JAKARTA',
      }
      this.postData.merchant_provinsi_id = {
        id: '31',
        nama: 'DKI JAKARTA',
      }
    }
    this.loading = false
  },
  //===== METHODS =================================
  methods: {
    async onSave() {
      
      let modelData = {
        nik : this.postData.owner_identification_number.replace('.', ''),
        ponsel : this.postData.merchant_phone_number
      }
      let cekPonselQris = await this.$http.post(this.$app.route('admin.peserta-qris.get-ponsel-qris'), modelData)
      if (cekPonselQris.data.pendaftaran == false) {
        let result = await this.$app.swal({
          title: 'Peringatan',
          text: 'Maaf, Ponsel anda sudah terdaftar di pengajuan Qris',
          type: 'warning',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Maaf ya',
          allowOutsideClick: false
        })
      } else {
        this.onSubmit()
      }

    },
    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if (!isValid) return false

      // validasi pilih foto produk
      if(this.postData.selectFotoProduk == null) {
        this.$app.noty['error']('Harap pilih foto produk terlebih dahulu')
        return
      }

      this.loading = true
      this.$emit('loading', true)

      let router = this.$router

      let formData = this.$app.objectToFormData(this.postData)

      try {
        let { data } = await axios.post('/api/qris/store', formData)
        this.loading = false
        this.$emit('loading', false)

        this.$app.noty[data.status](data.message)

        router.go(-1)
      } catch (error) {
        this.loading = false
        this.$emit('loading', false)
        // if (error.response.status === 422) {
        //   this.validation = error.response.data
        //   return
        // }

        // if (error.response.status === 419) {
        //   this.$app.error('auth session has expire, refreshing the page...')
        //   windows.location.href = '/login'
        //   return
        // }
        this.$app.error(error)
      }
    },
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
      this.isLoading = true

      const constraints = (window.constraints = {
        audio: false,
        video: true,
      })

      navigator.mediaDevices
        .getUserMedia(constraints)
        .then((stream) => {
          this.isLoading = false
          this.$refs.camera.srcObject = stream
        })
        .catch((error) => {
          this.isLoading = false
          alert("May the browser didn't support or there is some errors.")
        })
    },

    stopCameraStream() {
      let tracks = this.$refs.camera.srcObject.getTracks()

      tracks.forEach((track) => {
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
      this.postData.photo = this.$refs.canvas.toDataURL('image/jpeg', 1.0)
    },
    resetPhoto() {
      this.isPhotoTaken = false
      this.isShotPhoto = false
      this.stopCameraStream()
      this.createCameraElement()
    },

    downloadImage() {
      const download = document.getElementById('downloadPhoto')
      const canvas = document
        .getElementById('photoTaken')
        .toDataURL('image/jpeg')
        .replace('image/jpeg', 'image/octet-stream')
      download.setAttribute('href', canvas)
    },
    async loadAllReference() {
      await this.fetchProfilUsaha()
      // await this.getReaktivasi()
      await this.getMasterBank()
      await this.getMasterBusiness()

    },
    async clearAlamat() {
      this.postData.owner_address = null
      this.postData.owner_desa_id = null
      this.postData.owner_kabupaten_id = null
      this.postData.owner_kecamatan_id = null
      this.postData.owner_provinsi_id = {
        id: '31',
        nama: 'DKI JAKARTA',
      }
      this.postData.merchant_address = null
      this.postData.merchant_desa_id = null
      this.postData.merchant_kabupaten_id = null
      this.postData.merchant_kecamatan_id = null
      this.postData.merchant_provinsi_id = {
        id: '31',
        nama: 'DKI JAKARTA',
      }
    },

    //master bank
    async getMasterBank() {
      this.selectBankLoading = true
      try {
        let { data } = await this.$http.post('/api/qris-reference/Bank')
        let mst = data.result
        //map change label bank_name to label text
        mst.map((item) => {
          item.name = item.bank_name
        })
        this.dataMasterBank = mst
        this.selectBankLoading = false
      } catch (error) {
        this.selectBankLoading = false
        this.$app.error(error)
      }
    },
    //master business type
    async getMasterBusiness() {
      this.selectBusinessLoading = true
      try {
        let { data } = await this.$http.post('/api/qris-reference/BusinessType')
        this.dataMasterBusiness = data.result
        this.selectBusinessLoading = false
      } catch (error) {
        this.selectBusinessLoading = false
        this.$app.error(error)
      }
    },

    async fetchProfilUsaha() {
      this.$http
        .get('/api/profil/usaha/all/' + this.$app.user.id + "?verifikasi=1")
        .then((response) => {
          this.dataProfilUsaha = response.data.data
        })
        .catch((error) => {
          // console.log(error)
        })
    },

    async checkMappingStatusJenisUsaha() {
      this.show_jenis_usaha_env = true
      this.$http
        .get('/api/qris/mapping-jenis-usaha-status')
        .then((response) => {
            if (response.data == '0') {
              this.show_jenis_usaha_env = false
              } else {
                this.show_jenis_usaha_env = true
              }
          //
        })
        .catch((error) => {
          // console.log(error)
        })
    },

    async changeProfilUsaha() {
      this.loading = true
      const profilUsaha = this.postData.profil_usaha_id.id
      this.$http
        .get(`/api/profil/usaha/${this.$app.user.id}/${profilUsaha}`)
        .then((response) => {
          const dataUsaha = response.data.data
          const jenisUsaha = response.data.jenis_usaha
          this.loading = false

          this.postData.merchant_name = dataUsaha.nama_komersil
          this.postData.merchant_phone_number = dataUsaha.ponsel
          this.postData.merchant_email = dataUsaha.email
          this.namaJenisUsaha = dataUsaha.jenis_usaha
          this.merchantId = dataUsaha.id
          this.postData.user_id = dataUsaha.user_id

          // update juga data peserta
          this.postData.owner_phone_number = dataUsaha.ponsel
          this.postData.owner_email = dataUsaha.email

          if(dataUsaha.alamat_rumah == 1) {
            this.postData.merchant_address = dataUsaha.user.profil.alamat
            this.postData.merchant_desa_id = dataUsaha.user.profil.kelurahan
            this.postData.merchant_kecamatan_id = dataUsaha.user.profil.kecamatan
            this.postData.merchant_kabupaten_id = dataUsaha.user.profil.kabupaten
          } else {
            this.postData.merchant_address = dataUsaha.alamat_usaha
            this.postData.merchant_desa_id = dataUsaha.kelurahan
            this.postData.merchant_kecamatan_id = dataUsaha.kecamatan
            this.postData.merchant_kabupaten_id = dataUsaha.kabupaten
          }

          // set foto produk
          let tempFotoProduk = []
          dataUsaha.produk.map(function(item) {
            return item.foto.map(function(foto) {
              if(foto.verifikasi == 1) {
                tempFotoProduk.push({
                  id: foto.id,
                  image_url_large: foto.image_url_large,
                  filename: foto.filename
                })
              }
            })
          })
          this.dataFotoProduk = tempFotoProduk
          this.postData.business_description = jenisUsaha?.rincian
        })
        .catch((error) => {
          // console.log(error)
        })
    },

    async getReaktivasi() {
      let nik = this.postData.owner_identification_number.replace('.', '')
      this.$http
        .get(`/backend/peserta-profil-usaha/search?peserta=`)
        .then((response) => {
          const dataUsaha = response.data.data
          if (dataUsaha.length > 0) {
            this.postData.merchant_name = dataUsaha[0].nama_usaha
            this.postData.merchant_address = dataUsaha[0].alamat_usaha
            this.postData.merchant_phone_number = dataUsaha[0].ponsel
            this.postData.merchant_email = dataUsaha[0].email
            this.namaJenisUsaha = dataUsaha[0].jenis_usaha
            this.merchantId = dataUsaha[0].id
            this.postData.profil_usaha_id = dataUsaha[0].id
            this.postData.user_id = dataUsaha[0].user_id
          }
        })
        .catch((error) => {
          this.$app.error(error)
        })
    },
    async fetchDataPeserta() {
      this.$emit('loading', true)
      this.loading = true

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
        //mapping data postData
        this.postData.owner_full_name = dataModel.nama
        this.postData.owner_identification_number = dataModel.nik
        this.postData.owner_npwp = dataModel.npwp ? dataModel.npwp : '-'
        // this.postData.owner_phone_number = dataModel.ponsel
        // this.postData.owner_email = dataModel.email
        this.postData.owner_address = dataModel.alamat

        // alamat
        this.postData.owner_kabupaten_id = dataModel.kabupaten
        this.postData.owner_kecamatan_id = dataModel.kecamatan
        this.postData.owner_desa_id = dataModel.kelurahan

        this.postData.account_holder_name = dataModel.nama

        this.onModelChanged()
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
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
    hasImage(id = null) {
      if (id) {
        return true
      }

      return false
    },
    selectProductPict(pict, id) {
      var input = pict.target
      if (input.files && input.files[0]) {
        if (input.files[0].size > 1024 * 1024 * 10) {
          this.$app.swal({
            title: 'Mohon maaf',
            type: 'warning',
            text: 'File gambar produk total size maksimum 10MB!',
            showCloseButton: false,
            showCancelButton: false,
            confirmButtonClass: 'btn-confirm-cust',
            confirmButtonColor: '#ffffff',
            reverseButtons: true,
          })
          img.reset()
          return false
        }
        //loop this.postData object
        Object.keys(this.postData).forEach((key) => {
          if (key == id) {
            this.postData[key] = URL.createObjectURL(input.files[0])
          }
        })
      }
    },
    removeGambar(id) {
      //loop this.postData object
      Object.keys(this.postData).forEach((key) => {
        if (key == id) {
          this.postData[key] = null
        }
      })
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
        vm.postData.owner_provinsi_id !== null
          ? vm.postData.owner_provinsi_id.id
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
        vm.postData.owner_kabupaten_id !== null
          ? vm.postData.owner_kabupaten_id.id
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
        vm.postData.owner_kecamatan_id !== null
          ? vm.postData.owner_kecamatan_id.id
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
    //for merchant
    onSearchProvinsiMerchant(search, loading) {
      loading(true)
      this.searchProvinsiMerchant(loading, search, this)
    },
    searchProvinsiMerchant: _.debounce((loading, search, vm) => {
      vm.selectProvinsiLoadingMerchant = true
      vm.$http
        .get(vm.$app.route('admin.provinsi.search_all', { q: search }))
        .then((res) => {
          vm.dataProvinsiMerchant = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataProvinsiMerchant = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectProvinsiLoadingMerchant = false
        })
    }, 850),
    startSearchProvinsiMerchant() {
      this.onSearchProvinsiMerchant('', () => {})
    },
    onSearchKabupatenMerchant(search, loading) {
      loading(true)
      this.searchKabupatenMerchant(loading, search, this)
    },
    searchKabupatenMerchant: _.debounce((loading, search, vm) => {
      let prov =
        vm.postData.merchant_provinsi_id !== null
          ? vm.postData.merchant_provinsi_id.id
          : null
      vm.selectKabupatenLoadingMerchant = true
      vm.$http
        .get(
          vm.$app.route('admin.kabupaten.search_all', { q: search, prov: prov })
        )
        .then((res) => {
          vm.dataKabupatenMerchant = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKabupatenMerchant = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKabupatenLoadingMerchant = false
        })
    }, 850),
    startSearchKabupatenMerchant() {
      this.onSearchKabupatenMerchant('', () => {})
    },
    onSearchKecamatanMerchant(search, loading) {
      loading(true)
      this.searchKecamatanMerchant(loading, search, this)
    },
    searchKecamatanMerchant: _.debounce((loading, search, vm) => {
      let kab =
        vm.postData.merchant_kabupaten_id !== null
          ? vm.postData.merchant_kabupaten_id.id
          : null
      vm.selectKecamatanLoadingMerchant = true
      vm.$http
        .get(
          vm.$app.route('admin.kecamatan.search_all', { q: search, kab: kab })
        )
        .then((res) => {
          vm.dataKecamatanMerchant = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKecamatanMerchant = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKecamatanLoadingMerchant = false
        })
    }, 850),
    startSearchKecamatanMerchant() {
      this.onSearchKecamatanMerchant('', () => {})
    },
    onSearchKelurahanMerchant(search, loading) {
      loading(true)
      this.searchKelurahanMerchant(loading, search, this)
    },
    searchKelurahanMerchant: _.debounce((loading, search, vm) => {
      let kec =
        vm.postData.merchant_kecamatan_id !== null
          ? vm.postData.merchant_kecamatan_id.id
          : null
      vm.selectKelurahanLoadingMerchant = true
      vm.$http
        .get(
          vm.$app.route('admin.kelurahan.search_all', { q: search, kec: kec })
        )
        .then((res) => {
          vm.dataKelurahanMerchant = res.data.items
          return res.data.items
        })
        .then((data) => {
          vm.dataKelurahanMerchant = data
        })
        .catch((error) => {})
        .finally(() => {
          loading(false)
          vm.selectKelurahanLoadingMerchant = false
        })
    }, 850),
    startSearchKelurahanMerchant() {
      this.onSearchKelurahanMerchant('', () => {})
    },
    // set ketika onlick tombol pilih di foto produk
    setSelectedFotoProduk(id) {
      this.postData.selectFotoProduk = _.find(this.dataFotoProduk, function(item){
        return item.id == id
      })
    },
    photoProductCheck(photo) {
      return this.postData.selectFotoProduk?.id == photo?.id
    }
  },
}
</script>

<style lang="scss">
.hide-me {
  display: none;
}
.product-image {
  position: relative;
  height: auto;
  box-sizing: border-box;
  display: inline-block;
  line-height: normal !important;
  padding: 10px 5px;
  border-width: initial;
  border-style: none;
  border-color: initial;
  border-image: initial;
  background: none;
  overflow: hidden;

  label {
    cursor: pointer;
  }
  label[for*='has-image'] {
    cursor: default;
    .image-icon {
      display: none;
    }
  }

  .product-image-container {
    // width: 160px;
    .image-square {
      height: 150px;
      width: 100%;
      position: relative;
      background-color: rgb(255, 255, 255);
      background-size: contain;
      border-radius: 10px;
      border-image: initial;
      border: 1px dashed rgba(151, 151, 151, 0.3);
      background-repeat: no-repeat;
      background-position: center center;
      overflow: hidden;
      .img-product {
        object-fit: cover;
        object-position: 50% 50%;
        min-width: 100%;
        height: 100%;
      }
    }
  }
  .btn-remove-pict {
    cursor: pointer;
    position: absolute;
    top: 20px;
    right: 15px;
    opacity: 0.5;
    &:hover {
      opacity: 1;
    }
  }
  .image-icon {
    display: inline-block;
    width: 64px;
    height: 64px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.5;
    background-size: contain;
    background-position: center center;
    background-repeat: no-repeat;
    background-image: url('/assets/jakpreneur/imgplaceholder.svg');
  }
}
.web-camera-container {
  margin-top: 2rem;
  margin-bottom: 2rem;
  padding: 2rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  border: 1px solid #ccc;
  border-radius: 4px;
  width: 500px;

  .camera-button {
    margin-bottom: 2rem;
  }

  .camera-box {
    .camera-shutter {
      opacity: 0;
      width: 450px;
      height: 337.5px;
      background-color: #fff;
      position: absolute;

      &.flash {
        opacity: 1;
      }
    }
  }

  .camera-shoot {
    margin: 1rem 0;

    button {
      height: 60px;
      width: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 100%;

      img {
        height: 35px;
        object-fit: cover;
      }
    }
  }

  .camera-loading {
    overflow: hidden;
    height: 100%;
    position: absolute;
    width: 100%;
    min-height: 150px;
    margin: 3rem 0 0 -1.2rem;

    ul {
      height: 100%;
      position: absolute;
      width: 100%;
      z-index: 999999;
      margin: 0;
    }

    .loader-circle {
      display: block;
      height: 14px;
      margin: 0 auto;
      top: 50%;
      left: 100%;
      transform: translateY(-50%);
      transform: translateX(-50%);
      position: absolute;
      width: 100%;
      padding: 0;

      li {
        display: block;
        float: left;
        width: 10px;
        height: 10px;
        line-height: 10px;
        padding: 0;
        position: relative;
        margin: 0 0 0 4px;
        background: #999;
        animation: preload 1s infinite;
        top: -50%;
        border-radius: 100%;

        &:nth-child(2) {
          animation-delay: 0.2s;
        }

        &:nth-child(3) {
          animation-delay: 0.4s;
        }
      }
    }
  }
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }

  @keyframes preload {
    0% {
      opacity: 1;
    }
    50% {
      opacity: 0.4;
    }
    100% {
      opacity: 1;
    }
  }
}
</style>
