<template>
  <b-card id="slider-product">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-tabs id="tabs" content-class="mt-3">
      <b-tab title="Produk Peserta">
        <div class="slider-sponsored-products">
          <template v-if="!isEmptyObject(products)">
            <carousel
              v-if="!loading"
              :autoplay="carouselSettings.autoplay"
              :loop="carouselSettings.loop"
              :nav="carouselSettings.nav"
              :nav-text="['','']"
              :dots="carouselSettings.dots"
              :responsive-class="true"
              :responsive="carouselSettings.responsive"
            >
              <template v-for="(product, key) in products">
                <b-card :key="key" no-body class="product mb-0">
                  <div :class="`wrapper d-flex align-items-start flex-column m-0`">
                    <div class="pict-wrap">
                      <!-- {{ product.image[0].image_url }} -->
                      <b-img class="pict" :src="product.image[0].image_url"></b-img>
                    </div>
                    <div class="detail-wrap">
                      <div class="title">{{ product.nama_produk }}</div>
                      <div class="price">{{ product.harga_asli | numeral('$0,0.') }}</div>
                    </div>
                    <div class="owner mt-auto">
                      <div class="line-divider"></div>
                      <div class="owner-name text-truncate">
                        <i class="fe fe-shopping-bag mr-1"></i> {{ product.nama_toko }}
                      </div>
                    </div>
                  </div>
                </b-card>
              </template>
            </carousel>
          </template>
          <template v-else>
            <div class="text-center text-muted">
              <div class="icon-big"><i class="fe fe-package"></i></div>
              <small>Produk anda masih kosong!</small>
            </div>
          </template>
        </div>
      </b-tab>
      <b-tab title="Qris Peserta">
        <div class="d-flex justify-content-center">
          <b-card
            :title="pesertaEvent.profil_usaha.qris[0].account_holder_name "
            :img-src="pesertaEvent.profil_usaha.qris[0].url_qris"
            img-alt="Image"
            img-top
            tag="article"
            style="max-width: 15rem;"
            class="mb-2"
          >
            <!-- class="mb-2" -->
            <b-card-text>
              <h5>{{ pesertaEvent.profil_usaha.qris[0].name_bank }}</h5>
              <h5>Account Number :<b-badge variant="primary">{{ pesertaEvent.profil_usaha.qris[0].account_number }}</b-badge></h5>
            </b-card-text>
          </b-card>
        </div>
      </b-tab>
    </b-tabs>
    <!-- <small class="text-dark">10 Produk Terbaru Peserta Jakpreneur</small> -->

  </b-card>
</template>

<script>
import carousel from 'vue-owl-carousel'

