<?php
// 세션 배열 안전 처리
if (!isset($_SESSION) || !is_array($_SESSION)) {
    $_SESSION = array();
}

// 세션 키 기본값 세팅
$_SESSION['ss_id'] = isset($_SESSION['ss_id']) ? $_SESSION['ss_id'] : '';
$_SESSION['ss_seq'] = isset($_SESSION['ss_seq']) ? $_SESSION['ss_seq'] : '';
$_SESSION['user_type'] = isset($_SESSION['user_type']) ? $_SESSION['user_type'] : '';
$_SESSION['user_name'] = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';

$ss_id = $_SESSION['ss_id'];
$ss_seq = $_SESSION['ss_seq'];
$user_type = $_SESSION['user_type'];
$user_name = $_SESSION['user_name'];

$isAdmin = ($user_type == 'admin' || $user_type == 'manager');

// 모바일 체크
$mAgent = array("iPhone","iPod","Android","Blackberry",
    "Opera Mini", "Windows ce", "Nokia", "sony" );

$chkMobile = false;
$userAgent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

for($i=0; $i<sizeof($mAgent); $i++){
    if(stripos($userAgent, $mAgent[$i]) !== false){
        $chkMobile = true;
        break;
    }
}

// 하단 페이징 블록 갯수
$list_range = 8;
$page_range = 10;

if($chkMobile){
    $list_range = 4;
    $page_range = 5;
}

// 로그인 유무 확인
$session_check = empty($ss_id);

// $board_page 미정의 방지
$board_page = isset($board_page) ? $board_page : 1;

// 추가설정
include_once('modal_reserve.php');
include_once('modal_reserve_write.php');
include_once('modal_reserve_tel.php');
include_once('module_reserve.php');
?>

<link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
/>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/reserve.css"/>

<div id="chk_modal" class="chk_wrap" style="display:none;">
    <div class="chk_content">
        <span id="chk_close" class="chk_close">&times;</span>
        <div class="chk_title">비밀번호 확인</div>
        <div class="chk_input">
            <input type="text" id="uid_input">
            <input type="password" id="pw_password" name="pw" class="input_id"
                   placeholder="게시글 비밀번호를 입력해 주세요."
                   onkeyup="if(window.event.keyCode==13){pw_chk()}"/>
        </div>
        <button type="submit" id="chk_result" class="btn_normal" onclick="pw_chk()">확인</button>
    </div>
</div>

