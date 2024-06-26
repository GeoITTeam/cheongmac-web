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
                                <li>혈관이 커짐</li>
                                <li>피부색의 변화</li>
                                <li>피부가 늘어나거나 맨들거림</li>
                                <li>피부 정맥이 커지고 진해짐</li>
                                <li>손과 팔의 붓기가 있음</li>
                                <li>투석하는 팔에 멍이 잘 듦</li>
                            </ul>
                        </details>

                        <details>
                            <summary>
                                <img src="<?=$IMG_BASE_URL?>/avf_management_icon_hands.svg" alt="avf_management_icon_hands" />
                                <span>손으로 만졌을 때</span>
                            </summary>
                            <ul>
                                <li>떨림이 약해짐</li>
                                <li>혈관 부위에 박동이 느껴짐</li>
                                <li>혈관이 탱탱하다고 느낌</li>
                                <li>단단한게 만져짐</li>
                            </ul>
                        </details>

                        <details>
                            <summary>
                                <img src="<?=$IMG_BASE_URL?>/avf_management_icon_syringe.svg" alt="avf_management_icon_syringe" />
                                <span>투석할 때 </span>
                            </summary>
                            <ul>
                                <li>바늘로 찌르기가 어려움</li>
                                <li>주사기에 혈전이 묻음</li>
                                <li>투석하는 동안 팔에 통증이 있음</li>
                                <li>투석 후 지혈이 어려움</li>
                                <li>바늘로 찔러도 피가 나오지 않음</li>
                                <li>투석 시간이 길어짐</li>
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
