<template>
  <div class="width-max">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section class="text-center">
      <div class="header-title" data-aos="zoom-in">
        <h2>Akses Keuangan Kepada Lembaga Jasa Keuangan</h2>
        <img src="/assets/jakpreneur/logo-pegadaian.png" width="200" alt="" class="header-logo-koin-works">
      </div>
    </section>
    <section id="body-content">
      <b-container>
        <b-row class="justify-content-md-center mb-5">
          <b-col md="10" data-aos="fade-right">
            <div class="head-title-content">
              <i class="fe fe-arrow-right-circle"></i> <span style="line-height: 35px;">Kredit Cepat Aman (KCA)</span>
            </div>
          </b-col>
          <b-col md="4" data-aos="fade-right">
            <p class="sub-title-content-pegadaian">
              Pemberian Kredit dengan sistem Gadai yang diberikan ke seluruh golongan nasabah untuk kebutuhan konsumtif maupun produktif dengan jaminan barang bergerak (emas, perhiasan, elektronik, kendaraan bermotor atau barang rumah tangga lainnya).
            </p>
            <div class="body-content-persyaratan">
              <span class="head-persyaratan">Persyaratan :</span>
              <ol>
                <li>Fotokopi Kartu Identitas (KTP/Passport)</li>
                <li>Menyerahkan Barang Jaminan</li>
                <li>Untuk Kendaraan bermotor wajib menyerahkan BPKB dan STNK Asli</li>
              </ol>
            </div>
          </b-col>
          <b-col md="6">
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Fitur dan Keunggulan :</span>
              <ol>
                <li>Proses Pengajuan Mudah</li>
                <li>Dapat dilunasi atau dicicil sewaktu-waktu</li>
                <li>Barang jaminan diasuransikan</li>
                <li>Uang pinjaman dapat di transfer atau tunai</li>
                <li>Bisa diperpanjang berkali-kali</li>
              </ol>
            </div>
            <b-row>
              <b-col lg="8" md="12" data-aos="fade-left">
                <div class="image-kca-kiri">
                  <img src="/assets/jakpreneur/pegadaian-pertabel/KCA-Tarif-Sewa-Modal.jpg" alt="" class="">
                </div>
              </b-col>
              <b-col lg="4" md="12" data-aos="fade-left">
                <div class="image-kca-kanan">
                  <img src="/assets/jakpreneur/pegadaian-pertabel/KCA-Biaya-Adm.jpg" alt="" class="">
                </div>
              </b-col>
            </b-row>
          </b-col>
        </b-row>

        <!-- border  -->
        <b-row class="justify-content-md-center">
          <b-col sm="10" data-aos="zoom-in">
            <div class="border-bottoms mt-50-mobile"></div>
          </b-col>
        </b-row>
        <!-- end border -->

        <b-row class="justify-content-md-center mb-5">
          <b-col md="10" data-aos="fade-right">
            <div class="head-title-content">
              <i class="fe fe-arrow-right-circle"></i> <span style="line-height: 35px;">Kredit Cepat Aman PRIMA</span>
            </div>
          </b-col>
          <b-col md="5" data-aos="fade-right">
            <p class="sub-title-content-pegadaian">
              Pemberian Kredit dengan sistem gadai yang diberikan kepada segmen ekonomi nasabah kelas bawah dengan pembebasan sewa modal (0%) untuk pinjaman maksimal Rp500.000,-
            </p>
            <div class="body-content-persyaratan">
              <span class="head-persyaratan">Persyaratan :</span>
              <ol>
                <li>Fotokopi Kartu Identitas (KTP/Passport)</li>
                <li>Menyerahkan Barang Jaminan berupa emas atau barang elektronik</li>
              </ol>
            </div>
            <div class="body-content-persyaratan" data-aos="fade-right">
              <span class="head-persyaratan">Fitur dan Keunggulan :</span>
              <ol>
                <li>Bebas sewa Modal</li>
                <li>Biaya administrasi ringan</li>
              </ol>
            </div>
          </b-col>
          <b-col md="5">
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Ketentuan Umum :</span>
              <ol>
                <li>Jangka Waktu pinjaman maksimal 60 hari</li>
                <li>Uang pinjaman min. Rp50.000,- dan maks. Rp500.000,-</li>
                <li>Nasabah dalam 1 Kartu Keluarga hanya berhak memperoleh 1 pinjaman gadai prima dalam 1 periode</li>
                <li>Khusus pelajar/mahasiswa >30 tahun dapat mengajukan pinjaman sendiri</li>
              </ol>
            </div>
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Biaya administrasi :</span>
              <img src="/assets/jakpreneur/pegadaian-pertabel/KCA-PRIMA-Biaya-Adm.jpg" alt="" class="image-kca-prima">
            </div>
          </b-col>
        </b-row>
      </b-container>

      <!-- border  -->
      <b-row class="justify-content-md-center">
        <b-col sm="10" data-aos="zoom-in">
          <div class="border-bottoms"></div>
        </b-col>
      </b-row>
      <!-- end border -->

      <b-container>
        <b-row class="justify-content-md-center mb-5">
          <b-col md="10">
            <div class="head-title-content" data-aos="fade-right">
              <i class="fe fe-arrow-right-circle"></i> <span style="line-height: 35px;">Kredit Angsuran Sistem Fidusia(KREASI)</span>
            </div>
          </b-col>
          <b-col md="5">
            <p class="sub-title-content-pegadaian" data-aos="fade-right">
              Pemberian Kredit dengan angsuran bulanan yang diberikan kepada usaha kecil dan menengah (UKM) untuk pengembangan usaha dengan sistem fidusia dimana barang jaminan berupa BPKB kendaraan bermotor namun kendaraan tetap dapat digunakan nasabah.
            </p>
            <div class="body-content-persyaratan" data-aos="fade-right">
              <span class="head-persyaratan">Persyaratan :</span>
              <ol>
                <li>Fotocopy Kartu Identitas (KTP/Passport)</li>
                <li>Fotocopy Kartu Keluarga (KK)</li>
                <li>SK Domisili (jika ada)</li>
                <li>Fotocopy STNK</li>
                <li>Fotocopy BPKB</li>
                <li>Fotocopy Bukti Hak Pemakaian Tempat Usaha (untuk jaminan SHPTU)</li>
                <li>Fotocopy Surat nikah/cerai</li>
                <li>Fotocopy Pajak Bumi Bangunan (PBB)</li>
                <li>Fotocopy Rekening Listrik</li>
                <li>Surat Keterangan Usaha (SKU)</li>
                <li>Bukti Cek Fisik Kendaraan</li>
              </ol>
            </div>
          </b-col>
          <b-col md="5">
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Fitur dan Keunggulan :</span>
              <ol>
                <li>Sewa Modal murah dengan angsuran tetap per bulan.</li>
                <li>Pelunasan dapat dillakukan sewaktu-waktu.</li>
                <li>Agunan variatif.</li>
                <li>Kendaraan tetap dapat digunakan.</li>
              </ol>
            </div>
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Tarif Biaya Administrasi & Sewa Modal: :</span>
              <img src="/assets/jakpreneur/pegadaian-pertabel/KREASI-biaya-adm-dan-sewa-modal.jpg" alt="" class="image-kca-prima">
            </div>
          </b-col>
        </b-row>
      </b-container>

      <!-- border  -->
      <b-row class="justify-content-md-center">
        <b-col sm="10" data-aos="zoom-in">
          <div class="border-bottoms"></div>
        </b-col>
      </b-row>
      <!-- end border -->

      <b-container>
        <b-row class="justify-content-md-center mb-5">
          <b-col md="10" data-aos="fade-right">
            <div class="head-title-content">
              <i class="fe fe-arrow-right-circle"></i> <span style="line-height: 35px;">Kredit Angsuran Sistem Fidusia Ultra Mikro(KREASI ULTRA MIKRO)</span>
            </div>
          </b-col>
          <b-col md="5" data-aos="fade-right">
            <p class="sub-title-content-pegadaian">
              Pemberian Kredit dengan angsuran bulanan/berjangka untuk pengembangan usaha ultra mikro sampai dengan pinjaman maksimal Rp10 juta dan disertai pendampingan. Selama masa kredit, akan dilakukan kegiatan pendampingan kepada nasabah.
            </p>
            <div class="body-content-persyaratan">
              <span class="head-persyaratan">Persyaratan :</span>
              <ol>
                <li>Fotocopy Kartu Identitas (KTP/Passport)</li>
                <li>Fotocopy Kartu Keluarga (KK)</li>
                <li>SK Domisili (jika ada)</li>
                <li>Fotocopy STNK</li>
                <li>Fotocopy BPKB</li>
                <li>Fotocopy Bukti Hak Pemakaian Tempat Usaha (untuk jaminan SHPTU)</li>
                <li>Fotocopy Surat nikah/cerai</li>
                <li>Fotocopy Pajak Bumi Bangunan (PBB)</li>
                <li>Fotocopy Rekening Listrik</li>
                <li>Surat Keterangan Usaha (SKU)</li>
                <li>Bukti Cek Fisik Kendaraan</li>
              </ol>
            </div>
          </b-col>
          <b-col md="5">
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Fitur dan Keunggulan :</span>
              <ol>
                <li>Sewa Modal murah</li>
                <li>Pelunasan dapat dillakukan sewaktu-waktu.</li>
                <li>Agunan variatif.</li>
              </ol>
            </div>
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Tarif Angsuran Bulanan :</span>
              <img src="/assets/jakpreneur/pegadaian-pertabel/KREASI-ULTRA-MIKRO-Sewa-modal.jpg" alt="" class="image-kca-prima">
            </div>
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Tarif Sekali Bayar :</span>
              <img src="/assets/jakpreneur/pegadaian-pertabel/KREASI-ULTRA-MIKRO-tarif-sekali-bayar.jpg" alt="" class="image-kca-prima">
            </div>
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Tarif Angsuran Berjangka :</span>
              <img src="/assets/jakpreneur/pegadaian-pertabel/KREASI-ULTRA-MIKRO-Tabel-Angsuran.jpg" alt="" class="image-kca-prima">
            </div>
          </b-col>
        </b-row>
      </b-container>

      <!-- border  -->
      <b-row class="justify-content-md-center">
        <b-col sm="10" data-aos="zoom-in">
          <div class="border-bottoms"></div>
        </b-col>
      </b-row>
      <!-- end border -->

      <b-container>
        <b-row class="justify-content-md-center mb-5">
          <b-col md="10" data-aos="fade-right">
            <div class="head-title-content">
              <i class="fe fe-arrow-right-circle"></i> <span style="line-height: 35px;">Rahn Tasjily Tanah</span>
            </div>
          </b-col>
          <b-col md="5" data-aos="fade-right">
            <p class="sub-title-content-pegadaian">
              Pembiayaan berbasis syariah yang diberikan kepada masyarakat berpenghasilan tetap/rutin, pengusaha mikro/kecil dan petani dengan jaminan sertifikat tanah setingkat SHM dan HGB.
            </p>
            <div class="body-content-persyaratan">
              <span class="head-persyaratan">Persyaratan :</span>
              <ol>
                <li>Fotocopy Kartu Identitas (KTP) Suami/Istri</li>
                <li>Fotocopy Kartu Keluarga (KK)</li>
                <li>SK Domisili (jika ada)</li>
                <li>Fotocopy Surat nikah/cerai</li>
                <li>Fotocopy Pajak Bumi Bangunan (PBB)</li>
                <li>Fotocopy IMB (Untuk UP di atas Rp50 juta)</li>
                <li>Sertifikat Tanah Asli</li>
                <li>Surat Keterangan Usaha (SKU)</li>
              </ol>
            </div>
          </b-col>
          <b-col md="5">
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Fitur dan Keunggulan :</span>
              <ol>
                <li>Sesuai prinsip syariah dan fatwa DSN-MUI</li>
                <li>Dapat dilunasi atau dicicil sewaktu-waktu</li>
                <li>Uang pinjaman s.d Rp200 juta</li>
              </ol>
            </div>
            <div class="body-content-persyaratan" data-aos="fade-left">
              <span class="head-persyaratan">Tarif Angsuran Bulanan :</span>
              <img src="/assets/jakpreneur/pegadaian-pertabel/Rahn-Tasjily-Tanah-Tarif-Mu'Nah.jpg" alt="" class="image-kca-prima">
            </div>
          </b-col>
        </b-row>
      </b-container>
    </section>
    <section id="footer-content-pegadaian" class="text-center" data-aos="zoom-in">
      <!-- <router-link
        @click.native="clickMenu"
        to="/login"
        id="menu_masuk"
        class="menu-masuk btn btn-ajukan"
      >
        <i class="fe fe-check"></i> Ajukan Pembiayaan
      </router-link> -->
      <button
        class="menu-masuk btn btn-ajukan"
        @click="showDetail()"
      >
        <i class="fe fe-check"></i> Ajukan Pembiayaan
      </button>
    </section>
    <!-- modal login -->
    <b-modal
      v-model="showLogin"
      id="show-login"
      class="show-login"
      hide-header
      hide-footer
      centered
      size="md"
    >
      <b-card>
        <b-row no-gutters>
          <b-col lg="12" md="12" sm="12" class="pl-4 pr-4 pt-1 pb-1">
            <b-card-text class="text-left mb-1">
              <div class="notification p-2 pl-4 mt-3 font-weight-600" style="line-height: 20px; border-left:4px solid #F76B3A">
                Untuk mengajukan pembiayaan lebih lanjut silakan login Jakpreneur. <br>
                Jika anda belum terdaftar di Jakpreneur silakan melakukan pendaftaran terlebih dahulu.
              </div>
            </b-card-text>
          </b-col>
          <b-col lg="12" md="12" sm="12" class="p-3">
            <div class="footer-button">
              <router-link
                @click.native="clickMenu"
                to="/login"
                id="menu_masuk"
                class="btn-register btn btn-ajukan"
              >
                Login
              </router-link>
              <router-link
                @click.native="clickMenu"
                to="/daftar"
                class="menu-daftar btn btn-warning"
              >
                Daftar
              </router-link>
            </div>
          </b-col>
        </b-row>
      </b-card>
    </b-modal>

    <!-- <ModalLiterasiOjk></ModalLiterasiOjk> -->

  </div>
