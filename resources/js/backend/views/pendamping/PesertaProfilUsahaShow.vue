<template>
  <div>
    <ve-loading
      v-model="loading"
      :is-full-screen="true"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card>
      <div class="row d-flex justify-content-end">
        <a :href="urlDownload" target="_blank" class="btn btn-primary"
        >Download Profil Usaha</a
        >
      </div>
    </b-card>
    <b-card id="my-account">
      <b-row class="justify-content-center">
        <b-col lg="12" md="12" sm="12">
          <div id="wrapper">
            <b-tabs content-class="my-0" id="tabs-myprofile">
              <b-tab no-body title="Profile" active>
                <template slot="title">
                  <i class="fe fe-map-pin"></i> Alamat Usaha
                </template>
                <h5>Informasi</h5>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Kategori ( Jenis Usaha )"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.jenis_usaha"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Status Badan Usaha"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.status_badan_usaha"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Nama Lengkap Usaha / Perusahaan"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.nama_lengkap_perusahaan"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Nama Komersil"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.nama_komersil"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="NIB"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.nib"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Modal Usaha Saat Pendirian"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.modal_usaha"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Total Omset Per Tahun"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.omset"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Jumlah Tenaga Kerja"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.tenaga_kerja"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="NPWP Badan Usaha"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.npwp"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Mulai Beroperasi"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.mulai_beroperasi"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Tempat Usaha"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.tempat_usaha"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Alamat Usaha"
                  label-for="alamat_usaha"
                >
                  <b-form-textarea
                    id="alamat_usaha"
                    class="h5"
                    v-model="alamatUsaha"
                    plaintext
                    readonly
                  ></b-form-textarea>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Ponsel"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.ponsel"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Email"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.email"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Website Utama"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.alamatUsaha.website_utama"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Alamat Usaha Online"
                  label-for="name"
                >
                  <template
                    v-if="model.alamatUsaha.alamat_usaha_online.length > 0"
                  >
                    <ol class="m-0 pl-2">
                      <li
                        v-for="(alamat, index) in model.alamatUsaha
                          .alamat_usaha_online"
                        :key="index"
                      >
                        <p class="m-0 pt-1">
                          {{ alamat.media_pemasaran }} -
                          {{ alamat.nama_usaha }} - {{ alamat.url }} ({{
                            alamat.verifikasi == 0
                              ? 'Menunggu Verifikasi'
                              : 'Sudah Verifikasi'
                          }})
                        </p>
                      </li>
                    </ol>
                  </template>
                  <template v-else>
                    -
                  </template>
                </b-form-group>
                <hr />

                <b-card v-if="model.alamatUsaha.produk.length > 0" no-body>
                  <h5>Katalog Produk</h5>
                  <div
                    class="row shadow p-1 py-4 rounded my-3"
                    v-for="(produk, index) in model.alamatUsaha.produk"
                    :key="index"
                  >
                    <div class="col-md-12">
                      <b-form-group
                        label-cols-sm="4"
                        label-cols-lg="4"
                        content-cols-sm
                        content-cols-lg="7"
                        label="Nama Produk"
                        label-for="name"
                      >
                        <b-form-input
                          id="name"
                          class="h5"
                          v-model="produk.nama_produk"
                          plaintext
                          readonly
                        ></b-form-input>
                      </b-form-group>
                      <b-form-group
                        label-cols-sm="4"
                        label-cols-lg="4"
                        content-cols-sm
                        content-cols-lg="7"
                        label="Deskripsi"
                        label-for="name"
                      >
                        <b-form-input
                          id="name"
                          class="h5"
                          v-model="produk.deskripsi"
                          plaintext
                          readonly
                        ></b-form-input>
                      </b-form-group>
                      <b-form-group
                        label-cols-sm="4"
                        label-cols-lg="4"
                        content-cols-sm
                        content-cols-lg="7"
                        label="Harga Awal"
                        label-for="name"
                      >
                        <b-form-input
                          id="name"
                          class="h5"
                          v-model="produk.harga_asli"
                          plaintext
                          readonly
                        ></b-form-input>
                      </b-form-group>
                      <b-form-group
                        label-cols-sm="4"
                        label-cols-lg="4"
                        content-cols-sm
                        content-cols-lg="7"
                        label="Diskon"
                        label-for="name"
                      >
                        <b-form-input
                          id="name"
                          class="h5"
                          v-model="produk.harga_diskon"
                          plaintext
                          readonly
                        ></b-form-input>
                      </b-form-group>
                      <div class="row g-1">
                        <div class="col-md-12">
                          <h6 class="ml-3">Foto Produk</h6>
                        </div>
                        <div class="col-md-1"></div>
                        <div
                          class="col-md-2 rounded"
                          style="height: 12rem;"
                          v-for="(photo, indexPhoto) in produk.foto"
                          :key="indexPhoto"
                        >
                          <b-img
                            style="object-fit: cover; object-position: center; height: 75% !important;"
                            :src="photo.image_url_large"
                            class="img-fluid w-100"
                          ></b-img>
                        </div>
                        <div class="col-md-1"></div>
                      </div>
                    </div>
                  </div>
                </b-card>
              </b-tab>

              <b-tab no-body title="pengusaha">
                <template slot="title">
                  <i class="fe fe-file-text"></i> Identitas Pengusaha
                </template>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="NIK"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.identitasPengusaha.nik"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="NPWP"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.identitasPengusaha.npwp"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Nama"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.identitasPengusaha.nama"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Jenis Kelamin"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="jenisKelamin"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Disabilitas"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="disabilitas"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Tanggal Lahir"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.identitasPengusaha.tgl_lahir"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Status Pengusaha"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="statusPengusaha"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>

                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Nomor Whatsapp"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.identitasPengusaha.ponsel"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Email"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.identitasPengusaha.email"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Jenjang Pendidikan Terakhir"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.identitasPengusaha.pendidikan"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
              </b-tab>
              <b-tab no-body title="penghargaan">
                <template slot="title">
                  <i class="fe fe-award"></i> Penghargaan
                </template>
                <template
                  v-for="(penghargaan, index) in model.penghargaanUsaha"
                >
                  <b-card class="border" no-body :key="index">
                    <b-card-body>
                      <div class="text-center mt-4" style="min-height: 185px">
                        <h4>{{ penghargaan.nama_penghargaan }}</h4>
                        <div class="profil-usaha-content text-left">
                          <b-form-group>
                            <template slot="label">
                              <small class="font-weight-bold"
                              >Jenis Penghargaan</small
                              >
                            </template>
                            {{ penghargaan.jenis_penghargaan }}
                          </b-form-group>
                          <b-form-group>
                            <template slot="label">
                              <small class="font-weight-bold"
                              >Pemberi Penghargaan</small
                              >
                            </template>
                            {{ penghargaan.pemberi_penghargaan }}
                          </b-form-group>
                          <b-form-group>
                            <template slot="label">
                              <small class="font-weight-bold"
                              >Tanggal Penghargaan</small
                              >
                            </template>
                            {{ penghargaan.tanggal_penghargaan }}
                          </b-form-group>
                          <b-form-group>
                            <template slot="label">
                              <small class="font-weight-bold">Dokumen</small>
                            </template>
                            <a
                              :href="penghargaan.image_url_large"
                              target="_blank"
                              class="btn btn-info"
                            >Lihat Dokumen</a
                            >
                          </b-form-group>
                        </div>
                      </div>
                    </b-card-body>
                  </b-card>
                </template>
              </b-tab>

              <b-tab no-body title="Blok IV">
                <template slot="title">
                  <i class="fe fe-clock"></i> Riwayat Pembinaan
                </template>
                <div class="content-riwayat-pembinaan">
                  <div class="pelatihan mb-n3">
                    <div class="jakpreneur-color h4 mb-4">Pelatihan</div>
                    <riwayat-pelatihan :pesertaId="id"></riwayat-pelatihan>
                  </div>
                  <div class="pendampingan mb-n3">
                    <div class="jakpreneur-color h4 mb-4">Pendampingan</div>
                    <riwayat-pendampingan :pesertaId="id"></riwayat-pendampingan>
                  </div>
                  <div class="perizinan mb-n3">
                    <div class="jakpreneur-color h4 mb-4">Perizinan</div>
                    <riwayat-perizinan :pesertaId="id"></riwayat-perizinan>
                  </div>
                  <div class="pemasaran mb-5">
                    <div class="jakpreneur-color h4 mb-4">Pemasaran</div>
                    <riwayat-pemasaran :pesertaId="id"></riwayat-pemasaran>
                  </div>
                  <div class="laporan-keuangan">
                    <div class="jakpreneur-color h4 mb-4">
                      Pelaporan Keuangan
                    </div>
                    <riwayat-laporan-keuangan :pesertaId="id"></riwayat-laporan-keuangan>
                  </div>
                  <div class="pemodalan">
                    <div class="jakpreneur-color h4 mb-4">Pemodalan</div>
                    <riwayat-pemodalan :pesertaId="id"></riwayat-pemodalan>
                  </div>
                </div>
              </b-tab>

              <b-tab no-body title="Blok IV">
                <template slot="title">
                  <i class="fe fe-shield"></i> Izin dan Standarisasi Usaha
                </template>
                <b-form-group :label-cols="3">
                  <template slot="label">
                    Izin Usaha
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Izin Usaha"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Penanaman Modal Dalam Negeri (PMDN)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Penanaman Modal Dalam Negeri (PMDN)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>

                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pangan Industri Rumah Tangga (PIRT)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Pangan Industri Rumah Tangga (PIRT)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    MD/BPOM
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="MD/BPOM"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Izin Mendirikan Bangunan (IMB)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Izin Mendirikan Bangunan (IMB)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Izin Lokasi
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Izin Lokasi)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Izin Gangguan (UUG/HO)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Izin Gangguan (UUG/HO)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Izin Daftar Perusahaan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Izin Daftar Perusahaan"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Jasa Keuangan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Jasa Keuangan"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Koordinat (untuk usaha Perikanan)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Koordinat (untuk usaha Perikanan)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Tanda Daftar Perusahaan (TDP)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Tanda Daftar Perusahaan (TDP)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Lingkungan Hidup dan Kehutanan)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Lingkungan Hidup dan Kehutanan)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Energi dan Sumber Daya Mineral
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Energi dan Sumber Daya Mineral"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Ketenagakerjaan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Ketenagakerjaan"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Simpan Pinjam
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Simpan Pinjam"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pekerjaan Umum dan Perumahan Rakyat
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Pekerjaan Umum dan Perumahan Rakyat"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Transportasi
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Transportasi"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Kesehatan, Obat, dan Makanan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Kesehatan, Obat, dan Makanan"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Izin Usaha lainnya
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Izin Usaha lainnya"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Standarisasi Usaha /Produk
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Standarisasi Usaha /Produk"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Standard Nasional Indonesia (SNI)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Standard Nasional Indonesia (SNI)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Halal
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Halal"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Nutrition Fact/ Uji Produk
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Nutrition Fact/ Uji Produk"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    HACCP (Hazard Analisis Critical Control Point)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="HACCP (Hazard Analisis Critical Control Point)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Merek
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Merek"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Mitigasi Kebencanaan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Mitigasi Kebencanaan"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    ISO-9001:2015 (Standar Manajemen Keamanan Mutu)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="ISO-9001:2015 (Standar Manajemen Keamanan Mutu)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    ISO-22000:2018 (Standar Manajemen Keamanan Pangan)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="ISO-22000:2018 (Standar Manajemen Keamanan Pangan)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    ISO-14001:2015 (Sistem Manajemen Lingkungan)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="ISO-14001:2015 (Sistem Manajemen Lingkungan)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Standarisai Lainnya
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Standarisai Lainnya"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
              </b-tab>

              <b-tab no-body title="Blok VIII BLOK TENAGA KERJA">
                <template slot="title">
                  <i class="fe fe-users"></i> Tenaga Kerja
                </template>
                <b-form-group :label-cols="3">
                  <template slot="label">
                    Jumlah Tenaga Kerja
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="jumlah_tenaga_kerja"
                    name="jumlah_tenaga_kerja"
                    required
                    placeholder="7"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                  <!-- <v-select2
                    id="status_badan_usaha"
                    label="nama"
                    required
                    class="style-chooser p-0 col"
                    v-model="model.blokX.status_badan_usaha"
                    :options="dataStatusBadanUsaha"
                  >
                    <template slot="no-options">Pilih Izin Usaha</template>
                    <template slot="option" slot-scope="option">
                      <div class="d-center">{{ option.nama }}</div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">{{ option.nama }}</div>
                    </template>
                  </v-select2> -->
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Tenaga Kerja Yang dibayar
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Tenaga Kerja Yang dibayar"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Tenaga kerja kluarga/tidak dibayar
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Tenaga kerja kluarga/tidak dibayar"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Tingkat Pendidikan Tenaga Kerja
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Tamat SMA/ Sederajat"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Balas Jasa Pekerja (Rp)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Rp.Upah dan gaji"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Insentif lainnya
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Rp"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Jumlah Bulan Kerja dalam satu tahun
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="8 Bulan"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Rata-rata hari kerja per bulan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="22 Hari"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Rata-rata jam kerja per hari
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="8 Jam"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
              </b-tab>

              <b-tab no-body title="BLOK VI">
                <template slot="title">
                  <i class="fe fe-box"></i> Bahan Baku Penolong
                </template>
                <b-form-group :label-cols="3">
                  <template slot="label">
                    Sumber Pembelian Bahan Baku/Penolong
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="jumlah_tenaga_kerja"
                    name="jumlah_tenaga_kerja"
                    required
                    placeholder="Sumber Pembelian Bahan Baku/Penolong"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                  <!-- <v-select2
                    id="status_badan_usaha"
                    label="nama"
                    required
                    class="style-chooser p-0 col"
                    v-model="model.blokX.status_badan_usaha"
                    :options="dataStatusBadanUsaha"
                  >
                    <template slot="no-options">Pilih Izin Usaha</template>
                    <template slot="option" slot-scope="option">
                      <div class="d-center">{{ option.nama }}</div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">{{ option.nama }}</div>
                    </template>
                  </v-select2> -->
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Bahan Baku Utama
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Bahan Baku Utama"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Bahan Baku Lainnya
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Bahan Baku Lainnya "
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Berdasarkan Skala Usaha
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Usaha Mikro,Usaha Kecil,Usaha Menengah,Usaha Besar"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Usaha Mikro
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="25%"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Usaha Kecil
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="25%"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Usaha Menengah
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="25%"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Usaha Besar
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="25%"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Jumlah
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="100%"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Berdasarkan Wilayah
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Sumber Bahan Baku Utama Berdasarkan Wilayah  Dalam Negeri / Luar negeri"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Dalam Negeri
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="95%"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Sumber Bahan Baku Utama Luar negeri
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="5% Nama Negara Luar"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
              </b-tab>

              <b-tab no-body title="BLOK VII">
                <template slot="title">
                  <i class="fe fe-layers"></i> Produksi
                </template>
                <b-form-group :label-cols="3">
                  <template slot="label">
                    Produksi Barang/Jasa yang Dihasilkan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="jumlah_tenaga_kerja"
                    name="jumlah_tenaga_kerja"
                    required
                    placeholder="Nama Produk/Jasa"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                  <!-- <v-select2
                    id="status_badan_usaha"
                    label="nama"
                    required
                    class="style-chooser p-0 col"
                    v-model="model.blokX.status_badan_usaha"
                    :options="dataStatusBadanUsaha"
                  >
                    <template slot="no-options">Pilih Izin Usaha</template>
                    <template slot="option" slot-scope="option">
                      <div class="d-center">{{ option.nama }}</div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">{{ option.nama }}</div>
                    </template>
                  </v-select2> -->
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Penjualan dan Pembelian dari kegiatan utama
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Nilai Penjualan,Nilai pembelian barang yang terjual dll"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>

                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pendapatan tambahan bulan yang lalu
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Dalam Negeri"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pemasaran Produk Barang/Jasa yang Dihasilkan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Rumah Tangga/ Konsumen Akhir"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pemasaran Produk Berdasarkan Wilayah
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder=" Dalam satu desa/kelurahan/setara ( Dalam Negeri )"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Nilai Penjualan/Omzet (Rp)
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder=" Rp.8000.000 ( Dalam Negeri )"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Metode Pemasaran yang digunakan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder=" Digital (E-Commerce) / Non Digital (Pasar)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
              </b-tab>

              <b-tab no-body title="BLOK X">
                <template slot="title">
                  <i class="fe fe-credit-card"></i> Kemitraan
                </template>
                <b-form-group :label-cols="3">
                  <template slot="label">
                    NAMA MITRA
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="jumlah_tenaga_kerja"
                    name="jumlah_tenaga_kerja"
                    required
                    placeholder="NAMA MITRA USAHA"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                  <!-- <v-select2
                    id="status_badan_usaha"
                    label="nama"
                    required
                    class="style-chooser p-0 col"
                    v-model="model.blokX.status_badan_usaha"
                    :options="dataStatusBadanUsaha"
                  >
                    <template slot="no-options">Pilih Izin Usaha</template>
                    <template slot="option" slot-scope="option">
                      <div class="d-center">{{ option.nama }}</div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">{{ option.nama }}</div>
                    </template>
                  </v-select2> -->
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    ALAMAT MITRA USAHA
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="JL. PERINTIS, KELAPA GADING, JAKARTA UTARA"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>

                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    NO TELPON MITRA
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="0812XXXXXXX"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Kode Lingkup Kemitraan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Dalam rangka Supply Chain, Dalam rangka pemasaran produk"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Kode Pola Kemitraan
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder=" Kerja sama Operasional) / Bagi Hasil"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
              </b-tab>

              <b-tab no-body title="BLOK XI">
                <template slot="title">
                  <i class="fe fe-dollar-sign"></i> Laporan Keuangan Usaha
                </template>
                <b-form-group :label-cols="3">
                  <template slot="label">
                    Apakah memiliki laporan keuangan tahun terkahir
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="jumlah_tenaga_kerja"
                    name="jumlah_tenaga_kerja"
                    required
                    placeholder="Ya/Tidak"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                  <!-- <v-select2
                    id="status_badan_usaha"
                    label="nama"
                    required
                    class="style-chooser p-0 col"
                    v-model="model.blokX.status_badan_usaha"
                    :options="dataStatusBadanUsaha"
                  >
                    <template slot="no-options">Pilih Izin Usaha</template>
                    <template slot="option" slot-scope="option">
                      <div class="d-center">{{ option.nama }}</div>
                    </template>
                    <template slot="selected-option" slot-scope="option">
                      <div class="selected d-center text-dark">{{ option.nama }}</div>
                    </template>
                  </v-select2> -->
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pendapatan per 31 Tahun Lalu
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder=" Omzet, Pendapatan Operasional, Pendapatan Lainnya"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>

                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pajak Penghasilan Badan ( Uraian )
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="PPh Badan Pasal 25, PPh Final atas Omzet"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Pengeluaran Umum ( Uraian )
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="x. Biaya lainnya (misal: retribusi, iuran organisasi, pengeluaran pakaian kerja, makanan, dll)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Asset
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder=" Lancar (kas, setara kas, persediaan, dan lain-lain), Aset Tetap, Investasi"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
                <b-form-group
                  label-for="nama_lengkap_perusahaan"
                  :label-cols="3"
                >
                  <template slot="label">
                    Modal Pinjaman/Luar
                    <b-badge pill variant="danger" class="ml-2 badge-required">
                      ( Coming soon)
                    </b-badge>
                  </template>
                  <b-form-input
                    id="nama_lengkap_perusahaan"
                    name="nama_lengkap_perusahaan"
                    required
                    placeholder="Lancar/Pinjaman Jangka Pendek (kurang dari satu tahun)/Tidak Lancar/Pinjaman Jangka Panjang (lebih dari satu tahun)"
                    v-model="model.blokX.nama_lengkap_perusahaan"
                  ></b-form-input>
                </b-form-group>
              </b-tab>
            </b-tabs>
          </div>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
