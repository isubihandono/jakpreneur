<template>
  <div>
    <section id="page-pelatihan" class="pt-0 pb-4 page-pelatihan-detail">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <template v-if="!isEmptyObject(pelatihan)">
        <b-container>
          <div class="">
            <b-row>
              <b-col cols="12" lg="8">
                <b-img
                  class="event-wrapper"
                  title="Klik gambar untuk memperbesar"
                  :src="pelatihan ? pelatihan.original_image_banner : ''"
                  height="560px"
                  width="700px"
                  @click="showBanner = !showBanner">
                </b-img>
              </b-col>
              <b-col cols="12" lg="4">
                <br>
                <div v-if="isMobile" class="detail-event">
                  <div style="line-height:1.3" class="mb-1 font-weight-600">Nama Pelatihan :</div>
                  <div class="detail-title">{{ pelatihan.nama }}</div>
                  <div class="detail-title">Penyelenggara</div><br>
                  <div class="detail-desc">
                    <div class="event-organizer">
                      <div style="line-height:1.3" class="mb-1 font-weight-600">Penyelenggara</div>
                      <div>{{ pelatihan.skpd.nama }}</div>
                    </div><br>
                    <div class="detail-event">
                      <div style="line-height:1.3" class="mb-1 font-weight-600">Deskripsi</div>
                      <div class="detail-desc" v-html="pelatihan.keterangan"></div>
                    </div><br>
                  </div>
                  <div class="detail-event">
                  <div class="detail-sub-title font-weight-normal">Jadwal Pendaftaran : </div>
                    <div class="detail-sub-title font-weight-bold">
                      <i class="fe fe-calendar mr-2"></i>
                      {{ pelatihan.berkas_mulai | formatDateNoTime }}
                    </div>
                  <div class="detail-sub-title font-weight-normal">Jadwal Pelaksanaan : </div>
                    <div class="detail-sub-title font-weight-bold">
                      <i class="fe fe-calendar mr-2"></i>
                      {{ pelatihan.jadwal_aktif[0].selesai | formatDateNoTime }}
                    </div><br>
                  </div>
                  <div class="detail-event">
                    <div class="detail-desc">
                      <div class="detail-sub-title font-weight-normal">Pelaksanaan :</div>
                      <div class="detail-desc font-weight-bold mb-2 text-success">
                        <i class="fe fe-globe mr-1"></i>Online
                      </div>
                      <div class="location-place font-weight-600 mb-2"><i class="fe fe-map-pin mr-1"></i>Location Unknown</div>
                      <div class="location-detail">{{ pelatihan.lokasi }}</div><hr>
                    </div>
                    <div class="card-title">
                      <div class="btn-group">
                        <a href="/login" class="btn btn-primary active">
                          <i class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></i> Daftar Pelatihan
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-if="!isMobile" class="event-wrapper">

                  <div style="line-height:1.3" class="mb-1 font-weight-600">Nama Pelatihan :</div>
                  <div class="event-name">{{ pelatihan.nama }}</div><br>
                  <div class="event-organizer">
                    <div style="line-height:1.3" class="mb-1 font-weight-600">Penyelenggara</div>
                    <div>{{ pelatihan.skpd.nama }}</div>
                  </div><br>
                  <div class="detail-event">
                    <div style="line-height:1.3" class="mb-1 font-weight-600">Deskripsi</div>
                    <div class="detail-desc" v-html="pelatihan.keterangan"></div>
          </div><br>
            <div class="detail-event">
              <div class="detail-sub-title font-weight-normal">Jadwal Pendaftaran : </div>
                    <div class="detail-sub-title font-weight-bold">
                      <i class="fe fe-calendar mr-2"></i>
                      {{ pelatihan.berkas_mulai | formatDateNoTime }}
                    </div>
                  <div class="detail-sub-title font-weight-normal">Jadwal Pelaksanaan : </div>
                    <div class="detail-sub-title font-weight-bold">
                      <i class="fe fe-calendar mr-2"></i>
                      {{ pelatihan.jadwal_aktif[0].selesai | formatDateNoTime }}
                    </div>
                  </div><br>
                  <div class="detail-event">
                    <div style="line-height:1.3" class="mb-1 font-weight-600">Lokasi Event</div>
                    <div class="detail-desc">
                      <div class="detail-sub-title font-weight-normal">Pelaksanaan :</div>
                      <div class="detail-desc font-weight-bold mb-2 text-success">
                        <i class="fe fe-globe mr-1"></i>Online
                      </div>
                      <div class="location-place font-weight-600 mb-2"><i class="fe fe-map-pin mr-1"></i>Location Unknown</div>
                    <div class="location-detail">{{ pelatihan.lokasi }}</div><hr>
                  </div>
                  <div class="detail-event">
                    <div class="card-title">
                      <div class="btn-group">
                        <a href="/login" class="btn btn-primary active">
                          <i class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></i> Daftar Pelatihan
                        </a>
                      </div>
                    </div>
                  </div>
                  
                  </div>
                </div>
              </b-col>
            </b-row>
                       
          </div>
        </b-container>
      </template>
      <template v-else>
        <error-message
          v-if="!loading"
          message="Pelatihan tidak ditemukan!"
          :font-size="22"
          image="/assets/jakpreneur/question.svg"
          :image-size="385"
        ></error-message>
      </template>
    </section>
    <b-modal
      v-model="showBanner"
      id="modal-show-image"
      size="xl"
      hide-footer
      centered
    >
      <template slot="default">
        <b-img fluid-grow :src="pelatihan ? pelatihan.original_image_banner : ''"></b-img>
      </template>
    </b-modal>
  </div>
