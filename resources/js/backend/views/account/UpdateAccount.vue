<template>
  <div class="modal-acc-upd p-2">
    <h4>{{ title }}</h4>
    <div class="sub-head">
      <small>{{ subtitle }}</small>
    </div>
    <b-form-group
      id="fg-email"
      label="Email"
      label-for="email"
      v-if="type == 'email'"
      data-vv-scope="email"
    >
      <b-form-input
        id="email"
        type="email"
        v-model="model.email"
        v-validate="'required|email|emailIsExist'"
        name="email"
        data-vv-name="email"
        data-vv-as="Email"
        data-vv-delay="850"
        :class="{'is-invalid': errors.has('email')}"
        :disabled="loading"
        required
      ></b-form-input>
      <div
        v-show="errors.has('email')"
        class="invalid-feedback"
        v-cloak
      >{{ errors.first('email') }}</div>
    </b-form-group>
    <b-form-group
      id="fg-ponsel"
      label="Ponsel"
      label-for="ponsel"
      v-if="type == 'ponsel'"
    >
      <b-form-input
        id="ponsel"
        v-model="model.ponsel"
        v-mask="'##############'"
        :disabled="loading"
        autocomplete="off"
        required
      ></b-form-input>
    </b-form-group>
    <b-form-group
      id="fg-pendidikan"
      label="Pendidikan"
      label-for="pendidikan"
      v-if="type == 'pendidikan'"
    >
      <ve-loading
        :active="loadingRef"
        :is-full-screen="false"
        spinner="spinner"
        color="#f46a46"
        size="32"
      ></ve-loading>
      <b-form-select
        v-model="model.pendidikan"
        :options="dataPendidikan"
        value-field="id"
        text-field="nama"
        :disabled="loading"
      >
      </b-form-select>
    </b-form-group>
    <b-form-group
      id="fg-npwp"
      label="NPWP"
      label-for="npwp"
      v-if="type == 'npwp'"
    >
      <b-form-input
        id="npwp"
        v-model="model.npwp"
        v-mask="'##.###.###.#-###.###'"
        :disabled="loading"
        autocomplete="off"
        required
      ></b-form-input>
    </b-form-group>
    <div class="row mt-3 footer-upd-acc">
      <b-col lg="6" md="6" class="group-cancel">
        <b-button
          variant="light"
          size="md"
          block
          class="btn-cancel mt-1 pl-6 pr-6"
          @click="closeModal()"
        >Batal</b-button>
      </b-col>
      <b-col lg="6" md="6" class="group-save">
        <b-button
          @click="updateAccount"
          :variant="`${!loading ? 'success' : 'secondary'}`"
          size="md"
          block
          :class="`mt-1 pl-6 pr-6`"
          :disabled="loading"
        >
          Simpan
        </b-button>
      </b-col>
    </div>
  </div>
</template>

<script>
import { Validator } from 'vee-validate'

export default {
  name: 'UpdateAccount',
  props: {
    type: {
      type: String,
      default: 'email'
    },
    model: {
      type: Object,
      default: () => {}
    },
  },
  data() {
    return {
      loadingRef: false,
      loading: false,
      editEducation: false,
      selectedPendidikan: null,
      dataPendidikan: [],
      header: {
        email: {
          title: 'Ubah Email',
          sub: 'Apakah anda yakin ingin mengubah alamat email?'
        },
        ponsel: {
          title: 'Ubah Ponsel',
          sub: 'Apakah anda yakin ingin mengubah ponsel?'
        },
        pendidikan: {
          title: 'Ubah Pendidikan',
          sub: 'Apakah anda yakin ingin mengubah pendidikan?'
        },
        npwp: {
          title: 'Ubah NPWP',
          sub: 'Apakah anda yakin ingin mengubah NPWP?'
        },
      },
      tempValue: null,
    }
  },
  computed: {
    title() {
      if(this.type) return this.header[this.type].title
      return 'Ubah'
    },
    subtitle() {
      if(this.type) return this.header[this.type].sub
      return 'Apakah anda yakin?'
    },
  },
  created() {
    this.setValidation()
    this.fetchData()
  },
  mounted() {
    this.$root.$on('bv::modal::hide', (bvEvent, modalId) => {
      this.model[this.type] = this.tempValue
    })
  },
  methods: {
    setValidation() {
      if(this.type == 'email1') {
        const isEmailExist = value => {
          //call api check email if exist
          return this.$http
            .post(this.$app.route('api.account.validate-email'), {
              email: value
            })
            .then(response => {
              return response.data
            })
        }

        Validator.localize('id')
        this.$validator.extend(
          'emailIsExist',
          {
            validate: isEmailExist,
            getMessage: (field, params, data) =>
              (data && data.message) || 'Something went wrong on validation'
          },
          {
            immediate: false
          }
        )
      }
    },
    closeModal() {
      this.model[this.type] = this.tempValue
      this.$root.$emit('bv::hide::modal', 'edit-bio')
    },
    fetchData() {
      this.tempValue = this.model[this.type]
      if(this.type == 'pendidikan') this.getGeneralReferensi()
    },
    async getGeneralReferensi() {
      this.loadingRef = true
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.general.search`, 5)
        )

        this.dataPendidikan = data.items
        this.dataPendidikan.unshift({'id': null,'nama': 'Pilih Pendidikan'})

        let filtered = _.filter(data.items, { 'nama': this.model.pendidikan }).pop()
        this.model[this.type] = filtered ? filtered.id : null

        this.loadingRef = false
      } catch (error) {
        this.loadingRef = false
        this.$app.error(error)
      }
    },
    async updateAccount() {
      let isValid = await this.$validator.validateAll('email')
      if(!isValid) return false
      this.loading = true
      if(this.type=='pendidikan') {
        let filtered = _.filter(this.dataPendidikan, { 'id': this.model[this.type] }).pop()
        this.model[this.type] = filtered.nama
      }
      this.$emit('save-bio', this.model)
    }
  }
}
</script>

<style lang="scss">
.footer-upd-acc {
  @include for-size(phone-only) {
    flex-direction: column-reverse;
    .group-cancel {
      margin-top: .3rem;
    }
  }
}
</style>
