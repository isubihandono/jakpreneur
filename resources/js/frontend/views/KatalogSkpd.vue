<template>
  <div class="katalog-peserta">
    <section class="mb-0 pb-0 pt-3">
      <div>
        <!-- <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading> -->
        <div class="d-flex justify-content-center" v-if="false">
          <div class="peserta-title">
            <h2>KATALOG PESERTA</h2>
            <div class="peserta-img maskot-male"></div>
            <div class="peserta-img maskot-female"></div>
          </div>
        </div>
        <div class="container container-katalog">
          <div class="justify-content-center mt-4 mb-4">
            <SliderKatalog></SliderKatalog>
          </div>

          <div class="w-100 justify-content-center mt-4 mb-lg-4">
            <div class="d-flex d-md-flex d-sm-flex flex-nowrap categories justify-content-center" v-if="hasCategory">
              <template v-for="(category, key) in categoryPilihan">
                <div
                  :key="key"
                  :class="`category ripple flex-fill${category.jenis_usaha_id == selectedKategori ? ' selected' : ''}`"
                  :style="`background-color:${category.background_color}`"
                  @click.stop="selectCategory(category.jenis_usaha_id)"
                >
                  <div class="label">{{ category.jenis_usaha ? category.jenis_usaha.nama : null }}</div>
                  <div class="bg-wrapper" v-if="category.has_image">
                    <div class="bg-category" :style="`background: url('${category.image}')`"></div>
                  </div>
                </div>
              </template>
              <div class="category ripple flex-fill c0" @click="showAllCategory = !showAllCategory" v-if="hasCategory">
                <div class="label">Semua Kategori</div>
              </div>
            </div>
          </div>

          <div class="w-100 justify-content-center mt-4 mb-lg-4 skpd" v-if="dataSkpd">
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
                  @click.stop="selectSkpd(sudin)"
                >
                  <div class="d-flex justify-content-start align-items-center ukpd-wrapper">
                    <img src="/assets/jakpreneur/logo-pemprovdki.png" alt="skpd.nama">
                    <div class="label pl-lg-3 text-dark">{{ sudin.akronim ? sudin.akronim : '' }}</div>
                  </div>
                </div>
              </template>
            </carousel>
          </div>

          <b-row id="filter" class="mt-lg-0 mb-lg-3 justify-content-center" v-if="!loadingCategory">
            <b-col lg="6" cols="12" class="search-container">
              <b-form-input
                class="form-control search-input mt-1"
                id="search"
                type="text"
                v-model="searchText"
                placeholder="Cari Nama Produk/Usaha"
                autocomplete="off"
                @keyup="searchKatalog">
              </b-form-input>
            </b-col>
            <b-col lg="4" cols="12" v-if="false">
              <small class="pl-2">Urutkan</small>
              <b-form-select
                class="select-order mt-1"
                @change="searchKatalog"
                v-model="selectedOrder"
                :options="orderOptions">
              </b-form-select>
            </b-col>
          </b-row>
        </div>
      </div>
    </section>
    <Product
      ref="product"
      :skpd="skpd"
      :search-keyword="searchText"
      :selected-skpd="selectedSkpd"
      :selected-kategori="selectedKategori"
      :kategori-option="kategoriOption"
      :has-skpd="true"
      route-katalog="api.katalog.skpd"
    >
    </Product>
    <b-modal
      id="all-kategori"
      hide-header
      hide-footer
      size="xl"
      centered
      v-model="showAllCategory"
    >
      <category @select-category="selectCategory" @select-skpd="selectSkpd"></category>
    </b-modal>
  </div>
</template>

<script>
import _ from 'lodash'
import SliderKatalog from './SliderKatalog'
import Category from './Category'
import Product from '../components/Product'
import carousel from 'vue-owl-carousel'

