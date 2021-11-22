<?php
include_once ('../config.php');

$auth_url = AUTH_PAGE.'/auto_auth.php';
$client_id = naver_id;
$redirectURI = urlencode(
    $auth_url
);
$state = md5('naverAuth');
$apiURL = "https://nid.naver.com/oauth2.0/authorize?response_type=code&client_id="
    .$client_id. "&redirect_uri=".$redirectURI
    ."&response_type=code&state=".$state;
header("location:" . $apiURL);

?>