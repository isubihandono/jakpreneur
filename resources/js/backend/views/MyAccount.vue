<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-card id="my-account">
      <b-row class="justify-content-center">
        <b-col lg="3" md="6" sm="12">
          <div v-if="model" v-cloak class="image-acc">
            <b-card-img :src="model.avatar" top fluid></b-card-img>
            <b-button @click.stop="openUploadFoto" variant="jakpreneur" size="sm" block class="btn-change-photo">
              <i class="fe fe-camera"></i>
              Ganti Foto
            </b-button>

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
          </div>
        </b-col>
        <b-col lg="9" md="6" sm="12">
          <div>
            <b-tabs content-class="my-0" id="tabs-myprofile">
              <b-tab no-body title="Profile" active>
                <template slot="title">
                  <i class="fe fe-user"></i> Profil
                </template>
                <h5>Akun</h5>
                <b-form-group
                  label-cols-sm="4"
                  label-cols-lg="3"
                  content-cols-sm
                  content-cols-lg="7"
                  label="Nama"
                  label-for="name"
                >
                  <b-form-input
                    id="name"
                    class="h5"
                    v-model="model.name"
                    plaintext
                    readonly
                  ></b-form-input>
                </b-form-group>
                <b-form @submit.prevent="onSubmit" class="mb-6">
                  <b-form-group
                    label-cols-sm="4"
                    label-cols-lg="3"
                    content-cols-sm
                    content-cols-lg="7"
                    label="Username"
                    label-for="username"
                  >
                    <b-form-input
                      id="username"
                      v-model="model.username"
                      plaintext
                      readonly
                    ></b-form-input>
                  </b-form-group>
                  <b-form-group
                    label-cols-sm="4"
                    label-cols-lg="3"
                    content-cols-sm
                    content-cols-lg="7"
                    label="Email"
                    label-for="email"
                  >
                    <div class="d-flex">
                      <div class="input flex-fill">
                        <b-form-input
                          id="email"
                          type="email"
                          v-model="model.email"
                          plaintext
                          required
                        ></b-form-input>
                      </div>
                      <div class="button-change flex-fill" @click="editKontakBio('email')">
                        <i class="fe fe-edit mr-1"></i> Ubah
                      </div>
                    </div>
                  </b-form-group>
                  <b-form-group
                    label-cols-sm="4"
                    label-cols-lg="3"
                    content-cols-sm
                    content-cols-lg="7"
                    label="Ponsel"
                    label-for="ponsel"
                  >
                    <div class="d-flex">
                      <div class="input flex-fill">
                        <b-form-input
                          type="text"
                          v-model="model.ponsel"
                          v-mask="'##############'"
                          plaintext
                          required
                          autocomplete="off"
                        ></b-form-input>
                      </div>
                      <div class="button-change flex-fill" @click="editKontakBio('ponsel')">
                        <i class="fe fe-edit mr-1"></i> Ubah
                      </div>
                    </div>
                  </b-form-group>
                  <!-- <b-button type="submit" variant="primary">Simpan</b-button> -->
                </b-form>
                <b-card v-if="profil" no-body>
                  <h5>Biodata</h5>
                  <component
                    :is="jenisProfil"
                    :model="profil"
                    :key="profilKey"
                    @profil-updated="refreshProfil"
                    @edit-bio="editKontakBio"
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
                <template slot="title">
                  <i class="fe fe-file-text"></i> History
                </template>
                <history-peserta :peserta-id="profil.slug_path"></history-peserta>
                <!-- <history-pendamping :pendamping-id="profil.slug_path"></history-pendamping> -->
              </b-tab>
            </b-tabs>
          </div>
        </b-col>
      </b-row>
    </b-card>
    <b-modal
      v-model="editMode"
      id="edit-bio"
      class="edit-bio"
      hide-header
      hide-footer
      centered
      no-close-on-backdrop
      size="md"
      @shown="initModal"
    >
      <update-account :type="editSelected" :model="model" @save-bio="saveProfile"></update-account>
    </b-modal>
  </div>
</template>

