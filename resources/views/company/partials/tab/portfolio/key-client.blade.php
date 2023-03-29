@section('companyPortfolioKeyClient')
    <div class="key-client-list-section">
        <h4>Key Clients</h4>
        <ul>
            @foreach($keyClients as $keyClient)
                <li>{{ $keyClient }}</li>
            @endforeach
        </ul>
    </div>
@endsection
