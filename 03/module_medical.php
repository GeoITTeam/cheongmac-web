<script>
    function medicalView(obj){

        let dataListID = $('#medical_view');
        let insertData = "";

        // 초기화
        dataListID.html(insertData);

        // 랜더링
        switch(obj){
            case "popup_03_02_1":
                insertData += "" +
                    "           <div id=\"popup_03_02_1\" class=\"modal_div\">" +
                    "               <div id=\"div_wrap\" class=\"div_wrap\">" +
                    "                   <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">마취가 필요없어 일상으로의 회복이 빠른</div>" +
                    "                   <div id=\"wrap_title\" class=\"wrap_title\">혈관경화요법</div>" +
                    "                   <div id=\"wrap_contant\" class=\"wrap_contant\">" +
                    "                       <div class=\"cont_text\">" +
                    "                           정맥류의 원인이 되는 혈관에 직접 경화제 주사를 놓아 단단하게 굳혀 섬유화시키는 시술입니다.<br>" +
                    "                           주로 모세혈관 확장증, 직경 4mm이하의 작은 관통정맥류 치료 시 쓰입니다.<br>" +
                    "                           * 이미 오래 진행되어 직경이 커진 정맥류엔 효과가 떨어질 수 있습니다." +
                    "                       </div>" +
                    "                       <div class=\"cont_popupImg\"></div>" +
                    "                       <div class=\"cont_text\">" +
                    "                           <div class=\"text_title bold\">시술방법</div>" +
                    "                           <div class=\"text_num\">초음파 영상으로 병변을 확인하며 문제 혈관에 경화제를 주사합니다.</div>" +
                    "                           <div class=\"text_num\">경화제 주사 후 혈관이 수축하고 쪼그라들면서 단단하게 굳어 혈류가 차단됩니다.</div>" +
                    "                       </div>" +
                    "                   </div>" +
                    "               </div>" +
                    "            </div>" +
                    "" ;
                break;
            case "popup_03_02_2":
                insertData += "" +
                    "           <div id=\"popup_03_02_2\" class=\"modal_div\">\n" +
                    "                <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                    <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">경미한 증상을 위한 보조수단</div>\n" +
                    "                    <div id=\"wrap_title\" class=\"wrap_title\">보존적 치료</div>\n" +
                    "                    <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                        <div class=\"cont_text\">\n" +
                    "                            <span class=\"p_color\">정맥개선제 복용, 압박스타킹(30mmHg전후 압력)착용, 체중감량, 가볍게 걷기, 스트레칭 등</span><br>\n" +
                    "                            하지정맥류 증상이 경미할 때 이를 완화시키고 진행속도를 늦추기 위한 보조 수단으로,<br>\n" +
                    "                            하지정맥류 치료 후 관리 차원에서 보존적 치료가 이어질 수 있습니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"cont_popupImg\"></div>\n" +
                    "                        <div class=\"cont_popupImg sub\"></div>\n" +
                    "                        <div class=\"cont_text bt-330 posr\">\n" +
                    "                            <div class=\"text_title bold\">압박스타킹과 레깅스는 어떻게 다른가요?</div>\n" +
                    "                            압박스타킹은 병원에서 처방받는 의료용품입니다.<br>\n" +
                    "                            다리 부위별로 각각 다른 압력을 가해 혈액순환을 촉진시켜줍니다.<br>\n" +
                    "                            개개인의 다리 상태에 맞춰 특수제작되므로 패션용품과 반드시 구분해서 착용해야 합니다.<br>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>" +
                    "" ;
                break;
            case "popup_03_02_3":
                insertData += "" +
                    "           <div id=\"popup_03_02_3\" class=\"modal_div\">\n" +
                    "                <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                    <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">혈관의 병적인 협착, 폐색 등을 평가하는</div>\n" +
                    "                    <div id=\"wrap_title\" class=\"wrap_title\">도플러 초음파 검사</div>\n" +
                    "                    <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                        <div class=\"cont_text\">\n" +
                    "                            하지정맥류의 기본 진단 검사인 초음파 검사입니다.<br>\n" +
                    "                            색깔로 구현되는 도플러 초음파를 통해 혈류 속도와 흐름, 면전 및 역류 상태를 파악할 수 있습니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"cont_popupImg\"></div>\n" +
                    "                        <div class=\"cont_popupImg sub\"></div>\n" +
                    "                        <div class=\"cont_text bt-330 posr\">\n" +
                    "                            <div class=\"text_title bold\">도플러 효과란 무엇인가요?</div>\n" +
                    "                            음원과 반사체 사이에 움직임이 있을 때<br>\n" +
                    "                            되돌아오는 음파의 주파수가 변합니다.<br>\n" +
                    "                            이 때 발생하는 음파의 주파수 단위가 도플러입니다.<br>\n" +
                    "                            이를 혈관 초음파에 적용하면 인체 내에 전달된 초음파가 혈관 속에 흐르는 적혈구에 부딪혀<br>\n" +
                    "                            돌아올 때 수신되는 초음파 주파수가 달라지는데 이 차이를 영상에 이용한 것입니다.\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>" +
                    "" ;
                break;
            case "popup_03_02_4":
                insertData += "" +
                    "           <div id=\"popup_03_02_4\" class=\"modal_div\">\n" +
                    "                <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                    <div id=\"wrap_pretitle\" lass=\"wrap_pretitle\">청맥의 차별화된 비수술 치료</div>\n" +
                    "                    <div id=\"wrap_title\" class=\"wrap_title\">혈관조영검사</div>\n" +
                    "                    <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                        <div class=\"cont_text\">\n" +
                    "                            전체적인 혈관의 모습을 이미지화하여 전반적인 혈액의 흐름을 볼 수 있는 장비입니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"cont_popupImg\"></div>\n" +
                    "                        <div class=\"cont_popupImg sub\"></div>\n" +
                    "                        <div class=\"cont_text bt-330 posr\">\n" +
                    "                            <div class=\"text_title bold\">혈관 속 조영제를 주입하여 평가하는 검사</div>\n" +
                    "                            혈관검사법 중 가장 정확한 방법으로 혈관질환을<br>\n" +
                    "                            진단하고 치료하는 데 있어 필수적입니다.<br>\n" +
                    "                            혈관조영술을 통해 혈관의 전체적인 모양과 막힌<br>\n" +
                    "                            정도를 파악할 수 있습니다.\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>" +
                    "" ;
                break;
            case "popup_03_02_5":
                insertData += "" +
                    "           <div id=\"popup_03_02_5\" class=\"modal_div\">\n" +
                    "                <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                    <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">재발률 및 합병증 빈도가 낮아 안심할 수 있는</div>\n" +
                    "                    <div id=\"wrap_title\" class=\"wrap_title\">정맥 내 레이저 치료 (ELVA)</div>\n" +
                    "                    <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                        <div class=\"cont_text\">\n" +
                    "                            파장 1940mm의 레이저를 이용해 망가진 정맥을 태워서 굳히는 시술입니다.<br>\n" +
                    "                            기존의 낮은 파장을 이용한 시술에 비해 합병증 빈도와 재발률이 낮습니다.<br>\n" +
                    "                            치료 후 2주간 압박스타킹을 착용하고, 필요한 경우 약물요법을 병핼할 수 있습니다.<br>\n" +
                    "                        </div>\n" +
                    "                        <div class=\"cont_popupImg\"></div>\n" +
                    "                        <div class=\"cont_popupImg sub\"></div>\n" +
                    "                        <div class=\"cont_text bt-330 posr\">\n" +
                    "                            <div class=\"text_title bold\">시술방법</div>\n" +
                    "                            <div class=\"text_num\">실시간 초음파 영상을 확인하며 레이저 도관을<br>\n" +
                    "                                혈관 속으로 삽입 후 고장난 정맥에 찾아 들어가<br>\n" +
                    "                                레이저 도관을 정확히 위치시킵니다.\n" +
                    "                            </div>\n" +
                    "                            <div class=\"text_num\">레이저 광선을 발사하며 도관을 천천히 뒤로 움직입니다.\n" +
                    "                                혈관 내막 조직의 단백질이 변형되면서 혈관 수축과 폐쇄가 시작됩니다.\n" +
                    "                            </div>\n" +
                    "                            <div class=\"text_num\">폐쇄된 혈관은 단단하게 섬유화 됩니다.\n" +
                    "                                혈액은 주변 혈관으로 고르게 분산되 제 혈류를 찾게 됩니다.\n" +
                    "                            </div>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>" +
                    "" ;
                break;
            case "popup_03_02_6":
                insertData += "" +
                    "           <div id=\"popup_03_02_6\" class=\"modal_div\">\n" +
                    "                <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                    <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">부작용이 적어 더욱 안전한</div>\n" +
                    "                    <div id=\"wrap_title\" class=\"wrap_title\">고주파 정맥류 열폐쇄술 (RFA)</div>\n" +
                    "                    <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                        <div class=\"cont_text\">\n" +
                    "                            고주파 열로 정맥류가 일어나는 혈관을 태워 폐쇄시키는 시술입니다.<br>\n" +
                    "                            1999년 FDA공인을 받으면서 상용화된 치료법으로, 치료효과는 레이저 시술과 비슷하지만 멍, 통증,<br>\n" +
                    "                            감각 이상 등의 부작용이 적어 더 안전한 치료로 평가됩니다.<br>\n" +
                    "                            레이저 치료와 마찬가지로 치료 후 2주간 압박스타킹 착용이 필수입니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"cont_popupImg\"></div>\n" +
                    "                        <div class=\"cont_text\">\n" +
                    "                            <div class=\"text_title bold\">혈관 속 조영제를 주입하여 평가하는 검사</div>\n" +
                    "                            <div class=\"text_num\">시술 후 통증을 줄이고, 화상방지를 위해 정맥 둘레에 국소마취제를 주사합니다.<br>\n" +
                    "                                실시간 초음파 영상을 확인하며 고주파 카테터를 종아리 정맥에 삽입합니다.\n" +
                    "                            </div>\n" +
                    "                            <div class=\"text_num\">병변 부위까지 혈관을 따라 들어간 후 고주파를 쏩니다.</div>\n" +
                    "                            <div class=\"text_num\">고주파 열로 인해 혈관이 수축하고 단단히 굳으면서 문제 부위의 혈류가 차단되고 증상이 개선됩니다.</div>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>" +
                    "" ;
                break;
            case "popup_03_04_1":
                insertData += "" +
                    "           <div id=\"popup_03_04_1\" class=\"modal_div\">" +
                    "                <div id=\"div_wrap\" class=\"div_wrap\">" +
                    "                   <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">*경동맥 : 뇌로 가는 혈액의 80%를 보내는 중요 혈관</div>" +
                    "                   <div id=\"wrap_title\" class=\"wrap_title\">경동맥 도플러 초음파</div>" +
                    "                   <div id=\"wrap_contant\" class=\"wrap_contant\">" +
                    "                       <div class=\"cont_text\">" +
                    "                           경동맥의 상태로 뇌혈관, 심장혈관 등의 혈관 상태를 유추하는 검사입니다.<br>" +
                    "                           말초혈관질환, 뇌줄중, 심근경색 등 말초폐쇄성동맥질환, 혈관 질환의 조기 진단 지표로 활용하여<br>" +
                    "                           뇌졸중 발병 위험을 80%까지 예측할 수 있습니다." +
                    "                       </div>" +
                    "                       <div class=\"cont_popupImg\"></div>" +
                    "                       <div class=\"cont_popupImg sub\"></div>" +
                    "                       <div class=\"cont_text bt-330 posr\">" +
                    "                           <div class=\"text_title bold\">장점</div>" +
                    "                           <div class=\"text_num\">컴퓨터 단층촬영(CT), 자기공명영상(MRI)보다<br>" +
                    "                               높은 해상도로 혈관 내 미세한 경화 반도를<br>" +
                    "                               찾아내기 용이합니다." +
                    "                           </div>" +
                    "                           <div class=\"text_num\">비침습적인 방법인 고해상도 초음파를 이용해<br>" +
                    "                               동맥의 두께, 침전도, 탄력성, 경직도 등을<br>" +
                    "                               진단할 수 있습니다." +
                    "                           </div>" +
                    "                           <div class=\"text_num\">금식할 필요가 없습니다.<br>" +
                    "                               (단, 검사 전 과로, 음주 및 흡연은 자제해주세요)" +
                    "                           </div>" +
                    "                       </div>" +
                    "                   </div>" +
                    "               </div>" +
                    "           </div>" +
                    "" ;
                break;
            case "popup_03_04_2":
                insertData += "" +
                    "       <div id=\"popup_03_04_2\" class=\"modal_div\">\n" +
                    "            <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">간편하고 신속하게 동맥경화 상태를 파악할 수 있는</div>\n" +
                    "                <div id=\"wrap_title\" class=\"wrap_title\">상완동맥지수검사 (ABI)</div>\n" +
                    "                <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        다리관절, 발목 위 팔과 다리의 혈압비율로 하지동맥협착, 폐색 정도를 나타내는 지표가 됩니다.<br>\n" +
                    "                        하지정맥류, 뇌졸중, 심근경색 등 말초폐쇄성 동맥질환, 관상동맥 질환 등 각종 동맥질환을<br>\n" +
                    "                        진단할 수 있습니다.\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_popupImg\"></div>\n" +
                    "                    <div class=\"cont_popupImg sub\"></div>\n" +
                    "                    <div class=\"cont_text bt-330 posr\">\n" +
                    "                        <div class=\"text_title bold\">장점</div>\n" +
                    "                        <div class=\"text_num\">하지의 혈류를 평가하는 도구이자 심혈관질환의<br>\n" +
                    "                            예후를 보여주는 신뢰성 있는 검사입니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">비침습적 방법으로 통증이 없으며 빠른 시간 내에<br>\n" +
                    "                            결과를 알 수 있습니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">혈관CT 검사 전, 혈관 이상을 간단하게 확인할 수<br>\n" +
                    "                            있습니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">금식할 필요가 없습니다.<br>\n" +
                    "                            (복용약은 담당의 지시가 없을 경우 그대로 복용)\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>\n" +
                    "        </div>" +
                    "" ;
                break;
            case "popup_03_04_3":
                insertData += "" +
                    "        <div id=\"popup_03_04_3\" class=\"modal_div\">\n" +
                    "            <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">빠른 검사속도를 갖춘 다중 채널 고속도 CT</div>\n" +
                    "                <div id=\"wrap_title\" class=\"wrap_title\">혈관 CT</div>\n" +
                    "                <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        혈관 도플러 초음파 검사, 상완동맥지수 검사(ABI)를 실시한 후 이상 소견이 관찰된 경우,<br>\n" +
                    "                        협착 및 폐쇄 정도를 정확하게 검진하기 위해 실시하는 검사입니다.\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_popupImg\"></div>\n" +
                    "                    <div class=\"cont_popupImg sub\"></div>\n" +
                    "                    <div class=\"cont_text bt-330 posr\">\n" +
                    "                        <div class=\"text_title bold\">장점</div>\n" +
                    "                        <div class=\"text_num\">청맥의 128채널의 3D 정밀 CT 장비로 보다<br>\n" +
                    "                            빠르고 높은 정확도를 보입니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">혈관의 동맥류, 정맥류의 진단이 가능하며<br>\n" +
                    "                            혈관의 개통성 유무 및 협착 정도를 입체적으로<br>\n" +
                    "                            판단할 수 있습니다.\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>\n" +
                    "        </div>" +
                    "" ;
                break;
            case "popup_03_05_1":
                insertData += "" +
                    "       <div id=\"popup_03_05_1\" class=\"modal_div\">\n" +
                    "            <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">혈류장애를 일으키는 다양한 문제를 치료하는</div>\n" +
                    "                <div id=\"wrap_title\" class=\"wrap_title\">투석혈관 개통시술</div>\n" +
                    "                <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        투석혈관의 혈류 장애를 일으키는 협착, 폐쇄, 혈전증, 석회화 등의 문제를 치료하는 시술입니다.<br>\n" +
                    "                        혈관 속에 머리카락 굵기의 미세한 의료용 튜브(카테터)를 넣어 좁아진 부위나 막힌 부분을 개통하는<br>\n" +
                    "                        원리로, '혈관성형술(P-TA)', '경피적 재개통술'로도 부릅니다.\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_popupImg\"></div>\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        <div class=\"text_title bold\">장점</div>\n" +
                    "                        <div class=\"text_num\">혈관 협착의 치료범위를 더 넓고 더 빠르게 확인<br>\n" +
                    "                            할 수 있습니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">혈관의 협착 정도와 상태에 따라 카테터에 첨단<br>\n" +
                    "                            의료 기구를 부착, '스텐트 삽입술', '풍선혈관확장술(BPA)', '혈전제거술HYBRID CARE' 등<br>\n" +
                    "                            세부적인 치료를 진행할 수 있습니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">투석혈관에서 심장으로 피가 들어가는 부분까지 전 경로에 걸쳐 신속하게 치료하고 시술 직후<br>\n" +
                    "                            곧바로 투석이 가능합니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">혈관 안쪽에서 막힌 곳을 개통하여 좁아진 곳을 확장하고, 즉각적인 치료효과를 보입니다.<br>\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">합병증이 적고 회복이 빠릅니다.</div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>\n" +
                    "        </div>" +
                    "" ;
                break;
            case "popup_03_05_2":
                insertData += "" +
                    "       <div id=\"popup_03_05_2\" class=\"modal_div\">\n" +
                    "            <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">협착으로 인해 정맥이 막혀있는 상태일 때 용이한</div>\n" +
                    "                <div id=\"wrap_title\" class=\"wrap_title\">투석혈관 조성술</div>\n" +
                    "                <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        협착으로 투석혈관이 제대로 발달되지 않아 동맥만 보이고 정맥은 막혀있을 때 용이한 방법입니다.<br>\n" +
                    "                        동맥과 정맥을 직접 연결하거나 인조혈관을 덧대어 연결하는 방법으로, 투석혈관통로(접근로)를 새로\n" +
                    "                        조성하는 수술이기 때문입니다.<br>\n" +
                    "                        조성 후 약 1~3개월의 숙성 기간을 거쳐 튼튼하게 자라난 투석혈관은<br>\n" +
                    "                        3가지를 충족해야만 오랫동안 문제없이 사용할 수 있습니다.<br>\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        <div class=\"text_title bold\">충족해야 할 3가지</div>\n" +
                    "                        <div class=\"text_num type2\">적절한 혈류랑(분당 500ml)</div>\n" +
                    "                        <div class=\"text_num type2\">알맞은 혈관 크기(직경 5~6mm 이상)</div>\n" +
                    "                        <div class=\"text_num type2\">투석바늘로 꽂을 수 있는 적당한 깊이(피부 아래로 5~6mm)</div>\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        <div class=\"text_title bold\">장점</div>\n" +
                    "                        <div class=\"text_num\">혈관 바깥쪽에서 혈관끼리 이어붙이거나 인조혈관을 삽입하므로 늘어난 혈관을 축소시키고<br>\n" +
                    "                            투석혈관을 직선화합니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">치료결과가 좋은 상태로 장기간 유지되니 필요없는 추가 치료를 줄일 수 있습니다.<br>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_card\">\n" +
                    "                        <div class=\"card_popupImg\"></div>\n" +
                    "                        <div class=\"card_popuptitle\">자가 투석혈관(AVF)</div>\n" +
                    "                        <div class=\"card_element\">\n" +
                    "                            <div class=\"ele_title\">장점</div>\n" +
                    "                            <div class=\"ele_detail\">\n" +
                    "                                <div class=\"text_num type0\">동맥류, 혈전증, 감염 빈도 낮음</div>\n" +
                    "                                <div class=\"text_num type0\">혈관 평균 수명이 약 2~3년 지속</div>\n" +
                    "                            </div>\n" +
                    "                        </div>\n" +
                    "                        <div class=\"card_element\">\n" +
                    "                            <div class=\"ele_title\">단점</div>\n" +
                    "                            <div class=\"ele_detail\">\n" +
                    "                                <div class=\"text_num type0\">조금 높은 수술난이도 (★★★)</div>\n" +
                    "                                <div class=\"text_num type0\">성숙기간이 6~8주 소요</div>\n" +
                    "                            </div>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_card sub\">\n" +
                    "                        <div class=\"card_popupImg\"></div>\n" +
                    "                        <div class=\"card_popuptitle\">인공 투석혈관(AVG)</div>\n" +
                    "                        <div class=\"card_element\">\n" +
                    "                            <div class=\"ele_title\">장점</div>\n" +
                    "                            <div class=\"ele_detail\">\n" +
                    "                                <div class=\"text_num type0\">비교적 쉬운 수술난이도 (★)</div>\n" +
                    "                                <div class=\"text_num type0\">성숙기간이 4~6주 소요</div>\n" +
                    "                            </div>\n" +
                    "                        </div>\n" +
                    "                        <div class=\"card_element\">\n" +
                    "                            <div class=\"ele_title\">단점</div>\n" +
                    "                            <div class=\"ele_detail\">\n" +
                    "                                <div class=\"text_num type0\">동맥류, 혈전증, 감염 빈도 높음</div>\n" +
                    "                                <div class=\"text_num type0\">혈관 평균 수명이 약 2~2.5년 지속</div>\n" +
                    "                            </div>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>\n" +
                    "        </div>" +
                    "" ;
                break;
            case "popup_03_05_3":
                insertData += "" +
                    "       <div id=\"popup_03_05_3\" class=\"modal_div\">\n" +
                    "            <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">투석을 보다 원활하게 하기 위한</div>\n" +
                    "                <div id=\"wrap_title\" class=\"wrap_title\">교정수술</div>\n" +
                    "                <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        혈액투석 시 사용되는 투석혈관이 막히거나 동맥류가 발생하는 등 문제가 생길 경우, 이를 교정하는<br>\n" +
                    "                        치료가 필요합니다.<br>\n" +
                    "                        투석 교정수술은 다양한 방법으로, 환자의 상태와 상황에 맞는 진단을 통해 적합한 방법을 시행해야<br>\n" +
                    "                        합니다.\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_card\">\n" +
                    "                        <div class=\"card_popupImg\"></div>\n" +
                    "                        <div class=\"card_popuptitle\">곁가지 혈관 결찰술</div>\n" +
                    "                        <div class=\"card_element\">곁가지 혈관으로 혈류를 빼앗겨 투석혈관이<br>\n" +
                    "                            잘 자라지 못할 때, 곁가지 혈관을 묶어 혈액을<br>\n" +
                    "                            멎게하는 수술입니다.\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_card sub\">\n" +
                    "                        <div class=\"card_popupImg\"></div>\n" +
                    "                        <div class=\"card_popuptitle\">투석혈관 복합 치료</div>\n" +
                    "                        <div class=\"card_element\">시술(비수술)과 수술을 결합한 협진 치료입니다.<br>\n" +
                    "                            복합치료는 치료부위가 한 곳 이상이고, 부위별로<br>\n" +
                    "                            비수술과 수술이 복합적으로 필요한 경우 동시에<br>\n" +
                    "                            시행하는 치료를 말합니다.<br>\n" +
                    "                            혈관의 안과 밖에서 투석혈관의 복합적 문제를<br>\n" +
                    "                            해결하므로 시술과 수술의 장점을 극대화합니다.\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        <div class=\"text_title\">그 외 치료방법</div>\n" +
                    "                        <div class=\"text_line\">\n" +
                    "                            <div class=\"line_spot\">투석혈관 축소술</div>\n" +
                    "                            <div class=\"line_spot\">가성동맥류 절제술</div>\n" +
                    "                            <div class=\"line_spot\">정맥표재화 수술</div>\n" +
                    "                            <div class=\"line_spot\">투석혈관 직선화수술</div>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>\n" +
                    "        </div>" +
                    "" ;
                break;
            case "popup_03_07_1":
                insertData += "" +
                    "       <div id=\"popup_03_07_1\" class=\"modal_div\">\n" +
                    "            <div id=\"div_wrap\" class=\"div_wrap\">\n" +
                    "                <div id=\"wrap_pretitle\" class=\"wrap_pretitle\">손상없이 근종만 확실히 제거하는 자궁보존치료</div>\n" +
                    "                <div id=\"wrap_title\" class=\"wrap_title\">자궁근종 색전술</div>\n" +
                    "                <div id=\"wrap_contant\" class=\"wrap_contant\">\n" +
                    "                    <div class=\"cont_text\">\n" +
                    "                        사타구니에 2mm정도의 작은 구멍을 내어 혈관 속으로 접근하는 혈관 내 치료 시술입니다.<br>\n" +
                    "                        머리카락 굵기의 미세한 의료용 튜브(카테터)를 이용해 자궁근종으로 이어진 혈관을 색전제로 막아<br>\n" +
                    "                        괴사시킵니다.<br>\n" +
                    "                        자궁근종을 물리적으로 절제하는 것이 아니라 영양공급 통로인 혈관을 차단해<br>\n" +
                    "                        근종만 괴사시키는 원리입니다.\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_popupImg\"></div>\n" +
                    "                    <div class=\"cont_popupImg sub\"></div>\n" +
                    "                    <div class=\"cont_text bt-330 posr\">\n" +
                    "                        <div class=\"text_title bold\">장점</div>\n" +
                    "                        <div class=\"text_num\">자궁을 원래대로 보전하면서 보다 자연적인<br>\n" +
                    "                            치유가 가능합니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">호전력, 치료 후 육체활동 회복, 사회생활 복귀가<br>\n" +
                    "                            뛰어나, 자궁을 수술적으로 제거하는 자궁적출술보다 후기가 좋습니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">호미국산부인과학회로부터 2008년 가장 효과가 높은 치료법으로<br>\n" +
                    "                            시술평가 기준 중 최고등급인 \"레벨A\"를 받은 치료법입니다.\n" +
                    "                        </div>\n" +
                    "                        <div class=\"text_num\">시술환자들을 3년 이상 추적 검사한 결과 90%이상이<br>\n" +
                    "                            100% 완치가 입증되었습니다.\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                    <div class=\"cont_text bt-330 posr\">\n" +
                    "                        <div class=\"text_title bold\">색전술 가능 여부 판단</div>\n" +
                    "                        <div class=\"text_check\">\n" +
                    "                            <div class=\"chk_title p_color\">가능</div>\n" +
                    "                            <div class=\"chk_detail\">비수술 중에서 치료가능 범위가 가장 넓은 경우에 가능합니다.<br>\n" +
                    "                                증상을 유발하는 대부분의 자궁근종(약 95%)이거나 수술 경험이 많아 복강 내 유착이<br>\n" +
                    "                                우려될 경우 추천합니다.\n" +
                    "                            </div>\n" +
                    "                            <div class=\"chk_title p_color\">고려</div>\n" +
                    "                            <div class=\"chk_detail\">시술 부담이 따르는 경우, 자궁근종의 크기가 10cm보다 훨씬 큰 경우거나 점막하근종이<br>\n" +
                    "                                6cm 이상인 경우 충분히 상담한 후 결정합니다.\n" +
                    "                            </div>\n" +
                    "                            <div class=\"chk_title p_color\">불가</div>\n" +
                    "                            <div class=\"chk_detail\">현재 임신 중인 경우거나 타 골반질환(암, 골반염)이 있는 경우, 그리고 악성 종양일 경우<br>\n" +
                    "                                불가능합니다.\n" +
                    "                            </div>\n" +
                    "                        </div>\n" +
                    "                    </div>\n" +
                    "                </div>\n" +
                    "            </div>\n" +
                    "        </div>" +
                    "" ;
                break;
        }

        dataListID.html(insertData);
    }

    let checkMedicalScroll = $(document).scrollTop();

    function medical_close(){
        // 변수 관리
        let modal_wrap = document.getElementById('medical_modal_wrap');
        let modal_view = document.getElementById('medical_view');

        // 실행
        modal_wrap.classList.remove('on');
        $('html, body').css({'overflow': '', 'height': ''});
        window.scrollTo(0,checkMedicalScroll);
        setTimeout(function() {
            modal_wrap.style.display = 'none';
            modal_view.style.display = 'none';
        }, 300);
    }

    function medical_modal_open(obj) {
        // 변수 관리
        let modal_wrap = document.getElementById('medical_modal_wrap');
        let modal_wrap_jquery = $('#medical_modal_wrap');
        let modal_close = document.getElementById("medical_close");
        let modal_view = document.getElementById('medical_view');

        // 실행 및 재실행
        if( modal_wrap.style.display == 'block'){

            modal_wrap.classList.remove('on');

            modal_wrap.style.display = 'none';
            modal_view.style.display = 'none';

            setTimeout(function() {
                modal_wrap.style.display = 'block';
                modal_view.style.display = 'block';
            }, 100);

        }else{
            modal_wrap.style.display = 'block';
            modal_view.style.display = 'block';
        }

        // 랜더링
        setTimeout(function() {
            modal_wrap.classList.add('on');
        }, 300);
        setTimeout(function() {
            medicalView(obj);
        }, 500);

        // 기능추가: 닫기
        modal_close.onclick = function() {
            medical_close(obj);
        };
        window.onclick = function(event) {
            if (event.target == modal_wrap) {
                medical_close(obj);
            }
        }

        // 기능추가: 스크롤 기능 막기
        checkMedicalScroll = $(document).scrollTop();
        $('html, body').css({'overflow': 'hidden', 'height': '100%'});
        modal_wrap_jquery.on('scroll touchmove mousewheel', function(event) {
            if (event.target != modal_wrap) {
                return true;
            }else{
                event.preventDefault();
                event.stopPropagation();
                return false;
            }
        });

    }


    $(document).ready(function(){

        let maskWidth = window.document.body.clientWidth;
        let scrollMove = $(window).scrollTop();
        let scrollOuter = $('.outer_tab').offset();
        let scrollTab = $('#tab_cont01').offset();
        let scrollLast = scrollMove;
        let scrollHeight = $(document).height() - $(window).height();
        let splitUrl = window.location.href.split('/');
        let state = splitUrl[splitUrl.length - 1];

        if(scrollMove > scrollOuter.top - 80){
            $('.outer_tab').addClass('sticky');
        }else{
            $('.outer_tab').removeClass('sticky');
        }

        //  2021-07-15: 헤더 고려한 스크롤 크기 조절
        let scrollHead = 160;
        if(maskWidth <= 1140){
            scrollHead = 70;
        }

        // 2021-07-15: 헤더 고려한 스크롤 크기 조절
        $(window).scroll(function (){
            scrollMove = $(window).scrollTop();
            scrollOuter = $('.outer_tab').offset();

            // 헤더 고려한 스크롤 크기 조절
            maskWidth = window.document.body.clientWidth;
            if(maskWidth <= 1140){
                scrollHead = 70;
            }else{
                scrollHead = 160;
            }

            // sticky 처리 확인
            if(scrollMove > scrollOuter.top - 90){
                $('.outer_tab').addClass('sticky');
            }else{
                $('.outer_tab').removeClass('sticky');
            }

            // tab button class 추가
            $('.tab02 button').removeClass('current');

            scrollHeight = $(document).height() - $(window).height();
            switch(state){
                case "02.php":
                    if(scrollMove < $('#tab_cont02').offset().top - scrollHead){
                        $('.tab02 button[data-tab=tab_cont01]').addClass('current');
                    }else if(scrollMove < $('#tab_cont06').offset().top - scrollHead) {
                        $('.tab02 button[data-tab=tab_cont02]').addClass('current');
                    }else if(scrollMove < $('#tab_cont10').offset().top - scrollHead && Math.round(scrollMove) < scrollHeight){
                        $('.tab02 button[data-tab=tab_cont06]').addClass('current');
                    }else{
                        $('.tab02 button[data-tab=tab_cont10]').addClass('current');
                    }
                    break;
                case "04.php":
                    if(scrollMove < $('#tab_cont02').offset().top - scrollHead){
                        $('.tab02 button[data-tab=tab_cont01]').addClass('current');
                    }else if(scrollMove < $('#tab_cont03').offset().top - scrollHead){
                        $('.tab02 button[data-tab=tab_cont02]').addClass('current');
                    }else if(scrollMove < $('#tab_cont06').offset().top - scrollHead && Math.round(scrollMove) < scrollHeight){
                        $('.tab02 button[data-tab=tab_cont03]').addClass('current');
                    }else{
                        $('.tab02 button[data-tab=tab_cont06]').addClass('current');
                    }
                    break;
                case "05.php":
                    if(scrollMove < $('#tab_cont02').offset().top - scrollHead){
                        $('.tab02 button[data-tab=tab_cont01]').addClass('current');
                    }else if(scrollMove < $('#tab_cont05').offset().top - scrollHead && Math.round(scrollMove) < scrollHeight){
                        $('.tab02 button[data-tab=tab_cont02]').addClass('current');
                    }else{
                        $('.tab02 button[data-tab=tab_cont05]').addClass('current');
                    }
                    break;
                case "06.php":
                    if(scrollMove < $('#tab_cont02').offset().top - scrollHead){
                        $('.tab02 button[data-tab=tab_cont01]').addClass('current');
                    }else if(scrollMove < $('#tab_cont03').offset().top - scrollHead && Math.round(scrollMove) < scrollHeight){
                        $('.tab02 button[data-tab=tab_cont02]').addClass('current');
                    }else{
                        $('.tab02 button[data-tab=tab_cont03]').addClass('current');
                    }
                    break;
                case "07.php":
                    if(scrollMove < $('#tab_cont02').offset().top - scrollHead){
                        $('.tab02 button[data-tab=tab_cont01]').addClass('current');
                    }else if(scrollMove < $('#tab_cont04').offset().top - scrollHead){
                        $('.tab02 button[data-tab=tab_cont02]').addClass('current');
                    }else if(scrollMove < $('#tab_cont06').offset().top - scrollHead && Math.round(scrollMove) < scrollHeight){
                        $('.tab02 button[data-tab=tab_cont04]').addClass('current');
                    }else{
                        $('.tab02 button[data-tab=tab_cont06]').addClass('current');
                    }
                    break;
            }

            // sticky 위치 변경
            let checkUpwheel = false;

            if(scrollMove - scrollLast < 0) {
                checkUpwheel = true;
            }

            scrollLast = scrollMove;

            if(scrollMove > 1000 && !checkUpwheel){
                $('.outer_tab.sticky > div[class^="tab"]').css('top','0');
            }else{
                $('.outer_tab.sticky > div[class^="tab"]').css('top','');
            }

            // 한국알콜산업 넣기
            if($(".tab_content.on .pic_img").length){
                let transNum = $(".tab_picture").offset().top - $(window).scrollTop();

                if(maskWidth > 1140) {
                    if(transNum > 400){
                        transNum = 0;
                    }else if(transNum < -350){
                        transNum = -75;
                    }else{
                        transNum = Math.round(transNum / 10) - 40;
                    }

                    $(".tab_content.on .pic_img:nth-child(1)").css('bottom', 'calc(0% - ' + Math.round(-transNum * 2) + 'px)');
                    $(".tab_content.on .pic_img:nth-child(2)").css('bottom', 'calc(30% - ' + Math.round(-transNum) + 'px)');
                    $(".tab_content.on .pic_img:nth-child(3)").css('bottom', 'calc(15% + ' + Math.round(-transNum) + 'px)');

                }else{
                    $(".tab_content .pic_img:nth-child(1)").css('bottom','');
                    $(".tab_content .pic_img:nth-child(2)").css('bottom','');
                    $(".tab_content .pic_img:nth-child(3)").css('bottom','');
                }

            }else{
                $(".tab_content .pic_img:nth-child(1)").css('bottom','');
                $(".tab_content .pic_img:nth-child(2)").css('bottom','');
                $(".tab_content .pic_img:nth-child(3)").css('bottom','');
            }
        })


        // 스크롤바 이동시 버튼 active
        // 2021-07-15: 헤더 고려한 스크롤 크기 조절
        $('.tab02 button').on('click',function(){
            $('.tab02 button').removeClass('current');
            $(this).addClass('current');

            // 헤더 고려한 스크롤 크기 조절
            maskWidth = window.document.body.clientWidth;
            if(maskWidth <= 1140){
                scrollHead = 70;
            }else{
                scrollHead = 160;
            }

            scrollHeight = $(document).height() - $(window).height();

            switch(state){
                case "02.php":
                    switch(this.getAttribute('data-tab')){
                        case 'tab_cont01':
                            scrollTab = $('#tab_cont01').offset();
                            break;
                        case 'tab_cont02':
                            scrollTab = $('#tab_cont02').offset();
                            break;
                        case 'tab_cont06':
                            scrollTab = $('#tab_cont06').offset();
                            break;
                        case 'tab_cont10':
                            scrollTab = $('#tab_cont10').offset();
                            break;
                    }
                    break;
                case "04.php":
                    switch(this.getAttribute('data-tab')){
                        case 'tab_cont01':
                            scrollTab = $('#tab_cont01').offset();
                            break;
                        case 'tab_cont02':
                            scrollTab = $('#tab_cont02').offset();
                            break;
                        case 'tab_cont03':
                            scrollTab = $('#tab_cont03').offset();
                            break;
                        case 'tab_cont06':
                            scrollTab = $('#tab_cont06').offset();
                            break;
                    }
                    break;
                case "05.php":
                    switch(this.getAttribute('data-tab')){
                        case 'tab_cont01':
                            scrollTab = $('#tab_cont01').offset();
                            break;
                        case 'tab_cont02':
                            scrollTab = $('#tab_cont02').offset();
                            break;
                        case 'tab_cont05':
                            scrollTab = $('#tab_cont05').offset();
                            break;
                    }
                    break;
                case "06.php":
                    switch(this.getAttribute('data-tab')){
                        case 'tab_cont01':
                            scrollTab = $('#tab_cont01').offset();
                            break;
                        case 'tab_cont02':
                            scrollTab = $('#tab_cont02').offset();
                            break;
                        case 'tab_cont03':
                            scrollTab = $('#tab_cont03').offset();
                            break;
                    }
                    break;
                case "07.php":
                    switch(this.getAttribute('data-tab')){
                        case 'tab_cont01':
                            scrollTab = $('#tab_cont01').offset();
                            break;
                        case 'tab_cont02':
                            scrollTab = $('#tab_cont02').offset();
                            break;
                        case 'tab_cont04':
                            scrollTab = $('#tab_cont04').offset();
                            break;
                        case 'tab_cont06':
                            scrollTab = $('#tab_cont06').offset();
                            break;
                    }
                    break;
            }

            $('html, body').animate({scrollTop : scrollTab.top - scrollHead + 1}, 400);

            // sticky 위치 변경 (애니메이션 때문에 제대로 측정이 안되서 인터발 추가)
            setTimeout(function() {
                scrollMove = $(window).scrollTop();

                let checkUpwheel = false;

                if (scrollMove - scrollLast < 0) {
                    checkUpwheel = true;
                }

                scrollLast = scrollMove;

                if (scrollMove > 1000 && !checkUpwheel) {
                    $('.outer_tab.sticky > div[class^="tab"]').css('top', '0');
                } else {
                    $('.outer_tab.sticky > div[class^="tab"]').css('top', '');
                }
            },400);
        });

        // 2021-07-15: 돋보기 확대 확인 -> click으로 변경
        $('.mag_word').on('click',function(){
            $('.mag_word').removeClass('active');
            $(this).addClass('active');
        });

        // 체크 박스 변화 감지
        $('.tag_checkbox').on('change',function(){
            let checkNum = $('.tag_checkbox:checked').length;
            if(checkNum >= 3){
                $('.img_bg').addClass('open');
            }else{
                $('.img_bg').removeClass('open');
            }
        });

        // 접이식 버튼 형태 살리기
        $('.card_more_button').on('click',function(){
            if($(this).hasClass('open')){
                $(this).removeClass('open');
                $(this).siblings('.card_more_list').hide();
                $(this).text('더 보기');
            }else{
                $(this).addClass('open');
                $(this).siblings('.card_more_list').show();
                $(this).text('접기');
            }
        });

        // 질문사항 탭기능 사용하기
        $('.list_head').on('click',function(){
            if($(this).hasClass('active')){
                $(this).removeClass('active');
                $(this).siblings('.list_body').slideUp();
            }else{
                $(this).addClass('active');
                $(this).siblings('.list_body').slideDown();
            }
        });

    });

</script>