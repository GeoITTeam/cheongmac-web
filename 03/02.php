<?php
    include_once('../head.php');
?>

<style>
    @import url('https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css');

    /* reset */
    h1, h2, h3, h4, p, b { line-height: 1; }
    b { font-weight: 700; }
    img { width: 100%; }
    button { background: unset; outline: unset; }
    .underline { text-decoration: underline; }

    /* fieldIndex */
    .fieldIndex { position: relative; z-index: 1; }
    .fieldIndex .outer { position: fixed; top: 14vh; padding: 20px 12px; background: rgba(255, 255, 255, 0.9); border-radius: 16px; box-shadow: 4px 4px 4px rgba(0, 0, 0, 0.12); left: -2rem; transform: translateX(-1%); }
    .fieldIndex #inner { margin-left: 3rem; border-left: 2px solid #e05d19; padding: 0.25rem 0.8rem; display: flex; flex-direction: column; gap: 6px; }
    .fieldIndex #inner.fixed { position: fixed; top: 112px; }
    .fieldIndex .item { display: block; color: #333333; font-size: 0.925rem; transition: all 0.125s ease 0s; }
    .fieldIndex .item:hover, .fieldIndex .item.active { color: #000000; font-size: 1.04rem; font-weight: bold; }

    /* global */
    .medicalField { margin-top: 74px; width: 100%; font-family: Pretendard, -apple-system, BlinkMacSystemFont, system-ui, Roboto, 'Helvetica Neue', 'Segoe UI', 'Apple SD Gothic Neo', 'Noto Sans KR', 'Malgun Gothic', sans-serif; }
    .medicalField section { position: relative; padding: 12vh 0; min-height: 72vh; display: flex; align-items: center; flex-direction: column; justify-content: center; }
    .medicalField section .bg { position: absolute; left: 0; top: 0; right: 0; bottom: 0; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; background-position: 100% 100%; }
    .medicalField section .title { position: relative; padding: 6px 0; width: 100%; display: flex; }
    .medicalField section .title h1 { position: relative; margin-bottom: 80px; padding-left: 17%; padding-bottom: 6px; border-bottom: 1px solid #333333; font-size: 48px; color: #000000; }
    .medicalField section .title h1:after { content: ''; position: absolute; bottom: -5px; right: 0; width: 72px; height: 5px; background-color: #333333; }
    .medicalField section .content { max-width: 1280px; width: 100%; min-height: 320px; background-color: #FFFFFF; box-shadow: 0 0 30px rgba(0, 0, 0, 0.12); border-radius: 12px; padding: 52px 32px; }
    .medicalField section .content .desc { margin-bottom: 32px; text-align: center; font-size: 20px; letter-spacing: -0.02em; line-height: 1.5; }
    .medicalField section .content .desc b { margin-right: 2px; font-size: 22px; }
    .medicalField section .imgContent { position: relative; max-width: 1280px; box-shadow: 0 0 30px rgba(0, 0, 0, 0.12); border-radius: 12px; }

    /* section 1 */
    .medicalField #section1 .bg { background-image: url('../images/03/03_section1_bg.png'); }
    .medicalField #section1 .introduce { position: relative; padding-left: 17%; width: 100%; }
    .medicalField #section1 .introduce h1 { margin-bottom: 24px; font-size: 58px; letter-spacing: -0.02em; line-height: 1.14; color: #000000; }
    .medicalField #section1 .introduce h2 { margin-bottom: 24px; font-size: 58px; letter-spacing: -0.02em; line-height: 1.14; color: #000000; }
    .medicalField #section1 .introduce p { font-size: 23px; letter-spacing: -0.012em; line-height: 1.28; }
    .medicalField #section1 .introduce p b { font-weight: 600; color: #111111; }

    /* section 2 */
    .medicalField #section2 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/fe6e196897c42.png'); }
    .medicalField #section2 .content .preview { display: flex; }
    .medicalField #section2 .content .preview img { width: 50%; }

    /* section 3 */
    .medicalField #section3 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/c8029b0fff3ff.png'); }
    .medicalField #section3 .cause { margin-top: 72px; display: flex; }
    .medicalField #section3 .cause .item { position: relative; flex: 1; display: flex; flex-direction: column; align-items: center; transition: all .3s; }
    .medicalField #section3 .cause .item:after { content: ''; position: absolute; top: 0; right: 0; width: 1px; height: 100%; background-color: #eeeeee; }
    .medicalField #section3 .cause .item:last-child:after { content: unset; }
    .medicalField #section3 .cause .item img { width: 72%; aspect-ratio: 1/1; border-radius: 50%; border: 1px solid #ebebeb; }
    .medicalField #section3 .cause .item h1 { margin-top: 16px; font-size: 20px; font-weight: bold; }
    .medicalField #section3 .cause .item p { margin-top: 12px; line-break: anywhere; padding: 0 24px; text-align: center; line-height: 1.3; font-size: 16px; color: #333333; }

    /* section 4 */
    .medicalField #section4 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/3a7d7bd64e108.png'); }
    .medicalField #section4 #noticeBox { text-align: center; padding: 22px; font-size: 21px; background-color: #f7f7f7; letter-spacing: -0.02em; border-radius: 120px; line-height: 1.3; }
    .medicalField #section4 #noticeBox a { color: #e17846; font-weight: 700; margin-right: 1px; }
    .medicalField #section4 #noticeBox .sub { color: #333333; font-size: 19px; }
    .medicalField #section4 .symptomBox { margin-top: 32px; display: grid; grid-template-columns: repeat(3, 1fr); justify-items: stretch; gap: 12px; }
    .medicalField #section4 .symptomBox .question { padding: 20px; border: 1px solid #ebebeb; border-radius: 12px; }
    .medicalField #section4 .symptomBox .question span { margin-bottom: 8px; display: inline-block; width: 20px; height: 20px; background: url("../images/03/03_section4_icon1.svg") no-repeat center center/cover; }
    .medicalField #section4 .symptomBox .question p { text-align: center; font-size: 16px; line-height: 1.3; color: #333333; }
    .medicalField #section4 .symptomBox .question.on { border: 1px solid #000000; background-color: #f7f7f7; }
    .medicalField #section4 .symptomBox .question.on p { font-weight: 900; }
    .medicalField #section4 .symptomBox .question.on span { background: url("../images/03/03_section4_icon2.svg") no-repeat center center/cover; }

    /* section 5 */
    .medicalField #section5 { padding: 0; min-height: unset; }
    .medicalField #section5 .partition { position: relative; padding: 12vh 0; width: 100%; display: flex; align-items: center; flex-direction: column; justify-content: center; }
    .medicalField #section5 .part1 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/c8029b0fff3ff.png'); }
    .medicalField #section5 .part2 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/fe6e196897c42.png'); }
    .medicalField #section5 .part3 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/c8029b0fff3ff.png'); }
    .medicalField #section5 .part4 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/fe6e196897c42.png'); }

    /* section 6 */
    .medicalField #section6 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/c8029b0fff3ff.png'); }


    @media screen and (max-width: 1920px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.86) translateX(-6%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 72px; font-size: 45px; }
        .medicalField section .content .desc { font-size: 19px; }
        .medicalField section .content .desc b { font-size: 21px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 54px; }
        .medicalField #section1 .introduce p { font-size: 21px; }

        /* section 3 */
        .medicalField #section3 .cause .item h1 { font-size: 19px; }
        .medicalField #section3 .cause .item p { font-size: 14px; }
    }

    @media screen and (max-width: 1600px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.76) translateX(-14%); padding: 16px 8px; }

        /* global */
        .medicalField section .title h1 { margin-bottom: 62px; font-size: 38px; }
        .medicalField section .content { max-width: 1160px; }
        .medicalField section .content .desc { font-size: 17px; }
        .medicalField section .content .desc b { font-size: 19px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 44px; }
        .medicalField #section1 .introduce p { font-size: 19px; }

        /* section 3 */
        .medicalField #section3 .cause .item h1 { font-size: 16px; }
        .medicalField #section3 .cause .item p { margin-top: 10px; font-size: 13px; }
    }

    @media screen and (max-width: 1440px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.66) translateX(-22%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 52px; font-size: 35px; }
        .medicalField section .content { padding: 46px 32px; max-width: 1000px; }
        .medicalField section .content .desc { font-size: 16px; }
        .medicalField section .content .desc b { font-size: 18px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 40px; }
        .medicalField #section1 .introduce p { font-size: 17px; }

        /* section 3 */
        .medicalField #section3 .cause .item h1 { font-size: 15px; }
    }

    @media screen and (max-width: 1280px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.56) translateX(-33%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 44px; font-size: 32px; }
        .medicalField section .content { max-width: 820px; }
        .medicalField section .content .desc { font-size: 15px; }
        .medicalField section .content .desc b { font-size: 17px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 36px; }
        .medicalField #section1 .introduce p { font-size: 15px; }

        /* section 3 */
        .medicalField #section3 .cause .item p { padding: 0 18px; font-size: 12px; }
    }

    @media screen and (max-width: 1140px) {
        .fieldIndex { display: none; }
    }
