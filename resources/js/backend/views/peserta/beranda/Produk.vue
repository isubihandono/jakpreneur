<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <div id="produk-usaha" class="text-left mt-3">
      <div
        class="produk-group"
        v-if="!loading || isEmptyObject(kelompokSasaran)"
      >
        <div v-if="hasProduct">
          <VuePerfectScrollbar
            class="scroll-area"
            v-once
            :settings="settings"
            @ps-scroll-y="scrollHandle"
          >
            <b-row class="produk-item-group" no-gutters>
              <template v-for="(produk, idx) in produks">
                <b-col :key="idx" lg="6" md="6" sm="12">
                  <div class="produk-wrap">
                    <b-row no-gutters class="produk-item">
                      <b-col lg="3">
                        <div class="produk-image">
                          <b-img
                            :src="
                              produk.foto.length &&
                                typeof produk.foto !== undefined
                                ? produk.foto.thumbnail_url
                                : '/images/placeholder-box.png'
                            "
                          >
                          </b-img>
                        </div>
                      </b-col>
                      <b-col lg="8">
                        <div class="produk-desc-group">
                          <div class="produk-title">
                            {{ produk.nama_produk }}
                          </div>
                          <div class="produk-price">
                            {{ produk.harga_asli | currency }}
                          </div>
                          <div
                            class="produk-desc"
                            v-html="produk.deskripsi"
                          ></div>
                        </div>
                      </b-col>
                      <b-col lg="12">
                        <div v-if="produk" class="produk-toko mt-2 text-right">
                          <b-badge class="text-capitalize" variant="info" pill>
                            <i class="fe fe-shopping-bag mr-1"></i>
                            {{ produk.nama_lengkap_perusahaan }}
                          </b-badge>
                        </div>
                      </b-col>
                    </b-row>
                  </div>
                </b-col>
              </template>
            </b-row>
          </VuePerfectScrollbar>
        </div>
        <div v-else>
          <ErrorMessage
            message="Anda belum memiliki produk usaha"
            :font-size="18"
            image="/assets/jakpreneur/no-product.svg"
            :image-size="225"
          ></ErrorMessage>
        </div>
        <!-- <div>
          <ErrorMessage
            message="Masih dalam perbaikan"
            :font-size="18"
            image="/assets/jakpreneur/no-product.svg"
            :image-size="225"
          ></ErrorMessage>

        </div> -->
      </div>
    </div>
    <div v-if="false" class="text-center mt-6">
      <b-button
        size="sm"
        class="mt-1 btn-pill btn-light btn-rounded-color"
        @click.stop="reloadAll"
      >
        <i class="fe fe-plus"></i> Tambah Produk
      </b-button>
    </div>
  </div>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import ErrorMessage from '../../../../components/error/ErrorMessage'
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')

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
      // loading: false,
      // produks: [],
      settings: {
        wheelSpeed: 2,
        wheelPropagation: true,
        minScrollbarLength: 20,
        suppressScrollX: true
      }
    }
  },
  computed: {
    ...pesertaStore.mapState({
      loading: 'loadingProdukUsaha',
      produks: 'produkUsaha'
    }),
    hasProduct() {
      // return this.produks
      if (this.produks.length > 0) {
        return true
      } else {
        return false
      }
      //return false
    }
  },
  created() {
    if (_.isEmpty(this.produks))
      this.getProdukUsaha({
        pks: this.kelompokSasaran.slug_path,
        limit: 8
      })
  },
  methods: {
    ...pesertaStore.mapActions({
      getProdukUsaha: 'queryProdukUsaha'
    }),
    scrollHandle(evt) {}
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_variables.scss';

#produk-usaha {
  .scroll-area {
    position: relative;
    margin: auto;
    width: 98%;
    height: 22rem;
  }

  color: #000;
  max-height: 25rem;
  overflow: hidden;

  .owl-carousel {
    .owl-nav {
      .owl-prev,
      .owl-next {
        position: absolute;
      }

      .owl-prev {
        left: -5px;
        top: 100px;
      }

      .owl-next {
        right: -5px;
        top: 100px;
      }
    }
  }

  .produk-group {
    .produk-item-group {
      padding: 0.7rem 0;
      // max-height: 122px;
      overflow: hidden;
      transition: all 0.2s ease;

      // &:hover {
      //   transform: scale(0.98, 0.98);
      // }

      .produk-wrap {
        margin: 0.65rem;
        .produk-item {
          padding: 0.9rem;
          border-radius: $radius;
          box-shadow: $box-shadow-hover-md;

          .produk-toko {
            .badge {
              padding: 6px;
              font-size: 0.6rem;
            }
          }
          .produk-image {
            overflow: hidden;
            border-radius: 0.5rem;
            width: 95px;

            img {
              width: 100%;
              height: 95px;
              object-fit: cover;
            }
          }
          .produk-desc-group {
            margin-left: 1rem;
            .produk-title {
              font-size: 0.95rem;
              font-weight: 600;
            }

            .produk-desc {
              font-size: 0.65rem;
              margin: 0;
              margin-top: 0.25rem;
              display: -webkit-box;
              -webkit-line-clamp: 2;
              -webkit-box-orient: vertical;
              overflow: hidden;
              color: #9aa0ac;
              p {
                font-size: 0.75rem;
                margin: 0;
                margin-top: 0.25rem;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                color: #9aa0ac;
              }
            }
          }
        }
      }
    }
  }
}
</style>
