<template>
  <b-card id="katalog-detail-on-admin">
    <h4>Detail Katalog</h4>
    <product-show
      :id="id"
      route-katalog="admin.katalog-usaha.show"
      :full-detail="true"
    ></product-show>
  </b-card>
</template>

<script>
export default {
  name: "KatalogShow",
  components: {
    ProductShow: () =>
      import(/* webpackChunkName: "admin-katalog" */ '@/frontend/views/PesertaProdukShow'),
  },
  props: ['id'],
  data() {
    return {

    }
  }
}
</script>

<style lang="scss">
#katalog-detail-on-admin {
  .peserta-produk-detail {
    padding-top: .6rem !important;
    .container {
      padding: 0;
      .product  {
        color: #424950;
        #info-seller-product {
          .tab-content {
            .tab-pane {
              padding-top: 0;
              margin-top: -5px;

              .info-usaha {
                &--address, &--izin {
                  font-weight: 400;
                }
                .contact-me {
                  margin-top: 1.3rem;
                  .item {
                    .label {
                      font-size: .72rem;
                    }
                    .link-url {
                      font-size: .72rem;
                    }
                  }
                }
              }
            }
          }
        }
        #desc-product {
          #readmore {
            font-size: .8rem;
          }
        }
        .marketing-categories-promo {
          .marketing-categories {
            &--item {
              font-size: .75rem;
            }
          }
        }
      }
    }
  }
}
</style>
