<style>
    @media (min-width: 1430px) {
        .container {
            max-width: 1230px;
        }
    }
    body{font-size:16px}
    #header {border-bottom: 1px solid var(--border-color);}
    page-introduction {
        display: flex;
    }
    .page-intro-image{flex: 0 0 auto;padding:0 0 0 30px}
    h1 {
        margin-bottom: 20px;
    }
    .introduction-text {
        color: var(--dark-gray);
    }

    .head-content-more .introduction-text{
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        display: -webkit-box;
        overflow: hidden;
    }
    .firm-directory-list li:nth-child(n+3){content-visibility:auto;contain-intrinsic-size: auto 500px;}
    .call-to-action-banner{content-visibility:auto;contain-intrinsic-size: auto 247px;}
    .provider-helper{content-visibility:auto;contain-intrinsic-size: auto 180px;}
    .buyers-guide-wrapper{content-visibility:auto;contain-intrinsic-size: auto 500px;}
    .pagination-wrapper{content-visibility:auto;contain-intrinsic-size: auto 112px;}
    .faqs-wrapper{content-visibility:auto;contain-intrinsic-size: auto 500px;}
    .related-services-wrapper{content-visibility:auto;contain-intrinsic-size: auto 310px;}

    .m-head-content-more.head-content-more .read-more-intro{display: flex;}
    .m-head-content-more .read-more-intro,.m-head-content-more .read-less-intro {display: none}
    .introduction-text.mini-content {
        /*overflow: hidden;*/
        /*padding-bottom: 20px;*/
        /*position: relative;*/
        /*max-height: 119px;*/
        /*line-height: 23px;*/
    }

    .introduction-text.mini-content::after {
        /*background-image: linear-gradient( 180deg, rgba(255, 255, 255, 0.2) 0, #eef5fc 100% );*/
        /*content: "";*/
        /*width: 100%;*/
        /*height: 40px;*/
        /*position: absolute;*/
        /*bottom: 0;*/
    }
    .introduction-text p {
        margin-bottom: 15px;
    }
    .read-more-intro{padding-top:6px}
    .read-less-intro, .read-more-intro {
        color: var(--primary);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
        line-height: normal;
        padding-bottom: 20px;
    }
    .read-less-intro:hover, .read-more-intro:hover, .review-count:focus, .review-count:hover, button.show_full_summary:hover {
        color: var(--hover-color);
    }
    .page-header-meta {
        justify-content: space-between;
        display: flex;
        padding-bottom: 20px;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 10px;
    }
    .last_update{font-size:16px}
    .listing-tabs{display: flex;}
    .listing-tabs a {
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 600;
        gap: 10px;
    }

    .listing-tabs a:after {
        content: "";
        background-color: var(--primary);
        width: 17px;
        height: 17px;
        -webkit-mask-image: url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="17px" height="17px"><path d="M8.5 0a8.5 8.5 0 1 1 0 17 8.5 8.5 0 1 1 0-17zm.429 5.172c-.229-.229-.6-.229-.828 0s-.229.6 0 .828l1.857 1.857H4.586c-.324 0-.586.262-.586.586s.262.586.586.586h5.455L8.1 10.971c-.229.229-.229.6 0 .828s.6.229.828 0L11.827 8.9c.229-.229.229-.6 0-.828z"/></svg>');
        mask-image: url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="17px" height="17px"><path d="M8.5 0a8.5 8.5 0 1 1 0 17 8.5 8.5 0 1 1 0-17zm.429 5.172c-.229-.229-.6-.229-.828 0s-.229.6 0 .828l1.857 1.857H4.586c-.324 0-.586.262-.586.586s.262.586.586.586h5.455L8.1 10.971c-.229.229-.229.6 0 .828s.6.229.828 0L11.827 8.9c.229-.229.229-.6 0-.828z"/></svg>');
    }

    .listing-tabs a:hover:after, .review-count:hover:after {
        background-color: var(--hover-color);
    }

    .page-intro-image {
        flex: 0 0 auto;
        padding: 0 0 0 30px;
    }
    .introduction-text ol, .introduction-text ul {
        padding-top: 10px;
    }

    .buyers-guide-answer ul li, .faq-questions-description ul li, .introduction-text ol li, .introduction-text ul li {
        position: relative;
        padding-left: 20px;
        margin-bottom: 10px;
        list-style: none !important;
    }

    .introduction-text ul li::before {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='7' height='10'%3E%3Cpath d='M.091 9.172l6.586-4.586L.091 0l2.404 4.586z' fill='%233a7af3'/%3E%3C/svg%3E")0 1px no-repeat;
        height: 14px;
        width: 10px;
        position: absolute;
        left: 0;
        content: "";
        top: 5px;
    }

    .introduction-text ol li h2, .introduction-text ul li h2 {
        font-size: 15px;
        color: var(--gray);
    }
    .introduction-text ol li h3, .introduction-text ul li h3{font-size:16px}

    .introduction-text ol li {
        list-style: decimal !important;
        padding-left: 10px;
    }

    .introduction-text ol {
        padding-left: 25px;
    }

    #filter {
        background: var(--white);
        padding: 24px 0;
    }
    .filter-overlay{display: none}
    .filter-head {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }
    .filter-head-sort-by, .sort-by {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        font-size: 12px;
    }
    .filter-input{position: relative}
    .filter-selection {
        border: 1px solid var(--border-color);
        height: 32px;
        padding: 0 10px 0 12px;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        border-radius: var(--border-radius);
        display: flex;
        cursor: pointer;
        width: 175px;
    }
    .filter-input button.filter-selection{font-size:12px}
    .filter-input button.filter-selection.selected,
    .filter-input.open button.filter-selection{
        border: 1px solid var(--primary);
    }
    .filter-input ul {
        box-shadow: var(--box-shadow);
        position: absolute;
        padding: 15px 12px;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        background: var(--white);
        display: none;
        width: 175px;
        z-index: 3;
    }
    .filter-input.open ul {
        display: flex !important;
        flex-direction: column;
    }
    .filter-input ul li {
        position: relative;
        margin-bottom: 2px;
    }
    .filter-input-ul li:first-child{margin-bottom:15px}
    .filter-input-ul.filter-input-ul li:first-child {
        order: 1;
    }
    .filter-input-ul.filter-input-ul li {
        order: 3;
    }
    .filter-input-ul.filter-input-ul li.checked {
        order: 2;
    }
    .filter-head-sort-by ul li a, .sort-by ul li a {
        padding: 8px 7px;
        color: var(--secondary);
        display: block;
    }

    .filter-head-sort-by ul li a.active, .filter-head-sort-by ul li a:focus, .filter-head-sort-by ul li a:hover, .filter-input ul li label.checked, .filter-input ul li label:focus, .filter-input ul li label:hover, .sort-by ul li a.active, .sort-by ul li a:focus, .sort-by ul li a:hover {
        background: #eef5fc;
        border-radius: var(--border-radius);
    }

    .close-filter, .show-filter,.transBG-link {
        height: 32px;
        width: 86px;
        border: 1px solid var(--primary);
        color: var(--primary);
        font-size: 14px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: var(--border-radius);
        cursor: pointer;
    }

    .close-filter:focus, .close-filter:hover, .show-filter:focus, .show-filter:hover, .transBG-link:hover {
        background: var(--primary);
        color: var(--white);
    }

    .filter-section, .no-directory-list h3 {
        margin-top: 20px;
    }
    .filter-inputs{position: relative;justify-content: space-between;display: flex;}
    .filter-header{display: none}
    .filter-input-elements {
        display: flex;
        width: calc(100% - 84px);
        justify-content: space-between;
    }
    .location-filter .filter-selection {
        width: 200px;
    }
    .categories-filter .filter-selection {
        width: 180px;
    }
    .rate-filter .filter-selection {
        width: 115px;
    }
    .employee-filter .filter-selection, .review-filter .filter-selection, .sort-by .filter-input {
        width: 120px;
    }
    .industries-filter .filter-selection {
        width: 104px;
    }
    .filter-input ul.filter-input-ul {
        width: 315px;
        overflow-y: auto;
        max-height: 285px;
    }
    .industries-filter ul {
        right: 0;
    }
    .filter-input ul li label {
        padding: 8px 7px;
        position: relative;
        word-break: break-all;
        overflow: hidden;
        display: flex;
        gap: 10px;
        align-content: center;
        line-height: normal;
        cursor: pointer;
    }
    .filter-input input {
        height: 32px;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 0 30px 0 12px;
        font-size: 12px;
        width: 100%;
    }
    .filter-input ul li label input {
        height: 0;
        width: 0;
        opacity: 0;
        position: absolute;
        left: 0;
        cursor: pointer;
    }
    .filter-input ul li label::before {
        content: "";
        width: 14px;
        height: 14px;
        display: inline-block;
        border-radius: 2px;
        border: 1px solid var(--gray);
    }
    .filter-input-ul li:first-child::before{content: "";display: block;height: 22px;margin: auto;width:16px;background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12px' height='12px' viewBox='0 0 12 12'%3E%3Cpath d='M11.87,11.25,9.09,8.46h0a5.15,5.15,0,1,0-.6.6v0l2.79,2.78a.5.5,0,0,0,.14.1.41.41,0,0,0,.16,0,.51.51,0,0,0,.17,0,.71.71,0,0,0,.14-.1.5.5,0,0,0,.1-.14.47.47,0,0,0,0-.17.55.55,0,0,0,0-.17A.45.45,0,0,0,11.87,11.25ZM5.14,9.41a4.32,4.32,0,0,1-2.38-.72A4.31,4.31,0,0,1,.94,4.29,4.32,4.32,0,0,1,2.12,2.1a4.29,4.29,0,0,1,4.66-.93A4.21,4.21,0,0,1,8.71,2.75a4.27,4.27,0,0,1,.72,2.38,4.26,4.26,0,0,1-2.65,4A4.18,4.18,0,0,1,5.14,9.41Z' fill='%233A7AF3' /%3E%3C/svg%3E") no-repeat;position: absolute;right: 4px;top:10px;}

    .filter-input ul li label.checked::before {
        background-color: var(--primary);
        border-color: var(--primary);
        mask-image: url('data:image/svg+xml;charset=utf-8,<svg width="16px" height="16px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M14,0 C15.1045695,0 16,0.8954305 16,2 L16,14 C16,15.1045695 15.1045695,16 14,16 L2,16 C0.8954305,16 0,15.1045695 0,14 L0,2 C0,0.8954305 0.8954305,0 2,0 L14,0 Z M12.081,4 L6.586,9.4949 L4.091,7 L3,8.0909 L6.586,11.6767 L13.172,5.0909 L12.081,4 Z"></path></svg>');
        -webkit-mask-image: url('data:image/svg+xml;charset=utf-8,<svg width="16px" height="16px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M14,0 C15.1045695,0 16,0.8954305 16,2 L16,14 C16,15.1045695 15.1045695,16 14,16 L2,16 C0.8954305,16 0,15.1045695 0,14 L0,2 C0,0.8954305 0.8954305,0 2,0 L14,0 Z M12.081,4 L6.586,9.4949 L4.091,7 L3,8.0909 L6.586,11.6767 L13.172,5.0909 L12.081,4 Z"></path></svg>');
        mask-position: bottom;
        -webkit-mask-position: bottom;
        mask-repeat: no-repeat;
        -webkit-mask-repeat: no-repeat;
    }
    .filter-selected{display: none}
    .filter-input ul li.radio-group label::before {
        border-radius: 15px;
    }
    .filter-input ul li.radio-group label.checked::before {
        border-radius: 15px;
        mask-image: none;
        -webkit-mask-image: none;
        background: var(--white);
    }

    .filter-input ul li.radio-group label.checked::after {
        background: var(--primary);
        height: 8px;
        width: 8px;
        border-radius: 8px;
        position: absolute;
        content: "";
        left: 11px;
        top: 12px;
    }

    .apply-filter-action {
        height: 32px;
        background: var(--orange);
        width: 64px;
        color: var(--white);
        justify-content: center;
        align-items: center;
        line-height: normal;
        font-size: 12px;
        border-radius: var(--border-radius);
        cursor: pointer;
        display: flex;
    }

    .apply-filter-action:focus, .apply-filter-action:hover, .cta-wrapper a:focus, .cta-wrapper a:hover, .provider-helper a:focus, .provider-helper a:hover, a.cta-link:focus, a.cta-link:hover {
        background: var(--orange-hover);
    }

    .filter-selection-results-clear {
        justify-content: space-between;
        padding-top: 15px;
        line-height: normal;
        display: flex;
    }
    .filter-selection-results {
        display: flex;
        gap: 15px;
        width: calc(100% - 84px);
        flex-wrap: wrap;
    }
    .selected-input,.more-inputs {
        font-size: 12px;
        border-radius: var(--border-radius);
        cursor: pointer;
        display: flex;
        background: var(--background);
        height: 22px;
        align-items: center;
        padding: 0 8px;
        gap: 5px;
    }
    .more-inputs span{color: var(--secondary)}
    .selected-input button {
        margin-left: 5px;
    }
    .remove-input {
        cursor: pointer;
    }
    .remove-input::before {
        content: "";
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12px' height='12px' viewBox='0 0 10 10'%3E%3Cpolygon points='6.93 0.69 6.24 0 3.46 2.78 0.69 0 0 0.69 2.78 3.46 0 6.24 0.69 6.93 3.46 4.15 6.24 6.93 6.93 6.24 4.15 3.46 6.93 0.69' fill='%237F8BA5' /%3E%3C/svg%3E");
        height: 9px;
        width: 9px;
        display: inline-block;
    }
    .web-reset-filter {
        font-size: 12px;
    }
    .selected-input lable,.more-inputs{color: var(--gray)}
    .more-inputs:focus,
    .more-inputs:hover,
    .selected-input:focus,
    .selected-input:hover {
        background: #dce6f1;
    }


    .firms-wrapper, .system-white-bg {
        background: var(--white);
    }
    .list-header {
        border-top: 1px solid var(--border-color);
        padding: 25px 0;
        display: flex;
        justify-content: space-between;
    }
    h2 {
        font-weight: 400;
        margin: 0;
    }


    .firm-wrapper {
        padding: 20px;
        background: #fff;
        border: 1px solid var(--border-color);
        position: relative;
        border-radius: var(--border-radius);
        margin-bottom: 25px;
        display: flex;
        flex-wrap: wrap;
    }

    #service-providers .js-firm-row, summary.pointer {
        cursor: pointer;
    }
    .firm-header-wrapper {
        padding-bottom: 20px;
        width: calc(100% - 405px);
    }
    .firm-logo {
        display: flex;
        width: 57px;
        height: 57px;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        overflow: hidden;
        position: relative;
        float: left;
        margin-right: 20px;
        flex: 1 0 auto;
    }
    .firm-logo img {
        max-height: 55px;
        max-width: 55px;
    }
    .js-firm-row .rating-star-container-base, .js-firm-row .review-rating, .js-firm-row img {
        pointer-events: none;
    }
    .firm-logo img[alt], .reviewer-image img[alt] {
        font-size: 0;
    }
    .firm-logo img[alt],
    .reviewer-image img[alt] {
        font-size: 0;
    }
    .firm-logo img[alt]::before,
    .product-wrapper .product-logo img[alt]:before,
    .reviewer-image img[alt]:before {
        background: #fff;
        content: "";
        height: 100%;
        left: 0;
        position: absolute;
        top: 0;
        width: 100%;
    }
    .firm-logo img[alt]:after,
    .product-wrapper .product-logo img[alt]:after {
        background-color: #cae0e7;
        content: "";
        height: 65px;
        left: 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='80' height='80'%3E%3Cdefs%3E%3Cpath id='A' d='M0 0h80v80H0z'/%3E%3C/defs%3E%3Cg fill-rule='evenodd'%3E%3Cuse fill='%23fff' xlink:href='%23A'/%3E%3Cpath d='M52.506 49.7c-.668 0-1.337.01-2.005-.004-.37-.008-.538.126-.529.515v2.24c-.008.369.119.539.508.536l4.011-.002c.34.002.509-.125.504-.483l.002-2.299c.007-.394-.184-.512-.544-.506l-1.946.003h0zm-16.728 3.283l2.006.004c.367.007.543-.125.535-.514v-2.242c.007-.37-.128-.538-.514-.535l-4.013.001c-.341-.002-.505.12-.498.483l-.001 2.301c-.01.399.177.512.538.505l1.948-.004h0zM52.523 39.67c-.688 0-1.377.01-2.065-.004-.355-.007-.491.14-.486.492l.001 2.418c-.004.327.133.455.459.453l4.071.001c.354.003.497-.136.492-.487l.001-2.359c.007-.381-.15-.527-.527-.518l-1.947.005h0zM35.77 43.026l2.007.005c.362.009.551-.095.543-.496v-2.36c.008-.391-.166-.512-.535-.509H33.83c-.361-.003-.547.099-.537.501v2.36c-.01.395.159.515.53.505l1.948-.005h0zm16.7-10.036l2.006.005c.382.009.529-.146.522-.523l-.002-2.359c.005-.356-.15-.484-.498-.481l-4.071.001c-.33-.002-.457.136-.453.459l-.001 2.418c-.006.357.14.492.491.485l2.006-.004h0zm-25.847 15.22v-3.543l-.006-3.957c-.001-.171.107-.434-.186-.481-.434-.069-1.432.85-1.432 1.308l-.015 14.056c-.004.66.295.726.825.726s.836-.067.827-.727l-.013-7.382h0zm15.023-6.263V28.419l-.016-.531c-.012-.132-.076-.202-.236-.183-.677.078-1.382.854-1.382 1.54v15.122l.003 11.224c0 .224-.095.54.173.636.409.147.871.158 1.272-.003.307-.123.181-.488.181-.749l.005-13.528h0zm-13.328 5.708l-.009 7.973c-.004.511.155.69.675.686l8.685.004c.738.008.637-.432.653-.887.017-.465-.017-.782-.644-.766l-4.845.011c-.894-.003-1.15-.267-1.153-1.172v-4.311c.002-.935.253-1.186 1.195-1.189l4.727.008c.517.008.762-.114.725-.687a18.1 18.1 0 0 1-.002-2.066c.026-.511-.193-.63-.661-.624l-4.786.007c-.974-.001-1.196-.217-1.198-1.164v-4.193c.001-1.063.244-1.303 1.333-1.306l4.668.007c.493.007.656-.171.644-.655l-.004-3.189c.006-.474-.154-.48-.519-.276l-8.988 4.984c-.386.212-.507.468-.504.889l.008 7.914h0zm15.02-6.302l-.01 14.238c-.002.532.147.724.699.72l10.283.004c.694.006.689-.355.695-.852s-.03-.815-.68-.797l-4.728.013c-1.003-.002-1.241-.246-1.242-1.266v-4.194c.002-.946.255-1.209 1.176-1.212l4.846.005c.454.005.643-.136.624-.607a25.77 25.77 0 0 1 .001-2.126c.021-.49-.158-.649-.647-.642l-4.905.007c-.832-.003-1.09-.261-1.094-1.099l-.002-4.254c.001-1.059.251-1.307 1.334-1.31l4.669.006c.494.007.665-.174.644-.657a19.13 19.13 0 0 1 .002-1.949c.032-.546-.174-.722-.712-.713l-4.787.004c-.858-.007-1.145-.301-1.148-1.136v-4.431c.003-.84.251-1.085 1.097-1.088l4.846.01c.55.011.712-.167.706-.706l-.011-6.38c-.001-.686-.037-.702-.642-.369l-10.361 5.68c-.477.258-.668.546-.665 1.099l.012 14.001h0zm-3.381 16.641c-6.187 0-12.373 0-18.559 0-.177 0-.355.005-.532-.006-.499-.029-.839-.275-.864-.788-.025-.521.305-.807.798-.844a13.63 13.63 0 0 1 1.77-.034c.57.031.744-.18.742-.746l-.031-14.238c-.009-.95.28-1.496 1.129-1.958l13.29-7.343c.462-.254.651-.534.627-1.06-.041-.904-.002-1.811-.014-2.717-.007-.529.21-.882.679-1.139l16.209-8.903c.912-.501 1.491-.123 1.492.982l.002 23.691v12.525c0 .895.001.894.923.897.453.001.907-.012 1.359.014.659.038 1.021.349 1.022.835.001.517-.386.829-1.071.83l-9.871.008-9.102.001v-.007z' fill='%237f8ba5' opacity='.5'/%3E%3C/g%3E%3C/svg%3E");
        position: absolute;
        top: 0;
        width: 65px;
    }
    .firm-logo img[alt]:after,
    .product-wrapper .product-logo img[alt]:after {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='65' height='65'%3E%3Cpath d='M0 0h65v65H0z' fill='%23fff'/%3E%3Cpath d='M42.661 40.381c-.543 0-1.086.008-1.629-.003-.301-.006-.437.103-.43.418v1.82c-.006.3.097.438.413.435l3.259-.002c.276.001.414-.101.41-.393l.001-1.868c.006-.32-.15-.416-.442-.411l-1.581.003h0zM29.07 43.048l1.63.003c.299.006.441-.101.435-.417v-1.821c.006-.301-.104-.437-.418-.434l-3.261.001c-.277-.001-.41.098-.405.392l-.001 1.869c-.008.324.144.416.437.411l1.582-.003h0zm13.605-10.816c-.559 0-1.119.008-1.678-.003-.289-.006-.399.114-.395.399l.001 1.965c-.003.266.108.37.373.368l3.308.001c.288.002.403-.111.4-.396l.001-1.917c.006-.31-.122-.429-.428-.421l-1.582.004h0zm-13.612 2.726l1.631.004c.294.007.448-.077.441-.403v-1.918c.007-.318-.135-.416-.434-.413h-3.214c-.294-.003-.445.081-.437.407v1.918c-.008.321.129.418.43.41l1.583-.004h0zm13.569-8.155l1.63.004c.31.008.43-.119.424-.425l-.001-1.916c.004-.289-.122-.393-.405-.391l-3.308.001c-.268-.002-.371.11-.368.373l-.001 1.965c-.005.29.114.4.399.394l1.63-.003h0zM21.631 39.17v-2.879l-.005-3.215c-.001-.139.087-.353-.151-.391-.353-.056-1.164.691-1.164 1.063l-.012 11.42c-.003.536.24.59.67.59s.679-.055.672-.591l-.011-5.998h0zm12.206-5.089V23.09l-.013-.431c-.01-.107-.062-.164-.192-.149-.55.063-1.123.694-1.123 1.251v12.287l.003 9.119c0 .182-.077.439.141.517a1.47 1.47 0 0 0 1.033-.002c.25-.1.147-.397.147-.608l.004-10.991h0zm-10.829 4.638L23 45.198c-.003.415.126.561.549.558l7.057.003c.6.006.517-.351.531-.721.013-.378-.014-.635-.523-.622l-3.936.009c-.726-.003-.935-.217-.937-.952V39.97c.002-.759.206-.964.971-.966l3.84.006c.42.007.619-.092.589-.558-.036-.557-.03-1.12-.002-1.679.021-.415-.157-.512-.537-.507l-3.888.006c-.791-.001-.972-.176-.973-.946V31.92c.001-.863.198-1.059 1.083-1.061l3.792.005c.4.006.533-.139.523-.532l-.003-2.591c.005-.385-.125-.39-.422-.224l-7.303 4.05c-.314.172-.412.38-.41.723l.006 6.43h0zm12.204-5.12l-.008 11.568c-.001.432.12.588.568.585l8.355.003c.564.005.56-.289.564-.692s-.025-.662-.552-.648l-3.841.01c-.815-.002-1.008-.2-1.009-1.029v-3.408c.002-.768.207-.982.956-.984l3.937.004c.369.004.522-.111.507-.494a20.94 20.94 0 0 1 .001-1.727c.017-.398-.128-.527-.525-.522l-3.985.006c-.676-.002-.886-.212-.889-.893l-.001-3.456c.001-.861.204-1.062 1.084-1.064l3.793.005c.401.006.541-.142.523-.534l.002-1.583c.026-.443-.141-.587-.579-.58l-3.889.004c-.697-.006-.931-.244-.933-.923v-3.6c.002-.682.204-.882.892-.884l3.937.008c.447.009.578-.135.573-.573l-.009-5.184c-.001-.558-.03-.571-.522-.3l-8.418 4.615c-.387.21-.543.444-.541.893l.01 11.376h0zM32.464 47.12c-5.027 0-10.053 0-15.079 0-.144 0-.288.004-.432-.005-.406-.024-.682-.224-.702-.64-.02-.423.248-.656.649-.686.478-.036.96-.054 1.438-.028.463.025.605-.146.603-.606l-.025-11.569c-.007-.772.227-1.216.918-1.591l10.798-5.966c.375-.207.529-.434.51-.861-.033-.734-.001-1.472-.011-2.208-.006-.43.171-.717.552-.925l13.17-7.234c.741-.407 1.212-.1 1.212.798l.001 19.249v10.177c0 .727.001.726.75.729.368.001.737-.01 1.104.011.535.031.83.284.831.679.001.42-.313.673-.87.674l-8.02.007h-7.396v-.005z' fill='%237f8ba5' opacity='.5'/%3E%3C/svg%3E");
    }
    .firm-wrapper h3 {
        display: flex;
        width: calc(100% - 77px);
        margin-bottom: 5px;
        line-height: normal;
    }
    .firm-wrapper h3.name-center{min-height: 52px;align-items: center;}
    h3 a {
        color: var(--secondary);
    }

    .firm-rating {
        align-items: center;
        gap: 10px;
        display: inline-flex;
        line-height: normal;
        margin-right: 10px;
        font-size:15px;
    }

    .firm-rating .visit-profile:before {
        content: "";
        border-left: 1px solid var(--border-color);
        height: 16px;
        padding-left: 10px;
    }
    .firm-rating:after {
        content: "";
        border-right: 1px solid var(--border-color);
        height: 16px;
    }
    .rating-number {
        font-size: 18px;
        font-weight: 600;
    }
    .rating-star-container {
        height: 18px;
        background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='108' height='18' %3E%3Cpath d='M12.413 5.441c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L14.6 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41L.141 7.317c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L9.023.259c.17-.345.662-.345.832 0l2.558 5.182zm22.241 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L36.84 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L31.264.259c.17-.345.662-.345.832 0l2.558 5.182zm22.238 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L53.502.259c.17-.345.662-.345.832 0l2.558 5.182zm22.238 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L75.74.259c.17-.345.662-.345.832 0l2.558 5.182zm22.238 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L97.979.259c.17-.345.662-.345.832 0l2.558 5.182z' fill='%23ff7042' fill-rule='evenodd'/%3E%3C/svg%3E")
        no-repeat;
        display: block;

    }
    .rating-star-container-base {
        height: 18px;
        width: 109px;
        background:url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='108' height='18'%3E%3Cpath d='M9.855.259l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L14.6 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41L.141 7.317c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L9.023.259c.17-.345.662-.345.832 0zm22.241 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L36.84 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L31.264.259c.17-.345.662-.345.832 0zm22.238 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L53.502.259c.17-.345.662-.345.832 0zm22.238 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L75.74.259c.17-.345.662-.345.832 0zm22.238 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L97.979.259c.17-.345.662-.345.832 0z' fill='%23ff7042'/%3E%3Cpath d='M9.439 3.031L7.901 6.149c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.491 2.428c.446.435.669 1.045.615 1.659l-.022.167-.588 3.426L8.48 13.84c.546-.286 1.188-.313 1.753-.078l.167.078 3.077 1.618-.588-3.427c-.105-.613.073-1.238.478-1.703l.116-.123 2.489-2.428-3.44-.499c-.616-.09-1.155-.452-1.473-.981l-.081-.148-1.539-3.118zm22.24 0l-1.538 3.118c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.492 2.428c.446.435.669 1.045.615 1.659l-.022.167-.589 3.427 3.08-1.618c.546-.286 1.188-.313 1.753-.078l.167.078 3.077 1.617-.587-3.426c-.105-.613.073-1.238.478-1.703l.116-.123 2.49-2.428-3.441-.499c-.616-.09-1.155-.452-1.473-.981l-.081-.148-1.54-3.118zm22.239 0l-1.539 3.118c-.301.609-.882 1.031-1.554 1.129l-3.441.499 2.491 2.428c.446.435.669 1.045.615 1.659l-.022.167-.588 3.426 3.079-1.617c.546-.286 1.188-.313 1.753-.078l.167.078 3.077 1.617-.587-3.426c-.105-.613.073-1.238.478-1.703l.116-.123 2.489-2.428-3.441-.499c-.616-.09-1.156-.452-1.473-.981l-.081-.148-1.539-3.118zm22.238 0l-1.539 3.118c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.49 2.427c.446.435.67 1.045.616 1.659l-.022.168-.588 3.426 3.079-1.617c.546-.287 1.189-.313 1.753-.078l.167.078 3.077 1.618-.588-3.426c-.105-.614.072-1.239.477-1.704l.116-.123 2.489-2.428-3.44-.499c-.616-.09-1.156-.452-1.473-.981l-.081-.148-1.539-3.118zm22.238 0l-1.538 3.118c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.491 2.427c.446.435.67 1.045.616 1.659l-.022.168-.588 3.426 3.079-1.617c.546-.287 1.189-.313 1.753-.078l.167.078 3.077 1.618-.587-3.426c-.105-.614.072-1.239.477-1.704l.116-.123 2.49-2.428-3.441-.499c-.616-.09-1.156-.452-1.473-.981l-.081-.148-1.539-3.118z' fill='%23fff'/%3E%3C/svg%3E")
        no-repeat;
        position: relative;
        top: -1px;
    }

    .verified-tag{background: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='17' height='17' fill='none'%3E%3Cpath fill-rule='evenodd' d='M8.904.3a8 8 0 0 1 8 8 8 8 0 0 1-8 8 8 8 0 0 1-8-8 8 8 0 0 1 8-8zm4.246 5.148c-.128-.124-.299-.194-.478-.194s-.35.069-.478.194L7.674 9.878l-2.06-2.019c-.128-.124-.299-.194-.478-.194s-.35.069-.478.194a.65.65 0 0 0-.198.468.65.65 0 0 0 .052.254c.034.08.084.153.147.214l2.538 2.486a.68.68 0 0 0 .478.194.68.68 0 0 0 .478-.194l4.998-4.898c.063-.061.112-.134.146-.214a.65.65 0 0 0 0-.508c-.034-.08-.084-.153-.146-.214z' fill='%2324d790'/%3E%3C/svg%3E") no-repeat 0% 50%;padding-left: 25px;display: inline-flex;;align-items: center;color: var(--gray);font-size: 14px;}
    .firm-content {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding-bottom: 20px;
    }
    .tagline {
        color: var(--gray);
        font-size: 16px;
        font-style: italic;
        /*line-height: normal;*/
        width: 100%;
    }
    .firm-short-description {
        word-break: break-word;
        font-size: 16px;
    }
    .firm-information-wrapper {
        display: flex;
        flex-direction: column;
        gap: 15px;
        width: 100%;
        font-size:15px;
    }
    .firm-information {
        display: flex;
        gap: 20px;
    }
    .firm-services {
        width: calc(100% - 520px);
        display: flex;
        gap: 10px 20px;
        flex-wrap: wrap;
    }
    .firm-services .firm-employees, .firm-services .firm-focus, .firm-services .firm-founded, .firm-services .firm-location, .firm-services .firm-pricing {
        align-items: center;
        gap: 10px;
    }
    .firm-services .icon-wrapper {
        display: flex;
        align-items: center;
        position: relative;
    }
    .firm-services .icon-wrapper{display: flex;align-items: center;}
    .firm-services div i {
        display: inline-block;
        width: 24px;
        height: 24px;
        color: #757982;
        font-size: 12px;
    }
    .firm-services .custom_tooltip__container i {
        width: auto;
        height: auto;
    }
    .firm-services .firm-pricing i.price-icon {
        background-image: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none'%3E%3Cpath d='M12 .65l.293.004C18.417.809 23.35 5.839 23.35 12c0 6.259-5.091 11.35-11.35 11.35S.65 18.259.65 12 5.741.65 12 .65zm0 .7l-.283.004C5.975 1.504 1.35 6.223 1.35 12c0 5.872 4.778 10.65 10.65 10.65S22.65 17.872 22.65 12 17.872 1.35 12 1.35zm-.244 5.474a.4.4 0 0 1 .399.399v.429c1.229.104 2.116.756 2.404 1.716a.48.48 0 0 1-.073.426.48.48 0 0 1-.386.194h-.049c-.217 0-.4-.148-.463-.356-.171-.563-.702-.967-1.432-1.057v2.915l.513.125c1.472.393 2.146 1.121 2.146 2.313 0 1.413-.977 2.307-2.658 2.444v.405a.4.4 0 0 1-.399.399.4.4 0 0 1-.399-.399v-.399c-1.323-.098-2.266-.743-2.567-1.698a.52.52 0 0 1 .078-.462.52.52 0 0 1 .417-.212c.228 0 .423.151.495.367.198.593.758.982 1.577 1.082v-3.099l-.477-.131c-1.281-.34-1.985-1.127-1.985-2.223 0-1.299.942-2.193 2.462-2.342v-.435a.4.4 0 0 1 .399-.399l-.002-.002zm.399 5.692v2.956c1.037-.054 1.627-.584 1.627-1.46 0-.793-.507-1.258-1.627-1.496zm-.799-3.94c-.834.048-1.436.62-1.436 1.365 0 .703.495 1.18 1.436 1.377V8.576z' fill='%233a7af3'/%3E%3C/svg%3E");
    }
    .firm-services .firm-employees i.employee-icon {
        background-image: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none'%3E%3Cpath d='M12 .65l.293.004C18.417.809 23.35 5.839 23.35 12c0 6.259-5.091 11.35-11.35 11.35S.65 18.259.65 12 5.741.65 12 .65zm0 .7l-.283.004C5.975 1.504 1.35 6.223 1.35 12c0 5.872 4.778 10.65 10.65 10.65S22.65 17.872 22.65 12 17.872 1.35 12 1.35zm1.206 6.391c.601.249 1.083.745 1.322 1.361l.018.053a2.6 2.6 0 0 1 .191.98c0 .767-.331 1.457-.859 1.935 1.547.686 2.556 2.211 2.557 3.94a.34.34 0 0 1-.099.242.34.34 0 0 1-.241.101H8.142a.34.34 0 0 1-.241-.101.34.34 0 0 1-.099-.242c.001-1.726 1.017-3.261 2.569-3.945-.196-.179-.365-.388-.499-.618l-.02-.034a2.38 2.38 0 0 1-.034-.063 1.66 1.66 0 0 1-.037-.073l-.011-.023c-.166-.346-.256-.73-.256-1.129a2.6 2.6 0 0 1 1.16-2.168c.743-.496 1.666-.575 2.533-.215l-.001-.001zm-2.138 4.778c-.025.014-.051.026-.08.036a3.63 3.63 0 0 0-2.491 3.118h7.243c-.134-1.46-1.123-2.696-2.545-3.136l-.026-.01a2.6 2.6 0 0 1-1.052.218c-.362-.001-.719-.078-1.049-.226zm4.694-4.859a2.06 2.06 0 0 1 1.122 1.155l.009.027.006.018a2.19 2.19 0 0 1 .161.828c0 .602-.247 1.179-.68 1.595 1.272.591 2.09 1.873 2.091 3.286 0 .087-.034.169-.095.231a.32.32 0 0 1-.23.096h-1.6a4.23 4.23 0 0 0-.229-.649h1.488c-.127-1.182-.939-2.169-2.08-2.522a2.32 2.32 0 0 1-.874.174 2.2 2.2 0 0 1-.494-.056c.155-.179.286-.38.389-.597a1.84 1.84 0 0 0 .105.004 1.56 1.56 0 0 0 .721-.177c.023-.022.046-.04.07-.054a1.58 1.58 0 0 0 .665-1.893 1.56 1.56 0 0 0-1.696-.98c-.134.02-.262.058-.383.11-.172-.171-.369-.316-.585-.428.625-.406 1.395-.468 2.119-.168zm-5.684 0a2 2 0 0 1 .427.243l-.086.054c-.169.113-.321.243-.456.388a1.57 1.57 0 0 0-1.037-.201A1.56 1.56 0 0 0 7.619 9.47a1.55 1.55 0 0 0 .185.979c.012.021.024.042.037.062a1.56 1.56 0 0 0 .485.484c.019.012.036.025.052.04a1.56 1.56 0 0 0 .787.213 1.54 1.54 0 0 0 .331-.037l.019.042.011.023.037.073.034.063.02.034c.07.12.149.234.237.341-.222.073-.452.11-.689.11-.305 0-.6-.061-.879-.182a.36.36 0 0 1-.055.023c-1.115.364-1.91 1.346-2.036 2.508h1.728a4.29 4.29 0 0 0-.23.649H5.854a.32.32 0 0 1-.23-.096c-.061-.062-.095-.144-.095-.231a3.63 3.63 0 0 1 2.101-3.29 2.22 2.22 0 0 1-.376-.48l-.017-.029-.029-.053a1.97 1.97 0 0 1-.032-.062l-.009-.02a2.19 2.19 0 0 1-.217-.956c0-.739.367-1.425.982-1.836.629-.42 1.411-.487 2.144-.183l.002.001zm1.754.567a1.93 1.93 0 0 0-1.616 1.64 1.93 1.93 0 0 0 .228 1.211l.046.077a1.94 1.94 0 0 0 .6.598c.02.013.039.028.057.043a1.92 1.92 0 0 0 1.879.047.42.42 0 0 1 .08-.063l.108-.07c.606-.423 1.054-1.274.714-2.268-.312-.808-1.153-1.355-2.097-1.214l.001-.001z' fill='%233a7af3'/%3E%3C/svg%3E");
    }
    .firm-services .firm-founded i.founded-icon {
        background-image: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none'%3E%3Cpath d='M12 .65l.293.004C18.417.809 23.35 5.839 23.35 12c0 6.259-5.091 11.35-11.35 11.35S.65 18.259.65 12 5.741.65 12 .65zm0 .7l-.283.004C5.975 1.504 1.35 6.223 1.35 12c0 5.872 4.778 10.65 10.65 10.65S22.65 17.872 22.65 12 17.872 1.35 12 1.35zm2.588 5.474c.179 0 .324.145.324.324v.647h1.402a.86.86 0 0 1 .611.252.86.86 0 0 1 .252.611v7.657c0 .477-.386.863-.863.863H7.686c-.477 0-.863-.386-.863-.863V8.657c0-.477.386-.863.863-.863h1.402v-.647c0-.179.145-.324.324-.324s.324.145.324.324v.647h1.941v-.647c0-.179.145-.324.324-.324s.324.145.324.324v.647h1.941v-.647c0-.179.145-.324.324-.324l-.002.001zm-5.5 1.618H7.686c-.119 0-.216.097-.216.215v7.657c0 .119.097.216.216.216h8.628c.119 0 .215-.097.215-.216V8.657c0-.119-.097-.215-.215-.215h-1.402v.647c0 .179-.145.324-.324.324s-.324-.145-.324-.324v-.647h-1.941v.647c0 .179-.145.324-.324.324s-.324-.145-.324-.324v-.647h-1.94v.647c0 .179-.145.324-.324.324s-.324-.145-.324-.324v-.647h.001zm1.294 5.5v.971H9.088v-.971h1.294zm2.265 0v.971h-1.294v-.971h1.294zm2.265 0v.971h-1.294v-.971h1.294zm-4.529-1.618v.971H9.088v-.971h1.294.001zm2.265 0v.971h-1.294v-.971h1.294zm2.265 0v.971h-1.294v-.971h1.294zm-4.529-1.618v.971H9.088v-.971h1.294.002zm2.265 0v.971h-1.294v-.971h1.294zm2.265 0v.971H13.62v-.971h1.294z' fill='%233a7af3'/%3E%3C/svg%3E");
    }
    .firm-services .firm-location i.location-icon {
        background-image: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' fill='none'%3E%3Cpath d='M12 .65l.293.004C18.417.809 23.35 5.839 23.35 12c0 6.259-5.091 11.35-11.35 11.35S.65 18.259.65 12 5.741.65 12 .65zm0 .7l-.283.004C5.975 1.504 1.35 6.223 1.35 12c0 5.872 4.778 10.65 10.65 10.65S22.65 17.872 22.65 12 17.872 1.35 12 1.35zm0 4.826a4.53 4.53 0 0 1 4.529 4.529c0 3.451-4.529 8.196-4.529 8.196s-4.529-4.659-4.529-8.196A4.53 4.53 0 0 1 12 6.176zm0 .723a3.81 3.81 0 0 0-3.807 3.807c0 1.293.734 3.019 2.121 4.992.523.739 1.084 1.449 1.682 2.128.426-.492 1.06-1.26 1.688-2.158 1.389-1.988 2.123-3.704 2.123-4.962A3.81 3.81 0 0 0 12 6.899zm0 1.826c1.113 0 2.015.902 2.015 2.015s-.902 2.015-2.015 2.015-2.015-.902-2.015-2.015.902-2.015 2.015-2.015zm0 .697a1.32 1.32 0 0 0-1.318 1.317A1.32 1.32 0 0 0 12 12.057a1.32 1.32 0 0 0 1.317-1.318A1.32 1.32 0 0 0 12 9.422z' fill='%233a7af3'/%3E%3C/svg%3E");
    }
    .firm-focus-area {
        max-width: 500px;
        display: flex;
        gap: 20px;
        line-height: normal;
    }
    .firm-focus-area-wrapper {
        display: flex;
        gap: 10px;
        flex-direction: column;
        width: 240px;
    }
    .firm-focus-chart {
        height: 8px;
        background: var(--border-color);
        border-radius: var(--border-radius);
    }
    .firm-focus-item {
        height: 8px;
        background: var(--primary);
        display: flex;
        border-radius: var(--border-radius);
    }
    .firm-focus-item-name {
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: normal;
    }
    .review-highlight-information {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .review-highlight-wrapper, .review-summary-wrapper {
        font-size: 14px;
    }
    .review-highlight {
        color: var(--gray);
        font-style: italic;
    }
    .review-highlight-text::before{background-image: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none'%3E%3Cpath d='M9.896 4.855h0c.129.262.379.443.667.485h0l4.538.659L11.818 9.2c-.209.204-.304.497-.255.784h0l.775 4.52-4.059-2.134h0c-.258-.135-.566-.135-.824 0h0l-4.059 2.134.775-4.52c.049-.288-.046-.581-.255-.785h0L.631 5.999l4.538-.659h0c.289-.042.538-.223.667-.485h0L7.866.743l2.03 4.112zm5.433 1.177h0zM3.356 14.732h0 0zM.403 6.032h0 0z' fill='%23ff7042' stroke='%23ff7042'/%3E%3C/svg%3E");content:"";height: 16px;width: 16px;display: inline-flex;position: relative;left: 0;top: 2px;;}

    .review-provider {
        color: var(--gray);
        font-size: 12px;
    }
    .review-provider .custom_tooltip {
        display: inline-flex;
        margin-left: 5px;
        top: 2px;
    }
    .icon-verified {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='13'%3E%3Cpath d='M5.34 0a.27.27 0 0 1 .174.058l.035.025 1.438.878.279.144a9.73 9.73 0 0 0 1.506.575L7.695 2.74l-.947-.399a10.49 10.49 0 0 1-1.11-.606l-.126-.077c-.05-.031-.094-.05-.136-.058l-.037-.003-.015.001-.015.002a.38.38 0 0 0-.144.058l-.126.077a10.5 10.5 0 0 1-1.11.606c-.778.373-1.594.654-2.459.815a.21.21 0 0 0-.133.148v2.804a2.28 2.28 0 0 1 .007.345l.016.505a2.7 2.7 0 0 0 .081.558c.135.479.389.919.726 1.325a6.03 6.03 0 0 0 .492.524l.14.128.074.065.068.057.105.087.022.018.199.153.109.08.037.026a10.29 10.29 0 0 0 1.816.994c.035.015.071.022.107.023s.072-.008.101-.021c.646-.283 1.261-.601 1.822-.996l.037-.026.109-.08.199-.153.022-.018.105-.087.068-.057.074-.065.137-.125c.175-.166.339-.34.495-.526.337-.405.591-.845.726-1.325a2.7 2.7 0 0 0 .081-.558l.016-.505a2.28 2.28 0 0 1 .007-.345l.002-.165 1.336-1.636.001 2.312v.033c-.005 1.452-.641 2.617-1.664 3.599l-.096.089-.037.034-.072.067a8.94 8.94 0 0 1-1.643 1.171l-.04.023-.128.07a12.61 12.61 0 0 1-1.491.68c-.03.012-.065.02-.1.024l-.029.003-.02.001H5.32l-.02-.001-.023-.002a.47.47 0 0 1-.106-.025c-.515-.197-1.013-.422-1.491-.68l-.127-.069-.041-.023c-.588-.33-1.139-.714-1.643-1.171l-.072-.067-.037-.034-.096-.089C.642 9.267.005 8.102 0 6.65v-.033l.001-2.35c0-.039.003-.078.008-.131L.005 2.308c0-.292.053-.341.35-.359.493-.03.972-.109 1.439-.231.567-.16 1.106-.366 1.621-.612l.279-.144c.494-.265.963-.579 1.438-.878l.035-.025A.27.27 0 0 1 5.34 0zm6.239.645l.24.214c.224.21.24.396.051.631l-1.854 2.296-1.406 1.74-.314.389-2.557 3.164c-.262.319-.574.31-.802-.04L3.339 6.56 2.35 5.001c-.173-.274-.136-.456.125-.653l.257-.193c.291-.218.451-.205.69.06l1.773 1.97.149.157 2.818-2.899L10.864.665c.273-.28.423-.281.715-.02z' fill='%233ebe69' /%3E%3C/svg%3E") no-repeat 0 0;
        height: 12px;
        width: 13px;
    }
    .more-summary-text {
        display: none;
    }
    .more-summary-text.show {
        display: inline;
    }
    .read-more-summary, .read-less-summary {
        color: var(--primary);
        cursor: pointer;
        font-size: 15px;
        margin-left:5px;
    }
    .firm-urls {
        display: flex;
        justify-content: flex-end;
        gap: 20px;
        position: absolute;
        right: 20px;
        top: 20px;
    }
    .visit-profile.transBG-link {
        height: 45px;
        width: 165px;
        padding: 0 23px;
        font-size: 16px;
        font-weight: 600;
    }
    .list-blue-link {
        border: 1px solid var(--primary);
        color: var(--white);
        border-radius: var(--border-radius);
        justify-content: center;
        width: fit-content;
        font-size: 16px;
        font-weight: 600;
        height: 45px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 23px;
        width: 200px;
        background-color: var(--primary);
    }
    .list-blue-link::after {
        content: "";
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10'%3E%3Cpath d='M2.716.256H8.54a.83.83 0 0 1 .825.728l.006.104v5.823a.83.83 0 0 1-.832.832.83.83 0 0 1-.825-.728l-.006-.104-.001-3.899-6.072 6.073A.83.83 0 1 1 .458 7.91l5.988-5.989h-3.73a.83.83 0 1 1 0-1.664z' fill='%23fff' /%3E%3C/svg%3E");
        height: 10px;
        width: 10px;
    }
    .list-blue-link:focus,
    .list-blue-link:hover {
        background-color: var(--hover-color);
        color: var(--white);
    }
    .firm-less-more-button,.firm-less-button{font-size: 14px;color: var(--primary);cursor: pointer;display:none;width: 100%;height: 30px;margin:10px 0 ;}
    .cta-wrapper.firm-wrapper{padding:25px 35px;display: flex;flex-direction: column;justify-content: space-between;align-items: flex-start;gap: 30px;border: 1px solid #3a7af3;}
    .cta-information{margin-bottom: 20px;max-width: 462px;}
    .cta-wrapper h4{font-size: 24px;line-height: 1.5;margin: 0 0 20px;}
    .cta-information p{color: var(--gray);line-height: normal;}
    .cta-wrapper a,a.cta-link,.provider-helper a{background:var(--orange);border-radius: var(--border-radius);height:40px;width:205px;display:flex;align-items: center;justify-content: center;font-size:14px;color: var(--white)}
    .cta-wrapper a:hover,.cta-wrapper a:focus,a.cta-link:hover,a.cta-link:focus,.provider-helper a:hover,.provider-helper a:focus{background: var(--orange-hover)}
    .cta-wrapper{background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='378' height='250'%3E%3Cdefs%3E%3Cpath d='M4 0h370a4 4 0 0 1 4 4v242a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z' id='A'/%3E%3C/defs%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cmask id='B' fill='%23fff'%3E%3Cuse xlink:href='%23A'/%3E%3C/mask%3E%3Cg mask='url(%23B)'%3E%3Cg transform='translate(0 -43)'%3E%3Cpath d='M385 209.289L384.993 293l-54.999-41.855L385 209.289zm-165.004-41.858l55.006 41.855-54.999 41.855-.007-83.711zM385 125.574l-.007 83.711-54.996-41.853-54.995 41.853-.007-83.711 55.002 41.852L385 125.574zm-219.996 0l-.007 83.711-54.999-41.855 55.006-41.855zm-54.999-41.858l-.007 83.711-54.999-41.855 55.006-41.855zM55.006 41.858l-.007 83.711L0 83.713l55.006-41.855zm219.99-.003L330.001 0l-.007 83.711-54.999-41.855z' fill='%23ffebe4'/%3E%3Cpath d='M384.168 41.795l-.007 83.585-54.826-41.788-.006 83.583-54.832-41.792V41.795l54.835 41.789 54.836-41.789zM439 83.59l-.721 83.226-54.117-41.434L439 83.59zm-219.329 0l-.007 83.585-54.829-41.79-54.828 41.79L110 83.59l54.835 41.789 54.836-41.789zm-54.839-41.797L219.671 0l-.007 83.585-54.832-41.792zm54.832 208.974L275.946 294l53.389-43.233-54.81-41.792-54.861 41.792z' fill='%23e3ecfd'/%3E%3Cpath d='M383.84 41.873L328.952 0l.007 83.746 54.882-41.873zm-329.297 0L109.432 0l-.007 83.746-54.882-41.873zm274.415 209.381L328.952 335l-53.431-40.432 53.437-43.314zm54.882-125.63L438 167.138v84.832l-54.16-42.595v-83.751zm-54.888 41.878l54.888 41.873-54.882 41.873-.007-83.746zm0-83.751l54.888 41.873-54.882 41.873-.007-83.746zM141.206 241.65l18.775-15.219-.002 29.424-18.773-14.206zM17 184.202l30.329-24.584-.004 47.532L17 184.202zm147.307-58.575l54.888 41.873-54.882 41.873-.007-83.746zM219.189 0l54.888 41.876v83.751l-54.888-41.876V0zM109.432 0l54.882 41.876v83.751l-54.882-41.881V0zm0 167.5l-54.888-41.873.007 83.746 54.882-41.873z' fill='%23dbdee5'/%3E%3C/g%3E%3C/g%3E%3C/g%3E%3C/svg%3E") no-repeat 100% 100%;}
    .provider-helper p{margin-bottom:20px;color: var(--gray);line-height: normal;}
    .provider-helper h4{font-size: 22px;margin:0 0 15px 0;line-height: normal;}
    .provider-helper{padding:30px;border-radius:var(--border-radius);
        background:var(--background) url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="386" height="180"><g fill="%23ffb7a0"><path d="M11.101 0h40.036v30.85zm40.366 30.839L91.703 0h25.366v80.891z"/></g><g fill="%239cbcf9"><path d="M184.682 30.839L144.446 0H119.08v80.891zm2.011 0L226.929 0h26.367v80.891z"/></g><g fill="%237f8ba4"><path d="M50.97 32.864l66.604 51.045-65.603 51.079M147.336 0h38.889v29.826z"/></g><g fill="%23ffb7a0"><path d="M119.08 83.417l65.603-50.054V134.49zm134.217 0l-66.604-50.054V134.49zm1.009.508l65.212 50.585L261.984 180h-7.678zm67.613-50.512L386 82.732v2.619l-64.081 48.969z"/></g><path fill="%23e2ebff" d="M254.306 0v81.895l65.048-49.492L279.495 0z"/><g fill="%237f8ba4"><path d="M281.553 0h39.859v31.298zM0 103.652l37.339-28.82v57.639zm153.391 73.82l23.21-17.697V180h-19.927z"/></g><path fill="%23ffb7a0" d="M178.62 152.696l40.366-31.342V180h-5.11z"/><path fill="%239cbcf9" d="M322.92 0v31.399L386 79.857V0"/><path fill="%237f8ba4" d="M265.378 180l55.532-43.483V180z"/><path fill="%239cbcf9" d="M378.928 180l-56.008-43.488V180z"/><path fill="%23fff" d="M321.919 135.501L386 86.391V180h-6.655z"/></svg>') no-repeat 100% 0px;
        margin-bottom:20px}
    .pagination-wrapper {
        padding: 30px 0 50px;
    }

    .system-bg,.system-white-bg{padding:50px 0}
    .system-white-bg{background:var(--white);}
    .related-services-wrapper h2,.buyers-guide-wrapper h2, .faqs-wrapper h2{font-size: 24px;font-weight:600;padding-bottom:20px;}
    .buyers-guide-wrapper h2{padding-bottom:0}
    .buyers-guide-container,.related-services-list-container{background: var(--white);padding: 20px;border-radius: 6px;}
    .related-services-list{  display: flex;flex-direction: row;flex-wrap: wrap;}
    .related-service{width:50%;height:auto;background:url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="7" height="10"><path d="M.091 9.172l6.586-4.586L.091 0l2.404 4.586z" fill="%233a7af3"/></svg>') 0 7px no-repeat;padding-left:15px;padding-bottom:16px}
    .buyers-guide h3{font-size:22px;font-weight:400;margin-bottom:15px}
    .buyers-guide-answer{color:#454D5F}
    .buyers-guide-scope.no-border{border:none;padding-top:0}
    .buyers-guide-answer p {padding: 0 0 15px !important;margin: 0 !important;}
    .buyers-guide-scope{padding-top:20px;border-top: 2px dotted var(--border-color);}

    .buyers-guide .buyers-guide-scope:first-child{border:none}
    .faq-question{position:relative;border-bottom:1px solid var(--border-color)}
    summary.pointer{cursor:pointer}
    .faq-questions-header {display: flex;padding: 25px 15px 25px 0;justify-content: space-between;}
    .faq-questions-group .faq-question:first-child .faq-questions-header{padding-top:15px}
    .faq-questions-title{font-size:22px;padding-right: 20px;font-weight: 400;margin: 0;}
    details > summary::-webkit-details-marker, details > summary::marker {display: none;content: "";}

    .faq-chevron {width: 16px;height: 16px;margin-top:8px;}
    .faq-expandable-details[open] .faq-chevron{margin-top:11px;}
    .faq-chevron-lines,.lm-item-chevron-lines {transition:transform .4s;transform:translateY(24px)}
    .faq-expandable-details[open] .faq-chevron-lines,.lm-item-expandable[open] .lm-item-chevron-lines {transform:translateY(calc(16px * -1))}
    .faq-chevron-line {stroke:var(--primary);stroke-width:16px;stroke-linecap:square;transform-origin:50%;transform:rotate(42deg);transition:transform .3s,stroke .3s}
    .faq-chevron-line.faq-chevron-line-right,.faq-expandable-details[open] .faq-chevron-line-left{transform:rotate(-42deg)}
    .faq-expandable-details[open] .faq-chevron-line-right{transform:rotate(42deg)}
    .faq-questions-description ul,.buyers-guide-answer ul{padding-bottom: 10px;padding-top:10px}
    .faq-questions-description{color:#454D5F;padding-bottom: 20px;}

    .faq-questions-description ul li,.buyers-guide-answer ul li{position:relative;padding-left: 20px;margin-bottom: 10px;list-style: none !important;}
    .faq-questions-description ul li::before,.buyers-guide-answer ul li::before{content:"";background:url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="7" height="10"><path d="M.091 9.172l6.586-4.586L.091 0l2.404 4.586z" fill="%233a7af3"/></svg>') 0 1px no-repeat;height: 14px;width:10px;position:absolute;left:0;top:6px}
    .faq-questions-description p{margin-bottom: 10px;}
    .faq-questions-description ol,.buyers-guide-answer ol{padding-bottom: 10px;padding-top:10px;padding-left:20px}
    .faq-questions-description ol li,.buyers-guide-answer ol li{list-style: decimal;padding-left: 10px;margin-bottom: 10px;}
    .responsive-table{overflow-x: auto;}
    .directory table {
        background-color: transparent;border-spacing: 0;border-collapse: collapse;width: fit-content !important;max-width: 100%;margin-bottom: 20px;border: 1px solid #454D5F;
        word-break: initial;margin:0 auto 20px auto;
    }
    .directory table p{content-visibility: visible !important;}
    .directory table ul{padding:10px 0 0 20px}

    .directory table>tbody>tr>td,
    .directory table>tbody>tr>th,
    .directory table>tfoot>tr>td,
    .directory table>tfoot>tr>th,
    .directory table>thead>tr>td,
    .directory table>thead>tr>th {padding:12px 10px;line-height:1.42857143;vertical-align:top;border-top:1px solid #454D5F}
    .directory table>thead>tr>th{border-bottom:1px solid #454D5F;vertical-align: middle;text-align: center;font-weight:600;font-size:18px}
    .directory table th p{padding-bottom:0 !important;margin-bottom:0 !important;}
    .directory table>caption+thead>tr:first-child>td,
    .directory table>caption+thead>tr:first-child>th,
    .directory table>colgroup+thead>tr:first-child>td,
    .directory table>colgroup+thead>tr:first-child>th,
    .directory table>thead:first-child>tr:first-child>td,
    .directory table>thead:first-child>tr:first-child>th{border-top:0}
    .directory table>tbody+tbody{border-top:2px solid #454D5F}
    .directory table>tbody>tr>td,
    .directory table>tbody>tr>th,
    .directory table>tfoot>tr>td,
    .directory table>tfoot>tr>th,
    .directory table>thead>tr>td,
    .directory table>thead>tr>th{border:1px solid #454D5F}
    .directory table>thead>tr>td,
    .directory table>thead>tr>th{border-bottom-width:1px}
    .directory table>tbody>tr>th{border-bottom:1px solid #454D5F;vertical-align: top;text-align: left;}
    /*.directory table>tbody>tr:nth-of-type(odd){background-color:#f9f9f9}*/

    .no-directory-list {
        padding: 70px 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 25px;
    }
    .no-directory-list h3 {
        margin-top: 20px;
    }
    blockquote {
        background: #fff9f6;
        page-break-inside: avoid;
        padding: 12px 30px 13px 25px;
        margin: 0 0 20px;
        font-size: 15px;
        line-height: 30px;
        border-left: 4px solid #FF7042;
        font-style: italic;
    }
    .buyers-guide-answer blockquote p{padding-bottom:0 !important;}

    @media (max-width: 1024px) {
        body {
            font-size: 14px;
        }
        .breadcrumb ul li {width:auto}
        .page-intro-image{display: none}
        .show-filter.hide {display: flex !important;}
        .close-filter {display: none;}
        .filter-overlay{position: fixed;top: 0;right: 0;bottom: 0;left: 0;z-index: 15;background-color: rgba(0,0,0,.10);}
        .filter-section {bottom: 0;right: 0;width:375px;position: fixed;z-index: 1001;display: none;top: 0;bottom:0;right:0;background-color:#fff;overflow: hidden;margin-top: 0;}
        .filter-inputs{flex-direction: column;height: 100%;justify-content: flex-start;}
        .filter-input-elements{width:100%;flex-direction: column;overflow-y: auto}
        .filter-header{display: flex;align-items: center;justify-content: center;height:59px;border-bottom: 1px solid var(--border-color);line-height: normal;position: relative;padding: 0 20px;font-size:16px;}
        .filter-header a{position: absolute;left:20px;font-size: 12px;}
        .back-filter{position:absolute;right:20px;cursor:pointer;height: 20px;width: 20px;}
        .back-filter::after{border:2px solid var(--primary);height:7px;width:7px;border-left:0;border-bottom:0;content:"";-ms-transform:rotate(45deg);-webkit-transform:rotate(45deg);transform:rotate(45deg);position:absolute;right:10px;top:6px;}
        .back-filter::before{border:2px solid var(--primary);height:7px;width:7px;border-left:0;border-bottom:0;content:"";-ms-transform:rotate(135deg);-webkit-transform:rotate(-135deg);transform:rotate(-135deg);top:6px;right:0;position:absolute;}
        .filter-section .filter-input{padding: 12px 20px;border-bottom: 1px solid var(--border-color);}
        .filter-section .filter-selection{width:100% !important;border: none;font-size: 14px !important;padding:0}
        .filter-section .filter-input.open button.filter-selection, .filter-section .filter-input button.filter-selection.selected{border:none}
        .filter-section .filter-input ul{position: static;border:none;box-shadow: none;padding:5px 0 15px 0;width: 100% !important;}
        .filter-input input.cate-filter,.filter-input input.industry-filter,.filter-input input.location-filter{width: calc(100% - 10px)}
        .filter-input-ul li:first-child::before{right:15px}
        .filter-selected{display: flex;margin-left: auto;font-size: 10px;color: var(--gray);margin-right: 10px;}
        .location-results{width:100%}
        .filter-input-action{margin-top: auto;padding: 20px;}
        .apply-filter-action{width:100%}
        .firm-rating{font-size:14px}
        .firm-wrapper {margin-bottom: 20px;}
        .filter-selection-results-clear{display:none}
        .list-header{padding:20px 0}
        .firm-wrapper h3,.firm-wrapper h3.name-center{min-height:55px;margin-bottom:15px;align-items: center;}
        .firm-wrapper h3.name-center{margin-bottom:5px}
        h3 {font-size: 20px;}
        .firm-logo{margin-right:15px}
        .list-blue-link{width:140px;padding:initial}
        .visit-profile.transBG-link{width:120px;padding:initial}
        .firm-header-wrapper{width: calc(100% - 300px);padding-bottom: 10px;}
        .firm-focus-area{order: 0;width:100%}
        .firm-services{order:1;width:100%}
        .firm-information{flex-direction: column;gap: 15px;}
        .tagline,.firm-short-description,.firm-information-wrapper{font-size:14px}

        .cta-wrapper.firm-wrapper{flex-direction: column;align-items: normal;padding: 20px 30px 25px 30px;gap:10px}
        .cta-information{margin-bottom: 20px;}
        .cta-wrapper h4, .provider-helper h4{font-size:20px}

        .no-directory-list h3{margin:0}
        .cta-wrapper{background:url(https://assets.goodfirms.co/images/list-banner-right-tablet.svg) no-repeat 115% -20px; }
        .provider-helper{background:var(--background) url(https://assets.goodfirms.co/images/bottom-banner-tablet.svg) no-repeat 131% 0px;}

        .reviewer-image{display:none}
        .related-service{width:100%;background-position: 0 5px;}
        .related-services-wrapper h2,.faqs-wrapper h2{padding-bottom:20px;}
        .related-services-list .related-service:last-child{padding-bottom:0}
        .buyers-guide h3{font-size:15px;font-weight:600}
        .faq-questions-title{font-size:18px;}
        .faq-chevron{margin-top:5px}
        .faq-expandable-details[open] .faq-chevron{margin-top:8px}
        .faq-questions-header{padding: 20px 15px 20px 0;}
        .directory table>thead>tr>th{font-size:16px}
        .faq-questions-description ul li::before, .buyers-guide-answer ul li::before{top:4px}
        .buyers-guide-answer blockquote p {
            font-size: 13px;
            line-height: 26px;
        }
    }
    @media (max-width:850px) {
        .provider-helper{background:var(--background) url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="168" height="109"><path d="M91 109V78l-40.556 31H91z" fill="%23ffb7a0"/><path d="M133.557 109L93 78v31h40.557zm34.442 0v-8.509L156.649 109h11.35z" fill="%239cbcf9"/><path d="M49.104 109L92 76.013 40.782 36l-.713 73h9.035z" fill="%237f8ba4"/><path d="M144 109V36L93 75.898 136.174 109H144zm9.979 0l14.02-10.542V52.88L146 36v73h7.979z" fill="%23ffb7a0"/><path d="M0 60.499L29 83V38zM120 2l18 14V0h-15.453z" fill="%237f8ba4"/><path d="M167.999 42.926V.001l-.05-.001L140 21.416l27.999 21.51z" fill="%23ffb7a0"/></svg>') no-repeat  100% 100%}
    }

    @media (max-width:767px) {
        .breadcrumb {
            padding-top:15px;
            padding-bottom:0px;
        }
        h1{margin-bottom:10px;line-height: normal;}
        .filter-section{width:100%;content-visibility:auto;contain-intrinsic-size: auto 60px;}
        .firm-wrapper h3{width: calc(100% - 67px);}
        h2,h3{font-size:18px;}
        .m-head-content-more .read-more-intro{display: flex;padding-top:5px;}
        .m-head-content-more .read-less-intro{display: flex;}
        .read-less-intro,.read-more-intro{padding-bottom: 15px;}
        .m-head-content-more .introduction-text{
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            display: -webkit-box;
            overflow: hidden;
        }
        .introduction-text p{margin-bottom:5px}
        .last_update{font-size:14px}
        .page-header-meta{padding-bottom:15px}
        .list-header{padding:15px 0}
        .firm-wrapper{padding:15px}
        .firm-logo{width:47px;height:47px;}
        .firm-logo img {max-height:45px;max-width:45px;}
        .firm-header-wrapper{width:100%;}
        .firm-wrapper h3,.firm-wrapper h3.name-center{min-height:47px}
        .tagline,.firm-short-description{font-size:14px}
        .firm-focus-area{flex-wrap: wrap;gap: 15px;max-width: max-content;}
        .firm-focus-area-wrapper{width:300px;gap: 8px;}
        .firm-content{padding-bottom:15px}
        .review-highlight-information{display: none}
        .show.review-highlight-information{display: flex}
        .firm-less-more-button,.firm-less-button{display: block;margin:0}
        .firm-urls{position:relative;top:0;right:0;gap:15px;width:100%;margin-top:10px}
        .list-blue-link,.visit-profile.transBG-link{font-size:14px;width: 50%;}
        .verified-tag{width: 17px;;color: transparent}
        .no-directory-list h3 {height: auto;}
        .no-directory-list{padding:40px 0}
        .cta-wrapper h4, .provider-helper h4{font-size:16px;line-height: inherit;}
        .cta-wrapper.firm-wrapper,.provider-helper{padding: 20px 25px 25px 25px;}
        .cta-information p, .provider-helper p{line-height: inherit}
        .cta-wrapper.firm-wrapper{background:none}

        .related-service a{font-size:14px}
        .related-services-wrapper h2,.buyers-guide-wrapper h2, .faqs-wrapper h2{font-size:20px}
        .faq-questions-title{font-size:15px;font-weight: 600;}
        .faq-chevron{margin-top:2px}
        .faq-expandable-details[open] .faq-chevron{margin-top:4px}
        .faq-questions-header{padding: 15px 15px 15px 0;}
        .firm-directory-list li:nth-child(n+2) {
            content-visibility: auto;
            contain-intrinsic-size: auto 630px;
        }
        .firm-information-wrapper{margin-bottom:10px}
    }
    @media (max-width:480px) {
        .firm-focus-area-wrapper{width:100%}
        .filter-head-sort-by .filter-selection {width: 130px;}
        .cta-information p, .provider-helper p{font-size:12px}
        .cta-wrapper h4{margin-bottom:10px}
        .cta-wrapper.firm-wrapper{gap:0}
    }

</style>
