<div id="reserve_tel">
    <div>
        <span id="reserve_tel_close" class="reserve_tel_close"></span>
        <div id="reserve_tel_view" class="reserve_tel_view">
            <div id="reserve_tel_view_contents" class="reserve_tel_view_contents">
                <div class="reserve_tel_view_contents_title">
                    <div class="reserve_tel_view_contents_title_main"><div><img class="ic_color8_1" src="https://cheongmac.blob.core.windows.net/common/ic_reserve_top8_1.png">전화 상담 문의</div></div>
                    <span class="reserve_tel_view_contents_title_sub">
                        청맥 의료진 6인이 직접 답변을 드립니다.<br>
                    </span>
                </div>
                <div class="reserve_tel_view_contents_detail">
                    <div id="reserve_tel_view_contents_detail_selectbox" class="reserve_tel_view_contents_detail_selectbox">
                        <input type="text" id="selectbox_input"
                               name="selectbox_input"
                               readonly
                        />
                        <label id="selectbox_label" for="selectbox_input">상담 내용을 선택해 주세요.</label>
                        <div id="selectbox_select" class="selectbox_select">
                            <ul class="selectbox_select_ul">
                                <li>
                                    <div id="selectbox_select_ul_value1" class="selectbox_select_ul_value">
                                        <p>예약 문의</p>
                                    </div>
                                </li>
                                <li>
                                    <div id="selectbox_select_ul_value2" class="selectbox_select_ul_value">
                                        <p>수술 문의</p>
                                    </div>
                                </li>
                                <li>
                                    <div id="selectbox_select_ul_value3" class="selectbox_select_ul_value">
                                        <p>비용 문의</p>
                                    </div>
                                </li>
                                <li>
                                    <div id="selectbox_select_ul_value4" class="selectbox_select_ul_value">
                                        <p>진료 문의</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="selectbox_arrow"></div>
                    </div>
                    <div id="reserve_tel_view_contents_detail_inputbox1" class="reserve_tel_view_contents_detail_inputbox">
                        <label for="inputbox1_input">이름</label>
                        <input type="text" id="inputbox1_input"
                               name="inputbox1_input"
                               onkeyup="checkInputName(this)">
                        <p id="inputbox1_p" class="inputbox_p"></p>
                    </div>
                    <div id="reserve_tel_view_contents_detail_inputbox2" class="reserve_tel_view_contents_detail_inputbox">
                        <label for="inputbox2_input">전화번호</label>
                        <input type="text" id="inputbox2_input"
                               name="inputbox2_input"
                               onkeyup="checkInputPhone(this)">
                        <p id="inputbox1_p" class="inputbox_p"></p>
                    </div>
                    <div id="reserve_tel_view_contents_detail_checkbox" class="reserve_tel_view_contents_detail_checkbox">
                            <span>개인정보 수집 및 이용동의</span>
                            <a href="/10/10.php" target="_blank">[보기]</a>
                            <label class="checkbox_label">
                                <input type="checkbox" id="checkbox_label_input" name="checkbox_label_input">
                                <div class="checkbox_label_custom"></div>
                            </label>
                    </div>
                    <div id="reserve_tel_view_contents_detail_button"  class="reserve_tel_view_contents_detail_button">
                        <button class="button_submit">
                            상담하기
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // 전역 관리
    let modal_wrap = document.getElementById('reserve_tel');
    let modal_close = document.getElementById("reserve_tel_close");
    let modal_obj = document.getElementById('reserve_tel_view');
    let checkClear = false;
    let checkSelect = false;
    let checkReserveTelScroll = $(document).scrollTop();

    // 펑션 관리
    function reserve_tel_clear(){

        $("#inputbox1_input").val("");
        $("#inputbox2_input").val("");
        $("#selectbox_input").val("");
        $("#selectbox_label").show();
        $("#selectbox_select").removeClass("on");
        $("#checkbox_label_input").attr('checked', false);
        $("#button_submit").removeClass("on");
        checkClear = false;

        return true;
    }

    function reserve_tel_close(type=0){

        alt_modal.style.display = 'block';
        alt_complate.style.display = 'block';
        alt_fail.style.display = 'none';
        alt_check.style.display = 'none';
        alt_confirm.style.display = 'block';
        alt_title.innerText = "창 닫기";

        alt_msg[0].innerHTML = "<div>이 기능을 이용하려면 창을 닫아야 합니다!</div><div>창을 닫으시겠습니까?</div><div style='font-size: 14px;margin-top: 6px;'><span style='color:#777777;'>* 현재 작성된 내용은 삭제됩니다.</span></div>";

        switch(type){
            case 1:
                alt_msg[0].innerHTML = "<div>상담 모달창을 닫으시겠습니까?</div>";
                break;
        }


        alt_ok.onclick = function() {

            alt_modal.style.display = 'none';
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_check.style.display = 'block';
            alt_confirm.style.display = 'none';
            $('html, body').css({'overflow': '', 'height': ''});
            window.scrollTo(0,checkReserveTelScroll);

            modal_wrap.classList.remove('on');
            setTimeout(function() {
                reserve_tel_clear();
                modal_wrap.style.display = 'none';
                modal_obj.style.display = 'none';
            }, 300);
        };

        alt_cancel.onclick = function() {
            alt_modal.style.display = 'none';
            alt_complate.style.display = 'none';
            alt_fail.style.display = 'block';
            alt_check.style.display = 'block';
            alt_confirm.style.display = 'none';
        };

        return false;
    }
    function reserve_tel_open() {


        if( modal_wrap.style.display == 'block'){

            setTimeout(function() {
                modal_wrap.style.display = 'block';
                modal_obj.style.display = 'block';
            }, 300);

        }else{
            modal_wrap.style.display = 'block';
            modal_obj.style.display = 'block';
        }

        setTimeout(function() {
            modal_wrap.classList.add('on');
        }, 300);

        modal_close.onclick = function() {
            reserve_tel_close();
        };

        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                reserve_tel_close()
            }
        }

        // 기능추가: 스크롤 기능 막기
        checkReserveTelScroll = $(document).scrollTop();
        $('html, body').css({'overflow': 'hidden', 'height': '100%'});
        $('#reserve_tel').on('scroll touchmove mousewheel', function(event) {
            if (event.target == modal_wrap) {
                event.preventDefault();
                event.stopPropagation();
                return false;
            }else{
                return true;
            }
        });

    }
    function reserve_tel_check(){
        checkClear = false;

        if($("#inputbox1_input").val() !== ""
            && $("#inputbox2_p").text() == ""
            && $("#inputbox2_input").val() !== ""
            && $("#inputbox2_p").text() == ""
            && $("#selectbox_input").val() !== ""
            && $("#checkbox_label_input").is(":checked")
        ){
            checkClear = true;
        }

        if(checkClear){
            $("#reserve_tel_view_contents_detail_button").addClass("on");
            return checkClear;
        }

        $("#reserve_tel_view_contents_detail_button").removeClass("on");
        return checkClear;
    }
    function reserve_tel_select(){
        checkSelect = !checkSelect;

        if(checkSelect){
            $("#reserve_tel_view_contents_detail_selectbox").addClass("on");
            $("#selectbox_label").show();
            $("#selectbox_input").val("");
            return checkSelect;
        }

        $("#reserve_tel_view_contents_detail_selectbox").removeClass("on");

        if( $("#selectbox_input").val() !== ""){
            $("#selectbox_label").hide();
        }

        return checkSelect;
    }

    function reserve_tel_alert(message, type=0){
        alt_title.innerText = "전화 상담 문의";

        alt_check.onclick = function() {
            alt_modal.style.display = 'none';
            switch(type){
                case 1:
                    // 모달창 닫기
                    reserve_tel_close(1);
                case 2:
                    // 모바일데이터 클리어
                    m_reserve_tel_clear();
                    break;
            }
        };
        alt_msg[1].innerHTML = message;
        alt_modal.style.display = 'block';

        return true;
    }

    function reserve_tel_submit(user_name, user_phone_number, type, checkMobile=false){

        let changeType = 0;
        //type 수정
        switch(type){
            case "예약 문의":
                changeType = 1;
                break;
            case "수술 문의":
                changeType = 2;
                break;
            case "비용 문의":
                changeType = 3;
                break;
            case "진료 문의":
                changeType = 4;
                break;
        }


        if(user_name !== "" && user_phone_number !== "" && changeType >= 1){

            let target = {
                "userName": user_name,
                "userPhoneNumber": user_phone_number,
                "type": changeType
            };

            axios
                .post('<?=BACKEND_PAGE2?>/reservations/tel', target, {
                    headers: {
                        accept: 'application/json',
                    },
                })
                .then((res) => {
                    if(checkMobile){
                        reserve_tel_alert("상담 문의가 완료되었습니다!",2);
                        return true;
                    }
                    reserve_tel_alert("상담 문의가 완료되었습니다!",1);
                    return true;
                })
                .catch((err) => {
                    console.log(err);
                    return false;
                });

        }

        return false;

    }

    // 스크립트 적용
    $(document).ready(function(){

        // 1. 초기화
        reserve_tel_clear();

        // 2. 입력시 버튼 활성화 유무 확인
        $("#reserve_tel input").on('change',function(){

            reserve_tel_check();

        });

        // 2. 셀레드 박스 기능 사용{
        $("#reserve_tel_view_contents_detail_selectbox").on("click",function(){

            reserve_tel_select();
            reserve_tel_check();

        });
        $("#selectbox_input").on("focus",function(){

            reserve_tel_select();
            reserve_tel_check();

        });
        $(".selectbox_select_ul_value").on("click",function(){

            let tempString = $(this).children("p").text();
            $("#selectbox_input").val(tempString);
            reserve_tel_check();
        });

        // 3. 버튼 확인 체크
        $("#reserve_tel_view_contents_detail_button").on("click",function(){

            if($("#reserve_tel_view_contents_detail_button").hasClass('on')){

                let user_name = $("#inputbox1_input").val();
                let user_phone_number = $("#inputbox2_input").val();
                let type = $("#selectbox_input").val();

                reserve_tel_submit(user_name, user_phone_number, type);
                return true;

            }

            reserve_tel_alert("필요한 내용을 채워 주세요!");
            return false;

        });

    });
</script>