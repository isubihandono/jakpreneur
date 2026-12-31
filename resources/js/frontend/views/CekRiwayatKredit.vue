<template>
  <div class="width-max">
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <section class="text-center">
      <div class="header-title mt-5" data-aos="zoom-in">
        <!-- <h2>Cek Riwayat Kredit Melalui SLIK</h2> -->
        <img
          src="/assets/jakpreneur/image-literasi/logo-ojk.jpg"
          alt=""
          class="header-logo-slik"
        />
      </div>
    </section>

    <section id="body-content-slik" class="">
      <b-container>
        <b-row class="justify-content-md-center">
          <b-col lg="6" md="12" data-aos="fade-right">
            <div class="head-title-content">
              SLIK <br>
              (Sistem Layanan Informasi Keuangan)
            </div>
            <div class="borderbottoms"></div>
            <h4 class="font-weight-normal" style="text-align: justify;">
              adalah sistem informasi yang berfungsi sebagai sarana pertukaran informasi kredit antar lembaga jasa keuangan. SLIK bertujuan untuk melaksanakan tugas pengawasan dan pelayanan informasi keuangan, yang salah satunya berupa penyediaan informasi debitur (iDeb). Dulu sistem ini dikenal dengan nama BI Checking atau Sistem Informasi Debitur (SID) yang dikelola oleh Bank Indonesia
            </h4>
          </b-col>
          <b-col lg="4" md="12" data-aos="fade-left">
            <div class="filed-image-slik mx-auto">
              <img
                src="/assets/icons/cara-cek-slik.png"
                alt=""
                class="img-fluid"
              />
            </div>
          </b-col>
        </b-row>

        <b-row class="justify-content-md-center like-content mb-5 mt-5">
          <b-col sm="10" data-aos="zoom-in">
            <div class="panel-akses d-flex align-items-center">
              <i class="fe fe-user-check"></i>
              <p class="mb-0" style="text-align: initial;margin-left: 6px;">
                Manfaat <span>SLIK</span>
              </p>
            </div>
          </b-col>
          <b-col md="10" data-aos="zoom-in">
            <b-row
              class="justify-content-md-center"
              style="text-align: initial;"
            >
              <b-col md="12" data-aos="zoom-in" class="mt-3">
                <div class="display-block">
                  <i class="fe fe-play"></i>
                  <p style="font-weight: bold; font-size: 24px; color:#2c2c2c;">Manfaat bagi masyarakat atau calon debitur:</p>
                  <ul class="desc-label">
                    <li>Membantu dalam mempercepat proses analisis dan pengembalian keputusan pemberian kredit.</li>
                    <li>Menurunkan risiko kredit bermasalah di kemudian hari</li>
                    <li>Efisiensi biaya operasional</li>
                    <li>Mendorong transparansi pengelolaan kredit</li>
                  </ul>
                </div>
                <div class="display-block mt-3 mb-3">
                  <i class="fe fe-play"></i>
                  <p style="font-weight: bold; font-size: 24px; color:#2c2c2c;">Manfaat bagi kreditur:</p>
                  <ul class="desc-label">
                    <li>Mempercepat waktu yang dibutuhkan untuk mendapatkan persetujuan kredit.</li>
                    <li>Mendorong penerima kredit untuk menjaga reputasi kreditnya.</li>
                    <li>Mengetahui data kredit perbankan seperti data pokok debitur, plafon kredit, kualitas kredit, beban bunga, cicilan pembayaran serta denda, hingga penalti pinjaman.</li>
                    <li>Memberikan informasi mengenai status agunan serta rincian penjamin kredit.</li>
                  </ul>
                </div>
              </b-col>
            </b-row>

          </b-col>
        </b-row>


        <b-row class="justify-content-md-center like-content mb-5">
          <b-col sm="10" data-aos="zoom-in">
            <div class="panel-akses d-flex align-items-center">
              <i class="fe fe-git-pull-request"></i>
              <p class="mb-0" style="text-align: initial;margin-left: 6px;">
                Cara Mengakses <span>SLIK</span>
              </p>
            </div>
          </b-col>
          <b-col md="10" data-aos="zoom-in">
            <b-row
              class="justify-content-md-center mb-5"
              style="text-align: initial;"
            >
              <b-col md="12" data-aos="zoom-in" class="mt-3">
                <div class="display-block mt-3 mb-3">
                  <i class="fe fe-check-circle"></i>
                  <p>Email permohonan ke: <a href="mailto:konsumen.kr1@ojk.go.id" class="text-primary">konsumen.kr1@ojk.go.id</a> dengan subject <b>“Permintaan Data SLIK”</b></p>
                </div>
                <div class="display-block mt-3 mb-3">
                  <i class="fe fe-check-circle"></i>
                  <p>Lampirkan dokumen persyaratan sbb:</p>
                  <ul class="desc-label">
                    <li>FC KTP (Domisili DKI Jakarta atau Banten)</li>
                    <li>Foto formulir pengajuan SLIK yang sudah diisi lengkap dan ditandatangani (formulir SLIK dapat didownload di <a href="https://bit.ly/formslik1" class="text-primary" target="_blank">https://bit.ly/formslik1</a>)</li>
                    <li>Swafoto (Foto Selfie) pemohon dengan menunjukkan KTP Asli (pada foto tulisan di KTP harus terbaca)</li>
                    <li>Swafoto (Foto Selfie) pemohon dengan menunjukkan formulir pengajuan SLIK yang sudah diisi lengkap dan ditandatangani.</li>
                  </ul>
                </div>
                <h4 class="desc-label font-weight-normal">
                  Layanan SLIK Kantor OJK Regional 1 DKI Jakarta dan Banten akan melakukan proses verifikasi data yang dikirimkan melalui email, apabila hasil verifikasi data dinyatakan sesuai, kami akan menyampaikan data SLIK melalui email maksimal 7 hari kerja sejak pemohon menyampaikan syarat-syarat pengajukan SLIK secara lengkap kepada Kantor OJK Regional 1 DKI Jakarta dan Banten melalui email
                </h4>

              </b-col>
            </b-row>

          </b-col>
        </b-row>
      </b-container>
    </section>
  </div>
</template>

<script>

export default {
  name: 'CekRiwayatKredit',

  data() {
    return {
      loading: false,
    }
  },
}
</script>

<style lang="scss" scoped>
@import '@sass/backend/_breakpoint.scss';

.header-logo-slik{
  max-width: 393px;
  max-height: 200px;
  margin-top: -10%;
  @include for-size(phone-only) {
    margin-top: -20%;
    margin-bottom: 10%;
  }
}

.filed-image-slik{
  width: 250px;
  margin-top: 40px;
  overflow: hidden;
  @include for-size(phone-only) {
    width: 200px;
    margin-bottom: 20px;
    opacity: 30%;
    margin-top: -250px;
  }
}
.head-title-content {
  font-size: 2rem;
  color: #2d2d2d;
  font-weight: bolder;
  display: block;
  margin-bottom: 5px;
  line-height: 1.2;
  @include for-size(phone-only) {
    font-size: 28px;
  }
}

.desc-label{
  font-size: 18px;
  color: #7b7b7b;
  font-weight: normal;
  line-height: 20px;
  text-align: justify;
}

section#body-content-slik{
  margin-top: -100px;

  .borderbottoms{
    border-bottom: 5px solid #a80606 !important;
  }

  .panel-akses{
    border-bottom: 5px solid #a80606 !important;

    >p{
      font-size: 24px;
      padding-left: 10px;
      font-weight: 500;

      span {
        color: #2c2c2c;
        font-weight: bold;
      }
    }

    >i{
      font-weight: bold;
      color: #fff;
      font-size: 32px;
      background-color: #a80606;
      padding: 5px;
    }
  }


}
</style>
