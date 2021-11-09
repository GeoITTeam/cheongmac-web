<div id="chk_modal1" class="chk_wrap" style="display: none;">
    <div class="chk_content">
        <span id="chk1_close" class="chk_close" >x</span>
        <div id="modal_title_top" class="chk_title" ></div>
        <div class="chk_input">
            <p id="modal_content" class="notice"></p>
        </div>
        <button type="submit" class="btn_normal" onclick="answer_save()" id="answer_button">답변 저장</button>
        <button type="submit" class="btn_normal" onclick="board_delete()" id="board_delete">상담 삭제</button>
        <button type="submit" class="btn_normal" onclick="answer_delete()" id="answer_delete">답변 삭제</button>
        <button type="submit" class="btn_normal gray" onclick="" id="close_button">닫기</button>
    </div>
</div>
<div id="reserve_modal_wrap" class="reserve_modal">
    <div class="reserve_modal_inner">
        <span id="reserve_close" class="reserve_close"></span>
        <div id="reserve_view" class="reserve_modal_contents">
        </div>
    </div>
</div>
<script>
    let modal = document.getElementById('chk_modal1');
    let span = document.getElementById("chk1_close");

    span.onclick = function() {
        modal.style.display = "none";
    };
</script>