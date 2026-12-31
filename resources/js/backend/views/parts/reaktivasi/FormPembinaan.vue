<template>
  <div v-if="model">

    <h2>PEMBINAAN YANG PERNAH DITERIMA</h2>

    <hr>
    <h4>a.Jenis bantuan yang pernah diikuti</h4>

    <b-form-group
      label-for="1. Teknis Produksi"
      :label-cols="7"
      :feedback="feedback('teknis_produksi')"
    >
      <template slot="label">
        1. Teknis Produksi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.teknis_produksi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="teknis_produksi"
        data-vv-as="1. Teknis Produksi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('teknis_produksi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="2. Pemasaran/Jaringan Usaha"
      :label-cols="7"
      :feedback="feedback('pemasaran')">
      <template slot="label">
        2. Pemasaran/Jaringan Usaha
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.pemasaran"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="pemasaran"
        data-vv-as="2. Pemasaran/Jaringan Usaha"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('pemasaran')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="3. Pembiayaan"
      :label-cols="7"
      :feedback="feedback('pembiayaan')">
      <template slot="label">
        3. Pembiayaan
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.pembiayaan"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="pembiayaan"
        data-vv-as="3. Pembiayaan"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('pembiayaan')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="4. Ekspor"
      :label-cols="7"
      :feedback="feedback('ekspor')">
      <template slot="label">
        4. Ekspor
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.ekspor"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="ekspor"
        data-vv-as="4. Ekspor"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('ekspor')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="5. Digitalisasi"
      :label-cols="7"
      :feedback="feedback('digitalisasi')">
      <template slot="label">
        5. Digitalisasi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.digitalisasi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="digitalisasi"
        data-vv-as="5. Digitalisasi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('digitalisasi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="6. Manajemen"
      :label-cols="7"
      :feedback="feedback('manajemen')">
      <template slot="label">
        6. Manajemen
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.manajemen"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="manajemen"
        data-vv-as="6. Manajemen"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('manajemen')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="7. Standardisasi"
      :label-cols="7"
      :feedback="feedback('standarisasi')">
      <template slot="label">
        7. Standardisasi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.standarisasi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="standarisasi"
        data-vv-as="7. Standardisasi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('standarisasi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="8. Hak Kekayaan Intelektual"
      :label-cols="7"
      :feedback="feedback('hki')">
      <template slot="label">
        8. Hak Kekayaan Intelektual
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.hki"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="hki"
        data-vv-as="8. Hak Kekayaan Intelektual"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('hki')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="9. Mitigasi Kebencanaan"
      :label-cols="7"
      :feedback="feedback('mitigasi')">
      <template slot="label">
        9. Mitigasi Kebencanaan
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan.mitigasi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="mitigasi"
        data-vv-as="9. Mitigasi Kebencanaan"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('mitigasi')"></invalid-feedback>
    </b-form-group>


    <h4>b.Penyelenggara pelatihan/penyuluhan/pendampingan yang pernah/sedang diikuti</h4>

    <b-form-group
      label-for="1. Usaha/perusahaan sendiri"
      :label-cols="7"
      :feedback="feedback('usaha_sendiri')"
    >
      <template slot="label">
        1. Usaha/perusahaan sendiri
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan.usaha_sendiri"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="usaha_sendiri"
        data-vv-as="1. Usaha/perusahaan sendiri"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('usaha_sendiri')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="2. Pemerintah"
      :label-cols="7"
      :feedback="feedback('pemerintah')"
    >
      <template slot="label">
        2. Pemerintah
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan.pemerintah"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="pemerintah"
        data-vv-as="2. Pemerintah"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('pemerintah')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="3. Usaha/perusahaan swasta lain"
      :label-cols="7"
      :feedback="feedback('swasta')"
    >
      <template slot="label">
        3. Usaha/perusahaan swasta lain
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan.swasta"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="swasta"
        data-vv-as="3. Usaha/perusahaan swasta lain"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('swasta')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="4. LSM (Lembaga Swadaya Masyarakat)"
      :label-cols="7"
      :feedback="feedback('lsm')"
    >
      <template slot="label">
        4. LSM (Lembaga Swadaya Masyarakat)
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan.lsm"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="lsm"
        data-vv-as="4. LSM (Lembaga Swadaya Masyarakat)"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('lsm')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="5. Lainnya"
      :label-cols="7"
      :feedback="feedback('lainnya')"
    >
      <template slot="label">
        5. Lainnya
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan.lainnya"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="lainnya"
        data-vv-as="5. Lainnya"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('lainnya')"></invalid-feedback>
    </b-form-group>



    <hr>
    <h4>a.Jenis bantuan modal yang pernah/sedang diterima</h4>

    <b-form-group
      label-for="1. Modal produksi"
      :label-cols="7"
      :feedback="feedback('modal_produksi')"
    >
      <template slot="label">
        1. Modal produksi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan_modal.modal_produksi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="modal_produksi"
        data-vv-as="1. Modal produksi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('modal_produksi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="2. Pemasaran/Jaringan Usaha"
      :label-cols="7"
      :feedback="feedback('pemasaran')">
      <template slot="label">
        2. Pemasaran/Jaringan Usaha
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan_modal.pemasaran"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="pemasaran"
        data-vv-as="2. Pemasaran/Jaringan Usaha"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('pemasaran')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="3. Ekspor"
      :label-cols="7"
      :feedback="feedback('ekspor')">
      <template slot="label">
        3. Ekspor
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan_modal.ekspor"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="ekspor"
        data-vv-as="3. Ekspor"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('ekspor')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="4. Digitalisasi"
      :label-cols="7"
      :feedback="feedback('digitalisasi')">
      <template slot="label">
        4. Digitalisasi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan_modal.digitalisasi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="digitalisasi"
        data-vv-as="4. Digitalisasi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('digitalisasi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="5. Standardisasi"
      :label-cols="7"
      :feedback="feedback('standarisasi')">
      <template slot="label">
        5. Standardisasi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan_modal.standarisasi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="standarisasi"
        data-vv-as="5. Standardisasi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('standarisasi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="6. Hak Kekayaan Intelektual"
      :label-cols="7"
      :feedback="feedback('hki')">
      <template slot="label">
        6. Hak Kekayaan Intelektual
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.bantuan_modal.hki"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="hki"
        data-vv-as="6. Hak Kekayaan Intelektual"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('hki')"></invalid-feedback>
    </b-form-group>

    <h4>b.Penyelenggara bantuan modal yang perna/sedang diterima</h4>

    <b-form-group
      label-for="1. Usaha/perusahaan sendiri"
      :label-cols="7"
      :feedback="feedback('usaha_sendiri')"
    >
      <template slot="label">
        1. Usaha/perusahaan sendiri
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan_modal.usaha_sendiri"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="usaha_sendiri"
        data-vv-as="1. Usaha/perusahaan sendiri"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('usaha_sendiri')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="2. Pemerintah"
      :label-cols="7"
      :feedback="feedback('pemerintah')"
    >
      <template slot="label">
        2. Pemerintah
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan_modal.pemerintah"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="pemerintah"
        data-vv-as="2. Pemerintah"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('pemerintah')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="3. Usaha/perusahaan swasta lain"
      :label-cols="7"
      :feedback="feedback('swasta')"
    >
      <template slot="label">
        3. Usaha/perusahaan swasta lain
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan_modal.swasta"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="swasta"
        data-vv-as="3. Usaha/perusahaan swasta lain"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('swasta')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="4. LSM (Lembaga Swadaya Masyarakat)"
      :label-cols="7"
      :feedback="feedback('lsm')"
    >
      <template slot="label">
        4. LSM (Lembaga Swadaya Masyarakat)
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan_modal.lsm"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="lsm"
        data-vv-as="4. LSM (Lembaga Swadaya Masyarakat)"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('lsm')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="5. Lainnya"
      :label-cols="7"
      :feedback="feedback('lainnya')"
    >
      <template slot="label">
        5. Lainnya
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.penyelenggara_bantuan_modal.lainnya"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="lainnya"
        data-vv-as="5. Lainnya"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('lainnya')"></invalid-feedback>
    </b-form-group>


    <hr>
    <h4>Kebutuhan informasi utama yang diharapkan</h4>

    <b-form-group
      label-for="a. Aspek Teknik Produksi"
      :label-cols="7"
      :feedback="feedback('aspek_teknis_produksi')"
    >
      <template slot="label">
        a. Aspek Teknik Produksi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.kebutuhan.aspek_teknis_produksi"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="aspek_teknis_produksi"
        data-vv-as="a. Aspek Teknik Produksi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('aspek_teknis_produksi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="b. Aspek Permodalan/Pembiayaan "
      :label-cols="7"
      :feedback="feedback('aspek_pemodalan')"
    >
      <template slot="label">
        b. Aspek Permodalan/Pembiayaan
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.kebutuhan.aspek_pemodalan"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="aspek_pemodalan"
        data-vv-as="b. Aspek Permodalan/Pembiayaan "
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('aspek_pemodalan')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="c. Aspek Pemasaran/Jaringan Usaha"
      :label-cols="7"
      :feedback="feedback('aspek_pemasaran')"
    >
      <template slot="label">
        c. Aspek Pemasaran/Jaringan Usaha
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.kebutuhan.aspek_pemasaran"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="aspek_pemasaran"
        data-vv-as="c. Aspek Pemasaran/Jaringan Usaha"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('aspek_pemasaran')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="d. Aspek Lainnya"
      :label-cols="7"
      :feedback="feedback('aspek_lainnya')"
    >
      <template slot="label">
        d. Aspek Lainnya
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.pembinaan.kebutuhan.aspek_lainnya"
        :options="optionTrueFalse"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="aspek_lainnya"
        data-vv-as="d. Aspek Lainnya"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('aspek_lainnya')"></invalid-feedback>
    </b-form-group>


  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormPembinaan',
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
      modelName: 'id',
      optionTrueFalse: [
        { value: true, text: 'Ya' },
        { value: false, text: 'Tidak' }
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

  }
}
</script>

<style>

</style>
