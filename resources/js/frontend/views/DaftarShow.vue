<template>
  <div>
    <section v-if="$app.can_register" class="daftar" style="height: auto;">
      <div class="container container-fullscreen">
        <ve-loading :active="registering" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <transition name="zoom" appear>
          <Daftar class="plan" @onRegister="registering = $event"></Daftar>
        </transition>
      </div>
    </section>
    <section v-else class="fullscreen daftar" style="height: auto;">
      <p class="display-4 p-4 text-center">
        Registrasi Mandiri Peserta Program Jakpreneur Ditutup!
        <br /> Untuk informasi coba hubungi SKPD terdekat.
      </p>
    </section>
  </div>

</template>

<script>
import '../../vendor/polo/css/parts/form.css'

export default {
  name: 'DaftarShow',
  data() {
    return {
      registering: false
    }
  }
}
</script>

<style scoped>
.daftar {
  padding-top: 20px;
}

.plan {
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
  padding-bottom: 0;
  transition: all 0.3s ease;
}
@media (min-width: 1200px) {
  .daftar .container {
    max-width: 1140px !important;
  }
}
@media (max-width: 768px) {
  .daftar {
    padding-top: 20px;
  }
}
</style>

<style lang="scss">
.login, .daftar {
  .wrapper {
    @include for-size(phone-only) {
      padding: 0 .6rem 1rem .6rem !important;
    }
  }

  .plan {
    @include for-size(phone-only) {
      box-shadow: none;
    }
  }

  .already {
    background-color: rgb(244, 106, 70);
      * {
        &:not(.btn-daftar) {
          color: var(--white) !important;
        }
      }
    @include for-size(phone-only) {
      * {
        &:not(.btn-daftar) {
          color: var(--gray-dark) !important;
        }
      }
      text-align: center;
      padding-top: 0 !important;
      background-color: rgb(255, 255, 255);
      border-radius:0 0 1rem 1rem ;
      .btn-daftar {
        // box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        text-shadow: none !important;
        width: 100%;
        display: block;
        line-height: 35px;
        &:hover {
          background-color: rgba(244, 106, 70, .1);
        }
      }
      h3, p {
        margin-bottom: 0 !important;
      }
    }

    .teks {
      @include for-size(phone-only) {
        font-weight:600 !important;
        margin-top: 0rem !important;
        margin-bottom: 1.2rem !important;
      }
    }
    .lead {
      @include for-size(phone-only) {
        font-size: 1.1rem;
        margin-top: 0rem !important;
        margin-bottom: .4rem !important;
      }
    }
  }
}
.login {
  @include for-size(phone-only) {
    padding-top: 0 !important;
  }
  .btn-login {
    @include for-size(phone-only) {
      width: 100%;
      display: block;
    }
  }
}
</style>
