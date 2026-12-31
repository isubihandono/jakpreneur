<template>
  <div class="katalog-peserta-frntend section-rounded">
    <template v-if="isMobile">
      <div class="header-mobile-container">
        <div class="header-illustration-mobile text-center">
          <img src="/assets/jakpreneur/tahapan/img_produk.webp" alt="" class="img-illustration">
        </div>
      </div>
    </template>
    <template v-if="isMobile">
      <div class="header-mobile-rounded mb-0">
        <div class="pt-4 pb-1 mb-n1 text-center">
          <h2 class="mb-0 page-title mb-3">PRODUK</h2>
        </div>
      </div>
    </template>
    <section class="section-kategori mb-0 pb-0 pt-1">
      <div class="d-flex justify-content-center" v-if="false">
        <div class="peserta-title">
          <h2>KATALOG PESERTA</h2>
          <div class="peserta-img maskot-male"></div>
          <div class="peserta-img maskot-female"></div>
        </div>
      </div>
      <div class="container container-peserta">
        <template v-if="!isMobile">
          <div class="text-center mb-3">
            <h2 class="mb-0 page-title mb-2">PRODUK</h2>
            <!-- <div class="small text-muted mb-2">Dukung UMKM dengan membeli produk dari kami</div> -->
          </div>
        </template>
        <div class="justify-content-center mt-2 mb-4">
          <SliderKatalog></SliderKatalog>
        </div>

        <!-- <category-filter
          ref="catFilter"
          @search="onSearch"
          @category="onSelectCategory"
          @allcategories="getAllCategories"
          @onSearchText="onSearchText"
          @firstLoad="onFirstLoad"
          :search-keyword="searchText"
          search-position="bottom"
          :no-label="true"
        ></category-filter> -->

        <!-- <div class="w-100 justify-content-center mt-4 mb-lg-4 skpd" v-if="!isEmptyObject(dataSkpd)">
          <div class="font-weight-bold pl-2 skpd-title">{{ dataSkpd.nama }}</div>
          <carousel
            id="ukpd-carousel"
            v-if="!loadingSkpd"
            :autoplay="carouselSettings.autoplay"
            :loop="carouselSettings.loop"
            :dots="carouselSettings.dots"
            :nav="carouselSettings.nav"
            :nav-text="['','']"
            :responsive-class="true"
            :responsive="carouselSettings.responsive"
          >
            <template v-for="(sudin, key) in dataSkpd.sudin_skpd">
              <div
                :key="key"
                class="ukpd-item d-flex align-items-center"
                @click.stop="selectCategory({'category':'skpd', 'selected':sudin, 'extra':'ukpd'})"
              >
                <div class="d-flex justify-content-start align-items-center ukpd-wrapper">
                  <img src="/assets/jakpreneur/logo-pemprovdki.png" alt="skpd.nama">
                  <div class="label pl-lg-3 text-dark">{{ sudin.akronim ? sudin.akronim : '' }}</div>
                </div>
              </div>
            </template>
          </carousel>
        </div> -->
      </div>
    </section>
    <Product
      ref="product"
      :search-keyword="searchText"
      :selected-kategori="selectedKategori"
      :kategori-option="kategoriOption"
      :all-categories="allCategories"
      :has-skpd="false"
      route-katalog="api.katalog.index"
      route-detail-product="katalog-produk-single"
      @onSearchText="onSearchText"
      @clearSkpd="onClearSkpd"
      @sort="onSort"
    >
    </Product>
    <!-- <b-modal
      id="all-kategori"
      hide-header
      hide-footer
      size="xl"
      centered
      v-model="showAllCategory"
    >
      <category @select-category="selectCategory" :all-category="allCategories"></category>
    </b-modal> -->
  </div>
</template>

<script>
import _ from 'lodash'
// import SliderKatalog from './SliderKatalog'
// import Category from './Category'
import Product from '@/frontend/components/ProdukV2'
import carousel from 'vue-owl-carousel'
// import CategoryFilter from '@/frontend/components/CategoryFilter'

