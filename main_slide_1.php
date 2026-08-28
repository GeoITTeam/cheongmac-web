<?php
$showMainPopup = !isset($_COOKIE['main_popup']) || $_COOKIE['main_popup'] != 'close';
?>

<div class="slide sct1" data-anchor="청맥은">
    <?php
    if ($showMainPopup) {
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
    if ($showMainPopup) {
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
            <div class="pc_slogan"><span>20년 이상 대학병원 경험을 갖춘 </span> <span><strong>혈관 전문 의료진의 </strong></span> <span><strong>환자 중심 진료 제공</strong></span></div>
            <div class="m_slogan"><span>20년 이상 대학병원 경험을 갖춘 </span> <span><strong>혈관 전문 의료진의<br/></strong></span><span><strong>환자 중심 진료 제공</strong></span></div>
            <div class="main_title">
                <h1><strong>청맥은</strong>
                    대한정맥학회·대한혈관외과학회의
                    하지정맥류 진단·치료·입원
                    적정성 권고안을 준수합니다.</h1>
                <div class="btn_list">
                    <button id="doctorSchedule" class="video_play_btn">원장님 휴진안내<i class="xi-angle-right-min"></i></button>
                    <button onclick="location.href='<?=URL_MENU_03?>/02.php'">진료분야<i class="xi-angle-right-min"></i></button>
                    <button id="sameDaySchedule">당일 진료 안내<i class="xi-angle-right-min"></i></button>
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
        const customIsMobileCheck = /Mobi|Android/i.test(navigator.userAgent);
        const eventPopups = {
            0: {
                name: "mainPageEventPopup_1",
                link: "/05/02.php?open=287&cate=1"
            },
            1: {
                name: "mainPageEventPopup_2",
                link: "/05/02.php?open=279&cate=1"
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
        #mainPageDoctorSchedule { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; display: flex; justify-content: center; align-items: center; background: rgba(0, 0, 0, 0.8); z-index: 100; }
        #mainPageDoctorSchedule > div { position: relative; top: -40px; max-width: 1320px; max-height: 66.6vh; height: 100%; padding: 20px; display: flex; flex-direction: column; gap: 20px; }
        #mainPageDoctorSchedule > div > img { width: 100%; height: 100%; object-fit: contain; }
        #mainPageDoctorSchedule > div > button { padding: 16px; font-weight: bold; font-size: 18px; background: #FFFFFF; }
        #mainPageDoctorSchedule > div > button:hover { color: #F26F3D; }

        @media screen and (max-width: 1140px) {
            #mainPageDoctorSchedule > div { top: 0; height: auto; }
            #mainPageDoctorSchedule > div > button { padding: 14px; font-size: 16px;}
        }
    </style>

    <script>
        const onDoctorSchedule = () => {
            // 스케줄 모달 생성
            const scheduleModal = document.createElement('div');
            scheduleModal.id = 'mainPageDoctorSchedule';
            scheduleModal.innerHTML = `
        <div>
            <img src="https://cheongmac.blob.core.windows.net/main/schedule.png" alt="schedule" />
            <button id="closeScheduleButton">닫기</button>
        </div>
    `;
            document.body.appendChild(scheduleModal);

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
            const scheduleModal = document.querySelector('#mainPageDoctorSchedule');
            if (scheduleModal) {
                scheduleModal.remove();
            }

            // 스크롤 방지 클래스 제거
            document.body.classList.remove("anti_scroll");
        };

        // '예약 스케줄' 버튼에 이벤트 등록
        const mainDoctorScheduleButton = document.querySelector('#doctorSchedule');
        if (mainDoctorScheduleButton) {
            mainDoctorScheduleButton.addEventListener('click', onDoctorSchedule);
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


<style>
    #mainPageSameDaySchedule {
        position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
        display: flex; justify-content: center; align-items: center;
        background: rgba(0, 0, 0, 0.8); z-index: 100;
    }
    #mainPageSameDaySchedule > div {
        position: relative; top: -40px; max-width: 1320px; max-height: 66.6vh; height: 100%; padding: 20px;
        display: flex; flex-direction: column; gap: 20px;
    }
    #mainPageSameDaySchedule > div > img {
        width: 100%; height: 100%; object-fit: contain;
    }
    #mainPageSameDaySchedule > div > button {
        padding: 16px; font-weight: bold; font-size: 18px; background: #FFFFFF;
    }
    #mainPageSameDaySchedule > div > button:hover {
        color: #F26F3D;
    }

    @media screen and (max-width: 1140px) {
        #mainPageSameDaySchedule > div { top: 0; height: auto; }
        #mainPageSameDaySchedule > div > button { padding: 14px; font-size: 16px; }
    }
</style>
<script>
    const onSameDaySchedule = () => {
        const modal = document.createElement('div');
        modal.id = 'mainPageSameDaySchedule';
        modal.innerHTML = `
            <div>
                <img src="https://cheongmac.blob.core.windows.net/main/mainPageEventPopup_2_m.png" alt="mainPageEventPopup_2_m" onclick="window.location.href='tel:0518041119'" />
                <button id="closeSameDayButton">닫기</button>
            </div>
        `;
        document.body.appendChild(modal);
        document.body.classList.add("anti_scroll");

        // 바깥 영역 클릭 시 모달 닫기
        modal.addEventListener('click', (event) => {
            if (event.target.id === 'mainPageSameDaySchedule') {
                offSameDaySchedule();
            }
        });

        // 닫기 버튼 클릭 시
        const closeBtn = document.querySelector('#closeSameDayButton');
        closeBtn.addEventListener('click', offSameDaySchedule);
    };

    const offSameDaySchedule = () => {
        const modal = document.querySelector('#mainPageSameDaySchedule');
        if (modal) modal.remove();
        document.body.classList.remove("anti_scroll");
    };

    // 버튼 이벤트 바인딩
    const sameDayBtn = document.querySelector('#sameDaySchedule');
    if (sameDayBtn) {
        sameDayBtn.addEventListener('click', onSameDaySchedule);
    }
</script>
