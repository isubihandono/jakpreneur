<template>
  <div class="contents mt-5 mb-2">
    <div class="mt-n3 mb-0 text-center btn btn-rounded btn-jakpreneur">
      <h2 class="mb-0 text-uppercase text-white">{{ title }}</h2>
    </div>
    <div class="mt-4">
      <slider-katalog filter="1" :stage-padding="0"></slider-katalog>
    </div>
    <!-- <category-filter
      ref="catFilter"
      @category="onSelectCategory"
      @allcategories="getAllCategories"
      @onSearchText="onSearchText"
      @firstLoad="onFirstLoad"
      :search-keyword="searchText"
      search-position="bottom"
      :no-label="true"
      :disable-search="true"
      size="sm"
    ></category-filter> -->

    <general-grid
      search-route="api.katalog-produk.all"
      value-title="nama_produk"
      value-image="thumbnail_image_url"
      value-description="keterangan"
      grid-cols="3"
      :per-page="4"
      height="250"
      :no-description="true"
      hide-load-more
      :args-route="{
        limit:4
      }"
    >

      <template slot="title" slot-scope="{item}">
        <div>
          <div :class="`mb-1 blck text-truncate fw-500`" style="font-size:1rem;">
            {{ item.nama_produk }}
          </div>
        </div>
      </template>
      <template slot="detail" slot-scope="{item}">
        <span class="blck fw-600" style="font-size:1.12rem;">
          <template v-if="item.has_diskon">
            Rp. {{ item.harga_diskon | separator }}
            <div class="d-flex fs-xs">
              <div class="disc-percent text-danger px-1 mr-1" style="background:#ffdbe2;border-radius:.3rem;">
                {{ item.diskon_persen }}%
              </div>
              <div class="price-orig text-muted px-1 fw-n">
                <del>Rp. {{ item.harga_asli | separator }}</del>
              </div>
            </div>
          </template>
          <template v-else>
            Rp. {{ item.harga_asli | separator }}
          </template>
        </span>
      </template>
    </general-grid>
    <div class="load-more text-center">
      <b-button pill variant="light" :to="{name: 'katalog-produk-all'}">Lihat Semua Katalog Produk</b-button>
    </div>
  </div>
</template>



<script>
export default {
  name: 'KatalogProduk',
  components: {
    ElearningGrid: () =>
      import(/* webpackChunkName: "frontend-elearning" */ '@/frontend/components/ElearningGrid'),
    
    GeneralGrid: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/components/GeneralGrid'),
    SliderKatalog: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/SliderKatalog'),
    // CategoryFilter: () =>
    //   import(/* webpackChunkName: "frontend-berita" */  '@/frontend/components/CategoryFilter')
  },
  data() {
    return {
      title: 'Katalog Produk',
      banner: '/assets/jakpreneur/fasilitas/pemasaran/katalog.png'
    }
  },
  methods: {
    getAllCategories(items) {
      // this.allCategories = items
    },
    onSelectCategory(keyword) {
      // this.selectCategory = keyword.selected
      // this.$refs.product.selectCategory()
    },
    onFirstLoad() {
      // this.$refs.product.selectCategory()
    },
    onSort(item) {
      // this.$refs.catFilter.sortBy(item)
    },
  }
}
</script>

<style>

</style>
