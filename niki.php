<?php
// File ini bisa disimpan sebagai niki.php
// Kalau pakai musik sendiri, taruh file musik (misalnya musik.mp3) di folder yang sama.
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Untuk Niki 💕</title>
  <style>
    body {
      font-family: 'Comic Sans MS', cursive, sans-serif;
      background: linear-gradient(135deg, #ff9a9e, #fad0c4);
      margin: 0;
      padding: 0;
      text-align: center;
      color: #333;
      overflow: hidden;
    }
    h1 {
      margin-top: 30px;
      font-size: 2em;
      color: #fff;
      text-shadow: 2px 2px #ff6f91;
    }
    button {
      margin: 10px;
      padding: 12px 20px;
      font-size: 1.2em;
      border: none;
      border-radius: 50%;
      background: #ff6f91;
      color: white;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #ff3f6f;
      transform: scale(1.2);
    }
    .popup {
      display: none;
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      z-index: 1000;
      max-width: 80%;
    }
    .popup h2 {
      color: #ff6f91;
    }
    .close {
      margin-top: 15px;
      padding: 10px 20px;
      background: #ff9a9e;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }
    .emoji {
      font-size: 2em;
      animation: bounce 1s infinite;
    }
    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
    /* Animasi love jatuh */
    .love {
      position: fixed;
      top: -50px;
      font-size: 24px;
      color: red;
      animation: fall 5s linear infinite;
    }
    @keyframes fall {
      0% { transform: translateY(-50px); opacity: 1; }
      100% { transform: translateY(100vh); opacity: 0; }
    }
    /* Dark mode */
    .dark {
      background: #222;
      color: #eee;
    }
    .dark h1 {
      color: #ff6f91;
      text-shadow: none;
    }
  </style>
</head>
<body>
  <h1>Hai Niki 💕</h1>
  <p>Play dulu lagunya terus klik nih  😘</p>

  <!-- Tombol interaktif -->
  <button onclick="showPopup('gombal')">💌</button>
  <button onclick="showPopup('lucu')">😂</button>
  <button onclick="showPopup('spesial')">🌹</button>
  <button onclick="randomGombal()">🎲</button>
  <button onclick="surprise()">📸</button>
  <button onclick="toggleDarkMode()">🌙</button>

  <!-- Tombol Musik -->
  <div style="margin-top:20px;">
    <button onclick="playMusic()">▶️</button>
    <button onclick="pauseMusic()">⏸️</button>
  </div>

  <!-- Audio -->
  <audio id="music" loop>
    <source src="sinarengan.mp3" type="audio/mpeg">
  </audio>

  <!-- Popup Gombal -->
  <div id="gombal" class="popup">
    <h2>Gombalan untuk Niki 💖</h2>
    <p>Kalau kamu bintang, aku mau jadi langit... biar bisa selalu jadi tempatmu bersinar ✨</p>
    <span class="emoji">😍</span><br>
    <button class="close" onclick="closePopup('gombal')">Tutup</button>
  </div>

  <!-- Popup Lucu -->
  <div id="lucu" class="popup">
    <h2>dengerin nih sayangg</h2>
    <p>lamun turu nuh ajo bengi bengiiii</p>
    <span class="emoji"></span><br>
    <button class="close" onclick="closePopup('lucu')">Tutup</button>
  </div>

  <!-- Popup Spesial -->
  <div id="spesial" class="popup">
    <h2>Pesan Spesial 🌹</h2>
    <p>Niki, kamu itu alasan kenapa aku selalu senyum tiap hari 💕</p>
    <span class="emoji">🥰</span><br>
    <button class="close" onclick="closePopup('spesial')">Tutup</button>
  </div>

  <!-- Popup Random Gombal -->
  <div id="random" class="popup">
    <h2>Gombalan Acak 💌</h2>
    <p id="randomText"></p>
    <span class="emoji">💖</span><br>
    <button class="close" onclick="closePopup('random')">Tutup</button>
  </div>

  <!-- Popup Surprise -->
  <div id="surprisePopup" class="popup">
    <h2>Surprise 🎉</h2>
    <img src="IMG_1707.JPG" alt="Surprise" style="border-radius:2px;">
    <p>sapooo nguuu 💕</p>
    <button class="close" onclick="closePopup('surprisePopup')">Tutup</button>
  </div>

  <script>
    function showPopup(id) {
      document.getElementById(id).style.display = 'block';
    }
    function closePopup(id) {
      document.getElementById(id).style.display = 'none';
    }
    function randomGombal() {
      const gombalan = [
        "Kalau aku jadi hujan, aku mau turun di hatimu 🌧️❤️",
        "Kamu itu kayak wifi, bikin hidupku selalu terhubung 📶💕",
        "Niki, senyummu lebih manis dari es krim 🍦💖",
        "Kalau aku jadi kamera, aku mau fokus ke kamu terus 📸😍"
      ];
      const randomText = gombalan[Math.floor(Math.random() * gombalan.length)];
      document.getElementById("randomText").innerText = randomText;
      showPopup("random");
    }
    function surprise() {
      showPopup("surprisePopup");
    }
    function toggleDarkMode() {
      document.body.classList.toggle("dark");
    }
    // Animasi love jatuh
    setInterval(() => {
      const heart = document.createElement("div");
      heart.className = "love";
      heart.innerText = "❤️";
      heart.style.left = Math.random() * window.innerWidth + "px";
      document.body.appendChild(heart);
      setTimeout(() => heart.remove(), 5000);
    }, 1000);

    // Musik Play/Pause
    function playMusic() {
      document.getElementById("music").play();
    }
    function pauseMusic() {
      document.getElementById("music").pause();
    }
  </script>
</body>
</html>
