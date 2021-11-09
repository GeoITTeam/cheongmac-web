<?php
include_once ('../config.php');

$save_url = $_GET['save_url'];
$auth_url = 'https://yeshazi.com/auto_auth.php';
$client_id = kakao_id;
$redirectURI = urlencode(
    $auth_url
);
$state = md5('kakaoAuth');
$apiURL = "https://kauth.kakao.com/oauth/authorize?client_id="
    .$client_id. "&redirect_uri=".$redirectURI
    ."&response_type=code&state=".$state.'!'.$save_url;
header("location:" . $apiURL);

?>