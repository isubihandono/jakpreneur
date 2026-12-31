<template>
  <div class="col-md-4">
    <div class="team-member">
      <div class="team-image">
        <img :src="program.icon">
      </div>
      <div class="team-desc">
        <h3>{{ program.title }}</h3>
        <p>{{ program.description }}</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProgramItem',
  props:{
    program: {
      type: Object,
      default: () => {
        return {
          icon: 'https://dummyimage.com/102x102/000000/fff.png&text=PKT',
          title: 'Program PKT',
          description: 'Penjelasan Program PKT.'
        }        
      }
    }
  },  
}
</script>

<style>
.team-image {
  width: 102px;
  height: 102px;
  margin: auto;
  object-fit: contain;
}
.team-desc {
  text-align: center;
}
</style>
