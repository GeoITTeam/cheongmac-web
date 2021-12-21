<?php
// post 조건 검색시 세션저장
if(!empty($_POST['ss_seq'])&&!empty($_POST['ss_id'])&&!empty($_POST['user_type'])&&!empty($_POST['user_name'])){
    session_start();
    $_SESSION['ss_seq'] = $_POST['ss_seq'];
    $_SESSION['ss_id'] = $_POST['ss_id'];
    $_SESSION['user_type'] = $_POST['user_type'];
    $_SESSION['user_name'] = $_POST['user_name'];
    session_write_close();
}

// 기본연결
include_once('head_sub.php');
include_once('head_layout.php');
include_once('modal_alert.php');
include_once('modal_quick.php');
include_once('quick_icon.php');
?>

<div class="quick_bar_m">
    <ul>
        <a class="about"><li><span onclick="location.href='/06/03.php'"></span></li></a>
        <a class="doctors"><li><span onclick="doctors_modal_open('recommendation')"></span></li></a>
        <a class="counseling"><li><span onclick="location.href='/10/09.php'"></span></li></a>
        <a class="review"><li><span onclick="location.href='/05/06.php'"></span></li></a>
        <a class="gallery"><li><span onclick="location.href='/gallery'"></span></li></a>
    </ul>
</div>