<script>
import UploadFile from './parts/UploadFile'
import ProfilKasatpel from './parts/ProfilKasatpel'
import ProfilPendamping from './parts/ProfilPendamping'
import ProfilPeserta from './parts/ProfilPeserta'
import ProfilAdmin from './parts/ProfilAdmin'
import HistoryPeserta from './parts/HistoryPeserta'
import HistoryPendamping from './parts/HistoryPendamping'
import ProfilUsaha from './peserta/ProfilUsaha'
import { createNamespacedHelpers } from 'vuex'
const accountStore = createNamespacedHelpers('account')
// import { VueMaskDirective } from 'v-mask'

export default {
  name: 'MyProfil',
  components: {
    kasatpel: ProfilKasatpel,
    pendamping: ProfilPendamping,
    peserta: ProfilPeserta,
    admin: ProfilAdmin, //admin skpd profile
    UploadFile,
    HistoryPeserta,
    HistoryPendamping,
    ProfilUsaha,
    'UpdateAccount': () => import('@/backend/views/account/UpdateAccount'),
  },
  props: ['id'],
  data() {
    return {
      profilKey: 1,
      profil: null,
      jenisProfil: null,
      editMode: false,
      editSelected: null,
      loadingSave: false,
      model: {
        avatar: null,
        name: null,
        username: null,
        email: null,
        ponsel: null,
        profil_type: null,
        npwp: null,
        pendidikan: null
      }
    }
  },
  computed: {
    ...accountStore.mapState({
      loading: 'loadingProfilPeserta',
      profilPeserta: 'profilPeserta'
    }),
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
      this.loadingSave = true
      let router = this.$router
      let action = this.$app.route('user.account.update')

      let frm = new FormData()

      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loadingSave = false
        this.editMode = false
        this.refreshProfil()

        this.$app.noty[data.status](data.message)
      } catch (e) {
        this.loadingSave = false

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
    },
    editKontakBio(type) {
      this.editMode = true
      this.editSelected = type
      this.model[type] = this.profil[type]
    },
    saveProfile(data) {
      let key = this.editSelected
      this.model[key] = data[key]
      let inc = ['pendidikan', 'npwp']

      return (!inc.includes(key)) ? this.onSubmit() : this.saveBiodata()
    },
    initModal() {
    },
    async saveBiodata() {
      this.loadingSave = true
      let params = {
        [this.editSelected]:this.model[this.editSelected],
      }
      let formData = this.$app.objectToFormData(params)
      formData.append('_method', 'PATCH')

      let action = this.$app.route('admin.peserta.update-bio', this.profil.slug_path)

      try {
        let { data } = await this.$http.post(action, formData)
        if (data.status == 'success') {
          this.$app.noty[data.status](data.message)

          this.loadingSave = false
          this.refreshProfil()
          this.model.pendidikan = this.model.pendidikan
          this.editMode = false
        }
        else {
          this.$app.noty[data.status](data.message)
          this.editMode = false

          this.loadingSave = false
        }
      } catch (e) {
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

        this.$app.error(e)
      }
    },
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

<style lang="scss">
#tabs-myprofile {
  @include for-size(phone-only) {
    margin-top: 1.3rem;
  }
  .tab-content {
    border: none;
  }
  .form-group {
    margin-bottom: .8rem;

    .col-form-label {
      font-size: .83rem;
      color: #79818e;
      display : flex;
      align-items : center;
    }
  }

  .tab-pane {
    border: none;
  }

  .nav-tabs {
    border-bottom: 1px solid #fff;
    .nav-item {
      .nav-link {
        border-color: #fff;
        border-top-left-radius: .5rem;
        border-top-right-radius: .5rem;

        &.active {
          font-weight: 400;
          color: rgba(var(--brand-color), 1);
          border-bottom: 3px solid rgba(var(--brand-color), 1);;
        }
      }
    }
  }
}
.button-change {
  font-size: .8rem;
  font-weight: 400;
  display : flex;
  align-items : center;
  color: rgba(var(--brand-color), 1);
  cursor: pointer;
}

.modal-acc-upd {
  .sub-head {
    margin-top: .8rem;
    margin-bottom: 1.2rem;
    color: #92989C;
  }
  input, button {
    border-radius: .5rem;
  }
  .custom-select {
    border-radius: .5rem !important;
  }
  .btn-cancel {
    background-color: #EEF1F7;
  }
}
#my-account {
  min-height: 35rem;
  .image-acc {
    .card-img-top {
      border-radius: .5rem .5rem 0 0;
    }

    .btn-change-photo {
      border-radius: 0 0 .5rem .5rem;
    }
  }
}
</style>
