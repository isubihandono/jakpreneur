<template>
  <div class="ontop" ref="content">
    <ve-loading :active="loadingNews || loadingSlides" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <Slider :slides="slides" class="dimmer"></Slider>
    <Program :programs="programs" :title="programsTitle" :description="programsDescription"></Program>
    <section class="box-fancy section-fullwidth text-light no-padding">
      <div class="row">
        <div class="col-md-6 text-right" style="background-color: #da5801">
          <h2>PROGRAM PKT</h2>
          <span class="lead">Merupakan rangkaian kegiatan yang dilakukan dalam mengembangkan potensi keterampilan dan kemandirian berusaha dengan cara kolaboratif antara Pemerintah Daerah, dunia usaha, dan masyarakat.</span>
        </div>
        <div class="col-md-6 text-left" style="background-color: #ff6600">
          <h2>TARGET PKT</h2>
          <span class="lead">Target PKT adalah menciptakan paling sedikit 200.000 (dua ratus ribu) wirausaha baru di daerah dalam kurun waktu tahun 2018- 2022.</span>
        </div>
      </div>
    </section>
    <section id="page-content">
      <div class="container">
        <div class="heading heading-center m-b-30">
          <h2>BERITA</h2>
          <p class="line-orange"></p>
        </div>
        <div class="row">
          <div class="col-md-12">
            <!-- <ve-loading :active="loadingNews" :is-full-screen="false" spinner="ring" color="#f80057"></ve-loading> -->
            <masonry :cols="{default:3, 1024:3, 966:2, 678:1}" gutter="15">
              <NewsItem v-for="(item,index) in news" :key="index" :post="item"></NewsItem>
            </masonry>
          </div>
        </div>
        <div class="hr-title center m-t-50">
          <abbr>
            <router-link :to="{name: 'beritaIndex'}" class="btn btn-outline m-t-30">Lihat Berita Lainnya  <fa-icon icon="arrow-right"></fa-icon></router-link>
          </abbr>
        </div>
      </div>
    </section>
    <section class="text-center text-light p-t-150 p-b-150" data-parallax-image="/images/training.png">
      <div class="parallax-container scrolly-invisible" data-velocity="-.090" style="background: url('/images/training.png') -47.3316px;"></div>
      <div class="container">
        <h2>DAFTARKAN DIRIMU SEKARANG</h2>
        <p class="lead">Pastikan anda terdaftar dalam program PKT Pemprov DKI. Tempat terbatas hanya bagi kalian yang ingin maju.</p>
        <router-link to="/daftar" class="btn btn-orange">DAFTAR</router-link>
      </div>
    </section>
    <Pengumuman :img-src="img_src"></Pengumuman>
  </div>
</template>

<script>
import Pengumuman from './modals/Pengumuman'

export default {
  name: 'Index',
  components: {Pengumuman},
  data() {
    return {
      loadingNews: false,
      loadingSlides: false,
      img_src: '/assets/pkt/pengumuman.jpg',
      slides: [
        // {
        //   id: 1,
        //   image: '/images/slider/slide1.png',
        //   title: 'Selamat Datang',
        //   description: `
        //     di Aplikasi PKT Pengembangan Kewirausahaan Terpadu
        //     Pemerintah Provinsi DKI Jakarta
        //   `,
        //   links: [
        //     {
        //       id: 1,
        //       icon: '',
        //       title: 'Mulai Pelatihan',
        //       url: '/daftar',
        //     },
        //   ],
        // },
        // {
        //   id: 2,
        //   image: '/images/slider/slide2.png',
        //   title: 'Sudah Mendaftar',
        //   description: 'Silahkan Masuk ke Dalam Aplikasi PKT',
        //   links: [
        //     {
        //       id: 1,
        //       icon: 'sign-in-alt',
        //       title: 'Masuk',
        //       url: '/login',
        //     },
        //   ],
        // },
      ],
      programsTitle: 'TENTUKAN PILIHANMU DI PKT',
      programsDescription: `Pilihan Program PKT dibagi menjadi 3 jenis sesuai dengan
          kebutuhan dari masing-masing  peserta agar program bisa berjalan optimal
          `,
      programs: [
        {
          icon: '/assets/icons/mencari-kerja.png',
          title: 'Mencari Kerja',
          description: `
            Perseorangan atau kelompok orang yang membutuhkan dan/atau belum mendapatkan pekerjaan.
          `,
        },
        {
          icon: '/assets/icons/memulai-usaha.png',
          title: 'Memulai Usaha',
          description: `
            Perseorangan atau kelompok orang berdasarkan BDT dan/atau berkebutuhan khusus yang ingin memulai usaha melalui Usaha Ekonomi Produktif (UEP) dan Kelompok Usaha Bersaman (KUBE).
          `,
        },
        {
          icon: '/assets/icons/meningkatkan-usaha.png',
          title: 'Meningkatkan Usaha',
          description: `
            Wirausaha mikro, wirausaha kecil dan wirausaha menengah yang ingin meningkatkan skala usahanya (naik kelas).
          `,
        },
      ],
      news: [],
    }
  },
  created() {
    this.fetchSlides()
    this.fetchRecentNews()
  },
  methods: {
    async fetchRecentNews() {
      this.loadingNews = true
      let vm = this
      let { data } = await this.$http
                                .get(this.$app.route('api.posts.fresh'), {
                                  params: {
                                    limit: 9,
                                  },
                                })
                                .finally(()=>{
                                  vm.loadingNews = false
                                })
      this.news = data
    },
    async fetchSlides() {
      this.loadingSlides = true
      let vm = this
      let { data } = await this.$http
                                .get(this.$app.route('api.slides.index'), {
                                  params: {
                                    limit: 9,
                                  }
                                })
                                .finally(()=>{
                                  vm.loadingSlides = false
                                })
      this.slides = data
    },
  },
}
</script>

<style>
.ontop {
  top: -80px;
  margin-bottom: -80px;
  z-index: 1;
  overflow: hidden;
  position: relative;
}

section {
  padding: 80px 0;
  position: relative;
  z-index: auto;
  width: 100%;
  overflow: hidden;
  z-index: 1;
  background-color: #ffffff;
}

div.dimmer {
  border: none;
  background-color: rgba(254, 254, 254, 0.714) !important;
  position: relative;
}

div.dimmer .carousel-item::after {
  content: '';
  position: absolute;
  top: 0;
  bottom: 0;
  left: 0;
  right: 0;
  display: block;
  /* background-color: rgba(0, 0, 0, 0.75); */
  /* background-color: rgba(219, 219, 219, 0.74); */
  background-color: rgba(254, 254, 254, 0.714);
}

.btn-orange {
  width: auto;
  height: 40px;
  border-radius: 5px;
  border: 2px solid white;
  background-color: #ff6600;
  color: #ffffff;
}

.btn-green {
  width: auto;
  height: 40px;
  border-radius: 5px;
  background-color: #22af47;
  color: #ffffff;
}

.line-orange {
  margin: auto;
  width: 96px;
  height: 0;
  border: solid 3px #ff6600;
}

@media (max-width: 768px) {
  .carousel-inner {
    margin-top: 80px;
  }
  .btn {
    display: initial;
    font-size: 12px;
  }
}
.modal-backdrop {
  opacity: 0.5 !important;
}
</style>
