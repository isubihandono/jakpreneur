<template>
  <div>
    <ve-loading :active="loadingProduk" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section id="page-content" class="sidebar-right">
      <div class="container" v-if="produk != null">
        <div class="row">
          <!-- content -->
          <div class="content col-md-9">
            <b-row>
              <b-col lg="5" md="6" sm="12">
                <div v-if="hasGambar">
                  <!-- <b-img :src="produk.gambar[0].image_url" fluid></b-img> -->
                  <lightbox
                    :images="getGambarSlide()"
                    :thumbnail="produk.gambar[0].image_url"
                    :ref="'lightbox'+produk.id"
                    :show-caption="false"
                    :show-light-box="false"
                  ></lightbox>
                  <b-row>
                    <b-col v-for="(gambar,index) in produk.gambar" :key="gambar.id" lg="3" md="4" sm="6">
                      <!-- <b-img :src="gambar.thumbnail_url" fluid class="my-2"></b-img> -->
                      <lightbox
                        class="mt-2"
                        :images="getGambarSlide(gambar)"
                        :thumbnail="gambar.thumbnail_url"
                        :ref="'lb'+gambar.id"
                        :show-caption="false"
                        :show-light-box="false"
                        open-at-index="2"
                      ></lightbox>
                    </b-col>
                  </b-row>
                </div>
                <div v-else>
                  <b-img :src="getDefaultImage()" fluid></b-img>
                </div>
              </b-col>
              <b-col lg="7" md="6" sm="12">
                <h3><b>{{ produk.nama_produk }}</b></h3>
                <b-tab title="Info" active>
                  <h5 class="wrap">{{ produk.keterangan }}</h5>
                </b-tab>
                <span class="c-product-detail-price c-product-detail-price__reduced">
                  <span class="currency positive">Rp</span>
                  <span class="amount positive">{{ produk.harga_min | separator }}</span>
                  -
                  <span class="currency positive">Rp</span>
                  <span class="amount positive">{{ produk.harga_max | separator }}</span>
                </span>
                <br>
                <hr class="u-hr--small" />
                <!-- <p class="mt-4"></p> -->
                <!-- <b-tabs content-class="mt-3">
                  <b-tab title="Kontak">
                    <div class="o-flag__head qa-pd-spec-label"></div>
                    <div class="o-flag__body">
                      <dl class="c-product-spec c-deflist">
                        <dt class="c-deflist__label qa-pd-category-label">Alamat Usaha</dt>
                        <dd
                          class="c-deflist__value qa-pd-category-value qa-pd-category"
                        >{{ produk.alamat }}</dd>
                        <dt class="c-deflist__label qa-pd-category-label">Telepon</dt>
                        <dd
                          class="c-deflist__value qa-pd-category-value qa-pd-category"
                        >{{ produk.telp }}</dd>
                      </dl>
                    </div>
                  </b-tab>
                </b-tabs> -->
              </b-col>
            </b-row>
            <b-row>
              <b-col offset-lg="5" offset-md="6" offset-sm="12">
                <fa-icon icon="map-marker" font-scale="2" class="mr-1 mt-1"></fa-icon>
                <span
                  class="c-user-identification-location__txt qa-seller-location d-block pl-3 c-lokasi"
                >{{ produk.peserta.kecamatan }}, {{ produk.peserta.kabupaten }}</span>
                <a :href="produk.website">
                  <fa-icon icon="globe-asia" class="mr-1"></fa-icon>
                  <span class="c-user-identification-location__txt qa-seller-location d-block pl-3 c-lokasi">{{ produk.website }}</span>
                </a>
                <div class="d-block">
                  <fa-icon icon="phone" class="mr-1"></fa-icon>
                  <span>{{ produk.telp }}</span>
                </div>
                <hr class="u-hr--small">
              </b-col>
            </b-row>
          </div>
          <!-- end: content -->

          <!-- Sidebar-->
          <div class="sidebar col-md-3">
            <div class="pinOnScroll">
              <!--Tabs with Posts-->
              <div class="widget">
                <b-card-group deck>
                  <b-card
                    border-variant="light"
                    header="Wirausahawan"
                    header-border-variant="light"
                    header-bg-variant="light"
                    bg-variant="light"
                    :footer="produk.peserta.nama"
                    footer-border-variant="light"
                    footer-bg-variant="light"
                    footer-tag="footer"
                    align="center"
                  >
                    <div class="c-user-identification o-flag o-flag--tiny o-flag--top">
                      <div class="c-avatar c-avatar--large">
                        <img
                          ref="photoPeserta"
                          :src="produk.peserta.photo"
                          class="img-avatar"
                          rounded="circle"
                          center
                          style="width: 59px; height: 59px;"
                          :alt="produk.peserta.nama"
                        />
                      </div>
                      <div class="c-user-identification-location">
                      </div>
                      <!-- <fa-icon icon="map-marker" class="mr-1 mt-1"></fa-icon>
                        <span
                          class="c-user-identification-location__txt qa-seller-location d-block pl-3 c-lokasi"
                        >{{ produk.peserta.kecamatan }}, {{ produk.peserta.kabupaten }}</span> -->

                    </div>
                  </b-card>
                </b-card-group>
                <!-- <hr class="u-hr--small" /> -->
                <!-- <div class="d-block">
                  <a :href="produk.website">
                    <fa-icon icon="globe-asia" class="mr-1"></fa-icon>
                    {{ produk.website }}
                  </a>
                </div> -->
              </div>
              <!--End: Tabs with Posts-->
            </div>
          </div>
          <!-- end: sidebar-->
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'KatalogProdukShow',
  props: ['id'],
  data() {
    return {
      produk: null,
      recentProduk: null,
      tags: null,
      loadingProduk: false,
      loadingPeserta: false,
      loadingTag: false
    }
  },
  computed: {
    hasGambar() {
      if (this.produk == null) return false
      return typeof this.produk.gambar[0] !== 'undefined'
    }
  },
  created() {
    this.fetchProduk()
  },
  methods: {
    getGambarSlide(image = null) {
      let images = this.produk.gambar.map(img => {
        return img.image_url
      })

      if (image != null) images.unshift(image.image_url)
      return images
    },
    getDefaultImage() {
      return this.$app.app_url + '/images/product-2.png'
    },
    async fetchProduk() {
      this.loadingProduk = true
      let { data } = await this.$http
        .get(this.$app.route('api.katalog.show', { id: this.id }))
        .finally(() => (this.loadingProduk = false))
      this.produk = data
    }
  }
}
</script>

