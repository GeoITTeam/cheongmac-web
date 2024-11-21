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
                        <div class="item theme_wh" data-cont=".item_1">
                            <h1 class="title">나에게 맞는 의료진</h1>
                            <p class="desc">나와 가장 잘 맞는 전문의를 찾아
                                1:1 맞춤 진료를 받아보세요.
                            </p>
                            <ul class="hashtag">
                                <li>#나의의료진</li>
                                <li>#희망진료방식</li>
                                <li>#환자맞춤</li>
                            </ul>
                        </div>
                    </li>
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
                    <li>
                        <div class="item theme_bk" data-cont=".item_3">
                            <h1 class="title">의료진 발표 이력</h1>
                            <p class="desc">청맥병원 의료진의 연구와
                                발표이력을 확인해 보세요.
                            </p>
                            <ul class="hashtag">
                                <li>#대한혈관의과학회</li>
                                <li>#대한정맥학회</li>
                                <li>#하지정맥류</li>
                            </ul>
                            <div class="play_status">
                                <div class="spinner"></div>
                            </div>
                        </div>
                    </li>
                </div>
                <div class="introduce">
                    <div class="introduce_item item_1" onclick="doctors_modal_open('recommendation')">
                        <a>
                            <div class="row">
                                <img class="title" src="<?=ST_CONTENTS_URL?>/page_2_1_1_1.svg" />
                                <img class="doctors" src="<?=ST_CONTENTS_URL?>/page_2_1_1_2.svg" />
                                <p class="move_btn"><span>찾으러 가기 <i class="xi-angle-right-thin"></i></span></p>
                            </div>
                        </a>
                    </div>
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
                    <div class="introduce_item item_3">
                        <div class="anti_drag"></div>
                        <div class="swiper doctor_career_slide">
                            <div class="swiper-wrapper">
                                <!-- 2023 -->
                                <div class="swiper-slide" data-swiper-autoplay="6000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2023_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2023_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">2023</h1>
                                        <p class="career_list">6월 대한혈관외과학회 춘계학술대회
                                            : 하지정맥류 수술수가 청구방법
                                            : 동정맥루 수술, 시술관련 행위별 수가 청구방법(hybrid case 중심)</p>
                                        <p class="career_list">6월 한일 조인트 미팅
                                            : 서혜부에서의 대복재정맥류 재발 방지를 위한 플러시 레이저 소작술</p>
                                        <p class="career_list">6월 부산외과학회 춘계학술대회
                                            : 하지정맥류 진단과 치료의 최신 지견
                                            : 동정맥루의 생성과 합병증의 진단과 치료</p>
                                        <p class="career_list">6월 충청호남제주 혈관연구회
                                            : Clinical session : Tips from the Experts
                                            : Optimal strategy for management of Varicose vein</p>
                                        <p class="career_list">4월 대한정맥학회 춘계학술대회
                                            : 정맥부전을 동반한 대복재정맥에서의 근치적 레이저 치료의 유용성 및 안정성
                                            : 육안적 초기(C0, C1)하지정맥류 진단과 치료 요약</p>
                                        <p class="career_list">2월 클라리베인 시술 1만례 기념 심포지엄 : 클라리베인 시술 경험과 안전성에 대하여</p>
                                    </div>
                                </div>
                                <!-- 2022 -->
                                <div class="swiper-slide" data-swiper-autoplay="6000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2022_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2022_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">2022</h1>
                                        <p class="career_list">11월 대한정맥학회 추계학술대회 '라이브 수술' : 하지정맥류 레이저 치료</p>
                                        <p class="career_list">11월 대한정맥학회 추계학술대회 - 우수상 수상 : 새로운 만성정맥부전증 등급(Corona Phlebectatica)의 임상적 중요성</p>
                                        <p class="career_list">10월 ASVS 아시아혈관외과학회(대만) : 새로운 만성정맥부전증 등급(Corona Phlebectatica)의 임상적 중요성</p>
                                        <p class="career_list">9월 UIP 세계정맥학회 연합학술대회(튀르키예) : L.A.S.T 치료의 유용성</p>
                                        <p class="career_list">9월 UIP 세계정맥학회 연합학술대회(튀르키예) : 베나실 부작용 사례</p>
                                        <p class="career_list">5월 충호남혈관연구회 : 베나실 합병증</p>
                                        <p class="career_list">4월 대한혈관외과학회 춘계학술대회 - '라이브수술’ : 클라리베인 치료의 실체</p>
                                        <p class="career_list">4월 대한혈관외과학회 춘계학술대회 : 하지정맥류 베나실 수술 후 베나실 알레르기 반응</p>
                                        <p class="career_list">4월 대한정맥학회 춘계학술대회 : LAST 치료의 유용성</p>
                                        <p class="career_list">4월 대한정맥학회 춘계학술대회 - '패널' 참여</p>
                                    </div>
                                </div>
                                <!-- 2021 -->
                                <div class="swiper-slide" data-swiper-autoplay="6000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2021_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2021_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">2021</h1>
                                        <p class="career_list">11월 41회 대한정맥학회 추계 학술대회 - 우수상 수상
                                            : 베나실 수술 후 부작용 사례</p>
                                        <p class="career_list">4월 대한혈관외과학회 춘계학술대회 - 우수상 수상
                                            : Laser Ablation Sclero Therapy - LAST(라스트)
                                            New method of TOCA (ThermOchemical Ablation) for varicose vein</p>
                                        <p class="career_list">4월 대한혈관외과학회 춘계학술대회
                                            : 베나실 치료 후 호전되지 않는 지연성 과민반응 증례보고</p>
                                        <p class="career_list">4월 대한정맥학회 춘계학술대회
                                            : 하지정맥류 고위결찰술에 대한 고찰 (근본수술의 장단점)</p>
                                    </div>
                                </div>
                                <!-- 2020 -->
                                <div class="swiper-slide" data-swiper-autoplay="6000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2020_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2020_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">2020</h1>
                                        <p class="career_list">11월 대한정맥학회 추계학술대회
                                            : case report of DVT after cyanoacrylate treatment</p>
                                        <p class="career_list">10월 ASVS 아시아혈관외과학회(Korea) - LAST(라스트)
                                            : laser assisted sclero therapy '열화학적 복재정맥폐쇄술' 발표. 은상 수상</p>
                                    </div>
                                </div>
                                <!-- 2019 -->
                                <div class="swiper-slide" data-swiper-autoplay="6000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2019_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2019_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">2019</h1>
                                        <p class="career_list">12월 부산외과학회 : 하지정맥류 치료의 최신지견</p>
                                        <p class="career_list">11월 대한정맥학회 : 라이브 수술 – 베나실</p>
                                        <p class="career_list">춘계 혈관학회 학술대회 : [Comparison Between New Using Method for
                                            VenaSeal(Rendezvous method) and VeClose Trial]</p>
                                        <p class="career_list">춘계 정맥학회 학술대회 :
                                            [Comparison of 1940 nm Laser with Radial Fiber and VenaSeal
                                            (Rendezvous method) Treatment of Incompetent Great Saphenous Vein]</p>
                                        <p class="career_list">9월 혈관외과학회 : 연수강좌 라이브 수술
                                            (동정맥루 - 풍선확장술 / 하지정맥류 - 베나실, 클라리베인)</p>
                                        <p class="career_list">2019 ASVS (아시아혈관외과학회) 발표 3개, 라이브수술 1건</p>
                                        <p class="career_list">아시아 (인도네시아 발리)</p>
                                        <p class="career_list">5월 한일조인트미팅 (나고야)
                                            advantages of combined method in the treatment of varicose vein</p>
                                        <p class="career_list">4월 부산외과 학회 하지정맥류 레이저치료 최신지견</p>
                                        <p class="career_list">2-3월 미국 아이오와병원 혈관센터 연수</p>
                                    </div>
                                </div>
                                <!-- 2018 -->
                                <div class="swiper-slide" data-swiper-autoplay="6000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2018_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2018_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">2018</h1>
                                        <p class="career_list">2월 호주 멜버른 세계정맥학회(UIP)
                                            cryostripping for SSV incompetence : In special case</p>
                                        <p class="career_list">대한혈관외과학회 춘계 학술대회 : Venaseal</p>
                                        <p class="career_list">아시아혈관외과학회 발표 (싱가폴)</p>
                                    </div>
                                </div>
                                <!-- 2017 -->
                                <div class="swiper-slide" data-swiper-autoplay="6000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2017_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2017_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">2017</h1>
                                        <p class="career_list">2017 ASVS(쿠알라룸푸르 아시아혈관외과학회)</p>
                                        <p class="career_list">대한혈관외과학회 추계 학술대회 : 하지정맥류의 비열적 치료</p>
                                        <p class="career_list">대한정맥학회 추계 학술대회 : 관통정맥류의 레이저치료</p>
                                        <p class="career_list">대한정맥학회 춘계 학술대회 : 분지정맥류의 레이저치료</p>
                                        <p class="career_list">부산대 혈관외과 연수강좌 : 개원가에서의 하지정맥류 치료 가이드라인</p>
                                        <p class="career_list">국민건강보험공단 전국 지사장 학술대회 : 하지정맥류의 진단 및 치료방법</p>
                                    </div>
                                </div>
                                <!-- ~ 2016 -->
                                <div class="swiper-slide" data-swiper-autoplay="3000">
                                    <div class="career_images">
                                        <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2016_v.png" /></div>
                                        <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2016_h.png" /></div>
                                    </div>
                                    <div class="row">
                                        <h1 class="year">~2016</h1>
                                        <p class="career_list">2016년 11월 저자 동일 / 제2판 하지정맥류 혈관내 소작술 (레이저 및 고주파 치료) 번역</p>
                                        <p class="career_list">2016년 UIP(로마 세계정맥학회) : MISS with PP method</p>
                                        <p class="career_list">2016년 대한정맥학회 춘계 학술대회 : 소복재정맥류의 미세침습수술</p>
                                        <p class="career_list">2015년 외과학회 : 하지정맥류의 치료 최신지견</p>
                                        <p class="career_list">2014년 제 1차 대한외과엑스포 : 하지정맥류 진단과 치료 길라잡이</p>
                                        <p class="career_list">2013년 1월 발행 저자 Masayuki Hirokawa / 하지정맥류 진단.치료 그것이 알고싶다. 책 번역</p>
                                        <p class="career_list">2012년 외과학회 : 하지정맥류 수술적 치료 1,600건 중례보고</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="additional_bar">
                            <div class="count_box"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_career_btn_prev.svg" class="prev_btn" onclick="slide_move('prev')"><span class="count_now anime">1</span><span class="count_all"> / 8</span><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_career_btn_next.svg" class="next_btn" onclick="slide_move('next')"></div>
                            <div class="more_btn" onclick="doctors_modal_open('career')">
                                이력 전체보기 <img src="<?=ST_CONTENTS_URL?>/page_2_1_3_career_btn_more.svg">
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
    <div class="outer intro">
        <div class="bg">
            <img src="<?=ST_CONTENTS_URL?>/page_2_1_3_m_intro_bg_0.png" class="intro_bg active_0 active">
            <img src="<?=ST_CONTENTS_URL?>/page_2_1_3_m_intro_bg_3.png" class="intro_bg active_1">
            <img src="<?=ST_CONTENTS_URL?>/page_2_1_3_m_intro_bg_2.png" class="intro_bg active_2">
        </div>
        <div class="inner">
            <div class="content">
                <div class="explain_box">
                    <div class="explain active_0 active" onclick="doctors_modal_open('recommendation')"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_m_explain_1.svg"></div>
                    <div class="explain active_1">
                        <p>"<b>환자의 아픔</b>뿐 아니라,
                            <b>행복한 삶</b>까지 생각합니다."</p>
                    </div>
                    <div class="explain active_2">
                        <p>"세상이 궁금해하는
                            청맥병원이 하는 <b>값진 일</b>"</p>
                    </div>
                </div>
                <div class="menus">
                    <div class="active_bg"></div>
                    <div class="swiper-container menus_slide">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide" onclick="doctors_modal_open('recommendation')">
                                <div class="title">
                                    <h2>Finding head doctor</h2>
                                    <h1>나에게 맞는 의료진 찾기</h1>
                                </div>
                                <div class="icon"></div>
                            </div>
                            <div class="swiper-slide" onclick="m_menu_move('doctors');">
                                <div class="title">
                                    <h2>medical team</h2>
                                    <h1>의료진 소개</h1>
                                </div>
                                <div class="icon"></div>
                            </div>
                            <div class="swiper-slide" onclick="m_menu_move('career');">
                                <div class="title">
                                    <h2>presentation of a thesis</h2>
                                    <h1>의료진 발표 이력</h1>
                                </div>
                                <div class="icon"></div>
                            </div>
                            <div class="swiper-slide" onclick="doctors_modal_open('recommendation')">
                                <div class="title">
                                    <h2>Finding head doctor</h2>
                                    <h1>나에게 맞는 의료진 찾기</h1>
                                </div>
                                <div class="icon"></div>
                            </div>
                            <div class="swiper-slide" onclick="m_menu_move('doctors');">
                                <div class="title">
                                    <h2>medical team</h2>
                                    <h1>의료진 소개</h1>
                                </div>
                                <div class="icon"></div>
                            </div>
                            <div class="swiper-slide" onclick="m_menu_move('career');">
                                <div class="title">
                                    <h2>presentation of a thesis</h2>
                                    <h1>의료진 발표 이력</h1>
                                </div>
                                <div class="icon"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
            </div>
        </div>
    </div>
    <div class="outer career">
        <div class="inner">
            <div class="content">
                <div class="title">
                    <h3>presentation of a thesis</h3>
                    <h1>의료진 발표이력</h1>
                </div>
                <div class="doctorsCareers_m">
                    <img src="https://cheongmac.blob.core.windows.net/page0201/doctorsCareers_m.svg" alt="doctorsCareers_m" />
                </div>
                <!--
                <div class="career_box">
                    <div class="img_area"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_m_career_main.png"></div>
                    <div class="introduction">
                        <div class="desc">
                            <div class="title">
                                <h1>최근 학회 발표</h1>
                                <p>2021. 04. 부산외과학회 학술대회
                                    - 전진원 원장님</p>
                            </div>
                            <div class="icon"></div>
                        </div>
                        <div class="hashtag">
                            <span>#2021</span>
                            <span>#부산외과학회</span>
                            <span>#하지정맥류</span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="more_btn" onclick="doctors_modal_open('career')">발표이력 전체보기 <i class="xi-plus-circle-o"></i></div>
                    <div class="title">
                        <h1>2023<span>(최근 발표 이력)</span></h1>
                    </div>
                    <div class="career_list">
                        <p><b>4월 대한혈관외과학회 춘계학술대회 '라이브수술'</b>
                            : 클라리베인 치료의 실체</p>
                        <p><b>4월 대한혈관외과학회 춘계학술대회</b>
                            : 하지정맥류 베나실 수술 후 베나실 알레르기 반응</p>
                        <p><b>4월 대한정맥학회 춘계학술대회 : LAST 치료의 유용성</b></p>
                    </div>
                </div>
                <div class="row">
                    <div class="title">
                        <h1>2021<span>(주요 발표 이력)</span></h1>
                    </div>
                    <div class="career_list">
                        <p><b>11월 41회 대한정맥학회 추계 학술대회 - 우수상 수상</b>
                            : 베나실 수술 후 부작용 사례</p>
                        <p><b>4월 대한혈관외과학회 춘계학술대회 - 우수상 수상</b>
                            : Laser Ablation Sclero Therapy - LAST(라스트)
                            New method of TOCA (ThermOchemical Ablation)
                            for varicose vein</p>
                        <p><b>4월 대한혈관외과학회 춘계학술대회</b>
                            : 베나실 치료 후 호전되지 않는 지연성 과민반응 증례보고</p>
                        <p><b>4월 대한정맥학회 춘계학술대회</b>
                            : 하지정맥류 고위결찰술에 대한 고찰 (근본수술의 장단점)</p>
                    </div>
                </div>
                -->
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
