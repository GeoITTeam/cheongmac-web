<style>
    .gb_alert_wrap { position: fixed; z-index: 10000; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, .6); display: none; }
    .gb_alert_container { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); display: flex; flex-direction: column; flex-wrap: nowrap; min-width: 300px; border-radius: 12px 0 12px 0; background-color: #ffffff; box-shadow: 5px 5px 5px rgba(0, 0, 0, .1); }
    .gb_alert_container .gb_alert_subject { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: linear-gradient(to right, #E17C4D 0%, #F2AC75 100%); border-radius: 12px 0 0 0; font-size: 20px; font-weight: bold; color: #ffffff; }
    .gb_alert_container .gb_alert_subject i { cursor: pointer; }
    .gb_alert_container .gb_alert_content { padding: 24px 80px 16px; white-space: pre-line; text-align: center; font-size: 19px; line-height: 1.7; color: #000000; }
    .gb_alert_container .gb_alert_btn_list { display: flex; padding: 0 80px 22px; justify-content: space-evenly; }
    .gb_alert_container .gb_alert_btn_list button { padding: 10px 60px; border-radius: 8px; font-size: 19px; }
    .gb_alert_container .gb_alert_btn_list button:first-child { margin-right: 12px; background: linear-gradient(to right, #E17C4D 0%, #F2AC75 100%); color: #ffffff; }
    .gb_alert_container .gb_alert_btn_list button:last-child { background: linear-gradient(to right, #efefef 0%, #ececec 100%); color: #414144; }

    @media screen and (max-width: 768px) {
        .gb_alert_container { width: 90%; }
        .gb_alert_container .gb_alert_subject { font-size: 18px; }
        .gb_alert_container .gb_alert_content { font-size: 17px; }
        .gb_alert_container .gb_alert_btn_list button { padding: 8px 60px; font-size: 17px; }
    }
</style>
<div class="gb_alert_wrap">
    <div class="gb_alert_container">
        <div class="gb_alert_subject">
            <span class="gb_alert_title"></span>
            <i class="xi-close gb_alert_close"></i>
        </div>
        <div class="gb_alert_content">
        </div>
        <div class="gb_alert_btn_list">
            <button class="gb_alert_ok">확인</button>
            <button class="gb_alert_close" onclick="">취소</button>
        </div>
    </div>
</div>
<script>
    let $gb_alert_wrap = $('.gb_alert_wrap'),
        $gb_alert_title = $('.gb_alert_title'),
        $gb_alert_content = $('.gb_alert_content'),
        $gb_alert_ok = $('.gb_alert_ok'),
        $gb_alert_close = $('.gb_alert_close');

    // 닫기 버튼 클릭 시
    $gb_alert_close.on('click', function () {
        gb_alert_close();
    });

    // alert창 바깥 배경 클릭 시
    $gb_alert_wrap.on('click', function (e) {
        if ($gb_alert_wrap.has(e.target).length === 0) {
            gb_alert_close();
        }
    });

    function gb_alert_open(e) {
        if ( e === "main_popup_close" ) {
            $gb_alert_title.text('팝업 숨기기 알람');
            $gb_alert_content.text('팝업이 하루동안 보이지 않습니다.\n' + '팝업을 닫으시겠습니까?');
            $gb_alert_ok.attr('onclick', "main_popup_close();");
            $gb_alert_wrap.show();
        }
        if ( e === "2" ) {
            $gb_alert_title.text('22');
            $gb_alert_content.text('22');
            $gb_alert_wrap.show();
        }
    }
    
    function gb_alert_close() {
        $gb_alert_wrap.hide();
        $gb_alert_title.text('');
        $gb_alert_content.text('');
    }

    function main_popup_close() {
        slide1_setCookie('main_popup', 'close', '1');
        gb_alert_close();
        $('.main_popup_slide_wrap').addClass('hide');
    }
</script>