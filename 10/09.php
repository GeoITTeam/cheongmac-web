<?php
include_once('../head.php');
include_once('../modal_alert.php');
?>

    <div class="wrap">
        <div id="contents_10_09" class="cnt_wrap">
            <?php
            $top_page_name = "의료진 상담";
            $now_page_name = "의료진 상담";
            include_once('../page_top.php');
            ?>

            <?php
            include_once('list_reserve.php');
            ?>
        </div>
    </div>

<?php
// 관리자는 글쓰기 창 띄우지 않게 하기
$user_type = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : '';

if ($user_type != 'admin' && $user_type != 'manager') {
    ?>
    <script>
        $(document).ready(function(){
            // 1. 사이즈별 간격 조절
            let maskWidth  = window.document.body.clientWidth;

            if(maskWidth > 1140){
                $('#counsel_btn').trigger('click');
            }
        });
    </script>
    <?php
}
?>

<?php
include_once('../footer.php');
?>