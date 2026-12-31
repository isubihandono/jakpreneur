<template>
  <div>
    <b-row class="justify-content-center">
      <b-col xl="12">
        <b-form-group
          :label-cols="3"
          horizontal
        >
          <template slot="label">
            Pendidikan Terakhir <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-select
            :readonly="readonly"
            required
            v-model="model.pendidikan"
            :options="pendidikan"
            class="mb-3"
          ></b-form-select>
        </b-form-group>
        <b-form-group
          :label-cols="3"
          horizontal
        >
          <template slot="label">
            Sekolah/Universitas <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-input :readonly="readonly" required v-model="model.sekolah"></b-form-input>
        </b-form-group>
        <b-form-group :label-cols="3" horizontal>
          <b-form-input :readonly="readonly" :required="jurusanWajibIsi" v-model="model.jurusan"></b-form-input>
          <template v-if="labelJurusan==true" slot="label">
            Jurusan <i class="fe fe-check-square text-danger"></i>
          </template>
          <template v-else slot="label">
            Jurusan
          </template>
        </b-form-group>
        <b-form-group
          :label-cols="3"
          horizontal
        >
          <template slot="label">
            Tahun Lulus <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-input :readonly="readonly" required v-mask="'####'" v-model="model.tahun_lulus "></b-form-input>
        </b-form-group>
        <b-form-group
          :label-cols="3"
          horizontal
        >
          <template slot="label">
            Nomor Ijazah <i class="fe fe-check-square text-danger"></i>
          </template>
          <b-form-input :readonly="readonly" required v-model="model.ijazah"></b-form-input>
        </b-form-group>
        <!-- <b-form-group label="Keahlian inti yang sudah dimiliki" :label-cols="3" horizontal>
          <b-form-input :readonly="readonly" v-model="model.keahlian"></b-form-input>
        </b-form-group>
        <b-form-group label="Bidang kerja yang diminati" :label-cols="3" horizontal>
          <b-form-input :readonly="readonly" v-model="model.minat"></b-form-input>
        </b-form-group>
        <b-form-group label="Waktu kerja" :label-cols="3" horizontal description="full time, part time, honor">
          <b-form-input :readonly="readonly" v-model="model.waktu_kerja"></b-form-input>
        </b-form-group>
        <b-form-group label="Komunitas" :label-cols="3" horizontal>
          <b-form-input :readonly="readonly" v-model="model.komunitas"></b-form-input>
        </b-form-group>-->
        <b-form-group label="NPWP" :label-cols="3" horizontal>
          <b-form-input :readonly="readonly" v-mask="'##.###.###.#-###.###'" placeholder="00.111.222.3-444.000" v-model="model.npwp"></b-form-input>
        </b-form-group>
        <b-form-group label="Nomor BPJS Ketenagakerjaan" :label-cols="3" horizontal>
          <b-form-input :readonly="readonly" v-mask="'###########'" v-model="model.bpjs"></b-form-input>
        </b-form-group>
        <b-form-group label="Informasi Tambahan" :label-cols="3" horizontal>
          <b-form-textarea :readonly="readonly" v-model="model.keterangan" :rows="3" :max-rows="6"></b-form-textarea>
        </b-form-group>
      </b-col>
    </b-row>
  </div>
</template>

<script>
import pendidikan from '../../reference/pendidikan'
export default {
  name: 'ProfilMencariKerja',
  props: {
    readonly: {
      type: Boolean,
      default: false
    },
    model: {
      type: Object,
      default: () => {}
    }
  },
  data() {
    return {
      pendidikan: pendidikan,
      labelJurusan: 'Jurusan',
      jurusanWajibIsi: false
    }
  },
  watch: {
    'model.pendidikan': function(nP, oP) {
      this.isJurusanWajibIsi()
    }
  },
  methods: {
    isJurusanWajibIsi() {
      let required = ['D3', 'S1', 'S2', 'S3']
      if (required.indexOf(this.model.pendidikan) !== -1) {
        // this.labelJurusan =
        //   "Jurusan <i class='fe fe-check-square text-danger'></i>"
        this.labelJurusan = true
        return true
      }
      this.labelJurusan = false
      this.labelJurusan = 'Jurusan'
      return false
    }
  }
}
</script>