export default {
  name: 'SliderPrdctPeserta',
  components: {
    carousel
  },
  props: {
    profilUsaha: String,
    pesertaEvent: {
      type: Object
    },
  },
  data() {
    return {
      loading: false,
      loadingProduct: false,
      data: null,
      carouselSettings: {
        autoplay: false,
        loop:false,
        nav:false,
        dots:true,
        responsive : {
          0:{
            items:1,
            nav:false,
            dots:true
          },
          321:{
            items:2,
            nav:false,
            dots:true
          },
          600:{
            items:3,
            nav:false,
            dots:true
          },
          1000:{
            items:5,
            nav:false,
            dots:true
          }
        }
      },
      products: [],
    }
  },
  computed: {
    hasGambar() {
      if (this.products.image == null) return false
      return typeof this.products.image !== 'undefined'
    }
  },
  async created() {
    setTimeout(() => {
      this.getResults()
    }, 250);
  },
  methods: {
    async getResults() {
      let url = this.$app.route('admin.event-peserta.produk-usahas', {
        ['record'] : this.profilUsaha
      })
      this.loading = true

      let {data} = await this.$http.get(url)

      this.products = data.data
      this.loading = false
      if (!data.data) {
        alert('Anda belum memiliki QRIS')
        return false
      }

      this.loading = false

    },
    getDefaultImage() {
      return this.$app.app_url + '/images/product-2.png'
    },
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';

.slider-sponsored-products {
  .owl-stage {
    min-width: 10317px;
  }
  .owl-theme {
    padding: 10px;
    padding-bottom: 0;
    &:hover {
      .owl-nav {
        .owl-prev, .owl-next {
          opacity: 1 !important;
        }
      }
    }
    .owl-dots {
      bottom: 8px;

      .owl-dot {
        span {
          transition: all 0.25s ease 0s;
          border-radius: .1rem;
          width: 8px;
          height: 5px;
          margin: 2px;
          background: rgba(202, 202, 202, .5);

          &:hover {
            background: rgba(202, 202, 202, .7);
          }
        }
        &.active {
          span {
            width: 20px;
            background: rgba(202, 202, 202, .8);
          }
        }
      }

      @include for-size(phone-only) {
        .owl-dot {
          span {
            border-radius: .3rem;
            width: 12px;
            height: 8px;
          }

          &.active {
            span {
              width: 26px;
            }
          }
        }
      }
    }

    .owl-stage {
      .owl-item {
        border-radius: .5rem;
        overflow: hidden;
      }
    }

    .owl-nav {
      .owl-prev, .owl-next {
        &:hover {
          background-color: rgba(255, 255, 255, 1) !important;
        }
        width: 35px;
        height: 35px;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        display: block !important;
        border-radius: 50%;
        color:#343a40 !important;
        opacity: 0;
        transition: all 0.25s ease 0s;
        box-shadow: rgba(49, 53, 59, 0.12) 0px 1px 6px 0px;
        padding: 0px !important;
        background-color: rgba(255, 255, 255, .8);
        background-image: url('/assets/jakpreneur/chevron-up.svg') !important;
        background-repeat: no-repeat !important;
        background-position: center center !important;
        background-size: 40px !important;
      }
      .owl-prev {
        left: -10px;
        transform: translateY(-50%) rotate(-90deg);
      }
      .owl-next {
        right: -10px;
        transform: translateY(-50%) rotate(90deg);
      }
      .owl-prev i, .owl-next i {transform : scale(2,5); color: #ccc;}
    }
  }

  @media (max-width: 479px) {
    .slider-sponsored-products {
      min-height: unset !important;
    }
  }
  @media screen and (max-width: 990px) {
    .owl-theme {
      .owl-nav {
        position: absolute;
        top: 35%;
        display: none;
      }
      // .owl-dots {
      //   top: 87%;
      //   left: 50%;
      //   transform: translate(-50%, -50%);
      // }
    }
  }
}
</style>

<style lang="scss" scoped>
@import '@sass/backend/_variables.scss';

.slider-sponsored-products {
  .product {
    padding: .85rem;

    .wrapper {
      overflow: hidden;
      border-radius: $radius;
      box-shadow: $box-shadow-hover-md;
      transition: all 0.25s ease 0s;
      cursor:pointer;
      min-height: 160px;

      &:hover {
        box-shadow: $box-shadow-hover-sm;
        transform: scale(.98);
      }

      .pict-wrap {
        overflow: hidden;
        min-height: 120px;
        .pict {
          object-fit: cover;
          width: 100%;
          height: 120px;
          border-radius: $radius $radius 0 0;
        }
      }

      .detail-wrap {
        padding: .6rem .8rem 0 .8rem;
        .title {
          font-weight: 600;
          font-size: .85rem;
          display: -webkit-box;
          -webkit-line-clamp: 2;
          -webkit-box-orient: vertical;
          overflow: hidden;
          line-height: 1.2;
          // min-height: 34px;
        }
        .price {
          margin-top: .1rem;
          font-size: .75rem;
        }
      }
      .owner {
        width: 100%;
        min-width: 100%;
        margin-top: .3rem;
        color: var(--gray);
        font-size: .65rem;
        .owner-name {
          padding: 0 .6rem .55rem .8rem;
        }
      }
    }
  }
}
</style>