</template>

<script>
import ModalLiterasiOjk from './modals/ModalLiterasiOjk'

export default {
  name: 'KeuanganBankDki',
  components: { ModalLiterasiOjk },

  data() {
    return {
      loading: false,
      showLogin: false,
    }
  },
  methods: {
    showDetail(){
      this.showLogin = true
    }
  }
}
 </script>

<style>
.header-title > h2{
  font-size: 17px;
  font-weight: bold;
  color: black;
}
.header-logo-image{
  width: 300px;
  height: 60px;
}
section#body-content{
  padding: 0 0 !important;
}

.head-title-content{
  font-size: 32px;
  font-weight: 400;
  display: block;
  color: black;
  margin-bottom: 10px;
}
.sub-title-content-pegadaian{
  text-align: justify;
  font-size: 18px;
  margin-left: 8%;
}

.image-kca-kiri{
  width: 450px;
  height: 200px;
  max-height: 200px;
  overflow: hidden;
  position: relative;
}
.image-kca-kiri img{
  width: 100%;
  height: 100%;
  position: relative;
  left: -20px;
}
.image-kca-kanan{
  width: 230px;
  height: 200px;
  max-height: 200px;
  overflow: hidden;
  position: absolute;
}
.image-kca-kanan img{
  width: 100%;
  height: 100%;
  position: relative;
  left: -20px;
}

.image-kca-prima{
  width: 100%;
}

.border-bottoms{
  border-bottom: 3px solid #000 !important;
  margin-bottom: 40px;
  /* color: #000; */
}

#footer-content-pegadaian .btn-ajukan{
  background-color: #009E0F !important;
  border-color: #009E0F !important;
  color: white;
}
</style>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';

@include for-size(phone-only) {
  .header-title > h2 {
    font-size: 12px;
  }

  // .header-title img.header-logo-koin-works{
  //   width: 200px;
  //   height: 140px;
  //   margin-bottom: 5%;
  // }

  .mt-50-mobile{
    margin-top: 60%;
  }
}
@include for-size(tablet-portrait-up) {
  .mt-50-mobile{
    margin-top: 0;
  }
}
</style>
