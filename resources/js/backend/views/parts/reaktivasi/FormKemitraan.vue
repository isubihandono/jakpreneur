<template>
  <div v-if="model">

    <h2>KEMITRAAN</h2>

    <b-form-group
      label=""
      label-for="produksi_not_g"
      :feedback="feedback('produksi_not_g')">
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-for="(mitra, index) in model.kemitraan.data" :key="index" class="mb-3">

          <b-col cols="6" lg="6">
            <b-form-group
              label="Kemitraan"
              label-for="kemitraan"
              :feedback="feedback('kemitraan')"
              class="mb-1"
            >
              <b-form-input
                id="kemitraan"
                name="kemitraan"
                type="text"
                v-model="mitra.kemitraan"
                :state="state('kemitraan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="6" lg="6">
            <b-form-group
              label="Nama Mitra"
              label-for="nama"
              :feedback="feedback('nama')"
              class="mb-1"
            >
              <b-form-input
                id="nama"
                name="nama"
                type="text"
                v-model="mitra.nama"
                :state="state('nama')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="12" lg="12">
            <b-form-group
              label="Alamat Mitra"
              label-for="alamat"
              :feedback="feedback('alamat')"
              class="mb-1"
            >
              <b-form-input
                id="alamat"
                name="alamat"
                type="text"
                v-model="mitra.alamat"
                :state="state('alamat')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
            <b-form-group
              label="Telepon"
              label-for="telepon"
              :feedback="feedback('telepon')"
              class="mb-1"
            >
              <b-form-input
                id="telepon"
                name="telepon"
                type="text"
                v-model="mitra.telepon"
                :state="state('telepon')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
            <b-form-group
              label="Kode Lingkup Kemitraan"
              label-for="kode_lingkup"
              :feedback="feedback('kode_lingkup')"
              class="mb-1"
            >
              <v-select2
                id="kode_lingkup"
                label="kode_lingkup"
                required
                class="style-chooser p-0 col"
                v-model="mitra.kode_lingkup"
                :options="dataKodeLingkup"
                :class="{'is-invalid': errors.has('kode_lingkup')}"
                v-validate="'required'"
                data-vv-name="kode_lingkup">
                <template slot="no-options">Pilih Kode Lingkup Kemitraan</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
              <invalid-feedback :error="errors.first('kode_lingkup')"></invalid-feedback>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
            <b-form-group
              label="Kode Pola Kemitraan"
              label-for="kode_pola"
              :feedback="feedback('kode_pola')"
              class="mb-1"
            >
              <v-select2
                id="kode_pola"
                label="kode_pola"
                required
                class="style-chooser p-0 col"
                v-model="mitra.kode_pola"
                :options="dataKodePola"
                :class="{'is-invalid': errors.has('kode_pola')}"
                v-validate="'required'"
                data-vv-name="kode_pola">
                <template slot="no-options">Pilih Kode Pola Kemitraan</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
              <invalid-feedback :error="errors.first('kode_pola')"></invalid-feedback>
            </b-form-group>
          </b-col>




          <b-col v-if="MoreMitra" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeMitra(mitra)">
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge pill variant="success" size="md" @click="addMitra" class="btn-add-market mt-2">
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6">
        </div>
      </div>
    </b-form-group>

  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormKemitraan',
  mixins: [form],
  inject: ["getParentValidator"],
  props: {
    peserta: {
      type: String,
      default: null
    },
    id: {
      type: String,
      default: null
    },
    colLabel: {
      type: [Number, String],
      default: 3
    },
    model: {
      type: Object,
      default: () => {}
    },
    profilPeserta: {
      type: Object,
      default: () => {}
    },
  },
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      loadingReference: false,
      pesertaKelompokSasaran: {},
      modelName: 'id',
      dataKodeLingkup: [
        { id: 'Dalam rangka Supply Chain', nama: 'Dalam rangka Supply Chain' },
        { id: 'Dalam rangka pemasaran produk', nama: 'Dalam rangka pemasaran produk' },
        { id: 'Dalam rangka pembiayaan', nama: 'Dalam rangka pembiayaan' },
        { id: 'Dalam rangka teknologi', nama: 'Dalam rangka teknologi' },
        { id: 'Dalam rangka sdm', nama: 'Dalam rangka sdm' },
        { id: 'Dalam lingkup lainnya', nama: 'Dalam lingkup lainnya' }
      ],
      dataKodePola: [
        { id: 'Inti Plasma', nama: 'Inti Plasma' },
        { id: 'Subkontrak', nama: 'Subkontrak' },
        { id: 'Waralaba', nama: 'Waralaba' },
        { id: 'Perdagangan Umum', nama: 'Perdagangan Umum' },
        { id: 'Distribusi dan keagenan', nama: 'Distribusi dan keagenan' },
        { id: 'Bagi Hasil', nama: 'Bagi Hasil' },
        { id: 'Kerja sama Operasional', nama: 'Kerja sama Operasional' },
        { id: 'Usaha patungan (joint venture)', nama: 'Usaha patungan (joint venture)' },
        { id: 'Penyumberluaran (outsourcing)', nama: 'Penyumberluaran (outsourcing)' },
        { id: 'Bentuk kemitraan lainnya', nama: 'Bentuk kemitraan lainnya' }
      ],

    }
  },
  computed: {
    MoreMitra() {
      if(this.model.kemitraan.data.length > 1) return true
      return false
    }
  },
  watch: {

  },
  async created() {

  },
  methods: {
    removeMitra(item) {
      let index = this.model.kemitraan.data.indexOf(item)
      this.model.kemitraan.data.splice(index, 1);
    },
    addMitra() {
      this.model.kemitraan.data.push({
        kemitraan:null,
        nama:null,
        alamat:null,
        telepon:null,
        kode_lingkup:null,
        kode_pola:null
      });
    },


    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if(!isValid) return false

      this.loading = true
      this.$emit('loading', true)

    },

    onModelChanged() {},
    
  }
}
</script>

<style>

</style>
