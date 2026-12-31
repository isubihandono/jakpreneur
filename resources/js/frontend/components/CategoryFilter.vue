<template>
  <!-- <section id="section-kategori"> -->
  <div id="section-kategori">
    <div :class="`d-flex flex-column${searchPosition != 'bottom' ? '-reverse' : ''}`">
      <div class="filter-kategori">
        <template v-if="loading">
          <loading
            v-if="loading"
            :loading="loading"
            :counts="3"
            width="400"
            height="60"
            type="grid-landscape">
          </loading>
        </template>
        <template v-else>
          <div class="title-section kategori" v-if="!noLabel">Pilih Kategori</div>
          <div class="w-100 justify-content-center mt-2 mb-lg-0 nav-scroller">
            <div
              :class="`d-flex d-md-flex d-sm-flex flex-nowrap categories justify-content-center size-${size}`"
              v-if="hasCategory"
            >
              <template v-for="(category, key) in categories">
                <div
                  :key="key"
                  :class="`category ripple flex-fill${category.jenis_usaha_id == selectedKategori ? ' selected' : ''}`"
                  :style="`background-color:${category.background_color}`"
                  @click.stop="selectCategory({'category':'category', 'selected':category.jenis_usaha.slug_path,})"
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
        </template>
      </div>

      <div class="filter-search" v-if="!disableSearch">
        <template>
          <b-row id="filter" :class="`${loading ? 'mt-4' : ''} mb-lg-3 justify-content-center`">
            <b-col lg="6" cols="12" class="frntend search-container">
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
          </b-row>
        </template>
      </div>
      <b-modal
        id="all-kategori"
        hide-header
        hide-footer
        size="xl"
        centered
        v-model="showAllCategory"
        body-class="p-6"
      >
        <category @select-category="selectCategory" :all-category="allCategories"></category>
      </b-modal>
    </div>
  </div>
  <!-- </section> -->
</template>

<script>
export default {
  name: 'CategoryFilter',
  components: {
    Loading: () => import('@/backend/components/Loading.vue'),
    Category: () =>
      import(/* webpackChunkName: "admin-katalog" */ '@/frontend/views/Category'),
  },
  props: {
    noLabel: {
      type: Boolean,
      default: false
    },
    searchKeyword: {
      type: String,
      default: null
    },
    searchPosition: {
      type: String,
      default: 'bottom'
    },
    disableSearch: {
      type: Boolean,
      default: false
    },
    size: {
      type: String,
      default: 'lg'
    }
  },
  data() {
    return {
      loading: false,
      categories: null,
      selectedKategori: null,
      allCategories: null,
      showAllCategory: false,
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
      if(_.isEmpty(this.categories)) {
        return false
      }
      return true
    },
    searchText: {
      get: function() {
        return this.searchKeyword
      },
      set: function(val) {
        this.$emit('onSearchText', val)
      }
    },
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
      }
      this.onSearch()
    }
  },
  created() {
    this.fetchCategoryPilihan()
    this.fetchAllCategory()
    this.setToHistoryState()
  },
  methods: {
    onSearchText(val='') {
      this.searchText = val
    },
    sortBy(value) {
      if(value) this.setParameter({category:'sort',selected:value.selected})
    },
    onSearch: _.debounce(function (e) {
      this.setParameter({category:'q',selected:this.searchText})
    }, 500),
    async fetchCategoryPilihan() {
      this.loading = true
      let apiUrl = this.$app.route('api.category-show.all')
      let { data } = await this.$http.get(apiUrl)

      this.categories = data.items
      this.loading = false
    },
    async fetchAllCategory() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`api.kategori.all`)
        )

        this.allCategories = data
        this.$emit('allcategories', data)
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    searchKatalog() {
      this.$emit('search', this.searchText)
    },
    selectCategory(data) {
      this.setParameter(data)
      this.$emit('category', data)
    },
    setToHistoryState() {
      let vm = this
      if(!_.isEmpty(this.$route.query)) {
        _.map(this.$route.query, function(val, key) {
          return vm.setParameter({category:key, selected:val}, true)
        })
      }
    },
    setParameter(data,firstLoad=false) {
      let selected = _.isObject(data.selected) ? (data.selected.type == 'pemasaran' ? data.selected.code : data.selected.slug_path) : data.selected

      let newObj = { [data.category]: selected }
      let latest = _.omit(Object.assign({}, window.history.state, newObj), 'key')
      let params = Object.entries(latest).map(([key, val]) => `${key}=${val}`).join('&');
      window.history.pushState(latest, '', "?"+params)
      if(!firstLoad) {
        this.$emit('firstLoad')
      }
    },
  }
}
</script>

<style lang="scss">
#section-kategori {
  .categories {
    width: 100%;
    padding-left: .1rem;
    padding-right: .1rem;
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
        font-weight: 400;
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

    @media screen and (max-width: 990px) {
      .categories  {
        justify-content: flex-start !important;
        .category {
          margin: .2rem !important;
          padding: .7rem !important;
          min-width: 90px;
          min-height: 40px;
          max-height: 40px;
          display: flex;
          .label {
            font-size: .8rem !important;
            font-weight: normal;
            line-height: 1.3;
            margin-top: 0;
            align-self: center;
          }
        }
        .bg-wrapper {
          display: none;
        }
      }
    }

    &.size-sm {
      .category {
        min-width: 15.5%;
        max-width: 15.5%;
        min-height: 38px;
        max-height: 38px;
        border-radius: 0.5rem;
        margin: 0.5rem;
        padding: 0.75rem;

        .label {
          margin-top: 0;
        }
      }
    }
  }
}
.app {
  #all-kategori {
    .search-wrapper {
      .search-container {
        &:before {
          color: lightgray;
          font-family: 'feather' !important;
          font-size: 1.2rem;
          content: "\E9BF";
          position: absolute;
          top: calc(1em + 0.2rem + -15px);
          left: 15px;
          z-index: 1;
        }
        .search-input {
          padding: 1.22rem 1.3rem 1.3rem 2.8rem;
          &::placeholder {
            font-size: .84rem;
          }
        }
      }
    }
    .category-wrapper {
      .title {
        h5 {
          font-size: .9rem;
        }
      }
      .category-group {
        .category-item {
          .category-name {
            font-size: .7rem;
          }
        }
      }
    }
  }
}
</style>
