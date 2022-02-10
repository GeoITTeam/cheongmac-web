<!DOCTYPE html>
<html lang="ko">

<?php
$IMG_URL = 'https://cheongmac.blob.core.windows.net/intro-video';
?>

<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1"/>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=no"/>

    <meta name="description" content="서면역2번출구, 1:1 전문의진료, 하지정맥류, LAST치료법, 비수술적치료, 의료보험수술, 마취과 전문의 상주"/>
    <meta name="keywords" content="서면역2번출구, 1:1 전문의진료, 하지정맥류, LAST치료법, 비수술적치료, 의료보험수술, 마취과 전문의 상주"/>
    <meta property="og:title" content="청맥병원"/>
    <meta property="og:type" content="website"/>
    <meta property="og:image" content="https://cheongmac.blob.core.windows.net/common/img_root_og_img.png"/>
    <meta property="og:description" content="서면역2번출구, 1:1 전문의진료, 하지정맥류, LAST치료법, 비수술적치료, 의료보험수술, 마취과 전문의 상주"/>

    <title>청맥병원 | 청맥 소개</title>

    <link rel="icon" href="https://cheongmac.blob.core.windows.net/main/ic_main_favicon.ico" />

    <style>
        body { position: relative; margin: 0; padding: 0; box-sizing: border-box; width: 100%; height: 100vh; overflow: hidden; }
        video { width: 60%; object-fit: fill; }

        #doctors { position: relative; display: flex; width: 100%; height: 100vh; }
        #doctors .item { position: relative; flex: 1; height: 100%; display: flex; flex-direction: row; flex-wrap: nowrap; justify-content: center; align-items: flex-end; }
        #doctors .item:nth-child(even) { background-color: #f7f7f7; }
        #doctors .item .name { position: absolute; top: 6%; left: 50%; transform: translateX(-50%); width: 72%; }
        #doctors .item .doctor { width: 92%; object-fit: cover; }
        #videos { position: absolute; top: 0; left: 0; z-index: -1; opacity: 0; }
        #videos.view { opacity: 1; z-index: 1; width: 100%; height: 87%; display: flex; justify-content: center; align-items: center; }
    </style>
</head>

<body>

<section id="doctors">
    <div class="item" onclick="doctorSelect('park')">
        <img class="name" src="<?=$IMG_URL?>/park_name.svg">
        <img class="doctor" src="<?=$IMG_URL?>/park_photo.png">
    </div>
    <div class="item" onclick="doctorSelect('jeon')">
        <img class="name" src="<?=$IMG_URL?>/jeon_name.svg">
        <img class="doctor" src="<?=$IMG_URL?>/jeon_photo.png">
    </div>
    <div class="item" onclick="doctorSelect('jang')">
        <img class="name" src="<?=$IMG_URL?>/jang_name.svg">
        <img class="doctor" src="<?=$IMG_URL?>/jang_photo.png">
    </div>
    <div class="item" onclick="doctorSelect('kim')">
        <img class="name" src="<?=$IMG_URL?>/kim_name.svg">
        <img class="doctor" src="<?=$IMG_URL?>/kim_photo.png">
    </div>
</section>

<section id="videos">
    <video class="park" preload="auto" controls loop><source src="<?=$IMG_URL?>/park_video.mp4" type="video/mp4"></video>
    <video class="jeon" preload="auto" controls loop><source src="<?=$IMG_URL?>/jeon_video.mp4" type="video/mp4"></video>
    <video class="jang" preload="auto" controls loop><source src="<?=$IMG_URL?>/jang_video.mp4" type="video/mp4"></video>
    <video class="kim" preload="auto" controls loop><source src="<?=$IMG_URL?>/kim_video.mp4" type="video/mp4"></video>
</section>

<script>
    const doctorsObject = document.querySelector("#doctors");
    const videosObject = document.querySelector("#videos");
    const videosList = videosObject.querySelectorAll("video");

    function doctorSelect(selectedDoctor) {
        doctorsObject.remove();
        videosObject.classList.add("view");

        for (let i=0; i<videosList.length; i++) {
            if (!videosList[i].classList.contains(selectedDoctor)) {
                videosList[i].remove();
            }
        }

        videoFullscreenAndPlay();
    }

    function videoFullscreenAndPlay() {
        const currentVideo = document.querySelector("#videos video");

        if (currentVideo.requestFullscreen) {
            currentVideo.requestFullscreen();
        } else if (currentVideo.mozRequestFullScreen) { /* Firefox */
            currentVideo.mozRequestFullScreen();
        } else if (currentVideo.webkitRequestFullscreen) { /* Safari */
            currentVideo.webkitRequestFullscreen();
        } else if (currentVideo.msRequestFullscreen) { /* IE11 */
            currentVideo.msRequestFullscreen();
        }

        currentVideo.play();
    }
</script>
</body>
</html>