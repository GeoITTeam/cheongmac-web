<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/information.css"/>
<style>
    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .container:after {
        content: "";
        display: block;
        clear: both;
    }

    /*입원안내*/
    .sub0302_wrap .cont01 {
        background: url('https://cheongmac.blob.core.windows.net/common/bg_root06_sub0302_img1.jpg') no-repeat center fixed;
        padding: 180px 15px;
        text-align: center;
        background-size: cover;
    }

    .sub0302_wrap .cont01 h4 {
        text-align: center;
        font-size: 40px;
        color: #fff;
        margin-bottom: 50px;
    }

    .sub0302_wrap .cont01 h4 b {
        color: #3fcbff;
    }

    .sub0302_wrap .cont01 p {
        font-size: 20px;
        color: #fff;
        line-height: 170%;
        white-space: pre-line;
        font-weight: 300;
    }

    .sub0302_wrap .cont03 {
        background: url('https://cheongmac.blob.core.windows.net/common/bg_root06_sub0302_img4.jpg') no-repeat center;
        padding: 110px 15px 80px;
        background-size: cover;
    }

    .sub0302_wrap .cont03 .l_r_wrap:after {
        content: "";
        display: block;
        clear: both;
    }

    .sub0302_wrap .cont03 .left {
        width: 50%;
        float: left;
        padding: 0 10px 0 0;
    }

    .sub0302_wrap .cont03 .right {
        width: 50%;
        float: left;
    }

    .sub0302_wrap .cont04 {
        padding: 110px 15px 20px;
    }

    .sub0302_wrap .cont04.last {
        margin-top: 30px;
        padding: 80px 0 0;
        background-color: #fbfbfb;
    }

    .sub0302_wrap .cont04:after {
        content: "";
        display: block;
        clear: both;
    }

    .sub0302_wrap .cont04 ul.num_ul li p {
        color: #222;
    }

    .sub0302_wrap .cont04 .right ul.num_ul li .num2 {
        width: 70px;
    }

    .sub0302_wrap .cont04 .right ul.num_ul li p {
        width: calc(100% - 85px);
    }

    .sub0302_wrap .cont04 .doctors_mov {
        width: 55%;
        float: left;
    }

    .sub0302_wrap .cont04 .information {
        width: 45%;
        float: left;
        padding-left: 50px;
    }

    .sub0302_wrap .cont04 .information .notice {
        margin-bottom: 100px;
    }


    h5.wh_tit {
        font-size: 42px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #fff;
        letter-spacing: -1.2px;
    }

    h5.sub0302_tit {
        font-size: 42px;
        font-weight: 600;
        margin-bottom: 55px;
        color: #113a6b;
    }

    h6.sub0302_tit02 {
        font-size: 28px;
        margin-bottom: 20px;
        letter-spacing: -0.9px !important;
        border-bottom: 1px solid #828282;
        display: inline-block;
        line-height: 90%;
    }

    ul.num_ul li {
        margin-bottom: 10px;
    }

    ul.num_ul li:after {
        content: "";
        display: block;
        clear: both;
    }

    ul.num_ul li .num2 {
        font-size: 18px;
        color: #fff;
        width: 30px;
        height: 30px;
        line-height: 30px;
        background: #178ffe;
        margin-right: 15px;
        display: block;
        float: left;
        text-align: center;
    }

    ul.num_ul li p {
        font-size: 18px;
        color: #fff;
        float: left;
        width: calc(100% - 45px);
        padding-top: 5px;
        white-space: pre-line;
    }

    ul.dot_ul li {
        font-size: 18px;
        list-style: disc;
        margin-left: 25px;
        color: #222;
        line-height: 140%;
        margin-bottom: 5px;
        word-break: keep-all;
        white-space: pre-line;
        letter-spacing: -0.9px;
    }

    .sub0302_wrap .bk {
        color: #000;
    }

    .sub0302_wrap .bl {
        color: #0e3591;
    }

    @media all and (max-width: 1200px) {
        .container.last {
            padding: 0 15px;
        }

        /*입원안내*/
        .sub0302_wrap .cont01 {
            padding: 110px 15px 80px;
        }

        .sub0302_wrap .cont01 h4,
        h5.sub0302_tit,
        h5.wh_tit {
            font-size: 32px;
        }

        h5.sub0302_tit {
            margin-bottom: 20px;
        }

        h6.sub0302_tit02 {
            font-size: 20px;
        }

        .sub0302_wrap .cont01 p {
            font-size: 16px;
            line-height: 180%;
        }

        ul.num_ul li p,
        .sub0302_wrap .cont02 .right ul.dot_ul li,
        .sub0302_wrap .cont02 .right > div,
        ul.dot_ul li,
        ul.num_ul li .num2 {
            font-size: 15px;
        }

        .sub0302_wrap .cont03, .sub0302_wrap .cont04 {
            padding: 60px 15px 10px;
        }
    }

    @media all and (max-width: 800px) {
        /*입원안내*/
        .sub0302_wrap .cont01 h4, h5.sub0302_tit, h5.wh_tit {
            font-size: 24px;
        }

        h6.sub0302_tit02 {
            font-size: 17px;
        }

        .sub0302_wrap .cont01 p {
            font-size: 14px;
        }

        ul.num_ul li p, .sub0302_wrap .cont02 .right ul.dot_ul li, .sub0302_wrap .cont02 .right > div, ul.dot_ul li, ul.num_ul li .num2 {
            font-size: 13px;
        }

        .sub0302_wrap .cont02 {
            display: block;
        }

        .sub0302_wrap .cont02 .left {
            width: 100%;
            float: none;
            height: 150px;
        }

        .sub0302_wrap .cont02 .right {
            width: 100%;
            float: none;
        }

        .sub0302_wrap .cont01 h4 {
            margin-bottom: 20px;
        }

        .sub0302_wrap .cont03 .left, .sub0302_wrap .cont03 .right, .sub0302_wrap .cont04 .left, .sub0302_wrap .cont04 .right {
            width: 100%;
            float: none;
            padding: 0;
        }

        .sub0302_wrap .cont03 .left, .sub0302_wrap .cont04 .left {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ccc;
        }
    }

    @media all and (max-width: 800px) {
        .sub0302_wrap .cont04.last {
            margin-top: 0;
            padding: 50px 0 0;
        }

        .sub0302_wrap .cont04 .doctors_mov {
            width: 100%;
        }

        .sub0302_wrap .cont04 .information {
            margin-top: 20px;
            padding: 0;
            width: 100%;
        }

        .sub0302_wrap .cont04 .information .notice {
            margin-bottom: 50px;
            padding: 0 15px;
        }
    }

    @media all and (max-width: 400px) {
        /*입원안내*/
        .sub0302_wrap .cont01 h4, h5.sub0302_tit, h5.wh_tit {
            font-size: 20px;
        }

        .sub0302_wrap .cont01 p {
            font-size: 13px;
            white-space: normal;
        }

        ul.num_ul li p, .sub0302_wrap .cont02 .right ul.dot_ul li, .sub0302_wrap .cont02 .right > div, ul.dot_ul li, ul.num_ul li .num2 {
            font-size: 0.97em;
        }


    }
