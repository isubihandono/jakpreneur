<template>
  <div>
    <b-row class="">
      <b-col xl="12" v-if="selectedPage == 1">
        <div class="wrapper p-l-40 p-r-40 p-xs-20">
          <FormAkun
            :model="model"
            :attr-page="attrPage"
            :pages="pages"
          ></FormAkun>
        </div>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 2">
        <div class="wrapper p-l-40 p-r-40 p-xs-20">
          <FormProfil
            :model="model"
            :attr-page="attrPage"
            :pages="pages"
          ></FormProfil>
        </div>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 3">
        <div class="wrapper p-l-40 p-r-40 p-xs-20">
          <FormUnggahDokumen :model="model"></FormUnggahDokumen>
        </div>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import FormAkun from '../parts/FormAkun'
import FormProfil from '../parts/FormProfil'
import FormUnggahDokumen from '../parts/FormUnggahDokumen'
import VueRecaptcha from 'vue-recaptcha'
import { Validator } from 'vee-validate'
import DatePicker from 'vuejs-datepicker'
import { id } from 'vuejs-datepicker/dist/locale'
import moment from 'moment'
import _ from 'lodash'
import PhoneNumber from 'awesome-phonenumber'

export default {
  name: 'FormDaftar',
  components: {
    FormAkun,
    FormProfil,
    FormUnggahDokumen,
  },
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    selectedPage: {
      type: Number,
      default: 1,
    },
    pageName: {
      type: String,
      default: '',
    },
    pages: {
      type: Array,
      default: () => {
        return []
      },
    },
    attrPage: {
      type: Object,
      default: () => {},
    },
  },
  inject: ['getParentValidator'],
  data() {
    return {
      data: {
        pelatihan: null, //ini diperlukan untuk mengatasi reset model onChange event
      },
      selectedPelatihan: null,
      selectedJenisUsaha: null,
      decimalLength: 0,
      dataSkpd: [],
      jenisUsaha: [],
      jenisPerizinan: [],
      showSelectorSkpd: false,
      selectedSkpd: null,
      haveUsaha: false,
      skpd: null,
      optionHaveUsaha: [
        { value: true, text: 'Punya' },
        { value: false, text: 'Tidak' },
      ],
      optionTahapan: [
        { value: 4, text: 'PERIJINAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' },
      ],
      optionTahapanDki: [
        { value: 2, text: 'PELATIHAN' },
        { value: 3, text: 'PENDAMPINGAN' },
        { value: 4, text: 'PERIJINAN' },
        { value: 5, text: 'PEMASARAN' },
        { value: 6, text: 'PELAPORAN KEUANGAN' },
        { value: 7, text: 'PEMODALAN' },
      ],
      skpdId: null,
    }
  },
  computed: {
    dipilihPelatihan() {
      return this.data.pelatihan !== null
    },
    pesertaNonDki() {
      return !this.$app.profil.ktp_jakarta
    },
    dipilihSkpd() {
      return this.skpd !== null
    },
  },
  watch: {},
  created() {
    this.$validator = this.getParentValidator
    this.loading = true
  },
  methods: {},
}
</script>

<style>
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
#pilih-pelatihan .card {
  box-shadow: none !important;
}
</style>

<style lang="scss">
@mixin btn-white {
  box-shadow: 0 1px 4px -1px rgba(150, 170, 180, 0.5);
  text-align: center;
  padding: 6px 0;
  font-size: 16px;
  line-height: 1.375;
  border-radius: 15px;
  color: #aaa;
}
#have-usaha,
.f-indikator {
  .custom-switch {
    padding-left: 0;
    margin-top: 8px;
  }
}
.pendaftaran .badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}

.btn-details {
  width: 30px;
  height: 30px;
  box-shadow: 0 1px 4px -1px rgba(150, 170, 180, 0.5);
  text-align: center;
  padding: 6px 0;
  font-size: 16px;
  line-height: 1.5;
  border-radius: 15px;
  color: #aaa;
  transition: all 0.25s ease 0s;
  transform: rotate(0deg);
  &.collapsed {
    transform: rotate(180deg);
  }
  i {
    position: relative;
    top: -3px;
  }
}
</style>
