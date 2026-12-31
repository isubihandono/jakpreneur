<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Tahapan Mundur</h3>
            <b-form-group
              label="Cari Pelatihan"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-input class="hide-me" :required="!model.pelatihan"></b-input>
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
              horizontal
              :label-cols="3"
              :feedback="feedback('pelatihan_angkatan')"
            >
              <b-input class="hide-me" :required="!model.pelatihan_angkatan"></b-input>
              <v-select2
                id="pelatihan_angkatan"
                label="nama"
                v-model="model.pelatihan_angkatan"
                :options="pelatihan_angkatans"
                @search="onSearchPelatihanAngkatan"
                @search:focus="startSearchPelatihanAngkatan"
              >
                <template slot="spinner">
                  <ve-loading :active="loadPelatihanAngkatan" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Ketik Pelatihan Angkatan</template>
                <template slot="option" slot-scope="option">
                  <div class="d-center">{{ option.nama }}</div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="selected d-center text-dark">{{ option.nama }}</div>
                </template>
              </v-select2>
            </b-form-group>
            <!-- <b-form-group
              label="Jenis Tahapan"
              label-for="jenis_tahapan"
              horizontal
              :label-cols="3"
            >
              <b-row>
                <b-col sm="12">
                  <b-form-select
                    id="jenis_tahapan"
                    name="jenis_tahapan"
                    v-model="model.jenis_tahapan"
                    :options="jenis_tahapan_options"
                    :required="true"
                    v-validate="'required'"
                  ></b-form-select>
                </b-col>
              </b-row>
            </b-form-group> -->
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

            <b-datatable-mp
              ref="datasource"
              @context-changed="onContextChanged"
              search-route="admin.tahapan-mundur.search-peserta-all"
              delete-route="admin.tahapan-mundur.destroy"
              action-route="admin.tahapan-mundur.batch_action"
              :length-change="false"
              :paging="false"
              :infos="false"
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
                :per-page="100"
                v-model="showedItems"
                caption-top
              >
                <template slot="HEAD_checkbox" slot-scope="data">
                  <b-form-checkbox :value="true" @click.native.stop @change="checkedAllTahapanMundur($event)"></b-form-checkbox>
                </template>
                <template slot="checkbox" slot-scope="row" v-if="row.item.tahapan">
                  <b-form-checkbox class="selector" :value="{peserta_id: row.item.peserta_id, tahapan_id: row.item.tahapan.id, urutan: row.item.tahapan.urutan}" v-model="selected"></b-form-checkbox>
                </template>
                <template slot="nomor" slot-scope="row">
                  <span>{{ getRowNumber(row.index) }}</span>
                </template>

                <template slot="kecamatan" slot-scope="row">
                  <span>{{ row.item.peserta.kecamatan }}</span>
                </template>
                <template slot="nama" slot-scope="row">
                  <span>{{ row.item.peserta.nama }}</span>
                </template>
                <template slot="nik" slot-scope="row">
                  <span>{{ row.item.peserta.nik }}</span>
                </template>
                <template v-if="row.item.tahapan" slot="tahapan" slot-scope="row">
                  <span>{{ row.item.tahapan.nama }}</span>
                </template>
                <template v-if="row.item.kelompok_sasaran" slot="kelompok_sasaran" slot-scope="row">
                  <span>{{ row.item.kelompok_sasaran.nama }}</span>
                </template>

                <template slot="actions" slot-scope="row">
                  <b-button
                    v-if="row.item.can_view"
                    size="sm"
                    variant="warning"
                    :to="{name: 'pelatihan_angkatan', params: {pid: row.item.slug_path}}"
                    v-b-tooltip.hover
                    title="Jadwal Pelatihan"
                    class="mr-1"
                  >
                    <i class="fe fe-calendar"></i>
                  </b-button>
                  <b-button
                    v-if="row.item.can_edit"
                    size="sm"
                    variant="primary"
                    :to="{name: 'pelatihan_edit', params: {id: row.item.slug_path}}"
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
            </b-datatable-mp>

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

