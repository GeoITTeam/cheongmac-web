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
    <div class="doctors_wrap bk">
        <div class="doctors_container">
            <ul class="content">
                <div class="subject">
                    <li>
                        <div class="item theme_bk" data-cont=".item_3">
                            <h1 class="title">의료진 발표 이력</h1>
                            <p class="desc">청맥병원 의료진의 연구와
                                발표이력을 확인해 보세요.
                            </p>
                            <ul class="hashtag">
                                <li>#하지정맥류</li>
                                <li>#L.A.S.T치료법</li>
                                <li>#골반울혈증후군</li>
                                <li>#투석혈관</li>
                                <li>#이산화탄소조영술</li>
                                <li>#하이브리드치료</li>
                            </ul>
                        </div>
                    </li>

                    <div class="optionBox">
                        <div class="singleButton">
                            <button onclick="doctors_modal_open('career')">
                                <p>
                                    <span>발표 이력 한 눈에 보기</span>
                                    <span>></span>
                                </p>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="introduce">
                    <div class="introduce_item item_3">
                        <div class="scrollDownWrapper">
                            <div class="scrollDownBox">
                                <div class="scrollDownCircle"></div>
                            </div>
                        </div>

                        <ul class="doctorLectures">
                            <!-- DESKTOP: 2026 -->
                            <li>
                                <div class="career_images">
                                    <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2026_v.png" /></div>
                                    <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2026_h.png" /></div>
                                </div>
                                <div class="row">
                                    <h1 class="year">2026</h1>
                                    <p class="career_list">11월 대한정맥학회 추계학술대회 발표
                                        : 후경골정맥을 통한 심부정맥혈전증 치료
                                        : 하지정맥류 분지 혈관에 대한 레이저 치료 - 한국의 결과 (국제심포지움)
                                    </p>
                                    <p class="career_list">9월 대한혈관학회 추계학술대회 발표
                                        : 장골대퇴 협착·폐쇄성 정맥 병변에서 총대퇴정맥까지 연장한 정맥 스텐트 삽입술의 유효성 및 개통성</p>
                                    <p class="career_list">대한투석혈관학회 우수 구연상 수상
                                        : Rescue with hybrid method of Arm edema d/t central stent malposition</p>
                                    <p class="career_list">8월 대한투석혈관학회 학술대회 발표
                                        : 중심정맥 스텐트 폐색으로 인한 팔부종의 하이브리드 치료</p>
                                    <p class="career_list">7월 Asian Venous Forum 발표
                                        : 심부정맥혈전증의 치료 성적</p>
                                    <p class="career_list">6월 부산외과학회 춘계학술대회 발표
                                        : 새로운 비열치료 등장 - 누베나와 베나실 간 초기 임상 경험 비교</p>
                                    <p class="career_list">5월 AVEC 심포지엄 발표
                                        : 장골대퇴 협착·폐쇄성 정맥 병변에서 총대퇴정맥까지 연장한 정맥 스텐트 삽입술의 유효성 및 개통성</p>
                                    <p class="career_list">4월 대한정맥학회 춘계학술대회 발표
                                        : 새로운 비열치료 등장 - 누베나와 베나실 간 초기 임상 경험 비교</p>
                                    <p class="career_list">4월 대한정맥학회 춘계학술대회 발표
                                        : 정계정맥류 색전술의 치료 성과 - 후향적 분석</p>
                                    <p class="career_list">4월 대한혈관학회 춘계학술대회 한일조인트 미팅 발표
                                        : 하지정맥류와 골반울혈증후군의 병합치료 유효성</p>
                                    <p class="career_list">4월 대한혈관학회 춘계학술대회 발표
                                        : 동정맥루에서 DCB에 대한 문헌고찰</p>
                                    <p class="career_list">대한혈관외과학회 혈액투석길 연구회 우수 구연상 수상
                                        : Rescue with hybrid method of Arm edema d/t central stent malposition</p>
                                    <p class="career_list">4월 정맥질환 지침서 공동 번역 집필 참여
                                        : 『정맥 및 림프장애 매뉴얼북』 - 하지정맥류에 대한 수술적 치료</p>
                                </div>
                            </li>
                            <!-- DESKTOP: 2025 -->
                            <li>
                                <div class="career_images">
                                    <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2025_v.png" /></div>
                                    <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2025_h.png" /></div>
                                </div>
                                <div class="row">
                                    <h1 class="year">2025</h1>
                                    <p class="career_list">9월 AVEC 심포지엄 발표
                                        : 자가 혈관을 활용한 전완 루프형 동정맥루 수술</p>
                                    <p class="career_list">7월 대한혈관외과학회 혈액투석 연구회 발표
                                        : 투석혈관 치료의 과거, 현재 그리고 미래</p>
                                    <p class="career_list">6월 대한혈관외과학회 영남지회 춘계학술대회 좌장
                                        : 다양한 혈관 환자별 사례에 대한 발표와 토론</p>
                                    <p class="career_list">5월 대한외과학회 춘계학술대회 외과술기연구회 발표
                                        : 작지만 까다로운 하지정맥류, 스마트한 천자 기술!</p>
                                    <p class="career_list">4월 대한정맥학회 춘계학술대회 발표
                                        : 정맥류 케이스별 맞춤형 레이저 치료 방법
                                        : 정맥 전용 스텐트를 이용한 만성 폐색된 장골정맥 스텐트의 재개통</p>
                                </div>
                            </li>
                            <!-- DESKTOP: 2024 -->
                            <li>
                                <div class="career_images">
                                    <div class="vertical_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2024_v.png" /></div>
                                    <div class="horizontal_img"><img src="<?=ST_CONTENTS_URL?>/page_2_1_3_2024_h.png" /></div>
                                </div>
                                <div class="row">
                                    <h1 class="year">2024</h1>
                                    <p class="career_list">12월 제16회 VESSEL Update 심포지엄 & 워크숍 좌장
                                        : AVF 조성술과 관리 방법</p>
                                    <p class="career_list">11월 대한정맥학회 추계학술대회 좌장
                                        : Session 6. Case discussion from real world data</p>
                                    <p class="career_list">11월 대한정맥학회 추계학술대회 발표
                                        : Endovascular treatment of Rt. Upper arm DVT due to venous thoracic outlet syndrome
                                        : Pelvic venous disorder(PeVD) - Pelvic congestion syndrome(PCS)
                                        : Update in Endo Venous Laser Ablation</p>
                                    <p class="career_list">9월 AVEC 심포지엄 발표
                                        : 복합적인 AVF 폐색에서 AVX Angiojet을 이용한 혈전제거술</p>
                                    <p class="career_list">9월 대한혈관외과학회 추계학술대회 좌장
                                        : Private Physision Session - Insights in Vascular Access and Varicose vein Treatment from private clinic Physicians</p>
                                    <p class="career_list">9월 대한혈관외과학회 추계학술대회 발표
                                        : 하지정맥류 레이저 치료법에 대한 최신 지견</p>
                                    <p class="career_list">4월 대한혈관외과학회 춘계학술대회 발표
                                        : 투석관의 허혈증후군에서의 치료
                                        : 이산화탄소 조영술을 이용한 하이브리드 치료 사례
                                        : 골반정맥질환 - 골반정맥류의 중재적 치료</p>
                                    <p class="career_list">4월 대한정맥학회 춘계학술대회 발표
                                        : L.A.S.T 치료의 중기 성적
                                        : 플레보그리프로 성공적인 코일의 위치 교정</p>
                                </div>
                            </li>
                            <!-- DESKTOP: 2023 -->
                            <li>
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
                            </li>
                            <!-- DESKTOP: 2022 -->
                            <li>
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
                            </li>
                            <!-- DESKTOP: 2021 -->
                            <li>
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
                            </li>
                            <!-- DESKTOP: 2020 -->
                            <li>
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
                            </li>
                            <!-- DESKTOP: 2019 -->
                            <li>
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
                            </li>
                            <!-- DESKTOP: 2018 -->
                            <li>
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
                            </li>
                            <!-- DESKTOP: 2017 -->
                            <li>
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
                            </li>
                            <!-- DESKTOP: ~2016 -->
                            <li>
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
                            </li>
                        </ul>
                    </div>
                </div>
            </ul>
        </div>
        <div class="content_bg">
            <div class="bg_item item_3"></div>
        </div>
    </div>
</div>

<!-- m_layout -->
<div class="m_layout">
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
            </div>
        </div>
    </div>
</div>
<script>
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
</script>
