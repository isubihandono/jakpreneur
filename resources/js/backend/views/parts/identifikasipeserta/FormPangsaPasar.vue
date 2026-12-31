<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-form-group :label-cols="3">
      <template slot="label">
        Pangsa Pasar yang diharapkan berdasarkan Jenis kelamin
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.jk_pangsa_pasar"></b-input>
      <v-select2
        id="jk_pangsa_pasar"
        label="nama"
        required
        class="style-chooser p-0 col"
        v-model="model.jk_pangsa_pasar"
        :options="dataJk"
        v-validate="'required'"
        data-vv-name="jk_pangsa_pasar"
        data-vv-as="Pangsa Pasar yang diharapkan berdasarkan Jenis kelamin"
      >
        <template slot="no-options">Pilih</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('jk_pangsa_pasar')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Pangsa Pasar yang diharapkan berdasarkan Usia
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.usia_pangsa_pasar"></b-input>
      <v-select2
        id="usia_pangsa_pasar"
        label="nama"
        required
        class="style-chooser p-0 col"
        v-model="model.usia_pangsa_pasar"
        :options="dataUsia"
        v-validate="'required'"
        data-vv-name="usia_pangsa_pasar"
        data-vv-as="Pangsa Pasar yang diharapkan berdasarkan Usia"
      >
        <template slot="no-options">Pilih</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('usia_pangsa_pasar')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Pangsa Pasar yang diharapkan berdasarkan kelas Ekonomi
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.ekomoni_pangsa_pasar"></b-input>
      <v-select2
        id="ekomoni_pangsa_pasar"
        label="nama"
        required
        class="style-chooser p-0 col"
        v-model="model.ekomoni_pangsa_pasar"
        :options="dataEkonomi"
        v-validate="'required'"
        data-vv-name="ekomoni_pangsa_pasar"
        data-vv-as="Pangsa Pasar yang diharapkan berdasarkan kelas Ekonomi"
      >
        <template slot="no-options">Pilih</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('ekomoni_pangsa_pasar')"></invalid-feedback>
    </b-form-group>
    <b-form-group
      label="Izin Usaha Yang dimiliki"
      label-for="izin_usaha"
      horizontal
      :label-cols="3"
    >
      <b-row>
        <b-col md="12" class="mt-2">
          <span v-if="profilPeserta.last_perizinan">
            <b-form-input
              id="izin_usaha"
              name="izin_usaha"
              disabled
              placeholder
              v-model="profilPeserta.last_perizinan.nomor"
            ></b-form-input>
          </span>
          <span v-else>
            <b-form-input
              id="izin_usaha"
              name="izin_usaha"
              disabled
              placeholder
              v-model="model.belum_punya_izin"
            ></b-form-input>
          </span>
        </b-col>
      </b-row>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Izin Edar Produk Yang dimiliki (untuk produk makanan kemasan)
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.izin_edar_produk"></b-input>
      <v-select2
        id="izin_edar_produk"
        label="nama"
        :required="profilPeserta.last_perizinan ? (profilPeserta.last_perizinan.nomor ? true : false) : false"
        :disabled="profilPeserta.last_perizinan ? (profilPeserta.last_perizinan.nomor ? false : true ) : true"
        class="style-chooser p-0 col"
        v-model="model.izin_edar_produk"
        :options="dataIzinEdar"
        :v-validate="profilPeserta.last_perizinan ? (profilPeserta.last_perizinan.nomor ? 'required' : null) : null"
        data-vv-name="izin_edar_produk"
        data-vv-as="Izin Edar Produk"
      >
        <template slot="no-options">Pilih</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('izin_edar_produk')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Apakah sudah memiliki Pelaporan keuangan Online?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.laporan_keuangan"></b-input>
      <b-form-radio-group
        id="laporan_keuangan"
        v-model="model.laporan_keuangan"
        name="laporan_keuangan"
        v-validate="'required'"
        data-vv-name="laporan_keuangan"
        data-vv-as="Pelaporan Keuangan"
      >
        <b-form-radio value="sudah" @change="sudahPunya(1)">Sudah</b-form-radio>
        <b-form-radio value="belum" @change="belumPunya(1)">Belum</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('laporan_keuangan')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3" v-if="sudahPunyaPelaporan">
      <template slot="label">
        Pelaporan keuangan apa yang digunakan?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.laporan_keuangan_digunakan"></b-input>
      <v-multiselect
        v-if="!laporanKeuanganLainnya"
        v-model="model.laporan_keuangan_digunakan"
        :options="dataLaporanKeuanganDigunakan"
        :multiple="false"
        :close-on-select="true"
        :clear-on-select="false"
        placeholder=""
        track-by="nama"
        label="nama"
        v-validate="'required'"
        data-vv-name="laporan_keuangan_digunakan"
        data-vv-as="Pelaporan Keuangan yang digunakan"
      >
        <template slot="beforeList">
          <li class="multiselect__element lainnya" @click.stop="selectOther(1)">
            <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
              <span><strong>Lainnya</strong></span>
            </span>
          </li>
        </template>
        <template slot="noResult">Data tidak ditemukan</template>
      </v-multiselect>

      <b-input-group class="mb-2 mr-sm-2 mb-sm-0" v-if="laporanKeuanganLainnya">
        <template slot="append">
          <b-button variant="outline-danger" @click.stop="cancelOther(1)">
            <i class="fe fe-x"></i> Batal
          </b-button>
        </template>
        <b-input
          id="laporan_keuangan_digunakan"
          name="laporan_keuangan_digunakan"
          v-model="model.laporan_keuangan_digunakan_lainnya"
          v-validate="'required'"
          data-vv-name="laporan_keuangan_digunakan"
          data-vv-as="Pelaporan Keuangan yang digunakan"
        ></b-input>
      </b-input-group>

      <invalid-feedback :error="errors.first('laporan_keuangan_digunakan')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Apakah sudah Terdaftar di E-Order
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.regist_eorder"></b-input>
      <b-form-radio-group
        id="regist_eorder"
        v-model="model.regist_eorder"
        name="regist_eorder"
        v-validate="'required'"
        data-vv-name="regist_eorder"
        data-vv-as="E-order"
      >
        <b-form-radio value="sudah" @change="sudahPunya(2)">Sudah</b-form-radio>
        <b-form-radio value="belum" @change="belumPunya(2)">Belum</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('regist_eorder')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3" v-if="sudahPunyaE0rder">
      <template slot="label">
        Jika sudah, Apakah Nama Akun Pada E-Order
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.akun_eorder"></b-input>
      <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
        <b-input
          id="akun_eorder"
          name="akun_eorder"
          v-model="model.akun_eorder"
          v-validate="'required'"
          data-vv-name="akun_eorder"
          data-vv-as="Nama Akun E-Order"
        ></b-input>
      </b-input-group>
      <invalid-feedback :error="errors.first('akun_eorder')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3" v-if="sudahPunyaE0rder">
      <template slot="label">
        Berapa Produk Yang Sudah Dipasarkan Melalui E-Order?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.jml_produk_eorder"></b-input>
      <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
        <!-- <b-input
          id="jml_produk_eorder"
          name="jml_produk_eorder"
          v-model="model.jml_produk_eorder"
          v-validate="'required'"
          data-vv-name="jml_produk_eorder"
          data-vv-as="Jumlah Produk E-Order"
        ></b-input> -->
        <v-select2
          id="jml_produk_eorder"
          label="nama"
          required
          class="style-chooser p-0 col"
          v-model="model.jml_produk_eorder"
          :options="dataJmlProduk"
          v-validate="'required'"
          data-vv-name="jml_produk_eorder"
          data-vv-as="Jumlah Produk E-Order"
        >
          <template slot="no-options">Pilih</template>
          <template slot="option" slot-scope="option">
            <div class="d-center">{{ option.nama }}</div>
          </template>
          <template slot="selected-option" slot-scope="option">
            <div class="selected d-center text-dark">{{ option.nama }}</div>
          </template>
        </v-select2>
      </b-input-group>
      <invalid-feedback :error="errors.first('jml_produk_eorder')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Apakah produk yang dijual sudah tergabung di Kios milik BUMD (Kios Jakpreneur, MRT, PDPasar Jaya, dll)
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.join_kios"></b-input>
      <b-form-radio-group
        id="join_kios"
        v-model="model.join_kios"
        name="join_kios"
        v-validate="'required'"
        data-vv-name="join_kios"
        data-vv-as="Produk yang dijual"
      >
        <b-form-radio value="sudah" @change="sudahPunya(3)">Sudah</b-form-radio>
        <b-form-radio value="belum" @change="belumPunya(3)">Belum</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('join_kios')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3" v-if="sudahJoinKios">
      <template slot="label">
        Jika Sudah, Sebutkan Nama Kiosnya dan Dimana?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.alamat_kios"></b-input>
      <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
        <b-input
          id="alamat_kios"
          name="alamat_kios"
          v-model="model.alamat_kios"
          v-validate="'required'"
          data-vv-name="alamat_kios"
          data-vv-as="Detail Kios"
        ></b-input>
      </b-input-group>
      <invalid-feedback :error="errors.first('alamat_kios')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Apakah Pernah Mendapatkan Fasilitasi Bantuan Sarana dan Prasarana?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.fasilitas"></b-input>
      <b-form-radio-group
        id="fasilitas"
        v-model="model.fasilitas"
        name="fasilitas"
        v-validate="'required'"
        data-vv-name="fasilitas"
        data-vv-as="Fasilitasi Bantuan"
      >
        <b-form-radio value="sudah" @change="sudahPunya(4)">Sudah</b-form-radio>
        <b-form-radio value="belum" @change="belumPunya(4)">Belum</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('fasilitas')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3" v-if="haveFasilitas">
      <template slot="label">
        Jika Pernah, sebutkan nama sarana atau prasarananya (gerobak, alat masak, alat jahit, dll)
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.detail_fasilitas"></b-input>
      <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
        <b-input
          id="detail_fasilitas"
          name="detail_fasilitas"
          v-model="model.detail_fasilitas"
          v-validate="'required'"
          data-vv-name="detail_fasilitas"
          data-vv-as="Detail Fasilitas"
        ></b-input>
      </b-input-group>
      <invalid-feedback :error="errors.first('detail_fasilitas')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Apakah Pernah Mendapatkan Bantuan Permodalan dari Pemerintah?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.pemodalan"></b-input>
      <b-form-radio-group
        id="pemodalan"
        v-model="model.pemodalan"
        name="pemodalan"
        v-validate="'required'"
        data-vv-name="pemodalan"
        data-vv-as="Bantuan Pemodalan"
      >
        <b-form-radio value="sudah" @change="sudahPunya(5)">Sudah</b-form-radio>
        <b-form-radio value="belum" @change="belumPunya(5)">Belum</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('pemodalan')"></invalid-feedback>
    </b-form-group>
    <div v-if="havePemodalan">
      <b-form-group :label-cols="3">
        <template slot="label">
          Jika Pernah, sebutkan Nama Programnya
          <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
        </template>
        <b-input class="hide-me" :required="!model.nama_pemodalan"></b-input>
        <v-multiselect
          v-if="!pemodalanLainnya"
          v-model="model.nama_pemodalan"
          :options="dataPemodalan"
          :multiple="false"
          :close-on-select="true"
          :clear-on-select="false"
          placeholder=""
          track-by="nama"
          label="nama"
          v-validate="'required'"
          data-vv-name="nama_pemodalan"
          data-vv-as="Nama Program Pemodalan"
        >
          <template slot="beforeList">
            <li class="multiselect__element lainnya" @click.stop="selectOther(2)">
              <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                <span><strong>Lainnya</strong></span>
              </span>
            </li>
          </template>
          <template slot="noResult">Data tidak ditemukan</template>
        </v-multiselect>

        <b-input-group class="mb-2 mr-sm-2 mb-sm-0" v-if="pemodalanLainnya">
          <template slot="append">
            <b-button variant="outline-danger" @click.stop="cancelOther(2)">
              <i class="fe fe-x"></i> Batal
            </b-button>
          </template>
          <b-input
            id="nama_pemodalan"
            name="nama_pemodalan"
            v-model="model.nama_pemodalan_lainnya"
            v-validate="'required'"
            data-vv-name="nama_pemodalan"
            data-vv-as="Nama Program Pemodalan"
          ></b-input>
        </b-input-group>

        <invalid-feedback :error="errors.first('nama_pemodalan')"></invalid-feedback>
      </b-form-group>
      <b-form-group :label-cols="3">
        <template slot="label">
          Berapakah Jumlah dana yang diterima?
          <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
        </template>
        <b-input class="hide-me" :required="!model.jumlah_dana"></b-input>
        <currency-input
          class="form-control"
          required
          :decimal-length="decimalLength"
          v-model="model.jumlah_dana"
          currency="IDR"
          locale="id"
          v-validate="'required'"
          data-vv-name="jumlah_dana"
          data-vv-as="Jumlah Dana"
        ></currency-input>
        <invalid-feedback :error="errors.first('jumlah_dana')"></invalid-feedback>
      </b-form-group>
    </div>
    <b-form-group :label-cols="3">
      <template slot="label">
        Peralatan Utama yang dibutuhkan dalam menjalankan Usaha
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.peralatan_usaha"></b-input>
      <v-multiselect
        v-if="!peralatanUsahaLainnya"
        v-model="model.peralatan_usaha"
        :options="dataPeralatanUsaha"
        :multiple="false"
        :close-on-select="true"
        :clear-on-select="false"
        placeholder=""
        track-by="nama"
        label="nama"
        v-validate="'required'"
        data-vv-name="peralatan_usaha"
        data-vv-as="Peralatan untuk menjalankan usaha"
      >
        <!-- <template slot="loading">
          <ve-loading
            :active="loadingPeralatanUsaha"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="35"
          ></ve-loading>
        </template> -->
        <template slot="beforeList">
          <li class="multiselect__element lainnya" @click.stop="selectOther(3)">
            <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
              <span><strong>Lainnya</strong></span>
            </span>
          </li>
        </template>
        <template slot="noResult">Data tidak ditemukan</template>
      </v-multiselect>

      <b-input-group class="mb-2 mr-sm-2 mb-sm-0" v-if="peralatanUsahaLainnya">
        <template slot="append">
          <b-button variant="outline-danger" @click.stop="cancelOther(3)">
            <i class="fe fe-x"></i> Batal
          </b-button>
        </template>
        <b-input
          id="peralatan_usaha"
          name="peralatan_usaha"
          v-model="model.peralatan_usaha_lainnya"
          v-validate="'required'"
          data-vv-name="peralatan_usaha"
          data-vv-as="Peralatan untuk menjalankan usaha"
        ></b-input>
      </b-input-group>

      <invalid-feedback :error="errors.first('peralatan_usaha')"></invalid-feedback>
    </b-form-group>
  </div>
