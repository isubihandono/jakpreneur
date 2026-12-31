<template>
  <b-card>
    <template v-slot:header>
      <h4 class="mb-0"><i class="fe fe-grid"></i> Tambah Indikator</h4>
    </template>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <PesertaInfoMin
          v-if="model && ($app.user.is_pendamping || $app.user.is_admin_skpd)"
          :model="model"
          v-cloak
        ></PesertaInfoMin>
        <b-form-group label="Jenis Indikator" :label-cols="3">
          <b-form-radio-group
            id="status"
            required
            :disabled="isEdit"
            v-model="model.jenis_indikator"
            name="status_validasi"
            @change="$emit('onChange')"
          >
            <b-form-radio :value="'omset'">Omset</b-form-radio>
            <b-form-radio :value="'aset'">Aset</b-form-radio>
            <b-form-radio :value="'tenaga_kerja'">Tenaga Kerja</b-form-radio>
          </b-form-radio-group>
        </b-form-group>
        <b-form-group
          label="Periode Input"
          :label-cols="3"
          v-if="model.jenis_indikator == 'omset'"
        >
          <b-form-radio-group
            v-model="model.jenis_input"
            :options="optionsJenis"
            :disabled="isEdit"
            @change="$parent.clearForm(true)"
            name="radio-inline"
            required
          ></b-form-radio-group>
        </b-form-group>
        <b-form-group label="Periode Input" :label-cols="3" v-else>
          <b-form-radio-group
            v-model="model.jenis_input"
            :options="optionsJenisAsetTK"
            :disabled="isEdit"
            name="radio-inline"
            @change="$parent.clearForm(true)"
            required
          ></b-form-radio-group>
        </b-form-group>
        <b-form-group
          :label="getJenisInput()"
          label-for="bulan"
          :label-cols="3"
        >
          <ve-loading
            :active="loadingData"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <b-input class="hide-me" :required="!model.tanggal"></b-input>
          <b-input-group>
            <p-datepicker
              ref="tanggal_"
              id="bulan"
              name="bulan"
              input-class="form-control"
              :required="true"
              v-model="model.tanggal"
              :typeable="false"
              :minimum-view="getMinMaxDate"
              :maximum-view="getMinMaxDate"
              :disabled-dates="disabledDates"
              :format="formatDateBulan"
              :calendar-button="false"
              calendar-button-icon="fe fe-calendar"
              :bootstrap-styling="true"
              :clear-button="true"
              :class="{ 'is-invalid': errors.has('bulan') }"
              clear-button-icon="fe fe-x-circle"
              @input="checkPesertaAktif"
            >
            </p-datepicker>
          </b-input-group>
        </b-form-group>
        <div class="form-indikator">
          <b-form-group
            v-if="model.jenis_indikator == 'omset'"
            label="Omset (Rp.)"
            :label-cols="3"
          >
            <currency-input
              class="form-control"
              @input="cekInp"
              required
              :decimal-length="decimalLength"
              v-model="model.omset"
              :max="valueMax"
              currency="IDR"
              locale="id"
            >
            </currency-input>
            <span style="color: #f46a46;" v-if="model.omset >= 100000000">{{
              maxOmset
            }}</span>
          </b-form-group>

          <div v-if="model.jenis_indikator == 'aset'" class="mt-5">
            <b-form-group
              :label-cols="3"
              label="Aset Tidak Tetap (Rp.)"
              label-for="aset_tidak_tetap"
            >
              <template slot="description">
                Aset tidak tetap merupakan aset yang umur ekonomisnya
                <strong>KURANG</strong> dari 1 tahun<br /><em
                >Contoh : peralatan masak, perlengkapan usaha (Sewa/Kontrak
                  tidak termasuk)</em
                >
              </template>
              <currency-input
                class="form-control"
                @input="sumAset"
                required
                :decimal-length="decimalLength"
                v-model="model.aset_tidak_tetap"
                :max="valueMax"
                currency="IDR"
                locale="id"
              >
              </currency-input>
              <span
                style="color: #f46a46;"
                v-if="model.aset_tidak_tetap >= 100000000"
              >{{ maxAsetTidakTetap }}</span
              >
            </b-form-group>
            <b-form-group
              :label-cols="3"
              label="Aset Tetap (Rp.)"
              label-for="aset_tetap"
            >
              <template slot="description">
                Aset tetap merupakan aset yang umur ekonomisnya
                <strong>LEBIH</strong> dari 1 tahun<br /><em
                >Contoh : Gerobak, Toko, Mobil usaha, Tanah, Bangunan.
                  (Sewa/Kontrak tidak termasuk)</em
                >
              </template>
              <currency-input
                class="form-control"
                @input="sumAset"
                required
                :decimal-length="decimalLength"
                v-model="model.aset_tetap"
                :max="valueMax"
                currency="IDR"
                locale="id"
              >
              </currency-input>
              <span
                style="color: #f46a46;"
                v-if="model.aset_tetap >= 100000000"
              >{{ maxAsetTetap }}</span
              >
            </b-form-group>
            <b-form-group :label-cols="3" label-for="total_aset">
              <template slot="label"><strong>Total Aset</strong></template>
              <vue-numeric
                id="total_aset"
                class="form-control"
                currency="Rp"
                separator="."
                v-model="model.total_aset"
                read-only
              ></vue-numeric>
            </b-form-group>
          </div>

          <b-form-group
            v-if="model.jenis_indikator == 'tenaga_kerja'"
            label="Tenaga Kerja"
            :label-cols="3"
            description="Jumlah karyawan (tidak termasuk pemilik usaha)"
          >
            <b-input
              class="form-control"
              v-mask="'####'"
              @input="cekTenagaKerja"
              required
              v-model="model.tenaga_kerja"
            ></b-input>
            <span style="color: #f46a46;" v-if="model.tenaga_kerja >= 100">{{
              maxTenagaKerja
            }}</span>
          </b-form-group>
        </div>
      </b-col>
    </b-row>
    <b-row slot="footer">
      <b-col>
        <b-button
          v-if="isEdit"
          variant="danger"
          class="float-left"
          @click="$emit('onClear')"
          size="md"
          :disabled="loading"
        >Batal</b-button
        >
        <b-button
          type="submit"
          :variant="!isEdit ? 'success' : 'info'"
          size="md"
          class="float-right"
          :disabled="loading"
        >{{ !isEdit ? 'Simpan' : 'Update' }}</b-button
        >
      </b-col>
    </b-row>
  </b-card>