<div class="w_wrap counseling">
    <div id="reserve_search_list" class="content">
        <div id="counseling" class="modal_div">
            <label class="switch">
                <input type="checkbox" id="counsel_type_check" class="counsel_type_check" name="counsel_type_check">
                <label id="counsel_type_check1" for="counsel_type_check">의료진 상담</label>
                <label id="counsel_type_check2" for="counsel_type_check">전화 상담</label>
                <span class="slider round"></span>
            </label>

            <span class="close" onclick="goMobileClose()">&times;</span>

            <div class="switch_cover">
                <div class="switch_slide">
                    <div id="write" class="on">
                        <div class="modal_new_title_wrap">
                            <div class="modal_new_title">
                                <div class="ic_color6_1"></div>의료진 상담 문의
                            </div>
                            <span class="modal_new_content">
                                청맥 의료진 5인이 <span style="color:#F64F19">직접</span> 답변을 드립니다.<br>
                            </span>
                        </div>

                        <div class="counselprocess">
                            <div class="full">
                                <input type="text" id="counsel_text" class="counsel_text" name="post_title"
                                       autocomplete="off"
                                       placeholder="클릭시 직접 문의가능"
                                />

                                <div id="counsel_select" class="counsel_select select_wrap">
                                    <ul class="select_ul">
                                        <li>
                                            <div class="option type1 value1">
                                                <p>예약 문의</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="option type1 value2">
                                                <p>수술 문의</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="option type1 value3">
                                                <p>비용 문의</p>
                                            </div>
                                        </li>
                                        <!--
                                        <li>
                                            <div class="option type1 value4">
                                                <p>진료 문의</p>
                                            </div>
                                        </li>
                                        -->
                                    </ul>
                                </div>

                                <div class="select_arrow"></div>
                            </div>

                            <div class="full">
                                <label>
                                    <input type="radio" id="post_id1" class="counsel_radio" name="post_id"
                                           value="1"
                                           checked="checked">
                                    <div class="customRadio"></div>
                                    공개글
                                </label>

                                <label>
                                    <input type="radio" id="post_id2" class="counsel_radio" name="post_id"
                                           value="2">
                                    <div class="customRadio"></div>
                                    비공개글
                                </label>

                                <input type="password" id="counsel_passwd" class="counsel_passwd"
                                       name="post_passwd"
                                       placeholder="비번">
                            </div>

                            <div class="full">
                                <input type="text" class="counsel_input" name="post_username"
                                       placeholder="성함">
                                <input type="text" class="counsel_input" name="post_usertel"
                                       onkeyup="inputPhoneNumber(this)"
                                       placeholder="연락처">
                            </div>

                            <div class="full">
                                <textarea rows="3" id="counsel_content"
                                          class="counsel_content" name="post_content"
                                          placeholder="내용(첨부파일은 최대 3개까지 가능)"></textarea>
                            </div>

                            <a id="exception_telephone" href='tel:051-804-1119'>
                                <div class="full call">
                                    <h3>진료 예약은 유선으로 문의바랍니다.</h3>
                                    <span>
                                        <img src="https://cheongmac.blob.core.windows.net/btn/btn_telephone.svg" alt="btn_telephone">
                                    </span>
                                </div>
                            </a>

                            <div class="full">
                                <div class="m_filebox">
                                    <label for="m_process_input_file_multiple">파일찾기</label>
                                    <input id="m_process_input_file_multiple"
                                           type="file" data-type="file" name="m_reserve_files[]" value="" multiple="multiple"
                                    >
                                    <div id="m_filelist" class="m_filelist"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="tel">
                        <div class="modal_new_title_wrap">
                            <div class="modal_new_title">
                                <img class="ic_color8_1" src="https://cheongmac.blob.core.windows.net/common/ic_reserve_top8_1.png">전화 상담 문의
                            </div>
                            <span class="modal_new_content">
                                환자분의 연락 가능한 정보를 기재해주세요.<br>
                            </span>
                        </div>

                        <div class="counselprocess">
                            <div id="m_reserve_tel_view_contents_detail_selectbox" class="m_reserve_tel_view_contents_detail_selectbox">
                                <input type="text" id="m_selectbox_input"
                                       name="m_selectbox_input"
                                       readonly
                                />
                                <label id="m_selectbox_label" for="m_selectbox_input">상담 내용을 선택해 주세요.</label>
                                <div id="m_selectbox_select" class="m_selectbox_select">
                                    <ul class="m_selectbox_select_ul">
                                        <li>
                                            <div id="m_selectbox_select_ul_value1" class="m_selectbox_select_ul_value">
                                                <p>예약 문의</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div id="m_selectbox_select_ul_value2" class="m_selectbox_select_ul_value">
                                                <p>수술 문의</p>
                                            </div>
                                        </li>
                                        <li>
                                            <div id="m_selectbox_select_ul_value3" class="m_selectbox_select_ul_value">
                                                <p>비용 문의</p>
                                            </div>
                                        </li>
                                        <!--
                                        <li>
                                            <div id="m_selectbox_select_ul_value4" class="m_selectbox_select_ul_value">
                                                <p>진료 문의</p>
                                            </div>
                                        </li>
                                        -->
                                    </ul>
                                </div>
                                <div class="m_selectbox_arrow"></div>
                            </div>

                            <div id="m_reserve_tel_view_contents_detail_inputbox1" class="m_reserve_tel_view_contents_detail_inputbox">
                                <input type="text" id="m_inputbox1_input"
                                       name="m_inputbox1_input"
                                       onkeyup="checkInputName(this)" placeholder="이름">
                            </div>

                            <div id="m_reserve_tel_view_contents_detail_inputbox2" class="m_reserve_tel_view_contents_detail_inputbox">
                                <input type="text" id="m_inputbox2_input"
                                       name="m_inputbox2_input"
                                       onkeyup="checkInputPhone(this)" placeholder="전화번호">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <button class="counsel_save" onclick="goCounselSave(1)">
                상담하기
            </button>

            <p id="privacy_chk">
                <input type="checkbox" id="privacy_checkbox" name="privacy_chk">
                개인정보 수집 및 이용동의
                <a href="<?= URL_MENU_10 ?>/10.php" target="_blank">[보기]</a>
            </p>
        </div>

        <div id="counselingLine"></div>

        <div class="search_bar">
            <select id="ex_select" name="s_scroll">
                <option value="both" selected>통합</option>
                <option value="subject">제목</option>
                <option value="contents">내용</option>
                <option value="name">성함</option>
            </select>
            <span class="division_line"></span>
            <input type="text" id="br_search" name="s_key" value="" class="search_word"/>
            <button class="search_btn" onclick="reserveList(1)"></button>
        </div>

        <p id="counsel_tel_btn" class="counsel_btn type2" onclick="reserve_tel_open();">
            <a>
                전화 상담
            </a>
        </p>

        <p id="counsel_btn" class="counsel_btn" onclick="reserve_write_modal_open('reserve_write_view');">
            <a>
                의료진 상담
            </a>
        </p>

        <div class="search_check_result">
            총&nbsp;<strong id="row_num"></strong>개의 글이 검색되었습니다.
        </div>

        <ul class="div_th">
            <li class="cont">내용</li>
            <li class="answer">답변여부</li>
            <li class="writer">작성자</li>
            <li class="date">날짜</li>
            <li class="hit">조회수</li>
        </ul>

        <div id="reserve_list" class="section_list">
        </div>

        <p id="paging_list" class="paging">
        </p>
    </div>
