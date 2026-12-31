<template>
  <div>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Upload Transaksi</h3>
      </template>
      <b-alert
        dismissible
        fade
        :show="show"
        :variant="alertVariant"
        @dismissed="show=false"
      >
        {{ alertContent }}
      </b-alert>
      <b-form-file
        v-model="fileCsv"
        :state="Boolean(fileCsv)"
        placeholder="Pilih file CSV"
      ></b-form-file>
      <b-button
        class="mt-4"
        variant="success"
        @click.stop="submitForm"
        :disabled="submitting || isSubmitDisabled"
      >
        Submit
      </b-button>
    </b-card>
  </div>
</template>


<script>
  export default {
    name: 'UploadTransaction',
    data() {
      return {
        fileCsv: null,
        toastCount: 0,
        show: false,
        alertVariant: "success",
        submitting: false,
        alertContent: ""
      }
    },
    computed: {
      isSubmitDisabled() {
        return !this.fileCsv;
      }
    },
    methods: {
      async submitForm() {
        try {
          this.submitting = true;
          const formData = new FormData();
          formData.append('csv', this.fileCsv);
          const response = await this.$http.post('/backend/qris/upload', formData);
          if (response.data.status) {
            this.fileCsv = null;
            this.submitting = false;
            this.alertContent = response.data.message;
            this.showAlert(false);
          } else {
            this.submitting = false;
            this.alertContent = response.data.message;
            this.showAlert(true);
          }
        } catch (error) {
          if (error == 'Unexpected error. Invalid data csv') {
            this.alertContent = error;
          } else {
            this.alertContent = "Internal server error."
          }
          this.submitting = false;
          this.showAlert(true);
        }
      },
      showAlert(error = false) {
        this.show = true;
        this.alertVariant = error ? "danger" : "success";
      }
    }
  }
</script>