<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah Kontak' : 'Ubah Kontak' }}</h3>

            <b-form-group
              label="NRK"
              label-for="nrk"
              :label-cols="2"
              :feedback="feedback('nrk')"
            >
              <b-input-group>
                <b-form-input
                  id="nrk"
                  name="nrk"
                  required
                  placeholder="NRK"
                  v-model="model.nrk"
                  :state="state('nrk')"
                ></b-form-input>
                <b-input-group-append>
                  <b-button
                    v-show="model.nrk && model.nrk.length >= 6"
                    @click.stop="cekNrk"
                  >Cari Data</b-button>
                </b-input-group-append>
              </b-input-group>
            </b-form-group>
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
              label="SKPD"
              label-for="skpd"
              :label-cols="2"
              :feedback="feedback('skpd')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="skpd"
                    name="skpd"
                    required
                    placeholder=""
                    readonly
                    v-model="model.skpd"
                    :state="state('skpd')"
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
                    v-model="model.ponsel"
                    :state="state('ponsel')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-row slot="footer">
              <b-col md>
                <b-button to="/contact-us" exact class="float-right" variant="danger" size="sm">
                  Batal
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Content')"
                >
                  {{ isNew ? 'Simpan' : 'Ubah' }}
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
  name: 'ContactUsForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      permissions: [],
      modelName: 'contact',
      resourceRoute: 'contact',
      listPath: '/contact-us',
      model: {
        nrk: null,
        nama: null,
        ponsel: null,
        skpd: null,
      }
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
      this.loading = true

      if (!this.isNew) {
        try {
          let { data } = await this.$http.get(
            this.$app.route('admin.contact.show', {
              contact: this.id
            })
          )

          Object.keys(data).forEach(key => {
            this.$set(this.model, key, data[key])
          })

          this.model.skpd = data.skpd.nama
          this.model.kode_skpd = data.skpd.kode
        } catch (error) {
          this.loading = false
          this.$app.error(error)
        }
      }
      this.loading = false
    },
    async cekNrk(showProfil = true) {
      let vm = this
      this.loading = true
      let { data } = await this.$http
        .post(this.$app.route('admin.simpeg.cek', { nrk: this.model.nrk }))
        .catch(error => {
          vm.loading = false
          vm.$app.swal(
            'Cek NRK di Simpeg DKI Jakarta tidak bisa dilakukan.' + error.status
          )
        })

      vm.loading = false
      if (typeof data === 'undefined' || data.status === false) {
        vm.$app.noty.warning(
          'Tidak ditemukan pegawai dengan NRK tersebut di SIMPEG!'
        )
        return false
      }
      if (!showProfil) return true
      let item = data.data

      let profil = {
        nrk: item.NRK,
        nama: item.NAMA,
        alamat: item.ALAMAT,
        skpd: item.NALOKL,
        jabatan: item.NAJABL,
        eselon: item.NESELON,
        pangkat: item.NAPANG
      }
      vm.model.nama = item.NAMA
      vm.model.email = item.EMAIL
      vm.model.ponsel = item.NOHP
      vm.model.alamat = item.ALAMAT
      vm.model.skpd = item.NALOKL
      vm.model.kode_skpd = item.KODEUNIT_SIPKD
      vm.modelSimpeg = profil
      vm.showSimpeg = true
      return true
    },
    async onSave() {
      if (this.isNew) {
        let cek = await this.cekNrk(false) //cuman cek nrk tanpa tampil popup
        let exist = !cek ? true : await this.dataExist()
        if (cek && !exist) {
          this.onSubmit()
        }
      }
      else {
        this.onSubmit()
      }
    },
    async dataExist() {
      this.loading = true
      let { data } = await this.$http
        .post(this.$app.route('admin.contact.exist', { nrk: this.model.nrk }))
        .catch(error => {
          return { data: { status: false } }
        })
      this.loading = false

      if (data.status) {
        this.$app.alert.warning(
          'User dengan NRK tersebut sudah didaftarkan! Kontak baru tersebut tidak bisa ditambahkan.'
        )
        return true
      }

      return false
    }
  }
}
</script>
