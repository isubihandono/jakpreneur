<template>
  <div>
    <ve-loading
      :active="loading || pending"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSave">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah Peserta Kurasi' : 'Edit Peserta Kurasi' }}
            </h3>
            <b-form-group
              label="Username"
              label-for="username"
              :label-cols="3"
              :feedback="feedback('username')"
            >
              <b-input-group>
                <b-form-input
                  id="username"
                  name="username"
                  required
                  placeholder="Username"
                  v-model="model.username"
                  :state="state('username')"
                ></b-form-input>
              </b-input-group>
            </b-form-group>
            <b-form-group
              label="Nama"
              label-for="nama"
              :label-cols="3"
              :feedback="feedback('nama')"
            >
              <b-form-input
                id="nama"
                name="nama"
                type="text"
                required
                placeholder="Nama"
                v-model="model.nama"
                :state="state('nama')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              :label="$t('validation.attributes.email')"
              label-for="email"
              :label-cols="3"
              :feedback="feedback('email')"
            >
              <b-form-input
                id="email"
                name="email"
                type="email"
                required
                :placeholder="$t('validation.attributes.email')"
                v-model="model.email"
                :state="state('email')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Ponsel"
              label-for="ponsel"
              :label-cols="3"
              :feedback="feedback('ponsel')"
            >
              <b-form-input
                id="ponsel"
                name="ponsel"
                placeholder="Nomor HP"
                v-model="model.ponsel"
                :state="state('ponsel')"
              ></b-form-input>
            </b-form-group>
            <b-row slot="footer">
              <b-col>
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="float-right"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button
                >
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Kurasi Non Jakpre')"
                >{{ isNew ? 'Save' : 'Update' }}</b-button
                >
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
  name: 'PesertaKurasiNonJakpreForm',
  mixins: [form],
  data() {
    return {
      loading: false,
      modelName: 'pesertakurasinonjakpre',
      resourceRoute: 'pesertakurasinonjakpre',
      listPath: '/pesertakurasinonjakpre',
      model: {
        username: null,
        nama: null,
        email: null,
        ponsel: null,
        alamat: null
      }
    }
  },
  async created() {
    this.fetchData()
  },
  methods: {
    async onSave() {
      let exist = await this.dataExist()
      if (!exist) {
        this.onSubmit()
      }
    },
    async dataExist() {
      this.loading = true
      let { data } = await this.$http
        .post(
          this.$app.route('admin.pesertakurasinonjakpre.exist', {
            username: this.model.username
          })
        )
        .catch(error => {
          return { data: { status: false } }
        })
      this.loading = false

      if (data.status) {
        this.$app.alert.warning(
          'Username tersebut sudah didaftarkan! peserta kurasi nonjakpre tersebut tidak bisa ditambahkan.'
        )
        return true
      }

      return false
    }
  }
}
</script>
