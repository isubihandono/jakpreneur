<template>
  <div>
    <b-card class="info-peserta mt-0 mb-0">
      <b-row>
        <b-col lg="2" md="2" sm="12">
          <b-img src="/assets/pkt/logo-jakpreneur.png" class="mx-auto d-block" width="100px"></b-img>
          <h4 class="text-center mt-5">{{ model.nama_usaha }}</h4>
          <!-- <div class="text-center text-muted">{{ model.sub_nama }}</div> -->
        </b-col>
        <b-col lg="3" md="3" sm="12" class="mt-3">
          <b-form-group>
            <template slot="label">
              <h5>
                <i class="fe fe-map-pin mr-2"></i>
                <span v-text="!model.alamat_rumah ? (model.kecamatan ? model.kecamatan.nama : null) : model.peserta.kecamatan" class="h5"></span>
              </h5>
            </template>
          </b-form-group>
          <b-form-group>
            <template slot="label">
              <h5>
                <i class="fe fe-tag mr-2"></i>
                <span v-text="model.jenis_usaha ? model.jenis_usaha.nama : '-'" class="h5"></span>
              </h5>
            </template>
          </b-form-group>
          <b-form-group class="mb-1">
            <template slot="label">
              <h5>
                <i class="fe fe-clock mr-2"></i>
                {{ model.mulai_beroperasi | formatDateFull }}
              </h5>
            </template>
          </b-form-group>
        </b-col>
        <b-col lg="3" md="3" sm="12" class="mt-3">
          <b-form-group>
            <template slot="label">
              <h5>
                <i class="fe fe-mail mr-2"></i>
                <span v-text="model.email" class="h5"></span>
              </h5>
            </template>
          </b-form-group>
          <b-form-group>
            <template slot="label">
              <h5>
                <i class="fe fe-phone mr-2"></i>
                <span v-text="model.ponsel" class="h5"></span>
              </h5>
            </template>
          </b-form-group>
          <!-- <b-form-group class="mb-1">
            <template slot="label">
              <h5>
                <i class="fe fe-box mr-2"></i>
                0 Produk
              </h5>
            </template>
          </b-form-group> -->
        </b-col>
        <b-col lg="4" md="4" sm="12">
          <b-button
            variant="success"
            pill
            :to="{name: 'katalog_produk_form_pra', params: {profilusaha:model.slug_path}}"
            class="float-right"
          >
            <i class="fe fe-plus"></i>
            Tambah Produk
          </b-button>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>

<script>
import form from '../../mixins/form'
import moment from 'moment'

export default {
  name: 'ProfilUsahaPraInfo',
  mixins: [form],
  props: {
    model: {
      type: Object
    }
  },
  created() {
    // console.log(this.model);
  }
}
</script>

<style>
.bg-windy {
  background: #16222A;  /* fallback for old browsers */
  background: -webkit-linear-gradient(to right, #16222A, #3A6073);  /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(to right, #16222A, #3A6073); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
}
.b-radius {
  border-radius: 1rem;
}
.info-peserta {
  border: none !important;
  padding: 0.5rem !important;
  border-radius: 0.5rem;
}
.info-peserta .card-body {
  padding: 0.5rem !important;
}
.info-peserta input {
  font-weight: bold !important;
}
</style>
