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
            >{{ isNew ? 'Tambah Pertanyaan' : 'Edit Pertanyaan' }}</h3>
            <b-form-group
              label="Pertanyaan"
              label-for="pertanyaan"
              horizontal
              :label-cols="3"
              :feedback="feedback('pertanyaan')"
            >
              <b-form-input
                id="pertanyaan"
                name="pertanyaan"
                required
                v-model="model.pertanyaan"
                :state="state('pertanyaan')"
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
            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{name: 'penilaian_pertanyaan_list'}"
                  exact
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-right"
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
  name: 'PenilaianPertanyaanForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      modelName: 'pertanyaan',
      resourceRoute: 'penilaian-pertanyaan',
      listPath: { name: 'penilaian_pertanyaan_list' },
      model: {
        id: null,
        slug_path: null,
        pertanyaan: null,
        keterangan: null,
        urutan: null,
        active: true
      }
    }
  },
  async created() {
    this.loading = true
    await this.fetchData()
    this.loading = false
  }
  // methods: {

  // }
}
</script>
