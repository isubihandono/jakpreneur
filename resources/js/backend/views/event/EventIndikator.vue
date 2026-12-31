<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <EventInfo
      :event-title="false"
      :shadows="shadow"
      :model="model"
      :total="showTotal">
    </EventInfo>
    <b-card :class="shadow+ ' event-indikator-form'">
      <form @submit.prevent="onSubmit">
        <b-form-group label="Jumlah Pengunjung" label-for="jumlah_pengunjung" :label-cols="3">
          <b-form-input
            id="jumlah_pengunjung"
            v-model="model.jumlah_pengunjung"
            required
            :readonly="model.is_validated == 1 ? true : false"
            v-mask="'######################'"
          ></b-form-input>
        </b-form-group>
        <b-form-group label="Coverage Media" label-for="coverage_media" :label-cols="3">
          <vue-tags-input
            v-model="coverage_media"
            :tags="coverage_medias"
            :allow-edit-tags="true"
            placeholder=""
            :disabled="model.is_validated == 1 ? true : false"
            class="tags-input col-9 p-0"
            @tags-changed="updateCoverageMedia"
          >
          </vue-tags-input>
        </b-form-group>
        <b-form-group
          label="Catatan Validasi"
          label-for="catatan_validasi"
          v-if="$app.user.can('Manage Event Kasatpel') && this.$app.profil.is_tugas === 2"
          horizontal
        >
          <b-form-textarea
            id="catatan_validasi"
            name="catatan_validasi"
            v-model="model.catatan_validasi"
            :rows="5"
            :max-rows="15"
            required
            :readonly="model.is_validated == 1 ? true : false"
          ></b-form-textarea>
        </b-form-group>
        <b-row slot="footer">
          <b-col>
            <b-button
              v-if="$app.user.can('Manage Event Pendamping') && model.is_validated !== 1 && model.is_tugas !== false"
              type="submit"
              variant="success"
              size="md"
              class="float-right"
              :disabled="model.is_validated == 1"
            >Simpan</b-button>
            <b-button
              v-if="$app.user.can('Manage Event Kasatpel') && model.is_validated !== 1 && $app.user.profil.is_tugas == 1"
              @click.stop="model.is_validated !== 1 || (model.jumlah_pengunjung && model.coverage_media) ? validasiEvent(slug) : null"
              type="button"
              :variant="model.is_validated ? 'success' : 'danger'"
              size="md"
              class="float-right"
              :disabled="model.is_validated == 1 && (!model.jumlah_pengunjung && !model.coverage_media)? true : false"
            >{{ model.is_validated == 1 ? 'Tervalidasi' : 'Validasi' }}</b-button>
          </b-col>
        </b-row>
      </form>
    </b-card>
  </div>
</template>

<script>
import EventInfo from './parts/EventInfo'
import _ from 'lodash'

export default {
  name: 'EventIndikator',
  components: {EventInfo},
  props: {
    slug: String
  },
  data() {
    return {
      loading: false,
      shadow: 'shadow-none mb-0',
      showTotal: true,
      coverage_media: '',
      coverage_medias: [],
      coverage_media_arr: [],
      model: {
        nama_event: '',
        nama_penyelenggara: '',
        jadwal_pelaksanaan: '',
        jadwal_pelaksanaan_mulai: '',
        jadwal_pelaksanaan_selesai: '',
        lokasi: '',
        penanggung_jawab: '',
        phone_penanggung_jawab: '',
        jumlah_tenan: '',
        jumlah_peserta_event: '',
        jumlah_pengunjung: '',
        omset: '',
        jumlah_transaksi: '',
        coverage_media: '',
        is_validated: '',
        catatan_validasi: '',
        total_omset_tervalidasi: '',
        total_transaksi_tervalidasi: '',
        is_tugas: '',
      }
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    async validasiEvent(slug) {
      let result = await window.swal({
        title: 'Validasi Event?',
        type: 'question',
        showCloseButton: true,
        showCancelButton: true,
        cancelButtonColor: '#dd4b39',
        cancelButtonText: 'Tolak',
        confirmButtonColor: '#5eba00',
        confirmButtonText: 'Validasi'
      })

      if(result.value) {
        this.validate(slug,1,this.model.catatan_validasi)
      }
      else {
        if(result.dismiss == 'cancel'){
          this.validate(slug,0,this.model.catatan_validasi)
        };
      }
    },
    async validate(slug,status,catatan) {
      let action = this.$app.route('admin.event-indikator.validasi-event')
      try {
        let { data } = await this.$http.post(action, {
          slug: slug,
          status: status,
          catatan: catatan,
          jumlah_pengunjung: this.model.jumlah_pengunjung,
          coverage_media: this.model.coverage_media
        })

        this.$app.noty[data.status](data.message)
        if(data.status == 'success') {
          this.$parent.$parent.$parent.eventIndikatorShow = false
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
    async fetchData() {
      this.loading = true
      // console.log({this: this});
      try {
        let route = this.$app.route(`admin.event.show-indikator`, {
          ['record']: this.slug
        })
        let { data } = await this.$http.get(route)

        Object.keys(data).forEach(key => {
          if (key in this.model) {
            this.model[key] = data[key]
          }
        })
        this.model.nama_penyelenggara = data['penyelenggara_detail'] ? data['penyelenggara_detail']['nama'] : data['nama_penyelenggara'];
      } catch (error) {
        this.$app.error(error)
      }

      if(this.model.coverage_media) {
        let cm_arr = this.model.coverage_media.split(',')
        let coverage = cm_arr.map(el => {
          return { text:el }
        })
        this.coverage_medias = coverage
      }

      this.loading = false
    },
    updateCoverageMedia(val) {
      this.coverage_medias = val;
      let selectedCM = _.map(this.coverage_medias,  'text')
      this.model.coverage_media = selectedCM.join(',')
    },
    async onSubmit() {
      this.loading = true
      let action = this.$app.route('admin.event-indikator.indikator', {
        ['record']: this.slug
      })
      let formData = this.$app.objectToFormData(this.model)
      formData.append('_method', 'PATCH')

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          this.$parent.$parent.$parent.eventIndikatorShow = false
        } else {
          router.go(-1)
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

      this.loading =false
    }
  }
}
</script>

<style>
  .b-radius {
    border-radius: 1rem;
  }
  .tags-input {
    max-width: 100% !important;
  }
  .tags-input .ti-input {
    border: 1px solid rgba(0, 40, 100, 0.12) !important;
    border-radius: 3px !important;
  }
  .tags-input .ti-input .ti-tags .ti-tag {
    padding: 3px 8px !important;
  }
  .shadow-none {
    box-shadow: none !important;
  }
</style>

<style lang="scss">
.event-indikator-form {
  .card-body {
    padding: .4rem .8rem;
  }
}
</style>
