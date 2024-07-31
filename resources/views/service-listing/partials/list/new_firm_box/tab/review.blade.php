<details class="user-say list-tab-content">
    <summary class="m-list-tab-head user-say-tab" data-tab="user-say">What User's Say</summary>
    <div class="list-tab-container">
        @if(!empty($company->tabs['reviews']) && !empty($company->tabs['reviews']['items']))
            <div class="what-user-say-container">
                <div class="heading">What User's Say</div>
                <div class="user-says-wrapper">
                    @foreach($company->tabs['reviews']['items'] as $review)
                        <div class="user-quote-wrapper">
                            <q class="quote">{{ $review['conclusion'] }}</q>
                            <div class="user-name">
                                {{ $review['client_info'] }}
                                <span class="custom_tooltip" data-content="<i>Verified</i>">
                                    <i class="icon-verified"></i>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(!empty($company->tabs['reviews']) && !empty($company->tabs['reviews']['strength']))
            <div class="review-strength-container">
                <div class="heading">What User's Like The Most</div>
                <ul class="arrow-list">
                    @foreach($company->tabs['reviews']['strength'] as $strength)
                        <li>{{ $strength }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</details>
