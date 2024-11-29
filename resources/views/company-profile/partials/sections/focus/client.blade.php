@section('profile-sections-focus-client')
    @if($company->client_focus->isNotEmpty())
        <div class="profile-client-focus-wrap flex-column gap-30 box-padding">
            <h3 class="profile-focus-title box-title">Client Focus</h3>
            <div class="client-focus-area">
                @foreach($company->client_focus as $focus)
                    <div class="client-focus-area-wrapper flex-column">
                        <div class="client-focus-chart">
                            <span class="client-focus-item d-flex" style="width:{{ $focus->percentage }}"></span>
                        </div>
                        <div class="client-focus-item-name">
                            <span>{{ $focus->percentage }}</span> {!! $focus->short_name !!}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection
