<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <title>Pemeliharaan Sistem - Jakpreneur</title>

  <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">

  <!-- Bootstrap core CSS -->
  <style>
    html,
    body {
      height: 100%;
    }

    body {
      font-family: 'Poppins';
      background-color: #fff;
      color: rgb(49, 38, 81);
    }

    p {
      margin-bottom: .7rem;
    }

    .title {
      font-size: 2.2rem;
      font-weight: 600;
    }

    .description {
      font-size: .9rem;
      font-weight: 400;
    }
    .myteam {
      font-size: .68rem;
      font-style: italic;
      color: #444262;
    }
    .copyright {
      margin-top: .5rem;
      color: #83829A;
      font-size: .78rem;
    }
    .brand {
      color: #FF7754;
      font-weight: 500;
    }

    .center {
      margin: 0 auto;
      text-align: center;
      width: 90%;
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
    }

    #canvas {
      background-color: #fff;
      z-index: -1;
    }
    #canvas canvas {
      -webkit-user-select: none;
        -moz-user-select: none;
          -ms-user-select: none;
              user-select: none;
    }
  </style>
</head>

<body class="text-center">
  <div class="container">
    <div class="center animated fadeIn" id="canvas"></div>
    <img class="mb-1" src="/assets/jakpreneur/logo-jakpreneur-box.png" alt="" width="90">
    <div class="title mx-auto mb-2 w-75">Sedang Dalam Perbaikan</div>
    <div class="description mx-auto w-75">
      <p>Dalam upaya kami meningkatkan kualitas layanan.<br>
      <span class="brand">Jakpreneur</span> saat ini sedang melakukan pemeliharaan sistem.</p>
      <p>Mohon maaf atas ketidaknyamanannya.</p>
      <p>Terimakasih atas pengertiannya.</p>
      <small class="myteam">— Tim <span class="brand">Jakpreneur</span></small>
    </div>
    <img src="/assets/jakpreneur/illustration/maintenance.svg" alt="" width="320">
    <div class="p-4 copyright small text-muted">&copy; 2021 <span class="brand">Jakpreneur</span></div>
  </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
/* ---- particles.js config ---- */
particlesJS("canvas", {
  "particles": {
    "number": {
      "value": 200,
      "density": {
        "enable": true,
        "value_area": 800
      }
    },
    "color": {
      "value": "#FF7754"
    },
    "shape": {
      "type": "circle",
    },
    "opacity": {
      "value": 0,
      "random": false
    },
    "size": {
      "value": 2,
      "random": true,
      "anim": {
        "enable": false
      }
    },
    "line_linked": {
      "enable": true,
      "color": "#FF7754",
      "opacity": 0.3
    },
    "move": {
      "enable": true,
      "speed": 2,
      "direction": "none",
      "random": true,
      "straight": false,
      "out_mode": "out",
      "bounce": false,
      "attract": {
        "enable": false,
        "rotateX": 600,
        "rotateY": 1200
      }
    }
  },
  "interactivity": {
    "detect_on": "canvas",
    "events": {
      "onhover": {
        "enable": true,
        "mode": "bubble"
      },
      "onclick": {
        "enable": false
      },
      "resize": true
    },
    "modes": {
      "bubble": {
        "distance": 200,
        "size": 2,
        "duration": 2,
        "opacity": 1,
        "speed": 3
      }
    }
  },
  "retina_detect": true
});
</script>
</html>
