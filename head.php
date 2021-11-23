<?php

// post 조건 검색시 세션저장
if(!empty($_POST['ss_seq'])&&!empty($_POST['ss_id'])&&!empty($_POST['user_type'])&&!empty($_POST['user_name'])){
    session_start();
    $_SESSION['ss_seq'] = $_POST['ss_seq'];
    $_SESSION['ss_id'] = $_POST['ss_id'];
    $_SESSION['user_type'] = $_POST['user_type'];
    $_SESSION['user_name'] = $_POST['user_name'];
    $_SESSION['user_num'] = $_POST['user_name'];
    $_SESSION['user_sex'] = $_POST['user_name'];
    session_write_close();
}

// 기본연결
include_once('head_sub.php');
include_once('head_layout.php');
include_once('modal_alert.php');
include_once('modal_quick.php');
include_once('quick_icon.php');

// ss_id값이 있을 경우 임시 temp 값 삭제
if(!empty($_SESSION['ss_id'])){
    $_SESSION['ss_temp'] = '';
}

?>
<div class="quick_bar_m">
    <ul>
        <!-- 청맥안내 -->
        <a class="about">
            <li>
                <span onclick="location.href='/06/03.php'"></span>
            </li>
        </a>
        <!-- 나의의료진 -->
        <a class="doctors" onclick="doctors_modal_open('recommendation')">
            <li><span></span></li>
        </a>
        <!-- 의료진상담 -->
        <a class="counseling" href="<?=URL_MENU_10?>/09.php" target="_blank">
            <li><span></span></li>
        </a>
        <!-- 치료후기 -->
        <a class="review" href="<?=URL_MENU_05?>/06.php" target="_blank">
            <li><span></span></li>
        </a>
        <!-- SNS -->
        <a class="sns">
            <li>
                <span onclick="sns_div_view()"></span>
                <div class="sns_div">
                    <div>
                        <button onclick="sns_select(1)"></button>
                    </div>
                    <div>
                        <button onclick="sns_select(3)"></button>
                    </div>
                    <div>
                        <button onclick="sns_select(2)"></button>
                    </div>
                </div>
            </li>
        </a>
    </ul>
</div>