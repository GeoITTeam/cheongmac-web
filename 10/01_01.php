<?php
// 기본 코드
include_once('../head.php');
include_once('../modal_alert.php');
include_once('../module_start.php');

// 의존 코드
include_once('module_member.php');

// 수정모드 확인
$mode = $_GET['mode'];
if(!empty($mode)){
    echo"
        <script>
            gtag('event', 'update_verification_1');
        </script>
    ";
}

// 이전페이지 기능 저장 및 이동
$main_domain = explode('/',AUTH_PAGE);
$check_domain = $main_domain[count($main_domain) - 1];
$request_url = AUTH_PAGE."/10/01_01.php";
$save_url = $_GET['save_url'];

if(empty($save_url)){

    // 변수처리
    $save_url = $_SERVER['HTTP_REFERER'];
    $save_url_filter_1 = explode("?",$save_url);
    $save_url = $save_url_filter_1[0];
    $save_url_filter_2 = explode("/",$save_url);

    // 예외처리
    $save_url = str_replace($save_url_filter_2[count($save_url_filter_2) - 3], $check_domain, $save_url);
    if($save_url_filter_2[count($save_url_filter_2) - 1] == '02.php'
        && $save_url_filter_2[count($save_url_filter_2) - 2] == '10'){
        $save_url = str_replace('02.php','index.php',$save_url);
        $save_url = str_replace('/10/','/',$save_url);
    }
    if($save_url_filter_2[count($save_url_filter_2) - 1] == '01_04.php'
        && $save_url_filter_2[count($save_url_filter_2) - 2] == '10'){
        $save_url = str_replace('01_04.php','index.php',$save_url);
        $save_url = str_replace('/10/','/',$save_url);
    }
    if($save_url_filter_2[count($save_url_filter_2) - 1] == 'auto_login.php'){
        $save_url = str_replace('auto_login.php','index.php',$save_url);
    }

    // 인자값 만들기
    $request_url = $request_url."?save_url=$save_url";
    if($mode){
        $request_url = $request_url."&mode=update";
    }

    echo
    "<script>
        document.location.href='$request_url';
    </script>";
}

// 비로그인시 id값 체크
$id = $_POST['id'];
if(empty($id)){
    $id = $_GET['id'];
}

