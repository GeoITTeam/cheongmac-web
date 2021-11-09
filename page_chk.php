<?php
// 현재 페이지
    $request_url = explode('/', $_SERVER['REQUEST_URI']); // 현재 페이지 URL 가져와서 '메뉴'랑 '페이지' 구분하기 위해 자르기.

    $page = substr($request_url[1], -1, 1); // 현재 페이지 '메뉴' 번호
    /*$page_num = substr($request_url[2], -5, 1); // 현재 페이지 '페이지' 번호*/
    $page_num = substr($request_url[2], 1, 1); // 현재 페이지 '페이지' 번호
    $now_page = '_'.$page.'_'.$page_num; // 현재 페이지 경로

    $now_page_name = ${'MENU_NAME'.'_'.$page.'_'.$page_num}; // 현재 페이지 이름
    $top_page_name = ${'MENU_NAME'.'_'.$page.'_1'}; // 현재 페이지의 상위 메뉴 이름

    switch ($page) { // 하위 페이지 갯수. (추후 DB화 예정)
        case 1 :
            $page_cnt = 3;
            break;
        case 2 :
            $page_cnt = 0;
            break;
        case 3 :
            $page_cnt = 6;
            break;
        case 4 :
            $page_cnt = 5;
            break;
        case 5 :
            $page_cnt = 4;
            break;
        case 6 :
            $page_cnt = 5;
            break;
    }

    $page_num == 1 ? $page_type = 1 : $page_type = 2;

    // 이전 페이지
    if ( $page_type == 1 ) { // 상위 메뉴일 경우
        $prev_page_url = URL_청맥.'/0'.($page-1).'/01'.'.php'; // 이전 페이지 URL
        $prev_page_name = ${'MENU_NAME'.'_'.($page-1).'_'.'1'}; // 이전 페이지 이름
    } else { // 하위 메뉴일 경우
        $prev_page_url = URL_청맥.'/0'.$page.'/0'.($page_num-1).'.php'; // 이전 페이지 URL
        $prev_page_name = ${'MENU_NAME'.'_'.($page).'_'.($page_num-1)}; // 이전 페이지 이름
    }

    // 다음 페이지
    if ( $page_type == 1 ) { // 상위 메뉴일 경우
        $next_page_url = URL_청맥.'/0'.($page+1).'/01'.'.php'; // 다음 페이지 URL
        $next_page_name = ${'MENU_NAME'.'_'.($page+1).'_'.'1'}; // 다음 페이지 이름
    } else { // 하위 메뉴일 경우
        $next_page_url = URL_청맥.'/0'.$page.'/0'.($page_num+1).'.php'; // 다음 페이지 URL
        $next_page_name = ${'MENU_NAME'.'_'.($page).'_'.($page_num+1)}; // 다음 페이지 이름
        //s: 2021-01-30 : 강제 이동 조치-->
        if($next_page_url == URL_청맥.'/03/03.php'){
            $next_page_url = URL_청맥.'/03/04.php';
            $next_page_name = '동맥질환';
        }else if($next_page_url == URL_청맥.'/03/05.php'){
            $prev_page_url = URL_청맥.'/03/02.php';
            $prev_page_name = '하지정맥류';
        }
        //e: 2021-01-30 : 강제 이동 조치-->
    }

// 게시판 페이지
    $s_scroll = $_POST['s_scroll'];
    $s_key = $_POST['s_key'];

    $board_page = $_POST['page'];
    if ($_POST['page'] == '') {
        $board_page = '1';
    } else {
        $board_page = $_POST['page'];
    }

    switch ($page_num) {
        case 2 :
            $forum_id = 'notice';
            $forum_name = $MENU_NAME_5_2;
            break;
        case 3 :
            $forum_id = 'news';
            $forum_name = $MENU_NAME_5_3;
            break;
        case 4 :
            $forum_id = 'media';
            $forum_name = $MENU_NAME_5_4;
            break;
        case 5 :
            $forum_id = 'contribution';
            $forum_name = $MENU_NAME_5_5;
            break;
        case 6 :
            $forum_id = 'care_postscript';
            $forum_name = $MENU_NAME_5_6;
            break;
    }

    $list_range = 8;
    $page_range = 10;

    $content_limit = ($board_page - 1) * $list_range;

?>