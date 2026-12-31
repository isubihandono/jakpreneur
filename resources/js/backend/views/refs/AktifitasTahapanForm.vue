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
            >{{ isNew ? 'Tambah Aktifitas Tahapan' : 'Edit Aktifitas Tahapan' }}</h3>
            <b-form-group
              label="Tahapan"
              label-for="tahapan"
              horizontal
              :label-cols="3"
              :feedback="feedback('tahapan')"
            >
              <b-form-select
                v-model="model.tahapan_id"
                :options="tahapans"
                @change="selectTahapan($event)"
                class="mb-3"
                required
              >
                <template slot="first">
                  <option :value="null" disabled>-- Pilih Tahapan PKT --</option>
                </template>
              </b-form-select>
            </b-form-group>
            <b-form-group
              label="Urutan"
              label-for="urutan"
              horizontal
              :label-cols="3"
              :feedback="feedback('urutan')"
            >
              <b-row>
                <b-col sm="3">
                  <b-form-input
                    id="urutan"
                    name="urutan"
                    type="number"
                    required
                    v-model="model.urutan"
                    :state="state('urutan')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Nama Aktifitas"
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
            <div class="form-group">
              <b-row>
                <label class="col-sm-3 col-form-label">Kelompok Sasaran</label>
                <b-col sm="9">
                  <b-form-checkbox-group stacked v-model="model.kelompok" name="kelompok[]">
                    <b-form-checkbox
                      v-for="item in kelompoks"
                      :key="item.id"
                      v-b-tooltip.left
                      :title="item.keterangan"
                      :value="item.id"
                    >{{ item.nama }}</b-form-checkbox>
                  </b-form-checkbox-group>
                </b-col>
              </b-row>
            </div>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  to="/aktifitas-tahapan"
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
  name: 'AktifitasTahapanForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      kelompoks: [],
      tahapans: [],
      modelName: 'aktifitas_tahapan',
      resourceRoute: 'aktifitas-tahapan',
      listPath: '/aktifitas-tahapan',
      model: {
        id: null,
        urutan: null,
        nama: null,
        keterangan: null,
        tahapan_id: null,
        kelompok: []
      }
    }
  },
  async created() {
    this.loading = true
    await this.fetchData()

    let { data } = await this.$http.get(this.$app.route(`admin.tahapan.all`))
    this.tahapans = data.map(item => {
      return { text: item.nama, value: item.id }
    })

    if (this.isNew) {
      let urutan = await this.$http.get(this.$app.route(`admin.aktifitas-tahapan.next_urutan`))
      this.model.urutan = urutan.data
    }else{
      this.selectTahapan(this.model.tahapan_id)
    }

    this.loading = false
  },
  methods: {
    onModelChanged() {
      // if (this.model.tahapans) {
      //   this.model.tahapans = this.model.tahapans.map(item => {
      //     return item.nama
      //   })
      // }
    },
    async selectTahapan(e) {
      this.loading = true
      let { data } = await this.$http.post(
        this.$app.route(`admin.kelompok-sasaran.by_tahapan`),
        { tahapan: e }
      )
      this.kelompoks = data
      this.loading = false
    }
  }
}
</script>
