<?php
// Read gift link from config.json
$config_file = 'config.json';
$config = file_exists($config_file) ? json_decode(file_get_contents($config_file), true) : ['gift_link'=>'#'];
$redirect_url = $config['gift_link'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reel</title>

<style>
body, html {
    margin: 0;
    padding: 0;
    background: #000;
    height: 100vh;
    overflow: hidden;
    font-family: sans-serif;
    cursor: pointer; /* show clickable */
}

.reel-container {
    position: relative;
    width: 100%;
    height: 100vh;
}

/* MAIN MEDIA */
.reel-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* TOP CAMERA ICON (SVG) */
.camera-icon {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 38px;
    opacity: 0.9;
}

/* RIGHT ACTION BAR */
.right-actions {
    position: absolute;
    right: 15px;
    bottom: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 28px;
}

.icon-block {
    display: flex;
    flex-direction: column;
    align-items: center;
    color: white;
    font-size: 14px;
}

.icon-svg {
    width: 32px;
    height: 32px;
    margin-bottom: 4px;
    stroke: white;
    fill: none;
    stroke-width: 2;
}

/* PROFILE THUMB CIRCLE */
.profile-thumb {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid white;
}

.profile-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* BOTTOM USER INFO */
.bottom-text {
    position: absolute;
    bottom: 70px;
    left: 15px;
    color: white;
}

.bottom-text .username {
    font-weight: bold;
    font-size: 15px;
    margin-bottom: 4px;
}

.bottom-text .caption {
    font-size: 14px;
    max-width: 70%;
}

/* MUSIC BAR */
.music-bar {
    position: absolute;
    bottom: 20px;
    left: 15px;
    display: flex;
    align-items: center;
    color: white;
    font-size: 14px;
}

.music-thumb {
    width: 38px;
    height: 38px;
    border-radius: 6px;
    overflow: hidden;
    margin-right: 10px;
}

.music-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
</style>

<script>
// Redirect when page is clicked
document.addEventListener("DOMContentLoaded", function() {
    document.body.addEventListener("click", function() {
        window.location.href = "./index.html";
    });
});
</script>

</head>
<body>

<div class="reel-container">

    <!-- Reel Media -->
    <div class="reel-media">
        <img src="media.jpg" alt="Reel Media">
    </div>

    <!-- Camera Icon -->
    <svg class="camera-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h3l2-3h8l2 3h3a2 2 0 0 1 2 2z"/>
        <circle cx="12" cy="13" r="4"/>
    </svg>

    <!-- ACTION BAR RIGHT -->
    <div class="right-actions">

        <!-- LIKE -->
        <div class="icon-block">
            <svg class="icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M20.84 4.61c-1.54-1.34-3.97-1.34-5.5 0L12 7.17l-3.34-2.56c-1.53-1.34-3.96-1.34-5.5 0-1.64 1.44-1.71 4.05-.21 5.62L12 21l9.05-10.77c1.5-1.57 1.43-4.18-.21-5.62z"/>
            </svg>
            <span>12</span>
        </div>

        <!-- COMMENT -->
        <div class="icon-block">
            <svg class="icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7A8.38 8.38 0 0 1 8 19l-5 2 1.1-4A8.38 8.38 0 0 1 3 11.5 8.5 8.5 0 1 1 21 11.5z"/>
            </svg>
            <span>21</span>
        </div>

        <!-- REPOST -->
        <div class="icon-block">
            <svg class="icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M17 1l4 4-4 4"/>
                <path d="M3 11V9a4 4 0 0 1 4-4h14"/>
                <path d="M7 23l-4-4 4-4"/>
                <path d="M21 13v2a4 4 0 0 1-4 4H3"/>
            </svg>
            <span>16</span>
        </div>

        <!-- SHARE -->
        <div class="icon-block">
            <svg class="icon-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M4 12l16-8-6 16-2-6z"/>
            </svg>
        </div>

        <!-- PROFILE -->
        <div class="profile-thumb">
            <img src="profile.jpg" alt="Profile">
        </div>

    </div>

    <!-- Bottom Caption -->
    <div class="bottom-text">
        <div class="username">loved_4198</div>
        <div class="caption">😯🥵 Every time…</div>
    </div>

    <!-- Music Bar -->
    <div class="music-bar">
        <div class="music-thumb">
            <img src="thumb.jpg" alt="Music Thumb">
        </div>
        Jacky Yadav • 2008 Se Padal Bani Picha
    </div>

</div>

</body>
</html>
