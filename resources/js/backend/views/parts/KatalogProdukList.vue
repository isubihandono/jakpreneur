<template>
  <b-card no-body>
    <div class="profil-usaha-detail">
      <div class="inner">
        <div class="p-4">
          <loading
            v-if="loading"
            :loading="loading"
            :counts="3"
            width="400"
            :height="isMobile ? 400 : 200"
            type="profil-usaha">
          </loading>
          <ProfilUsahaInfo v-if="!loading" :model="profilUsaha" v-cloak></ProfilUsahaInfo>
        </div>
        <div class="content p-4">
          <b-tabs content-class="mt-3">
            <div class="float-right katalog-action">
              <b-button
                v-if="!loading"
                variant="jakpreneur"
                size="sm"
                class="btn-pill"
                :to="{name: 'katalog_produk_form', params: {profilusaha:profilUsaha.slug_path}}"
                style="transform:scale(.9)"
              >
                <i class="fe fe-plus"></i> Tambah Produk
              </b-button>
              <b-button
                size="sm"
                v-if="isMobile"
                variant="success"
                class="btn-pill"
                @click.stop="onContextMobileChanged"
                style="transform:scale(.9)"
              >
                <i class="fe fe-refresh-cw"></i>
              </b-button>
            </div>
            <b-tab title="Produk" active>
              <b-card v-if="!isMobile">
                <template slot="header">
                  <h3 class="card-title">Katalog Produk</h3>
                  <div class="card-options">
                    <b-button
                      size="sm"
                      variant="success"
                      class="btn-pill"
                      v-b-tooltip.hover
                      title="Refresh Data"
                      @click.stop="onContextChanged"
                    >
                      <i class="fe fe-refresh-cw"></i>
                    </b-button>
                  </div>
                </template>
                <b-datatable
                  ref="datasource"
                  @context-changed="onContextChanged"
                  search-route="admin.katalog-usaha.search-by-profil-usaha"
                  delete-route="admin.katalog-usaha.destroy"
                  :args-route="{profil_usaha: id}"
                  :actions="actions"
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
                    <template slot="HEAD_checkbox" slot-scope="data">
                      <b-form-checkbox :value="true" @click.native.stop @change="checkedAll($event)"></b-form-checkbox>
                    </template>
                    <template slot="checkbox" slot-scope="row">
                      <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
                    </template>
                    <template slot="nomor" slot-scope="row">
                      <span>{{ getRowNumber(row.index) }}</span>
                    </template>
                    <template slot="gambar" slot-scope="row">
                      <lightbox
                        v-if="row.item.gambar.length > 0"
                        :images="getGambarSlide(row.item.gambar)"
                        :thumbnail="row.value[0].thumbnail_url"
                        :ref="'lightbox'+row.item.id"
                        :show-caption="false"
                        :show-light-box="false"
                      ></lightbox>
                    </template>
                    <template slot="active" slot-scope="row">
                      <c-switch :checked="row.value" @change="onActiveToggle(row.item.slug_path)"></c-switch>
                    </template>
                    <template slot="status" slot-scope="row">
                      <b-badge
                        :variant="row.item.published == 1 ? 'success' : 'ditolak'"
                        pill v-if="row.item.published != 0"
                        class="pl-2 pr-2 pt-1 pb-1"
                      >
                        {{ row.item.published == 1 ? 'Diterima' : 'Ditolak' }}
                      </b-badge>
                    </template>
                    <template slot="harga" slot-scope="row">
                      <span v-if="row.item.diskon">
                        <!-- <span>Harga Sebelum Diskon </span> -->
                        <b-badge variant="danger">Diskon {{ row.item.fielddiskon }}%</b-badge>
                        <div class="small">Rp. {{ row.item.harga_diskon | numeral('0,0.') }} </div>
                      </span>
                      <span v-else>
                        <div class="small">
                          Rp. {{ row.item.harga_min | numeral('0,0.') }}
                        </div>
                      </span>
                    </template>
                    <template slot="actions" slot-scope="row">
                      <b-button
                        v-if="row.item.can_edit"
                        size="sm"
                        variant="primary"
                        :to="{name: 'katalog_produk_edit', params: {id: row.item.slug_path, profilusaha: row.item.profil_usaha.slug_path}}"
                        v-b-tooltip.hover
                        :title="$t('buttons.edit')"
                        class="mr-1"
                      >
                        <i class="fe fe-edit"></i>
                      </b-button>
                      <b-button
                        v-if="row.item.can_delete"
                        size="sm"
                        variant="danger"
                        v-b-tooltip.hover
                        :title="$t('buttons.delete')"
                        @click.stop="onDelete(row.item.slug_path)"
                      >
                        <i class="fe fe-trash"></i>
                      </b-button>
                    </template>
                  </b-table>
                </b-datatable>
              </b-card>
              <template v-else>
                <!-- <produks v-if="isMobile" :loading="loading" :produks="dataLoadProvider"></produks> -->
                <data-list-mobile
                  ref="datasourceMobile"
                  @context-mobile-changed="onContextMobileChanged"
                  search-route="admin.katalog-usaha.search-by-profil-usaha"
                  delete-route="admin.katalog-usaha.destroy"
                  :args-route="{profil_usaha: id}"
                  title="Produk Usaha"
                  :paging="true"
                  :filter="false"
                  :items="dataLoadProviderMobile"
                  :search="true"
                  sort-by="created_at"
                  :sort-desc="true"
                  mode="grid"
                >
                  <template slot="extras" slot-scope="row">
                    <b-img class="pict" :src="!_.isEmpty(row.item.gambar) ? row.item.gambar[0].image_url : '/images/placeholder-box.png'"></b-img>
                  </template>
                  <template slot="action-delete" slot-scope="row">
                    <b-button
                      v-if="row.item.can_delete"
                      variant="light"
                      size="sm"
                      class="remove"
                      @click.stop="onDeleteMobile(row.item.slug_path)"
                    >
                      <i class="fe fe-trash"></i> Hapus
                    </b-button>
                  </template>
                  <template slot="action-edit" slot-scope="row">
                    <b-button
                      v-if="row.item.can_edit"
                      variant="light"
                      size="sm"
                      class="edit"
                      :to="{name: 'katalog_produk_edit', params: {id: row.item.slug_path, profilusaha: row.item.profil_usaha.slug_path}}"
                    >
                      <i class="fe fe-edit"></i> Ubah
                    </b-button>
                  </template>
                  <template slot="title" slot-scope="row">
                    <div class="title">{{ row.item.nama_produk }}</div>
                    <div class="price">{{ row.item.harga_min | numeral('$0,0.') }}</div>
                  </template>
                </data-list-mobile>
              </template>
            </b-tab>
            <b-tab title="Info">
              <div class="info-profil-usaha">
                <b-list-group>
                  <b-list-group-item>
                    <small class="font-weight-600">Alamat Usaha</small>
                    <div>{{ profilUsaha.alamat_usaha | capitalize }}</div>
                    <b-row no-gutters class="mt-2">
                      <b-col cols="6">
                        <small class="font-weight-600">Provinsi</small>
                        <div>{{ profilUsaha.provinsi }}</div>
                      </b-col>
                      <b-col cols="6">
                        <small class="font-weight-600">Kabupaten</small>
                        <div>{{ profilUsaha.kabupaten | capitalize }}</div>
                      </b-col>
                    </b-row>
                    <b-row no-gutters>
                      <b-col cols="6">
                        <small class="font-weight-600">Kecamatan</small>
                        <div>{{ profilUsaha.kecamatan | capitalize }}</div>
                      </b-col>
                      <b-col cols="6">
                        <small class="font-weight-600">Kelurahan</small>
                        <div>{{ profilUsaha.kelurahan | capitalize }}</div>
                      </b-col>
                    </b-row>
                  </b-list-group-item>
                  <b-list-group-item>
                    <small class="font-weight-600">Email</small>
                    <div>{{ profilUsaha.email }}</div>
                  </b-list-group-item>
                  <b-list-group-item>
                    <small class="font-weight-600">Ponsel</small>
                    <div>{{ profilUsaha.ponsel }}</div>
                  </b-list-group-item>
                </b-list-group>
              </div>
            </b-tab>
          </b-tabs>
        </div>
      </div>
    </div>
  </b-card>
