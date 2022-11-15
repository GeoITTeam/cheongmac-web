<meta charset="utf-8"/>
<meta http-equiv="X-UA-Compatible" content="IE=edge, chrome=1"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,maximum-scale=1.0,user-scalable=no"/>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/alert.css"/>
<div id="alt_modal" class="alt_wrap">
    <div class="alt_content">
        <span class="alt_close" id="alt_close">&times;</span>
        <div class="alt_title" id="alt_title"></div>
        <div class="alt_result" id="alt_complate">
            <br>
            <div class="alt_msg"></div>
        </div>
        <div class="alt_result" id="alt_fail">
            <br>
            <div class="alt_msg"></div>
            <br>
        </div>
        <div class="alt_button" id="alt_button">
            <input type="button" alt="확인" class="btn_normal" name="alt_check" id="alt_check" onclick="document.getElementById('alt_modal').style.display = 'none';" value="확인">
        </div>
        <div class="alt_confirm" id="alt_confirm">
            <input type="button" alt="확인" class="btn_normal" name="alt_ok" id="alt_ok"  onclick="document.getElementById('alt_modal').style.display = 'none';" value="확인">
            <input type="button" alt="취소" class="btn_normal" name="alt_cancel" id="alt_cancel"  onclick="document.getElementById('alt_modal').style.display = 'none';" value="취소">
        </div>
    </div>
</div>
<div id="alt1_modal" class="alt_wrap">
    <div class="alt_content">
        <span class="alt_close" id="alt1_close">&times;</span>
        <div class="alt_title" id="alt1_title"></div>
        <div class="alt_img" id="alt1_img"></div>
        <div class="alt_result" id="alt1_complate">
            <br>
            <div class="alt_msg"></div>
        </div>
        <div class="alt_result" id="alt1_fail">
            <br>
            <div class="alt_msg"></div>
            <br>
        </div>
        <div class="alt_button" id="alt1_button">
            <input type="button" alt="확인" class="btn_normal" name="alt_check" id="alt1_check" onclick="document.getElementById('alt1_modal').style.display = 'none';" value="확인">
        </div>
        <div class="alt_confirm" id="alt1_confirm">
            <input type="button" alt="확인" class="btn_normal" name="alt_ok" id="alt1_ok"  onclick="document.getElementById('alt1_modal').style.display = 'none';" value="확인">
            <input type="button" alt="취소" class="btn_normal" name="alt_cancel" id="alt1_cancel"  onclick="document.getElementById('alt1_modal').style.display = 'none';" value="취소">
        </div>
    </div>
</div>
<script>

    // 커스텀 알림창 셋팅
    let alt_modal = document.getElementById('alt_modal');
    let alt_close = document.getElementById("alt_close");
    let alt_title = document.getElementById('alt_title');
    let alt_complate = document.getElementById("alt_complate");
    let alt_fail = document.getElementById("alt_fail");
    let alt_msg = document.getElementsByClassName('alt_msg');
    alt_msg[0].innerHTML = "";
    alt_msg[1].innerHTML = "";
    let alt_button = document.getElementById("alt_button");
    let alt_check = document.getElementById("alt_check");
    let alt_confirm = document.getElementById("alt_confirm");
    let alt_ok = document.getElementById("alt_ok");
    let alt_cancel = document.getElementById("alt_cancel");

    // 커스텀 보조 알림창 셋팅
    let alt1_modal = document.getElementById('alt1_modal');
    let alt1_close = document.getElementById("alt1_close");
    let alt1_title = document.getElementById('alt1_title');
    let alt1_complate = document.getElementById("alt1_complate");
    let alt1_fail = document.getElementById("alt1_fail");
    alt_msg[2].innerHTML = "";
    alt_msg[3].innerHTML = "";
    let alt1_button = document.getElementById("alt1_button");
    let alt1_check = document.getElementById("alt1_check");
    let alt1_confirm = document.getElementById("alt1_confirm");
    let alt1_ok = document.getElementById("alt1_ok");
    let alt1_cancel = document.getElementById("alt1_cancel");


    // 내부 셋팅 (기본에러창)
    alt_complate.style.display = 'none';
    alt_confirm.style.display = 'none';
    alt1_complate.style.display = 'none';
    alt1_confirm.style.display = 'none';

</script>


