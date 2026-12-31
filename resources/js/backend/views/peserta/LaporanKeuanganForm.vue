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
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card class="mb-0">
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah Laporan Keuangan' : 'Edit Laporan Keuangan' }}
            </h3>
            <b-form-group horizontal :label-cols="3">
              <template slot="label">
                Periode
                <b-badge pill variant="danger" class="ml-2 badge-required">
                  Wajib
                </b-badge>
              </template>
              <div class="form-inline">
                <b-form-group label="Bulan">
                  <b-form-select
                    required
                    v-model="model.bulan"
                    :options="[1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]"
                  ></b-form-select>
                </b-form-group>
                <b-form-group label="Tahun">
                  <b-form-input
                    required
                    v-model="model.tahun"
                    v-mask="'####'"
                  ></b-form-input>
                </b-form-group>
              </div>
            </b-form-group>
            <b-form-group
              label="Nilai Aset"
              label-for="nilai_aset"
              horizontal
              :label-cols="3"
            >
              <vue-numeric
                class="form-control"
                currency="Rp"
                separator="."
                v-model="model.nilai_aset"
              ></vue-numeric>
            </b-form-group>
            <b-form-group
              label="Nilai Kewajiban"
              label-for="nilai_kewajiban"
              horizontal
              :label-cols="3"
            >
              <vue-numeric
                class="form-control"
                currency="Rp"
                separator="."
                v-model="model.nilai_kewajiban"
              ></vue-numeric>
            </b-form-group>
            <b-form-group
              label="Modal"
              label-for="nilai_modal"
              horizontal
              :label-cols="3"
            >
              <vue-numeric
                class="form-control"
                currency="Rp"
                separator="."
                v-model="model.nilai_modal"
              ></vue-numeric>
            </b-form-group>
            <b-form-group
              label="Saldo Laba"
              label-for="saldo_laba_total"
              horizontal
              :label-cols="3"
            >
              <vue-numeric
                class="form-control"
                currency="Rp"
                separator="."
                v-model="model.saldo_laba_total"
              ></vue-numeric>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              horizontal
              :label-cols="3"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$emit('cancelled', true)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >
                  Batal
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  size="sm"
                  type="submit"
                  variant="success"
                  class="float-left shadow"
                >
                  Simpan
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import moment from 'moment'
import { createNamespacedHelpers } from 'vuex'
const keuanganStore = createNamespacedHelpers('pesertalaporankeuangan')

export default {
  name: 'LaporanKeuanganForm',
  props: {
    isNew: {
      type: Boolean,
      default: true
    },
    item: {
      type: Object,
      default: () => {}
    },
    pks: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      model: {
        slug_path: null,
        peserta_id: null,
        peserta_kelompok_sasaran_id: null,
        bulan: new Date().getMonth(),
        tahun: new Date().getFullYear(),
        nilai_aset: 0,
        nilai_kewajiban: 0,
        nilai_modal: 0,
        saldo_laba_total: 0,
        keterangan: null
      }
    }
  },
  computed: {
    ...keuanganStore.mapState({
      loading: 'loadingSimpan'
    })
  },
  created() {
    this.prepareForm()
  },
  methods: {
    ...keuanganStore.mapActions({
      addData: 'add',
      editData: 'edit'
    }),
    prepareForm() {
      if (this.isNew) {
        this.model.peserta_id = this.pks.peserta_id
        this.model.peserta_kelompok_sasaran_id = this.pks.id
      } else {
        this.model.slug_path = this.item.slug_path
        this.model.peserta_id = this.item.peserta_id
        this.model.peserta_kelompok_sasaran_id = this.item.peserta_kelompok_sasaran_id
        this.model.bulan = this.item.bulan
        this.model.tahun = this.item.tahun
        this.model.nilai_aset = this.item.aset
        this.model.nilai_kewajiban = this.item.kewajiban
        this.model.nilai_modal = this.item.modal
        this.model.saldo_laba_total = this.item.laba
        this.model.keterangan = this.item.keterangan
      }
    },
    onSubmit() {
      if (this.isNew) {
        this.addData(this.model).then(response => {
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('submitted', true)
          }
        })
      } else {
        this.editData(this.model).then(response => {
    // console.log(response);
          if (!response.status) {
            this.$app.errorAlert(_.get(response, 'message'))
          } else {
            this.$app.noty.success(_.get(response, 'message'))
            this.$emit('submitted', true)
          }
        })
      }
    }
  }
}
</script>

<style scoped>
.badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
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
</style>
