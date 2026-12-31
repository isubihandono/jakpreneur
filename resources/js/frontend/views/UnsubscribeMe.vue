<template>
  <div>
    <transition name="bounce" appear>
      <section class="m-t-80 p-b-150">
        <div class="container">
          <div class="row">
            <div class="col-md-12">
              <div class="text-center">
                <div class="page-error-404 p-b-30">Unsubscribe Newsletter</div>
                <h1 class="text-medium">Email anda telah dihapus dari Newsletter Jakpreneur!</h1>
                <p
                  class="h3"
                >Anda dapat langganan Newsletter Jakpreneur kembali kapanpun anda mau.</p>
                <div class="separator m-t-20 m-b-20"></div>
                <router-link
                  to="/index"
                  class="btn btn-primary btn-rounded btn-lg"
                >Ke Halaman Jakpreneur</router-link>
              </div>
            </div>
          </div>
        </div>
      </section>
    </transition>
  </div>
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
  font-size: 40px;
  font-weight: 600;
  line-height: 0.7;
}

@media (max-width: 768px) {
  .page-error-404 {
    font-size: 30px;
    line-height: 0.8;
    margin-bottom: 20px;
  }
}

@media (max-width: 479px) {
  .page-error-404 {
    font-size: 10px;
    line-height: 0.8;
    margin-bottom: 20px;
  }
}
</style>

