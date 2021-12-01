<?php

// 기본구성
include_once ('config.php');
include_once('modal_alert.php');
include_once('module_start.php');

// 베이스
$id = trim($_POST['user_id']);
$pw = md5(trim($_POST['user_pass']));

// 네이버
$code = $_GET["code"];
$state = $_GET["state"];

// 카카오
$get_data = $_GET;

// 인증상태
$naver_check = md5('naverLogin');
$kakao_check = md5('kakaoLogin');

// 값저장
$save_url = $_GET["save_url"];

    if(empty($save_url)){

        // 직접 로그인시 체크
        $save_url = $_POST["save_url"];

        // 카카오의 경우 save_url 다시 받기
        if(empty($save_url)){
            $temp_state = explode('!', $state);
            $state = $temp_state[0];
            $save_url = $temp_state[1];
        }

        // 그래도 없으면 최상위 페이지로 이동
        if(empty($save_url)) {
            $save_url = AUTH_PAGE . '/index.php';
        }

    }

// 로그인 방식 선택
switch($state) {

    // 네이버
    case $naver_check:

        // 전처리
        $redirectURI = AUTH_PAGE.'/auto_login.php';

        // 변수정리
        $client_id = naver_id;
        $client_secret = naver_pw;
        $redirectURI = urlencode($redirectURI);
        $url = "https://nid.naver.com/oauth2.0/token?grant_type=authorization_code&client_id=".$client_id."&client_secret=".$client_secret."&redirect_uri=".$redirectURI."&code=".$code."&state=".$state;
        $is_post = false;

        // 토큰 생성
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, $is_post);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $headers = array();
        $response = curl_exec ($ch);
        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close ($ch);

        if($status_code == 200) {

            // 프로필 조회 및 토큰생성
            $result = json_decode($response);
            $token = $result->access_token;
            $header = "Bearer ".$token; // Bearer 다음에 공백 추가
            $url = "https://openapi.naver.com/v1/nid/me";
            $is_post = false;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, $is_post);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $headers = array();
            $headers[] = "Authorization: ".$header;
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            $response = curl_exec ($ch);
            $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close ($ch);

            if($status_code == 200) {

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

                    //인증 기본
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
                        <form name='formSession' method='post'>
                            <input type='hidden' name='ss_seq' value=''>
                            <input type='hidden' name='ss_id' value=''>
                            <input type='hidden' name='user_type' value=''>
                            <input type='hidden' name='user_name' value=''>
                            <input type='hidden' name='id_check' value=''>
                        </form>
                        <script src='https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js'></script>
                        <script>              
                            // 폼 확인
                            let frm = document.formSession;     
                            
                            dataURL = '".BACKEND_PAGE2."/Members/signIn';
                                data = {
                                    id: '$mb_id',
                                    password: '$mb_pass',
                                };
                        
                                // 1. 아이디 유무 확인
                                axios
                                    .post(dataURL, data, {
                                        headers: {
                                            accept: 'application/json',
                                        }
                                    })
                                    .then((res) => {
                                        // 2. 아이디가 있다면, 필수값 비교후 회원 수정 또는 로그인 처리
                                        
                                        let dataActive = res.data; 
                                        let checkFull = false;
                                        if(dataActive.hp && dataActive.email && dataActive.birthday){
                                            checkFull = true;
                                        }
                                        
                                        if(checkFull){
                                            // 3. 로그인 처리 완료
                                            frm.action = '$save_url';
                                            frm.ss_seq.value = res.data.seq;
                                            frm.ss_id.value = res.data.id;
                                            frm.user_type.value = res.data.userType;
                                            frm.user_name.value = res.data.name;
                                            // 4. 로그인 카운팅 증가
                                            let dataURL1 = '".BACKEND_PAGE2."/Members/visit';
                                            const data1 = {
                                                seq: res.data.seq,
                                            };
                    
                                            axios
                                                .put(dataURL1, data1,{
                                                    headers: {
                                                        accept: 'application/json',
                                                    }
                                                })
                                                .then((res) => {
                                                    frm.submit();
                                                })
                                                .catch((err) => {
                                                    console.log(err);
                                                });                                               
                                        }else{
                                        
                                          // 3. 데이터 수정
                                            let dataURL1 = '".BACKEND_PAGE2."/Members';
                                            const data1 = {
                                                seq: dataActive.seq,
                                                name: '$mb_name',
                                                hp: '$mb_phone',
                                                email: '$mb_email',
                                                birthday: '$mb_birthday',
                                                allowNotificationsSMS: dataActive.allowNotificationsSMS,
                                                allowNotificationsEmail: dataActive.allowNotificationsEmail,                                                
                                            };
                    
                                            axios
                                                .patch(dataURL1, data1,{
                                                    headers: {
                                                        accept: 'application/json',
                                                    }
                                                })
                                                .then((res) => {                                            
                                                    // 4. 로그인 처리 완료
                                                    frm.action = '$save_url';
                                                    frm.ss_seq.value = res.data.seq;
                                                    frm.ss_id.value = res.data.id;
                                                    frm.user_type.value = res.data.userType;
                                                    frm.user_name.value = res.data.name;
                                                
                                                    // 5. 로그인 카운팅 증가
                                                    let dataURL2 = '".BACKEND_PAGE2."/Members/visit';
                                                    const data2 = {
                                                        seq: res.data.seq,
                                                    };
                            
                                                    axios
                                                        .put(dataURL2, data2,{
                                                            headers: {
                                                                accept: 'application/json',
                                                            }
                                                        })
                                                        .then((res) => {
                                                            frm.submit();
                                                        })
                                                        .catch((err) => {
                                                            console.log(err);
                                                        });
                                                })
                                                .catch((err) => {
                                                    console.log(err);
                                                });     
                                        }
                                    })
                                    .catch((err) => {
                                        console.log(err);
                                        // 3. 아이디가 없어서 아이디 가입
                                        let dataURL1 = '".BACKEND_PAGE2."/Members/signUp';
                                        const data1 = {
                                            userType: 'member',
                                            id: '$mb_id',
                                            password: '$mb_pass',
                                            name: '$mb_name',
                                            sex: '$mb_gender',
                                            hp: '$mb_phone',
                                            email: '$mb_email',
                                            birthday: '$mb_birthday',
                                        };
                        
                                        // 결과
                                        axios
                                            .post(dataURL1, data1, {
                                                headers: {
                                                    accept: 'application/json',
                                                }
                                            })
                                            .then((res) => {
                                                // 4. 아이디 가입후 로그인 처리
                                                let dataURL2 = '".BACKEND_PAGE2."/Members/signIn';
                                                const data2 = {
                                                    id: '$mb_id',
                                                    password: '$mb_pass',
                                                };
                        
                                                // 결과
                                                axios
                                                    .post(dataURL2, data2, {
                                                        headers: {
                                                            accept: 'application/json',
                                                        }
                                                    })
                                                    .then((res) => {
                                                        frm.action = '$save_url';
                                                        frm.ss_seq.value = res.data.seq;
                                                        frm.ss_id.value = res.data.id;
                                                        frm.user_type.value = res.data.userType;
                                                        frm.user_name.value = res.data.name;
                                                        
                                                        // 로그인 체크
                                                        let dataURL3 = '".BACKEND_PAGE2."/Members/visit';
                                                        const data3 = {
                                                            seq: res.data.seq,
                                                        };
                                                        axios
                                                            .put(dataURL3,data3,{
                                                                headers: {
                                                                    accept: 'application/json',
                                                                }
                                                            })
                                                            .then((res) => {
                                                                frm.submit(); 
                                                            })
                                                            .catch((err) => {
                                                                console.log(err);
                                                            });
                                                    })
                                                    .catch((err) => {
                                                        console.log(err);
                                                    });
                                            })
                                            .catch((err) => {
                                                console.log(err);
                                            });
                                        
                                    });
                        </script>
                    ";
                } else {

                    // 필요한 값들이 없을 경우 재동의 처리 준비
                    $url = "https://nid.naver.com/oauth2.0/authorize?response_type=code&client_id=$client_id&state=$state&redirect_uri=$redirectURI&auth_type=reprompt";

                    // 실패
                    echo "
                        <script>
                            let redirectURI = '$url';
                            
                            alt_title.innerText='로그인확인';
                            alt_msg[1].innerHTML = '14세미만 로그인방지를 위해 이름, 생일, 탄생년도 체크가 필요합니다.<br>재동의 페이지로 이동합니다!';   
                            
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
                echo "<script>console.log('Error 내용: $response ')</script>";
            }

        } else {
            echo "<script>console.log('Error 내용: $response ')</script>";
        }
        break;

    // 카카오
    case $kakao_check:

        // 전처리
        $redirectURI = AUTH_PAGE.'/auto_login.php';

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

            // 생성기본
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

            // 인증기본
            $data['mb_name'] = $_kakao['properties']['nickname'];
            $data['mb_phone'] = str_replace('+82 10', '010', $_kakao['kakao_account']['phone_number']);
            $data['mb_email'] = $_kakao['kakao_account']['email'];
            $data['mb_birthday'] = $_kakao['kakao_account']['birthday'];
            $data['mb_birthyear'] = $_kakao['kakao_account']['birthyear'];


            // 값 확인 및 재인증처리
            if ($data['mb_name'] && $data['mb_phone'] && $data['mb_email'] && $data['mb_birthday'] && $data['mb_birthyear']) {

                // 값 기본
                $mb_id = $data['mb_id'];
                $mb_pass = $data['mb_pass'];
                $mb_gender = $data['mb_gender'];
                switch($data['mb_gender']){
                    case 1:
                        $mb_gender = 'male';
                        break;
                    default:
                        $mb_gender = 'female';
                }

                //인증 기본
                $mb_name = $data['mb_name'];
                $mb_phone = $data['mb_phone'];
                $mb_email = $data['mb_email'];
                $mb_birthday = $data['mb_birthyear'].'-'.substr($data['mb_birthday'],0,2).'-'.substr($data['mb_birthday'],2,2);

                // 성공
                echo "
                    <form name='formSession' method='post'>
                        <input type='hidden' name='ss_seq' value=''>
                        <input type='hidden' name='ss_id' value=''>
                        <input type='hidden' name='user_type' value=''>
                        <input type='hidden' name='user_name' value=''>
                        <input type='hidden' name='id_check' value=''>
                    </form>
                    <script src='https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js'></script>            
                    <script>
                        // 폼 확인
                        let frm = document.formSession;     
                        
                        dataURL = '".BACKEND_PAGE2."/Members/signIn';
                            data = {
                                id: '$mb_id',
                                password: '$mb_pass',
                            };
                    
                            // 1. 아이디 유무 확인
                            axios
                                .post(dataURL, data, {
                                    headers: {
                                        accept: 'application/json',
                                    }
                                })
                                .then((res) => {
                                    // 2. 아이디가 있다면, 필수값 비교후 회원 수정 또는 로그인 처리
                                    
                                    let dataActive = res.data; 
                                    let checkFull = false;
                                    if(dataActive.hp && dataActive.email && dataActive.birthday){
                                        checkFull = true;
                                    }
                                    
                                    if(checkFull){
                                        // 3. 로그인 처리 완료
                                        frm.action = '$save_url';
                                        frm.ss_seq.value = res.data.seq;
                                        frm.ss_id.value = res.data.id;
                                        frm.user_type.value = res.data.userType;
                                        frm.user_name.value = res.data.name;
                
                                        // 4. 로그인 카운팅 증가
                                        let dataURL1 = '".BACKEND_PAGE2."/Members/visit';
                                        const data1 = {
                                            seq: res.data.seq,
                                        };
                
                                        axios
                                            .put(dataURL1, data1,{
                                                headers: {
                                                    accept: 'application/json',
                                                }
                                            })
                                            .then((res) => {
                                                frm.submit();
                                            })
                                            .catch((err) => {
                                                console.log(err);
                                            });                                               
                                    }else{
                                    
                                      // 3. 데이터 수정
                                        let dataURL1 = '".BACKEND_PAGE2."/Members';
                                        const data1 = {
                                            seq: dataActive.seq,
                                            name: '$mb_name',
                                            hp: '$mb_phone',
                                            email: '$mb_email',
                                            birthday: '$mb_birthday',
                                            allowNotificationsSMS: dataActive.allowNotificationsSMS,
                                            allowNotificationsEmail: dataActive.allowNotificationsEmail,
                                        };
                
                                        axios
                                            .patch(dataURL1, data1,{
                                                headers: {
                                                    accept: 'application/json',
                                                }
                                            })
                                            .then((res) => {                                            
                                                // 4. 로그인 처리 완료
                                                frm.action = '$save_url';
                                                frm.ss_seq.value = res.data.seq;
                                                frm.ss_id.value = res.data.id;
                                                frm.user_type.value = res.data.userType;
                                                frm.user_name.value = res.data.name;
                                            
                                                // 5. 로그인 카운팅 증가
                                                let dataURL2 = '".BACKEND_PAGE2."/Members/visit';
                                                const data2 = {
                                                    seq: res.data.seq,
                                                };
                        
                                                axios
                                                    .put(dataURL2, data2,{
                                                        headers: {
                                                            accept: 'application/json',
                                                        }
                                                    })
                                                    .then((res) => {
                                                        frm.submit();
                                                    })
                                                    .catch((err) => {
                                                        console.log(err);
                                                    });
                                            })
                                            .catch((err) => {
                                                console.log(err);
                                            });     
                                    }
                                })
                                .catch((err) => {
                                    console.log(err);
                                    // 3. 아이디가 없어서 아이디 가입
                                    let dataURL1 = '".BACKEND_PAGE2."/Members/signUp';
                                    const data1 = {
                                        userType: 'member',
                                        id: '$mb_id',
                                        password: '$mb_pass',
                                        name: '$mb_name',
                                        sex: '$mb_gender',
                                        hp: '$mb_phone',
                                        email: '$mb_email',
                                        birthday: '$mb_birthday',
                                    };
                    
                                    // 결과
                                    axios
                                        .post(dataURL1, data1, {
                                            headers: {
                                                accept: 'application/json',
                                            }
                                        })
                                        .then((res) => {
                                            // 4. 아이디 가입후 로그인 처리
                                            let dataURL2 = '".BACKEND_PAGE2."/Members/signIn';
                                            const data2 = {
                                                id: '$mb_id',
                                                password: '$mb_pass',
                                            };
                    
                                            // 결과
                                            axios
                                                .post(dataURL2, data2, {
                                                    headers: {
                                                        accept: 'application/json',
                                                    }
                                                })
                                                .then((res) => {
                                                    frm.action = '$save_url';
                                                    frm.ss_seq.value = res.data.seq;
                                                    frm.ss_id.value = res.data.id;
                                                    frm.user_type.value = res.data.userType;
                                                    frm.user_name.value = res.data.name;
                                                    
                                                    // 로그인 체크
                                                    let dataURL3 = '".BACKEND_PAGE2."/Members/visit';
                                                    const data3 = {
                                                        seq: res.data.seq,
                                                    };
                                                    axios
                                                        .put(dataURL3,data3,{
                                                            headers: {
                                                                accept: 'application/json',
                                                            }
                                                        })
                                                        .then((res) => {
                                                            frm.submit(); 
                                                        })
                                                        .catch((err) => {
                                                            console.log(err);
                                                        });
                                                })
                                                .catch((err) => {
                                                    console.log(err);
                                                });
                                        })
                                        .catch((err) => {
                                            console.log(err);
                                        });
                                    
                                });
                    </script>
                ";

            } else {

                // 필요한 값들이 없을 경우 재동의 처리 준비
                $url = "https://kauth.kakao.com/oauth/authorize?client_id=$restAPIKey&redirect_uri=$callbacURI&response_type=code&scope=profile_nickname,phone_number,account_email,birthday,birthyear,gender&state=$state";

                // 실패
                echo "
                    <script>
                        let redirectURI = '$url';
                            
                        alt_title.innerText='로그인확인';
                        alt_msg[1].innerHTML = '14세미만 로그인방지를 위해 이름, 생일, 탄생년도 체크가 필요합니다.<br>재동의 페이지로 이동합니다!';   
                        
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
    // 가입된 아이디
    default:
        // 가입 스케줄
        echo "
            <form name='formSession' method='post'>
                <input type='hidden' name='ss_seq' value=''>
                <input type='hidden' name='ss_id' value=''>
                <input type='hidden' name='user_type' value=''>
                <input type='hidden' name='user_name' value=''>
                <input type='hidden' name='id_check' value=''>
            </form>
            <script src='https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js'></script>            
            <script>
                // 폼 확인
                let frm = document.formSession;     
                
                dataURL = '".BACKEND_PAGE2."/Members/signIn';
                data = {
                    id: '$id',
                    password: '$pw',
                };
            
                // 1. 아이디 유무 확인
                axios
                    .post(dataURL, data, {
                        headers: {
                            accept: 'application/json',
                        }
                    })
                    .then((res) => {
                        // 2. 아이디가 있다면, 필수값 비교후 회원 수정 또는 로그인 처리
                        
                        let dataActive = res.data;
                        
                        // 3. 연령 유무 확인
                        if(dataActive.birthday.substring(0,10) == '' || dataActive.birthday.substring(0,10) == '1000-01-01' ){
                            
                            alt_title.innerText='로그인확인';
                            alt_msg[1].innerHTML = '14세미만 로그인방지를 위해 이름, 생일, 탄생년도 체크가 필요합니다.<br>재동의 페이지로 이동합니다!';   
                            
                            alt_modal.style.display = 'block';
                            
                            alt_check.onclick = function() {
                                alt_modal.style.display = 'none';
                                location.href = '/10/01_01.php?mode=update&save_url=$save_url&id=$id';
                            };
                            alt_close.onclick = function() {
                                alt_modal.style.display = 'none';
                                location.href = '/10/01_01.php?mode=update&save_url=$save_url&id=$id';
                            };
                        
                        }else{
                            // 4. 로그인 처리 완료
                            frm.action = '$save_url';
                            frm.ss_seq.value = res.data.seq;
                            frm.ss_id.value = res.data.id;
                            frm.user_type.value = res.data.userType;
                            frm.user_name.value = res.data.name;
    
                            // 5. 로그인 카운팅 증가
                            let dataURL1 = '".BACKEND_PAGE2."/Members/visit';
                            const data1 = {
                                seq: res.data.seq,
                            };
    
                            axios
                                .put(dataURL1, data1,{
                                    headers: {
                                        accept: 'application/json',
                                    }
                                })
                                .then((res) => {
                                    frm.submit();
                                })
                                .catch((err) => {
                                    console.log(err);
                                });
                            
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                        // 3. 로그인 정보가 없어서 다시 요청
                        document.location.href = '/10/02.php?save_url=$save_url&error=passfail';
                    });
            </script>
        ";
}

?>