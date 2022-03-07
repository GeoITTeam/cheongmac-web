<div class="slide sct3" data-anchor="얼마나">
    <div id="slide3_content_bg"></div>
    <div class="outer">
        <div class="subject wh">
            <div class="title">
                <strong>얼마나</strong>
                <br>
                치료했나요?
            </div>
            <ul class="hashtag">
                <div class="view_pc">
                    <li class="point">#환자만생각하며</li>
                    <br>
                    <li>#하루하루</li>
                    <li>#지내고보니</li>
                    <br>
                    <li class="mb_0">#어느새</li>
                    <li class="mb_0">#11년째</li>
                </div>

                <div class="view_m">
                    <li class="point">#환자만생각하며</li>
                    <li>#하루하루</li>
                    <br>
                    <li class="mb_0">#지내고보니</li>
                    <li class="mb_0">#어느새11년째</li>
                </div>
            </ul>
        </div>
        <div class="inner">
            <svg x="0" y="0" width="100%" height="100%" viewBox="0 0 100 100" preserveAspectRatio="none">
                <defs>
                    <mask id="hole">
                        <rect width="100%" height="100%" fill="white"/>
                        <rect class="tri_masking" x="0" y="40%" width="100%" height="20%" fill="#000" />
                    </mask>
                </defs>
                <g mask="url(#hole)">
                    <polygon id="homangle" fill="none" stroke="#ffffff" stroke-opacity="0.8" stroke-width="0.2" points="57, 12 7, 89 93, 74"/>
                </g>
            </svg>
            <div class="title">
                <strong>오로지 환자의 치료와 회복</strong>만을 생각하며
                <br>
                노력한 결과입니다.
            </div>
            <div class="countbox mint">
                <div class="content">
                    <span class="icon"></span>
                    <p class="cnt">
                        <span class="num" id="main3Num1"></span>년
                    </p>
                    <p class="desc">
                        <span id="main3Num2"></span>인 전문의 총경력
                    </p>
                </div>
            </div>
            <div class="countbox skyblue">
                <div class="content">
                    <span class="icon"></span>
                    <p class="cnt">
                        <span class="num" id="main3Num3"></span>례
                    </p>
                    <p class="desc">
                        수술 누적건수
                    </p>
                </div>
            </div>
            <div class="countbox red">
                <div class="content">
                    <span class="icon"></span>
                    <p class="cnt">
                        <span class="num" id="main3Num4"></span>명
                    </p>
                    <p class="desc">
                        환자 행복지수
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function main3NumCheck (){

        let dataURL = '<?=BACKEND_PAGE2?>/companies/count';

        // 백앤드 처리
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let dataActive = res.data;
                    $('#main3Num1').html(dataActive.doctorCount.toLocaleString());
                    $('#main3Num2').html(dataActive.doctorTotalCareer.toLocaleString());
                    $('#main3Num3').html(dataActive.surgeryCount.toLocaleString());
                    $('#main3Num4').html(dataActive.patientCount.toLocaleString());
                }
            })
            .catch((err) => {
                console.log(err);
            });

    }

    $('document').ready(function(){
        main3NumCheck();
    });
</script>