<template>
  <div class="produk-form">
    <b-form-group
      label="Nama Produk"
      label-for="nama_produk"
      :label-cols="3"
      :feedback="feedback('nama_produk')"
      description="Nama produk terdiri dari jenis produk, merek, dan keterangan seperti warna, bahan, atau tipe."
    >
      <b-row>
        <b-col md="12">
          <b-form-input
            id="nama_produk"
            name="nama_produk"
            required
            placeholder
            v-model="model.nama_produk"
            :state="state('nama_produk')"
          ></b-form-input>
        </b-col>
      </b-row>
    </b-form-group>
    <b-form-group
      label="Foto Produk"
      label-for="foto_produk"
      :label-cols="3"
      :feedback="feedback('foto_produk')"
    >
      <b-row class="foto_produk_group pt-2 pb-2">
        <template v-for="(foto, index) in model.foto_produk">
          <div class="product-image" :key="index">
            <image-cropper
              :id="`produk_${index}`"
              :ref="`imgProduk${index}`"
              size="md"
              quality="med"
              @process="onProcess"
            >
              <div class="product-image-container">
                <span :ref="`imgIcon${index}`" class="image-icon"></span>
                <b-img
                  class="image-preview img-product"
                  :src="preview[index].image_url"
                  variant="white"
                ></b-img>
              </div>
            </image-cropper>
            <h4 class="btn-remove-pict" v-if="hasImage(foto.id, index)">
              <b-badge
                @click="removeGambar(index)"
                variant="danger"
                v-b-tooltip.hover
                title="Hapus Gambar"
              >
                <i class="fe fe-trash"></i>
              </b-badge>
            </h4>
          </div>
        </template>
        <div class="small text-muted pl-1">Format gambar .jpg .jpeg .png dan ukuran maksimal 10 Mb</div>
      </b-row>
    </b-form-group>
    <b-form-group
      label="Harga"
      label-for="harga"
      :label-cols="3"
      :feedback="feedback('harga')"
    >
      <currency-input
        class="form-control"
        required
        :decimal-length="0"
        :value="model.harga_min"
        @change="updateHarga"
        v-model="model.harga_min"
        currency="IDR"
        locale="id">
      </currency-input>
      <div class="mt-4">
        <div class="d-flex">
          <c-switch
            v-model="model.diskon"
          ></c-switch>
          <span class="ml-2 small text-info">Apakah produk mempunyai diskon?</span>
        </div>
      </div>
    </b-form-group>
    <div v-if="model.diskon">
      <b-form-group
        label="Diskon"
        label-for="diskon"
        :feedback="feedback('diskon')"
        :label-cols="3"
      >
        <b-row>
          <b-col cols="3">
            <b-input-group>
              <b-form-input
                id="fielddiskon"
                name="fielddiskon"
                :required="model.diskon"
                min="1"
                max="100"
                type="number"
                @change="updateDiscount"
                v-model="model.fielddiskon"
                v-mask="'###'"
                :state="state('fielddiskon')"
                placeholder="Contoh : 50"
                class="col-12"
              ></b-form-input>
              <b-input-group-append>
                <b-input-group-text data-toggle>
                  <i class="fe fe-percent"></i>
                </b-input-group-text>
              </b-input-group-append>
            </b-input-group>
          </b-col>
          <b-col cols="5">
            <currency-input
              class="col-12 form-control ml-4 font-weight-bold"
              id="harga_diskon"
              name="harga_diskon"
              :readonly="true"
              v-model="model.harga_diskon"
              :decimal-length="0"
              currency="IDR"
              locale="id"
              placeholder="Total Harga"
            ></currency-input>
          </b-col>
        </b-row>
      </b-form-group>
    </div>
    <b-form-group
      label="Keterangan Produk"
      label-for="keterangan"
      :label-cols="3"
      :feedback="feedback('keterangan')"
    >
      <p-richtexteditor
        name="keterangan"
        v-model="model.keterangan"
        v-validate="'required'"
        data-vv-name="keterangan"
        data-vv-as="Keterangan"
        :image-upload="false"
        :state="state('keterangan')"
      ></p-richtexteditor>
    </b-form-group>
    <template v-if="$app.user.is_pendamping">
      <b-form-group
        label="Pemasaran"
        label-for="pemasaran"
        :label-cols="3"
        :feedback="feedback('pemasaran')"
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
          :state="state('pemasaran')"
        >
          <template slot="loading">
            <ve-loading :active="loadingPemasaran" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
          </template>
          <template slot="beforeList">
          </template>
          <template slot="noResult">Data tidak ditemukan</template>
        </v-multiselect>
      </b-form-group>
    </template>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'
