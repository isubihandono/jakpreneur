<template>
  <div>
    <section id="page-content-catalog">
      <div class="container container-product">
        <div class="head-of-list-product">
          <div class="mt-2" v-if="!isEmptyObject(selectedFilter)">
            <div class="position-relative d-inline">
              <template v-for="(cat, key) in selectedFilter">
                <span :key="key" class="selected-filter p-1 pl-3 pr-3">
                  {{ cat.name | titleCase }}
                  <i
                    class="fe fe-x"
                    style="cursor:pointer;"
                    @click="removeFilter(false, cat.tag)"
                  >
                  </i>
                </span>
              </template>
              <small v-if="!isEmptyObject(selectedFilter)" @click="removeFilter(true)" class="remove-allfilter jakpreneur-color pl-1 pr-1">Hapus Semua Filter</small>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center flex-row flex-md-row-reverse mb-2 infos">
            <div class="d-flex align-items-center justify-content-between sort-order">
              <div class="font-weight-600 pr-2 sub-title">Urutkan</div>
              <b-dropdown
                id="dropdown-left"
                :text="selectedOrder.nama"
                variant="light"
                class="m-2 dropdown-order"
              >
                <template v-for="(order, index) in orderOptions">
                  <b-dropdown-item :key="index" @click="sortOrder(order)">{{ order.nama }}</b-dropdown-item>
                </template>
              </b-dropdown>
            </div>
            <div class="show-msg">Menampilkan {{ from }} - {{ to }} produk dari total {{ totalPage }}</div>
          </div>
        </div>

        <template v-if="loading">
          <template v-if="!isMobile">
            <skeleton-loading
              v-if="loading"
              :loading="loading"
              width="390"
              height="240"
              :type="`grid-${productColumn == 3 ? 4 : 6}`">
            </skeleton-loading>
          </template>
          <template v-else>
            <skeleton-loading
              v-if="loading"
              :loading="loading"
              width="390"
              height="410"
              :type="`grid-2`">
            </skeleton-loading>
          </template>
        </template>
        <template v-else>
          <b-row :class="`product showing-${productColumn}`" v-if="produk.length > 0" no-gutters>
            <div :class="`col-6 col-md-4 col-lg-${productColumn} product-item ripple`" v-for="(item,index) in produk" :key="index">
              <div class="product-wrap m-1" @click="detailProduct(item.slug_path)" :style="`min-height:${productHeight}px`">
                <div class="image-wrap" :style="`min-width:${imageWrap}px;height:${imageWrap}px`">
                  <!-- <span class="verify-status" v-if="item.published == 1">
                    <i class="fe fe-check"></i> Produk Terverifikasi
                  </span> -->
                  <b-img :src="item.poto.image_url_large" class="product-image image-cover"></b-img>
                  <!-- <b-img :src="item.image" class="product-image image-cover"></b-img> -->
                </div>
                <div class="product-title-wrap">
                  <div class="marketing-categories">
                    <template v-if="item.categories">
                      <template v-for="(cat, key) in item.categories">
                        <div class="marketing-categories--item rand-circle" :key="key" :style="`background:${cat.color}`">
                          <span>{{ cat.name }}</span>
                        </div>
                      </template>
                    </template>
                  </div>
                  <div
                    class="product-title"
                  >
                    {{ item.nama_produk }}
                  </div>
                  <div class="d-flex price-group align-items-center mt-1">
                    <div class="product-disc flex-fill" v-if="item.is_diskon">
                      <div class="disc">
                        Rp. {{ item.harga_min | separator }}
                      </div>
                      <div class="disc-percent" v-if="item.is_diskon">{{ item.diskon }} %</div>
                    </div>
                    <div :class="`product-harga flex-fill${item.is_diskon ? ' text-right' : ''}`">
                      Rp. {{ item.is_diskon ? item.harga_diskon : item.harga_min | separator }}
                    </div>
                  </div>
                </div>
                <div class="location pl-2 pr-2 pb-2 mt-0 text-muted" v-if="item.detail_toko">
                  <i class="fe fe-map-pin pr-1"></i>
                  {{ item.detail_toko.kabupaten | titleCase }}
                </div>
              </div>
            </div>
          </b-row>
          <div v-else class="text-center">
            <div class="m-3 p-3" v-if="!loading">
              <b-img src="/assets/jakpreneur/no-product.svg" width="240" alt="No Data"></b-img>
              <div class="h3 mt-3 mb-1 font-weight-normal">Mohon Maaf</div>
              <div class="h4 mt-0 font-weight-normal">Produk / Usaha yang anda cari tidak ditemukan.</div>
            </div>
            <div else>
              <div class="p-4 m-4"></div>
            </div>
          </div>
          <div class="m-t-10 center" id="pagination-peserta" v-if="totalPage > 1 && !loading">
            <b-pagination
              :total-rows="totalPage"
              :per-page="itemsPerPage"
              v-model="currentPage"
              class="justify-content-end"
              @input="searchKatalog"
            ></b-pagination>
          </div>
        </template>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'Product',
  components: {
    skeletonLoading: () => import('@/backend/components/Loading.vue'),
  },
  filters: {
    titleCase(value){
      if (!value) return ''
      value = _.lowerCase(value.toString())
      return _.startCase(value)
    }
  },
  props: {
    routeKatalog: {
      type: String,
      default: null,
    },
    routeDetailProduct: {
      type: String,
      default: 'pesertaProdukShow'
    },
    hasSkpd: {
      type: Boolean,
      default: false,
    },
    searchKeyword: {
      type: String,
      default: ''
    },
    allCategories: {
      type: Object,
      default: () => {}
    },
    selectedKategori: {
      type: [ String, Number ],
    },
    kategoriOption: {
      type: Array,
    },
    selectedUsaha: {
      type: String,
      default: null
    },
    productColumn: {
      type: Number,
      default: 3
    },
  },
  data() {
    return {
      totalPage: 100000, //ini biar refresh tetap ke posisi total page
      currentPage: 1,
      itemsPerPage: 12,
      from: 1,
      to: 1,
      produk: '',
      loading: false,
      selectedOrder: { value: 'newest', nama: 'Terbaru' },
      selectedCategory: undefined,
      selectedSkpd: undefined,
      selectedUsahaOnline: undefined,
      selectedPemasaran: undefined,
      selectedWilayah: undefined,
      slugSkpd: null,
      categoryPilihan: [],
      orderOptions: [
        { value: 'newest', nama: 'Terbaru' },
        { value: 'low_price', nama: 'Termurah' },
        { value: 'high_price', nama: 'Termahal' },
        // { value: 'verified', nama: 'Terverifikasi' },
      ],
      selectedFilter: null,
      windowHeight: window.innerHeight,
      imageWrap: 200,
      productHeight: 230,
    }
  },
  computed: {
    searchText: {
      get: function() {
        return this.searchKeyword
      },
      set: function(val) {
        this.$emit('onSearchText', val)
      }
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  watch: {
    allCategories(n, o) {
      this.splitCategory()
    },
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
    this.getParameters()
    this.getResults()
    this.splitCategory()
  },
  methods: {
    calculateHW() {
      setTimeout( () => {
        this.imageWrap = document.getElementsByClassName('product-wrap')[0].clientWidth;
        this.productHeight = this.imageWrap*1.64;
      }, 250)
    },
    onResize() {
      this.windowHeight = window.innerHeight
    },
    getParameters() {
      this.selectedCategory =  window.history.state && ('category' in window.history.state) ? window.history.state.category : undefined
      this.selectedSkpd =  window.history.state && ('skpd' in window.history.state) ? window.history.state.skpd : undefined
      this.selectedUsahaOnline = window.history.state && ('usahaonline' in window.history.state) ? window.history.state.usahaonline : undefined
      this.selectedPemasaran = window.history.state && ('pemasaran' in window.history.state) ? window.history.state.pemasaran : undefined
      this.selectedWilayah = window.history.state && ('wilayah' in window.history.state) ? window.history.state.wilayah : undefined
      this.searchText =  window.history.state && ('q' in window.history.state) ? window.history.state.q : undefined
    },
    async getResults() {
      this.loading = true

      let apiUrl = ''
      if(this.hasSkpd) {
        apiUrl = this.$app.route('api.katalog.skpd', {skpd:this.skpd})
      }
      else {
        apiUrl = this.$app.route('api.katalog.index')
      }

      let { data } = await this.$http.get(apiUrl,
      {
        params: {
          limit: this.itemsPerPage,
          page: this.currentPage,
          q: this.searchText,
          sort: this.selectedOrder.value,
          category: this.selectedCategory,
          skpd: this.selectedSkpd,
          usahaonline: this.selectedUsahaOnline,
          pemasaran: this.selectedPemasaran,
          wilayah: this.selectedWilayah,
          usaha: this.selectedUsaha,
        }
      })
      .finally(() => (this.loading = false))

      this.produk = data.data
      this.currentPage = data.meta.current_page
      this.totalPage = data.meta.total
      this.from = data.meta.from
      this.to = data.meta.to
      this.splitCategory()
    },
    sortOrder(selected) {
      this.selectedOrder = selected
      this.searchKatalog()
      this.$emit('sort',{category:'sort',selected:selected.value})
    },
    searchKatalog() {
      this.onSearchPesertaKatalog()
    },
    onSearchPesertaKatalog: _.debounce(function (e) {
      this.getResults()
    }, 500),
    getImageUrl(itm) {
      return typeof itm.gambar[0] !== 'undefined'
        ? itm.gambar[0].image_url
        : this.getDefaultImage()
    },
    getDefaultImage() {
      return this.$app.app_url + '/images/product-2.png'
    },
    getNameCategory(category) {
      return _.filter(this.kategoriOption, ['id', category]).pop().nama
    },
    selectCategory() {
      this.getParameters()
      this.searchKatalog()
    },
    linkPage(page = 1) {
      return {
        path: '/peserta/' + page
      }
    },
    detailProduct(item) {
      return this.$router.push({name: this.routeDetailProduct, params:{id: item}})
    },
    removeFilter(all,item=null) {
      let param = _.omit(window.history.state, 'key')

      let filtered = !all ? _.omit(param, item) : null
      let result = !_.isEmpty(filtered) ? Object.entries(filtered).map(([key, val]) => `${key}=${val}`).join('&') : ''
      window.history.replaceState(filtered, '', "?"+result)
      if(item == 'skpd') {
        this.$emit('clearSkpd')
      }
      this.selectCategory()
    },
    splitCategory() {
      let vm = this
      let param = _.omit(window.history.state, 'key')
      if(!_.isEmpty(vm.allCategories)) {
        let sliced = _.map(param, function(val, key) {
          var filter = null
          if(key == 'sort') {
            filter = _.filter(vm.orderOptions, { value: val }).pop()
          }
          else {
            filter = _.filter(vm.allCategories[key], { slug_path: val }).pop()
          }
          let name = !_.isEmpty(filter) ? filter.nama : key
          let item = {name:name, value:val, tag:key}
          return item
        })
        this.selectedFilter = !_.isEmpty(sliced) ? _.omitBy(sliced, {'tag':'q'}) : null;
      }
    },
  }
}
</script>

<style lang="scss">
$font-size: .98rem;
$line-height: 1.25;
$lines-to-show: 2;

#pagination-peserta {
  .page-item {
    .page-link {
      margin:1.5px;
      border-radius: 5px !important;
      border: none !important;
      padding: 0.8rem 1.05rem;
      color: #F76B3A !important;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px 0px;

      @include for-size(phone-only) {
        color: rgb(29, 216, 163) !important;
      }
    }
    &.active {
      .page-link {
        padding: 0.8rem 1.05rem;
        border-radius: 8px !important;
        color: #fff !important;
        background-color: #F76B3A !important;
        @include for-size(phone-only) {
          background-color: rgb(29, 216, 163) !important;
        }
      }
    }
    &.disabled {
      .page-link {
        color: rgb(182, 182, 182) !important;
      }
    }
  }
}

