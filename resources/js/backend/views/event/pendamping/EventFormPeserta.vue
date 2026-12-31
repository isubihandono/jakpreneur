<template>
  <div>
    <ve-loading :active="loadingPeserta" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <!-- <b-card>
      <EventInfo :event-title="false" :loading="loadingPeserta" :model="event" :total="false" :detail="false"></EventInfo>
    </b-card> -->
    <b-card class="shadow-none">
      <!-- <h3 class="card-title" slot="header">Tambah Peserta Event</h3> -->
      <form @submit.prevent="savePeserta">
        <b-row>
          <div class="col-6">
            <!-- <b-form-group
              class="text-left"
              label-cols="2"
              label="Jenis Peserta"
            >
              <b-form-radio-group
                id="btn-radios-2"
                v-model="model.is_pkt"
                :options="options"
                size="sm"
                name="radio-btn-outline"
              ></b-form-radio-group>
            </b-form-group> -->
            <!-- <b-form-group
              class="text-left"
              label-cols="2"
              label="Stakeholder"
            >
              <v-multiselect
                v-model="model.stakeholder"
                :options="dataStakeholder"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                placeholder=""
                track-by="nama"
                label="nama"
                @select="loadPeserta"
              >
                <template slot="loading">
                  <ve-loading :active="loadingStakeholder" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group> -->
            <b-form-group label="Kuota" label-cols="2">
              <b-form-input v-model="dataEvent.jumlah_tenan" readonly></b-form-input>
            </b-form-group>
            <b-form-group label="Sisa Kuota" label-cols="2">
              <b-form-input v-model="dataEvent.sisa_tenan" readonly></b-form-input>
            </b-form-group>
          </div>
          <div class="col-6">
            <b-alert variant="warning" show class="mb-0">
              <strong>Catatan :</strong>
              <div class="small">
                <ul class="pl-4 mb-0">
                  <li>Hanya peserta yang sudah memiliki <b>usaha</b>. yang <b>Terverifikasi</b> dan memiliki <b>QRIS</b></li>
                  <li>Jika peserta memiliki lebih dari satu profil <b>usaha</b>, maka hanya <b>akan dipilih salah satu profil usaha</b> dari tiap peserta.</li>
                </ul>
              </div>
            </b-alert>
          </div>
          <!-- <div class="col-12">
            <b-form-group label="SKPD" label-cols="1">
              <b-form-input plaintext v-model="model.skpd_nama" readonly></b-form-input>
            </b-form-group>
          </div> -->
        </b-row>
        <div v-if="model.is_pkt" :class="model.is_pkt ? 'mb-5' : ''">
          <b-datatables
            ref="datasourcePeserta"
            @context-changed="onContextChanged"
            search-route="admin.event-peserta.search-pesertapkt"
            :args-route="{event: _.defaultTo($route.params.id, eventid), stakeholder: stakeholder}"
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
                <b-form-checkbox class="selector" :value="row.item" v-model="selected"></b-form-checkbox>
              </template>
              <template slot="skpd" slot-scope="row">
                <small>
                  {{ row.item.pelatihan ? row.item.pelatihan.pelatihan.skpd.nama : '' }}
                </small>
              </template>
              <template slot="nik" slot-scope="row">
                <small>{{ row.item.users.username }}</small>
              </template>
              <template slot="nama" slot-scope="row">
                <small>{{ row.item.users.name }}</small>
              </template>
              <template slot="pemasaran" slot-scope="row">
                <b-link @click="showPemasaranPeserta(row.item.peserta_id)" class="font-weight-bold">{{ row.item.ikut_pemasaran }} Kali</b-link>
              </template>
              <template slot="pendamping" slot-scope="row">
                <small>{{ row.item.tahapans[0].pendamping ? row.item.tahapans[0].pendamping.nama : '' }}</small>
              </template>
              <template slot="skpd" slot-scope="row">
                <small>
                  {{ row.item.skpd ? row.item.skpd.nama : '' }}
                </small>
              </template>

              <!-- hasil kurasi -->
           
              <template slot="skpd1" slot-scope="row">
                <small>
                  {{ row.item.rating }}
                </small>
              </template>

              <template slot="usaha" slot-scope="row">
                <template v-if="!isEmptyObject(row.item)">
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Nama Usaha</div>
                    <small>{{ row.item.nama_komersil ? row.item.nama_komersil : null }}</small>
                  </div>
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Alamat</div>
                    <small>{{ row.item.alamat_usaha ? row.item.alamat_usaha : null }}</small>
                  </div>
                  <div class="mb-2">
                    <div class="font-weight-bold small mb-0">Jenis Usaha</div>
                    <small>{{ row.item.jenis_usaha ? row.item.jenis_usaha : null }}</small>
                  </div>
                </template>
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
          </b-datatables>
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
                </b-form-group>
                <b-form-group label="Jenis Kelamin">
                  <b-form-input v-model="model.jenis_kelamin_dsc" readonly required></b-form-input>
                </b-form-group>
                <b-form-group label="Alamat">
                  <b-form-input v-model="model.alamat" readonly required></b-form-input>
                </b-form-group>
              </b-col>
              <b-col lg="6">
                <b-form-group label="Status Perkawinan">
                  <b-form-input v-model="model.status_kawin_dsc" readonly required></b-form-input>
                </b-form-group>
                <b-form-group label="Status Hubungan Keluarga">
                  <b-form-input v-model="model.status_keluarga_dsc" readonly required></b-form-input>
                </b-form-group>
                <b-form-group label="Agama">
                  <b-form-input v-model="model.agama_dsc" readonly required></b-form-input>
                </b-form-group>
                <b-form-group label="Pendidikan Terakhir">
                  <b-form-input v-model="model.pendidikan_dsc" readonly required></b-form-input>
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
          <!-- <b-col md>
            <b-button
              @click.stop="$router.go(-1)"
              exact
              variant="danger"
              size="md"
            >{{ $t('buttons.back') }}</b-button>
          </b-col> -->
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
    <b-modal v-model="modalPemasaranPeserta" hide-footer size="xl">
        <riwayat-pemasaran :pesertaId="peserta_id"></riwayat-pemasaran>
      </b-modal>
    
  </div>
