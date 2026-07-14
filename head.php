<?php
// 혈관.com으로 접속한 경우 yeshazi.com으로 리다이렉트
$host = isset($_SERVER['HTTP_HOST'])
    ? strtolower($_SERVER['HTTP_HOST'])
    : '';

// 포트 번호 제거
// 예: 혈관.com:8080 → 혈관.com
$host = preg_replace('/:\d+$/', '', $host);

// 도메인 끝에 점이 붙은 경우 제거
$host = rtrim($host, '.');

$redirectHosts = array(
    '혈관.com',
    'www.혈관.com',
    'xn--zb0b219e.com',
    'www.xn--zb0b219e.com'
);

if (in_array($host, $redirectHosts, true)) {
    $requestUri = isset($_SERVER['REQUEST_URI'])
        ? $_SERVER['REQUEST_URI']
        : '/';

    // 요청 주소가 /로 시작하지 않는 경우 보정
    if ($requestUri === '' || substr($requestUri, 0, 1) !== '/') {
        $requestUri = '/' . $requestUri;
    }

    header('Location: https://yeshazi.com' . $requestUri, true, 301);
    exit;
}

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
        <a target="_blank" href="https://talk.naver.com/W45L2X" class="talktalk"><li><span></span></li></a>
    </ul>
</div>