<template>
  <div>
    <skeleton-loading
      v-if="loadingProduk"
      :loading="loadingProduk"
      :counts="3"
      :width="`${!isMobile ? 400 : 250}`"
      :height="`${!isMobile ? 250 : 320}`"
      :type="`${isMobile ? 'product-loading-mobile' : 'product-loading'}`">
    </skeleton-loading>
    <template v-else>
      <section id="peserta-produks" class="pt-5 peserta-produk-detail">
        <b-container v-if="produk != null">
          <b-row>
            <b-col lg="4">
              <div v-if="hasGambar">
                <ve-loading :active="loadingProduk" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
                <div class="product-photo">
                  <b-img
                    class="main-photo"
                    :style="`min-width:${imageWrap}px;height:${imageWrap}px`"
                    :src="mainImage"
                    @click="imagePreview = !imagePreview"
                  >
                  </b-img>
                  <!-- <span class="verify-status" v-if="produk.published == 1">
                    <i class="fe fe-check"></i> Produk Terverifikasi
                  </span> -->
                </div>
                <div class="list-photo mt-2">
                  <carousel
                    id="list-photo"
                    :autoplay="false"
                    :nav="false"
                    :dots="true"
                    :auto-width="false"
                    :mouse-drag="true"
                    :pull-drag="false"
                    :nav-text="['','']"
                  >
                    <div v-for="(product, key) in produk.photos" :key="key">
                      <!-- {{ key }} -->
                      <img
                        :class="'p-2 rounded thumb-product-'+key"
                        @click="clickImage(product)"
                        :src="product.image_url">

                    </div>
                  </carousel>
                </div>
              </div>
              <div v-else>
                <b-img :src="getDefaultImage()" fluid></b-img>
              </div>
            </b-col>
            <b-col lg="8" class="product mb-4">
              <ve-loading :active="loadingProduk" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
              <div class="product-title mb-3" style="padding-left:.7rem">{{ produk.nama_produk }}</div>
              <div class="price pb-2 mb-2" style="padding-left:.7rem">
                <template v-if="produk.has_diskon">
                  <div class="disc-value">Rp. {{ produk.harga_diskon | separator }}</div>
                  <span class="deals-value">
                    <del class="amount">
                      <span>Rp. </span>{{ produk.harga_asli | separator }}
                    </del>
                    <span class="percent">
                      {{ produk.diskon_persen }} %
                    </span>
                  </span>
                </template>
                <template v-else>
                  Rp. {{ produk.harga_asli | separator }}
                </template>
              </div>
              <div id="desc-product" style="padding-left:.7rem;overflow:hidden;margin-bottom:.1rem;">
                <read-more more-str="Lihat selengkapnya" :text="produk.deskripsi" link="#" less-str="Lihat lebih sedikit" :max-chars="275"></read-more>
              </div>
              <div class="marketing-categories-promo">
                <div class="marketing-categories">
                  <template v-if="produk.categories">
                    <template v-for="(cat, key) in produk.categories">
                      <div
                        class="marketing-categories--item rand-circle"
                        :key="key"
                        :style="`background:${cat.color}`"
                        @click="filterBy(cat.code, 'pemasaran')"
                      >
                        <span>{{ cat.name }}</span>
                      </div>
                    </template>
                  </template>
                  <template v-if="hasProfilUsaha">
                    <div
                      class="marketing-categories--item no-circle d-flex align-items-center"
                      @click="filterBy(profilUsaha.ju_slug_path, 'category')"
                    >
                      <i class="fe fe-tag pr-1"></i> <span>{{ profilUsaha.jenis_usaha }}</span>
                    </div>
                  </template>
                </div>
              </div>
              <seller-info :seller="{profil_usaha:produk.profil_usaha}" :full-detail="fullDetail" :ibnu="{nama_skpd:produk.nama_skpd}"></seller-info>
            </b-col>
          </b-row>
        </b-container>
      </section>
    </template>
    <!-- <b-modal
      v-if="imagePreview"
      v-model="imagePreview"
      id="modal-image-preview"
      hide-footer
      size="lg"
      centered
    >
      <template slot="modal-title">
        {{ produk.nama_produk }}
      </template>
      <div class="image-preview">
        <div class="image-preview--thumbnail">
          <div class="image-frame">
            <div
              class="image-thumbnail"
              :style="`background-image:url('${mainImagePreview}')`"
            >
            </div>
          </div>
        </div>
        <div class="image-preview--etc">
          <template v-for="(item, key) in uniqueImages(getGambarSlide(selectedImage))">
            <div
              class="image-frame"
              :key="key"
            >
              <div
                :class="`image-small ${item == mainImagePreview ? 'active' : ''}`"
                :style="`background-image:url('${item}')`"
                @click="onClickSmallImage(item)"
              ></div>
            </div>
          </template>
        </div>
      </div>
    </b-modal> -->
  </div>
