<template>
  <div class="all-category">
    <span class="close-category" @click.stop="$bvModal.hide('all-kategori')">
      <i class="fe fe-x"></i>
    </span>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div class="search-wrapper">
      <div class="mx-auto search-container">
        <b-form-input
          class="form-control search-input"
          id="search"
          type="text"
          v-model="search"
          placeholder="Cari Kategori"
          autocomplete="off"
          @keyup="searchCategory">
        </b-form-input>
      </div>
    </div>

    <div class="category-wrapper" v-if="search">
      <h5>Pencarian</h5>
      <div class="line"></div>
      <div id="category">
        <ve-loading :active="loadingSearch" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <template v-if="hasResult">
          <div class="d-flex flex-wrap category-group">
            <template v-for="(category, key) in searchResult">
              <div class="category-item" :key="key" @click="selectCategory(category)">
                <div class="bg-category">
                  <img :src="category.type != 'skpd' ? category.image : category.logo" :alt="category.nama">
                </div>
                <div class="category-name">{{ category.type == 'category' ? category.nama : category.akronim }}</div>
              </div>
            </template>
          </div>
        </template>
        <template v-else>
          <ErrorMessage
            :message="`Kategori “${search}“ tidak ditemukan`"
            :font-size="20"
            image="/assets/jakpreneur/illustration/search.svg"
            :image-size="200"
          ></ErrorMessage>
        </template>
      </div>
    </div>

    <div class="category-wrapper" v-if="!search">
      <div v-b-toggle.category class="d-flex justify-content-between align-items-center title">
        <h5>Kategori Usaha</h5>
        <i class="fe fe-chevron-up"></i>
      </div>
      <div class="line"></div>
      <b-collapse id="category" visible accordion="category" role="tabpanel">
        <div class="d-flex flex-wrap category-group">
          <template v-for="(category, key) in dataCategory">
            <div class="category-item" :key="key" @click="selectCategory('category', category)">
              <div class="bg-category">
                <img :src="category.image" :alt="category.nama">
              </div>
              <div class="category-name">{{ category.nama }}</div>
            </div>
          </template>
        </div>
      </b-collapse>
    </div>

    <div class="category-wrapper" v-if="!search">
      <div v-b-toggle.usahaonline class="d-flex justify-content-between align-items-center title">
        <h5>Usaha Online</h5>
        <i class="fe fe-chevron-up"></i>
      </div>
      <div class="line"></div>
      <b-collapse id="usahaonline" accordion="category" role="tabpanel">
        <div class="d-flex flex-wrap category-group">
          <template v-for="(usahaonline, index) in dataUsahaOnline">
            <div class="category-item" :key="index" @click="selectCategory('usahaonline', usahaonline)">
              <div class="logo-usahaonline">
                <img :src="usahaonline.image" :alt="usahaonline.nama">
              </div>
              <div class="category-name">{{ usahaonline.nama }}</div>
            </div>
          </template>
        </div>
      </b-collapse>
    </div>

    <div class="category-wrapper" v-if="!search">
      <div v-b-toggle.pemasaran class="d-flex justify-content-between align-items-center title">
        <h5>Pemasaran</h5>
        <i class="fe fe-chevron-up"></i>
      </div>
      <div class="line"></div>
      <b-collapse id="pemasaran" accordion="category" role="tabpanel">
        <div class="d-flex flex-wrap category-group">
          <template v-for="(pemasaran, index) in dataPemasaran">
            <div class="category-item" :key="index" @click="selectCategory('pemasaran', pemasaran)">
              <div class="logo-usahaonline">
                <img :src="pemasaran.image" :alt="pemasaran.nama">
              </div>
              <div class="category-name">{{ pemasaran.nama }}</div>
            </div>
          </template>
        </div>
      </b-collapse>
    </div>

    <div class="category-wrapper" v-if="!search">
      <div v-b-toggle.skpd class="d-flex justify-content-between align-items-center title">
        <h5>SKPD Pembina</h5>
        <i class="fe fe-chevron-up"></i>
      </div>
      <div class="line"></div>
      <b-collapse id="skpd" accordion="category" role="tabpanel">
        <div class="d-flex flex-wrap category-group">
          <template v-for="(skpd, index) in dataSkpd">
            <div class="category-item" :key="index" @click="selectCategory('skpd', skpd)">
              <div class="logo-skpd">
                <img :src="skpd.logo" :alt="skpd.nama">
              </div>
              <div class="category-name">{{ skpd.akronim }}</div>
            </div>
          </template>
        </div>
      </b-collapse>
    </div>

    <div class="category-wrapper" v-if="!search">
      <div v-b-toggle.wilayah class="d-flex justify-content-between align-items-center title">
        <h5>Wilayah</h5>
        <i class="fe fe-chevron-up"></i>
      </div>
      <div class="line"></div>
      <b-collapse id="wilayah" accordion="category" role="tabpanel">
        <div class="d-flex flex-wrap category-group">
          <template v-for="(wilayah, index) in dataWilayah">
            <div class="category-item" :key="index" @click="selectCategory('wilayah', wilayah)">
              <div class="bg-category">
                <img :src="wilayah.image" :alt="wilayah.nama">
              </div>
              <div class="category-name">{{ wilayah.nama }}</div>
            </div>
          </template>
        </div>
      </b-collapse>
    </div>
  </div>
