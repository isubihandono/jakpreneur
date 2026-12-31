<template>
  <div id class="p-0 width-max">
    <section
      id="beranda"
      class="d-flex justify-content-center section-fullwidth text-dark no-padding width-max"
    >
      <ve-loading :active="loadingSlidesHero" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <slider-hero :slides="slideHero"></slider-hero>
    </section>

    <peserta-tergabung></peserta-tergabung>

    <section v-if="false" id="produk-peserta" class="width-max section-fullwidth p-0 mt-3">
      <div class="p-2 bg-green w-50 rounded-right">
        <div class="text-light font-weight-bold title-slide text-uppercase">Produk Peserta</div>
      </div>
      <ProdukPeserta :data="kolaborator"></ProdukPeserta>
    </section>

    <fasilitas></fasilitas>

    <event-jakpreneur></event-jakpreneur>

    <berita :items="contents.berita" :loading="loadingContent"></berita>

    <!-- <katalog-example></katalog-example> -->
    <katalog-jakpreneur></katalog-jakpreneur>

    <testimonial :items="contents.testimonial" :loading="loadingContent"></testimonial>

    <kisah-inspiratif :items="slideKisah"></kisah-inspiratif>


    <span id="kolaborator"></span>
    <section id="kolaborator-section" class="width-max section-fullwidth p-0">
      <ve-loading :active="loadingKolaborator" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <div class="mt-3 mb-3 p-2 text-center">
        <h1 class="text-dark mb-1">Para Kolaborator</h1>
        <div class="text-muted">Para Kolaborator yang saat ini berkolaborasi bersama Jakpreneur</div>
      </div>
      <div class="container">
        <kolaborator :data="kolaborator"></kolaborator>
      </div>
      <div class="action-showMore text-right mb-5 mt-4 mr-3" v-if="kolaborator && kolaborator.length >= 12">
        <router-link
          to="/kolaborator"
          class="btn-showMore p-2"
          style="position: relative;"
        >Kolaborator Lainnya ></router-link>
      </div>
    </section>
    <Pengumuman announcement-code="home" type-modal="1"></Pengumuman>
  </div>
</template>

<script>
import SliderPeserta from '../components/SliderPeserta'
import SliderKisah from '../components/SliderKisah'
import SliderHero from '../components/SliderHero'
import Kolaborator from '../components/Kolaborator'
import ProdukPeserta from '../components/ProdukPeserta'
import Pengumuman from './modals/Pengumuman'
import Event from '../components/Event'

export default {
  name: 'IndexJakPreneur',
  components: {
    SliderPeserta,
    SliderKisah,
    SliderHero,
    Kolaborator,
    ProdukPeserta,
    Pengumuman,
    Fasilitas: () =>
      import(/* webpackChunkName: "frontend-index" */  '../components/Fasilitas'),
    PesertaTergabung: () =>
      import(/* webpackChunkName: "frontend-index" */'../components/PesertaTergabung'),
    SubscribeNews: () =>
      import(/* webpackChunkName: "frontend-index" */'../components/SubscribeNews'),
    EventJakpreneur: () =>
      import(/* webpackChunkName: "frontend-index" */'@/frontend/views/homepage/EventJakpreneur'),
     KatalogJakpreneur: () =>
     import(/* webpackChunkName: "frontend-index" */'@/frontend/views/homepage/KatalogJakpreneur'),
    //KatalogExample: () =>
      //import(/* webpackChunkName: "frontend-index" */'@/frontend/views/homepage/KatalogExample'),
    Testimonial: () =>
      import(/* webpackChunkName: "frontend-index" */'@/frontend/views/homepage/Testimonial'),
    KisahInspiratif: () =>
      import(/* webpackChunkName: "frontend-index" */'@/frontend/views/homepage/KisahInspiratif'),

    Berita: () =>
      import(/* webpackChunkName: "frontend-index" */'@/frontend/views/homepage/Berita'),
    Event
  },
  data() {
    return {
      loading: false,
      loadingSlidesHero: false,
      loadingSlidesPeserta: false,
      loadingSlidesKisah: false,

      loadingKolaborator: false,
      loadingPesertaAll: null,
      loadingContent: false,
      // loadingSlideAcaraTerlaksana: null,
      // loadingSlideAcaraAkanTerlaksana: null,
      slideHero: null,
      slidePeserta: null,
      slideKisah: null,

      kolaborator: null,
      // AcaraTerlaksana: null,
      // AcaraAkanTerlaksana: null,
      jumlahPesertaAll: null,
      jumlahPesertaPelatihan: null,
      jumlahPesertaPerizinan: null,
      modalTahapan: false,
      titleTahapan: null,
      descTahapan: null,
      contents: {
        berita: {},
        testimonial: []
      }
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    },
    progressPeserta() {
      return (this.jumlahPesertaAll / 200000) * 100
    },
  },
  created() {
    this.fetchSlidesHero()
    this.fetchSlidesPeserta()
    this.fetchIndexContent()
    this.fetchSlidesKisah()
    this.fetchKolaborator()
  },
  methods: {
    async fetchSlidesHero() {
      this.loadingSlidesHero = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.slide-hero.index'), {
          params: {
            limit: 10
          }
        })
        .finally(() => {
          vm.loadingSlidesHero = false
        })
      this.slideHero = data
    },
    async fetchSlidesPeserta() {
      this.loadingSlidesPeserta = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.slide-peserta.index'), {
          params: {
            limit: 20
          }
        })
        .finally(() => {
          vm.loadingSlidesPeserta = false
        })
      this.slidePeserta = data
    },
    async fetchSlidesKisah() {
      this.loadingSlidesKisah = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.slide-kisah.index'), {
          params: {
            limit: 4
          }
        })
        .finally(() => {
          vm.loadingSlidesKisah = false
        })
      this.slideKisah = data
    },

    async fetchKolaborator() {
      this.loadingKolaborator = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.kolaborator.index'), {
          params: {
            limit: 12
          }
        })
        .finally(() => {
          vm.loadingKolaborator = false
        })
      this.kolaborator = data
    },
    async fetchIndexContent(){
      this.loadingContent = true
      let vm = this
      let { data } = await this.$http
      .get(this.$app.route('api.index.content'), {
        params: {
          limit: 3,
        }
      })
      .finally(() => {
        vm.loadingContent = false
      })
      this.contents = data
    },
  }
}
</script>

