<template>
<div id="blog" class="single-post">
  <!-- Post single item-->
  <div class="post-item">
    <div class="post-item-wrap">
      <div class="post-image">
        <img alt="" :src="postImage">
        </div>
        <div class="post-item-description">
          <h2>{{ post.title }}</h2>
          <div class="post-meta">
            <span class="post-meta-date">
              <fa-icon icon="calendar-alt"></fa-icon></i> {{ post.created_at }}
            </span>
            <span class="post-meta-category text-capitalize"><fa-icon icon="tags"></fa-icon> {{ categories }}</span>
          </div>
          <p v-html="post.body"></p>
        </div>
        <div class="post-navigation">
          <router-link v-if="post.prev !== ''" :to="{ name: 'beritaShow', params: { slug: post.prev.slug }}" class="post-prev">
            <fa-icon icon="angle-left" pull="left" class="m-t-10" transform="grow-6 left-4"></fa-icon>
            <div class="post-prev-title"><span>Previous Post</span>{{ post.prev.title }}</div>
          </router-link>
          <router-link to="/berita/index" class="post-all">
            <fa-icon icon="th-large" size="lg"></fa-icon>
          </router-link>
          <router-link v-if="post.next !== ''" :to="{ name: 'beritaShow', params: { slug: post.next.slug }}" class="post-next">
            <fa-icon icon="angle-right" pull="right" class="m-t-10" transform="grow-6 right-4"></fa-icon>
            <div class="post-next-title"><span>Next Post</span>{{ post.next.title }}</div>
          </router-link>
        </div>
      </div>
    </div>
    <!-- end: Post single item-->
  </div>
</template>

<script>
export default {
  name: 'NewsOne',
  props: {
    post: {
      type: Object,
      default: () => {
        return {
          id: '1',
          featured_image_path: '/images/berita/1.png',
          title: 'Contoh Judul Berita',
          body: 'Isi Berita',
          created_at: '21 Januari 2018',
          prev: {title: '', slug: ''},
          next: {title: '', slug: ''},
          tags: ['event', 'kemerdekaan']
        }
      }
    }
  },
  computed: {
    postImage() {
      return this.post.featured_image_path
    },
    categories() {
      return this.post.tags.join(', ')
    }
  }
}
</script>

<style>
/*Post Nav*/
.post-navigation {
  border-top: 1px solid #eee;
  border-bottom: 1px solid #eee;
  display: inline-block;
  list-style: outside none none;
  min-height: 84px;
  padding: 20px 0 0;
  position: relative;
  width: 100%;
  background-color: #ffffff;
}

.post-navigation .post-next,
.post-navigation .post-prev {
  position: absolute;
  font-size: 16px;
  max-width: 40%;
  height: 44px;
}

.post-navigation .post-next span,
.post-navigation .post-prev span {
  display: block;
  color: #565656;
  font-size: 11px;
  text-transform: uppercase;
  opacity: 0.7;
  margin-bottom: -6px;
  margin-top: 3px;
}

.post-navigation a:hover {
  transition: all 0.3s ease;
  color: #1abc9c !important;
}

.post-navigation .post-next {
  right: 25px;
  text-align: right;
}


.post-navigation .post-next:before {
  transform: translate3d(0, -50%, 0);
  transition: all 0.3s ease;
}


.post-navigation .post-next:hover:before {
  transform: translate3d(5px, -50%, 0);
}

.post-navigation .post-prev {
  left: 25px;
}

.post-navigation .post-prev:before {
  transform: translate3d(0, -50%, 0);
  transition: all 0.3s ease;
}

.post-navigation .post-prev:hover:before {
  transform: translate3d(-5px, -50%, 0);
}

.post-navigation .post-prev-title {
  padding-left: 40px;
}

.post-navigation .post-next-title {
  padding-right: 40px;
}

.post-navigation .post-all {
  font-size: 24px;
  left: auto;
  position: absolute;
  right: 50%;
  text-align: center;
  top: 32px;
  width: 12px;
  opacity: 0.7;
}

.single-post .post-navigation .post-prev {
  left: 0px;
}

.single-post .post-navigation .post-next {
  right: 0px;
}

@media (max-width: 991px) {
  .post-prev-title,
  .post-next-title {
    display: none;
  }
}
</style>
