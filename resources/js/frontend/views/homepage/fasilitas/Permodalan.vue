<template>
  <div class="section-rounded pemasaran">
    <template v-if="isMobile">
      <div class="header-mobile-container">
        <div class="header-illustration-mobile text-center">
          <img src="/assets/jakpreneur/tahapan/img_pemasaran.webp" alt="" class="img-illustration">
        </div>
      </div>
    </template>
    <section class="pt-0">
      <div class="page-pelaporan-keuangan container">
        <div class="contents mt-3 mb-2">
          <template v-if="!isMobile">
            <div class="mt-n3 text-center">
              <h2 class="mb-0 text-uppercase">{{ title }}</h2>
              <small class="text-muted mb-1">{{ description }}</small>
            </div>
          </template>
          <div class="nav-pelaporan-keuangan mt-2 mb-4">
            <b-row class="mt-3 justify-content-center">
              <template v-for="(nav, key) in navMenu">
                <b-col :cols="`6`" :key="key">
                  <div class="app-wrap ripple cursor-pointer" @click="gotoPage(nav.route)">
                    <div class="head-logo d-flex align-items-center">
                      <div class="image-wrapper">
                        <!-- <b-img :src="nav.image" fluid></b-img> -->
                      </div>
                      <div class="title-subtitle pl-4">
                        <div class="nav-title">{{ nav.title }}</div>
                        <div class="subtitle">{{ nav.subtitle }}</div>
                      </div>
                    </div>
                    <div class="desc">
                      {{ nav.description }}
                    </div>
                  </div>
                </b-col>
              </template>
            </b-row>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'FPermodalan',
  data() {
    return {
      title: 'PERMODALAN',
      description: 'Aplikasi berdasarkan PKS dengan Kolaboator yang bisa Integrasi Pelaporan Keuangan dengan Jakpreneur',
      navMenu: [
        {
          image: 'https://api.lorem.space/image/book?w=300&h=300&hash=8B7BCDC20',
          title: 'E-Form Bank DKI',
          description: 'Jakpreneur turut memberikan fasilitasi permodalan bagi usaha Sobat, Ih0! Melalui e-Form Bank DKI, Jakpreneur telah bekerjasama dengan Bank DKI sebagai pihak collaborator dalam rangka pemberian jenis kredit usaha maupun pembiayaan sesuai dengan tujuan Sobat dalam mengajukan penggunaan fasilitas tersebut.',
          route: 'keuangan_bank_dki'
        },
        {
          image: 'https://api.lorem.space/image/book?w=300&h=300&hash=82B7BCDC202',
          title: 'Legiterasi Keuangan',
          description: 'Berkaitan dengan mekanisme pelaporan keuangan dalam usaha, Jakpreneur turut mencanangkan kegiatan literasi keuangan berbasis aplikasi yang bermanfaat untuk memudahkan proses pencatatan keluar-masuknya dana usaha atau pembukuan, transaksi perdagangan, hingga pelaporan keuangan secara lengkap melalui tools terkait literasi keuangan.',
          route: 'edukasi_keuangan'
        },
        {
          image: 'https://api.lorem.space/image/book?w=300&h=300&hash=8B7BCDC21206',
          title: 'Fasilitas Usaha',
          description: 'Beragam fasilitasi usaha telah disediakan Oleh Jakpreneur untuk pelaku usaha, Iho Sobat! Mulai dari pendampingan ataupun konsultasi melalui JOSS, perijinan usana seperti NIB, IUMK, Sertifikat Halal, Izin Edar MD dan lain sebagainya, hingga pemasaran produk untuk usaha Sobat pun turut di fasilitasi secara I melalui platform media sosial Jakpreneur maupun offline melalui KIOS Jakpreneur, Thamrin IO, Terowongan Kendal, dan Iain sebagainya hingga kancah internasional.',
          route: null
        },
        {
          image: 'https://api.lorem.space/image/book?w=300&h=300&hash=8B7BCDC2032',
          title: 'Bantuan Usaha',
          description: 'Bagi Sobat yang ingin mendapatkan bantuan usaha baik secara material maupun sarana prasarana bersama Jakpreneur, tidak perlu khawatir! Jakpreneur hadir memberikan bantuan usaha hingga pengurusannya bagi Sobat Jakpreneur, seperti pelatihan softskill dan hardskill, serta bantuan alat-alat usaha, dan BPUM.',
          route: null
        },
      ],
      loading: false,
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created () {
    window.addEventListener('scroll', this.handleScroll);
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  },
  methods: {
    handleScroll(evt) {
      if(this.isMobile) {
        if (window.scrollY > 30) {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(.9)";
        } else {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(1)";
        }
      }
    },
    gotoPage(item) {
      if(item) {
        this.$router.push({ name: item})
      }
      return false
    }
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-pelaporan-keuangan {
  text-align: center;

  &.container {
    width: 75%;
    padding-left: 3rem;
    padding-right: 3rem;
    @include for-size(phone-only) {
      // width: 100% !important;
      padding-left: 0;
      padding-right: 0;
    }
  }

  .title {
    font-weight: bold;
    color: $brand-color;
    margin-bottom: .7rem;
  }
  .sub-title {
    color: var(--dark);
  }

  .nav-pelaporan-keuangan {
    border-radius: 0.8rem;
    text-align: left;
    .app-wrap {
      border-radius: 0.8rem;
      border: 1px solid #ece;
      padding: 1.5rem;
      height: 23rem;
      margin-bottom: 2rem;
      .image-wrapper {
        height: 5rem;
        overflow: hidden;
        border-radius: 0.8rem;

        img {
          border-radius: 0.8rem;
          object-fit: contain;
          object-position: center;
          height: 100%;
        }
      }
      .nav-title {
        color: rgb(244, 106, 70);
        font-size: 1.8rem;
        font-weight: 600;
      }
      .desc {
        padding: 1rem 0;
      }
    }
  }
}
</style>