#page-content-catalog{
  .container-product {
    width: 75%;
  }
  .product {
    padding-top: 0;
    cursor: pointer;
    margin-left: -5px;
    margin-right: -5px;
    @include for-size(phone-only) {
      padding: .3rem 0;
      margin-bottom: 1.5rem;
    }

    .product-item {
      transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
      .product-wrap {
        display: flex;
        flex-wrap: wrap;
        flex-direction: column;
        border-radius: .7rem;
        overflow: hidden;
        max-height: 26.55rem;
        min-height: 26.55rem;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        transform: scale(.95, .95);

        @include for-size(phone-only) {
          max-height: 21.98rem;
          min-height: 21.98rem;
        }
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
          .image-wrap{
            .product-image {
              opacity: .85;
            }
          }
          &::after{
            opacity: 1;
          }
        }
        .image-wrap{
          height: 16.732rem;
          justify-content: center;
          display:flex;
          overflow: hidden;
          position: relative;
          @include for-size(phone-only) {
            height: 12.385rem;
          }
          .product-image {
            width: 100%;
            // height: 16rem;
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            &.image-cover {
              object-fit: cover;
              object-position: top center;
            }
          }

          .verify-status {
            width: 59%;
            background: rgba(0, 195, 247, .75);
            position: absolute;
            z-index: 99;
            border-radius: 50px 0 0 0;
            padding: .05rem .3rem;
            display:flex;
            justify-content: center;
            right: 0;
            bottom: 0;
            color: #fff;
            font-size: .75rem;
            font-weight: 500;

            i {
              font-size: .85rem;
              font-weight: bold;
              align-self: center;
              margin-right: .3rem;
            }
          }
        }
        .product-title-wrap {
          padding: .6rem;
          padding-top: .7rem;
          padding-bottom: 0;
          flex-grow: 1;
          .product-title {
            font-weight: 600;
            color: rgba(0, 0, 0, 0.7);
            display: block; /* Fallback for non-webkit */
            display: -webkit-box;
            max-width: 400px;
            max-height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
            margin: 0 auto;
            font-size: $font-size;
            line-height: $line-height;
            -webkit-line-clamp: $lines-to-show;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: capitalize;
            @include for-size(phone-only) {
              $font-size: 1.1rem;
              max-height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
              font-size: $font-size;
            }
          }
          .price-group {
            display: -webkit-box;
            max-width: 400px;
            height: $font-size*1.3*1.5; /* Fallback for non-webkit */
            margin: 0 auto;
            font-size: $font-size;
            line-height: 1.3;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            text-transform: capitalize;
            padding-top: 0;

            @include for-size(phone-only) {
              flex-wrap: wrap;
              height: $font-size*1.8*2; /* Fallback for non-webkit */
              position: relative;
            }
            .product-disc {
              font-size: .7rem;
              font-weight: 600;
              color: rgba(0, 0, 0, 0.4);
              display: inline-block;
              .disc-percent {
                display: inline-block;
                font-size: .75rem;
                margin: 1px;
                padding: .27rem;
                border-radius: .5rem;
                background-color: rgba(243, 103, 3, .1);
                color: rgba(243, 103, 3, 1);
                @include for-size(phone-only) {
                  // position: absolute;
                  // top: 0;
                  // right: 0;
                }
              }
              .disc {
                display: inline-block;
                padding-right: .1rem;
                text-decoration: line-through;
                font-weight: normal;
              }
            }
            .product-harga {
              font-size: 1.05rem;
              font-weight: 600;
              color: #f46a46;
              @include for-size(phone-only) {
                font-size: 1.2rem;
                color: rgb(29, 216, 163);
                text-align: left !important;
              }
            }
          }
          .marketing-categories {
            display: flex;
            margin-bottom: .4rem;
            line-height: .95rem;
            @include for-size(phone-only) {
              margin-bottom: .2rem;
            }
            &--item {
              position: relative;
              font-size: 0.75rem;
              color: var(--white);
              border-radius: .4rem;
              margin-right: .3rem;
              padding: .3rem .34rem;
              background: #F76B3A;
              overflow: hidden;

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
            }
          }
        }
        .location {
          font-size: 0.9rem;
          align-items: flex-end;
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

    &.showing-2 {
      .product-item {
        .product-wrap {
          max-height: 22.55rem;
          min-height: 22.55rem;
          .image-wrap {
            height: 13.716rem;
            .verify-status {
              width: auto;
              padding: .05rem .7rem;
            }
          }
        }
      }
    }
  }

  .clear-filter {
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    position: absolute;
    top: 3px;
    right: -30px;
    &:hover {
      color: #f46a46;
    }
  }
  max-width: 1440px !important;
  margin: 0 auto;
  padding-top: 0;
  .card {
    border: none;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    border-radius: .8rem !important;
    .card-body {
      padding: 0;
      .img-wrapper {
        width: 20rem;
        height: 20rem;
        overflow: hidden;
        border-radius: .7rem;

        img {
          width: 100%;
          min-height: 20rem;
          object-fit: cover;
        }
      }
    }
    .card-text {
      color: #000;
      margin-bottom: 0;
      font-size: .95rem !important;
      line-height:1.3rem;
    }
    .nama-produk {
      font-size: 1.4rem;
      font-weight: bold;
      white-space: nowrap;
      padding-bottom: 7px;
      border-bottom: 1px solid #8BC152;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-top: .9rem;
    }
    .harga-jual {
      font-weight: 600;
    }
    .btn-detail {
      background-color: #F76B3A !important;
      border:none !important;
      font-size: 1rem;
      box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
      margin-top: .6rem;
      margin-bottom: 1.3rem;
    }
  }
}

@media (max-width: 768px) {
  #page-content-catalog {
    .infos {
      flex-wrap: wrap;

      .show-msg {
        color: var(--secondary);
        padding: .55rem 0;
        @include for-size(phone-only) {
          font-size: .85rem;
          padding: .45rem 0 0 0;
        }
      }
      .sort-order {
        @include for-size(phone-only) {
          font-size: .9rem;
          width: 100%;

          .dropdown-order {
            margin: .5rem 0 .5rem .8rem !important;
            button {
              padding: .3rem .6rem !important;
              font-size: .9rem;
            }
          }
        }

        .dropdown-order {
          @include for-size(phone-only) {
            width: 100%;

            button {
              margin-bottom: 0;
            }
          }
        }
      }
    }
  }
  .katalog-peserta {
    .skpd {
      .skpd-title {
        font-size: 1.3rem !important;
      }
    }

    #filter {
      .search-container {
        margin-top: 1rem;
        padding: 0 20px !important;
      }
    }

    .product {
      .product-wrap {
        max-height: 22rem !important;
        min-height: 22rem !important;

        .image-wrap {
          height: 13rem !important;
          .product-image {
            height: 13rem !important;
          }
        }

        .product-title-wrap {
          padding: .6rem .8rem !important;
          .price-group {
            flex-wrap: wrap;
            height: unset !important;
          }
          .product-harga {
            padding-top: 5px;
          }
        }
      }
    }
  }
}
@media (min-width: 769px) and (max-width: 869px) {
  #page-content-catalog {
    .infos {
      flex-wrap: wrap;
    }
  }
}
@media (min-width: 870px) {
}

