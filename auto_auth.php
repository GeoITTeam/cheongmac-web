<?php

// 기본구성
include_once ('config.php');
include_once('modal_alert.php');
include_once('module_start.php');

// 네이버
$code = $_GET["code"];
$state = $_GET["state"];

// 카카오
$get_data = $_GET;

// 인증상태
$naver_check = md5('naverAuth');
$kakao_check = md5('kakaoAuth');

// 모드 추가
$mode = $_GET['mode'];
if(empty($mode)){
    $mode = $_POST['mode'];
}

// 인증처리
switch($state) {
    // 네이버
    case $naver_check:

        // 전처리
        $redirectURI = AUTH_PAGE.'/auto_auth.php';

        // 변수 정리
        $client_id = naver_id;
        $client_secret = naver_pw;
        $redirectURI = urlencode($redirectURI);
        $url = "https://nid.naver.com/oauth2.0/token?grant_type=authorization_code&client_id=" . $client_id . "&client_secret=" . $client_secret . "&redirect_uri=" . $redirectURI . "&code=" . $code . "&state=" . $state;
        $is_post = false;

        // 토큰생성
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, $is_post);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headers = array();
        $response = curl_exec($ch);
        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($status_code == 200) {

            // 프로필 조회 및 토큰생성
            $result = json_decode($response);
            $token = $result->access_token;
            $header = "Bearer " . $token; // Bearer 다음에 공백 추가
            $url = "https://openapi.naver.com/v1/nid/me";
            $is_post = false;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, $is_post);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $headers = array();
            $headers[] = "Authorization: " . $header;
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $response = curl_exec($ch);
            $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($status_code == 200) {

                // 프로필 정보 추출
                $_naver = json_decode($response);

                // 값 저장
                $data = array();

                // 생성기본
                $data['mb_id'] = 'naver_'.$_naver->response->id;
                $data['mb_pass'] = md5($data['mb_id']);
                $data['mb_gender'] = $_naver->response->gender;
                switch($data['mb_gender']){
                    case 'M':
                        $data['mb_gender'] = 1;
                        break;
                    case 'F':
                        $data['mb_gender'] = 2;
                        break;
                    default:
                        $data['mb_gender'] = 1;
                }

                // 인증기본
                $data['mb_name'] = $_naver->response->name;
                $data['mb_phone'] = $_naver->response->mobile;
                $data['mb_email'] = $_naver->response->email;
                $data['mb_birthday'] = $_naver->response->birthday;
                $data['mb_birthyear'] = $_naver->response->birthyear;

                // 값 확인 및 재인증처리
                if ($data['mb_name'] && $data['mb_phone'] && $data['mb_email'] && $data['mb_birthday'] && $data['mb_birthyear']) {

                    // 값 전처리
                    // 값 기본
                    $mb_id = $data['mb_id'];
                    $mb_pass = $data['mb_pass'];

                    // 인증 기본
                    $mb_name = $data['mb_name'];
                    $mb_phone = $data['mb_phone'];
                    $mb_email = $data['mb_email'];
                    $mb_birthday = $data['mb_birthyear'].'-'.$data['mb_birthday'];
                    $mb_gender = $data['mb_gender'];
                    switch($data['mb_gender']){
                        case 1:
                            $mb_gender = 'male';
                            break;
                        default:
                            $mb_gender = 'female';
                    }

                    // 성공
                    echo "
                        <script>                                
                            alt_fail.style.display = 'block';
                            alt_title.innerText='인증확인';
                            alt_msg[1].innerHTML = '인증이 완료되었습니다.';   
                            
                            alt_modal.style.display = 'block';
                            
                            alt_check.onclick = function() {
                                alt_modal.style.display = 'none';
                                window.opener.document.getElementById('mb_name').value = '$mb_name';
                                window.opener.document.getElementById('mb_phone').value = '$mb_phone';
                                window.opener.document.getElementById('mb_email').value = '$mb_email';
                                window.opener.document.getElementById('mb_birthday').value = '$mb_birthday';
                                window.opener.document.getElementById('mb_gender').value = '$mb_gender';
                                window.opener.document.getElementById('inputform').submit();
                                window.close();
                            };
                            alt_close.onclick = function() {
                                alt_modal.style.display = 'none';
                                window.opener.document.getElementById('mb_name').value = '$mb_name';
                                window.opener.document.getElementById('mb_phone').value = '$mb_phone';
                                window.opener.document.getElementById('mb_email').value = '$mb_email';
                                window.opener.document.getElementById('mb_birthday').value = '$mb_birthday';
                                window.opener.document.getElementById('mb_gender').value = '$mb_gender';
                                window.opener.document.getElementById('inputform').submit();
                                window.close();
                            };     
                        </script>
                    ";
                } else {

                    // 필요한 값들이 없을 경우 재동의 처리 준비
                    $url = "https://nid.naver.com/oauth2.0/authorize?response_type=code&client_id=$client_id&state=$state&redirect_uri=$redirectURI&auth_type=reprompt";

                    // 실패
                    echo "
                        <script>
                            let redirectURI = '$url';
                            
                            alt_fail.style.display = 'block';
                            alt_title.innerText='인증확인';
                            alt_msg[1].innerHTML = '인증을 위해서는 이름, 이메일, 연락처, 생일, 탄생년도 체크가 필요합니다. 다시 확인해주세요!';   
                            
                            alt_modal.style.display = 'block';
                            
                            alt_check.onclick = function() {
                                alt_modal.style.display = 'none';
                                location.href = redirectURI;
                            };
                            alt_close.onclick = function() {
                                alt_modal.style.display = 'none';
                                location.href = redirectURI;
                            };     
                        </script>
                    ";
                }

            } else {
                echo "<script>console.log('Error 내용:" . $response . "')";
            }

        } else {
            echo "<script>console.log('Error 내용:" . $response . "')";
        }
        break;

    case $kakao_check:

        // 전처리
        $redirectURI = AUTH_PAGE.'/auto_auth.php';

        // 변수정리
        $returnCode = $get_data["code"];
        $restAPIKey = kakao_id;
        $callbacURI = urlencode($redirectURI);
        $returnUrl = "https://kauth.kakao.com/oauth/token?grant_type=authorization_code&client_id="
            .$restAPIKey."&redirect_uri=".$callbacURI."&code=".$returnCode;
        $isPost = false;

        // API 요청 및 token 발급
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $returnUrl);
        curl_setopt($ch, CURLOPT_POST, $isPost);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headers = array();
        $loginResponse = curl_exec ($ch);
        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close ($ch);
        $accessToken= json_decode($loginResponse)->access_token; // access token 가져옴
        $curl = 'curl -v -X GET https://kapi.kakao.com/v2/user/me -H "Authorization: Bearer '.$accessToken.'"';
        $info = shell_exec($curl);
        $_kakao = json_decode($info, true);

        //카카오 프로필 정보 받기
        if ($_kakao['id'] > 0) {

            //해당 정보값 확인
            $data = array();

            // 값 기본
            $data['mb_id'] = 'kakao_'.(String)$_kakao["id"];
            $data['mb_pass'] = md5($data['mb_id']);
            $data['mb_gender'] = $_kakao['kakao_account']['gender'];
            switch($data['mb_gender']){
                case 'male':
                    $data['mb_gender'] = 1;
                    break;
                case 'female':
                    $data['mb_gender'] = 2;
                    break;
                default:
                    $data['mb_gender'] = 1;
            }

            //인증 기본
            $data['mb_name'] = $_kakao['properties']['nickname'];
            $data['mb_phone'] = str_replace('+82 10', '010', $_kakao['kakao_account']['phone_number']);
            $data['mb_email'] = $_kakao['kakao_account']['email'];
            $data['mb_birthday'] = $_kakao['kakao_account']['birthday'];
            $data['mb_birthyear'] = $_kakao['kakao_account']['birthyear'];

            // 값 확인 및 재인증처리
            if ($data['mb_name'] && $data['mb_phone'] && $data['mb_email'] && $data['mb_birthday'] && $data['mb_birthyear']) {

                //인증 기본
                $mb_name = $data['mb_name'];
                $mb_phone = $data['mb_phone'];
                $mb_email = $data['mb_email'];
                $mb_birthday = $data['mb_birthyear'].'-'.substr($data['mb_birthday'],0,2).'-'.substr($data['mb_birthday'],2,2);
                $mb_gender = $data['mb_gender'];
                switch($data['mb_gender']){
                    case 1:
                        $mb_gender = 'male';
                        break;
                    default:
                        $mb_gender = 'female';
                }

                // 성공
                echo "
                        <script>                                
                            alt_fail.style.display = 'block';
                            alt_title.innerText='인증확인';
                            alt_msg[1].innerHTML = '인증이 완료되었습니다.';   
                            
                            alt_modal.style.display = 'block';
                            
                            alt_check.onclick = function() {
                                alt_modal.style.display = 'none';
                                window.opener.document.getElementById('mb_name').value = '$mb_name';
                                window.opener.document.getElementById('mb_phone').value = '$mb_phone';
                                window.opener.document.getElementById('mb_email').value = '$mb_email';
                                window.opener.document.getElementById('mb_birthday').value = '$mb_birthday';
                                window.opener.document.getElementById('mb_gender').value = '$mb_gender';
                                window.opener.document.getElementById('inputform').submit();
                                window.close();
                            };
                            alt_close.onclick = function() {
                                alt_modal.style.display = 'none';
                                window.opener.document.getElementById('mb_name').value = '$mb_name';
                                window.opener.document.getElementById('mb_phone').value = '$mb_phone';
                                window.opener.document.getElementById('mb_email').value = '$mb_email';
                                window.opener.document.getElementById('mb_birthday').value = '$mb_birthday';
                                window.opener.document.getElementById('mb_gender').value = '$mb_gender';
                                window.opener.document.getElementById('inputform').submit();
                                window.close();
                            };     
                        </script>
                    ";
            } else {

                // 필요한 값들이 없을 경우 재동의 처리 준비
                $url = "https://kauth.kakao.com/oauth/authorize?client_id=$restAPIKey&redirect_uri=$callbacURI&response_type=code&scope=profile_nickname,phone_number,account_email,birthday,birthyear,gender&state=$state";

                // 실패
                echo "
                    <script>
                        let redirectURI = '$url';
                        
                        alt_fail.style.display = 'block';
                        alt_title.innerText='인증확인';
                        alt_msg[1].innerHTML = '인증을 위해서는 이름, 이메일, 연락처, 생일, 탄생년도 체크가 필요합니다. 다시 확인해주세요!';   
                        
                        alt_modal.style.display = 'block';
                        
                        alt_check.onclick = function() {
                            alt_modal.style.display = 'none';
                            location.href = redirectURI;
                        };
                        alt_close.onclick = function() {
                            alt_modal.style.display = 'none';
                            location.href = redirectURI;
                        };     
                    </script>
                ";
            }

        }
        break;
}

?>