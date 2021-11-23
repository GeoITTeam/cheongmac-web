<?php
// 기본 코드
include_once('../head.php');
include_once('../modal_alert.php');
include_once('../module_start.php');

// 인증 모달
include_once('modal_pass.php');

// 추가 코드
include_once('module_member.php');
include_once('module_pass.php');

// 수정모드 확인
$mode = $_POST['mode'];
if(empty($mode)){
    $mode = $_GET['mode'];
}
if(!empty($mode)){
    echo"
        <script>
            gtag('event', 'update_verification_2');
        </script>
    ";
}

// 이전페이지 저장
$save_url = $_POST['save_url'];
if(empty($save_url)){
    $save_url = $_GET['save_url'];
}

// 루트페이지 체크 (허가된 페이지 이동을 위해 고정url으로 강제이동)
$check_type = explode("/", $_SERVER['HTTP_HOST']);
$make_url = 'https://yeshazi.com/10/01_02.php';
if($save_url){
    $make_url = $make_url.'?save_url='.$save_url;
    if($mode){
        $make_url = $make_url.'&mode='.$mode;
    }
}

if($check_type[0] != 'yeshazi.com'){
    echo
    "<script>
        document.location.href='$make_url';
    </script>";
}

// 비로그인시 id값 체크
$id = $_POST['id'];
if(empty($id)){
    $id = $_GET['id'];
}

?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/pass.css"/>
<div class="wrap">
    <div id="contents_10_01_02" class="cnt_wrap">
        <div id="memberjoin_1_2" class="w_wrap">
            <div class="content">
                <ol class="at_tab">
                    <li><span>01</span> <span class="arrow_next"> </li>
                    <li class="on"><span>02</span> <span class="arrow_next_on"> </li>
                    <li><span>03</span> <span class="arrow_next"> </li>
                    <li class="last"><span>04</span></li>
                </ol>
                <div class="section_title_sub">
                    <h2 class="title"><span>02.</span> <?=$MENU_NAME_10_1_2?></h2>
                </div>
                <div class="join_txt_box">
                    <h2>실명 및 연령 확인을 위한<br class="display_m"> <em>인증 절차</em>입니다</h2>
                    <ul>
                        <li>본인 실명확인 및 미성년자와의 거래 제한 등 연령 별 서비스 제공을 위한 본인확인 절차입니다.</li>
                        <li>입력하신 개인정보 인증은 가입전까지 인증 이외의 용도로 이용 또는 저장하지 않습니다.</li>
                        <li>청맥병원은 정보통신망 이용촉진 및 정보보호 등에 관한 법률 개정에 따라서 주민등록번호 수집을 하지 않습니다.</li>
                    </ul>
                    <div class="member_wrap pw_box">
                        <div class="member_cnt i_pin_box">
                            <form name="join_form" method="post" action="/10/01_03.php">
                                <fieldset>
                                    <div class="input_sum input_sum_w">
                                        <a id="confirmPass" class="btn_normal1 in" onclick="pass_modal_open('pass_view');">인증 받기</a>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
                <p class="nt" id="nt">* 인증이 완료되면 자동으로 다음절차로 이동합니다.</p>
            </div>
        </div>
    </div>
</div>
<form id='inputform' name='inputform' method='post' action='/10/01_03.php'>
    <input type='hidden' id='mode' name='mode' value='<?=$mode?>'>
    <input type='hidden' id='save_url' name='save_url' value='<?=$save_url?>'>
    <input type='hidden' id='id' name='id' value='<?=$id?>'>
    <input type='hidden' id='mb_name' name='mb_name' value=''>
    <input type='hidden' id='mb_phone' name='mb_phone' value=''>
    <input type='hidden' id='mb_email' name='mb_email' value=''>
    <input type='hidden' id='mb_birthday' name='mb_birthday' value=''>
    <input type='hidden' id='mb_gender' name='mb_gender' value=''>
</form>