?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<div class="wrap">
    <div id="contents_10_01_01" class="cnt_wrap">
        <div id="memberjoin_1_1" class="w_wrap">
            <ol class="at_tab">
                <li class="on"><span>01</span> <span class="arrow_next_on"> </li>
                <li><span>02</span> <span class="arrow_next"> </li>
                <li><span>03</span> <span class="arrow_next"> </li>
                <li class="last"><span>04</span></li>
            </ol>
            <div class="section_title_sub">
                <h2 class="title"><span>01.</span> <?=$MENU_NAME_10_1_1?></h2>
            </div>
            <div class="content">
                <h4 class="g_tit">회원약관동의</h4>
                <p class="txt1"><?=$mode == 'update'? '회원수정':'회원가입'?>은 실명을 원칙으로하며 허위기재나 타인의 정보를 도용하여 가입된 경우, 사전통보 없이 탈퇴될 수 있음을 미리 알려드립니다.</p>
                <form name="frm" class="provision_form" method="post" action="/10/01_02.php">
                    <input type="hidden" name="save_url" value="<?=$save_url?>">
                    <input type="hidden" name="mode" value="<?=$mode?>">
                    <input type="hidden" name="id" value="<?=$id?>">
                    <fieldset>
                        <div class="check_box ckeck_space" id="chk5">
                            <label for="check5">
                                <input type="checkbox" id="check5" name="check5" value="Y" onclick="document.frm.check2.focus();"/>
                                <div class="privacy_custom_box"></div>
                                <span> 만 14세이상 입니다. </span>
                            </label>
                        </div>
                        <div class="check_box ckeck_space" id="chk2">
                            <label for="check2">
                                <input type="checkbox" id="check2" name="check2" value="Y" onclick="document.frm.check3.focus();"/>
                                <div class="privacy_custom_box"></div>
                                <span> 청맥병원 이용약관 </span>
                            </label>
                        </div>
                        <div class="at_box heighter">
                            <h5>[ 개인정보의 수집 및 이용목적 ]</h5>
                            <h6>
                                청맥병원은 수집한 개인정보를 다음의 목적을 위해 활용합니다. 이용자가 제공한 모든 정보는 하기 목적에 필요한 용도 이외로는 사용되지 않으며 이용 목적이 변경될 시에는 사전 동의를 구할 것입니다.<br>
                                <br>
                                &nbsp; - 홈페이지 회원 가입 / 수정 / 관리에 관한사항<br>
                                &nbsp; - 회원제 서비스 이용에 따른 본인확인에 관한사항<br>
                                &nbsp; - 각종 게시판 이용에 관한사항<br>
                                &nbsp; - 민원사무처리를 위한 본인확인, 민원사항확인 및 처리, 결과에 대한 통보<br>
                            </h6>
                            <br>
                            <h5>[ 개인정보 항목 및 수집방법 ]</h5>
                            <h6>
                                청맥병원은 아래와 명시된 항목과 수집방법을 사용하고 있습니다.<br>
                                <br>
                                &nbsp; - 수집항목 : ID, 비밀번호, 성명 ,전화번호, 이동통신전화번호, 생년월일, 탄생년도<br>
                                &nbsp; - 개인정보 수집방법 : 홈페이지, 서면양식, 팩스, 전화, 이메일<br>
                            </h6>
                            <br>
                            <h4>[ 개인정보 보유 및 이용기간 ]</h4>
                            <h5>
                                청맥병원은 본 동의서에 명시된 수집목적에 따라 아래 보유기간 동안 개인정보를 보유합니다.<br>
                                <br>
                                &nbsp; - 회원가입 및 수정 정보 : 회원가입 탈퇴시까지<br>
                                &nbsp; - 진료서비스의 제공을 위하여 수집한 정보: 의료법 기준에 의함<br>
                                &nbsp; - 본인 확인에 관한 기록 : 6개월 (정보통신망 이용촉진 및 정보보호 등에 관한 법률)<br>
                                &nbsp; - 방문에 관한 기록 : 3개월 (통신비밀보호법)<br>
                                &nbsp; - 민원사무처리를 위한 정보 : 민원처리 종료 후 3년<br>
                                &nbsp; - 수집 목적이 달성된 후에도 보존할 필요성이 있는 경우에는 보유기간을 연장할 수 있습니다.<br>
                            </h5>
                            <br>
                            <h5>[ 홈페이지 회원정보 ]</h5>
                            <h6>
                                회원이 탈퇴하거나 회원에서 제명된 때 다만, 수집목적 또는 제공받은 목적이 달성된 경우에도 상법 등 법령의 규정에 의하여 보존할 필요성이 있는 경우에는 귀하의 개인정보를 보유할 수 있습니다.<br>
                                <br>
                                &nbsp; - 소비자의 불만 또는 분쟁처리에 관한 기록 : 3년 (전자상거래 등에서의 소비자보호에 관한 법률)<br>
                                &nbsp; - 신용정보의 수집/처리 및 이용 등에 관한 기록 : 3년 (신용정보의 이용 및 보호에 관한 법률)<br>
                                &nbsp; - 본인 확인에 관한 기록 : 6개월 (정보통신망 이용촉진 및 정보보호 등에 관한 법률)<br>
                                &nbsp; - 방문에 관한 기록 : 3개월 (통신비밀보호법)<br>
                                &nbsp; - 민원사무처리를 위한 정보 : 민원처리 종료 후 3년<br>
                                &nbsp; - 수집 목적이 달성된 후에도 보존할 필요성이 있는 경우에는 보유기간을 연장할 수 있습니다.<br>
                            </h6>
                        </div>
                        <div class="check_box ckeck_space" id="chk3">
                            <label for="check3">
                                <input type="checkbox" id="check3" name="check3" value="Y"/>
                                <div class="privacy_custom_box"></div>
                                <span> 개인정보 제3자 제공관련 안내</span>
                            </label>
                        </div>
                        <div class="at_box">
                            <h5>[ 개인정보 제3자 제공관련 ]</h5>
                            <h6>
                                청맥병원은 고객님의 정보를 제3자에게 제공하지 않습니다.<br>
                            </h6>
                        </div>
                        <div class="check_box ckeck_space" id="chk4">
                            <label for="check4">
                                <input type="checkbox" id="check4" name="check4" value="Y"/>
                                <div class="privacy_custom_box"></div>
                                <span> 동의거부권리 및 동의철회 행사방법</span>
                            </label>
                        </div>
                        <div class="at_box">
                            <h5>[ 동의거부권리 및 동의철회 행사방법 ]</h5>
                            <h6>
                                청맥병원은 고객님의 동의없이 고객님의 정보를 일체 수집하지 않으며, 아래 내용을 준수합니다.<br>
                                <br>
                                &nbsp; - 이용자는 청맥병원 홈페이지에서 수집하는 개인정보에 대해 동의를 거부할 권리가 있으며 동의 거부 시에는 회원 가입 및 게시판 이용 등의 회원제 서비스가 일부 제한될 수 있습니다.<br>
                                &nbsp; - 개인정보 동의철회를 하고자 할 경우에는 개인정보처리방침에 기재된 개인정보 보호책임자 또는 담당자에게 서면, 전화 또는 이메일로 연락하시면 본인 확인 절차를 거쳐 바로 개인정보 삭제 조치하겠습니다.<br>
                            </h6>
                        </div>
                        <div class="check_box all">
                        <span>
                            <label for="check1">
                                <input type="checkbox" id="check1" name="check1" onclick="allCheck(this)" value="Y"/>
                                <div class="privacy_custom_box"></div>
                                <span> 위의 내용을 모두 읽었으며 이에 동의합니다.</span>
                            </label>
                        </span>
                        </div>
                        <p class="btn_center"><a href="#" onclick="checkMember()" class="btn_normal1 yg_color">다음단계</a></p>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $('#check2,#check3,#check4,#check5').click(function(){
            let allCheck = $('#check2').is(":checked") && $('#check3').is(":checked") && $('#check4').is(":checked") && $('#check5').is(":checked");

            if(allCheck){
                $('#check1').prop('checked',true);
            }else{
                $('#check1').prop('checked',false);
            }
        });

    });
</script>