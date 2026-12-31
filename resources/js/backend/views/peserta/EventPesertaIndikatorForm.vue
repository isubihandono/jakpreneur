<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false">
      <b-card bg-variant="danger" no-body class="m-0">
        <b-card-body class="p-0">
          <b-progress class="m-3">
            <b-progress-bar variant="danger" :value="100" animated>
              <span class="px-5 py-5 text-white">Sedang diproses...</span>
            </b-progress-bar>
          </b-progress>
        </b-card-body>
      </b-card>
    </ve-loading>
    <form @submit.prevent="onSubmit">
      <b-card class="m-0 pi-form">
        <b-card-header class="h4">
          Input Event Peserta Indikator
        </b-card-header>
        <b-card-body class="p-2">
          <b-form-group label-cols="6">
            <template slot="label">
              Omset Selama Event (Rp.)
              <b-badge pill variant="danger" class="ml-2 badge-required">
                Wajib
              </b-badge>
            </template>
            <currency-input
              class="form-control"
              :readonly="model.is_validated == 1 ? true : false"
              required
              :decimal-length="0"
              v-model="model.omset"
              currency="IDR"
              locale="id"
            >
            </currency-input>
          </b-form-group>
          <b-form-group label-cols="6" label="Jumlah Transaksi Selama Event">
            <b-form-input
              v-model="model.jumlah_transaksi"
              :readonly="model.is_validated == 1 ? true : false"
              autocomplete="off"
              v-mask="'######################'"
            ></b-form-input>
          </b-form-group>
        </b-card-body>
        <b-row slot="footer">
          <b-col cols="12" class="text-center">
            <b-button
              @click.stop="$emit('cancelled', true)"
              exact
              class="mr-2"
              variant="danger"
              size="sm"
            >
              Batal
            </b-button>
            <b-button
              v-if="model.is_validated != 1"
              type="submit"
              variant="success"
              size="sm"
            >
              Simpan
            </b-button>
          </b-col>
        </b-row>
      </b-card>
    </form>
  </div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
const appStore = createNamespacedHelpers('app')
const pemasaranStore = createNamespacedHelpers('pesertapemasaran')
export default {
  name: 'EventPesertaIndikatorForm',
  props: {
    pesertaEvent: {
      type: Object,
      default: () => {},
      required: true
    }
  },
  data() {
    return {
      model: {
        id: null,
        slug_path: null,
        peserta_event_id: null,
        omset: 0,
        jumlah_transaksi: 0,
        is_validated: false
      }
    }
  },
  computed: {
    ...pemasaranStore.mapState({
      loading: 'loadingInput'
    })
  },
  created() {
    this.prepareForm()
  },
  methods: {
    ...pemasaranStore.mapActions({
      inputIndikator: 'inputIndikator'
    }),
    prepareForm() {
      this.model.id = _.get(this.pesertaEvent, 'indicator.id')
      this.model.slug_path = _.get(this.pesertaEvent, 'indicator.slug_path')
      this.model.peserta_event_id = _.get(this.pesertaEvent, 'id')
      this.model.is_validated = _.get(
        this.pesertaEvent,
        'indicator.is_validated'
      )
      this.model.omset = parseFloat(_.get(this.pesertaEvent, 'indicator.omset'))
      this.model.jumlah_transaksi = _.get(
        this.pesertaEvent,
        'indicator.jumlah_transaksi'
      )
    },
    onSubmit() {
      this.inputIndikator(this.model).then(response => {
        if (!response.status) {
          this.$app.errorAlert(_.get(response, 'message'))
        } else {
          this.$app.noty.success(_.get(response, 'message'))
          this.$emit('submitted', response.data)
        }
      })
    }
  }
}
</script>

<style lang="scss" scoped>
.pi-form {
  .card-header {
    padding: 0;
    padding-left: 6px;
    min-height: 3rem;
  }
  .card-body {
    padding: .8rem;
  }
}
.badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
</style>
