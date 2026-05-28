<?php
include_once('auto_footer.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/footer.css"/>
<div id="footer">
    <div class="footer_outer">
        <div class="footer_inner">
            <div class="item nav">
                <div class="menu">
                    <ul>
                        <li><a href="<?=URL_MENU_01?>/02.php"><?=$MENU_NAME_1_1?></a></li>
                        <li><a href="<?=URL_MENU_10?>/10.php"><?=$MENU_NAME_10_10?></a></li>
                        <li><a href="<?=URL_MENU_10?>/11.php"><?=$MENU_NAME_10_11?></a></li>
                        <li><a href="<?=URL_MENU_06?>/06.php"><?=$MENU_NAME_6_6?></a></li>
                    </ul>
                </div>
                <div class="sns">
                    <a target="_blank" href="https://talk.naver.com/W45L2X" class="talktalk"></a>
                    <a target="_blank" href="https://www.instagram.com/yeshazi_cheongmac" class="instagram"></a>
                    <a target="_blank" href="https://blog.naver.com/yeshazi" class="naver"></a>
                    <a target="_blank" href="https://www.youtube.com/channel/UCGNtVzTi0VM4T_fOrXstv8w" class="youtube"></a>
                </div>
            </div>
            <div class="item info">
                <span class="name"><span id="SetCompanyVO_company"></span></span>
                <ul class="content">
                    <div>
                        <li>대표자 : <span id="SetCompanyVO_president"></span></li>
                        <li>사업자등록번호 : <span id="SetCompanyVO_company_no"></span></li>
                    </div>
                    <div class="clear_both_m">
                        <li>주소 : <span id="SetCompanyVO_addr1"></span>&nbsp;<span id="SetCompanyVO_addr2"></span></li>
                    </div>
                    <div class="clear_both_m">
                        <li>TEL : <span id="SetCompanyVO_tel1"></span></li>
                        <li>FAX : <span id="SetCompanyVO_fax"></span></li>
                    </div>
                    <div class="copyright">
                        <p>Copyright <?= date("Y"); ?>. CHEONGMAC HOSPITAL. ALL RIGHTS RESERVED.</p>
                        <p style="color: #F47128;">(본 사이트에서 제공하는 모든 콘텐츠에 대한 권리는 청맥병원이 가지고 있습니다.) </p>
                    </div>
                </ul>
            </div>
        </div>
    </div>
</div>
