<template>
  <div class="width-max">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section class="text-center">
      <div class="header-title" data-aos="zoom-in">
        <h2>Akses Keuangan Kepada Lembaga Jasa Keuangan</h2>
        <img src="/assets/jakpreneur/logo-koinworks-notag.png" alt="" class="header-logo-koin-works">
      </div>
    </section>

    <section id="body-content" class="koinworks">
      <b-container>
        <b-row class="justify-content-md-center">
          <b-col lg="5" md="12" data-aos="fade-right">
            <div class="head-title-content">
              KoinWorks,
            </div>
            <span class="sub-title-content">
              Solusi Untuk Pembiayaan Usaha
            </span>
            <div class="borderbottoms"></div>
            <div class="body-content-keterangan">
              <p>Dengan bunga mulai dari <span>9% p.a</span>, kembangkan bisnis onlinemu bersama <span>KOINWORKS</span></p>
            </div>
          </b-col>
          <b-col lg="5" md="12" data-aos="fade-left">
            <div class="filed-image-koin-works">
              <img src="/assets/jakpreneur/header-jumbotron-koin-works.png" alt="" class="img-fluid">
            </div>
          </b-col>
        </b-row>

        <b-row class="justify-content-md-center like-content mb-5" style="text-align: initial;">
          <b-col sm="10" data-aos="zoom-in">
            <div class="panel-like d-flex align-items-center">
              <i class="fe fe-thumbs-up"></i> <p class="mb-0">Mudahnya Akses Pemodalan <span>dari KoinWorks</span></p>
            </div>
          </b-col>
          <b-col md="5" data-aos="zoom-in" class="mt-3">
            <div class="display-block mt-3 mb-3">
              <i class="fe fe-check-circle"></i> <p>Akses penuh <span>secara online</span></p>
            </div>
            <div class="display-block mt-3 mb-3">
              <i class="fe fe-check-circle"></i> <p>Lunasi kapan saja <span>tanpa biaya</span></p>
            </div>
          </b-col>
          <b-col md="5" data-aos="zoom-in" class="">
            <div class="display-block marginTop mb-3">
              <i class="fe fe-check-circle"></i> <p>Proses cepat <span>2 hari kerja*</span></p>
            </div>
            <div class="display-block mt-3 mb-3">
              <i class="fe fe-check-circle"></i> <p>Persetujuan cepat <span>tanpa survei</span></p>
            </div>
          </b-col>
        </b-row>

        <b-row class="justify-content-md-center like-content mb-5">
          <b-col sm="10" data-aos="zoom-in">
            <div class="panel-like d-flex align-items-center">
              <i class="fe fe-git-pull-request"></i> <p class="mb-0" style="text-align: initial;margin-left: 6px;">Akses Modal Usaha <span>dengan 4 Langkah Mudah</span></p>
            </div>
          </b-col>
          <b-col md="10" data-aos="zoom-in">
            <ul class="events">
              <li>
                <p><span class="label">Step 1</span></p>
                <span class="label-desc">Ajukan secara online di ... </span>
              </li>
              <li>
                <p><span class="label">Step 2</span></p>
                <span class="label-desc">Unggah seluruh dokumen yang dibutuhkan</span>
              </li>
              <li>
                <p><span class="label">Step 3</span></p>
                <span class="label-desc">KoinWorks akan menghubungi anda mengenai persetujuan kredit</span>
              </li>
              <li>
                <p><span class="label">Step 4</span></p>
                <span class="label-desc">Modal usaha dicairkan ke rekening anda setelah setelah 100% terdanai</span>
              </li>
            </ul>
          </b-col>
          <!-- <b-col md="5">
            <div class="display-block mt-3 mb-5">
              <i class="fe fe-check-circle"></i> <p>Proses cepat <span>2 hari kerja*</span></p>
            </div>
            <div class="display-block mt-3 mb-5">
              <i class="fe fe-check-circle"></i> <p>Persetujuan cepat <span>tanpa survei</span></p>
            </div>
          </b-col> -->
        </b-row>
      </b-container>

      <!-- border  -->
      <!-- <b-row class="justify-content-md-center">
        <b-col sm="10">
          <div class="border-bottoms"></div>
        </b-col>
      </b-row> -->
      <!-- end border -->

    </section>
    <section id="footer-content-koin-works" class="text-center" data-aos="zoom-in">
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
  name: 'KeuanganKoinWorks',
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
.header-logo-koin-works{
  width: 393px;
  height: auto;
}
section#body-content{
  padding: 0 0 !important;
  margin-top: -40px;
}
section#body-content .borderbottoms{
  margin-top: 10px;
  border-bottom: 5px solid rgb(27, 27, 87) !important;
  margin-bottom: 35px;
}