export default {
  name: 'KatalogProduk',
  components: {
    SliderKatalog: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/SliderKatalog'),
    Product,
    // Category,
    carousel,
    // CategoryFilter,
  },
  filters: {
    titleCase(value){
      if (!value) return ''
      value = _.lowerCase(value.toString())
      return _.startCase(value)
    }
  },
  props: {
    page: {
      type: Number,
      default: 1
    },
    tag: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      loading: false,
      loadingCategory: false,
      loadingSkpd: false,
      showAllCategory: false,
      allCategories: null,
      searchText: null,
      selectedOrder: { value: 'newest', nama: 'Terbaru' },
      selectedKategori: 'all',
      selectedSkpd: null,
      kategoriOption: [],
      categoryPilihan: [],
      dataSkpd: {},
      stateURL: [],
      carouselSettings: {
        autoplay: false,
        loop:false,
        nav:false,
        dots:false,
        responsive : {
          0:{
            items:2,
            nav:true
          },
          600:{
            items:2,
            nav:true
          },
          1000:{
            items:5,
            nav:true
          }
        }
      },
    }
  },
  computed: {
    hasCategory() {
      if(_.isEmpty(this.categoryPilihan)) {
        return false
      }
      return true
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  watch: {
    selectedOrder(n,o) {
      this.$router.push({ query: Object.assign({}, this.$route.query, { sort: n }) });
    },
    searchText(n,o) {
      let vm = this
      if(n=='' || n == undefined) {
        _.map(_.omit(window.history.state, 'q'), function(val, key) {
          return vm.setParameter({category:key, selected:val})
        })
        // this.$router.push({ query: _.omit(this.$route.query, 'q') });
      }
      this.onSearch()
    }
  },
  created() {
    window.addEventListener('scroll', this.handleScroll);
    this.currentPage = this.page ? this.page : 1
    // this.fetchJenisUsaha()
    // this.fetchcategoryPilihan()
    // this.fetchSkpd()
    // this.getCategory()
    this.setToHistoryState()
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  },
  methods: {
    onSearchText(val='') {
      this.searchText = val
    },
    onClearSkpd() {
      this.dataSkpd = Object.assign({})
    },
    setToHistoryState() {
      let vm = this
      if(!_.isEmpty(this.$route.query)) {
        _.map(this.$route.query, function(val, key) {
          return vm.setParameter({category:key, selected:val}, true)
        })
      }
    },
    handleScroll(evt) {
      if(this.isMobile) {
        if (window.scrollY > 30) {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(.9)";
        } else {
          document.getElementsByClassName("img-illustration")[0].style.transform = "scale(1)";
        }
      }
    },
    onSearch: _.debounce(function (e) {
      this.setParameter({category:'q',selected:this.searchText})
    }, 500),
    setParameter(data,firstLoad=false) {
      let selected = _.isObject(data.selected) ? (data.selected.type == 'pemasaran' ? data.selected.code : data.selected.slug_path) : data.selected

      let newObj = { [data.category]: selected }
      let latest = _.omit(Object.assign({}, window.history.state, newObj), 'key')
      let params = Object.entries(latest).map(([key, val]) => `${key}=${val}`).join('&');
      window.history.pushState(latest, '', "?"+params)

      if(!firstLoad) {
        this.$refs.product.selectCategory()
      }
    },
    selectCategory(data) {
      this.setParameter(data)
      this.fetchSkpd(true)
    },
    async fetchcategoryPilihan() {
      let apiUrl = this.$app.route('api.category-show.all')
      this.loadingCategory = true

      let { data } = await this.$http.get(apiUrl)

      this.categoryPilihan = data.items
      this.loadingCategory = false
    },
    searchKatalog() {
      this.$refs.product.onSearchPesertaKatalog()
    },
    async fetchJenisUsaha() {
      let apiUrl = this.$app.route('api.category.all')

      let { data } = await this.$http
        .get(apiUrl)

      data.unshift({
        'slug_path': 'all',
        'nama': 'Semua Kategori',
        'keterangan': 'Semua Kategori',
      })

      this.kategoriOption = data
    },
    async fetchSkpd(sudin=false) {
      if((window.history.state && !('skpd' in window.history.state))) {
        return false
      }

      this.loadingSkpd = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.skpd.search-skpd`, {skpd:window.history.state.skpd, sudin:sudin})
        )

        this.dataSkpd = data.items
        this.loadingSkpd = false
      } catch (error) {
        this.loadingSkpd = false
        this.$app.error(error)
      }
    },
    async getCategory() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.kategori.all`)
        )

        this.allCategories = data
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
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
    },
    onSort(item) {
      this.$refs.catFilter.sortBy(item)
    },
  }
}
</script>

