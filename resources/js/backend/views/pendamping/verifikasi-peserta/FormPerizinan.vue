<template>
  <b-row class="pp-data justify-content-center mb-5" :style="`${loadingPerizinan ? 'min-height:10vh;' : '' }`">
    <ve-loading :active="loadingPerizinan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="45"></ve-loading>
    <template v-if="!checkEmptyOrNot(perizinanData)">
      <template v-for="(perizinan, key) in perizinanData">
        <b-col xl="12" :key="key">
          <b-form-group :label-cols="3">
            <template slot="label">
              Nomor Izin Usaha
            </template>
            <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
              <b-input
                id="nomor_perizinan"
                name="nomor_perizinan"
                v-model="perizinan.nomor"
                plaintext
                disabled
              ></b-input>
            </b-input-group>
          </b-form-group>
          <b-form-group :label-cols="3">
            <template slot="label">
              Nama Usaha
            </template>
            <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
              <b-input
                id="nama_usaha"
                name="nama_usaha"
                plaintext
                v-model="perizinan.nama_usaha"
                disabled
              ></b-input>
            </b-input-group>
          </b-form-group>
        </b-col>
      </template>
    </template>
    <template v-else>
      <div class="text-center h5 mb-0" v-if="!loadingPerizinan">
        <i class="fe fe-alert-circle"></i> Peserta Belum Memiliki Perizinan
      </div>
      <div class="text-center h5 mb-0" v-else>
        <i class="fe fe-circle"></i> Memuat Perizinan
      </div>
    </template>
  </b-row>
</template>

<script>
import Loading from "@/backend/components/Loading"
import { createNamespacedHelpers } from 'vuex'
const perizinanStore = createNamespacedHelpers('pesertaperizinan')

export default {
  name: 'FormPerizinan',
  components: {
    Loading
  },
  props: {
    peserta: {
      type: Object,
      default: () => {}
    },
    loading: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      perizinanData: []
    }
  },
  computed: {
    ...perizinanStore.mapState({
      dataPerizinan: 'items',
      loadingPerizinan: 'loading',
    }),
  },
  watch: {
    dataPerizinan: {
      deep: true,
      handler(newVal, oldVal) {
        if(newVal) {
          this.perizinanData = newVal
          this.$emit('changeDataPerizinan', newVal)
        }
      },
    },
    loading: {
      deep: true,
      immediate: true,
      handler(newVal, oldVal) {
        if(newVal) {
          this.cekPerizinanPtsp()
        }
      },
    },
  },
  created() {
    this.cekPerizinanPtsp()
  },
  methods: {
    ...perizinanStore.mapActions({
      getDataList: 'queryItems',
      cekPtsp: 'cekPerizinanPtsp'
    }),
    cekPerizinanPtsp() {
      this.cekPtsp({ pks: this.peserta.pks_slug }).then(response => {
        if (!response.status) {
          // this.$app.errorAlert(_.get(response, 'message'))
          this.reloadData()
        } else {
          // this.$app.noty.success(_.get(response, 'message'))
          this.reloadData()
        }
      })
    },
    reloadData() {
      this.perizinanData = []
      this.getDataList({
        peserta_id: _.get(this.peserta, 'id'),
        page: 0
      })
    },
    checkEmptyOrNot(data) {
      return _.isEmpty(data)
    }
  }
}
</script>

<style lang="scss">
$skeleton-color: #f0eeee;
$skeleton-width: 320px;
$skeleton-offset: 100px;

$image-height: 150px;

$line-height: 16px;
$line-1-width: 50%;
$line-2-width: 80%;

@mixin background {
  background-image: linear-gradient(90deg, $skeleton-color 0px, lighten($skeleton-color, 5%) 30px, $skeleton-color 60px);
  background-size: calc(#{$skeleton-width} + #{$skeleton-offset});
  border-radius: .35rem;
}

@mixin skeleton {
  width: $skeleton-width;
  display: flex;
  align-items: center;
  padding: .55rem 0;

  .image, .line {
    @include background;
    animation: refresh 2s infinite ease-out;
  }

  .image {
    height: $image-height;
  }

  .line {
    height: $line-height;

    &:first-child {
      width: $line-1-width;
    }

    &:last-child {
      width: $line-2-width;
    }
  }
}

.skeleton {
  @include skeleton;
}

.skeleton-loading {
  .velmld-spinner {
    @include skeleton;
    top: 0 !important;
    left: 0 !important;
    transform: none !important;
    padding: .15rem 0;
  }
}

@keyframes refresh {
  0% {
    background-position: calc(-#{$skeleton-offset});
  }

  40%, 100% {
    background-position: $skeleton-width;
  }
}
</style>
