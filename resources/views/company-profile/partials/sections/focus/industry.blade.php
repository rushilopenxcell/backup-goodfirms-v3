@section('profile-sections-focus-industry')
    @if($company->industry_focus->isNotEmpty())
        <div class="profile-industry-focus-wrap flex-column gap-30 box-padding">
            <h3 class="profile-focus-title box-title">Industry Focus</h3>
            <ul class="industries-chips d-flex gap-10">
                @foreach($company->industry_focus as $industryFocus)
                    <li class="d-flex">{{ $industryFocus->industry->name }} - {{ $industryFocus->percentage }}%</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
