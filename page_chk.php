<?php
// 현재 페이지
$request_url = explode('/', $_SERVER['REQUEST_URI']);

$page = substr($request_url[1], -1, 1);
$page_num = substr($request_url[2], 1, 1);
$now_page = '_'.$page.'_'.$page_num;

$now_page_var = 'MENU_NAME'.'_'.$page.'_'.$page_num;
$top_page_var = 'MENU_NAME'.'_'.$page.'_1';

$now_page_name = isset($$now_page_var) ? $$now_page_var : '';
$top_page_name = isset($$top_page_var) ? $$top_page_var : '';

switch ($page) {
    case 1 :
        $page_cnt = 3;
        break;
    case 2 :
        $page_cnt = 2;
        break;
    case 3 :
        $page_cnt = 4;
        break;
    case 4 :
        $page_cnt = 5;
        break;
    case 5 :
        $page_cnt = 4;
        break;
    case 6 :
        $page_cnt = 4;
        break;
    default :
        $page_cnt = 0;
        break;
}

$page_type = ($page_num == 1) ? 1 : 2;

// 이전 페이지
if ($page_type == 1) {
    $prev_page_url = URL_청맥.'/0'.($page-1).'/01.php';
    $prev_var = 'MENU_NAME'.'_'.($page-1).'_1';
    $prev_page_name = isset($$prev_var) ? $$prev_var : '';
} else {
    $prev_page_url = URL_청맥.'/0'.$page.'/0'.($page_num-1).'.php';
    $prev_var = 'MENU_NAME'.'_'.($page).'_'.($page_num-1);
    $prev_page_name = isset($$prev_var) ? $$prev_var : '';
}

// 다음 페이지
if ($page_type == 1) {
    $next_page_url = URL_청맥.'/0'.($page+1).'/01.php';
    $next_var = 'MENU_NAME'.'_'.($page+1).'_1';
    $next_page_name = isset($$next_var) ? $$next_var : '';
} else {
    $next_page_url = URL_청맥.'/0'.$page.'/0'.($page_num+1).'.php';
    $next_var = 'MENU_NAME'.'_'.($page).'_'.($page_num+1);
    $next_page_name = isset($$next_var) ? $$next_var : '';

    if($next_page_url == URL_청맥.'/03/03.php'){
        $next_page_url = URL_청맥.'/03/04.php';
        $next_page_name = '동맥질환';
    }else if($next_page_url == URL_청맥.'/03/05.php'){
        $prev_page_url = URL_청맥.'/03/02.php';
        $prev_page_name = '하지정맥류';
    }
}

// 게시판 페이지
$s_scroll = isset($_POST['s_scroll']) ? $_POST['s_scroll'] : '';
$s_key = isset($_POST['s_key']) ? $_POST['s_key'] : '';

if (isset($_POST['page']) && $_POST['page'] !== '') {
    $board_page = $_POST['page'];
} else {
    $board_page = '1';
}

switch ($page_num) {
    case 2 :
        $forum_id = 'notice';
        $forum_name = isset($MENU_NAME_5_2) ? $MENU_NAME_5_2 : '';
        break;
    case 3 :
        $forum_id = 'news';
        $forum_name = isset($MENU_NAME_5_3) ? $MENU_NAME_5_3 : '';
        break;
    case 4 :
        $forum_id = 'media';
        $forum_name = isset($MENU_NAME_5_4) ? $MENU_NAME_5_4 : '';
        break;
    case 5 :
        $forum_id = 'contribution';
        $forum_name = isset($MENU_NAME_5_5) ? $MENU_NAME_5_5 : '';
        break;
    case 6 :
        $forum_id = 'care_postscript';
        $forum_name = isset($MENU_NAME_5_6) ? $MENU_NAME_5_6 : '';
        break;
    default :
        $forum_id = '';
        $forum_name = '';
        break;
}

$list_range = 8;
$page_range = 10;

$content_limit = ($board_page - 1) * $list_range;
?>