<?php
    include_once('../head.php');
?>

<style>
    @import url('https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css');
    
    /* keyframe */
    @keyframes goodVesselValveTopLeft { 0% { d: path('M20.1162 160.727C20.1162 160.727 59.5374 155.141 73.1343 131.891C86.7313 108.641 97.8828 123.114 76.7222 148.454C53.1101 176.727 17.5586 185.397 17.5586 185.397L20.1162 160.727Z') } 100% { d: path('M18.5632 159.063C18.5632 159.063 50.5541 153.723 61.5874 131.497C72.6207 109.27 81.6692 123.107 64.4965 147.33C45.3359 174.357 16.4844 182.643 16.4844 182.643L18.5632 159.063Z') } }
    @keyframes goodVesselValveBottomLeft { 0% { d: path('M30.5215 319.58C30.5215 319.58 69.176 316.567 84.1215 288.473C96.2488 265.68 106.446 278.177 87.8033 305.807C69.1578 333.447 34.7063 350.72 34.7063 350.72L30.5215 319.58Z') } 100% { d: path('M28.0586 321.48C28.0586 321.48 58.2253 318.65 69.8889 292.273C79.3525 270.87 87.3101 282.603 72.7616 308.55C58.2101 334.503 31.3222 350.723 31.3222 350.723L28.0586 321.48Z') } }
    @keyframes goodVesselValveBottomRight { 0% { d: path('M166.773 319.914C166.773 319.914 126.043 318.427 113.173 288.807C101.855 262.757 89.6428 280.337 109.794 306.807C130.222 333.641 166.773 352.034 166.773 352.034V319.914Z') } 100% { d: path('M170.013 322.177C170.013 322.177 133.643 320.854 122.152 294.537C112.046 271.387 103.449 285.09 119.134 310.534C134.407 335.304 170.013 350.724 170.013 350.724V322.177Z') } }
    @keyframes goodVesselValveTopRight { 0% { d: path('M154.725 160.53C154.725 160.53 117.959 156.347 104.21 132.223C90.8585 108.797 79.7676 122.813 100.616 148.467C123.877 177.09 154.025 183.817 154.025 183.817L154.725 160.53Z') } 100% { d: path('M155 158.764C155 158.764 126.37 154.85 115.715 131.744C105.367 109.307 96.6969 122.78 112.879 147.337C130.933 174.737 154.403 181.107 154.403 181.107L155 158.764Z') } }
    @keyframes badVesselValveTopLeft { 0% { d: path('M26.6123 140.422C26.6123 140.422 36.1487 149.189 48.476 155.765C60.8032 162.342 69.2942 173.075 71.5033 180.312C74.0608 188.702 75.6911 200.849 67.3154 187.949C58.9396 175.049 33.5911 155.502 19.1699 161.375L26.6123 140.422Z') } 100% { d: path('M26.6123 140.422C26.6123 140.422 36.1487 150.602 48.476 158.239C60.8032 165.875 69.2942 178.339 71.5033 186.742C74.0608 196.482 75.6911 210.589 67.3154 195.612C58.9427 180.635 33.5911 157.935 19.1699 164.755L26.6123 140.422Z') } }
    @keyframes badVesselValveBottomRight { 0% { d: path('M144.504 255.826C144.504 255.826 134.283 262.26 124.258 269.836C110.328 280.366 107.271 288.283 104.228 296.716C100.561 306.886 102.852 317.506 109.634 304.353C117.501 289.093 138.04 270.36 153.765 272.473L144.504 255.826Z') } 100% { d: path('M145.857 255.826C145.857 255.826 137.13 263.75 128.572 273.08C116.678 286.05 114.066 295.8 111.472 306.186C108.342 318.71 110.296 331.793 116.087 315.593C122.803 296.8 140.342 273.726 153.766 276.33L145.857 255.826Z') } }
    @keyframes badVesselValveTopRight { 0% { d: path('M159.479 131.891C159.479 131.891 149.257 138.324 139.233 145.901C125.303 156.431 122.245 164.347 119.203 172.781C115.536 182.951 117.827 193.571 124.609 180.417C132.475 165.157 153.015 146.424 168.739 148.537L159.479 131.891Z') } 100% { d: path('M159.479 131.891C159.479 131.891 149.257 139.151 139.233 147.704C125.303 159.591 122.245 168.527 119.203 178.047C115.536 189.527 117.827 201.517 124.609 186.671C132.475 169.447 153.015 148.301 168.739 150.684L159.479 131.891Z') } }
    @keyframes badVesselValveBottomLeft { 0% { d: path('M41.5847 265.68C41.5847 265.68 49.7544 274.446 60.315 281.023C70.8756 287.6 78.1484 298.333 80.0423 305.57C82.2332 313.96 83.6302 326.106 76.4544 313.206C69.2817 300.306 47.5635 280.76 35.209 286.633L41.5847 265.68Z') } 100% { d: path('M41.5847 265.68C41.5847 265.68 49.7544 275.806 60.315 283.4C70.8756 290.993 78.1484 303.393 80.0423 311.753C82.2332 321.443 83.6302 335.473 76.4544 320.576C69.2817 305.68 47.5635 283.1 35.209 289.883L41.5847 265.68Z') } }
    @keyframes arrowUp { 0% { opacity: 1; transform: translateY(0); } 70% { transform: translateY(-32%); } 100% { opacity: 0; transform: translateY(-32%); } }
    @keyframes arrowReturn { 0% { opacity: 1; } 70% { opacity: 0; } 100% { opacity: 0; } }
    @keyframes arrowDown { 0% { opacity: 1; transform: translateY(0) rotate(180deg) scaleX(-1); } 70% { transform: translateY(32%) rotate(180deg) scaleX(-1); } 100% { opacity: 0; transform: translateY(32%) rotate(180deg) scaleX(-1); } }
    @keyframes goodCell1 { 0% { opacity: 1; transform: translate(0, 0) rotate(28deg); } 60% { opacity: 1; transform: translate(120%, -120%) rotate(28deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(120%, -240%) rotate(28deg); } }
    @keyframes goodCell2 { 0% { opacity: 1; transform: translate(0, 0) rotate(-36deg); } 60% { opacity: 1; transform: translate(140%, -330%) rotate(-36deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(140%, -660%) rotate(-36deg); } }
    @keyframes goodCell3 { 0% { opacity: 1; transform: translate(0, 0) rotate(40deg); } 50% { opacity: 1; } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(200%, -800%) rotate(40deg); } }
    @keyframes goodCell4 { 0% { opacity: 1; transform: translate(0, 0); } 25% { opacity: 1; transform: translate(-110%, 160%); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(120%, -1080%); } }
    @keyframes goodCell5 { 0% { opacity: 1; transform: translate(0, 0) rotate(20deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-130%, -1060%) rotate(20deg); } }
    @keyframes goodCell6 { 0% { opacity: 1; transform: translate(0, 0) rotate(-48deg); } 25% { opacity: 1; transform: translate(92%, -200%) rotate(-48deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(92%, -1320%) rotate(-48deg); } }
    @keyframes goodCell7 { 0% { opacity: 1; transform: translate(0, 0) rotate(36deg); } 60% { opacity: 1; transform: translate(-200%, -500%) rotate(36deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-200%, -1020%) rotate(36deg); } }
    @keyframes goodCell8 { 0% { opacity: 1; transform: translate(0, 0) rotate(26deg); } 25% { opacity: 1; transform: translate(-165%, -148%) rotate(26deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-165%, -1220%) rotate(26deg); } }
    @keyframes goodCell9 { 0% { opacity: 1; transform: translate(0, 0); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-60%, -660%); } }
    @keyframes goodCell10 { 0% { opacity: 1; transform: translate(0, 0) rotate(-36deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-80%, -140%) rotate(-36deg); } }
    @keyframes goodCell11 { 0% { opacity: 1; transform: translate(0, 0) rotate(16deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-280%, -400%) rotate(16deg); } }
    @keyframes goodCell12 { 0% { opacity: 1; transform: translate(0, 0) rotate(-24deg); } 40% { opacity: 1; transform: translate(120%, 220%) rotate(-24deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-120%, -820%) rotate(-24deg); } }
    @keyframes goodCell13 { 0% { opacity: 1; transform: translate(0, 0) rotate(-12deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(280%, -400%) rotate(-12deg); } }
    @keyframes badCell1 { 0% { opacity: 1; transform: translate(0, 0) rotate(28deg); } 20% { transform: translate(-30%, 190%) rotate(28deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-60%, 1460%) rotate(28deg); } }
    @keyframes badCell2 { 0% { opacity: 1; transform: translate(0, 0) rotate(-36deg); } 20% { transform: translate(120%, 260%) rotate(-36deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(150%, 1200%) rotate(-36deg); } }
    @keyframes badCell3 { 0% { opacity: 1; transform: translate(0, 0) rotate(40deg); } 20% { transform: translate(20%, 360%) rotate(40deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(200%, 1200%) rotate(40deg); } }
    @keyframes badCell4 { 0% { opacity: 1; transform: translate(0, 0) rotate(-14deg); } 20% { transform: translate(20%, 60%) rotate(-14deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(160%, 460%) rotate(-14deg); } }
    @keyframes badCell5 { 0% { opacity: 1; transform: translate(0, 0) rotate(20deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-10%, 600%) rotate(20deg); } }
    @keyframes badCell6 { 0% { opacity: 1; transform: translate(0, 0) rotate(-48deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(220%, 240%) rotate(-48deg); } }
    @keyframes badCell7 { 0% { opacity: 1; transform: translate(0, 0) rotate(36deg); } 40% { transform: translate(-180%, 460%) rotate(36deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-320%, 1040%) rotate(36deg); } }
    @keyframes badCell8 { 0% { opacity: 1; transform: translate(0, 0) rotate(26deg); } 40% { transform: translate(-120%, 300%) rotate(26deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-170%, 920%) rotate(26deg); } }
    @keyframes badCell9 { 0% { opacity: 1; transform: translate(0, 0) rotate(-14deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-170%, 240%) rotate(-14deg); } }
    @keyframes badCell10 { 0% { opacity: 1; transform: translate(0, 0) rotate(-36deg); } 20% { transform: translate(-50%, 260%) rotate(-36deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-120%, 1800%) rotate(-36deg); } }
    @keyframes badCell11 { 0% { opacity: 1; transform: translate(0, 0) rotate(16deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-10%, 1440%) rotate(16deg); } }
    @keyframes badCell12 { 0% { opacity: 1; transform: translate(0, 0) rotate(-24deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(-170%, 1100%) rotate(-24deg); } }
    @keyframes badCell13 { 0% { opacity: 1; transform: translate(0, 0) rotate(-12deg); } 40% { transform: translate(100%, 460%) rotate(-12deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(300%, 1140%) rotate(-12deg); } }
    @keyframes badCell14 { 0% { opacity: 1; transform: translate(0, 0); } 30% { transform: translate(120%, 500%); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(150%, 1800%); } }
    @keyframes badCell15 { 0% { opacity: 1; transform: translate(0, 0) rotate(20deg); } 80% { opacity: 1; } 100% { opacity: 0; transform: translate(120%, 70%) rotate(20deg); } }

    /* reset */
    h1, h2, h3, h4, p, b { line-height: 1; }
    b { font-weight: 700; }
    img { width: 100%; }
    button { background: unset; outline: unset; font-family: Pretendard, -apple-system, BlinkMacSystemFont, system-ui, Roboto, 'Helvetica Neue', 'Segoe UI', 'Apple SD Gothic Neo', 'Noto Sans KR', 'Malgun Gothic', sans-serif; }
    .underline { text-decoration: underline; text-underline-position: under; }
    .m_br { display: none; }

    /* fieldIndex */
    .fieldIndex { position: relative; z-index: 1; }
    .fieldIndex .outer { position: fixed; top: 14vh; padding: 20px 12px; background: rgba(255, 255, 255, 0.9); border-radius: 16px; box-shadow: 4px 4px 4px rgba(0, 0, 0, 0.12); left: -2rem; transform: translateX(-1%); }
    .fieldIndex #inner { margin-left: 3rem; border-left: 2px solid #e05d19; padding: 0.25rem 0.8rem; display: flex; flex-direction: column; gap: 6px; }
    .fieldIndex #inner.fixed { position: fixed; top: 112px; }
    .fieldIndex .item { display: block; color: #333333; font-size: 0.925rem; transition: all 0.125s ease 0s; }
    .fieldIndex .item:hover, .fieldIndex .item.active { color: #000000; font-size: 1.04rem; font-weight: bold; }

    /* global */
    .medicalField { margin-top: 74px; width: 100%; font-family: Pretendard, -apple-system, BlinkMacSystemFont, system-ui, Roboto, 'Helvetica Neue', 'Segoe UI', 'Apple SD Gothic Neo', 'Noto Sans KR', 'Malgun Gothic', sans-serif; }
    .medicalField section { position: relative; padding: 12vh 0; min-height: 72vh; display: flex; align-items: center; flex-direction: column; justify-content: center; }
    .medicalField section .bg { position: absolute; left: 0; top: 0; right: 0; bottom: 0; background-size: cover; background-repeat: no-repeat; background-attachment: fixed; background-position: 100% 100%; }
    .medicalField section .title { position: relative; width: 100%; display: flex; }
    .medicalField section .title h1 { position: relative; margin-bottom: 80px; padding-left: 17%; padding-bottom: 6px; border-bottom: 1px solid #333333; font-size: 48px; color: #000000; }
    .medicalField section .title h1:after { content: ''; position: absolute; bottom: -5px; right: 0; width: 72px; height: 5px; background-color: #333333; }
    .medicalField section .content { padding: 0 17%; width: 100%; border-radius: 12px; }
    .medicalField section .content .desc h1 { position: relative; left: -1px; margin-bottom: 42px; display: inline-block; font-size: 28px; font-weight: bold; color: #000000; }
    .medicalField section .content .desc h1:before, .medicalField section .content .desc h1:after { content: ''; position: absolute; width: 20px; height: 20px; background: url("https://cheongmac.blob.core.windows.net/common/ic_reset_comma.svg") no-repeat center center/cover; filter: opacity(0.5) drop-shadow(0 0 0 black) brightness(0.5); }
    .medicalField section .content .desc h1:before { top: -12px; left: -24px; }
    .medicalField section .content .desc h1:after { top: -10px; right: -24px; transform: rotate(-180deg); }
    .medicalField section .content .desc h1 .smaller { font-size: 16px; font-weight: 200; }
    .medicalField section .content .desc p { margin-bottom: 12px; font-size: 22px; letter-spacing: -0.02em; }
    .medicalField section .content .desc p.leftSpacing { padding-left: 1px; }
    .medicalField section .content .desc p b { margin-right: 2px; font-size: 23px; }
    .medicalField section .content .detail { margin-top: 80px; width: 88%; }
    .medicalField section .content .imageContent { margin-top: 40px; width: 50%; }

    /* section 1 */
    .medicalField #section1 .bg { background-image: url('../images/03/03_section1_bg.png'); }
    .medicalField #section1 .introduce { position: relative; padding-left: 17%; width: 100%; }
    .medicalField #section1 .introduce h1 { margin-bottom: 28px; font-size: 58px; line-height: 1.17; color: #000000; }
    .medicalField #section1 .introduce p { margin-bottom: 8px; font-size: 24px; letter-spacing: -0.012em; }
    .medicalField #section1 .introduce p b { font-size: 25px; font-weight: 600; color: #111111; }

    /* section 2 */
    .medicalField #section2 .bg { background-image: url('../images/03/03_section2_bg.png'); }
    .medicalField #section2 .detail { display: flex; align-items: center; gap: 16px; }
    .medicalField #section2 .detail .vessel { position: relative; display: flex; width: 14%; overflow: hidden; }
    .medicalField #section2 .detail .vessel_detail { margin-right: 2%; width: 50%; }
    .medicalField #section2 .detail .vessel_detail img { height: 100%; object-fit: contain; }
    .medicalField #section2 .detail .vessel .good path:nth-child(3), .medicalField #section2 .detail .vessel .good path:nth-child(4), .medicalField #section2 .detail .vessel .good path:nth-child(5), .medicalField #section2 .detail .vessel .good path:nth-child(6) { fill: #94D8F5; }
    .medicalField #section2 .detail .vessel .good path:nth-child(3) { d: path('M20.1162 160.727C20.1162 160.727 59.5374 155.141 73.1343 131.891C86.7313 108.641 97.8828 123.114 76.7222 148.454C53.1101 176.727 17.5586 185.397 17.5586 185.397L20.1162 160.727Z'); animation: goodVesselValveTopLeft 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .good path:nth-child(4) { d: path('M30.5215 319.58C30.5215 319.58 69.176 316.567 84.1215 288.473C96.2488 265.68 106.446 278.177 87.8033 305.807C69.1578 333.447 34.7063 350.72 34.7063 350.72L30.5215 319.58Z'); animation: goodVesselValveBottomLeft 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .good path:nth-child(5) { d: path('M166.773 319.914C166.773 319.914 126.043 318.427 113.173 288.807C101.855 262.757 89.6428 280.337 109.794 306.807C130.222 333.641 166.773 352.034 166.773 352.034V319.914Z'); animation: goodVesselValveBottomRight 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .good path:nth-child(6) { d: path('M154.725 160.53C154.725 160.53 117.959 156.347 104.21 132.223C90.8585 108.797 79.7676 122.813 100.616 148.467C123.877 177.09 154.025 183.817 154.025 183.817L154.725 160.53Z'); animation: goodVesselValveTopRight 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(3), .medicalField #section2 .detail .vessel .bad path:nth-child(4), .medicalField #section2 .detail .vessel .bad path:nth-child(5), .medicalField #section2 .detail .vessel .bad path:nth-child(6) { fill: #94D8F5; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(3) { d: path('M26.6123 140.422C26.6123 140.422 36.1487 149.189 48.476 155.765C60.8032 162.342 69.2942 173.075 71.5033 180.312C74.0608 188.702 75.6911 200.849 67.3154 187.949C58.9396 175.049 33.5911 155.502 19.1699 161.375L26.6123 140.422Z'); animation: badVesselValveTopLeft 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(4) { d: path('M144.504 255.826C144.504 255.826 134.283 262.26 124.258 269.836C110.328 280.366 107.271 288.283 104.228 296.716C100.561 306.886 102.852 317.506 109.634 304.353C117.501 289.093 138.04 270.36 153.765 272.473L144.504 255.826Z'); animation: badVesselValveBottomRight 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(5) { d: path('M159.479 131.891C159.479 131.891 149.257 138.324 139.233 145.901C125.303 156.431 122.245 164.347 119.203 172.781C115.536 182.951 117.827 193.571 124.609 180.417C132.475 165.157 153.015 146.424 168.739 148.537L159.479 131.891Z'); animation: badVesselValveTopRight 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(6) { d: path('M41.5847 265.68C41.5847 265.68 49.7544 274.446 60.315 281.023C70.8756 287.6 78.1484 298.333 80.0423 305.57C82.2332 313.96 83.6302 326.106 76.4544 313.206C69.2817 300.306 47.5635 280.76 35.209 286.633L41.5847 265.68Z'); animation: badVesselValveBottomLeft 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .goodArrowUp { position: absolute; width: 7%; }
    .medicalField #section2 .detail .vessel .goodArrowUp path { d: path('M14 15.3L8.56 0L0 19.11C0 19.11 2.37 14.87 6.25 13.84L5.53 32H12.57L8.4 13.61C11.97 13.67 14 15.3 14 15.3Z'); fill: #ffffff; }
    .medicalField #section2 .detail .vessel .goodArrowUp._1, .medicalField #section2 .detail .vessel .goodArrowUp._2, .medicalField #section2 .detail .vessel .goodArrowUp._3 { animation: arrowUp 1.5s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .goodArrowUp._1 { left: 41%; top: 16%; }
    .medicalField #section2 .detail .vessel .goodArrowUp._2 { left: 38%; top: 49%; }
    .medicalField #section2 .detail .vessel .goodArrowUp._3 { left: 46%; bottom: 13%; }
    .medicalField #section2 .detail .vessel .goodArrowReturn { position: absolute; width: 14%; }
    .medicalField #section2 .detail .vessel .goodArrowReturn path { d: path('M17.34 18.22L5.56 0L24.67 8.89C24.67 8.89 21.09 8.87 18.69 10.27C21.03 11.63 27.21 15.66 27.93 20.75C28.8 26.99 22.53 30.41 17.6 31.38C13.13 32.26 6.3 32.74 0 28.97L3.22 26.93C3.22 26.93 7.03 29.67 12.27 29.37C17.51 29.07 20.73 28.41 23.35 25.42C25.97 22.43 25.22 19.02 22.04 15.57C20.4 13.79 18.59 12.44 17.23 11.56C17.23 11.54 15.17 13.71 17.34 18.22Z'); fill: #ffffff; }
    .medicalField #section2 .detail .vessel .goodArrowReturn._1, .medicalField #section2 .detail .vessel .goodArrowReturn._2 { animation: arrowReturn 1.5s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .goodArrowReturn._1 { left: 19%; bottom: 29%; transform: scaleX(-1); }
    .medicalField #section2 .detail .vessel .goodArrowReturn._2 { right: 26%; bottom: 29%; }
    .medicalField #section2 .detail .vessel .badArrowUp { position: absolute; width: 7%; }
    .medicalField #section2 .detail .vessel .badArrowUp path { d: path('M14 15.3L8.56 0L0 19.11C0 19.11 2.37 14.87 6.25 13.84L5.53 32H12.57L8.4 13.61C11.97 13.67 14 15.3 14 15.3Z'); fill: #ffffff; }
    .medicalField #section2 .detail .vessel .badArrowUp._1, .medicalField #section2 .detail .vessel .badArrowUp._2, .medicalField #section2 .detail .vessel .badArrowUp._3 { transform: rotate(180deg) scaleX(-1); animation: arrowDown 1.5s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .badArrowUp._1 { left: 38%; top: 24%; }
    .medicalField #section2 .detail .vessel .badArrowUp._2 { left: 47%; bottom: 39%; }
    .medicalField #section2 .detail .vessel .badArrowUp._3 { left: 43%; bottom: 11%; }
    .medicalField #section2 .detail .vessel .goodCell { position: absolute; width: 10%; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(1) { d: path('M9 10.0309C4.56 10.0309 0.87 7.84094 0.14 4.96094C0.05 5.30094 0 5.64094 0 6.00094C0 9.31094 4.03 12.0009 9 12.0009C13.97 12.0009 18 9.31094 18 6.00094C18 5.64094 17.95 5.30094 17.86 4.96094C17.13 7.84094 13.44 10.0309 9 10.0309Z'); fill: #EE3031; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(2) { d: path('M9.00062 10.03C13.4406 10.03 17.1306 7.84 17.8606 4.96C17.1306 2.14 13.4406 0 9.00062 0C4.56062 0 0.870625 2.14 0.140625 4.96C0.870625 7.84 4.56062 10.03 9.00062 10.03Z'); fill: #F05757; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(3) { d: path('M9.01914 7.20953C11.5873 7.20953 13.6691 5.99175 13.6691 4.48953C13.6691 2.98732 11.5873 1.76953 9.01914 1.76953C6.45102 1.76953 4.36914 2.98732 4.36914 4.48953C4.36914 5.99175 6.45102 7.20953 9.01914 7.20953Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(4) { d: path('M2.78922 5.54039C2.977 5.54039 3.12922 5.39712 3.12922 5.22039C3.12922 5.04366 2.977 4.90039 2.78922 4.90039C2.60144 4.90039 2.44922 5.04366 2.44922 5.22039C2.44922 5.39712 2.60144 5.54039 2.78922 5.54039Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(5) { d: path('M15.09 7.74937C15.2778 7.74937 15.43 7.60611 15.43 7.42937C15.43 7.25264 15.2778 7.10938 15.09 7.10938C14.9022 7.10938 14.75 7.25264 14.75 7.42937C14.75 7.60611 14.9022 7.74937 15.09 7.74937Z'); fill: #EE3031; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(6) { d: path('M15.6896 6.79039C15.8774 6.79039 16.0296 6.64712 16.0296 6.47039C16.0296 6.29366 15.8774 6.15039 15.6896 6.15039C15.5018 6.15039 15.3496 6.29366 15.3496 6.47039C15.3496 6.64712 15.5018 6.79039 15.6896 6.79039Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .goodCell._1 { top: 20%; left: 28%; transform: rotate(28deg); animation: goodCell1 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._2 { top: 45%; left: 26%; transform: rotate(-36deg); animation: goodCell2 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._3 { top: 55%; left: 21%; transform: rotate(40deg); animation: goodCell3 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._4 { top: 65%; left: 30%; transform: rotate(-14deg); animation: goodCell4 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._5 { top: 53%; right: 41%; transform: rotate(20deg); animation: goodCell5 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._6 { bottom: 11%; left: 34%; transform: rotate(-48deg); animation: goodCell6 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._7 { top: 47%; right: 32%; transform: rotate(36deg); animation: goodCell7 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._8 { bottom: 8%; right: 31%; transform: rotate(26deg); animation: goodCell8 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._9 { top: 40%; right: 48%; animation: goodCell9 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._10 { top: 16%; right: 36%; transform: rotate(-36deg); animation: goodCell10 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._11 { top: 25%; right: 29%; transform: rotate(16deg); animation: goodCell11 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._12 { bottom: 36%; right: 38%; transform: rotate(-24deg); animation: goodCell12 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._13 { top: 28%; left: 18%; transform: rotate(-12deg); animation: goodCell13 3s linear infinite; }
    .medicalField #section2 .detail .vessel .goodCell._1, .medicalField #section2 .detail .vessel .goodCell._2, .medicalField #section2 .detail .vessel .goodCell._3,
    .medicalField #section2 .detail .vessel .goodCell._4, .medicalField #section2 .detail .vessel .goodCell._5, .medicalField #section2 .detail .vessel .goodCell._6,
    .medicalField #section2 .detail .vessel .goodCell._7, .medicalField #section2 .detail .vessel .goodCell._8, .medicalField #section2 .detail .vessel .goodCell._9,
    .medicalField #section2 .detail .vessel .goodCell._10, .medicalField #section2 .detail .vessel .goodCell._11, .medicalField #section2 .detail .vessel .goodCell._12,
    .medicalField #section2 .detail .vessel .goodCell._13 { animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .badCell { position: absolute; width: 10%; }
    .medicalField #section2 .detail .vessel .badCell path:nth-child(1) { d: path('M9 10.0309C4.56 10.0309 0.87 7.84094 0.14 4.96094C0.05 5.30094 0 5.64094 0 6.00094C0 9.31094 4.03 12.0009 9 12.0009C13.97 12.0009 18 9.31094 18 6.00094C18 5.64094 17.95 5.30094 17.86 4.96094C17.13 7.84094 13.44 10.0309 9 10.0309Z'); fill: #EE3031; }
    .medicalField #section2 .detail .vessel .badCell path:nth-child(2) { d: path('M9.00062 10.03C13.4406 10.03 17.1306 7.84 17.8606 4.96C17.1306 2.14 13.4406 0 9.00062 0C4.56062 0 0.870625 2.14 0.140625 4.96C0.870625 7.84 4.56062 10.03 9.00062 10.03Z'); fill: #F05757; }
    .medicalField #section2 .detail .vessel .badCell path:nth-child(3) { d: path('M9.01914 7.20953C11.5873 7.20953 13.6691 5.99175 13.6691 4.48953C13.6691 2.98732 11.5873 1.76953 9.01914 1.76953C6.45102 1.76953 4.36914 2.98732 4.36914 4.48953C4.36914 5.99175 6.45102 7.20953 9.01914 7.20953Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .badCell path:nth-child(4) { d: path('M2.78922 5.54039C2.977 5.54039 3.12922 5.39712 3.12922 5.22039C3.12922 5.04366 2.977 4.90039 2.78922 4.90039C2.60144 4.90039 2.44922 5.04366 2.44922 5.22039C2.44922 5.39712 2.60144 5.54039 2.78922 5.54039Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .badCell path:nth-child(5) { d: path('M15.09 7.74937C15.2778 7.74937 15.43 7.60611 15.43 7.42937C15.43 7.25264 15.2778 7.10938 15.09 7.10938C14.9022 7.10938 14.75 7.25264 14.75 7.42937C14.75 7.60611 14.9022 7.74937 15.09 7.74937Z'); fill: #EE3031; }
    .medicalField #section2 .detail .vessel .badCell path:nth-child(6) { d: path('M15.6896 6.79039C15.8774 6.79039 16.0296 6.64712 16.0296 6.47039C16.0296 6.29366 15.8774 6.15039 15.6896 6.15039C15.5018 6.15039 15.3496 6.29366 15.3496 6.47039C15.3496 6.64712 15.5018 6.79039 15.6896 6.79039Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .badCell._1 { top: 18%; left: 48%; transform: rotate(28deg); animation: badCell1 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._2 { top: 32%; left: 25%; transform: rotate(-36deg); animation: badCell2 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._3 { bottom: 43%; left: 33%; transform: rotate(40deg); animation: badCell3 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._4 { bottom: 35%; left: 28%; transform: rotate(-14deg); animation: badCell4 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._5 { bottom: 28%; left: 42%; transform: rotate(20deg); animation: badCell5 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._6 { bottom: 15%; left: 23%; transform: rotate(-48deg); animation: badCell6 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._7 { top: 46%; right: 18%; transform: rotate(36deg); animation: badCell7 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._8 { bottom: 38%; right: 32%; transform: rotate(26deg); animation: badCell8 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._9 { bottom: 14%; right: 30%; transform: rotate(-14deg); animation: badCell9 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._10 { top: 28%; right: 36%; transform: rotate(-36deg); animation: badCell10 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._11 { top: 40%; right: 45%; transform: rotate(16deg); animation: badCell11 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._12 { bottom: 46%; right: 34%; transform: rotate(-24deg); animation: badCell12 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._13 { bottom: 48%; left: 21%; transform: rotate(-12deg); animation: badCell13 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._14 { top: 22%; left: 27%; animation: badCell14 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._15 { bottom: 7%; left: 31%; transform: rotate(20deg); animation: badCell15 3s linear infinite; }
    .medicalField #section2 .detail .vessel .badCell._1, .medicalField #section2 .detail .vessel .badCell._2, .medicalField #section2 .detail .vessel .badCell._3,
    .medicalField #section2 .detail .vessel .badCell._4, .medicalField #section2 .detail .vessel .badCell._5, .medicalField #section2 .detail .vessel .badCell._6,
    .medicalField #section2 .detail .vessel .badCell._7, .medicalField #section2 .detail .vessel .badCell._8, .medicalField #section2 .detail .vessel .badCell._9,
    .medicalField #section2 .detail .vessel .badCell._10, .medicalField #section2 .detail .vessel .badCell._11, .medicalField #section2 .detail .vessel .badCell._12,
    .medicalField #section2 .detail .vessel .badCell._13, .medicalField #section2 .detail .vessel .badCell._14, .medicalField #section2 .detail .vessel .badCell._15 { animation-delay: 4s; }

    /* section 3 */
    .medicalField #section3 .bg { background-image: url('../images/03/03_section3_bg.png'); }
    .medicalField #section3 .detail { display: flex; }
    .medicalField #section3 .detail .item { position: relative; flex: 1; display: flex; flex-direction: column; align-items: center; transition: all .3s; }
    .medicalField #section3 .detail .item:after { content: ''; position: absolute; top: 0; right: 0; width: 1px; height: 100%; background: rgba(0, 0, 0, .08); }
    .medicalField #section3 .detail .item:last-child:after { content: unset; }
    .medicalField #section3 .detail .item img { width: 66%; aspect-ratio: 1/1; border-radius: 50%; border: 1px solid #ebebeb; }
    .medicalField #section3 .detail .item div { display: flex; flex-direction: column; align-items: center; }
    .medicalField #section3 .detail .item h1 { margin-top: 16px; font-size: 20px; font-weight: bold; }
    .medicalField #section3 .detail .item p { margin-top: 12px; line-break: anywhere; padding: 0 24px; text-align: center; line-height: 1.3; font-size: 16px; color: #333333; }

    /* section 4 */
    .medicalField #section4 .bg { background-image: url('../images/03/03_section4_bg.png'); }
    .medicalField #section4 .bg.sad { background-image: url('../images/03/03_section4_sad_bg.png'); }
    .medicalField #section4 .detail { margin-top: 0; }
    .medicalField #section4 #noticeBox { text-align: center; padding: 20px; font-size: 24px; background-color: #f7f7f7; border-radius: 120px; line-height: 1.3; box-shadow: 0 0 6px rgba(0, 0, 0, .12); }
    .medicalField #section4 #noticeBox .sub { color: #333333; font-size: 19px; }
    .medicalField #section4 #noticeBox .sub b { font-size: 20px; }
    .medicalField #section4 #noticeBox .sub a { color: #e17846; font-size: 22px; font-weight: 700; margin-right: 1px; }
    .medicalField #section4 .symptomBox { margin-top: 32px; display: grid; grid-template-columns: repeat(3, 1fr); justify-items: stretch; gap: 12px; }
    .medicalField #section4 .symptomBox .question { padding: 20px; border: 1px solid rgba(0, 0, 0, 0.2); border-radius: 12px; }
    .medicalField #section4 .symptomBox .question span { margin-bottom: 8px; display: inline-block; width: 20px; height: 20px; background: url("../images/03/03_section4_icon1.svg") no-repeat center center/cover; }
    .medicalField #section4 .symptomBox .question p { text-align: center; font-size: 18px; line-height: 1.3; color: #000000; letter-spacing: -0.02em; }
    .medicalField #section4 .symptomBox .question.on { border: 1px solid #000000; background-color: #f7f7f7; }
    .medicalField #section4 .symptomBox .question.on p { font-weight: 700; }
    .medicalField #section4 .symptomBox .question.on span { background: url("../images/03/03_section4_icon2.svg") no-repeat center center/cover; }

    /* section 5 */
    .medicalField #section5 { padding: 0; min-height: unset; }
    .medicalField #section5 .content .desc p b { letter-spacing: 1px; }
    .medicalField #section5 .content .desc h1 { margin-bottom: 36px; }
    .medicalField #section5 .partition { position: relative; padding: 12vh 0; width: 100%; display: flex; align-items: center; flex-direction: column; justify-content: center; }
    .medicalField #section5 .part1 .bg { background-image: url('../images/03/03_section5_1_bg.png'); }
    .medicalField #section5 .part2 .bg { background-image: url('../images/03/03_section5_2_bg.png'); }
    .medicalField #section5 .part3 .bg { background-image: url('../images/03/03_section5_3_bg.png'); }

    /* section 6 */
    .medicalField #section6 .bg { background-image: url('../images/03/03_section6_bg.png'); }
    .medicalField #section6 .detail { margin-top: 0; display: flex; flex-direction: column; gap: 20px; }
    .medicalField #section6 .list .q { padding-left: 24px; position: relative; cursor: pointer; width: 100%; transition: 0.4s; font-size: 23px; }
    .medicalField #section6 .list .q:before { content: ''; position: absolute; top: 50%; left: 0; transform: translateY(-50%); width: 16px; height: 16px; background: url("../images/03/03_section6_chevron.svg") no-repeat center center/cover; transition: all .3s; }
    .medicalField #section6 .list .active, .medicalField #section6 .list .q:hover { font-size: 24px; font-weight: bold; }
    .medicalField #section6 .list .q.active:before { transform: translateY(-50%) rotate(180deg); }
    .medicalField #section6 .list .a { padding: 0 32px; max-height: 0; overflow: hidden; transition: all 0.3s ease-out; display: inline-flex; flex-direction: column; gap: 10px; font-size: 20px; border-radius: 12px; background: rgba(255, 255, 255, 0.7); }
    .medicalField #section6 .list .a p { font-size: 20px; letter-spacing: -0.01em; }


    @media screen and (max-width: 1920px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.86) translateX(-6%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 72px; font-size: 42px; }
        .medicalField section .content .desc h1 { font-size: 27px; }
        .medicalField section .content .desc p { font-size: 21px; }
        .medicalField section .content .desc p b { font-size: 22px; }
        .medicalField section .content .imageContent { width: 66%; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 48px; line-height: 1.16; }
        .medicalField #section1 .introduce p { font-size: 22px; }
        .medicalField #section1 .introduce p b { font-size: 23px; }

        /* section 3 */
        .medicalField #section3 .detail .item h1 { font-size: 19px; }
        .medicalField #section3 .detail .item p { font-size: 15px; }

        /* section 4 */
        .medicalField #section4 #noticeBox { padding: 18px; font-size: 22px; }
        .medicalField #section4 #noticeBox .sub { font-size: 18px; }
        .medicalField #section4 #noticeBox .sub b { font-size: 19px; }
        .medicalField #section4 #noticeBox .sub a { font-size: 21px; }

        /* section 6 */
        .medicalField #section6 .list .q { font-size: 21px; }
        .medicalField #section6 .list .q:before { width: 15px; height: 15px; }
        .medicalField #section6 .list .active, .medicalField #section6 .list .q:hover { font-size: 22px; }
        .medicalField #section6 .list .a { padding: 0 28px; }
        .medicalField #section6 .list .a p { font-size: 18px; }
    }

    @media screen and (max-width: 1600px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.76) translateX(-14%); padding: 16px 8px; }

        /* global */
        .medicalField section .title h1 { margin-bottom: 68px; font-size: 36px; }
        .medicalField section .content .desc h1 { font-size: 25px; }
        .medicalField section .content .desc p { font-size: 19px; }
        .medicalField section .content .desc p b { font-size: 20px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 41px; line-height: 1.15; }
        .medicalField #section1 .introduce p { font-size: 20px; }
        .medicalField #section1 .introduce p b { font-size: 21px; }

        /* section 3 */
        .medicalField #section3 .detail .item h1 { font-size: 18px; }
        .medicalField #section3 .detail .item p { font-size: 14px; }

        /* section 4 */
        .medicalField #section4 #noticeBox { padding: 16px; font-size: 20px; }
        .medicalField #section4 #noticeBox .sub { font-size: 18px; }
        .medicalField #section4 #noticeBox .sub b { font-size: 19px; }
        .medicalField #section4 #noticeBox .sub a { font-size: 20px; }
        .medicalField #section4 .symptomBox .question p { font-size: 17px; }

        /* section 6 */
        .medicalField #section6 .list .q { padding-left: 22px; font-size: 19px; }
        .medicalField #section6 .list .q:before { width: 14px; height: 14px; }
        .medicalField #section6 .list .active, .medicalField #section6 .list .q:hover { font-size: 20px; }
        .medicalField #section6 .list .a { padding: 0 25px; }
        .medicalField #section6 .list .a p { font-size: 16px; }
    }

    @media screen and (max-width: 1440px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.66) translateX(-22%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 60px; font-size: 34px; }
        .medicalField section .content .desc h1 { font-size: 23px; }
        .medicalField section .content .desc p { font-size: 17px; }
        .medicalField section .content .desc p b { font-size: 18px; }
        .medicalField section .content .detail { margin-top: 60px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 35px; line-height: 1.14; }
        .medicalField #section1 .introduce p { font-size: 17px; }
        .medicalField #section1 .introduce p b { font-size: 18px; }

        /* section 3 */
        .medicalField #section3 .detail .item h1 { font-size: 16px; }
        .medicalField #section3 .detail .item p { margin-top: 8px; font-size: 13px; }

        /* section 4 */
        .medicalField #section4 #noticeBox { font-size: 19px; }
        .medicalField #section4 #noticeBox .sub { font-size: 16px; }
        .medicalField #section4 #noticeBox .sub b { font-size: 17px; }
        .medicalField #section4 #noticeBox .sub a { font-size: 18px; }
        .medicalField #section4 .symptomBox .question { padding: 16px; }
        .medicalField #section4 .symptomBox .question p { font-size: 16px; }

        /* section 5 */
        .medicalField section .content .desc h1 .smaller { font-size: 14px; }

        /* section 6 */
        .medicalField #section6 .list .q { font-size: 18px; }
        .medicalField #section6 .list .active, .medicalField #section6 .list .q:hover { font-size: 19px; }
        .medicalField #section6 .list .a { padding: 0 24px; }
        .medicalField #section6 .list .a p { font-size: 16px; }
    }

    @media screen and (max-width: 1280px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.56) translateX(-33%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 52px; font-size: 27px; }
        .medicalField section .content .desc h1 { margin-bottom: 36px; font-size: 19px; }
        .medicalField section .content .desc p { font-size: 15px; }
        .medicalField section .content .desc p b { font-size: 16px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { margin-bottom: 20px; font-size: 29px; }
        .medicalField #section1 .introduce p { font-size: 16px; }
        .medicalField #section1 .introduce p b { font-size: 17px; }

        /* section 3 */
        .medicalField #section3 .detail .item h1 { font-size: 14px; }
        .medicalField #section3 .detail .item p { font-size: 12px; }

        /* section 4 */
        .medicalField #section4 #noticeBox { font-size: 18px; }
        .medicalField #section4 #noticeBox .sub { font-size: 15px; }
        .medicalField #section4 #noticeBox .sub b { font-size: 16px; }
        .medicalField #section4 #noticeBox .sub a { font-size: 17px; }
        .medicalField #section4 .symptomBox .question p { font-size: 15px; }

        /* section 5 */
        .medicalField #section5 .content .desc h1 { margin-bottom: 32px; }
        .medicalField section .content .desc h1 .smaller { font-size: 12px; }

        /* section 6 */
        .medicalField #section6 .detail { gap: 16px; }
        .medicalField #section6 .list .q { padding-left: 18px; font-size: 15px; }
        .medicalField #section6 .list .q:before { width: 11px; height: 12px; }
        .medicalField #section6 .list .active, .medicalField #section6 .list .q:hover { font-size: 16px; }
        .medicalField #section6 .list .a { padding: 0 20px; }
        .medicalField #section6 .list .a p { font-size: 14px; }
    }

    @media screen and (max-width: 1140px) {
        /* reset */
        .m_br { display: block; }

        /* fieldIndex */
        .fieldIndex { display: none; }

        /* global */
        .medicalField { margin-top: 70px; }
        .medicalField section { padding: 7vh 0; min-height: unset; justify-content: flex-start; }
        .medicalField section .bg { background-attachment: unset; }
        .medicalField section .content { padding: 0 24px; }
        .medicalField section .content .desc h1 { padding-left: 16px; }
        .medicalField section .content .desc h1:before, .medicalField section .content .desc h1:after { width: 12px; height: 12px; }
        .medicalField section .content .desc h1:before { top: -8px; left: 0; }
        .medicalField section .content .desc h1:after { top: -8px; right: -16px; }
        .medicalField section .content .desc p { line-height: 1.4; }
        .medicalField section .content .detail { margin-top: 40px; width: 100%; }
        .medicalField section .title h1 { margin-bottom: 32px; padding-left: 24px; font-size: 24px; }
        .medicalField section .title h1:after { bottom: -4px; width: 42px; height: 4px; }

        /* section 1 */
        .medicalField #section1 { min-height: 460px; }
        .medicalField #section1 .bg { background-image: url('../images/03/03_section1_bg_m.png'); }
        .medicalField #section1 .introduce { padding: 0 24px; }
        .medicalField #section1 .introduce h1 { font-size: 27px; }
        .medicalField #section1 .introduce p { margin-bottom: 6px; line-height: 1.3; }

        /* section 2 */
        .medicalField #section2 .detail { max-height: 240px; }

        /* section 3 */
        .medicalField #section3 .detail { flex-direction: column; gap: 24px; }
        .medicalField #section3 .detail .item { flex-direction: row; gap: 16px; }
        .medicalField #section3 .detail .item:after { content: unset; }
        .medicalField #section3 .detail .item img { width: 80px; }
        .medicalField #section3 .detail .item div { align-items: flex-start; gap: 6px; }
        .medicalField #section3 .detail .item h1 { margin: 0; font-size: 15px; }
        .medicalField #section3 .detail .item p { margin: 0; padding: 0; text-align: left; font-size: 14px; }

        /* section 4 */
        .medicalField #section4 #noticeBox { border-radius: 8px; font-size: 16px; }
        .medicalField #section4 .symptomBox { grid-template-columns: repeat(1, 1fr); }
        .medicalField #section4 .symptomBox .question { display: flex; gap: 10px; }
        .medicalField #section4 .symptomBox .question div { height: 100%; display: flex; align-items: center; }
        .medicalField #section4 .symptomBox .question span { margin: 0; }
        .medicalField #section4 .symptomBox .question p { text-align: left; }
    }
</style>

<div class="fieldIndex"><div class="outer"><div id="inner"></div></div></div>

<div class="medicalField">
    <!-- section 1 -->
    <section id="section1" class="indexTarget" data-indexname="청맥은 하지정맥류를 진료합니다.">
        <div class="bg"></div>
        <div class="introduce">
            <h1>
                <b>환자들의 행복</b>을 찾아드리고자
                <br />
                <b>혈관을 연구</b>하게 되었습니다.
            </h1>
            <div>
                <p><b>행복한 삶,</b> 청맥은 사람에게서 찾습니다.</p>
                <p><b>함께 더 멀리,</b> 환자분의 삶까지 고려하며 <br class="m_br"/>가족의 마음으로 치료하겠습니다.</p>
            </div>
        </div>
    </section>

    <!-- section 2 -->
    <section id="section2" class="indexTarget" data-indexname="하지정맥류란 무엇일까요?">
        <div class="bg"></div>
        <div class="title">
            <h1><b>하지정맥류란 무엇</b>일까요?</h1>
        </div>
        <div class="content">
            <div class="desc">
                <h1>다리 혈관 내부의 '판막'이 고장나는 질환</h1>
                <p>다리 정맥 안에 있는 <b>판막이 여러 이유로 손상되면</b> 혈액이 역류하여 정체하게 되는데</p>
                <p>이로 인해 <b>혈관 내부 압력이 높아지고 혈관벽이 늘어나</b>면서 다양한 증상이 나타납니다.</p>
                <p>즉, 하지정맥류는 심장 방향으로 가야 할 <b>혈액이 다리 쪽으로 역류해 발생하는 혈관질환</b>입니다.</p>
            </div>
            <div class="detail">
                <div class="vessel">
                    <svg viewBox="0 0 200 400" class="good">
                        <path d="M160.11 84.6742C160.11 84.6742 150.613 38.4875 106.783 30.9009C40.5256 19.4342 23.8589 84.6742 23.8589 84.6742C23.8589 84.6742 1.43165 255.828 46.2226 385.261H176.271C173.501 376.868 137.823 221.598 160.11 84.6742Z" fill="url(#paint0_linear_9220_347)"/>
                        <path d="M31.9184 307.324C28.2911 279.43 15.1214 225.164 28.2638 83.3402C28.2638 83.3402 33.5275 70.5169 43.7972 57.7902C47.4032 53.3202 51.6638 48.8636 56.8032 44.9769C66.3032 37.7902 78.8093 32.5536 95.7396 32.7936C113.955 33.0502 125.843 40.4136 135.103 49.5102C150.537 64.6769 156.518 84.6736 156.518 84.6736C156.518 84.6736 150.87 116.64 150.57 205.737C150.285 290.817 170.406 377.61 172.221 385.264H196.749C173.718 300.307 170.152 197.064 173.73 137.354C176.367 93.3502 176.546 83.0069 176.546 83.0069C176.546 83.0069 158.04 10.7402 95.0184 10.7402C61.9002 10.7402 42.5456 27.3169 29.382 43.9369C14.3214 62.9536 7.92444 82.3402 7.92444 82.3402C7.92444 82.3402 2.15171 151.817 3.43656 234.01C4.71232 315.707 13.579 355 25.4275 385.26H49.6244C47.9093 381.024 37.7638 352.31 31.9184 307.324Z" fill="#94D8F5"/>
                        <path />
                        <path />
                        <path />
                        <path />
                        <defs>
                            <linearGradient id="paint0_linear_9220_347" x1="18.2427" y1="207.405" x2="176.444" y2="207.405" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#82A7C7"/>
                                <stop offset="0.1584" stop-color="#63748D"/>
                                <stop offset="0.3083" stop-color="#4D536A"/>
                                <stop offset="0.4272" stop-color="#404257"/>
                                <stop offset="0.5" stop-color="#3B3B50"/>
                                <stop offset="0.5728" stop-color="#404257"/>
                                <stop offset="0.6917" stop-color="#4D536A"/>
                                <stop offset="0.8416" stop-color="#63748D"/>
                                <stop offset="1" stop-color="#82A7C7"/>
                            </linearGradient>
                        </defs>
                    </svg>

                    <svg viewBox="0 0 14 32" class="goodArrowUp _1"><path /></svg>
                    <svg viewBox="0 0 14 32" class="goodArrowUp _2"><path /></svg>
                    <svg viewBox="0 0 14 32" class="goodArrowUp _3"><path /></svg>
                    <svg viewBox="0 0 28 32" class="goodArrowReturn _1"><path /></svg>
                    <svg viewBox="0 0 28 32" class="goodArrowReturn _2"><path /></svg>

                    <svg viewBox="0 0 18 12" class="goodCell _1"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _2"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _3"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _4"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _5"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _6"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _7"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _8"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _9"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _10"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _11"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _12"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _13"><path /><path /><path /><path /><path /><path /></svg>
                </div>

                <div class="vessel_detail">
                    <img src="../images/03/03_section2_leg.png" />
                </div>

                <div class="vessel">
                    <svg viewBox="0 0 200 400" class="bad">
                        <path d="M158.149 313.628C128.006 282.561 143.097 260.238 155.452 242.264C167.806 224.291 187.709 201.548 182.34 173.534C178.773 154.938 165.103 145.258 148.433 123.948C138.252 110.931 144.361 83.0212 143.697 84.6712C143.697 84.6712 148.264 27.7878 96.0093 29.5478C47.5668 31.1778 33.6184 84.6712 33.6184 84.6712C33.6184 84.6712 30.2941 130.448 20.6881 158.808C12.6062 182.671 19.1214 196.205 35.5153 218.011C47.8638 234.438 43.2941 258.088 39.3093 277.158C35.3456 296.124 6.00926 343.181 24.0668 385.261H181.67C181.982 380.115 192 348.521 158.149 313.628Z" fill="url(#paint0_linear_9220_355)"/>
                        <path d="M71.2758 40.6316C77.8425 37.0883 83.7728 34.2549 92.9334 33.5049C109.279 32.1683 118.606 35.3449 127.743 44.1316C142.891 58.7016 140.491 82.3416 140.491 82.3416C140.491 82.3416 138.818 105.465 139.415 112.915C140.012 120.368 143.003 125.408 151.17 133.518C159.339 141.628 170.897 152.148 178.267 170.778C185.639 189.408 170.297 211.108 163.921 222.725C157.546 234.342 138.615 254.725 137.421 275.885C136.224 297.045 147.782 304.038 164.518 326.615C164.518 326.615 185.827 358.148 177.855 385.265H196.303C197.839 371.615 195.312 354.798 186.833 334.068C176.606 309.065 159.736 300.095 155.352 283.875C150.967 267.655 182.052 226.452 187.43 215.928C192.809 205.408 201.379 192.258 196.197 169.462C191.015 146.665 165.279 123.982 157.403 109.968C154.885 105.488 153.221 101.558 152.894 98.2483C152.121 90.4016 152.633 86.6716 152.633 86.6716C152.633 86.6716 161.149 14.7383 104.882 14.7383C40.2425 14.7383 20.388 84.6716 20.388 84.6716C20.388 84.6716 24.6395 99.9816 14.2789 125.185C3.91825 150.392 -1.26357 176.035 4.71522 193.788C10.694 211.542 21.6516 217.242 25.2395 228.858C28.8273 240.475 29.8213 248.805 26.2364 272.475C22.6486 296.145 2.18491 340.308 3.12431 362.118C3.12431 362.118 2.11825 372.188 5.36067 385.258H27.1546C20.4304 369.222 21.4546 354.225 21.4546 354.225C21.8546 341.075 25.0425 328.142 29.4243 316.525C33.8091 304.908 43.7698 279.265 46.1607 253.402C48.5516 227.538 36.994 214.388 32.4122 208.252C27.8304 202.115 16.4728 188.965 21.0546 167.705C25.6364 146.445 36.7122 117.238 36.3152 83.6683C36.3152 83.6683 39.9849 70.2616 52.3425 56.695C52.3485 56.7016 59.397 47.0416 71.2758 40.6316Z" fill="#94D8F5"/>
                        <path />
                        <path />
                        <path />
                        <path />
                        <defs>
                            <linearGradient id="paint0_linear_9220_355" x1="17.2203" y1="207.385" x2="183.291" y2="207.385" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#82A7C7"/>
                                <stop offset="0.1584" stop-color="#63748D"/>
                                <stop offset="0.3083" stop-color="#4D536A"/>
                                <stop offset="0.4272" stop-color="#404257"/>
                                <stop offset="0.5" stop-color="#3B3B50"/>
                                <stop offset="0.5728" stop-color="#404257"/>
                                <stop offset="0.6917" stop-color="#4D536A"/>
                                <stop offset="0.8416" stop-color="#63748D"/>
                                <stop offset="1" stop-color="#82A7C7"/>
                            </linearGradient>
                        </defs>
                    </svg>

                    <svg viewBox="0 0 14 32" class="badArrowUp _1"><path /></svg>
                    <svg viewBox="0 0 14 32" class="badArrowUp _2"><path /></svg>
                    <svg viewBox="0 0 14 32" class="badArrowUp _3"><path /></svg>

                    <svg viewBox="0 0 18 12" class="badCell _1"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _2"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _3"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _4"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _5"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _6"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _7"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _8"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _9"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _10"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _11"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _12"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _13"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _14"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="badCell _15"><path /><path /><path /><path /><path /><path /></svg>
                </div>
            </div>
        </div>
    </section>

    <!-- section 3 -->
    <section id="section3" class="indexTarget" data-indexname="하지정맥류의 원인은 무엇일까요?">
        <div class="bg"></div>
        <div class="title">
            <h1><b>원인은 무엇</b>일까요?</h1>
        </div>
        <div class="content">
            <div class="desc">
                <p>하지정맥류는 <b>여러 요인이 복합적으로</b> 작용하여 발생하는 것으로</p>
                <p><b>선천적인 영향</b>도 있지만 호르몬, 생활습관 등 <b>후천적으로도 나타날 수 있습니다.</b></p>
                <p>하지정맥류의 대표적인 원인은 다음과 같습니다.</p>
            </div>
            <div class="detail">
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?family" />
                    <div>
                        <h1>가족력</h1>
                        <p>하지정맥류 환자의 70~80%에서 유전적 요인이 발견됨</p>
                    </div>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?senior" />
                    <div>
                        <h1>노화</h1>
                        <p>나이가 들면 혈관의 탄력성이 떨어지고 판막이 약해짐</p>
                    </div>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?pregnancy" />
                    <div>
                        <h1>임신</h1>
                        <p>임신 중 호르몬의 변화 및 높아진 복압이 혈액순환을 방해</p>
                    </div>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?obesity" />
                    <div>
                        <h1>비만</h1>
                        <p>다리 혈관이 받게되는 하중이 커져 판막이 망가지기 쉬움</p>
                    </div>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?exercise" />
                    <div>
                        <h1>생활습관</h1>
                        <p>오래 서 있거나 앉아있는 직업군, 다리의 압력을 높이는 습관과 패션</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- section 4 -->
    <section id="section4" class="indexTarget" data-indexname="나에게도 증상이 나타나고 있을까요?">
        <div class="bg sad"></div>
        <div class="title">
            <h1>과연 <b>나에게도 하지정맥류</b> 증상이?</h1>
        </div>
        <div class="content">
            <div class="detail">
                <p id="noticeBox">
                    나에게 해당되는 증상을 선택해 보세요!
                </p>
                <div class="symptomBox">
                    <button class="question" onclick="questionSelect(this)">
                        <div><span></span></div>
                        <p>가족 중에 하지정맥류 치료 경험자가 있다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리에 구불구불한 혈관이 도드라져 보인다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리에 푸르거나 붉은 핏줄이 보인다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리에 피부병이 생기고 잘 낫지 않는다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>오래 서있거나 걸으면 다리가 무겁고 피곤하다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리에 쥐가 잘 난다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리가 잘 붓는다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>발바닥이 저리고 통증이 있다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>종아리가 당기면서 통증이 있다.</p>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- section 5 -->
    <section id="section5" class="indexTarget" data-indexname="안심하세요, 청맥병원이 있습니다.">
        <div class="partition part1">
            <div class="bg"></div>
            <div class="title">
                <h1><b>하지정맥류 치료법</b>은 이런 것이 있습니다.</h1>
            </div>
            <div class="content">
                <div class="desc">
                    <p>하지정맥류 치료법은 크게 증상 완화를 위한 <b>치료</b>와 근본 문제 해결을 위한 <b>수술</b>로 나뉩니다.</p>
                    <p>환자마다 원인과 증상, 혈관 크기, 진행 정도가 다르기 때문에 치료 방법은 <b>개인마다 달라질 수 있습니다.</b></p>
                    <p><b>청맥병원은</b> 하지정맥류 진단의 기본이 되는 <b>혈관 초음파 검사를 통해 '환자 맞춤형 치료'를 시행합니다.</b></p>
                    <br /><br /><br />
                    <h1>보존적 치료</h1>
                    <p>하지정맥류 증상은 있으나 역류 소견은 보이지 않을 때</p>
                    <p>혹은 수술 치료를 받기 어려운 상황(임신 계획 / 임신 중 / 기저질환자)에 진행합니다.</p>
                    <p>근본적인 치료 방법은 아니며 하지정맥류 증상을 완화하고 진행 속도를 늦추기 위한 보조적 치료법입니다.</p>
                    <br />
                    <p><b>정맥순환개선제</b></p>
                    <p>정맥 기능 개선을 촉진해 정맥 순환을 회복시키는 데 도움을 주는 약물로 증상 완화를 기대할 수 있음</p>
                    <br />
                    <p><b>의료용 압박스타킹</b></p>
                    <p>착용 시 발부터 허벅지까지 부위별로 다른 압력을 가해 혈액순환을 촉진해 하지정맥류 진행을 더디게 함</p>
                    <br />
                    <p><b>생활습관 개선</b></p>
                    <p>체중 감량, 스트레칭, 가벼운 운동(걷기, 수영 등) 등 혈액순환을 돕는 습관을 기르는 방법</p>
                    <br /><br /><br /><br />
                    <h1>수술 치료</h1>
                    <p><b>발거술</b></p>
                    <p>문제가 되는 뿌리 혈관을 수술적 방법으로 제거하는 가장 기본적인 근본 치료법.</p>
                    <p>절개가 필요해 흉터가 발생하며 수술 후 멍듦, 통증이 있을 수 있음.</p>
                    <br />
                    <p><b>레이저(EVLT)</b></p>
                    <p>혈관 전용 레이저를 이용해 문제 혈관을 폐쇄함으로써 정상적인 혈류를 찾게 하는 방법.</p>
                    <p>발거술에 비해 흉터 자국과 통증이 적은 장점이 있으나 일시적인 통증, 멍, 근육 당김 등 부작용이 있음.</p>
                    <br />
                    <p><b>고주파(RFA)</b></p>
                    <p>문제 혈관에 고주파 카테터를 삽입한 후 일정한 열을 360도 전달해 혈관의 열 손상 및 섬유화 반응을 유도해 폐쇄하는 방식.</p>
                    <p>일시적인 통증과 멍, 감각 이상 등이 생길 수 있음.</p>
                    <br /><br /><br /><br />
                    <h1>비수술 치료</h1>
                    <p><b>베나실</b></p>
                    <p>혈관 내 생체 접착제(시아노아크릴레이트)를 도포한 후 늘어난 혈관을 접착해 폐쇄하는 치료법.</p>
                    <p>열 손상과 물리적 손상이 없으며 기존의 방법에 비해 통증이 적음.</p>
                    <p>그러나 일시적인 알레르기 반응이 보고되고 있음.</p>
                    <br />
                    <p><b>클라리베인</b></p>
                    <p>혈관 내벽에 회전식 카테터를 삽입한 후 물리적인 자극을 주면서 STS(소듐 테트라데실 설페이트) 용액을 주입해 혈관을 폐쇄하는 방법.</p>
                    <p>주입하는 용액 용량의 한계가 있으며 혈관염, 피부 착색 등의 부작용이 있음.</p>
                    <br />
                    <p><b>혈관경화요법</b></p>
                    <p>직경 4mm 이하의 작은 정맥류, 관통정맥류, 모세혈관 확장증 치료 시 사용하는 방법.</p>
                    <p>혈관에 직접 경화제(STS용액) 주사를 놓아 단단하게 굳혀 섬유화시키는 시술.</p>
                    <p>직경이 크거나 복재정맥에는 사용하기 어려운 방법으로 반드시 혈관 초음파 검사 후 적절한 혈관에 시도해야 함.</p>
                </div>
            </div>
        </div>
        <div class="partition part2">
            <div class="bg"></div>
            <div class="title">
                <h1>청맥병원의 <b>차별화된 치료법</b>을 소개합니다.</h1>
            </div>
            <div class="content">
                <div class="desc">
                    <h1>하이브리드형 드림치료 <span class="smaller">: 두 가지 이상을 하나로 합침</span></h1>
                    <br />
                    <p>모든 혈관을 치료할 수 있는 단 하나의 방법은 찾기 어렵습니다.</p>
                    <p>청맥은 각기 다른 혈관 크기에 맞는 치료법을 복합적으로 적용해</p>
                    <p>한 번의 치료로 재발 없는 탄탄한 혈관을 드립니다.</p>
                    <br />
                    <p>하이브리드형 드림 치료의 핵심은 '맞춤'에 있습니다.</p>
                    <br /><br />
                    <p>부위별 혈관 크기에 따라 그에 맞는 치료법을 병행해</p>
                    <p>각 치료의 효과는 높이고 부작용을 최소화하는 치료법입니다.</p>
                    <img src="../images/03/03_section5_2_imageContent.png" class="imageContent" />
                </div>
            </div>
        </div>
        <div class="partition part3">
            <div class="bg"></div>
            <div class="title">
                <h1><b>청맥병원의 다른 점</b>은 무엇일까요?</h1>
            </div>
            <div class="content">
                <div class="desc">
                    <h1>무엇보다 환자를 우선으로 생각합니다</h1>
                    <p>청맥은 환자를 위한 하지정맥류 치료의 올바른 길잡이가 되겠습니다.</p>
                    <p>한 번의 방문으로 재발 없는 치료에 앞장섭니다.</p>
                    <br /><br />
                    <p><b>하나. 전문의 책임 진료</b></p>
                    <p>청맥은, 전문의가 상담에서 치료까지 직접 책임집니다.</p>
                    <br />
                    <p><b>하나. 정확한 초음파 진단</b></p>
                    <p>청맥은, 혈관 초음파 검사 후 하지정맥류 진단을 내립니다.</p>
                    <br />
                    <p><b>하나. 마취과 전문의 상주</b></p>
                    <p>청맥은, 모든 수술 과정에 마취과 전문의가 상주로 안전한 수술을 책임집니다.</p>
                    <br />
                    <p><b>하나. 첨단 진단 장비</b></p>
                    <p>청맥은, 첨단 특수 장비의 검사결과로 정밀한 진단부터 안전한 치료까지 보장합니다.</p>
                    <br />
                    <p><b>하나. 교육하는 병원</b></p>
                    <p>청맥은, 꾸준히 학회에 참여하고, 다양한 케이스를 공유하며 의사 양성을 위한 무료 연수를 진행하고 있습니다.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- section 6 -->
    <section id="section6" class="indexTarget" data-indexname="궁금하신 내용이 있으신가요?">
        <div class="bg"></div>
        <div class="title">
            <h1>혹시 <b>궁금하신 내용</b>이 있으신가요?</h1>
        </div>
        <div class="content">
            <div class="detail">
                <div class="list">
                    <p class="q">하지정맥류는 <b>꼭 수술을</b> 해야 하나요?</p>
                    <div class="a">
                        <p>하지정맥류는 한 번 발생하면 자연적으로 낫지 않는 진행성 질환입니다.</p>
                        <p>따라서 보존적 치료만으로도 충분한 초기 단계가 아니라면 증상을 조절하거나 질환의 진행을 늦추기 어렵습니다.</p>
                        <p>정맥 내 혈액 역류가 0.5초 이상 지속되거나 합병증이 동반된 경우에는 적극적인 시술 및 수술을 통한 근본 치료가 필요합니다.</p>
                    </div>
                </div>

                <div class="list">
                    <p class="q">하지정맥류는 <b>재발이 잘 되는</b> 질환인가요?</p>
                    <div class="a">
                        <p>많은 분들이 ‘하지정맥류는 재발이 잘 되는 질병’이라고 오해합니다.</p>
                        <p>하지만 문제가 되는 근본 혈관을 충분히 치료했다면 하지정맥류는 거의 재발하지 않습니다.</p>
                        <p>전 세계적으로 하지정맥류 수술 후 재발률은 약 5% 정도로 보고되기 때문에 대부분 재발되지 않는다고 생각하셔도 됩니다.</p>
                        <p>그럼에도 ‘치료 후 하지정맥류가 재발했다’라고 말하는 것은 당시 치료 기관에서 정확한 진단이 이뤄지지 않아</p>
                        <p>문제 혈관이 아닌 육안으로 보이는 혈관만을 일부 치료하는 등 치료 과정에서의 문제가 있었기 때문이라 생각합니다.</p>
                        <p>그래서 증상은 그대로 남아있고 시간이 지나면서 다시 재발한 것처럼 보이는 것입니다.</p>
                    </div>
                </div>

                <div class="list">
                    <p class="q">하지정맥류 <b>초기 증상</b>은 어떤 게 있나요?</p>
                    <div class="a">
                        <p>하지정맥류가 있는 경우 나타나는 증상은 매우 다양합니다.</p>
                        <p>사람에 따라 느끼는 증상도 다르고 전형적인 증상부터 그렇지 않은 것까지 있기 때문입니다.</p>
                        <p>많은 분들이 호소하는 대표적인 하지정맥류 초기 증상은 다리 부종 / 통증 / 무거움 / 저림 / 쥐(경련) 등이 있습니다.</p>
                        <p>이런 증상이 반복적으로 나타난다면 혈관 초음파 검사를 통해 진단을 받아보고 적절한 치료를 하는 것이 좋습니다.</p>
                    </div>
                </div>

                <div class="list">
                    <p class="q">하지정맥류 <b>합병증</b>에는 어떤 것이 있나요?</p>
                    <div class="a">
                        <p>하지정맥류는 한 번 생기면 자연적으로 낫지 않는 진행성 질환이자 만성질환입니다.</p>
                        <p>하지만 환자들이 느끼는 증상은 없거나 경미한 수준이어서 초기 신호를 놓치거나</p>
                        <p>하지정맥류가 아닌 다른 질환으로 착각해 치료 시기가 늦어지는 경우가 있습니다.</p>
                        <p>이렇게 질환 발생 후 방치하게 되면 피부색 변화, 피부 궤양, 피부 괴사, 혈전증 등 다양한 합병증을 유발하게 됩니다.</p>
                    </div>
                </div>

                <div class="list">
                    <p class="q">하지정맥류 수술 후 <b>회복은 어느 정도</b> 걸리나요?</p>
                    <div class="a">
                        <p>수술 후 회복은 개인마다 차이가 있으며 치료 방법에 따라 퇴원 시기도 달라집니다.</p>
                        <p>수술 후 바로 움직이는 것도 가능하며 당일 퇴원도 할 수 있습니다.</p>
                        <p>가볍게 걷기는 물론 출근도 가능하며 무리하지 않는 선에서 일상생활을 하시면 됩니다.</p>
                        <p>간단한 샤워는 수술 다음날부터 할 수 있고 목욕이나 반신욕 등은 멍이 사라진 후에 가능합니다.</p>
                        <p>수술 당일에는 압박 스타킹을 신고 주무셔야 하고 다음날부터는 아침에 착용해 일상생활을 해주시면 됩니다.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function(){
        const sectionsData = [];
        const sections = document.querySelectorAll('.medicalField section');

        sections.forEach((element, index) => sectionsData.push({ "id" : index + 1, "title" : element.dataset['indexname'] }));

        sectionsData.forEach((element) => {
            const fieldIndexInner = document.querySelector('.fieldIndex #inner');
            const newDiv = document.createElement('div');
            newDiv.classList.add('item');
            const newBtn = document.createElement('a');
            newBtn.classList.add('link');
            newBtn.setAttribute('href', `#section${element.id}`);
            newBtn.innerText = `· ${element.title}`;
            // newBtn.innerText = `#${element.id}. ${element.title}`;
            newDiv.appendChild(newBtn);
            fieldIndexInner. appendChild(newDiv);
            }
        );

        // image loading remove
        const sectionFourBg = document.querySelector('#section4 .bg');
        sectionFourBg.classList.remove('sad');

        onScroll();
        $(document).on("scroll", onScroll);

        $('a[href^="#"]').bind('click', function (e) {
            e.preventDefault();

            $(document).off("scroll");

            const target = $(this).attr("href");

            $('html, body').stop().animate({
                scrollTop: $(target).offset().top
            }, 500, function() {
                location.hash = target;
                $(document).on("scroll", onScroll);
            });

            return false;
        });
    });


    function onScroll(event){
        const scrollDistance = $(window).scrollTop();
        const errorRange = 100;

        $('.medicalField section').each(function(i) {
            if ($(this).position().top <= scrollDistance + errorRange) {
                $('.fieldIndex .item.active').removeClass('active');
                $('.fieldIndex .item').eq(i).addClass('active');
            }
        });
    }


    const answerList = [
        {
            "id": 1,
            "bgColor": "#EDEDED",
            "answer": "<b>아직 하지정맥류 증상은 거의 보이지 않아요!</b>",
            "desc": "<br /><br /><div class='sub'>하지정맥류는 조기에 발견하고 예방 치료하는 것이 중요해요.<br /><a target='_blank' href='https://youtu.be/Pal81kaYOuY'><span class='underline'>여기</span></a>를 눌러 <b>다리에 좋은 운동법</b>을 확인해 보세요.</div>"
        },
        {
            "id": 2,
            "bgColor": "#E3E3E3",
            "answer": "<b>하지정맥류가 의심되는 증상들이 보이기 시작했어요!</b>",
            "desc": "<br /><br /><div class='sub'>청맥병원 간호사들이 직접 알려드리는 <b>하지정맥류 예방 비법</b>은<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222270552918'><span class='underline'>여기</span></a>를 눌러 확인해 보세요.</div>"
        },
        {
            "id": 3,
            "bgColor": "#D9D9D9",
            "answer": "<b>하지정맥류가 의심됩니다!</b>",
            "desc": "<br /><br /><div class='sub'>눈에 보이는 것만이 하지정맥류의 증상은 아닙니다!<br /><b>하지정맥류 초기 증상</b>이 궁금하시다면 <a target='_blank' href='https://youtu.be/fRSQ5TWnSIE'><span class='underline'>여기</span></a>를 눌러 확인해 보세요.</div>"
        },
        {
            "id": 4,
            "bgColor": "#CFCFCF",
            "answer": "<b>전문의 진료를 권유 드립니다!</b>",
            "desc": "<br /><br /><div class='sub'>하지정맥류로 나타날 수 있는 <b>다양한 증상과 예방법</b>이 궁금하시다면<br /><a target='_blank' href='https://youtu.be/RJ7D2YiJcbk'><span class='underline'>여기</span></a>를 눌러 확인해 보세요.</div>"
        },
        {
            "id": 5,
            "bgColor": "#C5C5C5",
            "answer": "<b>전문의 진료가 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'>하지정맥류를 치료하지 않고 방치하면 다양한 합병증이 생길 수 있습니다!<br /><a target='_blank' href='https://blog.naver.com/yeshazi/222713470997'><span class='underline'>여기</span></a>를 눌러 <b>하지정맥류 합병증</b>은 어떤 것이 있는지 확인해 보세요.</div>"
        },
        {
            "id": 6,
            "bgColor": "#BBBBBB",
            "answer": "<b>전문의 진료가 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'><b>병원 방문 전 온라인 상담을 희망</b>하실 경우<br /><a target='_blank' href='https://yeshazi.com/10/09.php'><span class='underline'>여기</span></a>를 눌러 청맥병원 전문의에게 직접 상담을 받아보세요.</div>"
        },
        {
            "id": 7,
            "bgColor": "#B1B1B1",
            "answer": "<b>전문의 진료가 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'>병원 방문 전 꼭 알아야 할 <b>청맥병원의 하지정맥류 치료 원칙</b>이 궁금하시다면<br /><a target='_blank' href='https://youtu.be/QtInRlKb9BU'><span class='underline'>여기</span></a>를 눌러 확인해 보세요.</div>"
        },
        {
            "id": 8,
            "bgColor": "#A7A7A7",
            "answer": "<b>전문의 진료가 반드시 필요합니다!</b>",
            "desc": "<br /><br /><div class='sub'><b>청맥병원의 하지정맥류 수술 치료법</b>이 궁금하시다면<br /><a target='_blank' href='https://www.youtube.com/watch?v=eAPKaRzRfLo'><span class='underline'>여기</span></a>를 눌러 확인해 보세요.</div>"
        },
        {
            "id": 9,
            "bgColor": "#9D9D9D",
            "answer": "<b>하루라도 빨리 전문의 진료를 받아보세요!</b>",
            "desc": "<br /><br /><div class='sub'><b>051-804-1119</b><br />오로지 환자와 혈관만을 생각하는 청맥병원입니다.</div>"
        }
    ]

    function questionSelect(selectedQuestion) {
        selectedQuestion.classList.toggle("on");
        const selectedQuestionLength = document.querySelectorAll('.question.on').length;
        const noticeBox = document.querySelector('#noticeBox');

        if ( selectedQuestionLength === 0 ) {
            noticeBox.innerText = "나에게 해당되는 증상을 선택해 보세요!";
            noticeBox.style.background = "#f7f7f7";
        } else {
            const selectedAnswer = answerList[selectedQuestionLength -1];
            noticeBox.innerHTML = selectedAnswer.answer + selectedAnswer.desc;
            noticeBox.style.background = selectedAnswer.bgColor;
        }

        const sectionFourBg = document.querySelector('#section4 .bg');

        if ( selectedQuestionLength >= 3 ) {
            sectionFourBg.classList.add('sad');
        } else {
            sectionFourBg.classList.remove('sad');
        }
    }

    // q&a
    const acc = document.getElementsByClassName("q");
    for (let i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var panel = this.nextElementSibling;
            console.log(panel);
            if (panel.style.maxHeight) {
                panel.style.maxHeight = null;
                panel.style.paddingTop = null;
                panel.style.paddingBottom = null;
                panel.style.margin = null;
            } else {
                panel.style.maxHeight = panel.scrollHeight + 48 + "px";
                panel.style.paddingTop = "24px";
                panel.style.paddingBottom = "24px";
                panel.style.margin = "12px 0 20px";
            }
        });
    }
</script>

<?php
    include_once('../footer.php');
?>
