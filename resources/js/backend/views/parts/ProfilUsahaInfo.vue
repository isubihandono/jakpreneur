<template>
  <div class="header">
    <div class="icon-store">
      <b-img class="logo-store" src="/assets/jakpreneur/jakpreneur-icon.png"></b-img>
    </div>
    <h4 class="mb-2">{{ model.nama_usaha | capitalize }}</h4>
    <div class="address">
      <span class="district">{{ model.kecamatan | capitalize }} / </span> <span class="city"><i class="fe fe-map-pin"></i> {{ model.kabupaten | capitalize }}</span>
      <div>
        <small>{{ model.jenis_usaha ? model.jenis_usaha.nama : null }}</small>
      </div>
    </div>
    <div class="pt-1 pl-4 pr-4 pb-3">
      <b-row no-gutters class="store-detail mt-3">
        <b-col cols="6">
          <div class="title-small">Mulai Beroperasi</div>
          {{ model.mulai_beroperasi | formatDateFull }}
        </b-col>
        <b-col cols="6">
          <div class="title-small">Jumlah Produk</div>
          {{ model.jumlah_produk }} Produk
        </b-col>
      </b-row>
    </div>
  </div>
</template>

<script>
import form from '../../mixins/form'

export default {
  name: 'ProfilUsahaInfo',
  filters: {
    capitalize: function (text) {
      if (!text) return ''
      let wordsArray = text.toLowerCase().split(' ')
      let capsArray = []

      wordsArray.forEach(word => {
          capsArray.push(word[0].toUpperCase() + word.slice(1))
      });

      return capsArray.join(' ')
    },
  },
  mixins: [form],
  props: {
    model: {
      type: Object
    }
  },
  created() {
    // console.log(this.model);
  }
}
</script>

<style lang="scss">
.profil-usaha-detail {
  .inner {
    padding-top: 0;
    color: rgb(49, 38, 81);

    .header {
      &>* {
        color: rgb(49, 38, 81);
      }
      text-align: center;
      // margin-bottom: 1rem;
      .icon-store {
        margin: auto;
        margin-bottom: 15px;
        width: 73px;
        height: 73px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0px 8px 25px -12px rgba(151,163,184, .5);
        .logo-store {
          margin-top: 0px;
          width: 100%;
          height: auto;
          object-fit: cover;
          object-position: center;
        }
      }
      .district {
        font-weight: 500;
      }
      .address {
        font-size: .85rem;
      }
      .store-detail {
        box-shadow: 0px 8px 25px -12px rgba(151,163,184, .5);
        padding: .8rem;
        border-radius: 15px;
        font-size: 1rem;
        font-weight: 500;
        color: rgb(49, 38, 81);
        .title-small {
          font-weight: normal;
          font-size: .8rem;
          color: #B8B8BF;
          margin-bottom: .2rem;
        }
      }
    }

    .content {
      padding: 0 1rem;
      .katalog-action {
        margin-top: -40px;
      }
      .tabs {
        .nav-tabs {
          border-bottom: 0;
          .nav-item {
            .nav-link {
              color: rgb(49, 38, 81);
              padding: 0 .6rem .3rem .6rem;
              transition: all .3s ease-in;
              border-radius:10px;
              margin-right:10px;
              font-size: 1rem;
              font-weight: 500;
              position: relative;

              &.active {
                color: rgb(244, 106, 70);
                transition: all .3s ease-in;
                border-color: var(--white);

                &:focus {
                  border-color: var(--white);
                }
                &:before {
                  width: 90%;
                  opacity: 1;
                }
              }
              &:before {
                content: "";
                position: absolute;
                bottom: -1px;
                left: 5%;
                width: 0%;
                height: 3px;
                margin: 2px 0 0;
                transition: all 0.2s ease-in-out;
                transition-duration: .3s;
                opacity: 0;
                background-color: #f46a46;
              }

              &:hover {
                border-color: var(--white);
              }
            }
          }
        }
        .tab-content {
          border: none;
          .tab-pane {
            padding: 0;

            .info-profil-usaha {
              .list-group {
                .list-group-item {
                  border: none;
                  padding: 0.6rem .9rem;
                }
              }
            }
          }
        }
      }
    }
  }
}
</style>
