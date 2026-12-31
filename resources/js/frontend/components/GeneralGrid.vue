<template>
  <div class="grid-general">
    <div class="filter text-left">
      <div v-if="!slider">
        <div :class="isMobile ? 'text-center' : 'text-left text-uppercase'"><h3 class="sub-title">{{ title }}</h3></div>
      </div>
    </div>
    <div :class="`grid-content ${slider ? 'slider mt-3' : 'mt-2'}`">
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
              class="grid-carousel"
            >
              <template v-for="(item, key) in items">
                <div :key="key" class="grid-wrapper mb-2">
                  <div class="grid-inside ripple grid-inside--slider">
                    <div class="grid-pict-wrap">
                      <b-img :class="`grid-pict ${classImage}`" :src="item.poto[valueImage]"></b-img>
                    </div>
                    <b-row no-gutters class="grid-detail">
                      <b-col cols="10" lg="10" md="10" class="description pl description--slider">
                        <div class="grid-title text-truncate">{{ item[valueTitle] }}</div>
                        <div class="grid-description truncate">
                          <template v-if="item[valueDescription] !== '<p>null</p>'">
                            {{ item[valueDescription] | strippedContent }}
                          </template>
                          <template v-else>
                            Tidak ada deskripsi
                          </template>
                        </div>
                      </b-col>
                      <b-col cols="12" lg="12" md="12" class="view-more">
                        <b-link class="btn-more" :to="{name: routeDetail, params:{id: item.slug_path}}">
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
              <template v-for="(item, key) in items">
                <b-col cols="6" :lg="gridCols" :md="gridCols" :key="key" class="grid-wrapper mb-2">
                  <div
                    class="grid-inside ripple"
                    :style="`height:${!noText ? height+'px' : 'auto;padding-bottom:0;'}`"
                    @click="selectItem(item)"
                  >
                    <div :class="`grid-pict-wrap`">
                      <b-img :class="`grid-pict ${classImage}`" :src="item[valueImage]"></b-img>
                    </div>
                    <b-row no-gutters class="grid-detail" v-if="!noText">
                      <b-col cols="12" lg="12" md="12" class="description">
                        <div v-if="!noTitle" :class="`grid-title ${truncate ? 'truncate' : ''}`">
                          <template v-if="hasTitle">
                            <slot name="title" v-bind:item="item"></slot>
                          </template>
                          <template v-else>
                            {{ item[valueTitle] }}
                          </template>
                        </div>
                        <slot name="detail" v-bind:item="item"></slot>
                        <div v-if="!noDescription" :class="`grid-description ${truncate ? 'truncate' : ''} ${classDescription}`">
                          <template v-if="hasDescription">
                            <slot name="description" v-bind:item="item"></slot>
                          </template>
                          <template v-else>
                            <template v-if="item[valueDescription] !== '<p>null</p>'">
                              {{ item[valueDescription] | strippedContent }}
                            </template>
                            <template v-else>
                              Tidak ada deskripsi
                            </template>
                          </template>
                          <slot name="detailFooter" v-bind:item="item"></slot>
                        </div>
                      </b-col>
                      <b-col v-if="routeDetail" cols="12" lg="12" md="12" class="view-more">
                        <b-link class="btn-more" :to="{name: routeDetail, params:{id: item.slug_path}}">
                          Lihat lebih lanjut
                        </b-link>
                      </b-col>
                    </b-row>
                  </div>
                </b-col>
              </template>
            </b-row>
            <div v-if="(hasPage && !loadingMore) && !hideLoadMore" class="load-more text-center">
              <b-button pill variant="light" @click="loadMore()">Tampilkan Lainnya</b-button>
            </div>
          </template>
        </template>
        <template v-else>
          <error-message
            v-if="!loading & !loadingMore"
            message="No Data"
            :text-custom-style="(slider && isMobile) ? 'text-white font-weight-bold' : ''"
            :font-size="16"
            image="/assets/jakpreneur/illustration/no_data.svg"
            :image-size="245"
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
  name: 'GeneralGrid',
  components: { carousel },
  filters: {
    strippedContent: function(string) {
      return string ? string.replace(/<\/?[^>]+>/ig, " ") : null;
    }
  },
  props: {
    title: {
      type: String,
      default: ''
    },
    searchRoute: {
      type: String,
      default: null
    },
    slider: {
      type: Boolean,
      default: false
    },
    gridCols: {
      type: [Number, String],
      default: 4
    },
    valueTitle: {
      type: String,
      default: 'title'
    },
    valueDescription: {
      type: String,
      default: 'description'
    },
    valueImage: {
      type: String,
      default: 'image'
    },
    routeDetail: {
      type: String,
      default: ''
    },
    perPage: {
      type: Number,
      default:6
    },
    argsRoute: {
      type: Object,
      default: () => {}
    },
    imageHeight: {
      type: String,
      default: '153'
    },
    height: {
      type: String,
      default: '275'
    },
    classDescription: {
      type: String,
      default: ''
    },
    classImage: {
      type: String,
      default: ''
    },
    truncate: {
      type: Boolean,
      default: true
    },
    noText: {
      type: Boolean,
      default: false
    },
    noTitle: {
      type: Boolean,
      default: false
    },
    noDescription: {
      type: Boolean,
      default: false
    },
    hideLoadMore: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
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
    },
    hasTitle() {
      return !!this.$slots['title'] || !!this.$scopedSlots['title'];
    },
    hasDescription() {
      return !!this.$slots['description'] || !!this.$scopedSlots['description'];
    },
  },
  created() {
    this.loadData()
  },
  methods: {
    selectItem(item) {
      this.$emit('select', item)
    },
    async loadData() {
      this.loading = true
      let apiURL = this.$app.route(this.searchRoute)

      let { data } = await this.$http
      .get(apiURL, {
        params: {
          paging: this.paging,
          page: this.currentPage,
          perPage: this.perPage,
          ...this.argsRoute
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

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.grid-general {
  text-align: center;

  .grid-content {
    &.slider {
      margin-bottom: 1rem;
      padding: 1.5rem 0;
      background: #0350B4;
      background: -webkit-linear-gradient(to left, #4AB4FE, #0350B4);
      background: linear-gradient(to left, #4AB4FE, #0350B4);
    }

    .grid-wrapper {
      padding: 8px 11px;
      .grid-inside {
        height: 275px;
        &--slider {
          height: unset;
        }

        background: var(--white);
        padding: 0 0 .8rem 0;
        border-radius: $radius;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

        .grid-pict-wrap {
          overflow: hidden;
          min-height: 153px;
          position: relative;

          .grid-pict {
            object-fit: cover;
            // object-position: center top;
            width: 100%;
            height: 153px;
            border-radius: $radius $radius 0 0;
          }

          .grid-location {
            background: rgba($color: #fff, $alpha: .7);
            box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
            transition: background .3s ease;
            display: inline-block;
            padding: .3rem .75rem;
            border-radius: .8rem 0 0 0;
            font-size: .8rem;
            position: absolute;
            bottom: 0;
            right: 0;
          }

          .date-grid {
            display: inline-block;
            padding: .6rem .7rem;
            position: absolute;
            background: rgba(255, 255, 255, .83);
            box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
            border-radius: $radius;
            top: 12px;
            left: 12px;

            .day {
              line-height: 1.2;
            }
            .month {
              line-height: 1.2;
            }
          }
        }

        .grid-detail {
          text-align: center;
          margin-top: .9rem;
          // margin-bottom: .6rem;
          padding: 0 1rem;

          .schedule {
            font-size:1.2rem;

            .day {
              font-size:.8rem;
              font-weight: 600;
              line-height: 1.2;
              color: $brand-color;
            }

            .date {
              font-weight: bolder;
            }

            .month {
              font-size:.9rem;
              font-weight: normal;
            }
          }

          .description {
            text-align: center;
            min-height: 66.23px;
            &--slider {
              min-height: unset;
            }
            @include for-size(phone-only) {
              min-height: 74.48px;
              &--slider {
                min-height: unset;
              }
              &.pl {
                padding-left: .8rem;
              }
            }
            .grid-title {
              font-size: .95rem;
              font-weight: 600;
              line-height: 1.2;
              color: var(--secondary);

              &.truncate {
                @include for-size(phone-only) {
                  height: unset;
                }
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
              }
            }
            $font-size: .75rem;
            $line-height: 1.2;
            $lines-to-show: 2;

            .grid-description {
              font-size: .75rem;
              margin-top: .45rem;
              margin-bottom: .35rem;
              color: var(--secondary);
              line-height: 1.6;

              &.truncate {
                line-height: $line-height;
                height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
                @include for-size(phone-only) {
                  height: 1.7rem;
                }
                display: -webkit-box;
                -webkit-line-clamp: $lines-to-show;
                -webkit-box-orient: vertical;
                overflow: hidden;
              }
            }
          }

          .view-more {
            border-top: 1px solid #ebebeb;
            margin-top: .3rem;
            padding-top: .3rem;
            .btn-more {
              font-size: .8rem;
              transition: all .3s ease;
              color: #444262;
              &:hover {
                cursor:pointer;
              }
            }
          }
        }
      }

      &:hover {
        .grid-inside {
          .grid-detail {
            .view-more {
              .btn-more {
                font-weight: 600;
              }
            }
          }
          .grid-pict-wrap {
            .grid-location {
              background: rgba($color: #fff, $alpha: .9);
            }
          }
        }
      }
    }
  }

  .load-more {
    .btn {
      border: none;
      background: rgba(244, 106, 70, .1);
      color: $brand-color;
      padding: 8px 16px;
      font-size: .8rem;
      &:hover {
        color: var(--white);
        border: none;
        background: $brand-color;
      }
    }
  }
}
</style>
