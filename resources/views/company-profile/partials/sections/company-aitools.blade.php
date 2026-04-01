@section('profile-sections-company-aitools')
    <section id="company_aitools" class="profile-company-aitools-section">
        <div class="container">
            <div class="profile-company-aitools-section-wrap border-lite-radius flex-column box-padding">
                <h2 class="profile-company-aitools-title box-main-title accordion-title">AI Tools & Purpose</h2>
                    <div class="main-company-ai-tools">
                        @php
                            $aitoolIcon = [
                                'ChatGPT' => 'static/img/ai-tools/chatgpt.svg',
                                'Perplexity' => 'static/img/ai-tools/perplexity.svg',
                                'Claude' => 'static/img/ai-tools/claude.svg',
                                'Canva' => 'static/img/ai-tools/canva.svg',
                                'Gemini' => 'static/img/ai-tools/gemini.svg',
                                'GitHub Copilot' => 'static/img/ai-tools/github-copilot.svg',
                                'Cursor' => 'static/img/ai-tools/cursor.svg',
                                'Lovable' => 'static/img/ai-tools/lovable.svg',
                                'Grammarly' => 'static/img/ai-tools/grammarly.svg',
                                'Replit' => 'static/img/ai-tools/replit.svg',
                                'Other' => 'static/img/ai-tools/default-ai.svg',
                            ];
                        @endphp
                        @foreach($companyAiTools as $ai => $tools)
                            <div id="aitool-{{$tools['id']}}" class="item-company-ai-tool {{$ai > 5 ? 'company-tool-none': ""}}">
                                <div class="img-title">
                                    @php
                                        $toolName = !empty($tools['ai_tool_id']) ? $tools['aitool']['name']: $tools['custom_ai'];
                                    @endphp
                                    <img src="https://assets.goodfirms.co/{{ !empty($aitoolIcon[$toolName]) ? $aitoolIcon[$toolName] : $aitoolIcon['Other'] }}" alt="{{$toolName}}" loading="lazy" height="24" width="24" />
                                    <span class="title">{{$toolName}}</span>
                                </div>
                                <div class="tool-description">
                                    <p>{{$tools['description']}}</p>
                                </div>
                            </div> 
                        @endforeach
                    </div>
                    @if(count($companyAiTools) > 6)
                    <div class="show-more-button">
                        <button class="company-ai-show-more-btn d-flex flex-center gap-10" aria-label="Show more"></button>
                    </div>
                    @endif
            </div>
        </div>
    </section>
@endsection
