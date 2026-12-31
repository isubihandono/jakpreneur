<template>
  <b-row class="profil-usaha">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-col lg="12">
      <FormProfilUsahaComponent
        :model="model"
        :profil-peserta="profilPeserta"
        :peserta="peserta"
        :id="id"
        ref="formProfilUsaha"
        @loading="setLoading"
      ></FormProfilUsahaComponent>
    </b-col>
  </b-row>
</template>

<script>
import _ from 'lodash'
import FormProfilUsahaComponent from '@/backend/components/FormProfilUsaha'

export default {
  name: 'FormProfilUsaha',
  components: {
    FormProfilUsahaComponent
  },
  props: ['peserta', 'id', 'model'],
  inject: ["getParentValidator"],
  data() {
    return {
      loading: false,
      profilPeserta: {
        nik: null,
        nama: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
        no_rt: null,
        no_rw: null,
        alamat: null,
      },
    }
  },
  async created() {
    // this.model.peserta_id = this.peserta
    this.$validator = this.getParentValidator
    // await this.loadAllReference()
    // await this.fetchDataPeserta()
    // await this.fetchProfilUsaha()
    // if (this.$app.profil.ktp_jakarta) {
    //   this.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    // } else {
    //   this.$set(this.model, 'provinsi',  {id: '31', nama: 'DKI JAKARTA'})
    // }
    // if(!this.isNew) {
    //   if(this.model.websites.length == 0) {
    //     this.model.websites = [{ id: null, jenis: null, url: null}]
    //   }
    // }
  },
  methods: {
    setLoading(val) {
      this.loading = val;
    }
  }
}
</script>

<style>
.preview {
  z-index: 9999;
}
.profil-usaha .v-select .dropdown-toggle {
  border: 1px solid rgba(0, 40, 100, 0.12);
  border-radius: 3px !important;
  line-height: 1.5 !important;
  height: 2.375rem !important;
}
.profil-usaha .badge-required{
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 10px;
  z-index: -1;
  opacity: 0 !important;
}

/* Disable spinner on input type number */
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
.alamat-rumah .label-small {
  font-size: 12px !important;
  font-weight: 300 !important;
  margin-top: 5px !important;
}
.btn-add-market {
  float: right;
  position: relative;
  right: 90px;
  padding:.3rem;
  cursor: pointer !important;
}
.btn-add-market:hover {
  color: #fff;
  background-color: #4b9400;
  border-color: #448700;
}
.info-web {
  font-size: .85rem;
}
</style>

<style lang="scss">
.dropdown-menu {
  li {
    >a {
      padding: 4px 12px;

      .item-opt {
        display: flex;
        align-items: center;
        justify-content: center;
      }
    }
  }
}

.item-opt-selected {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: nowrap;
}

.info-pengisian-url {
  padding: .8rem 0;

  .info-web {
    small {
      font-size: .65rem;
    }
  }
}

.input-group-prepend {
  .input-group-text {
    background-color: #F3F5F9;
  }
}
</style>