<style scoped>
.desc-tahapan {
  font-size: 16px;
  font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
  font-weight: 400;
}
.width-max {
  max-width: 1440px;
  margin: 0 auto;
}
.title-slide {
  padding: 10px;
  margin: 10px;
  font-size: 27px;
}
.border-peserta {
  border-right: 2px solid #c4c3c391 !important;
  border-left: 2px solid #c4c3c391 !important;
}
.border-peserta-color {
  border-radius: 15px;
  /* background-color: #8dc659; */
  /* box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2); */
}
.border-bottom-color {
  border: 2px solid #8dc659;
  width: 200px;
}
.bg-grey24 {
  background-color: #f5f5f5;
}
.bg-grey {
  background-color: #ecebeb;
}
.progress-rounded {
  padding: 4px;
  border-radius: 25px;
  border: 2px solid rgb(5, 247, 45);
  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2);
}
.progress-bar {
  border-radius: 25px;
  background-color: #eb6135 !important;
}
.input-rounded {
  border-radius: 25px;
  border: 2px solid rgb(222, 219, 223);
  padding: 20px;
  width: 100%;
  height: 15px;
}
.rounded-right {
  padding-right: 35px !important;
  border-top-right-radius: 50px !important;
  border-bottom-right-radius: 50px !important;
}
.rounded-left {
  border-top-left-radius: 50px !important;
  border-bottom-left-radius: 50px !important;
}
.bg-green {
  background-color: #8dc659;
}
.colab-info {
  width: 33.33%;
}
.colab-info > a {
  color: #ffffff !important;
}
.colab-desc {
  font-size: 1.3rem;
}
.colab-action {
  font-size: 15pt;
  color: #ffffff !important;
  font-weight: bold;
}
.action-showMore {
  font-size: 14px;
  color: #ffffff !important;
}
.image-colab {
  height: 480px;
  width: auto;
}
.info {
  font-size: 14pt;
}

#content > section {
  max-width: 1440px;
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

section#beranda {
  width: 100%;
  height: 600px;
  /* background: url('/assets/jakpreneur/banner.jpg') no-repeat center center; */
  -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
}

img.logo-jakpreneur {
  width: 128px;
  height: auto;
}

#beranda > .jak-preneur-info {
  position: absolute;
  right: 140px;
  bottom: 120px;
  width: 360px;
  height: 360px;
  color: #000000;
  background-color: transparent;
}

.btn-orange {
  width: auto;
  height: 40px;
  border-radius: 5px;
  border: 2px solid #f46a46;
  background-color: #f46a46;
  color: #ffffff;
  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease 0s;
}

.btn-daftar {
  border-radius: 25px;
  background-color: #f46a46;
  padding-left: 3rem !important;
  padding-right: 3rem !important;
  color: #ffffff;
  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease 0s;
}

.btn-daftar:hover {
  background-color: #2ee59d;
  box-shadow: 0px 15px 20px rgba(46, 229, 157, 0.4);
  color: #fff;
  transform: translateY(-7px);
}

