<section class="metabolicYoutube">
    <div class="content">
        <div class="mainTitle">
            <div class="titleBox alignCenter anime_maintitle">
                <div class="logo">
                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_youtube_logo.svg"
                         alt="page_metabolic_youtube_logo"/>
                </div>
            </div>
            <p class="message anime_maintitle">다양한 질병에 대해 더 자세히 알고 싶으시다면
                <a href="https://www.youtube.com/@yeshazi_cheongmac">청맥병원의 ‘혈관구조대’</a> 를 방문해보세요.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="contentBox">
                    <a href="https://www.youtube.com/@yeshazi_cheongmac">
                        <div class="profile anime_maintitle">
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

                    <ul class="items"></ul>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const metabolicYoutubeData = ["xDFSFNC759E", "flhQACjYbxQ", "nxLDZFZCkNI", "YUBwd_sFsUo", "eeAiG-QNBVg", "kS_zsHJTK3A", "Fvwd6TTbKEA", "Wkf85wzCksI"]
</script>

<script>
    const youtubeItemsContainer = document.querySelector('.metabolicYoutube .items');

    if (youtubeItemsContainer && metabolicYoutubeData.length > 0) {
        metabolicYoutubeData.forEach((id) => {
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
