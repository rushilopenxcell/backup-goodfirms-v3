@section('companyTabInterview')
    <section id="interview" class="interview-wrapper">
        <div class="container">
            <h2>{{ $company->company_name }} Executive Interview <button type="button" class="collapse"></button></h2>
            <div class="interview-section">
                <div class="interview-header-wrapper">
                    <div class="interviewer-info-wrapper">
                        <div class="interviewer-image">
                            <img alt="{{ $interview->name }}"
                                 class="lazy"
                                 data-src="{{ $interview->profile_pic }}"/>
                        </div>
                        <div class="interviewer-info-section">
                            <div class="interviewer-name">{{ $interview->name }}</div>
                            <div class="interviewer-position">{{ $interview->position }}</div>
                        </div>
                    </div>
                    @if(isset($interview->linkedin) && !empty($interview->linkedin))
                        <a target="_blank" href="{{ $interview->linkedin }}" rel="nofollow" class="interviewer-linkedin-profile">
                            <span class="linkedin-share-btn"></span>Visit Profile
                        </a>
                    @endif
                </div>
                <div class="interview-qna-wrapper short">
                    @foreach(json_decode($interview->interview_question) as $question)
                        @if($loop->index < 2)
                            <div class="interview-question">{{ $question }}</div>
                            <div class="interview-answer">{!! nl2br(json_decode($interview->interview)[$loop->index]) !!}</div>
                        @else
                            <div class="more-interview-qna">
                                <div class="interview-question">{{ $question }}</div>
                                <div class="interview-answer">{!! nl2br(json_decode($interview->interview)[$loop->index]) !!}</div>
                            </div>
                        @endif
                    @endforeach
                    <button type="button" class="read-full-interview">Read full Interview</button>
                    <button type="button" class="read-less-interview">Read less</button>
                </div>
            </div>
        </div>
    </section>
@endsection