.btn-showMore {
  border-radius: 25px;
  background-color: #f46a46;
  padding-left: 1.5rem !important;
  padding-right: 1.5rem !important;
  color: #ffffff;
  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease 0s;
  text-decoration: none !important;
}

.btn-showMore:hover {
  background-color: #2ee59d;
  box-shadow: 0px 15px 20px rgba(46, 229, 157, 0.4);
  color: #fff;
  transform: translateY(-7px);
}

.btn-orange:hover {
  color: #fff;
  background-color: #2ee59d;
  border: 2px solid #2ee59d !important;
}

.logo-kolaborator {
  cursor: pointer;
}

.modal-backdrop {
  opacity: 0.5 !important;
}

@media (max-width: 321px) {
  .border-peserta {
    border-top: 2px solid #c4c3c391 !important;
    border-bottom: 2px solid #c4c3c391 !important;
    border-right: 0 !important;
    border-left: 0 !important;
    margin: 5px 0;
  }
  section#beranda {
    width: 100% !important;
    height: 100% !important;
    /* background-image: url('/assets/jakpreneur/banner-potrait.jpeg') !important; */
    background-position: center top !important;
    background-size: cover !important;
  }
  .bg-green {
    width: 100%;
    height: 100%;
    border-top-left-radius: 50px;
    border-bottom-left-radius: 50px;
    border-top-right-radius: 50px;
    border-bottom-right-radius: 50px;
    margin: 0 auto;
    padding-bottom: 50px;
  }
  .bg-grey24 {
    padding-top: 30px !important;
    padding-bottom: 30px !important;
  }
  .title-slide {
    text-align: center;
    padding: 0;
    font-size: 12px;
  }
  .flow-desc {
    font-size: 12px !important;
  }
  .image-colab {
    width: 35%;
    height: 35%;
  }
  .colab-action {
    font-size: 9px;
    color: #ffffff !important;
    font-weight: bold;
    white-space: pre;
    margin-bottom: 30px !important;
  }
  .colab-desc {
    font-size: 11px;
  }
  .text-title {
    font-size: 12px;
  }
  #peserta-section .p-2 {
    padding: 0px !important;
  }
  .btn-daftar {
    padding: 10% !important;
  }
  #kisah-section .h3 {
    margin-top: -40px;
    font-size: 12px;
  }
  #video-pemasaran .h3 {
    margin-top: -40px;
    font-size: 12px;
  }
  .input-rounded {
    width: 90%;
    height: 5px;
    margin-bottom: 5px;
  }
  .rounded-right {
    margin-top: 20px;
    padding-right: 0 !important;
    border-top-right-radius: 50px !important;
    border-bottom-right-radius: 50px !important;
  }
}

@media (min-width: 322px) and (max-width: 414px) {
  .border-peserta {
    border-top: 2px solid #c4c3c391 !important;
    border-bottom: 2px solid #c4c3c391 !important;
    border-right: 0 !important;
    border-left: 0 !important;
    margin: 5px 0;
  }
  section#beranda {
    width: 100% !important;
    height: 100% !important;
    /* background-image: url('/assets/jakpreneur/banner-potrait.jpeg') !important; */
    background-position: center top !important;
    background-size: cover !important;
  }
  .bg-green {
    width: 100%;
    height: 100%;
    border-top-left-radius: 50px;
    border-bottom-left-radius: 50px;
    border-top-right-radius: 50px;
    border-bottom-right-radius: 50px;
    margin: 0 auto;
    padding-bottom: 50px;
  }
  .bg-grey24 {
    padding-top: 30px !important;
    padding-bottom: 30px !important;
  }
  .title-slide {
    text-align: center;
    padding: 0;
    font-size: 16px;
  }
  .rounded-right {
    padding-right: 0 !important;
    margin-top: 30px;
  }
  .flow-desc {
    font-size: 12px !important;
  }
  .title-colab {
    line-height: 1.25;
  }
  .image-colab {
    width: 33%;
    height: 33%;
  }
  .colab-action {
    font-size: 9px;
    color: #ffffff !important;
    font-weight: bold;
    white-space: pre;
    margin-bottom: 30px !important;
  }
  .colab-desc {
    font-size: 12px;
    line-height: 1.3;
    padding: 0 .4rem;
    margin-bottom: 2rem !important;
  }
  .text-title {
    font-size: 12px;
  }
  .btn-daftar {
    padding: 10% !important;
  }
  .input-rounded {
    width: 90%;
    height: 5px;
    margin-bottom: 5px;
  }
}

