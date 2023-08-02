<?php
// 기본 코드
include_once('../head.php');
include_once('../modal_alert.php');
include_once('../module_start.php');

// 의존 코드
include_once('module_member.php');

// 변수 처리
$error = $_GET['error'];
$save_url = $_GET['save_url'];
$main_domain = explode('/',AUTH_PAGE);
$check_domain = $main_domain[count($main_domain) - 1];
$request_url = AUTH_PAGE."/10/02.php";
$request_url = "/10/02.php";

// 이전페이지 기능 저장 및 이동
if(empty($save_url)){
    // 변수처리
    $save_url = $_SERVER['HTTP_REFERER'];
    $save_url_filter_1 = explode("?",$save_url);

    $save_url_params = "";
    if (isset($save_url_filter_1[1])) { // URL에 파라미터가 있는 경우
        parse_str($save_url_filter_1[1], $params); // 파라미터를 배열로 변환
        if (isset($params['save_url'])) { // save_url 파라미터가 있는 경우
            $save_url = $params['save_url']; // 기존 save_url 값 사용
        } else { // save_url 파라미터가 없는 경우
            $save_url = $save_url_filter_1[0]; // 현재 페이지 URL 사용
        }
        unset($params['save_url']); // save_url 파라미터 제거
        $save_url_params = http_build_query($params); // 파라미터를 쿼리 문자열로 변환
    } else { // URL에 파라미터가 없는 경우
        $save_url = $save_url_filter_1[0]; // 현재 페이지 URL 사용
    }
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

    // 인자값 만들기
    $request_url = $request_url."?save_url=$save_url";

    if ($save_url_params != "") { // 파라미터가 있는 경우
        $request_url = $request_url."&".$save_url_params; // 파라미터 추가
    }

    if($error){
        $request_url = $request_url."&error=$error";
    }

    echo
    "<script>
        document.location.href='$request_url';
    </script>";
}

// 에러 체크
switch($error){
    case "authfail":
        echo "
            <script>

                alt_title.innerText='인증필요';
                alt_msg[1].innerHTML = '인증 후 이용해주세요.';
                alt_check.onclick =
                 function(){
                    alt_modal.style.display = 'none';
                };
                alt_modal.style.display = 'block';
                
            </script>
        ";
        break;
    case "loginfail":
        echo "
            <script>

                alt_title.innerText='로그인필요';
                alt_msg[1].innerHTML = '로그인이 필요한 서비스입니다.' + '<br/>' + '로그인 후 이용해 주세요.';
                alt_check.onclick =
                 function(){
                    alt_modal.style.display = 'none';
                };
                alt_modal.style.display = 'block';
                
            </script>
        ";
        break;
    case "passfail":
        echo "
            <script>
                
                alt_title.innerText='비밀번호실패';
                alt_msg[1].innerHTML = '아이디와 비밀번호가 틀립니다.' + '<br/>' + '다시 확인 후 이용해 주세요.';
                alt_check.onclick =
                 function(){
                    alt_modal.style.display = 'none';
                };
                alt_modal.style.display = 'block';
                
            </script>
        ";
        break;
    case "agefail":
        echo "
            <script>
                
                alt_title.innerText='나이제한';
                alt_msg[1].innerHTML = '14세미만은 가입할 수 없습니다.' + '<br/>' + '이용을 원할경우 직접 문의 부탁드립니다.';
                alt_check.onclick =
                 function(){
                    alt_modal.style.display = 'none';
                };
                alt_modal.style.display = 'block';
                
            </script>
        ";
        break;
}
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/member.css"/>
<div class="wrap">
    <div id="contents_10_02" class="cnt_wrap">
        <div class="w_wrap">
            <div class="section_title_sub">
                <h2 class="title">안녕하세요<br>
                청맥병원입니다.</h2>
            </div>
            <div class="content">
                <div class="member_wrap">
                    <div class="login_box">
                        <div class="login_input">
                            <form class="login" name="login_form" method="post" action="/auto_login.php"
                                  onsubmit="return goLogin(this)">
                                <input type="hidden" name="refer_url" value="/"/>
                                <input type="hidden" id="save_url" class="d_n" name="save_url"
                                       value="<?=$save_url?>"/>
                                <fieldset>
                                    <div class="login_form">
                                        <ul class="in">
                                            <li>
                                                <input type="text" id="id" name="user_id"
                                                       placeholder="아이디를 입력해주세요"/>
                                            </li>
                                            <li>
                                                <input type="password" id="pw" class="input_space" name="user_pass"
                                                       placeholder="비밀번호를 입력해주세요"/>
                                            </li>
                                        </ul>
                                        <div class="maria_benefit">
                                            <ul>
                                                <li class="item">
                                                    <div id="btn_check" class="btn_check" onclick="saveId();"></div>
                                                    <span class="txt">아이디저장</span>
                                                </li>
                                                <li class="item">
                                                    <a href="<?=URL_MENU_10?>/04.php" class="txt">아이디찾기</a>
                                                    <span> | </span>
                                                    <a href="<?=URL_MENU_10?>/05.php" class="txt">비밀번호찾기</a>
                                                    <span> | </span>
                                                    <a href="<?=URL_MENU_10?>/01_01.php?save_url=<?=$save_url?>" class="txt">회원가입</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <input type="submit" alt="로그인" value="로그인"
                                               class="btn_login yg_color"/>
                                        <div class="sns_login_box">
                                            <a class="btn_g btn_naver"
                                               href="/rest/rest_login_naver.php?save_url=<?=$save_url?>">
                                                <img src='<?=ST_COMMON_URL?>/ic_member_naver.svg'>
                                                <div class="btn_text" style="">로그인</div>
                                            </a>
                                            <a class="btn_g btn_kakao"
                                               href="/rest/rest_login_kakao.php?save_url=<?=$save_url?>">
                                                <img src='<?=ST_COMMON_URL?>/ic_member_kakao.svg'>
                                                <div class="btn_text" style="">로그인</div>
                                            </a>
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){

        // 시작 전처리
        if(getCookie('saveId') !== 'off' && getCookie('saveId') !== null && getCookie('saveId') !== "") {
            document.getElementById('id').value = getCookie('saveId');
            document.getElementById('btn_check').setAttribute("class","btn_check_c");
        }
        if ($('#id').val()) {
            $('#pw_password').focus();
        }

    });
</script>
