<template>
  <div>
    <b-row class="profile-info">
      <b-col lg="4" md="4" sm="12">
        <div class="text-center">
          <b-img
            class="img-avatar shadow"
            width="125"
            :src="profile.thumbnail_photo_path"
          >
          </b-img>
          <h4>{{ profile.nama }}</h4>
        </div>
      </b-col>
      <b-col lg="8" md="8" sm="12" class="mt-2">
        <b-row>
          <b-col lg="3" md="4" sm="6" class="mt-1">
            <div class="text-small font-weight-bold float-right">IDPHL:</div>
          </b-col>
          <b-col>{{ profile.idphl }}</b-col>
        </b-row>
        <b-row>
          <b-col lg="3" md="4" sm="6" class="mt-1">
            <div class="text-small font-weight-bold float-right">Ponsel:</div>
          </b-col>
          <b-col>{{ profile.ponsel }}</b-col>
        </b-row>
        <b-row>
          <b-col lg="3" md="4" sm="6" class="mt-1">
            <div class="text-small font-weight-bold float-right">Email:</div>
          </b-col>
          <b-col>
            <div class="text-lowercase">
              {{ profile.email }}
            </div>
          </b-col>
        </b-row>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'Pendamping',
  props: {
    profile: {
      type: Object,
      default: () => {}
    }
  }
}
</script>

<style lang="scss" scoped>
.profile-info {
  .img-avatar {
    width: 95px;
    height: 95px;
  }
}
</style>
