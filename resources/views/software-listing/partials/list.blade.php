@php
    /**
    * @var \App\Models\SoftwareCategory $softwareCategory
    * @var \App\Models\Software[] $softwares
    */

    $sortBy = array('relevance' => 'Sponsored', 'reviews' => 'Most Reviews', 'rate' => 'Highest Rated');
    $indexNo = ($softwares->currentPage() * $softwares->perPage()) - $softwares->perPage() + 1;
@endphp

@include('software-listing.partials.filter')
@include('software-listing.partials.part.list.header')
@section('softwareList')
    <section id="firms" class="firms-wrapper" itemprop="mainEntity" itemscope itemtype="https://schema.org/ItemList">
        <div class="container">


            <div class="firm-container">
                @yield('softwareFilter')
                <div class="directory-list">
                    @yield('softwareListHeader')
                    @if(isset($softwares) && !$softwares->isEmpty())
                        <meta content="<?= $softwares->total() ?>" itemprop="numberOfItems" />
                        <h2>{{ $softwareCategory->h2 }}</h2>
                        <ul class="firm-directory-list">
                            @foreach($softwares as $software)
                                @include('software-listing.partials.part.list.software-detail', ['software' => $software])
                                @php($indexNo++)
                            @endforeach
                        </ul>
                        {{ $softwares->withQueryString()->links('software-listing.partials.pagination', ['onEachSide' => 2]) }}
                    @else
                        @include('software-listing.partials.part.list.empty')
                        @yield('softwareEmptyList')
                    @endif
                </div>

            </div>
            @include('software-listing.partials.why-trust-goodfirms')
            @yield('whyTrust')
        </div>
    </section>
@endsection
