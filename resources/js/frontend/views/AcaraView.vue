<template>
  <div class="width-max acara">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section class="text-center">
      <b-container>
        <div class="daftar-title border-rounded">
          <h2>DAFTAR ACARA</h2>
          <div class="daftar-img daftar-male"></div>
          <div class="daftar-img daftar-female"></div>
        </div>
      </b-container>
    </section>
    <section class="body-acara">
      <div class="jumbotron jumbotron-fluid">
        <div class="jumbotron-content">
          <div class="row">
            <div class="col-lg-4 col-md-12 col-sm-12 col-xs-12">
              <div class="jumbotron-left-title">
                <h4>Daftar Acara <span>Terbaru</span></h4>
              </div>
              <div class="jumbotron-left-content">
                <p>Daftar Acara Terbaru Yang Berhasil Di Rilis Oleh JakPreneur, Dan Masih Banyak Lagi Daftar Acara - Acara Yang berhasil Dibuat Oleh JakPreneur.</p>
              </div>
            </div>
            <div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
              <div class="jumbotron-right-content">
                <div v-if="acaraTerbaru.length > 0">
                  <b-carousel
                    id="carousel-1"
                    v-model="slide"
                    :interval="8000"
                    controls
                    indicators
                    background="#ababab"
                    style="text-shadow: 1px 1px 2px #333;"
                    @sliding-start="onSlideStart"
                    @sliding-end="onSlideEnd"
                  >
                    <b-carousel-slide
                      v-for="(data, index) in acaraTerbaru"
                      :key="index"
                      :img-src="data.image"
                    ></b-carousel-slide>
                  </b-carousel>
                </div>
                <div v-else>
                  <div class="daftar-box p-4">
                    <div class="daftar-text p-4">
                      Acara Terbaru Belum Tersedia.
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container">
        <section class="acara-bulan jumbotron-content">
          <ve-loading :active="loadingByMonth" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <div class="hr-header">
            <h2>Acara <span>Bulan ini</span></h2> <hr>
          </div>
          <div v-if="acaraByMonth.length > 0">
            <carousel>
              <div v-for="(item, index) in acaraByMonth" :key="index" class="m-15">
                <b-card
                  no-body
                  style="max-width: 20rem; display: flex;"
                  :img-src="item.image"
                  alt
                  img-top
                >
                  <template v-slot:header>
                    <h4 class="mb-0"> {{ item.nama_acara }} </h4>
                  </template>
                  <b-card-body>
                    <b-card-text>
                      {{ item.deskripsi_acara ? item.deskripsi_acara.slice(0, 150) : null }}
                      <!-- {{ item.deskripsi_acara.slice(0, 150) }} -->
                      <br>
                      <b-button
                        :to="{name: 'acaraShow',params:{id: item.slug_path}}"
                        size="xs"
                        class="center btn-detail pl-4 pr-4"
                        variant="primary"
                        pill
                      >Lebih Lanjut</b-button>
                    </b-card-text>
                  </b-card-body>

                  <!-- <read-more
                    :max-chars="50"
                    :text="item.deskripsi_acara"
                    link="{name: 'acaraShow',params:{id: item.slug_path}}"
                  ></read-more> -->

                  <!-- <span>{{longText.slice(0, 200)}}</span> -->

                  <b-card-footer>
                    <span>mulai : </span> {{ item.jadwal_pelaksanaan_mulai | formatDateNoTime }} <br>
                    <span>selesai : </span> {{ item.jadwal_pelaksanaan_selesai | formatDateNoTime }}
                  </b-card-footer>
                </b-card>
              </div>
            </carousel>
          </div>
          <div v-else class="text-center">
            <div class="daftar-box p-4">
              <div class="daftar-text p-4">
                Acara Belum Tersedia.
              </div>
            </div>
          </div>
        </section>
        <section class="acara-tahun jumbotron-content">
          <ve-loading :active="loadingByMonth" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <div class="hr-header">
            <h2>Acara <span>Tahun ini</span></h2> <hr>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="row mb-3">
                <div class="col-lg-5 col-md-6 col-sm-12 col-xs-12">
                  <span>Urut Berdasarkan Bulan: </span>
                </div>
                <div class="col-lg-7 col-md-6 col-sm-12 col-xs-12">
                  <b-form-select
                    class="select-order form-control"
                    @change="searchKatalog"
                    v-model="selectedFilterMonth"
                    :options="orderOptions">
                  </b-form-select>
                </div>
              </div>
            </div>
          </div>
          <div v-if="acara.length > 0">
            <div class="row">
              <div v-for="(item,index) in acara" :key="index" class="col-lg-4 col-md-6 col-sm-12 mb-5">
                <b-card
                  no-body
                  style="max-width: 20rem;"
                  :img-src="item.image"
                  alt
                  img-top
                >
                  <template v-slot:header>
                    <h4 class="mb-0"> {{ item.nama_acara }} </h4>
                  </template>
                  <b-card-body>
                    <b-card-text>
                      {{ item.deskripsi_acara ? item.deskripsi_acara.slice(0, 150) : null }}
                      <!-- {{ item.deskripsi_acara.slice(0, 100) }} -->
                      <br>
                      <b-button
                        :to="{name: 'acaraShow',params:{id: item.slug_path}}"
                        size="xs"
                        class="center btn-detail pl-4 pr-4"
                        variant="primary"
                        pill
                      >Lebih Lanjut</b-button>
                    </b-card-text>
                  </b-card-body>
                  <b-card-footer>
                    <span>mulai : </span> {{ item.jadwal_pelaksanaan_mulai | formatDateNoTime }} <br>
                    <span>selesai : </span> {{ item.jadwal_pelaksanaan_selesai | formatDateNoTime }}
                  </b-card-footer>
                </b-card>
              </div>
            </div>
            <div class="m-t-10 center" id="pagination-peserta" v-if="totalPage > 1">
              <b-pagination-nav
                align="center"
                :link-gen="linkPage"
                :number-of-pages="totalPage"
                v-model="currentPage"
                v-cloak
              ></b-pagination-nav>
            </div>
          </div>
          <div v-else class="text-center">
            <div class="daftar-box p-4">
              <div class="daftar-text p-4">
                Acara Belum Tersedia.
              </div>
            </div>
          </div>
        </section>
      </div>
    </section>
    <Pengumuman announcement-code="acara" type-modal="2"></Pengumuman>
  </div>
