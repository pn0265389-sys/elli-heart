<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Trái Tim Lấp Lánh</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      background: radial-gradient(circle at center, #2b002b, #000);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      font-family: 'Dancing Script', cursive;
    }

    @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap');

    /* Tim chính */
    .heart {
      font-size: 180px;
      color: #ff69b4;
      animation: pulse 1.5s infinite ease-in-out;
      filter: drop-shadow(0 0 15px #ff69b4)
              drop-shadow(0 0 30px #ff1493)
              drop-shadow(0 0 60px #ff69b4);
      position: relative;
      z-index: 10;
    }

    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.15); }
    }

    /* Tim treo */
    .small-heart {
      position: absolute;
      color: #ff69b4;
      font-size: 40px;
      filter: drop-shadow(0 0 5px #ff69b4);
      animation: float 3s infinite ease-in-out alternate;
    }

    @keyframes float {
      from { transform: translateY(0); }
      to   { transform: translateY(15px); }
    }

    /* Chữ neon */
    .message {
      font-size: 4.5rem; /* to hơn */
      color: #ff69b4;
      margin-top: 20px;
      text-shadow:
        0 0 15px #ff69b4,
        0 0 30px #ff1493,
        0 0 50px #ff69b4,
        0 0 80px #ff1493,
        0 0 120px #ff69b4;
      animation: glow 1.5s infinite alternate, flicker 3s infinite;
      position: relative;
      z-index: 10;
    }

    @keyframes glow {
      from {
        text-shadow:
          0 0 20px #ff69b4,
          0 0 40px #ff1493,
          0 0 80px #ff69b4;
      }
      to {
        text-shadow:
          0 0 30px #ff1493,
          0 0 60px #ff69b4,
          0 0 120px #ff1493;
      }
    }

    @keyframes flicker {
      0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% { opacity: 1; }
      20%, 24%, 55% { opacity: 0.7; }
    }

    /* Phản chiếu chữ */
    .reflection {
      font-size: 4.5rem; /* to hơn theo chữ chính */
      color: #ff69b4;
      opacity: 0.3;
      transform: scaleY(-1);
      margin-top: 5px;
      background: linear-gradient(to bottom, rgba(255,105,180,0.5), rgba(0,0,0,0));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Hạt sáng */
    .sparkle {
      position: absolute;
      width: 4px;
      height: 4px;
      background: #fff;
      border-radius: 50%;
      opacity: 0.8;
      animation: twinkle 3s infinite ease-in-out;
    }

    @keyframes twinkle {
      0%,100% { opacity: 0.2; transform: scale(0.6); }
      50%     { opacity: 1; transform: scale(1.2); }
    }
  </style>
</head>
<body>
  <!-- Tim treo -->
  <div class="small-heart" style="top:10%; left:20%;">❤</div>
  <div class="small-heart" style="top:15%; left:40%;">❤</div>
  <div class="small-heart" style="top:8%; left:60%;">❤</div>
  <div class="small-heart" style="top:12%; left:75%;">❤</div>
  <div class="small-heart" style="top:18%; left:50%;">❤</div>

  <!-- Tim chính -->
  <div class="heart">❤</div>

  <!-- Chữ neon -->
  <div class="message">I LOVE YOU</div>
  <div class="reflection">I LOVE YOU</div>

  <script>
    // Tạo hạt sáng lung linh nền
    const numSparkles = 100;
    for (let i = 0; i < numSparkles; i++) {
      const s = document.createElement('div');
      s.classList.add('sparkle');
      s.style.top = Math.random() * 100 + 'vh';
      s.style.left = Math.random() * 100 + 'vw';
      s.style.animationDelay = (Math.random() * 3) + 's';
      document.body.appendChild(s);
    }
  </script>
</body>
</html>