.body-content-keterangan{
  border-style: dashed;
  color: rgb(187, 48, 48);
  padding: 1.5rem;
  /* margin-top: 15px; */
  margin-bottom: 35px;
  font-size: 15px;
}
.body-content-keterangan > p {
  margin: 0 !important;
  font-size: 24px;
  color: rgb(27, 27, 87);
}
#body-content p span {
  font-weight: bold;
}

.panel-like{
  border-bottom: 4px solid rgb(27, 27, 87);
}
.panel-like p{
  font-size: 24px;
  padding-left: 10px;
  font-weight: 500;
}
.panel-like p > span{
  font-weight: bold;
  color: rgb(44, 44, 44);
}
.panel-like > i{
  /* font-weight: bold; */
  color: #fff;
  font-size: 32px;
  background-color: rgb(27, 27, 87);
  padding: 5px;
}

.filed-image-koin-works{
  width: 872px;
  overflow: hidden;
}
.like-content p{
  display: inline;
}

.display-block > i{
  font-size: 25px;
  color: green;
}
.display-block p{
  font-size: 18px;
  padding: 5px;
}

#footer-content-koin-works > .btn-ajukan{
  background-color: rgb(27, 27, 87) !important;
  border-color: rgb(27, 27, 87) !important;
  color: white;
}
</style>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
.marginTop{
  margin-top: 2rem;
}

#body-content{
  .body-content-keterangan>p{
    font-size: 16px;
  }
}

.koinworks {
  .head-title-content {
    font-size: 4.6rem;
    color: #2d2d2d;
    font-weight: bolder;
    display: block;
    margin-bottom: 5px;
    line-height: 1.2;
    @include for-size(phone-only) {
      font-size: 52px;
    }

  }
  .sub-title-content {
    color: #535353;
    font-size: 4rem;
    margin-left: 0;
    line-height: 1.1;

    @include for-size(phone-only) {
      font-size: 48px;
    }
  }
}

@include for-size(phone-only) {
  .filed-image-koin-works{
    width: 100%;
    margin-bottom: 5%;
  }
  .header-title{
    .header-logo-koin-works{
      width: 100%;
      max-width: 350px;
    }
  }
  .like-content{
    // margin-top: -20px;
    .marginTop{ margin-top: 0; }
    i{
      font-size: 16px;
    }
    p{
      font-size: 16px;
    }
    .panel-like{
      i{
        font-size: 24px;
      }
      p{
        font-size: 16px;
      }
    }
  }
}
@include for-size(tablet-portrait-up) {
  // .mt-50-mobile{
  //   margin-top: 0;
  // }
}

// step
.events {
   margin: 3em 0 0 0;
   padding-left: 0;
   padding-right: 0;
  *::before, *::after { box-sizing: border-box; }

  li {
    display: flex;
    p {
      position: relative;
      padding: 0 1.5rem 0 0;
      font-size: 18px;

      &:after {
        content: "";
        position: absolute;
        z-index: 2;
        right: 0;
        top: 0;
        transform: translateX(50%);
        border-radius: 50%;
        background: #fff;
        border: 2px #1B1B57 solid;
        width: 1.5em;
        height: 1.5em;
      }
    }

    .label {
      min-width: 65px;
      display: inline-block;
      font-weight: 400 !important;
    }
    .label-desc {
      padding: 0 1.5em 1.5em 1.5em;
      position: relative;
      font-size: 18px;

      &:before {
        content: "";
        position: absolute;
        z-index: 1;
        left: -1px;
        height: 100%;
        border-left: 2px #43A143 solid;
      }
    }

    @include for-size(phone-only) {
      .label {
        font-size: 14px;
      }
      .label-desc {
        padding: 0 0 1rem 1.5rem;
        position: relative;
        font-size: 14px;
      }
    }

    &:last-child {
      .label-desc {
        &:before {
          content: none;
        }
      }
    }
  }
}
</style>
