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
            >{{ isNew ? 'Tambah Jenis Pelatihan' : 'Edit Jenis Pelatihan' }}</h3>
            <b-form-group label="Unit Penanggung Jawab" label-for="skpd" horizontal :label-cols="3">
              <v-select
                id="skpd"
                name="skpd"
                v-model="model.skpd"
                :options="skpds"
                label="nama"
                :multiple="false"
                :tags="true"
                @search-change="getSkpds"
              ></v-select>
            </b-form-group>
            <b-form-group
              label="Jenis Pelatihan"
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
              label="Petugas Validasi Berkas Pendaftaran Pelatihan"
              label-for="validator"
              horizontal
              :label-cols="3"
              :feedback="feedback('validator')"
            >
              <b-form-radio-group id="validator" v-model="model.validator" name="validator">
                <b-form-radio value="kasatpel"> Kasatpel</b-form-radio>
                <b-form-radio value="pendamping"> Pendamping</b-form-radio>
              </b-form-radio-group>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  to="/jenis-pelatihan"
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
  name: 'JenisPelatihanForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      skpds: [],
      modelName: 'jenis_pelatihan',
      resourceRoute: 'jenis-pelatihan',
      listPath: '/jenis-pelatihan',
      model: {
        id: null,
        skpd: null,
        nama: null,
        keterangan: null,
        validator: 'kasatpel'
      }
    }
  },
  async created() {
    this.loading = true
    await this.fetchData()
    this.loading = false
  },
  methods: {
    async getSkpds(search) {
      let { data } = await this.$http.get(
        this.$app.route('admin.skpd.search_all'),
        {
          params: {
            q: search
          }
        }
      )

      this.skpds = data.items
    }
  }
}
</script>