<style lang="scss">
  .nav-scroller {
    position: relative;
    z-index: 2;
    height: 6.5rem;
    overflow-y: hidden;
    @include for-size(phone-only) {
      height: 4.3rem;
      margin-left: -5px;
    }

    .categories {
      flex-wrap: nowrap;
      padding-bottom: 1rem;
      margin-top: -1px;
      overflow-x: auto;
      color: rgba(255, 255, 255, .75);
      -webkit-overflow-scrolling: touch;
    }
  }

  .katalog-peserta-frntend {
    .container-peserta {
      width: 75%;
    }
    .text-center{
      margin: 0 auto;
      max-width: 1440px;
    }
    .peserta-title {
      padding-left: 9.3rem !important;
      padding-right: 9.3rem !important;
      position: relative;
      h2 {
        color: #F76B3A;
        position: relative;
        margin-bottom: 0 !important;
        font-weight: bold;
      }
      .peserta-img {
        width: 80px;
        height: 105px;
        background-position: top;
        background-size: cover;
        border-radius: 25px;
        position: absolute;
        bottom: 0px;
        &.maskot-male {
          background-image: url('/assets/jakpreneur/maskot-male.png');
          right: 40px;
        }
        &.maskot-female {
          background-image: url('/assets/jakpreneur/maskot-female.png');
          left: 40px;
        }
      }
    }

    @media (min-width: 321px) and (max-width: 415px){
      .peserta-title {
        h2 {
          text-align: center;
          margin-top: -5px;
        }
        .peserta-img {
          width: 70px;
          height: 74px;
          border-radius: unset;
          &.maskot-male {
            right: 5px;
          }
          &.maskot-female {
            left: 5px;
          }
        }
      }

      #filter {
        margin-top: 1.5rem;
        margin-bottom: .5rem;
        .custom-select {
          margin-top: .5rem;
          margin-bottom: .5rem;
        }
      }
    }

    @media (max-width: 767px) {
      .peserta-title {
        padding-left: 6.3rem !important;
        padding-right: 6.3rem !important;
        h2 {
          text-align: center;
          margin-top: -5px;
        }
        .peserta-img {
          width: 70px;
          height: 95px;
          border-radius: unset;
          &.maskot-male {
            background-image: url('/assets/jakpreneur/maskot-male.png');
            right: 13px;
          }
          &.maskot-female {
            background-image: url('/assets/jakpreneur/maskot-female.png');
            left: 13px;
          }
        }
      }

      #filter {
        margin-top: 0;
        margin-bottom: .5rem;
        .custom-select {
          margin-top: .5rem;
          margin-bottom: .5rem;
        }
      }
    }

    @media (max-width: 736px) and (min-width: 565px) {
      .peserta-title {
        padding-left: 6.3rem !important;
        padding-right: 6.3rem !important;
        h2 {
          text-align: center;
          margin-top: -10px;
        }
        .peserta-img {
          width: 70px;
          height: 95px;
          border-radius: unset;
          &.maskot-male {
            background-image: url('/assets/jakpreneur/maskot-male.png');
            right: 13px;
          }
          &.maskot-female {
            background-image: url('/assets/jakpreneur/maskot-female.png');
            left: 13px;
          }
        }
      }

      #filter {
        margin-top: 0;
        margin-bottom: .5rem;
        .custom-select {
          margin-top: .5rem;
          margin-bottom: .5rem;
        }
      }
    }
    .frntend {
      &.search-container {
        &:before {
          color:rgba(86,86,86, .3);
          font-family: 'feather' !important;
          font-size: 1.2rem;
          line-height: 1.5;
          content: "\E9BF";
          position: absolute;
          top: calc(1em + 0.7rem + -14px);
          left: 30px;
          z-index: 1;

          @include for-size(phone-only) {
            left: 25px;
          }
        }
        .search-input {
          line-height: 25px !important;
          position: relative;
          padding: 1.5rem 2.6rem 1.5rem 2.8rem;
          border: 1px solid rgba(86,86,86, .2) !important;
          border-radius: .6rem !important;
          transition: border 280ms ease 0s;
          @include for-size(phone-only) {
            line-height: 23px !important;
            padding: 1.2rem 2.4rem 1.2rem 2.7rem;
          }

          &:focus {
            border: 1px solid rgba(244, 106, 72, .8) !important;
            box-shadow: none;
          }
          &::placeholder {
            font-size: .95rem;
            transition: all .5s;
            color:rgba(86,86,86, .5);
          }
        }
      }
    }
    #search-group .input-group-append {
      position: relative;
      left: -60px;
      top: 3px;
    }
    .select-order {
      padding: .5rem !important;
      width: 100px;
      height: 33.5px !important;
      font-size: .85rem !important;
      box-shadow: rgba(65, 64, 64, 0.1) 0px 1px 6px 0px !important;
      border: 1px solid #ffe7e9 !important;
      border-radius: .5rem;
      position: relative;

      option {
        display: block;
        padding: 15px;
        background-color: #fff;
      }
    }
    .select-order:focus {
      box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1) !important;
    }
    #page-content-catalog{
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
    .btn-search {
      width: 2.5rem;
      position: absolute;
      right: -10px;
      padding: 0;
      background-color: transparent !important;
      color: #f46a46 !important;
      border: none !important;
      z-index: 3 !important;;
    }
    .btn-search:hover {
      color: #2EE59D !important;
      box-shadow: none !important;
    }
    .btn-search:focus {
      box-shadow: none !important;
    }

    /* responsive mobile version in potrait (iphone 6/7/8 or iphone plus >> 4.7 inch up) */
    @media (min-width: 321px) and (max-width: 415px) {
      .border-rounded{
        width: 90%;
        height: 60px;
      }

      .peserta-img {
        margin-top: 30px;
        width: 70px;
        height: 74px;
        background-position: top;
        background-size: cover;
        /* position: absolute; */
        border-radius: 5px;
        top: -50px;
      }
      .maskot-male {
        background-image: url('/assets/jakpreneur/maskot-male.png');
        right: 5px;
      }
      .maskot-female {
        background-image: url('/assets/jakpreneur/maskot-female.png');
        left: 5px;
      }
      .peserta-title {
        padding-left: 10px !important;
        padding-right: 10px !important;
        position: relative;
      }
      .peserta-title h2 {
        margin-top: -10px;
        font-size: 18px !important;
        color: #F76B3A;
        position: relative;
        font-weight: bold !important;
      }

    }

    @media (max-width: 768px) {
      #page-content-catalog .card img {
        width: auto;
        height: auto;
      }
    }
    @media (min-width: 769px) and (max-width: 869px) {
      #page-content-catalog .card img {
        width: auto;
        height: auto;
      }
    }
    @media (min-width: 870px) {
    }

    .line-divider {
      width: 100%;
      position: relative;
      display: block;
      margin: 8px 0;
      clear: both;
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
      align-items: center;
      justify-content: center;
      border-top: 1px solid rgba(0, 0, 0, 0.1);
      &::before {
        position: relative;
        display: block;
        width: 100%;
      }
    }

    .skpd {
      .skpd-title {
        font-size: 1.5rem;
        text-align: center;
        margin: .7rem 0;
      }
      .ukpd {
        width: 100%;
        justify-content: flex-start !important;
        overflow-y: hidden;
      }
    }
  }

  #all-kategori {
    .modal-dialog {
      .modal-content {
        border: none;
        padding: 2rem;
        .modal-header {
          border-bottom: none;
        }
      }
    }
  }

