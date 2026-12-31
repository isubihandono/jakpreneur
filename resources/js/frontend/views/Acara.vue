<template>
  <div class="width-max">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section class="text-center">
      <b-container class="mt-0 pt-0">
        <div class="daftar-title border-rounded">
          <h2>DAFTAR ACARA</h2>
          <div class="daftar-img daftar-male"></div>
          <div class="daftar-img daftar-female"></div>
        </div>
      </b-container>
    </section>
    <section class="boady-acara">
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

          <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
          <!-- header next page -->
          <div class="hr-header">
            <h2>Semua Acara</h2> <hr>
          </div>
          <div v-if="acara.length > 0">
            <div class="row">
              <div v-for="(item,index) in acara" :key="index" class="col-lg-4 col-md-6 col-sm-12">
                <b-card
                  class="mb-5"
                  :title="item.nama_acara"
                  :img-src="getImageUrl(item)"
                  :img-alt="item.nama_acara"
                  img-top
                ></b-card>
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
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import carousel from 'vue-owl-carousel'
export default {
  name: 'Acara',
  components: { carousel },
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
      acara: '',
      acaraTerbaru: '',
      loading: false,
      loadingAcara: false,
      mainImage: null,
      totalPage: 100000,
      currentPge: 1,
      itemsPerPage: 12,
      itemsAcaraTerbaru: 4,
      selectedOrder: 'newest',
      slide: 0,
      sliding: null
    }
  },
  // computed: {
  //   hasGambar() {
  //     console.log(this.acara[0]);

  //     if (this.acara == null) return false
  //     return typeof this.acara.image !== 'undefined'
  //   }
  // },
  watch: {
    currentPage: function(val, old) {
      this.fetchAcara(val)
    }
  },
  created() {
    this.currentPage = this.page ? this.page : 1
    this.fetchAcara(this.currentPage)
    this.fetchAcaraTerbaru()
  },
  methods: {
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
          }
        })
        .finally(() => (this.loadingAcara = false))
      this.acara = data.data
      this.totalPage = data.last_page
    },
    linkPage(page = 1){
      return {
        path:'/acara/' + page
      }
    },
    async fetchAcaraTerbaru() {
      let apiURL = this.$app.route('api.acara.index')
      this.loading = true

      let { data } = await this.$http
        .get(apiURL, {
          params: {
            limit: this.itemsAcaraTerbaru,
          }
        })
        .finally(() => (this.loading = false))
      this.acaraTerbaru = data.data
    }
  }
}
 </script>

<style>
.jumbotron-right-content > .carousel {
  width: 500px;
  height: 300px;
  margin: 0 auto;
}
.jumbotron-right-content .carousel .carousel-item > img{
  max-height: 300px;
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
  color: #000;
  margin-bottom: 30px;
}
/* section.text-center .container{
  padding: 0 !important;
  margin: 0 !important;
} */
.jumbotron > .jumbotron-content{
  max-width: 1100px;
  margin:auto;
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

/* .jumbotron{
  background-image: url('/images/pattern/pattern10.png');
  padding: 0 !important;
  overflow: hidden;
  z-index: -9999999;
} */
.jumbotron-left-title{
  margin-top: 50px;
}
.jumbotron-left-title > h4{
  font-size: 32px;
  text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.3);
  text-transform: uppercase;
  font-weight: normal;
  color: black;
}
.jumbotron-left-title > h4 > span {
  font-size: 24px;
  font-weight: bold;
  color: black;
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
}


/* card style here */
.card{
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
.card img {
  /* width: 20rem !important; */
  height: 20rem !important;
  /* border-radius: 20px; */
  object-fit: cover;
}
.card-body{
  padding: 5px !important;
}
.card .card-title {
  text-align: center;
  border-radius: 0px 0px 40px 40px;
  font-family: sans-serif;
  font-weight: bold;
  font-size: 15px;
  margin-top: 3px;
}

.card:hover {
  transform: scale(1.03, 1.03);
  box-shadow: 4px 4px 10px rgba(0,0,0,0.15),-4px -4px 10px rgba(0,0,0,0.15);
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