</template>

<script>
import table from '../../../mixins/table'
import moment from 'moment'
import EventInfo from '../parts/EventInfo'
import { log } from 'util'
import _ from 'lodash'

export default {
  name: 'EventFormPeserta',
  components: {
    EventInfo,
    RiwayatPemasaran: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/kurasi/peserta/RiwayatPemasaran'
      ),
  },
  mixins: [table],
  props: {
    eventid: String
  },
  data() {
    return {
      loadingPeserta: false,
      loading: false,
      loadingStakeholder: false,
      isNewPeserta: true,
      modelName: 'record',
      selected: [],
      dataEvent: [],
      dataTemp: [],
      stakeholder: null,
      stakeholder_id: null,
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
      jenis_usaha: [],
      fields: [
        { key: 'checkbox' },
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
          key: 'usaha',
          label: 'Usaha',
          class: 'nowrap',
          sortable: false
        },
        {
          key: 'pendamping',
          label: 'Pendamping',
          sortable: false
        },
        {
          key: 'pemasaran',
          label: 'Ikut Pemasaran',
          class: 'text-center text-wrap',
          sortable: false
        },
        {
          key: 'skpd',
          label: 'SKPD',
          class: 'text-wrap',
          sortable: false
        },

        {
          key: 'skpd1',
          label: 'Hasil Kurasi',
          class: 'text-wrap',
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
      },
      modalPemasaranPeserta:false,
      peserta_id:null,
      // event: {
        // event_id: '',
        // jumlah_tenan: '',
        // nama_event: '',
        // nama_penyelenggara: '',
        // jadwal_pelaksanaan_mulai: '',
        // jadwal_pelaksanaan_selesai: '',
        // penanggung_jawab: '',
        // phone_penanggung_jawab: '',
        // lokasi: '',
        // jumlah_tenan: 0,
        // slug_stk: '',
        // stakeholder: null,
        // kuota: '',
        // sisa_kuota: '',
        // kuota_tenan_terpakai: 0,
        // sisa_kuota_tenan: 0,
        // jenis: '1',
        // curr_kuota: 0,
      // },
    }
  },
  watch: {
  //   stakeholder(n, o) {
  //     if(n) this.loadPeserta(n)
  //   }
  },
  async created() {
    // await this.getDataEvent()
    if(!this.model.is_pkt) {
      await this.getJenisUsaha()
    }
    await this.getSKPDName()
    await this.searchStakeholder()
    await this.loadPeserta()
  },
  methods: {
    async cekKuotaPeserta(){
      let { data } = await this.$http.get(
        this.$app.route(`admin.event-stakeholder.cek_kuota_peserta`, {
          [this.modelName]: _.defaultTo(this.$route.params.id, this.eventid)
        })
      )
      return data
    },
    async loadPeserta(){
      this.loading = true
      // await this.searchStakeholder()
      // const cek_kuota = await _.filter(this.dataTemp, ['stakeholder', String(val.id)]).pop();
      // this.event.kuota = cek_kuota.kuota
      // this.event.sisa_kuota = cek_kuota.sisa_kuota
      // this.stakeholder_id = val.id_stakeholder
      this.dataEvent.jumlah_tenan = this.dataTemp.jumlah_tenan
      this.dataEvent.sisah_tenan = this.dataTemp.sisah_tenan

      // if(val.internal) {
      //   let stk = {
      //     id: val.id,
      //     id_induk: val.id_induk,
      //     is_skpd : val.is_skpd,
      //     nama : val.nama,
      //     internal : val.internal,
      //   }
      //   this.model.skpd = val.id
      //   this.model.skpd_nama = val.nama
      //   this.stakeholder = JSON.stringify(stk)
      //   if(this.model.is_pkt){
      //     this.loading = false
      //     return this.$refs.datatablePeserta.refresh()
      //   }
      // }
      // else {
      //   this.model.skpd_nama = this.$app.user.profil.nama_skpd
      //   this.model.skpd = this.$app.user.profil.skpd_id
      //   this.loading = false
      //   this.stakeholder = null
      //   return this.$refs.datatablePeserta.refresh()
      // }
      this.loading = false
    },
    async searchStakeholder() {
      this.loadingPeserta = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.event-stakeholder.search-stakeholder`, {
            [this.modelName]: _.defaultTo(this.$route.params.id, this.eventid),
          })
        )

        // ================================================
        // DIHILANGKAN KARENA LANGSUNG DARI REF_EVENTS
        // ================================================
        // let stk = [];
        // data.items.forEach(el => {
        //   let ele = el.id_skpd ? {
        //     id_stakeholder: el.id,
        //     id: el.id_skpd,
        //     id_induk: el.id_induk,
        //     nama: el.nama_skpd,
        //     is_skpd: el.is_skpd,
        //     internal: true,
        //     // is_ukpd: el.skpd.is_ukpd,
        //     // skpd: el.skpd
        //   } : {
        //     id_stakeholder: el.id,
        //     id: el.stakeholder,
        //     id_induk: null,
        //     nama: el.stakeholder,
        //     is_skpd: null,
        //     internal: false,
        //     // is_ukpd: null,
        //     // skpd: null
        //   }

        //   stk.push(ele)
        // });

        this.dataTemp = data.items[0]
        this.dataEvent = data.items[0]
        // this.stakeholder = _.filter(stk, ['id', this.model.skpd]).pop()
        // this.stakeholder = _.find(stk, ['id', String(this.model.skpd)])

      } catch (error) {
        this.$app.error(error)
      }

      this.loadingPeserta = false
    },
    jkString(jk) {
      if (typeof jk === 'undefined') return ''
      if (jk == 1) return 'Laki-Laki'
      return 'Perempuan'
    },
    dataLoadProvider(ctx) {
      // return this.$refs.datasourcePeserta.loadData(ctx.sortBy, ctx.sortDesc)
      return this.dataTemp ? this.$refs.datasourcePeserta.loadData(ctx.sortBy, ctx.sortDesc) : []
    },
    onContextChanged() {
      return this.$refs.datatablePeserta.refresh()
    },
    checkedAll(e) {
      if (e) {
        this.showedItems.forEach(item => {
          this.selected.push(item)
        })
      } else {
        this.selected = []
      }
    },
    getSKPDName() {
      this.model.skpd_nama = this.$app.user.profil.nama_skpd
      // this.model.skpd = this.$app.user.profil.skpd_id
      this.model.skpd = this.$app.user.profil.skpd.id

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
        let selectedPeserta = _.map(this.selected, function(item){
          return {
            // peserta_id : item.id,
            // profil_usaha_id : item.profil_usaha_id
            peserta_id : item.tahapans[0].peserta_id,
            profil_usaha_id : item.id
          }
        })
        action = this.$app.route('admin.event-peserta.store')
        formData = {
          // 'event':_.defaultTo(this.$route.params.id, this.eventid),
          'event':_.defaultTo(this.$route.params.id, this.dataEvent.id),
          'slug': this.dataEvent.slug_path,
          'terdaftar_pkt':this.model.is_pkt,
          'peserta':selectedPeserta,
          'skpd': this.model.skpd,
          'stakeholder_id': this.stakeholder_id
        }
      }
      else {
        action = this.isNewPeserta
          ? this.$app.route('admin.event-peserta.store')
          : this.$app.route('admin.event-peserta.update', {
              [this.modelName]: this.id
            })
        formData = {
          // 'event':_.defaultTo(this.$route.params.id, this.eventid),
          'event':_.defaultTo(this.$route.params.id, this.dataEvent.id),
          'slug': this.slug_path,
          'terdaftar_pkt':this.model.is_pkt,
          'peserta':[this.model],
          'skpd': this.model.skpd,
          'stakeholder_id': this.stakeholder_id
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
          this.$parent.$parent.$parent.$root.$emit('bv::hide::modal', 'peserta-pp')
          this.$emit('submitted',true);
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
    async checkExistOnEvent(){
      let { data } = await this.$http
        .post(this.$app.route('admin.event-peserta.check-exist', {
          slug: _.defaultTo(this.$route.params.id, this.eventid),
          nik: this.model.nik
        }))
        .catch(error => {
          return { data: { status: false } }
        })

      return data
    },
    async checkNik() {
      this.loading = true
      let check = await this.checkPKTExist()
      if(check.status) {
        this.resetAll()
        return this.$app.swal({
          title: 'Peringatan!',
          text: 'Mohon maaf, NIK tersebut sudah terdaftar di PKT',
          type: 'info'
        })
      }

      let check_event = await this.checkExistOnEvent()
      if(!check_event.valid) {
        this.resetAll()
        return this.$app.swal({
          title: 'Peringatan!',
          html: check_event.data.message+' <strong>"'+check_event.data.data.nama_event+'"</strong> di stakeholder <strong>'+check_event.data.data.skpd+'</strong>',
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
        this.loading = false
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

        vm.$app.alert.info(data.message)
        this.loadingPeserta = false
        this.loading = false
        return false
      } catch (error) {
        this.loadingPeserta = false
        this.loading = false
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
      this.loading = false
    },
    async showPemasaranPeserta(id){
      this.modalPemasaranPeserta = true
      this.peserta_id = id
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
  /* .multiselect__select {
    padding-right: 15px !important;
  } */
  .multiselect__select:before {
    z-index: 1 !important;
  }
  .hide-me {
    display: none;
  }
  .shadow-none {
    -webkit-box-shadow: none !important;
    box-shadow: none !important;
    border: none !important;
  }
</style>
