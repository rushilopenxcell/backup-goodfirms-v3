@section('interview')
    @if(isset($interview) && !empty($interview))
        <section id="interview" class="interview-wrapper">
        <div class="container">
            <h2>{{ $software->name }} Executive Interview <button type="button" aria-label="Collapse" class="collapse"></button></h2>
            <div class="interview-section">
                <div class="interview-header-wrapper">
                    <div class="interviewer-info-wrapper">
                        <div class="interviewer-image">
                            @php
                                $image = !empty($interview->profile_pic)  ? $interview->profile_pic :  "default.png"
                            @endphp
                            <img src="<?= asset_url('interview/software/' . $interview->software_id . '/' . $image, true) ?>" alt="{{ $interview->name }}" />
                        </div>
                        <div class="interviewer-info-section">
                            <div class="interviewer-name">{{ $interview->name }}</div>
                            <div class="interviewer-position">{{ $interview->position. ", " . $software['name'] }}</div>
                        </div>
                    </div>
                    @isset($interview->linkedin)
                        <a target="_blank" href="{{ $interview->linkedin }}" rel="nofollow" class="interviewer-linkedin-profile"><span class="linkedin-share-btn"></span>Visit Profile</a>
                    @endisset
                </div>
                <div class="interview-qna-wrapper short">

                    @isset($interview)
                        @php
                            $questions = json_decode($interview->question);
                            $answer   = json_decode($interview->answer);
                        @endphp
                        <div class="more-interview-qna">
                            @foreach($questions as $index => $question)

                                <div class="interview-question"><?= $question ?></div>
                                <div class="interview-answer"><?= nl2br( $answer[ $index ] ) ?></div>

                            @endforeach
                        </div>
                    @endisset

                    <button type="button" class="read-full-interview">Read full Interview</button>
                    <button type="button" class="read-less-interview">Read less</button>
                </div>
            </div>
        </div>
    </section>
    @endisset
@endsection
