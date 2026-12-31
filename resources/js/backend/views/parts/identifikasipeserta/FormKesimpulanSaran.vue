<template>
  <div>
    <b-form-group :label-cols="3">
      <template slot="label">
        Kesimpulan Atas Identifikasi Jakpreneur Tersebut
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.kesimpulan"></b-input>
      <v-multiselect
        v-if="!selectKesimpulanLainnya"
        v-model="model.kesimpulan"
        :options="dataKesimpulan"
        :multiple="false"
        :close-on-select="true"
        :clear-on-select="false"
        placeholder=""
        track-by="nama"
        label="nama"
        v-validate="'required'"
        data-vv-name="kesimpulan"
        data-vv-as="kesimpulan Identifikasi"
      >
        <template slot="beforeList">
          <li class="multiselect__element lainnya" @click.stop="selectOther(1)">
            <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
              <span><strong>Lainnya</strong></span>
            </span>
          </li>
        </template>
        <template slot="noResult">Data tidak ditemukan</template>
      </v-multiselect>

      <b-input-group class="mb-2 mr-sm-2 mb-sm-0" v-if="selectKesimpulanLainnya">
        <template slot="append">
          <b-button variant="outline-danger" @click.stop="cancelOther(1)">
            <i class="fe fe-x"></i> Batal
          </b-button>
        </template>
        <b-input
          id="kesimpulan"
          name="kesimpulan"
          v-model="model.kesimpulan_lainnya"
          v-validate="'required'"
          data-vv-name="kesimpulan"
          data-vv-as="Kesimpulan Identifikasi"
        ></b-input>
      </b-input-group>

      <invalid-feedback :error="errors.first('kesimpulan')"></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="3">
      <template slot="label">
        Rekomendasi untuk Pelatihan yang perlu diiikuti?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.rekomen_pelatihans"></b-input>
      <v-multiselect
        v-if="!selectRekomendasiLainnya"
        v-model="model.rekomen_pelatihans"
        :options="dataRekomenPelatihan"
        :multiple="true"
        :close-on-select="true"
        :clear-on-select="false"
        placeholder=""
        track-by="nama"
        label="nama"
        v-validate="'required'"
        data-vv-name="rekomen_pelatihans"
        data-vv-as="Rekomendasi pelatihan"
      >
        <template slot="loading">
          <ve-loading
            :active="loadingRekomenPelatihan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="35"
          ></ve-loading>
        </template>
        <template slot="beforeList">
          <li class="multiselect__element lainnya" @click.stop="selectOther(2)">
            <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
              <span><strong>Lainnya</strong></span>
            </span>
          </li>
        </template>
        <template slot="noResult">Data tidak ditemukan</template>
      </v-multiselect>

      <b-input-group class="mb-2 mr-sm-2 mb-sm-0" v-if="selectRekomendasiLainnya">
        <template slot="append">
          <b-button variant="outline-danger" @click.stop="cancelOther(2)">
            <i class="fe fe-x"></i> Batal
          </b-button>
        </template>
        <b-input
          id="rekomen_pelatihans"
          name="rekomen_pelatihans"
          v-model="model.rekomen_pelatihan_lainnya"
          v-validate="'required'"
          data-vv-name="rekomen_pelatihans"
          data-vv-as="Rekomendasi pelatihan"
        ></b-input>
      </b-input-group>

      <invalid-feedback :error="errors.first('rekomen_pelatihans')"></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="3">
      <template slot="label">
        Rekomendasi untuk Perizinan Jakpreneur, Perizinan apa yang perlu ditambahkan?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.rekomen_perizinans"></b-input>
      <v-multiselect
        v-if="!selectPerizinanLainnya"
        v-model="model.rekomen_perizinans"
        :options="dataRekomenPerizinan"
        :multiple="true"
        :close-on-select="true"
        :clear-on-select="false"
        placeholder=""
        track-by="nama"
        label="nama"
        v-validate="'required'"
        data-vv-name="rekomen_perizinans"
        data-vv-as="Rekomendasi perizinan"
      >
        <template slot="loading">
          <ve-loading
            :active="loadingRekomenPerizinan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="35"
          ></ve-loading>
        </template>
        <template slot="beforeList">
          <li class="multiselect__element lainnya" @click.stop="selectOther(3)">
            <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
              <span><strong>Lainnya</strong></span>
            </span>
          </li>
        </template>
        <template slot="noResult">Data tidak ditemukan</template>
      </v-multiselect>

      <b-input-group class="mb-2 mr-sm-2 mb-sm-0" v-if="selectPerizinanLainnya">
        <template slot="append">
          <b-button variant="outline-danger" @click.stop="cancelOther(3)">
            <i class="fe fe-x"></i> Batal
          </b-button>
        </template>
        <b-input
          id="rekomen_perizinans"
          name="rekomen_perizinans"
          v-model="model.rekomen_perizinan_lainnya"
          v-validate="'required'"
          data-vv-name="rekomen_perizinans"
          data-vv-as="Rekomendasi perizinan"
        ></b-input>
      </b-input-group>

      <invalid-feedback :error="errors.first('rekomen_perizinans')"></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="3">
      <template slot="label">
        Rekomendasi untuk Pemasaran Jakpreneur, Pemasaran apa yang perlu diikuti untukmengembangkan usaha Jakpreneur
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.rekomen_pemasaran"></b-input>
      <b-form-radio-group
        id="rekomen_pemasaran"
        v-model="model.rekomen_pemasaran"
        name="rekomen_pemasaran"
        v-validate="'required'"
        data-vv-name="rekomen_pemasaran"
        data-vv-as="Rekomendasi pemasaran"
      >
        <b-form-radio value="1">Online</b-form-radio>
        <b-form-radio value="2">Offline</b-form-radio>
        <b-form-radio value="3">Online dan Offline</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('rekomen_pemasaran')"></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="3">
      <template slot="label">
        Saran untuk Pelaporan Keuangan Jakpreneur, Pelaporan Keuangan apa yang sebaiknyadigunakan oleh Jakpreneur?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.pelaporan_keuangan"></b-input>
      <b-form-radio-group
        id="pelaporan_keuangan"
        v-model="model.pelaporan_keuangan"
        name="pelaporan_keuangan"
        v-validate="'required'"
        data-vv-name="pelaporan_keuangan"
        data-vv-as="Pelaporan keuangan"
      >
        <b-form-radio value="sederhana">Sederhana</b-form-radio>
        <b-form-radio value="kompleks">Kompleks</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('pelaporan_keuangan')"></invalid-feedback>
    </b-form-group>

    <b-form-group :label-cols="3">
      <template slot="label">
        Saran untuk Permodalan Jakpreneur, apakah diperlukan permodalan untuk pengembanganusaha Jakpreneur?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.saran_pemodalans"></b-input>
      <v-multiselect
        v-if="!selectPemodalanLainnya"
        v-model="model.saran_pemodalans"
        :options="dataRekomenPemodalan"
        :multiple="true"
        :close-on-select="true"
        :clear-on-select="false"
        placeholder=""
        track-by="nama"
        label="nama"
        v-validate="'required'"
        data-vv-name="saran_pemodalans"
        data-vv-as="Saran untuk pemodalan"
      >
        <template slot="beforeList">
          <li class="multiselect__element lainnya" @click.stop="selectOther(4)">
            <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
              <span><strong>Lainnya</strong></span>
            </span>
          </li>
        </template>
        <template slot="noResult">Data tidak ditemukan</template>
      </v-multiselect>

      <b-input-group class="mb-2 mr-sm-2 mb-sm-0" v-if="selectPemodalanLainnya">
        <template slot="append">
          <b-button variant="outline-danger" @click.stop="cancelOther(4)">
            <i class="fe fe-x"></i> Batal
          </b-button>
        </template>
        <b-input
          id="saran_pemodalans"
          name="saran_pemodalans"
          v-model="model.saran_pemodalan_lainnya"
          v-validate="'required'"
          data-vv-name="saran_pemodalans"
          data-vv-as="Saran untuk pemodalan"
        ></b-input>
      </b-input-group>

      <invalid-feedback :error="errors.first('saran_pemodalans')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Apakah Peserta Sudah Bisa Mengoprasikan Aplikasi JakPreneur Secara Mandiri?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.use_app_pkt"></b-input>
      <b-form-radio-group
        id="use_app_pkt"
        v-model="model.use_app_pkt"
        name="use_app_pkt"
        v-validate="'required'"
        data-vv-name="use_app_pkt"
        data-vv-as="Form ini"
      >
        <b-form-radio value="ya">Ya</b-form-radio>
        <b-form-radio value="tidak">Tidak</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('use_app_pkt')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Kapan Terakhir Membuka Aplikasi JakPreneur?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.open_app_pkt"></b-input>
      <b-form-radio-group
        id="open_app_pkt"
        v-model="model.open_app_pkt"
        name="open_app_pkt"
        v-validate="'required'"
        data-vv-name="open_app_pkt"
        data-vv-as="Form ini"
      >
        <b-form-radio value="1">1 Hari</b-form-radio>
        <b-form-radio value="2">1 Minggu</b-form-radio>
        <b-form-radio value="3">1 Bulan</b-form-radio>
        <b-form-radio value="4">1 Tahun</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('open_app_pkt')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Apa Ada Kendala Dalam Mengoprasikan Aplikasi JakPreneur?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.kendala"></b-input>
      <b-form-radio-group
        id="kendala"
        v-model="model.kendala"
        name="kendala"
        v-validate="'required'"
        data-vv-name="kendala"
        data-vv-as="Form ini"
      >
        <b-form-radio value="ya" @change="sudahPunya(1)">Ya</b-form-radio>
        <b-form-radio value="tidak" @change="belumPunya(1)">Tidak</b-form-radio>
      </b-form-radio-group>
      <invalid-feedback :error="errors.first('kendala')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3" v-if="punyaKendala">
      <template slot="label">
        Jika Ya, Sebutkan Kendala Pengoprasian.
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.kendala_pengoprasian"></b-input>
      <b-form-textarea
        id="kendala_pengoprasian"
        name="kendala_pengoprasian"
        v-model="model.kendala_pengoprasian"
        :state="state('kendala_pengoprasian')"
        :rows="5"
        :max-rows="15"
        required
      ></b-form-textarea>
      <invalid-feedback :error="errors.first('kendala_pengoprasian')"></invalid-feedback>
    </b-form-group>
    <b-form-group :label-cols="3">
      <template slot="label">
        Saran Untuk Mengembangkan Aplikasi JakPreneur?
        <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
      </template>
      <b-input class="hide-me" :required="!model.saran_pengembangan_app"></b-input>
      <b-form-textarea
        id="saran_pengembangan_app"
        name="saran_pengembangan_app"
        v-model="model.saran_pengembangan_app"
        :state="state('saran_pengembangan_app')"
        :rows="5"
        :max-rows="15"
        required
      ></b-form-textarea>
      <invalid-feedback :error="errors.first('saran_pengembangan_app')"></invalid-feedback>
    </b-form-group>
  </div>