</template>

<script>
  import carousel from 'vue-owl-carousel'
  import moment from 'moment'
  import Pengumuman from './modals/Pengumuman'

  export default {
    name: 'Acara',
    components: { carousel, Pengumuman },
    props: {
      page: {
        type: Number,
        default: 1
      },
      tag:{
        type: String,
        default: ''
      }
    },
    data() {
      return {
        popup_acara: this.$app.popup_acara,
        acara: '',
        acaraByMonth: '',
        acaraTerbaru: '',
        loading: false,
        loadingAcara: false,
        loadingByMonth: false,
        mainImage: null,
        totalPage: 100000,
        currentPge: 1,
        itemsPerPage: 12,
        itemsAcaraTerbaru: 4,
        itemsAcaraByMonth: 10,
        getMonth: moment().format('M'),
        selectedOrder: 'newest',
        selectedFilterMonth: 'semua',
        orderOptions: [
          { value: 'semua', text: 'Semua' },
          { value: 'JanToMar', text: 'Januari - Maret' },
          { value: 'AprToJun', text: 'April - Juni' },
          { value: 'JulToSep', text: 'Juli - September' },
          { value: 'OctToDec', text: 'Oktober - Desember' },
        ],
        slide: 0,
        sliding: null
      }
    },
    watch: {
      currentPage: function(val, old) {
        this.fetchAcara(val)
      }
    },
    created() {
      this.currentPage = this.page ? this.page : 1
      this.fetchAcara(this.currentPage)
      this.fetchAcaraTerbaru()
      this.fetchAcaraByMonth()
    },
    methods: {
      activateReadMore(){
        this.readMoreActivated = true;
      },
      onSlideStart(slide) {
        this.sliding = true
      },
      onSlideEnd(slide) {
        this.sliding = false
      },
      getGambarSlide(image = null) {
        let images = this.acara.image.map(img => {
          return img.image_url
        })

        if (image != null) images.unshift(image.image_url)
        return images
      },
      searchKatalog() {
        this.fetchAcara(this.currentPge)
      },
      getDefaultImage() {
        return this.$app.app_url + '/images/daftar-acara.png'
      },
      getImageUrl(itm) {
        return typeof itm.image !== 'undefined'
        ? itm.image
        : this.getDefaultImage()
      },
      async fetchAcara(page = 1) {
        let apiURL = this.$app.route('api.acara.index')
        this.loadingAcara = true

        let { data } = await this.$http
          .get(apiURL, {
            params: {
              limit: this.itemsPerPage,
              page: page,
              sort: this.selectedFilterMonth
            }
          })
          .finally(() => (this.loadingAcara = false))
        this.acara = data.data
        this.totalPage = data.last_page
      },
      async fetchAcaraTerbaru() {
        this.loading = true
        let apiURL = this.$app.route('api.acara.index')

        let { data } = await this.$http
          .get(apiURL, {
            params: {
              limit: this.itemsAcaraTerbaru,
              sort: this.selectedOrder
            }
          })
          .finally(() => (this.loading = false))
        this.acaraTerbaru = data.data
      },
      async fetchAcaraByMonth() {
        this.loadingByMonth = true
        let apiURL = this.$app.route('api.acara.index')

        let { data } = await this.$http
        .get(apiURL, {
          params: {
            limit: this.itemsAcaraByMonth,
            sort: this.getMonth
          }
        }).finally(() => (this.loadingByMonth = false))
        this.acaraByMonth = data.data
      },
      linkPage(page = 1){
        return {
          path:'/acara/' + page
        }
      },
    }
  }
 </script>

