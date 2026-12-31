<template>
  <div class="p-4">
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-row class="justify-content-center">
      <b-col lg="4" md="6" sm="12">
        <b-card v-if="model" no-body v-cloak class="p-5">
          <b-card-img :src="model.avatar" class="img-avatar mx-auto" style="width: 150px; height: 150px;object-fit:cover;object-position:top;"></b-card-img>
          <b-button pill @click.stop="openUploadFoto" variant="info">
            <i class="fe fe-image"></i> Ganti Foto
          </b-button>
          <b-card-header><h4 class="mx-auto mb-0">{{ model.name }}</h4></b-card-header>
          <b-card-body class="p-2">
            <b-form @submit.prevent="onSubmit">
              <b-form-group
                label-cols-sm="4"
                label-cols-lg="3"
                content-cols-sm
                content-cols-lg="7"
                label="Username:"
                label-for="username"
              >
                <b-form-input
                  id="username"
                  v-model="model.username"
                  readonly
                ></b-form-input>
              </b-form-group>
              <b-form-group
                label-cols-sm="4"
                label-cols-lg="3"
                content-cols-sm
                content-cols-lg="7"
                label="Email:"
                label-for="email"
              >
                <b-form-input
                  id="email"
                  type="email"
                  v-model="model.email"
                  required
                ></b-form-input>
              </b-form-group>
              <b-form-group
                label-cols-sm="4"
                label-cols-lg="3"
                content-cols-sm
                content-cols-lg="7"
                label="Ponsel:"
                label-for="ponsel"
              >
                <b-form-input
                  id="ponsel"
                  type="text"
                  v-model="model.ponsel"
                  required
                ></b-form-input>
              </b-form-group>
              <b-button class="float-right" type="submit" variant="primary">Simpan</b-button>
            </b-form>
          </b-card-body>

          <b-modal
            ref="uploadFoto"
            centered
            title="Upload Foto Profil"
            size="lg"
          >
            <upload-file
              :multiple="false"
              :extensions="['jpg', 'jpeg', 'png', 'gif', 'tiff', 'svg']"
              :max-size="1024 * 1024 * 2"
              :post-route="$app.route('user.photo.change')"
              @on-success="closeUploadFoto"
            ></upload-file>
            <div slot="modal-footer" class="w-100 text-dark">
              <small>
                Hanya file gambar yang boleh diupload dan ukuran file maksimum
                2MB.
              </small>
            </div>
          </b-modal>
        </b-card>
      </b-col>
      <b-col lg="8" md="6" sm="12">
        <b-card no-body>
          <b-tabs card content-class="my-0">
            <b-tab no-body title="Profile" active>
              <b-card v-if="profil" no-body>
                <component
                  :is="jenisProfil"
                  :model="profil"
                  :key="profilKey"
                  @profil-updated="refreshProfil"
                ></component>
              </b-card>
              <b-card v-if="jenisProfil == 'pendamping'" header="KASATPEL">
                <component
                  :is="'kasatpel'"
                  :model="profil.kasatpel"
                ></component>
              </b-card>
            </b-tab>
            <!-- <b-tab v-if="masyarakat" no-body title="Profil Usaha">
              <template slot="title">Profil Usaha <b-badge pill class="ml-2" variant="danger">New</b-badge></template>
              <profil-usaha :peserta-id="profil.slug_path"></profil-usaha>
            </b-tab> -->
            <b-tab v-if="masyarakatPendamping" no-body title="History">
              <history-peserta :peserta-id="profil.slug_path"></history-peserta>
              <!-- <history-pendamping :pendamping-id="profil.slug_path"></history-pendamping> -->
            </b-tab>
          </b-tabs>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import UploadFile from '@/backend/views/parts/UploadFile'
import ProfilKasatpel from '@/backend/views/parts/ProfilKasatpel'
import ProfilPendamping from '@/backend/views/parts/ProfilPendamping'
import ProfilPeserta from '@/backend/views/parts/ProfilPeserta'
import ProfilAdmin from '@/backend/views/parts/ProfilAdmin'
import HistoryPeserta from '@/backend/views/parts/HistoryPeserta'
import HistoryPendamping from '@/backend/views/parts/HistoryPendamping'
import ProfilUsaha from '@/backend/views/peserta/ProfilUsaha'
import { createNamespacedHelpers } from 'vuex'
const accountStore = createNamespacedHelpers('account')

