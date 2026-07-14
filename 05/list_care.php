<?php
// 모바일 체크
$mAgent = array(
    "iPhone",
    "iPod",
    "Android",
    "Blackberry",
    "Opera Mini",
    "Windows ce",
    "Nokia",
    "sony"
);

$chkMobile = false;

$userAgent = isset($_SERVER['HTTP_USER_AGENT'])
    ? $_SERVER['HTTP_USER_AGENT']
    : '';

for ($i = 0; $i < sizeof($mAgent); $i++) {
    if (stripos($userAgent, $mAgent[$i]) !== false) {
        $chkMobile = true;
        break;
    }
}

// 하단 페이징 블록 개수
$list_range = 8;
$page_range = 10;

if ($chkMobile) {
    $list_range = 4;
    $page_range = 5;
}

// 로그인 여부 확인
$ss_id = isset($_SESSION['ss_id'])
    ? $_SESSION['ss_id']
    : '';

$is_logged_in = !empty($ss_id);
$session_check = !$is_logged_in;

// 추가 설정
include_once('modal_care.php');
include_once('module_care.php');
?>

<link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/care.css"/>
<div id="care_heart_effect" class="care_heart_effect"></div>
<div class="w_wrap">
    <div id="care_renew_list" class="content">
        <div id="care_hero">
            <div class="swiper-container care_hero_content">
                <div id="swiper-hero" class="swiper-wrapper">
                </div>
                <div class="swiper-pagination"></div>
                <div id="swiper-button-toggle" class="swiper-button-toggle"></div>
            </div>
        </div>
        <div id="title_first" class="title_first">
            <span class='first_main'>글목록</span>
            <span class='first_likes'>좋아요 보기</span>
        </div>
        <div id="care_list" class="care_list">
        </div>
        <p id="paging_list" class="paging">
        </p>
    </div>
</div>
<form name="form3" method="post">
    <input type="hidden" name="idx" value="">
    <input type="hidden" name="page" value="<?= $board_page ?>">
    <input type="hidden" name="care_num" value="">
    <input type="hidden" name="like_num" value="">
    <input type="hidden" name="forum_id" value="<?= $forum_id ?>">
    <input type="hidden" name="forum_name" value="<?= $forum_name ?>">
</form>

<script>
    var isLoggedIn = <?php echo $is_logged_in ? 'true' : 'false'; ?>;

    $(document).ready(function() {
        let maskWidth = window.document.body.clientWidth;

        careHero(true);
        careList(1);

        $(window).on('resize', resize_reload);

        // 2. 좋아요 버튼 클릭 이벤트 처리
        $('#page_top .first_likes').on('click', function() {
            let checkNum = 1;

            if (isLoggedIn) {
                if ($(this).hasClass('on')) {
                    $(this).removeClass('on');
                    checkNum = document.form3.care_num.value;
                    if (!checkNum) {
                        checkNum = 1;
                    }
                    careList(checkNum);
                } else {
                    $(this).addClass('on');
                    checkNum = document.form3.like_num.value;
                    if (!checkNum) {
                        checkNum = 1;
                    }
                    likeList(checkNum);
                }
            }else{
                alt_complate.style.display = 'block';
                alt_fail.style.display = 'none';
                alt_check.style.display = 'none';
                alt_confirm.style.display = 'block';
                alt_title.innerText="치료후기";
                alt_msg[0].innerHTML = "로그인 후 좋아요를 검색할 수 있습니다.<br> 로그인을 하시겠습니까?";
                alt_modal.style.display = 'block';

                alt_ok.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.href = '/10/02.php?save_url=/05/06.php';
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };

                alt_cancel.onclick = function() {
                    alt_modal.style.display = 'none';
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };
            }

        });

        $('#title_first .first_likes').on('click', function() {
            let checkNum = 1;

            if (isLoggedIn) {
                if($(this).hasClass( 'on' )){
                    $(this).removeClass('on');
                    checkNum = document.form3.care_num.value;
                    if(!checkNum){
                        checkNum = 1;
                    }
                    careList(checkNum);
                }else{
                    $(this).addClass('on');
                    checkNum = document.form3.like_num.value;
                    if(!checkNum){
                        checkNum = 1;
                    }
                    likeList(checkNum);
                }
            }else{
                alt_complate.style.display = 'block';
                alt_fail.style.display = 'none';
                alt_check.style.display = 'none';
                alt_confirm.style.display = 'block';
                alt_title.innerText="치료후기";
                alt_msg[0].innerHTML = "로그인 후 좋아요를 검색할 수 있습니다.<br> 로그인을 하시겠습니까?";
                alt_modal.style.display = 'block';

                alt_ok.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.href='/10/02.php?save_url=\"/05/06.php\"';
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };

                alt_cancel.onclick = function() {
                    alt_modal.style.display = 'none';
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };
            }

        });

        $(document).on('click', '#care_list .first_likes', function() {
            let checkNum = 1;

            if (isLoggedIn) {
                if($(this).hasClass( 'on' )){
                    $(this).removeClass('on');
                    checkNum = document.form3.care_num.value;
                    if(!checkNum){
                        checkNum = 1;
                    }
                    careList(checkNum);
                }else{
                    $(this).addClass('on');
                    checkNum = document.form3.like_num.value;
                    if(!checkNum){
                        checkNum = 1;
                    }
                    likeList(checkNum);
                }
            }else{
                alt_complate.style.display = 'block';
                alt_fail.style.display = 'none';
                alt_check.style.display = 'none';
                alt_confirm.style.display = 'block';
                alt_title.innerText="치료후기";
                alt_msg[0].innerHTML = "로그인 후 좋아요를 검색할 수 있습니다.<br> 로그인을 하시겠습니까?";
                alt_modal.style.display = 'block';

                alt_ok.onclick = function() {
                    alt_modal.style.display = 'none';
                    location.href='/10/02.php?save_url=\"/05/06.php\"';
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };

                alt_cancel.onclick = function() {
                    alt_modal.style.display = 'none';
                    alt_complate.style.display = 'none';
                    alt_fail.style.display = 'block';
                    alt_check.style.display = 'block';
                    alt_confirm.style.display = 'none';
                };
            }

        });

    });
</script>
<?php
// GET에서 특정 정보 발견 시 해당 후기 열기
$ss_open = isset($_GET['open'])
    ? (int) $_GET['open']
    : 0;

if ($ss_open > 0) {
    ?>
    <script>
        setTimeout(function() {
            care_modal_open(
                'care_view',
                <?php echo $ss_open; ?>
            );
        }, 1000);
    </script>
    <?php
}
?>
