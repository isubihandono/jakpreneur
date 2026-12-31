<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">Proses Inbox Contact Us</h3>

            <b-form-group
              label="Nama"
              label-for="nama"
              :label-cols="2"
              :feedback="feedback('nama')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama"
                    name="nama"
                    required
                    placeholder=""
                    readonly
                    v-model="model.nama"
                    :state="state('nama')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Nomor HP"
              label-for="ponsel"
              :label-cols="2"
              :feedback="feedback('ponsel')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="ponsel"
                    name="ponsel"
                    required
                    placeholder=""
                    autocomplete="off"
                    readonly
                    v-model="model.ponsel"
                    :state="state('ponsel')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Jenis Usaha"
              label-for="jenis_usaha"
              :label-cols="2"
              :feedback="feedback('jenis_usaha')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="jenis_usaha"
                    name="jenis_usaha"
                    required
                    placeholder=""
                    autocomplete="off"
                    readonly
                    v-model="model.jenis_usaha"
                    :state="state('jenis_usaha')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>


            <b-form-group
              label="Deskripsi Jenis Usaha"
              label-for="deskripsi_jenis_usaha"
              :label-cols="2"
              :feedback="feedback('deskripsi_jenis_usaha')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="deskripsi_jenis_usaha"
                    name="deskripsi_jenis_usaha"
                    required
                    placeholder=""
                    autocomplete="off"
                    readonly
                    v-model="model.deskripsi_jenis_usaha"
                    :state="state('deskripsi_jenis_usaha')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Kecamatan"
              label-for="kecamatan"
              :label-cols="2"
              :feedback="feedback('kecamatan')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="kecamatan"
                    name="kecamatan"
                    required
                    placeholder=""
                    autocomplete="off"
                    readonly
                    v-model="model.kecamatan"
                    :state="state('kecamatan')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Kota"
              label-for="kabupaten"
              :label-cols="2"
              :feedback="feedback('kabupaten')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="kabupaten"
                    name="kabupaten"
                    required
                    placeholder=""
                    autocomplete="off"
                    readonly
                    v-model="model.kabupaten"
                    :state="state('kabupaten')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              v-if="model.status == 'proses' || model.status == 'selesai'"
              label="Deskripsi Penyelesaian"
              label-for="deskripsi_penyelesaian"
              :label-cols="2"
              :feedback="feedback('deskripsi_penyelesaian')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="deskripsi_penyelesaian"
                    name="deskripsi_penyelesaian"
                    required
                    placeholder=""
                    autocomplete="off"
                    v-model="model.deskripsi_penyelesaian"
                    :readonly="model.status == 'selesai'"
                    :state="state('deskripsi_penyelesaian')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-row slot="footer" v-if="model.status == 'selesai'">
              <b-col md>
                <b-button to="/hubungikami" exact class="float-left" variant="warning" size="sm">
                  Kembali
                </b-button>
              </b-col>
            </b-row>

            <b-row slot="footer" v-if="model.status == 'open'">
              <b-col md>
                <b-button @click.prevent="statusProcess(model.slug_path)" exact class="float-right" variant="info" size="sm">
                  Proses
                </b-button>
              </b-col>
            </b-row>

            <b-row slot="footer" v-if="model.status == 'proses'">
              <b-col md>
                <b-button to="/hubungikami" exact class="float-left" variant="warning" size="sm">
                  Kembali
                </b-button>
                <b-button v-if="model.deskripsi_penyelesaian != null" @click.prevent="statusFinish(model.slug_path)" exact class="float-right" variant="success" size="sm" style="margin-left:5px;">
                  Finish
                </b-button>
                <b-button
                  type="submit"
                  variant="info"
                  size="sm"
                  class="float-right"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Content')"
                >
                  Update Data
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
import axios from 'axios'
import form from '../mixins/form'

import _ from 'lodash'
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'HubungiKamiForm',
  mixins: [form],
  data() {
    return {
      loading: true,
      modelName: 'hubungikami',
      resourceRoute: 'hubungikami',
      listPath: '/hubungikami',
      hubungikami: {},
      model:{
        nama:null,
        ponsel:null,
        jenis_usaha:null,
        kecamatan:null,
        kabupaten:null,
        status:null,
        deskripsi_penyelesaian:null,
        _method: "POST"
      },
      data:null
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    onModelChanged() {
      return true
    },

    async fetchData() {
      try {
          let { data } = await this.$http.get(
            this.$app.route('admin.hubungikami.show', {
              HubungiKami: this.id
            })
          )

          Object.keys(data).forEach(key => {
            this.$set(this.model, key, data[key])
          })
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }
      this.loading = false
    },

    statusProcess: function(slug){
        this.loading = true

        this.$http.get(this.$app.route('admin.hubungikami.proses', { HubungiKami: this.id })).then((response) => {
          this.$app.noty["info"]('Data Update to Process !')

          this.fetchData()
        })

    },

    statusFinish: function(slug){
        this.loading = true

        this.$http.get(this.$app.route('admin.hubungikami.finish', { HubungiKami: this.id })).then((response) => {
          if(this.model.deskripsi_penyelesaian !=null){
            this.onSave()
          } else {
            this.$app.noty["info"]('Data Successfully Update to Finish')
            this.fetchData()
          }
        })

    },


    async onSave(e) {
      this.loading = true

      try {
        await this.$http.post(`/backend/hubungikami/${this.id}/updateData`,this.model).then(response=>{
            this.$app.noty["success"]('Data Successfully Update !')
            this.fetchData()
        })
      } catch (error) {
        this.loading = false
        this.$app.error(error)
      }

      this.loading = false
    },

    // async fetchData() {
    //   this.loading = true
    //   let { data } = await this.$http.get(
    //     this.$app.route('admin.hubungikami.show', { hubungikami: this.id })
    //   )
    //   console.log(data);
    //   this.hubungikami = data
    //   this.loading = false
    // },

    // async fetchData() {
    //   this.loading = true

    //   // if (!this.isNew) {
        
    //   // }
    //   try {
    //     let { data } = await this.$http.get(
    //       this.$app.route('admin.hubungikami.show', {
    //         hubungikami: this.slug_path
    //       })
    //     )

    //     Object.keys(data).forEach(key => {
    //       this.$set(this.model, key, data[key])
    //     })

    //   } catch (error) {
    //     this.loading = false
    //     this.$app.error(error)
    //   }
    //   this.loading = false
    // },
    
    // async onSave() {
    //   if (this.isNew) {
    //     let cek = await this.cekNrk(false) //cuman cek nrk tanpa tampil popup
    //     let exist = !cek ? true : await this.dataExist()
    //     if (cek && !exist) {
    //       this.onSubmit()
    //     }
    //   }
    //   else {
    //     this.onSubmit()
    //   }
    // },
    // async dataExist() {
    //   this.loading = true
    //   let { data } = await this.$http
    //     .post(this.$app.route('admin.hubungikami.exist', { nrk: this.model.nrk }))
    //     .catch(error => {
    //       return { data: { status: false } }
    //     })
    //   this.loading = false

    //   if (data.status) {
    //     this.$app.alert.warning(
    //       'User dengan NRK tersebut sudah didaftarkan! Kontak baru tersebut tidak bisa ditambahkan.'
    //     )
    //     return true
    //   }

    //   return false
    // }
  }
}
</script>
