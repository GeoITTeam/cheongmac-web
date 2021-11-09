<?php
include_once ('../config.php');

$save_url = $_GET['save_url'];
$login_url = 'https://yeshazi.com/auto_login.php';
$client_id = kakao_id;
$redirectURI = urlencode(
    $login_url
);
$state = md5('kakaoLogin');
$apiURL = "https://kauth.kakao.com/oauth/authorize?client_id="
    .$client_id. "&redirect_uri=".$redirectURI
    ."&response_type=code&state=".$state.'!'.$save_url;
header("location:" . $apiURL);

?>