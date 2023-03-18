@section('interview')
    @if($interview)
    <section id="interview" class="interview-wrapper">
        <div class="container">
            <h2>Executive Interview <button type="button" class="collapse"></button></h2>
            <div class="interview-section">
                <div class="interview-header-wrapper">
                    <div class="interviewer-info-wrapper">
                        <div class="interviewer-image">
                            <img src="{{ asset_url('interview/profile/original/' . $interview->profile_pic, true) }}" alt="{{ $interview->name }}" />
                        </div>
                        <div class="interviewer-info-section">
                            <div class="interviewer-name">{{ $interview->name }}</div>
                            <div class="interviewer-position">{{ $interview->position }}</div>
                        </div>
                    </div>
                    <a target="_blank" href="{{ $interview->linkedin }}" rel="nofollow" class="interviewer-linkedin-profile"><span class="linkedin-share-btn"></span>Visit Profile</a>
                </div>
                <div class="interview-qna-wrapper short">
                    @foreach(json_decode($interview->interview_question) as $key => $question)
                        @if($key < 2)
                            <div class="interview-question">{{ $question }}</div>
                            <div class="interview-answer">{!! nl2br(json_decode($interview->interview)[$key]) !!}
                            </div>
                        @else
                            <div class="more-interview-qna">
                                <div class="interview-question">{{ $question }}</div>
                                <div class="interview-answer">{!! nl2br(json_decode($interview->interview)[$key]) !!}</div>
                            </div>
                        @endif
                    @endforeach
                    <button type="button" class="read-full-interview">Read full Interview</button>
                    <button type="button" class="read-less-interview">Read less</button>
                </div>
            </div>
        </div>
    </section>
    @endif
@endsection
