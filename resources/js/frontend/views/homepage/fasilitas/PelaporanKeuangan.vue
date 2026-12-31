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
              <template v-for="(item, key) in laporanKeuangan">
                <b-col :cols="`6`" :key="key">
                  <div class="app-wrap">
                    <div class="head-logo d-flex align-items-center">
                      <div class="image-wrapper">
                        <b-img :src="item.thumbnail_image_path" fluid></b-img>
                      </div>
                      <div class="title-subtitle pl-4">
                        <div class="nav-title">
                          <a :href="item.link" target="_blank" class="nav-title">
                            {{ item.title }}
                          </a>
                        </div>
                        <div class="subtitle">
                          {{ item.sub_title }}
                        </div>
                      </div>
                    </div>
                    <div class="desc" lg="6">
                      <read-more more-str="read more" :text="item.description ? item.description : '-'" link="#" less-str="read less" :max-chars="350"></read-more>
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
  name: 'FPelaporanKeuangan',
  data() {
    return {
      title: 'Pelaporan Keuangan',
      description: 'Aplikasi berdasarkan PKS dengan Kolaboator yang bisa Integrasi Pelaporan Keuangan dengan Jakpreneur',
      loadingLaporanKeuangan: null,
      laporanKeuangan: [],
      // navMenu: [
      //   {
      //     image: '/assets/jakpreneur/fasilitas/pelaporankeuangan/siapik.png',
      //     title: 'SI APIK',
      //     subtitle: 'Bank Indonesia',
      //     description: 'Si Apik adalah aplikasi pencatatan informasi keuangan yang dapat membantu para I-JKM untuk melakukan pembukuan dan pencatatan setiap transaksi keuangan yang mereka lakukan. Aplikasi ini dapat mencatat jenis transaksi sederhana bagi usaha perorangan/usaha mikro ataupun usaha Skala kecil'},
      //   {
      //     image: '/assets/jakpreneur/fasilitas/pelaporankeuangan/bukuwarung.png',
      //     title: 'Buku Warung',
      //     subtitle: 'PT Buku Usaha Digital',
      //     description: 'BukuWarung adalah platform yang dirancang untuk Usaha Kecil Menengah yang menyediakan pembukuan dan memfasilitasi pembayaran, layanan keuangan, dan perdagangan. Sebagai aplikasi keuangan lengkap untuk pengembangan bisnis, pencatatan keuangan, dan pembayaran digital. BukuWarung adalah aplikasi yang cocok untuk agen pembayaran, agen pulsa, atau PPOB. Anda bisa menggunakan aplikasi ini untuk jual pulsa, token listrik, isi ulang e-wallet, paket data internet, bahkan tagihan bulanan Anda.'
      //   },
      //   {
      //     image: '/assets/jakpreneur/fasilitas/pelaporankeuangan/netzme.png',
      //     title: 'NETZME',
      //     subtitle: 'PT. Netzme Kreasi Indonesia',
      //     description: 'Bayar apa saja, perluas jaringan Anda, tingkatkan bisnis Anda, dan bangun eksistensi Anda dengan cara yang lebih menyenangkan bersama NETZME. Transaksi keuangan yang cepat, aman & efisien mulai dari pembayaran tagihan, pembayaran transaksi di mana saja menggunakan QRIS, hingga pengiriman uang ke bank mana pun dan bahkan antar Netzmian melalui aplikasi NETZME!'
      //   },
      //   {
      //     image: '/assets/jakpreneur/fasilitas/pelaporankeuangan/djp.jpg',
      //     title: 'M-PAJAK',
      //     subtitle: 'Direktorat Jendral Pajak',
      //     description: 'Aplikasi ini berisi informasi mengenai Berita Perpajakan, pengumuman perpajakan, Siaran pers, Tajuk Pajak, Peraturan Perpajakan, Kurs Pajak, dan informasi lainnya. Anda juga dapat mengetahui lokasi Pojok Pajak, Kelas Pajak, Kantor Pajak terdekat, dan Payment Point terdekat.'
      //   },
      // ],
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
    this.fetchLaporanKeuangan()
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  },
  methods: {
    async fetchLaporanKeuangan(){
      this.loadingLaporanKeuangan = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.Flaporankeuangan.frontEnd'))
        .finally(() => {
          vm.loadingLaporanKeuangan = false
        })
      this.laporanKeuangan = data
    },
    handleScroll(evt) {
      if(this.isMobile) {
        if (window.scrollY > 30) {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(.9)";
        } else {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(1)";
        }
      }
    },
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
      height: 35rem;
      margin-bottom: 2rem;
      .image-wrapper {
        height: 10rem;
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
        font-size: 2rem;
        font-weight: 600;
      }
      .subtitle {
        font-size: 1.2rem;
        font-weight: 600;
      }

      .desc {
        padding: 1rem 0;
      }
    }
  }
}
</style>
