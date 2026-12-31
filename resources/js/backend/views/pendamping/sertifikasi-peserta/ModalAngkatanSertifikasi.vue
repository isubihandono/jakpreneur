<template>
  <div>
    <b-card overflow-auto>
      
      <template slot="header">
        <h3 class="card-title">Daftar Pelatihan Angkatan Sertifikasi</h3>
        <div class="card-options">
          <b-button
          v-if="this.$app.profil.skpd.is_skpd == 0 && !this.$app.user.is_pendamping "
            @click="formAngkatan()"
            variant="success"
            class="btn-pill mr-1"
            size="sm"
            v-b-tooltip.hover
            title="Create Angkatan"
          >
            <i class="fe fe-plus-circle"></i>
          </b-button>
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onContextChanged"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        search-route="admin.facility.show-angkatan"
        delete-route="admin.facility.destroyPengumuman"
        action-route="admin.event.batch_action"
        :args-route="{ fasilitas_id: idFasilitas }"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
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
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="jadwal" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwal Pemberkasan
              </div>
              <small>
                {{ row.item.tanggal_mulai_pemberkasan | formatDateNoTime }} s/d
                {{ row.item.tanggal_selesai_pemberkasan | formatDateNoTime }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0 text-dark">
                Jadwall Bimtek
              </div>
              <small>
                {{ row.item.tanggal_bimbingan_mulai | formatDateNoTime }} s/d
                {{ row.item.tanggal_bimbingan_selesai | formatDateNoTime }}
              </small>
            </div>
          </template>
          <template slot="lokasi" slot-scope="row">
            <div class="mb-2">
              <div class="font-weight-bold small mb-0 text-dark">
                Lokasi Pemberkasan
              </div>
              <small>
                {{ row.item.lokasi_pemberkasan }}
              </small>
            </div>
            <div>
              <div class="font-weight-bold small mb-0 text-dark">
                Lokasi Bimtek
              </div>
              <small>
                {{ row.item.lokasi_pelatihan }}
              </small>
            </div>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
            v-if="$app.user.is_pendamping"
              target="_blank"
              size="sm"
              variant="primary"
              title="Lihat Peserta"
              class="mr-1"
              :to="{
                name: 'list_sertifikasi_verifikasi',
                params: { id: row.item.id }
              }"
              ><i class="fe fe-list"></i
            ></b-button>
            <b-button
            v-if="$app.user.is_pendamping"
              target="_blank"
              size="sm"
              variant="secondary"
              :to="{
                name: 'list_sertifikasi_absensi',
                params: { id: row.item.id }
              }"
              v-b-tooltip.hover
              title="Absensi Kehadiran"
              class="mr-1"
            >
              <i class="fe fe-book-open"></i>
            </b-button>
            <b-button
            v-if="$app.user.is_pendamping"
              size="sm"
              variant="primary"
              title="Tambah Peserta"
              class="mr-1"
              @click="showAddPeserta(row.item.id)"
              ><i class="fe fe-users"></i
            ></b-button>
            <b-button
            v-if="$app.user.is_kasatpel"
              size="sm"
              variant="success"
              title="Validasi Peserta"
              class="mr-1"
              @click="showValidatePeserta(row.item.id)"
              ><i class="fe fe-users"></i
            ></b-button>
          </template>
        </b-table>
      </b-datatables>
      <b-modal v-model="showForm" size="lg" hide-footer hide-header>
        <ve-loading
          :active="loading"
          :is-full-screen="false"
          spinner="spinner"
          color="#f46a46"
          size="65"
        ></ve-loading>

        <form
          @submit.prevent="onSubmit"
          enctype="multipart/form-data"
          :novalidate="true"
          class="angkatan-sertifikasi-form"
        >
          <b-row>
            <b-col xl="12" class="mr-auto">
              <b-card>
                <template slot="header">
                  <h3 class="card-title">
                    {{
                      isNew
                        ? 'Tambah Angkatan Sertifikasi'
                        : 'Edit Angkatan Sertifikasi'
                    }}
                  </h3>
                </template>
                <b-form-group label-cols="3" label="Pilih Profil Usaha">
                <template slot="label">
                  Nama Angkatan Sertifikasi
                </template>
                <b-form-select
                  v-model="selectedAngkatan"
                  value-field="val"
                  text-field="txt"
                  :options="OptAngkatan"
                >
                </b-form-select>
              </b-form-group>
                
                <b-row no-gutters>
                  <b-col lg="3" md="3" sm="12">Jadwal</b-col>
                  <b-col lg="4" md="5" sm="12" class="mr-2 pr-2">
                    <b-form-group
                      label="Mulai Pelatihan"
                      label-for="tanggal_mulai_pemberkasan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-down font-weight-bold"></i>
                          Mulai Pemberkasan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_mulai_pemberkasan"
                          name="tanggal_mulai_pemberkasan"
                          :config="configDate"
                          v-model="model.tanggal_mulai_pemberkasan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_mulai_pemberkasan"
                          data-vv-as="Mulai Pemberkasan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has(
                              'tanggal_mulai_pemberkasan'
                            )
                          }"
                          required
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
                      <invalid-feedback
                        :error="errors.first('tanggal_mulai_pemberkasan')"
                      ></invalid-feedback>
                    </b-form-group>
                    <b-form-group
                      label="Selesai Pemberkasan"
                      label-for="tanggal_selesai_pemberkasan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-up font-weight-bold"></i>
                          Selesai Pemberkasan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_selesai_pemberkasan"
                          name="tanggal_selesai_pemberkasan"
                          :config="configDate"
                          v-model="model.tanggal_selesai_pemberkasan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_selesai_pemberkasan"
                          data-vv-as="Selesai Pemberkasan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has(
                              'tanggal_selesai_pemberkasan'
                            )
                          }"
                          required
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
                      <invalid-feedback
                        :error="errors.first('tanggal_selesai_pemberkasan')"
                      ></invalid-feedback>
                    </b-form-group>
                  </b-col>
                  <b-col lg="4" md="5" sm="12" class="ml-2 pl-2">
                    <b-form-group
                      label="Mulai Pelatihan"
                      label-for="tanggal_mulai_pelatihan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-down font-weight-bold"></i>
                          Mulai Pelatihan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_mulai_pelatihan"
                          name="tanggal_mulai_pelatihan"
                          :config="configDate"
                          v-model="model.tanggal_mulai_pelatihan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_mulai_pelatihan"
                          data-vv-as="Mulai Pelatihan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has('tanggal_mulai_pelatihan')
                          }"
                          required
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
                      <invalid-feedback
                        :error="errors.first('tanggal_mulai_pelatihan')"
                      ></invalid-feedback>
                    </b-form-group>
                    <b-form-group
                      label="Selesai Pelatihan"
                      label-for="tanggal_selesai_pelatihan"
                    >
                      <template slot="label">
                        <small
                          ><i class="fe fe-chevrons-up font-weight-bold"></i>
                          Selesai Pelatihan</small
                        >
                      </template>
                      <b-input-group>
                        <p-datetimepicker
                          id="tanggal_selesai_pelatihan"
                          name="tanggal_selesai_pelatihan"
                          :config="configDate"
                          v-model="model.tanggal_selesai_pelatihan"
                          class="col-10"
                          v-validate="'required'"
                          data-vv-name="tanggal_selesai_pelatihan"
                          data-vv-as="Selesai Pelatihan"
                          data-vv-delay="600"
                          :class="{
                            'is-invalid': errors.has(
                              'tanggal_selesai_pelatihan'
                            )
                          }"
                          required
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
                      <invalid-feedback
                        :error="errors.first('tanggal_selesai_pelatihan')"
                      ></invalid-feedback>
                    </b-form-group>
                  </b-col>
                </b-row>
                <b-form-group
                  label="Lokasi Pemberkasan"
                  label-for="lokasi_pemberkasan"
                  :label-cols="3"
                >
                  <b-form-input
                    id="lokasi_pemberkasan"
                    name="lokasi_pemberkasan"
                    v-model="model.lokasi_pemberkasan"
                    v-validate="'required'"
                    data-vv-name="lokasi_pemberkasan"
                    data-vv-as="Lokasi Pemberkasan"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('lokasi_pemberkasan') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('lokasi_pemberkasan')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Lokasi Pelatihan"
                  label-for="lokasi_pelatihan"
                  :label-cols="3"
                >
                  <b-form-input
                    id="lokasi_pelatihan"
                    name="lokasi_pelatihan"
                    v-model="model.lokasi_pelatihan"
                    v-validate="'required'"
                    data-vv-name="lokasi_pelatihan"
                    data-vv-as="Lokasi Pelatihan"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('lokasi_pelatihan') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('lokasi_pelatihan')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Kuota Peserta"
                  label-for="kuota"
                  :label-cols="3"
                >
                  <b-form-input
                    @input="cekInp"
                    id="kuota"
                    name="kuota"
                    v-model="model.kuota"
                    v-validate="'required'"
                    data-vv-name="kuota"
                    data-vv-as="kuota"
                    data-vv-delay="600"
                    required
                    :class="{ 'is-invalid': errors.has('kuota') }"
                    autocomplete="off"
                  >
                  </b-form-input>
                  <invalid-feedback
                    :error="errors.first('kuota')"
                  ></invalid-feedback>
                </b-form-group>
              </b-card>
            </b-col>
          </b-row>
          <b-row slot="footer">
            <b-col md class="text-center">
              <b-button
                @click="closeModal()"
                exact
                variant="danger"
                class="mr-1"
                size="sm"
                >{{ $t('buttons.back') }}</b-button
              >
              <b-button
                type="submit"
                variant="success"
                size="sm"
                :disabled="loading"
                >{{ isNew ? 'Simpan' : 'Update' }}</b-button
              >
            </b-col>
          </b-row>
        </form>
      </b-modal>
      <b-modal
        v-model="modalAddPeserta"
        hide-footer
        size="xl"
        title="Daftar Peserta Sertifikasi Angkatan"
      >
        <modal-add-peserta :idAngkatan="angkatan_id"></modal-add-peserta>
      </b-modal>
      <b-modal v-model="modalValidatePeserta" hide-footer size="xl">
        <modal-validate-peserta :idAngkatan="angkatan_id"></modal-validate-peserta>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../../mixins/table'
