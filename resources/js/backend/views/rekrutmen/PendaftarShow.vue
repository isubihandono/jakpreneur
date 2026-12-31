<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-row>
      <b-col>
        <b-card>
          <b-card-title>
            Profil Partisipan
            <span v-text="seleksi.nama"></span>
          </b-card-title>
          <b-card-body>
            <b-row>
              <b-col md="2">
                SKPD
                <span class="float-right">:</span>
              </b-col>
              <b-col>
                <span v-text="seleksi.nama_skpd"></span>
              </b-col>
            </b-row>
            <b-row>
              <b-col md="2">
                Tahapan
                <span class="float-right">:</span>
              </b-col>
              <b-col>
                <span v-text="tahapan.nama"></span>
              </b-col>
            </b-row>
            <b-row>
              <b-col md="2">
                Periode Tahapan
                <span class="float-right">:</span>
              </b-col>
              <b-col>
                <span>{{ tahapan.tgl_mulai | formatDate }}</span> s/d
                <span>{{ tahapan.tgl_selesai | formatDate }}</span>
              </b-col>
            </b-row>
          </b-card-body>
        </b-card>
      </b-col>
    </b-row>
    <b-row class="justify-content-center">
      <b-col lg="4" md="6" sm="12">
        <b-card v-if="model.avatar" no-body v-cloak>
          <b-card-img :src="model.avatar" top fluid></b-card-img>
          <b-button variant="info">
            <span v-text="model.name"></span>
          </b-button>
          <!-- <b-card-header>{{ model.name }}</b-card-header> -->
          <b-card-body>
            <b-form>
              <b-form-group label="Email:" label-for="email" label-cols-md="3">
                <b-form-input id="email" type="email" v-model="model.email" readonly></b-form-input>
              </b-form-group>
              <b-form-group label="Telp:" label-for="ponsel" label-cols-md="3">
                <b-form-input id="ponsel" type="text" v-model="model.ponsel" readonly></b-form-input>
              </b-form-group>
            </b-form>
          </b-card-body>
        </b-card>
        <b-card header="Berkas/Dokumen">
          <b-list-group flush>
            <b-list-group-item
              v-for="item in berkas"
              :key="item.id"
              :href="item.file_url"
              target="_blank"
            >
              <i class="fe fe-file"></i>
              <span v-text="item.nama"></span>
              ({{ item.file_size | formatSize }})
            </b-list-group-item>
          </b-list-group>
        </b-card>
      </b-col>
      <b-col lg="8" md="6" sm="12">
        <div>
          <b-card no-body>
            <b-tabs card content-class="my-0">
              <b-tab no-body title="Profile" active>
                <div v-if="profil">
                  <component :is="jenisProfil" :model="profil"></component>
                </div>
              </b-tab>
              <b-tab no-body title="History">
                <history-peserta :peserta-id="profil.slug_path"></history-peserta>
                <history-pendamping :pendamping-id="profil.slug_path"></history-pendamping>
              </b-tab>
            </b-tabs>
          </b-card>
        </div>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import ProfilPendamping from '../parts/ProfilPendamping'
import ProfilPeserta from '../parts/ProfilPeserta'
import HistoryPeserta from '../parts/HistoryPeserta'
import HistoryPendamping from '../parts/HistoryPendamping'

export default {
  name: 'PendaftarShow',
  components: {
    pendamping: ProfilPendamping,
    peserta: ProfilPeserta,
    HistoryPeserta,
    HistoryPendamping
  },
  props: ['id'], //partisipan seleksi slug_path
  data() {
    return {
      loading: false,
      profil: null,
      // jenisProfil: null,
      tahapan: {
        id: null,
        slug_path: null,
        nama: null,
        tgl_mulai: null,
        tgl_selesai: null,
        tgl_pengumuman: null,
        aktif: null
      },
      seleksi: {
        id: null,
        slug_path: null,
        nama: null,
        nama_skpd: null
      },
      model: {
        avatar: null,
        name: null,
        username: null,
        email: null,
        ponsel: null,
        profil_type: null
      },
      berkas: null
    }
  },
  // watch: {
  //   'model.profil_type': function(baru, lama) {
  //     if (baru == 'App\\Models\\ProfilPeserta') {
  //       this.jenisProfil = 'peserta'
  //     }
  //     // if (baru == "App\\Models\\ProfilKasatpel") {
  //     //   this.jenisProfil = 'kasatpel'
  //     // }
  //     if (baru == 'App\\Models\\ProfilPendamping') {
  //       this.jenisProfil = 'pendamping'
  //     }
  //     // if (baru == "App\\Models\\ProfilAdmin") {
  //     //   this.jenisProfil = 'admin'
  //     // }
  //   }
  // },
  computed: {
    jenisProfil: function() {
      if (this.model.profil_type == null) return null
      if (this.model.profil_type == 'App\\Models\\ProfilPeserta')
        return 'peserta'
      // if (this.model.profil_type == "App\\Models\\ProfilKasatpel") return 'kasatpel'
      if (this.model.profil_type == 'App\\Models\\ProfilPendamping')
        return 'pendamping'
      return null
    }
  },
  async created() {
    this.loading = true
    await this.fetchData()
    this.loading = false
  },
  methods: {
    async fetchData() {
      try {
        let { data } = await this.$http.get(
          this.$app.route('admin.rekrutmen-pendaftar.show', {
            record: this.id
          })
        )

        Object.keys(data.user).forEach(key => {
          if (key in this.model) {
            this.model[key] = data.user[key]
          }
        })

        Object.keys(data.tahapan).forEach(key => {
          if (key in this.tahapan) {
            this.tahapan[key] = data.tahapan[key]
          }
        })

        Object.keys(data.seleksi).forEach(key => {
          if (key in this.seleksi) {
            this.seleksi[key] = data.seleksi[key]
          }
        })

        this.profil = data.partisipan
        this.berkas = data.berkas
      } catch (error) {
        this.$app.error(error)
      }
    }
  }
}
</script>

<style lang="css">
.card-header {
  padding: 1.3rem 1.5rem;
  margin-bottom: 0;
  background-color: #f8f9fa;
  /* border-bottom: 1px solid rgba(0, 40, 100, 0.12); */
}
</style>
