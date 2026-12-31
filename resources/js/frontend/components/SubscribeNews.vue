<template>
  <section class="width-max section-fullwidth bg-grey text-center subscribe-news">
    <div class="subscribe-news--title h2">Ingin Dapat Info Terbaru Tentang <span class="jakpreneur-color">Jakpreneur</span>?</div>
    <div class="subscribe-news--subtitle">Masukkan email anda dan berlangganan disini</div>
    <form @submit.prevent="langgananNewsletter" :novalidate="true" class="subscribe-news--form">
      <div class="fg-input">
        <input
          type="email"
          name="email"
          v-model="email_subscribe"
          v-validate="'required|email'"
          required
          class="form-control input-subscribe"
          :class="{'input-rounded' : true, 'is-invalid': errors.has('email')}"
          placeholder="Masukkan alamat email anda"
          autocomplete="off"
        />
        <div
          v-show="errors.has('email')"
          class="invalid-feedback text-left text-capitalize"
          v-cloak
        >{{ errors.first('email') }}</div>
      </div>
      <div class="fg-button">
        <button type="submit" class="btn btn-subscribe">Langganan</button>
      </div>
    </form>
  </section>
</template>

<script>
export default {
  name: 'SubscribeNews',
  data() {
    return {
      loadingSubscribe: false,
      email_subscribe: null,
    }
  },
  computed: {
    isMobile() {
      if(this.$mq=='tablet' || this.$mq=='mobile') {
        return true;
      }
      return false;
    },
    validSubscriptionEmail() {
      if (this.email_subscribe == null) return false
      if (
        /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(
          this.email_subscribe
        )
      ) {
        return true
      }
      return false
    }
  },
  methods: {
    async langgananNewsletter() {
      if (this.email_subscribe !== null && this.validSubscriptionEmail) {
        let action = this.$app.route('web.newsletter.subscribe')

        let frm = new FormData()

        this.loadingSubscribe = true

        let formData = this.$app.objectToFormData(
          { email: this.email_subscribe },
          frm
        )

        try {
          let { data } = await this.$http.post(action, formData)
          this.loadingSubscribe = false
          this.email_subscribe = null
          this.$app.alert[data.status](data.message)
        } catch (e) {
          this.loadingSubscribe = false

          if (!e.response) {
            this.$app.errorAlert(e)
            return
          }

          // Validation errors
          if (e.response.status === 422) {
            this.$app.errorAlert(e.response.data.message)
            return
          }

          let { data } = e.response
          if (typeof data.message !== 'undefined') {
            this.$app.errorAlert(data.message)
          }
        }
      }
    },
  }
}
</script>

<style lang="scss">
.subscribe-news{
  padding: 3rem 0 !important;
  &--title {
    margin-bottom: 0 !important;
    @include for-size(phone-only) {
      padding: 0rem 1.6rem;
      line-height: 1.2;
    }
  }
  &--subtitle {
    color: var(--muted);
    @include for-size(phone-only) {
      margin-top: 1.2rem;
    }
  }
  &--form {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding: 1rem;
    @include for-size(phone-only) {
      padding: 1rem .8rem;
    }

    .fg-input {
      padding: .6rem;
      width: 30%;
      position: relative;
      @include for-size(phone-only) {
        padding: .6rem;
        width: 70%;
      }

      .input-subscribe {
        line-height: 25px !important;
        position: relative;
        padding: 1.55rem 1.25rem 1.55rem 3rem;
        box-shadow: rgba(0, 0, 0, .05) 0px 8px 30px 0px;
        border: 1px solid white !important;
        border-radius: .8rem !important;
        margin-bottom: 0;

        &::placeholder {
          color: darken(rgb(206, 205, 205), 20%);
        }
        &:focus {
          &::placeholder {
            color: rgb(206, 205, 205);
          }
        }
      }
      &::before {
        color: rgb(206, 205, 205);
        font-family: 'feather' !important;
        font-size: 1.2rem;
        line-height: 1.5;
        content: "\E988";
        position: absolute;
        top: calc(.33em + 0.75rem + 2px);
        left: 1.8rem;
        z-index: 1;
        @include for-size(phone-only) {
          top: calc(.79em + 0.2rem + 2px);
          left: 25px;
        }
      }
    }
    .fg-button {
      padding: .6rem;
      .btn-subscribe {
        line-height: 22px;
        text-transform: unset;
        font-size: 1rem;
        font-weight: 600;
        text-shadow: unset;
        border-radius: .8rem !important;
        margin-bottom: 0;
        box-shadow: rgba(0, 0, 0, .05) 0px 8px 30px 0px;
        border-color: #f46a46;
        background-color: rgb(244, 106, 70);
        opacity: 1;
        cursor: pointer;
        transition: all ease-in .3s;

        &:hover {
          border-color: lighten(rgb(244, 106, 70), 5%);
          background-color: lighten(rgb(244, 106, 70), 5%);
        }
        &:disabled {
          cursor: not-allowed;
          border-color: lighten(rgb(244, 106, 70), 15%);
          background-color: lighten(rgb(244, 106, 70), 15%);
        }
        @include for-size(phone-only) {
          line-height: 18px;
        }
      }
    }
  }
}
</style>
