<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-form @submit.prevent="onSubmit" id="form-pelatihanmundur">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Pelatihan Mundur</h3>
            <b-form-group
              label="Pilih Pelatihan"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <!-- <b-input class="hide-me" :required="!model.pelatihan"></b-input> -->
              <v-select2
                id="pelatihan"
                ref="pelatihan"
                label="id"
                required
                v-model="model.pelatihan"
                :filterable="false"
                :options="pelatihans"
                @search="onSearchPelatihan"
                @search:focus="startSearchPelatihan"
              >
                <template slot="spinner">
                  <ve-loading :active="loadPelatihan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik Nama Pelatihan/SKPD Penyelenggara</template>
                <template slot="option" slot-scope="option">
                  <div v-if="typeof option.nama !== 'undefined'" class="border shadow p-3">
                    <div class="d-flex w-100 justify-content-between">
                      <h5 class="mb-1" style="white-space:pre-wrap;">{{ option.nama }}</h5>
                    </div>
                    <small
                      class="font-italic"
                    >Sisa Kuota {{ option.sisa_kuota_aktif }} peserta</small>
                    <p class="mb-1 mt-1" style="white-space:pre-wrap;">{{ option.keterangan }}</p>
                    <small
                      v-if="option.skpd !== null"
                      style="white-space:pre-wrap;"
                    >Diselenggarakan oleh {{ option.skpd.nama }}, Lokasi Pelatihan: {{ option.lokasi }}</small>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.nama !== 'undefined'" class="border shadow p-3 text-dark">
                    <div class="d-flex w-100 justify-content-between">
                      <h5 class="mb-1" style="white-space:pre-wrap;">{{ option.nama }}</h5>
                    </div>
                    <small
                      class="font-italic"
                    >Sisa Kuota {{ option.sisa_kuota_aktif }} peserta</small>
                    <p class="mb-1 mt-1" style="white-space:pre-wrap;">{{ option.keterangan }}</p>
                    <small
                      v-if="option.skpd !== null"
                      style="white-space:pre-wrap;"
                    >Diselenggarakan oleh {{ option.skpd.nama }}, Lokasi Pelatihan: {{ option.lokasi }}</small>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              label="Pelatihan Angkatan"
              label-for="pelatihan_angkatan"
              horizontal :label-cols="3"
              :feedback="feedback('pelatihan_angkatan')"
            >
              <v-select2
                id="pelatihan_angkatan"
                label="nama"
                v-model="model.pelatihan_angkatan"
                :options="pelatihan_angkatans"
              >
                <template slot="spinner">
                  <ve-loading :active="loadPelatihanAngkatan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Pilih Pelatihan Angkatan</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <!-- <b-form-group
              label="Tahapan"
              label-for="tahapan"
              horizontal
              :label-cols="3"
              :feedback="feedback('tahapan')"
            >
              <b-input class="hide-me" :required="!model.tahapan"></b-input>
              <v-select2
                id="tahapan"
                ref="tahapan"
                label="nama"
                required
                v-model="model.tahapan"
                :filterable="false"
                :options="tahapans"
              >
                <template slot="no-options">Pilih Tahapan</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group> -->
            <!-- <b-form-group
              label="Jenis Tanggal"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-input class="hide-me" :required="!model.jenis_tanggal"></b-input>
              <v-select2
                id="jenis_tanggal"
                ref="jenis_tanggal"
                label="nama"
                required
                v-model="model.jenis_tanggal"
                :filterable="false"
                :options="jenis_tanggals"
              >
                <template slot="no-options">Pilih Jenis Tanggal</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group> -->

            <b-card
              title="Tanggal Pemberkasan"
              class=""
            >
              <b-form-group
                label="Kondisi Saat Ini"
                label-for=""
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pemberkasan_mulai"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pemberkasan_mulai"
                        name="pemberkasan_mulai"
                        :config="configDate"
                        v-validate="'required'"
                        v-model="model.pemberkasan_mulai"
                        :state="state('pemberkasan_mulai')"
                        disabled="disabled"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <!-- <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text> -->
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                  <b-col sm="1">s.d.</b-col>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pemberkasan_selesai"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pemberkasan_selesai"
                        name="tanggal2a"
                        :config="configDate"
                        v-validate="'required'"
                        v-model="model.pemberkasan_selesai"
                        :state="state('pemberkasan_selesai')"
                        disabled="disabled"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <!-- <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text> -->
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                </b-row>
              </b-form-group>
              <b-form-group
                label="Dirubah Menjadi"
                label-for=""
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pemberkasan_mulai_new"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pemberkasan_mulai_new"
                        name="pemberkasan_mulai_new"
                        :config="configDate.dateNew_pemberkasan"
                        :required="true"
                        v-validate="'required'"
                        v-model="model.pemberkasan_mulai_new"
                        :state="state('pemberkasan_mulai_new')"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text>
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                  <b-col sm="1">s.d.</b-col>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pemberkasan_selesai_new"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pemberkasan_selesai_new"
                        name="pemberkasan_selesai_new"
                        :config="configDate.dateNew_pemberkasan_new"
                        :required="true"
                        v-validate="'required'"
                        v-model="model.pemberkasan_selesai_new"
                        :state="state('pemberkasan_selesai_new')"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text>
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-card>
            <b-card
              title="Tanggal Pelatihan"
            >
              <b-form-group
                label="Kondisi Saat Ini"
                label-for=""
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pelatihan_mulai"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pelatihan_mulai"
                        name="pelatihan_mulai"
                        :config="configDate"
                        v-validate="'required'"
                        v-model="model.pelatihan_mulai"
                        :state="state('pelatihan_mulai')"
                        disabled="disabled"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <!-- <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text> -->
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                  <b-col sm="1">s.d.</b-col>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pelatihan_selesai"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pelatihan_selesai"
                        name="pelatihan_selesai"
                        :config="configDate"
                        v-validate="'required'"
                        v-model="model.pelatihan_selesai"
                        :state="state('pelatihan_selesai')"
                        disabled="disabled"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <!-- <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text> -->
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                </b-row>
              </b-form-group>
              <b-form-group
                label="Dirubah Menjadi"
                label-for=""
                horizontal
                :label-cols="3"
              >
                <b-row>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pelatihan_mulai_new"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pelatihan_mulai_new"
                        name="pelatihan_mulai_new"
                        :config="configDate.dateNew_pelatihan"
                        :required="true"
                        v-validate="'required'"
                        v-model="model.pelatihan_mulai_new"
                        :state="state('pelatihan_mulai_new')"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text>
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                  <b-col sm="1">s.d.</b-col>
                  <b-col sm="5">
                    <b-input class="hide-me" :required="!model.pelatihan_selesai_new"></b-input>
                    <b-input-group>
                      <p-datetimepicker
                        id="pelatihan_selesai_new"
                        name="pelatihan_selesai_new"
                        :config="configDate.dateNew_pelatihan_new"
                        :required="true"
                        v-validate="'required'"
                        v-model="model.pelatihan_selesai_new"
                        :state="state('pelatihan_selesai_new')"
                      ></p-datetimepicker>
                      <b-input-group-append>
                        <b-input-group-text data-toggle>
                          <i class="fe fe-calendar"></i>
                        </b-input-group-text>
                        <b-input-group-text data-clear>
                          <i class="fe fe-x-circle"></i>
                        </b-input-group-text>
                      </b-input-group-append>
                    </b-input-group>
                  </b-col>
                </b-row>
              </b-form-group>
            </b-card>

            <b-row>
              <b-col sm="12">
                <b-datatables-mp
                  ref="datasource"
                  @context-changed="onContextChanged"
                  search-route="admin.pelatihan-mundur.peserta_all"
                  delete-route="admin.pelatihan-mundur.destroy"
                  action-route="admin.pelatihan-mundur.batch_action"
                  :length-change="false"
                  :paging="false"
                  :infos="false"
                  :search="false"
                  :export-data="false"
                  :selected.sync="selected"
                >
                  <b-table
                    ref="datatable"
                    striped
                    bordered
                    show-empty
                    responsive
                    no-local-sorting
                    :empty-text="$t('labels.datatables.no_results')"
                    :empty-filtered-text="$t('labels.datatables.no_matched_results')"
                    :fields="fields"
                    :items="dataLoadProvider"
                    :per-page="100"
                    v-model="showedItems"
                    caption-top
                  >
                    <template slot="table-caption">Daftar Peserta</template>
                    <template slot="HEAD_checkbox" slot-scope="data">
                      <b-form-checkbox :value="true" @click.native.stop @change="checkedPelMundurAll($event)"></b-form-checkbox>
                    </template>
                    <template slot="checkbox" slot-scope="row">
                      <b-form-checkbox class="selector" :value="{peserta_id: row.item.id, tgl_verifikasi: row.item.tgl_verifikasi, tgl_validasi: row.item.tgl_validasi}" v-model="selected"></b-form-checkbox>
                    </template>
                    <template slot="nomor" slot-scope="row">
                      <span>{{ getRowNumber(row.index) }}</span>
                    </template>
                    <template slot="nik" slot-scope="row">
                      <span>{{ row.item.peserta.nik }}</span>
                    </template>
                    <template slot="nama" slot-scope="row">
                      <span>{{ row.item.peserta.nama }}</span>
                    </template>
                    <template slot="tgl_verifikasi" slot-scope="row">
                      <span>{{ row.tgl_verifikasi }}</span>
                    </template>
                    <template slot="tgl_validasi" slot-scope="row">
                      <span>{{ row.tgl_validasi }}</span>
                    </template>
                    <template slot="tahapan" slot-scope="row">
                      <span>{{ row.item.tahapan.nama }}</span>
                    </template>
                  </b-table>
                </b-datatables-mp>
              </b-col>
            </b-row>

            <b-row slot="footer">
              <b-col md>

              </b-col>
              <b-col>
                <b-col md>
                  <b-button
                    type="submit"
                    variant="success"
                    size="sm"
                    class="float-right mr-1"
                    :disabled="pending"
                    @click="afterSubmit = 'selesai'"
                    v-if="this.$app.user.can('Manage Pelatihan SKPD')"
                  >{{ 'Simpan' }}</b-button>
                </b-col>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>

    </b-form>
  </div>
