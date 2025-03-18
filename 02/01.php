<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<style>
    /* S -- swiper css 통일 필요 */
    .swiper { width: 100%; height: 100%; }
    .swiper-container { position: relative; overflow: hidden; width: 100%; }
    .swiper-wrapper { cursor: default !important; }
    .swiper-3d, .swiper-3d.swiper-css-mode .swiper-wrapper { perspective: unset; }
    .swiper-pointer-events { position: relative; overflow: hidden; }
    .swiper-button-next, .swiper-rtl .swiper-button-prev { right: 0; }
    .swiper-button-prev, .swiper-rtl .swiper-button-next { left: 0; }
    .swiper-button-next, .swiper-button-prev { width: 42px; height: 64px; background-color: #ffffff; }
    .swiper-button-next:after, .swiper-button-prev:after { font-size: 14px; color: #848283; }
    h1, h2 { line-height: 1; }
    /* E -- swiper css 통일 필요 */
</style>
<!-- pc_layout -->
<div class="pc_layout">
    <div class="doctors_wrap">
        <div class="doctors_container">
            <ul class="content">
                <div class="subject">
                    <li>
                        <div class="item theme_wh" data-cont=".item_2">
                            <h1 class="title">의료진 소개</h1>
                            <p class="desc">환자의 삶을 재건하는 청맥병원의
                                전문의 6인을 소개합니다.
                            </p>
                            <ul class="hashtag">
                                <li onclick="doctor_direct('random')">#외과전문의</li>
                                <li onclick="doctor_direct('lee')">#마취과전문의</li>
                                <li onclick="doctor_direct('bae')">#영상의학과전문의</li>
                            </ul>
                        </div>
                    </li>

                    <div class="optionBox pointer">
                        <div class="doctorMatchIcon" onclick="doctors_modal_open('recommendation')">
                            <img src="https://cheongmac.blob.core.windows.net/page0201/doctorMatchIcon.png" alt="https://cheongmac.blob.core.windows.net/page0201/doctorMatchIcon.svg" />
                        </div>
                    </div>
                </div>
                <div class="introduce">
                    <div class="introduce_item item_2">
                        <div class="row">
                            <div class="swiper doctor_view">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="line">
                                            <div class="doctor_item park" onclick="doctor_detail('pc', 'park')">
                                                <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_park.png" />
                                                <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_park_c.png" />
                                                <div class="profile">
                                                    <p>박용범<span>원장 /혈관외과</span></p>
                                                    <button><i class="xi-plus-thin"></i></button>
                                                </div>
                                            </div>
                                            <div class="doctor_item jang" onclick="doctor_detail('pc', 'jang')">
                                                <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jang.png" />
                                                <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jang_c.png" />
                                                <div class="profile">
                                                    <p>장지란<span>원장 /혈관외과</span></p>
                                                    <button><i class="xi-plus-thin"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="line">
                                            <!--
                                            <div class="doctor_item k_im" onclick="doctor_detail('pc', 'k_im')">
                                                <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_k_im.png" />
                                                <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_k_im_c.png" />
                                                <div class="profile">
                                                    <p>김_대중<span>원장 /혈관외과</span></p>
                                                    <button><i class="xi-plus-thin"></i></button>
                                                </div>
                                            </div>
                                            -->
                                            <div class="doctor_item jeon" onclick="doctor_detail('pc', 'jeon')">
                                                <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jeon.png" />
                                                <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jeon_c.png" />
                                                <div class="profile">
                                                    <p>전진원<span>원장 /혈관외과</span></p>
                                                    <button><i class="xi-plus-thin"></i></button>
                                                </div>
                                            </div>
                                            <div class="doctor_item byun" onclick="doctor_detail('pc', 'byun')">
                                                <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_byun.png" />
                                                <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_byun_c.png" />
                                                <div class="profile">
                                                    <p>변승재<span>원장 /혈관외과</span></p>
                                                    <button><i class="xi-plus-thin"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="line">
                                            <div class="doctor_item lee" onclick="doctor_detail('pc', 'lee')">
                                                <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_lee.png" />
                                                <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_lee_c.png" />
                                                <div class="profile">
                                                    <p>이희경<span>원장 /마취통증의학과</span></p>
                                                    <button><i class="xi-plus-thin"></i></button>
                                                </div>
                                            </div>
                                            <div class="doctor_item bae" onclick="doctor_detail('pc', 'bae')">
                                                <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_bae.png" />
                                                <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_bae_c.png" />
                                                <div class="profile">
                                                    <p>배병호<span>원장 /영상의학과</span></p>
                                                    <button><i class="xi-plus-thin"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="detail_layout">
                                            <div class="top">
                                                <div class="img_slide">
                                                    <div class="swiper-container doctor_img_slide">
                                                        <div class="swiper-wrapper">
                                                            <div class="swiper-slide flexible_video"></div>
                                                            <div class="swiper-slide flexible_photo"></div>
                                                        </div>
                                                        <div class="swiper-button-next"></div>
                                                        <div class="swiper-button-prev"></div>
                                                    </div>
                                                </div>
                                                <div class="career">
                                                    <div class="name">
                                                        <p>부산청맥병원</p>
                                                        <div class="main">
                                                            <h1><strong class="flexible_name"></strong>원장</h1>
                                                            <span onclick="modal_open('modal_telephone')">예약하기</span>
                                                        </div>
                                                    </div>

                                                    <div class="detail">
                                                        <div class="flexible_career"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bottom">
                                                <div class="bottom_thumbnail park" onclick="doctor_detail('pc', 'park')">
                                                    <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_park.png">
                                                    <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_park_c.png" />
                                                    <p>원장 <strong>박용범</strong></p>
                                                    <span>외과 전문의</span>
                                                </div>
                                                <div class="bottom_thumbnail jang" onclick="doctor_detail('pc', 'jang')">
                                                    <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jang.png">
                                                    <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jang_c.png" />
                                                    <p>원장 <strong>장지란</strong></p>
                                                    <span>외과 전문의</span>
                                                </div>
                                                <!--
                                                <div class="bottom_thumbnail k_im" onclick="doctor_detail('pc', 'k_im')">
                                                    <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_k_im.png">
                                                    <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_k_im_c.png" />
                                                    <p>원장 <strong>김_대중</strong></p>
                                                    <span>외과 전문의</span>
                                                </div>
                                                -->
                                                <div class="bottom_thumbnail jeon" onclick="doctor_detail('pc', 'jeon')">
                                                    <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jeon.png">
                                                    <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_jeon_c.png" />
                                                    <p>원장 <strong>전진원</strong></p>
                                                    <span>외과 전문의</span>
                                                </div>
                                                <div class="bottom_thumbnail byun" onclick="doctor_detail('pc', 'byun')">
                                                    <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_byun.png">
                                                    <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_byun_c.png" />
                                                    <p>원장 <strong>변승재</strong></p>
                                                    <span>혈관외과 전문의</span>
                                                </div>
                                                <div class="bottom_thumbnail lee" onclick="doctor_detail('pc', 'lee')">
                                                    <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_lee.png">
                                                    <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_lee_c.png" />
                                                    <p>원장 <strong>이희경</strong></p>
                                                    <span>마취통증의학과</span>
                                                </div>
                                                <div class="bottom_thumbnail bae" onclick="doctor_detail('pc', 'bae')">
                                                    <img class="person" src="<?=ST_CONTENTS_URL?>/page_2_1_2_bae.png">
                                                    <img class="character" src="<?=ST_CONTENTS_URL?>/page_2_1_2_bae_c.png" />
                                                    <p>원장 <strong>배병호</strong></p>
                                                    <span>영상의학과원장</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ul>
        </div>
        <div class="content_bg">
            <div class="bg_item item_1"></div>
            <div class="bg_item item_2"></div>
            <div class="bg_item item_3"></div>
        </div>
    </div>
</div>
<!-- m_layout -->
<div class="m_layout">
    <div class="outer doctors">
        <div class="inner">
            <div class="content">
                <div class="title">
                    <h3>medical team</h3>
                    <h1>의료진 소개</h1>
                </div>
                <div class="doctors_box intro" onclick="m_doctor_detail()">
                    <span class="for_u"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_m_foru_icon.svg">당신을 위한 의료진</span>
                    <div class="flexible_photo"></div>
                    <div class="introduction">
                        <div class="desc">
                            <div class="title">
                                <h1><strong class="flexible_name">박용범</strong>원장</h1>
                                <p class="flexible_say"></p>
                            </div>
                            <div class="icon"></div>
                        </div>
                        <div class="flexible_hashtag"></div>
                    </div>
                </div>
                <div class="doctors_box detail">
                    <span class="for_u"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_m_foru_icon.svg">당신을 위한 의료진</span>
                    <div class="flexible_video">
                        <video src="<?=ST_UPLOAD_URL?>/jeon.mp4" poster="<?=ST_UPLOAD_URL?>/jeon.jpg" controls></video>
                    </div>
                    <div class="career">
                        <div class="name">
                            <p>부산청맥병원</p>
                            <div class="main">
                                <h1><strong class="flexible_name"></strong>원장</h1>
                                <span onclick="modal_open('modal_telephone')">예약하기</span>
                            </div>
                        </div>

                        <div class="detail">
                            <div class="desc flexible_career"><p>전남대학교 의과대학 졸업</p><p>전남대학교 혈관외과 전임의</p><p>대한외과학회 평생회원</p><p>대한혈관외과학회 정회원</p></div>
                        </div>
                    </div>
                </div>
                <div class="title">
                    <h2>다른 의료진 보기</h2>
                </div>
                <div class="another">
                    <div class="swiper-container doctors_list">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide flexible_img park" onclick="doctor_detail('m', 'park')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_2_park_c.png"><div class="name"><b>박용범</b> 원장</div></div>
                            <div class="swiper-slide flexible_img jang" onclick="doctor_detail('m', 'jang')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_2_jang_c.png"><div class="name"><b>장지란</b> 원장</div></div>
                            <!-- <div class="swiper-slide flexible_img k_im" onclick="doctor_detail('m', 'k_im')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_2_k_im_c.png"><div class="name"><b>김_대중</b> 원장</div></div> -->
                            <div class="swiper-slide flexible_img jeon" onclick="doctor_detail('m', 'jeon')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_2_jeon_c.png"><div class="name"><b>전진원</b> 원장</div></div>
                            <div class="swiper-slide flexible_img byun" onclick="doctor_detail('m', 'byun')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_2_byun_c.png"><div class="name"><b>변승재</b> 원장</div></div>
                            <div class="swiper-slide flexible_img lee" onclick="doctor_detail('m', 'lee')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_2_lee_c.png"><div class="name"><b>이희경</b> 원장</div></div>
                            <div class="swiper-slide flexible_img bae" onclick="doctor_detail('m', 'bae')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_2_bae_c.png"><div class="name"><b>배병호</b> 원장</div></div>
                        </div>
                        <div class="swiper-scrollbar"></div>
                    </div>
                </div>

                <button class="mobileDoctorMatchButton" onclick="doctors_modal_open('recommendation')">
                    <p>
                        <span>나에게 맞는 의료진 찾기</span>
                        <span>></span>
                    </p>
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    function getParameterByName(name) { name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]"); let regex = new RegExp("[\\?&]" + name + "=([^&#]*)"), results = regex.exec(location.search); return results == null ? "" : decodeURIComponent(results[1].replace(/\+/g, " ")); }

    // mobile init
    $(document).ready(function(){
        let divece_width = window.innerWidth;
        let patId = getParameterByName('doctor');

        if ( divece_width <= '1140' ) { // mobile
            if ( patId ) {
                setTimeout(()=>{
                    doctor_detail('m', patId);
                }, 300);
            } else {
                const doctors = ["park", "jeon", "jang", "byun", "bae", "lee"];
                let randomDoctorSelecter = Math.floor(Math.random()*doctors.length);
                doctor_detail('m', doctors[randomDoctorSelecter], 'no');
            }
        } else { // pc
            if ( patId ) {
                doctor_direct(patId);
            }
        }
    });

    // swiper slide
    let doctor_view = new Swiper(".doctor_view", {
        grabCursor: false,
        touchRatio: 0,
        effect: "creative",
        creativeEffect: {
            prev: {
                shadow: false,
                origin: "left center",
                translate: ["-5%", 0, -200],
                rotate: [0, 100, 0],
            },
            next: {
                origin: "right center",
                translate: ["5%", 0, -200],
                rotate: [0, -100, 0],
            },
        },
    });
    let doctor_img_slide = new Swiper(".doctor_img_slide", {
        loop: false,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
    const doctorCareerSlideLength = 8;
    let doctor_career_slide = new Swiper(".doctor_career_slide", {
        touchRatio: 0,
        allowTouchMove: true,
        grabCursor: false,
        effect: 'fade',
        on: {
            activeIndexChange: function () {
                $('.timeline').removeClass('start');
                setTimeout(function () {
                    $('.timeline').addClass('start');
                }, 100);

                $('.count_now').removeClass('anime');
                setTimeout(function () {
                    $('.count_now').addClass('anime');
                }, 100);
                $('.count_now').text(this.realIndex + 1);


                if ( this.realIndex + 1 === doctorCareerSlideLength) {
                    doctors_modal_open('career');
                }
            },
        }
    });
    const menus_slide_length = document.querySelectorAll('.menus_slide .swiper-slide').length / 2;
    let menus_slide = new Swiper(".menus_slide", {
        slidesPerView: 3,
        loop: true,
        direction: "vertical",
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        on: {
            activeIndexChange: function (event) {
                const index = event.realIndex % menus_slide_length;
                $('.explain').removeClass('active');
                $('.intro_bg').removeClass('active');

                $('.active_' + index ).addClass('active');

            }
        },
    });
    let doctor_list = new Swiper(".doctors_list", {
        slidesPerView: "auto",
        loopedSlides: 4,
        spaceBetween : 20,
        scrollbar: {
            el: ".swiper-scrollbar",
            hide: false,
        },
    });

    // doctor_select event
    function doctor_detail(device, doctor, move_option) {
        let name = '';
        let career = [];
        let say = '';
        let hashtag = [];

        if ( doctor == 'park' ) {
            name = '박용범';
            career.push('부산대학교 의과대학 졸업');
            career.push('양산부산대학교병원 혈관외과');
            career.push('부산 메리놀병원 외과 및 혈관외과');
            career.push('국군 수도병원 혈관외과');
            career.push('미국정맥학회 회원');
            career.push('대한혈관외과학회 학술위원');
            career.push('대한혈관외과학회 기획위원');
            career.push('대한혈관외과학회 정회원');
            career.push('대한정맥학회 정회원/이사');
            career.push('대한외과학회 평생회원');
            say = '"끊임없는 연구와 실현, 혈관 치료의 지표를 제시합니다."';
            hashtag.push('#하지정맥류');
            hashtag.push('#디테일한설명');
            hashtag.push('#공감능력多');
        }
        if ( doctor == 'jang' ) {
            name = '장지란';
            career.push('부산대학교 의과대학 졸업');
            career.push('메리놀병원 혈관외과(신장이식센터)');
            career.push('대한외과학회 평생회원');
            career.push('대한정맥학회 정회원');
            career.push('대한혈관외과학회 회원');
            career.push('대한임상초음파학회 정회원');
            say = '"환자의 상태를 잘 아는 것이 가장 중요합니다."';
            hashtag.push('#하지정맥류');
            hashtag.push('#눈높이비유설명');
            hashtag.push('#정교한진단');
        }
        /*
        if ( doctor == 'k_im' ) {
            name = '김_대중';
            career.push('전남대학교 의과대학 졸업');
            career.push('전남대학교 혈관외과 전임의');
            career.push('대한외과학회 평생회원');
            career.push('대한혈관외과학회 정회원');
            say = '"하루하루 달라진 건강을 느끼실 겁니다."';
            hashtag.push('#혈관외과전문의');
            hashtag.push('#핵심콕콕설명');
            hashtag.push('#운동매니아');
        }
        */
        if ( doctor == 'jeon' ) {
            name = '전진원';
            career.push('부산대학교 외과');
            career.push('국군 부산병원 외과');
            career.push('화명 일신기독병원 외과 과장');
            career.push('대한외과학회 평생회원');
            career.push('대한정맥학회 정회원');
            career.push('대한혈관외과학회 회원');
            career.push('대한 외과 초음파학회 정회원');
            career.push('미국 정맥학회 회원');
            say = '"환자의 입장에서 한번 더, 다시 한번 더 생각하겠습니다."';
            hashtag.push('#하지정맥류');
            hashtag.push('#명료한설명');
            hashtag.push('#긍정전도사');
        }
        if ( doctor == 'byun' ) {
            name = '변승재';
            career.push('원광대학교 의과대학 학, 석사 졸업');
            career.push('전북대학교 의학 박사');
            career.push('전 원광대학병원 이식, 혈관외과 정교수');
            career.push('전 미국 펜실베니아 대학, 일본 UOEH 교환 교수');
            career.push('전 심사평가원 비상근 위원');
            career.push('전 유창현-변승재 외과 의원 원장');
            career.push('현 의료 분쟁 위원회 비상근 위원');
            career.push('현 대한혈관외과학회 상임이사');
            career.push('현 대한정맥학회 상임이사');
            say = '"환자들의 건강에 도움이 되는 사람이 되고 싶습니다."';
            hashtag.push('#혈관외과전문의');
            hashtag.push('#동맥질환의대가');
            hashtag.push('#하이브리드치료');
        }
        if ( doctor == 'lee' ) {
            name = '이희경';
            career.push('부산대학교 의과대학 졸업');
            career.push('왈레스기념 침례병원 전공의 수료');
            career.push('근골격계초음파과정 수료');
            career.push('비너스병원, 하나이비인후과 근무');
            say = '"최소의 통증, 최대의 안정을 위한 맞춤형 마취를 제안합니다."';
            hashtag.push('#마취전문의');
            hashtag.push('#환자맞춤');
            hashtag.push('#안전한숙면유도');
        }
        if ( doctor == 'bae' ) {
            name = '배병호';
            career.push('부산대학교 의과대학 졸업');
            career.push('전 동의의료원 과장 / 새우리병원 과장');
            career.push('전 세흥병원 과장 / 오성병원 과장');
            career.push('전 센텀영상의학과의원 원장');
            career.push('대한영상의학회 정회원');
            say = '"작은 질병도 끝까지 추적합니다."';
            hashtag.push('#영상의학과');
            hashtag.push('#정밀한판독');
            hashtag.push('#풍부한경험');
        }

        $('.flexible_video video').remove();
        $('.flexible_photo img').remove();

        // 원장님 인터뷰 영상
        $('.flexible_video').removeClass('pause');
        $('.flexible_video').append("<video class='flexible_video_obj' src='<?=ST_UPLOAD_URL?>/" + doctor + ".mp4' poster='<?=ST_UPLOAD_URL?>/" + doctor + ".png' controls></video>");

        // 성함
        $('.flexible_name').text(name);

        // 약력
        $('.flexible_career p').remove();
        for ( let i=0; i<career.length; i++ ) { $('.flexible_career').append('<p>' + career[i] + '</p>'); }


        if ( device == 'pc' ) {
            // 원장님 사진
            $('.flexible_photo').append("<img src='<?=ST_CONTENTS_URL?>/page_2_1_2_" + doctor + "_1.png' />");

            // 하단 원장님 이미지 셋팅
            $('.bottom_thumbnail').css('display', 'block');
            $('.bottom_thumbnail.' + doctor).css('display', 'none');

            // 슬라이드 이동
            doctor_view.slideTo(1, 600);
            doctor_img_slide.slideTo(0);
        }

        if ( device == 'm' ) {
            $('.doctors_box.detail').hide();
            $('.doctors_box.intro').show();

            // 원장님 사진
            $('.flexible_photo').append("<img src='<?=ST_CONTENTS_URL?>/page_2_1_2_" + doctor + ".png' />");

            $('.flexible_say').text(say);
            $('.flexible_hashtag span').remove();
            for ( let i=0; i<hashtag.length; i++ ) { $('.flexible_hashtag').append('<span>' + hashtag[i] + '</span>'); }

            $('.flexible_img').css('display', 'block');
            $('.flexible_img.' + doctor).css('display', 'none');
        }

        if ( move_option != "no" ) {
            m_menu_move('doctors');
        }
    }

    function doctor_direct(e) {
        $('.pc_layout .doctors_wrap .content li div.item').removeClass('current');
        $('.pc_layout .doctors_wrap').removeClass('bk');
        $('.introduce_item').removeClass('view');
        $('.bg_item').removeClass('view');
        $('.introduce_item.item_2').addClass('view');
        $('.bg_item.item_2').addClass('view');
        $('.pc_layout .doctors_wrap .doctors_container .subject li:nth-child(2) .item').addClass('current');
        doctor_career_slide.autoplay.stop();

        if ( e == 'random' ) {
            // 랜덤으로 원장님 보이기
            let tmp = Math.floor(Math.random() * 4) + 1;
            if ( tmp == '1' ) { e = 'park'; }
            if ( tmp == '2' ) { e = 'jang'; }
            if ( tmp == '3' ) { e = 'byun'; }
            if ( tmp == '4' ) { e = 'jeon'; }
        }
        doctor_detail('pc', e);
    }

    // video play/pause event
    $('.flexible_video').click(function() {
        $('.flexible_video').addClass('pause');
    });

    // career pause event
    $('.anti_drag').hover(function() {
        $('.introduce_item.item_3').addClass('stop');
        $('.pc_layout li:nth-child(3) div.current .play_status').addClass('stop');
        doctor_career_slide.autoplay.stop();
    }, function(){
        $('.introduce_item.item_3').removeClass('stop');
        $('.pc_layout li:nth-child(3) div.current .play_status').removeClass('stop');
        doctor_career_slide.autoplay.start();
    });

    // career slide move event
    function slide_move(e) {
        e === 'prev' ? doctor_career_slide.slidePrev() : doctor_career_slide.slideNext();
        doctor_career_slide.autoplay.start();
    }

    // mouse event
    $(function () {
        // init
        $('.bg_item').removeClass('view');
        $('.pc_layout .doctors_wrap .content li:nth-child(1) div.item').addClass('current'); // defalut left tab
        $('.bg_item:nth-child(1)').addClass('view'); // defalut background
        $('.introduce_item:nth-child(1)').addClass('view'); // defalut content

        $('.pc_layout .doctors_wrap .content li div.item h1').mouseenter(function () {
            $('.pc_layout .doctors_wrap .content li div.item').removeClass('current');
            $(this).parent().addClass("current");
            $('.bg_item').removeClass('view');
            $('.introduce_item').removeClass('view');
            // video pause
            $('.flexible_video_obj').trigger('pause');
            let activeTab = $(this).parent().attr('data-cont');
            $(activeTab).addClass('view');
            return false;
        });

        $('.theme_bk h1').hover(function () {
            $('.pc_layout .doctors_wrap').addClass("bk");
            doctor_career_slide.autoplay.start();
        });

        $('.theme_wh h1').hover(function () {
            $('.pc_layout .doctors_wrap').removeClass("bk");
            doctor_career_slide.autoplay.stop();

            $('.timeline').removeClass('start');
            setTimeout(function () {
                $('.timeline').addClass('start');
            }, 100);
        });

    });

    // mobile doctor detail page
    function m_doctor_detail() {
        $('.doctors_box.intro').hide(500);
        $('.doctors_box.detail').show(500);
    }

    // mobile menu move event
    function m_menu_move(name) {
        let offset = $('.outer.' + name).offset();
        $('html, body').animate({scrollTop: offset.top - 60}, 400);
    }

</script>
