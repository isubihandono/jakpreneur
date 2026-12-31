<template>
  <div>
    <b-tabs content-class="mt-3" id="info-seller-product">
      <b-tab title="Info Usaha" active>
        <div class="info-usaha">
          <template v-if="hasProfilUsaha">
            <div class="d-flex justify-content-between">
              <div class="info-usaha--name" @click="filterBy(seller.profil_usaha.slug_path)">
                {{ seller.profil_usaha.nama_usaha }}
              </div>
            </div>
            <div class="info-usaha--address">
              <div class="address-label">Alamat</div>
              <div class="text-muted">
                <span>{{ seller.profil_usaha.alamat_usaha }}</span>
                <span>, RT. {{ seller.profil_usaha.no_rt }}</span>
                <span>, RW. {{ seller.profil_usaha.no_rw }},</span>
                <span>{{ seller.profil_usaha.kelurahan | titleCase }},</span>
                <span>{{ seller.profil_usaha.kecamatan | titleCase }},</span>
                <span>{{ seller.profil_usaha.kabupaten | titleCase }},</span>
              </div>
            </div>
            <div class="info-usaha--izin" v-if="perizinan">
              <div class="izin-label">Izin Usaha</div>
              <div class="izin-text">
                <i class="fe fe-award pr-1"></i> <span>{{ perizinan }}</span>
              </div>
              <template v-if="fullDetail">
                <template v-if="noIzin">
                  <div class="izin-label">Nomor Izin Usaha</div>
                  <div class="izin-detail mt-2">
                    {{ noIzin }}
                  </div>
                </template>
              </template>
            </div>
            <div class="contact-me">
              <div class="title">Hubungi Kami</div>
              <b-row class="item">
                <b-col lg="2" md="2" sm="2" class="label">Ponsel/WA</b-col>
                <b-col lg="9" md="9" sm="9" class="label"><a :href="`http://wa.me/${formatNumberID(seller.profil_usaha.ponsel)}?text=Saya%20tertarik%20dengan%20produk%20Anda%20yang%20dijual`" target="_blank" style="color:#0DC143;">{{ seller.profil_usaha.ponsel }} <fa-icon :icon="['fab', 'whatsapp']" class="ml-2"></fa-icon></a></b-col>
              </b-row>
              <div>
                <template v-for="web in seller.profil_usaha.websites">
                  <b-row class="item" :key="web.id" v-if="web.jenis.nama != 'Website'">
                    <b-col lg="2" md="2" sm="2" class="label">{{ web.jenis.nama }}</b-col>
                    <b-col lg="9" md="9" sm="9" class="link-url"><a :href="web.full_url" target="_blank">{{ web.url }}</a></b-col>
                  </b-row>
                  <b-row class="item" :key="web.id" v-else>
                    <b-col lg="2" md="2" sm="2" class="label">{{ web.jenis.nama }}</b-col>
                    <b-col lg="9" md="9" sm="9" class="link-url"><a :href="web.url" target="_blank">{{ web.url }}</a></b-col>
                  </b-row>
                </template>
              </div>
            </div>
          </template>
        </div>
      </b-tab>
      <b-tab title="Wirausahawan">
        <div class="detail-seller">
          <div class="seller-pict">
            <b-img :src="seller.peserta.photo"></b-img>
          </div>
          <div class="seller-name">
            {{ seller.peserta.nama }}
            <div class="seller-name--skpd">
              {{ seller.peserta.skpd.nama }}
            </div>
          </div>
        </div>
        <template v-if="fullDetail">
          <div class="detail-seller-extend">
            <div class="detail-title">Detail Wirausahawan</div>
            <b-row no-gutters>
              <b-col lg="6" sm="12">
                <div class="detail-item">
                  <div class="label">NIK</div>
                  {{ seller.peserta.nik }}
                </div>
                <div class="detail-item">
                  <div class="label">Alamat</div>
                  {{ seller.peserta.alamat }}
                </div>
              </b-col>
              <b-col lg="6" sm="12">
                <div class="detail-item">
                  <div class="label">Ponsel</div>
                  {{ seller.peserta.ponsel }}
                </div>
                <div class="detail-item">
                  <div class="label">Email</div>
                  {{ seller.peserta.email }}
                </div>
              </b-col>
            </b-row>
          </div>
        </template>
      </b-tab>
    </b-tabs>
  </div>
</template>

