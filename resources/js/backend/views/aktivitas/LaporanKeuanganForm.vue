<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Tambah Laporan Keuangan' : 'Edit Laporan Keuangan' }}</h3>
            <b-form-group
              label="Periode"
              horizontal
              :label-cols="3"
              :feedback="feedback('periode')"
            >
              <div class="form-inline">
                <b-form-group label="Bulan">
                  <b-form-select required v-model="model.bulan" :options="[1,2,3,4,5,6,7,8,9,10,11,12]"></b-form-select>
                </b-form-group>
                <b-form-group label="Tahun">
                  <b-form-input required v-model="model.tahun" v-mask="'####'"></b-form-input>
                </b-form-group>
              </div>
            </b-form-group>
            <b-form-group
              label="Nilai Aset"
              label-for="nilai_aset"
              horizontal
              :label-cols="3"
              :feedback="feedback('nilai_aset')"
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
              :feedback="feedback('nilai_kewajiban')"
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
              :feedback="feedback('nilai_modal')"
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
              :feedback="feedback('saldo_laba_total')"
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
              :feedback="feedback('keterangan')"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  v-if="typeof pesertaKelompokSasaran.slug_path !== 'undefined'"
                  :to="{ name: 'laporan_keuangan_list', params: { pks: pesertaKelompokSasaran.slug_path } }"
                  exact
                  variant="danger"
                  class="shadow float-right"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  class="float-left shadow"
                  :disabled="pending"
                >{{ isNew ? 'Save' : 'Update' }}</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'

export default {
  name: 'LaporanKeuanganForm',
  mixins: [form],
  props: {
    pks: {
      //tahapan peserta perizinan
      type: String,
      default: null
    }
  },
  data() {
    return {
      loading: false,
      pesertaKelompokSasaran: {},
      modelName: 'laporan_keuangan',
      resourceRoute: 'laporan-keuangan',
      // listPath: '/laporan-keuangan',
      model: {
        peserta_id: null,
        peserta_kelompok_sasaran_id: null,
        bulan: new Date().getMonth(),
        tahun: new Date().getFullYear(),
        nilai_aset: 0,
        nilai_kewajiban: 0,
        nilai_modal: 0,
        saldo_laba_total: 0,
        keterangan: null,
        peserta_kelompok_sasaran: null
      }
    }
  },
  // mounted() {
  //   this.model.peserta_id = this.tahapan.peserta_id
  //   this.model.peserta_kelompok_sasaran_id = this.tahapan.peserta_kelompok_sasaran_id
  // },
  async created() {
    this.loading = true

    await this.fetchData()

    try {
      if (this.isNew) {
        let { data } = await this.$http.get(
          this.$app.route('admin.peserta-profil.peserta_kelompok_sasaran', {
            kelompok_sasaran: this.pks
          })
        )
        this.pesertaKelompokSasaran = data
        this.model.peserta_id = this.pesertaKelompokSasaran.peserta_id
        this.model.peserta_kelompok_sasaran_id = this.pesertaKelompokSasaran.id
      } else {
        this.pesertaKelompokSasaran = this.model.peserta_kelompok_sasaran
      }
    } catch (error) {
      this.$app.error(error)
    }

    this.loading = false
  }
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
</style>
