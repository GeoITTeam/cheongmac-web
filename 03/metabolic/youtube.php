<section class="metabolicYoutube">
    <div class="content">
        <div class="mainTitle">
            <div class="titleBox alignCenter anime_maintitle">
                <div class="logo">
                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_youtube_logo.svg"
                         alt="page_metabolic_youtube_logo"/>
                </div>
            </div>
            <p class="message anime_maintitle">혈관 질환 전문 채널
                혈관건강을 지켜주는 '혈관구조대'입니다.👩‍🚒</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="contentBox">
                    <div class="youtubeHeader anime_maintitle">
                        <a href="https://www.youtube.com/@yeshazi_cheongmac">
                            <div class="profile">
                                <div class="imageBox">
                                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_youtube_profile.jpeg"
                                         alt="page_metabolic_youtube_profile"/>
                                </div>

                                <div class="infoBox">
                                    <span class="main">혈관구조대</span>
                                    <span class="name">@yeshazi_cheongmac</span>
                                    <div class="summary">
                                        <span>혈관 질환 전문 채널</span>
                                        <span>></span>
                                    </div>
                                </div>

                            </div>
                        </a>

                        <div class="qrCode">
                            <img src="<?= $IMG_BASE_URL ?>/page_metabolic_youtube_qrCode.png"
                                 alt="page_metabolic_youtube_qrCode"/>
                            <span>QR 찍고 바로가기</span>
                        </div>
                    </div>

                    <div class="heroVideo anime_maintitle">
                        <div class="innerLayout">
                            <div class="video">
                            </div>
                            <div class="desc">
                                <span><b>운동해도, 적게 먹어도 살이 안 빠지는 분들 주목,
                                        진짜 비만의 원인은 ‘이것’ 문제!</b></span>
                                <span>🚨혈관 질환 전문 채널
                                    여러분의 혈관 건강을 지켜드리겠습니다.</span>
                                <span>반갑습니다. 청맥병원 장지란 원장입니다.
                                    나이가 들면서 역대급 체중을 갱신하고, 운동을 해도, 소식을 해도 살이 안 빠진다고 하시는 분들 주목해 주세요.</span>
                            </div>
                        </div>
                    </div>

                    <ul class="items"></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const metabolicYoutubeData = ["xDFSFNC759E", "flhQACjYbxQ", "nxLDZFZCkNI", "YUBwd_sFsUo"]
</script>

<script>
    const youtubeItemsContainer = document.querySelector('.metabolicYoutube .items');

    if (youtubeItemsContainer && metabolicYoutubeData.length > 0) {
        const displayItemCount = window.innerWidth < 1140 ? 4 : metabolicYoutubeData.length;

        metabolicYoutubeData.slice(0, displayItemCount).forEach((id) => {
            const listItem = document.createElement('li');
            listItem.className = 'item anime_maintitle';

            const youtubeLink = document.createElement('a');
            youtubeLink.href = `https://www.youtube.com/watch?v=${id}`;
            youtubeLink.target = "_blank";

            const imageBox = document.createElement('div');
            imageBox.className = 'imageBox';

            const image = document.createElement('img');
            image.src = `https://i.ytimg.com/vi/${id}/hqdefault.jpg`;

            imageBox.appendChild(image);
            youtubeLink.appendChild(imageBox);
            listItem.appendChild(youtubeLink);

            youtubeItemsContainer.appendChild(listItem);
        });
    }
</script>

<script>
    const videoContainer = document.querySelector('.metabolicYoutube .heroVideo .video');

    if (videoContainer) {
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.youtube.com/embed/xDFSFNC759E?autoplay=1&mute=1&loop=1&playlist=xDFSFNC759E`;
        iframe.frameBorder = '0';
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
        iframe.allowFullscreen = true;
        iframe.style.width = '100%';
        iframe.style.height = '100%';

        videoContainer.appendChild(iframe);
    }
</script>
