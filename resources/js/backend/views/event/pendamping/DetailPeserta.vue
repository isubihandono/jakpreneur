<template>
  <div class="m-3">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <div class="detail-peserta-nproduk">
      <div class="profil-usaha">
        <h6 class="mb-3">Profil Usaha</h6>
        <h5 class="mb-1">{{ profil_usaha.nama_usaha }}</h5>
        <div class="text-muted"><small>{{ profil_usaha.alamat_usaha }}</small></div>
        <div class="text-muted"><small>{{ profil_usaha.email }}</small></div>
        <div class="text-muted"><small>{{ profil_usaha.ponsel }}</small></div>
        <h6>Ikut Pemasaran : <b-badge variant="success">{{ peserta.pemasaran }} Kali</b-badge></h6>
      </div>
      <div class="produk-usaha">
        <!-- <h6 class="mb-2">Daftar Produk Peserta</h6> -->
        <slider-prdct-peserta v-if="!loading" :profil-usaha="peserta.slug_path" :peserta-event="peserta"></slider-prdct-peserta>
        <!-- <template v-if="!isEmptyObject(profil_usaha.produk)">
          <div class="d-flex justify-content-center flex-wrap">
            <template v-for="(produk, key) in profil_usaha.produk">
              <div :key="key" class="produk-wrap">
              <div class="produk">
              </div>
                <div class="produk">
                  <div class="pict">
                    <b-img
                      :src="produk.image ? produk.image : '/images/placeholder-box.png'"
                    >
                    </b-img>
                  </div>
                  <div class="desc">
                    <div class="title">{{ produk.nama_produk }}</div>
                    <div class="price">{{ produk.harga_min | numeral('$0,0') }}</div>
                  </div>
                </div>
              </div>
            </template>
          </div>
        </template> -->
        <!-- <template v-else>
          <div class="text-center text-muted">
            <div class="icon-big"><i class="fe fe-package"></i></div>
            <small>Produk anda masih kosong!</small>
          </div>
        </template> -->
      </div>
      <div v-if="peserta.is_validated != 1" class="mt-4 mb-4 line-divider"></div>
      <b-form v-if="peserta.is_validated != 1" class="form-validasi" @submit.prevent="validasiPeserta">
        <h6 class="mb-2">Verifikasi Peserta</h6>
        <b-form-group>
          <b-form-radio-group
            id="radio-group-1"
            v-model="model.is_validated"
            :options="validasiOpt"
            name="radio-options"
            required
          ></b-form-radio-group>
        </b-form-group>
        <b-form-textarea
          id="textarea"
          v-model="model.catatan_validasi"
          required
          placeholder="Catatan Verifikasi"
          rows="2"
          max-rows="6"
        ></b-form-textarea>
        <div class="footer">
          <b-button variant="danger" size="sm" class="mr-3" @click="$parent.$parent.$parent.$root.$emit('bv::hide::modal', 'dtl-pp')">Batal</b-button>
          <b-button variant="success" size="sm" type="submit">Verifikasi</b-button>
        </div>
      </b-form>
      <template v-else>
        <div class="text-center pt-5 pb-3">
          <div class="mb-1 icon-tervalidasi text-success"><i class="fe fe-check-circle"></i></div>
          <h4>Lolos</h4>
          <div class="mt-4">
            <small class="font-weight-bold">Catatan Verifikasi :</small>
            <div>{{ peserta.catatan_validasi }}</div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
