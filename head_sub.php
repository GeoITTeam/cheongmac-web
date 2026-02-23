<?php
include_once ('common.php');
include_once ('config.php');
$platform = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
$requestUri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
?>

<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=no"/>
<meta name="description" content="[혈관외과병원] 전문의가 직접 '진료-치료'하는 부산 혈관전문병원 [혈관치료 특화 시스템] 대학병원 장비 진단과 안전한 수술&시술 제공 [전문질환] 하지정맥류, 골반정맥류(골반울혈증후군), 정계정맥류, 혈전증, 말초동맥질환, 협착&폐색, 당뇨발, 투석혈관 [건강한 혈관 최고의 인생은 청맥병원]"/>
<meta name="keywords" content="혈관외과병원, 청맥병원, 부산혈관외과병원, 혈관질환, 혈관질환병원, 정맥질환, 하지정맥류, 골반정맥류, 골반울혈증후군, 정계정맥류, 심부정맥혈전증, 호두까기증후군, KT증후군, 만성정맥부전, 동맥질환, 말초동맥질환, 동맥협착, 동맥폐색, 당뇨발, 버거씨병, 말초신경병증, 동맥류, 복부대동맥류, 투석혈관, 동정맥루재개통, 투석혈관통증, 투석혈관관리, 중심정맥관, 투석혈관조성, 여성질환, 자궁근종, 자궁근선종, 출산후하지부종, 발거술, 레이저, 고주파, 클라리베인, 플레보그리프, 베나실, 혈관경화요법, 난소정맥색전술, 고환정맥색전술, 코일색전술, 액체색전술, 경화 색전술, 라스트, 하지정맥류재발치료, 하지정맥류재수술, 정계정맥류혈관중재술, 골반정맥류색전술, 혈관 조영술, 혈관내초음파, 풍선확장술, 스텐트삽입술, 혈관우회술, 혈전용해술, 혈전제거술, 동맥류수술, 하퇴동맥재개통술, 슬와동맥포착증후군수술, 당뇨발혈관재건, 자궁보존특화치료, 자궁근종색전술, 자궁동맥 색전술, 액체색전술, 입자색전술, 선택색전술, 동정맥루, 인조혈관, 투석혈관성형술, 스텐트삽입술, 투석혈관축소술, 동맥류교정술, 혈전제거술, 동정맥루신규, 동정맥루재개통, 동정맥루협착, 동정맥루폐색, 동정맥루축소, 동정맥루성형, 투석혈관수술, 투석혈관시술, 투석혈관장기관리, 중심정맥관, PICC삽입, PICC교체, 혈관이식술, 대학병원장비, 혈관초음파, 전신초음파, 혈관CT, 혈관조영장비, 고압산소치료, 부산고압산소치료, 부산보훈대상자진료, 부산보훈대상자치료, 부산24시간응급, 부산구급차보유, 부산장애인이용, 부산입원실운영"/>
<meta property="og:title" content="청맥병원"/>
<meta property="og:type" content="website"/>
<meta property="og:image" content="<?=ST_COMMON_URL?>/img_root_og_img.png"/>
<meta property="og:description" content="[혈관외과병원] 전문의가 직접 '진료-치료'하는 부산 혈관전문병원 [혈관치료 특화 시스템] 대학병원 장비 진단과 안전한 수술&시술 제공 [전문질환] 하지정맥류, 골반정맥류(골반울혈증후군), 정계정맥류, 혈전증, 말초동맥질환, 협착&폐색, 당뇨발, 투석혈관 [건강한 혈관 최고의 인생은 청맥병원]"/>
<title>청맥병원</title>
<link href="<?=ST_MAIN_URL?>/ic_main_favicon.ico" rel="icon">
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/reset.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/font.css"/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/xeicon.min.css"/>
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
<script type="text/javascript" src="<?=JS_URL?>/jquery-1.11.3.min.js"></script>
<script type="text/javascript" src="<?=JS_URL?>/common.js"></script>
<script type="text/javascript" src="<?=JS_URL?>/TweenMax.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.27.2/axios.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script type="text/javascript" src="//dapi.kakao.com/v2/maps/sdk.js?appkey=0a5bddc209655b3871860327e96c67b9&libraries=services,clusterer,drawing"></script>

<!-- 네이버 & 구글 분석 스크립트 -->
<script type="text/javascript" src="//wcs.naver.net/wcslog.js"></script>
<script>
    var _nasa = {};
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
<script async src="https://www.googletagmanager.com/gtag/js?id=G-KP5E1HXFLT"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-KP5E1HXFLT');
</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-347822477"></script>
<script>
    gtag('js', new Date());
    gtag('config', 'AW-347822477');
