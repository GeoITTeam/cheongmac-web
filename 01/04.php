<?php
include_once('../head.php');
include_once('../page_chk.php');

$careersData = array("2026", "2025", "2024", "2023", "2022", "2021", "2020", "2019", "2018", "2017", "2016", "2015", "2014", "2013", "2012", "2011", "2010");
?>
<link rel="stylesheet" type="text/css" href="<?= CSS_URL ?>/sub.css"/>

<div class="history_wrap">
    <?php
    include_once('../page_top.php');
    ?>
    <div class="content">
        <section class="inner">
            <div id="heroImage">
                <figure class='content_img' data-bottom-top='transform: translate3d(0, 0, 0)' data-top-bottom='transform: translate3d(0, 0, 0)'>
                    <picture>
                        <source class='anime_img' media="(max-width: 1140px)" srcset="https://cheongmac.blob.core.windows.net/page0104/mobile-hero.png">
                        <source class='anime_img' media="(min-width: 1141px)" srcset="https://cheongmac.blob.core.windows.net/page0104/desktop-hero.png">
                        <img class='anime_img' src="https://cheongmac.blob.core.windows.net/page0104/desktop-hero.png" alt="hero">
                    </picture>
                </figure>
            </div>
        </section>

        <ul id="careers">
            <?php
            for ($i = 0; $i < count($careersData); $i++) {
                echo "
                    <li>
                        <div class='inner'>
                            <figure class='content_img' data-bottom-top='transform: translate3d(0, 0, 0)' data-top-bottom='transform: translate3d(0, 0, 0)'>
                                <picture>
                                    <source class='anime_img' media='(max-width: 1140px)' srcset='https://cheongmac.blob.core.windows.net/page0104/mobile-" . $careersData[$i] . ".png'>
                                    <source class='anime_img' media='(min-width: 1141px)' srcset='https://cheongmac.blob.core.windows.net/page0104/desktop-" . $careersData[$i] . ".png'>
                                    <img class='anime_img' alt='year-" . $careersData[$i] . "' src='https://cheongmac.blob.core.windows.net/page0104/desktop-" . $careersData[$i] . ".png'>
                                </picture>
                            </figure>
                        </div>
                    </li>
                    ";
            }
            ?>
        </ul>
    </div>
</div>

<script type='text/javascript' src='<?=JS_URL?>/jquery.waypoints.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/ScrollToPlugin.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/skrollr.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/SplitTextmin.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/sub.js'></script>

<?php
include_once('../footer.php');
?>
