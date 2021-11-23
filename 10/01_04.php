<?php
include_once('../head.php');

// url 저장하기
$save_url = $_POST['save_url'];
if(empty($save_url)){
    $save_url = $_GET['save_url'];
}
if(empty($save_url)){
    $save_url = AUTH_PAGE.'/index.php';
}

// 모드변환
$mode = $_POST['mode'];
if(empty($mode)){
    $mode = $_GET['mode'];
}
switch($mode){
    case 'update':
        if(!empty($mode)){
            echo"
            <script>
                gtag('event', 'update_verification_4');
            </script>
            ";
        }
        $MENU_NAME_10_1_4 = '회원수정';
        $ment = '청맥병원 회원정보가 수정되었습니다.';
        break;
    default:
        $ment = '청맥병원 회원이 되신 것을 축하드립니다.';
}
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<div class="wrap">
    <div id="contents_10_01_04" class="cnt_wrap">
        <div id="memberjoin_1_4" class="w_wrap">
            <div class="content">
                <ol class="at_tab">
                    <li><span>01</span> <span class="arrow_next"> </li>
                    <li><span>02</span> <span class="arrow_next"> </li>
                    <li><span>03</span> <span class="arrow_next"> </li>
                    <li class="on last"><span>04</span></li>
                </ol>
                <div class="section_title_sub">
                    <h2 class="title"><span>04.</span> <?=$MENU_NAME_10_1_4?></h2>
                </div>

                <form class="finish_form" action="">
                    <fieldset>
                        <div class="icon_insertFinish">
                            <div class="icon_img"></div>
                        </div>
                        <div class="member_wrap finish_wrap">
                            <div class="member_cnt">
                                <p class="finish_txt">
                                    <span id="bigfont" class="lg-bigfont"><?=$ment?></span><br>
                                    최상의 의료서비스를 최우선으로 생각하는 청맥이 되겠습니다.
                                </p>
                                <p><a id='btn_back' href="<?=$save_url?>" class="btn_normal1 yg_color">이전으로</a></p>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>
