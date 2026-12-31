<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <b-row class="justify-content-center">
      <b-col xl="4" lg="5">
        <b-card
          v-if="model"
          :title="model.nama"
          :img-src="model.photo"
          img-top
          v-cloak
        >
          <label class="custom-switch">
            <input
              type="checkbox"
              class="custom-switch-input"
              :checked="model.active"
              disabled
            />
            <span class="custom-switch-indicator"></span>
            <span class="custom-switch-description">{{
              model.active ? 'Aktif' : 'Non Aktif'
            }}</span>
          </label>
        </b-card>
      </b-col>
      <b-col xl="8" lg="7">
        <b-card>
          <!-- <PesertaKurasiNonJakpre
            v-if="model"
            :model="model"
            v-cloak
          ></PesertaKurasiNonJakpre> -->
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
// import PesertaKurasiNonJakpre from '../parts/PesertaKurasiNonJakpre'

export default {
  name: 'PesertaKurasiNonJakpreShow',
  // components: {
  //   PesertaKurasiNonJakpre
  // },
  props: {
    id: {
      type: String
    }
  },
  data() {
    return {
      loading: false,
      model: null
    }
  },
  async created() {
    this.loading = true
    let { data } = await this.$http.get(
      this.$app.route('admin.pesertakurasinonjakpre.show', { pesertakurasinonjakpre: this.id })
    )
    this.model = data
    this.loading = false
  }
}
</script>

<style></style>
