<div id="reserve_write_modal_wrap" class="reserve_write_modal">
    <div class="reserve_write_modal_inner">
        <span id="reserve_write_close" class="reserve_write_close"></span>
        <div id="reserve_write_view" class="reserve_write_modal_contents">
            <div id="modal_counseling" class="modal_div">
                <div class="modal_new_title_wrap">
                    <div class="modal_new_title"><div class="ic_color6_1">의료진 상담 문의</div></div>
                    <span class="modal_new_content">
                    청맥 의료진 5인이 직접 답변을 드립니다.<br>
                </span>
                </div>
                <div class="modal_content_wrap counselprocess">
                    <div class="full">
                        <div class="process_num">1</div>
                        <div class="process_content">
                            <span>간단한 정보를 기재해 주세요.</span>
                            <div class="content_miniwrap">
                                <div id="counselCheck1" class="counselCheck">
                                    <input type="text" id="counselPC_input1" class="counselPC_input" name="counselPC_username"
                                           onkeyup="checkInputName(this)" placeholder="">
                                    <label for="counselPC_input1">이름</label>
                                    <span></span>
                                    <p id="check_error1" class="check_error"></p>
                                </div>
                                <div id="counselCheck2" class="counselCheck">
                                    <input type="text" id="counselPC_input2" class="counselPC_input" name="counselPC_usertel"
                                           onkeyup="checkInputPhone(this)" placeholder="">
                                    <label for="counselPC_input2">전화번호</label>
                                    <span></span>
                                    <p id="check_error2" class="check_error"></p>
                                </div>
                                <label>
                                    <input type="radio" id="counselPC_id1" class="counselPC_radio" name="counselPC_id" value="1"
                                              checked="checked">
                                    <div class="customRadio">
                                    </div>
                                    공개글
                                </label>
                                <label>
                                    <input type="radio" id="counselPC_id2" class="counselPC_radio" name="counselPC_id" value="2">
                                    <div class="customRadio">
                                    </div>
                                    비공개글
                                </label>
                                <div id="counselCheck3" class="counselCheck">
                                    <input type="password" id="counselPC_passwd" class="counselPC_passwd" name="counselPC_passwd"
                                           onkeyup="checkInputPasswd(this)" placeholder="">
                                    <label for="counselPC_passwd">비밀번호</label>
                                    <span></span>
                                    <p id="check_error3" class="check_error"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="full">
                        <div class="process_num">2</div>
                        <div class="process_content">
                            <span>상담 내용을 완성해주세요.</span>
                            <div class="content_miniwrap">
                                <button class="mini_button">
                                    하지정맥류
                                </button>
                                <button class="mini_button">
                                    동맥경화
                                </button>
                                <button class="mini_button">
                                    투석혈관
                                </button>
                                <button class="mini_button">
                                    기타
                                </button>
                                <div id="counselCheck4" class="counselCheck">
                                    <input type="text" id="counselPC_text" class="counselPC_text" name="counselPC_title"
                                           onkeyup="checkInputTitle(this)" placeholder=""
                                    />
                                    <label for="counselPC_text">상담 내용을 선택해 주세요.</label>
                                    <div id="counselPC_select" class="counselPC_select select_wrap">
                                        <ul class="select_ul">
                                            <li>
                                                <div class="option type1 value1">
                                                    <div class="icon"></div>
                                                    <p>예약 문의</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="option type1 value2">
                                                    <div class="icon"></div>
                                                    <p>수술 문의</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="option type1 value3">
                                                    <div class="icon"></div>
                                                    <p>비용 문의</p>
                                                </div>
                                            </li>
                                            <!--
                                            <li>
                                                <div class="option type1 value4">
                                                    <div class="icon"></div>
                                                    <p>진료 문의</p>
                                                </div>
                                            </li>
                                            -->
                                        </ul>
                                    </div>
                                    <div class="select_arrow"></div>
                                    <span></span>
                                    <p id="check_error4" class="check_error"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="full">
                        <div class="process_num">3</div>
                        <div class="process_content">
                            <span>내용을 작성해주세요.</span>
                            <span style="font-size: 16px; color:#F47128">(첨부파일은 최대 3개)</span>
                            <div class="content_miniwrap">
                                <textarea rows="3" id="counselPC_content"
                                          class="counselPC_content" name="counselPC_content" placeholder="진료 예약은 유선으로 문의바랍니다.&#13;&#10;tel) 051-804-1119"></textarea>
                            </div>
                            <div class="filebox">
                                <label for="process_input_file_multiple">파일첨부</label>
                                <input id="process_input_file_multiple"
                                       type="file" data-type="file" name="reserve_files[]" value="" multiple="multiple"
                                >
                                <div id="filelist" class="filelist"></div>
                            </div>
                        </div>
                    </div>
                    <div class="full">
                        <div class="process_num">4</div>
                        <div class="process_content">
                            <span>개인정보 수집 및 이용동의</span>
                            <a href="<?= URL_MENU_10 ?>/10.php" target="_blank">[보기]</a>
                            <label>
                                <input type="checkbox" id="privacyPC_checkbox" name="privacy_chk">
                                <div class="customCheckBox"></div>
                            </label>
                            <div class="content_miniwrap">
                            </div>
                        </div>
                    </div>
                    <div class="full">
                        <button type="button" class="counselPC_save" onclick="goCounselPCSave(1)">
                            상담하기
                        </button>
                        <button class="counselPC_clear" onclick="goCounselPCClear()">
                            다시 하기
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        // 1. resize
        let maskWidth  = window.document.body.clientWidth;

        $(window).on('resize', function() {
            maskWidth = window.document.body.clientWidth;

            if(maskWidth > 1140){
                $(".modal").addClass("counselPC");
            }else{
                $(".modal").removeClass("counselPC");
            }
        });

        // 2. progress init
        $(".counselprocess > .full:nth-child(1)").addClass('active');
        $("#counselCheck3").hide();
        $(".counselPC_save").removeClass('allClear');

        // 3. progress 1
        $(".counselCheck input[type='text'], .counselCheck input[type='password']").on('focus',function(){
            $(this).siblings('label').addClass('motion');

            if($('#counselPC_text').val() == ''){
                $('#counselPC_select').removeClass('clear');
                $('#counselPC_select').removeClass('error');
            }

            if($(this).siblings('p').text() != ''){
                $(this).siblings('span').removeClass('clear');
                $(this).removeClass('clear');
                $(this).siblings('span').addClass('error');
                $(this).addClass('error');
                if($('#counselPC_select').length){
                    $('#counselPC_select').addClass('error');
                }
            }else{
                $(this).siblings('span').removeClass('error');
                $(this).removeClass('error');
                $(this).siblings('span').addClass('clear');
                $(this).addClass('clear');
                if($('#counselPC_select').length){
                    $('#counselPC_select').addClass('clear');
                }
            }

        });

        $(".counselCheck input[type='text'], .counselCheck input[type='password']").on('keyup',function(){

            if($(this).siblings('p').text() != ''){
                $(this).siblings('span').removeClass('clear');
                $(this).removeClass('clear');
                $(this).siblings('span').addClass('error');
                $(this).addClass('error');
                if($('#counselPC_select').length){
                    $('#counselPC_select').removeClass('clear');
                    $('#counselPC_select').addClass('error');
                }
            }else{
                $(this).siblings('span').removeClass('error');
                $(this).removeClass('error');
                $(this).siblings('span').addClass('clear');
                $(this).addClass('clear');
                if($('#counselPC_select').length){
                    $('#counselPC_select').addClass('clear');
                }
            }
        });
        $(".counselCheck input[type='text'], .counselCheck input[type='password']").on('blur',function(){
            if($('#counselPC_text').val() == ''){
                $('#counselPC_select').addClass('clear');
                $('#counselPC_select').removeClass('error');
            }
            $(this).siblings('span').removeClass('error');
            $(this).siblings('span').removeClass('clear');
            $(this).removeClass('error');
            $(this).removeClass('clear');

            if($(this).val() == 0){
                $(this).siblings('label').removeClass('motion');
            }else{
                if($(this).siblings('p').text() != ''){
                    $(this).siblings('span').addClass('error');
                    $(this).addClass('error');
                    if($(this).siblings('select').length){
                        $('#counselPC_select').addClass('clear');
                    }
                }else{
                    $(this).siblings('span').addClass('clear');
                    $(this).addClass('clear');
                    if($(this).siblings('select').length){
                        $('#counselPC_select').addClass('clear');
                    }
                }
            }

        });

        $('.counselCheck span').on('click',function(){
            $(this).siblings('label').removeClass('motion');
            $(this).siblings('input').val('');
            $(this).siblings('input').removeClass('clear');
            $(this).siblings('input').removeClass('error');
            $(this).removeClass('clear');
            $(this).removeClass('error');
            $(this).siblings('p').html('');

            if($(this).siblings('input').attr('id') == 'counselPC_text'){
                $('#counselCheck4').children('label').removeClass('motion');
                $('#counselPC_select').removeClass('clear');
                $('#counselPC_select').removeClass('error');
                $('#counselPC_text').siblings('input').removeClass('clear');
                $('#counselPC_text').siblings('input').removeClass('error');
                $('#counselPC_text').siblings('span').removeClass('error');
                $('#counselPC_text').siblings('span').removeClass('clear');
                $('#counselPC_text').removeClass('error');
                $('#counselPC_text').removeClass('clear');
                $('#counselPC_text').val('');
                checkOpenlevel();
            }
        });

        $('.counselPC_radio').on('click',function(){

            if($(this).val() == 2){
                $("#counselCheck3").show();
            }else{
                $("#counselPC_passwd").val('');
                $("#check_error3").text('');
                $("#counselCheck3").hide();
            }
        });

        $('input, textarea').on('keyup change',function () {

            checkOpenlevel();

        });


        // 3. progress 2
        let checkNum = 1;
        $('.mini_button').on('click',function(){

            // 클래스 추가
            if(!$(this).hasClass('selection')){
                $('.mini_button').removeClass('selection');
                $(this).addClass('selection');

                // 상담 대분류를 바꾸면 기존 선택값 초기화
                $('#counselPC_text').val('');
                $('#counselPC_text').removeClass('clear error');
                $('#counselPC_text').siblings('span').removeClass('clear error');
                $('#counselPC_select').removeClass('clear error');
                $('#counselCheck4').children('label').removeClass('motion');

            }else{
                $(this).removeClass('selection');
            }

            // 액션전 스크립팅 처리
            let pInsert = "";


            switch($('.mini_button.selection').text().trim()){
                case '하지정맥류':
                    checkNum = 2;
                    break;
                case '동맥경화':
                    checkNum = 3;
                    break;
                case '투석혈관':
                    checkNum = 4;
                    break;
                case '기타':
                    checkNum = 5;
                    break;
                default:
                    checkNum = 1;
                    break;
            };

            $(".select_ul li > div").removeClass('type1');
            $(".select_ul li > div").removeClass('type2');
            $(".select_ul li > div").removeClass('type3');
            $(".select_ul li > div").removeClass('type4');
            $(".select_ul li > div").removeClass('type5');

            $(".select_ul li > div").addClass('type' + checkNum);

            if(checkNum == 1){

                $(".select_ul li > div").eq(0).children('p').text('예약 문의');
                $(".select_ul li > div").eq(1).children('p').text('수술 문의');
                $(".select_ul li > div").eq(2).children('p').text('비용 문의');

            }else{

                let selectedText = $('.mini_button.selection').text().trim();

                $(".select_ul li > div").eq(0).children('p').text(selectedText + ' 진료 문의');
                $(".select_ul li > div").eq(1).children('p').text(selectedText + ' 수술 문의');
                $(".select_ul li > div").eq(2).children('p').text(selectedText + ' 증상 문의');

            }

            // 클래스 추가시 액션
            if(!$(this).hasClass('selection')){

                if($('#counselPC_text').val() == ''){
                    $('#counselCheck4').children('label').removeClass('motion');
                    $('#counselPC_text').removeClass('clear');
                    $('#counselPC_text').siblings('span').removeClass('clear');
                }

                if(checkNum !== 5) {
                    $('#counselPC_select').removeClass('on');
                }

            }else{
                $('#counselCheck4').children('label').addClass('motion');
                $('#counselPC_text').addClass('clear');
                $('#counselPC_text').siblings('span').addClass('clear');
                if(checkNum !== 5){
                    $('#counselPC_select').addClass('on');
                    $('#counselPC_select').focus();
                }else{
                    $('#counselPC_text').focus();
                }

            }

            checkOpenlevel();

        });

        let checkFocus = false;

        $('#counselPC_text').on('focus',function(){
            if(checkNum !== 5){
                $('#counselPC_select').addClass('on');
                checkFocus = true;
            }
            checkOpenlevel();
        });

        $('#counselPC_text').on('blur',function(){
            if(checkNum !== 5) {
                checkOpenlevel();

                if($('#counselPC_text').val().trim() !== ''){
                    $('#counselCheck4').children('label').addClass('motion');
                    $('#counselPC_text').addClass('clear');
                    $('#counselPC_text').siblings('span').addClass('clear');
                    $('#counselPC_select').addClass('clear');
                }else{
                    $('#counselCheck4').children('label').removeClass('motion');
                    $('#counselPC_text').removeClass('clear');
                    $('#counselPC_text').siblings('span').removeClass('clear');
                    $('#counselPC_select').removeClass('clear');
                }

                $('#counselPC_select').removeClass('on');
            }
        });

        // 4. customSelect script
        $(".select_ul li").on('mousedown', function(e){
            e.preventDefault();

            let currentele = $(this).children('div').children('p').text();
            let currentText = currentele.trim();

            $("#counselPC_text").val(currentText);

            // 선택 후 label이 다시 내려오지 않도록 상태 고정
            $('#counselCheck4').children('label').addClass('motion');
            $('#counselPC_text').addClass('clear');
            $('#counselPC_text').removeClass('error');
            $('#counselPC_text').siblings('span').addClass('clear');
            $('#counselPC_text').siblings('span').removeClass('error');
            $('#counselPC_select').addClass('clear');
            $('#counselPC_select').removeClass('error');
            $('#counselPC_select').removeClass('on');

            checkOpenlevel();
        });

        $('.select_arrow').on('click',function(e){

            if(checkFocus){

                checkFocus = false;

            }else{
                $('#counselPC_text').siblings('span').removeClass('error');
                $('#counselPC_text').removeClass('error');

                if($('#counselPC_select').hasClass('on')){

                    $('#counselPC_select').removeClass('on');
                    if($('#counselPC_text').val() == '') {
                        $('#counselPC_text').siblings('label').removeClass('motion');
                        $('#counselPC_text').siblings('span').removeClass('clear');
                        $('#counselPC_text').removeClass('clear');
                        $('#counselPC_select').removeClass('clear');
                    }

                }else{
                    $('#counselPC_select').addClass('on');
                    $('#counselPC_text').siblings('label').addClass('motion');
                    $('#counselPC_text').siblings('span').addClass('clear');
                    $('#counselPC_text').addClass('clear');
                    $('#counselPC_select').addClass('clear');
                }
            }

        });

    });
