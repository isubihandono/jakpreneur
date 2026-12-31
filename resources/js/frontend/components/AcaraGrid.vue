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
              <template v-for="(acara, key) in items">
                <div :key="key" class="event-wrapper mb-2">
                  <div class="event-inside ripple event-inside--slider">
                    <div class="event-pict-wrap">
                      <b-img class="event-pict" :src="acara.image_banner"></b-img>
                    </div>
                    <b-row no-gutters class="event-detail">
                      <b-col cols="2" lg="2" md="2" class="schedule">
                        <div class="day text-uppercase">{{ acara.pendaftaran_mulai ? acara.pendaftaran_mulai : acara.jadwal_pelaksanaan_mulai | formatDayOnly }}</div>
                        <div class="month text-uppercase">{{ acara.pendaftaran_mulai ? acara.pendaftaran_mulai : acara.jadwal_pelaksanaan_mulai | formatMonthOnly }}</div>
                        <div class="date">{{ acara.pendaftaran_mulai ? acara.pendaftaran_mulai : acara.jadwal_pelaksanaan_mulai | formatDateOnly }}</div>
                      </b-col>
                      <b-col cols="10" lg="10" md="10" class="description pl description--slider">
                        <div class="event-title text-truncate">{{ acara.nama_event }}</div>
                        <div class="event-description truncate">
                          <template v-if="acara.deskripsi_event !== '<p>null</p>'">
                            {{ acara.deskripsi_event | strippedContent }}
                          </template>
                          <template v-else>
                            Tidak ada deskripsi
                          </template>
                        </div>
                      </b-col>
                      <b-col cols="12" lg="12" md="12" class="view-more">
                        <b-link class="btn-more" :to="{name: 'acaraShow', params:{id: acara.slug_path}}">
                          Lihat lebih lanjut
                        </b-link>
                      </b-col>
                    </b-row>
                  </div>
                </div>
              </template>
            </carousel>
          </template>
          <template v-else>
            <b-row>
              <template v-for="(acara, key) in items">
                <b-col cols="6" lg="4" md="4" :key="key" class="event-wrapper mb-2">
                  <div class="event-inside ripple">
                    <div class="event-pict-wrap">
                      <div class="date-event">
                        <div class="day jakpreneur-color font-weight-bold text-uppercase">{{ acara.pendaftaran_mulai ? acara.pendaftaran_mulai : acara.jadwal_pelaksanaan_mulai | formatDayFullOnly }}</div>
                        <div class="month font-weight-bold text-uppercase">{{ acara.pendaftaran_mulai ? acara.pendaftaran_mulai : acara.jadwal_pelaksanaan_mulai | formatDateNoYear }}</div>
                      </div>
                      <b-img class="event-pict" :src="acara.image_banner"></b-img>
                    </div>
                    <b-row no-gutters class="event-detail">
                      <b-col cols="12" lg="12" md="12" class="description">
                        <div class="event-title truncate">{{ acara.nama_event }}</div>
                        <div class="event-description truncate">
                          <template v-if="acara.deskripsi_event !== '<p>null</p>'">
                            {{ acara.deskripsi_event | strippedContent }}
                          </template>
                          <template v-else>
                            Tidak ada deskripsi
                          </template>
                        </div>
                      </b-col>
                      <b-col cols="12" lg="12" md="12" class="view-more">
                        <b-link class="btn-more" :to="{name: 'acaraShow', params:{id: acara.slug_path}}">
                          Lihat lebih lanjut
                        </b-link>
                      </b-col>
                    </b-row>
                  </div>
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
            message="Nantikan acara-acara dari kami"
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
  name: 'AcaraGrid',
  components: { carousel },
  filters: {
    strippedContent: function(string) {
      return string.replace(/<\/?[^>]+>/ig, " ");
    }
  },
  props: {
    title: {
      type: String,
      default: 'Acara'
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

</style>