</script>
<script>
    document.addEventListener('load', function(event) {
        if (window.location.href.includes('05/06.php')) {
            gtag('event', 'conversion', {'send_to': 'AW-347822477/NhHOCKeYs-ICEI2z7aUB'});
        }
        if (window.location.href.includes('10/09.php')) {
            gtag('event', 'conversion', {'send_to': 'AW-347822477/-qXtCJ7Ls-ICEI2z7aUB'});
        }
    });
</script>

<!-- 사이트 연관 채널 스키마 -->
<!-- 2026.02.23 주석 처리
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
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
            },
            {
                "@type": "WebSite",
                "@id": "https://www.yeshazi.com/#website",
                "url": "https://www.yeshazi.com/",
                "name": "청맥병원",
                "publisher": {
                    "@id": "https://www.yeshazi.com/#organization"
                }
            },
            {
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
                "description": "[혈관외과병원] 전문의가 직접 '진료-치료'하는 부산 혈관전문병원 [혈관치료 특화 시스템] 대학병원 장비 진단과 안전한 수술&시술 제공 [전문질환] 하지정맥류, 골반정맥류(골반울혈증후군), 정계정맥류, 혈전증, 말초동맥질환, 협착&폐색, 당뇨발, 투석혈관 [건강한 혈관 최고의 인생은 청맥병원]"
            }
        ]
    }
</script>
-->

