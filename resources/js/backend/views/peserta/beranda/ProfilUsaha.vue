<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <div v-if="hasProfilUsaha">
      <carousel
        id="profil-usaha"
        v-if="!loading"
        :autoplay="false"
        :nav="false"
        :dots="true"
        :auto-width="false"
        :mouse-drag="false"
        :pull-drag="false"
        :items="1"
        class="text-center"
      >
        <template v-for="(profil, index) in profil_usaha">
          <b-card no-body :key="index">
            <b-card-body>
              <div class="text-center mt-4" style="min-height: 185px">
                <h4>{{ profil[0].nama_usaha }}</h4>
                <div class="profil-usaha-content text-left">
                  <b-form-group>
                    <template slot="label">
                      <small class="font-weight-bold">Jenis Usaha</small>
                    </template>
                    {{ profil[0].jenis_usaha }}
                  </b-form-group>
                  <b-form-group>
                    <template slot="label">
                      <small class="font-weight-bold">Alamat</small>
                    </template>
                    {{ profil[0].alamat_usaha }}
                  </b-form-group>
                  <b-form-group>
                    <template slot="label">
                      <small class="font-weight-bold">Mulai Beroperasi</small>
                    </template>
                    {{ profil[0].mulai_beroperasi }}
                  </b-form-group>
                </div>
              </div>
            </b-card-body>
          </b-card>
        </template>
      </carousel>
      <div
        v-if="!loading"
        class="text-center mt-n6 mb-5"
        style="position:relative;z-index:5"
      >
        <b-button
          size="sm"
          class="btn-pill btn-light btn-rounded-color"
          :to="{
            name: 'profil_usaha_form',
            params: { peserta: $app.user.profil.slug_path }
          }"
        >
          <i class="fe fe-plus"></i> Tambah Profil Usaha
        </b-button>
      </div>
    </div>

    <div v-else>
      <ErrorMessage
        message="Anda belum mengisi profil usaha"
        :font-size="18"
        image="/assets/jakpreneur/report.svg"
        :image-size="200"
        :with-button="true"
        button-text="Tambah Profil Usaha"
        button-route="profil_usaha_list"
      ></ErrorMessage>
    </div>
  </div>
</template>

<script>
import carousel from 'vue-owl-carousel'
import ErrorMessage from '../../../../components/error/ErrorMessage'
import { createNamespacedHelpers } from 'vuex'
const pesertaStore = createNamespacedHelpers('peserta')

export default {
  name: 'ProfilUsaha',
  components: { carousel, ErrorMessage },
  props: {
    pesertaId: {
      type: String,
      default: null
    }
  },
  data() {
    return {}
  },
  computed: {
    ...pesertaStore.mapState({
      loading: 'loadingProfilUsaha',
      profil_usaha: 'profilUsaha'
    }),
    hasProfilUsaha() {
      if (this.profil_usaha.data.length > 0) {
        return true
      } else {
        return false
      }
    }
  },
  created() {
    if (_.isEmpty(this.profil_usaha)) this.getProfilUsaha(this.pesertaId)
  },
  methods: {
    ...pesertaStore.mapActions({
      getProfilUsaha: 'queryProfilUsaha'
    }),
    getAlamat(profilUsaha) {
      let provinsi = null
      let kabupaten = null
      let kecamatan = null
      let kelurahan = null
      let alamat = null

      if (profilUsaha.alamat_rumah) {
        alamat = profilUsaha.peserta.alamat
        provinsi = profilUsaha.peserta.provinsi
        kabupaten = profilUsaha.peserta.kabupaten
        kecamatan = profilUsaha.peserta.kecamatan
        kelurahan = profilUsaha.peserta.kelurahan

        return `${alamat}, ${kelurahan}, ${kecamatan}, ${kabupaten}, ${provinsi}`
      } else {
        alamat = profilUsaha.alamat_usaha
        provinsi = profilUsaha.provinsi.nama
        kabupaten = profilUsaha.kabupaten.nama
        kecamatan = profilUsaha.kecamatan.nama
        kelurahan = profilUsaha.kelurahan.nama

        return `${alamat}, ${kelurahan}, ${kecamatan}, ${kabupaten}, ${provinsi}`
      }
    }
  }
}
</script>

<style lang="scss">
#profil-usaha {
  margin-top: -20px;
  padding-bottom: 8px;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
  z-index: 1;
  transform: scale(0.98);

  &::before {
    content: url('/assets/jakpreneur/illustration/online_store.svg');
    z-index: -1;
    position: absolute;
    opacity: 0.45;
    top: 20px;
    // right:-60px;
  }
  .title-store {
    padding: 10px;
    border-radius: 10px;
    // color: rgb(244, 106, 70);
    background-color: rgba(#e9edf2, 0.5);
    margin-bottom: 10px;

    h4 {
      margin: 0;
      text-transform: capitalize;
    }
  }

  .owl-carousel {
    .owl-dots {
      .owl-dot {
        padding: 10px;

        span {
          transition: all 0.3s ease-in;
          width: 20px;
          height: 7px;
          margin: 2px 4px;
          border-radius: 5px;

          &:hover {
            background: rgba(244, 106, 70, 0.4);
          }
        }

        &.active {
          span {
            background: rgba(244, 106, 70, 0.7);
            width: 35px;
          }
        }
      }
    }
  }

  .owl-item {
    .card {
      background-color: transparent;
      margin-top: 1.2rem;
      .card-body {
        padding-top: 0;
      }
    }
  }
}
</style>
