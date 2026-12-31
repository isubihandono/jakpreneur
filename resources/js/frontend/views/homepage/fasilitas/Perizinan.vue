<template>
  <div class="section-rounded pemasaran">
    <template v-if="isMobile">
      <div class="header-mobile-container">
        <div class="header-illustration-mobile text-center">
          <img src="/assets/jakpreneur/tahapan/img_pemasaran.webp" alt="" class="img-illustration">
        </div>
      </div>
    </template>
    <section class="pt-0">
      <div class="page-pendampingan container">
        <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <div class="contents mt-3 mb-2">
          <template v-if="!isMobile">
            <div class="mt-n3 text-center">
              <h2 class="mb-0 text-uppercase">{{ title }}</h2>
              <small class="text-muted mb-1">{{ description }}</small>
            </div>
          </template>
          <b-row class="pinned-other" no-gutters>
            <b-col cols="12" lg="8" class="pinned ripple">
              <div class="">
                <router-link
                  :to="{name: 'f_perizinan_detail', params: {id: perizinan.pinned[0].slug_path}}"
                >
                  <b-img :src="perizinan.pinned[0].thumbnail_image_path" fluid style="width: 700px;"></b-img>
                  <b-col cols="12" lg="12" class="others">
                    <!-- <h2> {{ perizinan.pinned[0].title }}</h2> -->
                    <read-more more-str="read more" :text="perizinan.pinned[0].description ? perizinan.pinned[0].description : '-'" link="#" less-str="read less" :max-chars="150" style="text-align: justify;"></read-more>
                  </b-col>
                </router-link>
                
              </div>
             
            </b-col>
            
         
           
            <b-col cols="12" lg="4" class="others">
              <b-row>
                <template v-for="(item, key) in perizinan.side">
                  <b-col cols="12" lg="12" :key="key" class="item-other ripple">
                    <div class="img-wrapper">
                      <router-link
                        :to="{name: 'f_perizinan_detail', params: {id: item.slug_path}}"
                      >
                        <b-img :src="item.thumbnail_image_path" fluid></b-img>
                        <b-col cols="12" lg="12" class="others">
                          <!-- <h3> {{ perizinan.pinned[0].titles }}</h3> -->
                          <read-more more-str="read more" :text="item.description ? item.description : '-'" link="#" less-str="read less" :max-chars="150" style="text-align: justify;"></read-more>
                        </b-col>
                      </router-link>
                    </div>
                  </b-col>
                  
                </template>
              </b-row>
            </b-col>
            <b-col cols="12" lg="12" class="others">
              <b-row>
                <template v-for="(item, key) in perizinan.footer">
                  <b-col cols="4" lg="4" :key="key" class="item-other ripple">
                    <div class="img-wrapper">
                      <router-link
                        :to="{name: 'f_perizinan_detail', params: {id: item.slug_path}}"
                      >
                        <b-img :src="item.thumbnail_image_path" fluid></b-img>
                        <b-col cols="12" lg="12" class="others">
                          <read-more more-str="read more" :text="item.description ? item.description : '-'" link="#" less-str="read less" :max-chars="150" style="text-align: justify;"></read-more>
                        </b-col>
                      </router-link>
                    </div>
                  </b-col>
                </template>
              </b-row>
            </b-col>
            <b-col cols="12" lg="12" class="others">
              <div class="container bg-light">
                <div class="col-md-12 text-center">
                  <b-button pill variant="btn outline-danger">Pendaftaran ke OSS <br> Kementerian Investasi / BKPM</b-button>
                </div>
              </div>
            </b-col>
          </b-row>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'FPerizinan',
  components: {
    GeneralGrid: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/components/GeneralGrid'),
    Kolaborator: () =>
      import(/* webpackChunkName: "frontend-berita" */ '@/frontend/views/Kolaborator'),
  },
  data() {
    return {
      props: ['id'],
      perizinan: [],
      title: 'PERIZINAN',
      description: 'Melalui Jakpreneur, usaha Sobat akan mendapatkan fasilitasi pendampingan Oleh Mentor Jakpreneur dalam kegiatan pemasaran, permodalan, laporan keuangan, konsultasi ide-ide kreatif dan inovatif, perubahan mindset kewirausahaan, mencari penyelesaian permasalahan usaha, hingga pembentukan karakter untuk menjadi UMKM Naik Kelas. Fasilitasitersebut, dapat diakses melalui sistem Jakpreneur pada kolom Inkubasi Usaha, Chat Mentor, maupun Kolaborator.',
      items: {
        pinned: {
          image: 'https://via.placeholder.com/650',
          others: [
            {image: 'https://via.placeholder.com/400&hash=8B7BCDC20'},
            {image: 'https://via.placeholder.com/400&hash=8B7BCDC22'},
          ]
        },
        others: [
          {image: 'https://via.placeholder.com/400&hash=8B7BCDC30'},
          {image: 'https://via.placeholder.com/400&hash=8B7BCDC32'},
          {image: 'https://via.placeholder.com/400&hash=237BC23C43'},
        ]
      },
      loading: false,
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created () {
    this.fetchFPerizinan()
  },
  destroyed () {
  },
  methods: {
    async fetchFPerizinan(){
      this.loading = true
      let vm = this

      let {data} = await this.$http.get(this.$app.route('api.Fperizinan.index'))
      .finally(() => {
        vm.loading = false
      })
      // console.log({data: data});
      this.perizinan = data
    },
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-pendampingan {
  text-align: center;

  &.container {
    width: 75%;
    padding-left: 3rem;
    padding-right: 3rem;
    @include for-size(phone-only) {
      // width: 100% !important;
      padding-left: 0;
      padding-right: 0;
    }
  }

  .title {
    font-weight: bold;
    color: $brand-color;
    margin-bottom: .7rem;
  }
  .sub-title {
    color: var(--dark);
  }

  .pinned-other {
    margin: 2rem 0;
    .pinned {
      .img-wrapper {
        margin: .8rem .4rem 1.2rem .4rem;
        border-radius: 0.8rem;
        border: 1px solid red;
        background: transparent;
        height: 97%;
        img {
          border-radius: 0.6rem;
          object-fit: cover;
          object-position: center;
          height: 100%;
        }
      }
    }
    
    .others {
      padding-left: 1.5rem;
       .btn {
        border-radius: 3px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        outline: none;
        padding: 12px 20px;
        position: relative;
        overflow: hidden;
        text-transform: uppercase;
        background-color: #fd0000;
        border-color: #00ccff;
        border-width: 1px;
        border-style: solid;
        color: #fff;
        -webkit-transition: all 0.3s;
        transition: all 0.3s;
        margin-bottom: 6px;
        outline: none;
        line-height: 14px;
        .item-other {
          padding: .7rem;
          .img-wrapper {
            border-radius: 0.8rem;
            border: 1px solid red;
            background: transparent;
            img {
              border-radius: 0.6rem;
              object-fit: contain;
              object-position: center;
              height: 100%;
            }
          }
        }
       }
    }
  }
}
</style>
