<template>
  <div class="width-max">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section class="text-center">
      <div class="header-title" data-aos="zoom-in">
        <h2>Akses Keuangan Kepada Lembaga Jasa Keuangan</h2>
        <b-img src="/assets/jakpreneur/logo-bank-dki.png" alt="" fluid class="header-logo-image"></b-img>
      </div>
    </section>
    <section id="body-content">
      <b-container>
        <b-row class="justify-content-md-center">
          <b-col lg="5" md="12" data-aos="fade-right">
            <div class="head-title-content">
              <i class="fe fe-arrow-right-circle"></i> <span>Monas Pemula</span>
            </div>
            <span class="sub-title-content">
              Fasilitas Kredit untuk wirausaha baru dengan plafond s.d Rp10 juta
            </span>
            <div class="body-content-persyaratan">
              <span class="head-persyaratan">Persyaratan :</span>
              <ol>
                <li>KTP DKI Jakarta</li>
                <li>Kartu Keluarga</li>
                <li>Surat Nikah</li>
                <li>Surat Izin Usaha (IUMK yang diterbitkan PTSP)</li>
              </ol>
            </div>
          </b-col>
          <b-col lg="5" md="12" data-aos="fade-left">
            <div class="filed-image">
              <b-img src="/assets/jakpreneur/monas-pemula.jpg" alt="" fluid class=""></b-img>
            </div>
          </b-col>
        </b-row>

        <!-- table angsuran -->
        <b-row class="justify-content-center">
          <b-col lg="5" md="12" data-aos="fade-right">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr style="text-align: center;">
                    <th scope="col" style="color: white; background-color: #c20106;">Skema Kredit</th>
                    <th scope="col"> > </th>
                    <th scope="col" style="color: white; background-color: #c20106;">Angsuran Berjadwal</th>
                  </tr>
                </thead>
                <tbody style="text-align: center;">
                  <tr>
                    <td style="color: white; background-color: #c20106;">Tujuan Kredit</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">Modal Kerja & investasi</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Usia Calon Debitur</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">- Min. 21 tahun / telah menikah dengan usia min. 18 tahun <br> - Maks. 65 tahun pada saat akhir jangka waktu kredit</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Suku Bunga</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">7% eff p.a</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Limit Kredit</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">Rp. 10.000.000</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Tenor Kredit</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">3 S/d 18 Bulan</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Jaminan / Agunan</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">Tanpa Agunan</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </b-col>
          <br>
          <b-col lg="5" md="12" class="table-angsuran" data-aos="fade-left">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead style="color: white; background-color: #c20106;">
                  <tr>
                    <th rowspan="2" style="vertical-align: middle; text-align: center;">Plafon Pinjaman</th>
                    <th colspan="4" style="text-align: center;">Jangka Waktu / Jumlah Angsuran</th>
                  </tr>
                  <tr style="text-align: center;">
                    <th scope="col">3 <br> Bulan</th>
                    <th scope="col">6 <br> Bulan</th>
                    <th scope="col">12 <br> Bulan</th>
                    <th scope="col">18 <br> Bulan</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row">1.000.000</th>
                    <td>337.230</td>
                    <td>170.086</td>
                    <td>86.527</td>
                    <td>58.685</td>
                  </tr>
                  <tr>
                    <th scope="row">2.000.000</th>
                    <td>674.460</td>
                    <td>340.172</td>
                    <td>173.053</td>
                    <td>117.370</td>
                  </tr>
                  <tr>
                    <th scope="row">3.000.000</th>
                    <td>1.011.689</td>
                    <td>510.258</td>
                    <td>259.580</td>
                    <td>176.055</td>
                  </tr>
                  <tr>
                    <th scope="row">4.000.000</th>
                    <td>1.348.919</td>
                    <td>680.344</td>
                    <td>346.107</td>
                    <td>234.740</td>
                  </tr>
                  <tr>
                    <th scope="row">5.000.000</th>
                    <td>1.686.149</td>
                    <td>850.430</td>
                    <td>432.634</td>
                    <td>293.425</td>
                  </tr>
                  <tr>
                    <th scope="row">6.000.000</th>
                    <td>2.023.379</td>
                    <td>1.020.516</td>
                    <td>519.160</td>
                    <td>352.110</td>
                  </tr>
                  <tr>
                    <th scope="row">7.000.000</th>
                    <td>2.360.608</td>
                    <td>1.190.602</td>
                    <td>605.687</td>
                    <td>410.795</td>
                  </tr>
                  <tr>
                    <th scope="row">8.000.000</th>
                    <td>2.697.838</td>
                    <td>1.360.687</td>
                    <td>605.687</td>
                    <td>410.795</td>
                  </tr>
                  <tr>
                    <th scope="row">9.000.000</th>
                    <td>3.035.068</td>
                    <td>1.530.773</td>
                    <td>778.741</td>
                    <td>528.165</td>
                  </tr>
                  <tr>
                    <th scope="row">10.000.000</th>
                    <td>3.372.298</td>
                    <td>1.700.859</td>
                    <td>865.267</td>
                    <td>586.850</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </b-col>
        </b-row>
      </b-container>
      <!-- end table angsuran -->

      <!-- border  -->
      <b-row class="justify-content-md-center">
        <b-col sm="10" data-aos="zoom-in">
          <div class="border-bottoms"></div>
        </b-col>
      </b-row>
      <!-- end border -->

      <b-container>
        <b-row class="justify-content-md-center">
          <b-col lg="5" md="12">
            <div class="head-title-content" data-aos="fade-right">
              <i class="fe fe-arrow-right-circle"></i> <span>Monas 25 (Jakpreneur)</span>
            </div>
            <div data-aos="fade-right">
              <span class="sub-title-content">
                Fasilitas Kredit untuk Wirausaha dengan plafond s.d Rp25 juta
              </span>
            </div>
            <div class="body-content-persyaratan" data-aos="fade-right">
              <span class="head-persyaratan">Persyaratan :</span>
              <ol>
                <li>KTP DKI Jakarta</li>
                <li>Kartu Keluarga</li>
                <li>Surat Nikah</li>
                <li>Surat Izin Usaha (IUMK yang diterbitkan PTSP)</li>
              </ol>
            </div>
          </b-col>
          <b-col lg="5" md="12" data-aos="fade-left">
            <!-- <img src="/assets/jakpreneur/monas-25.jpg" alt="" class=""> -->
            <div class="filed-image">
              <b-img src="/assets/jakpreneur/monas-25.jpg" alt="" fluid class=""></b-img>
            </div>
          </b-col>
        </b-row>

        <!-- table angsuran -->
        <b-row class="justify-content-md-center">
          <b-col lg="5" md="12" data-aos="fade-right">
            <!-- <div class="limit">
              <img src="/assets/jakpreneur/fitur-produk.jpg" alt="" class="">
            </div> -->
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr style="text-align: center;">
                    <th scope="col" style="color: white; background-color: #c20106;">Skema Kredit</th>
                    <th scope="col"> > </th>
                    <th scope="col" style="color: white; background-color: #c20106;">Angsuran Berjadwal</th>
                  </tr>
                </thead>
                <tbody style="text-align: center;">
                  <tr>
                    <td style="color: white; background-color: #c20106;">Tujuan Kredit</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">Modal Kerja & investasi</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Usia Calon Debitur</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">- Min. 21 tahun / telah menikah dengan usia min. 18 tahun <br> - Maks. 65 tahun pada saat akhir jangka waktu kredit</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Suku Bunga</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">1.17% flat/bulan</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Lama Usaha</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">- Min. 6 bulan (debitur monas pemula) <br> - Min. 2 tahun (Bukan debitur monas pemula)</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Domisili dan/atau <br> tempat usaha</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">- Memiliki domisili dan/atau tempat usaha sendiri <br> - Belum memiliki domisili dan/atau tempat usaha sendiri: sudah menempati domisili minimal 2 tahun</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Limit Kredit</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">Rp. 25.000.000</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Tenor Kredit</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">6 S/d 36 Bulan</td>
                  </tr>
                  <tr>
                    <td style="color: white; background-color: #c20106;">Jaminan / Agunan</td>
                    <td> > </td>
                    <td style="color: white; background-color: #c20106;">Tanpa Agunan</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </b-col>
          <b-col lg="5" md="12" class="table-angsuran" data-aos="fade-left">
            <!-- <b-table striped bordered hover :items="items" :fields="fields"></b-table> -->
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead style="color: white; background-color: #c20106;">
                  <tr>
                    <th rowspan="2" style="vertical-align: middle; text-align: center;">Plafon Pinjaman</th>
                    <th colspan="4" style="text-align: center;">Jangka Waktu / Jumlah Angsuran</th>
                  </tr>
                  <tr style="text-align: center;">
                    <th scope="col">3 <br> Bulan</th>
                    <th scope="col">6 <br> Bulan</th>
                    <th scope="col">12 <br> Bulan</th>
                    <th scope="col">18 <br> Bulan</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th scope="row">1.000.000</th>
                    <td>337.230</td>
                    <td>170.086</td>
                    <td>86.527</td>
                    <td>58.685</td>
                  </tr>
                  <tr>
                    <th scope="row">2.000.000</th>
                    <td>674.460</td>
                    <td>340.172</td>
                    <td>173.053</td>
                    <td>117.370</td>
                  </tr>
                  <tr>
                    <th scope="row">3.000.000</th>
                    <td>1.011.689</td>
                    <td>510.258</td>
                    <td>259.580</td>
                    <td>176.055</td>
                  </tr>
                  <tr>
                    <th scope="row">4.000.000</th>
                    <td>1.348.919</td>
                    <td>680.344</td>
                    <td>346.107</td>
                    <td>234.740</td>
                  </tr>
                  <tr>
                    <th scope="row">5.000.000</th>
                    <td>1.686.149</td>
                    <td>850.430</td>
                    <td>432.634</td>
                    <td>293.425</td>
                  </tr>
                  <tr>
                    <th scope="row">6.000.000</th>
                    <td>2.023.379</td>
                    <td>1.020.516</td>
                    <td>519.160</td>
                    <td>352.110</td>
                  </tr>
                  <tr>
                    <th scope="row">7.000.000</th>
                    <td>2.360.608</td>
                    <td>1.190.602</td>
                    <td>605.687</td>
                    <td>410.795</td>
                  </tr>
                  <tr>
                    <th scope="row">8.000.000</th>
                    <td>2.697.838</td>
                    <td>1.360.687</td>
                    <td>605.687</td>
                    <td>410.795</td>
                  </tr>
                  <tr>
                    <th scope="row">9.000.000</th>
                    <td>3.035.068</td>
                    <td>1.530.773</td>
                    <td>778.741</td>
                    <td>528.165</td>
                  </tr>
                  <tr>
                    <th scope="row">10.000.000</th>
                    <td>3.372.298</td>
                    <td>1.700.859</td>
                    <td>865.267</td>
                    <td>586.850</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </b-col>
        </b-row>
      </b-container>
    </section>
    <section id="footer-content" class="text-center" data-aos="zoom-in">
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
.sub-title-content{
  font-size: 20px;
  /* margin-left: 8%; */
}

