<template>
  <div>
    <ve-loading :active="pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="8">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah User' : 'Edit User' }}</h3>

            <b-form-group
              :label="$t('validation.attributes.name')"
              label-for="name"
              horizontal
              :label-cols="3"
              :feedback="feedback('name')"
            >
              <b-form-input
                id="name"
                name="name"
                readonly
                required
                :placeholder="$t('validation.attributes.name')"
                v-model="model.name"
                :state="state('name')"
              ></b-form-input>
            </b-form-group>

            <b-form-group
              label="Username"
              label-for="username"
              horizontal
              :label-cols="3"
              :feedback="feedback('username')"
            >
              <p class="border rounded p-2">
                {{ model.username }}
              </p>
            </b-form-group>

            <b-form-group
              :label="$t('validation.attributes.email')"
              label-for="email"
              horizontal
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

            <!-- <div class="form-group">
              <b-row>
                <b-col lg="9" offset-lg="3">
                  <c-switch
                    name="active"
                    v-model="model.active"
                    :description="$t('validation.attributes.active')"
                  ></c-switch>
                </b-col>
              </b-row>
            </div> -->

            <b-form-group
              :label="$t('validation.attributes.password')"
              label-for="password"
              horizontal
              :label-cols="3"
              :feedback="feedback('password')"
              v-if="!this.$app.user.is_admin_skpd"
            >
              <b-form-input
                id="password"
                name="password"
                type="password"
                :placeholder="$t('validation.attributes.password')"
                v-model="model.password"
                :state="state('password')"
              ></b-form-input>
            </b-form-group>

            <b-form-group
              :label="$t('validation.attributes.password_confirmation')"
              label-for="password_confirmation"
              horizontal
              :label-cols="3"
              :feedback="feedback('password_confirmation')"
              v-if="!this.$app.user.is_admin_skpd"
            >
              <b-form-input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                :placeholder="$t('validation.attributes.password_confirmation')"
                v-model="model.password_confirmation"
                :state="state('password_confirmation')"
              ></b-form-input>
            </b-form-group>

            <b-form-group
              label="Reset Password"
              horizontal
              :label-cols="3"
              :feedback="feedback('password')"
              v-if="this.$app.user.is_admin_skpd && !isNew"
            >
              <b-button
                type="button"
                variant="warning"
                size="sm"
                @click="onResetPassword()"
                :disabled="pending"
              ><i class="fe fe-refresh-cw"></i> Reset</b-button>
            </b-form-group>

            <b-form-group
              v-if="!this.$app.user.is_admin_skpd"
              :label="$t('validation.attributes.roles')"
              label-for="roles"
              horizontal
              :label-cols="3"
            >
              <b-form-checkbox-group stacked v-model="model.roles" name="roles[]">
                <b-form-checkbox
                  v-for="role in roles"
                  :key="role.id"
                  v-b-tooltip.left
                  :title="role.description"
                  :value="role.id"
                >{{ role.display_name }}</b-form-checkbox>
              </b-form-checkbox-group>
            </b-form-group>

            <b-row slot="footer">
              <b-col>
                <div>
                  <b-button @click.stop="$router.go(-1)" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>

                <!-- <div v-if="this.$app.user.can('Manage User')">
                  <b-button to="/users" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
                </div>
                <div v-if="this.$app.user.can('Manage Peserta SKPD')">
                  <b-button to="/peserta" exact class="float-right" variant="danger" size="sm">{{ $t('buttons.back') }}</b-button> -->

                </div>
              </b-col>
              <b-col>
                <b-button
                  type="submit"
                  variant="success"
                  size="sm"
                  class="float-left"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage User') || this.$app.user.can('Manage Peserta SKPD') || (this.$app.user.roles[0].name=='admin')"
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
import axios from 'axios'
import form from '../mixins/form'

export default {
  name: 'UserForm',
  mixins: [form],
  data() {
    return {
      roles: [],
      modelName: 'user',
      loading: false,
      resourceRoute: 'users',
      listPath: '/users',
      model: {
        name: null,
        username: null,
        email: null,
        active: true,
        password: null,
        confirm_password: null,
        roles: []
      }
    }
  },
  async created() {
    this.fetchData()
    let { data } = await axios.get(this.$app.route(`admin.users.get_roles`))
    this.roles = data
  },
  methods: {
    async onSubmit() {
        this.loading = true
        let router = this.$router
        let action = this.isNew
          ? this.$app.route('admin.users.store')
          : this.$app.route('admin.users.update',{
            [this.modelName]: this.id
          })
        let formData = this.$app.objectToFormData(this.model)

        if (!this.isNew) {
          formData.append('_method', 'PATCH')
        }

        try {
          let { data } = await this.$http.post(action, formData)

          this.$app.noty[data.status](data.message)

          this.loading = false
          router.go(-1)

        } catch (error) {
          if (error.response.status === 422) {
            this.validation = error.response.data
            this.loading = false
            return
          }

          if (error.response.status === 419) {
            this.$app.error('auth session has expire, refreshing the page...')
            windows.location.href = '/login'
            this.loading = false
            return
          }
          this.loading = false
          this.$app.error(error)
        }
      },
    onModelChanged() {
      if (this.model.roles) {
        this.model.roles = this.model.roles.map(item => {
          return item.id
        })
      }
    },
    async onResetPassword(){
      let ask = await this.$app.swal({
        title:'Apakah anda yakin?',
        text:'Password anda akan di reset menjadi : 123456',
        type: 'question',
        showCancelButton: true,
        cancelButtonText: 'Tidak',
        cancelButtonColor: '#cd201f',
        confirmButtonText: 'Ya.'
      })

      if (ask.value) {
        try {
          this.loading = true
          let { data } = await this.$http.post(
            this.$app.route('admin.users.reset-password'), { nrk: this.model.username }
          )
          this.loading = false
          this.$app.noty.success(
            'Reset password berhasil!.'
          )
        } catch (e) {
          this.$app.error(e)
        }
      }
    }
  }
}
</script>
