<template>
  <div>
    <ve-loading :active="loadingPeserta" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card class="shadow-none">
      <form @submit.prevent="savePeserta">
        <b-form-group class="text-center">
          <b-form-radio-group
            id="btn-radios-2"
            v-model="model.is_pkt"
            :options="options"
            size="sm"
            name="radio-btn-outline"
          ></b-form-radio-group>
        </b-form-group>
        <div v-if="model.is_pkt">
          <b-datatable
            ref="datasourcePeserta"
            @context-changed="onContextChanged"
            search-route="admin.event-peserta.search-pesertapkt"
            :args-route="{event: $route.params.id}"
            :length-change="true"
            :paging="true"
            :infos="true"
            :search="true"
            :export-data="false"
            :selected.sync="selected"
          >
            <b-table
              ref="datatablePeserta"
              striped
              bordered
              show-empty
              responsive
              no-local-sorting
              :empty-text="$t('labels.datatables.no_results')"
              :empty-filtered-text="$t('labels.datatables.no_matched_results')"
              :fields="fields"
              :items="dataLoadProvider"
              sort-by="created_at"
              :sort-desc="true"
              v-model="showedItems"
            >
              <template slot="nomor" slot-scope="row">
                <span>{{ getRowNumber(row.index) }}</span>
              </template>
              <template slot="HEAD_checkbox" slot-scope="data">
                <b-form-checkbox
                  :value="true"
                  v-model="selectAll"
                  @click.native.stop
                  @change="checkedAll($event)"
                ></b-form-checkbox>
              </template>
              <template slot="checkbox" slot-scope="row">
                <b-form-checkbox class="selector" :value="row.item.id" v-model="selected"></b-form-checkbox>
              </template>
              <template slot="jenis" slot-scope="row">
                {{ getJenis(row.item.jenis) }}
              </template>
              <template slot="alamat_usaha" slot-scope="row">
                {{ row.item.profil_kelompok_sasaran ? row.item.profil_kelompok_sasaran.alamat_usaha : '' }}
              </template>
              <template slot="jenis_usaha" slot-scope="row">
                {{ row.item.profil_kelompok_sasaran && row.item.profil_kelompok_sasaran.jenis_usaha ? row.item.profil_kelompok_sasaran.jenis_usaha.nama : '' }}
              </template>
              <template slot="nama_usaha" slot-scope="row">
                {{ row.item.profil_kelompok_sasaran ? row.item.profil_kelompok_sasaran.nama_usaha : '' }}
              </template>
              <template slot="skpd" slot-scope="row">
                {{ row.item.pelatihan ? row.item.pelatihan.pelatihan.skpd.nama : '' }}
              </template>
              <template slot="jenis_kelamin" slot-scope="row">
                {{ jkString(row.item.jenis_kelamin) }}
              </template>
              <template slot="stakeholder" slot-scope="row">
                {{ row.item.skpd ? row.item.skpd.nama : row.item.stakeholder }}
              </template>
              <template slot="actions" slot-scope="row">
                <b-button
                  v-if="row.item.can_edit"
                  size="sm"
                  variant="primary"
                  @click="modalPeserta(row.item.slug_path)"
                  v-b-tooltip.hover
                  :title="$t('buttons.edit')"
                  class="mr-1"
                >
                  <i class="fe fe-edit"></i>
                </b-button>
                <b-button
                  v-if="row.item.can_delete"
                  size="sm"
                  variant="danger"
                  v-b-tooltip.hover
                  :title="$t('buttons.delete')"
                  @click.stop="onDelete(row.item.slug_path)"
                >
                  <i class="fe fe-trash"></i>
                </b-button>
              </template>
            </b-table>
          </b-datatable>
        </div>
        <div v-else>
          <b-form-group>
            <template>
              <h5 class="pb-3">Biodata</h5>
            </template>
            <b-row>
              <b-col lg="6">
                <b-form-group label="NIK/Nomor KTP">
                  <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
                    <template slot="append">
                      <b-btn
                        variant="success"
                        @click.stop="checkNik"
                        :disabled="loading"
                      >Cek NIK</b-btn>
                    </template>
                    <b-form-input v-model="model.nik" v-mask="'################'" required autocomplete="off"></b-form-input>
                  </b-input-group>
                </b-form-group>
                <b-form-group label="Nama Lengkap">
                  <b-form-input v-model="model.nama" readonly required></b-form-input>
                </b-form-group>
                <b-form-group label="Tempat Lahir">
                  <b-form-input v-model="model.tempat_lahir" readonly required></b-form-input>
                </b-form-group>
                <b-form-group label="Tanggal Lahir">
                  <b-form-input v-model="model.tgl_lahir" readonly required></b-form-input>
                  <!-- <b-input-group>
                    <p-datetimepicker
                      id="tgl_lahir"
                      name="tgl_lahir"
                      :config="configDate"
                      v-model="model.tgl_lahir"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group> -->
                </b-form-group>
                <b-form-group label="Jenis Kelamin">
                  <b-form-input v-model="model.jenis_kelamin_dsc" readonly required></b-form-input>
                  <!-- <b-form-select v-model="model.jenis_kelamin" :options="gender" readonly required></b-form-select> -->
                </b-form-group>
                <b-form-group label="Alamat">
                  <b-form-input v-model="model.alamat" readonly required></b-form-input>
                  <!-- <b-form-textarea
                    id="alamat"
                    name="alamat"
                    v-model="model.alamat"
                    :rows="5"
                    :max-rows="15"
                    required
                    readonly
                  ></b-form-textarea> -->
                </b-form-group>
              </b-col>
              <b-col lg="6">
                <b-form-group label="Status Perkawinan">
                  <b-form-input v-model="model.status_kawin_dsc" readonly required></b-form-input>
                  <!-- <b-form-select v-model="model.status_kawin" :options="perkawinan" readonly required></b-form-select> -->
                </b-form-group>
                <b-form-group label="Status Hubungan Keluarga">
                  <b-form-input v-model="model.status_keluarga_dsc" readonly required></b-form-input>
                  <!-- <b-form-select v-model="model.status_keluarga" :options="statusKeluarga" readonly required></b-form-select> -->
                </b-form-group>
                <b-form-group label="Agama">
                  <b-form-input v-model="model.agama_dsc" readonly required></b-form-input>
                  <!-- <b-form-select v-model="model.agama" :options="agama" readonly required></b-form-select> -->
                </b-form-group>
                <b-form-group label="Pendidikan Terakhir">
                  <b-form-input v-model="model.pendidikan_dsc" readonly required></b-form-input>
                  <!-- <b-form-select v-model="model.pendidikan" :options="pendidikan" readonly required></b-form-select> -->
                </b-form-group>
                <b-form-group label="Pekerjaan">
                  <b-form-input v-model="model.pekerjaan_dsc" readonly required></b-form-input>
                </b-form-group>
                <b-form-group label="No. HP">
                  <b-form-input v-model="model.ponsel" v-mask="'##############'" required autocomplete="off"></b-form-input>
                </b-form-group>
              </b-col>
              <b-col lg="12">
                <b-form-group class="mt-4 pb-4">
                  <template slot="label">
                    <h5>Usaha</h5>
                  </template>
                  <b-form-group label="Jenis Usaha">
                    <v-select2
                      id="jenis_usaha"
                      label="nama"
                      required
                      class="style-chooser p-0 col"
                      v-model="model.jenis_usaha"
                      :options="jenis_usaha"
                    >
                      <template slot="no-options">Pilih Jenis Usaha</template>
                      <template slot="option" slot-scope="option">
                        <div class="d-center">{{ option.nama }}</div>
                      </template>
                      <template slot="selected-option" slot-scope="option">
                        <div class="selected d-center text-dark">{{ option.nama }}</div>
                      </template>
                    </v-select2>
                  </b-form-group>
                  <b-form-group label="Nama Usaha">
                    <b-form-input v-model="model.nama_usaha" required autocomplete="off"></b-form-input>
                  </b-form-group>
                  <b-form-group label="Alamat Usaha">
                    <b-form-textarea
                      id="alamat_usaha"
                      name="alamat_usaha"
                      v-model="model.alamat_usaha"
                      :rows="5"
                      :max-rows="15"
                      required
                    ></b-form-textarea>
                  </b-form-group>
                  <b-form-group label="SKPD">
                    <b-form-textarea
                      id="skpd_nama"
                      name="skpd_nama"
                      v-model="model.skpd_nama"
                      :rows="3"
                      :max-rows="5"
                      readonly
                      required
                    ></b-form-textarea>
                  </b-form-group>
                </b-form-group>
              </b-col>
            </b-row>
          </b-form-group>
        </div>
        <b-row slot="footer">
          <b-col md>
            <b-button
              v-if="this.$app.user.can('Manage Event Pendamping')"
              type="submit"
              variant="success"
              size="md"
              class="float-left"
              :disabled="loadingPeserta"
            >{{ isNewPeserta ? 'Simpan' : 'Update' }}</b-button>
          </b-col>
        </b-row>
      </form>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'EventPesertaForm',
  mixins: [table],
  props: {
    eventid: String
  },
  data() {
    return {
      loadingPeserta: false,
      loading: false,
      isNewPeserta: true,
      selected: [],
      modelName: 'record',
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: false,
        dateFormat: 'd F Y',
      },
      options: [
        { text: 'PKT', value: true },
        { text: 'Non PKT', value: false },
      ],
      agama: [
        {value: '', text: '-- Agama --'},
        {value: 'Islam', text: 'Islam'},
        {value: 'Kristen Protestan', text: 'Kristen Protestan'},
        {value: 'Katolik', text: 'Katolik'},
        {value: 'Hindu', text: 'Hindu'},
        {value: 'Buddha', text: 'Buddha'},
        {value: 'Kong Hu Cu', text: 'Kong Hu Cu'}
      ],
      perkawinan: [
        {value: '', text: '-- Status Kawin --'},
        {value: 'Belum Kawin', text: 'Belum Kawin'},
        {value: 'Kawin', text: 'Kawin'},
        {value: 'Cerai Hidup', text: 'Cerai Hidup'},
        {value: 'Cerai Mati', text: 'Cerai Mati'},
      ],
      statusKeluarga: [
        {value: '', text: '-- Status Keluarga --'},
        {value: 'Kepala Keluarga', text: 'Kepala Keluarga'},
        {value: 'Suami', text: 'Suami'},
        {value: 'Isteri', text: 'Isteri'},
        {value: 'Anak', text: 'Anak'},
        {value: 'Menantu', text: 'Menantu'},
        {value: 'Cucu', text: 'Cucu'},
        {value: 'Orang Tua', text: 'Orang Tua'},
        {value: 'Mertua', text: 'Mertua'},
        {value: 'Famili Lain', text: 'Famili Lain'},
        {value: 'Pembantu', text: 'Pembantu'},
        {value: 'Lainnya', text: 'Lainnya'},
      ],
      pendidikan: [
        {value: '', text: '-- Pendidikan --'},
        { value: 'Tidak/Belum Sekolah', text: 'Tidak/Belum Sekolah' },
        { value: 'Tidak Tamat SD/Sederajat', text: 'Tidak Tamat SD/Sederajat' },
        { value: 'Tamat SD/Sederajat', text: 'Tamat SD/Sederajat' },
        { value: 'SLTP/Sederajat', text: 'SLTP/Sederajat' },
        { value: 'SLTA/Sederajat', text: 'SLTA/Sederajat' },
        { value: 'Diploma I/II', text: 'Diploma I/II' },
        {
          value: 'Akademi/Diploma III/Sarjana Muda',
          text: 'Akademi/Diploma III/Sarjana Muda'
        },
        { value: 'Diploma IV/Strata I', text: 'Diploma IV/Strata I' },
        { value: 'Strata II', text: 'Strata II' },
        { value: 'Strata III', text: 'Strata III' }
      ],
      gender: [
        {value: '', text: '-- Jenis Kelamin --'},
        {value: 1, text: 'Laki-laki'},
        {value: 2, text: 'Perempuan'},
      ],
      jenis_usaha: [],
      fields: [
        { key: 'checkbox' },
        // { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'nama',
          label: 'Nama',
          sortable: true
        },
        {
          key: 'tempat_lahir',
          label: 'Tempat Lahir',
          sortable: true
        },
        {
          key: 'tgl_lahir',
          label: 'Tanggal Lahir',
          sortable: false
        },
        {
          key: 'jenis_kelamin',
          label: 'Jenis Kelamin',
          sortable: true
        },
        {
          key: 'alamat',
          label: 'Alamat',
          sortable: false
        },
        {
          key: 'status_kawin',
          label: 'Status Perkawinan',
          sortable: false
        },
        {
          key: 'status_keluarga',
          label: 'Status Keluarga',
          sortable: false
        },
        {
          key: 'ponsel',
          label: 'No. HP',
          sortable: false
        },
        {
          key: 'agama',
          label: 'Agama',
          sortable: false
        },
        {
          key: 'pendidikan',
          label: 'Pendidikan',
          sortable: false
        },
        {
          key: 'pekerjaan',
          label: 'Pekerjaan',
          sortable: false
        },
        {
          key: 'alamat_usaha',
          label: 'Alamat Usaha',
          sortable: false
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: false
        },
        {
          key: 'nama_usaha',
          label: 'Nama Usaha',
          sortable: false
        },
        {
          key: 'skpd',
          label: 'SKPD',
          sortable: false
        },
      ],
      model: {
        is_pkt: true,
        nik: '',
        nama: '',
        tempat_lahir: '',
        tgl_lahir: '',
        jenis_kelamin: '',
        alamat: '',
        status_kawin: '',
        status_keluarga: '',
        ponsel: '',
        agama_dsc: '',
        agama: '',
        pendidikan: '',
        pekerjaan: '',
        alamat_usaha: '',
        jenis_usaha: '',
        nama_usaha: '',
        skpd: '',
        skpd_nama: '',
      }
    }
  },
  async created() {
    this.getJenisUsaha()
    this.getSKPDName()
  },
  methods: {
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      return 'Perempuan'
    },
    dataLoadProvider(ctx) {
      return this.$refs.datasourcePeserta.loadData(ctx.sortBy, ctx.sortDesc)
    },
    onContextChanged() {
      return this.$refs.datatablePeserta.refresh()
    },
    checkedAll(e) {
      if (e) {
        this.showedItems.forEach(item => {
          this.selected.push(item.id)
        })
      } else {
        this.selected = []
      }
    },
    getSKPDName() {
      this.model.skpd_nama = this.$app.user.profil.nama_skpd
      this.model.skpd = this.$app.user.profil.skpd_id
    },
    async getJenisUsaha() {
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-peserta.get-jenis-usaha`)
        )
        this.jenis_usaha = data.items

        return data.items
      } catch (error) {
        this.$app.error(error)
      }
    },
    async savePeserta() {
      let router = this.$router
      let action = '';
      let formData = '';

      this.loading = true
      this.loadingPeserta = true
      if(this.model.is_pkt) {
        if(this.selected.length == 0) return false;

        action = this.$app.route('admin.event-peserta.store')
        formData = {
          'event':this.$route.params.id,
          'terdaftar_pkt':this.model.is_pkt,
          'peserta':this.selected
        }
      }
      else {
        action = this.isNewPeserta
          ? this.$app.route('admin.event-peserta.store')
          : this.$app.route('admin.event-peserta.update', {
              [this.modelName]: this.id
            })
        formData = {
          'event':this.$route.params.id,
          'terdaftar_pkt':this.model.is_pkt,
          'peserta':[this.model]
        }

        if (!this.isNewPeserta) {
          formData.append('_method', 'PATCH')
        }
      }

      try {
        let { data } = await this.$http.post(action, formData)
        if (data.status == 'success') {
          this.loading = false
          this.loadingPeserta = false
          this.$app.noty[data.status](data.message)
          this.$parent.$parent.$parent.$refs.datatable.refresh()
          this.$parent.$parent.$parent.$root.$emit('bv::hide::modal', 'form-peserta')
        }
        else if(data.status == 429){
          this.loading = false
          this.loadingPeserta = false
          return this.$app.swal({
            title: 'Peringatan!',
            text: 'Mohon maaf, Peserta yang anda masukkan melebihi kuota yang tersedia',
            type: 'info'
          })
        }
        else {
          this.$app.noty[data.status](data.message)
          router.go(-1)
        }
      } catch (e) {
        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }

        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }

        this.$app.error(e)
      }
      this.loading = false
      this.loadingPeserta = false
    },
    async checkPKTExist(){
      let { data } = await this.$http
        .post(this.$app.route('admin.peserta.exist', { nik: this.model.nik }))
        .catch(error => {
          return { data: { status: false } }
        })

      return data
    },
    async checkNik() {
      let check = await this.checkPKTExist()
      if(check.status) {
        this.resetAll()
        return this.$app.swal({
          title: 'Peringatan!',
          text: 'Mohon maaf, NIK tersebut sudah terdaftar di PKT',
          type: 'info'
        })
      }

      if(!this.model.nik) {
        this.resetAll()
        return this.$app.swal({
          title: 'Peringatan!',
          text: 'NIK harus di isi!',
          type: 'info'
        })
      }

      let vm = this
      try {
        this.loadingPeserta = true
        let { data } = await this.$http
          .post(
            this.$app.route('admin.dukcapil.cek', { nik: this.model.nik })
          )
          .catch(error => {
            this.loadingPeserta = false
            vm.$app.swal(
              'Cari NIK di Dukcapil DKI Jakarta tidak bisa dilakukan.' +
                error.status
            )
          })
        if (typeof data === 'undefined') return false

        this.loadingPeserta = false
        if (data.status == '1') {
          let item = data.data

          this.model.nama = item.NAMA_LGKP
          this.model.tempat_lahir= item.TMPT_LHR
          this.model.tgl_lahir= item.TGL_LHR
          this.model.alamat= item.ALAMAT
          this.model.jenis_kelamin= item.JENIS_KLMIN
          this.model.jenis_kelamin_dsc= item.JENIS_KLMIN == '1' ? 'LAKI-LAKI' : 'PEREMPUAN'
          this.model.status_kawin= item.STAT_KWN
          this.model.status_kawin_dsc= item.DSC_STAT_KWN
          this.model.status_keluarga= item.STAT_HBKEL
          this.model.status_keluarga_dsc= item.DSC_STAT_HBKEL
          this.model.agama= item.AGAMA
          this.model.agama_dsc= item.DSC_AGAMA
          this.model.pendidikan= item.PDDK_AKH
          this.model.pendidikan_dsc= item.DSC_PDDK_AKH
          this.model.pekerjaan= item.JENIS_PKRJN
          this.model.pekerjaan_dsc= item.DSC_JENIS_PKRJN

          return true
        }

        vm.$app.swal(data.message)
        this.loadingPeserta = false
        return false
      } catch (error) {
        this.loadingPeserta = false
        this.$app.error(error)
        return false
      }
    },
    async resetAll(){
      this.model.nama = ''
      this.model.tempat_lahir= ''
      this.model.tgl_lahir= ''
      this.model.alamat= ''
      this.model.jenis_kelamin= ''
      this.model.jenis_kelamin_dsc= ''
      this.model.status_kawin= ''
      this.model.status_kawin_dsc= ''
      this.model.status_keluarga= ''
      this.model.status_keluarga_dsc= ''
      this.model.agama= ''
      this.model.agama_dsc= ''
      this.model.pendidikan= ''
      this.model.pendidikan_dsc= ''
      this.model.pekerjaan= ''
      this.model.pekerjaan_dsc= ''
    }
  }
}
</script>

<style>
  .style-chooser .dropdown-toggle {
    border-radius: .2rem !important;
    line-height: 1.5 !important;
    border: 1px solid rgba(0, 40, 100, 0.12) !important;
    padding: 1px 0 7px !important;
  }
  .shadow-none {
    -webkit-box-shadow: none !important;
    box-shadow: none !important;
    border: none !important;
  }
</style>
