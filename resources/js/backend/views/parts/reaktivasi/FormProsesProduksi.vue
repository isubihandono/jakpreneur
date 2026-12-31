<template>
  <div v-if="model">

    <h2>PROSES PRODUKSI</h2>
    <hr>

    <b-form-group :label-cols="5">
      <template slot="label">
        Penggunaan teknologi pada proses produksi
      </template>
      <b-input class="hide-me" :required="!model.proses_produksi.penggunaan_teknologi"></b-input>
      <v-select2
        id="penggunaan_teknologi"
        label="penggunaan_teknologi"
        required
        class="style-chooser p-0 col"
        v-model="model.proses_produksi.penggunaan_teknologi"
        :options="dataPenggunaanTeknologi"
        :class="{'is-invalid': errors.has('penggunaan_teknologi')}"
        v-validate="'required'"
        data-vv-name="penggunaan_teknologi"
        data-vv-as="Penggunaan teknologi pada proses produksi"
      >
        <template slot="no-options">Pilih Penggunaan teknologi</template>
        <template slot="option" slot-scope="option">
          <div class="d-center">{{ option.nama }}</div>
        </template>
        <template slot="selected-option" slot-scope="option">
          <div class="selected d-center text-dark">{{ option.nama }}</div>
        </template>
      </v-select2>
      <invalid-feedback :error="errors.first('penggunaan_teknologi')"></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="5">
      <template slot="label">
        Sarana Produksi/Usaha
      </template>
    </b-form-group>

    <b-form-group
      label-for="a. Gedung/Tempat Usaha"
      :label-cols="5"
      :feedback="feedback('gedung')"
      description="Dalam Unit"
    >
      <template slot="label">
        a. Gedung/Tempat Usaha
      </template>
      <b-form-input
        id="gedung"
        name="gedung"
        required
        placeholder
        v-model="model.proses_produksi.sarana.gedung"
        :class="{'is-invalid': errors.has('gedung')}"
        v-validate="'required'"
        data-vv-name="gedung"
        data-vv-as="a. Gedung/Tempat Usaha"
      ></b-form-input>
      <invalid-feedback :error="errors.first('gedung')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="b. Gudang"
      :label-cols="5"
      :feedback="feedback('gudang')"
      description="Dalam Meter Persegi"
    >
      <template slot="label">
        b. Gudang
      </template>
      <b-form-input
        id="gudang"
        name="gudang"
        required
        placeholder
        v-model="model.proses_produksi.sarana.gudang"
        :class="{'is-invalid': errors.has('gudang')}"
        v-validate="'required'"
        data-vv-name="gudang"
        data-vv-as="b. Gudang"
      ></b-form-input>
      <invalid-feedback :error="errors.first('gudang')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="c. Lantai Jemur"
      :label-cols="5"
      :feedback="feedback('lantai_jemur')"
      description="Dalam Meter Persegi"
    >
      <template slot="label">
        c. Lantai Jemur
      </template>
      <b-form-input
        id="lantai_jemur"
        name="lantai_jemur"
        required
        placeholder
        v-model="model.proses_produksi.sarana.lantai_jemur"
        :class="{'is-invalid': errors.has('lantai_jemur')}"
        v-validate="'required'"
        data-vv-name="lantai_jemur"
        data-vv-as="c. Lantai Jemur"
      ></b-form-input>
      <invalid-feedback :error="errors.first('lantai_jemur')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="d. Kendaraan"
      :label-cols="5"
      :feedback="feedback('kendaraan')"
      description="Dalam Unit"
    >
      <template slot="label">
        d. Kendaraan
      </template>
      <b-form-input
        id="kendaraan"
        name="kendaraan"
        required
        placeholder
        v-model="model.proses_produksi.sarana.kendaraan"
        :class="{'is-invalid': errors.has('kendaraan')}"
        v-validate="'required'"
        data-vv-name="kendaraan"
        data-vv-as="d. Kendaraan"
      ></b-form-input>
      <invalid-feedback :error="errors.first('kendaraan')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="e. Mesin"
      :label-cols="5"
      :feedback="feedback('mesin')"
      description="Dalam Unit"
    >
      <template slot="label">
        e. Mesin
      </template>
      <b-form-input
        id="mesin"
        name="mesin"
        required
        placeholder
        v-model="model.proses_produksi.sarana.mesin"
        :class="{'is-invalid': errors.has('mesin')}"
        v-validate="'required'"
        data-vv-name="mesin"
        data-vv-as="e. Mesin"
      ></b-form-input>
      <invalid-feedback :error="errors.first('mesin')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="f. Peralatan"
      :label-cols="5"
      :feedback="feedback('peralatan')"
      description="Dalam Unit"
    >
      <template slot="label">
        f. Peralatan
      </template>
      <b-form-input
        id="peralatan"
        name="peralatan"
        required
        placeholder
        v-model="model.proses_produksi.sarana.peralatan"
        :class="{'is-invalid': errors.has('peralatan')}"
        v-validate="'required'"
        data-vv-name="peralatan"
        data-vv-as="f. Peralatan"
      ></b-form-input>
      <invalid-feedback :error="errors.first('peralatan')"></invalid-feedback>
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
  },
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      loadingReference: false,
      pesertaKelompokSasaran: {},
      modelName: 'id',
      dataPenggunaanTeknologi: [
        { id: 'Manual', nama: 'Manual' },
        { id: 'Mekanik', nama: 'Mekanik' },
        { id: 'Elektronik', nama: 'Elektronik' },
        { id: 'Digital', nama: 'Digital' },
        { id: 'Artificial Intelligence', nama: 'Artificial Intelligence' }
      ],

    }
  },
  computed: {

  },
  watch: {

  },
  async created() {

  },
  methods: {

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
