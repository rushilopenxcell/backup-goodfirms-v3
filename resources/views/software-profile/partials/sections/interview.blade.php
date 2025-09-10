@section('profile-sections-interview')
    <section id="interview" class="profile-interview-section">
        <div class="container">

            <div class="profile-interview-section-wrap border-lite-radius flex-column gap-30 box-padding">
                <h2 class="profile-interview-title box-main-title accordion-title">Executive Interview of {{ $software->name }}</h2>
                <div class="profile-interview-wrap flex-column gap-30">
                    <div class="profile-interview-header-wrap d-flex align-items-center justify-content-between gap-20">
                        <div
                            class="profile-interview-interviewer-wrap d-flex align-items-center gap-20">
                            <div class="interviewer-image d-flex flex-center border-lite">
                                @php
                                    $image = !empty($software->interview->profile_pic)  ? $software->interview->profile_pic :  "default.png"
                                @endphp
                                <img loading="lazy" src="<?= asset_url('interview/software/' . $software->id . '/' . $image, true) ?>" alt="{{ $software->interview->name }}" />
                            </div>
                            <div class="interviewer-card-wrap flex-column gap-15">
                                <div class="interviewer-name">{{ $software->interview->name }}</div>
                                <div class="interviewer-position">{{ $software->interview->position }}</div>
                            </div>
                        </div>
                        @if(!empty($software->interview->linkedin))
                            <a target="_blank" href="{{ $software->interview->linkedin }}" rel="nofollow"
                               class="interviewer-linkedin-profile d-flex flex-center gap-10 border-radius">Visit
                                Profile</a>
                        @endif
                    </div>
                    <div class="profile-interview-qna-wrap flex-column gap-20">
                        @php
                            try {

                                @endphp

                                @foreach(json_decode($software->interview->question, false, 512, JSON_THROW_ON_ERROR) as $question)
                                    @if($loop->index < 2)
                                        <div class="interview-question">{{ $question }}</div>
                                        <div class="interview-answer">
                                            {!! nl2br(json_decode($software->interview->answer, false, 512, JSON_THROW_ON_ERROR)[$loop->index]) !!}
                                        </div>
                                    @else
                                        <div class="more-interview-qna flex-column gap-20">
                                            <div class="interview-question">{{ $question }}</div>
                                            <div
                                                class="interview-answer">{!! nl2br(json_decode($software->interview->answer, false, 512, JSON_THROW_ON_ERROR)[$loop->index]) !!}</div>
                                        </div>
                                    @endif
                                @endforeach
                                @php
                            } catch (JsonException) {
                            }
                        @endphp
                        <button type="button"
                                class="profile-interview-show-more-btn d-flex flex-center gap-10"></button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
