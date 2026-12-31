<template>
  <div>
    <template v-if="!isMobile">
      <section class="pt-0 pb-5">
        <b-container class="mt-0 pt-0 pelatihan">
          <b-row>
            <b-col lg="12" class="d-flex justify-content-center">
              <div class="page-title title-container text-center mx-auto">
                <h2 class="text-uppercase mt-n2">Pelatihan</h2>
                <small class="text-muted">Cek jadwal pelatihan untuk kembangkan usaha</small>
              </div>
            </b-col>
            <b-col lg="4" class="mx-auto">
              <div :class="`p-search-container ${!isMobile ? 'mt-3' : ''}`">
                <b-input
                  v-model="search"
                  class="search-input"
                  autocomplete="off"
                  @keyup="onSearchPelatihan"
                  placeholder="Ketik untuk mencari pelatihan"
                >
                </b-input>
              </div>
            </b-col>
          </b-row>
          <b-row class="pelatihan-content d-flex justify-content-center mt-4">
            <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
            <template v-if="hasResult">
              <b-card
                no-body
                v-for="pelatihan in pelatihans"
                :key="pelatihan.id"
                class="overflow-hidden mt-1 mb-3 mr-1 ml-1 pelatihan-card"
              >
                <div>
                  <b-row no-gutters>
                    <b-col md="4" class="img-wrapper">
                      <template v-if="pelatihan.is_pelatihan_ksbb == true">
                        <div class="badge-ksbb">KSBB</div>
                        <b-card-img :src="pelatihan.url_poster" :alt="pelatihan.nama" class="rounded-0"></b-card-img>
                      </template>
                      <template v-else>
                        <b-card-img :src="pelatihan.poster" :alt="pelatihan.nama" class="rounded-0"></b-card-img>
                      </template>
                      <div class="date" v-b-tooltip.hover :title="pelatihan.tanggal_mulai | formatDateFull">
                        <div class="date-only">{{ pelatihan.tanggal_mulai | filterDateOnly }}</div>
                        <div class="month-only">{{ pelatihan.tanggal_mulai | filterMonthOnly }}</div>
                      </div>
                    </b-col>
                    <b-col md="8">
                      <b-card-body>
                        <b-card-title class="text-left mb-2">
                          <div class="text-capitalize">{{ pelatihan.nama }}</div>
                        </b-card-title>
                        <small class="font-weight-600 text-muted">Deskripsi :</small>
                        <b-card-text
                          class="text-left mb-1 description"
                        >
                          <template v-if="(pelatihan.keterangan != '<p>null</p>' && pelatihan.keterangan != null)">
                            {{ pelatihan.keterangan | strippedContent }}
                          </template>
                          <template v-else>
                            Tidak ada deskripsi
                          </template>
                        </b-card-text>
                        <b-badge
                          pill
                          class="show-detail float-right mb-3 mt-2 p-2"
                          @click="showDetailPelatihan(pelatihan.slug_path)"
                        ><i class="fe fe-chevrons-right"></i> Lihat Detail</b-badge>
                      </b-card-body>
                    </b-col>
                  </b-row>
                </div>
              </b-card>
            </template>
            <template v-else>
              <div class="p-5 m-4 text-center" v-if="!hasResult && search">
                <error-message
                  message="Pelatihan yang anda cari tidak ditemukan!"
                  :font-size="22"
                  image="/assets/jakpreneur/no-product.svg"
                  :image-size="360"
                ></error-message>
                <!-- <b-img src="/assets/jakpreneur/no-product.svg" width="360" alt="No Data"></b-img>
                <div class="h3 mt-3 mb-1 font-weight-normal">Mohon Maaf</div>
                <div class="h4 mt-0 font-weight-normal">Pelatihan yang anda cari tidak ditemukan..</div> -->
              </div>
              <div class="p-5 m-4 text-center" v-else>
                <error-message
                  message="Nantikan pelatihan-pelatihan menarik dari kami."
                  :font-size="22"
                  image="/assets/jakpreneur/tahapan/3.svg"
                  :image-size="360"
                ></error-message>
                <!-- <b-img src="/assets/jakpreneur/tahapan/3.svg" width="360" alt="No Data"></b-img>
                <div class="h5 mt-4 font-weight-normal">Nantikan pelatihan-pelatihan menarik dari kami. <br>Disini kita bisa belajar lebih banyak tentang ilmu-ilmu wirausaha dari para ahlinya secara gratis.</div> -->
              </div>
            </template>
          </b-row>
          <b-row class="d-flex justify-content-center" v-if="hasResult">
            <div class="mt-3">
              <b-pagination
                v-model="currentPage"
                :total-rows="totalRows"
                :per-page="perPage"
                @input="onContextChanged"
                aria-controls="my-table"
              ></b-pagination>
            </div>
          </b-row>
        </b-container>
      </section>
    </template>

    <template v-if="isMobile">
      <div id="is-mobile-content">
        <div class="jumbotron jumbotron-fluid">
          <div class="container text-center">
            <img src="/assets/jakpreneur/tahapan/img_pelatihan.webp" alt="" class="icon-head-jumbotron">
          </div>
        </div>
        <div class="box-content">
          <div class="container">
            <b-row>
              <b-col lg="12" class="d-flex justify-content-center">
                <div class="text-center">
                  <h2 class="text-uppercase" style="margin-bottom: 0;">Pelatihan</h2>
                  <small class="text-muted" style="margin-bottom: 0;">Cek jadwal pelatihan untuk kembangkan usaha</small>
                </div>
              </b-col>
              <b-col lg="4" class="mt-3">
                <div class="p-search-container">
                  <b-input
                    v-model="search"
                    class="search-input"
                    autocomplete="off"
                    @keyup="onSearchPelatihan"
                    placeholder="Ketik untuk mencari pelatihan"
                  >
                  </b-input>
                </div>
              </b-col>
            </b-row>

            <template v-if="loading">
              <skeleton-loading
                v-if="loading"
                :loading="loading"
                :counts="3"
                width="400"
                height="300"
                type="single-full">
              </skeleton-loading>
            </template>
            <template v-else>
              <b-row class="d-flex justify-content-center mt-2">
                <template v-if="hasResult">
                  <b-card
                    no-body
                    v-for="pelatihan in pelatihans"
                    :key="pelatihan.id"
                    class="overflow-hidden mt-3 pelatihan-card ripple"
                  >
                    <div>
                      <b-row no-gutters>
                        <b-col cols="4" class="img-wrapper">
                          <template v-if="pelatihan.is_pelatihan_ksbb == true">
                            <b-card-img :src="pelatihan.url_poster" :alt="pelatihan.nama" class=""></b-card-img>
                          </template>
                          <template v-else>
                            <b-card-img :src="pelatihan.poster" :alt="pelatihan.nama" class=""></b-card-img>
                          </template>
                          <div class="date" v-b-tooltip.hover :title="pelatihan.tanggal_mulai | formatDateFull">
                            <div class="date-only">{{ pelatihan.tanggal_mulai | filterDateOnly }}</div>
                            <div class="month-only">{{ pelatihan.tanggal_mulai | filterMonthOnly }}</div>
                          </div>
                        </b-col>
                        <b-col cols="8">
                          <b-card-body>
                            <b-card-title class="text-left mb-2">
                              <div>{{ pelatihan.nama }}</div>
                            </b-card-title>
                            <b-card-text v-if="pelatihan.keterangan != '<p>null</p>'" class="text-left mb-1 description" v-html="pelatihan.keterangan"></b-card-text>
                          </b-card-body>
                        </b-col>
                        <b-badge
                          pill
                          class="show-detail float-right p-2"
                          @click="showDetailPelatihan(pelatihan.slug_path)"
                        ><i class="fe fe-chevrons-right"></i> Lihat Detail</b-badge>
                      </b-row>
                    </div>
                  </b-card>
                </template>
                <template v-else>
                  <div class="p-5 m-4 text-center" v-if="!hasResult && search">
                    <error-message
                      message="Pelatihan yang anda cari tidak ditemukan!"
                      :font-size="16"
                      image="/assets/jakpreneur/no-product.svg"
                      :image-size="260"
                    ></error-message>
                  </div>
                  <div class="p-5 m-4 text-center" v-else>
                    <error-message
                      message="Nantikan pelatihan-pelatihan menarik dari kami."
                      :font-size="16"
                      image="/assets/jakpreneur/tahapan/3.svg"
                      :image-size="260"
                    ></error-message>
                  </div>
                </template>
              </b-row>
              <b-row class="d-flex justify-content-center" v-if="hasResult">
                <div class="mt-3">
                  <b-pagination
                    v-model="currentPage"
                    :total-rows="totalRows"
                    :per-page="perPage"
                    @input="onContextChanged"
                    aria-controls="my-table"
                  ></b-pagination>
                </div>
              </b-row>
            </template>
          </div>
        </div>
      </div>
    </template>

    <b-modal
      v-model="showDetail"
      id="modal-detail"
      class="modal-detail"
      hide-header
      hide-footer
      centered
      size="md"
    >
      <b-card>
        <b-row no-gutters>
          <div class="close-modal" @click="showDetail = false">
            <i class="fe fe-x"></i>
          </div>
          <b-col lg="12" md="12" sm="12" class="p-3">
            <template v-if="detail.is_pelatihan_ksbb == true">
              <b-card-img :src="detail.url_poster" :alt="detail.nama_pelatihan" class="rounded-0"></b-card-img>
            </template>
            <template v-else>
              <b-card-img :src="detail.poster" :alt="detail.nama" class="rounded-0"></b-card-img>
            </template>
          </b-col>
          <b-col lg="12" md="12" sm="12" class="pl-4 pr-4 pt-1 pb-1">
            <b-card-body class="mt-0">
              <b-card-title class="text-left mb-0">
                <div class="mb-0 truncate">{{ detail.nama }}</div>
                <div class="sub-title text-muted text-left">
                  <i class="fe fe-calendar"></i>
                  {{ detail.tanggal_mulai | formatDateFull }}
                  <span v-if="detail.tanggal_selesai === '0000-00-00 00:00:00'">
                    {{ null }}
                  </span>
                  <span v-else>
                    - {{ detail.tanggal_selesai | formatDateFull }}
                  </span>
                </div>
              </b-card-title>
              <b-card-text class="text-left mb-1">
                <read-more
                  v-if="detail.keterangan != '<p>null</p>'"
                  class="description"
                  more-str="read more"
                  :text="detail.keterangan"
                  link="#"
                  less-str="read less"
                  :max-chars="275">
                </read-more>
              </b-card-text>
            </b-card-body>
          </b-col>
          <b-col lg="12" md="12" sm="12" class="p-3">
            <div class="footer-button">
              <b-button
                variant="light"
                pill
                size="md"
                class="btn-login"
                @click="doLihatDetail(detail.slug_path, 'login')"
              >Masuk</b-button>
              <b-button
                variant="warning"
                pill
                size="md"
                class="btn-register"
                @click="doLihatDetail(detail.slug_path, 'daftar')"
              >Daftar</b-button>
            </div>
          </b-col>
        </b-row>
      </b-card>
    </b-modal>
  </div>