</template>

<script>
import form from '../../../mixins/form'
import _ from 'lodash'

  export default {
    name: 'FormProfilUsaha',
    mixins: [form],
    props: ['peserta', 'id', 'model'],
    inject: ["getParentValidator"],

    data(){
      return {
        loading: false,
        loadingPeralatanUsaha: false,
        modelName: 'id',
        profilPeserta: {
          last_perizinan: {
            nomor: null
          }
        },
        decimalLength: 0,
        sudahPunyaPelaporan: false,
        sudahPunyaE0rder: false,
        sudahJoinKios: false,
        haveFasilitas: false,
        havePemodalan: false,
        laporanKeuanganLainnya: false,
        pemodalanLainnya: false,
        peralatanUsahaLainnya: false,
        dataJk: [
          { value: 'pria', nama: 'Pria' },
          { value: 'wanita', nama: 'Wanita' },
          { value: 'semua', nama: 'Semua' },
        ],
        dataUsia: [
          { value: 'anak_anak', nama: 'Anak - Anak' },
          { value: 'dewasa', nama: 'Dewasa' },
          { value: 'semua_usia', nama: 'Semua Usia' },
        ],
        dataEkonomi: [
          { value: 'menengah_kebawah', nama: 'Menengah Kebawah' },
          { value: 'menengah_keatas', nama: 'Menengah Keatas' },
          { value: 'semua_kalangan', nama: 'Semua Kalangan' },
        ],
        dataIzinEdar: [
          { value: 'PIRT', nama: 'PIRT' },
          { value: 'BPOM_MD', nama: 'BPOM - MD' },
          { value: 'PKRT', nama: 'PKRT' },
          { value: 'HALAL', nama: 'HALAL' },
        ],
        dataLaporanKeuanganDigunakan: [
          { value: 'siapik', nama: 'Siapik' },
          { value: 'buku_warung', nama: 'Buku Warung' },
          { value: 'modal_rakyat', nama: 'Modal Rakyat' },
        ],
        dataPemodalan: [
          { value: 'bpum', nama: 'BPUM' },
          { value: 'kur', nama: 'KUR' },
          { value: 'ksbb_permodalan', nama: 'KSBB Permodalan' },
        ],
        dataJmlProduk: [
          { value: '1', nama: '1' },
          { value: '2', nama: '2' },
          { value: '3', nama: '3' },
          { value: '4', nama: '4' },
          { value: '5', nama: '5' },
          { value: '6', nama: '6' },
          { value: '7', nama: '7' },
          { value: '8', nama: '8' },
          { value: '9', nama: '9' },
          { value: '10', nama: '10' },
        ],
        dataPeralatanUsaha: [
          { value: 1, nama: 'Pendingin makanan/Minuman' },
          { value: 2, nama: 'Mesin Press Makanan/Minuman' },
          { value: 3, nama: 'Pemanas Makanan/Minuman' },
          { value: 4, nama: 'Mesin Jahit' },
          { value: 5, nama: 'Tool Kit Service Elektronik' },
          { value: 6, nama: 'Mesin Hitung (kasir)' },
        ],
      }
    },
    async created() {
      this.model.peserta_id = this.peserta
      this.$validator = this.getParentValidator
      await this.fetchDataPeserta()
      // this.getPeralatanUsaha()
    },
    methods: {
      async fetchDataPeserta() {
        this.loading = true
        try {
          let { data } = await this.$http.get(
            this.$app.route(`admin.peserta.show`, {
              [this.modelName]: this.peserta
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

        this.loading = false
      },
      async sudahPunya(params){
        if (params == 1) this.sudahPunyaPelaporan = true
        if (params == 2) this.sudahPunyaE0rder = true
        if (params == 3) this.sudahJoinKios = true
        if (params == 4) this.haveFasilitas = true
        if (params == 5) this.havePemodalan = true
      },
      async belumPunya(params){
        if (params == 1) {
          this.model.laporan_keuangan_digunakan = ''
          this.sudahPunyaPelaporan = false
        }
        if (params == 2) {
          this.model.akun_eorder = ''
          this.model.jml_produk_eorder = ''
          this.sudahPunyaE0rder = false
        }
        if (params == 3) {
          this.model.alamat_kios = ''
          this.sudahJoinKios = false
        }
        if (params == 4) {
          this.model.detail_fasilitas = ''
          this.haveFasilitas = false
        }
        if (params == 5) {
          this.model.nama_pemodalan = ''
          this.model.jumlah_dana = ''
          this.havePemodalan = false
        }
      },
      async selectOther(params){
        if (params == 1) {
          this.model.laporan_keuangan_digunakan = ''
          this.laporanKeuanganLainnya = true
        }
        if (params == 2) {
          this.model.nama_pemodalan = ''
          this.pemodalanLainnya = true
        }
        if (params == 3) {
          this.model.peralatan_usaha = ''
          this.peralatanUsahaLainnya = true
        }
      },
      async cancelOther(params){
        if (params == 1) {
          this.model.laporan_keuangan_digunakan = ''
          this.laporanKeuanganLainnya = false
        }
        if (params == 2) {
          this.model.nama_pemodalan_lainnya = ''
          this.model.jumlah_dana = ''
          this.pemodalanLainnya = false
        }
        if (params == 3) {
          this.model.peralatan_usaha_lainnya = ''
          this.peralatanUsahaLainnya = false
        }
      },
      async getPeralatanUsaha(){
        try {
          let { data } = await this.$http.get(this.$app.route('admin.general.search',{jenis:'7'}))
          this.dataPeralatanUsaha = data.items

          return data.items
        } catch (error) {
          this.$app.error(error)
        }
      },
    }
  }
</script>

<style lang="scss" scoped>

</style>