@media (min-width: 415px) and (max-width: 640px) {
  .border-peserta {
    border-top: 2px solid #c4c3c391 !important;
    border-bottom: 2px solid #c4c3c391 !important;
    border-right: 0 !important;
    border-left: 0 !important;
    margin: 5px 0;
  }
  section#beranda {
    width: 100% !important;
    height: 100% !important;
    /* background-image: url('/assets/jakpreneur/banner-potrait.jpeg') !important; */
    background-position: center top !important;
    background-size: cover !important;
  }
  .bg-green {
    width: 100%;
    height: 100%;
    border-top-left-radius: 50px;
    border-bottom-left-radius: 50px;
    border-top-right-radius: 50px;
    border-bottom-right-radius: 50px;
    margin: 0 auto;
    padding-bottom: 50px;
  }
  .bg-grey24 {
    padding-top: 30px !important;
    padding-bottom: 30px !important;
  }
  .title-slide {
    text-align: center;
    padding: 0;
    font-size: 24px;
  }
  .rounded-right {
    padding-right: 0 !important;
    margin-top: 30px;
  }
  .image-colab {
    width: 35%;
    height: 35%;
  }
  .colab-action {
    font-size: 11px;
    color: #ffffff !important;
    font-weight: bold;
    white-space: pre;
    margin-bottom: 30px !important;
  }
  .colab-desc {
    font-size: 11px;
  }
  .text-title {
    font-size: 12px;
  }
  .btn-daftar {
    padding: 10% !important;
  }
}

@media (min-width: 641px) and (max-width: 768px) {
  section#beranda {
    width: 768px;
    height: 350px;
    background-position: center top;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
  }

  .text-title {
    font-size: 16px;
  }

  .colab-desc {
    font-size: 12px;
  }

  .image-colab {
    width: 35%;
    height: 35%;
  }

  .colab-action {
    font-size: 9px;
    color: #ffffff !important;
    font-weight: bold;
    white-space: pre;
    margin-bottom: 30px !important;
  }
}

@media (min-width: 769px) and (max-width: 869px) {
  section#beranda {
    width: 100%;
    height: 100%;
    background-position: center top;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
  }

  .text-title {
    font-size: 20px;
  }

  .colab-desc {
    font-size: 16px;
  }
  .image-colab {
    width: 35%;
    height: 35%;
  }
  .colab-action {
    font-size: 11px;
    color: #ffffff !important;
    font-weight: bold;
    margin-bottom: 10px;
  }
  .tri-right.right-top-five:before {
    content: ' ';
    position: absolute;
    width: 0;
    height: 0;
    left: auto;
    right: 45px;
    top: -33px;
    bottom: auto;
    border: 16px solid;
    border-color: #f46a46 transparent transparent transparent;
    transform: rotate(180deg);
  }
  .tri-right.right-top-five:after {
    content: ' ';
    position: absolute;
    width: 0;
    height: 0;
    left: auto;
    right: 45px;
    top: -26px;
    bottom: auto;
    border: 16px solid;
    border-color: #ffffff transparent transparent transparent;
    transform: rotate(180deg);
  }

  .tri-right.right-top-three:before {
    content: ' ';
    position: absolute;
    width: 0;
    height: 0;
    left: 9px;
    right: auto;
    top: -9px;
    bottom: auto;
    border: 16px solid;
    border-color: #f46a46 transparent transparent transparent;
    transform: rotate(34deg);
  }
  .tri-right.right-top-three:after {
    content: ' ';
    position: absolute;
    width: 0;
    height: 0;
    left: 15px;
    right: auto;
    top: 0px;
    bottom: auto;
    border: 16px solid;
    border-color: #ffffff transparent transparent transparent;
    transform: rotate(34deg);
  }
}

@media (min-width: 870px) and (max-width: 1024px) {
  section#beranda {
    width: 100%;
    background-position: center top;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
  }

  .text-title {
    font-size: 20px;
  }

  .colab-desc {
    font-size: 16px;
  }
  .image-colab {
    width: 35%;
    height: 35%;
  }
  .colab-action {
    font-size: 11px;
    color: #ffffff !important;
    font-weight: bold;
    margin-bottom: 10px;
  }
}
.img-container {
  display: inline-block;
  position: relative;
}

.img-container .btn-on-img {
  position: absolute;
  top: 370px;
  right: 100px;
  width: 100px;
  height: 100px;
  cursor: pointer;
  opacity: 0;
}
</style>
<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
.section-subscribe {
  @include for-size(phone-only) {
    padding: 0 1rem 1rem 1rem !important;
  }

  .input-subscribe {
    @include for-size(phone-only) {
      // padding: 0 1rem 1rem 1rem !important;
    }
  }
  .btn-subscribe {
    @include for-size(phone-only) {
      margin-top: .8rem;
      width: 100%;
      display: block;
      // padding: 0 1rem 1rem 1rem !important;
    }
  }
}
</style>