</template>

<script>
import moment from 'moment'
import _ from 'lodash'
// moment.locale('id')

export default {
  filters: {
    filterDateOnly(value) {
      if (value) {
        return moment(String(value)).format('DD')
      }
    },
    filterMonthOnly(value) {
      if (value) {
        return moment(String(value)).format('MMM')
      }
    },
    strippedContent: function(string) {
      return string.replace(/<\/?[^>]+>/ig, " ");
    }
  },
  data() {
    return {
      loading: false,
      showDetail: false,
      perPage: 12,
      currentPage: 1,
      totalRows: null,
      total: null,
      search: null,
      direction: 'desc', //asc or desc
      sortBy: 'ref_pelatihan_kolaborator.created_at',
      pelatihans: [],
      detail: []
    }
  },
  computed: {
    hasResult: function() {
      if(this.total > 0) return true
      return false
    },
    hasDetail() {
      return _.isEmpty(this.detail) ? false : true
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    },
  },
  watch: {
  },
  created() {
    window.addEventListener('scroll', this.handleScroll);
    this.fetchData(this.sortBy)
  },
  destroyed () {
    window.removeEventListener('scroll', this.handleScroll);
  },
  methods: {
    handleScroll(evt) {
      if(this.isMobile) {
        if (window.scrollY > 30) {
          document.getElementsByClassName("icon-head-jumbotron")[0].style.transform = "scale(.9)";
        } else {
          document.getElementsByClassName("icon-head-jumbotron")[0].style.transform = "scale(1)";
        }
      }
    },
    async doLihatDetail(slug, type) {
      //emulasikan ajax call
      try {
        let routing = this.$app.route('admin.pelatihan-ksbb.details', {
          record: slug
        })
        let redirectTo = 'pelatihan-ksbb/detail/'+slug
        //jika belum login maka arahkan agar login terlebih dahulu
        if (this.isEmptyObject(this.$app.user)) {
          if (type == 'login') {
            this.$router.push({ name: 'login', query: { redirect: redirectTo } })
          } else {
            this.$router.push({ name: 'daftar' })
          }
        } else {
          this.$router.replace(routing.toString())
        }
      } catch (error) {
        this.$app.error(error)
      }
    },
    onContextChanged() {
      this.onSearchPelatihan()
    },
    async fetchData(sortBy) {
      this.loading = true
      let apiURL = this.$app.route('api.kolaborator.search-ksbb')

      let { data } = await this.$http.get(apiURL, {
        params: {
          paging: this.paging,
          page: this.currentPage,
          perPage: this.perPage,
          column: sortBy,
          direction: this.direction,
          search: this.search,
        }
      })
      .finally(() => (
        this.loading = false
      ))

      this.pelatihans = data.data
      this.currentPage = data.meta.current_page
      this.totalRows = data.meta.total
      this.total = data.meta.total
    },
    onSearchPelatihan: _.debounce(function (e) {
      this.fetchData(this.sortBy)
    }, 500),
    async showDetailPelatihan(id) {
      let pelatihan = await _.filter(this.pelatihans, ['slug_path', id]);
      this.detail = pelatihan.pop()

      if(this.showDetail) return this.showDetail = false
      return this.showDetail = true
    }
  }
}
</script>

