@section('profile-sections-interview')
    <section id="interview" class="profile-interview-section">
        <div class="container">

            <div class="profile-interview-section-wrap border-lite-radius flex-column gap-30 box-padding">
                <h2 class="profile-interview-title box-main-title">Executive Interview of {{ $company->company_name }}<button type="button" class="collapse" aria-label="Interview section accordion"></button></h2>
                <div class="profile-interview-wrap flex-column gap-30">
                    <div class="profile-interview-header-wrap d-flex align-items-center justify-content-between gap-20">
                        <div
                            class="profile-interview-interviewer-wrap d-flex align-items-center gap-20">
                            <div class="interviewer-image d-flex flex-center border-lite">
                                <img alt="{{ $company->interview->name }}" src="{{ $company->interview->profile_pic }}"
                                     loading="lazy">
                            </div>
                            <div class="interviewer-card-wrap flex-column gap-15">
                                <div class="interviewer-name">{{ $company->interview->name }}</div>
                                <div class="interviewer-position">{{ $company->interview->position }}</div>
                            </div>
                        </div>
                        @if(!empty($company->interview->linkedin))
                            <a target="_blank" href="{{ $company->interview->linkedin }}" rel="nofollow"
                               class="interviewer-linkedin-profile d-flex flex-center gap-10 border-radius">Visit
                                Profile</a>
                        @endif
                    </div>
                    <div class="profile-interview-qna-wrap flex-column gap-20">
                        @php
                            try {
                                @endphp
                                @foreach(json_decode($company->interview->interview_question, false, 512, JSON_THROW_ON_ERROR) as $question)
                                    @if($loop->index < 2)
                                        <div class="interview-question">{{ $question }}</div>
                                        <div class="interview-answer">
                                            {!! nl2br(json_decode($company->interview->interview, false, 512, JSON_THROW_ON_ERROR)[$loop->index]) !!}
                                        </div>
                                    @else
                                        <div class="more-interview-qna flex-column gap-20">
                                            <div class="interview-question">{{ $question }}</div>
                                            <div
                                                class="interview-answer">{!! nl2br(json_decode($company->interview->interview, false, 512, JSON_THROW_ON_ERROR)[$loop->index]) !!}</div>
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
