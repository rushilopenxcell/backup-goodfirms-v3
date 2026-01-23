<?php
$totalCount = (!empty($companiesList) && isset($companiesList['total'])) ? $companiesList['total'] : 0;
$limitNo = (!empty($companiesList) && isset($companiesList['per_page'])) ? $companiesList['per_page'] : 0;
$limit = ($limitNo !== 0) ? $limitNo : 1;
$totalPages = ceil($totalCount / $limit);
$targetPage = '';
$currentUrl = url()->current();
$fullUrl = url()->full();
$queryString = request()->query();

if (!empty($queryString) && sizeof($queryString) > 0) {

    // If query string contains only page as query parameter
    if (str_contains($fullUrl, 'page=') && sizeof($queryString) === 1) {

        $site = preg_replace('{/$}', '', $currentUrl); //remove trailing slash
        $targetPage = $site . "?";
    } else { //If url consists of other parameters
        //$link = preg_replace('~page=[^&]*~', '$1', $fullUrl);
        $link = preg_replace('~&page=[^&]*|page=[^&]*&~', '', $fullUrl);
        //$link = preg_replace('~[&]?page=[^&]*[&]?~', '$1', $fullUrl); //Matches pages parameter with preceding or trailing & and removes it from the-+ url

        $currentUrl = $link;
        $targetPage = $link . "&";
    }
} else {

    $site = preg_replace('{/$}', '', $currentUrl);
    $targetPage = $site . "?";
}
?>

@section('serviceListingPagination')
    @if($totalPages > 1)
        <div class="pagination-wrapper">
            <ul class="pagination">
                @if ($pageNo > 1)
                    <li class="first-page">
                        <a title="First Page" href="{{ $currentUrl }}" rel="first">
                            <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path
                                    d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                                    fill="#00174A" fill-rule="nonzero"></path>
                            </svg>
                        </a>
                    </li>
                    <li class="previous-page">
                        <a title="Previous Page"
                           href="{{ ( ( $pageNo - 1 ) === 0 || ( $pageNo - 1 ) === 1 ) ? $currentUrl : $targetPage . 'page=' . $pageNo - 1 }}"
                           rel="prev">
                            <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <polygon fill="#00174A" fill-rule="nonzero"
                                         transform="translate(2.838350, 4.586000) scale(-1, 1) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                         points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"></polygon>
                            </svg>
                        </a>
                    </li>
                @else
                    <li class="first-page disable">
                        <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path
                                d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                                fill="#00174A" fill-rule="nonzero"></path>
                        </svg>
                    </li>
                    <li class="previous-page disable">
                        <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <polygon fill="#00174A" fill-rule="nonzero"
                                     transform="translate(2.838350, 4.586000) scale(-1, 1) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                     points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"></polygon>
                        </svg>
                    </li>
                @endif

                @if($pageNo > 3)
                    <li class="dots">...</li>
                @endif

                @if( $pageNo - 2 > 0)
                    <li>
                        <a href="{{ ( ( $pageNo - 2 ) === 0 || ( $pageNo - 2 ) === 1 ) ? $currentUrl : $targetPage . 'page=' . $pageNo - 2 }}">{{ $pageNo - 2 }}</a>
                    </li>
                @endif

                @if( $pageNo - 1 > 0)
                    <li>
                        <a href="{{ ( ( $pageNo - 1 ) === 0 || ( $pageNo - 1 ) === 1 ) ? $currentUrl : $targetPage . 'page=' . $pageNo - 1 }}">{{ $pageNo - 1 }}</a>
                    </li>
                @endif

                <li class="active"><span>{{ $pageNo }}</span></li>

                @if($pageNo + 1 < $totalPages + 1)
                    <li>
                        <a href="{{ $targetPage . 'page=' . $pageNo + 1 }}">{{ $pageNo + 1 }}</a>
                    </li>
                @endif

                @if($pageNo + 2 < $totalPages + 1)
                    <li>
                        <a href="{{ $targetPage . 'page=' . $pageNo + 2 }}">{{ $pageNo + 2 }}</a>
                    </li>
                @endif

                @if($pageNo < $totalPages - 2)
                    <li>...</li>
                @endif

                @if($pageNo < $totalPages)
                    <li class="next-page">
                        <a title="Next Page" href="{{ $targetPage . 'page=' . $pageNo + 1 }}" rel="next">
                            <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <polygon fill="#00174A" fill-rule="nonzero"
                                         transform="translate(2.838350, 4.586000) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                         points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"/>
                            </svg>
                        </a>
                    </li>
                    <li class="last-page">
                        <a title="Last Page" href="{{ $targetPage . 'page=' . $totalPages }}" rel="last">
                            <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <path
                                    d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                                    fill="#00174A" fill-rule="nonzero"
                                    transform="translate(5.338350, 4.586000) scale(-1, 1) translate(-5.338350, -4.586000) "/>
                            </svg>
                        </a>
                    </li>
                @else
                    <li class="next-page disable">
                        <svg width="6px" height="10px" viewBox="0 0 6 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <polygon fill="#00174A" fill-rule="nonzero"
                                     transform="translate(2.838350, 4.586000) rotate(-90.000000) translate(-2.838350, -4.586000) "
                                     points="-0.65665 1.74765 -1.74765 2.83855 2.83835 7.42435 7.42435 2.83855 6.33335 1.74765 2.83835 5.24255"/>
                        </svg>
                    </li>
                    <li class="last-page disable">
                        <svg width="11px" height="10px" viewBox="0 0 11 10" version="1.1"
                             xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                            <path
                                d="M9.5858,5.32907052e-15 L10.6767,1.091 L7.1818,4.586 L10.6767,8.081 L9.5858,9.172 L5,4.586 L9.5858,5.32907052e-15 Z M4.5858,5.32907052e-15 L5.6767,1.091 L2.1818,4.586 L5.6767,8.081 L4.5858,9.172 L2.66453526e-15,4.586 L4.5858,5.32907052e-15 Z"
                                fill="#00174A" fill-rule="nonzero"
                                transform="translate(5.338350, 4.586000) scale(-1, 1) translate(-5.338350, -4.586000) "/>
                        </svg>
                    </li>
                @endif
            </ul>
        </div>
    @endif
@endsection
