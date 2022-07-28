<?php
    include_once('../head.php');
?>

<style>
    @import url('https://cdn.jsdelivr.net/gh/orioncactus/pretendard/dist/web/static/pretendard.css');
    
    /* keyframe */
    @keyframes goodVesselValveTopLeft {
        0% { d: path('M18.4757 89.7942C18.4757 89.7942 51.4223 88.4246 61.8383 70.8146C72.2544 53.2047 84.3483 64.5398 63.8623 82.4011C41.0091 102.327 16 110 16 110L18.4757 89.7942Z') }
        100% { d: path('M17.9302 89.7942C17.9302 89.7942 43.6174 88.4246 51.7384 70.8146C59.8594 53.2047 69.2885 64.5398 53.3164 82.4011C35.4986 102.327 16 110 16 110L17.9302 89.7942Z') }
    }
    @keyframes goodVesselValveBottomLeft {
        0% { d: path('M25.084 211.629C25.084 211.629 58.7815 210.327 69.304 188.299C78.5265 168.989 89.299 181.794 71.8415 200.799C52.3615 222.004 28.5365 234.984 28.5365 234.984L25.084 211.629Z') }
        100% { d: path('M25 211.757C25 211.757 50.8435 210.461 58.9135 188.538C65.9864 169.321 74.2482 182.065 60.8595 200.979C45.9198 222.082 27.6478 235 27.6478 235L25 211.757Z') }
    }
    @keyframes goodVesselValveTopRight {
        0% { d: path('M131.404 88.3325C131.404 88.3325 99.639 89.7494 88.2653 70.7672C76.8917 51.7849 67.0469 65.6216 87.6438 84.0179C110.624 104.544 133.123 110.074 133.123 110.074L131.404 88.3325Z') }
        100% { d: path('M131.45 88.7541C131.45 88.7541 105.452 89.5889 95.805 70.8138C86.1579 52.0387 78.3334 65.4093 95.5261 83.7712C114.708 104.259 133.235 110.062 133.235 110.062L131.45 88.7541Z') }
    }
    @keyframes goodVesselValveBottomRight {
        0% { d: path('M137.489 211.878C137.489 211.878 103.886 210.763 93.2687 188.548C83.9312 169.01 73.1837 182.005 90.7312 201.048C110.389 222.38 137.489 235.968 137.489 235.968V211.878Z') }
        100% { d: path('M137 211.38C137 211.38 109.466 210.287 100.766 188.505C93.1154 169.349 84.309 182.09 98.6872 200.761C114.794 221.678 137 235 137 235V211.38Z') }
    }
    @keyframes badVesselValveTopLeft {
        0% { d: path('M21.9545 71.4883C21.9545 71.4883 29.822 78.0633 39.992 82.9958C50.162 87.9283 57.167 95.9783 58.9895 101.406C61.0995 107.698 62.4445 116.808 55.5345 107.133C48.6245 97.4583 27.7095 82.8008 15.8145 87.2058L21.9545 71.4883Z') }
        100% { d: path('M22.9776 71C22.9776 71 31.9184 78.0909 43.4757 83.4105C55.0331 88.7301 62.9937 97.4117 65.0648 103.265C67.4626 110.051 68.9911 119.876 61.1385 109.442C53.2858 99.0079 29.5177 83.2002 16 87.9509L22.9776 71Z') }
    }
    @keyframes badVesselValveBottomRight {
        0% { d: path('M119.214 158.043C119.214 158.043 110.781 162.868 102.511 168.55C91.019 176.448 88.4965 182.385 85.9865 188.71C82.9615 196.338 84.8515 204.303 90.4465 194.438C96.9365 182.993 113.881 168.943 126.854 170.528L119.214 158.043Z') }
        100% { d: path('M119.956 158C119.956 158 112.182 164.121 104.557 171.33C93.9616 181.349 91.636 188.881 89.3219 196.905C86.5329 206.582 88.2754 216.686 93.4338 204.171C99.4173 189.652 115.04 171.828 127 173.839L119.956 158Z') }
    }
    @keyframes badVesselValveTopRight {
        0% { d: path('M131.569 65.0918C131.569 65.0918 123.137 69.9168 114.867 75.5993C103.374 83.4968 100.852 89.4343 98.342 95.7593C95.317 103.387 97.207 111.352 102.802 101.487C109.292 90.0418 126.237 75.9918 139.209 77.5768L131.569 65.0918Z') }
        100% { d: path('M131.053 65C131.053 65 122.282 70.7679 113.68 77.5609C101.726 87.0018 99.1021 94.0997 96.4913 101.661C93.3449 110.779 95.3108 120.3 101.13 108.508C107.881 94.8259 125.507 78.0302 139 79.9249L131.053 65Z') }
    }
    @keyframes badVesselValveBottomLeft {
        0% { d: path('M34.3069 165.432C34.3069 165.432 41.0469 172.007 49.7594 176.939C58.4719 181.872 64.4719 189.922 66.0344 195.349C67.8419 201.642 68.9944 210.752 63.0744 201.077C57.1544 191.402 39.2394 176.742 29.0469 181.147L34.3069 165.432Z') }
        100% { d: path('M34.3357 165C34.3357 165 41.1728 172.915 50.0108 178.854C58.8487 184.792 64.9352 194.483 66.5202 201.017C68.3537 208.592 69.5228 219.56 63.5175 207.912C57.5123 196.265 39.3393 178.616 29 183.919L34.3357 165Z') }
    }
    @keyframes arrowUp {
        0% { opacity: 1; transform: translateY(0); }
        70% { opacity: 0; transform: translateY(-32%); }
        100% { opacity: 0; transform: translateY(-32%); }
    }
    @keyframes arrowReturn {
        0% { opacity: 1; }
        70% { opacity: 0; }
        100% { opacity: 0; }
    }

    /* reset */
    h1, h2, h3, h4, p, b { line-height: 1; }
    b { font-weight: 700; }
    img { width: 100%; }
    button { background: unset; outline: unset; }
    .underline { text-decoration: underline; }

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
    .medicalField section .title { position: relative; padding: 6px 0; width: 100%; display: flex; }
    .medicalField section .title h1 { position: relative; margin-bottom: 80px; padding-left: 17%; padding-bottom: 6px; border-bottom: 1px solid #333333; font-size: 48px; color: #000000; }
    .medicalField section .title h1:after { content: ''; position: absolute; bottom: -5px; right: 0; width: 72px; height: 5px; background-color: #333333; }
    .medicalField section .content { padding: 0 17%; width: 100%; min-height: 320px; border-radius: 12px; }
    .medicalField section .content .desc { margin-bottom: 80px; }
    .medicalField section .content .desc h1 { position: relative; margin-bottom: 42px; display: inline-block; font-size: 28px; font-weight: bold; color: #000000; }
    .medicalField section .content .desc h1:before, .medicalField section .content .desc h1:after { content: ''; position: absolute; width: 20px; height: 20px; background: url("https://cheongmac.blob.core.windows.net/common/ic_reset_comma.svg") no-repeat center center; filter: opacity(0.5) drop-shadow(0 0 0 black) brightness(0.5); }
    .medicalField section .content .desc h1:before { top: -12px; left: -24px; }
    .medicalField section .content .desc h1:after { top: -10px; right: -24px; transform: rotate(-180deg); }
    .medicalField section .content .desc p { margin-bottom: 12px; font-size: 20px; letter-spacing: -0.02em; }
    .medicalField section .content .desc p b { margin-right: 2px; font-size: 21px; }
    .medicalField section .content .detail { width: 85%; }
    .medicalField section .imgContent { position: relative; max-width: 1280px; box-shadow: 0 0 30px rgba(0, 0, 0, 0.12); border-radius: 12px; }

    /* section 1 */
    .medicalField #section1 .bg { background-image: url('../images/03/03_section1_bg.png'); }
    .medicalField #section1 .introduce { position: relative; padding-left: 17%; width: 100%; }
    .medicalField #section1 .introduce h1 { margin-bottom: 28px; font-size: 58px; line-height: 1.17; color: #000000; }
    .medicalField #section1 .introduce p { margin-bottom: 8px; font-size: 24px; letter-spacing: -0.012em; }
    .medicalField #section1 .introduce p b { font-size: 25px; font-weight: 600; color: #111111; }

    /* section 2 */
    .medicalField #section2 .bg { background-image: url('../images/03/03_section2_bg.png'); }
    .medicalField #section2 .detail { display: flex; align-items: center; gap: 16px; }
    .medicalField #section2 .detail .vessel { position: relative; display: flex; width: 16%; overflow: hidden; }
    .medicalField #section2 .detail .vessel_detail { flex: 1; margin-right: 1%; }
    .medicalField #section2 .detail .vessel_detail img { height: 100%; object-fit: contain; }

    .medicalField #section2 .detail .vessel .good path:nth-child(2) { d: path('M18.4757 89.7942C18.4757 89.7942 51.4223 88.4246 61.8383 70.8146C72.2544 53.2047 84.3483 64.5398 63.8623 82.4011C41.0091 102.327 16 110 16 110L18.4757 89.7942Z'); animation: goodVesselValveTopLeft 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .good path:nth-child(3) { d: path('M25.084 211.629C25.084 211.629 58.7815 210.327 69.304 188.299C78.5265 168.989 89.299 181.794 71.8415 200.799C52.3615 222.004 28.5365 234.984 28.5365 234.984L25.084 211.629Z'); animation: goodVesselValveBottomLeft 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .good path:nth-child(4) { d: path('M131.404 88.3325C131.404 88.3325 99.639 89.7494 88.2653 70.7672C76.8917 51.7849 67.0469 65.6216 87.6438 84.0179C110.624 104.544 133.123 110.074 133.123 110.074L131.404 88.3325Z'); animation: goodVesselValveBottomRight 3s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .good path:nth-child(5) { d: path('M137.489 211.878C137.489 211.878 103.886 210.763 93.2687 188.548C83.9312 169.01 73.1837 182.005 90.7312 201.048C110.389 222.38 137.489 235.968 137.489 235.968V211.878Z'); animation: goodVesselValveTopRight 3s infinite; animation-delay: 4s; }

    /* arrow */
    .medicalField #section2 .detail .vessel .goodArrowUp { position: absolute; width: 7%; }
    .medicalField #section2 .detail .vessel .goodArrowUp path { d: path('M14 15.3L8.56 0L0 19.11C0 19.11 2.37 14.87 6.25 13.84L5.53 32H12.57L8.4 13.61C11.97 13.67 14 15.3 14 15.3Z'); fill: #ffffff; }
    .medicalField #section2 .detail .vessel .goodArrowUp._1 { left: 41%; top: 10%; animation: arrowUp 1.5s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .goodArrowUp._2 { left: 39%; top: 38%; animation: arrowUp 1.5s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .goodArrowUp._3 { left: 51%; bottom: 15%; animation: arrowUp 1.5s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .goodArrowReturn { position: absolute; width: 14%; }
    .medicalField #section2 .detail .vessel .goodArrowReturn path { d: path('M17.34 18.22L5.56 0L24.67 8.89C24.67 8.89 21.09 8.87 18.69 10.27C21.03 11.63 27.21 15.66 27.93 20.75C28.8 26.99 22.53 30.41 17.6 31.38C13.13 32.26 6.3 32.74 0 28.97L3.22 26.93C3.22 26.93 7.03 29.67 12.27 29.37C17.51 29.07 20.73 28.41 23.35 25.42C25.97 22.43 25.22 19.02 22.04 15.57C20.4 13.79 18.59 12.44 17.23 11.56C17.23 11.54 15.17 13.71 17.34 18.22Z'); fill: #ffffff; }
    .medicalField #section2 .detail .vessel .goodArrowReturn._1 { left: 20%; bottom: 40%; transform: scaleX(-1); animation: arrowReturn 1.5s infinite; animation-delay: 4s; }
    .medicalField #section2 .detail .vessel .goodArrowReturn._2 { right: 27%; bottom: 41%; animation: arrowReturn 1.5s infinite; animation-delay: 4s; }

    /* cell */
    .medicalField #section2 .detail .vessel .goodCell { position: absolute; width: 10%; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(1) { d: path('M9 10.0309C4.56 10.0309 0.87 7.84094 0.14 4.96094C0.05 5.30094 0 5.64094 0 6.00094C0 9.31094 4.03 12.0009 9 12.0009C13.97 12.0009 18 9.31094 18 6.00094C18 5.64094 17.95 5.30094 17.86 4.96094C17.13 7.84094 13.44 10.0309 9 10.0309Z'); fill: #EE3031; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(2) { d: path('M9.00062 10.03C13.4406 10.03 17.1306 7.84 17.8606 4.96C17.1306 2.14 13.4406 0 9.00062 0C4.56062 0 0.870625 2.14 0.140625 4.96C0.870625 7.84 4.56062 10.03 9.00062 10.03Z'); fill: #F05757; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(3) { d: path('M9.01914 7.20953C11.5873 7.20953 13.6691 5.99175 13.6691 4.48953C13.6691 2.98732 11.5873 1.76953 9.01914 1.76953C6.45102 1.76953 4.36914 2.98732 4.36914 4.48953C4.36914 5.99175 6.45102 7.20953 9.01914 7.20953Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(4) { d: path('M2.78922 5.54039C2.977 5.54039 3.12922 5.39712 3.12922 5.22039C3.12922 5.04366 2.977 4.90039 2.78922 4.90039C2.60144 4.90039 2.44922 5.04366 2.44922 5.22039C2.44922 5.39712 2.60144 5.54039 2.78922 5.54039Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(5) { d: path('M15.09 7.74937C15.2778 7.74937 15.43 7.60611 15.43 7.42937C15.43 7.25264 15.2778 7.10938 15.09 7.10938C14.9022 7.10938 14.75 7.25264 14.75 7.42937C14.75 7.60611 14.9022 7.74937 15.09 7.74937Z'); fill: #EE3031; }
    .medicalField #section2 .detail .vessel .goodCell path:nth-child(6) { d: path('M15.6896 6.79039C15.8774 6.79039 16.0296 6.64712 16.0296 6.47039C16.0296 6.29366 15.8774 6.15039 15.6896 6.15039C15.5018 6.15039 15.3496 6.29366 15.3496 6.47039C15.3496 6.64712 15.5018 6.79039 15.6896 6.79039Z'); fill: #D82028; }
    .medicalField #section2 .detail .vessel .goodCell._1 { top: 15%; left: 25%; }
    .medicalField #section2 .detail .vessel .goodCell._2 { top: 36%; left: 26%; }
    .medicalField #section2 .detail .vessel .goodCell._3 { top: 45%; left: 21%; }
    .medicalField #section2 .detail .vessel .goodCell._4 { top: 62%; left: 21%; }
    .medicalField #section2 .detail .vessel .goodCell._5 { top: 52%; left: 42%; }
    .medicalField #section2 .detail .vessel .goodCell._6 { bottom: 20%; left: 36%; }
    .medicalField #section2 .detail .vessel .goodCell._7 { top: 40%; right: 32%; }
    .medicalField #section2 .detail .vessel .goodCell._8 { bottom: 35%; right: 26%; }


    .medicalField #section2 .detail .vessel .bad path:nth-child(2) { animation: badVesselValveTopLeft 3s infinite; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(3) { animation: badVesselValveBottomRight 3s infinite; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(4) { animation: badVesselValveTopRight 3s infinite; }
    .medicalField #section2 .detail .vessel .bad path:nth-child(5) { animation: badVesselValveBottomLeft 3s infinite; }


    /* section 3 */
    .medicalField #section3 .bg { background-image: url('../images/03/03_section3_bg.png'); }
    .medicalField #section3 .cause { margin-top: 72px; display: flex; }
    .medicalField #section3 .cause .item { position: relative; flex: 1; display: flex; flex-direction: column; align-items: center; transition: all .3s; }
    .medicalField #section3 .cause .item:after { content: ''; position: absolute; top: 0; right: 0; width: 1px; height: 100%; background: rgba(0, 0, 0, .08); }
    .medicalField #section3 .cause .item:last-child:after { content: unset; }
    .medicalField #section3 .cause .item img { width: 66%; aspect-ratio: 1/1; border-radius: 50%; border: 1px solid #ebebeb; }
    .medicalField #section3 .cause .item h1 { margin-top: 16px; font-size: 20px; font-weight: bold; }
    .medicalField #section3 .cause .item p { margin-top: 12px; line-break: anywhere; padding: 0 24px; text-align: center; line-height: 1.3; font-size: 16px; color: #333333; }

    /* section 4 */
    .medicalField #section4 .bg { background-image: url('../images/03/03_section4_bg.png'); }
    .medicalField #section4 .bg.sad { background-image: url('../images/03/03_section4_sad_bg.png'); }
    .medicalField #section4 #noticeBox { text-align: center; padding: 20px; font-size: 24px; background-color: #f7f7f7; border-radius: 120px; line-height: 1.3; box-shadow: 0 0 6px rgba(0, 0, 0, .12); }
    .medicalField #section4 #noticeBox .sub { color: #333333; font-size: 19px; }
    .medicalField #section4 #noticeBox .sub b { font-size: 20px; }
    .medicalField #section4 #noticeBox .sub a { color: #e17846; font-size: 22px; font-weight: 700; margin-right: 1px; }
    .medicalField #section4 .symptomBox { margin-top: 32px; display: grid; grid-template-columns: repeat(3, 1fr); justify-items: stretch; gap: 12px; }
    .medicalField #section4 .symptomBox .question { padding: 20px; border: 1px solid rgba(0, 0, 0, 0.2); border-radius: 12px; }
    .medicalField #section4 .symptomBox .question span { margin-bottom: 8px; display: inline-block; width: 20px; height: 20px; background: url("../images/03/03_section4_icon1.svg") no-repeat center center/cover; }
    .medicalField #section4 .symptomBox .question p { text-align: center; font-size: 16px; line-height: 1.3; color: #333333; }
    .medicalField #section4 .symptomBox .question.on { border: 1px solid #000000; background-color: #f7f7f7; }
    .medicalField #section4 .symptomBox .question.on p { font-weight: 900; }
    .medicalField #section4 .symptomBox .question.on span { background: url("../images/03/03_section4_icon2.svg") no-repeat center center/cover; }

    /* section 5 */
    .medicalField #section5 { padding: 0; min-height: unset; }
    .medicalField #section5 .partition { position: relative; padding: 12vh 0; width: 100%; display: flex; align-items: center; flex-direction: column; justify-content: center; }
    .medicalField #section5 .part1 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/c8029b0fff3ff.png'); }
    .medicalField #section5 .part2 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/fe6e196897c42.png'); }
    .medicalField #section5 .part3 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/c8029b0fff3ff.png'); }
    .medicalField #section5 .part4 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/fe6e196897c42.png'); }

    /* section 6 */
    .medicalField #section6 .bg { background-image: url('https://cdn.imweb.me/thumbnail/20220307/c8029b0fff3ff.png'); }


    @media screen and (max-width: 1920px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.86) translateX(-6%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 72px; font-size: 45px; }
        .medicalField section .content .desc { margin-bottom: 72px; }
        .medicalField section .content .desc h1 { font-size: 24px; }
        .medicalField section .content .desc p { font-size: 19px; }
        .medicalField section .content .desc p b { font-size: 21px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 48px; line-height: 1.16; }
        .medicalField #section1 .introduce p { font-size: 20px; }
        .medicalField #section1 .introduce p b { font-size: 21px; }

        /* section 3 */
        .medicalField #section3 .cause .item h1 { font-size: 19px; }
        .medicalField #section3 .cause .item p { font-size: 15px; }

        /* section 4 */
        .medicalField #section4 #noticeBox { padding: 18px; font-size: 22px; }
        .medicalField #section4 #noticeBox .sub { font-size: 18px; }
        .medicalField #section4 #noticeBox .sub b { font-size: 19px; }
        .medicalField #section4 #noticeBox .sub a { font-size: 21px; }
    }

    @media screen and (max-width: 1600px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.76) translateX(-14%); padding: 16px 8px; }

        /* global */
        .medicalField section .title h1 { margin-bottom: 62px; font-size: 38px; }
        .medicalField section .content .desc p { font-size: 17px; }
        .medicalField section .content .desc p b { font-size: 19px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 44px; }
        .medicalField #section1 .introduce p { font-size: 19px; }
        .medicalField #section1 .introduce p b { font-size: 20px; }

        /* section 3 */
        .medicalField #section3 .cause .item h1 { font-size: 16px; }
        .medicalField #section3 .cause .item p { margin-top: 10px; font-size: 13px; }
    }

    @media screen and (max-width: 1440px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.66) translateX(-22%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 52px; font-size: 35px; }
        .medicalField section .content .desc { margin-bottom: 64px; }
        .medicalField section .content .desc p { font-size: 16px; }
        .medicalField section .content .desc p b { font-size: 18px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 40px; }
        .medicalField #section1 .introduce p { font-size: 17px; }

        /* section 3 */
        .medicalField #section3 .cause .item h1 { font-size: 15px; }
    }

    @media screen and (max-width: 1280px) {
        /* fieldIndex */
        .fieldIndex .outer { transform: scale(0.56) translateX(-33%); }

        /* global */
        .medicalField section .title h1 { margin-bottom: 44px; font-size: 32px; }
        .medicalField section .content .desc p { font-size: 15px; }
        .medicalField section .content .desc p b { font-size: 17px; }

        /* section 1 */
        .medicalField #section1 .introduce h1 { font-size: 36px; }
        .medicalField #section1 .introduce p { font-size: 15px; }

        /* section 3 */
        .medicalField #section3 .cause .item p { padding: 0 18px; font-size: 12px; }
    }

    @media screen and (max-width: 1140px) {
        .fieldIndex { display: none; }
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
                <p><b>함께 더 멀리,</b> 환자분의 삶까지 고려하며 가족의 마음으로 치료하겠습니다.</p>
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
                    <svg viewBox="0 0 165 300" class="good">
                        <path d="M139.494 35.4475C139.494 35.4475 129.344 18.975 90.842 9.13498C52.3395 -0.705025 18.837 35.4475 18.837 35.4475C18.837 35.4475 -2.368 170.985 29.932 261.3C29.932 261.3 42.1795 290.545 93.7945 292.19C145.412 293.835 152.479 261.3 152.479 261.3C152.479 261.3 122.069 181.775 139.494 35.4475Z" fill="url(#paint0_linear_9212_259)"/>
                        <path fill="#94D8F5"/>
                        <path fill="#94D8F5"/>
                        <path fill="#94D8F5"/>
                        <path fill="#94D8F5"/>
                        <path d="M143.231 74.9584C145.406 41.9559 147.054 35.4484 147.054 35.4484C147.054 35.4484 124.371 1.5709 78.2963 0.913396C32.2213 0.255896 11.1938 35.4484 11.1938 35.4484C11.1938 35.4484 1.67884 85.8084 2.73634 147.451C3.79634 209.096 11.1913 238.548 21.0563 261.301C21.0563 261.301 32.3163 299.096 88.5363 299.096C155.276 299.096 162.344 261.301 162.344 261.301C143.231 197.506 140.274 119.836 143.231 74.9584ZM91.6988 282.053C50.7038 281.341 41.0288 261.301 41.0288 261.301C41.0288 261.301 30.6738 239.176 26.2338 202.436C21.7963 165.696 15.8788 141.816 26.7213 35.4459C26.7213 35.4459 46.7838 13.9684 78.2963 14.7984C109.809 15.6284 130.781 35.4459 130.781 35.4459C130.781 35.4459 124.371 59.4209 124.124 126.243C123.876 193.066 142.096 261.298 142.096 261.298C142.096 261.298 130.304 282.726 91.6988 282.053Z" fill="#94D8F5"/>
                        <defs>
                            <linearGradient id="paint0_linear_9212_259" x1="12.0041" y1="149.844" x2="152.481" y2="149.844" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#7498BA"/>
                                <stop offset="0.0538" stop-color="#6984A3"/>
                                <stop offset="0.186" stop-color="#55627B"/>
                                <stop offset="0.3087" stop-color="#474C62"/>
                                <stop offset="0.4171" stop-color="#3E4055"/>
                                <stop offset="0.5" stop-color="#3B3B50"/>
                                <stop offset="0.5829" stop-color="#3E4055"/>
                                <stop offset="0.6914" stop-color="#474C62"/>
                                <stop offset="0.814" stop-color="#55627B"/>
                                <stop offset="0.9462" stop-color="#6984A3"/>
                                <stop offset="1" stop-color="#7498BA"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <!-- arrow -->
                    <svg viewBox="0 0 14 32" class="goodArrowUp _1">
                        <path />
                    </svg>
                    <svg viewBox="0 0 14 32" class="goodArrowUp _2">
                        <path />
                    </svg>
                    <svg viewBox="0 0 14 32" class="goodArrowUp _3">
                        <path />
                    </svg>
                    <svg viewBox="0 0 28 32" class="goodArrowReturn _1">
                        <path />
                    </svg>
                    <svg viewBox="0 0 28 32" class="goodArrowReturn _2">
                        <path />
                    </svg>

                    <!-- cell -->
                    <svg viewBox="0 0 18 12" class="goodCell _1"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _2"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _3"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _4"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _5"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _6"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _7"><path /><path /><path /><path /><path /><path /></svg>
                    <svg viewBox="0 0 18 12" class="goodCell _8"><path /><path /><path /><path /><path /><path /></svg>
                </div>


                <div class="vessel_detail">
                    <img src="../images/03/03_section2_leg.png" />
                </div>


                <div class="vessel">
                    <svg viewBox="0 0 165 300" class="bad">
                        <path d="M133.921 199.03C109.101 175.68 125.371 159.18 135.561 145.7C145.751 132.22 160.391 117.08 155.591 96.0603C151.621 78.6903 138.451 72.7503 125.701 55.9503C114.891 41.7103 125.041 29.6703 125.041 29.6703C125.041 29.6703 116.171 7.89029 80.9108 7.66029C43.1808 7.41029 27.7308 29.6803 27.7308 29.6803C27.7308 29.6803 21.8108 62.5303 12.9408 80.6103C3.14079 100.58 14.9108 119.05 25.7608 133.37C36.6108 147.68 31.0208 160.83 27.7308 175.13C24.4408 189.43 2.4108 229.9 13.2608 255.53C13.2608 255.53 31.9208 288.18 79.4008 291.58C136.061 295.63 155.591 255.53 155.591 255.53C155.591 255.53 158.751 222.38 133.921 199.03Z" fill="url(#paint0_linear_9207_224)"/>
                        <path d="M21.9505 71.4902C21.9505 71.4902 29.8205 78.0702 39.9905 83.0002C50.1605 87.9302 57.1705 95.9802 58.9905 101.41C61.1005 107.7 62.4405 116.81 55.5405 107.14C48.6405 97.4702 27.7105 82.8002 15.8105 87.2002L21.9505 71.4902Z" fill="#94D8F5"/>
                        <path d="M119.221 158.039C119.221 158.039 110.791 162.859 102.521 168.549C91.0308 176.449 88.5008 182.379 86.0008 188.709C82.9808 196.339 84.8708 204.299 90.4608 194.439C96.9508 182.999 113.891 168.939 126.871 170.529L119.221 158.039Z" fill="#94D8F5"/>
                        <path d="M131.57 65.0898C131.57 65.0898 123.14 69.9098 114.87 75.5998C103.38 83.4998 100.85 89.4298 98.3504 95.7598C95.3304 103.39 97.2204 111.35 102.81 101.49C109.3 90.0498 126.24 75.9898 139.22 77.5798L131.57 65.0898Z" fill="#94D8F5"/>
                        <path d="M34.311 165.43C34.311 165.43 41.051 172.01 49.761 176.94C58.471 181.87 64.471 189.92 66.031 195.35C67.841 201.64 68.991 210.75 63.071 201.08C57.151 191.41 39.231 176.74 29.041 181.15L34.311 165.43Z" fill="#94D8F5"/>
                        <path d="M154.141 216.72C145.701 197.97 131.781 191.24 128.171 179.08C124.561 166.92 150.201 136.01 154.641 128.12C159.081 120.23 166.151 110.37 161.871 93.2695C157.591 76.1695 135.731 56.4495 128.991 46.0895C122.251 35.7295 133.431 29.6795 133.431 29.6795C133.431 29.6795 120.021 1.28951 78.6009 0.919511C37.1709 0.549511 20.8309 29.6795 20.8309 29.6795C20.8309 29.6795 20.3409 41.1595 11.7909 60.0695C3.24092 78.9695 -1.03908 98.1995 3.90092 111.52C8.84092 124.84 17.8709 129.11 20.8309 137.82C23.7909 146.53 24.6109 152.78 21.6509 170.53C18.6909 188.28 1.81092 221.41 2.58092 237.76C2.58092 237.76 -4.15908 299.08 82.6709 299.07C82.6709 299.07 192.611 302.21 154.141 216.72ZM82.9009 283.71C13.5909 286.48 17.7009 231.84 17.7009 231.84C18.0309 221.98 20.6609 212.28 24.2809 203.57C27.9009 194.86 36.1209 175.62 38.0909 156.23C40.0609 136.83 30.5309 126.97 26.7509 122.37C22.9709 117.77 13.6009 107.9 17.3809 91.9595C21.1609 76.0195 35.3009 54.8595 34.9709 29.6795C34.9709 29.6795 53.8609 12.9995 78.9109 13.4195C105.711 13.8695 117.161 29.6795 117.161 29.6795C117.161 29.6795 114.531 45.2695 115.021 50.8595C115.511 56.4495 117.981 60.2295 124.721 66.3095C131.461 72.3895 140.991 80.2795 147.081 94.2595C153.161 108.23 140.501 124.51 135.241 133.22C129.981 141.93 114.361 157.22 113.381 173.09C112.391 188.96 121.931 194.21 135.741 211.14C135.731 211.13 186.611 279.57 82.9009 283.71Z" fill="#94D8F5"/>
                        <defs>
                            <linearGradient id="paint0_linear_9207_224" x1="9.27119" y1="149.76" x2="156.535" y2="149.76" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#7498BA"/>
                                <stop offset="0.0538" stop-color="#6984A3"/>
                                <stop offset="0.186" stop-color="#55627B"/>
                                <stop offset="0.3087" stop-color="#474C62"/>
                                <stop offset="0.4171" stop-color="#3E4055"/>
                                <stop offset="0.5" stop-color="#3B3B50"/>
                                <stop offset="0.5829" stop-color="#3E4055"/>
                                <stop offset="0.6914" stop-color="#474C62"/>
                                <stop offset="0.814" stop-color="#55627B"/>
                                <stop offset="0.9462" stop-color="#6984A3"/>
                                <stop offset="1" stop-color="#7498BA"/>
                            </linearGradient>
                        </defs>
                    </svg>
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
            <div class="detail cause">
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?family" />
                    <h1>가족력</h1>
                    <p>하지정맥류 환자의 70~80%에서 유전적 요인이 발견됨</p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?senior" />
                    <h1>노화</h1>
                    <p>나이가 들면 혈관의 탄력성이 떨어지고 판막이 약해짐</p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?pregnancy" />
                    <h1>임신</h1>
                    <p>임신 중 호르몬의 변화 및 높아진 복압이 혈액순환을 방해</p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?obesity" />
                    <h1>비만</h1>
                    <p>다리 혈관이 받게되는 하중이 커져 판막이 망가지기 쉬움</p>
                </div>
                <div class="item">
                    <img src="https://source.unsplash.com/300x300/?exercise" />
                    <h1>생활습관</h1>
                    <p>오래 서 있거나 앉아있는 직업군, 다리의 압력을 높이는 습관과 패션</p>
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
                        <span></span>
                        <p>가족 중에 하지정맥류 치료 경험자가 있다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리에 혈관이 꾸불꾸불하게 불거져 올라왔다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리에 푸르거나 붉은 핏줄이 선명하게 보인다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>다리에 피부병이 생기고 잘 낫지 않는다.</p>
                    </button>
                    <button class="question" onclick="questionSelect(this)">
                        <span></span>
                        <p>10분만 서있거나 걸어도 다리가 무겁고 피곤하다.</p>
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
                <h1>청맥병원은 <b>이렇게 진료</b>합니다.</h1>
            </div>
            <img class="imgContent" src="../images/03/03_section5_img1.png" />
        </div>
        <div class="partition part2">
            <div class="bg"></div>
            <div class="title">
                <h1><b>청맥병원만의 치료법을</b> 소개합니다.</h1>
            </div>
            <img class="imgContent" src="../images/03/03_section5_img2.png" />
        </div>
        <div class="partition part3">
            <div class="bg"></div>
            <div class="title">
                <h1>청맥병원은 <b>무엇이 다를</b>까요?</h1>
            </div>
            <div class="content">
                <p>
                    청맥병원 복합치료 & 발본색원 등 청맥만의 차별점 설명
                </p>
            </div>
        </div>
        <div class="partition part4">
            <div class="bg"></div>
            <div class="title">
                <h1>굳이, 왜 <b>청맥병원이어야</b>할까요?</h1>
            </div>
            <div class="content">
                <p>
                    왜 청맥이어야 하는지 설명
                </p>
            </div>
        </div>
    </section>

    <!-- section 6 -->
    <section id="section6" class="indexTarget" data-indexname="청맥병원은 나아갑니다.">
        <div class="bg"></div>
        <div class="title">
            <h1><b>정직한 속도와 방향</b>으로 나아가겠습니다.</h1>
        </div>
        <div class="content">
            <p>
                ...
            </p>
        </div>
    </section>

    <!-- section 7 -->
    <section id="section7" class="indexTarget" data-indexname="궁금하신 내용이 있으신가요?">
        <div class="bg"></div>
        <div class="title">
            <h1>혹시 <b>궁금하신 내용</b>이 있으신가요?</h1>
        </div>
        <div class="content">
            <p>
                ...
            </p>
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
</script>

<?php
    include_once('../footer.php');
?>
