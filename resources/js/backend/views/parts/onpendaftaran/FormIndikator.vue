<template>
  <div>
    <b-form-group :label-cols="3" id="have-usaha" class="f-indikator">
      <template slot="label">
        Apakah sudah memiliki Omset?
      </template>
      <c-switch
        :checked="model.haveOmset"
        @change="handleOmset()"
      ></c-switch>
    </b-form-group>
    <b-form-group
      v-if="model.haveOmset"
      label="Omzet Perbulan"
      :label-cols="3"
    >
      <template slot="label">
        Jumlah Omset rata-rata perbulan:
        <i
          class="fe fe-help-circle text-info"
          v-b-tooltip.hover
          title="Omset adalah pendapatan dari hasil penjualan"
        ></i>
      </template>
      <currency-input
        class="form-control"
        required
        :decimal-length="decimalLength"
        v-model="model.omzet_perbulan"
        currency="IDR"
        locale="id"
        :max="valueMax"
        v-validate="model.haveOmset ? 'required' : ''"
        data-vv-name="omzet_perbulan"
        data-vv-as="Omset"
      ></currency-input>
      <span style="color: #f46a46;" v-if="model.omzet_perbulan >= 100000000">{{ maxOmset }}</span>
      <invalid-feedback :error="errors.first('omzet_perbulan')"></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="3" id="have-aset" class="f-indikator">
      <template slot="label">
        Apakah sudah memiliki Aset?
      </template>
      <c-switch
        :checked="model.haveAsset"
        @change="handleAsset()"
      ></c-switch>
    </b-form-group>
    <b-form-group
      v-if="model.haveAsset"
      label="Aset"
      :label-cols="3">
      <template slot="label">
        Jumlah Aset saat ini:
        <i
          class="fe fe-help-circle text-info"
          v-b-tooltip.hover
          title="Aset adalah sumber daya yang dimiliki yang diharapkan dapat memberikan manfaat usaha"
        ></i>
      </template>
      <b-form-group>
        <template slot="description">
          <strong>Aset Tidak Tetap : </strong> Aset tidak tetap merupakan aset yang umur ekonomisnya KURANG dari 1 tahun
          <br />Contoh : peralatan masak, perlengkapan usaha
        </template>
        <currency-input
          class="form-control"
          @input="sumAset"
          required
          :decimal-length="decimalLength"
          v-model="model.aset_tidak_tetap"
          currency="IDR"
          locale="id"
          :max="valueMax"
          v-validate="model.haveAsset ? 'required' : ''"
          data-vv-name="aset_tidak_tetap"
          data-vv-as="Aset tidak tetap"
        ></currency-input>
        <span style="color: #f46a46;" v-if="model.aset_tidak_tetap >= 100000000">{{ maxAsetTidakTetap }}</span>
        <invalid-feedback :error="errors.first('aset_tidak_tetap')"></invalid-feedback>
      </b-form-group>
      <b-form-group>
        <template slot="description">
          <strong>Aset Tetap : </strong> Aset tidak tetap merupakan aset yang umur ekonomisnya LEBIH dari 1 tahun
          <br />Contoh : Gerobak, Toko, Mobil usaha, Tanah, Bangunan
        </template>
        <currency-input
          class="form-control"
          @input="sumAset"
          required
          :decimal-length="decimalLength"
          v-model="model.aset_tetap"
          currency="IDR"
          locale="id"
          :max="valueMax"
          v-validate="model.haveAsset ? 'required' : ''"
          data-vv-name="aset_tetap"
          data-vv-as="Aset tetap"
        ></currency-input>
        <span style="color: #f46a46;" v-if="model.aset_tetap >= 100000000">{{ maxAsetTetap }}</span>
        <invalid-feedback :error="errors.first('aset_tetap')"></invalid-feedback>
      </b-form-group>
      <b-form-group>
        <template slot="label">
          <strong>Total Aset</strong>
        </template>
        <vue-numeric
          class="form-control"
          currency="Rp"
          separator="."
          v-model="model.total_aset"
          read-only
        ></vue-numeric>
      </b-form-group>
    </b-form-group>

    <b-form-group :label-cols="3" id="have-tenagakerja" class="f-indikator">
      <template slot="label">
        Apakah sudah memiliki Tenaga Kerja?
      </template>
      <c-switch
        :checked="model.haveTenagaKerja"
        @change="handleTenagaKerja()"
      ></c-switch>
    </b-form-group>
    <template slot="label">

    </template>
    <b-form-group
      v-if="model.haveTenagaKerja"
      :label-cols="3"
      description="Jumlah karyawan (tidak termasuk pemilik usaha)"
    >
      <template slot="label">
        Jumlah Karyawan saat ini:
        <i
          class="fe fe-help-circle text-info"
          v-b-tooltip.hover
          title="Karyawan adalah setiap orang yang bekerja kepada suatu unit usaha dan memperoleh balas jasa sesuai dengan perjanjian"
        ></i>
      </template>
      <b-form-input
        class="form-control"
        required
        type="number"
        v-model="model.tenaga_kerja"
        v-validate="model.haveTenagaKerja ? { required: true, numeric: true, max_value:9999, max:4 } : ''"
        data-vv-name="tenaga_kerja"
        data-vv-as="Tenaga kerja"
        min="1"
        max="9999"
      >
      </b-form-input>
      <span style="color: #f46a46;" v-if="model.tenaga_kerja >= 100">{{ maxTenagaKerja }}</span>
      <invalid-feedback :error="errors.first('tenaga_kerja')"></invalid-feedback>
    </b-form-group>
  </div>
