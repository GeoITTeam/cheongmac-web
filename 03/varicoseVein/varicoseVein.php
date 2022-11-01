<section class="varicoseVein">
    <div class="content">
        <div class="mainTitle">
            <h2>Varicose Vein Overview</h2>
            <h1>하지정맥류란?</h1>
            <p>혈관내 판막의 기능에 이상이 생겨 심장으로 다시 올라 가야하는 정맥의 혈액이 올라가지 못하고
                <b>정체되거나 역류해</b> 하지의 혈관이 비정상적으로 늘어나거나 정맥의 혈액순환에 장애가 발생하는 질환 입니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="bloodVessel good active" data-condition="good">
                    <img src="<?=$IMG_BASE_URL?>/02_bloodVesselGood.png" alt="02_bloodVesselGood" />
                </div>
                <div class="introduce" style="height: 560px;">
                    <div class="summarize good active">
                        <div class="typeSelector">
                            <h1 onclick="varicoseVeinTypeChanger('good')">건강한 판막</h1>
                            <h1 onclick="varicoseVeinTypeChanger('damaged')" class="m_layout">손상된 판막</h1>
                        </div>
                        <ul>
                            <li>· 건강한 판막은 혈액이 심장을 향하여 위로 올라갈 때 판막이 열려 빠르게 위로 올라갈 수 있도록 도와줍니다.</li>
                            <li>· 혈액이 올라간 뒤 판막닫혀 혈액이 아래로 역류 하는 것을 방지해 줍니다.</li>
                        </ul>
                    </div>
                    <div class="summarize damaged">
                        <div class="typeSelector">
                            <h1 onclick="varicoseVeinTypeChanger('good')" class="m_layout">건강한 판막</h1>
                            <h1 onclick="varicoseVeinTypeChanger('damaged')">손상된 판막</h1>
                        </div>
                        <ul>
                            <li>· 심장으로 가야할 혈액이 역류하면서 생기는 혈액순환 기능 장애로 역류를 막아 주는 정맥 내 판막(valve)의 손상으로 혈액이 아래로 쏠리게 됩니다.</li>
                            <li>· 혈액이 역류하면, 다리에 무거움, 피로감, 부종, 저림, 경련 등 다양한 불편한 증상을 야기합니다.</li>
                            <li>· 진행성 질환으로, 치료하지 않고 두면 합병증을 유발합니다. 피부괴사, 피부궤양, 심부정맥혈전증, 폐색전증 등이 있습니다.</li>
                        </ul>
                    </div>
                </div>
                <div class="bloodVessel damaged" data-condition="damaged">
                    <img src="<?=$IMG_BASE_URL?>/02_bloodVesselDamaged.png" alt="02_bloodVesselDamaged" />
                </div>
            </div>
        </div>
    </div>
</section>
