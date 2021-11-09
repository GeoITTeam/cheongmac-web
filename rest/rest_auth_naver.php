<?php
include_once ('../config.php');

$save_url = $_GET['save_url'];
$auth_url = 'https://yeshazi.com/auto_auth.php?save_url='.$save_url.'';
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