</script>
<script>
    function filelist_menu_alert(message){
        alt_title.innerText = "의료진 상담 문의";
        $('#process_input_file_multiple').val('');
        alt_check.onclick = function() {
            alt_modal.style.display = 'none';
        };
        alt_msg[1].innerHTML = message;
        alt_modal.style.display = 'block';
        return true;
    }

    function filelist_menu_render(){
        let files = document.getElementById('process_input_file_multiple').files;
        let renderHtml = "";
        $('#filelist').html(renderHtml);
        for(i = 0; i < files.length; i++){
            renderHtml += '' +
                '<span class="filelist_menu">' +
                '<input type="text" class="filelist_menu_input" id="filelist_menu_input' + (i + 1) + '" readonly="readonly" value="'+ files[i].name + '">' +
                '<button type="button" onclick="filelist_menu_delete('+ (i + 1) +');">삭제</button>' +
                '</span>';
        }
        switch(files.length){
            case 1:
                $('#reserve_write_modal_wrap textarea').css('height','calc(100% - 28px * 1)');
                break;
            case 2:
                $('#reserve_write_modal_wrap textarea').css('height','calc(100% - 28px * 2)');
                break;
            case 3:
                $('#reserve_write_modal_wrap textarea').css('height','calc(100% - 28px * 3)');
                break;
            default:
                $('#reserve_write_modal_wrap textarea').css('height','');

        }
        $('#filelist').html(renderHtml);

    }

    function filelist_menu_delete(num){
        let files = document.getElementById('process_input_file_multiple').files;

        var dt = new DataTransfer()
        for (let i = 0; i < files.length; i++) {
            let file = files[i]
            if (num - 1 !== i){
                dt.items.add(file)
            }
        }

        document.getElementById('process_input_file_multiple').files = dt.files;

        filelist_menu_render();
    }
    function filelist_menu_alert(message){
        alt_title.innerText = "의료진 상담 문의";
        $('#process_input_file_multiple').val('');
        alt_check.onclick = function() {
            alt_modal.style.display = 'none';
        };
        alt_msg[1].innerHTML = message;
        alt_modal.style.display = 'block';
        return true;
    }

    function filelist_menu_render(){
        let files = document.getElementById('process_input_file_multiple').files;
        let renderHtml = "";
        $('#filelist').html(renderHtml);
        for(i = 0; i < files.length; i++){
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
                '<span class="filelist_menu">' +
                '<input type="text" class="filelist_menu_input" id="filelist_menu_input' + (i + 1) + '" readonly="readonly" value="'+ "[" + fileNameArr[fileNameArr.length - 1] + "] " +  fileNameArr[0] + '">' +
                '<span class="filelist_menu_span" id="filelist_menu_span' + (i + 1) + '">' + formatBytes(files[i].size) + '</span>' +
                '<button type="button" onclick="filelist_menu_delete('+ (i + 1) +');"></button>' +
                '</span>';
        }
        $('#filelist').html(renderHtml);

    }

    function filelist_menu_delete(num){
        let files = document.getElementById('process_input_file_multiple').files;

        let dt = new DataTransfer()
        for (let i = 0; i < files.length; i++) {
            let file = files[i]
            if (num - 1 !== i){
                dt.items.add(file)
            }
        }

        document.getElementById('process_input_file_multiple').files = dt.files;

        filelist_menu_render();
    }

    function filelist_menu_insert(){
        let files = document.getElementById('process_input_file_multiple').files;

        // 파일첨부 금지
        if(files.length > 3){
            filelist_menu_alert('3개를 초과하는 파일을 첨부할 수 없습니다!');
            return false;
        }

        // 파일첨부 하기
        filelist_menu_render();

        return true;
    }

    $(document).ready(function(){
        $('#process_input_file_multiple').on('change',function(e){
            filelist_menu_insert();
        });
    });
    function filelist_menu_insert(){
        let files = document.getElementById('process_input_file_multiple').files;

        // 파일첨부 금지
        if(files.length > 3){
            filelist_menu_alert('3개를 초과하는 파일을 첨부할 수 없습니다!');
            return false;
        }

        // 파일첨부 하기
        filelist_menu_render();

        return true;
    }

    $(document).ready(function(){
        $('#process_input_file_multiple').on('change',function(){
            filelist_menu_insert();
        });
    });
</script>
