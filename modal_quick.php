<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/quick.css"/>
<div id="modal_wrap" class="modal">
    <div class="modal_inner">
        <span class="close">&times;</span>
        <div id="new_modal_information" class="modal_div">
            <div class="div_wrap">
                <div class="wrap_title">
                    <span>한 눈에 보는</span>
                    <span class="color_p">청맥 진료 안내</span>
                </div>
                <div class="wrap_contant">
                    <div class="contant_title">
                        <span class="title_tel"></span>
                    </div>
                    <div class="contant_tel">
                        <span class="tel_title">TEL</span>
                        <span class="tel_contant">051-804-1119</span>
                        <span class="tel_title">FAX</span>
                        <span class="tel_contant">051-337-1101</span>
                    </div>
                </div>
                <div class="wrap_contant bg_gray">
                    <div class="contant_title">
                        <span class="title_time"></span>
                    </div>
                    <div class="contant_info">
                        <span class="info_title">평일</span>
                        <span class="info_contant">오전 9시 ~ 오후 6시</span>
                        <span class="info_title">토요일</span>
                        <span class="info_contant">오전 9시 ~ 오후 1시</span>
                        <span class="info_title">점심시간</span>
                        <span class="info_contant">오후 1시 ~ 오후 2시</span>
                        <span class="info_ref">* 일요일 및 공휴일은 휴진</span>
                    </div>
                </div>
            </div>
        </div>
        <div id="new_modal_location" class="modal_div">
            <div class="div_wrap">
                <div class="wrap_title">
                    <span>손쉽게 보는</span>
                    <span class="color_p">청맥 오시는 길</span>
                </div>
                <div class="wrap_contant">
                    <div class="contant_map">
                        <div id="map_new"></div>
                    </div>
                </div>
                <div class="wrap_contant bg_gray">
                    <div class="contant_location">
                        <span class="loc_title">부산청맥병원</span>
                        <span class="loc_address">부산시 진구 부전2동 중앙대로 716-1(서면역 2번 출구)</span>
                    </div>
                </div>
            </div>
        </div>
        <div id="new_modal_sns" class="modal_div">
            <div class="div_wrap">
                <div class="wrap_title">
                    <span>다양한 매체로</span>
                    <span class="color_p">함께하는 청맥</span>
                </div>
                <div class="wrap_contant">
                    <div class="contant_img"></div>
                </div>
                <div class="wrap_contant bg_gray">
                    <div class="contant_icon">
                        <div class="icon_card" onclick="sns_select(3)">
                            <div class="card_img"></div>
                            <span class="card_title">네이버 블로그</span>
                        </div>
                        <div class="icon_card" onclick="sns_select(2)">
                            <div class="card_img"></div>
                            <span class="card_title">인스타그램</span>
                        </div>
                        <div class="icon_card" onclick="sns_select(1)">
                            <div class="card_img"></div>
                            <span class="card_title">유튜브 채널</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- S -- 전화 안내 -->
        <div id="modal_telephone" class="modal_div">
            <div class="modal_title_wrap">
                <span id="modal_title">전화안내</span>
            </div>
            <div class="modal_content_wrap telephone">
                <a onclick="telephone('051-804-1119')">
                    <div class="contact_section telephone">
                        <div class="icon_wrap">
                            <i class="xi-call-outgoing"></i>
                        </div>
                        <span class="number">051-804-1119</span>
                    </div>
                </a>
                <a>
                    <div class="contact_section fax">
                        <span class="number">FAX : 051-337-1101</span>
                    </div>
                </a>
            </div>
        </div>
        <!-- E -- 전화 안내 -->
        <!-- S -- 진료시간 안내 -->
        <div id="modal_time" class="modal_div">
            <div class="modal_title_wrap">
                <span id="modal_title">진료시간</span>
            </div>
            <div class="modal_content_wrap time">
                <div class="time_section">
                    <span>· 평&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;일&nbsp;&nbsp; : &nbsp;&nbsp;</span>
                    <span>AM 09:00 ~ PM 06:00</span>
                </div>
                <div class="time_section">
                    <span>· 토&nbsp;&nbsp;요&nbsp;&nbsp;일&nbsp;&nbsp; : &nbsp;&nbsp;</span>
                    <span>AM 09:00 ~ PM 01:00</span>
                </div>
                <div class="time_section">
                    <span>· 점심시간&nbsp;&nbsp; : &nbsp;&nbsp;</span>
                    <span>PM 01:00 ~ PM 02:00</span>
                </div>
                <div class="time_notice">
                    <span>
                        ※ 일요일 및 공휴일은 휴진입니다.
                    </span>
                </div>
            </div>
        </div>
        <!-- E -- 진료시간 안내 -->
        <!-- S -- 오시는 길 안내 -->
        <div id="modal_location" class="modal_div">
            <div class="modal_title_wrap">
                <span id="modal_title">오시는길</span>
            </div>
            <div class="modal_content_wrap map location">
                <div id="map"></div>
                <div class="location_info">
                    <span>
                        <i class="xi-my-location"></i>
                        주소 : 부산광역시 부산진구 중앙대로 716-1 지하1층 ~ 지상6층(부전동)
                    </span>
                    <br>
                    <span>
                        <i class="xi-car"></i>
                        서면역 2번출구 앞 위치
                    </span>
                </div>
                <div class="location_info_sub">※ 주차는 건물 지하주차장에 하실 수 있습니다.</div>
            </div>
        </div>
        <!-- E -- 오시는 길 안내 -->
    </div>
</div>
<form name="form5" method="post">
    <input type="hidden" name="idx" value="">
    <input type="hidden" name="s_scroll" value="">
    <input type="hidden" name="s_key" value="">
    <input type="hidden" name="page" value="">
    <input type="hidden" name="forum_id" value="">
    <input type="hidden" name="forum_name" value="">
</form>
<script>
    function inputPhoneNumber(obj) {
        var number = obj.value.replace(/[^0-9]/g, "");
        var phone = "";
        if(number.length < 4) {
            return number;
        } else if(number.length < 7) {
            phone += number.substr(0, 3);
            phone += "-";
            phone += number.substr(3);
        } else if(number.length < 10) {
            phone += number.substr(0, 2);
            phone += "-";
            phone += number.substr(2, 3);
            phone += "-";
            phone += number.substr(5);
        } else if(number.length < 11) {
            phone += number.substr(0, 3);
            phone += "-";
            phone += number.substr(3, 3);
            phone += "-";
            phone += number.substr(6);
        } else {
            phone += number.substr(0, 3);
            phone += "-";
            phone += number.substr(3, 4);
            phone += "-";
            phone += number.substr(7, 4);
        }
        obj.value = phone;
    }

    function telephone(num) {
        // 디바이스 종류 설정
        var pcDevice = "win16|win32|win64|mac|macintel";

        // 접속한 디바이스 환경
        if ( navigator.platform ) {
            if ( pcDevice.indexOf(navigator.platform.toLowerCase()) < 0 ) {
                location.href = "tel:" + num;
            } else {
                null;
            }
        }
    }
</script>