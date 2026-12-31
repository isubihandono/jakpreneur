<template>
  <div>
    <ve-loading :active="loading || pending" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <form @submit.prevent="onSubmit" enctype="multipart/form-data">
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card>
            <h3 class="card-title font-weight-bold" slot="header">
              <i class="fe fe-edit"></i>
              {{ isNew ? 'Tambah Penyelenggara' : 'Edit Penyelenggara' }}
            </h3>

            <b-form-group
              label="Nama Penyelenggara"
              label-for="nama_penyelenggara"
              horizontal
              :label-cols="3"
              :feedback="feedback('nama_penyelenggara')"
            >
              <b-row>
                <b-col md="12">
                  <b-form-input
                    id="nama_penyelenggara"
                    name="nama_penyelenggara"
                    required
                    placeholder
                    v-model="model.nama_penyelenggara"
                    :state="state('nama_penyelenggara')"
                  ></b-form-input>
                </b-col>
              </b-row>
            </b-form-group>
            <!-- <b-form-group label="Tipe" label-for="tipe" :label-cols="3">
              <b-form-select v-model="model.tipe" :options="optTipe" required autocomplete="off"></b-form-select>
            </b-form-group> -->
            <b-form-group
              label="Tipe"
              label-for="tipe"
              :label-cols="3"
              :feedback="feedback('tipe')"
            >
              <v-multiselect
                v-model="model.tipe"
                :options="optTipe"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                placeholder=""
                track-by="id"
                label="nama"
              >
                <template slot="loading">
                  <ve-loading :active="loadingTipe" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading>
                </template>
                <template slot="beforeList">
                  <li class="multiselect__element">
                    <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                      <!-- <span><strong>Lainnya</strong></span> -->
                    </span>
                  </li>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>

            <b-form-group
              label="Deskripsi"
              label-for="deskripsi"
              horizontal
              :label-cols="3"
              :feedback="feedback('deskripsi')"
            >
              <b-form-textarea
                id="deskripsi"
                name="deskripsi"
                v-model="model.deskripsi"
                :state="state('deskripsi')"
                :rows="5"
                :max-rows="15"
                required
              ></b-form-textarea>
            </b-form-group>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  :to="{name: 'penyelenggara'}"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >
                  {{ $t('buttons.back') }}
                </b-button>
              </b-col>
              <b-col md>
                <b-button
                  type="submit"
                  class="float-left"
                  variant="success"
                  size="sm"
                  :disabled="pending"
                  v-if="isNew || this.$app.user.can('Manage Referensi')"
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
import moment, { locale } from 'moment'

  export default {
    name: 'PenyelenggaraForm',
    mixins: [form],
    data(){
      return{
        loading: false,
        loadingTipe: false,
        modelName: 'penyelenggara',
        resourceRoute: 'penyelenggara',
        listPath: '/penyelenggara',
        optTipe: [
          // { value: "", text: "-- Pilih Tipe --" },
          // { value: "1", text: "SKPD" },
          // { value: "2", text: "Institusi Pendidikan" }
        ],
        model: {
          nama_penyelenggara:'',
          deskripsi:'',
          tipe:'',
        }
      }
    },
    methods: {
      async fetchData(){
        this.loading = true
        try {
          if (this.isNew == false) {
            let { data } = await this.$http.get(this.$app.route('admin.penyelenggara.show', {
              [this.modelName]: this.id
            }))

            Object.keys(data).forEach(key => {
              if (key in this.model) {
                this.model[key] = data[key]
              }
            })
          }

        this.onSearchTipe(true)
          if (!this.isNew) {
            this.getTipe(this.model.tipe)
          }

        } catch (error) {
          this.$app.error(error)
        }

        this.loading = false
      },
      getTipe(data){
        if (data) {
          this.$http.get(this.$app.route('admin.penyelenggara.search-tipe', {search : data}))
          .then(res => {

            let tipe = res.data.items.map(el => {
              return {
                id:el.id,
                nama:el.nama
              }
            })
            if (tipe.length) {
              this.model.tipe = tipe
            }
          })
          .catch(error => {})
          .finally(() => {
            this.loadingTipe = false
          })
        }
      },
      async onSubmit() {
        this.loading = true

      if(this.model.tipe.length == undefined){
        this.model.tipe = this.model.tipe.id
      }
      if(this.model.tipe.length == 1){
        this.model.tipe = this.model.tipe[0].id
      }

        let router = this.$router
        let action = this.isNew
          ? this.$app.route('admin.penyelenggara.store')
          : this.$app.route('admin.penyelenggara.update',{
            [this.modelName]: this.id
          })
        let formData = this.$app.objectToFormData(this.model)

        if (!this.isNew) {
          formData.append('_method', 'PATCH')
        }

        try {
          let { data } = await this.$http.post(action, formData)

          this.$app.noty[data.status](data.message)
          router.go(-1)

        } catch (error) {
          if (error.response.status === 422) {
            this.validation = error.response.data
            return
          }

          if (error.response.status === 419) {
            this.$app.error('auth session has expire, refreshing the page...')
            windows.location.href = '/login'
            return
          }
          this.$app.error(error)
        }
      },
      onSearchTipe(loading) {
        setTimeout(() => {
          this.SearchTipe(loading, this)
        }, 500);
      },
      SearchTipe: _.debounce((loading, vm) => {
        vm.loadingTipe = true

        vm.$http
          .get(vm.$app.route('admin.penyelenggara.search-tipe'))
          .then(res => {
            vm.optTipe = res.data.items

            return res.data.items
          })
          .catch(error => {})
          .finally(() => {
            vm.loadingTipe = false
          })
      }, 350),
      startSearchTipe() {
        this.onSearchTipe('', () => {})
      },
    }
  }
</script>

<style lang="scss" scoped>
  .style-chooser .dropdown-toggle {
    border-radius: .2rem !important;
    line-height: 1.5 !important;
    border: 1px solid rgba(0, 40, 100, 0.12) !important;
  }
  .multiselect__clear {
    position: absolute;
    right: 41px;
    height: 40px;
    width: 40px;
    display: block;
    cursor: pointer;
    z-index: 2;
  }
  .multiselect__select:before {
    z-index: 1 !important;
  }
  .multiselect__clear:before, .multiselect__clear:after {
    content: "";
    display: block;
    position: absolute;
    width: 3px;
    height: 16px;
    background: #aaa;
    top: 12px;
    right: 4px;
    z-index: 1 !important;
  }
  .multiselect__clear:before {
    transform: rotate(45deg)
  }
  .multiselect__clear:after {
    transform: rotate(-45deg)
  }
  .tags-input {
    max-width: 100% !important;
  }
  .tags-input .ti-input {
    border: 1px solid rgba(0, 40, 100, 0.12) !important;
    border-radius: 3px !important;
  }
  .hide-me {
    display: none;
  }
  .lainnya:hover {
    background: #41b883;
    outline: none;
    color: #fff;
  }
</style>