<style>
.jumbotron-right-content > div > .carousel {
  width: 450px !important;
  /* height: 300px; */
  margin: 0 auto;
}
.jumbotron-right-content .carousel .carousel-item > img{
  /* max-height: 400px; */
  width: 450px;
  background-position: center;
}
.hr-header > h2{
  font-size: 32px;
  text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.3);
  text-transform: uppercase;
  font-weight: normal;
  color: black;
  margin-top: 50px;
}
.hr-header > hr {
  border: 2px dashed #C0C0C0;
  color: #8BC152;
  margin-bottom: 30px;
}
h2 > span{
  font-weight: 600;
  color: #F76B3A;
}
section.body-acara, section.acara-bulan, section.acara-tahun{
  padding: 0;
}
.jumbotron > .jumbotron-content, section.acara-tahun.jumbotron-content, section.acara-bulan.jumbotron-content{
  max-width: 1100px;
  margin:auto;
}
section.acara-bulan, section.acara-tahun{
  padding: 15px;
  margin-bottom: 30px;
}
.width-max{
  max-width: 1440px;
  margin: auto;
}
.daftar-title {
  padding-left: 9.3rem !important;
  padding-right: 9.3rem !important;
  position: relative;
}
.daftar-title h2 {
  color: #F76B3A;
  position: relative;
  margin-bottom: 0 !important;
  font-weight: bold;
}
.daftar-img {
  width: 100px;
  height: 125px;
  background-position: top;
  background-size: cover;
  position: absolute;
  border-radius: 25px;
  top: -38px;
}
.daftar-male {
  background-image: url('/assets/jakpreneur/kolab-male.png');
  left: 13px;
}
.daftar-female {
  background-image: url('/assets/jakpreneur/kolab-female.png');
  right: 13px;
}
.border-rounded {
  border: 3px solid #8BC152;
  border-radius: 5rem;
  padding: 1.5rem 2rem;
  display: inline-block;
}
.daftar-box {
  margin: auto;
  max-width: 45rem;
  border-radius: 15px;
  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
}
.daftar-text {
  border-radius: 15px;
}

