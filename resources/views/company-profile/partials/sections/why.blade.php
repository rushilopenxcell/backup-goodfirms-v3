@section('profile-sections-why')
    <section id="why" class="profile-why-section">
        <div class="container">
            <div class="profile-why-section-wrap border-lite-radius flex-column gap-30 box-padding">
                <h2 class="profile-why-title box-main-title accordion-title">Why {{ $company->company_name }}?</h2>
                <div class="profile-interview-wrap">
                    <ul>
                        @if($company->choice_reason_1)
                            <li>{{$company->choice_reason_1}}</li>
                        @endif
                        @if($company->choice_reason_2)
                            <li>{{$company->choice_reason_2}}</li>
                        @endif
                        @if($company->choice_reason_3)
                            <li>{{$company->choice_reason_3}}</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
