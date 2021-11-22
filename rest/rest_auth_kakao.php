<?php
include_once ('../config.php');

$auth_url = AUTH_PAGE.'/auto_auth.php';
$client_id = kakao_id;
$redirectURI = urlencode(
    $auth_url
);
$state = md5('kakaoAuth');
$apiURL = "https://kauth.kakao.com/oauth/authorize?client_id="
    .$client_id. "&redirect_uri=".$redirectURI
    ."&response_type=code&state=".$state;
header("location:" . $apiURL);

?>