<template>
  <b-card id="katalog-on-admin">
    <h4>Katalog</h4>
    <category-filter
      ref="catFilter"
      @search="onSearch"
      @category="onSelectCategory"
      @allcategories="getAllCategories"
      @onSearchText="onSearch"
      @firstLoad="onFirstLoad"
      :search-keyword="searchKeyword"
      search-position="top"
      :no-label="false"
    ></category-filter>
    <product
      ref="product"
      :product-column="3"
      route-detail-product="_katalog_produk_show"
      :search-keyword="searchKeyword"
      :selected-kategori="selectCategory"
      :all-categories="allCategories"
      @onSearchText="onSearch"
      @sort="onSort"
    ></product>
  </b-card>
</template>

<script>
export default {
  name: "Katalog",
  components: {
    CategoryFilter: () =>
      import(/* webpackChunkName: "admin-katalog" */ '@/frontend/components/CategoryFilter'),
    Product: () =>
      import(/* webpackChunkName: "admin-katalog" */ '@/frontend/components/Product'),
  },
  data() {
    return {
      searchKeyword: null,
      sortBy: null,
      selectCategory: null,
      allCategories: null,
    }
  },
  methods: {
    onSearch(keyword) {
      this.searchKeyword = keyword
      this.$refs.product.searchKatalog()
    },
    onSort(item) {
      this.$refs.catFilter.sortBy(item)
    },
    getAllCategories(items) {
      this.allCategories = items
    },
    onSelectCategory(keyword) {
      this.selectCategory = keyword.selected
      this.$refs.product.selectCategory()
    },
    onFirstLoad() {
      this.$refs.product.selectCategory()
    }
  }
}
</script>

<style lang="scss">
#katalog-on-admin {
  .container-product {
    width: 100% !important;
    padding: 0;
    .product {
      &.showing-3 {
       .product-wrap {
         .image-wrap {
           .verify-status {
             width: 65%;
             font-size: .65rem;
             padding: .2rem .3rem;
           }
         }
         .product-title-wrap {
           .product-title {
             font-size: .88rem;
           }
           .price-group {
             .product-disc {
               font-size: 0.6rem;
             }
             .product-disc {
               font-size: 0.65rem;
             }
             .product-harga {
               font-size: 0.88rem;
             }
           }
           .marketing-categories {
             &--item {
               font-size: .6rem;
               padding: 0.18rem .32rem;
             }
           }
         }
         .location  {
           font-size: .76rem;
         }
       }
      }
    }
  }

  .search-container {
    &:before {
      color: lightgray;
      font-family: 'feather' !important;
      font-size: 1.2rem;
      content: "\E9BF";
      position: absolute;
      top: calc(1em + 0.45rem + -15px);
      left: 25px;
      z-index: 1;
    }
    .search-input {
      line-height: 18px !important;
      position: relative;
      padding: 1.22rem 1.3rem 1.3rem 2.5rem;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px !important;
      border: 1px solid rgb(255, 231, 233) !important;
      border-radius: .6rem;
      &:focus {
        border: 1px solid rgb(255, 255, 255) !important;
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1) !important;
      }
      &::placeholder {
        font-size: .84rem;
      }
    }
  }

  #page-content-catalog {
    .head-of-list-product {
      .selected-filter {
        font-size: .7rem;
      }
    }
  }

  #section-kategori {
    .categories {
      width: 100%;
      padding-left: .1rem;
      padding-right: .1rem;
      .category {
        min-width: 15.44%;
        max-width: 15.44%;
        min-height: 55px;
        max-height: 55px;
        border-radius: .5rem;

        .label {
          font-size: .68rem;
          font-weight: 400;
          margin-top: .35rem;
          @include for-size(tablet-portrait-up) {
            margin-top: 0rem;
          }
          @include for-size(phone-only) {
            margin-top: 0rem;
            line-height: 1.1;
            font-size: .6rem;
          }
        }

        @include for-size(phone-only) {
          max-width: 20%;
          margin: .3rem;
          padding: .65rem
        }
      }
      @include for-size(phone-only) {}
    }
  }
}
</style>
