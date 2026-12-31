<template>
  <b-row class="profil-usaha">
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-col xl="12">
      <b-form-group :label-cols="3">
        <template slot="label">
          Apakah Usaha Peserta Masih Beroperasional?
          <b-badge v-if="model.id" pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
        </template>
        <b-input class="hide-me" :required="!model.usaha_operasional"></b-input>
        <b-form-radio-group
          id="usaha_operasional"
          v-model="model.usaha_operasional"
          name="usaha_operasional"
          :disabled="model.id ? false : true"
          :required="model.id ? true : false"
          :v-validate="model.id ? 'required' : null"
          data-vv-name="usaha_operasional"
          data-vv-as="Form ini"
        >
          <b-form-radio value="ya">Ya</b-form-radio>
          <b-form-radio value="tidak">Tidak</b-form-radio>
        </b-form-radio-group>
        <invalid-feedback :error="errors.first('usaha_operasional')"></invalid-feedback>
      </b-form-group>

      <b-form-group
        label-for="nama_usaha"
        :label-cols="3"
        class="mt-5"
        description="Misal : Kue Wijaya, Warung Mpok Leha"
      >
        <template slot="label">
          Nama Usaha
        </template>
        <b-form-input
          id="nama_usaha"
          name="nama_usaha"
          required
          disabled
          placeholder
          v-model="model.nama_usaha"
          v-validate="'required'"
        ></b-form-input>
      </b-form-group>
      <b-form-group :label-cols="3">
        <template slot="label">
          Jenis Usaha
          <span v-if="model.id">
            <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
          </span>
        </template>
        <b-input class="hide-me" :required="!model.jenis_usaha"></b-input>
        <v-select2
          id="jenis_usaha"
          label="nama"
          :required="model.id ? true : false"
          :disabled="model.id ? false : true"
          class="style-chooser p-0 col"
          v-model="model.jenis_usaha"
          :options="dataJenisUsaha"
          :v-validate="model.id ? 'required' : false"
          data-vv-name="jenis_usaha"
          data-vv-as="Jenis usaha"
        >
          <template slot="no-options">Pilih Jenis Usaha</template>
          <template slot="option" slot-scope="option">
            <div class="d-center">{{ option.nama }}</div>
          </template>
          <template slot="selected-option" slot-scope="option">
            <div class="selected d-center text-dark">{{ option.nama }}</div>
          </template>
        </v-select2>
        <invalid-feedback :error="errors.first('jenis_usaha')"></invalid-feedback>
      </b-form-group>
      <b-form-group :label-cols="3">
        <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <template slot="label">
          Alamat Usaha
        </template>
        <b-row v-if="model.alamat_rumah">
          <b-col lg="12" md="12" sm="12">
            <b-card
              bg-variant="primary"
              class="rounded alamat-rumah"
            >
              <b-row>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kabupaten</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kabupaten }}</div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kecamatan</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kecamatan }}</div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kelurahan</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.kelurahan }}</div>
                </b-col>
                <b-col lg="12" md="12" sm="12" class="mt-2">
                  <div class="label-small">Alamat Lengkap</div>
                  <div>{{ loadingAlamat ? 'loading...' : profilPeserta.alamat+', RT .'+profilPeserta.no_rt+', RW.'+profilPeserta.no_rw }}</div>
                </b-col>
              </b-row>
            </b-card>
          </b-col>
        </b-row>
        <div v-else>
          <b-row>
            <b-col lg="12" md="12" sm="12">
              <b-card
                bg-variant="primary"
                class="rounded alamat-rumah"
              >
                <b-row>
                  <b-col lg="4" md="4" sm="12">
                    <div class="label-small">Kabupaten</div>
                    <div>{{ loading ? 'loading...' : (model.kabupaten ? model.kabupaten.nama : null) }}</div>
                  </b-col>
                  <b-col lg="4" md="4" sm="12">
                    <div class="label-small">Kecamatan</div>
                    <div>{{ loading ? 'loading...' : (model.kecamatan ? model.kecamatan.nama : null) }}</div>
                  </b-col>
                  <b-col lg="4" md="4" sm="12">
                    <div class="label-small">Kelurahan</div>
                    <div>{{ loading ? 'loading...' : (model.kelurahan ? model.kelurahan.nama : null) }}</div>
                  </b-col>
                  <b-col lg="12" md="12" sm="12" class="mt-2">
                    <div class="label-small">Alamat Lengkap</div>
                    <div>{{ loading ? 'loading...' : model.alamat_usaha+', RT .'+model.no_rt+', RW.'+model.no_rw }}</div>
                  </b-col>
                </b-row>
              </b-card>
            </b-col>

          </b-row>
        </div>
      </b-form-group>
      <b-form-group
        label-for="tahun_bergabung"
        :label-cols="3"
        class="mt-5"
      >
        <template slot="label">
          Tahun bergabung Jakpreneur
        </template>
        <b-form-input
          id="tahun_bergabung"
          name="tahun_bergabung"
          required
          disabled
          placeholder
          v-model="profilPeserta.periode"
          v-validate="'required'"
        ></b-form-input>
      </b-form-group>
      <b-form-group
        label="Alamat Usaha Online"
        label-for="website"
        :label-cols="3"
      >
        <b-row v-for="(website, index) in model.websites" :key="index">
          <b-col lg="4" md="4" sm="5">
            <b-form-group
              label="Jenis Usaha Online"
              label-for="jenis_web"
              :feedback="feedback('jenis_web')"
            >
              <v-select2
                id="jenis_web"
                label="nama"
                :required="model.id ? true : false"
                :disabled="model.id ? false : true"
                class="style-chooser p-0 col"
                v-model="website.jenis"
                :options="dataWeb"
              >
                <template slot="no-options">Pilih Jenis Website</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
          </b-col>
          <b-col lg="7" md="7" sm="6">
            <b-form-group
              label="Link URL (http://)"
              label-for="website"
              :feedback="feedback('website')"
            >
              <b-form-input
                id="website"
                name="website"
                :disabled="model.id ? false : true"
                type="url"
                v-model="website.url"
                :state="state('website')"
              ></b-form-input>
            </b-form-group>
          </b-col>
          <b-col v-if="lebihDariSatu" lg="1" md="1" sm="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeWebsite(website)">
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-alert show variant="info">
          <h6 class="mb-2">Contoh :</h6>
          <b-row class="info-web">
            <b-col cols="3">
              <small>E-Commerce</small>
            </b-col>
            <b-col cols="7">
              <small>Link URL (http://tokopedia.com/<b>namatoko</b>)</small>
            </b-col>
            <b-col cols="3">
              <small>Sosial Media</small>
            </b-col>
            <b-col cols="7">
              <small>Link URL (http://instagram.com/<b>namatoko</b>)</small>
            </b-col>
            <b-col cols="3">
              <small>Website</small>
            </b-col>
            <b-col cols="7">
              <small>Link URL (http://website.com)</small>
            </b-col>
          </b-row>
        </b-alert>
        <span v-if="model.id">
          <b-badge pill variant="success" size="md" @click="addWebsite" class="btn-add-market">
            <i class="fe fe-plus"></i> Tambah Marketplace
          </b-badge>
        </span>
      </b-form-group>
      <b-form-group :label-cols="3">
        <template slot="label">
          Operasional Usaha
          <span v-if="model.id">
            <b-badge pill variant="danger" class="ml-2 badge-required">Wajib</b-badge>
          </span>
        </template>
        <b-input class="hide-me" :required="!model.operasional_usaha"></b-input>
        <v-multiselect
          v-model="model.operasional_usaha"
          :options="dataOperasionalUsaha"
          :multiple="false"
          :close-on-select="true"
          :clear-on-select="false"
          placeholder=""
          track-by="nama"
          label="nama"
          :disabled="model.id ? false : true"
          :v-validate="model.id ? 'required' : null"
          data-vv-name="operasional_usaha"
          data-vv-as="Operasional Usaha"
        >
          <template slot="beforeList">
            <!-- <li class="multiselect__element lainnya" @click.stop="selectOther(1)">
              <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                <span><strong>Lainnya</strong></span>
              </span>
            </li> -->
          </template>
          <template slot="noResult">Data tidak ditemukan</template>
        </v-multiselect>
        <invalid-feedback :error="errors.first('operasional_usaha')"></invalid-feedback>
      </b-form-group>
      <b-form-group
        label="Omset Awal Bergabung per bulan"
        label-for="omzet"
        horizontal
        :label-cols="3"
      >
        <span v-if="profilPeserta.indikator.omset_awal">
          <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-row>
            <b-col md="12" class="mt-2">
              <currency-input
                class="form-control"
                required
                disabled
                :decimal-length="decimalLength"
                v-model="profilPeserta.indikator.omset_awal.nilai"
                currency="IDR"
                locale="id"
                data-vv-name="omzet_perbulan"
                data-vv-as="Omset"
              ></currency-input>
            </b-col>
          </b-row>
        </span>
        <span v-else>
          <b-row>
            <b-col md="12" class="mt-2">
              <currency-input
                class="form-control"
                required
                disabled
                :decimal-length="decimalLength"
                v-model="indikator.omset_perbulan"
                currency="IDR"
                locale="id"
                data-vv-name="omzet_perbulan"
                data-vv-as="Omset"
              ></currency-input>
            </b-col>
          </b-row>
        </span>
      </b-form-group>
      <b-form-group
        label="Aset Awal Bergabung (pertahun)"
        label-for="aset"
        horizontal
        :label-cols="3"
      >
        <span v-if="profilPeserta.indikator.aset_awal">
          <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-row>
            <b-col md="12" class="mt-2">
              <currency-input
                class="form-control"
                required
                disabled
                :decimal-length="decimalLength"
                v-model="profilPeserta.indikator.aset_awal.nilai"
                currency="IDR"
                locale="id"
                data-vv-name="aset_awal"
                data-vv-as="Amset"
              ></currency-input>
            </b-col>
          </b-row>
        </span>
        <span v-else>
          <b-row>
            <b-col md="12" class="mt-2">
              <currency-input
                class="form-control"
                required
                disabled
                :decimal-length="decimalLength"
                v-model="indikator.aset_awal"
                currency="IDR"
                locale="id"
                data-vv-name="aset_awal"
                data-vv-as="Amset"
              ></currency-input>
            </b-col>
          </b-row>
        </span>
      </b-form-group>
      <b-form-group
        label="Omset ditahun berjalan (per bulan)"
        label-for="omzet_latest"
        horizontal
        :label-cols="3"
      >
        <span v-if="profilPeserta.indikator.omset_latest">
          <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-row>
            <b-col md="12" class="mt-2">
              <currency-input
                class="form-control"
                required
                disabled
                :decimal-length="decimalLength"
                v-model="profilPeserta.indikator.omset_latest.nilai"
                currency="IDR"
                locale="id"
                data-vv-name="aset_latest"
                data-vv-as="Amset"
              ></currency-input>
            </b-col>
          </b-row>
        </span>
        <span v-else>
          <b-row>
            <b-col md="12" class="mt-2">
              <currency-input
                class="form-control"
                required
                disabled
                :decimal-length="decimalLength"
                v-model="indikator.omset_latest"
                currency="IDR"
                locale="id"
                data-vv-name="aset_latest"
                data-vv-as="Amset"
              ></currency-input>
            </b-col>
          </b-row>
        </span>
        <b-alert show variant="info" v-if="profilPeserta.indikator.omset_latest == null" class="mt-2">
          <span>inputkan nilai omset pada menu indikator keberhasilan.</span>
        </b-alert>
      </b-form-group>
      <b-form-group
        label="Jumlah Tenaga Kerja"
        label-for="tenaga_kerja"
        horizontal
        :label-cols="3"
      >
        <span v-if="profilPeserta.indikator.tenaga_kerja">
          <ve-loading :active="loadingAlamat" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
          <b-row>
            <b-col md="12" class="mt-2">
              <b-form-input
                id="tenaga_kerja"
                name="tenaga_kerja"
                required
                disabled
                placeholder
                v-model="profilPeserta.indikator.tenaga_kerja.nilai"
                v-validate="'required'"
              ></b-form-input>
            </b-col>
          </b-row>
        </span>
        <span v-else>
          <b-row>
            <b-col md="12" class="mt-2">
              <b-form-input
                id="tenaga_kerja"
                name="tenaga_kerja"
                required
                disabled
                placeholder
                v-model="indikator.tenaga_kerja"
                v-validate="'required'"
              ></b-form-input>
            </b-col>
          </b-row>
        </span>
        <b-alert show variant="info" v-if="profilPeserta.indikator.tenaga_kerja == null" class="mt-2">
          <span>inputkan nilai omset pada menu indikator keberhasilan.</span>
        </b-alert>
      </b-form-group>
    </b-col>
  </b-row>
</template>

<script>
import form from '../../../mixins/form'
import _ from 'lodash'

export default {
  name: 'FormProfilUsaha',
  mixins: [form],
  props: ['peserta', 'id', 'model'],
  inject: ["getParentValidator"],
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      modelName: 'id',
      resourceRoute: 'peserta-profil-usaha',
      // listPath: '/peserta-profil-usaha',
      dataJenisUsaha: [],
      dataWeb: [],
      dataOperasionalUsaha: [],
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        maxDate: 'today',
      },
      decimalLength: 0,
      profilPeserta: {
        nik: null,
        nama: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
        no_rt: null,
        no_rw: null,
        alamat: null,
        periode: null,
        // indikator_keberhasilan: []
        indikator: {}
      },
      indikator: {
        omset_perbulan: 0,
        aset_awal: 0,
        omset_latest: 0,
        tenaga_kerja: 0,
      }
    }
  },
  computed: {
    lebihDariSatu() {
      if(this.model.websites.length > 1) return true
      return false
    },
  },
  async created() {
    this.model.peserta_id = this.peserta
    this.$validator = this.getParentValidator
    this.loadAllReference()
    this.fetchProfilUsaha()
    await this.fetchDataPeserta()
    if(this.model.websites.length == 0) {
      this.model.websites = [{ id: null, jenis: null, url: null}]
    }
  },
  methods: {
    removeWebsite(item) {
      let index = this.model.websites.indexOf(item)
      this.model.websites.splice(index, 1);
    },
    addWebsite() {
      this.model.websites.push({ jenis: null, url: null });
    },
    async onSubmit() {
      this.loading = true
      this.model.bantuan = _.map(this.model.bantuans, 'id').join(',')

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.peserta-profil-usaha.store')
        : this.$app.route('admin.peserta-profil-usaha.update',{
          id: this.id
        })

      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.$app.noty[data.status](data.message)

        router.go(-1)
      } catch (error) {
        this.loading = false
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
    async loadAllReference() {
      await this.getJenisUsaha()
      await this.getGeneralReferensi()
    },
    async fetchProfilUsaha() {
      this.loading = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.peserta-profil-usaha.get-profil-usaha`, {
            [this.modelName]: this.peserta
          })
        )
        Object.keys(data).forEach(key => {
          if (key in this.model) {
            this.model[key] = data[key]
          }
        })

        if(data) {
          if(data.websites.length == 0) {
            this.model.websites.push({ jenis: null, url: null });
          }
        }
        this.loading = false
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
    },
    async getGeneralReferensi() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search_multi`, {jenis:'1,2,10'})
        )
        this.dataWeb = _.filter(data.items, { 'jenis_referensi': 1 })
        this.dataBantuan = _.filter(data.items, { 'jenis_referensi': 2 })
        this.dataOperasionalUsaha = _.filter(data.items, { 'jenis_referensi': 10 })

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async getJenisUsaha() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.get-jenis-usaha`)
        )
        this.dataJenisUsaha = data.items

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async fetchDataPeserta() {
      this.loadingAlamat = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.peserta.show`, {
            [this.modelName]: this.peserta
          })
        )
        Object.keys(data).forEach(key => {
          if (key in this.profilPeserta) {
            this.profilPeserta[key] = data[key]
          }
        })
      } catch (error) {
        this.$app.error(error)
      }

      this.loadingAlamat = false
    },
  }
}
</script>

<style>
.preview {
  /* max-width: 30rem; */
  z-index: 9999;
}
.profil-usaha .v-select .dropdown-toggle {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  border-radius: 3px !important;
  line-height: 1.5 !important;
  height: 2.375rem !important;
}
.profil-usaha .badge-required{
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
  bottom: 10px;
  z-index: -1;
  opacity: 0 !important;
}

/* Disable spinner on input type number */
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}
.alamat-rumah .label-small {
  font-size: 12px !important;
  font-weight: 300 !important;
  margin-top: 5px !important;
}
.btn-add-market {
  float: right;
  position: relative;
  right: 90px;
  padding:.3rem;
  cursor: pointer !important;
}
.btn-add-market:hover {
  color: #fff;
  background-color: #4b9400;
  border-color: #448700;
}
.info-web {
  font-size: .85rem;
}
</style>