export default {
  name: 'PelatihanForm',
  mixins: [form,table],
  data() {
    return {
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        dateFormat: 'd-m-Y H:i',
        minDate: 'today'
      },
      loading: false,
      loadPelatihan: false,
      loadPelatihanAngkatan: false,
      pelatihans: [],
      pelatihan_angkatans: [],
      modelName: 'tahapanMundur',
      resourceRoute: 'tahapan-mundur',
      listPath: '/tahapan-mundur',
      afterSubmit: 'selesai',
      perPage: 0,
      model: {
        pelatihan: null,
        pelatihan_angkatan: null,
        // jenis_tahapan: null,
        jenis_tahapan: 'turun_tahapan',
      },
      // jenis_tahapan_options: [
      //   { value: null, text: 'Silahkan pilih jenis tahapan' },
      //   // { value: 'naik_tahapan', text: 'Naik Tahapan' },
      //   { value: 'turun_tahapan', text: 'Turun Tahapan' },
      // ],
      fields: [
        // { key: 'actions', label: this.$t('labels.actions'), class: 'nowrap' },
        {
          key: 'checkbox',
          'class': 'checkbox'
        },
        { key: 'nomor', label: '#' },
        {
          key: 'nama',
          label: 'Nama',
          sortable: false
        },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true
        },
        {
          key: 'kecamatan',
          label: 'Kecamatan',
          sortable: true
        },
        {
          key: 'tahapan',
          label: 'Tahapan',
          sortable: false
        },
        {
          key: 'kelompok_sasaran',
          label: 'Kelompok Sasaran',
          sortable: false
        }
      ],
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
    }
  },
  watch: {
    'model.pelatihan':function(val) {
      if (val){
        this.model.pelatihan_angkatan = null
        this.pelatihan_angkatans = []
      }
    },
    'model.pelatihan_angkatan':function(val) {
      // console.log(this.$refs.datasource);
      if (val){
        this.$refs.datasource.searchPelatihanAngkatan = val.id
        this.$refs.datatable.refresh()
      }
    }
  },
  async created() {
    this.loading = true
    // await this.fetchData()

    // this.searchJenis(() => {}, '', this)
    // this.searchCeklis(() => {}, '', this)

    let { data } = await this.$http.get(
      this.$app.route(`admin.kelompok-sasaran.all`)
    )

    if (this.isNew && this.$app.profil !== null) {
      this.model.skpd = this.$app.profil.skpd
    }

    this.kelompokSasaran = data.map(item => {
      return { text: item.nama, value: item.id, dokumen: item.dokumen }
    })

    this.loading = false
  },
  methods: {
    onSearchPelatihan(search, loading) {
      setTimeout(() => {
        loading(true)
        this.searchPelatihan(loading, search, this)
      }, 500);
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
    onSearchPelatihanAngkatan(search_pelatihan_angkatan, loading) {
      loading(true)
      this.searchPelatihanAngkatan(loading, search_pelatihan_angkatan, this)
    },
    searchPelatihanAngkatan: _.debounce((loading, search_pelatihan_angkatan, vm) => {
      vm.loadPelatihanAngkatan = true
      // console.log(vm.model.pelatihan.slug_path);
      vm.$http
        .get(
          vm.$app.route(`admin.pelatihan-angkatan.search`, {
            pelatihan: vm.model.pelatihan.slug_path,
            q: search_pelatihan_angkatan
          })
        )
        .then(res => {
          return res.data.data
        })
        .then(data => {
          // console.log(data);
          vm.pelatihan_angkatans = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadPelatihanAngkatan = false
        })
    }, 350),
    startSearchPelatihanAngkatan() {
      if (this.pelatihan_angkatans.length > 0) return
      this.onSearchPelatihanAngkatan('', () => {})
    },
    async onSubmit() {
      this.model.peserta = this.selected;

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
        let { data } = await this.$http.post(action, formData)
        this.pending = false

        if (data.status === 'success' && this.afterSubmit == 'input_angkatan') {
          // router.push({ path: `/pelatihan/${data.model.slug_path}/angkatan/create` })
          router.push({ path: `/tahapan-mundur` })
          return
        }
        this.$app.noty[data.status](data.message)
        if (this.listPath) {
          router.push(this.listPath)
        } else {
          router.go(-1)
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
    checkedAllTahapanMundur(e) {
      let vm = this
      if (e) {
        this.showedItems.forEach(item => {
          let tahapan_id = item.tahapan ? item.tahapan.id : null
          let urutan = item.tahapan ? item.tahapan.urutan : null
          vm.selected.push({ peserta_id: item.peserta_id, tahapan_id: tahapan_id, urutan: urutan })
        })
      } else {
        this.selected = []
      }
    }
  },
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
.checkbox {
  width: 5%;
}
</style>
