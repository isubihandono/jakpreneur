<template>
  <section class="pt-2 pb-5">
    <div class="container store-detail">
      <template v-if="loading">
        <skeleton-loading
          v-if="loading"
          :loading="loading"
          width="400"
          :height="isMobile ? 250 : 80"
          :type="`store-profile${isMobile ? '-mobile' : ''}`">
        </skeleton-loading>

        <skeleton-loading
          v-if="loading"
          :loading="loading"
          width="395"
          :height="isMobile ? 425 : 170"
          :type="`grid-${isMobile ? '2' : '6'}`">
        </skeleton-loading>
      </template>
      <template v-else>
        <b-card class="store-info">
          <div class="row justify-content-center align-items-center">
            <b-col lg="2" class="store-info--pict">
              <b-img src="/assets/pkt/logo-jakpreneur.png"></b-img>
            </b-col>
            <b-col lg="10" class="store-info--description">
              <div class="store-name">{{ profilUsaha.nama_usaha }}</div>
              <b-tabs content-class="mt-3" id="tab-store-info" class="mt-3">
                <b-tab title="Info">
                  <div class="usaha-detail">
                    <div class="usaha-detail--tag">
                      <i class="fe fe-tag pr-1"></i> <span>{{ profilUsaha.jenis_usaha }}</span>
                    </div>
                    <div class="usaha-detail--address">
                      {{ alamat_full }}
                    </div>
                  </div>
                </b-tab>
                <b-tab title="Wirausahawan">
                  <div class="usahawan">
                    <div class="usahawan--name">{{ profilUsaha.owner.nama }}</div>
                    <div class="usahawan--skpd">{{ profilUsaha.owner.skpd }}</div>
                  </div>
                </b-tab>
                <b-tab title="Kontak">
                  <div class="contact-me">
                    <b-row class="item">
                      <b-col lg="2" md="2" sm="2" class="font-weight-bold">Ponsel / WA</b-col>
                      <b-col lg="9" md="9" sm="9" class="font-weight-bold"><a :href="`http://wa.me/${formatNumberID(profilUsaha.ponsel)}?text=Saya%20tertarik%20dengan%20produk%20Anda%20yang%20dijual`" target="_blank" style="color:#0DC143;">{{ profilUsaha.ponsel }} <fa-icon :icon="['fab', 'whatsapp']" class="ml-2"></fa-icon></a></b-col>
                    </b-row>
                    <div>
                      <template v-for="web in profilUsaha.websites">
                        <b-row class="item" :key="web.id" v-if="web.jenis.nama != 'Website'">
                          <b-col lg="2" md="2" sm="2" class="font-weight-bold">{{ web.jenis }}</b-col>
                          <b-col lg="9" md="9" sm="9" class="link-url"><a :href="web.full_url" target="_blank">{{ web.url }}</a></b-col>
                        </b-row>
                        <b-row class="item" :key="web.id" v-else>
                          <b-col lg="2" md="2" sm="2" class="font-weight-bold">{{ web.jenis }}</b-col>
                          <b-col lg="9" md="9" sm="9" class="link-url"><a :href="web.url" target="_blank">{{ web.url }}</a></b-col>
                        </b-row>
                      </template>
                    </div>
                  </div>
                </b-tab>
              </b-tabs>
            </b-col>
          </div>
        </b-card>
        <b-tabs content-class="mt-3" id="store-product" class="mt-3">
          <b-tab title="Produk">
            <div class="store-product katalog-peserta-frntend">
              <Product
                ref="product"
                :search-keyword="searchKeyword"
                :selected-kategori="category"
                :selected-usaha="id"
                :kategori-option="kategoriOption"
                :all-categories="allCategories"
                :has-skpd="false"
                route-katalog="api.katalog.index"
                @onSearchText="onSearchText"
                @clearSkpd="onClearSkpd"
                product-column="2"
              >
              </Product>
            </div>
          </b-tab>
        </b-tabs>
      </template>
    </div>
  </section>
</template>

