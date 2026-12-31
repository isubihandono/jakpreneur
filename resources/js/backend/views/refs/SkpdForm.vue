<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah SKPD' : 'Edit SKPD' }}</h3>
            <b-form-group
              label="Kode"
              label-for="kode"
              :label-cols="3"
              :feedback="feedback('kode')"
            >
              <b-row>
                <b-col md="3">
                  <b-form-input
                    id="kode"
                    name="kode"
                    readonly
                    placeholder=""
                    v-model="model.kode"
                    :state="state('kode')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Nama SKPD/Unit Organisasi"
              label-for="nama"
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama"
                    name="nama"
                    readonly
                    placeholder=""
                    v-model="model.nama"
                    :state="state('nama')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Akronim"
              label-for="akronim"
              :label-cols="3"
              :feedback="feedback('akronim')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="akronim"
                    name="akronim"
                    placeholder=""
                    v-model="model.akronim"
                    :state="state('akronim')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Alamat Kantor"
              label-for="alamat"
              :label-cols="3"
              :feedback="feedback('alamat')"
            >
              <b-form-input
                id="alamat"
                name="alamat"
                v-model="model.alamat"
                :state="state('alamat')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Nama Kepala"
              label-for="kepala_nama"
              :label-cols="3"
              :feedback="feedback('kepala_nama')"
            >
              <b-form-input
                id="kepala_nama"
                name="kepala_nama"
                v-model="model.kepala_nama"
                :state="state('kepala_nama')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="NIP Kepala"
              label-for="kepala_nip"
              :label-cols="3"
              :feedback="feedback('kepala_nip')"
            >
              <b-form-input
                id="kepala_nip"
                name="kepala_nip"
                v-model="model.kepala_nip"
                :state="state('kepala_nip')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Deskripsi SKPD"
              label-for="description"
              :label-cols="3"
              :feedback="feedback('description')"
            >
              <p-richtexteditor
                name="description"
                v-model="model.description"
              ></p-richtexteditor>
            </b-form-group>
            <b-form-group
              label="Program yang dijalankan"
              label-for="program"
              :label-cols="3"
              :feedback="feedback('program')"
            >
              <p-richtexteditor
                name="program"
                v-model="model.program"
              ></p-richtexteditor>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button :to="{name: 'skpd'}" exact variant="danger" size="sm">Cancel</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Referensi')"
                >Save</b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'

export default {
  name: 'SkpdForm',
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'skpd',
      resourceRoute: 'skpd',
      listPath: '/skpd',
      model: {
        kode: null,
        nama: null,
        akronim: null,
        alamat: null,
        kepala_nama: null,
        kepala_nip:null,
        description:null,
        program:null
      }
    }
  },
  async created() {
    this.fetchData()
  }
}
</script>