</style>

<style>
    .root_06_04 {
        display: inline-block;
        width: 100%;
        margin: 50px 0;
    }
    .cont01_w{
        max-width: 860px;
        height: 200px;
        margin: 0 auto;
        margin-bottom: 80px;
        position: relative;
    }
    .sub0302_wrap .cont01{
        max-width: 800px;
        float: left;
        padding: 0;
        background: none;
    }
    .left_sbrackets{
        position: relative;
        width: 30px;
        border: 5px solid #d3d3d3;
        border-right: transparent;
        height: 150px;
        float: left;
    }
    .right_sbrackets{
        position: relative;
        width: 30px;
        border: 5px solid #d3d3d3;
        border-left: transparent;
        height: 150px;
        float: left;
    }
    .title{
        max-width: 800px;
        font-family: NanumSquare;
        font-size: 47px;
        font-weight: bold;
        margin: 0 auto 30px;
        color: #3f3f3f;
        width: 100%;
        text-align: center;
        line-height: 1.2;
    }
    .title_s{
        max-width: 800px;
        font-family: NanumSquare;
        font-size: 24px;
        color: #3f3f3f;
        margin: 0 auto;
        width: 100%;
        text-align: center;
        line-height: 1.2;
    }
    .cont03{
        position: relative;
    }
    h5.sub0302_tit_s {
        font-size: 42px;
        font-weight: 600;
        margin-bottom: 55px;
        color: white;
        text-align: center;
        position: relative;
        z-index: 10;
    }
    h5.sub0302_tit_s:before {
        content: "";
        position: absolute;
        top: -80px;
        left: 18%;
        width: 133px;
        height: 101px;
        background:url("https://cheongmac.blob.core.windows.net/common/ic_root06_first_comma.svg") no-repeat center center/cover;
    }
    h5.sub0302_tit_s:after {
        content: "";
        position: absolute;
        top: 20px;
        left: 66%;
        width: 62px;
        height: 47px;
        background:url("https://cheongmac.blob.core.windows.net/common/ic_root06_last_comma.svg") no-repeat center center/cover;
    }
    .container{
        max-width: 900px;
    }
    ul.dot_ul li {
        font-size: 18px;
        list-style: disc;
        margin-left: 25px;
        color: white;
        line-height: 140%;
        margin-bottom: 30px;
        word-break: keep-all;
        white-space: pre-line;
        letter-spacing: -0.9px;
    }
    .sub0302_wrap .bk {
        color: #ffc596;
    }
    h5.sub0302_tit {
        font-size: 42px;
        font-weight: 600;
        margin-bottom: 55px;
        color: black;
        text-align: center;
        position: relative;
    }
    .container1{
        max-width: 1200px;
        margin: 0 auto;
    }
    .sub0302_wrap .cont04 .doctors_mov {
        width: 100%;
    }
    .left1, .right1{
        float: left;
        width: 47%;
        height: 300px;
        margin: 15px;
        padding: 50px;
        background-color: #fbfbfb;
    }
    ul.dot_ul1 li {
        color: #3f3f3f;
    }
    h5.sub0302_tit_x {
        font-size: 42px;
        font-weight: 600;
        color: black;
        text-align: left;
        position: relative;
        margin-bottom: 20px;
        line-height: 1;
    }
    .sub0302_wrap .cont05 {
        padding: 50px 15px 20px;
    }
    .container1 > h5.sub0302_tit_x{
        text-align: center;
    }
    ul.dot_ul1 li {
        margin-bottom: 4px;
    }

    @media screen and (max-width:950px){
        .root_06_04 {
            margin: 30px 0;
        }
        .cont01_w{
            width:330px;
        }
        .sub0302_wrap .cont01{
            max-width: 270px;
        }
        .title{
            font-size: 26px;
        }
        .title_s{
            font-size: 15px;
        }
        .left1, .right1{
            width: 95%;
            padding: 20px;
        }
        h5.sub0302_tit_x {
            font-size: 36px;
        }
        .left_sbrackets, .right_sbrackets{
            height: 200px;
        }
        h5.sub0302_tit_s:before {
            width: 66px;
            height: 50px;
            top: -65px;
            left: 20%;
        }

        h5.sub0302_tit_s:after {
            width: 31px;
            height: 23px;
            top: 35px;
            left: 74%;
        }
    }
    @media screen and (max-width:574px){
        h5.sub0302_tit_s:before {
            left: 0%;
        }

        h5.sub0302_tit_s:after {
            left: 88%;
        }

    }
