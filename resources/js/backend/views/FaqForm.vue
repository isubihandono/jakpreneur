<template>
  <div>
    <form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Create FAQ' : 'Edit FAQ' }}</h3>

            <b-form-group
              label="Pertanyaan"
              label-for="question"
              horizontal
              :label-cols="2"
              :feedback="feedback('question')"
            >
              <b-row>
                <b-col md="10">
                  <b-form-input
                    id="question"
                    name="question"
                    required
                    placeholder=""
                    v-model="model.question"
                    :state="state('question')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>

            <b-form-group
              label="Jawaban"
              label-for="answer"
              horizontal
              :label-cols="2"
            >
              <p-richtexteditor
                name="answer"
                v-model="model.answer"
              ></p-richtexteditor>
            </b-form-group>

            <b-row slot="footer">
              <b-col md>
                <b-button to="/faqs" exact class="float-right" variant="danger" size="sm">
                  Cancel
                </b-button>
              </b-col>
              <b-col md>
                <b-button type="submit" variant="success" size="sm" class="float-left"
                          :disabled="pending"
                          v-if="isNew || this.$app.user.can('Manage Content')"
                >
                  Save
                </b-button>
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
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'FaqForm',
  mixins: [form],
  data() {
    return {
      permissions: [],
      modelName: 'faq',
      resourceRoute: 'faqs',
      listPath: '/faqs',
      model: {
        question: null,
        answer: null
      }
    }
  },
  async created() {
    this.fetchData()
  }
}
</script>
