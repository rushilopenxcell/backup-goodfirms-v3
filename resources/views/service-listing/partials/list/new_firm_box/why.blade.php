@if($company->choice_reason_1 || $company->choice_reason_2  || $company->choice_reason_3)
<div class="firm-why-choice">
    <h4>Why {{ $company->company_name }}?</h4>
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
@endif
