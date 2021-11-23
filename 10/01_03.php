<?php
// 기본 코드
include_once('../head.php');
include_once('../modal_alert.php');
include_once('../module_start.php');

// 추가 코드
include_once('module_member.php');
include_once('module_pass.php');

// 인증확인
$mb_name = $_POST['mb_name'];
$mb_phone = $_POST['mb_phone'];
$mb_email = $_POST['mb_email'];
$mb_birthday = $_POST['mb_birthday'];
$mb_gender = $_POST['mb_gender'];

// 아이디값 체크 (비로그인시 임시값 필수 확인)
$id = $_SESSION['ss_id'];
if(empty($id)){
    $id = $_POST['id'];
    if(empty($id)){
        $id = $_GET['id'];
    }
}

// 전화번호 확인
$arrayTel = explode('-',$mb_phone);

// 인증이 안될경우 페이지 이동체크
if(empty($mb_name) || empty($mb_phone) || empty($mb_email) || empty($mb_birthday) || empty($mb_gender)){

    echo "
            <script>
            location.href = '/10/02.php?error=authfail';
            </script>
        ";
}

// 14세 미만인 경우 가입 금지
$birth_time   = strtotime($mb_birthday);
$now          = date('Ymd');
$birthday     = date('Ymd' , $birth_time);
$mb_age =floor(($now - $birthday) / 10000);

if($mb_age < 14){

    echo "
            <script>
            location.href = '/10/02.php?error=agefail';
            </script>
        ";
}

// 이메일 확인하기
$mb_mail = explode('@',$mb_email);
$mb_mailID = $mb_mail[0];
$mb_mailAddress = $mb_mail[1];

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
                gtag('event', 'update_verification_3');
            </script>
            ";
        }
        echo"
        <script>
            // seq 확인
                let frm = document.formSession;     
                dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/single/id/$id';
                
                 // 결과
                axios
                .get(dataURL, data,{
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    
                    // seq 및 type값 확인
                    let checkSeq = res.data.seq;
                    let checkType = res.data.userType;
                
                    // 인증체크
                    dataURL = 'https://cheongmacbackend.azurewebsites.net/Members/seq/' + checkSeq;
                    data = {
                        'seq': checkSeq
                    };
                    
                    // 결과
                    axios
                        .get(dataURL, data,{
                            headers: {
                                accept: 'application/json',
                            }
                        })
                        .then((res) => {
                             let dataActive = res.data;
                             
                             // 아이디 보정
                             $('#id').val(dataActive.id);
                             $('#id').attr('readonly',true);
                             $('#id').addClass('read_only');
                             $('#idse_check').hide();
                             $('#id_check_ok').val('Y');
                             $('.update_hide').hide();
                             
                             // 기타 보정
                             $('#seq').val(checkSeq);
                             $('#type').val(checkType);
                             $('#user_name').val(dataActive.name);
                             $('#user_birthday').val('$mb_birthday');
                             $('#hphone1').val('$arrayTel[0]');
                             $('#hphone2').val('$arrayTel[1]');
                             $('#hphone3').val('$arrayTel[2]');
                             $('#mailID').val('$mb_mailID');
                             $('#mailAddress').val('$mb_mailAddress');
                             $('#address').val('$mb_mailAddress');
                             if(dataActive.allowNotificationsEmail){
                                 $('#yes2').attr('checked',true);
                             }else{
                                 $('#no2').attr('checked',true);
                             }
                             if(dataActive.allowNotificationsSMS){
                                 $('#yes3').attr('checked',true);
                             }else{
                                 $('#no3').attr('checked',true);
                             }
                             
                             // 기능변경
                             $('#btn_next').attr('onclick','sendUpdate();');
                          
                        })
                        .catch((err) => {
                           console.log(err);
                           alt_title.innerText='회원정보수정';
                           alt_msg[1].innerHTML = '비정상적인 접근이 발견되어 회원정보를 수정할 수 없습니다.<br>잠시후 다시 한번 확인해 주세요.';
        
                            alt_modal.style.display = 'block';
                            alt_check.onclick = function() {
                                alt_modal.style.display = 'none';
                            };
                            alt_close.onclick = function() {
                                alt_modal.style.display = 'none';
                            };
                        });
                })
                .catch((err) => {
                    console.log(err);
                   alt_title.innerText='회원정보수정';
                   alt_msg[1].innerHTML = '수정할 회원정보를 찾지못했습니다. 없습니다.<br>잠시후 다시 한번 확인해 주세요.';

                    alt_modal.style.display = 'block';
                    alt_check.onclick = function() {
                        alt_modal.style.display = 'none';
                    };
                    alt_close.onclick = function() {
                        alt_modal.style.display = 'none';
                    };
                });
        </script>
        ";
    default:
}

