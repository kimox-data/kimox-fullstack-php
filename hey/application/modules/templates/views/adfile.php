<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Expandable Ad</title>
  <style>
    * {
      box-sizing: border-box;
    }
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
      background: #f0f0f0;
    }
    .ad-container {
      max-width: 400px;
      background: white;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      cursor: pointer;
      transition: max-height 0.3s ease-in-out;
    }
    .ad-header {
      display: flex;
      align-items: center;
    }
    .ad-image {
      width: 40%;
    }
    .ad-image img {
      width: 100%;
      height: auto;
    }
    .ad-content {
      padding: 10px;
      width: 60%;
    }
    .ad-title {
      font-size: 16px;
      font-weight: bold;
      margin: 0;
    }
    .cta-button {
      margin-top: 10px;
      padding: 8px 16px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 20px;
      font-size: 14px;
      cursor: pointer;
    }
    .ad-expanded {
      display: none;
      padding: 15px;
      background: #f9f9f9;
      font-size: 14px;
      border-top: 1px solid #ccc;
    }
    .ad-container.expanded .ad-expanded {
      display: block;
    }
  </style>
</head>
<body>

<div class="ad-container" onclick="toggleAd(this)">
  <div class="ad-header">
    <div class="ad-image">
      <img src="https://via.placeholder.com/150" alt="Ad Image">
    </div>
    <div class="ad-content">
      <p class="ad-title">Boost Your Online Presence</p>
      <button class="cta-button">Get Started</button>
    </div>
  </div>
  <div class="ad-expanded">
    We build modern websites, web apps, and offer tech services tailored to your business needs. Let’s build something amazing together.
  </div>
</div>

<script>
  function toggleAd(ad) {
    ad.classList.toggle("expanded");
  }
</script>

</body>
</html>
