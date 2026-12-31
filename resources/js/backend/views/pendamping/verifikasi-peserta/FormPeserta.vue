<template>
  <b-row class="pp-data justify-content-center">
    <b-col xl="12">
      <b-form-group :label-cols="3">
        <template slot="label">
          Nama Peserta
        </template>
        <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
          <ve-loading :active="loading" :is-full-screen="false" class="skeleton-loading">
            <div class="skeleton">
              <p class="line mb-0"></p>
            </div>
          </ve-loading>
          <b-input
            id="nama_peserta"
            name="nama_peserta"
            v-model="peserta.nama"
            v-if="!loading"
            plaintext
            disabled
          ></b-input>
        </b-input-group>
      </b-form-group>
      <b-form-group :label-cols="3">
        <template slot="label">
          NIK
        </template>
        <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
          <ve-loading :active="loading" :is-full-screen="false" class="skeleton-loading">
            <div class="skeleton">
              <p class="line mb-0"></p>
            </div>
          </ve-loading>
          <b-input
            id="nik"
            name="nik"
            plaintext
            v-model="peserta.nik"
            v-if="!loading"
            disabled
          ></b-input>
          <div class="small pl-2 pr-2" v-if="!loading">
            <mark :class="peserta.ktp_jakarta ? 'green' : ''">
              {{ peserta.ktp_jakarta ? 'KTP DKI' : 'KTP Non DKI' }}
            </mark>
          </div>
        </b-input-group>
      </b-form-group>
      <b-form-group
        :label-cols="3"
      >
        <template slot="label">
          Email
        </template>
        <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
          <ve-loading :active="loading" :is-full-screen="false" class="skeleton-loading">
            <div class="skeleton">
              <p class="line mb-0"></p>
            </div>
          </ve-loading>
          <b-input
            id="email"
            name="email"
            v-if="!loading"
            required
            v-validate="'required|email|emailIsExist'"
            data-vv-delay="850"
            data-vv-as="Email"
            v-model="peserta.email"
            :disabled="isDisabled()"
          ></b-input>
        </b-input-group>
        <invalid-feedback :error="errors.first(`email`)"></invalid-feedback>
      </b-form-group>
      <b-form-group
        :label-cols="3"
      >
        <template slot="label">
          Nomor Telepon
        </template>
        <ve-loading :active="loading" :is-full-screen="false" class="skeleton-loading">
          <div class="skeleton">
            <p class="line mb-0"></p>
          </div>
        </ve-loading>
        <b-form-input
          id="ponsel"
          name="ponsel"
          v-if="!loading"
          required
          v-validate="'required|numeric|phoneIsExist|validPhone'"
          data-vv-as="Ponsel"
          data-vv-delay="850"
          v-model="peserta.ponsel"
          :disabled="isDisabled()"
          class="mb-2"
        ></b-form-input>
        <mark class="red" v-if="!loading && peserta.same_number > 1">
          <small class="note-same-number pl-2 pr-2 text-light"><i class="fe fe-alert-triangle"></i> Nomor sama dengan {{ peserta.same_number-1 }} peserta lainnya</small>
        </mark>
        <invalid-feedback :error="errors.first(`ponsel`)"></invalid-feedback>
      </b-form-group>
      <b-form-group :label-cols="3">
        <template slot="label">
          Alamat
        </template>
        <ve-loading :active="loading" :is-full-screen="false" class="skeleton-loading">
          <div class="skeleton">
            <p class="line mb-0"></p>
          </div>
        </ve-loading>
        <b-row v-if="!loading">
          <b-col lg="12" md="12" sm="12">
            <b-card
              class="rounded alamat-rumah"
              no-body
            >
              <b-row>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kabupaten</div>
                  <div>{{ peserta.kabupaten }}</div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kecamatan</div>
                  <div>{{ peserta.kecamatan }}</div>
                </b-col>
                <b-col lg="4" md="4" sm="12">
                  <div class="label-small">Kelurahan</div>
                  <div>{{ peserta.kelurahan }}</div>
                </b-col>
                <b-col lg="12" md="12" sm="12" class="mt-1">
                  <div class="label-small">Alamat Lengkap</div>
                  <div>{{ peserta.alamat+', RT .'+peserta.no_rt+', RW.'+peserta.no_rw }}</div>
                </b-col>
              </b-row>
            </b-card>
          </b-col>
        </b-row>
      </b-form-group>
    </b-col>
  </b-row>