?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/pass.css"/>
<div id="chkID_modal" class="chk_wrap" style="display: none;">
    <div class="chk_content">
        <span class="chk_close" id="chkID_close">&times;</span>
        <div class="chk_title" id="chkID_title">아이디 확인</div>
        <div class="chk_result" id="chkID_complate">
            "<span class="chk_id"></span>"(은)는 <strong>사용할 수 있는 아이디</strong>입니다.
            <br>
            <br>
            <a onclick="
                javascript:document.join_form.user_id.readOnly = true;
                document.getElementById('chkID_modal').style.display = 'none';" class="btn_normal">사용하기</a>
            <br>
            <br>
        </div>
        <div class="chk_result" id="chkID_fail">
            "<span class="chk_id"></span>"(은)는 <strong class="chk_red">이미 사용 중인 아이디</strong>입니다.
            <br>
            <br>
        </div>
        <div>
            <p class="text">
                다른 아이디를 사용하시려면
                <br>
                새로운 아이디 입력 후, 중복 확인을 클릭하세요.
            </p>
            <div class="chk_input">
                <input type="text" id="chkID_id" name="chk_id" class="input_id" maxlength="12"
                       placeholder="다른 아이디를 입력 해 주세요"/>
            </div>
            <input type="button" alt="중복확인" class="btn_normal" onclick="idse();"
                   value="중복확인"/>
        </div>
    </div>