</div>

<form name="form3" method="post">
    <input type="hidden" name="idx" value="">
    <input type="hidden" name="s_scroll" value="">
    <input type="hidden" name="s_key" value="">
    <input type="hidden" name="reserve_num" value="">
    <input type="hidden" name="page" value="<?= htmlspecialchars((string)$board_page, ENT_QUOTES, 'UTF-8') ?>">
</form>

<script>
    window.onload = function () {
        let s_scroll = '';

        if ( s_scroll == 'contents' ) {
            $("label[for='ex_select']").text("내용");
            $("#ex_select").val("contents").prop("selected", true);
        } else if ( s_scroll == 'subject' ) {
            $("label[for='ex_select']").text("제목");
            $("#ex_select").val("subject").prop("selected", true);
        } else if ( s_scroll == 'name' ) {
            $("label[for='ex_select']").text("성함");
            $("#ex_select").val("name").prop("selected", true);
        } else {
            $("label[for='ex_select']").text("통합");
            $("#ex_select").val("both").prop("selected", true);
        }
    }

    // 내부값 변동시 작동 확인
    $(document).ready(function (){

        // 전처리
        reserveList(1);

        // 검색 확인
        $('#br_search').on('keyup',function(key){
            if(key.keyCode==13) {
                $('.search_btn').trigger('click');
                $('.search_check_result').addClass('on');

                setTimeout(function() {
                    $('.search_check_result').removeClass('on');
                }, 500);
            }
        });

        $('.search_btn').on('click',function(){
            $('.search_check_result').addClass('on');
            setTimeout(function() {
                $('.search_check_result').removeClass('on');
            }, 500);
        });

        // 모바일 변화용
        // 1. resize 버그 방지를 위한 reload 처리
        $(window).on('resize',resize_reload);

        // 2. radio 값 변동 적용
        $('#counsel_passwd').hide();
        $('.counsel_radio').on('change',function(e){
            switch(e.target.value){
                case "1":
                    $('#counsel_passwd').val('');
                    $('#counsel_passwd').hide();
                    break;
                case "2":
                    $('#counsel_passwd').show();
                    break;
            }
        });

        // 3. customSelect script
        let checkFocus = false;

        $('#counsel_text').on('focus',function(){
            $('#counsel_select').addClass('on');
            checkFocus = true;
        });

        $('#counsel_text').on('blur',function(){
            $('#counsel_select').removeClass('on');
        });

        $(".select_ul li").click(function(){
            let currentele = $(this).children('div').children('p').text();

            $("#counsel_text").val(currentele.trim());

            $('#counsel_select').removeClass('on');

        });

        $('.select_arrow').on('click',function(e){

            if(checkFocus){

                checkFocus = false;

            }else{

                if($('#counsel_select').hasClass('on')){

                    $('#counsel_select').removeClass('on');

                }else{
                    $('#counsel_select').addClass('on');
                }
            }

        });
    });
</script>