import form from '../../../mixins/form'
let URL = window.URL || window.webkitURL

export default {
  name: 'ModalAngkatan',
  components: {
    modalAddPeserta: () =>
      import(
        '@/backend/views/pendamping/sertifikasi-peserta/modalAddPeserta.vue'
      ),
      modalValidatePeserta: () =>
      import(
        '@/backend/views/sertifikasi/modalValidatePeserta.vue'
      )
  },
  mixins: [table, form],

  props: {
    idFasilitas: {
      type: Object,
      default: null
    }
  },
  data() {
    return {
      modalAddPeserta: false,
      modalValidatePeserta:false,
      loading: false,
      showAdd: false,
      showList: false,
      slugAngkatan: null,
      showForm: false,
      namaModal: 'pelatihan_id',
      fasilitas_id: null,
      angkatan_id: null,
      idAngkatan: null,
      selectedAngkatan:null,
      fields: [
        { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'nama',
          label: 'Angkatan',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'jadwal',
          label: 'jadwal',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'lokasi',
          label: 'lokasi',
          sortable: true,
          thStyle: 'width: 20%'
        },
        {
          key: 'kuota',
          label: 'kuota',
          sortable: true
        },
        {
          key: 'sisa_kuota',
          label: 'sisa kuota',
          sortable: true
        },
        {
          key: 'status',
          label: 'status',
          sortable: true,
          thStyle: 'width: 20%'
        }
      ],
      model: {
        id_fasilitas_pengumuman:null,
        nama: null,
        tanggal_mulai_pemberkasan: null,
        tanggal_selesai_pemberkasan: null,
        tanggal_mulai_pelatihan: null,
        tanggal_selesai_pelatihan: null,
        tanggal_mulai_pemberkasan: null,
        lokasi_pelatihan: null,
        lokasi_pemberkasan: null,
        kuota: null
      },
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        onChange: function(selectedDates, dateStr, instance) {
          instance.close()
        }
      },
      OptAngkatan: [
        { val: 'Angkatan 1', txt: 'Angkatan Pertama' },
        { val: 'Angkatan 2', txt: 'Angkatan Kedua' },
        { val: 'Angkatan 3', txt: 'Angkatan Ketiga' },
        { val: 'Angkatan 4', txt: 'Angkatan Keempat' },
        { val: 'Angkatan 5', txt: 'Angkatan Kelima' },
        { val: 'Angkatan 6', txt: 'Angkatan Keenam' }
      ],
    }
  },
  methods: {
    async showValidatePeserta(data) {
      this.modalValidatePeserta = true
      this.angkatan_id = data
    },
    async showAddPeserta(data) {
      this.modalAddPeserta = true
      this.angkatan_id = data
    },
    async formAngkatan() {
      this.showForm = true
      this.model.tanggal_mulai_pemberkasan = null
      this.model.tanggal_selesai_pemberkasan = null
      this.model.tanggal_mulai_pelatihan = null
      this.model.tanggal_mulai_pemberkasan = null
      this.model.nama = null
      this.model.lokasi_pelatihan = null
      this.model.lokasi_pemberkasan = null
      this.model.kuota = null
    },
    async closeModal() {
      this.showForm = false
    },
    async cekInp() {
      var controlNominal = this.model.kuota
      let modelData = {
        id_fasilitas: this.idFasilitas,
        input_nominal: controlNominal
      }
      let getDataKuota = await this.$http
        .post(this.$app.route('api.cekKuota.check'), modelData)
        .catch(error => {
          if (error.response && error.response.status === 422) {
            //validation failed
            this.$app.error(
              'Ada isian yang harus diperbaiki! ' + error.response.message
            )
          } else if (error.response.status === 419) {
            this.$app.error(
              'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
            )
          } else {
            this.$app.error(error)
          }
        })
        .finally(() => {
          this.loading = false
        })
      if (getDataKuota.data.control == 'melebihi') {
        this.$app.swal({
          title: 'PERINGATAN',
          type: 'warning',
          html: 'Sisa kuota tinggal <strong> ' + getDataKuota.data.kuota,
          showCloseButton: true,
          showCancelButton: false
        })
        this.model.kuota = null
      }
    },
    async onSubmit() {
      this.loading = true

      this.model.id_fasilitas_pengumuman =  this.idFasilitas
      this.model.nama = this.selectedAngkatan
      //   let action = this.$app.route('admin.facility.storeAngkatan', {
      //     id: fasilitas_id
      //   })
      let action = this.isNew
        ? this.$app.route('admin.facility.storeAngkatan')
        : this.$app.route('admin.facility.updateAgkatan', {
            [this.namaModal]: this.id
          })
      let formData = this.$app.objectToFormData(this.model)

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.loading = false
          this.showForm = false
        } else {
          router.go(-1)
          //alert('gagal')
        }
      } catch (e) {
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
    }
  }
}
</script>

<style></style>
