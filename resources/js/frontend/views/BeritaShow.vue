<template>
  <section id="page-content" class="page-berita-show">
    <div class="container">
      <b-row>
        <b-col lg="8" class="berita-main pr-5">
          <template v-if="!loading">
            <div class="create-date">
              {{ items.headline.created_at }}
            </div>
            <div class="the-title">{{ items.headline.title }}</div>
            <div class="the-content">
              <div class="content-image">
                <b-img :src="imageRplc(items.headline.image_thumbnail)" fluid></b-img>
              </div>
              <span v-html="items.headline.desc"></span>
            </div>
          </template>
          <template v-else>
            <div class="text-center h3">
              <loading
                v-if="loading"
                :loading="loading"
                :counts="1"
                width="100"
                height="100"
                type="berita">
              </loading>
            </div>
          </template>
        </b-col>
        <b-col lg="4">
          <div class="side-berita">
            <div class="side-title h4 mb-3">Berita Lainnya</div>
            <template v-if="!loading">
              <div class="berita-lainnya d-flex flex-column">
                <template v-if="!loading && items.lainnya.length">
                  <template v-for="(side, key) in items.lainnya">
                    <b-card no-body :key="key" class="news-side-content ripple border-0">
                      <b-row no-gutters class="align-items-center">
                        <b-col cols="3">
                          <div class="img-frame">
                            <b-card-img :src="side.image_thumbnail" alt="Image" class="rounded-0"></b-card-img>
                          </div>
                        </b-col>
                        <b-col cols="9" :class="`d-flex flex-column align-items-left px-3`">
                          <div class="news-side-writed_at">
                            {{ side.created_at }}
                          </div>
                          <div class="news-side-title" @click="$router.push({name: 'beritaShow', params:{id: side.slug_path}})">
                            {{ side.title }}
                          </div>
                        </b-col>
                      </b-row>
                    </b-card>
                  </template>
                </template>
              </div>
            </template>
            <template v-else>
              <template v-for="(item, key) in 3">
                <loading
                  v-if="loading"
                  :key="key"
                  :loading="loading"
                  :counts="1"
                  width="70"
                  height="11"
                  class="mb-3"
                  type="statistik">
                </loading>
              </template>
            </template>
          </div>
        </b-col>
      </b-row>
    </div>
  </section>
</template>

<script>
export default {
  name: 'BeritaShow',
  components: {
    Loading: () => import('@/backend/components/Loading.vue'),
  },
  props: ['id'],
  data() {
    return {
      loading: false,
      items: {
        headline: [],
        lainnya: []
      }
    }
  },
  watch: {
    id: function(val, old) {
      if(val) {
        this.fetchIndexContent()
      }
    }
  },
  mounted() {
    this.fetchIndexContent()
  },
  created() {
    this.fetchIndexContent()
  },
  methods: {
    imageRplc(url) {
      return url ? url.replace("/medium/", "/original/") : url;
    },
    async fetchIndexContent(){
      this.loading = true
      let vm = this
      let { data } = await this.$http
      .get(this.$app.route('api.berita.show', vm.id), {
        params: {
          limit: 5,
        }
      })
      .finally(() => {
        vm.loading = false
      })
      this.items = data
    },
  }
}
</script>

<style lang="scss">
.page-berita-show {
  .container {
    width: 85%;
    padding-left: 3rem;
    padding-right: 3rem;
    @include for-size(phone-only) {
      // width: 100% !important;
      padding-left: 0;
      padding-right: 0;
    }

    .berita-main {
      .create-date {
        font-size: 0.9rem;
      }
      .the-title {
        font-size: 2.4rem;
        font-weight: 600;
        margin-top: .4rem;
        margin-bottom: 1.2rem;
        line-height: 1.05;
        color: #252525;
      }
      .the-content {
        font-size: 1.02rem;
        text-align: justify;
        color: #252525;
        .content-image {
          margin-bottom: 1.2rem;
        }
      }
    }

    .side-berita {
      .berita-lainnya {
        .news-side-content {
          max-height: 100px;
          overflow: hidden;
          text-align: left;
          margin-bottom: 1rem;
          padding-bottom: .8rem;
          border: none;
          border-bottom: 1px dotted #cccccc;

          .img-frame {
            width: 84px;
            height: 84px;
            justify-content: center;
            display: flex;
            flex-direction: row;
            overflow: hidden;
            .card-img {
              flex: 1;
              height: 100%;
              object-fit: cover;
              border-radius: .6rem !important;
            }
          }
          .news-side-writed_at {
            font-size: .8rem;
            color: #a4a5a6;
          }
          .news-side-title {
            line-height: 1.25rem;
            font-size: 1.15rem;
            font-weight: 600;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: all ease-in .3s;

            &:hover {
              cursor: pointer;
              color: var(--blue);
            }
          }

          &:last-child{
            border-bottom: none;
          }
        }
      }
    }
  }
}
</style>
