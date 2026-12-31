<template>
  <div v-if="model">
    <h2>IZIN DAN STANDARISASI USAHA</h2>

    <h4>Izin Usaha</h4>

    <b-form-group
      label-for="Penanaman Modal Dalam Negeri (PMDN)"
      :label-cols="5"
      :feedback="feedback('pmdn')"
      description="Jumlah"
    >
      <template slot="label"> Penanaman Modal Dalam Negeri (PMDN) </template>
      <b-form-input
        id="pmdn"
        name="pmdn"
        required
        placeholder
        v-model="model.izin_standarisasi_usaha.pmdn"
        :class="{ 'is-invalid': errors.has('pmdn') }"
        v-validate="'required'"
        data-vv-name="pmdn"
        data-vv-as="Penanaman Modal Dalam Negeri (PMDN)"
      ></b-form-input>
      <invalid-feedback :error="errors.first('pmdn')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="Pangan Industri Rumah Tangga (PIRT)"
      :label-cols="5"
      :feedback="feedback('pirt')"
      description="Jumlah"
    >
      <template slot="label"> Pangan Industri Rumah Tangga (PIRT) </template>
      <b-form-input
        id="pirt"
        name="pirt"
        required
        placeholder
        v-model="model.izin_standarisasi_usaha.pirt"
        :class="{ 'is-invalid': errors.has('pirt') }"
        v-validate="'required'"
        data-vv-name="pirt"
        data-vv-as="Pangan Industri Rumah Tangga (PIRT)"
      ></b-form-input>
      <invalid-feedback :error="errors.first('pirt')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="MD/BPOM"
      :label-cols="5"
      :feedback="feedback('bpom')"
      description="Jumlah"
    >
      <template slot="label"> MD/BPOM </template>
      <b-form-input
        id="bpom"
        name="bpom"
        required
        placeholder
        v-model="model.izin_standarisasi_usaha.bpom"
        :class="{ 'is-invalid': errors.has('bpom') }"
        v-validate="'required'"
        data-vv-name="bpom"
        data-vv-as="MD/BPOM"
      ></b-form-input>
      <invalid-feedback :error="errors.first('bpom')"></invalid-feedback>
    </b-form-group>

    <b-form-group label-for="imb" :label-cols="5">
      <template slot="label"> Izin Mendirikan Bangunan (IMB) </template>
      <b-form-checkbox
        id="imb"
        v-model="model.izin_standarisasi_usaha.imb"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="lokasi" :label-cols="5">
      <template slot="label"> Izin Lokasi </template>
      <b-form-checkbox
        id="lokasi"
        v-model="model.izin_standarisasi_usaha.lokasi"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="gangguan" :label-cols="5">
      <template slot="label"> Izin Gangguan (UUG/HO) </template>
      <b-form-checkbox
        id="gangguan"
        v-model="model.izin_standarisasi_usaha.gangguan"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="daftar_perusahaan" :label-cols="5">
      <template slot="label"> Izin Daftar Perusahaan </template>
      <b-form-checkbox
        id="daftar_perusahaan"
        v-model="model.izin_standarisasi_usaha.daftar_perusahaan"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="jasa_keuangan" :label-cols="5">
      <template slot="label"> Jasa Keuangan </template>
      <b-form-checkbox
        id="jasa_keuangan"
        v-model="model.izin_standarisasi_usaha.jasa_keuangan"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="koordinat" :label-cols="5">
      <template slot="label"> Koordinat (untuk usaha Perikanan) </template>
      <b-form-checkbox
        id="koordinat"
        v-model="model.izin_standarisasi_usaha.koordinat"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="tdp" :label-cols="5">
      <template slot="label"> Tanda Daftar Perusahaan (TDP) </template>
      <b-form-checkbox
        id="tdp"
        v-model="model.izin_standarisasi_usaha.tdp"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="lh" :label-cols="5">
      <template slot="label"> Lingkungan Hidup dan Kehutanan) </template>
      <b-form-checkbox
        id="lh"
        v-model="model.izin_standarisasi_usaha.lh"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="esdm" :label-cols="5">
      <template slot="label"> Energi dan Sumber Daya Mineral </template>
      <b-form-checkbox
        id="esdm"
        v-model="model.izin_standarisasi_usaha.esdm"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="ketengarakerjaan" :label-cols="5">
      <template slot="label"> Ketenagakerjaan </template>
      <b-form-checkbox
        id="ketengarakerjaan"
        v-model="model.izin_standarisasi_usaha.ketengarakerjaan"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="simpan_pinjam" :label-cols="5">
      <template slot="label"> Simpan Pinjam </template>
      <b-form-checkbox
        id="simpan_pinjam"
        v-model="model.izin_standarisasi_usaha.simpan_pinjam"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="pupr" :label-cols="5">
      <template slot="label"> Pekerjaan Umum dan Perumahan Rakyat </template>
      <b-form-checkbox
        id="pupr"
        v-model="model.izin_standarisasi_usaha.pupr"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="transportasi" :label-cols="5">
      <template slot="label"> Transportasi </template>
      <b-form-checkbox
        id="transportasi"
        v-model="model.izin_standarisasi_usaha.transportasi"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="kesehatan" :label-cols="5">
      <template slot="label"> Kesehatan, Obat, dan Makanan </template>
      <b-form-checkbox
        id="kesehatan"
        v-model="model.izin_standarisasi_usaha.kesehatan"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <h4>Standarisasi Usaha /Produk</h4>

    <b-form-group
      label-for="Standard Nasional Indonesia (SNI)"
      :label-cols="5"
      :feedback="feedback('sni')"
      description="Jumlah"
    >
      <template slot="label"> Standard Nasional Indonesia (SNI) </template>
      <b-form-input
        id="sni"
        name="sni"
        required
        placeholder
        v-model="model.izin_standarisasi_usaha.sni"
        :class="{ 'is-invalid': errors.has('sni') }"
        v-validate="'required'"
        data-vv-name="sni"
        data-vv-as="Standard Nasional Indonesia (SNI)"
      ></b-form-input>
      <invalid-feedback :error="errors.first('sni')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="Halal"
      :label-cols="5"
      :feedback="feedback('halal')"
      description="Jumlah"
    >
      <template slot="label"> Halal </template>
      <b-form-input
        id="halal"
        name="halal"
        required
        placeholder
        v-model="model.izin_standarisasi_usaha.halal"
        :class="{ 'is-invalid': errors.has('halal') }"
        v-validate="'required'"
        data-vv-name="halal"
        data-vv-as="Halal"
      ></b-form-input>
      <invalid-feedback :error="errors.first('halal')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="Nutrition Fact/ Uji Produk"
      :label-cols="5"
      :feedback="feedback('uji_produk')"
      description="Jumlah"
    >
      <template slot="label"> Nutrition Fact/ Uji Produk </template>
      <b-form-input
        id="uji_produk"
        name="uji_produk"
        required
        placeholder
        v-model="model.izin_standarisasi_usaha.uji_produk"
        :class="{ 'is-invalid': errors.has('uji_produk') }"
        v-validate="'required'"
        data-vv-name="uji_produk"
        data-vv-as="Nutrition Fact/ Uji Produk"
      ></b-form-input>
      <invalid-feedback :error="errors.first('uji_produk')"></invalid-feedback>
    </b-form-group>

    <b-form-group label-for="haccp" :label-cols="5">
      <template slot="label">
        HACCP (Hazard Analisis Critical Control Point)
      </template>
      <b-form-checkbox
        id="haccp"
        v-model="model.izin_standarisasi_usaha.haccp"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="merek" :label-cols="5">
      <template slot="label"> Merek </template>
      <b-form-checkbox
        id="merek"
        v-model="model.izin_standarisasi_usaha.merek"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="mitigasi_kebencanaan" :label-cols="5">
      <template slot="label"> Mitigasi Kebencanaan </template>
      <b-form-checkbox
        id="mitigasi_kebencanaan"
        v-model="model.izin_standarisasi_usaha.mitigasi_kebencanaan"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="iso_9001" :label-cols="5">
      <template slot="label">
        ISO-9001:2015 (Standar Manajemen Keamanan Mutu)
      </template>
      <b-form-checkbox
        id="iso_9001"
        v-model="model.izin_standarisasi_usaha.iso_9001"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="iso_22000" :label-cols="5">
      <template slot="label">
        ISO-22000:2018 (Standar Manajemen Keamanan Pangan)
      </template>
      <b-form-checkbox
        id="iso_22000"
        v-model="model.izin_standarisasi_usaha.iso_22000"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>

    <b-form-group label-for="iso_14001" :label-cols="5">
      <template slot="label">
        ISO-14001:2015 (Sistem Manajemen Lingkungan)
      </template>
      <b-form-checkbox
        id="iso_14001"
        v-model="model.izin_standarisasi_usaha.iso_14001"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted"
      >
      </b-form-checkbox>
    </b-form-group>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormIzinStandarUsaha',
  mixins: [form],
  inject: ['getParentValidator'],
  props: {
    peserta: {
      type: String,
      default: null,
    },
    id: {
      type: String,
      default: null,
    },
    colLabel: {
      type: [Number, String],
      default: 3,
    },
    model: {
      type: Object,
      default: () => {},
    },
  },
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      loadingReference: false,
      modelName: 'id',
    }
  },
  computed: {
    lebihDariSatuKP() {
      if (this.model.identitas_pengusaha.katalog_produks.length > 1) return true
      return false
    },
  },
  watch: {},
  async created() {},
  methods: {
    // removeKP(item) {
    //   let index = this.model.identitas_pengusaha.katalog_produks.indexOf(item)
    //   this.model.identitas_pengusaha.katalog_produks.splice(index, 1);
    // },
    // addKP() {
    //   this.model.identitas_pengusaha.katalog_produks.push({ nama_produk: null, foto_1:null, foto_2:null, foto_3:null, foto_4:null, foto_5:null, });
    // },
  },
}
</script>

<style>
</style>