<!-- 2026.02.23 구조화 데이터 리뉴얼 -->
<script type="application/ld+json">
    {
        "@context": "https:\/\/schema.org",
        "@graph": [
            {
                "@type": "Website",
                "name": "청맥병원 | 전문의가 직접 '진료-치료'하는 부산 혈관 전문 병원",
                "url": "https:\/\/yeshazi.com\/",
                "sameAs": [
                    "https:\/\/blog.naver.com\/choengmac",
                    "https:\/\/www.instagram.com\/yeshazi_cheongmac\/"
                ]
            },
            {
                "@type": "Hospital",
                "name": "청맥병원 | 전문의가 직접 '진료-치료'하는 부산 혈관 전문 병원",
                "url": "https:\/\/yeshazi.com\/",
                "sameAs": [
                    "https:\/\/blog.naver.com\/choengmac",
                    "https:\/\/www.instagram.com\/yeshazi_cheongmac\/"
                ],
                "address": {
                    "@type": "PostalAddress",
                    "postalCode": "47291",
                    "addressRegion": "부산",
                    "addressLocality": "부산진구",
                    "streetAddress": "부산 부산진구 중앙대로 716-1"
                }
            },
            {
                "@type": "Organization",
                "name": "청맥병원 | 전문의가 직접 '진료-치료'하는 부산 혈관 전문 병원",
                "url": "https:\/\/yeshazi.com\/",
                "sameAs": [
                    "https:\/\/blog.naver.com\/choengmac",
                    "https:\/\/www.instagram.com\/yeshazi_cheongmac\/"
                ],
                "address": {
                    "@type": "PostalAddress",
                    "postalCode": "47291",
                    "addressRegion": "부산",
                    "addressLocality": "부산진구",
                    "streetAddress": "부산 부산진구 중앙대로 716-1"
                }
            },
            {
                "@type": "Person",
                "name": "청맥병원 | 전문의가 직접 '진료-치료'하는 부산 혈관 전문 병원",
                "url": "https:\/\/yeshazi.com\/",
                "sameAs": [
                    "https:\/\/blog.naver.com\/choengmac",
                    "https:\/\/www.instagram.com\/yeshazi_cheongmac\/"
                ],
                "address": {
                    "@type": "PostalAddress",
                    "postalCode": "47291",
                    "addressRegion": "부산",
                    "addressLocality": "부산진구",
                    "streetAddress": "부산 부산진구 중앙대로 716-1"
                }
            },
            {
                "@type": "HowTo",
                "name": "",
                "step": [
                    {
                        "url": "https:\/\/yeshazi.com\/02\/01.php",
                        "image": {
                            "@type": "ImageObject",
                            "url": "https:\/\/cheongmac.blob.core.windows.net\/schema\/01.png",
                            "width": 900,
                            "height": 900
                        },
                        "text": "청맥은 오직 환자분들의 <혈관 건강>만을 생각하고, <함께, 더 멀리> 환자의 삶까지 고려하며 <가족의 마음>으로 치료합니다."
                    },
                    {
                        "url": "https:\/\/yeshazi.com\/03\/02.php",
                        "image": {
                            "@type": "ImageObject",
                            "url": "https:\/\/cheongmac.blob.core.windows.net\/schema\/02.png",
                            "width": 900,
                            "height": 900
                        },
                        "text": "하지정맥류란?\n\n정맥 내 판막의 손상으로 심장으로 가야 하는 혈액이 올라가지 못하고 다리에 정체되거나 역류해 생기는 질환입니다."
                    },
                    {
                        "url": "https:\/\/yeshazi.com\/03\/03.php",
                        "image": {
                            "@type": "ImageObject",
                            "url": "https:\/\/cheongmac.blob.core.windows.net\/schema\/03.png",
                            "width": 900,
                            "height": 900
                        },
                        "text": "골반정맥류란?\n\n여성에게서 흔히 나타나는 만성 골반통의 원인으로 난소 정맥의 기능 손상으로 발생하는 질환입니다."
                    },
                    {
                        "url": "https:\/\/yeshazi.com\/03\/04.php",
                        "image": {
                            "@type": "ImageObject",
                            "url": "https:\/\/cheongmac.blob.core.windows.net\/schema\/04.png",
                            "width": 900,
                            "height": 900
                        },
                        "text": "동맥혈관질환이란?\n\n동맥경화에 의한 협착 또는 폐색증과 동맥의 확장으로 발생하는 대동맥류 등이 있습니다."
                    },
                    {
                        "url": "https:\/\/yeshazi.com\/03\/05.php",
                        "image": {
                            "@type": "ImageObject",
                            "url": "https:\/\/cheongmac.blob.core.windows.net\/schema\/05.png",
                            "width": 900,
                            "height": 900
                        },
                        "text": "청맥의 투석혈관은?\n\n환자 개개인의 혈관 상태에 맞는 맞춤형 투석혈관으로 혈관 전문의가 직접 진료, 조성, 관리까지 하여 혈관 전문의의 최소침습적 치료로 환자의 부담을 최소화합니다."
                    }
                ]
            },
            {
                "@type": "ItemList",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "name": "청맥병원 | 전문의가 직접 '진료-치료'하는 부산 혈관 전문 병원",
                        "image": "https:\/\/cheongmac.blob.core.windows.net\/schema\/01.png",
                        "url": "https:\/\/yeshazi.com\/02\/01.php",
                        "position": 1
                    },
                    {
                        "@type": "ListItem",
                        "name": "청맥병원 하지정맥류 중점 진료 | 환자 맞춤형 복합 드림 치료로 재발률 최소화",
                        "image": "https:\/\/cheongmac.blob.core.windows.net\/schema\/02.png",
                        "url": "https:\/\/yeshazi.com\/03\/02.php",
                        "position": 2
                    },
                    {
                        "@type": "ListItem",
                        "name": "청맥병원 골반정맥류 중점 진료 | 골반, 음부, 고환 등 골반 부위 혈액 순환 장애",
                        "image": "https:\/\/cheongmac.blob.core.windows.net\/schema\/03.png",
                        "url": "https:\/\/yeshazi.com\/03\/03.php",
                        "position": 3
                    },
                    {
                        "@type": "ListItem",
                        "name": "청맥병원 동맥혈관 중점 진료 | 좁아지거나 막히는 경화, 폐색 및 확장된 대동맥류",
                        "image": "https:\/\/cheongmac.blob.core.windows.net\/schema\/04.png",
                        "url": "https:\/\/yeshazi.com\/03\/04.php",
                        "position": 4
                    },
                    {
                        "@type": "ListItem",
                        "name": "청맥병원 투석혈관 중점 진료 | 하이브리드 기술로 건강하고 튼튼한 투석 혈관",
                        "image": "https:\/\/cheongmac.blob.core.windows.net\/schema\/05.png",
                        "url": "https:\/\/yeshazi.com\/03\/05.php",
                        "position": 5
                    }
                ]
            }
        ]
    }
</script>
<div class="hd_social_link" itemscope itemtype="http://schema.org/Organization">
    <link itemprop="url" href="https://yeshazi.com/" />
    <ul class="hd_social">
        <a href="https://blog.naver.com/choengmac" itemprop="sameAs"></a>
        <a href="https://www.instagram.com/yeshazi_cheongmac/" itemprop="sameAs">
        </a>
    </ul>
