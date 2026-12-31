<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section
      id="page-title"
      class="dark page-title-classic"
      style="background: url(/images/pattern/pattern10.png); padding: 30px 0;"
    >
      <b-container>
        <div class="page-title text-center" style="width: 100%;">
          <h2>Detail Peserta Kurasi Jakpreneur</h2>
        </div>
      </b-container>
    </section>
    <section id="page-content" class="page-title-center">
      <b-container>
        <b-card class="text-center radius pl-4 pr-4 pt-4 pb-4 border-0 shadow">
          <div v-if="peserta">
            <b-img :src="peserta.photo" rounded="circle" alt="Photo Peserta" width="150px" height="150px" class="shadow"></b-img>
            <h3 class="mt-3 mb-0">{{ peserta.nama }}</h3>
            <div>
              <fa-icon icon="envelope" class="mr-1"></fa-icon>
              {{ peserta.email }}
            </div>
            <div>
              <fa-icon icon="mobile-alt" class="mr-1"></fa-icon>
              {{ peserta.ponsel }}
            </div>
            <div class="mb-4">
              <fa-icon icon="map-marker-alt" class="mr-1"></fa-icon>
              {{ peserta.alamat }}
            </div>
            <!-- <b-row class="pt-4 d-flex justify-content-center mb-3">
              <b-col lg="4" md="4">
                <b-alert show class="radius bg-orange shadow" v-if="peserta.kelompok_sasaran">
                  <fa-icon icon="layer-group" class="mr-1"></fa-icon>
                  <strong>{{ peserta.kelompok_sasaran }}</strong>
                </b-alert>
              </b-col>
              <b-col lg="4" md="4">
                <b-alert show class="radius bg-orange shadow" v-if="peserta.tahapan_peserta">
                  <fa-icon icon="chevron-circle-up" class="mr-1"></fa-icon>
                  <strong>{{ peserta.tahapan_peserta }}</strong>
                </b-alert>
              </b-col>
            </b-row> -->
            <b-card v-if="!peserta.kelompok_sasaran" class="radius text-center border-0">
              <h4>Peserta belum mengikuti program Jakpreneur</h4>
            </b-card>
            <b-card v-if="peserta.kelompok_sasaran" class="radius text-left pr-4 pl-4 pt-3 pb-3 shadow-none border-0">
              <div class="pb-3">
                <b-row>
                  <b-col lg="3" md="3"><strong>Kasatpel</strong></b-col>
                  <b-col lg="9" md="9">{{ peserta.kasatpel ? peserta.kasatpel : '-' }}</b-col>
                </b-row>
              </div>
              <div class="pb-3">
                <b-row>
                  <b-col lg="3" md="3"><strong>Pendamping</strong></b-col>
                  <b-col lg="9" md="9">{{ peserta.pendamping ? peserta.pendamping : '-' }}</b-col>
                </b-row>
              </div>
              <div class="pb-3">
                <b-row>
                  <b-col lg="3" md="3"><strong>Kelompok Sasaran</strong></b-col>
                  <b-col lg="9" md="9">{{ peserta.kelompok_sasaran ? peserta.kelompok_sasaran : '-' }}</b-col>
                </b-row>
              </div>
              <div class="pb-3">
                <b-row>
                  <b-col lg="3" md="3"><strong>Tahapan</strong></b-col>
                  <b-col lg="9" md="9">{{ peserta.tahapan_peserta }}</b-col>
                </b-row>
              </div>
              <div class="pb-3">
                <b-row>
                  <b-col lg="3" md="3"><strong>SKPD</strong></b-col>
                  <b-col lg="9" md="9">{{ peserta.skpd ? peserta.skpd : '-' }}</b-col>
                </b-row>
              </div>
              <div class="pb-3">
                <b-row>
                  <b-col lg="3" md="3"><strong>Nama Usaha</strong></b-col>
                  <b-col lg="9" md="9">{{ peserta.nama_usaha ? peserta.nama_usaha : '-' }}</b-col>
                </b-row>
              </div>
              <div class="pb-3">
                <b-row>
                  <b-col lg="3" md="3"><strong>Foto Produk</strong></b-col>
                  <b-col lg="9" md="9">
                    <b-img :src="peserta.image_url" alt="Photo Produk" width="150px" height="150px" class="shadow"></b-img>
                  </b-col>
                </b-row>
              </div>
            </b-card>
          </div>
          <div v-else>
            <h1><fa-icon icon="exclamation-circle"></fa-icon></h1>
            <h3>Data peserta tidak ditemukan!</h3>
          </div>
        </b-card>
      </b-container>
    </section>
  </div>
</template>

<script>
export default {
  name: 'PesertaShowQRKurasi',
  data() {
    return {
      loading: false,
      peserta: {}
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      let params = this.$route.params.id
      this.loading = true
      let { data } = await this.$http
        .get(this.$app.route('api.get-peserta-kurasi', {id: params}))
        .finally(() => (this.loading = false))
      this.peserta = data.items[0]
    },
  }
}
</script>
<style scoped>
  .radius {
    border-radius: 1rem !important;
  }
</style>
