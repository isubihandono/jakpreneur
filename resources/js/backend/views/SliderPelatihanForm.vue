<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col>
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Create Slide Pelatihan' : 'Edit Slide Pelatihan' }}</h3>
            <b-form-group
              label="Link/Url Info"
              label-for="url"
              horizontal
              :label-cols="2"
              :feedback="feedback('url')"
            >
              <b-form-input
                id="url"
                name="url"
                v-model="model.url"
                :state="state('url')"
              ></b-form-input>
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
              label="Kategori"
              label-for="id_cms_pelatihan"
              horizontal
              :label-cols="2"
              :feedback="feedback('id_cms_pelatihan')"
            >
              <b-form-input
                id="id_cms_pelatihan"
                name="id_cms_pelatihan"
                :placeholder="$t('validation.attributes.title')"
                v-model="model.id_cms_pelatihan"
                :state="state('id_cms_pelatihan')"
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
              label="Pelatihan Image"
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
                  <h6>Ukuran gambar: 1440 x 600 pixel</h6>
                  <b-form-file
                    id="slide_image"
                    name="slide_image"
                    ref="slideImageInput"
                    :placeholder="$t('labels.no_file_chosen')"
                    v-model="model.slide_image"
                    :state="state('slide_image')"
                    v-b-tooltip.hover
                    :required="!model.has_slide_image"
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
            <b-form-group
              label="Image Mobile Version"
              label-for="slide_image_mobile"
              horizontal
              :label-cols="2"
              :feedback="feedback('slide_image_mobile')"
            >
              <div class="media">
                <img
                  class="mr-2"
                  v-if="model.thumbnail_image_mobile_path"
                  :src="model.thumbnail_image_mobile_path"
                  height="250px"
                  alt
                  style="max-width: 300px;"
                />
                <div class="media-body">
                  <h6>Ukuran gambar: 600 x 995</h6>
                  <b-form-file
                    id="slide_image_mobile"
                    name="slide_image_mobile"
                    ref="slideImageMobileInput"
                    :placeholder="$t('labels.no_file_chosen')"
                    v-model="model.slide_image_mobile"
                    :state="state('slide_image_mobile')"
                    v-b-tooltip.hover
                    :required="!model.has_slide_image_mobile"
                   
                  ></b-form-file>
                  <a
                    href="#"
                    class="d-block mt-1"
                    v-if="model.has_slide_image_mobile || model.slide_image_mobile"
                    @click.prevent="deleteSlideImageMobile"
                  >
                    {{ $t('labels.delete_image') }}
                  </a>
                </div>
              </div>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{name: 'slides_pelatihan'}"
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
  name: 'SliderPelatihanForm',
  mixins: [form],
  data() {
    return {
      loadingPelatihan: false,
      daftarPelatihan: [],
      modelName: 'slide_pelatihan',
      resourceRoute: 'slide-pelatihan',
      listPath: '/slides-pelatihan',
      model: {
        url: null,
        title: '',
        id_cms_pelatihan: null,
        description: null,
        slide_image: null,
        slide_image_mobile: null,
        thumbnail_image_path: null,
        thumbnail_image_mobile_path: null,
        active: true,
        has_slide_image: false,
        has_slide_image_mobile: false,
      },
    }
  },
  methods: {
    deleteSlideImage() {
      this.$refs.slideImageInput.reset()
      this.$refs.slideImageMobileInput.reset()
      this.model.thumbnail_image_path = null
      this.model.thumbnail_image_mobile_path = null
      this.model.has_slide_image = false
      this.model.has_slide_image_mobile = false
    },

  }
}
</script>

