<template>
  <section class="m-t-80 p-b-150">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="page-error-404">404</div>
        </div>
        <div class="col-md-6">
          <div class="text-left">
            <h1 class="text-medium">Ooops, This Page Could Not Be Found!</h1>
            <p class="lead">The page you are looking for might have been removed, had its name changed, or is temporarily
              unavailable.</p>
            <div class="seperator m-t-20 m-b-20"></div>
            <router-link to="/index" class="btn btn-primary btn-rounded btn-lg">Ke Halaman Utama</router-link>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'NotFound'
}
</script>

<style scoped>
/* ----------------------------------------------------------------------
PAGE 404
-------------------------------------------------------------------------*/
.page-error-404 {
  color: rgb(245, 84, 10);
  display: block;
  font-size: 250px;
  font-weight: 800;
  line-height: 0.7; }

@media (max-width: 768px) {
  .page-error-404 {
    font-size: 100px;
    line-height: 0.8;
    margin-bottom: 20px;
  }
}

@media (max-width: 479px) {
  .page-error-404 {
    font-size: 50px;
    line-height: 0.8;
    margin-bottom: 20px;
  }
}
</style>

