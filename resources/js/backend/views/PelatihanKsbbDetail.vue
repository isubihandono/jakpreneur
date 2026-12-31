<template>
  <div>
    <b-card class="p-4 detail-pelatihan">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <b-row no-gutters>
        <b-col xl="4" md="6" sm="12">
          <div v-if="detail.ispelatihan_ksbb">
            <b-card-img :src="detail.poster" :alt="detail.nama" width="350px"></b-card-img>
          </div>
          <div v-else>
            <b-card-img :src="detail.original_image" :alt="detail.nama" width="350px"></b-card-img>
          </div>
        </b-col>
        <b-col xl="8" md="6" sm="12">
          <b-card-body class="mt-0">
            <b-card-title class="text-left mb-1">
              <h3 class="mb-2">{{ detail.nama_pelatihan }}</h3>
              <div class="sub-title text-muted text-left pt-2">
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Jadwal Pelatihan">
                    <i class="fe fe-calendar"></i>
                    {{ detail.date_start | formatDateFull }}
                    <span v-if="detail.date_end === '0000-00-00 00:00:00'">
                      {{ null }}
                    </span>
                    <span v-else>
                      - {{ detail.date_end | formatDateFull }}
                    </span>
                    <!-- - {{ detail.date_end === '0000-00-00 00:00:00' ? null : detail.date_end | formatDateFull }} -->
                  </span>
                </div>
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Pelaksanaan Pelatihan">
                    <i class="fe fe-activity"></i>
                    <span class="text-capitalize">{{ detail.pelaksanaan_pelatihan }}</span>
                  </span>
                </div>
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Kuota Pelatihan">
                    <i class="fe fe-pie-chart"></i>
                    {{ detail.amount }}
                  </span>
                </div>
                <div v-if="detail.pelaksanaan_pelatihan == 'offline'">
                  <div class="sub-title text-muted text-left mb-2 mt-2" v-b-tooltip.hover.left title="Wilayah">
                    <i class="fe fe-map-pin"></i>
                    {{ detail.wilayah }}
                  </div>
                  <div class="sub-title text-muted text-left mb-2 mt-2" v-b-tooltip.hover.left title="Lokasi Pelatihan">
                    <i class="fe fe-home"></i>
                    {{ detail.location_detail }}
                  </div>
                  <div class="sub-title text-muted text-left mb-2 mt-2" v-b-tooltip.hover.left title="URL Pendaftaran">
                    <i class="fe fe-globe"></i>
                    {{ detail.url_address }}
                  </div>
                </div>
                <div v-else>
                  <div class="sub-title text-muted text-left mb-2 mt-2">
                    <i class="fe fe-globe"></i>
                    {{ detail.url_address }}
                  </div>
                </div>
              </div>
            </b-card-title>
            <b-card-text class="text-left mb-1 pt-2">
              {{ detail.package_content }}
              <div class="line-divider"></div>
              <div class="sub-title text-muted text-left">
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Penanggung Jawab">
                    <i class="fe fe-user"></i>
                    {{ detail.nama_penanggung_jawab }}
                  </span>
                </div>
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Instansi">
                    <i class="fe fe-bookmark"></i>
                    {{ detail.instance }}
                  </span>
                </div>
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Ponsel Kolaborator">
                    <i class="fe fe-phone"></i>
                    {{ detail.phone }}
                  </span>
                </div>
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Email Kolaborator">
                    <i class="fe fe-mail"></i>
                    {{ detail.email }}
                  </span>
                </div>
                <div class="mt-2 mb-1">
                  <span v-b-tooltip.hover.left title="Mitra Kolaborator">
                    <i class="fe fe-square"></i>
                    {{ detail.mitra_kolaborator }}
                  </span>
                </div>
                <div class="line-divider"></div>
              </div>
              <div class="mb-2">
                <div class="note">
                  Untuk mengetahui pelatihan lebih lanjut silakan melakukan pendaftaran
                </div>
                <div class="mt-2">
                  <h4>
                    <b-link
                      :href="detail.url_address"
                      target="_blank"
                      class="p-2 badge badge-pill badge-primary btn-detail-pelatihan"
                    >
                      <i class="fe fe-chevrons-right"></i>
                      Daftar
                    </b-link>
                  </h4>
                </div>
              </div>
            </b-card-text>
          </b-card-body>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'PelatihanKsbbDetail',
  props: ['id'], //slug_path
  data() {
    return {
      loading: false,
      detail: {}
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      let apiURL = this.$app.route('admin.pelatihan-ksbb.details', {record: this.id})

      let { data } = await this.$http.get(apiURL)
      .finally(() => (
        this.loading = false
      ))

      this.detail = data.data
    }
  }
}
</script>

<style lang="scss">
.detail-pelatihan {
  .line-divider {
    width: 100%;
    position: relative;
    display: block;
    margin: 15px 0;
    clear: both;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    align-items: center;
    justify-content: center;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
  }
  .btn-detail-pelatihan {
    cursor: pointer;
    color:rgb(40, 199, 111);
    background-color: rgba(255, 255, 255, 1);
    border:1px solid rgb(40, 199, 111);
    background-size: 200% 100%;
    background-image: linear-gradient(to right, transparent 50%, rgba(40, 199, 111, 1) 50%);
    transition: background-position .3s cubic-bezier(0.19, 1, 0.22, 1) .1s, color .5s ease 0s, background-color .5s ease;

    &:hover{
      color:rgba(255, 255, 255, 1);
      background-color:rgb(40, 199, 111);
      background-position: -100% 100%;
    }
    &:focus{
      background-color:rgb(40, 199, 111);
    }
  }
  .note {
    color:rgb(40, 199, 111);
    font-weight: bold;
  }
  .card-title {
    .sub-title {
      font-size: 1rem;
    }
  }
  .card-img {
    border-radius: .5rem;
    height: 100%;
    object-fit: cover;
    box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
    transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);

    &:hover {
      box-shadow: 0 5px 13px rgba(0,0,0,0.2);
    }
  }
}
</style>