</template>

<script>
import Loading from "@/backend/components/Loading"
import PhoneNumber from 'awesome-phonenumber'

export default {
  name: 'FormPesertaVerif',
  components: {
    Loading
  },
  props: {
    peserta: {
      type: Object,
      default: () => {}
    },
    loading: {
      type: Boolean,
      default: false
    }
  },
  inject: ["getParentValidator"],
  data() {
    return {
      disabled: false
    }
  },
  created() {
    this.$validator = this.getParentValidator
    const isPhoneExist = value => {
      //check phone if exist
      return this.$http
        .post(this.$app.route('admin.peserta.phone-check'), {
          nik: this.peserta.nik,
          phone: value
        })
        .then(response => {
          return response.data
        })
    }
    const isEmailExist = value => {
      //check email if exist
      return this.$http
        .post(this.$app.route('admin.peserta.email-check'), {
          nik: this.peserta.nik,
          email: value
        })
        .then(response => {
          return response.data
        })
    }

    // Validator.localize('id')
    this.$validator.extend(
      'phoneIsExist',
      {
        validate: isPhoneExist,
        getMessage: (field, params, data) =>
          (data && data.message) || 'Something went wrong on validation'
      },
      {
        immediate: false
      }
    )
    this.$validator.extend(
      'validPhone',
      {
        validate (value) {
          return new Promise(resolve => {
            let phone = new PhoneNumber(value, 'ID');
            resolve({ valid: phone.isValid() })
          })
        },
        getMessage: field => 'Nomor ' + field + ' tidak valid.'
      },
      {
        immediate: false
      }
    )
    this.$validator.extend(
      'emailIsExist',
      {
        validate: isEmailExist,
        getMessage: (field, params, data) =>
          (data && data.message) || 'Something went wrong on validation'
      },
      {
        immediate: false
      }
    )
  },
  methods:{
    isDisabled(){
      if(this.$app.user.is_kasatpel) return true
      if(this.peserta.is_verified == 2) return true
      return false
    }
  }
}
</script>

<style lang="scss">
$skeleton-color: #f0eeee;
$skeleton-width: 320px;
$skeleton-offset: 100px;

$image-height: 150px;

$line-height: 16px;
$line-1-width: 50%;
$line-2-width: 80%;

@mixin background {
  background-image: linear-gradient(90deg, $skeleton-color 0px, lighten($skeleton-color, 5%) 30px, $skeleton-color 60px);
  background-size: calc(#{$skeleton-width} + #{$skeleton-offset});
  border-radius: .35rem;
}

@mixin skeleton {
  width: $skeleton-width;
  display: flex;
  align-items: center;
  padding: .55rem 0;

  .image, .line {
    @include background;
    animation: refresh 2s infinite ease-out;
  }

  .image {
    height: $image-height;
  }

  .line {
    height: $line-height;

    &:first-child {
      width: $line-1-width;
    }

    &:last-child {
      width: $line-2-width;
    }
  }
}

.skeleton {
  @include skeleton;
}

.skeleton-loading {
  .velmld-spinner {
    @include skeleton;
    top: 0 !important;
    left: 0 !important;
    transform: none !important;
    padding: .15rem 0;
  }
}

@keyframes refresh {
  0% {
    background-position: calc(-#{$skeleton-offset});
  }

  40%, 100% {
    background-position: $skeleton-width;
  }
}
</style>