</template>

<script>
import table from '../../mixins/table'
import mobilelist from '../../mixins/mobilelist'

export default {
  name: 'KatalogProdukList',
  components: {
    ProfilUsahaInfo: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/views/parts/ProfilUsahaInfo'),
    Loading: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/Loading'),
  },
  filters: {
    capitalize: function (text) {
      if (!text) return ''
      let wordsArray = text.toLowerCase().split(' ')
      let capsArray = []

      wordsArray.forEach(word => {
          capsArray.push((word[0] ? word[0].toUpperCase() : '') + word.slice(1))
      });

      return capsArray.join(' ')
    },
  },
  mixins: [table, mobilelist],
  props: ['id'],
  data() {
    return {
      modelName: 'katalog_usaha',
      resourceRoute: 'katalog-usaha',
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'active',
          label: 'Aktif',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'nama_produk',
          label: 'Nama Produk',
          sortable: true,
          class: 'w-25',
        },
        {
          key: 'gambar',
          label: 'Foto Produk',
          sortable: false,
        },
        {
          key: 'harga',
          label: 'Harga',
          sortable: false
        },
        {
          key: 'created_at',
          label: 'Tanggal Upload',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: null,
      profilUsaha: {}
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    }
  },
  created() {
    this.fetchProfilUsaha()
  },
  methods: {
    async fetchProfilUsaha() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta-profil-usaha.show-detail', { id: this.id })
      )
      this.profilUsaha = data.data
      this.loading = false
    },
    getGambarSlide(gambar) {
      return gambar.map(img => {
        return img.file_url
      })
    },
    openGallery(id, idx) {
      this.$refs['lightbox' + id].showImage(idx)
    }
  }
}
</script>
<style>
  .lightbox,
  .lightbox__thumbnail {
    width: 100%;
    height: 100%;
    z-index: 9999 !important;
  }
  .hide-me {
    position: absolute;
    width: calc(100% - 1px);
    height: calc(100% - 1px);
    border: none;
    border-radius: 5px;
    background: none;
    left: 0%;
    bottom: 0;
    z-index: -1;
    opacity: 0;
  }
  .vue-lb-container {
    z-index: 9999 !important;
  }
