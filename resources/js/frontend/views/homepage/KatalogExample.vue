<template>
  <section class="width-max d-flex flex-column justify-content-center section-fullwidth no-padding">
    <div class="text-center flow-jakpreneur mt-0 pt-2 mb-0">
      <div class="container">
        <h1 class="mb-1 mt-2 text-orange">Katalog Jakpreneur</h1>
        <div class="flow-desc mt-4 mb-4">
          <div style="font-size:1.2rem;" class="text-muted">
            Berikut ini merupakan produk-produk UMKM yang sudah bergabung dengan  <span class="jakpreneur-color font-weight-bold">Jakpreneur</span>. Berbagai produk UMKM binaan  <span class="jakpreneur-color font-weight-bold">Jakpreneur</span> tersebut tentunya akan dibantu pemasarannya secara luas, lho Sobat. Jadi, produk usaha Sobat pastinya akan lebih dikenal secara lebih luas, lho!
          </div>
        </div>
      </div>
    </div>
    <section id="page-content-catalog" class="d-flex flex-column pb-0">
      <div class="container-product align-self-center">
        <b-row :class="`product showing-3`" v-if="produk.length > 0" no-gutters>
          <div :class="`col-6 col-md-4 col-lg-3 product-item ripple`" v-for="(item,index) in produk" :key="index">
            <div class="product-wrap m-1" :style="`${isMobile ? 'min-height:160px' : 'min-height:230px'}`">
              <div class="image-wrap" :style="`${isMobile ? 'min-width:155px' : 'min-width:200px'}`">
                <b-img :src="item.image" class="product-image image-cover"></b-img>
              </div>
            </div>
          </div>
        </b-row>
      </div>
    </section>
  </section>
</template>

<script>
export default {
  name: 'KatalogExample',
  data() {
    return {
      produk: [
        {image:'https://jakpreneur.jakarta.go.id/imagecache/large/media/2022/11/23/142098/Cover-wholewheat.jpg'},
        {image:'https://jakpreneur.jakarta.go.id/imagecache/large/media/2022/08/19/131249/001A2066.jpg'},
        {image:'https://jakpreneur.jakarta.go.id/imagecache/large/media/2022/11/18/141731/Banner-Chicken-Egg-Roll-940x576.jpg'},
        {image:'https://jakpreneur.jakarta.go.id/imagecache/large/media/2022/03/28/118168/FFA439E3-87C6-4CE0-B728-BA8ABBD845F0.jpg'},
      ]
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  }
}
</script>

<style>

</style>