.selected-category, .title-section {
  font-size: 1.4rem;
  font-weight: 600;
  @include for-size(phone-only) {
    padding-left: 0 !important;
    font-size: 1.1rem !important;
    font-weight: 600;
  }
}

.head-of-list-product {
  border-radius: .8rem !important;
}

.selected-filter {
  display: inline-flex;
  align-items: center;
  border-radius: .6rem !important;
  border: 1px solid rgba(86,86,86, .2) !important;
  background: #fff;
  margin-right: .8rem;
  font-size: .88rem;
  font-weight: 500;
  i {
    position: relative;
    left: 5px;
    font-size: .9rem;
    color: #fff;
    background: #8B8F96;
    border-radius: 50%;
    padding: .15rem;
  }
}
.remove-allfilter {
  cursor: pointer;
  font-weight: 600;
}

.katalog-peserta-frntend {

  .dropdown-order {
    width: 175px;
    button {
      border-radius: .5rem;
      border: 1px solid rgba(86,86,86, .2);
      width: 100%;
      text-align: left;
      text-transform: capitalize;
      padding: .5rem 1.2rem !important;
      letter-spacing: unset;
      height: unset;
      line-height: unset;
      font-size: 14px;
      font-weight: normal;
      &::after {
        display: inline-block;
        width: 0;
        height: 0;
        margin-left: .255em;
        vertical-align: .255em;
        content: "";
        border-top: .3em solid;
        border-right: .3em solid transparent;
        border-bottom: 0;
        border-left: .3em solid transparent;
        position: absolute;
        right: 10px;
        top: 45%;
        z-index: 9;
      }

      &:hover, &:focus, &:active{
        background-color: #fff !important;
        color: #212529;
        border: 1px solid rgba(86,86,86, .3);
      }
    }
    .dropdown-menu {
      width: 100%;
      max-height: fit-content;
      padding: 0 !important;
      border-radius: .5rem;
      border: 1px solid rgb(229, 231, 233);
      margin-top: .7rem;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      transition: transform 280ms ease-out 0s, opacity 0.2s ease 0s, visibility 0.16s ease 0s;
      li {
        .dropdown-item {
          font-family: 'Open Sans', 'Helvetica', 'Arial', sans-serif;
          cursor:pointer;
          padding: .6rem 1.2rem;
          border-radius: .5rem;

          &.selected {
            font-weight: bold;
            background-color: #f8f9fa;
          }
        }
      }
    }

    &.show {
      button {
        background-color: #fff !important;
        color: #212529;
      }
    }
  }
}
</style>
