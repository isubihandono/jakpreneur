<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section class="dark py-3" style="background: url(/images/pattern/pattern10.png)">
      <div class="container">
        <div class="page-title" style="width: 100%;">
          <h3>Katalog Produk Usaha Masyarakat Peserta Pengembangan Kewirausahaan Terpadu</h3>
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-12 col-md-10 col-lg-8">
                <form class="card card-sm">
                  <div class="card-body row no-gutters align-items-center">
                    <div class="col-auto">
                      <fa-icon icon="search" class="h4 text-body"></fa-icon>
                    </div>
                    <!--end of col-->
                    <div class="col mx-2">
                      <input
                        class="form-control form-control-lg form-control-borderless"
                        type="search"
                        v-model="searchText"
                        placeholder="Cari Nama Produk/Usaha"
                      />
                    </div>
                    <!--end of col-->
                    <div class="col-auto">
                      <button class="btn btn-md btn-success" type="button" @click.stop="searchKatalog">Search</button>
                    </div>
                    <!--end of col-->
                  </div>
                </form>
              </div>
              <!--end of col-->
            </div>
          </div>
        </div>
      </div>
    </section>
    <section id="page-content" class="page-title-center">
      <div class="container">
        <masonry
          :cols="{default: 4, 1280: 3, 769: 2, 440: 1}"
          :gutter="{default: '20px', 769: '15px'}"
        >
          <b-card
            v-for="(item,index) in produk"
            :key="index"
            :title="item.nama_produk"
            :img-src="getImageUrl(item)"
            :img-alt="item.nama_produk"
            img-top
            tag="div"
            style="max-width: 20rem;"
            class="mb-4"
          >
            <b-card-text>
              Rp{{ item.harga_min | separator }} - Rp{{ item.harga_max | separator }}</b-card-text>
            <b-button
              :to="{name: 'katalogProdukShow',params:{id: item.slug_path}}"
              size="sm"
              class="right"
              variant="primary"
            >Detail</b-button>
          </b-card>
        </masonry>
        <div class="m-t-40 center">
          <b-pagination-nav
            align="center"
            :link-gen="linkPage"
            :number-of-pages="totalPage"
            v-model="currentPage"
            v-cloak
          ></b-pagination-nav>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'KatalogProduk',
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
      totalPage: 100000, //ini biar refresh tetap ke posisi total page
      currentPage: 1,
      itemsPerPage: 12,
      produk: null,
      loading: false,
      searchText: null,
    }
  },
  watch: {
    currentPage: function(val, old) {
      this.getResults(val)
    }
  },
  created() {
    this.currentPage = this.page ? this.page : 1
    this.getResults(this.currentPage)
  },
  methods: {
    searchKatalog() {
      this.getResults(this.currentPage)
    },
    getDefaultImage() {
      return this.$app.app_url + '/images/product-2.png'
    },
    getImageUrl(itm) {
      return typeof itm.gambar[0] !== 'undefined'
        ? itm.gambar[0].image_url
        : this.getDefaultImage()
    },
    // Our method to GET results from a Laravel endpoint
    async getResults(page = 1) {
      let apiUrl = this.$app.route('api.katalog.index')
      this.loading = true
      // if (this.tag !== '') {
      //   apiUrl = this.$app.route('api.katalog.indexTag', { tag: this.tag })
      // }
      let { data } = await this.$http
        .get(apiUrl, {
          params: {
            limit: this.itemsPerPage,
            page: page,
            q: this.searchText
          }
        })
        .finally(() => (this.loading = false))
      this.produk = data.data
      this.totalPage = data.last_page
    },
    linkPage(page = 1) {
      // if (this.tag !== '') {
      //   return {
      //     path: '/katalog/tag/' + this.tag + '/' + page,
      //   }
      // }
      return {
        path: '/katalog-produk/index/' + page
      }
    }
  }
}
</script>

<style>
.form-control-borderless {
    border: none;
}

.form-control-borderless:hover, .form-control-borderless:active, .form-control-borderless:focus {
    border: none;
    outline: none;
    box-shadow: none;
}
</style>