.katalog-peserta-frntend {
  .header-mobile-container {
    background: #DFF1FF;
    min-height: 200px;
    .header-illustration-mobile {
      .img-illustration {
        margin: 2%;
        margin-top: -2%;
        width: 42%;
        transition : all ease-in .2s;
        transform-origin : 50% 100%;
      }
    }
  }
  .header-mobile-rounded {
    background-color: var(--white);
    box-shadow: rgba(0, 0, 0, 0.1) 0px -2px 6px -2px;
    border-top-left-radius: 2.5rem !important;
    border-top-right-radius: 2.5rem !important;
    margin-top: -4.55rem;
    z-index: 2;
    position: relative;
  }
}

#ukpd-carousel {
  margin: 0 .8rem;
  .owl-carousel {
    &:hover {
      .owl-nav {
        .owl-prev, .owl-next {
          opacity: 1 !important;
        }
      }
    }

    .owl-stage-outer {
      .owl-stage {
        .owl-item {
          .ukpd-item {
            cursor:pointer;
            min-height: 70px;
            max-height: 70px;
            border-radius: .5rem;
            margin: .5rem;
            padding: .75rem;
            box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            opacity: .85;

            img {
              border-radius: .5rem;
              width: 43px;
              height: auto;
              background-repeat: no-repeat !important;
              background-size: cover !important;
            }

            .ukpd-wrapper {
              .label {
                position: relative;
                padding-left: 1rem;
                color: rgb(255, 255, 255);
                font-size: .9rem;
                font-weight: 600;
                line-height: 1.3;
                z-index: 1;
              }
            }
          }
        }
      }
    }

    .owl-nav {
      .owl-prev, .owl-next {
        &:hover {
          background-color: rgba(255, 255, 255, 1) !important;
          border-color: rgba(255, 255, 255, 1) !important;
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
        left: -20px;
        transform: translateY(-50%) rotate(-90deg);
      }
      .owl-next {
        right: -20px;
        transform: translateY(-50%) rotate(90deg);
      }
      .owl-prev i, .owl-next i {transform : scale(2,5); color: #ccc;}
    }
  }
}

@media (max-width: 767px) {
  .peserta-title {
    padding-left: 6.3rem !important;
    padding-right: 6.3rem !important;
    h2 {
      text-align: center;
      margin-top: -5px;
    }
    .peserta-img {
      width: 70px;
      height: 95px;
      border-radius: unset;
      &.maskot-male {
        background-image: url('/assets/jakpreneur/maskot-male.png');
        right: 13px;
      }
      &.maskot-female {
        background-image: url('/assets/jakpreneur/maskot-female.png');
        left: 13px;
      }
    }
  }

  #filter {
    margin-top: 0;
    margin-bottom: .5rem;
    .custom-select {
      margin-top: .5rem;
      margin-bottom: .5rem;
    }
  }

  #ukpd-carousel {
    margin: 0 !important;
    .owl-stage-outer {
      .owl-stage {
        .owl-item {
          .ukpd-item {
            .ukpd-wrapper {
              img {
                width: 37px;
              }
              .label {
                font-size: .85rem !important;
                padding-left: .7rem !important;
              }
            }
          }
        }
      }
    }
  }
}

</style>
