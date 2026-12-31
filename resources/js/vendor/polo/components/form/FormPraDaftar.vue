<template>
  <div>
    <b-row>
      <b-col xl="12" v-if="selectedPage == 1">
        <div class="wrapper" style="margin-top: -15px">
          <FormInfo
            :attr-page="attrPage"
            :pages="pages"
            :fieldErrors="fieldErrors"
            :resetfield="handleResetField"
            @nextPage="nextPage"
          />
        </div>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 2">
        <div class="wrapper" style="margin-top: -15px">
          <FormPertanyaan
            :model="model"
            :attr-page="attrPage"
            :pages="pages"
          />
        </div>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 99">
        <div class="wrapper" style="margin-top: -15px">
          <FormGaleriJenisUsaha
            :model="model"
            :attr-page="attrPage"
            :pages="pages"
          />
        </div>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 3">
        <div class="wrapper" style="margin-top: -15px">
          <FormPilihJenisUsaha
            :model="model"
            :attr-page="attrPage"
            :pages="pages"
            @goGaleriUsaha="goGaleriUsaha()"
          />
        </div>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 4">
        <div class="wrapper" style="margin-top: -15px">
          <FormSKPDPengampu
            :model="model"
            :attr-page="attrPage"
            :pages="pages"
          />
        </div>
      </b-col>

      <b-col xl="12" v-if="selectedPage == 5">
        <div class="wrapper" style="margin-top: -15px">
          <FormWilayahPendamping
            :model="model"
            :attr-page="attrPage"
            :pages="pages"
          />
        </div>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import FormInfo from '../parts/FormInfo'
import FormPertanyaan from '../parts/FormPertanyaan'
import FormGaleriJenisUsaha from '../parts/FormGaleriJenisUsaha'
import FormPilihJenisUsaha from '../parts/FormPilihJenisUsaha'
import FormSKPDPengampu from '../parts/FormSKPDPengampu'
import FormWilayahPendamping from '../parts/FormWilayahPendamping'

export default {
  name: 'FormPraDaftar',
  components: {
    FormInfo,
    FormPertanyaan,
    FormGaleriJenisUsaha,
    FormPilihJenisUsaha,
    FormSKPDPengampu,
    FormWilayahPendamping,
  },
  props: {
    model: {
      type: Object,
      default: () => {},
    },
    fieldErrors: {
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
    return {}
  },
  computed: {},
  watch: {},
  created() {
    let vm = this

    this.$validator = vm.getParentValidator
    this.loading = vm
  },
  methods: {
    handleResetField(event) {
      alert('masuk')
    },
    nextPage(){
      this.$emit('nextPage')
    },
    async goGaleriUsaha() {
      this.$emit('goGaleriUsaha')
    }
  },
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
