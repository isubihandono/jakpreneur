<template>
  <div class="section-rounded pemasaran">
    <section class="pt-0">
      <div class="page-videopemasaran container">
        <div class="contents mt-3 mb-2">
          <div class="mt-n mb-4 text-center">
            <h2 class="mb-0 text-uppercase">VIDEO PEMASARAN</h2>
            <!-- <small class="text-muted mb-1">Berbagai info kegiatan jakpreneur</small> -->
          </div>
          <div class="selected-video" v-if="hasVideo" ref="selectedVideo">
            <div class="wrapper">
              <h2 class="mb-2 float-right close-button" v-b-tooltip.hover title="Tutup Video" @click="closeVideo()">
                <i class="fe fe-x"></i>
              </h2>
              <div class="inside">
                <div class="pict-wrap">
                  <b-embed type="iframe" aspect="16by9" :src="selected.video" allowfullscreen></b-embed>
                </div>
                <div class="row detail no-gutters">
                  <div class="title mt-3">
                    <small>VIDEO PEMASARAN</small>
                    <div div class="mb-0 text-dark fw-600" style="font-size: 1.4rem;">
                      {{ selected.title }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <general-grid
            search-route="api.video-pemasaran.all"
            value-title="title"
            value-image="video_cover"
            value-description="desc"
            grid-cols="3"
            :per-page="8"
            image-height="370"
            height="310"
            :truncate="false"
            class-image="border-0 videopemasaran-image"
            class="cursor-pointer"
            :no-description="true"
            @select="selectItem"
          >
            <template slot="title" slot-scope="{item}">
              <div>
                <small>Video Pemasaran</small>
                <div :class="`mb-3 ${isSelected(item) ? 'orange' : 'blck'}`" style="font-size:1.2rem;">
                  {{ item.title }}
                </div>
              </div>
            </template>
          </general-grid>
        </div>
      </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'VideoPemasaranPage',
  components: {
    GeneralGrid: () =>
      import(/* webpackChunkName: "frontend-testimonial" */ '@/frontend/components/GeneralGrid'),
  },
  data() {
    return {
      testimonals: [],
      loading: false,
      selected: null
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    },
    hasVideo() {
      return !_.isEmpty(this.selected)
    },
  },
  methods: {
    selectItem(item) {
      this.selected = item
      this.$nextTick(() => {
        this.$refs["selectedVideo"].scrollIntoView({ behavior: "smooth" })
      });
    },
    closeVideo() {
      this.selected = null
    },
    isSelected(item) {
      return !_.isEmpty(this.selected) ? this.selected.slug_path == item.slug_path : false
    },
    async fetchVideoPemasaran() {
      this.loadingVideoPemasaran = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.video-pemasaran.index'), {
          params: {
            limit: 4
          }
        })
        .finally(() => {
          vm.loadingVideoPemasaran = false
        })
      this.videoPemasaran = data
    },
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-videopemasaran {
  .videopemasaran-image {
    padding: 0;
    height: 230px !important;
  }
  .desc {
    padding: 0 1rem;
    height: 200px !important;
  }
  .desc-foot {
    position: absolute;
    right: 0;
    bottom: 0;
  }
  .blck {
    color: #1e1e1c !important;
  }
  .orange {
    color: #f46a46 !important;
  }

  .selected-video {
    margin-bottom: 2.2rem;
    .wrapper {
      border-radius: .8rem;
      padding: 1.6rem;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

      .close-button {
        transition: all ease-in .3s;
        &:hover {
          font-weight: bolder !important;
          cursor: pointer;
          color: #f46a46 !important;
        }
      }
    }
  }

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
}

</style>