.jumbotron-left-title{
  margin-top: 50px;
}
.jumbotron-left-title > h4{
  font-size: 30px;
  text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.3);
  text-transform: uppercase;
  font-weight: normal;
  color: black;
}
.jumbotron-left-title > h4 > span {
  font-size: 34px;
  font-weight: 600;
  color: #F76B3A;
}
.jumbotron-left-content{
  margin-top: 30px !important;
}
.jumbutron-left-content > p{
  font-size: 13px !important;
  color: black;
}
.jumbotron-right-content{
  margin-top: 50px;
  margin-bottom: 50px;
}


/* card style here */
.acara .card{
  border-radius: 20px !important;
  box-shadow: 1px 1px 15px rgba(0,0,0,0.2);
  transition: 0.4s;
  border: none !important;
  margin: 0 10px 0 10px;
  box-sizing: border-box;
}
.daftar-content .card .card-img-top {
  width: inherit;
  height: inherit;
  border-radius: 20px 20px 0 0;
}
.daftar-content .card .card img {
  /* width: 20rem !important; */
  height: 20rem !important;
  /* border-radius: 20px; */
  object-fit: cover;
}
.daftar-content .card .card-body{
  padding: 5px !important;
}
.daftar-content .card .card-title {
  text-align: center;
  border-radius: 0px 0px 40px 40px;
  font-weight: bold;
  font-size: 15px;
  margin-top: 3px;
}
.daftar-content .card .card-text{
  padding: 5px;
  font-size: 14px !important;
  text-align: justify;
}
.daftar-content .card:hover {
  transform: scale(1.03, 1.03);
  box-shadow: 4px 4px 10px rgba(0,0,0,0.15),-4px -4px 10px rgba(0,0,0,0.15);
}
.daftar-content .card .card-footer > span {
  font-size: 14px;
  text-transform: uppercase;
  font-weight: 600;
  color: #F76B3A;
}

  /* responsive mobile version in potrait (iphone 5/SE or iphone plus >> 4 inch) */
@media (max-width: 320px){
  .border-rounded{
    width: 90%;
    height: 50px;
  }
  .daftar-img {
    margin-top: 40px;
    width: 50px;
    height: 54px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .daftar-male {
    left: 3px;
  }
  .daftar-female {
    right: 3px;
  }
  .daftar-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .daftar-title h2 {
    margin-top: -9px;
    font-size: 14px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
}
/* responsive mobile version in potrait (iphone 6/7/8 or iphone plus >> 4.7 inch up) */
@media (min-width: 321px) and (max-width: 415px) {
    /* #page-content-catalog {
      margin-left: 0px;
    } */
  .border-rounded{
    width: 90%;
    height: 50px;
  }

  .daftar-img {
    margin-top: 44px;
    width: 55px;
    height: 59px;
    background-position: top;
    background-size: cover;
    border-radius: 20px;
    top: -58px;
  }
  .daftar-male {
    left: 3px;
  }
  .daftar-female {
    right: 3px;
  }
  .daftar-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .daftar-title h2 {
    margin-top: -6px;
    font-size: 14px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
}
@media (min-width: 555px) and (max-width: 740px) {
    /* #page-content-catalog {
      margin-left: 0px;
    } */
  .border-rounded{
    width: 90% !important;
    height: 60px;
  }

  .daftar-img {
    margin-top: 30px;
    width: 70px;
    height: 74px;
    background-position: top;
    background-size: cover;
    /* position: absolute; */
    border-radius: 20px;
    top: -50px;
  }
  .daftar-male {
    left: 3px;
  }
  .daftar-female {
    right: 3px;
  }
  .daftar-title {
    padding-left: 10px !important;
    padding-right: 10px !important;
    position: relative;
  }
  .daftar-title h2 {
    margin-top: -10px;
    font-size: 18px !important;
    color: #F76B3A;
    position: relative;
    font-weight: bold !important;
  }
}

</style>