export default {
  name:'DetailPeserta',
  components: {
    SliderPrdctPeserta :() =>
    import(/* webpackChunkName: "backend-event" */ '../pendamping/SliderPrdctPeserta.vue'),
  },
  props: {
    pesertaEvent: String,
    pesertaId: [String, Number],
    pemasarans: Object
  },
  data() {
    return {
      loading: false,
      peserta: {},
      user_reaktivasi:{},
      profil_usaha: {},
      produks: [],
      validasiOpt: [
        { text: 'Terima', value: 1 },
        { text: 'Tolak', value: 0 },
      ],
      model: {
        peserta_id: '',
        is_validated: '',
        catatan_validasi: ''
      }
    }
  },
  watch: {
    profil_usaha() {
      if(this.peserta.is_validated != 1) {
        this.model.is_validated = this.peserta.is_validated
        this.model.catatan_validasi = this.peserta.catatan_validasi
      }
    }
  },
  created() {
    this.fetchProfilUsaha()
  },
  methods: {
    async fetchProfilUsaha() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.show-peserta2`, {
            id: this.pesertaEvent
          })
        )
        this.peserta = data.data
        this.profil_usaha = this.peserta.profil_usaha
        // this.produk = this.profil_usaha.produk.slice(0,3)
        this.produk = this.profil_usaha?.produk != null ? this.profil_usaha.produk.slice(0,3) : 'null'
        this.user_reaktivasi = this.peserta.user_reaktivasi
        this.loading = false

        if (!this.profil_usaha) {
          alert('Peserta belum melakukan reaktivasi akun !')
          return false
        }
        if (!this.profil_usaha) {
          alert('Produk peserta kosong / belum di verifikasi. !')
          return false
        }

      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    async validasiPeserta() {
      this.loading = true

      this.model.peserta_id = this.pesertaId
      let action = this.$app.route('admin.event-peserta.verifikasi-peserta', {
        ['peserta']: this.pesertaEvent,
      })
      let waNotif = this.$app.route('api.notif.whatsapp')

      let formData = this.$app.objectToFormData(this.model)
      formData.append('_method', 'PATCH')

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        let { dataWa } = await this.$http.post(waNotif, {
            user: this.peserta.nama,
            toko: this.profil_usaha.nama_komersil,
            status: this.model.is_validated,
            catatan_validasi: this.model.catatan_validasi,
            ponsel: this.user_reaktivasi.nomor_whatsapp,
            nama_event: this.pemasarans.nama_event,
            jadwal_pelaksanaan: this.pemasarans.jadwal_pelaksanaan_mulai,
            penanggung_jawab: this.pemasarans.penanggung_jawab,
            phone_penanggung_jawab: this.pemasarans.phone_penanggung_jawab,
        })
        if(data.status == 'success') {
          this.$parent.$parent.hide()
          this.$parent.$parent.$parent.reloadData()
        }
      } catch (e) {
        if(!e.status) {
          return this.$app.swal({
            title: 'Error!',
            text: e.message,
            type: 'error'
          }).then(data => {
            this.loading = false
          })
        }

        // Validation errors
        if (e.response.status === 422) {
          this.loading = false
          this.validation = e.response.data
          return
        }

        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }
        this.loading = false
        this.$app.error(e)
      }
    },
  }
}
</script>

<style lang="scss">
.detail-peserta-nproduk {
  padding: .3rem .4rem;
  .profil-usaha {
    margin-bottom: 1rem;
  }
  .produk-usaha {
    .produk-wrap {
      padding: 5px;
      width: 33%;
      .produk {
        display: flex;
        height: 110px;
        padding: .5rem;
        border-radius: 10px;
        border: 1px solid #F1EFF0;

        .pict {
          overflow: hidden;
          border-radius: 0.5rem;
          width: 40%;

          img {
            width: 100%;
            height: 95px;
            object-fit: cover;
          }
        }
        .desc {
          width: 60%;
          padding-left: .5rem;
          .title {
            font-size: .8rem;
            font-weight: normal;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.4;
          }
          .price {
            font-size: .8rem;
            font-weight: 600;
          }
          .detail {
            font-size: .7rem;
            color: var(--gray);
          }
        }
      }
    }
  }
  .form-validasi {
    .footer {
      text-align: center;
      margin-top: 1rem;
    }
  }

}
.icon-tervalidasi {
  i {
    font-size: 3.2rem;
  }
}
.icon-big {
  i {
    font-size: 3rem;
  }
}
</style>
