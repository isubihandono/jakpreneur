<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col>
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Create Video Pemasaran' : 'Edit Video Pemasaran' }}</h3>
            <b-form-group
              label="Youtube Watch ID "
              label-for="watch_id"
              horizontal
              :label-cols="2"
              :feedback="feedback('watch_id')"
            >
              <b-form-input
                id="watch_id"
                name="watch_id"
                required
                v-model="model.watch_id"
                :state="state('watch_id')"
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
                  :to="{name: 'video_pemasaran'}"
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
  name: 'VideoPemasaranForm',
  mixins: [form],
  data() {
    return {
      loadingVideoPemasaran: false,
      daftarVideoPemasaran: [],
      modelName: 'video_pemasaran',
      resourceRoute: 'video-pemasaran',
      listPath: '/video-pemasaran',
      model: {
        watch_id: null,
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

  }
}
</script>

