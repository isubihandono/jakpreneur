<template>
  <div class="post-item post-item-border post-item-shadow">
    <div class="post-item-wrap">
      <div class="post-image">
        <router-link :to="postUrl">
          <img alt="" :src="postImage">
        </router-link>
      </div>
      <div class="post-item-description">
        <span class="post-meta-date"><fa-icon icon="calendar-alt"></fa-icon> {{ post.created_at }}</span>
        <h2>
          <router-link :to="postUrl">{{ post.title }}</router-link>
        </h2>
        <p>{{ post.summary }}</p>
        <router-link :to="postUrl" class="item-link">Read More <fa-icon icon="arrow-right"></fa-icon></router-link>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'NewsItem',
  props:{
    post: {
      type: Object,
      default: () => {
        return {
          id: '1',
          slug: '',
          thumbnail_image_path: '/images/berita/1.png',
          title: 'Contoh Judul Berita',
          summary: 'Penjelasan singkat dari berita .Penjelasan singkat dari berita .Penjelasan singkat dari berita .Penjelasan singkat dari berita .Penjelasan singkat dari berita .',
          created_at: '21 Januari 2018'
        }        
      }
    }
  },
  computed:{
    postUrl(){
      return '/berita/show/'+this.post.slug
    },
    postImage(){
      return this.post.thumbnail_image_path
    }
  }
}
</script>

<style scoped>
.post-item .post-item-wrap {
  background-color: #ffffff;
  position: relative;
  overflow: hidden;
}
.post-item-shadow {
  box-shadow: none;
}

.post-item-order {
  border: none;
}

.post-item-shadow .post-item-wrap {
    box-shadow: 0 1px 10px #efefef !important;
}

.post-item-border .post-item-wrap {
  border: 1px solid #f2f2f2; 
}

</style>