<script>
export default {
  name: 'SellerInfo',
  filters: {
    titleCase(value){
      if (!value) return ''
      value = _.lowerCase(value.toString())
      return _.startCase(value)
    },
  },
  props: {
    seller: {
      type: Object,
      default: () => {}
    },
    fullDetail: {
      type: Boolean,
      default: false
    },
  },
  computed: {
    hasProfilUsaha() {
      return !_.isEmpty(this.seller.profil_usaha) ? true : false
    },
    perizinan() {
      return this.seller?.peserta?.perizinan?.jenis_perizinan?.nama
    },
    noIzin() {
      return this.seller?.peserta?.perizinan?.nomor_izin
    }
  },
  methods: {
    formatNumberID(value){
      let first = value.charAt(0)
      if(first == 0) return 62 + value.slice(1)
      return value
    },
    filterBy(slug,) {
      return this.$router.push({name: 'show_store', params:{id:slug}})
    }
  }
}
</script>

<style lang="scss">
  @import '@sass/backend/_variables.scss';

  .detail-seller {
    display: flex;
    align-items: center;
    color: #424950;
    padding-left: .75rem;
    .seller-pict {
      box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.08);
      border-radius: .8rem;
      width: 85px;
      height: 85px;
      padding: 8px;
      img {
        width: 100%;
        object-fit: cover;
      }
    }
    .seller-name {
      padding-left: 1.4rem;
      font-size: 1.25rem;
      font-weight: 600;

      &--skpd {
        font-size: .9rem;
        font-weight: normal;
      }
    }
  }

  .detail-seller-extend {
    border-top: 1px solid #E4E5E9;
    margin-top: 1rem;
    padding: 1rem .8rem 0 .8rem;
    color: #424950;

    .detail-title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 1.2rem;
      position: relative;

      &::before {
        content: '';
        width: 10%;
        height: 4px;
        background-color: #f46a46;
        position: absolute;
        bottom: -5px;
        border-radius: 0.4rem;
      }
    }
    .detail-item {
      margin-bottom: .4rem;
      color: var(--secondary);
      .label {
        font-size: .75rem;
        color: #424950;
        font-weight: 600;
      }
    }
  }

  .contact-me {
    margin-top: 1rem;
    color: #424950;

    .title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: .8rem;
      position: relative;
      &::before {
        content: '';
        width: 10%;
        height: 4px;
        background-color: #f46a46;
        position: absolute;
        bottom: -5px;
        border-radius: 0.4rem;
      }
    }
    .label {
      color: #424950;
      font-weight: 600;
    }
  }

  .info-usaha {
    color: #424950;
    padding-left: .75rem;
    &--name {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: .25rem;
      transition: .3s ease-in-out;
      display: inline-block;

      &:hover {
        cursor: pointer;
        color: darken($color: $brand-color, $amount: 5%);
      }

    }
    &--category {
      font-size: .88rem;
      font-weight: 500;
      margin-top: .3rem;
      padding: .1rem .45rem;
      border-radius: .6rem;
      display: inline-flex;
      align-items: center;
      color: $brand-color;
      // background: lighten($color: $brand-color, $amount: 35%);
      // transition: .3s ease-in-out;
      color: var(--white);
      background: $brand-color;

      &:hover {
        cursor: pointer;
      }
    }
    &--address {
      font-size: .9rem;
      font-weight: 500;
      color: var(--secondary);
      .address-label {
        font-size: .75rem;
        font-weight: 600;
        color: #424950;
        line-height: 1;
        margin-top: .5rem;
        margin-bottom: 0;
      }
    }
    &--izin {
      font-size: .9rem;
      font-weight: 500;
      color: var(--secondary);
      margin-top: .8rem;
      .izin-label {
        font-size: .75rem;
        font-weight: 600;
        color: #424950;
        line-height: 1;
        margin-top: .5rem;
        margin-bottom: 0;
      }
      .izin-text {
        position: relative;
        display: inline-block;
        font-size: 0.85rem;
        color: var(--white);
        border-radius: 0.4rem;
        margin-top: 0.6rem;
        margin-right: 0.6rem;
        padding: 0.1rem 0.4rem;
        background: #425E92;
        overflow: hidden;
      }
    }
  }

  #info-seller-product {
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
          font-weight: 600;
          font-size: .95rem;

          @include for-size(phone-only) {
            padding: .4rem .5rem;
            white-space: nowrap;
          }

          &:hover {
            border-color: transparent;
            color: $brand-color;
            background-color: $white;
            // box-shadow: $box-shadow-hover-sm;
            // background-color: rgba(#E9EDF2, .3);
          }
          &.active {
            transition: all .3s ease-in;
            // background-color: lighten($brand-color, 2%);
            font-weight: 600;
            color: lighten($brand-color, 2%);
            border-color: transparent;
            // box-shadow: $box-shadow-smooth-sm;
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
          padding-left: .4rem;
          padding-right: .4rem;
        }
      }
    }
  }
</style>
