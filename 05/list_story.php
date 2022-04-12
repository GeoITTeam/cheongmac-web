<?php
// 모바일 체크
$mAgent = array("iPhone","iPod","Android","Blackberry",
    "Opera Mini", "Windows ce", "Nokia", "sony" );
$chkMobile = false;
for($i=0; $i<sizeof($mAgent); $i++){
    if(stripos( $_SERVER['HTTP_USER_AGENT'], $mAgent[$i] )){
        $chkMobile = true;
        break;
    }
}

// 하단 페이징 블록 갯수
$list_range = 8;
$page_range = 10;

if($chkMobile){
    $list_range = 4;
    $page_range = 5;
}

// 로그인 유무 확인
$ss_id = $_SESSION['ss_id'];
$session_check = false;
if(empty($ss_id)){
    $session_check = true;
}

//추가 셋팅
include_once('modal_story.php');
include_once('modal_story_root.php');
include_once('module_story.php');
?>
<link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/story.css"/>
<div class="w_wrap">
    <div id="story_renew_list" class="content">
        <div id="story_list" class="story_list">
        </div>
        <p id="paging_list" class="paging">
        </p>
    </div>
</div>
<form name="form3" method="post">
    <input type="hidden" name="idx" value="">
    <input type="hidden" name="page" value="<?= $board_page ?>">
    <input type="hidden" name="story_num" value="">
    <input type="hidden" name="forum_id" value="<?= $forum_id ?>">
    <input type="hidden" name="forum_name" value="<?= $forum_name ?>">
</form>
<script>
    $(document).ready(function(){

        //초기화
        let forum_id = '';
        <?php
            $check_type = explode(".", $_SERVER['REQUEST_URI']);
        ?>
        let checkUrl = '<?=$check_type[0]?>';

        switch(checkUrl){
            case '/05/02':
                forum_id = 'notice';
                break;
            case '/05/03':
                forum_id = 'news';
                break;
            case '/05/04':
                forum_id = 'media';
                break;
            case '/05/05':
                forum_id = 'contribution';
                break;
        }

        if(checkUrl == ''){
            forum_id = 'notice';
        }

        storyList(forum_id, 1);

        // 1. resize 버그 방지를 위한  reload 처리
        $(window).on('resize',resize_reload);

    });
</script>
<?php
// GET에서 특정 정보 발견시 값 오픈하기
$ss_open = $_GET['open'];
$ss_cate = $_GET['cate'];

if(empty($ss_cate)){
    $ss_cate = 0;
}
if(!empty($ss_open)){
    echo "
        <script>
            setTimeout(() => {
                story_modal_open('story_view', $ss_open, $ss_cate);
            }, 1000);
        </script>
    ";
}
?>

