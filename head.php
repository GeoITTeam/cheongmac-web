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
        <a target="_blank" href="/06/03.php" class="about"><li><span></span></li></a>
        <a onclick="doctors_modal_open('recommendation')" class="doctors"><li><span></span></li></a>
        <a target="_blank" href="/10/09.php" class="counseling"><li><span></span></li></a>
        <a target="_blank" href="/05/06.php" class="review"><li><span></span></li></a>
        <a target="_blank" href="https://talk.naver.com/W45L2X" class="talktalk" ><li><span></span></li></a>
    </ul>
</div>
