@php
    /**
    * @var \App\Models\SoftwareCategory $softwareCategory
    * @var \App\Models\Software[] $softwares
    */

    $sortBy = array('relevance' => 'Sponsored', 'reviews' => 'Most Reviews', 'rate' => 'Highest Rated');
    $indexNo = ($softwares->currentPage() * $softwares->perPage()) - $softwares->perPage() + 1;
@endphp

@include('software-listing.partials.part.list.header')

@section('softwareList')
    <section id="software-providers" class="firms-wrapper">
        <div class="container">
            @yield('softwareListHeader')
            <div class="directory-list">
                @if(isset($softwares) && !$softwares->isEmpty())
                    <ul class="firm-directory-list">
                        @foreach($softwares as $software)
                            @include('software-listing.partials.part.list.software-detail', ['software' => $software, 'index' => $indexNo])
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
    </section>
@endsection
