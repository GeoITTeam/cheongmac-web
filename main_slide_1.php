<div class="slide sct1" data-anchor="청맥은">
    <?php
    if ( $_COOKIE['main_popup'] != 'close' ) {
        ?>
        <div class="main_popup_slide_wrap">
            <div class="main_popup_slide_container">
                <div class="swiper-container main_popup_content">
                    <div id="swiper-popup" class="swiper-wrapper">
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
                <button class="popup_close_btn" onclick="gb_alert_open('main_popup_close')"><span>닫기</span><i class="xi-close-thin"></i></button>
            </div>
        </div>
        <?php
    }
    ?>
    <?php
    if ( $_COOKIE['main_popup'] != 'close' ) {
    ?>
        <div class="sub_popup_wrap" id="sub_popup_wrap" >
            <span class="sub_popup_close" onclick="document.getElementById('sub_popup_wrap').style.display = 'none';"></span>
            <div class="sub_popup_container" onclick="location.href='/05/02.php?open=88'">
            <span class="sub_title pc">
                <span class="white_bold">'축'개원 12주년</span>
            </span>
                <img class="sub_img pc" src="https://cheongmac.blob.core.windows.net/popup/ic_main1_subpopup_main_20220412.png">
                <img class="sub_img mobile" src="https://cheongmac.blob.core.windows.net/popup/ic_main1_subpopup_main_20220412_m.png">
            </div>
        </div>
        <?php
    }
    ?>
    <div class="video_slide">
        <video autoplay data-keepplaying muted loop playsinline>
            <source src="<?=ST_VIDEO_URL?>/main_slide_1_bg_video.mp4" type="video/mp4"/>
        </video>
    </div>
    <div class="outer">
        <div class="inner">
            <div class="pc_slogan"><span>청맥병원은</span> <span><strong>대한정맥학회 치료 가이드라인의</strong></span> <span><strong>권고안을 준수</strong>합니다.</span></div>
            <div class="m_slogan"><span>대한정맥학회 치료 가이드라인의</span> <span>권고안을</span> <span>준수합니다.</span></div>
            <div class="main_title">
                <h1><strong>청맥은</strong>
                    20년 이상 대학병원 경험을 갖춘
                    혈관 전문 의료진과 함께
                    환자 중심의 진료를 제공합니다.</h1>
                <div class="btn_list">
                    <button id="doctorSchedule" class="video_play_btn">원장님 휴진안내<i class="xi-angle-right-min"></i></button>
                    <button onclick="location.href='<?=URL_MENU_03?>/02.php'">진료분야<i class="xi-angle-right-min"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="video_content">
        <span class="video_close_btn"><img src="<?=ST_MAIN_URL?>/btn_main_slide1_close_btn.svg"></span>
        <div class="video_obj"></div>
    </div>
    <div class="video_content_bg"></div>

    <!-- S -- 2023.06.26 메인페이지 이벤트 팝업 추가 -->
    <ul id="mainPageEventPopup"></ul>

    <script>
        const eventPopups = {
            0: {
                name: "mainPageEventPopup_1",
                link: "/05/02.php?open=183&cate=1"
            },
            1: {
                name: "mainPageEventPopup_2",
                link: "/05/02.php?open=201&cate=1"
            },
        };

        if (Object.keys(eventPopups).length > 0) {
            let popupList = document.getElementById('mainPageEventPopup');
            let links = [];
            for (let i in eventPopups) {
                let link = document.createElement('a');
                link.href = eventPopups[i].link;

                let listItem = document.createElement('li');

                let img = document.createElement('img');
                img.src = `https://cheongmac.blob.core.windows.net/main/${eventPopups[i].name}.png`;
                img.alt = eventPopups[i].name;

                listItem.appendChild(img);
                link.appendChild(listItem);
                popupList.appendChild(link);

                links.push(link);  // Save the link element
            }

            const timer = 5000;
            let currentIndex = 0;
            if(links.length > 1) {
                links[currentIndex].classList.add('active');

                setInterval(() => {
                    for (let link of links) {
                        link.classList.remove('active');
                    }

                    currentIndex = (currentIndex + 1) % links.length;
                    links[currentIndex].classList.add('active');
                }, timer);
            }
        }
    </script>
    <!-- E -- 2023.06.26 메인페이지 이벤트 팝업 추가 -->


    <!-- S -- 2024.11.06 메인페이지 원장님 휴진안내 팝업 추가 -->
    <style>
        #mainPageDoctorSchedule { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; display: flex; justify-content: center; align-items: center; background: rgba(0, 0, 0, 0.8); opacity: 0; z-index: -10; }
        #mainPageDoctorSchedule.visible { opacity: 1; z-index: 100; }
        #mainPageDoctorSchedule .doctorScheduleSwiper { position: relative; top: 0; max-width: 50vw; width: 100%; padding: 20px; display: flex; flex-direction: column; gap: 20px; }
        #mainPageDoctorSchedule .doctorScheduleSwiper img { border-radius: 8px; }
        #mainPageDoctorSchedule .doctorScheduleSwiper > button { padding: 16px; font-weight: bold; font-size: 18px; border-radius: 8px; background: #FFFFFF; }
        #mainPageDoctorSchedule .doctorScheduleSwiper > button:hover { color: #F26F3D; }

        @media screen and (max-width: 1440px) {
            #mainPageDoctorSchedule .doctorScheduleSwiper > button { padding: 14px; font-size: 16px;}
        }

        @media screen and (max-width: 1140px) {
            #mainPageDoctorSchedule .doctorScheduleSwiper { top: 0; max-width: unset; height: auto; gap: 12px; }
        }
    </style>

    <div id="mainPageDoctorSchedule">
        <div class="swiper doctorScheduleSwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="https://cheongmac.blob.core.windows.net/main/schedule_current.png" alt="schedule_current" /></div>
                <div class="swiper-slide"><img src="https://cheongmac.blob.core.windows.net/main/schedule_next.png" alt="schedule_next" /></div>
            </div>
            <button onclick="offDoctorSchedule()">닫기</button>
        </div>
    </div>

    <script>
        const onDoctorSchedule = () => {
            // 스케줄 모달 객체에 담기성
            const scheduleModal = document.getElementById("mainPageDoctorSchedule")

            // 모달 활성화
            scheduleModal.classList.add("visible");

            // 모달 배경 클릭 시 닫기 이벤트 추가
            scheduleModal.addEventListener('click', (event) => {
                if (event.target.id === 'mainPageDoctorSchedule') {
                    offDoctorSchedule();
                }
            });

            // 스크롤 방지 클래스 추가
            document.body.classList.add("anti_scroll");

            // 닫기 버튼 이벤트 등록
            const closeButton = document.querySelector('#closeScheduleButton');
            closeButton.addEventListener('click', offDoctorSchedule);
        };

        const offDoctorSchedule = () => {
            // 모달 제거
            const scheduleModal = document.getElementById("mainPageDoctorSchedule");
            scheduleModal.classList.remove("visible");

            // 스크롤 방지 클래스 제거
            document.body.classList.remove("anti_scroll");
        };

        // '예약 스케줄' 버튼에 이벤트 등록
        const mainDoctorScheduleButton = document.querySelector('#doctorSchedule');
        if (mainDoctorScheduleButton) {
            mainDoctorScheduleButton.addEventListener('click', onDoctorSchedule);
        }
    </script>

    <script>
        window.onload = () => {
            new Swiper(".doctorScheduleSwiper", {
                slidesPerView: 1.05,
                spaceBetween: 12,
                autoplay: {
                    delay: 5000,
                },
                loop: true,
                breakpoints: {
                    1140: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                        autoplay: false,
                        loop: false,
                    },
                },
            });

            document.querySelector('.doctorScheduleSwiper')?.addEventListener('touchstart', (event) => {
                event.stopPropagation();
            });
        }
    </script>
    <!-- E -- 2024.11.06 메인페이지 원장님 휴진안내 팝업 추가 -->
</div>
<script>
    $(document).ready(function(){
        let popupActive = "";
        let popupID = $('#swiper-popup');
        axios
            .get('<?=BACKEND_PAGE2?>/popups/active', {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {
                popupActive = res.data;

                if ( popupActive.length === 0 ) {
                    $('.main_popup_slide_wrap').remove();
                }

                let insertData = "";

                // let slidetime = []
                // if(slidetime === undefined){
                //     slidetime[0] = 12000;
                //     slidetime[1] = 4000;
                //     slidetime[2] = 4000;
                // }

                let maskWidth = window.document.body.clientWidth;
                let checkPoint = false;

                if(maskWidth <= 1140){
                    checkPoint = true;
                }

                for (let i = 0; i < popupActive.length; i++) {
                    let titleSplit = popupActive[i].title;
                    let subjectSplit = popupActive[i].subject;
                    let attfileLink = popupActive[i].attfileLink;
                    let subSubjectSplit = popupActive[i].subSubject;
                    let checkHref = false;

                    if(checkPoint){
                        if(popupActive[i].subject.length > 16){
                            subjectSplit = popupActive[i].subject.substring(0,16);
                        }
                    }

                    if(popupActive[i].slidetime === undefined){
                        popupActive[i].slidetime = 4000;
                    }

                    if(attfileLink != ''){
                        checkHref = true;
                    }

                    insertData += "<div class=\"swiper-slide\"  data-swiper-autoplay=\"" + popupActive[i].slidetime + "\">\n" +
                        "                            <div class=\"popup_list\">\n" +
                        "                                <img ";
                    if(checkHref){
                        insertData += "onclick=\"location.href=\'" + popupActive[i].attfileLink + "\'\" style=\"cursor: pointer;\"";
                    }
                    insertData += " src=\" "+ popupActive[i].imageUrl+ "\">\n" +
                        "                                <div ";
                    if(checkHref){
                        insertData += "onclick=\"location.href=\'" + popupActive[i].attfileLink + "\'\" style=\"cursor: pointer;\"";
                    }
                    insertData += "class=\"desc\"><div class='column'><p class=\"point\">"+ subjectSplit  +"</p>";

                    if( subSubjectSplit ) {
                        insertData += "<p class='subSubject point'>"+subSubjectSplit+"</p>";
                    }

                    insertData += "</div><div class='column'><p>" + titleSplit  +"</p></div>\n";
                    insertData += "                                </div>\n" +
                        "                            </div>\n" +
                        "                        </div>";
                }

                popupID.html(insertData);

                main_popup_slide();
            })
            .catch((err) => {
                console.log(err);
            });
    });
</script>