<style>
pre.wrap {
            overflow-x: auto;
            white-space: pre-wrap;
            white-space: -moz-pre-wrap;
            white-space: -pre-wrap;
            white-space: -o-pre-wrap;
            word-wrap: break-word;
         }
.lightbox__image img {
  width: auto !important;
  height: auto !important;
  display: block !important;
  margin: 0 auto !important;
}
.c-deflist__value {
  margin-bottom: 6px;
  margin-left: 138px;
}
.c-deflist__value:after {
  clear: left;
}
.c-deflist__value:last-of-type {
  margin-bottom: 0;
}
.c-deflist:before,
.c-deflist:after {
  content: ' ';
  display: table;
}
.c-deflist:after {
  clear: both;
}
.c-deflist__label {
  float: left;
  clear: left;
  min-width: 120px;
  margin-bottom: 6px;
}
.c-deflist__label:after {
  float: right;
  content: ':';
}
.c-deflist__label--no-colon:after {
  content: initial;
}
.c-deflist__label:last-of-type {
  margin-bottom: 0;
}
.c-product-detail-price,
.c-product-review-price {
  font-weight: 700;
  color: #333;
}
.c-product-detail-price:before,
.c-product-detail-price:after,
.c-product-review-price:before,
.c-product-review-price:after {
  content: ' ';
  display: table;
}
.c-product-detail-price:after,
.c-product-review-price:after {
  clear: both;
}
.c-product-detail-price__original,
.c-product-review-price__original {
  font-size: 12px;
  line-height: 1.4;
  float: left;
  text-decoration: line-through;
  color: #999;
}
.c-product-detail-price__reduced,
.c-product-review-price__reduced {
  display: block;
  float: left;
  clear: both;
  color: #000;
}
.c-product-detail-price__installment,
.c-product-review-price__installment {
  float: left;
}
.c-product-detail-price__installment-percentage,
.c-product-review-price__installment-percentage {
  float: left;
  vertical-align: middle;
  color: #5eab34;
}
.c-product-detail-price {
  font-size: 20px;
  line-height: 1.2;
}
.u-hr--small {
  margin: 18px 0;
  background:#5eab34;
}
.c-user-identification__name {
  font-size: 14px;
  line-height: 1.4;
  font-weight: 700;
  display: block;
  overflow: hidden;
  width: 100%;
  white-space: nowrap;
  text-transform: capitalize;
  text-overflow: ellipsis;
  color: #333;
}
.c-user-identification__name:hover {
  color: #333;
}
/* .c-user-identification__feedback {
  font-size: 12px;
  line-height: 1.4;
}
.c-user-identification-location {
  margin-top: 6px;
} */
.c-user-identification-location__txt {
  font-size: 12px;
  /* line-height: 1.4; */
  color: #666;
}
.c-user-identification-location__txt:hover {
  color: #666;
}
.o-flag {
  display: table;
  width: 100%;
  border-spacing: 0;
}
.o-flag__head,
.o-flag__body {
  display: table-cell;
  vertical-align: middle;
}
.o-flag__head {
  width: 1px;
  padding-right: 24px;
}
.o-flag__img {
  max-width: none;
}
.o-flag__body {
  width: auto;
}
.o-flag__body,
.o-flag__body > :last-child {
  margin-bottom: 0;
}
.o-flag--micro > .o-flag__head {
  padding-right: 6px;
}
.o-flag--micro.o-flag--rev > .o-flag__head {
  padding-right: 0;
  padding-left: 6px;
}
.o-flag--tiny > .o-flag__head {
  padding-right: 12px;
}
.o-flag--tiny.o-flag--rev > .o-flag__head {
  padding-right: 0;
  padding-left: 12px;
}
.o-flag--small > .o-flag__head {
  padding-right: 18px;
}
.o-flag--small.o-flag--rev > .o-flag__head {
  padding-right: 0;
  padding-left: 18px;
}
.o-flag--medium > .o-flag__head {
  padding-right: 30px;
}
.o-flag--medium.o-flag--rev > .o-flag__head {
  padding-right: 0;
  padding-left: 30px;
}
.o-flag--bleed > .o-flag__head {
  padding-right: 0;
  padding-left: 0;
}
.o-flag--top > .o-flag__head,
.o-flag--top > .o-flag__body {
  vertical-align: top;
}
.o-flag--bottom > .o-flag__head,
.o-flag--bottom > .o-flag__body {
  vertical-align: bottom;
}
.o-flag--rev {
  direction: rtl;
}
.o-flag--rev > .o-flag__head,
.o-flag--rev > .o-flag__body {
  direction: ltr;
}
.o-flag--rev > .o-flag__head {
  padding-right: 0;
  padding-left: 24px;
}
.tags a {
  border: 2px solid #f3f3f3;
  border-radius: 50px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 1px;
  outline: none;
  padding: 5px 14px;
  margin: 0 2px 5px 0;
  background-color: transparent;
  border-color: #ebebeb;
  color: #4c5667;
  display: inline-block;
  -webkit-transition: all 0.3s;
  -moz-transition: all 0.3s;
  transition: all 0.3s;
}
.tags a:hover,
.tags a:focus,
.tags a:active,
.tags a.active {
  background-color: #1abc9c;
  border-color: #1abc9c;
  color: #fff;
}
.c-lokasi {
  position: relative;
  top: -20px;
}
</style>