export default {
  name: 'MyAccountMobile',
  components: {
    kasatpel: ProfilKasatpel,
    pendamping: ProfilPendamping,
    peserta: ProfilPeserta,
    admin: ProfilAdmin, //admin skpd profile
    UploadFile,
    HistoryPeserta,
    HistoryPendamping,
    ProfilUsaha
  },
  props: ['id'],
  data() {
    return {
      profilKey: 1,
      profil: null,
      jenisProfil: null,
      model: {
        avatar: null,
        name: null,
        username: null,
        email: null,
        ponsel: null,
        profil_type: null
      }
    }
  },
  computed: {
    ...accountStore.mapState({
      loading: 'loadingProfilPeserta',
      profilPeserta: 'profilPeserta'
    }),
    // jenisProfil: function() {
    //   if (this.model.profil_type == null) return null
    //   if (this.model.profil_type == "App\\Models\\ProfilPeserta") return 'peserta'
    //   if (this.model.profil_type == "App\Models\\ProfilKasatpel") return 'kasatpel'
    //   if (this.model.profil_type == "App\\Models\\ProfilPendamping") return 'pendamping'
    //   return null
    // }
    masyarakatPendamping: function() {
      if (this.jenisProfil == 'peserta' || this.jenisProfil == 'pendamping')
        return true
      return false
    },
    masyarakat: function() {
      if (this.jenisProfil == 'peserta') return true
      return false
    }
  },
  watch: {
    // 'model.profil_type': function(baru, lama) {
    //   if (baru == 'App\\Models\\ProfilPeserta') {
    //     this.jenisProfil = 'peserta'
    //   }
    //   if (baru == 'App\\Models\\ProfilKasatpel') {
    //     this.jenisProfil = 'kasatpel'
    //   }
    //   if (baru == 'App\\Models\\ProfilPendamping') {
    //     this.jenisProfil = 'pendamping'
    //   }
    //   if (baru == 'App\\Models\\ProfilAdmin') {
    //     this.jenisProfil = 'admin'
    //   }
    // },
    profilPeserta: function(n, o) {
      this.setDataModel(n)
    }
  },
  created() {
    if (_.isEmpty(this.profilPeserta)) {
      this.getProfilPeserta(this.id)
    } else {
      this.setDataModel(this.profilPeserta)
    }
  },
  methods: {
    ...accountStore.mapActions({
      getProfilPeserta: 'queryProfilPeserta'
    }),
    setDataModel(data) {
      Object.keys(data).forEach(key => {
        if (key in this.model) {
          this.model[key] = data[key]
        }
      })
      this.profil = data.profil
      let baru = data.profil_type
      if (baru == 'App\\Models\\ProfilPeserta') {
        this.jenisProfil = 'peserta'
      }
      if (baru == 'App\\Models\\ProfilKasatpel') {
        this.jenisProfil = 'kasatpel'
      }
      if (baru == 'App\\Models\\ProfilPendamping') {
        this.jenisProfil = 'pendamping'
      }
      if (baru == 'App\\Models\\ProfilAdmin') {
        this.jenisProfil = 'admin'
      }
    },
    async refreshProfil() {
      await this.getProfilPeserta(this.id)
      this.$nextTick(() => (this.profilKey = this.profilKey + 1))
    },
    async closeUploadFoto() {
      window.location.reload(true)
      //close the upload form on success event
      // await this.fetchData()
      this.$refs.uploadFoto.hide()
    },
    openUploadFoto() {
      this.$refs.uploadFoto.show()
    },
    async onSubmit() {
      this.loading = true
      let router = this.$router
      let action = this.$app.route('user.account.update')

      let frm = new FormData()

      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)
      } catch (e) {
        this.loading = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    }
  }
}
</script>

<style>
.card-header {
  padding: 1.3rem 1.5rem;
  margin-bottom: 0;
  background-color: #f8f9fa;
  /* border-bottom: 1px solid rgba(0, 40, 100, 0.12); */
}
</style>
