<template>
  <div>
    <b-row>
      <b-col>
        <b-card class="p-4 rounded-card welcome">
          <b-row class="text-center mb-4">
            <b-col lg="4">
              <b-img src="/assets/pkt/icon_male.png" fluid width="200px" height="200px"></b-img>
            </b-col>
            <b-col lg="4">
              <b-img src="/assets/pkt/logo_icon_only.png" fluid width="150px" height="150px"></b-img>
            </b-col>
            <b-col lg="4">
              <b-img src="/assets/pkt/icon_female.png" fluid width="200px" height="200px"></b-img>
            </b-col>
          </b-row>
          <h3 class="text-center">Selamat Datang di Dashboard Jakpreneur</h3>
          <div class="text-center mt-8" v-if="!$app.user.is_admin_wilayah && !$app.user.is_admin_bank_dki && !$app.user.is_kurator && !$app.user.is_pusdiklat && !$app.user.is_admin_ptsp && !$app.user.is_admin_pasar_jaya">
            <b-button
              pill
              size="lg"
              class="orange mr-1"
              @click="$router.push({name: 'dashboard'})"
            >Dashboard Peserta</b-button>
            <b-button
              pill
              size="lg"
              class="outline-orange mr-1"
              @click="$router.push({name: 'dashboard_event'})"
            >Dashboard Event & Indikator Keberhasilan</b-button>
            <b-button
              pill
              size="lg"
              class="outline-orange"
              @click="$router.push({name: 'seleksi_peserta'})"
            >Rekrutmen Pendamping</b-button>
          </div>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'WelcomePage'

}
</script>

<style>
  .orange {
    background-color: #fd9644 !important;
    border-color: #fd9644 !important;
  }
  .orange:hover {
    background-color: #fc7a12 !important;
    color: #ffffff !important;
    border-color: #fd9644 !important;
  }

  .outline-orange {
    background-color: #ffffff !important;
    border-color: #fd9644 !important;
    color: #fd9644 !important;
  }
  .outline-orange:hover {
    background-color: #fd9644 !important;
    border: 1px solid #fd9644 !important;
    color: #ffffff !important;
  }
</style>
