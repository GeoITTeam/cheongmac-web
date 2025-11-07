<section class="avfManagement">
    <div class="content anime_maintitle">
        <div class="mainTitle">
            <div class="titleBox">
                <div class="title">
                    <h1>투석혈관 관리</h1>
                </div>
                <p>건강하고 튼튼하게 오래 사용하기 위해 꾸준한 관리가 필요합니다.</p>
            </div>
        </div>

        <div class="description">
            <div class="inner">
                <div id="new-overview">
                    <div class="image">
                        <div>
                            <img class="left" src="https://cheongmac.blob.core.windows.net/medical/avf_management_01.png" alt="avf_management_01" />
                        </div>
                    </div>
                    <div class="content">
                        <h2>투석혈관은 관리가 필수 입니다.</h2>
                        <div class="division"></div>
                        <p>투석을 하시는 환자분들은 공통적인 걱정을 가지고 있습니다.
                            혈관이 막히지 않을까 파열되거나 감염이 생기지 않을까 하는 걱정입니다.
                            ‘혈관을 잘 관리한다’는 것은 어렵지만 정기적인 검사와 관리를 잘해주면 ‘건강하고 튼튼하게’ 더 오래 사용할 수 있습니다. </p>
                    </div>
                </div>

                <div class="images">
                    <div class="image">
                        <img src="<?=$IMG_BASE_URL?>/avf_management_01.png" alt="avf_management_01" />
                    </div>
                    <div class="image">
                        <img class="desktopObject" src="<?=$IMG_BASE_URL?>/avf_management_02.png" alt="avf_management_02" />
                        <img class="mobileObject" src="<?=$IMG_BASE_URL?>/avf_management_02_m.png" alt="avf_management_02_m" />
                    </div>
                </div>

                <div class="accordion">
                    <div class="title">
                        <span>다음과 같은 증상이 있다면 <br /><b>투</b><b>석</b><b>혈</b><b>관</b> <b>검</b><b>진</b>을 받아야 합니다.</span>
                    </div>

                    <div class="items">

                        <details>
                            <summary>
                                <img src="<?=$IMG_BASE_URL?>/avf_management_icon_eyes.svg" alt="avf_management_icon_eyes" />
                                <span>눈으로 보았을 때</span>
                            </summary>
                            <ul>
                                <li>혈관이 커지고 피부색이 변했다.</li>
                                <li>투석하는 팔에 멍이 잘 든다.</li>
                                <li>손과 팔에 붓기가 있다.</li>
                                <li>피부가 늘어나거나 맨들거린다.</li>
                            </ul>
                        </details>

                        <details>
                            <summary>
                                <img src="<?=$IMG_BASE_URL?>/avf_management_icon_hands.svg" alt="avf_management_icon_hands" />
                                <span>손으로 만졌을 때</span>
                            </summary>
                            <ul>
                                <li>찌릿찌릿한 떨림이 약하다.</li>
                                <li>만졌을때 단단한 것이  만져진다.</li>
                                <li>혈관이 탱탱하다고 느껴진다.</li>
                                <li>투석혈관 부위에 박동이 느껴진다.</li>
                            </ul>
                        </details>

                        <details>
                            <summary>
                                <img src="<?=$IMG_BASE_URL?>/avf_management_icon_syringe.svg" alt="avf_management_icon_syringe" />
                                <span>투석할 때 </span>
                            </summary>
                            <ul>
                                <li>투석 시간이 길고 팔에 통증이 있다.</li>
                                <li>바늘로 찔러도 피가 나오지 않는다.</li>
                                <li>찌르기가 어렵고 혈전이 묻어 나온다.</li>
                                <li>팔이 잘 붓고 투석 후 지혈이 어렵다.</li>
                            </ul>
                        </details>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const detailsElements = document.querySelectorAll('.avfManagement details');

        const toggleDetails = () => {
            if (window.innerWidth < 1140) {
                detailsElements.forEach((detail, index) => {
                    if (index === 0) {
                        detail.open = true;
                    } else {
                        detail.open = false;
                    }
                });
            } else {
                detailsElements.forEach(detail => {
                    detail.open = true;
                });
            }
        };

        window.addEventListener('resize', toggleDetails);
        toggleDetails();
    });
</script>
<script></script>
