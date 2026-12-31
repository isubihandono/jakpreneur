<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col>
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Create Slide Peserta' : 'Edit Slide Peserta' }}</h3>
            <b-form-group
              label="Peserta "
              label-for="peserta"
              horizontal
              :label-cols="2"
              :feedback="feedback('peserta')"
            >
              <b-input class="hide-me" :required="!model.peserta"></b-input>
              <v-select2
                id="peserta"
                label="nik"
                required
                v-model="model.peserta"
                :searchable="true"
                :filterable="false"
                :options="daftarPeserta"
                @search="onSearchPeserta"
                @search:focus="startSearchPeserta"
              >
                <template slot="spinner">
                  <ve-loading :active="loadingPeserta" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="no-options">Pilih/Cari Peserta</template>
                <template slot="option" slot-scope="option">
                  <div v-if="typeof option.nik !== 'undefined'" class="card">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        alt="User Photo"
                      />
                      <div class="h5 mt-3 text-dark">{{ option.nama }} ({{ option.nik }})</div>
                      <div class="card-title text-dark">{{ option.alamat }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          class="progress-bar bg-info"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">{{ option.kelompok_sasaran }}</small>
                    </div>
                  </div>
                </template>
                <template slot="selected-option" slot-scope="option">
                  <div v-if="typeof option.nik !== 'undefined'" class="card mb-0">
                    <div class="card-body p-1">
                      <img
                        :src="option.photo"
                        class="img-avatar float-left border shadow m-2 text-dark"
                        alt="User Photo"
                      />
                      <div class="h4 mt-4 text-dark text-nowrap">{{ option.nama }} ({{ option.nik }})</div>
                      <div class="text-dark">{{ option.alamat }}</div>
                      <div class="card-title text-dark">{{ option.ponsel }}</div>
                      <div class="progress progress-xs my-3">
                        <div
                          class="progress-bar bg-info"
                          role="progressbar"
                          style="width: 100%"
                          aria-valuenow="100"
                          aria-valuemin="0"
                          aria-valuemax="100"
                        ></div>
                      </div>
                      <small class="text-muted">{{ option.kelompok_sasaran }}</small>
                    </div>
                  </div>
                </template>
              </v-select2>
            </b-form-group>
            <b-form-group
              :label="$t('validation.attributes.title')"
              label-for="title"
              horizontal
              :label-cols="2"
              :feedback="feedback('title')"
            >
              <b-form-input
                id="title"
                name="title"
                :placeholder="$t('validation.attributes.title')"
                v-model="model.title"
                :state="state('title')"
              ></b-form-input>
            </b-form-group>
            <b-form-group
              label="Description"
              label-for="description"
              horizontal
              :label-cols="2"
              :feedback="feedback('description')"
            >
              <b-form-textarea
                id="description"
                name="description"
                :rows="5"
                :placeholder="$t('validation.attributes.description')"
                v-model="model.description"
                :state="state('description')"
              ></b-form-textarea>
            </b-form-group>
            <b-form-group
              label="Active"
              label-for="active"
              horizontal
              :label-cols="2"
              :feedback="feedback('active')"
            >
              <c-switch
                name="active"
                v-model="model.active"
                :description="$t('validation.attributes.active')"
              ></c-switch>
            </b-form-group>
            <b-form-group
              :label="$t('validation.attributes.image')"
              label-for="slide_image"
              horizontal
              :label-cols="2"
              :feedback="feedback('slide_image')"
            >
              <div class="media">
                <img
                  class="mr-2"
                  v-if="model.thumbnail_image_path"
                  :src="model.thumbnail_image_path"
                  alt
                />
                <div class="media-body">
                  <h6>Ukuran gambar minimal: 1440 x 600 pixel</h6>
                  <b-form-file
                    id="slide_image"
                    name="slide_image"
                    ref="slideImageInput"
                    :placeholder="$t('labels.no_file_chosen')"
                    v-model="model.slide_image"
                    :state="state('slide_image')"
                    v-b-tooltip.hover
                    :required="!model.has_slide_image"
                    :title="$t('labels.descriptions.allowed_image_types')"
                  ></b-form-file>
                  <a
                    href="#"
                    class="d-block mt-1"
                    v-if="model.has_slide_image || model.slide_image"
                    @click.prevent="deleteSlideImage"
                  >{{ $t('labels.delete_image') }}</a>
                </div>
              </div>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{name: 'slides_peserta'}"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  class="float-left"
                  variant="success"
                  size="sm"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Content')"
                >Save</b-button>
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
import _ from 'lodash'

export default {
  name: 'SliderPesertaForm',
  mixins: [form],
  data() {
    return {
      loadingPeserta: false,
      daftarPeserta: [],
      modelName: 'slide_peserta',
      resourceRoute: 'slide-peserta',
      listPath: '/slides-peserta',
      model: {
        peserta: null,
        title: '',
        description: null,
        slide_image: null,
        thumbnail_image_path: null,
        active: true,
        has_slide_image: false
      },
    }
  },
  methods: {
    deleteSlideImage() {
      this.$refs.slideImageInput.reset()
      this.model.thumbnail_image_path = null
      this.model.has_slide_image = false
    },
    onSearchPeserta(search, loading) {
      loading(true)
      this.loadingPeserta = true
      this.searchPeserta(loading, search, this)
    },
    searchPeserta: _.debounce((loading, search, vm) => {
      vm.$http
        .get(
          vm.$app.route('admin.peserta.search', {
            search: search,
          })
        )
        .then(res => {
          return res.data.data
        })
        .then(data => {
          vm.daftarPeserta = data
        })
        .catch(error => {})
        .finally(() => {
          loading(false)
          vm.loadingPeserta = false
        })
    }, 850),
    startSearchPeserta() {
      this.onSearchPeserta('', () => {})
    }
  }
}
</script>
<style>
.hide-me {
  position: absolute;
  width: calc(100% - 1px);
  height: calc(100% - 1px);
  border: none;
  border-radius: 5px;
  background: none;
  left: 0%;
  bottom: 0;
  z-index: -1;
  opacity: 0;
}
</style>
