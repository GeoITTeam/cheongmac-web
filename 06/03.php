<?php
include_once('../head.php');
include_once('../page_chk.php');

date_default_timezone_set('Asia/Seoul');

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
?>
<style>
    body { background-color: #F7F7F7; }
    .information_wrap .information_container .pc_layout .outer.information .inner .content .greet h1.notice { background: url("<?=ST_CONTENTS_URL?>/page_6_3_calendar_<?php echo date('j')?>.svg") no-repeat left center/contain; }
    .information_wrap .information_container .m_layout .outer.greeting .inner .content .greet h1.notice:before {content:''; width: 44px; height: 44px; display: inline-block; margin-right: 6px; position:relative; top: 12px; background: url("<?=ST_CONTENTS_URL?>/page_6_3_calendar_<?php echo date('j')?>.svg") no-repeat left center/contain; }
</style>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<div class="information_wrap">
    <div class="information_container">
        <?php
        include_once('../page_top.php');
        ?>
        <div class="pc_layout">
            <div class="outer information">
                <div class="inner">
                    <div class="exterior"><img src="<?=ST_CONTENTS_URL?>/page_6_3_hospital.png"></div>
                    <div class="content">
                        <div class="greet">
                            <h1 class="notice">안녕하세요<?php if (!empty($user_name)) { echo ' '.$user_name.'님'; } echo '.'; ?></h1>
                            <h1>오늘은 청맥병원 <span id="pc_holiday_chk" class="holiday_chk"></span>입니다.</h1>
                            <h3><img class="icon_asterisk" src="<?=ST_CONTENTS_URL?>/page_6_3_icon_asterisk.svg"> 정확한 진료 여부는 방문하시기 전, 병원에 확인 후 방문해 주세요.</h3>
                        </div>
                        <div class="info time">
                            <h1><img src="<?=ST_CONTENTS_URL?>/page_6_3_icon_time.svg">진료 시간 안내</h1>
                            <div class="schedule">
                                <p><span class="date weekday">월~금</span>09:00 ~ 18:00</p>
                                <p><span class="date saturday">토요일</span>09:00 ~ 13:00</p>
                                <p>( 점심시간: 12:30 ~ 13:30 )</p>
                                <p><span class="date visit">면회시간</span>저녁 9시까지</p>
                                <p class="caution"><span><img class="icon_asterisk" src="<?=ST_CONTENTS_URL?>/page_6_3_icon_asterisk_c.svg"> 일요일 및 공휴일은 휴진</span>입니다.</p>
                            </div>
                        </div>
                        <div class="info number">
                            <h1><img src="<?=ST_CONTENTS_URL?>/page_6_3_icon_telephone.svg">예약 상담 안내</h1>
                            <div class="list">
                                <p><span class="item telephone">TEL</span>051 - 804 - 1119</p>
                                <p><span class="item fax">FAX</span>051 - 337 - 1101</p>
                                <p class="caution"><img class="icon_asterisk" src="<?=ST_CONTENTS_URL?>/page_6_3_icon_asterisk.svg"> 주차는 건물 지하주차장에 하실 수 있습니다.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg"><img src="<?=ST_CONTENTS_URL?>/page_6_3_bg.png"></div>
            </div>
            <div class="outer process">
                <div class="inner">
                    <div class="content">
                        <p class="title">진료 과정</p>
                        <div class="process_step">
                            <div class="item step1" step="1">
                                <span class="active_icon"></span>
                                <svg width="64" height="72" viewBox="0 0 64 72">
                                    <rect x="1.88142" y="9.65877" width="60.5933" height="60.5933" rx="6.04283" stroke-width="2.56363"/>
                                    <line x1="1.86328" y1="32.3598" x2="62.4939" y2="32.3598" stroke-width="2.56363"/>
                                    <line x1="11.9668" y1="50.0405" x2="52.3872" y2="50.0405" stroke-width="2.56363"/>
                                    <line x1="20.8287" y1="0.797363" x2="20.8287" y2="18.4813" stroke-width="2.56363"/>
                                    <line x1="44.8287" y1="0.797363" x2="44.8287" y2="18.4813" stroke-width="2.56363"/>
                                </svg>
                                <p class="subject">진료 예약</p>
                            </div>
                            <div class="item step2" step="2">
                                <span class="active_icon"></span>
                                <svg width="71" height="72" viewBox="0 0 71 72">
                                    <circle cx="34.6892" cy="19.0968" r="17.5983" transform="rotate(-0.444851 34.6892 19.0968)" stroke-width="2.36391"/>
                                    <path d="M68.934 69.6065L2.4802 70.1224C2.96398 52.3033 17.4917 37.9384 35.4581 37.7989C53.4246 37.6594 68.1736 51.797 68.934 69.6065Z" stroke-width="2.36391"/>
                                    <line x1="39.9889" y1="56.6897" x2="52.5087" y2="56.5925" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">진료 상담</p>
                            </div>
                            <div class="item step3" step="3">
                                <span class="active_icon"></span>
                                <svg width="51" height="74" viewBox="0 0 51 74">
                                    <path d="M14.3009 1.57861H1.68359V18.8012C1.68359 28.6527 9.87457 36.6389 19.9787 36.6389C30.0827 36.6389 38.2737 28.6527 38.2737 18.8012V1.57861H25.6564" stroke-width="2.36391"/>
                                    <path d="M19.3438 36.6406V60.4242C19.3438 66.9919 24.7103 72.316 31.3302 72.316C37.9501 72.316 43.3166 66.9919 43.3166 60.4242V56.9387" stroke-width="2.36391"/>
                                    <path d="M49.7068 49.5587C49.7068 53.2941 46.5926 56.3729 42.6876 56.3729C38.7825 56.3729 35.6683 53.2941 35.6683 49.5587C35.6683 45.8233 38.7825 42.7445 42.6876 42.7445C46.5926 42.7445 49.7068 45.8233 49.7068 49.5587Z" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">초음파 검사</p>
                            </div>
                            <div class="item step4" step="4">
                                <span class="active_icon"></span>
                                <svg width="60" height="72" viewBox="0 0 60 72">
                                    <path d="M57.3913 18.7149L18.7009 55.6192H1.34211V39.1709L40.0897 2.21203L57.3913 18.7149Z" stroke-width="2.36391"/>
                                    <path d="M26.7832 13.8789L35.0226 21.738" stroke-width="2.36391"/>
                                    <line x1="0.160156" y1="70.134" x2="40.7235" y2="70.134" stroke-width="2.36391"/>
                                    <line x1="50.8691" y1="70.134" x2="59.7424" y2="70.134" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">검사 결과 확인</p>
                            </div>
                            <div class="item step5" step="5">
                                <span class="active_icon"></span>
                                <svg width="79" height="53" viewBox="0 0 79 53">
                                    <path d="M6.6726 1.84229C3.71446 1.84229 1.31641 4.31345 1.31641 7.36178V27.5999H12.0288V7.36178C12.0288 4.31345 9.63074 1.84229 6.6726 1.84229Z" stroke-width="2.36391"/>
                                    <path d="M23.9375 11.5109C23.9375 6.84822 27.7174 3.06836 32.3801 3.06836H72.7384V21.4667H23.9375V11.5109Z" stroke-width="2.36391"/>
                                    <line x1="12.0273" y1="9.24578" x2="23.93" y2="9.24578" stroke-width="2.36391"/>
                                    <line x1="12.0273" y1="20.2853" x2="23.93" y2="20.2853" stroke-width="2.36391"/>
                                    <path d="M10.8418 27.6001H72.7356V21.4673" stroke-width="2.36391"/>
                                    <path d="M7.26953 27.6055V39.871H72.7341V27.6055" stroke-width="2.36391"/>
                                    <path d="M12.0371 46.0009C12.0371 48.7689 9.86857 50.9517 7.26773 50.9517C4.66689 50.9517 2.49836 48.7689 2.49836 46.0009C2.49836 43.233 4.66689 41.0501 7.26773 41.0501C9.86857 41.0501 12.0371 43.233 12.0371 46.0009Z" stroke-width="2.36391"/>
                                    <path d="M77.5039 46.0009C77.5039 48.7689 75.3354 50.9517 72.7345 50.9517C70.1337 50.9517 67.9652 48.7689 67.9652 46.0009C67.9652 43.233 70.1337 41.0501 72.7345 41.0501C75.3354 41.0501 77.5039 43.233 77.5039 46.0009Z" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">수술 및 입원</p>
                            </div>
                        </div>
                        <div class="desc_box">
                            <span class="speech_bubble_before"></span>
                            <span class="speech_bubble_after"></span>
                            <p><b class="title"></b><span class="desc"></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="m_layout">
            <div class="outer greeting">
                <div class="inner">
                    <div class="content">
                        <div class="greet">
                            <h1 class="notice">안녕하세요<?php if (!empty($user_name)) { echo ' '.$user_name.'님'; } echo '.'; ?></h1>
                            <h1>오늘은 청맥병원 <span id="m_holiday_chk" class="holiday_chk"></span>입니다.</h1>
                            <h3><img class="icon_asterisk" src="<?=ST_CONTENTS_URL?>/page_6_3_icon_asterisk.svg"> 정확한 진료 여부는 병원에 확인 후 방문해 주세요.</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="outer process view">
                <div class="inner">
                    <div class="content">
                        <p class="title">진료 과정 안내</p>
                        <div class="process_step">
                            <div class="item step1" step="1">
                                <span class="active_icon"></span>
                                <svg width="64" height="72" viewBox="0 0 64 72">
                                    <rect x="1.88142" y="9.65877" width="60.5933" height="60.5933" rx="6.04283" stroke-width="2.56363"/>
                                    <line x1="1.86328" y1="32.3598" x2="62.4939" y2="32.3598" stroke-width="2.56363"/>
                                    <line x1="11.9668" y1="50.0405" x2="52.3872" y2="50.0405" stroke-width="2.56363"/>
                                    <line x1="20.8287" y1="0.797363" x2="20.8287" y2="18.4813" stroke-width="2.56363"/>
                                    <line x1="44.8287" y1="0.797363" x2="44.8287" y2="18.4813" stroke-width="2.56363"/>
                                </svg>
                                <p class="subject">진료 예약</p>
                            </div>
                            <div class="item step2" step="2">
                                <span class="active_icon"></span>
                                <svg width="71" height="72" viewBox="0 0 71 72">
                                    <circle cx="34.6892" cy="19.0968" r="17.5983" transform="rotate(-0.444851 34.6892 19.0968)" stroke-width="2.36391"/>
                                    <path d="M68.934 69.6065L2.4802 70.1224C2.96398 52.3033 17.4917 37.9384 35.4581 37.7989C53.4246 37.6594 68.1736 51.797 68.934 69.6065Z" stroke-width="2.36391"/>
                                    <line x1="39.9889" y1="56.6897" x2="52.5087" y2="56.5925" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">진료 상담</p>
                            </div>
                            <div class="item step3" step="3">
                                <span class="active_icon"></span>
                                <svg width="51" height="74" viewBox="0 0 51 74">
                                    <path d="M14.3009 1.57861H1.68359V18.8012C1.68359 28.6527 9.87457 36.6389 19.9787 36.6389C30.0827 36.6389 38.2737 28.6527 38.2737 18.8012V1.57861H25.6564" stroke-width="2.36391"/>
                                    <path d="M19.3438 36.6406V60.4242C19.3438 66.9919 24.7103 72.316 31.3302 72.316C37.9501 72.316 43.3166 66.9919 43.3166 60.4242V56.9387" stroke-width="2.36391"/>
                                    <path d="M49.7068 49.5587C49.7068 53.2941 46.5926 56.3729 42.6876 56.3729C38.7825 56.3729 35.6683 53.2941 35.6683 49.5587C35.6683 45.8233 38.7825 42.7445 42.6876 42.7445C46.5926 42.7445 49.7068 45.8233 49.7068 49.5587Z" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">초음파 검사</p>
                            </div>
                            <div class="item step4" step="4">
                                <span class="active_icon"></span>
                                <svg width="60" height="72" viewBox="0 0 60 72">
                                    <path d="M57.3913 18.7149L18.7009 55.6192H1.34211V39.1709L40.0897 2.21203L57.3913 18.7149Z" stroke-width="2.36391"/>
                                    <path d="M26.7832 13.8789L35.0226 21.738" stroke-width="2.36391"/>
                                    <line x1="0.160156" y1="70.134" x2="40.7235" y2="70.134" stroke-width="2.36391"/>
                                    <line x1="50.8691" y1="70.134" x2="59.7424" y2="70.134" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">결과 확인</p>
                            </div>
                            <div class="item step5" step="5">
                                <span class="active_icon"></span>
                                <svg width="79" height="53" viewBox="0 0 79 53">
                                    <path d="M6.6726 1.84229C3.71446 1.84229 1.31641 4.31345 1.31641 7.36178V27.5999H12.0288V7.36178C12.0288 4.31345 9.63074 1.84229 6.6726 1.84229Z" stroke-width="2.36391"/>
                                    <path d="M23.9375 11.5109C23.9375 6.84822 27.7174 3.06836 32.3801 3.06836H72.7384V21.4667H23.9375V11.5109Z" stroke-width="2.36391"/>
                                    <line x1="12.0273" y1="9.24578" x2="23.93" y2="9.24578" stroke-width="2.36391"/>
                                    <line x1="12.0273" y1="20.2853" x2="23.93" y2="20.2853" stroke-width="2.36391"/>
                                    <path d="M10.8418 27.6001H72.7356V21.4673" stroke-width="2.36391"/>
                                    <path d="M7.26953 27.6055V39.871H72.7341V27.6055" stroke-width="2.36391"/>
                                    <path d="M12.0371 46.0009C12.0371 48.7689 9.86857 50.9517 7.26773 50.9517C4.66689 50.9517 2.49836 48.7689 2.49836 46.0009C2.49836 43.233 4.66689 41.0501 7.26773 41.0501C9.86857 41.0501 12.0371 43.233 12.0371 46.0009Z" stroke-width="2.36391"/>
                                    <path d="M77.5039 46.0009C77.5039 48.7689 75.3354 50.9517 72.7345 50.9517C70.1337 50.9517 67.9652 48.7689 67.9652 46.0009C67.9652 43.233 70.1337 41.0501 72.7345 41.0501C75.3354 41.0501 77.5039 43.233 77.5039 46.0009Z" stroke-width="2.36391"/>
                                </svg>
                                <p class="subject">수술 및 입원</p>
                            </div>
                        </div>
                        <div class="desc_box">
                            <span class="speech_bubble_before"></span>
                            <span class="speech_bubble_after"></span>
                            <p><b class="title"></b><span class="desc"></span></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="outer time">
                <div class="inner">
                    <div class="content">
                        <p class="title">진료 시간 안내</p>
                        <div class="info_box">
                            <div class="icon">
                                <svg width="31" height="31" viewBox="0 0 31 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="15.0625" cy="15.0625" r="14.0625" stroke="#4F4F4F" stroke-width="1.875"/>
                                    <path d="M15.0625 7.84082V14.682L20.0034 18.4827" stroke="#4F4F4F" stroke-width="1.875" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="desc">
                                <p><span class="date weekday">월~금</span>09:00 ~ 18:00</p>
                                <p><span class="date saturday">토요일</span>09:00 ~ 13:00</p>
                                <p>( 점심시간: 12:30 ~ 13:30 )</p>
                                <p class="caution"><span><img class="icon_asterisk" src="<?=ST_CONTENTS_URL?>/page_6_3_icon_asterisk_c.svg"> 일요일 및 공휴일은 휴진</span>입니다.</p>
                            </div>
                        </div>
                        <div class="info_box">
                            <div class="icon">
                                <svg width="30" height="20" viewBox="0 0 30 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M3.38462 1.8125C2.30925 1.8125 1.4375 2.68425 1.4375 3.75962V10.899H5.33173V3.75962C5.33173 2.68425 4.45998 1.8125 3.38462 1.8125Z" stroke="#4F4F4F" stroke-width="1.6875"/>
                                    <path d="M9.65918 6.9331C9.65918 4.34427 11.7578 2.24561 14.3467 2.24561H27.3996V8.73599H9.65918V6.9331Z" stroke="#4F4F4F" stroke-width="1.6875"/>
                                    <line x1="5.33105" y1="3.99805" x2="9.65798" y2="3.99805" stroke="#4F4F4F" stroke-width="1.6875"/>
                                    <line x1="5.33105" y1="7.89209" x2="9.65798" y2="7.89209" stroke="#4F4F4F" stroke-width="1.6875"/>
                                    <path d="M4.89941 10.8993H27.3994V8.73584" stroke="#4F4F4F" stroke-width="1.6875"/>
                                    <path d="M3.60059 10.8989V15.2258H27.3987V10.8989" stroke="#4F4F4F" stroke-width="1.6875"/>
                                    <circle cx="3.60096" cy="17.3895" r="1.31971" stroke="#4F4F4F" stroke-width="1.6875"/>
                                    <circle cx="27.3988" cy="17.3895" r="1.31971" stroke="#4F4F4F" stroke-width="1.6875"/>
                                </svg>
                            </div>
                            <div class="desc">
                                <p><span class="date visit">면회시간</span>저녁 9시까지</p>
                                <p class="caution"><img class="icon_asterisk" src="<?=ST_CONTENTS_URL?>/page_6_3_icon_asterisk.svg"> 환자의 회복을 위해 시간을 지켜주세요.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="outer telephone">
                <div class="inner">
                    <div class="content">
                        <p class="title">예약 상담 안내</p>
                        <div class="info_box" onclick="telephone('051-804-1119')">
                            <div class="icon">
                                <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.74659 6.6165L6.5528 1.93227C6.07799 1.23589 5.12764 1.05799 4.43309 1.53549C1.94328 3.24724 0.621768 6.30545 1.62436 9.15572C5.12359 19.1037 12.6915 24.732 19.4031 27.0257C22.2201 27.9884 25.1639 26.5884 26.8504 24.1353C27.364 23.3882 27.1555 22.3641 26.3906 21.8774L21.763 18.9326C20.9903 18.4409 19.9754 18.5793 19.3627 19.2601L18.3923 20.3383C17.8158 20.9789 16.872 21.151 16.1602 20.6651C13.1212 18.5906 9.96416 14.95 8.05549 12.4487C7.46165 11.6704 7.61602 10.5711 8.37366 9.95116L9.38473 9.12392C10.1371 8.50831 10.2942 7.41973 9.74659 6.6165Z" stroke="#4F4F4F" stroke-width="1.875"/>
                                </svg>
                            </div>
                            <div class="desc">
                                <p><span class="item telephone">TEL</span>051 - 804 - 1119</p>
                                <p><span class="item fax">FAX</span>051 - 337 - 1101</p>
                                <p class="caution"><img class="icon_asterisk" src="<?=ST_CONTENTS_URL?>/page_6_3_icon_asterisk.svg" > 주차는 건물 지하주차장에 가능합니다.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="outer map">
                <div class="inner">
                    <div class="content">
                        <p class="title">오시는 길</p>
                        <div class="info_box wrap p_n">
                            <div id="m_map"></div>
                            <div class="icon p_20">
                                <svg width="27" height="32" viewBox="0 0 27 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M23.2126 3.8725C18.081 -1.29083 9.87989 -1.29083 4.7366 3.8725C2.29968 6.4 0.952351 9.80611 0.975782 13.3567C0.928919 16.9072 2.28797 20.3374 4.7366 22.8408L13.4298 31.7834L13.9688 32L14.5077 31.7834L23.2126 22.8408C25.6613 20.3374 27.0203 16.9072 26.9734 13.3567C26.9969 9.80611 25.6495 6.38796 23.2126 3.8725ZM13.9805 30.1224L5.81446 21.7335C1.35069 17.1238 1.35069 9.68575 5.81446 5.07607C10.1962 0.442313 17.4015 0.346027 21.9122 4.84739C21.9942 4.91961 22.0645 5.00385 22.1348 5.07607C26.6102 9.61354 26.6688 17.0155 22.2519 21.6132C22.2168 21.6493 22.1699 21.6974 22.1348 21.7335L13.9805 30.1224Z" fill="#414144"/>
                                    <path d="M13.9791 7.84424C10.8978 7.84424 8.39062 10.4078 8.39062 13.5853C8.39062 16.7507 10.8861 19.3263 13.9791 19.3263C17.0721 19.3263 19.5676 16.7627 19.5676 13.5853C19.5676 10.4078 17.0604 7.84424 13.9791 7.84424ZM13.9791 17.7737C11.7297 17.7737 9.90198 15.8961 9.90198 13.5853C9.90198 11.2744 11.7297 9.39685 13.9791 9.39685C16.2286 9.39685 18.0563 11.2744 18.0563 13.5853C18.0563 15.8961 16.2286 17.7737 13.9791 17.7737Z" fill="#414144"/>
                                </svg>
                            </div>
                            <div class="desc p_20">
                                <p><span class="bold">부산광역시 부산진구 중앙대로 716-1</span></p>
                                <p>지하1층 ~ 지상6층 (부전동)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var timer = null;
    var isVisible = false;

    let timerPause = false;

    // init
    $(document).ready(function() {
        // holiday check
        let result = "";

        // 오늘 날짜를 특정 포맷으로 변환
        const today = new Date();
        const formattedToday = today.getFullYear() + '.' + ('0' + (today.getMonth() + 1)).slice(-2) + '.' + ('0' + today.getDate()).slice(-2);

        // 예외적인 휴진일 배열
        const holidayExceptions = ["2024.10.09"];

        $.ajax({
            type: "GET",
            url: "<?=BACKEND_PAGE2?>/base/check/holiday",
            dataType: "text",
            success: function(data) {
                // 예외적인 휴진일인지 확인
                if (holidayExceptions.includes(formattedToday) || data === 'true') {
                    result = '휴진일';
                    $('.holiday_chk').css('color', '#F8642A');
                } else {
                    result = '진료일';
                    $('.holiday_chk').css('color', '#5577CE');
                }
                $('.holiday_chk').addClass('active');
                typing_start();
            }
        });

        function typing_start() {
            String.prototype.toKorChars = function () {
                var cCho = ['ㄱ', 'ㄲ', 'ㄴ', 'ㄷ', 'ㄸ', 'ㄹ', 'ㅁ', 'ㅂ', 'ㅃ', 'ㅅ', 'ㅆ', 'ㅇ', 'ㅈ', 'ㅉ', 'ㅊ', 'ㅋ', 'ㅌ', 'ㅍ', 'ㅎ'],
                    cJung = ['ㅏ', 'ㅐ', 'ㅑ', 'ㅒ', 'ㅓ', 'ㅔ', 'ㅕ', 'ㅖ', 'ㅗ', 'ㅘ', 'ㅙ', 'ㅚ', 'ㅛ', 'ㅜ', 'ㅝ', 'ㅞ', 'ㅟ', 'ㅠ', 'ㅡ', 'ㅢ', 'ㅣ'],
                    cJong = ['', 'ㄱ', 'ㄲ', 'ㄳ', 'ㄴ', 'ㄵ', 'ㄶ', 'ㄷ', 'ㄹ', 'ㄺ', 'ㄻ', 'ㄼ', 'ㄽ', 'ㄾ', 'ㄿ', 'ㅀ', 'ㅁ', 'ㅂ', 'ㅄ', 'ㅅ', 'ㅆ', 'ㅇ', 'ㅈ', 'ㅊ', 'ㅋ', 'ㅌ', 'ㅍ', 'ㅎ'],
                    cho, jung, jong;
                var str = this,
                    cnt = str.length,
                    chars = [],
                    cCode;
                for (var i = 0; i < cnt; i++) {
                    cCode = str.charCodeAt(i);
                    if (cCode == 32) {
                        chars.push(" ");
                        continue;
                    }
                    if (cCode < 0xAC00 || cCode > 0xD7A3) {
                        chars.push(str.charAt(i));
                        continue;
                    }
                    cCode = str.charCodeAt(i) - 0xAC00;
                    jong = cCode % 28;
                    jung = ((cCode - jong) / 28) % 21;
                    cho = (((cCode - jong) / 28) - jung) / 21;

                    chars.push(cCho[cho]);
                    chars.push(String.fromCharCode(44032 + (cho * 588) + (jung * 28)));
                    if (cJong[jong] !== '') {
                        chars.push(String.fromCharCode(44032 + (cho * 588) + (jung * 28) + jong));
                    }
                }
                return chars;
            };

            var typeing1 = [];
            result = result.split('');
            for (var i = 0; i < result.length; i++) {
                typeing1[i] = result[i].toKorChars();
            }

            var pc_obj = document.getElementById("pc_holiday_chk");
            var m_obj = document.getElementById("m_holiday_chk");
            var i = 0;
            var j = 0;
            var text = '';
            var imax = typeing1.length;
            var inter = setInterval(typi, 150);

            function typi() {
                if (i <= imax - 1) {
                    var jmax = typeing1[i].length;
                    pc_obj.innerHTML = text + typeing1[i][j];
                    m_obj.innerHTML = text + typeing1[i][j];
                    j++;
                    if (j == jmax) {
                        text += typeing1[i][j - 1];
                        i++;
                        j = 0;
                    }
                } else {
                    clearInterval(inter);
                }
            }
        }

        // mobile init
        var divece_width = window.innerWidth;
        if ( divece_width <= '1140' ) {
            setTimeout(function () {
                step_by_step('1');
            }, 1900);
        }
    });

    // scroll event
    $(window).on('scroll', function () {
        if (checkVisible($('.process_step')) && !isVisible) {
            $('.process').addClass('view');
            isVisible = true;

            setTimeout(function () {
                if (!timer) {
                    step_by_step('1');
                }
            }, 1900);
        }
    });
    function checkVisible(elm, eval) {
        eval = eval || "object visible";
        var viewportHeight = $(window).height(),
            scrolltop = $(window).scrollTop(),
            y = $(elm).offset().top,
            elementHeight = $(elm).height();

        if (eval == "object visible") return ((y < (viewportHeight + scrolltop)) && (y > (scrolltop - elementHeight)));
        if (eval == "above") return ((y < (viewportHeight + scrolltop)));
    }

    // process mouse hover event
    $('.process_step .item').mouseenter(function () {
        clearTimeout(timer);
        timerPause = true;

        var step_num = $(this).attr('step');
        step_by_step(step_num);
    });

    // process mouse leave event
    $('.process_step .item').mouseleave(function () {
        clearTimeout(timer);
        timerPause = false;

        var step_num = $(this).attr('step');
        step_by_step(1);
    });

    // process select event
    function step_by_step(num) {
        var title = '',
            desc = '',
            speech_bubble_left_position = '',
            item_cnt = 5,
            interval_cycle = 3000;

        if ( num == '1' ) {
            title = '1. 진료 예약';
            desc = '전화 또는 직접 방문 하시어 진료예약을 할 수 있습니다.';
            speech_bubble_left_position = '8.5%';
        } else if ( num == '2' ) {
            title = '2. 진료 상담';
            desc = '청맥병원의 전문 의료진이 직접 환자 맞춤형 상담을 진행합니다.';
            speech_bubble_left_position = '29.2%';
        } else if ( num == '3' ) {
            title = '3. 초음파 검사';
            desc = '모세혈관까지 검사가 가능한 진단장비로 환자의 상태를 진단합니다.';
            speech_bubble_left_position = '50%';
        } else if ( num == '4' ) {
            title = '4. 검사 결과 확인';
            desc = '검사된 결과를 바탕으로 의료진과 함께 상태를 확인합니다.';
            speech_bubble_left_position = '70.8%';
        } else if ( num == '5' ) {
            title = '5. 수술 및 입원';
            desc = '수술이 필요한 경우 담당 의료진을 통해 수술을 진행합니다.';
            speech_bubble_left_position = '91.5%';
        }

        // item select
        $('.process_step .item').removeClass('active');
        $('.process_step .step' + num).addClass('active');
        $('.desc_box .speech_bubble_before, .desc_box .speech_bubble_after').css('left', speech_bubble_left_position);

        // desc_box show
        $('.desc_box').addClass('active');

        // desc_box content change
        $('.desc_box .title').text(title);
        $('.desc_box .desc').text(desc);

        // autoplay (interval)
        if (!timerPause) {
            timer = setTimeout(function () {
                var now_step = $('.process_step .item.active').attr('step');
                if ( now_step >= item_cnt ) {
                    now_step = 1;
                } else {
                    now_step++;
                }
                step_by_step(now_step);
            }, interval_cycle);
        }
    }

    // map
    setTimeout(function() { // 딜레이를 줘서 지도 불러올 때 문제가 생기지 않게 방지.

        let mapContainer = document.getElementById('m_map'),
            mapOption = {
                center: new kakao.maps.LatLng(35.15720, 129.0588),
                draggable: false,
                level: 4
            };

        let map = new kakao.maps.Map(mapContainer, mapOption);

        let imageSrc = 'https://cheongmac.blob.core.windows.net/main/ic_main_slide5_marker_1.gif',
            imageSize = new kakao.maps.Size(72.5, 100),
            imageOption = {offset: new kakao.maps.Point(36, 66)};

        let markerImage = new kakao.maps.MarkerImage(imageSrc, imageSize, imageOption),
            markerPosition = new kakao.maps.LatLng(35.15665, 129.05948);

        let marker = new kakao.maps.Marker({
            position: markerPosition,
            image: markerImage
        });

        marker.setMap(map);
        map.relayout();


    }, 100);
</script>
<?php
include_once('../footer.php');
?>