</template>

<script>
import form from '../../../mixins/form'
import _ from 'lodash'

  export default {
    name: 'FormKesimpulanSaran',
    mixins: [form],
    props: ['peserta', 'id', 'model'],
    inject: ["getParentValidator"],
    data(){
      return{
        selectKesimpulanLainnya: false,
        selectRekomendasiLainnya: false,
        selectPerizinanLainnya: false,
        selectPemodalanLainnya: false,
        loadingRekomenPelatihan: false,
        loadingRekomenPerizinan: false,
        punyaKendala: false,
        dataKesimpulan: [
          { value: 'perbaikan_produk', nama: 'Rekomendasi Perbaikan Produk' },
          { value: 'pengembangan_usaha', nama: 'Rekomendasi Pengembangan Usaha' },
        ],
        dataRekomenPemodalan: [
          { value: 'pinjaman', nama: 'Pinjaman' },
          { value: 'hibah', nama: 'Hibah' },
          { value: 'bantuan_peralatan', nama: 'Bantuan Peralatan' },
        ],
        dataRekomenPelatihan: [],
        dataRekomenPerizinan: [],
      }
    },
    async created() {
      this.model.peserta_id = this.peserta
      this.$validator = this.getParentValidator
      this.getGeneralReferensi()
    },
    methods: {
      async getGeneralReferensi(){
        try {
          let { data } = await this.$http.get(
            this.$app.route(`admin.general.search_multi`, {jenis:'8,9'})
          )
          this.dataRekomenPelatihan = _.filter(data.items, { 'jenis_referensi': 8 })
          this.dataRekomenPerizinan = _.filter(data.items, { 'jenis_referensi': 9 })

          return data.items
        } catch (error) {
          this.$app.error(error)
        }
      },
      sudahPunya(params){
        if (params == 1) this.punyaKendala = true
      },
      belumPunya(params){
        if (params == 1) {
          this.model.kendala_pengoprasian = ''
          this.punyaKendala = false
        }
      },
      async selectOther(params){
        if (params == 1) {
          this.model.kesimpulan = ''
          this.selectKesimpulanLainnya = true
        }
        if (params == 2) {
          this.model.rekomen_pelatihans = ''
          this.selectRekomendasiLainnya = true
        }
        if (params == 3) {
          this.model.rekomen_perizinans = ''
          this.selectPerizinanLainnya = true
        }
        if (params == 4) {
          this.model.saran_pemodalans = ''
          this.selectPemodalanLainnya = true
        }
      },
      async cancelOther(params){
        if (params == 1) {
          this.model.kesimpulan_lainnya = ''
          this.selectKesimpulanLainnya = false
        }
        if (params == 2) {
          this.model.rekomen_pelatihan_lainnya = ''
          this.selectRekomendasiLainnya = false
        }
        if (params == 3) {
          this.model.rekomen_perizinan_lainnya = ''
          this.selectPerizinanLainnya = false
        }
        if (params == 4) {
          this.model.saran_pemodalan_lainnya = ''
          this.selectPemodalanLainnya = false
        }
      },

    }
  }
</script>

<style lang="scss" scoped>

</style>
