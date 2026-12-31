<template>
  <section
    class="width-max d-flex flex-column justify-content-center section-fullwidth no-padding mb-5"
  >
    <div class="text-center flow-jakpreneur mt-0 pt-2 mb-0">
      <div class="container">
        <h1 class="mb-1 mt-2 text-orange">Berita</h1>
        <div class="flow-desc mt-4 mb-4">
          <div style="font-size: 1.2rem" class="text-muted">
            Informasi penting seputar UMKM, bisa Sobat dapatkan disini juga lho!
            Yuk cari tahu lebih lanjut mengenai informasi yang Sobat butuhkan
            disini!
          </div>
        </div>
      </div>
    </div>
    <div :class="`news-container ${!isMobile ? 'px-5 mx-5' : 'px-3 mx-3'}`">
      <b-row>
        <b-col cols="12" lg="8" md="12">
          <div class="news-information">
            <template v-if="items.headline">
              <div class="headline">
                <article
                  class="media media--text-overlay block-link"
                  style="height: 350px"
                >
                  <div class="media__image">
                    <a>
                      <b-img
                        :src="items.headline.image_thumbnail"
                        alt="Image"
                        class="rounded-0"
                      ></b-img>
                    </a>
                  </div>
                  <div class="media__text">
                    <h4 class="media__title" style="margin-bottom: 0px">
                      <a
                        class="cursor-pointer"
                        @click="
                          $router.push({
                            name: 'beritaShow',
                            params: { id: items.headline.slug_path },
                          })
                        "
                      >
                        {{ items.headline.title }}
                      </a>
                    </h4>
                    <div class="media__date mgt-4">
                      <span>
                        {{ items.headline.created_at }} |
                        <a
                          class="cursor-pointer"
                          @click="
                            $router.push({
                              name: 'beritaShow',
                              params: { id: items.headline.slug_path },
                            })
                          ">Baca selengkapnya...</a
                        ></span
                      >
                    </div>
                  </div>
                </article>

                <div class="headline-terkait">
                  <div class="headline-terkait__title">Berita Terkait</div>
                  <div class="list-content list-content--column grid-row">
                    <b-col lg="12" class="news-side">
                      <b-row>
                        <template v-if="items.lainnya">
                          <template v-for="(side, key) in items.lainnya">
                            <b-col lg="4" cols="12" md="12" :key="key">
                              <b-card no-body class="news-side-content ripple">
                                <b-row no-gutters>
                                  <b-col lg="4" cols="4" md="2">
                                    <div class="img-frame">
                                      <b-card-img
                                        :src="side.image_thumbnail"
                                        alt="Image"
                                        class="rounded-0"
                                      ></b-card-img>
                                    </div>
                                  </b-col>
                                  <b-col
                                    lg="8"
                                    cols="8"
                                    md="10"
                                    :class="`py-1 ${
                                      isMobile ? 'px-1' : 'px-3'
                                    } d-flex flex-column align-items-left`"
                                  >
                                    <div class="news-side-writed_at">
                                      {{ side.created_at }}
                                    </div>
                                    <div
                                      class="news-side-title"
                                      @click="
                                        $router.push({
                                          name: 'beritaShow',
                                          params: { id: side.slug_path },
                                        })
                                      "
                                    >
                                      {{ side.title }}
                                    </div>
                                  </b-col>
                                </b-row>
                              </b-card>
                            </b-col>
                          </template>
                        </template>
                      </b-row>
                    </b-col>
                    <b-row>
                      <br />
                      <br />
                    </b-row>
                    <div style="text-align: center; width: 100%; height: 100%">
                      <br />
                      <!-- <button class="w-50 see-other text-center align-self-center" style="margin-top: 14px;"> -->
                      <span
                        style="
                          color: white;
                          margin-top: 14px;
                          font-weight: 1000;
                        "
                        class="see-other-text jakpreneur-color cursor-pointer"
                        @click="$router.push({ name: 'beritaIndex' })"
                      >
                        Lihat Berita Lainnya
                        <i class="fe fe-chevrons-right"></i>
                      </span>
                      <br />
                      &nbsp;
                      <!-- </button> -->
                    </div>
                  </div>
                </div>
              </div>
            </template>
            <template v-else>
              <div class="fail-load">
                <div class="h4 mb-1 font-weight-600">Error!</div>
                <div>Belum ada berita</div>
              </div>
            </template>
          </div>
        </b-col>
        <b-col cols="12" lg="4" md="12">
          <div class="instagram-feeds">
            <template v-if="feeds">
              <template v-for="(ig, key) in feeds">
                <div class="ig-wrap-media d-flex no-gutters" :key="key">
                  <b-col :cols="`${isMobile ? '7' : '8'}`" lg="8">
                    <a :href="ig.permalink" target="_blank">
                      <div
                        :class="`media ripple ${
                          ig.media_type == 'VIDEO' ? 'video' : ''
                        }`"
                      >
                        <b-img
                          :src="
                            ig.media_type != 'VIDEO'
                              ? ig.media_url
                              : ig.thumbnail_url
                          "
                          fluid
                        ></b-img>
                      </div>
                    </a>
                  </b-col>
                  <b-col cols="5" lg="4" class="caption ml-n2">
                    <div class="account-name">@{{ ig.username }}</div>
                    <div class="text">
                      {{ ig.caption }}
                    </div>
                  </b-col>
                </div>
              </template>
            </template>
            <template v-else>
              <div class="fail-load">
                <div class="h4 mb-1 font-weight-600">Error!</div>
                <div>Feed gagal dimuat</div>
              </div>
            </template>
          </div>
        </b-col>
      </b-row>
    </div>
  </section>
</template>

<script>
export default {
  name: 'Berita',
  props: {
    items: {
      type: Object,
      default: () => {},
    },
    loading: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      loadingContent: false,
      feeds: [],
    }
  },
  computed: {
    isMobile() {
      if (this.$mq == 'tablet' || this.$mq == 'mobile') {
        return true
      }
      return false
    },
  },
  created() {
    this.fetchFeed()
  },
  methods: {
    async fetchFeed() {
      this.loadingContent = true
      let vm = this
      let { data } = await this.$http
        .get(this.$app.route('api.index.feed-ig'), {
          params: {
            limit: 4,
          },
        })
        .finally(() => {
          vm.loadingContent = false
        })
      this.feeds = data.data
    },
  },
}
</script>

<style lang="scss">
.news-container {
  .news-information,
  .instagram-feeds {
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    border-radius: 0.9rem;
    max-height: 650px;
    height: 650px;

    // height: 425px;
  }

  .news-information {
    padding: 1.4rem 1.88rem;
    margin-bottom: 7rem;

    @include for-size(phone-only) {
      max-height: 900px;
      height: 900px;
      margin-bottom: 1.3rem;
    }
    @include for-size(tablet-portrait-up) {
      max-height: 860px;
      height: 860px;
      margin-bottom: 1.3rem;
    }
    .news-head-title {
      margin-bottom: 0.8rem;
      .title {
        display: flex;
        align-items: center;
        font-size: 1.24rem;
        font-weight: 600;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
    }
    .news-headline {
      .news-head-writed_at {
        font-size: 0.8rem;
        color: #a4a5a6;
        margin-bottom: 0.25rem;
      }
      .img-frame {
        width: 100%;
        height: 195px;
        overflow: hidden;
        border-radius: 0.6rem !important;

        img {
          width: 100%;
          display: block;
          object-fit: cover;
        }
      }

      .headline-content {
        margin-top: 1.25rem;
        line-height: 1.5;
        height: 1rem * 1.5 * 9; /* Fallback for non-webkit */
        display: -webkit-box;
        -webkit-line-clamp: 9;
        -webkit-box-orient: vertical;
        overflow: hidden;
        font-size: 1rem;
        @include for-size(phone-only) {
          line-height: 1.5;
          height: 1rem * 1.5 * 6; /* Fallback for non-webkit */
          display: -webkit-box;
          -webkit-line-clamp: 6;
          -webkit-box-orient: vertical;
          overflow: hidden;
        }

        p {
          line-height: 1.35;
        }
      }
    }
    .see-other {
      .see-other-text {
        font-size: 0.88rem;
        font-weight: 600;
        transition: all ease-in 0.3s;
        cursor: pointer;

        &:hover {
          margin-right: 0.3rem;
        }
      }
    }

    .news-side {
      margin-top: 1.8rem;
      .news-side-content {
        max-height: 100px;
        @include for-size(phone-only) {
          max-height: 200px;
        }
        overflow: hidden;
        text-align: left;
        margin-bottom: 0.6rem;
        padding-bottom: 0.8rem;
        border: none;

        .img-frame {
          width: 84px;
          height: 84px;
          justify-content: center;
          display: flex;
          flex-direction: row;
          overflow: hidden;
          @include for-size(phone-only) {
            width: 88%;
            height: 120px;
          }
          .card-img {
            -webkit-box-flex: 1;
            -ms-flex: 1;
            flex: 1;
            height: 100%;
            -o-object-fit: cover;
            object-fit: fill;
            margin-left: 5px;
            margin-top: 10px;
          }
        }
        .news-side-writed_at {
          font-size: 0.8rem;
          color: #fcc43f;
          margin-left: 20px;
        }
        .news-side-title {
          line-height: 1.25rem;
          font-weight: 600;
          display: -webkit-box;
          -webkit-line-clamp: 3;
          -webkit-box-orient: vertical;
          overflow: hidden;
          -webkit-transition: all ease-in 0.3s;
          transition: all ease-in 0.3s;
          margin-left: 20px;

          &:hover {
            cursor: pointer;
            color: var(--blue);
          }
        }

        &:last-child {
          border-bottom: none;
        }
      }
    }
  }

  .instagram-feeds {
    padding: 1.2rem;
    @include for-size(phone-only) {
      max-height: 750px;
      height: 750px;
    }
    .ig-wrap-media {
      margin-bottom: 1.15rem;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      border-radius: 0.6rem;
      .media {
        max-height: 195px;
        border-radius: 0.6rem 0 0 0.6rem;
        overflow: hidden;
        &.video {
          &::before {
            position: absolute;
            top: 50%;
            left: 45%;
            -webkit-transform: translate(-50%, -50%);
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            background: url('/assets/jakpreneur/play.png');
            background-size: cover;
            content: '';
            -webkit-transition: all ease-in 0.3s;
            transition: all ease-in 0.3s;
          }
          &:hover {
            &::before {
              width: 42px;
              height: 42px;
            }
          }
        }

        img {
          border-radius: 0.6rem 0 0 0.6rem;
          width: 86%;
        }
      }
      .caption {
        padding: 0.35rem 1rem 0.35rem 0;
        .account-name {
          font-size: 0.88rem;
          font-weight: 600;
          color: #ff6600;
          margin-top: 0.18rem;
          margin-bottom: 0.18rem;
          @include for-size(phone-only) {
            font-size: 1rem;
            margin-top: 0.38rem;
            margin-bottom: 0.38rem;
          }
        }
        .text {
          line-height: 1.5;
          height: 0.68rem * 1.5 * 10; /* Fallback for non-webkit */
          display: -webkit-box;
          -webkit-line-clamp: 10;
          -webkit-box-orient: vertical;
          overflow: hidden;
          font-size: 0.68rem;
          @include for-size(phone-only) {
            line-height: 1.5;
            height: 0.88rem * 1.5 * 10; /* Fallback for non-webkit */
            display: -webkit-box;
            -webkit-line-clamp: 10;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 0.88rem;
          }
        }
      }
    }
  }
  .fail-load {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    .inner {
      height: 100%;
      background-color: orange;
    }
  }
}

.grid-row {
  display: flex;
  flex-wrap: wrap;
  margin-left: calc(-26px / 2);
  margin-right: calc(-26px / 2);
}

.column-1,
.column-2,
.column-3,
.column-4,
.column-5,
.column-6,
.column-7,
.column-8,
.column-9,
.column-10,
.column-11,
.column-12,
.column,
.column-auto {
  position: relative;
  width: 100%;
  padding-left: calc(26px / 2);
  padding-right: calc(26px / 2);
}

.column {
  -ms-flex-preferred-size: 0;
  flex-basis: 0;
  -ms-flex-positive: 1;
  flex-grow: 1;
  max-width: 100%;
}

.column-8 {
  -ms-flex: calc(8 / 12);
  flex: 0 0 calc(100% / (12 / 8));
  max-width: calc(100% / (12 / 8));
}

.column-12 {
  -ms-flex: calc(12 / 12);
  flex: 0 0 calc(100% / (12 / 12));
  max-width: calc(100% / (12 / 12));
}

.lqd,
.lqd_img {
  background-size: cover;
  background-position: center center;
  background-repeat: no-repeat;
}

.lqd_img {
  position: absolute;
  width: 150%;
  height: 150%;
  top: -25%;
  left: -25%;
  z-index: 0;
  -webkit-filter: blur(10px);
  -moz-filter: blur(10px);
  -o-filter: blur(10px);
  -ms-filter: blur(10px);
  filter: blur(10px);
}

.lqd_block {
  overflow: hidden;
}

.lqd img {
  display: none;
}

.ratiobox {
  position: relative;
  display: block;
  height: 0;
  overflow: hidden;
  padding-bottom: 100%;
  -webkit-transition: all 0.4s ease-in-out 0s;
  -moz-transition: all 0.4s ease-in-out 0s;
  -ms-transition: all 0.4s ease-in-out 0s;
  -o-transition: all 0.4s ease-in-out 0s;
  transition: all 0.4s ease-in-out 0s;
}

.ratiobox.ratio_16_9 {
  padding-bottom: 56.25%;
}

.ratiobox.pdb-counter {
  padding-bottom: calc(56.25% + 38px) !important;
}

.ratiobox iframe {
  position: absolute;
  width: 100%;
  height: 100%;
}

.block-link:hover .media__image .ratiobox {
  -webkit-transform: scale(1.15);
  -moz-transform: scale(1.15);
  -ms-transform: scale(1.15);
  -o-transform: scale(1.15);
  transform: scale(1.15);
}

.ratiobox--16-9 {
  padding-bottom: 56.25%;
}

.ratiobox--4-3 {
  padding-bottom: 75%;
}

.ratiobox--3-4 {
  padding-bottom: 133%;
}

.ratiobox--9-16 {
  padding-bottom: 178%;
}

.nav__item--new a:after,
.nav__item--live a:after {
  content: '';
  width: 5px;
  height: 5px;
  background: #ff0000;
  position: absolute;
  top: 12px;
  right: 4px;
  overflow: hidden;
}

.list-content {
  padding-left: 0;
  margin-top: 0;
  margin-bottom: 0;
}

.list-content__item {
  position: relative;
  width: 100%;
  padding-top: 0;
  padding-bottom: 8px;
  margin-bottom: 8px;
}

.list-content__item:first-child {
  margin-top: 8px;
}

.list-content--column .list-content__item:first-child {
  margin-top: 0;
}

.list-content__item:last-child {
  margin-bottom: 0;
}

.list-content--column .list-content__item {
  padding-bottom: 12px;
  margin-bottom: 12px;
}

.list-content__item .page__share {
  position: absolute;
  right: 0;
}

.list-content__title {
  margin: 0;
  font-size: 14px;
}

.list-content__title > a {
  display: block;
}

.list-content--column {
  margin-top: 8px;
}

.list-content--bordered .list-content__item {
  border-bottom: 1px solid #f0f0f0;
}

.list-content--bordered .list-content__item:last-child {
  border: none;
}

.list-content--bordered.list-content--column .list-content__item {
  border: none;
}

.list-content--bordered.list-content--column .list-content__item:after {
  content: '';
  position: absolute;
  left: calc(26px / 2);
  right: calc(26px / 2);
  bottom: 0;
  height: 1px;
  background: #f0f0f0;
}

.media {
  position: relative;
  overflow: hidden;
  flex: 1;
}

.list-content--equal-height .media {
  background: #ffffff;
  box-shadow: 0 calc(4px / 2) 4px 0 rgba(0, 0, 0, 0.15);
  border-radius: 8px;
}

.media__image {
  position: relative;
  margin-bottom: 12px;
  overflow: hidden;
  mask-image: -webkit-radial-gradient(white, black);
  -webkit-mask-image: -webkit-radial-gradient(white, black);
  background: #f0f0f0;
}

.media__image.float-vid.flowed {
  mask-image: unset;
  -webkit-mask-image: unset;
}

.media__image a {
  display: block;
}

.media__text {
  flex: 1;
  position: static;
  font-size: 12px;
  color: #666666;
}

.list-content--equal-height .media__text {
  padding-left: 12px;
  padding-right: 12px;
  padding-bottom: 32px;
}

.headline .media__text {
  padding-left: 16px;
  padding-right: 16px;
}

.headline--video .media__text {
  padding: 0 20px 20px;
}

.headline--video .media__text .media__link {
  position: relative;
}

.headline--video .media__text:hover a {
  color: #fcc43f;
}

.headline--breakingnews .media__text {
  font-size: 14px;
  padding: 12px 16px;
}

.media__title {
  margin: 0;
  flex: 1;
  font-size: 14px;
}

.media__date {
  display: inline-block;
  margin-top: 4px;
  line-height: 1.5;
  color: #666666;
  font-size: 12px;
}

.list-content--equal-height .media__date {
  position: absolute;
  bottom: 12px;
}

.media__author {
  position: relative;
  z-index: 3;
  margin-top: 8px;
  font-size: 12px;
  display: -webkit-box;
  display: -ms-flexbox;
  display: -webkit-flex;
  display: flex;
  align-items: center;
  color: #333333;
}

.media__author-image-avatar {
  position: relative;
  width: 25px;
  height: 25px;
  display: inline-flex;
  overflow: hidden;
  margin-right: 8px;
  background: #f0f0f0;
}

.media__author a:hover {
  text-decoration: underline;
}

.media--text-overlay .media__image {
  margin-bottom: 0;
}

.media--text-overlay .media__text {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 15% 12px 12px;
  z-index: 3;
  color: #ffffff;
  background: #000000; /* Old browsers */
  background: -moz-linear-gradient(
    top,
    rgba(0, 0, 0, 0.8) 0%,
    rgba(255, 255, 255, 0) 100%
  ); /* FF3.6+ */
  background: -webkit-linear-gradient(
    top,
    rgba(0, 0, 0, 0.8) 0%,
    rgba(255, 255, 255, 0) 100%
  ); /* Chrome10-25,Safari5.1-6 */
  background: linear-gradient(
    to top,
    rgba(0, 0, 0, 0.8) 0%,
    rgba(255, 255, 255, 0) 100%
  ); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
  filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='$start_color', endColorstr='$end_color',GradientType=1 ); /* IE6-9 */
}

.media--text-overlay .media__text a {
  color: #ffffff;
}

.headline .media--text-overlay .media__text {
  padding-left: 16px;
  padding-right: 16px;
}

.media--text-overlay .media__subtitle {
  color: #fcc43f;
}

.media--text-overlay .media__subtitle a {
  color: #fcc43f;
}

.media--text-overlay .media__date {
  color: #f7f7f7;
}

.media--text-overlay.media--image-radius .media__text {
  border-bottom-right-radius: 4px;
  border-bottom-left-radius: 4px;
}

.text-list {
  position: relative;
  display: -webkit-box;
  display: -ms-flexbox;
  display: -webkit-flex;
  display: flex;
  align-items: baseline;
  font-size: 16px;
}

.text-list__data {
  margin-right: 8px;
}

.text-list__title {
  font-size: inherit;
  font-weight: inherit;
}

.text-list--title {
  margin-bottom: 12px;
  font-size: 18px;
}

.headline {
  background: #f46a46; /* Old browsers */
  background: -moz-linear-gradient(
    100deg,
    #f46a46 50%,
    #eed6d3 100%
  ); /* FF3.6+ */
  background: -webkit-linear-gradient(
    100deg,
    #f46a46 50%,
    #eed6d3 100%
  ); /* Chrome10-25,Safari5.1-6 */
  background: linear-gradient(
    100deg,
    #f46a46 50%,
    #eed6d3 100%
  ); /* W3C, IE10+, FF16+, Chrome26+, Opera12+, Safari7+ */
  filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='$start_color', endColorstr='$end_color',GradientType=1 ); /* IE6-9 */
}

.headline-terkait .list-content--column .list-content__item {
  padding-bottom: 0;
  margin-bottom: 0;
}

.headline-terkait .list-content--column {
  margin-top: 0;
}

.headline .media:hover .media__title a {
  color: #fcc43f;
}

.headline .media__image {
  background: none;
}

.headline--breakingnews .media__image {
  margin-bottom: 0;
  overflow: visible;
  position: static;
}

.widget .media__text,
.cb-detik-ramadhan .media__text {
  font-size: 14px;
}

.headline .media__title {
  font-size: 20px;
}

.headline .media__title a {
  color: #ffffff;
}

.detail-body__newstag .media__title {
  color: #000000;
  font-size: 14px;
}

.headline--breakingnews .media__title {
  text-transform: uppercase;
  margin-top: 32px;
  margin-right: 130px;
  color: #ffffff;
}

.media__subtitle {
  color: var(--kuler-3);
}

.media__subtitle a {
  color: var(--kuler-3);
}

.headline .media__subtitle a {
  color: #fcc43f;
}

.headline .media__subtitle {
  color: #fcc43f;
}

.headline .media__date {
  color: #ffffff;
}

.media--text-overlay .media__subtitle {
  color: var(--kuler-3);
}

.headline .media--text-overlay .media__subtitle {
  color: #fcc43f;
}

.media--text-overlay .media__subtitle a {
  color: var(--kuler-3);
}

.headline .media--text-overlay .media__subtitle a {
  color: #fcc43f;
}

.headline {
  margin-bottom: 24px;
  overflow: hidden;
  border-radius: 8px;
}

.headline-terkait {
  font-size: 14px;
  padding: 12px 16px;
}

.headline-terkait__title {
  margin: 0;
  position: relative;
  color: #fcc43f;
}

.headline-terkait__title:after {
  content: ' ';
  position: absolute;
  width: 83%;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  line-height: 0.1em;
  margin: 10px 0;
  right: 6px;
  color: white;
  border-width: 5px;
}

.headline-terkait a {
  color: #ffffff;
  margin: 8px 0;
  display: inline-block;
}

.headline-terkait a:hover {
  color: #fcc43f;
}

.headline--breakingnews .ratiobox {
  overflow: visible;
  position: static;
}
.media__image {
  width: 100%;
  // max-width: 500px;
  // height: 300px;
  overflow: hidden;
  margin-bottom: 20px;
}
.media__image img {
  transition: transform 0.5s ease;
  object-fit: cover;
  // width: 100%;
  // max-width: 500px;
  // height: 300px;
}
.media__image:hover img {
  transform: scale(1.5);
}
</style>
