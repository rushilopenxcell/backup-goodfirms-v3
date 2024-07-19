<style>
    .review-highlight,
    .tagline,
    blockquote {
        font-style: italic;
    }
    @media (min-width: 1430px) {
        .container {
            max-width: 1230px;
        }
    }
    .introduction-text ol li h3,
    .introduction-text ul li h3,
    .last_update,
    body {
        font-size: 16px;
    }
    #header,
    #software-list-header {
        border-bottom: 1px solid var(--border-color);
    }
    .listing-tabs,
    .m-head-content-more.head-content-more .read-more-intro,
    .page-introduction {
        display: flex;
    }
    h1 {
        margin-bottom: 20px;
    }
    .introduction-text {
        color: var(--dark-gray);
    }
    .head-content-more .introduction-text {
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        display: -webkit-box;
        overflow: hidden;
        content-visibility: auto;
        contain-intrinsic-size: auto 63px;
    }
    .buyers-guide-wrapper,
    .faqs-wrapper,
    .firm-directory-list li:nth-child(n + 3) {
        /*content-visibility: auto;*/
        /*contain-intrinsic-size: auto 500px;*/
    }
    .call-to-action-banner {
        content-visibility: auto;
        contain-intrinsic-size: auto 247px;
    }
    .provider-helper {
        content-visibility: auto;
        contain-intrinsic-size: auto 180px;
    }
    .pagination-wrapper {
        content-visibility: auto;
        contain-intrinsic-size: auto 112px;
    }
    .related-services-wrapper {
        content-visibility: auto;
        contain-intrinsic-size: auto 310px;
    }
    .filter-header,
    .filter-overlay,
    .filter-selected,
    .firm-focus-item-percentage,
    .m-head-content-more .read-less-intro,
    .m-head-content-more .read-more-intro,
    .more-summary-text {
        display: none;
    }
    .filter-input-ul li:first-child,
    .introduction-text p {
        margin-bottom: 15px;
    }
    .read-more-intro {
        padding-top: 6px;
    }
    .read-less-intro,
    .read-more-intro {
        color: var(--primary);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 5px;
        line-height: normal;
        padding-bottom: 20px;
    }
    .read-less-intro:hover,
    .read-more-intro:hover,
    .review-count:focus,
    .review-count:hover,
    button.show_full_summary:hover {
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
    .listing-tabs a:hover:after,
    .review-count:hover:after {
        background-color: var(--hover-color);
    }
    .page-intro-image {
        flex: 0 0 auto;
        padding: 0 0 0 30px;
    }
    .introduction-text ol,
    .introduction-text ul {
        padding-top: 10px;
    }
    .buyers-guide-answer ul li,
    .faq-questions-description ul li,
    .introduction-text ol li,
    .introduction-text ul li {
        position: relative;
        padding-left: 20px;
        margin-bottom: 10px;
        list-style: none !important;
    }
    .introduction-text ul li::before {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='7' height='10'%3E%3Cpath d='M.091 9.172l6.586-4.586L.091 0l2.404 4.586z' fill='%233a7af3'/%3E%3C/svg%3E")
        0 1px no-repeat;
        height: 14px;
        width: 10px;
        position: absolute;
        left: 0;
        content: "";
        top: 5px;
    }
    .introduction-text ol li h2,
    .introduction-text ul li h2 {
        font-size: 15px;
        color: var(--gray);
    }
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
    .filter-head {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }
    .filter-head-sort-by,
    .sort-by {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        font-size: 12px;
    }
    .filter-input {
        position: relative;
    }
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
    .filter-input button.filter-selection,
    .review-provider,
    .web-reset-filter {
        font-size: 12px;
    }
    .filter-input button.filter-selection.selected,
    .filter-input.open button.filter-selection {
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
        content-visibility: hidden;
    }
    .filter-input.open ul {
        display: flex !important;
        flex-direction: column;
        content-visibility: visible;
    }
    .filter-input ul li {
        position: relative;
        margin-bottom: 2px;
    }
    .filter-input-ul.filter-input-ul li:first-child {
        order: 1;
    }
    .filter-input-ul.filter-input-ul li {
        order: 3;
    }
    .filter-input-ul.filter-input-ul li.checked {
        order: 2;
    }
    .filter-head-sort-by ul li a,
    .sort-by ul li a {
        padding: 8px 7px;
        color: var(--secondary);
        display: block;
    }
    .filter-head-sort-by ul li a.active,
    .filter-head-sort-by ul li a:focus,
    .filter-head-sort-by ul li a:hover,
    .filter-input ul li label.checked,
    .filter-input ul li label:focus,
    .filter-input ul li label:hover,
    .sort-by ul li a.active,
    .sort-by ul li a:focus,
    .sort-by ul li a:hover {
        background: #eef5fc;
        border-radius: var(--border-radius);
    }
    .close-filter,
    .show-filter,
    .transBG-link {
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
    .close-filter:focus,
    .close-filter:hover,
    .show-filter:focus,
    .show-filter:hover,
    .transBG-link:hover {
        background: var(--primary);
        color: var(--white);
    }
    .filter-section,
    .no-directory-list h3 {
        margin-top: 20px;
    }
    .filter-inputs {
        position: relative;
        justify-content: space-between;
        display: flex;
    }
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
    .employee-filter .filter-selection,
    .review-filter .filter-selection,
    .sort-by .filter-input {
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
    .software-filter .popular-features.filter-input ul {
        width: 270px;
    }
    .software-filter .filter-input ul {
        width: 210px;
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
    .filter-input ul li label input,
    .addToCompareContainer label input {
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
    .apply-filter-action,
    .more-inputs,
    .selected-input {
        border-radius: var(--border-radius);
        display: flex;
        font-size: 12px;
        cursor: pointer;
    }
    .filter-input-ul li:first-child::before {
        content: "";
        display: block;
        height: 22px;
        margin: auto;
        width: 16px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12px' height='12px' viewBox='0 0 12 12'%3E%3Cpath d='M11.87,11.25,9.09,8.46h0a5.15,5.15,0,1,0-.6.6v0l2.79,2.78a.5.5,0,0,0,.14.1.41.41,0,0,0,.16,0,.51.51,0,0,0,.17,0,.71.71,0,0,0,.14-.1.5.5,0,0,0,.1-.14.47.47,0,0,0,0-.17.55.55,0,0,0,0-.17A.45.45,0,0,0,11.87,11.25ZM5.14,9.41a4.32,4.32,0,0,1-2.38-.72A4.31,4.31,0,0,1,.94,4.29,4.32,4.32,0,0,1,2.12,2.1a4.29,4.29,0,0,1,4.66-.93A4.21,4.21,0,0,1,8.71,2.75a4.27,4.27,0,0,1,.72,2.38,4.26,4.26,0,0,1-2.65,4A4.18,4.18,0,0,1,5.14,9.41Z' fill='%233A7AF3' /%3E%3C/svg%3E")
        no-repeat;
        position: absolute;
        right: 4px;
        top: 10px;
    }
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
    }
    .apply-filter-action:focus,
    .apply-filter-action:hover,
    .cta-wrapper a:focus,
    .cta-wrapper a:hover,
    .provider-helper a:focus,
    .provider-helper a:hover,
    a.cta-link:focus,
    a.cta-link:hover {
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
    .more-inputs,
    .selected-input {
        background: var(--background);
        height: 22px;
        align-items: center;
        padding: 0 8px;
        gap: 5px;
    }
    .more-inputs span,
    h3 a {
        color: var(--secondary);
    }
    .more-inputs,
    .review-highlight,
    .review-provider,
    .selected-input lable,
    .tagline,
    .verified-tag {
        color: var(--gray);
    }
    .selected-input button {
        margin-left: 5px;
    }
    #service-providers .js-firm-row:hover {
        box-shadow: 0 5px 5px 0 rgba(0, 0, 0, 0.15);
    }
    #service-providers .js-firm-row,
    .remove-input,
    summary.pointer {
        cursor: pointer;
    }
    .remove-input::before {
        content: "";
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12px' height='12px' viewBox='0 0 10 10'%3E%3Cpolygon points='6.93 0.69 6.24 0 3.46 2.78 0.69 0 0 0.69 2.78 3.46 0 6.24 0.69 6.93 3.46 4.15 6.24 6.93 6.93 6.24 4.15 3.46 6.93 0.69' fill='%237F8BA5' /%3E%3C/svg%3E");
        height: 9px;
        width: 9px;
        display: inline-block;
    }
    .more-inputs:focus,
    .more-inputs:hover,
    .selected-input:focus,
    .selected-input:hover {
        background: #dce6f1;
    }
    .firms-wrapper,
    .system-white-bg {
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
        padding: 20px 0;
        background: #fff;
        border: 1px solid var(--border-color);
        position: relative;
        border-radius: var(--border-radius);
        margin-bottom: 25px;
        display: flex;
        flex-wrap: wrap;
    }

    .firm-header-wrapper {
        padding: 0 0 20px 20px;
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
    .js-firm-row .rating-star-container-base,
    .js-firm-row .review-rating,
    .js-firm-row img {
        pointer-events: none;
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
        position: absolute;
        top: 0;
        width: 65px;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='65' height='65'%3E%3Cpath d='M0 0h65v65H0z' fill='%23fff'/%3E%3Cpath d='M42.661 40.381c-.543 0-1.086.008-1.629-.003-.301-.006-.437.103-.43.418v1.82c-.006.3.097.438.413.435l3.259-.002c.276.001.414-.101.41-.393l.001-1.868c.006-.32-.15-.416-.442-.411l-1.581.003h0zM29.07 43.048l1.63.003c.299.006.441-.101.435-.417v-1.821c.006-.301-.104-.437-.418-.434l-3.261.001c-.277-.001-.41.098-.405.392l-.001 1.869c-.008.324.144.416.437.411l1.582-.003h0zm13.605-10.816c-.559 0-1.119.008-1.678-.003-.289-.006-.399.114-.395.399l.001 1.965c-.003.266.108.37.373.368l3.308.001c.288.002.403-.111.4-.396l.001-1.917c.006-.31-.122-.429-.428-.421l-1.582.004h0zm-13.612 2.726l1.631.004c.294.007.448-.077.441-.403v-1.918c.007-.318-.135-.416-.434-.413h-3.214c-.294-.003-.445.081-.437.407v1.918c-.008.321.129.418.43.41l1.583-.004h0zm13.569-8.155l1.63.004c.31.008.43-.119.424-.425l-.001-1.916c.004-.289-.122-.393-.405-.391l-3.308.001c-.268-.002-.371.11-.368.373l-.001 1.965c-.005.29.114.4.399.394l1.63-.003h0zM21.631 39.17v-2.879l-.005-3.215c-.001-.139.087-.353-.151-.391-.353-.056-1.164.691-1.164 1.063l-.012 11.42c-.003.536.24.59.67.59s.679-.055.672-.591l-.011-5.998h0zm12.206-5.089V23.09l-.013-.431c-.01-.107-.062-.164-.192-.149-.55.063-1.123.694-1.123 1.251v12.287l.003 9.119c0 .182-.077.439.141.517a1.47 1.47 0 0 0 1.033-.002c.25-.1.147-.397.147-.608l.004-10.991h0zm-10.829 4.638L23 45.198c-.003.415.126.561.549.558l7.057.003c.6.006.517-.351.531-.721.013-.378-.014-.635-.523-.622l-3.936.009c-.726-.003-.935-.217-.937-.952V39.97c.002-.759.206-.964.971-.966l3.84.006c.42.007.619-.092.589-.558-.036-.557-.03-1.12-.002-1.679.021-.415-.157-.512-.537-.507l-3.888.006c-.791-.001-.972-.176-.973-.946V31.92c.001-.863.198-1.059 1.083-1.061l3.792.005c.4.006.533-.139.523-.532l-.003-2.591c.005-.385-.125-.39-.422-.224l-7.303 4.05c-.314.172-.412.38-.41.723l.006 6.43h0zm12.204-5.12l-.008 11.568c-.001.432.12.588.568.585l8.355.003c.564.005.56-.289.564-.692s-.025-.662-.552-.648l-3.841.01c-.815-.002-1.008-.2-1.009-1.029v-3.408c.002-.768.207-.982.956-.984l3.937.004c.369.004.522-.111.507-.494a20.94 20.94 0 0 1 .001-1.727c.017-.398-.128-.527-.525-.522l-3.985.006c-.676-.002-.886-.212-.889-.893l-.001-3.456c.001-.861.204-1.062 1.084-1.064l3.793.005c.401.006.541-.142.523-.534l.002-1.583c.026-.443-.141-.587-.579-.58l-3.889.004c-.697-.006-.931-.244-.933-.923v-3.6c.002-.682.204-.882.892-.884l3.937.008c.447.009.578-.135.573-.573l-.009-5.184c-.001-.558-.03-.571-.522-.3l-8.418 4.615c-.387.21-.543.444-.541.893l.01 11.376h0zM32.464 47.12c-5.027 0-10.053 0-15.079 0-.144 0-.288.004-.432-.005-.406-.024-.682-.224-.702-.64-.02-.423.248-.656.649-.686.478-.036.96-.054 1.438-.028.463.025.605-.146.603-.606l-.025-11.569c-.007-.772.227-1.216.918-1.591l10.798-5.966c.375-.207.529-.434.51-.861-.033-.734-.001-1.472-.011-2.208-.006-.43.171-.717.552-.925l13.17-7.234c.741-.407 1.212-.1 1.212.798l.001 19.249v10.177c0 .727.001.726.75.729.368.001.737-.01 1.104.011.535.031.83.284.831.679.001.42-.313.673-.87.674l-8.02.007h-7.396v-.005z' fill='%237f8ba5' opacity='.5'/%3E%3C/svg%3E");
    }
    .firm-wrapper h3 {
        display: flex;
        width: calc(100% - 77px);
        margin-bottom: 5px;
        line-height: normal;
    }
    .firm-wrapper h3.name-center {
        min-height: 52px;
        align-items: center;
    }
    .firm-rating {
        align-items: center;
        gap: 10px;
        display: inline-flex;
        line-height: normal;
        font-size: 15px;
    }
    .directory table > thead > tr > th,
    .rating-number {
        font-weight: 600;
        font-size: 18px;
    }
    .bar {
        background: var(--border-color);
        width: 1px;
        height: 16px;
    }
    .rating-star-container {
        height: 18px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='108' height='18' %3E%3Cpath d='M12.413 5.441c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L14.6 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41L.141 7.317c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L9.023.259c.17-.345.662-.345.832 0l2.558 5.182zm22.241 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L36.84 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L31.264.259c.17-.345.662-.345.832 0l2.558 5.182zm22.238 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L53.502.259c.17-.345.662-.345.832 0l2.558 5.182zm22.238 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L75.74.259c.17-.345.662-.345.832 0l2.558 5.182zm22.238 0c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L97.979.259c.17-.345.662-.345.832 0l2.558 5.182z' fill='%23ff7042' fill-rule='evenodd'/%3E%3C/svg%3E")
        no-repeat;
        display: block;
    }
    .rating-star-container-base {
        height: 18px;
        width: 109px;
        background: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='108' height='18'%3E%3Cpath d='M9.855.259l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L14.6 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41L.141 7.317c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L9.023.259c.17-.345.662-.345.832 0zm22.241 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791L36.84 11.35c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L31.264.259c.17-.345.662-.345.832 0zm22.238 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L53.502.259c.17-.345.662-.345.832 0zm22.238 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L75.74.259c.17-.345.662-.345.832 0zm22.238 0l2.558 5.182c.068.137.198.232.349.254l5.719.831c.38.055.532.523.257.791l-4.138 4.034c-.109.107-.159.26-.133.41l.977 5.696c.065.379-.333.668-.673.489l-5.115-2.689c-.135-.071-.297-.071-.432 0l-5.115 2.689c-.34.179-.738-.11-.673-.489l.977-5.696c.026-.15-.024-.304-.133-.41l-4.138-4.034c-.275-.268-.123-.736.257-.791l5.719-.831c.151-.022.282-.117.349-.254L97.979.259c.17-.345.662-.345.832 0z' fill='%23ff7042'/%3E%3Cpath d='M9.439 3.031L7.901 6.149c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.491 2.428c.446.435.669 1.045.615 1.659l-.022.167-.588 3.426L8.48 13.84c.546-.286 1.188-.313 1.753-.078l.167.078 3.077 1.618-.588-3.427c-.105-.613.073-1.238.478-1.703l.116-.123 2.489-2.428-3.44-.499c-.616-.09-1.155-.452-1.473-.981l-.081-.148-1.539-3.118zm22.24 0l-1.538 3.118c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.492 2.428c.446.435.669 1.045.615 1.659l-.022.167-.589 3.427 3.08-1.618c.546-.286 1.188-.313 1.753-.078l.167.078 3.077 1.617-.587-3.426c-.105-.613.073-1.238.478-1.703l.116-.123 2.49-2.428-3.441-.499c-.616-.09-1.155-.452-1.473-.981l-.081-.148-1.54-3.118zm22.239 0l-1.539 3.118c-.301.609-.882 1.031-1.554 1.129l-3.441.499 2.491 2.428c.446.435.669 1.045.615 1.659l-.022.167-.588 3.426 3.079-1.617c.546-.286 1.188-.313 1.753-.078l.167.078 3.077 1.617-.587-3.426c-.105-.613.073-1.238.478-1.703l.116-.123 2.489-2.428-3.441-.499c-.616-.09-1.156-.452-1.473-.981l-.081-.148-1.539-3.118zm22.238 0l-1.539 3.118c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.49 2.427c.446.435.67 1.045.616 1.659l-.022.168-.588 3.426 3.079-1.617c.546-.287 1.189-.313 1.753-.078l.167.078 3.077 1.618-.588-3.426c-.105-.614.072-1.239.477-1.704l.116-.123 2.489-2.428-3.44-.499c-.616-.09-1.156-.452-1.473-.981l-.081-.148-1.539-3.118zm22.238 0l-1.538 3.118c-.301.609-.882 1.031-1.554 1.129l-3.442.499 2.491 2.427c.446.435.67 1.045.616 1.659l-.022.168-.588 3.426 3.079-1.617c.546-.287 1.189-.313 1.753-.078l.167.078 3.077 1.618-.587-3.426c-.105-.614.072-1.239.477-1.704l.116-.123 2.49-2.428-3.441-.499c-.616-.09-1.156-.452-1.473-.981l-.081-.148-1.539-3.118z' fill='%23fff'/%3E%3C/svg%3E")
        no-repeat;
        position: relative;
        top: -1px;
    }
    .firm-focus-chart,
    .firm-focus-item {
        height: 8px;
        border-radius: var(--border-radius);
    }
    .verified-tag {
        background: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='17' height='17' fill='none'%3E%3Cpath fill-rule='evenodd' d='M8.904.3a8 8 0 0 1 8 8 8 8 0 0 1-8 8 8 8 0 0 1-8-8 8 8 0 0 1 8-8zm4.246 5.148c-.128-.124-.299-.194-.478-.194s-.35.069-.478.194L7.674 9.878l-2.06-2.019c-.128-.124-.299-.194-.478-.194s-.35.069-.478.194a.65.65 0 0 0-.198.468.65.65 0 0 0 .052.254c.034.08.084.153.147.214l2.538 2.486a.68.68 0 0 0 .478.194.68.68 0 0 0 .478-.194l4.998-4.898c.063-.061.112-.134.146-.214a.65.65 0 0 0 0-.508c-.034-.08-.084-.153-.146-.214z' fill='%2324d790'/%3E%3C/svg%3E")
        0 50% no-repeat;
        padding-left: 25px;
        display: inline-flex;
        align-items: center;
        font-size: 14px;
    }
    .firm-content,
    .firm-focus-area,
    .firm-focus-area-wrapper,
    .firm-focus-item,
    .firm-information,
    .firm-information-wrapper,
    .firm-services,
    .firm-services .icon-wrapper,
    .firm-urls,
    .list-blue-link {
        display: flex;
    }
    .firm-content {
        flex-direction: column;
        gap: 5px;
        padding: 0 20px 20px 20px;
    }
    .tagline {
        font-size: 16px;
        width: 100%;
    }
    .firm-short-description {
        word-break: break-word;
        font-size: 16px;
    }
    .firm-information-wrapper {
        flex-direction: column;
        gap: 15px;
        width: 100%;
        font-size: 15px;
        padding: 0 20px;
        position: relative;
    }
    .firm-information {
        gap: 20px;
    }
    .firm-services {
        width: calc(100% - 520px);
        gap: 10px 20px;
        flex-wrap: wrap;
    }
    .firm-services .firm-employees,
    .firm-services .firm-focus,
    .firm-services .firm-founded,
    .firm-services .firm-location,
    .firm-services .firm-pricing {
        align-items: center;
        gap: 10px;
    }
    .firm-services .icon-wrapper {
        align-items: center;
        position: relative;
    }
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
        gap: 20px;
        line-height: normal;
    }
    .firm-focus-area-wrapper {
        gap: 10px;
        flex-direction: column;
        width: 240px;
    }
    .firm-focus-chart {
        background: var(--border-color);
    }
    .firm-focus-item {
        background: var(--primary);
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
    .review-highlight-wrapper,
    .review-summary-wrapper {
        font-size: 14px;
    }
    .review-highlight-text {
        width: calc(100% - 140px);
    }
    .review-highlight-text::before {
        background-image: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none'%3E%3Cpath d='M9.896 4.855h0c.129.262.379.443.667.485h0l4.538.659L11.818 9.2c-.209.204-.304.497-.255.784h0l.775 4.52-4.059-2.134h0c-.258-.135-.566-.135-.824 0h0l-4.059 2.134.775-4.52c.049-.288-.046-.581-.255-.785h0L.631 5.999l4.538-.659h0c.289-.042.538-.223.667-.485h0L7.866.743l2.03 4.112zm5.433 1.177h0zM3.356 14.732h0 0zM.403 6.032h0 0z' fill='%23ff7042' stroke='%23ff7042'/%3E%3C/svg%3E");
        content: "";
        height: 16px;
        width: 16px;
        display: inline-flex;
        position: relative;
        left: 0;
        top: 2px;
    }
    .review-provider .custom_tooltip {
        display: inline-flex;
        margin-left: 5px;
        top: 2px;
    }
    .icon-verified {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='13'%3E%3Cpath d='M5.34 0a.27.27 0 0 1 .174.058l.035.025 1.438.878.279.144a9.73 9.73 0 0 0 1.506.575L7.695 2.74l-.947-.399a10.49 10.49 0 0 1-1.11-.606l-.126-.077c-.05-.031-.094-.05-.136-.058l-.037-.003-.015.001-.015.002a.38.38 0 0 0-.144.058l-.126.077a10.5 10.5 0 0 1-1.11.606c-.778.373-1.594.654-2.459.815a.21.21 0 0 0-.133.148v2.804a2.28 2.28 0 0 1 .007.345l.016.505a2.7 2.7 0 0 0 .081.558c.135.479.389.919.726 1.325a6.03 6.03 0 0 0 .492.524l.14.128.074.065.068.057.105.087.022.018.199.153.109.08.037.026a10.29 10.29 0 0 0 1.816.994c.035.015.071.022.107.023s.072-.008.101-.021c.646-.283 1.261-.601 1.822-.996l.037-.026.109-.08.199-.153.022-.018.105-.087.068-.057.074-.065.137-.125c.175-.166.339-.34.495-.526.337-.405.591-.845.726-1.325a2.7 2.7 0 0 0 .081-.558l.016-.505a2.28 2.28 0 0 1 .007-.345l.002-.165 1.336-1.636.001 2.312v.033c-.005 1.452-.641 2.617-1.664 3.599l-.096.089-.037.034-.072.067a8.94 8.94 0 0 1-1.643 1.171l-.04.023-.128.07a12.61 12.61 0 0 1-1.491.68c-.03.012-.065.02-.1.024l-.029.003-.02.001H5.32l-.02-.001-.023-.002a.47.47 0 0 1-.106-.025c-.515-.197-1.013-.422-1.491-.68l-.127-.069-.041-.023c-.588-.33-1.139-.714-1.643-1.171l-.072-.067-.037-.034-.096-.089C.642 9.267.005 8.102 0 6.65v-.033l.001-2.35c0-.039.003-.078.008-.131L.005 2.308c0-.292.053-.341.35-.359.493-.03.972-.109 1.439-.231.567-.16 1.106-.366 1.621-.612l.279-.144c.494-.265.963-.579 1.438-.878l.035-.025A.27.27 0 0 1 5.34 0zm6.239.645l.24.214c.224.21.24.396.051.631l-1.854 2.296-1.406 1.74-.314.389-2.557 3.164c-.262.319-.574.31-.802-.04L3.339 6.56 2.35 5.001c-.173-.274-.136-.456.125-.653l.257-.193c.291-.218.451-.205.69.06l1.773 1.97.149.157 2.818-2.899L10.864.665c.273-.28.423-.281.715-.02z' fill='%233ebe69' /%3E%3C/svg%3E")
        no-repeat;
        height: 12px;
        width: 13px;
    }
    .more-summary-text.show {
        display: inline;
    }
    .read-less-summary,
    .read-more-summary {
        color: var(--primary);
        cursor: pointer;
        font-size: 15px;
        margin-left: 5px;
    }
    .list-blue-link,
    .visit-profile.transBG-link {
        font-size: 16px;
        height: 45px;
        padding: 0 23px;
        font-weight: 600;
    }
    .firm-urls {
        justify-content: flex-end;
        gap: 20px;
        position: absolute;
        right: 20px;
        top: 20px;
    }
    .visit-profile.transBG-link {
        width: 165px;
    }
    .list-blue-link {
        border: 1px solid var(--primary);
        color: var(--white);
        border-radius: var(--border-radius);
        justify-content: center;
        align-items: center;
        gap: 10px;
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
    .firm-less-button,
    .firm-less-more-button {
        font-size: 15px;
        position: absolute;
        right: 0;
        bottom: -20px;
        color: var(--primary);
        cursor: pointer;
        display: block;
        width: 128px;
        height: 34px;
        margin: 0;
        background: var(--background);
    }
    .firm-less-button:hover,
    .firm-less-more-button:hover {
        background: #d8eafd;
    }
    .cta-wrapper.firm-wrapper {
        padding: 25px 35px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-start;
        gap: 30px;
        border: 1px solid #3a7af3;
    }
    .cta-information {
        margin-bottom: 20px;
        max-width: 462px;
    }
    .cta-wrapper h4 {
        font-size: 24px;
        line-height: 1.5;
        margin: 0 0 20px;
    }
    .cta-information p {
        color: var(--gray);
        line-height: normal;
    }
    .cta-wrapper a,
    .provider-helper a,
    a.cta-link {
        background: var(--orange);
        border-radius: var(--border-radius);
        height: 40px;
        width: 205px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        color: var(--white);
    }
    .cta-wrapper {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' width='378' height='250'%3E%3Cdefs%3E%3Cpath d='M4 0h370a4 4 0 0 1 4 4v242a4 4 0 0 1-4 4H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z' id='A'/%3E%3C/defs%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cmask id='B' fill='%23fff'%3E%3Cuse xlink:href='%23A'/%3E%3C/mask%3E%3Cg mask='url(%23B)'%3E%3Cg transform='translate(0 -43)'%3E%3Cpath d='M385 209.289L384.993 293l-54.999-41.855L385 209.289zm-165.004-41.858l55.006 41.855-54.999 41.855-.007-83.711zM385 125.574l-.007 83.711-54.996-41.853-54.995 41.853-.007-83.711 55.002 41.852L385 125.574zm-219.996 0l-.007 83.711-54.999-41.855 55.006-41.855zm-54.999-41.858l-.007 83.711-54.999-41.855 55.006-41.855zM55.006 41.858l-.007 83.711L0 83.713l55.006-41.855zm219.99-.003L330.001 0l-.007 83.711-54.999-41.855z' fill='%23ffebe4'/%3E%3Cpath d='M384.168 41.795l-.007 83.585-54.826-41.788-.006 83.583-54.832-41.792V41.795l54.835 41.789 54.836-41.789zM439 83.59l-.721 83.226-54.117-41.434L439 83.59zm-219.329 0l-.007 83.585-54.829-41.79-54.828 41.79L110 83.59l54.835 41.789 54.836-41.789zm-54.839-41.797L219.671 0l-.007 83.585-54.832-41.792zm54.832 208.974L275.946 294l53.389-43.233-54.81-41.792-54.861 41.792z' fill='%23e3ecfd'/%3E%3Cpath d='M383.84 41.873L328.952 0l.007 83.746 54.882-41.873zm-329.297 0L109.432 0l-.007 83.746-54.882-41.873zm274.415 209.381L328.952 335l-53.431-40.432 53.437-43.314zm54.882-125.63L438 167.138v84.832l-54.16-42.595v-83.751zm-54.888 41.878l54.888 41.873-54.882 41.873-.007-83.746zm0-83.751l54.888 41.873-54.882 41.873-.007-83.746zM141.206 241.65l18.775-15.219-.002 29.424-18.773-14.206zM17 184.202l30.329-24.584-.004 47.532L17 184.202zm147.307-58.575l54.888 41.873-54.882 41.873-.007-83.746zM219.189 0l54.888 41.876v83.751l-54.888-41.876V0zM109.432 0l54.882 41.876v83.751l-54.882-41.881V0zm0 167.5l-54.888-41.873.007 83.746 54.882-41.873z' fill='%23dbdee5'/%3E%3C/g%3E%3C/g%3E%3C/g%3E%3C/svg%3E")
        100% 100% no-repeat;
    }
    .provider-helper p {
        margin-bottom: 20px;
        color: var(--gray);
        line-height: normal;
    }
    .provider-helper h4 {
        font-size: 22px;
        margin: 0 0 15px;
        line-height: normal;
    }
    .provider-helper {
        padding: 30px;
        border-radius: var(--border-radius);
        background: var(--background)
        url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="386" height="180"><g fill="%23ffb7a0"><path d="M11.101 0h40.036v30.85zm40.366 30.839L91.703 0h25.366v80.891z"/></g><g fill="%239cbcf9"><path d="M184.682 30.839L144.446 0H119.08v80.891zm2.011 0L226.929 0h26.367v80.891z"/></g><g fill="%237f8ba4"><path d="M50.97 32.864l66.604 51.045-65.603 51.079M147.336 0h38.889v29.826z"/></g><g fill="%23ffb7a0"><path d="M119.08 83.417l65.603-50.054V134.49zm134.217 0l-66.604-50.054V134.49zm1.009.508l65.212 50.585L261.984 180h-7.678zm67.613-50.512L386 82.732v2.619l-64.081 48.969z"/></g><path fill="%23e2ebff" d="M254.306 0v81.895l65.048-49.492L279.495 0z"/><g fill="%237f8ba4"><path d="M281.553 0h39.859v31.298zM0 103.652l37.339-28.82v57.639zm153.391 73.82l23.21-17.697V180h-19.927z"/></g><path fill="%23ffb7a0" d="M178.62 152.696l40.366-31.342V180h-5.11z"/><path fill="%239cbcf9" d="M322.92 0v31.399L386 79.857V0"/><path fill="%237f8ba4" d="M265.378 180l55.532-43.483V180z"/><path fill="%239cbcf9" d="M378.928 180l-56.008-43.488V180z"/><path fill="%23fff" d="M321.919 135.501L386 86.391V180h-6.655z"/></svg>')
        no-repeat 100% 0;
        margin-bottom: 20px;
    }
    .pagination-wrapper {
        padding: 30px 0 50px;
    }
    .system-bg,
    .system-white-bg {
        padding: 50px 0;
    }
    .buyers-guide-wrapper h2,
    .faqs-wrapper h2,
    .related-services-wrapper h2 {
        font-size: 24px;
        font-weight: 600;
        padding-bottom: 20px;
    }
    .buyers-guide-wrapper h2 {
        padding-bottom: 0;
    }
    .buyers-guide-container,
    .related-services-list-container,
    .system-bg .faqs-container {
        background: var(--white);
        padding: 20px;
        border-radius: 6px;
    }
    .related-services-list {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
    }
    .related-service {
        width: 50%;
        height: auto;
        background: url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="7" height="10"><path d="M.091 9.172l6.586-4.586L.091 0l2.404 4.586z" fill="%233a7af3"/></svg>')
        0 7px no-repeat;
        padding-left: 15px;
        padding-bottom: 16px;
    }
    .buyers-guide h3 {
        font-size: 22px;
        font-weight: 400;
        margin-bottom: 15px;
    }
    .buyers-guide-answer {
        color: #454d5f;
    }
    .buyers-guide-scope.no-border {
        border: none;
        padding-top: 0;
    }
    .buyers-guide-answer p {
        padding: 0 0 15px !important;
        margin: 0 !important;
    }
    .buyers-guide-scope {
        padding-top: 20px;
        border-top: 2px dotted var(--border-color);
    }
    .buyers-guide .buyers-guide-scope:first-child {
        border: none;
    }
    .faq-question {
        position: relative;
        border-bottom: 1px solid var(--border-color);
    }
    .faq-questions-header {
        display: flex;
        padding: 25px 15px 25px 0;
        justify-content: space-between;
    }
    .faq-questions-group .faq-question:first-child .faq-questions-header {
        padding-top: 15px;
    }
    .faq-questions-title {
        font-size: 22px;
        padding-right: 20px;
        font-weight: 400;
        margin: 0;
    }
    details > summary::-webkit-details-marker,
    details > summary::marker {
        display: none;
        content: "";
    }
    .faq-chevron {
        width: 16px;
        height: 16px;
        margin-top: 8px;
    }
    .faq-expandable-details[open] .faq-chevron {
        margin-top: 11px;
    }
    .faq-chevron-lines,
    .lm-item-chevron-lines {
        transition: transform 0.4s;
        transform: translateY(24px);
    }
    .faq-expandable-details[open] .faq-chevron-lines,
    .lm-item-expandable[open] .lm-item-chevron-lines {
        transform: translateY(calc(16px * -1));
    }
    .faq-chevron-line {
        stroke: var(--primary);
        stroke-width: 16px;
        stroke-linecap: square;
        transform-origin: 50%;
        transform: rotate(42deg);
        transition: transform 0.3s, stroke 0.3s;
    }
    .faq-chevron-line.faq-chevron-line-right,
    .faq-expandable-details[open] .faq-chevron-line-left {
        transform: rotate(-42deg);
    }
    .faq-expandable-details[open] .faq-chevron-line-right {
        transform: rotate(42deg);
    }
    .buyers-guide-answer ul,
    .faq-questions-description ul {
        padding-bottom: 10px;
        padding-top: 10px;
    }
    .faq-questions-description {
        color: #454d5f;
        padding-bottom: 20px;
        content-visibility: hidden;
    }
    details[open] .faq-questions-description {
        content-visibility: visible;
    }
    .buyers-guide-answer ul li::before,
    .faq-questions-description ul li::before {
        content: "";
        background: url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="7" height="10"><path d="M.091 9.172l6.586-4.586L.091 0l2.404 4.586z" fill="%233a7af3"/></svg>')
        0 1px no-repeat;
        height: 14px;
        width: 10px;
        position: absolute;
        left: 0;
        top: 6px;
    }
    .faq-questions-description p {
        margin-bottom: 10px;
    }
    .buyers-guide-answer ol,
    .faq-questions-description ol {
        padding-bottom: 10px;
        padding-top: 10px;
        padding-left: 20px;
    }
    .buyers-guide-answer ol li,
    .faq-questions-description ol li {
        list-style: decimal;
        padding-left: 10px;
        margin-bottom: 10px;
    }
    .responsive-table {
        overflow-x: auto;
    }
    .directory table {
        background-color: transparent;
        border-spacing: 0;
        border-collapse: collapse;
        width: fit-content !important;
        max-width: 100%;
        border: 1px solid #454d5f;
        word-break: initial;
        margin: 0 auto 20px;
    }
    .directory table p {
        content-visibility: visible !important;
    }
    .directory table ul {
        padding: 10px 0 0 20px;
    }
    .buyers-guide-answer blockquote p,
    .directory table th p {
        padding-bottom: 0 !important;
    }
    .directory table > tbody > tr > td,
    .directory table > tbody > tr > th,
    .directory table > tfoot > tr > td,
    .directory table > tfoot > tr > th,
    .directory table > thead > tr > td,
    .directory table > thead > tr > th {
        padding: 12px 10px;
        line-height: 1.42857143;
        vertical-align: top;
    }
    .directory table > thead > tr > th {
        border-bottom: 1px solid #454d5f;
        vertical-align: middle;
        text-align: center;
    }
    .directory table th p {
        margin-bottom: 0 !important;
    }
    .directory table > caption + thead > tr:first-child > td,
    .directory table > caption + thead > tr:first-child > th,
    .directory table > colgroup + thead > tr:first-child > td,
    .directory table > colgroup + thead > tr:first-child > th,
    .directory table > thead:first-child > tr:first-child > td,
    .directory table > thead:first-child > tr:first-child > th {
        border-top: 0;
    }
    .directory table > tbody + tbody {
        border-top: 2px solid #454d5f;
    }
    .directory table > thead > tr > td,
    .directory table > thead > tr > th {
        border-bottom-width: 1px;
    }
    .directory table > tbody > tr > th {
        border-bottom: 1px solid #454d5f;
        vertical-align: top;
        text-align: left;
    }
    .no-directory-list {
        padding: 70px 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 25px;
    }
    blockquote {
        background: #fff9f6;
        page-break-inside: avoid;
        padding: 12px 30px 13px 25px;
        margin: 0 0 20px;
        font-size: 15px;
        line-height: 30px;
        border-left: 4px solid #ff7042;
    }

    q.blockquote-review-highlight {
        display: inline;
        font-weight: bold;
        font-size: 16px;
    }

    .latest-review-highlight .reviewer-info {
        font-size: 12px;
        color: var(--gray);
        margin-left: 5px;
    }
    .latest-review-highlight .reviewer-info .custom_tooltip {
        display: inline-flex;
        margin-left: 8px;
        top: 2px;
    }
    .software-firm-service-wrapper {
        display: flex;
        width: 100%;
        gap: 15px;
        align-items: flex-start;
    }
    .software-firm-service {
        height: inherit;
        flex-direction: column;
        justify-content: center;
        display: flex;
        gap: 5px;
        flex: 0 0 auto;
    }
    .firm-entry-level-pricing {
        width: 15%;
    }
    .firm-trial {
        width: 13%;
    }
    .firm-category-focus {
        width: calc(72% - 440px);
        margin: auto 0;
    }
    .addToCompareContainer {
        line-height: normal;
        width: 180px;
        height: 47px;
    }

    .software-firm-service-wrapper .service-label {
        font-size: 12px;
        color: var(--gray);
    }
    .focus-percentage {
        font-weight: bold;
    }
    .list-show-more {
        flex: 0 0 auto;
        cursor: pointer;
        width: 200px;
        height: 47px;
        margin: auto 0;
        background: var(--background);
        border-radius: var(--border-radius);
        font-size: 14px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .list-show-more:hover {
        background: #d8eafd;
    }
    .software-firm-service .firm-focus-chart {
        width: 240px;
    }

    #software-providers .latest-review-highlight {
        padding: 0 20px 20px 20px;
    }
    #software-providers .software-firm-service-wrapper {
        padding: 0 20px;
    }
    .firm-list-tabs-wrapper {
        border-top: 1px solid var(--border-color);
        width: 100%;
        display: none;
        visibility: hidden;
    }
    .show.firm-list-tabs-wrapper {
        display: block;
        margin-top: 15px;
        visibility: visible;
    }
    ul.firm-list-tabs {
        display: flex;
        height: 47px;
        border-bottom: 1px solid var(--border-color);
        align-items: center;
    }
    ul.firm-list-tabs button {
        padding: 0 25px;
        color: var(--gray);
        font-size: 16px;
        border-bottom: 2px solid var(--white);
        height: 46px;
        cursor: pointer;
    }
    ul.firm-list-tabs li.active button {
        border-bottom-color: var(--orange);
        color: var(--orange);
    }
    ul.firm-list-tabs button:hover {
        color: var(--orange);
    }
    .list-tab-content {
        display: none;
        width: 100%;
        padding: 20px 20px 0 20px;
    }
    .list-tab-container {
        width: 100%;
        display: flex;
    }
    .review-insights .list-tab-container {
        gap: 20px;
    }
    .list-tab-content.active {
        display: flex;
    }
    .core-feature-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 20px 0;
        width: 100%;
    }
    .core-feature-list li {
        width: 33.33%;
        color: var(--gray);
    }
    .list-arrow {
        position: relative;
        padding-left: 17px;
        list-style: none !important;
    }
    .list-arrow::before {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='7' height='11' fill='none'%3E%3Cpath d='M0 10.801l7-5-7-5 2.555 5-2.555 5z' fill='%233a7af3'/%3E%3C/svg%3E")
        0 1px no-repeat;
        height: 11px;
        width: 7px;
        position: absolute;
        left: 0;
        content: "";
        top: 6px;
    }
    .licensing-support-wrapper,
    .pricing-top-wrapper {
        display: flex;
        width: 100%;
    }
    .licensing-support-wrapper {
        gap: 20px;
    }
    .licensing-support-container,
    .pricing-entity {
        flex: 0 0 auto;
        gap: 15px;
        display: flex;
        flex-direction: column;
        width: calc(25% - 15px);
    }
    .pricing-entity {
        width: 30%;
    }
    .pricing-column {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .pricing-entity.payment-frequency-section {
        gap: 10px;
    }
    .licensing-support-container ul,
    .packages ul {
        display: flex;
        gap: 0;
        position: relative;
        flex-direction: column;
        color: var(--gray);
    }
    .list-tab-content h4 {
        font-size: 16px;
        margin: 0;
        text-transform: uppercase;
        color: var(--secondary);
    }
    .licensing-support-container ul li .title,
    .packages ul li .title,
    .industry-list-wrap ul li .title {
        position: relative;
        padding: 10px 0 10px 26px;
        gap: 10px;
        align-items: center;
        display: flex;
        line-height: normal;
        flex-wrap: wrap;
    }
    .licensing-support-container ul li .title::before,
    .packages ul li .title::before,
    .industry-list-wrap ul li .title::before {
        background: url("https://assets.goodfirms.co/images/lvgreenbgtrue.svg");
        content: "";
        height: 18px;
        width: 18px;
        position: absolute;
        left: 0;
        top: 10px;
        background-repeat: no-repeat;
    }
    .only-support-wrapper {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .view-all-industries,
    .all-project-industries {
        cursor: pointer;
        color: var(--primary);
    }
    .review-insights {
        gap: 15px;
    }
    .review-summary-container {
        width: 375px;
        flex: 0 0 auto;
        gap: 10px;
        display: flex;
        flex-direction: column;
    }
    .review-summary-container blockquote {
        background: none;
        border: none;
        line-height: 1.5;
        padding: 0;
        font-size: 16px;
        margin-bottom: 5px;
    }
    .what-user-say-container {
        width: calc(100% - 390px);
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex: 0 0 auto;
    }
    .user-says-wrapper {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .user-quote-wrapper {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .review-insights .user-name,
    .user-say .user-name {
        font-size: 12px;
        color: var(--gray);
        font-style: italic;
    }
    .review-insights .user-name .custom_tooltip,
    .user-say .user-name .custom_tooltip {
        margin-left: 6px;
        display: inline;
    }
    .review-insights .icon-verified,
    .user-say .icon-verified {
        display: inline-flex;
        align-items: center;
        position: relative;
        top: 2px;
    }
    .user-information {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .user-image {
        display: flex;
        position: relative;
        height: 24px;
        width: 24px;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        justify-content: center;
        align-items: center;
        flex: 0 0 auto;
    }
    .user-image img[alt] {
        font-size: 0;
    }
    .packages.list-tab-content .list-tab-container {
        flex-wrap: wrap;
    }
    .pricing-area-section,
    .plan-package-area-wrapper {
        width: 100%;
    }
    .pricing-page-trial-wrapper {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 20px;
    }
    .pricing-page-trial-wrapper a {
        font-weight: bold;
        gap: 10px;
        height: 36px;
        padding: 0 22px;
        border: 1px solid var(--primary);
        display: flex;
        align-items: center;
        border-radius: var(--border-radius);
        font-size: 14px;
    }
    .pricing-page-trial-wrapper a::after {
        content: "";
        background: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='none'%3E%3Cpath fill='%233A7AF3' d='M2.502.463h5.823c.424 0 .774.318.826.728l.006.104V7.12a.832.832 0 0 1-1.657.104l-.007-.104V3.22L1.42 9.293A.832.832 0 1 1 .244 8.117l5.988-5.99h-3.73a.832.832 0 0 1 0-1.664Z'/%3E%3C/svg%3E")
        no-repeat 0 0;
        height: 10px;
        width: 10px;
    }
    .pricing-page-trial-wrapper a:hover {
        background: var(--primary);
        color: var(--white);
    }
    .pricing-page-trial-wrapper a:hover::after {
        background: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='none'%3E%3Cpath fill='%23ffffff' d='M2.502.463h5.823c.424 0 .774.318.826.728l.006.104V7.12a.832.832 0 0 1-1.657.104l-.007-.104V3.22L1.42 9.293A.832.832 0 1 1 .244 8.117l5.988-5.99h-3.73a.832.832 0 0 1 0-1.664Z'/%3E%3C/svg%3E")
        no-repeat 0 0;
    }
    .pricing-page-trial-wrapper a.pricing-pdf-document::after {
        width: 13px;
        height: 12px;
        background: url("data:image/svg+xml,%0A%3Csvg width='13' height='12' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill-rule='evenodd' clip-rule='evenodd' d='M6.469.001a.563.563 0 0 1 .562.562V6.52l1.344-1.344a.563.563 0 0 1 .795.795L6.866 8.275a.564.564 0 0 1-.392.163l-.005.002a.55.55 0 0 1-.436-.221L3.739 5.924a.563.563 0 1 1 .796-.795L5.905 6.5V.563A.562.562 0 0 1 6.47.001Zm5.835 7.01a.563.563 0 0 0-.96.397V10.3h-9.75V7.408a.562.562 0 1 0-1.125 0v3.455a.563.563 0 0 0 .562.562h10.875a.563.563 0 0 0 .563-.563V7.409c0-.15-.06-.292-.165-.398Z' fill='%233A7AF3'/%3E%3C/svg%3E")
        no-repeat 0 0;
    }
    .pricing-page-trial-wrapper a.pricing-pdf-document:hover::after {
        background: url("data:image/svg+xml,%0A%3Csvg width='13' height='12' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill-rule='evenodd' clip-rule='evenodd' d='M6.469.001a.563.563 0 0 1 .562.562V6.52l1.344-1.344a.563.563 0 0 1 .795.795L6.866 8.275a.564.564 0 0 1-.392.163l-.005.002a.55.55 0 0 1-.436-.221L3.739 5.924a.563.563 0 1 1 .796-.795L5.905 6.5V.563A.562.562 0 0 1 6.47.001Zm5.835 7.01a.563.563 0 0 0-.96.397V10.3h-9.75V7.408a.562.562 0 1 0-1.125 0v3.455a.563.563 0 0 0 .562.562h10.875a.563.563 0 0 0 .563-.563V7.409c0-.15-.06-.292-.165-.398Z' fill='%23ffffff'/%3E%3C/svg%3E")
        no-repeat 0 0;
    }
    .plan-package-area-wrapper {
        padding-top: 20px;
        display: flex;
        gap: 10px;
        flex-direction: column;
    }
    .plan-package-area-section {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }
    .plan-package-area-legends {
        width: fit-content;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
    }
    .plan-package-legend {
        padding: 15px;
        display: flex;
        gap: 10px;
    }
    .plan-package-name {
        display: flex;
        width: fit-content;
        height: 35px;
        padding: 0 13px;
        font-size: 14px;
        color: var(--orange);
        background: #fff0ec;
        align-items: center;
        justify-content: center;
        border-radius: var(--border-radius);
        text-transform: uppercase;
    }
    .plan-package-price {
        color: var(--secondary);
        font-size: 22px;
    }
    .plan-package-price-unitby {
        font-size: 15px;
        font-weight: normal;
    }
    .free-trial-credit-card {
        font-size: 12px;
    }
    .integration.list-tab-content .list-tab-container {
        flex-direction: column;
        gap: 15px;
    }
    .integration.list-tab-content ul {
        display: flex;
        gap: 25px;
        align-items: flex-start;
        flex-wrap: wrap;
    }
    .integration.list-tab-content ul li {
        display: flex;
        flex-direction: column;
        gap: 20px;
        color: var(--gray);
        align-items: flex-start;
        width: 210px;
    }

    .m-list-tab-head,
    .list-tab-content summary {
        display: none;
    }
    /*#software-providers  .addToCompareContainer{line-height: normal;padding: 24px 0 24px 24px;margin: 0 ;width: 205px}*/
    .addToCompareContainer label {
        padding: 0;
        cursor: pointer;
        position: relative;
        word-break: break-all;
        overflow: hidden;
        display: flex;
        gap: 12px;
        align-items: center;
        line-height: normal;
    }
    .addToCompareContainer label.disabled {
        opacity: 0.5;
        cursor: default;
    }
    .addToCompareContainer label input {
        height: 0;
        width: 0;
        opacity: 0;
        position: absolute;
        left: 0;
        cursor: pointer;
    }
    .addToCompareContainer label::before {
        content: "";
        width: 18px;
        height: 18px;
        display: inline-block;
        border-radius: 2px;
        border: 1px solid var(--gray);
        background: var(--white);
    }
    .addToCompareContainer label.checked::before {
        border-color: var(--primary);
        background: var(--primary);
        mask-image: url('data:image/svg+xml;charset=utf-8,<svg width="20px" height="20px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M14,0 C15.1045695,0 16,0.8954305 16,2 L16,14 C16,15.1045695 15.1045695,16 14,16 L2,16 C0.8954305,16 0,15.1045695 0,14 L0,2 C0,0.8954305 0.8954305,0 2,0 L14,0 Z M12.081,4 L6.586,9.4949 L4.091,7 L3,8.0909 L6.586,11.6767 L13.172,5.0909 L12.081,4 Z"></path></svg>');
        -webkit-mask-image: url('data:image/svg+xml;charset=utf-8,<svg width="20px" height="20px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><path d="M14,0 C15.1045695,0 16,0.8954305 16,2 L16,14 C16,15.1045695 15.1045695,16 14,16 L2,16 C0.8954305,16 0,15.1045695 0,14 L0,2 C0,0.8954305 0.8954305,0 2,0 L14,0 Z M12.081,4 L6.586,9.4949 L4.091,7 L3,8.0909 L6.586,11.6767 L13.172,5.0909 L12.081,4 Z"></path></svg>');
        mask-position: bottom;
        -webkit-mask-position: bottom;
        mask-repeat: no-repeat;
        -webkit-mask-repeat: no-repeat;
    }
    .addToCompareContainer label.checked {
        border-radius: 2px;
    }
    .compare-drawer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        z-index: 20;
    }
    .compare-drawer.hide-compare-drawer,
    .compare-drawer.show-compare-drawer {
        background: var(--white);
        text-align: left;
        box-shadow: 0 -3px 5px 0 rgba(0, 0, 0, 0.15);
        height: 122px;
        bottom: 0;
        transition: bottom 0.4s ease 0s;
        border-top: 1px solid var(--border-color);
    }
    .compare-drawer.hide-compare-drawer {
        bottom: -100%;
        content-visibility: hidden;
    }
    .compare-drawer.show-compare-drawer {
        content-visibility: visible;
        bottom: 0;
    }
    .compare-drawer-container {
        margin: 0 auto;
    }
    .compare-drawer-row {
        padding: 21px 0;
        margin: 0 auto;
    }
    .compare-bottom-tray-container {
        display: flex;
        -webkit-box-align: center;
        align-items: center;
        flex-flow: row wrap;
        justify-content: space-between;
    }
    .compare-drawer-thumbnail-row {
        padding: 0;
        margin: 0 10px 0 0;
        display: flex;
        -webkit-box-pack: start;
        justify-content: flex-start;
    }
    .compare-drawer-thumbnail-column {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        margin: 0 30px 0 0;
        position: relative;
        height: 80px;
        width: 80px;
    }
    .compare-drawer-thumbnail-remove-button {
        background-color: #ff4d4d;
        padding: 0 3px;
        top: -8px;
        right: -8px;
        z-index: 1;
        position: absolute;
        border: none;
        border-radius: 50%;
        vertical-align: middle;
        cursor: pointer;
        font: 400 13.3333px Arial;
    }
    .compare-drawer-thumbnail-remove-button:focus,
    .compare-drawer-thumbnail-remove-button:hover,
    details > summary {
        outline: 0;
    }
    .thumbnail-remove-icon {
        background-image: url(data:image/svg+xml;base64,IAogICAgPHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIGZpbGw9IiNGRkZGRkYiIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHZpZXdCb3g9IjAgMCAyNCAyNCI+CiAgICAgIDxwYXRoIGZpbGw9Im5vbmUiIGQ9Ik0wIDBoMjR2MjRIMFYweiIvPgogICAgICA8cGF0aCBkPSJNMTkgNi40MUwxNy41OSA1IDEyIDEwLjU5IDYuNDEgNSA1IDYuNDEgMTAuNTkgMTIgNSAxNy41OSA2LjQxIDE5IDEyIDEzLjQxIDE3LjU5IDE5IDE5IDE3LjU5IDEzLjQxIDEyIDE5IDYuNDF6Ii8+CiAgICA8L3N2Zz4KICA=);
        background-repeat: no-repeat;
        height: 9px;
        width: 9px;
        display: inline-block;
        position: relative;
        top: 0;
    }
    .compare-drawer-logo-wrapper {
        background: #ffffff;
        border: 1px solid var(--border-color);
        height: 80px;
        width: 80px;
        box-sizing: border-box;
        overflow: hidden;
        border-radius: 6px;
        display: inline-flex;
        margin: -1px 0 0 -1px;
        -webkit-box-align: center;
        align-items: center;
        vertical-align: bottom;
    }
    .compare-drawer-logo-image {
        width: 100%;
        height: auto;
    }
    .compare-drawer-action-row {
        display: flex;
        flex-flow: row wrap;
        -webkit-box-align: center;
        align-items: center;
        text-align: left;
    }
    .compare-button-wrapper,
    .remove-all-wrapper {
        width: auto;
    }
    .compare-drawer-compare-button {
        display: inline-block;
        font-size: 14px;
        font-weight: 600;
        border-radius: 4px;
        background-color: var(--orange);
        border: 1px solid transparent;
        color: #fff;
        padding: 12px 16px;
        margin-left: 30px;
        cursor: pointer;
        text-decoration: none;
        line-height: normal;
        width: 111px;
    }
    .compare-drawer-compare-button:focus,
    .compare-drawer-compare-button:hover {
        background-color: var(--orange-hover);
        border-color: transparent;
        color: #fff;
        text-decoration: none;
        outline: 0;
    }
    .compare-button-text {
        display: flex;
        -webkit-box-align: center;
        align-items: center;
        -webkit-box-pack: center;
        justify-content: center;
    }
    .compare-drawer-remove-button {
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        line-height: normal;
        color: var(--primary);
    }
    .compare-drawer-remove-button:focus,
    .compare-drawer-remove-button:hover {
        color: var(--hover-color);
        outline: 0;
    }
    .firm-wrapper-item {
        width: 100%;
    }
    .show.firm-list-tabs-wrapper.service-firm-tabs {
        margin-top: 20px;
    }
    .service-firm-tabs .key-details .list-tab-container {
        gap: 25px;
    }
    .services-list-wrap {
        width: calc(100% - 530px);
        gap: 15px;
        display: flex;
        flex-direction: column;
    }
    .industry-list-wrap {
        width: 240px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .industry-list-wrap ul li .title {
        padding: 7px 0 7px 26px;
        color: var(--gray);
    }
    .industry-list-wrap ul li .title::before {
        top: 8px;
    }
    .client-focus-wrap {
        width: 240px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .firm-services-wrap {
        width: 250px;
        position: relative;
    }
    .service-active-btn,
    .company-services ul li button {
        color: var(--secondary);
        font-size: 15px;
        font-weight: 600;
        width: 100%;
        cursor: pointer;
        text-align: left;
        padding-left: 10px;
        height: 45px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='11' fill='none'%3E%3Cpath d='M1.928 3.023l-.952.952 4 4 4-4-.952-.952-3.048 3.048-3.048-3.048z' fill='%233a7af3'%3E%3C/path%3E%3C/svg%3E")
        no-repeat calc(100% - 10px) 50%;
        border-radius: 6px;
        border: 1px solid var(--primary);
    }
    .company-services {
        overflow-y: auto;
        overscroll-behavior: contain;
        max-height: 344px;
        width: 325px;
        position: absolute;
        box-shadow: var(--box-shadow);
        border: 1px solid var(--border-color);
        z-index: 1;
        top: 44px;
        border-radius: 6px;
        background: var(--white);
        display: none;
        visibility: hidden;
    }
    .firm-services-wrap.open .company-services {
        display: flex;
        visibility: visible;
    }

    .company-services::-webkit-scrollbar-track {
        background: #fff;
    }
    .company-services::-webkit-scrollbar-thumb {
        background-color: var(--primary);
        border-radius: 0;
        outline: 1px solid transparent;
        border: 0;
    }
    .company-services::-webkit-scrollbar {
        background-color: transparent;
        border-radius: 0;
        border: 0;
        width: 3px;
    }
    .company-services ul {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    .company-services ul li {
        width: 100%;
        height: 46px;
        border-bottom: 1px solid var(--light-border-color);
    }

    .company-services ul li button {
        border: none;
        font-size: 16px;
        background: url("data:image/svg+xml,%0A%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='11' fill='none'%3E%3Cpath d='M2.523 8.572l.952.952 4-4-4-4-.952.952 3.048 3.048-3.048 3.048z' fill='%233a7af3'/%3E%3C/svg%3E")
        no-repeat calc(100% - 10px) 50%;
        border-radius: 0;
    }
    .company-services ul li button.active,
    .company-services li button:hover {
        background-color: var(--background);
    }
    .focus-list-wrap {
        width: 100%;
        display: none;
        gap: 10px;
        flex-wrap: wrap;
        visibility: hidden;
    }
    .focus-list-wrap.active {
        visibility: visible;
        display: flex;
    }
    .focus-list-wrap li {
        padding: 0 15px;
        background: var(--background);
        border-radius: var(--border-radius);
        font-size: 14px;
        width: fit-content;
        min-height: 25px;
        display: flex;
        align-items: center;
    }
    .item-wrap .firm-focus-chart,
    .item-wrap .firm-focus-item {
        height: 3px;
    }
    .client-focus-details {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .item-wrap {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .user-say .list-tab-container {
        gap: 30px;
    }
    .user-say .what-user-say-container {
        width: calc(55% - 15px);
    }
    .review-strength-container {
        display: flex;
        flex-direction: column;
        gap: 15px;
        width: calc(45% - 15px);
    }
    .arrow-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        color: var(--gray);
    }
    .arrow-list li {
        position: relative;
        padding-left: 17px;
        list-style: none !important;
    }
    .arrow-list li::before {
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='7' height='11' fill='none'%3E%3Cpath d='M0 10.801l7-5-7-5 2.555 5-2.555 5z' fill='%233a7af3'/%3E%3C/svg%3E")
        0 1px no-repeat;
        height: 11px;
        width: 7px;
        position: absolute;
        left: 0;
        content: "";
        top: 4px;
    }
    .project-analytics .list-tab-container {
        gap: 40px;
    }
    .project-analytics-wrap {
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex-grow: 1;
        flex-basis: 0;
        width: calc(33.33% - 20px);
    }

    .user-summary {
        color: var(--gray);
    }
    .project-item-wrap {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .project-item-wrap .item-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
        color: var(--gray);
    }
    .project-item-wrap .item-list .focus-percentage {
        font-weight: normal;
    }
    .analytics-note {
        color: var(--gray);
        font-style: italic;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='none'%3E%3Cpath d='M.5 7a6.5 6.5 0 1 1 13 0 6.5 6.5 0 1 1-13 0z' stroke='%237f8ba5'%3E%3C/path%3E%3Cpath d='M7 3.5c.483 0 .875.392.875.875S7.483 5.25 7 5.25s-.875-.391-.875-.875S6.516 3.5 7 3.5zm1.094 7H7 5.906c-.361 0-.656-.293-.656-.656s.294-.656.656-.656h.438v-1.75h-.219c-.362 0-.656-.294-.656-.656a.66.66 0 0 1 .656-.656H7c.362 0 .656.294.656.656v2.406h.438c.362 0 .656.294.656.656s-.293.656-.656.656z' fill='%237f8ba5'%3E%3C/path%3E%3C/svg%3E")
        no-repeat 2px 4px;
        width: fit-content;
        margin-left: auto;
        padding-right: 0;
        padding-left: 20px;
    }
    .portfolios .list-tab-container {
        flex-direction: column;
        gap: 30px;
    }
    .key-client-wrap ul {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        color: var(--gray);
        font-size: 14px;
        padding-top: 15px;
        font-weight: bold;
    }
    .key-client-wrap ul li {
        width: fit-content;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 15px;
        border-radius: var(--border-radius);
        background: var(--background);
    }

    .portfolio-item-overlay a {
        color: var(--white);
        text-decoration: none;
        display: flex;
        height: 100%;
        width: 100%;
        align-items: center;
        justify-content: center;
    }
    .portfolio-project-link {
        display: flex;
        height: 36px;
        gap: 20px;
    }
    .portfolio-project-link a {
        display: flex;
        height: 36px;
        justify-content: center;
        align-items: center;
        font-size: 12px;
        font-weight: 600;
        color: var(--gray);
        background: var(--background);
        border-radius: var(--border-radius);
        padding: 0 15px;
        gap: 10px;
    }
    .portfolio-project-link a:before {
        content: "";
    }
    .portfolio-cards-wrap {
        position: relative;
    }
    .portfolio-cards-wrap .show-full-profile {
        font-size: 12px;
        position: absolute;
        right: 5px;
        top: 3px;
    }
    .portfolio-project-link a:hover {
        background: #e0e9f2;
    }
    .portfolio-cards {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        padding: 15px 0 0 0;
    }
    .portfolio-item {
        width: 176px;
    }
    .portfolio-item-wrapper {
        width: 100%;
        position: relative;
        border: 1px solid var(--border-color);
        display: flex;
        height: 118px;
    }
    .portfolio-item-overlay {
        cursor: pointer;
        height: 100%;
        opacity: 0;
        position: absolute;
        transition: all 0.3s ease;
        width: 100%;
        z-index: 4;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        color: var(--white);
        font-size: 16px;
        font-weight: 600;
        text-decoration: underline;
    }
    .portfolio-item-wrapper:hover .portfolio-item-overlay {
        opacity: 1;
    }
    .portfolio-item-wrapper img {
        object-fit: cover;
        width: 100%;
    }
    .no-focus-data {
        height: inherit;
        display: none;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        max-width: 400px;
        text-align: center;
        gap: 20px;
        margin: auto;
        color: var(--gray);
    }
    .no-focus-data.active {
        display: flex;
    }
    .no-focus-data p {
        background: var(--background);
        padding: 20px;
        font-size: 14px;
        border-radius: var(--border-radius);
    }
    .industry-list-wrap .no-focus-data,
    .client-focus-wrap .no-focus-data {
        display: flex;
        visibility: visible;
    }
    .empty-industry-clients {
        display: flex;
        width: 50%;
    }
    .no-review-wrap {
        padding-bottom: 25px;
    }

    @media (max-width: 1024px) {
        .filter-overlay,
        .filter-section {
            position: fixed;
            top: 0;
            bottom: 0;
            right: 0;
        }
        .firm-information-wrapper,
        .firm-rating,
        .firm-short-description,
        .tagline,
        .review-summary-container blockquote,
        body {
            font-size: 14px;
        }
        .directory table > thead > tr > th,
        .filter-header {
            font-size: 16px;
        }
        .breadcrumb ul li {
            width: auto;
        }
        .close-filter,
        .filter-selection-results-clear,
        .page-intro-image,
        .reviewer-image {
            display: none;
        }
        .show-filter.hide {
            display: flex !important;
        }
        .filter-overlay {
            left: 0;
            z-index: 15;
            background-color: rgba(0, 0, 0, 0.1);
        }
        .filter-section {
            width: 375px;
            z-index: 1001;
            display: none;
            background-color: #fff;
            overflow: hidden;
            margin-top: 0;
        }
        .filter-inputs {
            flex-direction: column;
            height: 100%;
            justify-content: flex-start;
        }
        .filter-input-elements {
            width: 100%;
            flex-direction: column;
            overflow-y: auto;
        }
        .filter-header {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 59px;
            border-bottom: 1px solid var(--border-color);
            line-height: normal;
            position: relative;
            padding: 0 20px;
        }
        .filter-header a {
            position: absolute;
            left: 20px;
            font-size: 12px;
        }
        .back-filter {
            position: absolute;
            right: 20px;
            cursor: pointer;
            height: 20px;
            width: 20px;
        }
        .back-filter::after {
            border: 2px solid var(--primary);
            height: 7px;
            width: 7px;
            border-left: 0;
            border-bottom: 0;
            content: "";
            -ms-transform: rotate(45deg);
            -webkit-transform: rotate(45deg);
            transform: rotate(45deg);
            position: absolute;
            right: 10px;
            top: 6px;
        }
        .back-filter::before {
            border: 2px solid var(--primary);
            height: 7px;
            width: 7px;
            border-left: 0;
            border-bottom: 0;
            content: "";
            -ms-transform: rotate(135deg);
            -webkit-transform: rotate(-135deg);
            transform: rotate(-135deg);
            top: 6px;
            right: 0;
            position: absolute;
        }
        .filter-section .filter-input {
            padding: 12px 20px;
            border-bottom: 1px solid var(--border-color);
        }
        .filter-section .filter-selection {
            width: 100% !important;
            border: none;
            font-size: 14px !important;
            padding: 0;
        }
        .filter-section .filter-input button.filter-selection.selected,
        .filter-section .filter-input.open button.filter-selection {
            border: none;
        }
        .filter-section .filter-input ul {
            position: static;
            border: none;
            box-shadow: none;
            padding: 5px 0 15px;
            width: 100% !important;
        }
        .filter-input input.cate-filter,
        .filter-input input.industry-filter,
        .filter-input input.location-filter {
            width: calc(100% - 10px);
        }
        .filter-input-ul li:first-child::before {
            right: 15px;
        }
        .filter-selected {
            display: flex;
            margin-left: auto;
            font-size: 10px;
            color: var(--gray);
            margin-right: 10px;
        }
        .apply-filter-action,
        .location-results {
            width: 100%;
        }
        .filter-input-action {
            margin-top: auto;
            padding: 20px;
        }
        .cta-information,
        .firm-wrapper {
            margin-bottom: 20px;
        }
        .list-header {
            padding: 20px 0;
        }
        .firm-wrapper h3,
        .firm-wrapper h3.name-center {
            min-height: 55px;
            margin-bottom: 15px;
            align-items: center;
        }
        .firm-wrapper h3.name-center {
            margin-bottom: 5px;
        }
        .cta-wrapper h4,
        .provider-helper h4,
        h3 {
            font-size: 20px;
        }
        .firm-logo {
            margin-right: 15px;
        }
        .list-blue-link {
            width: 140px;
            padding: initial;
        }
        .visit-profile.transBG-link {
            width: 120px;
            padding: initial;
        }
        .firm-header-wrapper {
            width: calc(100% - 300px);
            padding-bottom: 10px;
        }
        .firm-focus-area {
            order: 0;
            width: 100%;
        }
        .firm-services {
            order: 1;
            width: 100%;
        }
        .firm-information {
            flex-direction: column;
            gap: 15px;
        }
        .cta-wrapper.firm-wrapper {
            flex-direction: column;
            align-items: normal;
            padding: 20px 30px 25px;
            gap: 10px;
        }
        .no-directory-list h3 {
            margin: 0;
        }
        .cta-wrapper {
            background: url(https://assets.goodfirms.co/images/list-banner-right-tablet.svg)
            115% -20px no-repeat;
        }
        .provider-helper {
            background: var(--background)
            url(https://assets.goodfirms.co/images/bottom-banner-tablet.svg) no-repeat
            131% 0;
        }
        .related-service {
            width: 100%;
            background-position: 0 5px;
        }
        .faqs-wrapper h2,
        .related-services-wrapper h2 {
            padding-bottom: 20px;
        }
        .related-services-list .related-service:last-child {
            padding-bottom: 0;
        }
        .buyers-guide h3 {
            font-size: 15px;
            font-weight: 600;
        }
        .faq-questions-title {
            font-size: 18px;
        }
        .faq-chevron {
            margin-top: 5px;
        }
        .faq-expandable-details[open] .faq-chevron {
            margin-top: 8px;
        }
        .faq-questions-header {
            padding: 20px 15px 20px 0;
        }
        .buyers-guide-answer ul li::before,
        .faq-questions-description ul li::before {
            top: 4px;
        }
        .buyers-guide-answer blockquote p {
            font-size: 13px;
            line-height: 26px;
        }
        #software-providers .software-firm-service-wrapper {
            flex-wrap: wrap;
            gap: 0;
            padding: 0;
        }
        .software-firm-service {
            width: 33.33% !important;
        }
        .firm-trial {
            width: 25% !important;
        }
        .addToCompareContainer,
        .list-show-more {
            width: 50% !important;
            height: 38px;
            margin-top: 20px !important;
            border-top: 1px solid var(--border-color);
        }
        .firm-list-tabs-wrapper {
            margin-top: 0 !important;
            padding-bottom: 20px;
        }
        .show.firm-list-tabs-wrapper.service-firm-tabs {
            margin-top: 20px !important;
            padding-bottom: 0;
        }
        .firm-entry-level-pricing {
            padding-left: 20px;
        }
        .firm-category-focus {
            padding-right: 20px;
        }
        #software-providers .firm-wrapper {
            padding-bottom: 0;
        }
        .addToCompareContainer {
            background: var(--background);
            border-right: 1px solid var(--border-color);
            border-radius: 0 0 0 4px;
        }
        .list-show-more {
            border-radius: 0 0 4px 0;
        }
        .addToCompareContainer label {
            justify-content: center;
            font-weight: bold;
        }

        .addToCompareContainer:hover {
            background: #d8eafd;
        }
        .core-feature-list li {
            width: 50%;
        }
        .licensing-support-wrapper {
            flex-wrap: wrap;
        }
        .licensing-support-container {
            width: calc(50% - 15px);
        }
        .review-insights .list-tab-container {
            flex-wrap: wrap;
        }
        .review-summary-container,
        .what-user-say-container {
            width: 100%;
        }
        .pricing-page-trial-wrapper {
            flex-wrap: wrap;
        }
        .list-arrow::before {
            top: 3px;
        }
        q.blockquote-review-highlight {
            font-size: 14px;
        }
        .service-firm-tabs .key-details .list-tab-container {
            gap: 20px;
        }
        .industry-list-wrap {
            width: calc(33.17% - 15px);
            flex: 0 0 auto;
        }
        .services-list-wrap {
            width: calc(41.37% - 10px);
            flex: 0 0 auto;
        }
        .client-focus-wrap {
            width: calc(25.46% - 15px);
            flex: 0 0 auto;
        }
        .project-analytics .list-tab-container {
            gap: 20px;
        }
        .no-review-wrap {
            padding-bottom: 0;
        }
    }

    @media (max-width: 850px) {
        .provider-helper {
            background: var(--background)
            url('data:image/svg+xml;charset=utf-8,<svg xmlns="http://www.w3.org/2000/svg" width="168" height="109"><path d="M91 109V78l-40.556 31H91z" fill="%23ffb7a0"/><path d="M133.557 109L93 78v31h40.557zm34.442 0v-8.509L156.649 109h11.35z" fill="%239cbcf9"/><path d="M49.104 109L92 76.013 40.782 36l-.713 73h9.035z" fill="%237f8ba4"/><path d="M144 109V36L93 75.898 136.174 109H144zm9.979 0l14.02-10.542V52.88L146 36v73h7.979z" fill="%23ffb7a0"/><path d="M0 60.499L29 83V38zM120 2l18 14V0h-15.453z" fill="%237f8ba4"/><path d="M167.999 42.926V.001l-.05-.001L140 21.416l27.999 21.51z" fill="%23ffb7a0"/></svg>')
            no-repeat 100% 100%;
        }
    }

    @media (max-width: 767px) {
        .breadcrumb {
            padding-top: 15px;
            padding-bottom: 0;
        }
        h1 {
            margin-bottom: 10px;
            line-height: normal;
        }
        .filter-section {
            width: 100%;
            /*content-visibility: auto;*/
            /*contain-intrinsic-size: auto 60px;*/
        }
        .firm-wrapper h3 {
            width: calc(100% - 67px);
        }
        h2,
        h3 {
            font-size: 18px;
        }
        .m-head-content-more .read-more-intro {
            display: flex;
            padding-top: 5px;
        }
        .m-head-content-more .read-less-intro {
            display: flex;
        }

        .firm-content,
        .page-header-meta,
        .read-less-intro,
        .read-more-intro {
            padding-bottom: 15px;
        }
        .m-head-content-more .introduction-text {
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            display: -webkit-box;
            overflow: hidden;
            content-visibility: auto;
            contain-intrinsic-size: auto 70px;
        }
        .introduction-text p {
            margin-bottom: 5px;
        }
        .firm-short-description,
        .last_update,
        .related-service a,
        .tagline {
            font-size: 14px;
        }
        .list-header {
            padding: 15px 0;
        }
        .firm-wrapper {
            padding: 15px 0;
        }
        .firm-logo {
            width: 47px;
            height: 47px;
        }
        .firm-logo img {
            max-height: 45px;
            max-width: 45px;
        }
        .firm-header-wrapper {
            width: 100%;
        }
        .firm-wrapper h3,
        .firm-wrapper h3.name-center {
            min-height: 47px;
        }
        .firm-focus-area {
            flex-wrap: wrap;
            gap: 15px;
            max-width: max-content;
        }
        .firm-focus-area-wrapper {
            width: 300px;
            gap: 8px;
        }
        .review-highlight-text {
            width: 100%;
        }
        .firm-less-button,
        .firm-less-more-button {
            display: block;
            background: none;
            position: relative;
            bottom: 0;
            margin: 0 auto;
            height: auto;
        }
        .firm-less-button:hover,
        .firm-less-more-button:hover {
            background: none;
        }
        .firm-urls {
            position: relative;
            top: 0;
            right: 0;
            gap: 15px;
            width: 100%;
            margin-top: 10px;
        }
        .list-blue-link,
        .visit-profile.transBG-link {
            font-size: 14px;
            width: 50%;
        }
        .verified-tag {
            width: 17px;
            color: transparent;
        }
        .no-directory-list h3 {
            height: auto;
        }
        .no-directory-list {
            padding: 40px 0;
        }
        .cta-wrapper h4,
        .provider-helper h4 {
            font-size: 16px;
            line-height: inherit;
        }
        .cta-wrapper.firm-wrapper,
        .provider-helper {
            padding: 20px 25px 25px;
        }
        .cta-information p,
        .provider-helper p {
            line-height: inherit;
        }
        .cta-wrapper.firm-wrapper {
            background: 0 0;
        }
        .buyers-guide-wrapper h2,
        .faqs-wrapper h2,
        .related-services-wrapper h2 {
            font-size: 20px;
        }
        .faq-questions-title {
            font-size: 15px;
            font-weight: 600;
        }
        .faq-chevron {
            margin-top: 2px;
        }
        .faq-expandable-details[open] .faq-chevron {
            margin-top: 4px;
        }
        .faq-questions-header {
            padding: 15px 15px 15px 0;
        }
        .firm-directory-list li:nth-child(n + 2) {
            /*content-visibility: auto;*/
            /*contain-intrinsic-size: auto 630px;*/
        }
        .firm-information-wrapper {
            margin-bottom: 10px;
        }
        .firm-entry-level-pricing {
            width: 55% !important;
        }
        .firm-trial {
            width: 45% !important;
        }
        .firm-category-focus {
            width: 100% !important;
            padding: 0 15px;
            margin-top: 20px;
        }
        /*#software-providers .firm-header-wrapper,#software-providers .firm-content,#software-providers .latest-review-highlight{padding-left:15px;padding-right:15px}*/
        .firm-header-wrapper,
        .firm-content,
        .latest-review-highlight {
            padding-left: 15px;
            padding-right: 15px;
        }
        .firm-entry-level-pricing {
            padding-left: 15px;
        }
        ul.firm-list-tabs {
            display: none;
        }
        .m-list-tab-head,
        .list-tab-content summary {
            display: flex;
            height: 50px;
            border-bottom: 1px solid var(--border-color);
            width: 100%;
            align-items: center;
            font-size: 15px;
            color: var(--gray);
            padding-left: 15px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='17' fill='none'%3E%3Cpath fill='%23FF7042' d='M3.124 4.677 1.602 6.199l6.4 6.4 6.4-6.4-1.523-1.522-4.877 4.877-4.878-4.877Z'/%3E%3C/svg%3E")
            no-repeat calc(100% - 15px) 50%;
            cursor: pointer;
        }
        .m-list-tab-head.active,
        .list-tab-content details[open] summary {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='17' fill='none'%3E%3Cpath fill='%23FF7042' d='m12.876 12.322 1.522-1.522-6.4-6.4-6.4 6.4 1.523 1.522 4.877-4.877 4.878 4.877Z'/%3E%3C/svg%3E");
        }
        .list-tab-content {
            display: flex;
            padding: 0;
            flex-direction: column;
        }
        .software-firm .list-tab-content .list-tab-container,
        .service-firm-tabs .list-tab-content .list-tab-container,
        .analytics-note {
            display: none;
        }
        .list-tab-content.m-active {
            display: flex;
            border-bottom: 1px solid var(--border-color);
        }
        .list-tab-content.m-active .list-tab-container {
            display: flex;
            padding: 15px;
        }
        .list-tab-content.m-active .analytics-note {
            display: flex;
        }
        .core-feature-list li,
        .licensing-support-container,
        .pricing-entity,
        .plan-package-name {
            width: 100%;
        }
        .plan-package-legend {
            flex-wrap: wrap;
        }
        .plan-package-price {
            font-size: 14px;
        }
        .pricing-top-wrapper {
            flex-wrap: wrap;
            gap: 20px;
        }
        .plan-package-area-legends {
            width: calc(50% - 7.5px);
        }
        .firm-urls {
            margin: 15px 15px 0;
            width: calc(100% - 30px);
        }
        #software-providers .firm-wrapper {
            padding: 15px 0;
        }
        .list-show-more,
        .addToCompareContainer {
            border-radius: 0;
            border-bottom: 1px solid var(--border-color);
        }
        .show.firm-list-tabs-wrapper {
            border-top: 0;
            padding-bottom: 0;
        }
        .show.firm-list-tabs-wrapper.service-firm-tabs {
            border-top: 1px solid var(--border-color);
        }
        .service-firm-tabs .list-tab-container {
            flex-direction: column;
        }
        .analytics-note {
            margin-left: 15px;
            padding-bottom: 15px;
        }
        .firm-services-wrap,
        .company-services {
            width: 100%;
        }
        .services-list-wrap,
        .industry-list-wrap,
        .client-focus-wrap,
        .user-say .what-user-say-container,
        .user-say .review-strength-container,
        .project-analytics-wrap {
            width: 100%;
        }
        .empty-industry-clients {
            width: 100%;
        }
        .no-focus-data p {
            padding: 15px;
        }
    }

    @media (max-width: 580px) {
        .compare-drawer.hide-compare-drawer,
        .compare-drawer.show-compare-drawer {
            height: auto;
        }
        .compare-bottom-tray-container {
            flex-direction: column;
            gap: 20px;
        }
        .compare-drawer-action-row {
            flex-direction: column;
            width: 100%;
        }
        .compare-drawer-compare-button {
            margin: 0 0 20px 0;
            width: 100%;
        }
        .compare-button-wrapper {
            width: 100%;
        }
        .remove-all-wrapper {
            order: 2;
        }
        .compare-drawer-thumbnail-row {
            margin: 0;
            gap: 20px;
        }
        .compare-drawer-thumbnail-column {
            margin-right: 0;
        }
        .plan-package-area-legends {
            width: 100%;
        }
        .analytics-note {
            margin-right: 15px;
        }
    }

    @media (max-width: 480px) {
        .firm-focus-area-wrapper {
            width: 100%;
        }
        .filter-head-sort-by .filter-selection {
            width: 130px;
        }
        .cta-information p,
        .provider-helper p {
            font-size: 12px;
        }
        .cta-wrapper h4 {
            margin-bottom: 10px;
        }
        .cta-wrapper.firm-wrapper {
            gap: 0;
        }
        .firm-rating {
            gap: 8px;
        }
        .verified-tag {
            padding-left: 17px;
            font-size: 0;
            height: 17px;
        }
        .rating-number {
            font-size: 16px;
        }
    }

    @media (max-width: 374px) {
        .rating-number {
            font-size: 14px;
        }
    }
</style>
