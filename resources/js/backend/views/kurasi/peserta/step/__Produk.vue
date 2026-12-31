<template>
  <div class="kriteria-produk-lists p-2">
    <div class="d-flex justify-content-center align-items-center">
      <template v-if="!loading">
        <template v-if="produks.length">
          <template v-for="(produk, key) in produks">
            <div
              :key="key"
              class="col-2 produk-items"
              @click="selectProduct(produk)"
            >
              <div
                :class="
                  `items d-flex justify-content-center flex-column ${
                    produk.status_code !== null ? 'not-allowed' : ''
                  } ${isSelected(produk) ? 'selected' : ''}`
                "
              >
                <div
                  v-if="produk.status_code !== null"
                  :class="`status-produk color-${produk.status_code}`"
                >
                  {{ produk.status_kurasi }}
                </div>
                <div
                  v-if="produk.status_code == 5"
                  :class="`grade-produk color-${produk.status_code}`"
                >
                  <i class="fe fe-award"></i>
                  {{ produk.detail ? produk.detail.nilai_akhir : null }}
                </div>
                <div :class="`items--image`">
                  <b-img :src="produk.thumbnail_image_url" fluid></b-img>
                </div>
                <div class="items--detail text-left p-2">
                  <div class="items--label text-truncate">
                    {{ produk.nama_produk }}
                  </div>
                  <div class="fw-600 items--price">
                    Rp. {{ produk.harga_asli | separator }}
                  </div>
                  <template v-if="produk.profil_usaha">
                    <hr class="my-2" />
                    <i class="fe fe-shopping-bag mr-2"></i>
                    {{ produk.profil_usaha.nama }}
                  </template>
                  <template v-if="produk.detail">
                    <hr class="my-2" />
                    <div class="items--small-label">Dikurasi pada:</div>
                    <div class="items--small-label font-italic">
                      {{
                        produk.detail
                          ? produk.detail.tgl_kurasi
                          : '-' | formatDateFullOrDash
                      }}
                    </div>
                  </template>
                </div>
              </div>
            </div>
          </template>
        </template>
        <template v-else>
          <div class="text-center">
            Produk Tidak Ditemukan
          </div>
        </template>
      </template>
      <template v-else>
        <div class="text-center py-4">
          Memuat produk...
        </div>
      </template>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Produk',
  props: {
    peserta: {
      type: Object,
      default: () => {}
    },
    kurasi: {
      type: [Number, String],
      default: null
    }
  },
  data() {
    return {
      loading: false,
      selectedProduk: null,
      produks: []
    }
  },
  created() {
    this.fetchProduk()
  },
  methods: {
    async fetchProduk() {
      this.loading = true
      let url = this.$app.route(
        'admin.peserta-kurasi.produk-peserta',
        this.peserta.u_slug_path
      )
      this.$http
        .get(url, { params: { kurasi: this.kurasi } })
        .then(res => {
          this.produks = res.data.data
        })
        .finally(() => {
          this.loading = false
        })
    },
    selectProduct(produk) {
      if (this.statusKurasi(produk.status_kurasi) !== '') return

      this.$emit('selected', produk)
      return (this.selectedProduk = produk)
    },
    isSelected(produk) {
      return (
        this.selectedProduk && this.selectedProduk.slug_path == produk.slug_path
      )
    },
    statusKurasi(status) {
      if (status === null) return ''
      else if (status === 0) return 'waiting'
      else if (status === 1) return 'validated'
      else return 'rejected'
    },
    reset() {
      this.selectedProduk = null
    }
  }
}
</script>

<style lang="scss">
.kriteria-produk-lists {
  .produk-items {
    // min-height: 12rem;
    padding: 0.8rem;
    .items {
      font-size: 0.7rem;
      // padding: .8rem;
      border-radius: 0.6rem;
      transition: all ease-in 0.3s;
      box-shadow: rgba(0, 0, 0, 0.06) 0px 1px 8px 1px;

      &--image {
        aspect-ratio: 3 / 2;
        border-radius: 0.6rem 0.6rem 0 0;
        opacity: 0.8;
        overflow: hidden;

        img {
          object-fit: cover;
          object-position: top;
          aspect-ratio: 3 / 2;
        }
      }

      .status-produk {
        padding: 0.3rem;
        font-size: 0.5rem;
        position: absolute;
        color: #000;
        border-radius: 0.4rem;
        background: #fff;
        top: 20px;
        right: 20px;
        z-index: 9;

        &.color-0 {
          background: #f9f54b;
        }
        &.color-1 {
          background: #2dea8f;
        }
        &.color-2 {
          color: #fff;
          background: #e64848;
        }
        &.color-3 {
          background: #28c7fa;
        }
        &.color-4 {
          background: #c21010;
          color: #fff;
        }
        &.color-5 {
          background: #2dea8f;
        }
      }

      .grade-produk {
        padding: 0.3rem;
        font-size: 0.65rem;
        position: absolute;
        color: #fff;
        border-radius: 0.4rem;
        background: #fbbc05;
        top: 20px;
        left: 20px;
        z-index: 9;
      }

      &.not-allowed {
        cursor: not-allowed !important;
      }

      &--label {
        font-size: 0.7rem;
      }
      &--small-label {
        font-size: 0.63rem;
      }

      &:hover,
      &.selected {
        cursor: pointer;
        background: #f46a46;
        color: #fff;

        .items--image {
          opacity: 1;
        }
      }
    }
  }
}
</style>