import _ from 'lodash'

export default {
  name: 'KatalogUsahaForm',
  components: {
    ImageCropper: () =>
      import(/* webpackChunkName: "backend-peserta" */ '@/backend/components/ImageCropper'),
  },
  mixins: [form],
  props: {
    loading: {
      type: Boolean,
    },
    model: {
      type: Object,
    },
    preview: {
      type: Array,
    },
  },
  data() {
    return {
      loadingPemasaran: false,
      dataKategoriPemasaran: [],
    }
  },
  watch: {
    'model.diskon': function() {
      if(this.model.diskon == false) {
        this.clearDiskon()
      }
    },
  },
  created(){
    this.fetchKategoriPemasaran()
  },
  methods: {
    async onProcess(result) {
      let vm = this
      let index = result.element_id.split('_').pop()
      vm.model.foto_produk[index].id = index
      vm.model.foto_produk[index].file = result

      vm.preview[index].id = index
      vm.preview[index].file = result
      vm.preview[index].image_url = result.inputURL
      vm.$emit('process', vm.model.foto_produk)
    },
    hasImage(id = null, index) {
      if(id) {
        let cropper = this.$refs[`imgProduk${index}`]
        if(cropper != undefined) {
          let labelUploader = cropper[0].$refs.label_uploader
          labelUploader.setAttribute('for', [`${labelUploader.htmlFor} has-image`])
          return true
        }
        return true
      }

      return false
    },
    removeGambar(id) {
      this.model.images = this.model.foto_produk.filter((file, index) => {
        return index === id
      })

      // clear preview and model foto produk
      this.model.foto_produk[id].id = null
      this.preview[id].image_url = null

      let cropper = this.$refs[`imgProduk${id}`]
      let labelUploader = cropper[0].$refs.label_uploader

      // get label for id, ex:input-for-image-uploader-uniqueID
      let forLabel = labelUploader.htmlFor.split(' ').shift();
      labelUploader.setAttribute('for', [`${forLabel}`])
    },
    updateHarga(event) {
      this.model.harga_min = event
      // this.model.harga_min = event.target.$ci.numberValue
      let diskon = this.model.harga_min - (this.model.harga_min * (this.model.fielddiskon/100))
      this.$emit('update-discount', diskon)
    },
    updateDiscount(event) {
      let diskon = this.model.harga_min - (this.model.harga_min * (this.model.fielddiskon/100))
      this.$emit('update-discount', diskon)
      // console.log(`update diskon : ${diskon}`);
    },
    async clearDiskon() {
      this.model.harga_diskon = 0
      this.model.fielddiskon = 0
    },
    async fetchKategoriPemasaran(){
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
  }
}
</script>

<style lang="scss">
  .produk {
    .custom-switch {
      padding-left: 0 !important;
    }
  }
  .foto_produk_group {
    display: inline-block;
    padding-left: .5rem;

    .product-image {
      position: relative;
      height: auto;
      box-sizing: border-box;
      display: inline-block;
      line-height: normal !important;
      padding: 10px 5px;
      border-width: initial;
      border-style: none;
      border-color: initial;
      border-image: initial;
      background: none;
      overflow: hidden;

      label {
        cursor: pointer;
      }
      label[for*="has-image"] {
        cursor: default;
        .image-icon {
          display: none;
        }
      }

      .product-image-container {
        width: 125px;
        height: 125px;
        border-radius: 10px;
        border: 1px dashed rgba(151, 151, 151, 0.3);
        overflow: hidden;
        .img-product {
          width: 100%;
          height: auto;
          transition: ease-in-out 0.3s;
          box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
        }
      }
      .btn-remove-pict {
        cursor: pointer;
        position: absolute;
        top: 20px;
        right: 15px;
        opacity: .9;
        &:hover {
          opacity: 1;
        }

        .badge {
          padding: 7px;
          border-radius: 8px;
        }
      }
      .image-icon {
        display: inline-block;
        width: 50px;
        height: 50px;
        position: absolute;
        top: 50%;
        left: 52.8%;
        transform: translate(-50%, -50%);
        opacity: .5;
        background-size: contain;
        background-position: center center;
        background-repeat: no-repeat;
        background-image: url('/assets/jakpreneur/imgplaceholder.svg');
      }
    }
  }
  .hide-me {
    position: relative;
    width: 0;
    height: 0;
    border: none;
    border-radius: 5px;
    background: none;
    left: 0%;
    bottom: 0;
    z-index: -1;
    opacity: 0;
  }
</style>