import UploadFile from '../parts/UploadFile'
import ProfilKasatpel from '../parts/ProfilKasatpel'
import ProfilPendamping from '../parts/ProfilPendamping'
import ProfilPeserta from '../parts/ProfilPeserta'
import ProfilAdmin from '../parts/ProfilAdmin'
import HistoryPeserta from '../parts/HistoryPeserta'
import HistoryPendamping from '../parts/HistoryPendamping'
import ProfilUsaha from '../peserta/ProfilUsaha'
import { createNamespacedHelpers } from 'vuex'
const accountStore = createNamespacedHelpers('account')

export default {
  name: 'MyProfil',
  components: {
    kasatpel: ProfilKasatpel,
    pendamping: ProfilPendamping,
    peserta: ProfilPeserta,
    admin: ProfilAdmin, //admin skpd profile
    UploadFile,
    HistoryPeserta,
    HistoryPendamping,
    ProfilUsaha,
    UpdateAccount: () => import('@/backend/views/account/UpdateAccount'),
    RiwayatPelatihan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPelatihan'
      ),
    RiwayatPendampingan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPendampingan'
      ),
    RiwayatPerizinan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPerizinan'
      ),
    RiwayatPemasaran: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemasaran'
      ),
    RiwayatLaporanKeuangan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatLaporanKeuangan'
      ),
    RiwayatPemodalan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemodalan'
      )
  },
  props: ['id'],
  data() {
    return {
      profilKey: 1,
      profil: null,
      jenisProfil: null,
      editMode: false,
      editSelected: null,
      loadingSave: false,
      model: {
        alamatUsaha: {
          alamat_rumah: null,
          alamat_usaha: null,
          created_at: null,
          email: null,
          geotagging: null,
          id: null,
          jenis_usaha: null,
          kabupaten: null,
          kecamatan: null,
          kelurahan: null,
          modal_usaha: null,
          mulai_beroperasi: null,
          nama_komersil: null,
          nama_lengkap_perusahaan: null,
          nib: null,
          no_rt: null,
          no_rw: null,
          npwp: null,
          omset: null,
          operasional_usaha: null,
          ponsel: null,
          produk: [],
          provinsi: null,
          status_badan_usaha: null,
          tempat_usaha: null,
          tenaga_kerja: null,
          updated_at: null,
          user: {
            profil: null
          },
          user_id: null,
          verifikasi: null,
          website_utama: null,
          websites: null
        },
        identitasPengusaha: {
          id: null,
          slug_path: null,
          peserta_id: null,
          nama: null,
          jenis_kelamin: null,
          disabilitas: null,
          tgl_lahir: null,
          status_pengusaha: null,
          nik: null,
          npwp: null,
          alamat: null,
          kelurahan: null,
          kabupaten: null,
          kecamatan: null,
          provinsi: null,
          no_rt: null,
          no_rw: null,
          kode_pos: null,
          email: null,
          ponsel: null,
          pendidikan: null
        },
        penghargaanUsaha: [],
        blokX: {
          status_badan_usaha: null,
          nama_lengkap_perusahaan: null
        }
      },
      loading: false,
      dataStatusBadanUsaha: [
        { id: 'PT', nama: 'PT' },
        { id: 'Yayasan', nama: 'Yayasan' },
        { id: 'CV', nama: 'CV' }
      ],
      tahapans: [
        {
          nama: 'Pelatihan',
          img: '/assets/jakpreneur/tahapan/1.svg',
          url: '/peserta-pelatihan'
        },
        {
          nama: 'Pendampingan',
          img: '/assets/jakpreneur/tahapan/2.svg',
          url: '/peserta-pendampingan'
        },
        {
          nama: 'Perijinan',
          img: '/assets/jakpreneur/tahapan/3.svg',
          url: '/peserta-perizinan'
        },
        {
          nama: 'Pemasaran',
          img: '/assets/jakpreneur/tahapan/4.svg',
          url: '/peserta-pemasaran'
        },
        {
          nama: 'Pelaporan Keuangan',
          img: '/assets/jakpreneur/tahapan/5.svg',
          url: '/peserta-pelaporan'
        },
        {
          nama: 'Pemodalan',
          img: '/assets/jakpreneur/tahapan/6.svg',
          url: '/peserta-pemodalan'
        }
      ]
    }
  },
  computed: {
    ...accountStore.mapState({
      profilPeserta: 'profilPeserta'
    }),
    jenisKelamin() {
      return this.model.identitasPengusaha.jenis_kelamin == 1
        ? 'Laki-laki'
        : 'Perempuan'
    },
    statusPengusaha() {
      return this.model.identitasPengusaha.status_pengusaha == 'pemilik'
        ? 'Pemilik'
        : 'Pemilik dan Pengelola'
    },
    disabilitas() {
      return this.model.identitasPengusaha.disabilitas == 1 ? 'Ya' : 'Tidak'
    },
    user() {
      return this.$app.user.id
    },
    masyarakatPendamping: function() {
      if (this.jenisProfil == 'peserta' || this.jenisProfil == 'pendamping')
        return true
      return false
    },
    masyarakat: function() {
      if (this.jenisProfil == 'peserta') return true
      return false
    },
    urlDownload() {
      let profilUsaha = this.$route.params.id
      const idUser = this.$route.params.detail
      return `${this.$app.frontend}/download/profil-usaha/${idUser}/${profilUsaha}`
    },
    alamatUsaha() {
      let alamatRumah = this.model.alamatUsaha.user.profil
      return this.model.alamatUsaha.alamat_rumah == 1
        ? `KELURAHAN ${alamatRumah.kelurahan} KECAMATAN ${alamatRumah.kecamatan} KABUPATEN/KOTA ${alamatRumah.kabupaten} PROVINSI ${alamatRumah.provinsi}`
        : this.model.alamatUsaha.alamat_usaha
    }
  },
  watch: {
    profilPeserta: function(n, o) {
      this.setDataModel(n)
    }
  },
  created() {
    if (_.isEmpty(this.profilPeserta)) {
      this.getProfilPeserta(this.id)
    } else {
      this.setDataModel(this.profilPeserta)
    }
    this.getUserJenisUsaha()
    this.fetchDataPeserta()
    this.getPenghargaanUsaha()
    // this.restu()
  },
  methods: {
    ...accountStore.mapActions({
      getProfilPeserta: 'queryProfilPeserta'
    }),
    setDataModel(data) {
      // consoloe.log(data)
      Object.keys(data).forEach(key => {
        if (key in this.model) {
          this.model[key] = data[key]
        }
      })
      this.profil = data.profil
      let baru = data.profil_type
      if (baru == 'App\\Models\\ProfilPeserta') {
        this.jenisProfil = 'peserta'
      }
      if (baru == 'App\\Models\\ProfilKasatpel') {
        this.jenisProfil = 'kasatpel'
      }
      if (baru == 'App\\Models\\ProfilPendamping') {
        this.jenisProfil = 'pendamping'
      }
      if (baru == 'App\\Models\\ProfilAdmin') {
        this.jenisProfil = 'admin'
      }
    },
    async refreshProfil() {
      await this.getProfilPeserta(this.id)
      this.$nextTick(() => (this.profilKey = this.profilKey + 1))
    },
    async closeUploadFoto() {
      window.location.reload(true)
      //close the upload form on success event
      // await this.fetchData()
      this.$refs.uploadFoto.hide()
    },
    async getUserJenisUsaha() {
      this.loading = true
      const idProfilUsaha = this.$route.params.id
      const idUser = this.$route.params.detail
      this.$http
        .get(`/api/profil/usaha/${idUser}/${idProfilUsaha}`)
        .then(response => {
          this.loading = false
          this.model.alamatUsaha = response.data.data
        })
        .catch(error => {
          // console.log(error)
        })
    },
    async fetchDataPeserta() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.profilpeserta.get`, {
            user_id: this.$app.user.profil.id
          })
        )
        var dataModel = data.data
        Object.keys(dataModel).forEach(key => {
          if (key in this.model.identitasPengusaha) {
            this.model.identitasPengusaha[key] = dataModel[key]
          }
        })
      } catch (error) {
        //this.$app.error(error)
      }
    },

    async getPenghargaanUsaha() {
      this.$http
        .get(`/api/penghargaan/usaha/${this.$app.user.profil.id}`)
        .then(response => {
          this.model.penghargaanUsaha = response.data.data
        })
        .catch(error => {
          // console.log(error)
        })
    },
    getImageProduk(url, id, filename) {
      const split = url.split('/')
      return `${this.$app.frontend}/${split[3]}/${split[4]}/${split[5]}/${split[6]}/${split[7]}/${split[8]}/${id}/${filename}`
    },
    // async restu(){
    //   const idUser = this.$route.params.detail
    //   vm.$http
    //     .get(
    //       vm.$app.route('admin.peserta.list_sudah', {
    //         id: idUser
    //       })
    //     )
    //     .then(res => {
    //       this.model = res.data
    //     })
    // }
  }
}
</script>

<style>
.card-header {
  padding: 1.3rem 1.5rem;
  margin-bottom: 0;
  background-color: #f8f9fa;
  /* border-bottom: 1px solid rgba(0, 40, 100, 0.12); */
}
</style>

<style lang="scss">
#tabs-myprofile {
  @include for-size(phone-only) {
    margin-top: 1.3rem;
  }
  .tab-content {
    border: none;
  }
  .form-group {
    margin-bottom: 0.8rem;

    .col-form-label {
      font-size: 0.83rem;
      color: #79818e;
      display: flex;
      align-items: center;
    }
  }

  .tab-pane {
    border: none;
  }

  .nav-tabs {
    border-bottom: 1px solid #fff;
    .nav-item {
      .nav-link {
        border-color: #fff;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;

        &.active {
          font-weight: 400;
          color: rgba(var(--brand-color), 1);
          border-bottom: 3px solid rgba(var(--brand-color), 1);
        }
      }
    }
    display: -webkit-box;
    overflow-x: auto;
    overflow-y: hidden;
  }
  .nav-tabs::-webkit-scrollbar {
    display: none;
  }
  .nav {
    // flex-wrap: nowrap !important;
  }
}
.button-change {
  font-size: 0.8rem;
  font-weight: 400;
  display: flex;
  align-items: center;
  color: rgba(var(--brand-color), 1);
  cursor: pointer;
}

.modal-acc-upd {
  .sub-head {
    margin-top: 0.8rem;
    margin-bottom: 1.2rem;
    color: #92989c;
  }
  input,
  button {
    border-radius: 0.5rem;
  }
  .custom-select {
    border-radius: 0.5rem !important;
  }
  .btn-cancel {
    background-color: #eef1f7;
  }
}
#my-account {
  min-height: 35rem;
  .image-acc {
    .card-img-top {
      border-radius: 0.5rem 0.5rem 0 0;
    }

    .btn-change-photo {
      border-radius: 0 0 0.5rem 0.5rem;
    }
  }
}

#wrapper {
  &::before {
    content: url('/assets/jakpreneur/illustration/online_store.svg');
    z-index: 0;
    position: absolute;
    opacity: 0.45;
    top: 80px;
    right: 200px;
  }
}
</style>