</template>

<script>
import PesertaInfoMin from './PesertaInfoMin'
import moment from 'moment'
import monthSelectPlugin from 'flatpickr/dist/plugins/monthSelect'
import _ from 'lodash'
import { Validator } from 'vee-validate'

export default {
  name: 'FormIndikator',
  components: {
    PesertaInfoMin
  },
  props: {
    edit: Boolean,
    loadings: Boolean,
    loadingModal: Boolean,
    model: {
      type: Object,
      default: function() {}
    }
  },
  data() {
    return {
      loadingData: false,
      valueMax: 50000000000,
      maxOmset: null,
      maxAsetTetap: null,
      maxAsetTidakTetap: null,
      maxTenagaKerja: null,
      decimalLength: 0,
      minMaxView: 'day',
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y',
        // maxDate: new Date(),
        onChange: _.debounce(this.checkByDate, 10)
      },
      configDateMonth: {
        wrap: true,
        time_24hr: false,
        enableTime: false,
        dateFormat: 'd-m-Y',
        onChange: _.debounce(this.checkByDate, 10),
        plugins: [
          new monthSelectPlugin({
            shorthand: true, //defaults to false
            dateFormat: 'm.y', //defaults to "F Y"
            altFormat: 'F Y', //defaults to "F Y"
            theme: 'light' // defaults to "light"
          })
        ]
      },
      disabledDates: {
        from: new Date(),
        to: new Date(),
        // customPredictor: this.customPredictor(date)
        customPredictor: function(date, data) {
          // console.log(data);
          // disables the date if it is a multiple of 5
          if (moment(date).isBefore(new Date(data))) {
            // if(moment(date).isBefore(new Date(data,date))){
            // if(date.getMonth() % 5 == 0){
            return true
            // }
          }
        }
      },
      optionsJenis: [
        { text: 'Harian', value: 'daily' },
        { text: 'Bulanan', value: 'monthly' }
      ],
      optionsJenisAsetTK: [
        { text: 'Semester 1 (Januari - Juni)', value: 'semester1' },
        { text: 'Semester 2 (Juli - Desember)', value: 'semester2' }
      ]
    }
  },
  computed: {
    computeModel() {
      return this.model
    },
    isEdit() {
      return this.edit
    },
    loading() {
      return this.loadings
    },
    pesertaId() {
      return this.peserta_id
    },
    getMinMaxDate() {
      if (this.model.jenis_indikator == 'omset') {
        if (this.model.jenis_input == 'monthly') {
          return 'month'
        } else if (this.model.jenis_input == 'daily') {
          return 'day'
        }
      } else {
        return 'year'
      }
      return ''
    }
  },
  watch: {
    'model.tenaga_kerja': function(newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100) {
        this.maxTenagaKerja =
          'Info: Tenaga Kerja yang anda masukan sudah lebih dari 100'
      } else {
        this.maxTenagaKerja = null
      }
    },
    'model.omset': function(newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100000000) {
        this.maxOmset =
          'Info: Omset yang anda masukan sudah lebih dari 100 Juta '
      } else {
        this.maxOmset = null
      }
    },
    'model.aset_tidak_tetap': function(newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100000000) {
        this.maxAsetTidakTetap =
          'Info: Aset tidak tetap yang anda masukan sudah lebih dari 100 Juta'
      } else {
        this.maxAsetTidakTetap = null
      }
    },
    'model.aset_tetap': function(newValue, oldValue) {
      //ini diperlukan untuk mengatasi reset model onChange event
      if (newValue >= 100000000) {
        this.maxAsetTetap =
          'Info: Aset tetap yang anda masukan sudah lebih dari 100 Juta'
      } else {
        this.maxAsetTetap = null
      }
    }
  },
  created() {
    this.getSysDate()
    this.getMulai()

    // setTimeout(() => {
    //   this.getMulai()
    // }, 15000);
  },
  // mounted(){
  //   console.log({model: this.model});
  // },
  methods: {
    clearDate() {
      this.model.tanggal = ''
    },
    cekInp() {
      var controlNominal = this.model.omset
      if (controlNominal > 10000000000) {
        this.$app.swal({
          title: 'PERINGATAN',
          type: 'warning',
          html: 'Nominal tidak boleh melebihi 10 Milyar <strong>',
          showCloseButton: true,
          showCancelButton: false
        })
        this.model.omset = null
      }
      //this.model.omset = this.model.omset.substr(0, this.maxLimit)
    },
    cekTenagaKerja() {
      var controlTenagaKerja = this.model.tenaga_kerja
      if (controlTenagaKerja > 100) {
        this.$app.swal({
          title: 'PERINGATAN',
          type: 'warning',
          html: 'Jumlah Tenaga Kerja tidak boleh melebihi 100 <strong>',
          showCloseButton: true,
          showCancelButton: false
        })
        this.model.tenaga_kerja = null
      }
      //this.model.omset = this.model.omset.substr(0, this.maxLimit)
    },
    async getMulai() {
      let vm = this
      vm.loadingData = true
      let url = vm.$app.route(
        'admin.peserta-profil-usaha.get-mulai-beroperasi',
        {
          peserta_id: vm.model.peserta_id
        }
      )
      let { data } = await vm.$http.get(url)
      vm.disabledDates.to = new Date(data.mulai_beroperasi)
      vm.loadingData = false
    },
    async getSysDate() {
      const date = await this.$http.get(
        this.$app.route('admin.peserta-indikator.getsysdate')
      )
      this.disabledDates.from = new Date(date.data.date)
    },
    getJenisInput() {
      if (this.model.jenis_indikator == 'omset') {
        if (this.model.jenis_input == 'monthly') {
          return 'Bulan'
        } else if (this.model.jenis_input == 'daily') {
          return 'Tanggal'
        }
        return 'Tanggal'
      } else {
        return 'Tahun'
      }
    },
    formatDateBulan(date) {
      moment.locale('id')
      if (this.model.jenis_indikator == 'omset') {
        if (this.model.jenis_input == 'monthly') {
          return moment(date).format('MMMM YYYY')
        } else if (this.model.jenis_input == 'daily') {
          return moment(date).format('DD-MM-YYYY')
        }
      } else {
        return moment(date).format('YYYY')
      }
    },
    sumAset() {
      const aset_tidak_tetap = Number(this.model.aset_tidak_tetap)
      const aset_tetap = Number(this.model.aset_tetap)
      if (aset_tidak_tetap > 10000000000 || aset_tetap > 10000000000) {
        this.$app.swal({
          title: 'PERINGATAN',
          type: 'warning',
          html: 'Nominal tidak boleh melebihi 10 Milyar <strong>',
          showCloseButton: true,
          showCancelButton: false
        })
        this.model.aset_tidak_tetap = null
        this.model.aset_tetap = null
      }
      const total_aset = aset_tidak_tetap + aset_tetap
      this.model.total_aset = total_aset
    },
    async checkPesertaAktif(selectedDates){
      let date = ''
      date = moment(selectedDates, 'DD-MM-YYYY HH:mm').format(
              'YYYY-MM-DD'
            )
      let url = this.$app.route('admin.peserta-indikator.check-aktif', {
          peserta_id: this.model.peserta_id,
          date:date
        })
        let { data } = await this.$http.get(url)

      if(data.status == 'exists'){
        this.checkByDate(selectedDates)
      }else{
        this.$app.swal({
            title: 'Peringatan!',
            html:
              'Peserta ini telah <strong>' +
              data.data.status_peserta + ' Silahkan konfirmasi ke peserta',
            type: 'info'
          })
      }
      
    },
    async checkByDate(selectedDates) {
      moment.locale('id')
      if (selectedDates) {
        let date = ''
        if (this.model.jenis_indikator == 'omset') {
          if (this.model.jenis_input == 'daily') {
            date = moment(selectedDates, 'DD-MM-YYYY HH:mm').format(
              'YYYY-MM-DD'
            )
          } else if (this.model.jenis_input == 'monthly') {
            date = moment(selectedDates, 'DD-MM-YYYY HH:mm').format(
              'YYYY-MM-DD'
            )
          }
        } else {
          date = moment(selectedDates, 'DD-MM-YYYY HH:mm').format('YYYY')
        }

        let url = this.$app.route('admin.peserta-indikator.check', {
          jenis_indikator: this.model.jenis_indikator,
          peserta_id: this.model.peserta_id,
          is_pkt: this.model.is_pkt,
          date: date,
          jenis_input: this.model.jenis_input
        })
        let { data } = await this.$http.get(url)

        if (data.status == 'exists') {
          let jenis = data.data.jenis == 'daily' ? 'Harian' : 'Bulanan'
          this.$app.swal({
            title: 'Peringatan!',
            html:
              'Anda telah melakukan pengisian <strong>' +
              jenis +
              '</strong> indikator pada bulan <strong>' +
              data.data.bulan +
              '</strong>',
            type: 'info'
          })

          this.$parent.isEdit = false
          this.$parent.clearForm(true)
        } else if (data.status == 'success' && data.data != null) {
          if (data.data.is_validated != 1) {
            this.$parent.isEdit = true
            this.$parent.editIndikator(data.data.id)
          } else {
            let jenis = data.data.jenis_indikator.replace('_', ' ')
            jenis = jenis.charAt(0).toUpperCase() + jenis.slice(1)

            let input = ''
            let tanggal = ''
            let msg = ''
            if (data.data.jenis_indikator != 'omset') {
              input =
                data.data.jenis_input == 'semester1'
                  ? 'Semester 1'
                  : 'Semester 2'
              tanggal = moment(data.data.tanggal_input, 'YYYY-MM-DD').format(
                'YYYY'
              )
              msg =
                '<b>' +
                jenis +
                '</b> pada <b>' +
                input +
                '</b> tahun <b>' +
                tanggal +
                '</b> telah tervalidasi'
            } else {
              if (data.data.jenis_input == 'daily') {
                input = 'Harian'
                tanggal = moment(data.data.tanggal_input, 'YYYY-MM-DD').format(
                  'DD MMMM YYYY'
                )
                msg =
                  '<b>' +
                  jenis +
                  '</b> ' +
                  input +
                  ' pada tanggal <b>' +
                  tanggal +
                  '</b> telah tervalidasi'
              } else {
                input = 'Bulanan'
                tanggal = moment(data.data.tanggal_input, 'YYYY-MM-DD').format(
                  'MMMM YYYY'
                )
                msg =
                  '' +
                  jenis +
                  '</b> ' +
                  input +
                  ' pada bulan <b>' +
                  tanggal +
                  '</b> telah tervalidasi'
              }
            }

            this.$app.swal({
              title: 'Informasi!',
              html: msg,
              type: 'info'
            })
            this.$parent.clearForm(true)
            this.$parent.isEdit = false
          }
        } else {
          this.$parent.clearForm(false)
          this.$parent.isEdit = false
        }
      }
    }
  }
}
</script>

<style scoped>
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
  opacity: 0 !important;
}
</style>
<style>
.class-month header {
  /* display: none !important; */
}
.class-month .all-month {
  width: 100% !important;
}
</style>