<script>
export default {
  name: "StoreDetail",
  components: {
    Product: () =>
      import(/* webpackChunkName: "frontend-katalog" */ '../components/Product.vue'),
  },
  props: {
    id: {
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      searchKeyword: null,
      category: null,
      kategoriOption: null,
      allCategories: null,
      profilUsaha: null,
    }
  },
  computed: {
    alamat_full() {
      let alamat = this.profilUsaha.alamat_usaha+', '
      let rtrw = this.profilUsaha.no_rt+', '+this.profilUsaha.no_rw+', '
      let kelurahan = this.titleCase(this.profilUsaha.kelurahan)+', '
      let kecamatan = this.titleCase(this.profilUsaha.kecamatan)+', '
      let kabupaten = this.titleCase(this.profilUsaha.kabupaten)
      let full = ''.concat(alamat,rtrw,kelurahan,kecamatan,kabupaten)
      return full
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created() {
    this.fetchProfile()
  },
  methods: {
    async fetchProfile() {
      this.loading = true
      let { data } = await this.$http
        .get(this.$app.route('api.store.detail', { id: this.id }))
        .finally(() => (
          this.loading = false
        ))
      this.profilUsaha = data.data
    },
    titleCase(value){
      if (!value) return ''
      value = _.lowerCase(value.toString())
      return _.startCase(value)
    },
    onSearchText() {

    },
    onClearSkpd() {

    },
    formatNumberID(value){
      let first = value.charAt(0)
      if(first == 0) return 62 + value.slice(1)
      return value
    },
  }
}
</script>

<style lang="scss">
@import '@sass/backend/_variables.scss';

.store-detail {
  width: 90%;

  .store-info {
    border: none;
    border-radius: .8rem;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

    &--pict {
      width: 150px;
      img {
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        border-radius: .9rem;
        padding: 1.65rem;
        width: 100%;
        object-fit: cover;
      }
    }
    &--description {
      padding: .24rem 1.5rem;
      font-weight: 500;
      .store-name {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: .4rem;

        @include for-size(phone-only) {
          text-align: center;
          margin-top: 1.4rem;
        }
      }

      .usaha-detail {
        @include for-size(phone-only) {
          padding-left: .6rem;
        }
        &--address {
          font-size: .9rem;
          color: var(--secondary);
        }
        &--tag {
          display: flex;
          align-items: center;
          font-size: .9rem;
          margin-bottom: .2rem;
          color: var(--secondary);
        }
      }
      .usahawan {
        color: #424950;
        @include for-size(phone-only) {
          padding-left: .6rem;
        }
        &--name {
          font-size: 1.2rem;
          margin-bottom: .2rem;
          font-weight: 600;
        }
        &--skpd {
          font-size: .9rem;
        }
      }
      .contact-me {
        @include for-size(phone-only) {
          padding-left: .6rem;
        }
      }
    }
  }

  .store-product {
    #page-content-catalog {
      padding-bottom: 1rem;
      .container-product {
        width: 100%;
        padding: 0;

        .show-msg, .location {
          font-weight: 500;
        }
      }
    }
  }

  #tab-store-info {
    &.tabs {
      .tab-actions {
        float: right;
        max-width: 65%;
      }
      .nav-tabs {
        border-bottom: none;
        margin-bottom: -5px;
        border-radius: $radius;
        transition: all .3s ease-in;
        justify-content: left;

        @include for-size(phone-only) {
          position: relative;
          z-index: 2;
          height: 3rem;
          overflow-y: hidden;
          display: flex;
          flex-wrap: nowrap;
          justify-content: flex-start;
        }

        .nav-link {
          color: rgb(66, 73, 80);
          transition: all .3s ease-in;
          border-radius: $radius;
          margin: 5px 0;
          padding: .3rem 1.2rem .3rem 0;
          font-weight: 600;
          font-size: .9rem;

          @include for-size(phone-only) {
            padding: .4rem .5rem;
            white-space: nowrap;
          }

          &:hover {
            border-color: transparent;
            color: $brand-color;
            background-color: $white;
          }
          &.active {
            transition: all .3s ease-in;
            font-weight: 600;
            color: lighten($brand-color, 2%);
            border-color: transparent;
            position: relative;

            &::before {
              content: '';
              background-color: lighten($brand-color, 2%);
              width: 35%;
              height: 4px;
              position: absolute;
              bottom: 0;
              border-radius: $radius;
            }
          }
        }
      }
      .tab-content {
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: $radius;

        .tab-pane {
          padding-left: 0;
          padding-right: 0;
          min-height: 49px;
        }
      }
    }

  }
  #store-product {
    &.tabs {
      .tab-actions {
        float: right;
        max-width: 65%;
      }
      .nav-tabs {
        border-bottom: none;
        margin-bottom: 15px;
        border-radius: $radius;
        transition: all .3s ease-in;
        justify-content: left;

        @include for-size(phone-only) {
          position: relative;
          z-index: 2;
          height: 3rem;
          overflow-y: hidden;
          display: flex;
          flex-wrap: nowrap;
          justify-content: flex-start;
        }

        .nav-link {
          color: rgb(66, 73, 80);
          transition: all .3s ease-in;
          border-radius: $radius;
          margin: 5px 0;
          padding: .5rem 0;
          font-weight: 600;
          font-size: 1.2rem;

          @include for-size(phone-only) {
            padding: .4rem .5rem;
            white-space: nowrap;
          }

          &:hover {
            border-color: transparent;
            color: $brand-color;
            background-color: $white;
          }
          &.active {
            transition: all .3s ease-in;
            font-weight: 600;
            color: lighten($brand-color, 2%);
            border-color: transparent;
            position: relative;

            &::before {
              content: '';
              background-color: lighten($brand-color, 2%);
              width: 35%;
              height: 4px;
              position: absolute;
              bottom: 0;
              border-radius: $radius;
            }
          }
        }
      }
      .tab-content {
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: $radius;

        .tab-pane {
          padding-left: 0;
          padding-right: 0;
        }
      }
    }
  }
}
</style>
