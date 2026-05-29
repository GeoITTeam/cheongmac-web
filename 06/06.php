<?php
include_once('../head.php');
include_once('../page_chk.php');
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/information.css"/>
<div class="wrap">
    <div id="contents">
        <?php
        include_once('../page_top.php');
        ?>
        <div class="gb_title">
            <p class="new_info">
                의료법 제45조 및 동법 시행규칙 제42조의2에 의거 비급여 진료비용을 고지합니다.
                <br/>
                ※ 초음파 검사료 항목은 급여 인정기준 외 실시한 경우 비급여로 적용됩니다.
            </p>
        </div>
        <section class="on">
            <div class="w_wrap new_w_wrap">
                <div class="new_table">
                    <a class="mobile_img_link"
                       href="https://cheongmac.blob.core.windows.net/page0606/items.png"
                       target="_blank"
                       rel="noopener noreferrer"
                    >
                        <img src="https://cheongmac.blob.core.windows.net/page0606/items.png" alt="비급여항목" />
                    </a>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.title_second, .title_line').forEach(function (el) {
            el.remove();
        });

        document.querySelectorAll('.title_first').forEach(function (el) {
            el.textContent = '비급여항목';
        });
    });
</script>
<?php
include_once('../footer.php');
?>
