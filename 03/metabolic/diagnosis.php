<section class="metabolicDiagnosis">
    <div class="content">
        <div class="mainTitle">
            <div class="title anime_maintitle">
                <h2>metabolic syndrome Diagnosis</h2>
                <h1>대사증후군 진단</h1>
            </div>
            <p class="anime_maintitle">일반적으로 아래 기준 중 3가지 이상 해당되면 대사증후군으로 정의합니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="contentBox anime_maintitle">
                    <div class="image">
                        <img src="<?= $IMG_BASE_URL ?>/page_metabolic_diagnosis_obesityguy.png"
                             alt="page_metabolic_diagnosis_obesityguy"/>
                    </div>
                    <div class="items">
                        <!-- 1/5 -->
                        <div class="item">
                            <div class="itemHeader">
                                <div class="icon">
                                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_diagnosis_obesity.svg"
                                         alt="page_metabolic_diagnosis_obesity"/>
                                </div>
                                <div class="title">
                                    <span>복부비만</span>
                                    <span>(허리둘레)</span>
                                </div>

                            </div>
                            <div class="itemBody">
                                <span>남성 90cm 이상</span>
                                <span>여성 80cm 이상</span>
                            </div>
                        </div>
                        <!-- 2/5 -->
                        <div class="item">
                            <div class="itemHeader">
                                <div class="icon">
                                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_diagnosis_bloodpressure.svg"
                                         alt="page_metabolic_diagnosis_bloodpressure"/>
                                </div>
                                <div class="title">
                                    <span>혈압</span>
                                </div>

                            </div>
                            <div class="itemBody">
                                <span>수축 130 mmHg 이상</span>
                                <span>이완 85mmHg 이상</span>
                            </div>
                        </div>
                        <!-- 3/5 -->
                        <div class="item">
                            <div class="itemHeader">
                                <div class="icon">
                                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_diagnosis_bloodsugar.svg"
                                         alt="page_metabolic_diagnosis_bloodsugar"/>
                                </div>
                                <div class="title">
                                    <span>혈당</span>
                                </div>

                            </div>
                            <div class="itemBody">
                                <span>공복 100mmHg/dL 이상</span>
                            </div>
                        </div>
                        <!-- 4/5 -->
                        <div class="item">
                            <div class="itemHeader">
                                <div class="icon">
                                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_diagnosis_fat.svg"
                                         alt="page_metabolic_diagnosis_fat"/>
                                </div>
                                <div class="title">
                                    <span>중성지방</span>
                                </div>

                            </div>
                            <div class="itemBody">
                                <span>150mg/dL 이상</span>
                            </div>
                        </div>
                        <!-- 5/5 -->
                        <div class="item">
                            <div class="itemHeader">
                                <div class="icon">
                                    <img src="<?= $IMG_BASE_URL ?>/page_metabolic_diagnosis_obesity.svg"
                                         alt="page_metabolic_diagnosis_obesity"/>
                                </div>
                                <div class="title">
                                    <span>고밀도지방</span>
                                    <span>(HDL)</span>
                                </div>

                            </div>
                            <div class="itemBody">
                                <span>남성 40mg/dL 미만</span>
                                <span>여성 50mg/dL 미만</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>

<script>
    const equalizeSize = () => {
        const getItemHeaderWidth = $(".metabolicDiagnosis .itemHeader").map(function () {
            return $(this).width();
        }).get();
        const itemHeaderItemMaxWidth = Math.max.apply(Math, getItemHeaderWidth);
        $(".metabolicDiagnosis .itemHeader").width(itemHeaderItemMaxWidth);

        const getItemHeaderHeight = $(".metabolicDiagnosis .itemHeader").map(function () {
            return $(this).height();
        }).get();
        const itemHeaderItemMaxHeight = Math.max.apply(Math, getItemHeaderHeight);
        $(".metabolicDiagnosis .itemHeader").height(itemHeaderItemMaxHeight);
    }

    window.onload = () => {
        equalizeSize();
    }

    window.onresize = () => {
        equalizeSize();
    }
</script>

