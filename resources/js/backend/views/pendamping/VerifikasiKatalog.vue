<template>
  <div>
    <statistik-verifikasi-katalog
      v-if="$app.user.can('Lihat Verifikasi Katalog Peserta')"
      ref="statistikKatalog"
      @onFilter="setArgs"
    >
    </statistik-verifikasi-katalog>
    <filter-datatables
      v-if="$app.user.is_pimpinan"
      @onFilter="setArgs"
    >
    </filter-datatables>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Katalog Produk</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onRefresh"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        :args-route="args"
        search-route="admin.katalog-usaha.all-product"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="created_at"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="gambar" slot-scope="row">
            <lightbox
              v-if="row.item.images.length > 0"
              :images="getGambarSlide(row.item.images)"
              :thumbnail="row.item.images[0].image"
              :ref="'lightbox'+row.item.id"
              :show-caption="false"
              :show-light-box="false"
            ></lightbox>
          </template>
          <template slot="status" slot-scope="row">
            <template v-if="row.item.published == 1">
              <b-badge pill variant="success">Terverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.published == 2">
              <b-badge pill variant="danger">Ditolak</b-badge>
            </template>
            <template v-else>
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
          </template>
          <template slot="peserta" slot-scope="row">
            <template v-if="row.item.peserta">
              <div class="small font-weight-bold">
                {{ row.item.peserta.nama }}
              </div>
              <div class="small">
                {{ row.item.peserta.nik }}
              </div>
            </template>
          </template>
          <template slot="created_at" slot-scope="row">
            <div class="small">
              {{ row.value }}
            </div>
          </template>
          <template slot="harga" slot-scope="row">
            <span v-if="row.item.diskon">
              <!-- <span>Harga Sebelum Diskon </span> -->
              <div class="small mb-1">{{ row.item.harga_min | numeral('$0,0.') }} </div>
              <b-badge variant="danger">Diskon {{ row.item.diskon_value }}%</b-badge>
              <div class="font-weight-bold small text-danger">Rp. {{ row.item.harga_diskon | numeral('0,0.') }} </div>
            </span>
            <span v-else>
              <div class="small">
                Rp. {{ row.item.harga_min | numeral('0,0.') }}
              </div>
            </span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="$app.user.can('Verifikasi Katalog Peserta')"
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Verifikasi"
              @click="showDialog(row.item)"
              class="mr-1"
            >
              <i class="fe fe-check-circle"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-if="showModal"
        v-model="showModal"
        hide-footer
        hide-header
        size="lg"
        centered
      >
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-tabs class="tabs-prdct">
            <b-tab title="Informasi Produk" active>
              <div class="verif-katalog row">
                <b-col lg="4">
                  <div class="peserta-wrap">
                    <div class="prdct text-center">
                      <div class="prdct--title">
                        {{ selectedProduct.nama_produk }}
                      </div>
                      <div class="text-center">
                        <div class="prdct--image-large">
                          <lightbox
                            v-if="!_.isEmpty(selectedProduct.images)"
                            :images="getGambar(selectedImage)"
                            :thumbnail="mainImage"
                            :show-caption="false"
                            :show-light-box="false"
                          ></lightbox>
                          <!-- <b-img :src="selectedProduct.images[0].image" width="100px"></b-img> -->
                        </div>
                        <div class="d-flex justify-content-center prdct--image-small">
                          <template v-for="(img, k) in selectedProduct.images">
                            <b-img
                              class="small-img-rounded"
                              :key="k"
                              :src="img.image"
                              @click="clickImage(img)"
                            ></b-img>
                          </template>
                        </div>
                      </div>
                      <div class="prdct--price">
                        <span v-if="selectedProduct.diskon">
                          <div class="font-weight-normal">{{ selectedProduct.harga_min | numeral('$0,0.') }} </div>
                          <b-badge variant="danger">Diskon {{ selectedProduct.diskon_value }}%</b-badge>
                          <div class="h5 font-weight-bold text-danger mb-0">Rp. {{ selectedProduct.harga_diskon | numeral('0,0.') }} </div>
                        </span>
                        <span v-else>
                          <div class="h5 font-weight-bold mb-0">
                            Rp. {{ selectedProduct.harga_min | numeral('0,0.') }}
                          </div>
                        </span>
                      </div>
                    </div>
                  </div>
                </b-col>
                <b-col lg="8" class="divider">
                  <div class="peserta-wrap">
                    <div class="prdct text-left">
                      <div class="prdct--item h6">
                        Deskripsi Produk
                      </div>
                      <div class="small prdct--description" v-html="selectedProduct.keterangan"></div>
                    </div>
                  </div>
                </b-col>
              </div>
            </b-tab>
            <b-tab title="Profil Usaha">
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="8">
                    <div class="prfl-sh--title h5">
                      {{ selectedProduct.profil_usaha.nama_usaha }}
                    </div>
                    <div class="prfl-sh--address small">
                      <span class="district">
                        {{ selectedProduct.profil_usaha.kecamatan | capitalize }} /
                      </span>
                      <span class="city">
                        <i class="fe fe-map-pin"></i>
                        {{ selectedProduct.profil_usaha.kabupaten | capitalize }}
                      </span>
                      <div>
                        <small>{{ selectedProduct.profil_usaha.jenis_usaha ? selectedProduct.profil_usaha.jenis_usaha.nama : null }}</small>
                      </div>
                    </div>
                    <div class="prfl-sh--websites mt-4">
                      <h6 class="mb-2">Website</h6>
                      <template v-if="selectedProduct.profil_usaha.websites.length > 0">
                        <template v-for="(web, key) in selectedProduct.profil_usaha.websites">
                          <div class="small mb-1" :key="key">
                            {{ web.url }}
                          </div>
                        </template>
                      </template>
                      <template v-else>
                        -
                      </template>
                    </div>
                  </b-col>
                  <b-col lg="4">
                    <small>Peserta</small>
                    <div class="prfl-nama h6 mb-0 mt-2">
                      {{ selectedProduct.peserta.nama }}
                    </div>
                    <div class="prfl-nik">
                      {{ selectedProduct.peserta.nik }}
                    </div>
                  </b-col>
                </b-row>
              </div>
            </b-tab>
          </b-tabs>

          <form @submit.prevent="onSubmit" class="mt-4">
            <b-form-group label="Status Verifikasi" :label-cols="3">
              <b-form-radio-group
                id="status"
                required
                v-model="model.published"
                name="published"
                :disabled="$app.user.is_pimpinan ? true : false"
              >
                <b-form-radio value="1">Diterima</b-form-radio>
                <b-form-radio value="2">Ditolak</b-form-radio>
              </b-form-radio-group>
            </b-form-group>
            <b-form-group
              label="Kategori Pemasaran"
              label-for="pemasaran"
              :label-cols="3"
              description="Kosongkan jika tidak mengikuti pemasaran apapun"
            >
              <v-multiselect
                v-model="model.isKategoriPemasaran"
                :options="dataKategoriPemasaran"
                :multiple="true"
                :close-on-select="true"
                :clear-on-select="false"
                placeholder=""
                track-by="nama"
                label="nama"
              >
                <template slot="loading">
                  <ve-loading :active="loadingPemasaran" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="beforeList">
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>
            <b-form-group label="Catatan Verifikasi" label-cols="3">
              <b-form-textarea
                id="publish_note"
                name="publish_note"
                required
                v-model="model.publish_note"
                :rows="3"
                :max-rows="15"
                :disabled="$app.user.is_pimpinan ? true : false"
              ></b-form-textarea>
            </b-form-group>
            <div slot="footer" class="text-right mt-3">
              <b-button
                type="submit"
                variant="success"
                size="md"
                class="shadow"
                :disabled="loading"
              >
                Verifikasi
              </b-button>
            </div>
          </form>
        </div>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'VerifikasiKatalog',
  components: {
    StatistikVerifikasiKatalog: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/kasatpel/StatistikVerifikasiKatalog.vue'),
    FilterDatatables: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/parts/FilterDataTableVerifikasiKatalog.vue')
  },
  filters: {
    capitalize: function (text) {
      if (!text) return ''
      let wordsArray = text.toLowerCase().split(' ')
      let capsArray = []

      wordsArray.forEach(word => {
          capsArray.push(word[0].toUpperCase() + word.slice(1))
      });

      return capsArray.join(' ')
    },
  },
  mixins: [table],
  data() {
    return {
      modelName: 'katalog_usaha',
      resourceRoute: 'katalog-usaha',
      loading: false,
      loadingPemasaran: false,
      dataKategoriPemasaran: [],
      showModal: false,
      args: {},
      fields: [
        { key: 'actions', label: 'Act', class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nama_produk',
          label: 'Nama Produk',
          sortable: true,
          class: 'w-20',
        },
        {
          key: 'gambar',
          label: 'Foto Produk',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'harga',
          label: 'Harga',
          class: 'w-13',
          sortable: false
        },
        {
          key: 'peserta',
          label: 'Peserta',
          class: 'w-13',
        },
        {
          key: 'created_at',
          label: 'Tgl Upload',
          class: 'text-center w-10',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true
        },
      ],
      actions: {},
      selectedProduct: {},
      model: {
        published: null,
        publish_note: null,
        isKategoriPemasaran: null,
      },
      selectedImage: null,
      mainImage: null
    }
  },
  mounted() {
    this.$root.$on('bv::modal::hide', (bvEvent, modalId) => {
      this.selectedProduct = {}
    })
    if(!this.$app.user.can('Verifikasi Katalog Peserta')) {
      this.fields.shift();
    }
  },
  methods: {
    getGambarSlide(gambar) {
      return gambar.map(img => {
        return img.image
      })
    },
    async showDialog(item) {
      this.fetchKategoriPemasaran()
      this.showModal = true
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.katalog-usaha.view_product`, {
            katalog_usaha: item.slug_path
          })
        )
        this.selectedProduct = data.data
        this.model.published = data.data.published
        this.model.publish_note = data.data.publish_note
        let kategoriPemasaran = data.data.kategori_pemasaran_detail.map(el => {
          return {
            id: el.id,
            nama: el.nama
          }
        })
        this.model.isKategoriPemasaran = kategoriPemasaran

        if (!_.isEmpty(data.data.images)) {
          this.mainImage = data.data.images[0].image
        }

        this.loading = false
      } catch (error) {
        this.loading = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    async onSubmit() {
      this.loading = true

      this.model.isKategoriPemasaran = _.map(this.model.isKategoriPemasaran, 'id').join(',')

      let formData = this.$app.objectToFormData(this.model)
      formData.append('_method', 'PATCH')

      try {
        let action = this.$app.route('admin.katalog-usaha.verify_product',{
          katalog_usaha: this.selectedProduct.slug_path
        })
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.showModal = false
        this.onContextChanged()
        this.$app.noty[data.status](data.message)
      } catch (error) {
        this.loading = false
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
    onRefresh() {
      if (!this.$app.user.is_pimpinan) this.$refs.statistikKatalog.refresh()
      this.onContextChanged()
    },
    getGambar(image = null) {
      if (!_.isEmpty(this.selectedProduct.images)) {
        let images = this.selectedProduct.images.map(img => {
          return img.image
        })

        if (image != null) images.unshift(image.image)
        return images
      } else {
        return null
      }
    },
    clickImage(img) {
      this.selectedImage = img
      this.mainImage = img.image
    },
    async fetchKategoriPemasaran() {
      try {
        this.loadingPemasaran = true

        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search_multi`, {jenis:'11'})
        )
        this.dataKategoriPemasaran = _.filter(data.items, { 'jenis_referensi': 11 })

        this.loadingPemasaran = false
        return data.items
      } catch (error) {
        this.loadingPemasaran = false
        this.$app.error(error)
      }
    },
    setArgs(val) {
      // console.log(val);
      // if (val) {
      this.args = val
      // console.log(this.args);
      // }
      this.onRefresh()
    }
  }
}
</script>

