<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <section
      id="page-title"
      class="dark page-title-classic page-contact"
    >
      <b-container class="mt-0 pt-0 text-center">
        <div class="kolaborator-title border-rounded">
          <h2>HUBUNGI KAMI</h2>
          <div class="kolab-img kolaborator-male"></div>
          <div class="kolab-img kolaborator-female"></div>
        </div>
        <h5 class="text-dark mt-5">Jika mengalami kendala atau memiliki pertanyaan silakan hubungi kontak dibawah sesuai dengan SKPD/UKPD yang anda pilih</h5>
      </b-container>

      <!-- <div class="container container-fullscreen">
        <ve-loading :active="contactusLoader" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <transition name="zoom" appear>
          <HubungiKami class="plan" @onContactUs="contactusLoader = $event"></HubungiKami>
        </transition>
      </div> -->
    </section>
    <transition name="zoom" appear>
      <section id="page-content" class="page-title-center pt-0 mx-auto contact-content">
        <b-container>
          <b-row class="mb-3">
            <b-col sm="12" md="12" lg="4" xl="4">
              <input
                class="form-control form-control-lg form-control-borderless"
                type="search"
                v-model="searchText"
                placeholder="Cari..."
              />
            </b-col>
            <button class="btn btn-md" type="button" @click.stop="searchContact">Search</button>
          </b-row>
          <b-row class="mb-3">
            <b-col sm="12" md="12" lg="4" xl="4">
              <b-button variant="primary">Ajukan Jenis Usaha Baru</b-button>
              <router-link to="ajukan-usaha" class="btn btn-rounded btn-primary"><i class="fe fe-phone"></i>&nbsp;Ajukan Jenis Usaha Baru</router-link>
            </b-col>
          </b-row>
          <b-row>
            <template v-for="(skpd, key) in contacts">
              <b-col sm="12" md="6" lg="6" class="mt-5 mb-5" :key="key">
                <h5>{{ skpd[0].skpd.nama }}</h5>
                <template v-for="(contact, idx) in skpd">
                  <b-card class="shadow p-3 card-contact mt-5" :key="idx">
                    <b-media tag="li">
                      <h4 class="mt-0 mb-1">{{ contact.nama }}</h4>
                      <p class="mb-0">
                        <span class="btn-phone"><fa-icon icon="phone-alt" class="mr-2"></fa-icon> {{ contact.ponsel }}</span>
                      </p>
                      <p class="mb-0">
                        <span class="btn-skpd"><fa-icon icon="building" class="mr-2"></fa-icon> {{ contact.skpd.nama }}</span>
                      </p>
                    </b-media>
                  </b-card>
                </template>
              </b-col>
            </template>
          </b-row>
        </b-container>
      </section>
    </transition>
  </div>
</template>

<script>
export default {
  name: 'ContactUs',
  data() {
    return {
      loading: false,
      searchText: null,
      contacts: []
    }
  },
  async created(){
    this.fetchData()
  },
  methods: {
    searchContact() {
      this.fetchData()
    },
    async fetchData() {
      this.loading = true
      // let apiUrl = this.$app.route('api.katalog.index')
      try {
        let { data } = await this.$http
        .get(this.$app.route('api.contact.index'), {params: {q: this.searchText }})
        // this.contacts = data
        this.shuffleContact(data)
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
      this.loading = false
    },
    async shuffleContact(data) {
      let group = _.groupBy(data, 'kode_skpd');
      let shuffle = _.each(group, function (el) {
        return el.sort((a, b) => Math.random() > .5 ? -1 : 1);
      });
      this.contacts = shuffle
    }
  }
}
</script>

<style>
  .btn-phone {
    background-color: #ffffff !important;
    color: #1abc9c !important;
    border-color: #1abc9c !important;
    text-shadow: none !important;
    font-size: 1.2rem !important;
  }
  .card-contact {
    border-radius: 15px !important;
    border: none !important;
    border-left: 8px solid #ff6600 !important;
  }

  .card-contact:hover {
    transition: all .15s ease;
    transform: translateY(-20px);
    cursor: pointer;
  }
  .page-contact {
    background-color: #ffffff !important;
    border-bottom: none !important;
    border-top: none !important;
  }
  .contact-content {
    max-width: 1140px !important
  }
  .btn-detail:hover {
    background-color: #2EE59D !important;
  }
</style>
