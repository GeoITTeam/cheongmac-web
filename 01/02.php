<?php
include_once('../head.php');
include_once('../page_chk.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<div class="introduction_wrap">
    <div class="introduction_container">
        <?php
        include_once('../page_top.php');
        ?>
        <div class="introduction">
            <div class="content section_1">
                <div class="content_txt">
                    <h2 class="anime_maintitle">
                        <span>반갑습니다.</span>
                        <br>
                        <span>청맥병원</span>
                        <br>
                        <span>입니다.</span>
                    </h2>
                </div>
                <figure class="content_img" data-bottom-top="transform: translate3d(0px, 100px, 0px)"
                        data-top-bottom="transform: translate3d(0px, -150px, 0px)">
                    <img class="anime_img" src="<?=ST_CONTENTS_URL?>/page_1_2_1.png"/>
                </figure>
            </div>
            <div class="content section_2">
                <div class="obj_combine">
                    <figure class="content_img" data-bottom-top="transform:translate3d(0px, -1300px, 0px)"
                            data-top-bottom="transform:translate3d(0px, -50px, 0px)">
                        <img class="anime_img" src="<?=ST_CONTENTS_URL?>/page_1_2_2.png"/>
                    </figure>
                    <div class="content_txt po_absolute story">
                        <b class="anime_subtitle" id="start_position">
                            오직 환자분들의
                            <br>
                            &lt;혈관 건강&gt;만을 생각하고
                        </b>
                        <p class="anime_description">
                            청맥은 환자분들의
                            <br>
                            혈관 건강을 생각하는 병원으로
                            <br>
                            건강한 삶을 찾아드리고자
                            <br>
                            항상 연구하고 노력하고 있습니다.
                        </p>
                        <div class="scroll_down_anime">
                            <img src="<?=ST_CONTENTS_URL?>/page_1_1_scrolldown.svg">
                        </div>
                    </div>
                    <figure class="content_img" data-bottom-top="transform:translate3d(0px, 100px, 0px)"
                            data-top-bottom="transform:translate3d(0px, -100px, 0px)">
                    <img class="title_svg anime_img" src="<?=ST_CONTENTS_URL?>/page_1_2_2_title.svg"/>
                    </figure>
                </div>
                <div class="content_txt po_relative story">
                    <b class="anime_subtitle">
                        &lt;함께, 더 멀리&gt;
                        <br>
                        환자의 삶까지 고려하며
                    </b>
                    <p class="anime_description">
                        환자분의 상태가 어떤지 정확하게 진단하고
                        <br>
                        투명한 과정으로 진료함으로써,
                        <br>
                        환자분의 불편한 부분만이 아닌
                        <br>
                        건강한 삶까지 생각합니다.
                        <br><br>
                        아울러 '함께, 더 멀리'라는
                        <br>
                        병원이념을 바탕으로, 이주 노동자를 위한
                        <br>
                        의료봉사, 의료자문 등 공유와 나눔의 가치를
                        <br>
                        실현함으로써 우리 사회의 건강에도 앞장섭니다.
                    </p>
                </div>
            </div>
            <div class="content section_3">
                <div class="obj_combine">
                    <figure class="content_img" data-bottom-top="transform:translate3d(0px, 100px, 0px)"
                            data-top-bottom="transform:translate3d(0px, -150px, 0px)">
                        <img class="anime_img" src="<?=ST_CONTENTS_URL?>/page_1_2_3.png"/>
                    </figure>
                    <div class="content_txt po_absolute story">
                        <b class="anime_subtitle">
                            &lt;가족의 마음&gt;으로
                            <br>
                            치료합니다.
                        </b>
                        <p class="anime_description">
                            2010년 4월 5일 개원 이래
                            <br>
                            환자분의 아픔을
                            <br>
                            의사이기 이전에 가족의 마음으로
                            <br>
                            헤아리는 데 집중하고 있습니다.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type='text/javascript' src='<?=JS_URL?>/jquery.waypoints.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/ScrollToPlugin.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/skrollr.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/SplitTextmin.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/sub.js'></script>
<script>
    let anime_dura = 1500;
    let scrollPosition = $("#start_position").offset().top;
    scrollPosition = scrollPosition - 355;
</script>
<?php
include_once('../footer.php');
?>