<template>
  <div v-if="model">

    <h2>PENGHARGAAN USAHA YANG DIMILIKI</h2>

    <b-form-group
      label="Penghargaan"
      label-for="penghargaan"
      :label-cols="colLabel"
      :feedback="feedback('penghargaan')"
    >
      <b-form-group
        label-for="hasPenghargaan"
        :label-cols="12"
        :feedback="feedback('hasPenghargaan')"
      >
        <b-form-checkbox
          v-model="hasPenghargaan"
          switch
          size="lg"
        >
          <span class="h5 text-primary">
            Apakah Anda mempunyai penghargaan?
          </span>
        </b-form-checkbox>
      </b-form-group>

      <div class="border pl-4 pr-4 pt-4 pb-0 rounded" v-if="hasPenghargaan">
        <b-row
          v-for="(penghargaan, index) in model.penghargaan"
          :key="index"
          class="mb-3"
        >
          <b-col cols="12" lg="12">
            <b-form-group
              label="Jenis Penghargaan"
              label-for="jenis"
              :feedback="feedback('jenis')"
              class="mb-1">
              <b-form-select v-model="penghargaan.jenis" value-field="id" text-field="nama" :options="dataJenisPenghargaan" class="mb-3">
              </b-form-select>
              <!-- <b-form-input
                id="jenis"
                name="jenis"
                type="text"
                v-model="penghargaan.jenis"
                :state="state('jenis')"
                autocomplete="off"></b-form-input> -->
            </b-form-group>
          </b-col>

          <b-col cols="12" lg="12">
            <b-form-group
              label="Nama Penghargaan"
              label-for="nama"
              :feedback="feedback('nama')"
              class="mb-1">
              <b-form-input
                id="nama"
                name="nama"
                type="text"
                v-model="penghargaan.nama"
                :state="state('nama')"
                autocomplete="off"></b-form-input>
            </b-form-group>
          </b-col>
          <b-col cols="12" lg="12">
            <b-form-group
              label="Pemberi Penghargaan"
              label-for="pemberi"
              :feedback="feedback('pemberi')"
              class="mb-1"
            >
              <template>
                <b-input-group class="mb-2">
                  <b-form-input
                    id="pemberi"
                    name="pemberi"
                    type="text"
                    v-model="penghargaan.pemberi"
                    :state="state('pemberi')"
                    autocomplete="off"
                  ></b-form-input>
                </b-input-group>
              </template>
            </b-form-group>
          </b-col>
          <b-col cols="12" lg="12">
            <b-form-group
              label="Taggal Penghargaan"
              label-for="tanggal"
              :feedback="feedback('tanggal')"
              class="mb-1">
              <b-form-input
                id="tanggal"
                name="tanggal"
                type="date"
                required
                v-model="penghargaan.tanggal"
                :state="state('tanggal')"
                autocomplete="off"></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="12" lg="12">
            <b-form-group
              label="Upload Dokumen Penghargaan"
              label-for="dokumen"
            >
              <b-form-file
                id="dokumen"
                name="dokumen"
                ref="uploadKtpInput"
                accept="application/pdf, image/jpeg, image/png, image/gif"
                placeholder="Foto atau File PDF"
                v-model="penghargaan.dokumen"
                v-validate="'required|size:1024'"
                data-vv-name="dokumen"
                data-vv-as="Dokumen"
                required
                :class="{'is-invalid': errors.has('dokumen')}"
              ></b-form-file>
              <div
                v-show="errors.has('dokumen')"
                class="error-feedback"
                v-cloak
              >{{ errors.first('dokumen') }}</div>
            </b-form-group>
          </b-col>
          <b-col v-if="lebihDariSatu" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeWebsite(penghargaan)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge
          pill
          variant="success"
          size="md"
          @click="addWebsite"
          class="btn-add-market mt-2"
        >
          <i class="fe fe-plus"></i> Tambah Penghargaan
        </b-badge>

      </div>
    </b-form-group>

  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormPenghargaan',
  mixins: [form],
  inject: ["getParentValidator"],
  props: {
    peserta: {
      type: String,
      default: null
    },
    id: {
      type: String,
      default: null
    },
    colLabel: {
      type: [Number, String],
      default: 3
    },
    model: {
      type: Object,
      default: () => {}
    },
    profilPeserta: {
      type: Object,
      default: () => {}
    },
  },
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      loadingReference: false,
      hasPenghargaan: false,
      dataJenisPenghargaan: [
        { id: 'Penghargaan Pemerintah', nama: 'Penghargaan Pemerintah' },
        { id: 'Penghargaan Non Pemerintah', nama: 'Penghargaan Non Pemerintah' },
        { id: 'Penghargaan Internasional', nama: 'Penghargaan Internasional' },
      ],
    }
  },
  computed: {
    lebihDariSatu() {
      if (this.model.penghargaan.length > 1) return true
      return false
    },
  },
  watch: {

  },
  async created() {
    if (this.model.penghargaan.length == 0) {
      this.model.penghargaan = [{
          jenis: null,
          pemberi: null,
          nama: null,
          tanggal: null,
          dokumen:null,
        }]
    }
  },
  methods: {
    removeWebsite(item) {
      let index = this.model.penghargaan.indexOf(item)
      this.model.penghargaan.splice(index, 1)
    },
    addWebsite() {
      this.model.penghargaan.push({
          jenis: null,
          pemberi: null,
          nama: null,
          tanggal: null,
          dokumen:null,
        })
    },
  }
}
</script>

<style>

</style>
