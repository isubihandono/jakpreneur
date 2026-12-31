<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
  integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
  <div class="d-flex justify-content-center align-items-center flex-column">
    <div class="logo-ig mt-5 pt-4" style="width:80px;">
      <img src="/assets/jakpreneur/instagram-black.svg">
    </div>
    <div class="mt-5 mb-3 text-center mx-3">
      @if(session('status')['status'])
        <div class="alert alert-success">
          {{ session('status')['message'] }}
        </div>
      @else
        <div class="alert alert-danger">
          <strong>{{ session('status')['message'] }}</strong>
          <div style="font-size: .8rem">{{ session('status')['messageAPI'] }}</div>
        </div>
      @endif
    </div>

    <div class="text-muted mt-3" id="close-timer" style="font-size: .8rem;">
      Akan tertutup otomatis dalam 8 detik
    </div>
    <div class="text-info mt-4" onclick="window.close()" style="cursor:pointer;font-size: .8rem;">
      Tutup
    </div>
  </div>
  <script>
      let timeleft = 8
      setTimeout(function() { window.close();}, 8000);
      new Promise((resolve, reject) => {
        var countdownTimer = setInterval(() => {
          timeleft--;

          document.getElementById('close-timer').innerHTML = `Akan tertutup otomatis dalam <span class="font-weight-bold text-dark">${timeleft}</span> detik`;

          if (timeleft <= 0) {
            clearInterval(countdownTimer);
            resolve(true);
          }
        }, 1000);
      });
  </script>
</body>
</html>
