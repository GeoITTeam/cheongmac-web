<div class="slide sct4" data-anchor="어떻게">
    <?php
    include_once('./05/modal_care.php');
    include_once('./05/module_care.php');
    ?>
    <link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/care.css"/>
    <div class="thumbnail_bg">
        <div class="thumbnail_bg_1 thumbnail_bg_wrap" id="thumbnail_bg_1"></div>
        <div class="thumbnail_bg_2 thumbnail_bg_wrap" id="thumbnail_bg_2"></div>
        <div class="thumbnail_bg_3 thumbnail_bg_wrap" id="thumbnail_bg_3"></div>
        <div class="thumbnail_bg_4 thumbnail_bg_wrap" id="thumbnail_bg_4"></div>
        <div class="thumbnail_bg_5 thumbnail_bg_wrap" id="thumbnail_bg_5"></div>
    </div>
    <div class="outer">
        <div class="subject wh">
            <div class="title">
                <strong>어떻게</strong>
                <br>
                좋아졌나요?
            </div>
            <ul class="hashtag">
                <div class="view_pc">
                    <li class="point">#꿈만같은매일</li>
                    <li>#환자중심치료</li>
                    <li>#근본적인원인파악</li>
                </div>
                <div class="view_m">
                    <li class="point">#꿈만같은매일</li>
                    <li>#환자중심치료</li>
                    <br>
                    <li class="mb_0">#근본적인원인파악</li>
                </div>
            </ul>
        </div>
        <div class="inner">
            <div class="content">
                <div class="thumbnail_slide">
                    <div class="swiper-container slide4_swiper">
                        <div class="swiper-wrapper">
                            <?php
                            for($i = 1; $i < 6; $i++) {
                            switch($i){
                                case 5:
                                    $row['seq'] = '2651';
                                    $nameLine1 = '이제는 삶이';
                                    $nameLine2 = '즐거워요.';
                                    break;
                                case 2:
                                    $row['seq'] = '2652';
                                    $nameLine1 = '피부궤양도';
                                    $nameLine2 = '하지정맥류였나요?';
                                    break;
                                case 3:
                                    $row['seq'] = '2641';
                                    $nameLine1 = '아이들과 공놀이가';
                                    $nameLine2 = '꿈이었어요.';
                                    break;
                                case 4:
                                    $row['seq'] = '2650';
                                    $nameLine1 = '숨이 차서';
                                    $nameLine2 = '힘이 들었어요.';
                                    break;
                                case 1:
                                    $row['seq'] = '2656';
                                    $nameLine1 = '수술하기 위해';
                                    $nameLine2 = '맨해튼에서 왔어요.';
                                    break;
                            }
                            ?>
                                <div class="swiper-slide slide_<?=$i?>" onclick="care_modal_open('care_view','<?=$row['seq']?>');">
                                    <div class="thumbnail">
                                        <img src="<?=ST_MAIN_URL?>/img_main_slide4_pc_slide<?=$i?>_thumbnail.png"/>
                                        <div class="title">
                                            <span>Episode <?=$i?></span>
                                            <p><?=$nameLine1?>
                                                <?=$nameLine2?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-count"><span id="now"></span>/<span id="total"></span></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>

                        <div class="slide_progress">
                            <div class="progressbar">
                                <div class="item _1">
                                    <span onclick="slide4_episode_select('0')" class="now"></span>
                                    <span onclick="slide4_episode_select('1')"></span>
                                    <span onclick="slide4_episode_select('2')"></span>
                                    <span onclick="slide4_episode_select('3')"></span>
                                    <span onclick="slide4_episode_select('4')"></span>
                                </div>
                                <div class="item _2">
                                    <span onclick="slide4_episode_select('0')" class="full"></span>
                                    <span onclick="slide4_episode_select('1')" class="now"></span>
                                    <span onclick="slide4_episode_select('2')"></span>
                                    <span onclick="slide4_episode_select('3')"></span>
                                    <span onclick="slide4_episode_select('4')"></span>
                                </div>
                                <div class="item _3">
                                    <span onclick="slide4_episode_select('0')" class="full"></span>
                                    <span onclick="slide4_episode_select('1')" class="full"></span>
                                    <span onclick="slide4_episode_select('2')" class="now"></span>
                                    <span onclick="slide4_episode_select('3')"></span>
                                    <span onclick="slide4_episode_select('4')"></span>
                                </div>
                                <div class="item _4">
                                    <span onclick="slide4_episode_select('0')" class="full"></span>
                                    <span onclick="slide4_episode_select('1')" class="full"></span>
                                    <span onclick="slide4_episode_select('2')" class="full"></span>
                                    <span onclick="slide4_episode_select('3')" class="now"></span>
                                    <span onclick="slide4_episode_select('4')"></span>
                                </div>
                                <div class="item _5">
                                    <span onclick="slide4_episode_select('0')" class="full"></span>
                                    <span onclick="slide4_episode_select('1')" class="full"></span>
                                    <span onclick="slide4_episode_select('2')" class="full"></span>
                                    <span onclick="slide4_episode_select('3')" class="full"></span>
                                    <span onclick="slide4_episode_select('4')" class="now"></span>
                                </div>
                            </div>
                            <div class="playing_status">
                                <img class="btn_stop" src="<?=ST_MAIN_URL?>/btn_main_slide4_pc_slide_stop_btn.svg">
                                <img class="btn_start" src="<?=ST_MAIN_URL?>/btn_main_slide4_pc_slide_start_btn.svg">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="episode">
                    <h2></h2>
                    <h1></h1>
                    <p></p>
                    <div class="episode_view">더 보기<span></span></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- e: 슬라이드4 코드 -->
