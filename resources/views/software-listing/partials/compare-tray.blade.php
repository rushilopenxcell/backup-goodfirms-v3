@section('compareTray')
    <div class="compare-bottom-tray" data-slug="{{ $softwareCategory->slug }}">
        <div class="compare-drawer hide-compare-drawer">
            <div class="container">
                <div class="compare-drawer-container">
                    <div class="compare-drawer-row">
                        <div class="compare-bottom-tray-container">
                            <div class="compare-drawer-thumbnail-row">
                                <div class="compare-drawer-thumbnail-column">
                                    <button class="compare-drawer-thumbnail-remove-button" aria-label="remove button">
                                        <i class="thumbnail-remove-icon"></i>
                                    </button>
                                    <div class="compare-drawer-logo-wrapper">
                                        <img class="compare-drawer-logo-image" style="height:auto;width:inherit"
                                             alt="compare software image" height="62" width="62"
                                             src="{{ asset_url('assets/img/goodfirms-loader-logo.svg', true, true) }}">
                                    </div>
                                </div>
                                <div class="compare-drawer-thumbnail-column"></div>
                                <div class="compare-drawer-thumbnail-column"></div>
                            </div>
                            <div class="compare-drawer-action-row">
                                <div class="remove-all-wrapper">
                                    <button class="compare-drawer-remove-button">Clear All</button>
                                </div>
                                <div class="compare-button-wrapper">
                                    <a class="compare-drawer-compare-button hide" href="javascript:;" target="_self">
                                        <div class="compare-button-text">Compare</div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
