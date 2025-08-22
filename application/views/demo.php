<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eternity - Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"
        type="text/css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        :root {
            --web-color: #0c6efd40;
            --disabled-color: #C4C4C4;
            --tabs-border-radius: 4px;
            --active-backshadow: 0 0 6px var(--web-color);
            --selection-border-radius: 10px;
        }

        body {
            width: 100vw;
            min-height: 100vh;
        }

        .rounded-selection {
            border-radius: var(--selection-border-radius);
        }

        .goog-logo-link {
            display: none !important;
        }

        .all-shapes-tab,
        .all-diamond-spreads .spreads-container,
        .all-carat-weight-tabs {
            display: grid;
            grid-gap: 16px;
            justify-content: center;
            padding: initial;
        }

        .all-shapes-tab {
            grid-template-columns: repeat(auto-fit, minmax(115px, max-content));
        }

        .all-diamond-spreads {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
        }

        .all-diamond-spreads .spreads-container {
            justify-content: flex-start;
            grid-gap: 1rem;
            grid-template-columns: repeat(auto-fit, minmax(125px, max-content));
        }

        .spreads-container .spread {
            margin: 0;
        }

        .all-carat-weight-tabs {
            grid-template-columns: repeat(auto-fit, minmax(65px, max-content));
        }

        .expanddata {
            margin-top: 15px;
            margin-bottom: 5px;
            padding: 10px 15px;
        }

        .labs {
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .expanddata img {
            width: 50px;
            mix-blend-mode: darken;
        }

        .accordion-button {
            background-color: inherit !important;
            font-weight: bold;
            color: #000;
            cursor: pointer;
        }

        .weddingbands {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
        }

        .stones {
            border: 1px solid #b3b3b3;
            box-shadow: 0 0 6px #addfeb;
            height: 45px;
            width: 65px;
            border-radius: 10px;
            padding: 9px;
            margin-left: 10px;
            margin-right: 10px;
            margin-top: 5px;
        }

        .karat {
            border: 1px solid #b3b3b3;
            box-shadow: 0 0 6px #addfeb;
            height: 45px;
            width: 65px;
            border-radius: 10px;
            padding: 9px;
            margin-left: 10px;
            margin-right: 10px;
            margin-top: 5px;
        }

        .minedkaratss {
            border: 1px solid #b3b3b3;
            box-shadow: 0 0 6px #addfeb;
            height: 45px;
            width: 65px;
            border-radius: 10px;
            padding: 9px;
            margin-left: 10px;
            margin-right: 10px;
            margin-top: 5px;
        }

        .accordion-button:not(.collapsed)::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%230c63e4'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            transform: rotate(-180deg);
            background-color: var(--web-color);
            border-radius: 25px;
            background-size: 20px;
            background-position: center;
            width: 25px;
            height: 25px;
        }

        .accordion-button:not(.collapsed) {
            color: #000;
        }

        .mcolor {
            background-color: #d5d7d8;
            border-radius: 40px;
            width: 40px;
            height: 40px;
            padding: 7px;
        }

        :where(.mcolor):has(input[type='radio']:checked) {
            border: 1px solid #b3b3b3;
            box-shadow: 0 0 6px var(--web-color);
        }

        .summary {
            border: 1px solid rgba(0, 0, 0, 0.125);
            border-top-left-radius: 0.25rem;
            border-top-right-radius: 0.25rem;
            border-bottom-right-radius: 0.25rem;
            border-bottom-left-radius: 0.25rem;
        }

        .finger a {
            text-decoration: none;
        }

        .ringsize {
            border-radius: 10px;
            border: 1px solid #edeceb;
            background-color: white;
            padding: 10px;
        }

        .ring-sizes-holder,
        .finger {
            width: min(200px, 100%);
        }

        .finger {
            font-size: 16px;
            letter-spacing: 0.5px;
            border: 1px solid #edeceb;
            border-radius: 10px;
        }

        .cartbtn {
            background-color: black;
            color: white;
            border-radius: 40px;
            border: 1px solid #b3b3b3;
            box-shadow: 0 0 6px #addfeb;
            background: transparent;
            padding: 10px;
            padding-left: 15px;
            padding-right: 15px;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .sticky {
            position: fixed;
            top: 0;
            right: 0;
            margin-top: 0px;
        }

        .mined {
            width: 170px;
            height: 40px;
            border-radius: 10px;
            border: none;
            padding: 10px;
        }

        .mineds {
            width: 170px;
            height: 40px;
            border-radius: 10px;
            border: none;
            padding: 10px;
            margin-left: 60px;
        }

        .stcartbtn {
            font-family: "Montserrat", sans-serif;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            border: none;
            background-color: var(--web-color);
            color: #000;
            padding: 10px;
            padding-left: 15px;
            padding-right: 15px;
            top: 10px;
            right: 10px;
            letter-spacing: 1px;
            font-weight: bold;
            float: right;
            z-index: 99999;
        }

        .stcartbtn.animate {
            animation: cartBtn 0.5s ease 0.2s infinite;
        }

        @keyframes cartBtn {

            0%,
            100% {
                scale: 1;
            }

            25%,
            75% {
                scale: 1.1
            }

            50% {
                scale: 1.2;
            }
        }

        .stcartbtn>span {
            position: relative;
            height: fit-content;
            display: inline-block;
        }

        .stcartbtn>span .cart-count {
            position: absolute;
            top: 0;
            right: 0;
            color: #FFF;
            top: -7px;
            right: -8px;
            background-color: #333;
            text-align: center;
            padding: 2px 6px;
            border-radius: 50%;
            font-size: 10px;
            font-weight: bold;
        }

        .stcartbtn .cart-icon {
            color: #FFF;
            font-size: 22px;
        }

        :where(.shape, .spread):has(input[type='radio']:checked) {
            border: 1px solid #b3b3b3;
            box-shadow: var(--active-backshadow);
            border-radius: 10px;
            cursor: pointer;
        }

        .spread.disabled,
        .shape.disabled,
        .quality.disabled {
            border-radius: 10px;
        }

        .shape.disabled {
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .shape.disabled img {
            mix-blend-mode: difference;
        }

        .quality {
            padding: 10px;
        }

        :where(.carat-weight, .quality, .metal):has(input[type='radio']:checked) {
            border: 1px solid #b3b3b3;
            box-shadow: var(--active-backshadow);
            border-radius: 10px;
            cursor: pointer;
        }

        .carat-weight.disabled {
            border-radius: 10px;
            color: var(--disabled-color);
            cursor: not-allowed;
            background-color: rgb(247, 247, 247);
        }

        .accordion-button:focus {
            z-index: 3;
            border-color: #86b7fe;
            outline: 0;
            box-shadow: 0 0 0 0.25rem var(--web-color);
        }

        button:focus:not(:focus-visible) {
            outline: 0;
        }

        label {
            cursor: pointer;
        }

        @media (min-width: 320px) and (max-width: 480px) {
            .weddingbands {
                position: relative !important;
            }
        }

        body {
            position: relative;
            min-height: 100vh;
        }

        .cart-window {
            display: none;
            width: 100%;
            min-height: 100%;
            height: fit-content;
            position: absolute;
            inset: 0;
            background: #FFF;
            z-index: 99999999999;
            padding: 30px 0;
        }

        .cart-window .cart-container {
            min-height: 100%;
            height: fit-content;
            text-align: center;
            background-color: #FEFEFE;
            border-radius: 4px;
        }

        .cart-window .cart-container h1 {
            font-weight: 700;
        }

        .cart-window .cart-container .nothing-in-cart {
            margin-top: 80px;
            background-color: #addfeb;
            padding: 20px 30px;
            font-size: 18px;
            font-weight: 600;
            color: #FFF;
        }

        #close-btn {
            border: 0;
            outline: 0;
            position: absolute;
            right: 30px;
            top: 30px;
            padding: 5px 10px;
            cursor: pointer;
            background-color: var(--web-color);
            color: #FFF;
            border-radius: 4px;
            box-shadow: 2px 4px 25px rgba(0, 0, 0, 0.1);
        }

        #close-btn:hover {
            background-color: #ed6a52;
        }

        #place-request-modal,
        #success-msg-modal {
            width: 100vw;
        }

        .loader-wrapper {
            display: none;
            position: fixed;
            width: 100%;
            height: 100%;
            left: 0;
            right: 0;
            bottom: 0;
            top: 0;
            z-index: 99999999;
            background: #ccc;
            opacity: 0.5;
        }

        .loader-wrapper .loader {
            position: absolute;
            width: 48px;
            height: 48px;
            left: 50%;
            top: 50%;
            border-radius: 50%;
            display: inline-block;
            border: 3px solid;
            border-color: #FFF #FFF transparent transparent;
            box-sizing: border-box;
            transform: translate(-50%, -50%);
            animation: rotation 1s linear infinite;
        }

        .loader::after,
        .loader::before {
            content: '';
            box-sizing: border-box;
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            margin: auto;
            border: 3px solid;
            border-color: transparent transparent var(--web-color) var(--web-color);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            box-sizing: border-box;
            animation: rotationBack 0.5s linear infinite;
            transform-origin: center center;
        }

        .loader::before {
            width: 32px;
            height: 32px;
            border-color: #FFF #FFF transparent transparent;
            animation: rotation 1.5s linear infinite;
        }

        @keyframes rotation {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes rotationBack {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(-360deg);
            }
        }

        .type-main-tab {
            padding: 0 20px;
        }

        .type-tabs {
            padding: 10px 0;
            cursor: pointer;
            background-color: #fbfbfb;
            border: 1px solid #c6c6c6;
            color: #c6c6c6;
            transition: 0.3s ease;
        }

        .type-tabs:first-child {
            border-radius: var(--tabs-border-radius) 0 0 var(--tabs-border-radius);
        }

        .type-tabs:last-child {
            border-radius: 0 var(--tabs-border-radius) var(--tabs-border-radius) 0;
        }

        .type-tabs:has(input[type='radio']:checked) {
            /* background: linear-gradient(to right, #333, #6b6b6b, #615d5d); */
            border-color: #1b1b1b;
            font-weight: bold;
            color: #333;
            box-shadow: 0 0 2px 3px rgba(0, 0, 0, 0.37);
        }

        .type-tabs:not(:has(input[type='radio']:checked)):hover {
            color: #333;
            border-color: #333;
        }

        .action-btn {
            text-decoration: none;
            cursor: pointer;
        }

        .cart-tab {
            margin: 80px 0 30px;
            padding: 0 30px;
            overflow-x: auto;
        }

        .cart-tab table {
            min-width: 700px;
            width: 100%;
        }

        .cart-tab table th,
        .cart-tab table td {
            padding: 20px 10px;
        }

        .cart-tab table tr {
            border-bottom: 3px solid #333;
        }

        .disabled {
            background-color: rgb(247, 247, 247) !important;
            color: var(--disabled-color);
            cursor: not-allowed;
        }

        #cart-btn {
            position: relative;
        }

        #cart-btn .fa-shopping-cart {
            position: absolute;
            z-index: 2;
            top: 50%;
            left: -10%;
            font-size: 2em;
            transform: translate(-50%, -50%);
        }

        #cart-btn .fa-th-large {
            position: absolute;
            z-index: 3;
            top: -20%;
            left: 52%;
            font-size: 1.2em;
            transform: translate(-50%, -50%);
        }

        #cart-btn span {
            opacity: 1;
            transition: 0.3s ease;
        }

        #cart-btn.sp-animation span {
            opacity: 0;
        }

        #cart-btn.sp-animation .fa-shopping-cart {
            animation: cart 1.5s ease-in-out forwards;
        }

        #cart-btn.sp-animation .fa-th-large {
            animation: box 1.5s ease-in-out forwards;
        }

        .sp-inp-field.error {
            border-color: #dc3545;
        }

        .sp-inp-field.error:focus {
            box-shadow: 0 0 0 0.25rem#dc35455e;
        }

        div.inp-error {
            display: none;
            font-size: .75rem;
            margin: 0.2rem 0 -0.8rem;
        }

        .sp-inp-field.error+.inp-error {
            display: block;
        }

        @keyframes cart {
            0% {
                left: -10%;
            }

            40%,
            60% {
                left: 50%;
            }

            100% {
                left: 110%;
            }
        }

        @keyframes box {

            0%,
            40% {
                top: -20%;
            }

            60% {
                top: 40%;
                left: 52%;
            }

            100% {
                top: 40%;
                left: 112%;
            }
        }

        /* success msg css started */
        .success-checkmark {
            width: 80px;
            height: 115px;
            margin: 0 auto;
        }

        .success-checkmark .check-icon {
            width: 80px;
            height: 80px;
            position: relative;
            border-radius: 50%;
            box-sizing: content-box;
            border: 4px solid #4CAF50;
        }

        .success-checkmark .check-icon::before {
            top: 3px;
            left: -2px;
            width: 30px;
            transform-origin: 100% 50%;
            border-radius: 100px 0 0 100px;
        }

        .success-checkmark .check-icon::after {
            top: 0;
            left: 30px;
            width: 60px;
            transform-origin: 0 50%;
            border-radius: 0 100px 100px 0;
            animation: rotate-circle 4.25s ease-in;
        }

        .success-checkmark .check-icon::before,
        .success-checkmark .check-icon::after {
            content: "";
            height: 100px;
            position: absolute;
            background: #FFFFFF;
            transform: rotate(-45deg);
        }

        .success-checkmark .check-icon .icon-line {
            height: 5px;
            background-color: #4CAF50;
            display: block;
            border-radius: 2px;
            position: absolute;
            z-index: 10;
        }

        .success-checkmark .check-icon .icon-line.line-tip {
            top: 46px;
            left: 14px;
            width: 25px;
            transform: rotate(45deg);
            animation: icon-line-tip 0.75s;
        }

        .success-checkmark .check-icon .icon-line.line-long {
            top: 38px;
            right: 8px;
            width: 47px;
            transform: rotate(-45deg);
            animation: icon-line-long 0.75s;
        }

        .success-checkmark .check-icon .icon-circle {
            top: -4px;
            left: -4px;
            z-index: 10;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            position: absolute;
            box-sizing: content-box;
            border: 4px solid rgba(76, 175, 80, 0.5);
        }

        .success-checkmark .check-icon .icon-fix {
            top: 8px;
            width: 5px;
            left: 26px;
            z-index: 1;
            height: 85px;
            position: absolute;
            transform: rotate(-45deg);
            background-color: #FFFFFF;
        }

        @keyframes rotate-circle {
            0% {
                transform: rotate(-45deg);
            }

            5% {
                transform: rotate(-45deg);
            }

            12% {
                transform: rotate(-405deg);
            }

            100% {
                transform: rotate(-405deg);
            }
        }

        @keyframes icon-line-tip {
            0% {
                width: 0;
                left: 1px;
                top: 19px;
            }

            54% {
                width: 0;
                left: 1px;
                top: 19px;
            }

            70% {
                width: 50px;
                left: -8px;
                top: 37px;
            }

            84% {
                width: 17px;
                left: 21px;
                top: 48px;
            }

            100% {
                width: 25px;
                left: 14px;
                top: 45px;
            }
        }

        @keyframes icon-line-long {
            0% {
                width: 0;
                right: 46px;
                top: 54px;
            }

            65% {
                width: 0;
                right: 46px;
                top: 54px;
            }

            84% {
                width: 55px;
                right: 0px;
                top: 35px;
            }

            100% {
                width: 47px;
                right: 8px;
                top: 38px;
            }
        }

        /* success msg css ended */
    </style>
