<template>
  <div>
    <b-card>
      <ve-loading :active="loadingValidasi" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <ProfilUsahaPraInfo v-if="this.$app.user.is_pendamping" :model="profilUsaha" v-cloak></ProfilUsahaPraInfo>
    </b-card>
    <b-card v-if="true">
      <template slot="header">
        <h3 class="card-title">Katalog Produk</h3>
        <div class="card-options">
          <!-- <b-button
            :to="{name: 'katalog_produk_form', params: {profilusaha:id}}"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Tambah Produk"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button> -->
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
        search-route="admin.katalog-usaha-pra.search-by-profil-usaha"
        delete-route="admin.katalog-usaha-pra.destroy"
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
          <template slot="harga" slot-scope="row">
            <span>
              Rp. {{ row.item.harga_min | numeral('0,0.') }}
            </span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="row.item.can_edit"
              size="sm"
              variant="primary"
              :to="{name: 'katalog_produk_edit_pra', params: {id: row.item.slug_path, profilusaha: row.item.profil_usaha.slug_path}}"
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
  </div>
</template>

<script>
import table from '../../mixins/table'
import ProfilUsahaPraInfo from '../parts/ProfilUsahaPraInfo'

export default {
  name: 'KatalogProdukList',
  components: {
    ProfilUsahaPraInfo
  },
  mixins: [table],
  props: ['id'],
  data() {
    return {
      modelName: 'katalog_usaha_pra',
      resourceRoute: 'katalog-usaha-pra',
      // product: {
      //   nama: 'Barang Kali Ada Yang Beli Siapa tau aja gitu ini panjang judulnya buat ngetes aja sih wkwkwk',
      //   harga: '1.000.0000',
      //   image: 'https://jakpreneur.jakarta.go.id/imagecache/large/media/2020/06/24/39047/WhatsApp-Image-2020-06-24-at-15.18.04-(1).jpeg',
      // },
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
          sortable: true
        },
        {
          key: 'gambar',
          label: 'Gambar Produk',
          sortable: false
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
        }
      ],
      actions: null,
      profilUsaha: {}
    }
  },
  created() {
    this.fetchProfilUsaha()
  },
  methods: {
    async fetchProfilUsaha() {
      this.loading = true
      let { data } = await this.$http.get(
        this.$app.route('admin.peserta-pra-profil-usaha.show', { id: this.id })
      )
      this.profilUsaha = data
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
</style>