<script>
    // 모바일 전화 상담 기능 켜기
    // 전역 관리
    let m_modal_wrap = document.getElementById('reserve_tel');
    let m_modal_obj = document.getElementById('reserve_tel_view');
    let m_checkClear = false;
    let m_checkSelect = false;
    let m_checkCounsel = false;

    // 펑션 관리
    function m_reserve_tel_clear(){

        $("#m_inputbox1_input").val("");
        $("#m_inputbox2_input").val("");
        $("#m_selectbox_input").val("");
        $("#m_selectbox_label").show();
        $("#m_selectbox_select").removeClass("on");
        $("#privacy_checkbox").attr('checked', false);
        m_checkClear = false;

        return true;
    }

    function m_reserve_tel_select(){
        m_checkSelect = !m_checkSelect;

        if(m_checkSelect){
            $("#m_reserve_tel_view_contents_detail_selectbox").addClass("on");
            $("#m_selectbox_label").show();
            $("#m_selectbox_input").val("");
            return m_checkSelect;
        }

        $("#m_reserve_tel_view_contents_detail_selectbox").removeClass("on");

        if( $("#m_selectbox_input").val() !== ""){
            $("#m_selectbox_label").hide();
        }

        return m_checkSelect;
    }

    // 스크립트 적용
    $(document).ready(function(){

        // 초기화
        m_reserve_tel_clear();

        // 1. 모바일 입력창 타입 변경
        $('.counsel_type_check').on('change',function(){
            m_checkCounsel = !m_checkCounsel;
            if(m_checkCounsel){
                $('#write').removeClass("on");
                $('#tel').addClass("on");
                $('.counsel_save').attr('onclick','goCounselSave(2)');
                return m_checkCounsel;
            }

            $('#write').addClass("on");
            $('#tel').removeClass("on");
            $('.counsel_save').attr('onclick','goCounselSave(1)');
            return m_checkCounsel;
        });

        // 2. 셀렉트 박스 기능 사용
        $("#m_reserve_tel_view_contents_detail_selectbox").on("click",function(){

            m_reserve_tel_select();

        });

        $("#m_selectbox_input").on("focus",function(){

            m_reserve_tel_select();

        });

        $(".m_selectbox_select_ul_value").on("click",function(){
            let m_tempString = $(this).children("p").text();
            $("#m_selectbox_input").val(m_tempString);
        });

    });
</script>

<script>
    function m_filelist_menu_alert(message){
        alt_title.innerText = "의료진 상담 문의";
        $('#m_process_input_file_multiple').val('');
        alt_check.onclick = function() {
            alt_modal.style.display = 'none';
        };
        alt_msg[1].innerHTML = message;
        alt_modal.style.display = 'block';
        return true;
    }

    function m_filelist_menu_render(){
        let files = document.getElementById('m_process_input_file_multiple').files;
        let renderHtml = "";
        $('#m_filelist').html(renderHtml);
        for(let i = 0; i < files.length; i++){
            let fileNameArr = files[i].name.split('.');
            if(fileNameArr.length > 2){
                for(let j = 1; j < fileNameArr.length - 1; j++ ){
                    fileNameArr[0] += fileNameArr[j];
                }
            }
            if(fileNameArr[0].length > 20){
                fileNameArr[0] = fileNameArr[0].substr(0,20) + '...';
            }
            renderHtml += '' +
                '<span class="m_filelist_menu">' +
                '<input type="text" class="m_filelist_menu_input" id="m_filelist_menu_input' + (i + 1) + '" readonly="readonly" value="'+ "[" + fileNameArr[fileNameArr.length - 1] + "] " +  fileNameArr[0] + '">' +
                '<span class="m_filelist_menu_span" id="m_filelist_menu_span' + (i + 1) + '">' + formatBytes(files[i].size) + '</span>' +
                '<button type="button" onclick="m_filelist_menu_delete('+ (i + 1) +');">삭제</button>' +
                '</span>';
        }
        $('#m_filelist').html(renderHtml);

    }

    function m_filelist_menu_delete(num){
        let files = document.getElementById('m_process_input_file_multiple').files;

        let dt = new DataTransfer()
        for (let i = 0; i < files.length; i++) {
            let file = files[i]
            if (num - 1 !== i){
                dt.items.add(file)
            }
        }

        document.getElementById('m_process_input_file_multiple').files = dt.files;

        m_filelist_menu_render();
    }

    function m_filelist_menu_insert(){
        let files = document.getElementById('m_process_input_file_multiple').files;

        // 파일첨부 금지
        if(files.length > 3){
            m_filelist_menu_alert('3개를 초과하는 파일을 첨부할 수 없습니다!');
            return false;
        }

        // 파일첨부 하기
        m_filelist_menu_render();

        return true;
    }

    $(document).ready(function(){
        $('#m_process_input_file_multiple').on('change',function(){
            m_filelist_menu_insert();
        });
    });
</script>