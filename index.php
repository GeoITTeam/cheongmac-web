<?php
include_once ('head.php');
include_once ('gb_alert.php');
?>
<link rel="stylesheet" href="<?=CSS_URL?>/fullpage.min.css?ver=3.1.2"/>
<link rel="stylesheet" href="<?=CSS_URL?>/main.css?ver=0.0.1"/>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const pageParam = urlParams.get('page');

    if (pageParam) {
        console.log(window.location);
        const origin = window.location.origin;
        window.location.href = origin + "/05/06.php";
    }
</script>

<script>
    const blackList = ['1.252.60.66'];
    /* 2024-06-26(수) 11:16 - geoLocation 사용 중단 결정.
    if (window.performance && window.performance.navigation.type !== performance.navigation.TYPE_RELOAD) {
        $.ajax({
            url: "https://geolocation-db.com/jsonp",
            jsonpCallback: "callback",
            dataType: "jsonp",
            success: function(location) {
                const v4Ip = location.IPv4;
                if (blackList.includes(v4Ip)) {
                    return;
                }

                const input = {
                    userIp: v4Ip,
                    platform: '<?=$platform?>'
                };
                axios.post('<?=BACKEND_PAGE2?>/analytics/entrance', input);
            }
        });
    }
    */
</script>
<div id="fullpage">
    <div class="section">
        <?php
        include_once ('main_slide_1.php'); /* 청맥은 */
        include_once ('main_slide_2.php'); /* 무엇을 */
        include_once ('main_slide_3.php'); /* 얼마나 */
        include_once ('main_slide_4.php'); /* 어떻게 */
        include_once ('main_slide_5.php'); /* 어디서 */
        include_once ('main_slide_footer.php'); /* footer */
        ?>
    </div>
</div>
<script type="text/javascript" src="<?=JS_URL?>/fullpage.extensions.min.js?ver=3.1.2"></script>
<script type="text/javascript" src="<?=JS_URL?>/fullpage.scrollHorizontally.min.js?ver=ex_0.0.4"></script>
<script type="text/javascript" src="<?=JS_URL?>/main.js?ver=0.0.1"></script>
