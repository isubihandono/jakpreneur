<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Tambah Ceklis Dokumen Pelatihan' : 'Edit Ceklis Dokumen Pelatihan' }}</h3>
            <b-form-group
              label="Nama Ceklis"
              label-for="nama"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-form-input
                id="nama"
                name="nama"
                required
                v-model="model.nama"
                :state="state('nama')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Keterangan"
              label-for="keterangan"
              horizontal
              :label-cols="3"
              :feedback="feedback('keterangan')"
            >
              <b-form-textarea
                id="keterangan"
                name="keterangan"
                v-model="model.keterangan"
                :state="state('keterangan')"
                :rows="5"
                :max-rows="15"
              ></b-form-textarea>
            </b-form-group>
            <b-row>
              <b-col xl="12">
                <b-card>
                  <template slot="header">
                    <h3 class="card-title">Daftar Ceklis Dokumen</h3>
                    <div class="card-options" v-if="this.$app.user.can('Manage Referensi SKPD')">
                      <b-button
                        variant="success"
                        class="btn-pill mr-1 text-uppercase shadow"
                        size="sm"
                        v-b-tooltip.hover
                        title="Tambah Ceklis Dokumen"
                        @click.stop="onAdd()"
                      >
                        <i class="fe fe-plus-circle"></i> Tambah
                      </b-button>
                    </div>
                  </template>
                  <b-table bordered :fields="ceklisFields" :items="model.ceklis">
                    <template slot="nama_dokumen" slot-scope="row">
                      <b-form-input v-if="row.item.edit" required v-model="row.item.nama_dokumen"></b-form-input>
                      <span v-else>{{ row.value }}</span>
                    </template>
                    <template slot="keterangan" slot-scope="row">
                      <b-form-input v-if="row.item.edit" v-model="row.item.keterangan"></b-form-input>
                      <span v-else>{{ row.value }}</span>
                    </template>
                    <template slot="wajib" slot-scope="row">
                      <c-switch :checked="row.value" @change="row.item.wajib=$event"></c-switch>
                    </template>
                    <template slot="actions" slot-scope="row">
                      <b-button
                        v-if="row.item.edit"
                        size="sm"
                        variant="light"
                        @click.stop="onSave(row.item)"
                        v-b-tooltip.hover
                        title="Save"
                        class="btn-pill mr-1 text-uppercase shadow"
                      >
                        <i class="fe fe-check"></i> Simpan
                      </b-button>
                      <b-button
                        v-if="row.item.edit"
                        size="sm"
                        variant="light"
                        @click.stop="onCancel(row.item)"
                        v-b-tooltip.hover
                        title="Cancel"
                        class="btn-pill mr-1 text-uppercase shadow"
                      >
                        <i class="fe fe-x"></i> Batal
                      </b-button>
                      <b-button
                        v-if="!row.item.edit"
                        size="sm"
                        variant="light"
                        @click.stop="onEdit(row.item)"
                        v-b-tooltip.hover
                        :title="$t('buttons.edit')"
                        class="btn-pill mr-1 text-uppercase shadow"
                      >
                        <i class="fe fe-edit"></i> Edit
                      </b-button>
                      <b-button
                        v-if="!row.item.edit"
                        size="sm"
                        variant="light"
                        v-b-tooltip.hover
                        :title="$t('buttons.delete')"
                        @click.stop="onDelete(row.item)"
                        class="btn-pill mr-1 text-uppercase shadow"
                      >
                        <i class="fe fe-trash"></i> Hapus
                      </b-button>
                    </template>
                  </b-table>
                </b-card>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  to="/pelatihan-dokumen"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Referensi SKPD')"
                >{{ isNew ? 'Save' : 'Update' }}</b-button>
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
  name: 'PelatihanDokumenForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      modelName: 'pelatihan_dokumen',
      resourceRoute: 'pelatihan-dokumen',
      listPath: '/pelatihan-dokumen',
      ceklisFields: [
        { key: 'nama_dokumen', label: 'Nama Dokumen' },
        { key: 'keterangan', label: 'Keterangan' },
        { key: 'wajib', label: 'Wajib Diisi', class: 'text-center' },
        { key: 'actions', label: '', class: 'nowrap' }
      ],
      ceklisEdited: [], //ceklis being edited so we can reset if needed
      model: {
        nama: null,
        keterangan: null,
        ceklis: []
      }
    }
  },
  async created() {
    let vm = this
    this.loading = true
    await this.fetchData()
    this.model.ceklis.map(item=>{
      vm.$set(item,'edit',false)
    })
    this.loading = false
  },
  methods: {
    onAdd() {
      let itm = {
        id: null,
        nama_dokumen: '',
        keterangan: '',
        wajib: true,
        slug_path: Math.random().toString(36).replace('0.', ''),
        edit: true
      }
      this.model.ceklis.push(itm)
    },
    onEdit(item) {
      this.ceklisEdited.push(Object.assign({},item))
      item.edit=true
    },
    onDelete(item) {
      this.model.ceklis.pop(item)
    },
    onSave(item) {
      // if (typeof item.nama == 'undefined') {
      //   this.$app.swal('Nama Dokumen harus diisi!')
      //   return
      // }
      item.edit=false
    },
    onCancel(item) {
      if (item.id === null && typeof item.nama == 'undefined') return this.model.ceklis.pop(item)
      let p = this.ceklisEdited.filter(a => {
        if (a.slug_path == item.slug_path) {
          item.nama = a.nama
          item.keterangan = a.keterangan
          item.wajib = a.wajib
          item.edit = false
          return true
        }
      })
      p.pop()
    }
  }
}
</script>
