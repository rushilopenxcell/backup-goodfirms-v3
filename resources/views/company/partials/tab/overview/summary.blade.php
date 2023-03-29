@section('companyOverviewSummary')
    <div class="profile-overview-section mini-content">
        @if(isset( $keyClients ) && !empty( $keyClients ))
            <div class="profile-summary" itemprop="description">{!! $company->company_summary !!}</div>
        @else
            <div class="profile-summary" itemprop="description">{!! $company->company_summary !!}</div>
            @if( isset( $company->key_clients ) && !empty( $company->key_clients ) )
                <div class="profile-key-client-wrapper hide">
                    <h4 class="sub-option-title">Key Clients</h4>
                    <div class="profile-key-client">{!!  $company->key_clients !!}</div>
                </div>
            @endif
        @endif

        @if(isset($certificates) && $certificates->isNotEmpty())
            <div class="certifications-wrapper hide">
                <h4 class="sub-option-title">Certifications</h4>
                <div class="certifications-section">
                    @foreach( $certificates as $certificate )
                        <div class="entity-certificate">
                            <img alt="{{ $certificate->name }}"
                                 class="entity-certificate-img lazy"
                                 data-src="{{ $certificate->image }}">
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @if((strlen(strip_tags( $company->company_summary )) > 480) || (isset($certificates) && !$certificates->isEmpty()) || (empty( $keyClients ) && ( isset( $company->key_clients ) && !empty( $company->key_clients ) )))
        <button type="button" class="read-more-summary">Read more</button>
    @endif
@endsection