</template>


<script>
import form from '../../mixins/form'
import table from '../../mixins/table_mp'
import _ from 'lodash'
import moment from 'moment'
import { log } from 'util';

export default {
  name: 'PelatihanForm',
  mixins: [form, table],
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y',
        enableTime: false,
        dateNew_pemberkasan : {
          wrap: true,
          time_24hr: true,
          enableTime: false,
          dateFormat: 'd-m-Y',
          onOpen: this.openBerkas, //set max date dari berkas selesai
          onChange: this.changeBerkas,
        },
        dateNew_pemberkasan_new : {
          wrap: true,
          time_24hr: true,
          enableTime: false,
          dateFormat: 'd-m-Y',
          onOpen: this.openBerkas_new //set max date dari tgl baru berkas mulai
        },
        dateNew_pelatihan : {
          wrap: true,
          time_24hr: true,
          enableTime: false,
          dateFormat: 'd-m-Y',
          onOpen: this.openPelatihan,
          onChange: this.changePelatihan
        },
        dateNew_pelatihan_new : {
          wrap: true,
          time_24hr: true,
          enableTime: false,
          dateFormat: 'd-m-Y',
          onOpen: this.openPelatihan_new
        }
      },
      dayBerkas: new Date(),
      dayPelatihan: new Date(),
      dayBerkas_mulai: new Date(),
      dayPelatihan_mulai: new Date(),
      dayBerkas_selesai: new Date(),
      dayPelatihan_selesai: new Date(),
      loading: false,
      loadPelatihan: false,
      loadPelatihanAngkatan: false,
      loadTahapan: false,
      pelatihans: [],
      pelatihan_angkatans: [],
      tahapans: [],
      ceklis_dokumen: null,
      dataCeklis: [],
      dataSkpd: [],
      kelompokSasaran: [],
      modelName: 'pelatihanMundur',
      resourceRoute: 'pelatihan-mundur',
      perPage:0,
      fields: [
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: false
        },
        {
          key: 'nama',
          label: 'Nama Peserta',
          sortable: false
        },
        {
          key: 'tgl_verifikasi',
          label: 'Tanggal Verifikasi',
          sortable: false
        },
        {
          key: 'tgl_validasi',
          label: 'Tanggal Validasi',
          sortable: false
        },
        {
          key: 'tahapan',
          label: 'Tahapan',
          sortable: false
        }
      ],
      listPath: '/pelatihan-mundur',
      afterSubmit: 'selesai',
      model: {
        pelatihan: null,
        pelatihan_angkatan: null,
        pelatihan_mulai: null,
        pelatihan_selesai: null,
        pemberkasan_mulai: null,
        pemberkasan_selesai: null,
        pelatihan_mulai_new: null,
        pelatihan_selesai_new: null,
        pemberkasan_mulai_new: null,
        pemberkasan_selesai_new: null,
      }
    }
  },
  computed: {
    kuotaKosong: function() {
      //jika user belum memilih pelatihan maka asumsi kuota ada agar tidak tampil cek ikut antrian
      let ada = (
        this.model.pelatihan === null ||
        this.model.pelatihan.sisa_kuota_aktif >
          0
      )
      return !ada
    },
  },
  watch: {
    'model.berkas_selesai': function(n, o) {
      if (this.pending || this.loading) return
      if (moment(n,'DD-MM-YYYY HH:mm').isBefore(moment(this.model.berkas_mulai,'DD-MM-YYYY HH:mm'))) {
        this.setSelesaiBerkas(o)
        this.$app.alert.warning(
          'Tanggal Selesai Pemberkasan Harus Lebih Akhir dari Tanggal Mulai!'
        )
      }
    },
    'model.berkas_mulai': function(n, o) {
      if (this.pending || this.loading) return
      if (this.model.berkas_selesai === null) this.model.berkas_selesai = n
      if (moment(n,'DD-MM-YYYY HH:mm').isAfter(moment(this.model.berkas_selesai,'DD-MM-YYYY HH:mm'))) {
        this.setMulaiBerkas(o)
        this.$app.alert.warning(
          'Tanggal Mulai Pemberkasan Harus Lebih Awal dari Tanggal Selesai!'
        )
      }
    },
    'model.pelatihan':function(val) {
      if (val){
        this.model.pelatihan_angkatan = null
        this.model.pelatihan_mulai = null
        this.model.pelatihan_selesai = null
        this.model.pemberkasan_mulai = null
        this.model.pemberkasan_selesai = null

        this.model.pelatihan_mulai_new = null
        this.model.pelatihan_selesai_new = null
        this.model.pemberkasan_mulai_new = null
        this.model.pemberkasan_selesai_new = null
        this.pelatihan_angkatans = []
        this.searchPelatihanAngkatan()
      }
    },
    'model.pelatihan_angkatan':function(val) {
      // console.log(this.$refs.datasource);
      if (val){
        this.model.pelatihan_mulai = null
        this.model.pelatihan_selesai = null
        this.model.pemberkasan_mulai = null
        this.model.pemberkasan_selesai = null

        this.model.pelatihan_mulai_new = null
        this.model.pelatihan_selesai_new = null
        this.model.pemberkasan_mulai_new = null
        this.model.pemberkasan_selesai_new = null
        this.setTanggalAsal();
      }
    },
  },
  async created() {
    this.loading = true

    // if (this.isNew && this.$app.profil !== null) {
    //   this.model.skpd = this.$app.profil.skpd
    // }

    // this.searchJenisTanggal()

    this.loading = false
  },
  methods: {
    openBerkas(selectedDates, dateStr, instance) {
      instance.set('maxDate', this.dayBerkas)
    },
    changeBerkas(selectedDates, dateStr, instance) {
      this.dayBerkas_mulai = dateStr
    },
    openBerkas_new(selectedDates, dateStr, instance) {
      if(this.model.pemberkasan_mulai_new){
        instance.set('minDate', this.dayBerkas_mulai)
      }
      // instance.set('maxDate', this.dayBerkas)
    },
    openPelatihan(selectedDates, dateStr, instance) {
      instance.set('maxDate', this.dayPelatihan)
    },
    changePelatihan(selectedDates, dateStr, instance) {
      this.dayPelatihan_mulai = dateStr
    },
    openPelatihan_new(selectedDates, dateStr, instance) {
      if(this.model.pelatihan_mulai_new){
        instance.set('minDate', this.dayPelatihan_mulai)
      }
      // instance.set('maxDate', this.dayPelatihan)
    },
    onSearchPelatihan(search, loading) {
      if (search && search.length > 2){
        setTimeout(() => {
          loading(true)
          this.searchPelatihan(loading, search, this)
        }, 500);
      }
    },
    searchPelatihan: _.debounce((loading, search, vm) => {
      vm.loadPelatihan = true
      vm.$http
        .get(
          vm.$app.route(`admin.peserta-pelatihan.pelatihan_all`, {
            q: search
          })
        )
        .then(res => {
          return res.data.items
        })
        .then(data => {
          vm.pelatihans = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadPelatihan = false
        })
    }, 350),
    startSearchPelatihan() {
      if (this.pelatihans.length > 0) return
      this.onSearchPelatihan('', () => {})
    },
    searchPelatihanAngkatan() {
      this.loadPelatihanAngkatan = true
      // console.log(this.model.pelatihan.slug_path);
      this.$http
        .get(
          this.$app.route(`admin.pelatihan-angkatan.search`, {
            pelatihan: this.model.pelatihan.slug_path
          })
        )
        .then(res => {
          return res.data.data
        })
        .then(data => {
          // console.log(data);
          this.pelatihan_angkatans = data
        })
        .catch(error => {})
        .finally(() => {
          this.loadPelatihanAngkatan = false
        })
    },
    setSelesaiBerkas(tgl) {
      let vm = this
      this.$nextTick(() => {
        //using nextTick is necessary because new data was set then we revert back to old one
        vm.model.berkas_selesai = tgl
      })
    },
    setMulaiBerkas(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.berkas_mulai = tgl
      })
    },
    setTanggalAsal(){
      let vm = this
      if (vm.model.pelatihan && vm.model.pelatihan_angkatan){
        vm.$http
        .get(
          vm.$app.route(`admin.pelatihan-mundur.search_tanggal`, {
            pelatihan_id: vm.model.pelatihan.id,
            pelatihan_angkatan_id: vm.model.pelatihan_angkatan.id,
            // jenis_tanggal: vm.model.jenis_tanggal.id
          })
        )
        .then(res => {
          return res.data
        })
        .then(data => {
          vm.model.pemberkasan_mulai = data.result.pemberkasan_mulai
          vm.model.pemberkasan_selesai = data.result.pemberkasan_selesai
          vm.model.pelatihan_mulai = data.result.pelatihan_mulai
          vm.model.pelatihan_selesai = data.result.pelatihan_selesai
          vm.dayBerkas = data.result.pemberkasan_mulai
          vm.dayPelatihan = data.result.pelatihan_mulai
          vm.dayBerkas_selesai = data.result.pemberkasan_selesai
          vm.dayPelatihan_selesai = data.result.pelatihan_selesai
        })
        .catch(error => {})
        .finally(() => {
          this.$refs.datasource.searchQuery = this.model.pelatihan_angkatan.id
          this.$refs.datatable.refresh()
        })
      }
    },
    onModelChanged() {
      this.pending = true
      let mulai = moment(this.model.berkas_mulai,'YYYY-MM-DD HH:mm').format('DD-MM-YYYY HH:mm')
      let selesai = moment(this.model.berkas_selesai,'YYYY-MM-DD HH:mm').format('DD-MM-YYYY HH:mm')

      this.model.berkas_mulai = mulai
      this.model.berkas_selesai = selesai
      this.pending = false
    },
    async onSubmit() {
      // this.model.peserta = this.selected;

      this.pending = true
      let router = this.$router
      let action = this.isNew
        ? this.$app.route(`admin.${this.resourceRoute}.store`)
        : this.$app.route(`admin.${this.resourceRoute}.update`, {
            [this.modelName]: this.id
          })

      let frm = new FormData()

      if (!this.isNew) {
        frm.append('_method', 'PATCH') //ini perlu diset diawal untuk mengantisipasi data yang banyak
      }

      let formData = this.$app.objectToFormData(this.model, frm)

      try {
        this.pending = false

        if(
          moment(this.model.pemberkasan_mulai_new,'DD-MM-YYYY').isBefore(moment(this.model.pelatihan_mulai_new,'DD-MM-YYYY')) &&
          moment(this.model.pemberkasan_selesai_new,'DD-MM-YYYY').isBefore(moment(this.model.pelatihan_mulai_new,'DD-MM-YYYY'))
        ){
          this.pending = true
          let { data } = await this.$http.post(action, formData)

          if (data.status === 'success' && this.afterSubmit == 'input_angkatan') {
            this.$app.noty[data.status](data.message)
            router.push({ path: `/pelatihan-mundur` })
            return
          }
          this.$app.noty[data.status](data.message)
          if (this.listPath) {
            router.push(this.listPath)
          } else {
            router.go(-1)
          }
        }
        else {
          this.$app.swal(
            "Warning!", "Tanggal pelatihan tidak boleh lebih awal dari tanggal pemberkasan!", "warning"
          )
        }

      } catch (e) {
        this.pending = false

        if (!e.response) {
          this.$app.error(e)
          return
        }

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

        let { data } = e.response
        if (typeof data.message !== 'undefined') {
          this.$app.error(data.message)
        }
      }
    },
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

#form-pelatihanmundur .card {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
}
</style>
