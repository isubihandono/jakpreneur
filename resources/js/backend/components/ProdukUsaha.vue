<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div id="produk-usaha" class="text-left">
      <div class="produk-group" v-if="!loading || isEmptyObject(kelompokSasaran)">
        <div v-if="hasProduct">
          <div class="text-right">
            <small>
              5 Latest Update Products
            </small>
          </div>
          <VuePerfectScrollbar class="scroll-area" v-once :settings="settings" @ps-scroll-y="scrollHandle">
            <template v-for="(produk, idx) in produks">
              <b-row :key="idx" class="produk-item-group" no-gutters>
                <b-col lg="2" md="2" sm="3">
                  <div class="produk-image" v-if="typeof produk.gambar[0] !== 'undefined'">
                    <b-img :src="produk.gambar[0].thumbnail_url"></b-img>
                  </div>
                </b-col>
                <b-col lg="10" md="10" sm="9" class="mb-2">
                  <div class="produk-desc-group">
                    <div class="float-right"><b-badge class="pl-2 pr-2" variant="info" pill>{{ produk.profil_usaha.nama_usaha }}</b-badge></div>
                    <div class="produk-title">{{ produk.nama_produk }}</div>
                    <div class="produk-price">{{ produk.harga_min | currency }}</div>
                    <div class="produk-desc" v-html="produk.keterangan"></div>
                  </div>
                </b-col>
                <div class="line-divider mt-1"></div>
              </b-row>
            </template>
          </VuePerfectScrollbar>
        </div>
        <div v-else>
          <ErrorMessage
            message="Anda belum memiliki produk usaha"
            :font-size="20"
            image="/assets/jakpreneur/no-product.svg"
            :image-size="225"
          ></ErrorMessage>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import ErrorMessage from '../../components/error/ErrorMessage'

export default {
  name: 'ProdukUsaha',
  components: { VuePerfectScrollbar, ErrorMessage },
  props: {
    kelompokSasaran: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      loading: false,
      produks: [],
      settings: {
        wheelSpeed: 2,
        wheelPropagation: true,
        minScrollbarLength: 20
      }
    }
  },
  computed: {
    hasProduct() {
      if(!this.loading) {
        return this.produks.length > 0
      }

      return false
    },
  },
  created() {
    if(this.kelompokSasaran) {
      this.getProfilUsaha()
    }
  },
  methods: {
    scrollHandle(evt) {
    },
    async getProfilUsaha() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.katalog-usaha.search_all`, {
            'pks': this.kelompokSasaran.slug_path,
            'limit': 5
          })
        )

        // var result=_.chain(data.items).groupBy("profil_usaha_id").map(function(item, index) {
        //   return {
        //     id: Number(index),
        //     nama_usaha: item[0].profil_usaha.nama_usaha,
        //     produks: item
        //   }
        // }).value();
        // let group = _.groupBy(data.items, 'profil_usaha_id');

        let sorted = _.orderBy(data.items, ['updated_at'], ['desc']);
        this.produks = sorted
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
  }

}
</script>

<style lang="scss">
  #produk-usaha {
    .scroll-area {
      position: relative;
      margin: auto;
      width: 98%;
      height: 15.5rem;
    }

    color: #000;
    max-height: 15.5rem;
    overflow: hidden;

    .owl-carousel {
      .owl-nav {
        .owl-prev, .owl-next {
          position:absolute;
        }

        .owl-prev {
          left:-5px;
          top: 100px;
        }

        .owl-next {
          right:-5px;
          top:100px;
        }
      }
    }

    .produk-group {
      .produk-item-group {
        padding: 1rem 0;
        max-height: 122px;
        overflow: hidden;
        transition: all .2s ease;

        &:hover {
          transform: scale(.98, .98);
        }
        .produk-image {
          overflow: hidden;
          border-radius: .5rem;
          width: 85px;
          object-fit: cover;

          img {
            height: 85px;
          }
        }
        .produk-desc-group {
          .produk-title {
            font-weight: 600;
          }

          .produk-desc {
            p {
              font-size: .85rem;
              margin: 0;
              margin-top: .15rem;
              display: -webkit-box;
              -webkit-line-clamp: 2;
              -webkit-box-orient: vertical;
              overflow: hidden;
            }
          }
        }
      }
    }
  }
</style>
