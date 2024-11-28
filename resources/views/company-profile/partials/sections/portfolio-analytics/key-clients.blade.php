@section('profile-sections-portfolio-analytics-key-client')
    <div class="profile-portfolio-client-wrap flex-column gap-10">
        <h4 class="box-title box-sub-title">Clients: {{ $company->new_key_clients->count() }}</h4>
        <ul class="portfolio-client-list d-flex gap-10">
            @foreach($company->new_key_clients as $keyClient)
                <li class="d-flex flex-center border-radius">{{ $keyClient }}</li>
            @endforeach
        </ul>
    </div>
@endsection
