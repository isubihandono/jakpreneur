<template>
  <div class="event-thismonth">
    <div class="filter text-left">
      <div v-if="!slider">
        <div :class="isMobile ? 'text-center' : 'text-left text-uppercase'"><h3 class="sub-title">{{ title }}</h3></div>
      </div>
    </div>
    <div :class="`event-content ${slider ? 'slider mt-3' : 'mt-4'}`">
      <div class="vh-50" v-if="loading && !loadingMore">
        <template v-if="slider">
          <skeleton-loading
            v-if="loading"
            :loading="loading"
            :counts="3"
            width="400"
            height="200"
            type="grid-single">
          </skeleton-loading>
        </template>
        <template v-else>
          <skeleton-loading
            v-if="loading"
            :loading="loading"
            :counts="3"
            width="400"
            height="260"
            type="grid-square">
          </skeleton-loading>
        </template>
      </div>
      <template v-else>
        <template v-if="(typeof items !== 'undefined' && items.length > 0)">
          <template v-if="slider">
            <div class="text-center mb-2"><h3 class="text-white">{{ title }}</h3></div>
            <carousel
              v-if="!loading"
              :autoplay="carouselSettings.autoplay"
              :loop="carouselSettings.loop"
              :nav="carouselSettings.nav"
              :nav-text="['','']"
              :responsive-class="true"
              :responsive="carouselSettings.responsive"
              class="event-carousel"
            >
              <template v-for="(elearning, key) in items">
                <div :key="key" class="event-wrapper mb-2">
                  <div class="event-inside ripple event-inside--slider">
                    <div class="event-pict-wrap">
                      <b-img class="event-pict" :src="'https://i.ytimg.com/vi/'+elearning.watch_id+'/hqdefault.jpg'"></b-img>
                      <div class="carousel-caption">
                        <div class="container">
                          <a v-b-modal="'video'+elearning.id">
                            <img src="/assets/jakpreneur/play.png" alt class="img-play" />
                          </a>
                        </div>
                      </div>
                    </div>
                    <b-row no-gutters class="event-detail">
                      <b-col cols="2" lg="2" md="2" class="schedule">
                      </b-col>
                      <b-col cols="10" lg="10" md="10" class="description pl description--slider">
                        <div class="event-title text-truncate">{{ elearning.title }}</div>
                        <div class="event-description truncate">
                          <template v-if="elearning.description !== '<p>null</p>'">
                            {{ elearning.description | strippedContent }}
                          </template>
                          <template v-else>
                            Tidak ada deskripsi
                          </template>
                        </div>
                      </b-col>
                      <b-col cols="12" lg="12" md="12" class="view-more">
                        <b-link class="btn-more" :to="{name: 'elearningShow', params:{id: elearning.slug_path}}">
                          Lihat lebih lanjut
                        </b-link>
                      </b-col>
                    </b-row>
                  </div>
                  <b-modal :id="'video'+elearning.id" size="x1" show-backdrop hide-footer :title="elearning.title != null ? elearning.title : 'Elearning Jakpreneur'">
                    <b-embed type="iframe" aspect="16by9" v-bind:src="'https://www.youtube.com/embed/'+elearning.watch_id" allowfullscreen></b-embed>
                  </b-modal>

                </div>
              </template>
            </carousel>
          </template>
          <template v-else>
            <b-row>
              <template v-for="(elearning, key) in items">
                <b-col cols="6" lg="4" md="4" :key="key" class="event-wrapper mb-2">
                  <div class="event-inside ripple">
                    <div class="event-pict-wrap">
                      <b-img class="event-pict" :src="'https://i.ytimg.com/vi/'+elearning.watch_id+'/hqdefault.jpg'"></b-img>

                      <div class="carousel-caption">
                        <div class="container">
                          <a v-b-modal="'video'+elearning.id">
                            <img src="/assets/jakpreneur/play.png" alt class="img-play" />
                          </a>
                        </div>
                      </div>
                    </div>

                    <b-row no-gutters class="event-detail">
                      <b-col cols="12" lg="12" md="12" class="description">
                        <div class="event-title truncate">{{ elearning.title }}</div>
                        <div class="event-description truncate">
                          <template v-if="elearning.description !== '<p>null</p>'">
                            {{ elearning.description | strippedContent }}
                          </template>
                          <template v-else>
                            Tidak ada deskripsi
                          </template>
                        </div>
                      </b-col>
                      <b-col cols="12" lg="12" md="12" class="view-more">
                        <b-link class="btn-more" :to="{name: 'elearningShow', params:{id: elearning.slug_path}}">
                          Lihat lebih lanjut
                        </b-link>
                      </b-col>
                    </b-row>
                  </div>
                  <b-modal :id="'video'+elearning.id" size="x2" show-backdrop hide-footer :title="elearning.title != null ? elearning.title : 'Elearning Jakpreneur'">
                    <b-embed type="iframe" aspect="16by9" v-bind:src="'https://www.youtube.com/embed/'+elearning.watch_id" allowfullscreen></b-embed>
                  </b-modal>
                </b-col>
              </template>
            </b-row>
            
            <div v-if="hasPage && !loadingMore" class="load-more text-center">
              <b-button pill variant="light" @click.prevent="loadMore()">Tampilkan Lainnya</b-button>
            </div>
          </template>
        </template>
        <template v-else>
          <error-message
            v-if="!loading & !loadingMore"
            message="Nantikan elearning-elearning dari kami"
            :text-custom-style="(slider && isMobile) ? 'text-white font-weight-bold' : ''"
            :font-size="16"
            image="/assets/jakpreneur/illustration/event.svg"
            :image-size="275"
          ></error-message>
        </template>
      </template>
      <template v-if="loadingMore">
        <div class="d-flex justify-content-center">
          <div class="spinner-grow jakpreneur-color" role="status"></div>
          <div class="spinner-grow jakpreneur-color" role="status"></div>
          <div class="spinner-grow jakpreneur-color" role="status"></div>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import carousel from 'vue-owl-carousel'