</template>

<script>
import carousel from 'vue-owl-carousel'
export default {
  name: 'SingleProduk',
  components: {
    carousel,
    SellerInfo: () => import('@/frontend/views/SellerInfoV2'),
    skeletonLoading: () => import('@/backend/components/Loading.vue'),
  },
  filters: {
    titleCase(value){
      if (!value) return ''
      value = _.lowerCase(value.toString())
      return _.startCase(value)
    },
  },
  props: {
    id: {
      type: String,
      default: null
    },
    routeKatalog: {
      type: String,
      default: 'api.katalog.show'
    },
    fullDetail: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
      imagePreview: false,
      produk: null,
      recentProduk: null,
      tags: null,
      loadingProduk: false,
      loadingPeserta: false,
      loadingTag: false,
      mainImage: null,
      mainImagePreview: null,
      selectedImage: null,
      profilUsaha: null,
      windowHeight: window.innerHeight,
      imageWrap: 300,
      productHeight: 330,
    }
  },
  computed: {
    hasGambar() {
      if (this.produk == null) return false
      return typeof this.produk.image !== 'undefined'
    },
    hasProfilUsaha() {
      return !this.isEmptyObject(this.profil_usaha) ? true : false
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  watch: {
    produk(n, o) {
      this.calculateHW()
    },
    windowHeight(newHeight, oldHeight) {
      this.calculateHW()
    }
  },
  mounted() {
    this.$nextTick(() => {
      window.addEventListener('resize', this.onResize);
    })
  },
  beforeDestroy() {
    window.removeEventListener('resize', this.onResize);
  },
  created() {
    this.fetchProduk()
  },
  methods: {
    calculateHW() {
      setTimeout( () => {
        this.imageWrap = document.getElementsByClassName('product-photo')[0].clientWidth;
      }, 250)
    },
    onResize() {
      this.windowHeight = window.innerHeight
    },
    formatNumberID(value){
      let first = value.charAt(0)
      if(first == 0) return 62 + value.slice(1)
      return value
    },
    getGambarSlide(image = null) {
      let images = this.produk.photos.map(img => {
        return img.image
      })

      if (image != null) images.unshift(image.image_url)
      return images
    },
    uniqueImages(images) {
      return _.uniq(images)
    },
    onClickSmallImage(image) {
      this.mainImagePreview = image
    },
    getDefaultImage() {
      return this.$app.app_url + '/images/product-2.png'
    },
    async fetchProduk() {
      this.loadingProduk = true
      let { data } = await this.$http
        .get(this.$app.route(this.routeKatalog, { id: this.id }))
        .finally(() => (this.loadingProduk = false))
      this.produk = data.data
      // if(this.produk.poto != null){
      //   console.log(this.produk.poto)
      // }else{
      //   console.log('2')
      // }
      // console.log('data', this.produk.poto)
      this.profilUsaha = this.produk.profil_usaha
      // this.mainImage = this.produk.image
      this.mainImage = this.produk.image
      this.mainImagePreview = this.produk.image
      this.selectedImage = this.produk.image
    },
    clickImage(img) {
      this.selectedImage = img
      this.mainImage = img.image_url
    },
    filterBy(slug, type) {
      return this.$router.push({name: 'peserta', query:{[type]:slug}})
    }
  }
}
</script>

<style lang="scss">
  @import '@sass/backend/_variables.scss';
  $wh: 100%;

  #peserta-produks {
    .main-photo {
      transition: .3s ease-in-out;
      cursor:pointer;
      a {
        width: 100%;
        height: 100%;
        overflow: hidden;
        text-align: center;
        position: relative;
        display: -webkit-box;
        display: -webkit-flex;
        display: -ms-flexbox;
        display: flex;
        border-radius: .5rem;
        align-items: center;
        justify-content: center;

        img {
          object-fit: cover;
          width: 100%;
          height: 100%;
          overflow: hidden;
          text-align: center;
          position: absolute;
          background-size: 200%;
          background-repeat: no-repeat;
          animation: animation-12ap7ro 0.5s ease-in-out;
        }
      }
      &:hover {
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
        background-color: transparent !important;
      }
    }
    .product-photo {
      position: relative;
      overflow: hidden;
      border-radius: .5rem;
      .verify-status {
        width: 59%;
        background: rgba(0, 195, 247, .75);
        position: absolute;
        z-index: 99;
        border-radius: 50px 0 15px 0;
        padding: 2px 5px;
        display:flex;
        justify-content: center;
        right: 0;
        bottom: 0;
        color: #fff;
        font-size: .75rem;
        font-weight: 500;

        @include for-size(phone-only) {
          bottom: 1.3rem;
        }
        @include for-size(tablet-portrait-up) {
          bottom: 1.3rem;
        }

        i {
          font-size: .85rem;
          font-weight: bold;
          align-self: center;
          margin-right: .3rem;
        }
      }
    }
    .sub-title-product{
      font-size: 1.2rem;
      font-weight: 400;
      line-height: 2rem;
    }
    .contact-me {
      .item {
        font-size: .9rem;
        font-weight: 400;
        line-height: 1.6rem;

        .link-url {
          overflow: hidden;
          white-space: nowrap;
          text-overflow: ellipsis;
        }
      }
    }
    .price {
      margin-top: 1rem;
      .deals-value {
        font-weight: 500;
        .amount{
          color:var(--secondary);
          margin-right: 3px;
          font-size: .9rem;
        }

        .percent {
          font-size: .75rem;
          margin: 2px;
          padding: .4rem;
          border-radius: .5rem;
          background-color: rgba(243, 103, 3, .1);
          color: rgba(243, 103, 3, 1);
        }
      }

      .disc-value {
        font-size: 1.5rem;
        margin-bottom: .6rem;
      }
    }

    @media (max-width: 768px) {
      .main-photo {
        width: $wh;
        height: 300px;
        margin-bottom: 1.3rem !important;

        a {
          border-radius: 1rem !important;
        }
      }
      .list-photo {
        display: none;
      }

      .price {
        .deals-value {
          display:block;
          margin-top: .4rem;
        }

        .disc-value {
          display:block;
          margin-left: 0;
          margin-top: .6rem;
          font-size: 1.9rem;
        }
      }
    }

    @media (min-width: 1220px) {
      .main-photo {
        width: $wh;
        min-width: 345px;
        height: 345px;
      }
    }
  }

  .peserta-produk-detail .container{
    max-width: 1140px !important
  }
  .owl-item .rounded {
    height: 110px !important;
    object-fit: cover;
    border-radius: 15px !important;
    cursor: pointer;
    transform: scale(.95,.95);
    transition: .3s ease-in-out;
  }
  .owl-item .rounded:hover {
    transform: scale(1,1);
  }
  .product {
    color: #000;
  }
  .product-title {
    font-size: 1.75rem;
    font-weight: 600;
    line-height: 2rem;
    /* color: #d64595; */
  }
  .icon-orange {
    color: #f46a46 !important;
  }
  .product .price {
    color: #f46a46;
    font-size: 1.2rem;
    font-weight: bold;
  }
  .store-detail {
    font-weight: 600;
  }
  .socmed [class^="sm"] {
    font-weight: 600;
  }
  .product-desc p{
    margin-bottom: 1rem;
  }

  .marketing-categories-promo {
    padding-left: .81rem;
    padding-top: .6rem;
    margin-bottom: .6rem;
    .marketing-categories {
      display: flex;
      margin-bottom: .4rem;
      line-height: .95rem;
      &--item {
        position: relative;
        font-size: 0.95rem;
        color: var(--white);
        border-radius: .4rem;
        margin-right: .6rem;
        padding: .4rem .44rem;
        background: #F76B3A;
        overflow: hidden;
        transition: .3s ease-in-out;

        &:hover {
          cursor: pointer;
          opacity: .8;
        }

        &::before {
          content: '';
          background: rgba($color: #fff, $alpha: .14);
          width: 40px;
          height: 40px;
          position: absolute;
          top: 8px;
          right: -5px;
          border-radius: 25px;
          text-align: center;
        }
        &::after {
          content: '';
          background: rgba($color: #fff, $alpha: .1);
          width: 20px;
          height: 20px;
          position: absolute;
          left: -5px;
          top: -7px;
          border-radius: 25px;
          text-align: center;
        }

        span {
          &::after {
            content: '';
            background: rgba($color: #fff, $alpha: .1);
            width: 50px;
            height: 50px;
            top: -30px;
            right: 0px;
            position: absolute;
            border-radius: 25px;
            text-align: center;
          }
        }

        &.no-circle {
          &::before {
            content: none !important;
          }
          &::after {
            content: none !important;
          }
          span {
            &::after {
              content: none !important;
            }
          }
        }
      }
    }
  }
  #desc-product {
    position: relative;
    #readmore {
      box-shadow: none;
      text-align: center;
      padding: 0;
      font-size: 1rem;
      font-weight: 600;
      line-height: 1.375;
      border-radius: 15px;
      color: $brand-color;
      position: relative;
      text-decoration: none;

      &:hover {
        background: var(--white);
        color: darken($brand-color, 10%) !important;
      }
    }
  }

  #list-photo {
    .owl-stage {
      min-width: 10317px;
    }
    .owl-theme {
      padding: 0px;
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
            border-radius: .2rem;
            width: 10px;
            height: 6px;
            margin: 2px;
            background: rgba(202, 202, 202, .5);

            &:hover {
              background: rgba(202, 202, 202, .7);
            }
          }
          &.active {
            span {
              width: 25px;
              background: rgba(202, 202, 202, .8);
            }
          }

        }
        @include for-size(phone-only) {
          text-align: left;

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
    }

    @media (max-width: 479px) {
      .slider-event-foryou {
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
      }
    }
  }

  #modal-image-preview {
    .modal-dialog {
      .modal-header {
        border-bottom: none;
        .modal-title {
          width: 80%;
          padding-left: .6rem;
          line-height: 1.3;
          margin-bottom: 0;
          &::after {
            border-top: none;
          }
        }
      }
      .image-preview {
        padding: .6rem;
        border-radius: .5rem;
        margin-top: -1.2rem;
        overflow: hidden;
        text-align: center;

        &--thumbnail {
          .image-frame {
            border-radius: .9rem;
            overflow: hidden;
            width:61%;
            margin: auto;
            transition: all .2s ease;

            .image-thumbnail {
              width: 100%;
              padding-top: 100%;
              border-radius: .9rem;
              background-position: 50%;
              background-size: contain;
              background-repeat: no-repeat;
              border: 2px solid var(--white);
              transition: opacity .2s ease;
            }
          }
        }
        &--etc {
          margin-left: -.33rem;
          margin-right: -.33rem;
          margin-top: .4rem;
          display: flex;
          justify-content: center;

          .image-frame {
            border-radius: .6rem;
            overflow: hidden;
            width:4.5rem;
            height:4.5rem;
            padding:.3rem;
            .image-small {
              width: 100%;
              padding-top: 100%;
              border-radius: .6rem;
              background-position: 50%;
              background-size: contain;
              background-repeat: no-repeat;
              border: 2px solid var(--white);
              overflow: hidden;
              transition: opacity .2s ease;

              &.active {
                border: 2px solid $brand-color;
              }
              &:hover {
                cursor: pointer;
                opacity: .78;
              }
            }
          }
        }
      }
    }
  }
</style>
