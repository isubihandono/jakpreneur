<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Pelatihan Kolaborasi' : 'Edit Pelatihan Kolaborasi' }}
            </h3>
            <b-form-group
              label="Cari Pelatihan"
              label-for="nama_pelatihan"
              horizontal
              :label-cols="3"
            >
              <v-select2
                id="nama_pelatihan"
                label="nama_pelatihan"
                required
                v-model="model.nama_pelatihan"
                :searchable="true"
                :filterable="false"
                :options="dataNamaPelatihan"
                @search="onSearchNamaPelatihan"
              >
                <template slot="spinner">
                  <ve-loading :active="selectNamaPelatihanLoading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Pilih/Cari Pelatihan</template>
                <template slot="option" slot-scope="option">
                  <div class="card-body">
                    <div class="h4 text-dark">{{ option.nama_pelatihan }}</div>
                    <div class="progress progress-xs my-3">
                      <div
                        class="bg-secondary progress-bar"
                        role="progressbar"
                        style="width: 100%"
                        aria-valuenow="100"
                        aria-valuemin="0"
                        aria-valuemax="100"
                      ></div>
                    </div>
                    <small class="text-muted">
                      <span class="text-dark font-weight-bold">
                        Kolaborator :
                        <template v-for="penyelenggara in option.penyelenggara_detail">
                          <div :key="penyelenggara.id">
                            <b-badge pill variant="success" class="badge-inline p-1">
                              {{ penyelenggara.nama_penyelenggara }}
                            </b-badge>
                          </div>
                        </template>
                      </span>
                    </small>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div class="card-body p-1">
                    <div class="h4 mt-4 text-dark">{{ option.nama_pelatihan }}</div>
                    <div class="progress progress-xs my-3">
                      <div
                        class="bg-success progress-bar"
                        role="progressbar"
                        style="width: 100%"
                        aria-valuenow="100"
                        aria-valuemin="0"
                        aria-valuemax="100"
                      ></div>
                    </div>
                    <small class="text-muted">
                      <span class="text-dark font-weight-bold">
                        Kolaborator :
                        <template v-for="penyelenggara in option.penyelenggara_detail">
                          <div :key="penyelenggara.id">
                            <b-badge pill variant="success" class="badge-inline">{{ penyelenggara.nama_penyelenggara }}</b-badge>
                          </div>
                        </template>
                      </span>
                    </small>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              label="Tanggal Pelatihan"
              label-for="tanggal_pelatihan"
              :label-cols="3"
            >
              <b-input-group>
                <b-form-input readonly :value="model.nama_pelatihan.tanggal_pelatihan | formatDateNoTime"></b-form-input>
                <b-input-group-append>
                  <b-input-group-text data-toggle>
                    <i class="fe fe-calendar"></i>
                  </b-input-group-text>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label="Lokasi"
              label-for="lokasi_pelatihan"
              :label-cols="3"
              :feedback="feedback('lokasi_pelatihan')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="lokasi_pelatihan"
                    name="lokasi_pelatihan"
                    readonly :value="model.nama_pelatihan.lokasi_pelatihan"
                    required
                    placeholder
                    :state="state('lokasi_pelatihan')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan_pelatihan"
              :label-cols="3"
              :feedback="feedback('keterangan_pelatihan')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-textarea
                    id="keterangan_pelatihan"
                    name="keterangan_pelatihan"
                    readonly
                    required
                    placeholder
                    :value="model.nama_pelatihan.keterangan_pelatihan"
                    :state="state('keterangan_pelatihan')"
                  ></b-form-textarea>
                </b-col>
              </b-row>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >
                  {{ $t('buttons.back') }}
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="loading"
                >
                  {{ isNew ? 'Simpan' : 'Update' }}
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../mixins/form'
import _ from 'lodash'
import moment from 'moment'
import axios from 'axios'

  export default {
    name: 'PesertaPelatihanKolaboratorsForm',
    mixins: [form],
    data(){
      return {
        selectNamaPelatihanLoading: false,
        loading: false,
        modelName: 'id',
        listPath: '/pelatihan-kolaborators',
        loadingpenyelenggara: false,
        configDate: {
          wrap: true,
          time_24hr: true,
          enableTime: false
        },
        dataNamaPelatihan: [],
        model: {
          pelatihan_kolab_id: '',
          nama_penyelenggara: '',
          nama_pelatihan: '',
          lokasi_pelatihan: '',
          keterangan_pelatihan: '',
          tanggal_pelatihan: '',
          jumlah_kuota: '',
          created_by:''
        }
      }
    },
    methods: {
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.pesertapltkolaborators.show`, {
              [this.modelName]: this.id
            })
          )

          Object.keys(data).forEach(key => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }

        if (!this.isNew) {
          this.getPenyelenggara(this.model.nama_penyelenggara)
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    getPenyelenggara(data) {
      if(data) {
        this.$http
        .get(this.$app.route('admin.pesertapltkolaborators.search-penyelenggara'))
        .then(res => {
          let nama_penyelenggara = res.data.items.map(el => {
            return {
              id:el.id,
              nama:el.nama_penyelenggara
            }
          })

          this.model.penyelenggara = nama_penyelenggara
        })
        .catch(error => {})
        .finally(() => {
          this.loadingpenyelenggara = false
        })
      }
    },

      async onSubmit() {
        // let today = moment().format('DD MM YYYY')
        if (this.model.nama_penyelenggara.nama_penyelenggara != 'Lembaga Lain') {
          this.model.keterangan_pelatihan = this.model.nama_pelatihan.keterangan_pelatihan
          this.model.lokasi_pelatihan = this.model.nama_pelatihan.lokasi_pelatihan
          this.model.tanggal_pelatihan = this.model.nama_pelatihan.tanggal_pelatihan
          this.model.pelatihan_kolab_id = this.model.nama_pelatihan.id
          this.model.nama_pelatihan = this.model.nama_pelatihan.nama_pelatihan
        }
        this.model.nama_penyelenggara = this.model.nama_penyelenggara.id
        this.model.created_by = this.$app.user.username

        let router = this.$router
        let action = this.isNew
          ? this.$app.route('admin.pesertapltkolaborators.store_peserta')
          : this.$app.route('admin.pesertapltkolaborators.update',{
            [this.modelName]: this.id
          })
        let formData = this.$app.objectToFormData(this.model)

        if (!this.isNew) {
          formData.append('_method', 'PATCH')
        }
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        router.go(-1)

        // try {
        //   if (moment(today,'DD-MM-YYYY').isBefore(moment(this.model.tanggal_pelatihan).format('DD MM YYYY'))) {
        //       this.$app
        //         .swal({
        //             title: "Warning !",
        //             text: "Tanggal Pelatihan Ini Sudah Melewati Batas, Anda Tidak Bisa Mengikuti Pelatihan Ini.",
        //             imageUrl: "https://t4.ftcdn.net/jpg/03/31/31/39/240_F_331313913_GRwpFTC0SPSlseM7Rc6Q1X1D8ligTjxZ.jpg",
        //             imageWidth: 110,
        //             confirmButtonText: 'Oke',
        //             confirmButtonColor: '#8dc659',
        //         })
        //         .then((confirm) => {
        //           if (confirm) {
        //             router.go(-1)
        //           }
        //         })

        //   } else {
        //     let { data } = await this.$http.post(action, formData)
        //     this.$app.noty[data.status](data.message)
        //     router.go(-1)
        //   }

        // } catch (error) {
        //   this.loading = false
        //     if (typeof error == 'undefined') return
        //     if (this.isEmptyObject(error.response)) return

        //   if (error.response.status === 422) {
        //     this.validation = error.response.data
        //     return
        //   }

        //   if (error.response.status === 419) {
        //     this.$app.error('auth session has expire, refreshing the page...')
        //     windows.location.href = '/login'
        //     return
        //   }
        //   this.$app.error(error)
        // }
      },
      onSearchNamaPelatihan(search, loading) {
        if (search && search.length >= 5){
          setTimeout(() => {
            loading(true)
            this.selectNamaPelatihanLoading = true
            this.searchNamaPelatihan(loading, search, this)
          }, 500);
        }
      },
      searchNamaPelatihan: _.debounce((loading, search, vm) => {
        vm.$http
          .get(
            vm.$app.route('admin.pesertapltkolaborators.search-pelatihan', {
              q: search
            })
          )
          .then(res => {
            return res.data.items
          })
          .then(data => {
            vm.dataNamaPelatihan = data
          })
          .catch(error => {})
          .finally(() => {
            loading(false)
            vm.selectNamaPelatihanLoading = false
          })
      }, 350),
      startSearchNamaPelatihan() {
        this.onSearchNamaPelatihan('', () => {})
      },
    }
  }
</script>

<style>
.badge-inline {
  float: left;
}
/* div.v-select div.vs__selected-options {
  display: inline-flex !important;
} */
span.selected-tag {
  width: 100% !important;
}
</style>
