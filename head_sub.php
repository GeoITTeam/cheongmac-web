<?php
include_once ('common.php');
include_once ('config.php');
?>
<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=no"/>
<meta name="description" content="서면역2번출구, 1:1 전문의진료, 하지정맥류, LAST치료법, 비수술적치료, 의료보험수술, 마취과 전문의 상주"/>
<meta name="keywords" content="서면역2번출구, 1:1 전문의진료, 하지정맥류, LAST치료법, 비수술적치료, 의료보험수술, 마취과 전문의 상주"/>
<meta property="og:title" content="청맥병원"/>
<meta property="og:type" content="website"/>
<meta property="og:image" content="<?=ST_COMMON_URL?>/img_root_og_img.png"/>
<meta property="og:description" content="서면역2번출구, 1:1 전문의진료, 하지정맥류, LAST치료법, 비수술적치료, 의료보험수술, 마취과 전문의 상주"/>
<title>청맥병원</title>
<link href="<?=ST_MAIN_URL?>/ic_main_favicon.ico" rel="icon">
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/reset.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/font.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/xeicon.min.css"/>
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<script type="text/javascript" src="<?=JS_URL?>/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="<?=JS_URL?>/common.js"></script>
<script type="text/javascript" src="<?=JS_URL?>/TweenMax.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script type="text/javascript" src="//dapi.kakao.com/v2/maps/sdk.js?appkey=0a5bddc209655b3871860327e96c67b9&libraries=services,clusterer,drawing"></script>
<!--<script type="text/javascript">
    if (window.location.protocol != "https:"){
        window.location.href = "https:" + window.location.href.substring(window.location.protocol.length);
    }
</script>-->

<!-- s: 2021/04/20 네이버 분석 스크립트-->
<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script type="text/javascript">
    var _nasa={};
    if('<?=$_SERVER['PHP_SELF']?>' == '/10/09.php'){
        if (window.wcs) _nasa["cnv"] = wcs.cnv("5",1);
    }
    if (!wcs_add) var wcs_add={};
    wcs_add["wa"] = "s_1255d3a3162f";
    if (!_nasa) _nasa={};
    if(window.wcs){
        wcs.inflow();
        wcs_do(_nasa);
    }
</script>
<!-- e: 2021/04/20 네이버 분석 스크립트-->
<!-- s: 2021/07/26 구글 분석 스크립트 추가-->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-KP5E1HXFLT"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-KP5E1HXFLT');
</script>
<!-- e: 2021/07/26 구글 분석 스크립트 추가-->
<!-- s: 2021/08/26 lbj: 무효클릭 메인 전용 함수 설정-->
<?php
$platform = $_SERVER['HTTP_USER_AGENT'];
if(empty($platform)){
    $platform = "";
}
?>
<script>
    function getUrlVars() {
        const currentUrl = decodeURIComponent(window.location.href);
        var vars = [], hash;
        var hashes = currentUrl.slice(currentUrl.indexOf('?') + 1).split('&');
        for(var i = 0; i < hashes.length; i++)
        {
            hash = hashes[i].split('=');
            vars.push(hash[0]);
            vars[hash[0]] = hash[1];
        }

        return vars;
    }


    const keyword = getUrlVars()["n_query"];
    <?php
    if($_SERVER['REQUEST_URI'] != '/'
    and $_SERVER['REQUEST_URI'] != '/index.php'
    and $_SERVER['REQUEST_URI'] != ''){
    ?>
    const blackList = ['1.252.60.66'];
    if (keyword && window.performance && window.performance.navigation.type !== performance.navigation.TYPE_RELOAD) {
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
                    keyword: keyword,
                    userIp: v4Ip,
                    platform: '<?=$platform?>'
                };
                axios.post('https://cheongmacbackend.azurewebsites.net/Analytics/entrance/powerLink', input);
            }
        });
    }
    <?php
    }
    ?>
</script>
<!-- e: 2021/07/26 lbj: 무효클릭 메인 전용 함수 설정-->
<!-- s: 2021/08/02 user 확인 분석 스크립트-->
<script>
    (function(h,o,t,j,a,r){
        h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
        h._hjSettings={hjid:2532936,hjsv:6};
        a=o.getElementsByTagName('head')[0];
        r=o.createElement('script');r.async=1;
        r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
        a.appendChild(r);
    })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
</script>
<!-- e: 2021/08/02 user 확인 분석 스크립트-->
<!-- s: 2021/08/05 구글 분석 스크립트 추가-->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-347822477"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'AW-347822477');
</script>
<script>
    document.addEventListener('load', function(event) {
        <!-- Event snippet for 치료후기 리스팅 conversion page -->
        if (window.location.href.includes('05/06.php')) {
            gtag('event', 'conversion', {'send_to': 'AW-347822477/NhHOCKeYs-ICEI2z7aUB'});
        }
        <!-- Event snippet for 의료진상담 리스팅 conversion page -->
        if (window.location.href.includes('10/09.php')) {
            gtag('event', 'conversion', {'send_to': 'AW-347822477/-qXtCJ7Ls-ICEI2z7aUB'});
        }
    });
</script>
<!-- e: 2021/08/05 구글 분석 스크립트 추가-->
<!-- s: 2021/08/10 사이트 연관채널 추가 -->
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [{
            "@type": "Organization",
            "@id": "https://yeshazi.com/",
            "name": "청맥병원",
            "url": "https://yeshazi.com/",
            "address": "부산 부산진구 중앙대로 716-1 지하1층 ~ 지상6층 (부전동)",
            "founder": "박용범",
            "telephone": "051-804-1119",
            "faxNumber": "051-337-1101",
            "contactPoint": [{
                "@type": "ContactPoint",
                "telephone": "051-804-1119",
                "url": "https://yeshazi.com/06/03.php/",
                "contactType": "customer service"
            }],
            "sameAs": [
                "https://blog.naver.com/yeshazi",
                "https://www.instagram.com/yeshazi_cheongmac",
                "https://www.youtube.com/channel/UCGNtVzTi0VM4T_fOrXstv8w"
            ],
            "logo": {
                "@type": "ImageObject",
                "@id": "https://yeshazi.com/#logo",
                "url": "https://yeshazi.com/images/common/symbol.png",
                "caption": "청맥병원 로고"
            },
            "image": {
                "@id": "https://yeshazi.com/#logo"
            }
        }, {
            "@type": "WebSite",
            "@id": "https://www.yeshazi.com/#website",
            "url": "https://www.yeshazi.com/",
            "name": "청맥병원",
            "publisher": {
                "@id": "https://www.yeshazi.com/#organization"
            }
        }, {
            "@type": "WebPage",
            "@id": "https://www.yeshazi.com/#webpage",
            "url": "https://www.yeshazi.com/",
            "inLanguage": "ko-KR",
            "name": "청맥병원",
            "isPartOf": {
                "@id": "https://www.yeshazi.com/#website"
            },
            "about": {
                "@id": "https://www.yeshazi.com/#organization"
            },
            "description": "서면역2번출구, 1:1 전문의진료, 하지정맥류, LAST치료법, 비수술적치료, 의료보험수술, 마취과 전문의 상주"
        }]
    }
</script>
<!-- e: 2021/08/10 사이트 연관채널 추가 -->