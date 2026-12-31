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
      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-4">
          <template slot="header">
            <h3 class="card-title">Pembina</h3>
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
          <b-form-group label-cols="3" label="Nama PJLP">
            <strong>{{ model.pendamping_nama }}</strong>
          </b-form-group>
          <b-form-group label-cols="3" label="Nama Kasatpel">
            <strong>{{ model.kasatpel_nama }}</strong>
          </b-form-group>
          <b-form-group label-cols="3" label="SKPD Pembina" class="pb-3">
            <strong>{{ model.skpd_pembina }}</strong>
          </b-form-group>
        </b-card>
      </b-col>
      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-4">
          <template slot="header">
            <h3 class="card-title">Info Pemilik</h3>
          </template>
          <hr />

          <b-form-group label-cols="3" label="NIK">
            <strong>{{ model.nik }}</strong>
          </b-form-group>
          <b-form-group label-cols="3" label="Nama">
            <strong>{{ model.nama }}</strong>
          </b-form-group>

          <b-form-group label-cols="3" label="Email Aktif">
            <strong>{{ model.email }}</strong>
          </b-form-group>
          <b-form-group label-cols="3" label="Ponsel Aktif">
            <strong>{{ model.no_hp }}</strong>
          </b-form-group>
        </b-card>
      </b-col>
      <b-col lg="12" md="12" sm="12" class="data-peserta">
        <b-card class="p-4" ref="profilUsaha">
            <template v-if="selectedPage == 1">
              <h3 class="card-title">Info Profile</h3>
              <b-form-group label-cols="3">
                <template slot="label">Apakah anda mempunyai SK UMKM ?</template>
                <b-form-select
                  v-model="selectedPunyaUmkm"
                  value-field="id"
                  text-field="text"
                  required
                  :options="optionsBoolean">
                </b-form-select>
              </b-form-group>
              
              <template v-if="selectedPunyaUmkm == 'YA'">
                <b-form-group label-cols="3">
                <template slot="label">SK UMKM</template>
                <b-form-file
                  accept="application/pdf, .docx"
                  v-model="surat_umkm"
                  :state="Boolean(surat_umkm)"
                  placeholder="Piih file surat UMKM..."
                  drop-placeholder="Drop file here..."
                ></b-form-file>
              <span style="color: red;">* File Upload .Pdf</span>
              </b-form-group>
              <b-form-group label-cols="3">
                  <template slot="label">Tanggal Terbit SK UMKM</template>
                  <p-datetimepicker
                    id="tgl_terbit_sk_umkm"
                    name="tgl_terbit_sk_umkm"
                    :config="configDate"
                    class="form-control"
                    v-model="model.tgl_terbit_sk_umkm"
                    v-validate="'required'"
                    data-vv-name="tgl_terbit_sk_umkm"
                    data-vv-as="Tanggal Terbit SK UMKM"
                    data-vv-delay="600">
                  </p-datetimepicker>
              </b-form-group>
              </template>
              
              <b-form-group label-cols="3">
                <template slot="label">Logo Usaha</template>
                <b-form-file
                  accept="application/jpg, .png"
                  v-model="logo_usaha"
                  :state="Boolean(logo_usaha)"
                  placeholder="Piih file Logo Usaha"
                  drop-placeholder="Drop file here..."
                ></b-form-file>
              <span style="color: red;">* File Upload .JPG, .PNG</span>
            </b-form-group>
            <b-form-group
              label-for="npwp"
              label-cols="3"
              horizontal
              :feedback="feedback('npwp')"
            >
              <template slot="label">
                Nomor NPWP
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-input-group>
                <b-form-input
                id="npwp"
                v-mask="'##.###.###.#-###.###'"
                placeholder="00.111.222.3-444.000"
                v-model="model.no_npwp"
                name="npwp"
                required
                :class="{ 'is-invalid': errors.has('no_npwp') }"
                :state="state('npwp')"
              ></b-form-input>
              <b-input-group-append>
                <b-button
                v-if="isNew"
                v-show="model.no_npwp && model.no_npwp.length >= 15"
                @click.stop="cekNpwp"
                >Cari Data</b-button>
              </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">
                Pilih Kategori Usaha
              </template>
              <b-form-select
                v-model="selectedKategoriUsaha"
                value-field="id"
                text-field="nama_kategori"
                required
                :options="kategori_usaha_bppjb"
              >
              </b-form-select>
              <b-form-input
              hidden
                required
                v-model="model.pkp_nonpkp"
                v-validate="'required'"
                data-vv-name="status pkp"
                data-vv-as="status pkp"
                readonly
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('status_pkp')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group label-cols="3" label="Pilih Jenis Usaha">
              <template slot="label">
                Pilih Jenis Usaha
              </template>
              <b-form-select
                v-model="selectedJenisUsahaBPPJB"
                value-field="id"
                text-field="label"
                :options="OptJenisUsahaBPPJB"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">
                Penyandang Disabilitas
              </template>
              <b-form-select
                v-model="model.disabilitas"
                value-field="id"
                text-field="text"
                required
                :options="optionsBoolean"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group
              label="Nomor Rekening BANK DKI"
              label-for="account_number"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="model.account_number"
                type="number"
                v-mask="'###########'"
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
            <b-form-group label-cols="3" label="Jenis Kelamin Pasangan">
              <template slot="label">SPT Tahunan</template>
              <b-form-select
                v-model="model.spt_tahunan"
                value-field="id"
                text-field="label"
                required
                :options="optionsSptTahunan"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group
              label="Kode Pos"
              label-for="kode_pos"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="model.kode_pos"
                type="number"
                placeholder="Kode Pos"
                :class="{ 'is-invalid': errors.has('kode_pos') }"
                v-validate="'required'"
                data-vv-name="kode_pos"
                data-vv-as="Kode Pos"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('kode_pos')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">
                Pilih Perizinan Usaha
              </template>
              <b-form-select
                v-model="selectedPerizinanUsaha"
                value-field="id"
                text-field="label"
                required
                :options="OptJenisPerizinanUsahaBPPJB"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group label-cols="3" label="Pilih Perizinan">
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
            </b-form-group>
            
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
            <b-form-group label-cols="3">
              <template slot="label">
                Jenis Produk 
              </template>
              <b-form-select
                v-model="selectedJenisProduk"
                value-field="id"
                text-field="label"
                required
                :options="OptJenisProduk"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group
              label="nomor perizinan"
              label-for="nomor_perizinan"
              description=""
              label-cols="3"
            >
              <b-form-input
              disabled
                required
                v-model="model.nomor_perizinan"
                placeholder="Nomor Perizinan"
                :class="{ 'is-invalid': errors.has('nomor_perizinan') }"
                v-validate="'required'"
                data-vv-name="nomor_perizinan"
                data-vv-as="Nomor Perizinan"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('nomor_perizinan')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Lattitude"
              label-for="lat"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="model.lat"
                v-validate="'required'"
                data-vv-name="lat"
                data-vv-as="Lattitude"
                disabled
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('lat')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Longtitude"
              label-for="long"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="model.long"
                v-validate="'required'"
                data-vv-name="long"
                data-vv-as="long"
                disabled
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('lat')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group label-cols="3" label="Nama Usaha">
              <strong>{{ model.nama_usaha }}</strong>
            </b-form-group>
            <!-- <b-form-group label-cols="3" label="Kategori Usaha">
              <strong>{{ model.jenis_usaha }}</strong>
            </b-form-group> -->
            <b-form-group label-cols="3" label="Alamat Usaha">
              <strong>{{ model.alamat_usaha }}</strong>
            </b-form-group>
            <b-form-group label-cols="3" label="Provinsi">
              <strong>{{ model.provinsi }}</strong>
            </b-form-group>
            <b-form-group label-cols="3" label="Kotamadya">
              <strong>{{ model.kabupaten }}</strong>
            </b-form-group>
            <b-form-group label-cols="3" label="Kecamatan">
              <strong>{{ model.kecamatan }}</strong>
            </b-form-group>
            <b-form-group label-cols="3" label="Kelurahan">
              <strong>{{ model.kelurahan }}</strong>
            </b-form-group>
            <b-form-group label-cols="3" label="Mulai Beroperasi">
              <strong>{{ model.mulai_beroperasi }}</strong>
            </b-form-group>
            </template>
            <template v-if="selectedPage == 2">
              <h3 class="card-title">Info Produk Usaha</h3>
              

      <b-row
        v-for="(kp, index) in model.produks"
        :key="index"
        class="mb-3">
        <b-col cols="12" lg="12">
          <h4 style="color: coral;">Produk {{ index+1 }}</h4>
          <h5 style="color: deeppink;">Pilih Produk Yang berbeda</h5>
          <b-form-group
              label="Nama Produk"
              label-for="nama_produk"
              description=""
              label-cols="3">
              <b-form-select
                  v-model="kp.nama_produk"
                  value-field="id"
                  text-field="nama_produk"
                  required
                  :options="produkUsaha.data_produk"
                >
                </b-form-select>
                <invalid-feedback
                  :error="errors.first('nama_produk')"
                ></invalid-feedback>
          </b-form-group>
          <b-form-group label-cols="3">
              <template slot="label">
                Ketersediaan
              </template>
              <b-form-select
                v-model="kp.ketersediaan"
                value-field="id"
                text-field="label"
                required
                :options="OptKetersediaan"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">
                Asal Produk
              </template>
              <b-form-select
                v-model="kp.asal_produk"
                value-field="id"
                text-field="label"
                required
                :options="OptAsalProduk"
              >
              </b-form-select>
            </b-form-group>

            <!-- JENIS PRODUK BARANG -->
            <template v-if="selectedJenisProduk == 'barang'">
              <b-form-group
              label="SKU Produk"
              label-for="sku_produk"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="kp.sku_produk"
                type="number"
                placeholder="SKU Produk"
                :class="{ 'is-invalid': errors.has('sku_produk') }"
                v-validate="'required'"
                data-vv-name="sku_produk"
                data-vv-as="SKU Produk"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('sku_produk')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Merk"
              label-for="merk"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="kp.merk"
                placeholder="Merk"
                :class="{ 'is-invalid': errors.has('merk') }"
                v-validate="'required'"
                data-vv-name="merk"
                data-vv-as="Merk"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('merk')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Tipe"
              label-for="tipe"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="kp.tipe"
                placeholder="Tipe"
                :class="{ 'is-invalid': errors.has('tipe') }"
                v-validate="'required'"
                data-vv-name="tipe"
                data-vv-as="Tipe"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('tipe')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">Dimensi :</template>
            </b-form-group>
            <b-row>
              <b-col lg="3" md="3" sm="12">
                <b-form-group>
                  <b-form-input
                  v-validate="'required|numeric'"
                  placeholder="Panjang Dimensi"
                  data-vv-name="panjang_dimensi"
                  data-vv-as="Dimensi Panjang"
                  data-vv-delay="900"
                  id="panjang_dimensi"
                  v-mask="'###'"
                  v-model.trim="kp.panjang_dimensi"
                  :class="{'is-invalid': errors.has('panjang_dimensi')}"
                  required></b-form-input>
                  <invalid-feedback
                    :error="errors.first('panjang_dimensi')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col lg="3" md="3" sm="12">
                <b-form-group>
                  <b-form-input
                    required
                    v-model="kp.lebar_dimensi"
                    v-mask="'###'"
                    placeholder="Lebar Dimensi"
                    :class="{ 'is-invalid': errors.has('lebar_dimensi') }"
                    v-validate="'required'"
                    data-vv-name="lebar_dimensi"
                    data-vv-as="Lebar Dimensi"
                  ></b-form-input>
                  <invalid-feedback
                    :error="errors.first('lebar_dimensi')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col lg="3" md="3" sm="12">
                <b-form-group>
                  <b-form-input
                    required
                    v-model="kp.tinggi_dimensi"
                    v-mask="'###'"
                    placeholder="Tinggi Dimensi"
                    :class="{ 'is-invalid': errors.has('tinggi_dimensi') }"
                    v-validate="'required'"
                    data-vv-name="tinggi_dimensi"
                    data-vv-as="Tinggi Dimensi"
                  ></b-form-input>
                  <invalid-feedback
                    :error="errors.first('tinggi_dimensi')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col lg="3" md="3" sm="12">
                <b-form-group>
                  <span>Satuan cm</span>
                </b-form-group>
              </b-col>
            </b-row>
            <b-form-group label-cols="3">
              <template slot="label">
                Bahan
              </template>
              <b-form-select
                v-model="kp.bahan"
                value-field="nama_bahan"
                text-field="nama_bahan"
                required
                :options="bahan_bppjb"
              >
              </b-form-select>
            </b-form-group>
              <template v-if="kp.bahan == 'Bahan Lainnya'">
                <b-form-group label="Bahan Lainnya"
                label-for="bahan_lainnya"
                description=""
                label-cols="3">
                    <b-form-input
                      required
                      v-model="kp.bahan_lainnya"
                      placeholder="Isikan Bahan Disini"
                      :class="{ 'is-invalid': errors.has('bahan_lainnya') }"
                      v-validate="'required'"
                      data-vv-name="bahan_lainnya"
                    ></b-form-input>
                    <invalid-feedback
                      :error="errors.first('bahan_lainnya')"
                    ></invalid-feedback>
                  </b-form-group>
              </template>
              <b-form-group label-cols="3">
                  <template slot="label">Produk Ramah Lingkungan</template>
                  <b-form-select
                    v-model="kp.ramah_lingkungan"
                    value-field="id"
                    text-field="text"
                    required
                    :options="optionsBoolean">
                  </b-form-select>
                </b-form-group>
                <hr> 
            </template>
            <template v-if="selectedJenisProduk == 'makanan'">
              <b-form-group label-cols="3">
                <template slot="label">Produk Halal</template>
                <b-form-select
                  v-model="kp.halal"
                  value-field="id"
                  text-field="text"
                  required
                  :options="optionsBoolean">
                </b-form-select>
              </b-form-group>
            </template>
            <!-- PRODUK JENIS BUKU -->
            <template v-if="selectedJenisProduk == 'buku'">
              <b-form-group
              label="Judul Buku"
              label-for="judul_buku"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="kp.judul_buku"
                placeholder="Judul Buku"
                :class="{ 'is-invalid': errors.has('judul_buku') }"
                v-validate="'required'"
                data-vv-name="judul_buku"
                data-vv-as="Judul Buku"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('judul_buku')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Pencipta Buku"
              label-for="pencipta_buku"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="kp.pencipta_buku"
                placeholder="Pencipta Buku"
                :class="{ 'is-invalid': errors.has('pencipta_buku') }"
                v-validate="'required'"
                data-vv-name="pencipta_buku"
                data-vv-as="Pencipta Buku"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('pencipta_buku')"
              ></invalid-feedback>
            </b-form-group>
            </template>
            <!-- PRODUK JENIS ALAT KESENIAN -->
            <template v-if="selectedJenisProduk == 'kesenian'">
              <b-form-group
              label="Asal Daerah"
              label-for="asal_daerah"
              description=""
              label-cols="3"
            >
              <b-form-input
                required
                v-model="kp.asal_daerah"
                placeholder="Asal Daerah"
                :class="{ 'is-invalid': errors.has('asal_daerah') }"
                v-validate="'required'"
                data-vv-name="asal_daerah"
                data-vv-as="Asal Daerah"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('asal_daerah')"
              ></invalid-feedback>
            </b-form-group>
            </template>
            <b-form-group
                label="Hrga Jual"
                label-cols="3"
              >
                <currency-input
                  class="form-control"
                  required
                  :decimal-length="0"
                  v-model="kp.harga_jual"
                  autocomplete="off"
                  currency="IDR"
                  locale="id">
                </currency-input>
                <div
                  v-show="errors.has('harga_jual')"
                  class="invalid-feedback"
                  v-cloak>{{ errors.first('harga_jual') }}</div>
              </b-form-group>
              <b-form-group label-cols="3">
              <template slot="label">
                Satuan
              </template>
              <b-form-select
                v-model="kp.satuan"
                value-field="nama_satuan"
                text-field="nama_satuan"
                required
                :options="satuan_bppjb">
              </b-form-select>
            </b-form-group>
            <b-form-group label="Minimal Pesan" label-cols="3">
              <b-form-input
                required
                v-model="kp.min_pesan"
                v-mask="'###'"
                placeholder="Isikan minimal pesan disini"
                :class="{ 'is-invalid': errors.has('min_pesan') }"
                v-validate="'required'"
                data-vv-name="min_pesan"
                data-vv-as="Minimal Pesan"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('min_pesan')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group label="Maksimal Pesan" label-cols="3">
              <b-form-input
                required
                v-model="kp.maks_pesan"
                v-mask="'###'"
                placeholder="Isikan maksimal pesan disini"
                :class="{ 'is-invalid': errors.has('maks_pesan') }"
                v-validate="'required'"
                data-vv-name="maks_pesan"
                data-vv-as="Maksimal Pesan"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('maks_pesan')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">Kurasi Jamuan Pimpinan</template>
              <b-form-select
                v-model="kp.jamuan_pimpinan"
                value-field="id"
                text-field="text"
                required
                :options="optionsBoolean">
              </b-form-select>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">Kurasi Pesanan Dadakan</template>
              <b-form-select
                v-model="kp.pesanan_dadakan"
                value-field="id"
                text-field="text"
                required
                :options="optionsBoolean">
              </b-form-select>
            </b-form-group>
            
            <b-form-group label="Deskripsi Produk" label-cols="3">
              <b-form-textarea
                id="deskripsi_produk"
                type="deskripsi_produk"
                v-model="kp.deskripsi_produk"
                v-validate="'required'"
                name="deskripsi_produk"
                data-vv-name="deskripsi_produk"
                data-vv-as="Deskripsi Produk"
                :class="{ 'is-invalid': errors.has('deskripsi_produk') }"
              ></b-form-textarea>
              <div v-show="errors.has('deskripsi_produk')" class="invalid-feedback" v-cloak>
                {{ errors.first('deskripsi_produk') }}
              </div>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">Logo Produk
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <b-form-file
                accept="application/jpg, .png"
                v-model="kp.logo_produk"
                :state="Boolean(logo_produk)"
                placeholder="Piih file Logo Produk"
                drop-placeholder="Drop file here..."
              ></b-form-file>
              <span style="color: red;">* File Upload .JPG, .PNG</span>
            </b-form-group>
            <b-form-group label-cols="3">
              <template slot="label">Foto Produk Anda :</template>
            </b-form-group>
            <b-row>
                <b-col lg="4" md="4" sm="12">
                  <b-form-file
                    accept="application/jpg, .png"
                    v-model="kp.foto_produk1"
                    :state="Boolean(foto_produk1)"
                    placeholder="Piih file Foto Produk 1"
                    drop-placeholder="Drop file here..."></b-form-file>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <b-form-file
                    accept="application/jpg, .png"
                    v-model="kp.foto_produk2"
                    :state="Boolean(foto_produk2)"
                    placeholder="Piih file Foto Produk 2"
                    drop-placeholder="Drop file here..."></b-form-file>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <b-form-file
                    accept="application/jpg, .png"
                    v-model="kp.foto_produk3"
                    :state="Boolean(foto_produk3)"
                    placeholder="Piih file Foto Produk 3"
                    drop-placeholder="Drop file here..."></b-form-file>
                </b-col>
              </b-row>
              <br>
        </b-col>
      </b-row>
    </template>
            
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
              :disabled="!model.lat || !logo_usaha || !selectedJenisProduk || !model.pkp_nonpkp"
              v-if="selectedPage != maxPage"
                variant="warning"
                @click="selectedPage = selectedPage + 1"
                size="sm"
              >
                <i class="fe fe-chevron-right"></i>
                Selanjutnya
              </b-button>
             
              <b-button
              @click="ajukanEorder"
                variant="success"
                type="submit"
                size="sm"
                v-if="selectedPage == maxPage"                
              >
                Ajukan Eorder
                <i class="fe fe-chevron-up"></i>
              </b-button>
              <b-button
              v-if="selectedPage == maxPage" 
              @click="addKP"
                variant="info"
                size="sm">
                Tambah Produk
              </b-button>
            </b-card>
      </b-col>
    </b-row>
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
      modelName: 'eorder',
      resourceRoute: 'eorder',
      peserta_dokumen: [],
      perizinans: [],
      selectedPerizinan: null,
      profilUsaha: [],
      selectedProfilUsaha: null,
      showFrame: false,
      showMessage: false,
      surat_umkm: null,
      finishResult: null,
      messageResult: null,
      perizinan: [],
      profil_usaha: [],
      selectedKategoriUsaha:null,
      geotagging:null,
      selectedPage: 1,
      maxPage: 2,
      kategori_usaha_bppjb:[],
      OptNamaProduk:[],
      selectedJenisUsahaBPPJB:null,
      // listPath: '/pemodalan-usaha',
      produkUsaha: {
        produk_id: null,
        data_produk: []
      },
      bahan_bppjb:[],      
      satuan_bppjb:[],
      selectedJenisProduk:null,
      selectedPunyaUmkm:null,    
      selectedSatuan:null,
      selectedJamuanPimpinan:null,
      selectedPesananDadakan:null,
      selectedHalal:null,
      imagePreview: null,
      imagePreviewProduk: null,
      logo_usaha:null,     
      selectedPerizinanUsaha:null,
      model: {
        
        lat: null,
        long: null,
        mulai_beroperasi: null,
        kecamatan: null,
        kelurahan: null,
        provinsi: null,
        alamat_usaha: null,
        kategori_usaha:null,
        jenis_usaha: null,
        nama_usaha: null,
        nomor_perizinan: null,
        pendamping_nama: null,
        kasatpel_nama: null,
        skpd_pembina: null,
        kasatpel_id: null,
        pendamping_id: null,
        skpd: null,
        nik: null,
        nama: null,
        email: null,
        no_hp: null,
        pkp_nonpkp: null,
        no_npwp: null,
        account_number: null,
        spt_tahunan: null,
        kode_pos: null,
        alamat: null,        
        id: null,
        disabilitas:null,
        jenis_produk:null,
        jenis_perizinan_usaha:null,

        file: null,
        fileLogoUsaha:null,
        logo_produk:null,
        foto_produk1:null,
        foto_produk2:null,
        foto_produk3:null,
        tgl_terbit_sk_umkm:null,
        punya_sk_umkm:null,
        produks:[
          {
            nama_produk:null,
            ketersediaan:null,
            asal_produk:null,
            harga_jual:null,
            satuan:null,
            min_pesan:null,
            maks_pesan:null,
            jamuan_pimpinan:null,
            pesanan_dadakan:null,
            halal:null,
            deskripsi_produk:null,
            // BAHAN
            sku_produk:null,
            merk:null,
            tipe:null,
            panjang_dimensi:null,
            lebar_dimensi:null,
            tinggi_dimensi:null,
            bahan:null,
            bahan_lainnya:null,
            ramah_lingkungan:null,
            // BUKU
            judul_buku:null,
            pencipta_buku:null,
            // KESENIAN
            asal_daerah:null,
            // FOTO PRODUK
            logo_produk:null,
            foto_produk1:null,
            foto_produk2:null,
            foto_produk3:null,

          }          
        ]

      },
      height: '600',
      OptJenisProduk: [
        { id: 'barang', label: 'Barang' },
        { id: 'makanan', label: 'Makan dan Minum' },
        { id: 'buku', label: 'Buku' },
        { id: 'kesenian', label: 'Alat Kesenian' }
      ],
      optionsBoolean: [
        { id: 'YA', text: 'IYA' },
        { id: 'TIDAK', text: 'TIDAK' }
      ],
      optionsSptTahunan: [
        { id: 'ada', label: 'Ada' },
        { id: 'tidak', label: 'Tidak Ada' }
      ],
      OptKetersediaan: [
        { id: 'Ready Stock', label: 'Ready Stock' },
        { id: 'H-1', label: 'H-1' },
        { id: 'Pre Order', label: 'Pre-Order' }
      ],
      OptAsalProduk: [
        { id: 'Buatan Sendiri', label: 'Buatan Sendiri' },
        { id: 'Luar Negeri', label: 'Luar Negeri' },
        { id: 'Dalam Negeri', label: 'Dalam Negeri' }
      ],
      OptJenisUsahaBPPJB: [
        { id: 'bu', label: 'Badan Usaha' },
        { id: 'perorangan', label: 'Perorangan' },
        { id: 'koperasi', label: 'Koperasi' }
      ],
      OptJenisPerizinanUsahaBPPJB: [
        { id: 'iumk', label: 'Izin Usaha Mikro Kecil' },
        { id: 'ipirt', label: 'Izin Pangan dan Industri Rumah Tangga' },
        { id: 'sku', label: 'Surat Keterangan Usaha' },
        { id: 'perda', label: 'Peraturan Daerah' },
        { id: 'nib', label: 'Nomor Induk Berusaha (NIB)' }
      ],
      disabledDates: {
        from: new Date(
          moment(vm.$app.current_date)
            .subtract(vm.$app.age_limit, 'years')
            .format('YYYY-MM-DD')
        )
      },
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      },
    }
  },
  computed: {
    sudahPilihPerizinan() {
      return !_.isEmpty(this.perizinan)
    },
    sudahPilihProfilUsaha() {
      return !_.isEmpty(this.profil_usaha)
    }
  },
  watch: {
    imageProduk: function(n, o) {
      if (n) {
          this.imagePreviewProduk = n.inputURL
      }
    },
    selectedPage: {
      deep: true,
      handler(val) {
        this.$nextTick(() => {
          this.calculateHeight()
        })
      }
    },
    selectedPerizinan(value) {
      let filtered = _.filter(this.perizinans, ['id', value]).pop()
      this.perizinan = filtered
      this.model.nomor_perizinan = this.perizinan.nomor
      
    },
    selectedProfilUsaha(value) {
      let filtered = _.filter(this.profilUsaha, ['id', value]).pop()
      this.profil_usaha = filtered
      this.geotagging = this.profil_usaha.geotagging.split(',')
      this.model.nama_usaha = this.profil_usaha.nama_usaha
      this.model.alamat_usaha = this.profil_usaha.alamat_usaha
      this.model.provinsi = this.profil_usaha.provinsi
      this.model.kabupaten = this.profil_usaha.kabupaten
      this.model.kecamatan = this.profil_usaha.kecamatan
      this.model.kelurahan = this.profil_usaha.kelurahan
      this.model.mulai_beroperasi = this.profil_usaha.mulai_beroperasi
      this.model.long = this.geotagging[0]
      this.model.lat = this.geotagging[1]
      this.getProdukUsaha(value)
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

        
      }
    }
  },
  async created() {
    this.onModelChanged()
    this.imagePreviewProduk = '/images/placeholder-landscape.png'
    await this.getPeserta()
    this.calculateHeight()
  },
  methods: {
    addKP(){
      this.model.produks.push({
        nama_produk: null,
        ketersediaan:null,
        asal_produk:null,
        harga_jual:null,
        satuan:null,
        min_pesan:null,
        maks_pesan:null,
        jamuan_pimpinan:null,
        pesanan_dadakan:null,
        halal:null,
        deskripsi_produk:null,
        // BAHAN
        sku_produk:null,
        merk:null,
        tipe:null,
        panjang_dimensi:null,
        lebar_dimensi:null,
        tinggi_dimensi:null,
        bahan:null,
        bahan_lainnya:null,
        ramah_lingkungan:null,
        // BUKU
        judul_buku:null,
        pencipta_buku:null,
        // KESENIAN
        asal_daerah:null,
        // foto produk
        logo_produk:null,
        foto_produk1:null,
        foto_produk2:null,
        foto_produk3:null,
      })
    },
    async onProcessProduk(result) {
      this.imageProduk = result
    },
    onModelChanged() {
      this.imagePreviewProduk = this.model.has_foto_produk
        ? this.model.foto_produk
        : '/images/placeholder-landscape.png'
    },
    calculateHeight() {
      this.height = this.$refs.profilUsaha.clientHeight
    },
    async getProdukUsaha(value){
      vm.$http
        .get(vm.$app.route('admin.facility.getProdukUsaha', { id: value }))
        .then(res => {
          this.produkUsaha = res.data
        })
    },
    async cekPengajuan(peserta_id) {
      let { data } = await this.$http.get(
        this.$app.route('admin.eorder-integrasi.pengajuan-cek', {
          id: peserta_id
        })
      )
      if (data.pengajuan == false) {
        let result = await this.$app.swal({
          title: 'Peringatan',
          text: 'Maaf, anda sudah pernah melakukan pengajuan',
          type: 'warning',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Maaf ya',
          allowOutsideClick: false
        })
        if (result) {
          this.$router.push('/peserta-eorder')
        }
      }
    },
    async cekNpwp() {
      let vm = this
      //this.loading = true
      let { data } = await this.$http
      .post(this.$app.route('admin.eorder-integrasi.npwp-cek', { npwp: this.model.no_npwp }))
      .catch(error => {
        vm.loading = false
        vm.$app.swal(
        'Koneksi Bermasalah.' + error
        )
        return { data: { status: false } }
      })
      if (data.status === 0) {
        vm.$app.alert.warning(
        'Tidak ditemukan NPWP tersebut!'
        )
        vm.model.pkp_nonpkp = null
        return false
      }
      let item = data.data
      this.$app.swal({
            type: 'success',
            title: 'NPWP BERHASIL DITEMUKAN',
            text: item.NAMA +' yang beralamat '+item.ALAMAT
          })
      if(item.KLU == 'PEGAWAI NEGERI SIPIL' || item.STATUS_PKP == 'PKP'){
        let result = await this.$app.swal({
          title: 'Peringatan',
          text: 'Maaf, status anda ASN atau status PKP',
          type: 'warning',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Maaf ya',
          allowOutsideClick: false
        })
        if (result) {
          this.$router.push('/peserta-eorder')
        }
      }else{
        vm.model.pkp_nonpkp = item.STATUS_PKP
      }
      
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
        this.model.nik = this.pesertaKelompokSasaran.peserta.nik
        this.model.nama = this.pesertaKelompokSasaran.peserta.nama
        this.model.email = this.pesertaKelompokSasaran.peserta.email
        this.model.no_hp = this.pesertaKelompokSasaran.peserta.ponsel
        this.model.skpd = this.pesertaKelompokSasaran.peserta.skpd_id
        this.model.kasatpel_id = this.pesertaKelompokSasaran.kasatpel.id
        this.model.pendamping_id = this.pesertaKelompokSasaran.pendamping.id
        this.model.pendamping_nama = this.pesertaKelompokSasaran.pendamping.nama
        this.model.kasatpel_nama = this.pesertaKelompokSasaran.kasatpel.nama
        this.model.skpd_pembina = this.pesertaKelompokSasaran.kasatpel.nama_skpd
          ? this.pesertaKelompokSasaran.peserta.skpd.nama
          : this.pesertaKelompokSasaran.pelatihan
          ? this.pesertaKelompokSasaran.pelatihan.pelatihan.skpd.nama
          : null

        this.perizinans = this.pesertaKelompokSasaran.perizinan
        this.getPesertaDokumen(this.pesertaKelompokSasaran.peserta.slug_path)
        this.getProfilUsaha(this.pesertaKelompokSasaran.peserta_id)
        this.cekPengajuan(this.pesertaKelompokSasaran.peserta_id)
        this.getKategoriUsaha()
        this.getBahan()
        this.getSatuan()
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
    async getKategoriUsaha(){
      let { data } = await this.$http.get(
        this.$app.route('admin.general.get-kategori-usaha')
      )
      this.kategori_usaha_bppjb = data
    },
    async getBahan(){
      let { data } = await this.$http.get(
        this.$app.route('admin.general.get-bahan-produk')
      )
      this.bahan_bppjb = data
    },
    async getSatuan(){
      let { data } = await this.$http.get(
        this.$app.route('admin.general.get-satuan-produk')
      )
      this.satuan_bppjb = data
    },
    async ajukanEorder() {
      
      this.loading = true
      let router = this.$router
      this.model.fileLogoUsaha = this.logo_usaha
      this.model.kategori_usaha = this.selectedKategoriUsaha
      this.model.jenis_produk = this.selectedJenisProduk
      this.model.jenis_usaha = this.selectedJenisUsahaBPPJB
      this.model.jenis_perizinan_usaha = this.selectedPerizinanUsaha
      this.model.file = this.surat_umkm
      this.model.punya_sk_umkm = this.selectedPunyaUmkm

      let action = this.$app.route('admin.eorder-integrasi.process-eorder')
      let formData = this.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(action, formData)

        this.loading = false

        if (data.code == 501) {
          this.$app.swal({
            type: 'error',
            title: 'Periksa Kembali',
            text: data.message
          })
          
        } else {
          this.$app.noty[data.status](data.message)
          this.$router.push('/peserta-eorder')
        }
      } catch (error) {
        this.$app.error(error)
        this.loading = false
      }
    },
    formatTglLahir(date) {
      return moment(date).format('DD-MMM-YYYY')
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
