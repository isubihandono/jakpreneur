<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form @submit.prevent="onSubmit(slug)">
      <b-row>
        <b-col xl="12" class="mr-auto">
          <b-card>
            <h3 class="card-title">Total Pertemuan pelatihan WUIB</h3>
            <b-form-group
              label="Total Hari"
              label-for="total_hari"
              :label-cols="3"
            >
              <b-form-input
                id="total_hari"
                name="total_hari"
                v-model="model.total_hari"
                v-validate="'required'"
                data-vv-name="total_hari"
                data-vv-as="Total Hari"
                data-vv-delay="600"
                required
                :class="{ 'is-invalid': errors.has('total_hari') }"
                autocomplete="off"
                type="number"
              >
              </b-form-input>
              <invalid-feedback
                :error="errors.first('total_hari')"
              ></invalid-feedback>
            </b-form-group>
            <!-- <b-form-group
              label="Hari Masuk"
              label-for="hari_masuk"
              :label-cols="3"
            >
              <b-form-input
                id="hari_masuk"
                name="hari_masuk"
                v-model="model.hari_masuk"
                v-validate="'required'"
                data-vv-name="hari_masuk"
                data-vv-as="Hari Masuk"
                data-vv-delay="600"
                required
                :class="{ 'is-invalid': errors.has('hari_masuk') }"
                autocomplete="off"
              >
              </b-form-input>
              <invalid-feedback
                :error="errors.first('hari_masuk')"
              ></invalid-feedback>
            </b-form-group> -->
          </b-card>
        </b-col>
      </b-row>
      <b-row slot="footer">
        <b-col md class="text-center">
          <!-- <b-button
            @click="closeModal()"
            exact
            variant="danger"
            class="mr-1"
            size="sm"
            >{{ $t('buttons.back') }}</b-button
          > -->
          <b-button
            type="submit"
            variant="success"
            size="sm"
            :disabled="loading"
          >Simpan</b-button
          >
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../../mixins/form'
export default {
  name: 'ModalAbsensiPeserta',
  mixins: [form],
  props: {
    slug: {
      type: String,
      default: null,
    },
  },
  data() {
    return {
      loading: false,
      model: {
        total_hari: null,
        // hari_masuk: null,
      },
    }
  },
  methods: {
    async onSubmit(data) {
      let vm = this
      let valid = await vm.$validator.validate()

      if (!valid) return false

      this.loading = true
      let slugPath = data
      let router = vm.$router
      let action = this.$app.route(
        'admin.pelatihan-wuib.store-absensi-peserta',
        {
          slug_path: slugPath,
        }
      )
      let formData = vm.$app.objectToFormData(this.model)
      try {
        let { data } = await this.$http.post(action, formData)
        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
          router.go(0)
        } else {
          router.go(0)
        }
      } catch (e) {
        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }
        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }
        this.$app.error(e)
      }
    },
  },
}
</script>

<style>
</style>