<style lang="scss">
.lightbox, .lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.lightbox__thumbnail {
  img {
    border-radius: 10px;
    overflow: hidden;
    width: 100px !important;
    height: auto;
  }
}

.tabs-prdct {
  .nav-tabs {
    .nav-link {
      border-radius: 10px 10px 0 0;
      &.active {
        color: #F46A46;
        font-weight: bold;
        border-radius: 10px 10px 0 0;
      }
    }
  }

  .tab-content {
    border: 1px solid rgba(0, 40, 100, 0.12);
    border-radius: 0 0 10px 10px;
    .tab-pane {
      padding: .5rem;
    }
  }
}

.verif-katalog {
  overflow-x: hidden;
  overflow-y: auto;
  padding: .4rem 0 .5rem 0;
  .peserta-wrap {
    padding: .3rem;
    .psrt {
      margin: .15rem;
      padding: .68rem;
      border: 1px solid #ececec;
      border-radius: 10px;
    }
    .prdct {
      &--image-large {
        margin-bottom: .4rem;
        img {
          width: 90px;
          border-radius: 10px;
        }
      }
      &--image-small {
        img {
          width: 35px;
          border-radius: 10px;
        }
      }
      &--price {
        margin-top: .5rem;
      }
      &--title {
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.05;
        margin-bottom: .66em;
      }
      &--description {
        max-height: 235px;
        overflow-x: hidden;
        overflow-y: auto;

        &:hover {
          &::-webkit-scrollbar{
            background-color: rgba(230, 230, 230, .8);
            &:hover {
              background-color: rgba(230, 230, 230, 1);
            }
          }
          &::-webkit-scrollbar-track {
            box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
            background-color: rgba(230, 230, 230, .8);

            &:hover {
              background-color: rgba(230, 230, 230, 1);
            }
          }
          &::-webkit-scrollbar-thumb {
            box-shadow: inset 0 0 6px rgba(0, 0, 0, .1);
            background-color: rgba(115, 115, 115, .3);

            &:hover {
              background-color: rgba(115, 115, 115, .5);
            }
          }
        }

        &::-webkit-scrollbar {
          width: .45rem;
          background-color: rgba(230, 230, 230, 0);

          &:hover {
            background-color: rgba(230, 230, 230, 0);
          }
        }

        &::-webkit-scrollbar-track {
          border-radius: 3rem;
          background-color: rgba(230, 230, 230, 0);

          &:hover {
            background-color: rgba(230, 230, 230, 0);
          }
        }

        &::-webkit-scrollbar-thumb {
          border-radius: 3rem;
          background-color: rgba(115, 115, 115, 0);

          &:hover {
            background-color: rgba(115, 115, 115, 0);
          }
        }

        p {
          max-height: 225px;
          overflow-x: hidden;
          overflow-y: auto;
        }
      }
    }
    .small-img-rounded {
      width: 34px;
      border-radius: 12px;
      margin-top: 3px;
      border: 2px solid #fff;

      &:hover {
        cursor: pointer;
      }
    }
  }
  .divider {
    border-left: 1px solid #ececec;
  }
}
.w-20 {
  width: 20%;
}
.w-13 {
  width: 13%;
}
.w-10 {
  width: 10%;
}
</style>
