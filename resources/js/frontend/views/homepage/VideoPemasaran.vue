<template>
  <section class="width-max d-flex flex-column justify-content-center section-fullwidth no-padding mb-5">
    <div class="text-center flow-jakpreneur mt-0 pt-2 mb-0">
      <div class="container">
        <h1 class="mb-1 mt-2 text-orange">Video Pemasaran</h1>
        <div class="flow-desc mt-4 mb-4">
          <div style="font-size:1.2rem;" class="text-muted">
          </div>
        </div>
      </div>
    </div>
    <div :class="`video-pemasaran ${!isMobile ? 'px-5 mx-5' : 'px-3 mx-3'}`">
      <b-row no-gutters class="justify-content-center">
        <template v-for="(item, key) in items">
          <b-col :key="key" lg="3" cols="6" class="video-pemasaran--thumbnail ripple" v-b-modal="'video'+item.id">
            <b-img class="video-pemasaran-pict" :src="getCoverImage(item)"></b-img>
            <b-modal :id="'video'+item.id" size="xl" hide-backdrop hide-footer :title="item.title != null ? item.title : 'video pemasaran Peserta Jakpreneur'">
              <b-embed type="iframe" aspect="16by9" v-bind:src="item.video" allowfullscreen></b-embed>
            </b-modal>
          </b-col>
        </template>
        <b-col cols="12" class="text-right mt-3" style="margin-right:18rem;">
          <span class="h5 font-weight-bolder jakpreneur-color cursor-pointer" @click="$router.push({name:'video-pemasaran-show'})">
            Lainnya <i class="fe fe-chevrons-right"></i>
          </span>
        </b-col>
      </b-row>
    </div>
  </section>
</template>

<script>
export default {
  name: 'VideoPemasaran',
  props: {
    items: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      loading: false,
      videoPemasaran: [],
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
  methods: {
    getCoverImage(video) {
      if (video.has_slide_image) return video.original_image
      return video.video_cover
    }
  }
}
</script>

<style lang="scss">
.video-pemasaran {
  &--thumbnail {
    width: 302px;
    height: 302px;
    border-radius: .9rem;
    position: relative;
    transition: all ease-in .3s;
    transform: scale(.9);
    @include for-size(phone-only) {
      width: 202px;
      height: 202px;
    }

    &:hover {
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      transform: scale(.96);
    }

    img {
      max-width: 302px;
      object-fit: cover;
      object-position: center;
      border-radius: .9rem;
      height: 302px;
      @include for-size(phone-only) {
        height: 202px;
      }
    }
    &::before {
      position: absolute;
      top: 50%; left: 50%;
      transform: translate(-50%,-50%);
      width: 60px;
      height: 60px;
      background: url('/assets/jakpreneur/play.png');
      background-size: cover;
      content: '';
      transition: all ease-in .3s;
    }

    &:hover {
      &::before {
        opacity: .4;
        content: '';
      }
    }
  }
}
</style>
