<template>
  <b-modal
    title="Informasi"
    size="xl"
    id="info-literasi"
    hide-header
    ok-only
    no-enforce-focus
    no-close-on-backdrop
    no-close-on-esc
    v-model="showLiterasiPopup"
    scrollable
  >
    <div class="width-popup-literasi">
      <div class="container">
        <section class="text-center">
          <div class="header-title">
            <img src="/assets/jakpreneur/image-literasi/logo-ojk.jpg" alt="" class="header-logo-ojk">
            <h2>Edukasi Keuangan Perbankan <br> ( Produk Kredit Perbankan )</h2>
          </div>
        </section>

        <section id="content-head-literasi">
          <div class="text-center text-head-literasi">
            <!-- <img src="/assets/jakpreneur/image-literasi/logo-ojk.jpg" alt="" class="header-logo-ojk"> -->
            <h2>Apa saja produk kredit perbankan ?</h2>
            <h5>Berbagai jenis kredit/pembiayaan tersedia sesuai dengan tujuan  pembiayaannya. <br>Namun pada umumnya fasilitas kredit dibagi berdasarkan tujuan penggunaannya yaitu</h5>
          </div>
          <div class="row d-flex justify-content-center">
            <div class="col-md-3">
              <div class="box-info-literasi">
                <div class="box-info-head">Kredit Usaha</div><hr>
                <p>
                  Penyedia dana dalam jumlah tertentu dari bank untuk mendukung tujuan usaha, dengan berdasarkan persetujuan atau kesepakatan pinjam meminjam yang mewajibkan peminjam untuk melunasi pinjaman dalam waktu tertentu serta pembayaran bunga dan biaya lainnya.
                </p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="box-info-literasi">
                <div class="box-info-head">Kredit Komsumsi</div><hr>
                <p>
                  Kredit yang digunakan untuk membelu sesuatu yang sifatnya konsumtif, seperti membeli rumahm kendaraan pribadi, dan keperluan lainnya. Jenis lredit komsumsi yang biasanya cukup laris adalah Kredit Pemilikan Rumah (KPR), kredit kendaraan dan kartu kredit. Umumnya risiko kredit konsumsi relatif lebih tinggi, sehingga suka bunga yang dibebankan kepada nasabah untuk kredit konsumsu akan lebih besar ketimbang bunga kredit untuk tujuan usaha.
                </p>
              </div>
            </div>
            <div class="col-md-3">
              <div class="box-info-literasi">
                <div class="box-info-head">Kredit Multiguna</div><hr>
                <p>
                  Kredit yang bisa digunakan untuk tujuan apa saja, baik untuk konsumsu maupun untuk memulai usaha baru seperti percetakan, bisnis penerjemah tersumpah dan dagang. Salah satu produk kredit serba guna yang sering dipasarkan adalah Kredit Tanpa Agunan.
                </p>
              </div>
            </div>
          </div>
        </section>

        <div id="content-body-literasi">
          <div class="row">
            <div class="col-md-5 text-center">
              <img src="/assets/jakpreneur/image-literasi/PR_Monochromatic.png" alt="" class="" style="width: 400px;">
            </div>
            <div class="col-md-1"></div>
            <div class="col-md-6">
              <div class="header-title-literasi-persyaratan">
                <h2>Persyaratan Kredit Usaha</h2><hr>
                <span class="">Nasabah wajib memenuhi beberapa persyaratan dalam mengajukan kredit, antara lain :</span>
                <ol>
                  <li>Warga negara indonesia berdomisili di indonesia atau badan usaha yang berkedudukan di indonesia</li>
                  <li>Menyerahkan dokumen yang disyaratkan seperti SIUP, TDP, NPWP, dan izin - izin lainnya</li>
                  <li>Jenis usaha tidak bertentangan dengan hukum dan tidak bersifat spekulatif</li>
                  <li>Menyerahkan agunan apabila disyaratkan bank</li>
                  <li>Memenuhi penilaian kelayakan dari bank</li>
                </ol>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="header-title-literasi-persyaratan">
                <h2>Tujuan Kredit Usaha</h2><hr>
                <span class="">Kredit diberikan untuk mendukung keperluan usaha nasabah (peminjam) yang mencakup :</span>
                <ol>
                  <li>Kebutuhan Modal Kerja, yakni untuk menutupi kebutuhan pembelian persediaan ataupun membiayai piutang dagang. Umumnya jangaka waktu pinjaman antara 1-3 tahun dan bank bisa memberikan kesempatan kepada nasabah untuk memperpanjang fasilitas kreditnya apabila telah jatuh tempo. Pembayaran kredit dapat dilakukan secara mencicil atau sekaligus lunas</li>
                  <li>Kebutuhan Investasi, yakni untuk mendukung kebutuhan dana pembiayaan investasi jangka panjang seperti pembelian kios, ruko, mesin, pembangunan pabrik, atau pembelian kendaraan, dan lain - lain. Jangka waktu kredit invertasi pada umumnya cukup panjang dan biasanya lebih dari 3 tahun. Umumnya pelunasan kredit investasi dilakukan dengan mencicil pokok bunga secara bulanan</li>
                </ol>
              </div>
            </div>
            <div class="col-md-5">
              <img src="/assets/jakpreneur/image-literasi/Search-engine-Two-Color.png" alt="" class="" style="position: relative;top: -10%;">
            </div>
          </div>
        </div>
      </div>
    </div>

  </b-modal>
</template>

<script>
export default {
  name: 'ModalLiterasiOjk',
  // props: {
  //   kolaborator:{},
  // }
  data() {
    return {
      showLiterasiPopup: false,
    }
  },

  created() {
    this.getLiterasi()
  },

  methods: {
    getLiterasi(){
      this.showLiterasiPopup = true
    }
  }
}
</script>

<style scoped>
/* .width-popup-literasi{
  margin: 0 !important;
  padding: 0 !important;
} */

.header-logo-ojk {
  max-width: 393px;
  max-height: 200px;
  margin-top: -10%;
  /* margin-bottom: 10%; */
}

.header-title > h2 {
  margin-top: -3%;
  font-size: 30px !important;
}

/* =======================================BODY================================== */
#content-head-literasi{
  background-image: url("/assets/jakpreneur/image-literasi/pattern-head.png");
  background-repeat: no-repeat;
  background-size: cover;
  position: relative;
  /* right: 100px; */
  background-position-x: -207px;
  /* height: 587px; */
  /* max-height: 587px; */
}
/* #content-literasi::before{
  content: '';
  position: absolute;
} */

.text-center.text-head-literasi {
  background-color: none !important;
}
.text-center.text-head-literasi h2 {
  color: #4E5151;
  font-size: 26px;
  font-weight: bold;
  /* text-shadow: 1px 2px 15px; */
}
.text-center.text-head-literasi h5 {
  color: #717171;
  margin-bottom: 5%;
  /* font-size: 20px; */
  /* text-shadow: 1px 2px 15px; */
}

.box-info-literasi {
  border-width: 100px;
  background-color: white !important;
  box-shadow: 2px 2px 10px;
  border-radius: 15px;
  max-height: 450px;
  padding: 10px;
}

.box-info-literasi > .box-info-head{
  font-size: 20px;
  padding: 10px;
  font-weight: bold;
  text-align: center;
}

.box-info-literasi p{
  font-size: 12px;
  text-align: justify !important;
  min-height: 450px;
}

.header-title-literasi-persyaratan ol > li {
  list-style: decimal;
}


/* ====================================END BODY================================= */
</style>