export default {
  name: 'ParaPeserta',
  components: {
    SliderKatalog,
    Category,
    Product,
    carousel
  },
  filters: {
    titleCase(value){
      if (!value) return ''
      value = _.lowerCase(value.toString())
      return _.startCase(value)
    }
  },
  props: {
    skpd: {
      type: String,
      default: null,
      required: true
    },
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
      loadingCategory: false,
      loadingSkpd: false,
      dataSkpd: null,
      showAllCategory: false,
      searchText: null,
      selectedSkpd: null,
      selectedKategori: 'all',
      kategoriOption: [],
      categoryPilihan: [],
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
    }
  },
  created() {
    this.currentPage = this.page ? this.page : 1
    this.fetchJenisUsaha()
    this.fetchcategoryPilihan()
    this.fetchSkpd()
  },
  methods: {
    selectCategory(category) {
      if(category == this.selectedKategori) {
        this.selectedKategori = 'all'
      }
      else {
        this.selectedKategori = category
      }
      this.$refs.product.selectCategory(category)
    },
    selectSkpd(skpd) {
      this.selectedSkpd = skpd == this.selectedSkpd ? null : skpd
      this.$refs.product.selectSkpd(this.selectedSkpd.slug_path)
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
    async fetchSkpd() {
      this.loadingSkpd = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.skpd.search-skpd`, {skpd:this.skpd})
        )

        this.dataSkpd = data.items
        this.loadingSkpd = false
      } catch (error) {
        this.loadingSkpd = false
        this.$app.error(error)
      }
    },
  }
}
</script>

<style lang="scss">
  .katalog-peserta {
    .container-katalog {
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
    .search-container {
      &:before {
        color: lightgray;
        font-family: 'feather' !important;
        content: "\E9BF";
        position: absolute;
        top: calc(1.5em + 0.75rem + -15px);
        left: 30px;
        z-index: 1;
      }
      .search-input {
        line-height: 25px !important;
        position: relative;
        padding: 1.5rem 2.6rem 1.5rem 3.25rem;
        -webkit-box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px !important;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px !important;
        border: 1px solid rgb(255, 231, 233) !important;
        border-radius: .7rem;
        &:focus {
          border: 1px solid rgb(255, 255, 255) !important;
          box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1) !important;
        }
        &::placeholder {
          font-size: 1rem;
        }
      }
    }
    #search-group .input-group-append {
      position: relative;
      left: -60px;
      top: 3px;
    }
    .dropdown-order {
      width: 175px;
      button {
        border-radius: .5rem;
        border: 1px solid rgb(229, 231, 233);
        box-shadow: rgba(65, 64, 64, 0.1) 0px 1px 6px 0px !important;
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
        }
      }
      .dropdown-menu {
        width: 100%;
        max-height: fit-content;
        padding: 0 !important;
        border-radius: .5rem;
        border: 1px solid rgb(229, 231, 233);
        margin-top: .7rem;
        box-shadow: rgba(65, 64, 64, 0.1) 0px 1px 6px 0px !important;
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

    .categories {
      width: 100%;
      .category {
        min-width: 15.5%;
        max-width: 15.5%;
        min-height: 70px;
        max-height: 70px;
        border-radius: .5rem;
        margin: .5rem;
        padding: .75rem;
        box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        opacity: .85;
        .cancel-btn {
          text-align: center;
          padding: 1px;
          width: 27px;
          height: 27px;
          border-radius: 50%;
          opacity: 0;
          position: absolute;
          right: -5px;
          top: -5px;
          border: 3px solid #f46a46;
          background: #fff;
          i {
            font-size: 16px;
            font-weight: bolder;
          }
        }
        &.selected {
          .cancel-btn {
            color: #f46a46;
            opacity: 1;
          }
          transform: scale(1);
        }

        .label {
          position: relative;
          margin-top: 1.2rem;
          color: rgb(255, 255, 255);
          font-size: .88rem;
          font-weight: bold;
          line-height: 1.3;
          z-index: 1;
        }

        .bg-wrapper {
          position: absolute;
          opacity: .75;
          width: 85px;
          height: 60px;
          bottom: 0;
          right: 0;
          .bg-category {
            background-repeat: no-repeat !important;
            background-size: cover !important;
            object-fit: cover;
            width: 100%;
            height: 100%;
          }
        }
        &:hover {
          cursor: pointer;
          opacity: 1;
          box-shadow: 0px 5px 25px rgba(0, 0, 0, 0.1);
        }

        &.c0 {
          background-color: rgb(244, 106, 70);
        }
      }

    }
    @media screen and (max-width: 990px) {
      .skpd {
        .ukpd {
          justify-content: flex-start !important;
          overflow-y:hidden;
          .ukpd-item {
            min-width: 25.5%;
            max-width: 25.5%;
            min-height: 60px;
            max-height: 60px;
            .ukpd-wrapper {
              justify-content: center !important;
            }
            img {
              display: none;
            }
          }
        }
      }
      .categories  {
        justify-content: flex-start !important;
        overflow-y:hidden;
        .category {
          margin: .35rem !important;
          padding: .9rem !important;
          min-width: 120px;
        }
        .label {
          font-size: .9rem !important;
          line-height: 1.4;
        }
        .bg-wrapper {
          display: none;
        }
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
</style>
