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
                    <button class="video_play_btn">영상보기<i class="xi-angle-right-min"></i></button>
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

    <!-- S -- 2023.06.26 Add -->
    <ul id="mainPageEventPopup"></ul>

    <script>
        const eventPopups = {
            0: {
                name: "mainPageEventPopup_1",
                link: "/05/02.php?open=135&cate=1"
            },
            1: {
                name: "mainPageEventPopup_2",
                link: "/05/02.php?open=144&cate=1"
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
    <!-- E -- 2023.06.26 Add -->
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
