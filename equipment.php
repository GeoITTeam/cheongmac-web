<link href="<?=ST_MAIN_URL?>/ic_main_favicon.ico" rel="icon">
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/equipment.css">
<script type="text/javascript" src="<?=JS_URL?>/jquery-1.11.3.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<div class="wrap">
    <div class="container">
        <div class="content logo pc"><img src="<?=ST_COMMON_URL?>/img_equipment_logo.png"></div>
        <div class="content logo mobile"><img src="<?=ST_COMMON_URL?>/img_equipment_logo_m.png"></div>
        <div class="content main">
            <video id="intro_video" src="<?=ST_VIDEO_URL?>/equipment_intro_video.mp4" controls muted autoplay></video>
            <div class="option_box">
                <div class="icon mute"></div>
                <div class="icon fullscreen"></div>
            </div>
        </div>
        <div class="content more">
            <p class="title">다른 영상 보기</p>
            <div class="swiper video_slide">
                <div class="swiper-wrapper">
                    <div class="swiper-slide" data-url="tDnMaC4K0aA">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity1.png"></div>
                        <p>12화 혈관주사 하나로 하지정맥류를 치료한다? 큰일날 소리! [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="oG8QmkdjHBU">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity2.png"></div>
                        <p>1화 드디어 올 것이 왔다! 병원 습격, 혈관구조대 결성의 순간 [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="QtInRlKb9BU">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity3.png"></div>
                        <p>18화 하지정맥류 진료지침서 요.점.만 짚어드립니다 (feat. 혈관주사치료의 부작용) [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="vn9SOVw7kNs">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity4.png"></div>
                        <p>9화 새로운 하지정맥류 치료법 등장 [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="edX9l79ZkOA">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity5.png"></div>
                        <p>특별편: 당신에게 알맞은 하지정맥류 치료는? [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="XOkq6-Qg8Qc">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity6.png"></div>
                        <p>10화 숨어있는 하지정맥류, 남자들은 잘 몰라요?! [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="01dBdSk7wRM">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity7.png"></div>
                        <p>특별편: 당신이 몰랐던 열 하나의 흔적 [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="ENITepKsR-0">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity8.png"></div>
                        <p>2화 15년째 혈관만 보던 혈관 덕후가 유튜브를 시작했다고? [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="BKpmAwOfKCY">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity9.png"></div>
                        <p>13화 하지정맥류 치료보다 더 중요한 것은? 혈관구조대원 인터뷰 현장 [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="z8-TCaUXcV4">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity10.png"></div>
                        <p>16화 하지정맥류와 코로나, 하지정맥류 환자도 코로나 백신 맞아도 될까요? 코로나 항체검사도 궁금하다면 [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="UKJzRpd44I0">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity11.png"></div>
                        <p>6화 정맥촬영 중 우연히 간암 발견?!! [혈관구조대]</p>
                    </div>
                    <div class="swiper-slide" data-url="qgr9_yckWa0">
                        <div class="img_area"><img src="<?=ST_COMMON_URL?>/img_equipment_popularity12.png"></div>
                        <p>특별편: 드디어 일냈다! 하지정맥류 수술 3만례 돌파 [혈관구조대]</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="notice_wrap">
    <div class="notice_container">
        <div class="notice_content"><span class="timer">3</span>초 후 <strong>청맥병원 홈페이지로 이동</strong>됩니다.</div>
        <div class="notice_btn_list">
            <button class="notice_ok" onclick="location.href='https://yeshazi.com/04/02.php'">확인</button>
            <button class="notice_close" onclick="notice_close()">닫기</button>
        </div>
    </div>
</div>
<div class="video_modal">
    <span class="modal_close_btn">&Cross;</span>
    <div class="modal_content"></div>
</div>
<div class="video_modal_bg"></div>
<script src="<?=JS_URL?>/equipment.js"></script>