</template>

<script>
import ErrorMessage from '../../components/error/ErrorMessage'
export default {
  name: 'Category',
  components: {
    ErrorMessage
  },
  props: {
    allCategory: {
      type: Object,
      default: () => {}
    },
  },
  data() {
    return {
      loading: false,
      loadingSkpd: false,
      loadingSearch: false,
      searchResult: [],
      selected: null,
      selectedSkpd: null,
      search: null,
    }
  },
  computed: {
    hasResult() {
      return !_.isEmpty(this.searchResult)
    },
    dataCategory() {
      return this.allCategory ? this.allCategory.category : null
    },
    dataSkpd() {
      return this.allCategory ? this.allCategory.skpd : null
    },
    dataWilayah() {
      return this.allCategory ? this.allCategory.wilayah : null
    },
    dataUsahaOnline() {
      return this.allCategory ? this.allCategory.usahaonline : null
    },
    dataPemasaran() {
      return this.allCategory ? this.allCategory.pemasaran : null
    }
  },
  created() {
  },
  methods: {
    searchCategory() {
      this.loadingSearch = true
      this.onSearchCategory()
    },
    onSearchCategory: _.debounce(function (e) {
      this.getSearchResults()
    }, 500),
    getSearchResults() {
      const allData = [...this.dataCategory, ...this.dataSkpd, ...this.dataUsahaOnline, ...this.dataPemasaran]
      let filtered = allData.filter(data => {
        if (data.type == 'category') {
          return data.nama ? data.nama.toLowerCase().includes(this.search) : null
        } else {
          return data.nama ? data.nama.toLowerCase().includes(this.search) : null
          || data.akronim ? data.akronim.toLowerCase().includes(this.search) : null
        }
      })
      this.loadingSearch = false
      this.searchResult = filtered
    },
    selectCategory(type = null, category) {
      this.$emit('select-category', {'category':type, 'selected':category})
      this.selected = category

      this.$bvModal.hide('all-kategori');
    },
  }
}
</script>

<style lang="scss">
  .all-category {
    .close-category {
      position: absolute;
      right: -20px;
      top: -20px;
      font-size: 1.5rem;
      cursor: pointer;
      color: rgba($color: #000000, $alpha: .6);

      i {
        font-weight: bold;
      }
    }
    .search-wrapper {
      .search-container {
        position: relative;
        width: 40%;
        &:before {
          color: lightgray;
          font-family: 'feather' !important;
          font-size: 1.2rem;
          content: "\E9BF";
          top: calc(1em + 0.35rem + -15px);
          position: absolute;
          left: 15px;
          z-index: 1;
        }
        .search-input {
          line-height: 25px !important;
          position: relative;
          padding: 1.22rem 1.3rem 1.3rem 2.8rem;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px !important;
          border: 1px solid rgb(255, 231, 233) !important;
          border-radius: .6rem !important;
          &:focus {
            border: 1px solid rgb(255, 255, 255) !important;
          }
          &::placeholder {
            font-size: .88rem;
            color: lightgray;
          }
        }
      }
    }

    .category-wrapper {
      .line {
        border: 0.5px solid #f3f4f5;
        margin-bottom: 1rem;
      }
      .title {
        cursor:pointer;
        padding: 1.2rem .5rem .9rem .5rem;
        h5 {
          margin-bottom: 0;
        }
        i {
          font-size: 1.6rem;
          font-weight: bolder;
          transition: all 0.5s ease-out;
        }

        &.collapsed {
          i {
            transform: rotate(-180deg);
          }
        }
      }
    }
    .category-group {
      .category-item {
        padding: .65rem;
        cursor: pointer;
        width: 115px;
        min-width: 115px;
        max-width: 115px;
        text-align: center;
        opacity: .85;
        transition: all 0.5s ease-out;

        .bg-category {
          img {
            border-radius: .5rem;
            width: 48px;
            height: 48px;
            background-repeat: no-repeat !important;
            background-size: cover !important;
            object-fit: cover;
          }
        }

        .logo-skpd, .logo-usahaonline {
          img {
            border-radius: .5rem;
            width: 40px;
            height: auto;
            background-repeat: no-repeat !important;
            background-size: cover !important;
            object-fit: cover;
          }
        }

        .category-name {
          margin-top: 10px;
          font-size: .85rem;
          line-height: 1.4;
          max-height: 48px;
        }

        &:hover {
          .category-name {
           color: rgb(244, 106, 70);
          }
          opacity: 1;
        }
      }
    }
    .card {
      border: none;
      border-radius: .6rem;
      box-shadow: 0px 3px 10px rgba(0, 0, 0, 0.1);
      transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);

      &:hover {
        cursor: pointer;
        box-shadow: 0px 5px 25px rgba(0, 0, 0, 0.1);
      }
    }

    @media (max-width: 768px) {
      .search-wrapper {
        .search-container {
          width: 80% !important;
        }
      }
      .category-group {
        justify-content: center;
      }
    }
  }
</style>
