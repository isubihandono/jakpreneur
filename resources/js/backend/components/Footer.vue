<template>
  <Footer>
    <strong>
      COPYRIGHT &copy; {{ tahun }} JAKPRENEUR - DKI JAKARTA. ALL RIGHTS RESERVED.
    </strong>
    <!-- <span class="ml-auto">
      <template v-if="editorName !== ''">
        <template v-if="editorSiteUrl !== ''">
          <i class="fe fe-code"></i> {{ $t('labels.with') }} <i class="fe fe-heart"></i> {{ $t('labels.by') }}
          <a :href="editorSiteUrl" target="_blank"><strong>{{ editorName }}</strong></a>
        </template>
        <template v-else>
          <i class="fe fe-code"></i> {{ $t('labels.with') }} <i class="fe fe-heart"></i> {{ $t('labels.by') }} <strong>{{ editorName }}</strong>
        </template>
      </template>
    </span> -->

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <a href="https://api.whatsapp.com/send?phone=+6281398044943&text=hallo...admin." class="float" target="_blank">
      <i class="fa fa-whatsapp my-float"></i>
    </a>
  </Footer>
</template>

<style>
.float{
  position:fixed;
  width:60px;
  height:60px;
  bottom:40px;
  right:40px;
  background-color:#25d366;
  color:#FFF;
  border-radius:50px;
  text-align:center;
  font-size:30px;
  box-shadow: 2px 2px 3px #999;
  z-index:100;
}

.my-float{
  margin-top:16px;
}
</style>

<script>
export default {
  name: 'AppFooter',
  props: {
    name: {
      type: String,
      default: ''
    },
    editorName: {
      type: String,
      default: ''
    },
    editorSiteUrl: {
      type: String,
      default: ''
    }
  },
  computed: {
    tahun: function() {
      return new Date().getFullYear();
    }
  }
}
</script>
