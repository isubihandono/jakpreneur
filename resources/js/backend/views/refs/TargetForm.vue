<template>
  <div>
    <b-form @submit.prevent="onSubmit">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title" slot="header">{{ isNew ? 'Tambah Target' : 'Edit Target' }}</h3>

            <b-form-group
              label="SKPD"
              label-for="skpd"
              horizontal
              :label-cols="3"
              :feedback="feedback('skpd')"
            >
              <b-form-textarea
                v-if="model.skpd != null"
                id="skpd"
                name="skpd"
                v-model="model.skpd.nama"
                :rows="3"
                :max-rows="15"
                readonly
              ></b-form-textarea>
            </b-form-group>
            <b-form-group
              label="Tahun"
              label-for="tahun"
              horizontal
              :label-cols="3"
              :feedback="feedback('tahun')"
            >
              <b-row>
                <b-col sm="2">
                  <b-input class="hide-me" :required="!model.tahun"></b-input>
                  <b-input-group>
                    <p-datepicker
                      id="tahun"
                      name="tahun"
                      input-class="form-control"
                      :required="true"
                      v-validate="'required'"
                      v-model="model.tahun"
                      minimum-view="year"
                      maximum-view="year"
                      :format="customFormatter"
                      :calendar-button="true"
                      calendar-button-icon="fe fe-calendar"
                      :bootstrap-styling="true"
                    ></p-datepicker>
                  </b-input-group>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group
              label="Target (orang)"
              label-for="target"
              horizontal
              :label-cols="3"
              :feedback="feedback('target')"
            >
              <b-row>
                <b-col sm="2">
                  <b-form-input
                    id="target"
                    name="target"
                    type="number"
                    required
                    v-model="model.target"
                  ></b-form-input>
                </b-col>
                <b-col sm="2">

                </b-col>
              </b-row>
            </b-form-group>

            <b-row slot="footer">
              <b-col md>
                <b-button :to="{name: 'target'}" exact variant="danger" size="sm">
                  Cancel
                </b-button>
              </b-col>
              <b-col>
                <b-col md>
                  <b-button
                    type="submit"
                    variant="success"
                    size="sm"
                    class="float-right mr-1"
                    :disabled="pending"
                    @click="afterSubmit = 'selesai'"
                    v-if="this.$app.user.can('Manage Target')"
                  >{{ 'Simpan' }}</b-button>
                </b-col>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>

    </b-form>
  </div>
</template>


<script>
import axios from 'axios'
import form from '../../mixins/form'
import moment from 'moment'

import _ from 'lodash'
// eslint-disable-next-line no-unused-vars
import { groupBy, forEach } from 'lodash/collection'

export default {
  name: 'TargetForm',
  mixins: [form],
  data() {
    return {
      configDate: {
        viewMode: 'years',
        time_24hr: false,
        enableTime: false,
        dateFormat: 'Y'
      },
      permissions: [],
      modelName: 'target',
      resourceRoute: 'target',
      listPath: '/target',
      model: {
        skpd: null,
        tahun: new Date(),
        target: null,
      },
    }
  },
  async created() {
    if (this.isNew && this.$app.profil !== null) {
      this.model.skpd = this.$app.profil.skpd
    }

    this.fetchData()
  },
  methods: {
    customFormatter(date, temp_tahun = null) {
      temp_tahun = Number(this.model.tahun);

      if (temp_tahun.toString().length == 4){
        return temp_tahun;
      } else {
        return moment(date).format('YYYY');
      }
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
