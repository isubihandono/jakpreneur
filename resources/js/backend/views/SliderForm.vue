<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row>
        <b-col xl="8">
          <b-card>
            <h3
              class="card-title"
              slot="header"
            >{{ isNew ? 'Create Slide' : 'Edit Slide' }}</h3>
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
                required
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
                  alt=""
                >
                <div class="media-body">
                  <h6>Recommended image dimension: 1980px x 669px</h6>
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
                <b-button to="/slides" exact variant="danger" size="sm">{{ $t('buttons.back') }}</b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  class="float-right"
                  variant="success"
                  size="sm"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Content')"
                >
                  Save
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
        <b-col xl="4">
          <div role="tablist">
            <b-card no-body class="mb-0">
              <b-card-header header-tag="header" role="tab">
                <h5 class="card-title">
                  <a
                    href="#"
                    v-b-toggle.collapseOne
                  >Slide Links</a>
                </h5>
              </b-card-header>
              <b-collapse id="collapseOne" visible accordion="post-accordion" role="tabpanel">
                <b-card-body>
                  <b-list-group>
                    <b-list-group-item v-for="(link, index) in model.links" :key="index">
                      <a href="#" @click="editLink(link)">{{ link.title }}</a>
                      <a href="#" @click="removeLink(link)" class="float-right"><i class="fe fe-trash-2"></i></a>
                    </b-list-group-item>
                  </b-list-group>
                  <br>
                  <div class="form-group">
                    <b-row>
                      <label
                        class="col-lg-3 col-form-label"
                      >URL</label>
                      <b-col lg="9">
                        <b-input data-vv-scope="links" v-validate="{ required: true, url: { require_valid_protocol: false, require_host: false, require_valid_protocol: false }}" data-vv-name="url" v-model="linkSlide.url" :class="{'is-invalid': errors.has('links.url')}"></b-input>
                        <em v-show="errors.has('links.url')" id="url-error" class="error invalid-feedback">{{ errors.first('links.url') }}</em>                        
                      </b-col>
                    </b-row>
                  </div>
                  <div class="form-group">
                    <b-row>
                      <label class="col-lg-3 col-form-label">Label</label>
                      <b-col lg="9">
                        <b-input data-vv-scope="links" v-validate="'required'" data-vv-name="label" v-model="linkSlide.title" :class="{'is-invalid': errors.has('links.label')}"></b-input>
                        <em v-show="errors.has('links.label')" id="label-error" class="error invalid-feedback">{{ errors.first('links.label') }}</em>                        
                      </b-col>
                    </b-row>
                  </div>
                  <div class="form-group">
                    <b-row>
                      <label class="col-lg-3 col-form-label"></label>
                      <b-col lg="9">
                        <a @click="saveLink" class="btn btn-primary text-white"><i class="fe fe-check"></i></a>
                      </b-col>
                    </b-row>
                  </div>
                </b-card-body>
              </b-collapse>
            </b-card>
          </div>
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
  name: 'SliderForm',
  mixins: [form],
  data() {
    return {
      modelName: 'slide',
      resourceRoute: 'slides',
      listPath: '/slides',
      model: {
        title: '',
        description: null,
        links: [],
        slide_image: null,
        thumbnail_image_path: null,
        active: true,
        has_slide_image: false
      },
      linkSlide: {
        id: null,
        url: null,
        title: null
      },
      linkNew: true
    }
  },
  methods: {
    deleteSlideImage() {
      this.$refs.slideImageInput.reset()
      this.model.thumbnail_image_path = null
      this.model.has_slide_image = false
    },
    editLink(data) {
      this.linkNew = false
      this.linkSlide = data
    },
    removeLink(data) {
      this.model.links = this.model.links.filter(function(item) {
        return !_.isEqual(item, data)
      })
    },
    saveLink(e) {
      let vm = this
      this.$validator.validate('links.*').then((result) => {
        if (result) {
          if (vm.linkNew) {
            let item = (({id, url, title}) => ({id, url, title}))(vm.linkSlide)
            vm.model.links.push(item)
          }
          vm.linkClear()
        }
      })
    },
    linkClear() {
      this.linkSlide = {id: null, url: null, title: null}
      this.linkNew = true
      this.$validator.reset()
    }
  }
}
</script>