</style>
<style lang="scss">
  $font-size: 1.06rem;
  $line-height: 1.4;
  $lines-to-show: 2;

  .all-product {
    .card-header {
      padding: 1.5rem 2.4rem;
      border-bottom: none !important;
    }
    .card-body {
      padding-top: 0px;
    }
    .card-options {
      input {
        border-radius: 1rem;
      }
    }
  }
  .product {
    padding: .6rem;
    padding-top: 0;
    cursor: pointer;
    .product-wrap {
      border-radius: .7rem;
      overflow: hidden;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
      transform: scale(.95, .95);
      &::after {
        content: "";
        border-radius: 5px;
        position: absolute;
        z-index: -1;
        top: 0;
        left: 0;
        opacity: 0;
        transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
      }
      &:hover {
        transform: scale(1, 1);
        box-shadow: 0 5px 13px rgba(0,0,0,0.2);
        &::after{
          opacity: 1;
        }
      }
      .product-image {
        width: 100%;
      }
      .product-title-wrap {
        padding: .35rem;
        .product-title {
          font-weight: 600;
          display: block; /* Fallback for non-webkit */
          display: -webkit-box;
          max-width: 400px;
          height: $font-size*$line-height*$lines-to-show; /* Fallback for non-webkit */
          margin: 0 auto;
          font-size: $font-size;
          line-height: $line-height;
          -webkit-line-clamp: $lines-to-show;
          -webkit-box-orient: vertical;
          overflow: hidden;
          text-overflow: ellipsis;
          text-transform: capitalize;
        }
        .product-price {
          font-size: 1rem;
          font-weight: 600;
          color: #f46a46;
        }
      }
    }
  }
  .font-weight-600 {
    font-weight: 600;
  }
</style>