</style>


<div class="fieldIndex"><div class="outer"><div id="inner"></div></div></div>

<div class="medicalField">
    <!-- section 1 -->
    <section id="section1" class="indexTarget" data-indexname="청맥병원은 하지정맥류를 진료합니다.">
        <div class="bg"></div>
        <div class="introduce">
            <h1>
                청맥병원은
                <br />
                <b>하지정맥류 중점 병원</b>입니다.
            </h1>
            <p>
                <b>6인</b>의 전문의, <b>총 155년</b>의 경험을 기반으로
                <br />
                <b>혈관의, 혈관에 의한, 혈관만을 위한 진료를 약속</b>합니다.
            </p>
        </div>
    </section>

    <!-- section 2 -->
    <section id="section2" class="indexTarget" data-indexname="하지정맥류란 무엇일까요?">
        <div class="bg"></div>
        <div class="title">
            <h1><b>하지정맥류란 무엇</b>일까요?</h1>
        </div>
        <div class="content">
            <p class="desc">
                <b>정맥</b>의 <span class="underline">혈류 흐름은 다리에서 심장</span> 쪽으로 올라갑니다.
                <br />
                이때 중력의 영향을 받아 <b>혈액이 역류</b>하려고 하는데 이를 <b>막아주는 것이 바로 '판막'</b>입니다.
                <br /><br />
                하지만 여러 이유로 <span class="underline">정맥에 압력이 가해지고 혈관벽이 약해지면</span> <b>판막 역시 손상</b>될 수 있습니다.
                <br />
                <b>판막이 손상돼</b> 제 기능을 하지 못하면 <b>혈액 역류를 막지 못해 혈관 내 혈액이 정체</b>하게 됩니다.
                <br />
                판막의 이상으로 정맥 내부에 혈액이 고이면 <b>다리 무거움, 피로함, 저림, 통증, 부종 등</b> 여러 증상이 발생하게 됩니다.
                <br /><br />
                이 증상을 <b>하지정맥류</b>라고 합니다.
            </p>
            <img src="../images/03/03_section2_img0.png" />
            <!--
            <div class="preview">
                <img src="../images/03/03_section2_img1.png" />
                <img src="../images/03/03_section2_img2.png" />
            </div>
            -->
        </div>
    </section>

    <!-- section 3 -->
    <section id="section3" class="indexTarget" data-indexname="하지정맥류의 원인은 무엇일까요?">
        <div class="bg"></div>
        <div class="title">
            <h1><b>원인은 무엇</b>일까요?</h1>
        </div>
        <div class="content">
            <p class="desc">
                하지정맥류를 유발하는 <b>원인은 다양</b>합니다.
                <br />
                가족력과 같이 <b>선천적인 영향도 있지만 후천적인 이유로 발생</b>하는 경우도 많습니다.
                <br /><br />
                그중에서도 하지정맥류 발병에 큰 영향을 미치는 <span class="underline">대표적인 원인</span>은 다음과 같습니다.
            </p>
            <div class="cause">
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?family" />
                    <h1>가족력</h1>
                    <p>
                        하지정맥류 환자 중 80~90%에서 가족력을 발견할 수 있을 정도로 '가족력'이 매우 강한 질환이기 때문에 주의해야 합니다.
                    </p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?senior" />
                    <h1>노화</h1>
                    <p>
                        나이가 들면 혈관의 탄력성이 떨어질 수 있습니다. 판막 역시 약해질 수 있는데 이로 인해 하지정맥류의 발생 확률 역시 높아집니다.
                    </p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?pregnancy" />
                    <h1>임신</h1>
                    <p>
                        임신 중에는 호르몬 변화와 혈액량이 증가하여 혈관이 확장됩니다. 또 자궁이 커지면서 복압이 높아지면 혈액순환을 방해할 수 있습니다.
                    </p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?obesity" />
                    <h1>비만</h1>
                    <p>
                        비만이 되면 하체에 가해지는 하중이 커져 다리 혈액순환을 방해하게 됩니다. 이로 인해 정맥의 부담이 커지면서 판막이 망가지기 쉽습니다.
                    </p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?exercise" />
                    <h1>생활습관</h1>
                    <p>
                        오래 서 있거나 앉아있는 직업군, 다리를 꼬는 등 다리 압력을 가하는 자세, 스키니진이나 레깅스 장시간 착용 등은 다리에 좋지 않은 영향을 줍니다.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- section 4 -->
    <section id="section4" class="indexTarget" data-indexname="나에게도 증상이 나타나고 있을까요?">
        <div class="bg"></div>
        <div class="title">
            <h1>과연 <b>나에게도 하지정맥류</b> 증상이?</h1>
        </div>
        <div class="content">
            <p id="noticeBox">
                나에게 해당되는 증상을 선택해 보세요!
            </p>
            <div class="symptomBox">
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>가족 중에 하지정맥류 치료 경험자가 있다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>다리에 혈관이 꾸불꾸불하게 불거져 올라왔다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>다리에 푸르거나 붉은 핏줄이 선명하게 보인다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>다리에 피부병이 생기고 잘 낫지 않는다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>10분만 서있거나 걸어도 다리가 무겁고 피곤하다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>다리에 쥐가 잘 난다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>다리가 잘 붓는다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>발바닥이 저리고 통증이 있다.</p>
                </button>
                <button class="question" onclick="questionSelect(this)">
                    <span></span>
                    <p>종아리가 당기면서 통증이 있다.</p>
                </button>
            </div>
        </div>
    </section>

    <!-- section 5 -->
    <section id="section5" class="indexTarget" data-indexname="안심하세요, 청맥병원이 있습니다.">
        <div class="partition part1">
            <div class="bg"></div>
            <div class="title">
                <h1>청맥병원은 <b>이렇게 진료</b>합니다.</h1>
            </div>
            <img class="imgContent" src="../images/03/03_section5_img1.png" />
        </div>
        <div class="partition part2">
            <div class="bg"></div>
            <div class="title">
                <h1><b>청맥병원만의 치료법을</b> 소개합니다.</h1>
            </div>
            <img class="imgContent" src="../images/03/03_section5_img2.png" />
        </div>
        <div class="partition part3">
            <div class="bg"></div>
            <div class="title">
                <h1>청맥병원은 <b>무엇이 다를</b>까요?</h1>
            </div>
            <div class="content">
                <p>
                    청맥병원 복합치료 & 발본색원 등 청맥만의 차별점 설명
                </p>
            </div>
        </div>
        <div class="partition part4">
            <div class="bg"></div>
            <div class="title">
                <h1>굳이, 왜 <b>청맥병원이어야</b>할까요?</h1>
            </div>
            <div class="content">
                <p>
                    왜 청맥이어야 하는지 설명
                </p>
            </div>
        </div>
    </section>

    <!-- section 6 -->
    <section id="section6" class="indexTarget" data-indexname="청맥병원의 다짐.">
        <div class="bg"></div>
        <div class="title">
            <h1><b>정직한 속도와 방향</b>으로 나아가겠습니다.</h1>
        </div>
        <div class="content">
            <p>
                ...
            </p>
        </div>
    </section>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function(){
        const sectionsData = [];
        const sections = document.querySelectorAll('.medicalField section');

        sections.forEach((element, index) => sectionsData.push({ "id" : index + 1, "title" : element.dataset['indexname'] }));

        sectionsData.forEach((element) => {
            const fieldIndexInner = document.querySelector('.fieldIndex #inner');
            const newDiv = document.createElement('div');
            newDiv.classList.add('item');
            const newBtn = document.createElement('a');
            newBtn.classList.add('link');
            newBtn.setAttribute('href', `#section${element.id}`);
            newBtn.innerText = `· ${element.title}`;
            // newBtn.innerText = `#${element.id}. ${element.title}`;
            newDiv.appendChild(newBtn);
            fieldIndexInner. appendChild(newDiv);
            }
        );

        onScroll();
        $(document).on("scroll", onScroll);

        $('a[href^="#"]').bind('click', function (e) {
            e.preventDefault();

            $(document).off("scroll");

            const target = $(this).attr("href");

            $('html, body').stop().animate({
                scrollTop: $(target).offset().top
            }, 500, function() {
                location.hash = target;
                $(document).on("scroll", onScroll);
            });

            return false;
        });
    });


    function onScroll(event){
        const scrollDistance = $(window).scrollTop();
        const errorRange = 100;

        $('.medicalField section').each(function(i) {
            if ($(this).position().top <= scrollDistance + errorRange) {
                $('.fieldIndex .item.active').removeClass('active');
                $('.fieldIndex .item').eq(i).addClass('active');
            }
        });
    }


    const answerList = [
        {
            "id": 1,
            "bgColor": "#EDEDED",
            "answer": "<b>아직 하지정맥류 증상은 거의 보이지 않아요!</b>",
            "desc": "<br /><br /><div class='sub'>하지정맥류는 조기에 발견하고 예방 치료하는 것이 중요해요.<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222764936491'>여기</a>를 눌러 <span class='underline'>다리에 좋은 습관을 확인</span>해 볼 수 있어요.</div>"
        },
        {
            "id": 2,
            "bgColor": "#E3E3E3",
            "answer": "<b>하지정맥류가 의심되는 증상들이 보이기 시작했어요!</b>",
            "desc": "<br /><br /><div class='sub'>청맥병원 간호사들이 직접 알려드리는 <span class='underline'>하지정맥류 예방 비법</span>은<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222270552918'>여기</a>를 눌러 확인해 볼 수 있어요.</div>"
        },
        {
            "id": 3,
            "bgColor": "#D9D9D9",
            "answer": "<b>하지정맥류를 의심해 볼 수 있어요!</b>",
            "desc": "<br /><br /><div class='sub'><span class='underline'>하지정맥류의 원인이 되는 습관</span>이 궁금하시다면 <a target='_blank' href='https://blog.naver.com/yeshazi/222681882433'>여기</a>를 눌러 확인해 볼 수 있어요.</div>"
        },
        {
            "id": 4,
            "bgColor": "#CFCFCF",
            "answer": "<b>전문의 진료를 권유 드립니다!</b>",
            "desc": "<br /><br /><div class='sub'>하지정맥류의 원인과 증상에 관련된 <span class='underline'>자주 묻는 질문과 답변 리스트</span>가 궁금하시다면<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222719763842'>여기</a>를 눌러 확인해 볼 수 있어요.</div>"
        },
        {
            "id": 5,
            "bgColor": "#C5C5C5",
            "answer": "<b>전문의 진료가 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'>하지정맥류는 자연적으로 치유되지 않는 진행성 질환입니다.<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222713470997'>여기</a>를 눌러 <span class='underline'>하지정맥류 조기 치료의 중요성</span>을 확인해 보세요.</div>"
        },
        {
            "id": 6,
            "bgColor": "#BBBBBB",
            "answer": "<b>전문의 진료가 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'><span class='underline'>병원 방문 전 온라인 상담을 희망</span>하실 경우<br /><a target='_blank' href='https://yeshazi.com/10/09.php'>여기</a>를 눌러 청맥병원 전문의에게 직접 상담을 받아보실 수 있어요.</div>"
        },
        {
            "id": 7,
            "bgColor": "#B1B1B1",
            "answer": "<b>전문의 진료가 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'>병원 방문 전 꼭 알아야 할 <span class='underline'>청맥병원의 하지정맥류 치료 원칙</span>이 궁금하시다면<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222272963628'>여기</a>를 눌러 확인해 볼 수 있어요.</div>"
        },
        {
            "id": 8,
            "bgColor": "#A7A7A7",
            "answer": "<b>전문의 진료가 반드시 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'><span class='underline'>청맥병원의 하지정맥류 수술 치료법</span>이 궁금하시다면<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222522878763'>여기</a>를 눌러 확인해 볼 수 있어요.</div>"
        },
        {
            "id": 9,
            "bgColor": "#9D9D9D",
            "answer": "<b>하루라도 빨리 전문의 진료를 받아보세요!</b>",
            "desc": "<br /><br /><div class='sub'><span class='underline'>051-804-1119</span><br />오로지 환자와 혈관만을 생각하는 청맥병원입니다.</div>"
        }
    ]

    function questionSelect(selectedQuestion) {
        selectedQuestion.classList.toggle("on");
        const selectedQuestionLength = document.querySelectorAll('.question.on').length;
        console.log(selectedQuestionLength);
        const noticeBox = document.querySelector('#noticeBox');

        if ( selectedQuestionLength === 0 ) {
            noticeBox.innerText = "나에게 해당되는 증상을 선택해 보세요!";
            noticeBox.style.background = "#f7f7f7";
        } else {
            const selectedAnswer = answerList[selectedQuestionLength -1];
            noticeBox.innerHTML = selectedAnswer.answer + selectedAnswer.desc;
            noticeBox.style.background = selectedAnswer.bgColor;
        }



    }
</script>

<?php
    include_once('../footer.php');
?>