</style>
<div class="wrap">
    <div id="contents">
        <?php
        include_once('../page_top.php');
        ?>
        <section class="on">
            <div class="root_06_04">
                <div class="sub0302_wrap fade_in_up">
                    <div class="cont01_w">
                        <div class="left_sbrackets"></div>
                        <div class="cont01">
                            <h2 class="title">편안한 케어를 위한 청맥의 입원시스템</h2>
                            <div class="title_s">청맥병원에는 수술 후 충분한 안정을 취할 수 있는 입원실이 준비되어 있습니다.
                                이곳에서는 전문 의료진이 치료 이후의 경과 추적을 철저하게 진행합니다.
                                안심하고 치료하여 안락한 일상을 돌아갈 수 있는 청맥 입원 시스템을 만나보세요.</div>
                        </div>
                        <div class="right_sbrackets"></div>
                    </div>
                    <div class="cont03">
                        <div class="container">
                            <h5 class="sub0302_tit_s">수술 전 주의사항 </h5>
                            <div class="l_r_wrap">
                                <div class="left">
                                    <ul class="dot_ul">
                                        <li>악세서리는 빼고 오세요.</li>
                                        <li>입원 시 <b>세면도구, 치약, 칫솔</b> 등 챙겨와주세요.</li>
                                        <li>당일 퇴원은 <b class="bk">오후 2시 ~ 오후 3시</b>
                                            당일 퇴원시 운전은 위험합니다.
                                            <b>대중교통</b>을 이용해주세요.
                                        </li>
                                    </ul>
                                </div>
                                <div class="right">
                                    <ul class="dot_ul">
                                        <li>아침식사는 <b class="bk">당일 8시 전에 드시고 금식</b>하셔야합니다.</li>
                                        <li><b class="bk">혈압약, 당뇨약, 혈액순환제(아스피린)</b> 등 평소 드시는 약이 있을 경우, 말씀해 주세요.</li>
                                        <li><b class="bk">혈압약을 복용해주세요.</b> 당뇨약은 드시지 마시고 오세요</li>
                                        <li>색조 화장, 매니큐어는 지우고 오셔야 합니다.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cont04">
                        <div class="container1">
                            <h5 class="sub0302_tit_x">수술 후 주의사항</h5>
                            <div class="doctors_mov">
                                <div class="videoWrapper">
                                    <video controls autoplay style="width: 100%; outline: none!important;">
                                        <source src="<?=ST_UPLOAD_URL?>/discharge.mp4" type="video/mp4">
                                    </video>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cont05">
                        <div class="container1">
                            <div class="left1">
                                <h5 class="sub0302_tit_x">수술후 꼭 지켜주세요</h5>
                                <div class="information">
                                    <div class="notice">
                                        <ul class="dot_ul1">
                                            <li>1. 의료용 압박스타킹 착용.</li>
                                            <li>2. 금연, 금주(2~3주)</li>
                                            <li>3. 찜질방, 사우나, 목욕탕 2~3주 삼가 해주세요.</li>
                                            <li>4. 힘든 운동은 피해주세요.<br>&nbsp;[등산, 마라톤, 필라테스, 근력운동 등 격한운동]</li>
                                            <li>5. 가벼운 운동(1시간 미만 걷기운동) 해주세요.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="right1">
                                <h5 class="sub0302_tit_x">외래 내원</h5>
                                <div class="information" style="padding: 0">
                                    <div class="notice">
                                        <ul class="dot_ul1">
                                            <li>1주 | 수술 부위 확인</li>
                                            <li>1달 | 수술 경과 관찰 및 추가 치료</li>
                                            <li>6달 | 전체적인 경과 관찰 (초음파 검사로 확인)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
<?php
include_once('../footer.php');
?>