</div>
<div class="wrap">
    <div id="contents_10_01_03" class="cnt_wrap">
        <div id="memberjoin_1_3" class="w_wrap">
            <div class="content">
                <ol class="at_tab">
                    <li><span>01</span> <span class="arrow_next"> </li>
                    <li><span>02</span> <span class="arrow_next"> </li>
                    <li class="on"><span>03</span> <span class="arrow_next_on"> </li>
                    <li class="last"><span>04</span></li>
                </ol>
                <div class="section_title_sub">
                    <h2 class="title"><span>03.</span> <?=$MENU_NAME_10_1_3?></h2>
                </div>
                <form name="join_form" method="post" action="/10/01_04.php">
                    <input type="hidden" id="tel_check_ok" name="tel_check_ok" value="N"/>
                    <input type="hidden" id="id_check_ok" name="id_check_ok" value="N">
                    <input type="hidden" id="save_url" name="save_url" value="<?=$save_url?>">
                    <input type="hidden" id="mode" name="mode" value="<?=$mode?>">
                    <input type="hidden" id="seq" name="seq" value="<?=$seq?>">
                    <input type="hidden" id="type" name="type" value="<?=$type?>">
                    <fieldset>
                        <table class="revise table_space join">
                            <colgroup>
                                <col width="100%"/>
                            </colgroup>
                            <tbody>
                            <tr>
                                <th scope="row"><label for="id">아이디</label></th>
                            </tr>
                            <tr>
                                <td>
                                    <input type="text" id="id" name="user_id" class="input_txt" maxlength="12"
                                           placeholder="4자 이상 12자 이내의 소문자영문/숫자 조합"/>
                                    <p class="btn_normal1" id="idse_check" onclick="idse();">
                                        중복확인
                                    </p>
                                </td>
                            </tr>
                            <tr class="update_hide">
                                <th scope="row"><label for="pw1">비밀번호</label></th>
                            </tr>
                            <tr class="update_hide">
                                <td>
                                    <input type="password" id="pw1" name="user_pass" class="input_txt" maxlength="20"
                                           placeholder="4자 이상 12자 이내의 소문자영문/숫자 조합"/>
                                </td>
                            </tr>
                            <tr class="update_hide">
                                <th scope="row"><label for="pw2">비밀번호 확인</label></th>
                            </tr>
                            <tr class="update_hide">
                                <td><input type="password" id="pw2" name="user_pass2" class="input_txt" maxlength="20"
                                           placeholder="비밀번호 재확인"/>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="user_name">이름</label></th>
                            </tr>
                            <tr>
                                <td><input type="text" id="user_name" name="user_nm" class="input_txt" maxlength="20" placeholder="1자이상입력"
                                           value="<?=$mb_name?>"/></td>
                            </tr>
                            <tr>
                                <th scope="row"><label for="birthday">생년월일</label></th>
                            </tr>
                            <tr>
                                <td><input type="text" id="user_birthday" name="user_birthday" class="input_txt read_only" maxlength="20"
                                           placeholder="YYYY-MM-DD" value="<?=$mb_birthday?> " readonly/></td>
                            </tr>
                            <tr>
                                <th scope="row">성별</th>
                            </tr>
                            <tr>
                                <td class="radio_style">
                                    <input type="radio" name="idnum2_ck" id="idnum2_1" class="radio" value="1"
                                        <?=$mb_gender == 1 ? 'checked' : ''?>/>
                                    <label for="idnum2_1">남자</label>
                                    <input type="radio" name="idnum2_ck" id="idnum2_2" class="radio" value="2"
                                        <?=$mb_gender == 2 ? 'checked' : ''?>/>
                                    <label for="idnum2_2">여자</label>
                                    <input type="hidden" name="idnum2">
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">휴대폰번호</th>
                            </tr>
                            <tr>
                                <td>
                                    <input type="text" id="hphone1" class="tel_type" name="hphone1" maxlength="3"
                                           value="<?=$arrayTel[0]?>"><span class="dr">-</span>
                                    <input type="text" id="hphone2" class="tel_type" name="hphone2" maxlength="4"
                                           value="<?=$arrayTel[1]?>"><span class="dr">-</span>
                                    <input type="text" id="hphone3" class="tel_type" name="hphone3" maxlength="4"
                                           value="<?=$arrayTel[2]?>">
                                    <p class="btn_normal1" id="confirmSMS" onclick="joinCode();">
                                        코드 발송
                                    </p>
                                </td>

                            </tr>
                            <tr>
                                <td>
                                    <input type="text" id="hphoneAuth" class="input_txt" name="hphoneAuth" maxlength="6"
                                           value="">
                                    <p class="btn_normal1" id="confirmCode" onclick="checkCode();">
                                        코드 확인
                                    </p>
                                    <p class="btn_normal1" id="resetSMS" onclick="resetCode();" style="display: none;">
                                        초기화
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">이메일</th>
                            </tr>
                            <tr>
                                <td>
                                    <div class="input_bundle email">
                                    <span class="num_in_form">
                                        <label for="mailID" class="blind">이메일 아이디 입력</label>
                                        <input type="text" id="mailID" class="input_txt" name="email1" value="<?=$mb_mailID?>"/>
                                        <span class="dv">@</span>
                                        <label for="mailAddress" class="blind">이메일 주소 입력</label>
                                        <input type="text" id="mailAddress"  class="input_txt" name="email2"
                                               value="<?=$mb_mailAddress?>"
                                               onkeyup="document.getElementById('address').value = this.value;">
                                        <label for="address" class="blind">이메일 주소 선택</label>
                                    </span>
                                        <span class="select_style">
                                        <label>직접입력</label>
                                        <select id="address" name="email3"
                                                onchange="document.getElementById('mailAddress').value = this.value;">
                                            <option value="">직접입력</option>
                                            <option value="naver.com">naver.com</option>
                                            <option value="nate.com">nate.com</option>
                                            <option value="daum.net">daum.net</option>
                                            <option value="korea.com">korea.com</option>
                                            <option value="gmail.com">gmail.com</option>
                                            <option value="freechal.com">freechal.com</option>
                                            <option value="unitel.co.kr">unitel.co.kr</option>
                                            <option value="kornet.net">kornet.net</option>
                                        </select>
                                    </span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">메일 수신여부</th>
                            </tr>
                            <tr>
                                <td>
                                    <input type="radio" id="yes2" name="is_email_receive" class="radio" value="On" checked />
                                    <label for="yes2">수신함</label>
                                    <input type="radio" id="no2" name="is_email_receive" class="radio" value="Off" />
                                    <label for="no2">수신안함</label>
                                    <p class="txt txt_line">메일수신여부는 의학정보알림 등 알림내용 발생시 사용됩니다.</p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">SMS 수신여부</th>
                            </tr>
                            <tr>
                                <td>
                                    <input type="radio" id="yes3" name="is_sms_receive" class="radio" value="On" checked/>
                                    <label for="yes3">수신함</label>
                                    <input type="radio" id="no3" name="is_sms_receive" class="radio" value="Off" />
                                    <label for="no3">수신안함</label>
                                    <p class="txt txt_line">SMS수신여부는 이벤트참여 등 알림내용 발생시 사용됩니다.</p>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        <p class="btn_center">
                            <a id="btn_next" onclick="sendit();" class="btn_normal1">다음단계</a>
                        </p>
                    </fieldset>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {

        // 전처리
        $('#address').val('<?=$mb_mailAddress?>');

    });
</script>