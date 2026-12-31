<template>
  <div v-if="model">
    <b-form-group :label-cols="colLabel">
      <template slot="label">
        Kategori ( Jenis Usaha )
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-input class="hide-me" :required="!model.jenis_usaha"></b-input>
      <b-input class="hide-me" v-model= "model.id_jenis_usaha"></b-input>
      <b-input class="hide-me" v-model= "model.kode_kbli"></b-input>
      <v-select2
        id="jenis_usaha"
        label="jenis_usaha"
        required
        class="style-chooser p-0 col"
        v-model="model.jenis_usaha"
        :options="dataJenisUsaha"
        :class="{ 'is-invalid': errors.has('jenis_usaha') }"
        v-validate="'required'"
        data-vv-name="jenis_usaha"
        data-vv-as="Jenis Usaha"
        :reduce="jenis_usaha => model.jenis_usaha"
      >
        <template slot="no-options">Pilih Jenis Usaha</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.jenis_usaha }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">
            {{ option.jenis_usaha }}
          </div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('jenis_usaha')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="nib"
      :label-cols="colLabel"
      :feedback="feedback('nib')"
    >
      <template slot="label"> NIB (Tidak Wajib) </template>
      <b-form-input
        id="nib"
        name="nib"
        placeholder
        v-model="model.nib"
        class=""
        data-vv-name="nib"
        data-vv-as="NIB"
        :readonly="nibReadonly"
      ></b-form-input>
    </b-form-group>

    <b-form-group :label-cols="colLabel">
      <template slot="label">
        Status Badan Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>

      <b-form-input
        v-if="!addForm"
        id="status_badan_usaha"
        name="status_badan_usaha"
        placeholder
        v-model="model.status_badan_usaha"
        readonly
        class=""
        data-vv-name="status_badan_usaha"
        data-vv-as="Status Badan Usaha"
      ></b-form-input>

      <v-select2
        v-else
        id="select_status_badan_usaha"
        label="status_badan_usaha"
        required
        class="style-chooser p-0 col"
        v-model="model.status_badan_usaha"
        :options="dataStatusBadanUsaha"
        :class="{ 'is-invalid': errors.has('status_badan_usaha') }"
        data-vv-name="status_badan_usaha"
        data-vv-as="Status Badan Usaha"
      >
        <template slot="no-options">Pilih Status Badan Usaha</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>

      <invalid-feedback
        :error="errors.first('status_badan_usaha')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="nama_lengkap_perusahaan"
      :label-cols="colLabel"
      :feedback="feedback('nama_lengkap_perusahaan')"
    >
      <template slot="label">
        Nama Lengkap Usaha / Perusahaan
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-input
        id="nama_lengkap_perusahaan"
        name="nama_lengkap_perusahaan"
        placeholder="PT ABC"
        v-model="model.nama_lengkap_perusahaan"
        :class="{ 'is-invalid': errors.has('nama_lengkap_perusahaan') }"
        v-validate="'required'"
        data-vv-name="nama_lengkap_perusahaan"
        data-vv-as="Nama Lengkap Usaha"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('nama_lengkap_perusahaan')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="nama_lengkap_perusahaan"
      :label-cols="colLabel"
      :feedback="feedback('nama_lengkap_perusahaan')"
    >
      <template slot="label">
        Nama Komersil / Brand Produk
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-input
        id="nama_komersil"
        name="nama_komersil"
        placeholder
        required
        v-model="model.nama_komersil"
        :class="{ 'is-invalid': errors.has('nama_komersil') }"
        v-validate="'required'"
        data-vv-name="nama_komersil"
        data-vv-as="Nama Komersil Perusahaan"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('nama_komersil')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="modal_usaha"
      :label-cols="colLabel"
      :feedback="feedback('modal_usaha')"
    >
      <template slot="label">
        Modal Awal Usaha (Rp.)
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <currency-input
        id="modal_usaha"
        name="modal_usaha"
        :class="{ 'is-invalid': errors.has('modal_usaha') }"
        class="form-control"
        required
        :decimal-length="0"
        v-model="model.modal_usaha"
        currency="IDR"
        locale="id"
        v-validate="'required'"
        data-vv-name="modal_usaha"
        data-vv-as="Modal Awal Usaha"
      >
      </currency-input>
      <invalid-feedback :error="errors.first('modal_usaha')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="total_omset"
      :label-cols="colLabel"
      :feedback="feedback('total_omset')"
    >
      <template slot="label">
        Total Omset per tahun (Rp.)
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <currency-input
        id="total_omset"
        name="total_omset"
        :class="{ 'is-invalid': errors.has('total_omset') }"
        class="form-control"
        required
        :decimal-length="0"
        v-model="model.total_omset"
        currency="IDR"
        locale="id"
        v-validate="'required'"
        data-vv-name="total_omset"
        data-vv-as="Total Omset per Tahun"
      >
      </currency-input>
      <invalid-feedback :error="errors.first('total_omset')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="tenaga_kerja"
      :label-cols="colLabel"
      :feedback="feedback('tenaga_kerja')"
    >
      <template slot="label">
        Tenaga Kerja
      </template>
      <b-form-input
        id="tenaga_kerja"
        name="tenaga_kerja"
        type="number"
        placeholder="Jumlah Tenaga Kerja"
        v-model="model.tenaga_kerja"
        data-vv-name="tenaga_kerja"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('tenaga_kerja')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="npwp"
      :label-cols="colLabel"
      :feedback="feedback('npwp')"
    >
      <template slot="label">
        NPWP Badan Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-input
        v-mask="'##.###.###.#-###.###'"
        placeholder="00.111.222.3-444.000"
        v-model="model.npwp"
        name="npwp"
      ></b-form-input>
      <invalid-feedback :error="errors.first('npwp')"></invalid-feedback>
      <b-form-checkbox
        id="check-npwp-usaha"
        v-model="checkStatusNpwpUsaha"
        name="check-npwp-usaha"
        value="1"
        unchecked-value="0"
        @change="changeCheckboxNpwpUsaha"
      >
        Saya tidak mempunyai NPWP badan usaha
      </b-form-checkbox>
    </b-form-group>

    <b-form-group
      label-for="mulai_beroperasi"
      :label-cols="colLabel"
      :feedback="feedback('mulai_beroperasi')"
    >
      <template slot="label">
        Mulai Beroperasi
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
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
          :class="{ 'is-invalid': errors.has('mulai_beroperasi') }"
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
      <invalid-feedback
        :error="errors.first('mulai_beroperasi')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="colLabel">
      <template slot="label">
        Tempat Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-input class="hide-me" :required="!model.tempat_usaha"></b-input>
      <v-select2
        id="tempat_usaha"
        label="nama"
        required
        class="style-chooser p-0 col"
        v-model="model.tempat_usaha"
        :options="dataTempatUsaha"
        :class="{ 'is-invalid': errors.has('tempat_usaha') }"
        v-validate="'required'"
        data-vv-name="tempat_usaha"
        data-vv-as="Tempat Usaha"
      >
        <template slot="no-options">Pilih Tempat Usaha</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback
        :error="errors.first('tempat_usaha')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="alamat_rumah"
      :label-cols="3"
      :feedback="feedback('alamat_rumah')"
    >
      <b-form-checkbox v-model="model.alamat_rumah" switch size="lg">
        <span class="h5 text-primary">
          Apakah alamat usaha sama dengan alamat rumah?
        </span>
      </b-form-checkbox>
    </b-form-group>

    <!-- Alamat Usaha -->
    <b-form-group :label-cols="colLabel">
      <ve-loading
        :active="loadingAlamat"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
      <template slot="label">
        Alamat Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-if="model.alamat_rumah == 1">
          <b-col lg="12" md="12" sm="12">
            <b-card bg-variant="primary" class="rounded alamat-rumah">
              <b-row>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kabupaten</div>
                  <div>
                    {{ loadingAlamat ? 'loading...' : model.kabupaten }}
                  </div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kecamatan</div>
                  <div>
                    {{ loadingAlamat ? 'loading...' : model.kecamatan }}
                  </div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kelurahan</div>
                  <div>
                    {{ loadingAlamat ? 'loading...' : model.kelurahan }}
                  </div>
                </b-col>
                <b-col lg="12" md="12" sm="12" class="mt-2">
                  <div class="label-small">Alamat Lengkap</div>
                  <div>
                    {{
                      loadingAlamat
                        ? 'loading...'
                        : model.alamat +
                          ', RT .' +
                          model.no_rt +
                          ', RW.' +
                          model.no_rw
                    }}
                  </div>
                </b-col>
              </b-row>
            </b-card>
          </b-col>
        </b-row>
        <!-- Else Switch -->
        <div v-else>
          <b-row>
            <b-col lg="6" md="6" sm="12" v-if="false">
              <b-form-group label="Provinsi">
                <b-input class="hide-me" :required="!model.provinsi"></b-input>
                <v-select2
                  id="provinsi"
                  label="nama"
                  required
                  v-model="model.alamat_usaha.provinsi"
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
                <b-input class="hide-me"></b-input>
                <v-select2
                  id="kabupaten"
                  label="nama"
                  required
                  v-model="model.alamat_usaha.kabupaten"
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
                <b-input class="hide-me"></b-input>
                <v-select2
                  id="kecamatan"
                  label="nama"
                  required
                  v-model="model.alamat_usaha.kecamatan"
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
                <b-input class="hide-me"></b-input>
                <v-select2
                  id="kelurahan"
                  label="nama"
                  required
                  v-model="model.alamat_usaha.kelurahan"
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
            <b-col lg="3" md="3" sm="12">
              <b-form-group label="RT">
                <b-form-input
                  required
                  v-model="model.alamat_usaha.no_rt"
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
            <b-col lg="3" md="3" sm="12">
              <b-form-group label="RW">
                <b-form-input
                  required
                  v-model="model.alamat_usaha.no_rw"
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
          </b-row>
          <b-form-group
            description="Di isi nama gedung/tempat, nama jalan, nomor"
          >
            <b-form-textarea
              required
              v-model="model.alamat_usaha.alamat_usaha"
              placeholder="Alamat Tempat Usaha"
              :class="{ 'is-invalid': errors.has('alamat_usaha') }"
              v-validate="'required'"
              data-vv-name="alamat_usaha"
              data-vv-as="Alamat Usaha"
              @input="changeMapEsri"
              @change="changeSearchMap"
            >
              {{ model.alamat_usaha.alamat_usaha }}
            </b-form-textarea>
            <invalid-feedback
              :error="errors.first('alamat_usaha')"
            ></invalid-feedback>
          </b-form-group>
        </div>
      </div>
    </b-form-group>

    <b-form-group :label-cols="colLabel">
      <ve-loading
        :active="loadingAlamat"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="65"
      ></ve-loading>
    </b-form-group>

    <b-container class="mb-2">
      <b-row class="center justify-content-md-center">
        <div class="alert alert-info">
          <h5>Silahkan cari alamat usaha anda pada peta dibawah ini!</h5>
        </div>
        <Petacitata
          style="height: 400px"
          :model="model"
          @changeSearch="changeMapEsri(event)"
        ></Petacitata>
      </b-row>
    </b-container>

    <b-form-group
      class="mt-4"
      label="Telepon"
      label-for="ponsel"
      :label-cols="colLabel"
      :feedback="feedback('ponsel')"
      description="Nomor Ponsel diharapkan sama dengan Nomor WA (WhatsApp)"
    >
      <template slot="label">
        Ponsel
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <b-form-input
        id="ponsel"
        name="ponsel"
        required
        v-model="model.ponsel"
        v-mask="'################'"
        :class="{ 'is-invalid': errors.has('ponsel') }"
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
      <template slot="label"> Email (Tidak wajib) </template>
      <b-form-input
        id="email"
        name="email"
        type="email"
        v-model="model.email"
        :class="{ 'is-invalid': errors.has('email') }"
        data-vv-name="email"
        data-vv-as="Email"
      ></b-form-input>
      <invalid-feedback :error="errors.first('email')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label="Website Utama"
      label-for="website_utama"
      :label-cols="colLabel"
      :feedback="feedback('website_utama')"
    >
      <template slot="label"> Website Utama (Tidak wajib) </template>
      <b-form-input
        id="website_utama"
        name="website_utama"
        type="text"
        v-model="model.website_utama"
        :class="{ 'is-invalid': errors.has('website_utama') }"
        data-vv-name="website_utama"
        data-vv-as="Website Utama"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('website_utama')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label="Alamat Usaha Online"
      label-for="website"
      :label-cols="colLabel"
      :feedback="feedback('website')"
    >
      <template slot="label">
        Alamat Usaha Online (Tidak Wajib)
      </template>
      <ve-loading
        :active="loadingReference"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="35"
      ></ve-loading>
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row
          v-for="(website, index) in model.websites"
          :key="index"
          class="mb-3"
        >
          <b-col cols="12" lg="4">
            <b-form-group
              label="Media Pemasaran Online "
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
                      <img
                        :src="`/assets/ref-icon/${option.code}.png`"
                        alt=""
                        width="24px"
                      />
                    </b-col>
                    <b-col lg="10">
                      <div class="d-center pl-2 small">{{ option.nama }}</div>
                    </b-col>
                  </b-row>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <b-row
                    no-gutters
                    class="item-opt-selected text-left selected text-truncate"
                  >
                    <b-col lg="2">
                      <img
                        :src="`/assets/ref-icon/${option.code}.png`"
                        alt=""
                        width="24px"
                      />
                    </b-col>
                    <b-col lg="10">
                      <div class="d-center pl-4 text-dark">
                        {{ option.nama }}
                      </div>
                    </b-col>
                  </b-row>
                </template>
              </v-select2>
            </b-form-group>
          </b-col>
          <b-col cols="12" lg="4">
            <b-form-group
              label="Nama usaha"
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
          <b-col :cols="lebihDariSatu ? 10 : 12" :lg="lebihDariSatu ? 4 : 4">
            <b-form-group
              label="URL Toko atau ID"
              label-for="website"
              :feedback="feedback('website')"
              class="mb-1"
            >
              <b-input-group class="mb-2">
                <b-form-input
                  id="website"
                  name="website"
                  type="text"
                  v-model="website.url"
                  :state="state('website')"
                  autocomplete="off"
                ></b-form-input>
              </b-input-group>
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
              @click="removeWebsite(website)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge
          pill
          variant="success"
          size="md"
          @click="addWebsite"
          class="btn-add-market mt-2"
        >
          <i class="fe fe-plus"></i> Tambah Alamat Usaha Online
        </b-badge>
        <div class="mt-6">
          <div class="info-pengisian-url text-primary">
            <h6 class="mb-1">Contoh :</h6>
            <b-row class="info-web small">
              <b-col lg="2" sm="4" class="small"> Sosial Media </b-col>
              <b-col lg="10" sm="8" class="small">
                URL Toko (https://instagram.com/<b>namatoko</b>)
              </b-col>
              <b-col lg="2" sm="4" class="small"> Website </b-col>
              <b-col lg="10" sm="8" class="small">
                URL Toko (https://website.com)
              </b-col>
              <b-col lg="2" sm="4" class="small"> E-Commerce </b-col>
              <b-col lg="10" sm="8" class="small">
                URL Toko (https://tokopedia.com/<b>namatoko</b>)
              </b-col>
            </b-row>
          </div>
        </div>
      </div>
    </b-form-group>
    <!-- Katalog Produk -->
    <b-form-group
      label="Katalog Produk"
      label-for="katalog_produk"
      :label-cols="colLabel"
      :feedback="feedback('katalog_produk')"
    >
      <template slot="label">
        Katalog Produk
        <b-badge pill variant="danger" class="ml-2 badge-required">
          Wajib
        </b-badge>
      </template>
      <i>
        <p>*Data ini akan di tampilkan pada <b>Menu Katalog</b> Jakpreneur</p>
      </i>
      <!-- <ve-loading :active="loadingKatalog" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading> -->
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row
          v-for="(kp, index) in model.katalog_produks"
          :key="index"
          class="mb-3"
        >
          <b-col cols="12" lg="12">
            <b-form-group
              label="Nama Produk / Merek"
              label-for="nama_produk"
              :feedback="feedback('nama_produk')"
              class="mb-1"
              description="Nama produk terdiri dari jenis produk, merek, dan keterangan seperti warna, bahan, atau tipe."
            >
              <b-form-input
                id="nama_produk"
                name="nama_produk"
                type="text"
                :class="{ 'is-invalid': errors.has('nama_produk') }"
                v-validate="'required'"
                required
                data-vv-name="nama_produk"
                data-vv-as="Nama Produk"
                v-model="kp.nama_produk"
                :state="state('nama_produk')"
                autocomplete="off"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('nama_produk')"
              ></invalid-feedback>
            </b-form-group>
          </b-col>

          <b-col cols="12" lg="12">
            <b-form-group
              label="Deskripsi"
              label-for="deskripsi"
              :feedback="feedback('deskripsi')"
              class="mb-1"
            >
              <b-form-input
                id="deskripsi"
                name="deskripsi"
                required
                type="text"
                v-model="kp.deskripsi"
                :state="state('deskripsi')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="12" lg="12">
            <b-form-group
              label="Harga"
              label-for="harga"
              :feedback="feedback('harga')"
            >
              <currency-input
                class="form-control"
                required
                :decimal-length="0"
                :value="kp.harga"
                @change="updateHarga(index)"
                v-model="kp.hargaAsli"
                currency="IDR"
                locale="id"
              >
              </currency-input>
              <div class="mt-4">
                <div class="d-flex">
                  <c-switch
                    v-model="kp.hasDiskon"
                    @change="resetDiskon(index)"
                  ></c-switch>
                  <span class="ml-2 small text-info">
                    Apakah produk mempunyai diskon?
                  </span>
                </div>
              </div>
            </b-form-group>
          </b-col>

          <b-col cols="12" lg="12" v-if="kp.hasDiskon">
            <b-form-group
              label="Diskon"
              label-for="diskon"
              :feedback="feedback('diskon')"
              class="mb-1"
            >
              <div class="my-4">
                <div class="d-flex">
                  <c-switch
                    v-model="kp.diskonIsManual"
                    @change="resetDiskon(index)"
                  ></c-switch>
                  <span class="ml-2 small text-info">Input diskon manual</span>
                </div>
              </div>
              <b-row>
                <b-col cols="6" v-if="kp.diskonIsManual">
                  <currency-input
                    class="form-control"
                    required
                    :decimal-length="0"
                    @change="updateDiscount(index, 'manual')"
                    v-model="kp.diskon"
                    currency="IDR"
                    locale="id"
                  >
                  </currency-input>
                </b-col>
                <b-col cols="6" v-else>
                  <b-input-group>
                    <b-form-input
                      id="fielddiskon"
                      name="fielddiskon"
                      :required="kp.hasDiskon"
                      min="1"
                      max="100"
                      type="number"
                      @change="updateDiscount(index, 'persen')"
                      v-model="kp.diskonPersen"
                      v-mask="'###'"
                      placeholder="Contoh : 50"
                      class="col-12"
                    ></b-form-input>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-percent"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                </b-col>
                <b-col cols="6">
                  <currency-input
                    class="col-12 form-control ml-4 font-weight-bold"
                    id="harga_diskon"
                    name="harga_diskon"
                    :readonly="true"
                    v-model="kp.harga"
                    :decimal-length="0"
                    currency="IDR"
                    locale="id"
                    placeholder="Total Harga"
                  ></currency-input>
                </b-col>
              </b-row>
            </b-form-group>
          </b-col>
          <!-- -Foto Produk -->
          <b-col cols="12" lg="12">
            <b-form-group
              label="Foto Produk"
              label-for="foto_produk"
              :label-cols="3"
              :feedback="feedback('foto_produk')"
            >
              <b-row class="foto_produk_group pt-2 pb-2">
                <template v-for="(photo, indexFoto) in kp.foto_produk">
                  <div class="product-image" :key="indexFoto">
                    <label
                      :ref="`labelImg_${index}_${indexFoto}`"
                      :for="`produk_${index}_${indexFoto}`"
                    >
                      <div class="product-image-container">
                        <div class="image-square">
                          <span
                            :ref="`imgIcon_${index}_${indexFoto}`"
                            class="image-icon"
                          >
                          </span>
                          <b-form-file
                            :id="`produk_${index}_${indexFoto}`"
                            :ref="`imgProduk_${index}_${indexFoto}`"
                            class="d-none"
                            accept="image/*"
                            value=""
                            @change="selectProductPict"
                          >
                          </b-form-file>
                          <b-img
                            :src="model.photos[index][indexFoto].image_url"
                            fluid
                            class="img-product"
                            width="100%"
                          ></b-img>
                        </div>
                      </div>
                    </label>
                    <h3
                      class="btn-remove-pict"
                      v-if="
                        hasImage(photo.id, indexFoto) ||
                          model.photos[index][indexFoto].image_url != null
                      "
                    >
                      <b-badge
                        @click="removeGambar(index, indexFoto)"
                        pill
                        variant="danger"
                        v-b-tooltip.hover
                        title="Hapus Gambar"
                      >
                        <i class="fe fe-trash"></i>
                      </b-badge>
                    </h3>
                  </div>
                </template>

                <!-- <b-card id="banner-form">
                  <b-form-group
                    label="Gambar"
                    label-for="image"
                    :label-cols="3"
                    :feedback="feedback('image')"
                    description="Rasio gambar 1 : 1"
                  >
                    <image-cropper
                      size="md"
                      quality="med"
                      @process="onProcess"
                    >
                      <b-img
                        class="image-preview"
                        :src="image_preview"
                      ></b-img>
                    </image-cropper>
                  </b-form-group>
                </b-card> -->

                <div class="small text-muted">
                  Format gambar .jpg .jpeg .png dan ukuran maksimal 10 Mb
                </div>
              </b-row>
            </b-form-group>
          </b-col>

          <b-col v-if="lebihDariSatuKP" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeKP(kp)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge
          v-if="!maxKP"
          pill
          variant="success"
          size="md"
          @click="addKP"
          class="btn-add-market mt-2"
        >
          <i class="fe fe-plus"></i> Tambah Produk
        </b-badge>
        <div class="mt-6"></div>
      </div>
    </b-form-group>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'
import Petacitata from '@/backend/views/parts/reaktivasi/Maps'
import ImageCropper from '../components/ImageCropper'

export default {
  name: 'FormProfilUsahaNew',
  components: {
    Petacitata,
    ImageCropper
  },
  // mixins: [form],
  inject: ['getParentValidator'],
  props: {
    peserta: {
      type: String,
      default: null
    },
    id: {
      type: [Number, String],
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
    }
  },
  data() {
    return {
      nibReadonly: false,
      addForm: true,
      image_preview: null,
      mapReaload: false,
      loading: false,
      resourceRoute: 'peserta',
      maksimalKP: 4,
      checkStatusNpwpUsaha: 0,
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
        { id: 'PT Perorangan', nama: 'PT Perorangan' },
        { id: 'Lainnya', nama: 'Lainnya' }
      ],
      dataTempatUsaha: [
        { id: 'BANGUNAN KHUSUS USAHA', nama: 'BANGUNAN KHUSUS USAHA' },
        { id: 'BANGUNAN CAMPURAN', nama: 'BANGUNAN CAMPURAN' },
        { id: 'KAKI lIMA', nama: 'KAKI LIMA' },
        { id: 'KELILING', nama: 'KELILING' },
        { id: 'LAINNYA', nama: 'LAINNYA' }
      ],
      dataBantuan: [],
      dataWeb: [],
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        maxDate: 'today'
      },
      optionsStatusOperasional: [
        { value: 1, text: 'Beroperasi' },
        { value: 0, text: 'Tidak Beroperasi' }
      ],
      photos: [
        { image_url: null },
        { image_url: null },
        { image_url: null },
        { image_url: null },
        { image_url: null }
      ],

      dataprofilPeserta: {
        kabupaten: null,
        kecamatan: null,
        kelurahan: null,
        alamat: null,
        no_rt: null,
        no_rw: null
      },
      selectedUserJenisUsaha: null,
      listNib: []
    }
  },
  computed: {
    lebihDariSatu() {
      if (this.model.websites.length > 1) return true
      return false
    },

    lebihDariSatuKP() {
      if (this.model.katalog_produks.length > 1) return true
      return false
    },

    maxKP() {
      if (this.model.katalog_produks.length > this.maksimalKP) return true
      return false
    }
  },
  watch: {
    image: function(n, o) {
      if (n) {
        this.image_preview = n.inputURL
      }
    },
    'model.provinsi': function() {
      if (!this.model.provinsi) {
        this.model.kabupaten = null
      }
    },
    'model.alamat_usaha.provinsi': function() {
      if (!this.model.alamat_usaha.provinsi) {
        this.model.alamat_usaha.kabupaten = null
      }
    },
    'model.kabupaten': function() {
      if (!this.model.kabupaten) {
        this.model.kecamatan = null
      }
    },
    'model.alamat_usaha.kabupaten': function() {
      if (!this.model.alamat_usaha.kabupaten) {
        this.model.alamat_usaha.kecamatan = null
      }
    },
    'model.kecamatan': function() {
      if (!this.model.kecamatan) {
        this.model.kelurahan = null
      }
    },
    'model.alamat_rumah': function() {
      if (this.model.alamat_rumah) {
        //mapping alamat usaha kelurahan
        this.mappingWilayah(
          this.dataprofilPeserta.kelurahan,
          this.dataprofilPeserta.kecamatan,
          this.dataprofilPeserta.kabupaten,
          this.dataprofilPeserta.alamat
        )
        this.mapReaload = true
      } else {
        this.clearAlamat()
        this.mapReaload = false
      }
    }
  },
  async created() {
    this.$validator = this.getParentValidator
    await this.loadAllReference()
    await this.fetchDataPeserta()
    // if (this.$app.profil.ktp_jakarta) {
    //   this.$set(this.model.alamat_usaha, 'provinsi', {
    //     id: '31',
    //     nama: 'DKI JAKARTA',
    //   })
    // } else {
    //   this.$set(this.model.alamat_usaha, 'provinsi', {
    //     id: '31',
    //     nama: 'DKI JAKARTA',
    //   })
    // }
    if (!this.isNew) {
      if (this.model.websites.length == 0) {
        this.model.websites = [{ id: null, jenis: null, nama: null, url: null }]
      }
    }
  },
  mounted() {
    if (this.mapReaload) {
      this.changeMapEsri()
      this.changeSearchMap()
    }
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    async mappingWilayah(namaKelurahan, namaKecamatan, namaKabupaten, alamat) {
      //mapping address kelurahan
      await this.$http
        .get('/api/kelurahan/search-by-name', {
          params: {
            name: namaKelurahan,
            kec: namaKecamatan,
            kab: namaKabupaten
          }
        })
        .then(response => {
          let data = response.data
          this.model.alamat_usaha.alamat_usaha = alamat
          this.model.alamat_usaha.kelurahan = {
            id: data.kelurahan_id,
            nama: data.nama_kelurahan
          }
          this.model.alamat_usaha.kecamatan = {
            id: data.kecamatan_id,
            nama: data.nama_kecamatan
          }
          this.model.alamat_usaha.kabupaten = {
            id: data.kabupaten_id,
            nama: data.nama_kabupaten
          }
          this.model.alamat_usaha.provinsi = {
            id: data.provinsi_id,
            nama: data.nama_provinsi
          }
          this.model.alamat_usaha.no_rt = this.dataprofilPeserta.no_rt
          this.model.alamat_usaha.no_rw = this.dataprofilPeserta.no_rw

          this.model.alamat = this.dataprofilPeserta.alamat
          this.model.kelurahan = this.dataprofilPeserta.kelurahan
          this.model.kabupaten = this.dataprofilPeserta.kabupaten
          this.model.kecamatan = this.dataprofilPeserta.kecamatan
          this.model.no_rt = this.dataprofilPeserta.no_rt
          this.model.no_rw = this.dataprofilPeserta.no_rw
          // this.model.provinsi = { id: '31', nama: 'DKI JAKARTA' }
        })
      this.changeMapEsri()
      this.changeSearchMap()
    },
    changeMapEsri() {
      var inputSearch = document.getElementsByClassName('esri-input')[0]
      //add value to input search
      inputSearch.value = this.model.alamat
    },
    changeSearchMap() {
      //action click to div id
      var divSearch = document.getElementById('searchMapEsri')
      divSearch.click()
    },
    hasImage(id = null, index) {
      if (id) {
        if (this.$refs[`labelImg_${id}`]) {
          this.$refs[`labelImg_${id}`][0].setAttribute('for', [
            `produk_${id} has-image`
          ])
          return true
        }
      }

      return false
    },
    updateHarga(index) {
      let hargaAsli = this.model.katalog_produks[index].hargaAsli
      this.model.katalog_produks[index].harga =
        hargaAsli - this.model.katalog_produks[index].diskon
    },
    updateDiscount(index, type = 'persen') {
      let hargaAsli = this.model.katalog_produks[index].hargaAsli
      if (type == 'persen') {
        let diskonPersen = this.model.katalog_produks[index].diskonPersen
        this.model.katalog_produks[index].diskon =
          hargaAsli * (diskonPersen / 100)
      }
      this.model.katalog_produks[index].harga =
        hargaAsli - this.model.katalog_produks[index].diskon
    },
    resetDiskon(index) {
      this.model.katalog_produks[index].diskon = 0
      this.model.katalog_produks[index].diskonPersen = 0
      this.model.katalog_produks[index].harga = this.model.katalog_produks[
        index
      ].hargaAsli
    },
    changeCheckboxNpwpUsaha() {
      return (this.model.npwp =
        this.checkStatusNpwpUsaha == 0 ? '00.000.000.0-000.000' : '')
    },
    selectProductPict(pict) {
      let vm = this
      var input = pict.target
      var id = pict.target.id.split('_').slice(-2)
      var idProduk = id[0]
      var idFoto = id[1]
      let label = [...vm.$refs[`labelImg_${idProduk}_${idFoto}`]].shift()
      let img = [...vm.$refs[`imgProduk_${idProduk}_${idFoto}`]].shift()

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
            reverseButtons: true
          })
          img.reset()
          return false
        }

        var reader = new FileReader()
        reader.onload = e => {
          vm.model.katalog_produks[idProduk].foto_produk[
            idFoto
          ].id = `${idProduk}_${idFoto}`
          vm.model.katalog_produks[idProduk].foto_produk[idFoto].file =
            input.files[0]
          vm.model.photos[idProduk][idFoto].image_url = e.target.result
          label.setAttribute('for', [`produk_${idProduk}_${idFoto} has-image`])
        }
        reader.readAsDataURL(input.files[0])
      }
    },
    removeGambar(idProduk, idFoto) {
      this.model.katalog_produks[idProduk].foto_produk[idFoto].id = null
      this.model.katalog_produks[idProduk].foto_produk[idFoto].file = null
      this.model.photos[idProduk][idFoto].image_url = null
      this.$refs[`labelImg_${idProduk}_${idFoto}`][0].setAttribute('for', [
        `produk_${idProduk}_${idFoto}`
      ])
      this.$refs[`imgProduk_${idProduk}_${idFoto}`][0].reset()
    },
    removeWebsite(item) {
      let index = this.model.websites.indexOf(item)
      this.model.websites.splice(index, 1)
    },
    addWebsite() {
      this.model.websites.push({
        jenis: null,
        nama: null,
        url: null
      })
    },

    async removeKP(item) {
      let hapusProduk = await this.$http
        .get(this.$app.route('api.produkUsaha.delete-by-id', {
          idProfilUsaha:this.id,
          nama_produk:item.nama_produk
        }))
        if(hapusProduk.data.status){
          let index = this.model.katalog_produks.indexOf(item)
          this.model.katalog_produks.splice(index, 1)
          this.$app.swal({
            type: 'success',
            title: 'SUKSES',
            text: hapusProduk.data.message
          })
        }else{
          let index = this.model.katalog_produks.indexOf(item)
          this.model.katalog_produks.splice(index, 1)
        }
    },
    addKP() {
      this.model.katalog_produks.push({
        nama_produk: null,
        deskripsi: null,
        hargaAsli: 0,
        harga: 0,
        hasDiskon: false,
        diskonIsManual: false,
        diskonPersen: null,
        diskon: null,
        foto_produk: [
          { id: null, file: null },
          { id: null, file: null },
          { id: null, file: null },
          { id: null, file: null },
          { id: null, file: null }
        ]
      })
      this.model.photos.push([
        { image_url: null },
        { image_url: null },
        { image_url: null },
        { image_url: null },
        { image_url: null }
      ])
    },
    async loadAllReference() {
      this.loading = true
      if (!this.isNew) {
        await this.getProfilUsaha()
        this.addForm = false
      }
      await this.getJenisUsaha()
      await this.getGeneralReferensi()
      // await this.getUserJenisUsaha()
      this.loading = false
    },
    async clearAlamat() {
      this.model.alamat_usaha.alamat_usaha = null
      this.model.kelurahan = null
      this.model.kabupaten = null
      this.model.kecamatan = null
      this.model.no_rt = null
      this.model.no_rw = null
      this.model.provinsi = { id: '31', nama: 'DKI JAKARTA' }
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
    async getJenisUsaha() {
      this.$http
        .get('/api/global/jenis-usaha/1')
        .then(response => {
          this.dataJenisUsaha = response.data
        })
        .catch(error => {
          // console.log(error)
        })
    },
    async fetchDataPeserta() {
      this.loadingAlamat = true
      let peserta = this.$app.user.is_peserta
        ? this.$app.user.profil.slug_path
        : this.peserta
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.peserta.show`, {
            id: peserta
          })
        )
        this.model.ponsel = data.ponsel
        this.model.email = data.email

        Object.keys(data).forEach(key => {
          if (key in this.dataprofilPeserta) {
            this.dataprofilPeserta[key] = data[key]
          }
        })
        this.listNib = data.perizinan_nib
        this.model.nib = data.perizinan_nib ? data.perizinan_nib.nib : null
        if (data.perizinan_nib) {
          this.nibReadonly = true
        }
        this.model.nama_lengkap_perusahaan = data.perizinan_nib
          ? data.perizinan_nib.nama_perusahaan
          : data.nama
        this.model.status_badan_usaha = data.perizinan_nib
          ? data.perizinan_nib.uraian_jenis_perusahaan
          : 'Perorangan'
      } catch (error) {
        this.$app.error(error)
      }

      this.loadingAlamat = false
    },
    async getProfilUsaha() {
      this.loading = true

      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.profilusaha.detail`, {
            user_id: this.$app.user.id,
            id_profil_usaha: this.id
          })
        )
        this.model.kode_kbli = data.data.kode_kbli
        this.model.id_jenis_usaha = data.data.id_kbli
        this.model.jenis_usaha = data.data.jenis_usaha
        this.model.status_badan_usaha = data.data.status_badan_usaha
        this.model.nama_lengkap_perusahaan = data.data.nama_lengkap_perusahaan
        this.model.nama_komersil = data.data.nama_komersil
        this.model.nib = data.data.nib
        this.model.modal_usaha = parseInt(data.data.modal_usaha)
        this.model.total_omset = parseInt(data.data.omset)
        this.model.tenaga_kerja = data.data.tenaga_kerja
        this.model.npwp = data.data.npwp
        this.checkStatusNpwpUsaha =
          data.data.npwp == '00.000.000.0-000.000' ? 1 : 0
        this.model.mulai_beroperasi = data.data.mulai_beroperasi
        this.model.tempat_usaha = data.data.tempat_usaha
        //maps alamat usaha
        ;(this.model.alamat = data.data.alamat_usaha),
          (this.model.alamat_usaha = {
            alamat_usaha: data.data.alamat_usaha,
            kelurahan: data.data.kelurahan,
            kecamatan: data.data.kecamatan,
            kabupaten: data.data.kabupaten,
            provinsi: data.data.provinsi,
            no_rt: data.data.no_rt,
            no_rw: data.data.no_rw
          })
        this.model.provinsi = data.data.provinsi
        this.model.kabupaten = data.data.kabupaten
        this.model.kecamatan = data.data.kecamatan
        this.model.kelurahan = data.data.kelurahan
        this.model.no_rt = data.data.no_rt
        this.model.no_rw = data.data.no_rw
        this.model.geotagging = data.data.geotagging
        this.model.email = data.data.email
        this.model.ponsel = data.data.ponsel
        this.model.website_utama = data.data.website_utama
        this.model.alamat_rumah = data.data.alamat_rumah == 1 ? true : false
        // set alamat usaha online
        this.model.websites = data.data.alamat_usaha_online.map(function(
          website
        ) {
          return {
            jenis: website.media_pemasaran,
            nama: website.nama_usaha,
            url: website.url
          }
        })

        //mapping data produk push to katalog_produks
        if (typeof this.id !== 'undefined') {
          this.model.katalog_produks = [] //reset
          var produks = data.data.produk
          var prod = []
          for (var i = 0; i < produks.length; i++) {
            //mapping foto_produk
            let fotoProduk = produks[i].foto
            let fotoProdukMap = []
            let photo = []
            if (fotoProduk.length > 0) {
              for (var j = 0; j < fotoProduk.length; j++) {
                fotoProdukMap.push({
                  id: fotoProduk[j].id,
                  file: fotoProduk[j].image_url
                })
                photo.push({ image_url: fotoProduk[j].image_url })
              } //end for
              this.model.photos[i] = photo
            }
            //mapping katalog produk
            prod.push({
              nama_produk: produks[i].nama_produk,
              deskripsi: produks[i].deskripsi,
              hargaAsli: parseInt(produks[i].harga_asli),
              harga:
                produks[i].harga_diskon == 0
                  ? parseInt(produks[i].harga_asli)
                  : parseInt(produks[i].harga_asli) -
                    parseInt(produks[i].harga_diskon),
              hasDiskon:
                produks[i].harga_diskon !== 0 &&
                produks[i].harga_diskon !== null
                  ? true
                  : false,
              hargaDiskon: parseInt(produks[i].harga_diskon),
              diskonIsManual: produks[i].diskon_is_manual == 1 ? true : false,
              diskonPersen: parseInt(produks[i].diskon_persen),
              foto_produk: fotoProdukMap,
              diskon:
                produks[i].diskon_is_manual == 0
                  ? parseInt(produks[i].diskon_persen)
                  : parseInt(produks[i].harga_diskon)
            })
          } //end for
          this.model.katalog_produks = prod
        }
      } catch (error) {
        // console.log(error)
        // this.$app.error(error)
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
      let prov = vm.model.provinsi !== null ? vm.model.provinsi.id : 31 //default provinsi DKI Jakarta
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
      let kab =
        vm.model.alamat_usaha.kabupaten !== null
          ? vm.model.alamat_usaha.kabupaten.id
          : null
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
      let kec =
        vm.model.alamat_usaha.kecamatan !== null
          ? vm.model.alamat_usaha.kecamatan.id
          : null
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
    feedback(name) {
      if (this.state(name)) {
        return this.$validator.errors[name][0]
      }
    },
    state(name) {
      return this.$validator.errors !== undefined &&
        this.$validator.errors.hasOwnProperty(name)
        ? 'invalid'
        : null
    }
  }
}
</script>