export default {
  name: 'ElearningGrid',
  components: { carousel },
  filters: {
    strippedContent: function(string) {
      return string.replace(/<\/?[^>]+>/ig, " ");
    }
  },
  props: {
    title: {
      type: String,
      default: 'Elearning'
    },
    searchRoute: {
      type: String,
      default: null
    },
    slider: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
      perPage: 6,
      currentPage: 1,
      lastPage: 1,
      totalRows: 0,
      loading: false,
      loadingMore: false,
      items: [],
      carouselSettings: {
        stagePadding: 50,
        loop:true,
        margin:10,
        nav:false,
        responsive:{
          0:{
            items:1,
            stagePadding: 70,
            nav:false,
          },
        }
      },
    }
  },
  computed: {
    hasPage() {
      if(this.items) return this.lastPage > this.currentPage
      return this.totalRows > this.perPage
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created() {
    this.loadData()
  },
  methods: {
    async loadData() {
      this.loading = true
      let apiURL = this.$app.route(this.searchRoute)

      let { data } = await this.$http
      .get(apiURL, {
        params: {
          paging: this.paging,
          page: this.currentPage,
          perPage: this.perPage,
        }
      }).finally(() => (this.loading = false))

      let meta = ('meta' in data) ? data.meta : data;
      this.totalRows = this.paging ? meta.total : data.length
      this.lastPage = meta.last_page

      //set if is empty
      if(_.isEmpty(this.items)) {
        this.items = data.data
      }
      return data.data
    },
    loadMore() {
      this.loadingMore = true;
      this.currentPage = this.currentPage+1
      if(this.currentPage <= this.lastPage) {
        this.loadData().then(result =>{
          this.items.push(...result)
          this.loadingMore = false;
        }).catch(e=>this.$app.error(e))
      }
      else {
        this.loadingMore = false;
      }
    },
  }
}
</script>

<style>
/* .event-pict {
  transform: translate(-0%, -165%);
} */
.carousel-caption {
  width: 80%;
  height: 50%;
}
.img-play{
    width: 50%;
    background-position: center;
}
.modal{
  margin-top: 5%;
  height: 80%;
}
.modal-open {
    overflow: auto;
    padding-right: 0 !important;
}

@media (min-width: 480px) and (max-width: 767px) {
  .img-play{
    width: 20%;
    background-position: center;
  }
  .img-play{
    width: 40%;
    background-position: center;
}
}

@media (max-width: 415px){
  .img-play{
    width: 20%;
    background-position: center;
  }
  .img-play{
    width: 70%!important;
    background-position: center;
  }

}
</style>