.body-content-persyaratan{
  border-style: solid;
  padding: 1rem;
  /* margin-top: 15px; */
  margin-bottom: 15px;
  font-size: 15px;
}
.body-content-persyaratan > ol {
  margin: 0 !important;
}
.body-content-persyaratan ol > li{
  list-style: decimal;
}

.limit{
  width: 562px;
  height: 450px;
  max-height: 450px;
  overflow: hidden;
}
.limit img{
  width: 100%;
  height: 100%;
}
.image-kredit{
  width: 562px;
  height: 350px;
  max-height: 450px;
  overflow: hidden;
}
.image-kredit img{
  width: 100%;
  height: 100%;
}

.filed-image{
  width: 350px;
  /* height: 250px; */
  /* max-height: 250px; */
  /* overflow: hidden; */
  position: absolute;
}
.filed-image img{
  width: 100%;
  height: 100%;
  position: relative;
  top: 60px;
  left: 60px;
}

/* .table-angsuran{
  margin-left: 30px;
} */

.border-bottoms{
  border-bottom: 3px solid #000 !important;
  margin-bottom: 40px;
  /* color: #000; */
}

.btn-ajukan{
  background-color: #CF2A27 !important;
  border-color: #CF2A27 !important;
  color: white !important;
  border-radius: 20px !important;
}
</style>

<style lang="scss">
@import '@sass/backend/_variables.scss';
@import '@sass/backend/_breakpoint.scss';


@include for-size(phone-only) {
  .filed-image img{
    opacity: 0;
  }

  .text-center{
    .header-title>h2{
      font-size: 18px !important;
    }
    .header-logo-image{
      width: 200px;
    }
  }

  #body-content{
    .head-title-content{
      font-size: 18px;
      margin-top: 10px;
      text-align: justify !important;
    }
    .sub-title-content{
      font-size: 16px;
      // text-align: justify;
    }
    .body-content-persyaratan{
      padding: 0 5px 0 0;
      font-size: 14px;
      >ol{
        text-align: justify;
      }
    }
  }
}
@include for-size(tablet-portrait-up) {
  .filed-image img{
    opacity: 0;
  }
}
</style>
