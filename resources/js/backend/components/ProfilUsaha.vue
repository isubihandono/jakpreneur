<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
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
          <div class="text-center" style="min-height: 185px" :key="index">
            <div class="title-store">
              <h4>{{ profil.nama_usaha }}</h4>
            </div>
            <div class="profil-usaha-content text-left">
              <b-form-group>
                <template slot="label">
                  <small class="font-weight-bold">Jenis Usaha</small>
                </template>
                {{ profil.jenis_usaha.nama }}
              </b-form-group>
              <b-form-group>
                <template slot="label">
                  <small class="font-weight-bold">Alamat</small>
                </template>
                {{ getAlamat(profil) }}
              </b-form-group>
              <b-form-group>
                <template slot="label">
                  <small class="font-weight-bold">Mulai Beroperasi</small>
                </template>
                {{ profil.mulai_beroperasi | formatDateFull }}
              </b-form-group>
            </div>
          </div>
        </template>
      </carousel>
    </div>
    <div v-else>
      <ErrorMessage
        message="Anda belum mengisi profil usaha"
        :font-size="20"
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
import ErrorMessage from '../../components/error/ErrorMessage'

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
    return {
      loading: false,
      profil_usaha: []
    }
  },
  computed: {
    hasProfilUsaha() {
      if(!this.loading) {
        return this.profil_usaha.length > 0
      }

      return true
    },
  },
  mounted() {
    this.getProfilUsaha()
  },
  methods: {
    async getProfilUsaha() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.peserta-profil-usaha.get-all-profil-usaha`, {
            'id': this.pesertaId
          })
        )
        this.profil_usaha = data
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    getAlamat(profilUsaha) {
      let provinsi = null
      let kabupaten = null
      let kecamatan = null
      let kelurahan = null
      let alamat = null

      if(profilUsaha.alamat_rumah) {
        alamat = profilUsaha.peserta.alamat
        provinsi = profilUsaha.peserta.provinsi
        kabupaten = profilUsaha.peserta.kabupaten
        kecamatan = profilUsaha.peserta.kecamatan
        kelurahan = profilUsaha.peserta.kelurahan

        return `${alamat}, ${kelurahan}, ${kecamatan}, ${kabupaten}, ${provinsi}`
      }
      else {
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
  padding-bottom: 8px;
  border-radius: 10px;
  overflow: hidden;
  position: relative;
  z-index:1;

  &::before{
    content:url("/assets/jakpreneur/illustration/online_store.svg");
    z-index:-1;
    position:absolute;
    opacity: .35;
    top:20px;
  }
  .title-store {
    padding: 15px;
    border-radius: 10px;
    background-color: rgba(#E9EDF2, .5);
    margin-bottom: 10px;
    h4 {
      margin: 0;
    }
  }

  .owl-carousel {
    .owl-dots {
      .owl-dot {
        padding: 10px;

        span {
          transition: all .3s ease-in;
          width: 20px;
          height: 7px;
          margin: 2px 4px;
          border-radius: 5px;

          &:hover {
            background: rgba(244, 106, 70, .4);
          }
        }

        &.active {
          span {
            background: rgba(244, 106, 70, .7);
            width: 35px;
          }
        }
      }
    }
  }
}
</style>
