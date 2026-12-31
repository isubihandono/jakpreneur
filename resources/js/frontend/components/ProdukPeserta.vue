<template>
  <div id="f-produk-peserta" class="container">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row class="product" v-if="product.length > 0">
      <b-col lg="3" md="6" sm="6" class="product-item p-3" v-for="(item,index) in product" :key="index">
        <div class="product-wrap m-1">
          <div class="image-wrap">
            <b-img :src="getImageUrl(item)" class="product-image image-cover"></b-img>
          </div>
          <div class="product-title-wrap p-3">
            <div
              class="product-title"
            >
              {{ item.nama_produk }}
            </div>
            <!-- <div class="line-divider"></div> -->
            <div class="product-price mt-2">Rp. {{ item.harga_min | separator }}</div>
          </div>
        </div>
      </b-col>
      <b-col>
        <div class="float-right mr-3">
          <b-link :to="{name: 'peserta'}">
            <h6 class="text-success">Lihat Semua</h6>
          </b-link>
        </div>
      </b-col>
    </b-row>
    <div v-else class="p-4 mt-4 mb-4">
      <ErrorMessage
        message="Data Produk Kosong"
        :font-size="20"
        text-custom-style="font-weight-600"
        image="/assets/jakpreneur/no-product.svg"
        :image-size="245"
      ></ErrorMessage>
    </div>
  </div>
</template>

<script>
import ErrorMessage from '../../components/error/ErrorMessage'

export default {
  name: 'ProdukPeserta',
  components: {
    ErrorMessage
  },
  data() {
    return {
      loading: false,
      product: []
    }
  },
  created() {
    this.getResults()
  },
  methods: {
    getDefaultImage() {
      return this.$app.app_url + '/images/product-2.png'
    },
    getImageUrl(itm) {
      return typeof itm.gambar[0] !== 'undefined'
        ? itm.gambar[0].image_url
        : this.getDefaultImage()
    },
    async getResults() {
      this.loading = true
      let apiUrl = this.$app.route('api.katalog.index')
      let { data } = await this.$http
        .get(apiUrl, {
          params: {
            limit: 8,
            sort: 'newest',
          }
        })
        .finally(() => (this.loading = false))

      this.product = data.data
    },
  }
}
</script>

<style lang="scss">
  $font-size: 14px;
  $line-height: 1.55;
  $lines-to-show: 1;

  #f-produk-peserta {
    .product {
      padding: 1.5rem 5rem;
      cursor: pointer;

      .product-wrap {
        border-radius: 1rem;
        overflow: hidden;
        min-height: 22rem;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        transform: scale(.95, .95);
        &::after {
          content: "";
          border-radius: 5px;
          position: absolute;
          z-index: -1;
          top: 0;
          left: 0;
          opacity: 0;
          transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        &:hover {
          transform: scale(.99, .99);
          box-shadow: 0 5px 13px rgba(0,0,0,0.2);

          .image-wrap{
            .product-image {
              opacity: .9;
            }
          }
          &::after{
            opacity: 1;
          }
        }
        .image-wrap{
          height: 16rem!important;
          justify-content: center;
          align-items: center;
          display:flex;
          .product-image {
            width: 100%;
            height: 16rem;
            &.image-cover {
              object-fit: cover;
              object-position: center;
            }
          }
        }
        .product-title-wrap {
          padding: .35rem;
          .product-title {
            font-weight: 600;
            color: #062835;
            display: block; /* Fallback for non-webkit */
            display: -webkit-box;
            max-width: 400px;
            height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
            margin: 0 auto;
            font-size: 1.2rem;
            line-height: $line-height;
            -webkit-line-clamp: $lines-to-show;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: capitalize;
          }
          .product-price {
            font-size: 1.08rem;
            font-weight: 600;
            color: #f46a46;
          }
        }
        .btn {
          &.details {
            border-radius: 0;
            border: none;
            &:hover, &:focus, &:active {
              background-color: rgb(243, 103, 3);
              outline: none;
              box-shadow: none;
            }
          }
        }
      }
    }
  }
</style>