</template>

<script>
import moment from 'moment';

export default {
  name: 'PelatihanDetail',
  props: ['id'],
  data() {
    return {
      pelatihan: [],
      loading: false,
      showBanner: false,
    }
  },
  computed: {
    hasGambar() {
      if (this.pelatihan == null) return false
      return typeof this.pelatihan.original_image !== 'undefined'
    },
    penyelenggara() {
      if (this.pelatihan == null) return
      return !_.isEmpty(this.pelatihan.penyelenggara) ? this.pelatihan.penyelenggara.nama : this.pelatihan.nama_penyelenggara
    },
    pendaftaran() {
      if (this.pelatihan == null) return
      let result = ''
      let daftar_start = this.pelatihan.pendaftaran_mulai
      let daftar_end = this.pelatihan.pendaftaran_selesai
      moment.locale('id')
      if(!moment(daftar_start).isValid()) return null

      if(!moment(daftar_start).isSame(daftar_end, 'year')) {
        result = moment(String(daftar_start)).format('DD MMMM YYYY')+' - '+moment(String(daftar_end)).format('DD MMMM YYYY')
      }
      else {
        result = moment(String(daftar_start)).format('DD MMMM')+' - '+moment(String(daftar_end)).format('DD MMMM YYYY')
      }
      return result
    },
    pelaksanaan() {
      if (this.pelatihan == null) return
      let result = ''
      let start = this.pelatihan.jadwal_pelaksanaan_mulai
      let end = this.pelatihan.jadwal_pelaksanaan_selesai
      moment.locale('id')

      if(!moment(start).isSame(end, 'year')) {
        result = moment(String(start)).format('DD MMMM YYYY')+' - '+moment(String(end)).format('DD MMMM YYYY')
      }
      else {
        result = moment(String(start)).format('DD MMMM')+' - '+moment(String(end)).format('DD MMMM YYYY')
      }
      return result
    },
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created() {
    this.fetchAcara()
  },
  methods: {
    getDefaultImage() {
      return this.$app.app_url + '/images/acara.png'
    },
    async fetchAcara() {
      this.loading = true
      let { data } = await this.$http
        .get(this.$app.route('api.pelatihan.pelatihan-detail', { id: this.id }))
        .finally(() => (this.loading = false))
      this.pelatihan = data
    }
  }
}
</script>


<style lang="scss">
@import '@sass/backend/_breakpoint.scss';
@import '@sass/backend/_variables.scss';

.page-pelatihan-detail {
  color: rgb(68, 66, 98);
  min-height: 50vh;
  .container {
    width: 75%;
    // @include for-size(phone-only) {
    //   width: 100% !important;
    // }
  }
  .event-detail-header{
    overflow: hidden;
    min-height: 360px;
    max-height: 360px;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    border-radius: 10px;
    position: relative;

    @include for-size(phone-only) {
      min-height: 210px;
    }

    .event-banner {
      border-radius: 10px;
      object-fit: fill;
      width: 100%;
    }

    .event-wrapper {
      background: rgba($color: #fff, $alpha: .92);
      transition: all .6s ease;
      display: inline-block;
      padding: 1.2rem 1.4rem;
      border-radius: 10px;
      font-size: .8rem;
      position: absolute;
      bottom: 2rem;
      left: 2rem;
      min-width: 65%;
      max-width: 65%;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;

      @include for-size(phone-only) {
        min-width: 93%;
        max-width: 93%;
        bottom: 1.5rem;
        left: 1.5rem;
      }

      text-align: left;
      opacity:1;

      .event-name {
        font-size: 1.8rem;
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 1.1rem;
      }
      .event-organizer {
        font-size: .9rem;
        line-height: 1.3;
      }
      &:hover {
        opacity:1 !important;
      }
    }

    &:hover {
      .event-wrapper {
        opacity:0;
      }
    }
  }

  .event-detail-content {
    padding: 1.5rem 3rem;
    @include for-size(phone-only) {
      padding: 0;
    }

    .detail-event {
      margin-top: 1.4rem;
      margin-bottom: 1.4rem;
      .detail-title {
        font-weight: 600;
        font-size: 1.35rem;
        margin-bottom: .7rem;
      }
      .detail-sub-title {
        font-weight: 600;
        font-size: .9rem;
      }
      .detail-desc {
        font-size: .9rem;
        color: rgba(68, 66, 98, .95);
        p {
          font-size: .9rem;
          line-height: 23.2px;
          font-weight: 400;
          color: rgba(68, 66, 98, .95);
        }
        .location-place {
          font-size: 1.15rem;
        }
      }
    }
  }
}
#modal-show-image {
  .modal-header {
    padding: 0;
    .close {
      color: var(--white);
      font-size: 3rem;
    }
  }
  .modal-content {
    background: transparent;
    .modal-body {
      padding: 0;
    }
  }
}
</style>