<style>
.preview {
  /* max-width: 30rem; */
  z-index: 9999;
}
.v-select .dropdown-toggle {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  border-radius: 3px !important;
  line-height: 1.5 !important;
}
.btn-confirm-cust,
.btn-cancel-cust {
  border-style: solid !important;
  border-width: 2px !important;
  border-top-color: rgb(70, 127, 207) !important;
  border-bottom-color: rgb(70, 127, 207) !important;
  border-left-color: rgb(70, 127, 207) !important;
  border-right-color: rgb(70, 127, 207) !important;
  font-size: 1.6rem !important;
  margin-bottom: 15px !important;
}
.btn-confirm-cust {
  color: #f46a46 !important;
  border-top-color: #f46a46 !important;
  border-bottom-color: #f46a46 !important;
  border-left-color: #f46a46 !important;
  border-right-color: #f46a46 !important;
}
.btn-confirm-cust:hover {
  background: #f46a46 !important;
  color: #ffffff !important;
}
</style>
<style lang="scss">
.produk {
  .custom-switch {
    padding-left: 0 !important;
  }
}
.foto_produk_group {
  display: inline-block;
  padding-left: 0.75rem;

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
}
#banner-form {
  .image-preview {
    border-radius: 0.35rem;
    margin: 0.7rem 0;
    width: 200px;
    height: auto;
    transition: ease-in-out 0.3s;
    img {
      border-radius: 0.35rem;
      width: 350px;
      height: auto;
      &.image-cover {
        object-fit: cover;
        object-position: right top;
      }
    }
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