<style lang="scss">
  .p-search-container {
    &:before {
      color: lightgray;
      font-family: 'feather' !important;
      font-size: 1.2rem;
      line-height: 1.5;
      content: "\E9BF";
      position: absolute;
      top: calc(.65em + 0.75rem + 2px);
      left: 30px;
      z-index: 1;
      @include for-size(phone-only) {
        top: calc(.2em + 0.2rem + 2px);
        left: 25px;
      }
    }
    .search-input {
      line-height: 25px !important;
      position: relative;
      padding: 1.5rem 2.6rem 1.5rem 3.25rem;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      border: 1px solid rgb(255, 255, 255) !important;
      border-radius: 10px !important;
      @include for-size(phone-only) {
        line-height: 23px !important;
        padding: 1.2rem 2.4rem 1.2rem 2.7rem;
      }

      &:focus {
        border: 1px solid rgb(255, 255, 255) !important;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

        &::placeholder {
          color: rgb(255, 255, 255);
        }
      }
      &::placeholder {
        font-size: .95rem;
        transition: all .5s;
        color: rgb(211, 211, 211);
      }
    }
  }

  .pelatihan {
    .page-title {
      padding-left: 9.3rem !important;
      padding-right: 9.3rem !important;
      position: relative;
      h2 {
        position: relative;
        margin-bottom: 0 !important;
        font-weight: bold;
      }
    }
    .title-container {
      padding: 1rem 1.8rem;
      display: inline-block;
    }
    .title-img {
      width: 100px;
      height: 125px;
      background-position: top;
      background-size: cover;
      position: absolute;
      border-radius: 25px;
      top: -38px;
      &.maskot-male {
        background-image: url('/assets/jakpreneur/maskot-male.png');
        right: 13px;
      }
    }
    .pelatihan-content {
      .date {
        position: absolute;
        padding: .5rem .55rem;
        bottom: 12px;
        right: 12px;
        background-color: rgba(255, 255, 255, 0.8);
        font-weight: bold;
        text-align: center;
        width: 55px;
        height: 55px;
        border-radius: 100%;
        text-transform: uppercase;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        .date-only {
          padding-top: 1px;
          font-size: 1.5rem;
          color: #0B2256;
        }
        .month-only {
          font-size: .8rem;
          color: #0B2256;
        }
      }
      padding: 0 3rem;
      .pelatihan-card {
        border-radius: .7rem !important;
        overflow: hidden;
        min-width: 390px;
        max-width: 390px;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: none;
        transform: scale(.95, .95);
          &::after {
            content: "";
            border-radius: 5px;
            position: absolute;
            z-index: -1;
            top: 0;
            left: 0;
            opacity: 0;
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
          }
          &:hover {
            box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
            &::after{
              opacity: 1;
            }
          }

        .card-body {
          padding: 1rem;
        }
        .card-title {
          .sub-title {
            font-size: .8rem;
          }
          font-size: 1.2rem;
          font-weight: 600;
          line-height: 18px;
          display: -webkit-box;
          -webkit-line-clamp: 3;
          -webkit-box-orient: vertical;
          overflow: hidden;
        }
        $font-size: .8rem;
        $line-height: 1.5;
        $lines-to-show: 2;

        .description {
          font-size: $font-size;
          text-align: justify;
          display: -webkit-box;
          -webkit-line-clamp: $lines-to-show;
          -webkit-box-orient: vertical;
          overflow: hidden;
          line-height: $line-height;
          max-height: 58px;
          max-height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
          p {
            line-height: 1.5;
          }
        }
        .img-wrapper {
          height: 13rem;
          max-height: 13rem;
          overflow: hidden;
          background-color: #DFF1FF;
          .card-img {
            height: 100%;
            object-fit: cover;
            object-position: top center;
          }
        }

        .show-detail {
          cursor: pointer;
          color:rgba(247, 107, 58, 1);
          background-color: rgba(255, 255, 255, 1);
          border:1px solid rgba(247, 107, 58, 1);
          background-size: 200% 100%;
          background-image: linear-gradient(to right, transparent 50%, rgba(247, 107, 58, 1) 50%);
          transition: background-position .3s cubic-bezier(0.19, 1, 0.22, 1) .1s, color .5s ease 0s, background-color .5s ease;
          position: absolute;
          bottom: 2px;
          right: 2px;
          &:hover{
            color:rgba(255, 255, 255, 1);
            background-color:rgba(247, 107, 58, 1);
            background-position: -100% 100%;
          }
        }
      }
    }

    .page-item {
      .page-link {
        margin:1.5px;
        border-radius: 5px !important;
        border: none !important;
        padding: 0.8rem 1.05rem;
        color: #F76B3A !important;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px 0px;
      }
      &.active {
        .page-link {
          padding: 0.8rem 1.05rem;
          border-radius: 8px !important;
          color: #fff !important;
          background-color: #F76B3A !important;
        }
      }
      &.disabled {
        .page-link {
          color: rgb(182, 182, 182) !important;
        }
      }
    }
  }

  #modal-detail {
    .modal-content {
      border: none;
      border-radius: 1rem;
      padding: 0;
      box-shadow: 0 5px 13px rgba(0,0,0,0.2);
      .close-modal {
        position: absolute;
        top: 20px;
        right: 20px;
        cursor: pointer;
        color: #F76B3A;
        transition: all .25s ease-in-out;
        z-index: 9;

        &:hover {
          transform: rotate(180deg) scale(1.2);
        }

        i {
          font-size: 2.3rem;
          font-weight: bold;
        }
      }
      .modal-body {
        padding: 0;
        .card {
          padding: 0;
          margin: 0;
          box-shadow: none;
          .view-detail {
            i {
              cursor: pointer;
              padding: 0 .6rem;
              font-size: 2rem !important;
            }
          }
          .card-body {
            padding: 0;
            .card-title {
              .truncate {
                font-size: 1.2rem;
                text-align: justify;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
                line-height: 1.2;
                max-height: 1.2rem*1.2*3; /* Fallback for non-webkit */
              }
            }
            .sub-title {
              font-size: .95rem;
            }
            .description {
              line-height: 20px;
              p {
                line-height: 20px;
              }
              span {
                #readmore {
                  float: right;
                  text-transform: capitalize;
                }
              }
            }
            .card-text {
              font-size: .8rem;
            }
            .lokasi {
              cursor: pointer;
            }
            .footer-button {
              position: relative;
              text-align: center;
              .btn {
                width: 35%;
              }
              .btn-login {
                background: #f6f6f6 !important;
                border-color: #f6f6f6 !important;
                color: #2c2c2c !important;
                box-shadow: none !important;
                margin-top: .5rem;
                margin-bottom: .5rem;
                &:hover {
                  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2) !important;
                }
              }
              .btn-register {
                background: #f46a46 !important;
                border-color: #f46a46 !important;
                color: #fff !important;
                box-shadow: none !important;
                margin-top: .5rem;
                margin-bottom: .5rem;
                &:hover {
                  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.2) !important;
                }
              }
            }
            @media (max-width: 991px) {
              .footer-button {
                bottom: 15%;
                text-align: center;
                .btn {
                  width: 35%;
                }
              }
            }
          }
          .card-img {
            border-radius: .6rem;
            height: 100%;
            min-height: 20rem;
            overflow: hidden;
            box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            a {
              img {
                height: 100%;
                object-fit: cover;
              }
            }
            &:hover {
              box-shadow: 0 5px 13px rgba(0,0,0,0.2);
            }
          }
        }
      }
      .modal-header {
        border-bottom: none;
      }
    }
  }
  .swal-wide{
    width:550px !important;
    padding: 1.3rem !important;
  }

  // style mobile only
  #is-mobile-content{
    .jumbotron {
      background: #DFF1FF;
      padding-top: 0;
      margin-top: 0%;
      .icon-head-jumbotron{
        margin-top: .7%;
        width: 45%;
        transition : all ease-in .2s;
        transform-origin : 50% 100%;
      }
    }

    .box-content{
      background-color: white;
      border-top-left-radius: 2.5rem !important;
      border-top-right-radius: 2.5rem !important;
      box-shadow: rgba(0, 0, 0, 0.1) 0px -2px 6px -2px;
      margin-top: -14%;
      min-height: 200px;
      padding: 20px 0;
      position: relative;
      z-index: 1;
    }

    .pelatihan-card {
      border-radius: .7rem !important;
      overflow: hidden;
      min-width: 98%;
      width: 98%;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
      transform: scale(.95, .95);
      border: none;
      .card-title {
        font-size: 1.35rem;
        font-weight: 600;
        line-height: 1.2;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
      }
      .description {
        font-size: .9rem;
        text-align: justify;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.5;
        max-height: 50px;
        p {
          line-height: 1.5;
        }
      }
      .img-wrapper {
        height: 12rem;
        max-height: 12rem;
        width: 400px;
        overflow: hidden;
        .card-img {
          height: 100%;
          object-fit: cover;
        }
      }

      .date {
        position: absolute;
        padding: .5rem .55rem;
        background-color: rgba(255, 255, 255, 0.8);
        bottom: 10px;
        right: 10px;
        font-weight: bold;
        text-align: center;
        width: 55px;
        height: 55px;
        border-radius: 100%;
        text-transform: uppercase;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        .date-only {
          padding-top: 1px;
          font-size: 1.5rem;
        }
        .month-only {
          font-size: .8rem;
        }
      }

      .show-detail {
        cursor: pointer;
        color:#fff;
        background-color: #1DD8A3;
        border:1px solid #1DD8A3;
        background-size: 200% 100%;
        background-image: linear-gradient(to right, transparent 50%, #1DD8A3 0%);
        transition: background-position .3s cubic-bezier(0.19, 1, 0.22, 1) .1s, color .5s ease 0s, background-color .5s ease;
        position: absolute;
        bottom: 15px;
        right: 5px;
        &:hover{
          color:rgba(255, 255, 255, 1);
          background-color:#1DD8A3;
          background-position: -100% 100%;
        }
      }
    }

    .page-item {
      .page-link {
        margin:1.5px;
        border-radius: 5px !important;
        border: none !important;
        padding: 0.8rem 1.05rem;
        color: #dff1ff !important;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px 0px;
      }
      &.active {
        .page-link {
          padding: 0.8rem 1.05rem;
          border-radius: 8px !important;
          color: #fff !important;
          background-color:  rgb(29, 216, 163) !important;
        }
      }
      &.disabled {
        .page-link {
          color: rgb(29, 216, 163) !important;
        }
      }
    }
  }

  .badge-ksbb {
    position: absolute;
    top: 0;
    left: 0;
    background-color: rgba(244, 105, 70, .8);
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 2px 0px;
    color: var(--white);
    padding: .25rem .65rem;
    border-radius: 0 .6rem .6rem 0;
  }
</style>