</head>

<body>
    <div class="cart-window">
        <button id="close-btn" onclick="$('.cart-window').hide();"><i class="fa fa-times"
                aria-hidden="true"></i></button>
        <div class="container-fluid cart-container">
            <h1>Your Cart</h1>
            <div class="cart-tab">
                <table id="cart-table">
                    <thead>
                        <tr>
                            <th>Sr.</th>
                            <th>Product Id</th>
                            <th>Image</th>
                            <th>Diamond Shape</th>
                            <th>Diamond Spread</th>
                            <th>Style Number</th>
                            <th>Carat Weight</th>
                            <th>Size</th>
                            <th>Metal Color</th>
                            <th>Unit Cost</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="sub-total-tab"></div>
        </div>
        <div class="modal fade" id="place-request-modal" data-bs-backdrop="static" data-bs-keyboard="false"
            tabindex="-1" aria-labelledby="place-request-container" aria-hidden="true" style="z-index: 9999999999;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 10px;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="place-request-container">Place Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert-wrapper"></div>
                        <form action="#" onsubmit="handlePlacingOrder(event);">
                            <div class="mb-3">
                                <label for="fname" class="col-form-label">First Name:</label>
                                <input type="text" name="fname" class="form-control sp-inp-field" id="fname" />
                                <div class="inp-error text-danger"></div>
                            </div>
                            <div class="mb-3">
                                <label for="lname" class="col-form-label">Last Name:</label>
                                <input type="text" name="lname" class="form-control sp-inp-field" id="lname" />
                                <div class="inp-error text-danger"></div>
                            </div>
                            <div class="mb-3">
                                <label for="user-email" class="col-form-label">Email:</label>
                                <input type="email" name="email" class="form-control sp-inp-field" id="user-email" />
                                <div class="inp-error text-danger"></div>
                            </div>
                            <div class="mb-3">
                                <label for="user-mobile" class="col-form-label">Contact No.:</label>
                                <input type="text" name="contactno" class="form-control sp-inp-field"
                                    id="user-mobile" />
                                <div class="inp-error text-danger"></div>
                            </div>
                            <div class="mb-3">
                                <label for="message-text" class="col-form-label">Comment:</label>
                                <textarea class="form-control" name="comment" id="message-text"></textarea>
                            </div>
                            <div class="mb-3">
                                <input type="submit" id="submit-btn" class="btn btn-primary form-control"
                                    style="background-color: #333;" value="Send Build Request" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="success-msg-modal" tabindex="-1" aria-labelledby="request-successfully-placed"
            aria-hidden="true" style="z-index: 9999999999;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-sm">
                    <div class="modal-header border-0">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body my-5">
                        <div class="success-checkmark">
                            <div class="check-icon">
                                <span class="icon-line line-tip"></span>
                                <span class="icon-line line-long"></span>
                                <div class="icon-circle"></div>
                                <div class="icon-fix"></div>
                            </div>
                        </div>
                        <div class="success-content fs-4 text-center fw-bold">Successfully placed your order..</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="loader-wrapper"><span class="loader"></span></div>
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-6 col-lg-6" style="position: relative">
                <div class="weddingbands">
                    <table border="0" cellspacing="0" cellpadding="0" width="100%">
                        <tbody>
                            <tr height="20">
                                <td style="border-right: 0px solid #DDD;"></td>
                                <td class="wband">
                                    <table border="0" cellspacing="0" cellpadding="10" width="95%">
                                        <tbody>
                                            <tr height="20">
                                                <td class="wband" style="padding-bottom:0; text-align: center;">
                                                    <span style="font-size:24px">DIAMOND WEDDING BAND</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr height="320" style="border-bottom: 1px solid rgba(0, 0, 0, 0.125);"
                                id="gallery-view-wrapper">
                                <td width="100" align="center" valign="top" style="border-right: 0px solid #DDD;">
                                    <table border="0" cellspacing="0" cellpadding="0">
                                        <tbody class="all-gallery-tabs"></tbody>
                                    </table>
                                </td>

                                <td id="itemImages" align="center" valign="top" style="display: none;"></td>
                                <td id="itemVideo" align="center"></td>
                            </tr>
                            <tr>
                                <td align="left" valign="top" colspan="2">
                                    <div class="container py-2">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-12 col-lg-12">
                                                <div style="line-height: 1.8em">
                                                    <strong>Disclaimer!</strong>
                                                    <ul>
                                                        <li>Fancy shape bands feature diamonds of various shapes and
                                                            sizes that are naturally formed in the earth.</li>
                                                        <li>The carat weight of each diamond is an estimate and may not
                                                            be exact.</li>
                                                        <li>The number of diamonds in each band may differ by one or two
                                                            diamonds.</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-6"> <br />
                <div class="accordion" id="myAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button type="button" class="accordion-button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne">DIAMOND SHAPE</button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#myAccordion">
                            <div class="card-body">
                                <div class="all-shapes-tab"></div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo">DIAMOND SPREAD</button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                            <div class="card-body">
                                <div class="d-flex flex-column gap-4 all-diamond-spreads"></div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree">CARAT WEIGHT PER STONE</button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                            <div class="card-body">
                                <div class="all-carat-weight-tabs"></div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour">DIAMOND TYPE & QUALITY</button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                            <div class="card-body">
                                <div class="row type-main-tab"></div>
                                <div
                                    class='d-flex align-items-center justify-content-center gap-2 mt-3 all-quality-tabs'>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#collapseSix">METAL KARAT</button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                            <div class="card-body">
                                <div class="row justify-content-center gap-1 all-metals-tab"></div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#collapseFive">METAL COLOR</button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                            <div class="row pt-2 pb-3 justify-content-center all-colors-tab"></div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#collapseSeven">RING SIZE</button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#myAccordion">
                            <div class="card-body">
                                <div class="row align-items-center justify-content-center gap-2">
                                    <div
                                        class="col-sm-12 col-md-6 col-lg-6 text-center expanddata p-0 ring-sizes-holder">
                                        <select name="size"
                                            class="form-control txtboxstyleDrop ringsize all-ring-sizes-tab"
                                            onchange="handleProductDetailsUpdate('ringSize', null, event);"></select>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-6 text-center expanddata finger">
                                        <a href="https://tjceternity.com/assets/img/ring-size-chart.pdf" target="_blank"
                                            style="color:black;" download>
                                            <span style="color: var(--web-color);"><i class="fa fa-file"
                                                    aria-hidden="true"></i>&nbsp;Finger Size Guide </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br />
                <div class="summary mb-4">
                    <br />
                    <strong style="font-size: 19px;padding: 1rem 1.25rem;">BUILD SUMMARY</strong>
                    <div id="product-summary-container">
                        <ul>
                            <li>Build Number : <b>...</b></li>
                            <li>Diamond Shape : <b>...</b></li>
                            <li>Diamond Spread : <b>...</b></li>
                            <li>Diamond Quality : <b>...</b></li>
                            <li>Metal : <b>...</b></li>
                            <li>Metal Color : <b>...</b></li>
                            <li>Ring Size : <b>...</b></li>
                            <li>Total Stone Count : <b>...</b></li>
                            <li>Total Carat Weight : <b>...</b></li>
                        </ul>
                    </div>
                </div>
                <div class="sp-cart-btn-wrapper"></div>
            </div>
        </div>
    </div>
    <a href="#" class="sticky stcartbtn" onclick="handleCartProductsRender(event);">
        <span><i class="fa fa-shopping-cart cart-icon" aria-hidden="true"></i>
            <span class="cart-count">0</span></span>
    </a>

    <!-- Disclaimer - started -->
    <div class="modal hide fade" tabindex="-1" id="st-bck-dtu" data-bs-backdrop="static" role="dialog"
        style="display: block;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Disclaimer & Terms of Use</h5>
                </div>
                <div class="modal-body">
                    <p>All images, videos, and content displayed on this website are the exclusive property of <strong>The
                        Jewelry Co.</strong> Unauthorized reproduction, copying, downloading, or distribution of any media
                        without prior written consent is strictly prohibited and may result in legal action.</p>
                    <p>By proceeding, you acknowledge and agree to respect our intellectual property rights and refrain
                        from any misuse of our content.</p>
                    <div class="form-group">
                        <input type="checkbox" name="sp-terms-accpt" id="sp-terms-accpt" class="fw-bold" />
                        <label for="sp-terms-accpt" class="fw-bold">I Accept the Terms & Conditions</label>
                    </div>
                </div>
                <div class="modal-footer text-end">
                    <button type="button" class="btn btn-secondary ag-btn">Agree</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Disclaimer - ended -->

    <script src="https://cdn.jsdelivr.net/gh/igorlino/elevatezoom-plus@1.2.3/src/jquery.ez-plus.js"></script>
    <script type="text/javascript">
        /* -- Variables started -- */
        const hostUrl = 'https://tjceternity.com/',
            cookieName = 'eternity_session_token',
            termsCookieName = 'eternity_terms',
            domainName = encodeDomainName("tjceternity.com"),
            domainKey = "OH/z+a1dKUQc+S6iy1tNhV5QMm8GuNLwmfQ/8a0AeUw=",
            domainData = {},
            userValidations = {},
            defaultSelectionsData = {},
            userCartData = [],
            rmSelectionsData = {};

        let userValidationTokenValue = getCookie(cookieName),
            animationTimeout = null,
            placeOrderTimeout = null,
            buildTimeout = null,
            subTotalPrice = null,
            productsCartCount = 0,
            isCartProductsFetched = false,
            renderCartProducts = true,
            productDetails = {},
            currentProductDetails = {},
            oldSelectedValues = {};

        // input validations 
        const REGEX_INT = /^\d+$/,
            REGEX_EMAIL = /^\S+@\S+\.\S+$/,
            REGEX_CHARS = /^[a-zA-Z]+$/,
            maximumContactNumberLength = 15,
            cookiePath = window.location.pathname,
            defaultQualitySelection = null;
        /* -- Variables ended -- */

        /* -- elements started -- */
        const shapesHolder = $(".all-shapes-tab"),
            spreadsHolder = $(".all-diamond-spreads"),
            caratWeightsHolder = $(".all-carat-weight-tabs"),
            diamondTypesHolder = $(".type-main-tab"),
            dimaondQualitiesHolder = $(".all-quality-tabs"),
            metalKaratsHolder = $(".all-metals-tab"),
            metalColorsHolder = $(".all-colors-tab"),
            ringSizesHolder = $(".all-ring-sizes-tab"),
            productSummaryContainer = $("#product-summary-container"),
            productGalleryWrapper = $("#gallery-view-wrapper"),
            requestBuildBtnHolder = $(".sp-cart-btn-wrapper"),
            cartCountHolder = $(".cart-count"),
            orderCartBtn = $("#cart-btn"),
            cartWindowWrapper = $(".cart-window"),
            cartDataHolder = $("#cart-table tbody"),
            subTotalWrapper = $(".sub-total-tab"),
            loaderWrapper = $(".loader-wrapper"),
            alertWrapper = $(".alert-wrapper"),
            cartCountField = $(".cart-count"),
            placeRequestFormModal = $("#place-request-modal"),
            successMsgModal = $("#success-msg-modal");

        // input fields
        const fNameInpField = $("#fname"),
            lNameInpField = $("#lname"),
            emailInpField = $("#user-email"),
            contactInpField = $("#user-mobile"),
            commentInpField = $("#message-text");
        /* -- elements ended -- */

        /* -- Cookie Functions Started -- */
        function setCookie(name, value, days = 30) {
            let expires = "";
            if (days) {
                const date = new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + `; path=${cookiePath}; secure; samesite=Lax`;
        }

        function getCookie(name) {
            const nameEQ = name + "=";
            const ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) == ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }

        function eraseCookie(name) {
            document.cookie = name + `=; Path=${cookiePath}; Expires=Thu, 01 Jan 1970 00:00:01 GMT;`;
        }
        /* -- Cookie Functions Ended -- */

        /* -- Loader Functions started -- */
        const showLoader = () => loaderWrapper.show();
        const hideLoader = () => loaderWrapper.hide();
        /* -- Loader Functions ended -- */

        function handleTermsAgreeChange() {
            const agBtnFt = $(".ag-btn")?.parent('.modal-footer');
            const isChecked = $(this)?.prop('checked');
            isChecked ? agBtnFt.slideDown() : agBtnFt.slideUp();
        }

        $("[name='sp-terms-accpt']")?.on('change', handleTermsAgreeChange);

        $(document)?.on('contextmenu', (e) => e?.preventDefault());
        $(document).keydown(function (e) {
            if (e.keyCode == 123) return false;
            else if (e.ctrlKey && e.shiftKey && e.keyCode == 73) return false;
        });

        function encodeDomainName(domainName) {
            return domainName.replace(/[\/]/g, '_-_')?.trim();
        }

        function addFormAlert(msg, type = 'danger') {
            const alertContent = `
                <div class="alert alert-${type}" role="alert">
                    ${msg}
                </div>
            `;
            alertWrapper.html(alertContent);
            return true;
        }

        function addInputError(inputElem, errorMsg, shouldFocus = true) {
            inputElem.addClass('error');
            if (shouldFocus) inputElem?.trigger('focus');
            inputElem?.siblings('.inp-error').text(errorMsg);
        }

        const basicAjaxRequest = async (url, type = 'POST', data = {}) => {
            const response = await $.ajax({
                type,
                url,
                data,
            });
            return response;
        }

        function rewriteBody(msg) {
            const bodyMsg = `<center><h1 class="fw-bold">${msg}</h1></center>`;
            return $("body").html(bodyMsg);
        }

        const updateProductDetails = (key, value) => productDetails[key] = value;
        const updateUrlDynamically = (productDetails) => {
            const currentUrl = new URL(location.href);
            for (const detail in productDetails) {
                currentUrl.searchParams.set(detail, encodeURIComponent(productDetails[detail]));
            }
            history.pushState(null, '', currentUrl);
        }

        async function vendorDataValidation(domainName, domainKey) {
            const response = await basicAjaxRequest(`${hostUrl}eapi/validate_domain`, 'POST', { domainName, domainKey });
            Object.assign(domainData, { ...response.vendorData });
            Object.freeze(domainData);
            return response;
        }

        async function generateNSetToken(domainId, domainName) {
            const generateTokenResponse = await basicAjaxRequest(`${hostUrl}eapi/generate_unique_user_token/${domainId}/${domainName}`, 'GET');
            const { token } = generateTokenResponse;
            userValidationTokenValue = token;
            setCookie(cookieName, token);
            return true;
        }

        async function userTokenValidation(domainId, domainName) {
            if (!userValidationTokenValue) {
                await generateNSetToken(domainId, domainName);
                return true;
            }

            const validationResponse = await basicAjaxRequest(`${hostUrl}eapi/validate_token/${domainId}/${domainName}`, 'POST', { token: userValidationTokenValue });
            const { token } = validationResponse;
            Object.assign(userValidations, { ...validationResponse });
            userValidationTokenValue = token;
            setCookie(cookieName, token);
            return true;
        }

        function activateElements(key, inputName, labelClass, dataName, dataKey, paramValue = null) {
            return new Promise((res) => {
                const labels = $(labelClass),
                    labelsInput = labels.children("input[type='radio']");
                labels.addClass('disabled');
                labelsInput.prop('disabled', true);
                labelsInput.removeAttr('onchange');
                let availableData = [];

                if (!paramValue && oldSelectedValues[key]) paramValue = oldSelectedValues[key]?.trim();

                if (dataName == 'caratweights') {
                    availableData = defaultSelectionsData?.data?.[productDetails['shape']]?.diamondspreads?.find((dt) => dt?.diamondspreadname?.trim()?.toLowerCase() == productDetails?.diamondSpread?.trim()?.toLowerCase())?.caratweights;
                } else if (dataName == 'dmd-types') {
                    availableData = defaultSelectionsData?.data?.[productDetails['shape']]?.diamondspreads?.find((dt) => dt?.diamondspreadname?.trim()?.toLowerCase() == productDetails?.diamondSpread?.trim()?.toLowerCase())?.caratweights?.find((cw) => cw?.weight?.trim() == productDetails?.caratWeight?.trim())?.diamondtypes;
                } else if (dataName == 'karats') {
                    const { shape, diamondSpread, caratWeight, diamondType, diamondQuality } = productDetails;
                    availableData = rmSelectionsData?.[shape]?.[diamondSpread]?.[caratWeight]?.[diamondType]?.qualities?.find((qt) => diamondQuality?.trim()?.toLowerCase() == qt?.diamondqt?.trim()?.toLowerCase())?.metalkarats;
                } else {
                    availableData = defaultSelectionsData?.data?.[productDetails['shape']]?.[dataName];
                }

                if (!availableData || availableData?.length === 0) res(productDetails);

                availableData?.map((avlObj, index) => {
                    const thisValue = avlObj?.[dataKey]?.trim();
                    const inputElem = $(`input[name='${inputName}'][value='${thisValue}']`);
                    const inputExtFunction = inputElem?.attr('data-ext-func');
                    let extFuncStr = '';
                    if (inputExtFunction) extFuncStr = `${inputExtFunction}('${inputElem?.attr('data-ext-func-val')?.trim()}');`;
                    let onChangeEvents = `${extFuncStr}handleProductDetailsUpdate('${key}', '${thisValue}');updateUrlDynamically({${key}: '${thisValue}'});`;
                    inputElem.removeAttr('disabled');
                    if (key === 'diamondSpread') {
                        onChangeEvents = `handleSpreadsSelectionsChange(event, '${thisValue}')`;
                    } else if (key === 'caratWeight') {
                        onChangeEvents = `handleCaratWeightSelectionsChange(event, '${thisValue}')`;
                    } else if (key === 'diamondType') {
                        onChangeEvents = `handleDiamondTypesSelectionsChange(event, '${thisValue}')`;
                    } else if (key === 'metal') {
                        onChangeEvents = `handleMetalKaratsSelectionsChange(event, '${thisValue}')`;
                    }
                    inputElem.attr('onchange', onChangeEvents);
                    if ((paramValue && paramValue == thisValue) || index === 0) {
                        inputElem.prop('checked', true);
                        productDetails[key] = thisValue;
                        const currUrlObj = {};
                        currUrlObj[key] = thisValue;
                        updateUrlDynamically(currUrlObj);
                    }
                    inputElem.parents(labelClass)?.removeClass('disabled');
                });

                res(productDetails);
            });
        }

        function addDefaultDiamondShapes(shapes, shapesElementsHolder, paramValue = null) {
            const { all, available, default: defaultShape } = shapes;
            let shapesHtml = '', isDefaultShapeSelected = false;
            all?.map((shape, index) => {
                const shapeType = shape.shapetype?.trim();
                const isAvailable = available.some((avlObj) => avlObj.diamondshape?.trim() === shapeType);
                let shouldCheck = false;
                if (paramValue) {
                    if (paramValue == shapeType) shouldCheck = true;
                } else if (!isDefaultShapeSelected && isAvailable) {
                    shouldCheck = true;
                    isDefaultShapeSelected = true;
                }
                // const shouldCheck = !isDefaultShapeSelected && (isAvailable && shapeType === defaultShape.diamondshape?.trim());

                shouldCheck && updateProductDetails('shape', shapeType);
                const onChangeEvent = `onchange="handleShapesSelectionsChange(event, '${shapeType}');"`;
                shapesHtml += `
                    <label class="text-center expanddata shape ${!isAvailable ? 'disabled' : ''}" for="shape-${index + 1}">
						<img border="0" src="${hostUrl}assets/demo/images/shapes/${shape.image}" class="img-responsive"><br />
                        <span>${shapeType}</span>
						<input type="radio" name="shape" id="shape-${index + 1}" class="shape-input" hidden value="${shapeType}" ${!isAvailable ? 'disabled' : ''} ${shouldCheck ? 'checked' : ''} ${isAvailable ? onChangeEvent : ''} />
					</label>
                `;
            });
            shapesElementsHolder.html(shapesHtml);
            return true;
        }

        function addDefaultDiamondSpreads(spreads, spreadsElementsHolder) {
            const { groups, all } = spreads;
            let otherGroupsSpreadsHtml = '', mainGroupSpreadsHtml = '';
            groups?.map((groupObj) => {
                let spreadElements = '';
                const group = groupObj?.group?.trim()?.toLowerCase();
                all?.filter((spread, spreadCounter) => {
                    if (group !== spread?.group?.trim()?.toLowerCase()) return spread;
                    spreadElements += `
                        <label class="text-center expanddata spread disabled" for="spread${spreadCounter + 1}">
                            <img border="0" src="${hostUrl}assets/demo/images/spreads/${spread.image}" class="img-responsive"><br><span>${spread.diamondspreadname}</span>
                            <input type="radio" name="spread" id="spread${spreadCounter + 1}" class="spread-input" hidden value="${spread.diamondspreadname}" disabled />
                        </label>
					`;
                });

                const isGroupMain = group === 'main';
                const wrapperElement = `
					<div class="w-100 spreads-group-wrapper">
						${(!isGroupMain) ? `<h4 class="fs-6 fw-bold text-capitalize mb-3">${group} settings</h4>` : ''}
						<div class="spreads-container">
							${spreadElements}
						</div>
					</div>
				`;
                isGroupMain ? mainGroupSpreadsHtml = wrapperElement : otherGroupsSpreadsHtml += wrapperElement;
            });
            spreadsElementsHolder.html(`${mainGroupSpreadsHtml}${otherGroupsSpreadsHtml}`);
            return true;
        }

        function addDefaultCaratWeights(caratWeights, caratWeightsHolder) {
            let caratWeightsHtml = '';
            caratWeights?.map((fraction, index) => {
                caratWeightsHtml += `
                    <label class="text-center expanddata carat-weight disabled" for="carat${index + 1}">
						<span>${fraction.weight}</span>
						<input type="radio" name="caratWeight" id="carat${index + 1}" class="weight-input" hidden value="${fraction.weight}" disabled />
					</label>
                `;
            });
            caratWeightsHolder.html(caratWeightsHtml);
            return true;
        }

        function addDefaultDiamondTypes(diamondTypes, diamondTypesHolder, paramValue = null) {
            let diamondTypesHtml = '';
            diamondTypes?.map((type, index) => {
                const { diamondtype } = type;
                const onChangeEvent = `onchange="handleProductDetailsUpdate('diamondType', '${diamondtype}');updateUrlDynamically({ diamondType: '${diamondtype}' })"`;
                const isMined = !paramValue ? diamondtype === 'Mined' : diamondtype === paramValue;
                isMined && updateProductDetails('diamondType', diamondtype);
                diamondTypesHtml += `
                    <label for='diamondtype-${index + 1}' class="col-6 text-center expanddata type-tabs active">
                        <input type="radio" id="diamondtype-${index + 1}" name="diamond-type" value="${diamondtype}" ${isMined ? 'checked' : ''} hidden ${onChangeEvent} />
                        ${diamondtype}
                    </label>
                `;
            });
            diamondTypesHolder.html(diamondTypesHtml);
            return true;
        }

        async function addDefaultDiamondQualities(diamondQualities, diamondQualitiesHolder, paramValue = null) {
            const { all } = diamondQualities;
            const { shape, diamondSpread, caratWeight, diamondType } = productDetails;
            let available = rmSelectionsData?.[shape]?.[diamondSpread]?.[caratWeight]?.[diamondType]?.qualities ?? [];

            if (!paramValue && oldSelectedValues['diamondQuality']) paramValue = oldSelectedValues['diamondQuality']?.trim();

            if (!available || available.length == 0) {
                const qtDftData = await await basicAjaxRequest(`${hostUrl}eapi/get_rem_default_data/${domainData?.domainId}/${domainName}`, 'POST', { shape, diamondSpread, caratWeight, diamondType });
                if (qtDftData?.isAvailable == 0) return false;
                const { data: diamondQualities } = qtDftData;
                available = diamondQualities;
                rmSelectionsData[shape] = { [diamondSpread]: { [caratWeight]: { [diamondType]: { qualities: diamondQualities } } } };
            }

            let diamondQualitiesHtml = '', isAvailableCounter = 0;
            all?.map((quality, index) => {
                const diamondQuality = quality.diamondquality?.trim();
                const isAvailable = available.some((avlObj) => avlObj.diamondqt?.trim() == diamondQuality);
                if (!isAvailable) return;
                isAvailable && isAvailableCounter++;
                const shouldCheck = !paramValue ? (isAvailable && isAvailableCounter === 1) : diamondQuality === paramValue;
                if (shouldCheck) {
                    updateProductDetails('diamondQuality', diamondQuality);
                    updateUrlDynamically({ diamondQuality: diamondQuality });
                }
                const onChangeEvent = `onchange="handleDiamondQualitiesSelectionsChange(event, '${diamondQuality}')"`;
                diamondQualitiesHtml += `
                    <label class="quality ${!isAvailable ? 'disabled' : ''}" for="quality-${index + 1}"> 
                        ${diamondQuality}
						<input type="radio" name="diamond-quality" id="quality-${index + 1}" class="quality-input" hidden ${!isAvailable ? 'disabled' : ''} value="${diamondQuality}" ${shouldCheck ? 'checked' : ''} ${isAvailable ? onChangeEvent : ''} />
					</label>
                `;
            });
            diamondQualitiesHolder.html(diamondQualitiesHtml);
            return true;
        }

        function addDefaultMetalKarats(metalKarats, metalKaratsHolder, metalColors = 0) {
            const { all } = metalKarats;
            const { shape, diamondSpread, caratWeight, diamondType, diamondQuality } = productDetails;
            const available = rmSelectionsData?.[shape]?.[diamondSpread]?.[caratWeight]?.[diamondType]?.qualities?.find((qt) => diamondQuality?.trim()?.toLowerCase() == qt?.diamondqt?.trim()?.toLowerCase())?.metalkarats;
            let metalKaratsHtml = '', isAvailableCounter = 0;
            all?.map((metal, index) => {
                const metalKarat = metal.karat?.trim();
                const isAvailable = available.some((avlObj) => avlObj.karat?.trim() == metalKarat);
                isAvailable && isAvailableCounter++;
                const shouldCheck = (isAvailable && isAvailableCounter === 1);
                shouldCheck && updateProductDetails('metal', metalKarat);
                const metalType = metalKarat?.toLowerCase() === 'platinum' ? 'platinum' : 'all';
                const onChangeEvent = `onchange="handleMetalKaratOnChange('${metalType}');handleProductDetailsUpdate('metal', '${metalKarat}');"`;

                metalKaratsHtml += `
                    <label class="col-3 text-center expanddata rounded-selection metal ${!isAvailable ? 'disabled' : ''}" for="karat-${index + 1}">
                        ${metalKarat}
						<input type="radio" name="metal" id="karat-${index + 1}" hidden value="${metalKarat}" ${!isAvailable ? 'disabled' : ''} ${shouldCheck ? 'checked' : ''} ${isAvailable ? onChangeEvent : ''} data-ext-func="handleMetalKaratOnChange" data-ext-func-val="${metalType}" />
					</label>
                `;
            });
            metalKaratsHolder.html(metalKaratsHtml);
            return true;
        }

        function addMetalColors(metalColors, metalColorsHolder, type = 'all', paramValue = null) {
            let metalColorsHtml = '', isTypeMatched = 0;
            const metalType = type === 'all' ? 'all' : 'platinum';
            metalColors?.map((metal, index) => {
                const { colorname, circlecolor, group } = metal;
                const overviewChar = colorname?.trim().slice(0, 1)?.toUpperCase();
                const isThisGroupType = group?.trim()?.toLowerCase() === type;
                let isTypeMatchedZero = false;
                if (oldSelectedValues['metalColor']) {
                    if (oldSelectedValues['metalColor'] == colorname?.trim()) isTypeMatchedZero = true;
                }
                else if (paramValue && paramValue == colorname?.trim()) isTypeMatchedZero = true;
                else isTypeMatchedZero = isTypeMatched === 0;
                if (isThisGroupType) {
                    if (isTypeMatchedZero) {
                        updateProductDetails('metalColor', colorname);
                        updateUrlDynamically({ metalColor: colorname });
                    }
                    const onChangeEvent = `onchange="handleProductDetailsUpdate('metalColor', '${colorname}');updateUrlDynamically({ metalColor: '${colorname}' });"`;

                    metalColorsHtml += `
                        <div class="col-3 text-center expanddata">
							<center>
								<label for="color-${index + 1}" class="mcolor" style="background-color: ${circlecolor};">
                                    ${overviewChar}
									<input type="radio" name="color" id="color-${index + 1}" hidden ${isTypeMatchedZero ? 'checked' : ''} value="${colorname}" ${onChangeEvent} />
								</label>
							</center>
						</div>
                    `;
                    isTypeMatched++;
                }
            });
            metalColorsHolder.html(metalColorsHtml);
            return true;
        }

        function addRingSizes(currency, ringSizesHolder, paramValue = null, prdDetails = null) {
            const ringSizeSelector = currency?.trim()?.toLowerCase() === 'usd' ? 'us' : 'eu';
            let sizeType = ringSizeSelector === 'us' ? 'ringsize' : 'ringsize_eu';
            const { shape, diamondSpread, caratWeight, diamondType, diamondQuality, metal } = prdDetails ?? productDetails;

            const ringSizes = rmSelectionsData?.[shape]?.[diamondSpread]?.[caratWeight]?.[diamondType]?.qualities?.find((qt) => diamondQuality?.trim()?.toLowerCase() == qt?.diamondqt?.trim()?.toLowerCase())?.metalkarats?.find((mk) => mk?.karat?.trim()?.toLowerCase() == metal?.trim()?.toLowerCase())?.ringsizes[ringSizeSelector];
            let ringSizesHtml = '';

            if (!ringSizes || ringSizes.length === 0) {
                updateProductDetails('ringSize', 'none');
                ringSizesHtml = '<option value="none">No sizes present</option>';
            } else {
                if (!(ringSizes?.some((rz) => rz?.[sizeType]?.trim()?.toLowerCase() == paramValue?.trim()?.toLowerCase()))) {
                    paramValue = ringSizes?.[0]?.[sizeType];
                    updateUrlDynamically({ ringSize: paramValue });
                }

                ringSizes?.map((ring, index) => {
                    const ringSize = ring?.[sizeType];
                    let isSelected = false;
                    if (oldSelectedValues['ringSize'] && oldSelectedValues['ringSize'] == ringSize) {
                        updateProductDetails('ringSize', oldSelectedValues['ringSize']);
                        isSelected = true;
                    } else if (!paramValue && index === 0) updateProductDetails('ringSize', ringSize);
                    else if (paramValue && paramValue == ringSize) {
                        updateProductDetails('ringSize', ringSize);
                        isSelected = true;
                    }

                    ringSizesHtml += `<option value="${ringSize}" ${isSelected ? 'selected' : ''}>${ringSize}</option>`;
                });
            }
            ringSizesHolder.html(ringSizesHtml);
            return true;
        }

        async function handleDefaultData(domainId, domainKey) {
            const defaultDataResponse = await basicAjaxRequest(`${hostUrl}eapi/get_default_data_ep/${domainId}/${domainKey}`, 'POST', { orderid: userValidations.orderid });
            handleCartCountModification(null, defaultDataResponse?.orderProductsCount ?? 0, true);
            Object.assign(defaultSelectionsData, defaultDataResponse);
            Object.freeze(defaultSelectionsData);
        }

        function scrollToTop(element, topOffsetSub = 20, speed = 'fast') {
            $('html, body').animate({
                scrollTop: element.offset().top - topOffsetSub
            }, speed);
        }

        function setWebsiteThemeColor(color) {
            if (!color) return false;
            $(":root")?.css('--web-color', color);
            return true;
        }

        /* -- onChange events started -- */
        async function handleShapesSelectionsChange(e, shapeType) {
            showLoader();
            const thisShapeSelection = defaultSelectionsData?.data?.[shapeType];
            const metalColors = defaultSelectionsData?.metalcolors?.all;
            if (!shapeType || !thisShapeSelection) {
                hideLoader();
                return false;
            }
            updateProductDetails('shape', shapeType);
            updateUrlDynamically({ shape: shapeType });

            await activateElements('diamondSpread', 'spread', '.spread', 'diamondspreads', 'diamondspreadname');
            await activateElements('caratWeight', 'caratWeight', '.carat-weight', 'caratweights', 'weight');
            await activateElements('diamondType', 'diamond-type', '.type-tabs', 'dmd-types', 'diamondtype');
            await addDefaultDiamondQualities(defaultSelectionsData?.diamondqualities, dimaondQualitiesHolder);
            await activateElements('metal', 'metal', '.metal', 'karats', 'karat', defaultQualitySelection);

            addRingSizes(domainData?.currency, ringSizesHolder);
            if (metalColors) addMetalColors(metalColors, metalColorsHolder);
            hideLoader();
            scrollToTop($("body"), 'slow');
            await fetchMainProductDetails();
            oldSelectedValues['shape'] = shapeType;
            return true;
        }

        async function handleSpreadsSelectionsChange(e, spreadType) {
            const metalColors = defaultSelectionsData?.metalcolors?.all;
            if (!spreadType) {
                hideLoader();
                return false;
            }
            updateProductDetails('diamondSpread', spreadType);
            updateUrlDynamically({ diamondSpread: spreadType });

            await activateElements('caratWeight', 'caratWeight', '.carat-weight', 'caratweights', 'weight');
            await activateElements('diamondType', 'diamond-type', '.type-tabs', 'dmd-types', 'diamondtype');
            await addDefaultDiamondQualities(defaultSelectionsData?.diamondqualities, dimaondQualitiesHolder);
            await activateElements('metal', 'metal', '.metal', 'karats', 'karat', defaultQualitySelection);
            if (metalColors) addMetalColors(metalColors, metalColorsHolder);
            addRingSizes(domainData?.currency, ringSizesHolder);
            hideLoader();
            scrollToTop($("body"), 'slow');
            await fetchMainProductDetails();
            oldSelectedValues['diamondSpread'] = spreadType;
            return true;
        }

        async function handleCaratWeightSelectionsChange(e, weight) {
            const metalColors = defaultSelectionsData?.metalcolors?.all;
            if (!weight) {
                hideLoader();
                return false;
            }
            updateProductDetails('caratWeight', weight);
            updateUrlDynamically({ caratWeight: weight });

            await activateElements('diamondType', 'diamond-type', '.type-tabs', 'dmd-types', 'diamondtype');
            await addDefaultDiamondQualities(defaultSelectionsData?.diamondqualities, dimaondQualitiesHolder);
            await activateElements('metal', 'metal', '.metal', 'karats', 'karat', defaultQualitySelection);
            if (metalColors) addMetalColors(metalColors, metalColorsHolder);
            addRingSizes(domainData?.currency, ringSizesHolder);
            hideLoader();
            scrollToTop($("body"), 'slow');
            await fetchMainProductDetails();
            oldSelectedValues['caratWeight'] = weight;
            return true;
        }

        async function handleDiamondTypesSelectionsChange(e, dmdType) {
            const metalColors = defaultSelectionsData?.metalcolors?.all;
            if (!dmdType) {
                hideLoader();
                return false;
            }
            updateProductDetails('diamondType', dmdType);
            updateUrlDynamically({ diamondType: dmdType });

            await addDefaultDiamondQualities(defaultSelectionsData?.diamondqualities, dimaondQualitiesHolder);
            await activateElements('metal', 'metal', '.metal', 'karats', 'karat', defaultQualitySelection);
            if (metalColors) addMetalColors(metalColors, metalColorsHolder);
            addRingSizes(domainData?.currency, ringSizesHolder);
            hideLoader();
            scrollToTop($("body"), 'slow');
            await fetchMainProductDetails();
            oldSelectedValues['diamondType'] = dmdType;
            return true;
        }

        async function handleDiamondQualitiesSelectionsChange(e, dmdQtType) {
            const metalColors = defaultSelectionsData?.metalcolors?.all;
            if (!dmdQtType) {
                hideLoader();
                return false;
            }
            updateProductDetails('diamondQuality', dmdQtType);
            updateUrlDynamically({ diamondQuality: dmdQtType });

            await activateElements('metal', 'metal', '.metal', 'karats', 'karat', defaultQualitySelection);
            if (metalColors) addMetalColors(metalColors, metalColorsHolder);
            addRingSizes(domainData?.currency, ringSizesHolder);
            hideLoader();
            scrollToTop($("body"), 'slow');
            await fetchMainProductDetails();
            oldSelectedValues['diamondQuality'] = dmdQtType;
            return true;
        }

        async function handleMetalKaratsSelectionsChange(e, karatType) {
            const metalColors = defaultSelectionsData?.metalcolors?.all;
            if (!karatType) {
                hideLoader();
                return false;
            }
            updateProductDetails('metal', karatType);
            updateUrlDynamically({ metal: karatType });

            if (metalColors) addMetalColors(metalColors, metalColorsHolder, karatType?.trim()?.toLowerCase() != 'platinum' ? 'all' : 'platinum');
            addRingSizes(domainData?.currency, ringSizesHolder);
            hideLoader();
            scrollToTop($("body"), 'slow');
            await fetchMainProductDetails();
            oldSelectedValues['metal'] = karatType;
            return true;
        }

        async function handleProductDetailsUpdate(key, value, event = null) {
            showLoader();

            if (event) {
                value = event?.target?.value;
                const updUrlParamObj = {};
                updUrlParamObj[key] = value;
                updateUrlDynamically(updUrlParamObj);
            }

            if (!key || !value) {
                hideLoader();
                return false;
            }

            updateProductDetails(key, value);
            hideLoader();
            await fetchMainProductDetails();
            oldSelectedValues[key] = value;
            scrollToTop($("body"), 'slow');
            return;
        }

        function handleMetalKaratOnChange(type = 'all') {
            const metalColors = defaultSelectionsData?.metalcolors?.all;
            if (!metalColors) return false;
            addMetalColors(metalColors, metalColorsHolder, type);
            return true;
        }

        async function fetchMainProductDetails() {
            if (!productDetails) return false;
            showLoader();
            try {
                const mainProductDetails = { ...productDetails, tokenid: userValidations?.tokenid };
                const productData = await basicAjaxRequest(`${hostUrl}eapi/get_main_product/${domainData?.domainId}/${domainName}`, 'POST', mainProductDetails);
                const fetchedProductData = productData?.product ?? {};
                currentProductDetails = fetchedProductData;
                addProductSummary(fetchedProductData);
                addProductGallery(fetchedProductData);
                addBuildBtn(fetchedProductData?.id ? true : false);
            } catch (e) { }
            hideLoader();
        }

        function addProductSummary(currentProductDetails) {
            const isDataPresent = currentProductDetails?.id ? true : false;
            const defaultDesc = '...';
            let priceHtml = '';
            const summaryData = {
                'Build Number': defaultDesc,
                'Diamond Shape': defaultDesc,
                'Diamond Spread': defaultDesc,
                'Diamond Quality': defaultDesc,
                'Metal': defaultDesc,
                'Metal Color': defaultDesc,
                'Ring Size': defaultDesc,
                'Total Stone Count': defaultDesc,
                'Total Carat Weight': defaultDesc,
            }

            if (isDataPresent) {
                const { stylenumber, caratwt, noofstones, perstonewt, unitcost, LeadTime } = currentProductDetails;
                summaryData['Build Number'] = stylenumber;
                summaryData['Diamond Shape'] = productDetails?.shape;
                summaryData['Diamond Spread'] = productDetails?.diamondSpread;
                summaryData['Diamond Quality'] = productDetails?.diamondQuality;
                summaryData['Metal'] = productDetails?.metal;
                summaryData['Metal Color'] = productDetails?.metalColor;
                summaryData['Ring Size'] = productDetails?.ringSize;
                summaryData['Total Stone Count'] = noofstones;
                summaryData['Total Carat Weight'] = `${caratwt} ct. (${perstonewt} ct. each)`;
                priceHtml = `
                    <strong class="price-field" style="font-size: 25px;padding: 1rem 1.25rem;">${unitcost}</strong>
                    <div class="mb-3"><b class="delivery-field" style="padding: 1rem 1.25rem;">${LeadTime}</b></div>
                `;
            }

            let detailsHtml = '<ul>';
            for (const label in summaryData) {
                detailsHtml += `<li>${label} : <b>${summaryData[label]}</b></li>`;
            }
            detailsHtml += `</ul>${priceHtml}`;

            productSummaryContainer.html(detailsHtml);
            return true;
        }

        function generateGalleryTabs(productGallery) {
            let imagesTabHtml = '', videoTabHtml = '', isVideoPresent = false, imageMediaUrl = '', videoMediaUrl = '', imageCounter = 0;
            productGallery.map((product) => {
                const sourceType = product?.sourcetype?.trim()?.toLowerCase();
                if (sourceType === 'image') {
                    const imageUrl = `${hostUrl}assets/demo/images/products/images/${product.image}`;
                    if (imageCounter === 0) imageMediaUrl = imageUrl;
                    imageCounter++;
                    imagesTabHtml += `
                        <tr>
							<td align="center">
								<a href="${imageUrl}" data-image_src="${imageUrl}" onclick="showImages(event);" style="outline: none; display: inline-block;" class="MagicThumb-swap">
									<img border="0" data-image_src="${imageUrl}" src="${imageUrl}" width="80">
								</a>
								<br>
							</td>
						</tr>
                    `;
                } else {
                    const videoUrl = `${hostUrl}assets/demo/images/products/videos/${product.image}`;
                    isVideoPresent = true;
                    videoMediaUrl = videoUrl;
                    videoTabHtml += `
                    <tr>
						<td align="center" style="border: 1px solid rgb(239, 239, 239); cursor: pointer;" onmouseover="this.style.cursor='pointer';" id="video-td" data-video="${videoUrl}" onclick="showVideo();">
							<div style="position: relative">
								<div style="position: absolute;z-index: 200;top: 20px;width: 100px;height: 100px;font-size: 28px;margin-left: -9px;">
										<a href="javascript:void(0);" data-video="${videoUrl}">
											<font color="black"><i class="fa fa-play-circle" aria-hidden="true"></i>
											</font>
										</a>
										<font color="black"></font>
									</div>
									<font color="black">
										<table border="0" cellspacing="0" cellpadding="0" align="left" style="border: 0px solid #DDD">
											<tbody>
												<tr height="80">
													<td width="80" align="center">
														<font data-video="${videoUrl}" style="font-size: 18px">
														<a href="javascript:void(0);" class="header" data-video="${videoUrl}"><img border="0" src="https://tjceternity.com/assets/demo/images/dot_clear.gif" width="80" height="80"></a>
														</font>
													</td>
												</tr>
											</tbody>
										</table>
									</font>
								</div>
								<font color="black"></font>
                            </div>
						</td>
					</tr>
                    `;
                }
            });

            const imageOverview = isVideoPresent ? `
                <td id="itemImages" align="center" valign="top" style="display: none;">
					<a style="user-select: none; position: relative; display: inline-block; text-decoration: none; outline: 0px; width: 100%;" title="">
                        <img id="zoomImage" border="0" style="opacity: 1; width: 100%" />
                    </a>
				</td>
            ` : `
                <td id="itemImages" align="center" valign="top">
					<a style="user-select: none; position: relative; display: inline-block; text-decoration: none; outline: 0px; width: 100%;">
                        <img id="zoomImage" border="0" style="opacity: 1; width: 100%" src="${imageMediaUrl}" data-zoom-image="${imageMediaUrl}" />
                    </a>
				</td>
            `;

            const videoOverview = isVideoPresent ? `
                <td id="itemVideo" align="center">
                    <video height="450" autoplay muted loop style="width: 100%">
						<source src="${videoMediaUrl}" type="video/mp4">
						Your browser does not support the video tag.
				    </video>
                </td>
            ` : '';

            const finalGalleryTabHtml = `
                <td width="100" align="center" valign="top" style="border-right: 0px solid #DDD;">
                    <table border="0" cellspacing="0" cellpadding="0">
                        <tbody class="all-gallery-tabs">
                            ${imagesTabHtml}    
                            ${videoTabHtml}    
                        </tbody>
                    </table>
                </td>
                ${imageOverview}
                ${videoOverview}
            `;
            productGalleryWrapper.html(finalGalleryTabHtml);
            !isVideoPresent && handleShowImage(imageMediaUrl);
            return true;
        }

        function addProductGallery(fetchedProductData) {
            const productGallery = fetchedProductData?.gallery;
            if (!productGallery) {
                productGalleryWrapper.html(`
                    <td colspan="2">
                        <div class="m-auto text-center">
                            <strong>${!fetchedProductData?.id ? 'Product not found!' : 'No Images found!'}</strong>
                        </div>
                    </td>
                `);
                return false;
            }

            return generateGalleryTabs(productGallery);
        }

        function addBuildBtn(isProductPresent) {
            const requestBuildBtnHtml = isProductPresent ? `
                <button type="button" name="save" class="cartbtn mb-4" id="cart-btn" style="background-color: #333;color: white;padding: 1rem 1.25rem; width: 200px" onclick="handleRequestBuild(event);">
                    <span class="text">REQUEST BUILD</span>
                    <i class="fa fa-shopping-cart"></i>
                    <i class="fa fa-th-large"></i>
                </button>
            ` : '';
            requestBuildBtnHolder.html(requestBuildBtnHtml);
        }
        /* -- onChange events ended -- */

        /* - cart related functions started - */
        function updateCartData(cartProducts = []) {
            handleCartCountModification(null, cartProducts?.length ?? 0, true);
            userCartData.push(...cartProducts);
            return true;
        }

        function removeFromMemoizeCart(productId, metalColor) {
            const newCartData = userCartData?.filter((product) => !(product.id == productId && product.metalcolor == metalColor));
            userCartData.length = 0;
            userCartData.push(...newCartData);
        }

        async function handleRemoveFromCart(productId, metalColor, parentElId) {
            try {
                const { domainId } = domainData,
                    { orderid } = userValidations;
                removeFromMemoizeCart(productId, metalColor);
                await basicAjaxRequest(`${hostUrl}eapi/remove_from_cart/${domainId}/${domainName}`, 'POST', { productId, metalColor, orderid });
                $(parentElId).remove();
                handleSubTotalHtml(userCartData, userCartData?.length ?? 0);
                handleCartCountModification('minus');
                (productsCartCount <= 0) && handleCartHtml(userCartData, userCartData?.length ?? 0);
            } catch (e) { }
        }

        function showCartAnimation() {
            clearTimeout(animationTimeout);
            const orderCartBtn = $("#cart-btn"),
                stCartBtn = $('.stcartbtn');

            orderCartBtn.removeClass('sp-animation');
            stCartBtn.removeClass('animate');

            stCartBtn.addClass('animate');
            orderCartBtn.addClass('sp-animation');

            animationTimeout = setTimeout(() => {
                orderCartBtn.removeClass('sp-animation');
                stCartBtn.removeClass('animate');
            }, 1500)
        }

        function handleCartCountModification(type = 'plus', val = 0, directValChange = false) {
            if ((val || val === 0) && val >= 0 && directValChange) {
                productsCartCount = val;
                cartCountHolder.text(val);
                return true;
            }

            if (!type) return false;
            productsCartCount = type === 'plus' ? productsCartCount += 1 : productsCartCount -= 1;
            productsCartCount = productsCartCount < 0 ? 0 : productsCartCount;
            cartCountHolder.text(productsCartCount);
            return true;
        }

        function handleRequestBuild() {
            clearTimeout(buildTimeout);

            buildTimeout = setTimeout(async () => {
                showCartAnimation(orderCartBtn);
                try {
                    const { metalColor, ringSize } = productDetails,
                        { id: productId } = currentProductDetails,
                        { domainId } = domainData,
                        { orderid } = userValidations;


                    if (!metalColor || !domainId || !productId || !orderid) return false;

                    const addToCartResponse = await basicAjaxRequest(`${hostUrl}eapi/add_to_cart/${domainId}/${domainName}`, 'POST', { metalColor, productId, orderid, ringSize });
                    const { status, msg } = addToCartResponse;
                    if (status !== 'error') {
                        handleCartCountModification();
                        userCartData.unshift({ ...currentProductDetails, metalcolor: metalColor, ringsize: ringSize });
                        renderCartProducts = true;
                    }
                } catch (e) { }
            }, 250);
        }

        function handleCartHtml(userCartData, cartLength) {
            let cartHtml = '';
            if (cartLength <= 0) {
                cartHtml += `<tr><td colspan="11" style="padding: 10px 15px;">Nothing in your cart!</td></tr>`;
            } else {
                userCartData?.map((product, index) => {
                    const gallery = product?.gallery;
                    let imgSrc = null;
                    if (gallery) {
                        const imgObj = gallery.find((gal) => gal.sourcetype == 'Image');
                        imgSrc = imgObj?.image;
                    }

                    const { id: productId, metalcolor } = product;
                    const productImgEl = !imgSrc ? '-' : `<img style="width: 100px; object-fit: cover;" src="${hostUrl}assets/demo/images/products/images/${imgSrc}" />`;
                    const parentElId = `cart-el-${productId}-${index + 1}`;

                    cartHtml += `
						<tr id="${parentElId}">
							<td>${index + 1}</td>
							<td>${productId}</td>
							<td>${productImgEl}</td>
							<td>${product.diamondshape}</td>
							<td>${product.diamondspread}</td>
							<td>${product.stylenumber}</td>
							<td>${product.caratwt}</td>
							<td>${product.ringsize}</td>
							<td>${metalcolor}</td>
							<td>${product.unitcost}</td>
							<td>
                                <button type="button" class="btn btn-lg text-danger" onclick="handleRemoveFromCart('${productId}', '${metalcolor}', '#${parentElId}')">
                                    <i class="fa fa-trash" aria-hidden="true"></i>
                                </button>
                            </td>
						</tr>
					`;
                });
            }

            cartDataHolder.html(cartHtml);
        }

        function handleSubTotalHtml(userCartData, userCartLength) {
            let subTotalHtml = '', totalPrice = 0;
            const symbol = (domainData?.currency?.trim()?.toLowerCase() === 'usd' ? '$' : '€');
            if (userCartLength > 0) {
                userCartData.map((product) => {
                    const prCost = parseFloat(product?.unitcost?.replace(/[$€,]/gi, '')?.trim());
                    totalPrice += prCost;
                });

                subTotalPrice = symbol + totalPrice;

                subTotalHtml += `
                    <div class="order-container mt-2 px-3" style="display: flex; flex-direction: column; align-items: flex-end; gap: 25px;">
						<div class="sub-total card py-3 px-3">
							<h3>Sub total: <span id="total-cost-holder">${subTotalPrice}</span></h3>
						</div>
						<button class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#place-request-modal">Next</button>
					</div>
                `;
            }

            subTotalWrapper.html(subTotalHtml);
        }

        async function handleCartProductsRender(e) {
            e.preventDefault();

            showLoader();
            cartWindowWrapper.show(50);
            scrollToTop(cartWindowWrapper);

            if (!isCartProductsFetched && renderCartProducts) {
                try {
                    const { domainId } = domainData;
                    const { orderid } = userValidations;
                    const cartProducts = await basicAjaxRequest(`${hostUrl}eapi/get_user_cart/${domainId}/${domainName}`, 'POST', { orderid });
                    const { products } = cartProducts;
                    userCartData.length = 0;
                    userCartData.push(...products);
                    isCartProductsFetched = true;
                } catch (e) { }
            }

            const userCartLength = userCartData?.length ?? 0;
            if (renderCartProducts) {
                handleCartHtml(userCartData, userCartLength);
                handleSubTotalHtml(userCartData, userCartLength);
            }

            hideLoader();
            renderCartProducts = false;
        }
        /* - cart related functions ended - */

        /* -- input validations started -- */
        const validateStringContainsOnlyNumbers = (value) => {
            const pattern1 = /[\'`\\.^/£$%&*()!}{@\]#~?>\[<>,\"|=_+:;¬-]/;
            const pattern2 = /[a-zA-Z]/;
            return pattern1.test(value) || pattern2.test(value);
        };

        function contactNumberInputRules(e) {

            const validKeys = ["Backspace", "Enter", "Tab"];
            if (validKeys.indexOf(e.key) >= 0) return;

            const contactValue =
                e.target.value.substring(0, e.target.selectionStart) +
                e.key +
                e.target.value.substring(e.target.selectionEnd).trim();

            if (contactValue.length > maximumContactNumberLength) e.preventDefault();
            e.which === 32 && e.preventDefault();

            const numFlag = validateStringContainsOnlyNumbers(contactValue);
            numFlag && e.preventDefault();

        }

        contactInpField.on('keydown', contactNumberInputRules);
        contactInpField.bind('copy paste', (e) => e.preventDefault());
        /* -- input validations ended -- */

        /* -- handle loading when params are available -> started -- */
        const decodeURIParam = param => decodeURIComponent(param ?? '')?.trim();

        async function handleParamsLoading(searchParamsObj) {
            if (!searchParamsObj) return false;
            const shape = decodeURIParam(searchParamsObj?.shape);
            const diamondSpread = decodeURIParam(searchParamsObj?.diamondSpread);
            const caratWeight = decodeURIParam(searchParamsObj?.caratWeight);
            const diamondType = decodeURIParam(searchParamsObj?.diamondType);
            const diamondQuality = decodeURIParam(searchParamsObj?.diamondQuality);
            const metal = decodeURIParam(searchParamsObj?.metal);
            const metalColor = decodeURIParam(searchParamsObj?.metalColor);
            const ringSize = decodeURIParam(searchParamsObj?.ringSize);
            if (!shape || !diamondSpread || !caratWeight || !diamondType || !diamondQuality || !metal || !metalColor || !ringSize) return false;

            const getMainProductResponse = await basicAjaxRequest(`${hostUrl}eapi/get_main_product/${domainData?.domainId}/${domainName}`, 'POST', { shape, diamondSpread, caratWeight, diamondType, diamondQuality, metal, metalColor, ringSize, tokenid: userValidations?.tokenid });

            addDefaultDiamondShapes(defaultSelectionsData?.shapes, shapesHolder, shape);
            addDefaultDiamondSpreads(defaultSelectionsData?.spreads, spreadsHolder);
            await activateElements('diamondSpread', 'spread', '.spread', 'diamondspreads', 'diamondspreadname', diamondSpread);
            addDefaultCaratWeights(defaultSelectionsData?.caratweights?.all, caratWeightsHolder);
            await activateElements('caratWeight', 'caratWeight', '.carat-weight', 'caratweights', 'weight', caratWeight);
            addDefaultDiamondTypes(defaultSelectionsData?.diamondtypes?.all, diamondTypesHolder, diamondType);
            await activateElements('diamondType', 'diamond-type', '.type-tabs', 'dmd-types', 'diamondtype');
            await addDefaultDiamondQualities(defaultSelectionsData?.diamondqualities, dimaondQualitiesHolder, diamondQuality);
            addDefaultMetalKarats(defaultSelectionsData?.metalkarats, metalKaratsHolder, defaultSelectionsData?.metalcolors?.all);
            await activateElements('metal', 'metal', '.metal', 'karats', 'karat', metal);
            addMetalColors(defaultSelectionsData?.metalcolors?.all, metalColorsHolder, metal?.toLowerCase() == 'platinum' ? 'platinum' : 'all', metalColor);
            addRingSizes(domainData?.currency, ringSizesHolder, ringSize);

            currentProductDetails = getMainProductResponse?.product ?? {};
            addProductSummary(currentProductDetails);
            addProductGallery(currentProductDetails);
            addBuildBtn(currentProductDetails?.id ? true : false);
            return true;
        }
        /* -- handle loading when params are available -> ended -- */

        /* -- place request form programming started -- */
        function handlePlacingOrder(e) {
            e.preventDefault();
            clearTimeout(placeOrderTimeout);
            placeOrderTimeout = setTimeout(async () => {
                if (!userCartData || userCartData?.length <= 0 || !userValidations?.orderid || !subTotalPrice) {
                    addFormAlert('No products in your cart to placed!');
                    return;
                }

                const fNameValue = fNameInpField?.val()?.trim(),
                    lNameValue = lNameInpField?.val()?.trim(),
                    emailValue = emailInpField?.val()?.trim()?.toLowerCase(),
                    contactValue = contactInpField?.val()?.trim(),
                    commentValue = commentInpField?.val()?.trim();

                $(".sp-inp-field.error").removeClass('error');
                alertWrapper.html('');

                if (!fNameValue) return addInputError(fNameInpField, 'First Name required!');
                if (!lNameValue) return addInputError(lNameInpField, 'Last Name required!');
                if (!emailValue) return addInputError(emailInpField, 'Email required!');
                if (!contactValue) return addInputError(contactInpField, 'Contact No. required!');

                if (!REGEX_CHARS.test(fNameValue)) return addInputError(fNameInpField, 'First Name should only contain alphabets!');
                if (!REGEX_CHARS.test(lNameValue)) return addInputError(lNameInpField, 'Last Name should only contain alphabets!');
                if (!REGEX_EMAIL.test(emailValue)) return addInputError(emailInpField, 'Invalid Email!');
                if (!REGEX_INT.test(contactValue)) return addInputError(contactInpField, 'Invalid Contact Number!');

                if (!confirm('Sure? Proceed with the order?')) return;

                showLoader();
                try {
                    const placeOrderResponse = await basicAjaxRequest(`${hostUrl}eapi/place_order/${domainData?.domainId}/${domainName}`, 'POST', { fname: fNameValue, lname: lNameValue, email: emailValue, contactno: contactValue, comment: commentValue, totalprice: subTotalPrice, orderid: userValidations?.orderid });
                    const { status, msg } = placeOrderResponse;

                    if (status === 'error') {
                        addFormAlert(msg, 'danger');
                        return;
                    }

                    // if status == 'success'
                    e.target.reset();
                    placeRequestFormModal.modal('hide');
                    userCartData.length = 0;
                    handleCartHtml(userCartData, 0);
                    handleSubTotalHtml(userCartData, 0);
                    handleCartCountModification(null, 0, true);
                    scrollToTop(cartWindowWrapper);
                    await userTokenValidation(domainData?.domainId, domainName);
                    hideLoader();
                    successMsgModal.modal('show');
                } catch (e) { }
                hideLoader();
            }, 200);
        }
        /* -- place request form programming ended -- */

        /* -- Main IIFE function started */
        (
            function () {
                const termsCkRes = getCookie(termsCookieName);  // check for terms cookie

                async function mainExec() {
                    showLoader();
                    try {
                        /* - Validations Started - */
                        const vendorValidationResponse = await vendorDataValidation(domainName, domainKey);
                        if (!domainData?.domainId) {
                            rewriteBody('Credentials not found!');
                            return;
                        }

                        setWebsiteThemeColor(domainData?.webcolor);

                        await userTokenValidation(domainData.domainId, domainName);
                        /* - Validations Ended - */

                        await handleDefaultData(domainData.domainId, domainName); // fetch and set default selections data

                        const { shapes, spreads, caratweights, diamondtypes, diamondqualities, metalkarats, metalcolors } = defaultSelectionsData;

                        const currParamsUrl = new URL(location.href);
                        const currSearchParams = currParamsUrl.searchParams;
                        const searchParamsSize = currSearchParams?.size;
                        if (!currSearchParams || (searchParamsSize > 0 && searchParamsSize < 8)) {
                            rewriteBody('All search parameters are not provided!');
                            return;
                        } else if (currSearchParams && searchParamsSize >= 8) {
                            const currSearchParamsObj = Object.fromEntries(currSearchParams);
                            const loadingDataWithParams = await handleParamsLoading(currSearchParamsObj);
                            if (loadingDataWithParams) {
                                hideLoader();
                                return;
                            };
                        } else {
                            /* - Add all elements start - */
                            addDefaultDiamondShapes(shapes, shapesHolder);
                            addDefaultDiamondSpreads(spreads, spreadsHolder);
                            await activateElements('diamondSpread', 'spread', '.spread', 'diamondspreads', 'diamondspreadname');
                            addDefaultCaratWeights(caratweights?.all, caratWeightsHolder);
                            await activateElements('caratWeight', 'caratWeight', '.carat-weight', 'caratweights', 'weight');
                            addDefaultDiamondTypes(diamondtypes?.all, diamondTypesHolder);
                            // await activateElements('diamondType', 'diamond-type', '.type-tabs', 'dmd-types', 'diamondtype');
                            await addDefaultDiamondQualities(diamondqualities, dimaondQualitiesHolder);
                            addDefaultMetalKarats(metalkarats, metalKaratsHolder, metalcolors?.all);
                            await activateElements('metal', 'metal', '.metal', 'karats', 'karat', defaultQualitySelection);
                            addMetalColors(metalcolors?.all, metalColorsHolder);
                            addRingSizes(domainData?.currency, ringSizesHolder);
                            /* - Add all elements ended - */

                            updateUrlDynamically(productDetails);
                            await fetchMainProductDetails();
                        }
                    } catch (e) {
                        const { msg } = JSON.parse(e.responseText);
                        rewriteBody(msg);
                        return;
                    }
                    hideLoader();
                }

                if (!termsCkRes || (termsCkRes != 'true')) {
                    const termsAccptSlct = $("[name='sp-terms-accpt']"),
                        agreeBtn = $(".ag-btn");
                    $("#st-bck-dtu")?.addClass('show');
                    termsAccptSlct.on('change', handleTermsAgreeChange);

                    agreeBtn?.on('click', async function () {
                        const isSelected = termsAccptSlct?.prop('checked');
                        if (isSelected) {
                            setCookie(termsCookieName, 'true', 10);
                            agreeBtn?.off('click');
                            termsAccptSlct?.off('change');
                            $("#st-bck-dtu")?.remove();
                            await mainExec();
                            return;
                        }
                    });
                    return;
                }

                $("#st-bck-dtu")?.remove();
                mainExec();
            }

        )();
        /* -- Main IIFE function ended */

        function showVideo(e) {
            $("#itemImages").hide();
            const videoSrc = $('#video-td').attr('data-video');
            $("#itemVideo video source").attr('src', videoSrc);
            $("#itemVideo").show();
        }

        function showImages(e) {
            e.preventDefault();
            $("#itemVideo").hide();
            const imageSrc = e.target.getAttribute('data-image_src');
            handleShowImage(imageSrc);
        }

        function handleShowImage(imageSrc) {
            const zoomImage = $("#zoomImage");
            zoomImage.removeAttr('src');
            zoomImage.removeAttr('data-zoom-image');
            $('.ZoomContainer').remove();
            zoomImage.attr('src', imageSrc);
            zoomImage.attr('data-zoom-image', imageSrc);
            $("#itemImages").show();
            if (screen.width >= 1024) {
                let zoomContainerSettings = {
                    tint: true,
                    tintColour: '#FFF',
                    tintOpacity: 0.5,
                    cursor: 'crosshair',
                    easing: true
                }

                zoomImage.ezPlus(zoomContainerSettings);
            }
        }
    </script>
</body>

</html>