</template>

<script>
export default {
  name: 'FormIndikatorOnPendaftaran',
  props: {
    model: {
      type: Object,
      default: () => {}
    },
  },
  inject: ["getParentValidator"],
  data() {
    return {
      decimalLength: 0,
      valueMax: 50000000000,
      maxTenagaKerja: null,
      maxOmset: null,
      maxAsetTetap: null,
      maxAsetTidakTetap: null,
    }
  },
  watch: {
    'model.tenaga_kerja': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100) {
        this.maxTenagaKerja = 'Info: Tenaga Kerja yang anda masukan sudah lebih dari 100'
      } else {
        this.maxTenagaKerja = null
      }
    },
    'model.omzet_perbulan': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100000000) {
        this.maxOmset = 'Info: Omset yang anda masukan sudah lebih dari 100 Juta'
      } else {
        this.maxOmset = null
      }
    },
    'model.aset_tidak_tetap': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100000000) {
        this.maxAsetTidakTetap = 'Info: Aset tidak tetap yang anda masukan sudah lebih dari 100 Juta'
      } else {
        this.maxAsetTidakTetap = null
      }
    },
    'model.aset_tetap': function (newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100000000) {
        this.maxAsetTetap = 'Info: Aset tetap yang anda masukan sudah lebih dari 100 Juta'
      } else {
        this.maxAsetTetap = null
      }
    },
  },
  created() {
    this.$validator = this.getParentValidator
  },
  methods: {
    handleOmset() {
      this.model.haveOmset = !this.model.haveOmset ? true : false
    },
    handleAsset() {
      this.model.haveAsset = !this.model.haveAsset ? true : false
    },
    handleTenagaKerja() {
      this.model.haveTenagaKerja = !this.model.haveTenagaKerja ? true : false
    },
    sumAset() {
      const aset_tidak_tetap = this.model.aset_tidak_tetap
        ? Number(this.model.aset_tidak_tetap)
        : 0
      const aset_tetap = this.model.aset_tetap
        ? Number(this.model.aset_tetap)
        : 0

      const total_aset = aset_tidak_tetap + aset_tetap
      this.model.total_aset = total_aset
    }
  }
}
</script>

<style>
</style>
