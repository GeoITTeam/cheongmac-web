<?php
include_once ('../config.php');

$save_url = $_GET['save_url'];
$login_url = 'https://yeshazi.com/auto_login.php?save_url='.$save_url.'';
$client_id = naver_id;
$redirectURI = urlencode(
    $login_url
);
$state = md5('naverLogin');
$apiURL = "https://nid.naver.com/oauth2.0/authorize?response_type=code&client_id="
    .$client_id. "&redirect_uri=".$redirectURI
    ."&response_type=code&state=".$state;
header("location:" . $apiURL);

?>