</div>
<div class="hd_scope_group">
    <ul class="hd_scope" itemscope itemtype="https://schema.org/ItemList">
        <li
                itemprop="itemListElement"
                itemscope
                itemtype="https://schema.org/ListItem"
        >
            <a href="https://yeshazi.com/02/01.php" itemprop="url">
                <img
                        itemprop="image"
                        src="https://cheongmac.blob.core.windows.net/schema/01.png"
                        alt="청맥병원 하지정맥류 중점 진료 | 환자 맞춤형 복합 드림 치료로 재발률 최소화"
                />
                <div itemprop="name">
                    청맥병원 하지정맥류 중점 진료 | 환자 맞춤형 복합 드림 치료로 재발률
                    최소화
                </div>
            </a>
            <meta itemprop="position" content="1" />
        </li>
        <li
                itemprop="itemListElement"
                itemscope
                itemtype="https://schema.org/ListItem"
        >
            <a href="https://yeshazi.com/03/02.php" itemprop="url">
                <img
                        itemprop="image"
                        src="https://cheongmac.blob.core.windows.net/schema/02.png"
                        alt="청맥병원 하지정맥류 중점 진료 | 환자 맞춤형 복합 드림 치료로 재발률 최소화"
                />
                <div itemprop="name">
                    청맥병원 하지정맥류 중점 진료 | 환자 맞춤형 복합 드림 치료로 재발률
                    최소화
                </div>
            </a>
            <meta itemprop="position" content="2" />
        </li>
        <li
                itemprop="itemListElement"
                itemscope
                itemtype="https://schema.org/ListItem"
        >
            <a href="https://yeshazi.com/03/03.php" itemprop="url">
                <img
                        itemprop="image"
                        src="https://cheongmac.blob.core.windows.net/schema/03.png"
                        alt="청맥병원 골반정맥류 중점 진료 | 골반, 음부, 고환 등 골반 부위 혈액 순환 장애"
                />
                <div itemprop="name">
                    청맥병원 골반정맥류 중점 진료 | 골반, 음부, 고환 등 골반 부위 혈액
                    순환 장애
                </div>
            </a>
            <meta itemprop="position" content="3" />
        </li>
        <li
                itemprop="itemListElement"
                itemscope
                itemtype="https://schema.org/ListItem"
        >
            <a href="https://yeshazi.com/03/04.php" itemprop="url">
                <img
                        itemprop="image"
                        src="https://cheongmac.blob.core.windows.net/schema/04.png"
                        alt="청맥병원 동맥혈관 중점 진료 | 좁아지거나 막히는 경화, 폐색 및 확장된 대동맥류"
                />
                <div itemprop="name">
                    청맥병원 동맥혈관 중점 진료 | 좁아지거나 막히는 경화, 폐색 및 확장된
                    대동맥류
                </div>
            </a>
            <meta itemprop="position" content="4" />
        </li>
        <li
                itemprop="itemListElement"
                itemscope
                itemtype="https://schema.org/ListItem"
        >
            <a href="https://yeshazi.com/03/05.php" itemprop="url">
                <img
                        itemprop="image"
                        src="https://cheongmac.blob.core.windows.net/schema/05.png"
                        alt="청맥병원 투석혈관 중점 진료 | 하이브리드 기술로 건강하고 튼튼한 투석 혈관"
                />
                <div itemprop="name">
                    청맥병원 투석혈관 중점 진료 | 하이브리드 기술로 건강하고 튼튼한 투석
                    혈관
                </div>
            </a>
            <meta itemprop="position" content="5" />
        </li>
    </ul>
</div>

<!-- ✅ GeoLocation + 분석 통합 스크립트 -->
<script>
    const blackList = ['1.252.60.66'];

    function getUrlVars() {
        const currentUrl = decodeURIComponent(window.location.href);
        const vars = {};
        const hashes = currentUrl.slice(currentUrl.indexOf('?') + 1).split('&');
        for (let i = 0; i < hashes.length; i++) {
            const hash = hashes[i].split('=');
            vars[hash[0]] = hash[1];
        }
        return vars;
    }

    function sendGeoLocation() {
        if (!window.performance || window.performance.navigation.type === performance.navigation.TYPE_RELOAD) return;

        $.ajax({
            url: "https://geolocation-db.com/jsonp",
            jsonpCallback: "callback",
            dataType: "jsonp",
            success: function(location) {
                const v4Ip = location.IPv4;
                if (blackList.includes(v4Ip)) return;

                const input = {
                    userIp: v4Ip,
                    platform: '<?=$platform?>',
                    page: window.location.pathname,
                    referrer: document.referrer
                };

                // 1. 모든 페이지 공통 방문 로그
                axios.post('<?=BACKEND_PAGE2?>/analytics/entrance', input);

                // 2. powerLink (keyword 있을 때)
                const keyword = getUrlVars()["n_query"];
                if (keyword) {
                    const powerLinkInput = {
                        ...input,
                        keyword: keyword
                    };
                    axios.post('<?=BACKEND_PAGE2?>/analytics/entrance/powerLink', powerLinkInput);
                }
            }
        });
    }

    window.addEventListener('DOMContentLoaded', sendGeoLocation);
</script>
