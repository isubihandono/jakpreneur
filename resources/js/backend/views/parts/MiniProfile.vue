<template>
  <b-row class="h6 text-center profile-info" v-if="profile">
    <!-- <b-col lg="12" md="12" sm="12">
      <b-img
        class="img-avatar shadow"
        width="125"
        :src="profile.thumbnail_photo_path">
      </b-img>
    </b-col> -->
    <b-col lg="12" md="12" sm="12">
      <b-row>
        <b-col lg="12" class="">
          <h5>{{ profile.nama }} ( {{ profile.idphl }} )</h5>
        </b-col>
        <!-- <template v-if="type == '1'">
          <b-col lg="4" md="4" sm="12" class="mt-1">
            <div class="text-small font-weight-bold">
              IDPHL
            </div>
            {{ profile.idphl }}
          </b-col>
        </template>
        <template v-if="type == '2'">
          <b-col lg="4" md="4" sm="12" class="mt-1">
            <div class="text-small font-weight-bold">
              NRK
            </div>
            {{ profile.nrk }}
          </b-col>
        </template> -->
        <b-col lg="5" md="5" sm="12" class="mt-1">
          <div class="text-small font-weight-bold">
            Ponsel
          </div>
          {{ profile.ponsel }}
        </b-col>
        <b-col lg="7" md="7" sm="12" class="mt-1">
          <div class="text-small font-weight-bold">
            Email
          </div>
          <div class="text-lowercase">
            {{ profile.email }}
          </div>
        </b-col>
      </b-row>
    </b-col>
  </b-row>
  <div v-else>
    <div class="small text-center">
      <b-img class="" width="90" rounded src="/assets/jakpreneur/illustration/no_data.svg"></b-img>
      <h6 class="mt-3 font-weight-normal">Anda belum memiliki pendamping</h6>
    </div>
  </div>
</template>

<script>
export default {
  name: "MiniProfile",
  props: {
    profile: {
      type: Object
    },
    type: { //type 1 pendamping, type 2 kasatpel
      type: String
    }
  },
  data() {
    return {

    }
  },
  created() {
  },
}
</script>

<style lang="scss">
  .profile-info {
    .img-avatar {
      width: 95px;
      height: 95px;
    }
  }
</style>
