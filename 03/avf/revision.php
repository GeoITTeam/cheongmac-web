<section class="avfRevision">
    <div class="content anime_maintitle">
        <div class="mainTitle">
            <div class="titleBox">
                <div class="title">
                    <h1>투석혈관 교정술 및 축소술</h1>
                </div>
                <p>혈류의 방해가 일어나 투석이 불가능할 경우 등 적당한 크기와 경로로 다듬는 수술입니다.</p>
            </div>
        </div>

        <div class="description">
            <div class="inner">

                <div>
                    <img class="desktopObject" src="<?=$IMG_BASE_URL?>/avf_revision_01.png" alt="avf_revision_01" />
                    <img class="mobileObject" src="<?=$IMG_BASE_URL?>/avf_revision_01_m.png" alt="avf_revision_01_m" />
                </div>

                <div class="beforeAfter">
                    <div class="item">
                        <div class="images">
                            <img class="beforeImage active" src="<?=$IMG_BASE_URL?>/avf_revision_01_before.png" alt="avf_revision_01_before" />
                            <img class="afterImage" src="<?=$IMG_BASE_URL?>/avf_revision_01_after.png" alt="avf_revision_01_after" />
                        </div>

                        <div class="buttons">
                            <button class="beforeButton active">치료 전</button>
                            <span class="compareIcon"></span>
                            <button class="afterButton">치료 후</button>
                        </div>
                    </div>

                </div>

                <div class="notice">
                    <img src="<?=$IMG_BASE_URL?>/arteriopathy_01_ico_check.png" alt="arteriopathy_01_ico_check" />
                    <p>투석혈관이 늘어나 터짐의 위험이 있거나, <br class="mobileObject" />혈류량 증가로 <br class="desktopObject" />심부전을 유발할 경우, <br class="mobileObject" />혈관의 꼬임 등이 있을 경우 시행합니다.</p>
                </div>

            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.avfRevision .beforeAfter .item');

        if ( items.length > 0 ) {
            items.forEach(item => {
                const beforeButton = item.querySelector('.beforeButton');
                const afterButton = item.querySelector('.afterButton');
                const beforeImage = item.querySelector('.beforeImage');
                const afterImage = item.querySelector('.afterImage');

                beforeButton.addEventListener('click', () => {
                    beforeButton.classList.add('active');
                    afterButton.classList.remove('active');
                    beforeImage.classList.add('active');
                    afterImage.classList.remove('active');
                });

                afterButton.addEventListener('click', () => {
                    afterButton.classList.add('active');
                    beforeButton.classList.remove('active');
                    afterImage.classList.add('active');
                    beforeImage.classList.remove('active');
                });
            });
        }
    });
</script>

<script>
    const avfRevisionNoticeInnerHeight = window.innerHeight;
    const avfRevisionNotice = document.querySelector('.avfRevision .notice');
    if ( avfRevisionNotice ) {
        window.addEventListener('scroll', () => {
            const windowYValue = window.scrollY;
            const damagedStepYValue = window.pageYOffset + avfRevisionNotice.getBoundingClientRect().top - avfRevisionNoticeInnerHeight;
            if ( windowYValue > damagedStepYValue ) {
                $(avfRevisionNotice).addClass('active');
            }
        });
    }
</script>
