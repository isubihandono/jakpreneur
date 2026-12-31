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
            >{{ isNew ? 'Tambah Jenis Dokumen' : 'Edit Jenis Dokumen' }}</h3>
            <b-form-group
              label="Jenis Dokumen"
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
            <b-form-group
              label="Extensi/Jenis File yang boleh diupload"
              label-for="extension"
              horizontal
              :label-cols="3"
              :feedback="feedback('extension')"
            >
              <b-form-input
                id="extension"
                name="extension"
                required
                v-model="model.extension"
                :state="state('extension')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Maximum Ukuran File"
              label-for="max_size"
              horizontal
              :label-cols="3"
              :feedback="feedback('max_size')"
            >
              <b-form-input
                id="max_size"
                name="max_size"
                type="number"
                required
                v-model="model.max_size"
                :state="state('max_size')"
              ></b-form-input>
              {{ model.max_size | formatSize }}
              <p class="form-text text-muted">
                Ukuran dalam byte (1 KB = 1024 Byte)
              </p>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$router.go(-1)"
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
                  v-if="isNew || this.$app.user.can('Manage Referensi')"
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
  name: 'JenisPelatihanForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      modelName: 'jenis_dok',
      resourceRoute: 'jenis-dok',
      listPath: '/jenis-dok',
      model: {
        id: null,
        nama: null,
        keterangan: null,
        extension: 'pdf,jpg,png', //extesion file allowed
        max_size: 1024 * 1024 * 10, // default is 10MB in kilo byte
        multiple: false, //true/false or number maximum files to upload
        active: true
      }
    }
  }
}
</script>
