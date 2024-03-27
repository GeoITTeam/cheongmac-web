<section class="metabolicManagement">
    <div class="content">
        <div class="mainTitle">
            <div class="title anime_maintitle">
                <h2>Metabolic Obesity Management</h2>
                <h1>청맥의 대사비만 치료법</h1>
            </div>
            <p class="anime_maintitle">대사비만 극복을 위해서는 적극적인 치료와 환자의 생활습관 개선이 중요합니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="contentBox anime_maintitle">
                    <div class="desktopContent">
                        <div class="items"></div>
                        <ul class="desktopDesc"></ul>
                    </div>
                    <div class="mobileContent">
                        <div class="items">
                            <div class="swiper metabolicManagementSwiperSlide">
                                <div class="swiper-wrapper"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
    const metabolicManagementData = [
        {
            id: 1,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment_01.png",
            title: "1:1 영양 식단",
            desc: "전문의와 영양 전문가의 상담을 통한 환자의 순환 상태에 맞는 맞춤형 식단을 구성합니다."
        },
        {
            id: 2,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment_02.png",
            title: "생활 교정",
            desc: "골밀도, 근육량 등 환자의 신체 능력에 맞는 운동 프로그램과 생활습관 교정을 도와드립니다."
        },
        {
            id: 3,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment_03.png",
            title: "약물 및 주사 치료",
            desc: "환자의 혈관 상태와 순환 상태에 맞는 약물과 수액으로 신체 균형 맞춤 치료를 제공합니다."
        },
        {
            id: 4,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment_04.png",
            title: "지속적인 관리",
            desc: "치료 후에도 지속적인 관리가 이루어질 수 있도록 전문의의 상담과 소통으로 체중을 유지할 수 있도록 합니다."
        },
    ]
</script>

<script>
    const intervalDelay = 3000;

    if (window.innerWidth > 1139) { // Desktop
        const managementItemsContainer = document.querySelector('.metabolicManagement .desktopContent .items');
        const desktopDescList = document.querySelector('.metabolicManagement .desktopDesc');
        const desktopIntervalStartObj = document.querySelector('.metabolicManagement');
        let isIntervalStarted = false;
        let interval;

        if (managementItemsContainer && desktopDescList && metabolicManagementData.length > 0) {
            metabolicManagementData.forEach(item => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'item';

                const imageDiv = document.createElement('div');
                imageDiv.className = 'imageBox';
                const image = document.createElement('img');
                image.src = item.imageUrl;
                imageDiv.appendChild(image);

                const titleDiv = document.createElement('div');
                titleDiv.className = 'titleBox';

                const titleSpan = document.createElement('span');
                titleSpan.className = 'main';
                titleSpan.textContent = item.title;

                const descSpan = document.createElement('span');
                descSpan.className = 'desc';
                descSpan.textContent = item.desc;

                titleDiv.appendChild(titleSpan);
                titleDiv.appendChild(descSpan);
                itemDiv.appendChild(imageDiv);
                itemDiv.appendChild(titleDiv);

                managementItemsContainer.appendChild(itemDiv);

                const listItem = document.createElement('li');
                const listSpan = document.createElement('span');

                listSpan.textContent = item.desc;
                listItem.appendChild(listSpan);

                desktopDescList.appendChild(listItem);
            });
        }

        let currentIndex = 0;
        const items = document.querySelectorAll('.metabolicManagement .desktopContent .item');
        const listItems = document.querySelectorAll('.metabolicManagement .desktopDesc li');

        const changeActiveItem = () => {
            items.forEach(item => item.classList.remove('active'));
            listItems.forEach(item => item.classList.remove('active'));
            items[currentIndex].classList.add('active');
            listItems[currentIndex].classList.add('active');
            currentIndex = (currentIndex + 1) % items.length;
        };

        const startInterval = () => {
            alert("시작 !!");
            interval = setInterval(changeActiveItem, intervalDelay);
        };

        const stopInterval = () => {
            clearInterval(interval);
        };

        items.forEach((item, index) => {
            item.addEventListener('mouseenter', () => {
                stopInterval();
                items.forEach(it => it.classList.remove('active'));
                listItems.forEach(it => it.classList.remove('active'));
                item.classList.add('active');
                listItems[index].classList.add('active');
            });

            item.addEventListener('mouseleave', () => {
                currentIndex = index;
                startInterval();
            });
        });

        changeActiveItem();

        if ( desktopIntervalStartObj ) {
            window.addEventListener('scroll', () => {
                const windowYValue = window.scrollY;
                const desktopIntervalObjYValue = window.pageYOffset + desktopIntervalStartObj.getBoundingClientRect().top;
                if (windowYValue > desktopIntervalObjYValue - 200 && !isIntervalStarted) {
                    isIntervalStarted = true;
                    startInterval();
                    return;
                }
            });
        }

    } else { // mobile
        const swiperWrapper = document.querySelector('.metabolicManagement .metabolicManagementSwiperSlide .swiper-wrapper');
        let isMobileSwiperStarted = false;

        if (swiperWrapper && metabolicManagementData.length > 0) {
            metabolicManagementData.forEach(item => {
                const swiperSlide = document.createElement('div');
                swiperSlide.className = 'swiper-slide';
                swiperSlide.setAttribute('data-swiper-autoplay', intervalDelay.toString());

                const itemDiv = document.createElement('div');
                itemDiv.className = 'item';

                const imageDiv = document.createElement('div');
                imageDiv.className = 'imageBox';
                const image = document.createElement('img');
                image.src = item.imageUrl;
                imageDiv.appendChild(image);

                const titleDiv = document.createElement('div');
                titleDiv.className = 'titleBox';

                const titleSpan = document.createElement('span');
                titleSpan.className = 'main';
                titleSpan.textContent = item.title;

                const descSpan = document.createElement('span');
                descSpan.className = 'desc';
                descSpan.textContent = item.desc;

                titleDiv.appendChild(titleSpan);
                titleDiv.appendChild(descSpan);
                itemDiv.appendChild(imageDiv);
                itemDiv.appendChild(titleDiv);

                swiperSlide.appendChild(itemDiv);
                swiperWrapper.appendChild(swiperSlide);
            });

            const metabolicManagementSwiper = new Swiper(".metabolicManagementSwiperSlide", {
                slidesPerView: 1.6,
                spaceBetween: 40,
                grabCursor: true,
                loop: true,
            });

            if ( swiperWrapper ) {
                window.addEventListener('scroll', () => {
                    const windowYValue = window.scrollY;
                    const desktopIntervalObjYValue = window.pageYOffset + swiperWrapper.getBoundingClientRect().top;
                    if (windowYValue > desktopIntervalObjYValue - 320 && !isMobileSwiperStarted) {
                        metabolicManagementSwiper.autoplay.start();
                        isMobileSwiperStarted = true;
                        return;
                    }
                });
            }
        }
    }
</script>
