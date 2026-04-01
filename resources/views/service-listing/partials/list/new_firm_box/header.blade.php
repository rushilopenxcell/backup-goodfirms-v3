@php
    use Illuminate\Support\Number;
    use Illuminate\Support\Str;
@endphp
<div class="firm-header-wrapper">
    @if($company->sponsor_type > 0)
        <a class="firm-logo visit-website js-no-modal-overlay" href="{{ $company->sponsor_profile_url }}"
           target="_blank" rel="nofollow" title="See {{ $company->company_name }} Website"
           aria-label="See {{ $company->company_name }} Website">
            @if($loop->iteration <= 1)
                <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="60"
                     height="60" loading="lazy"/>
            @else
                <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}"
                     loading="lazy"  width="60" height="60"/>
            @endif
        </a>
        <div class="firm-name-rating">
            <h3 class="{{ ($company->total_reviews > 0 || $company->total_portfolio > 0) ? 'firm-name' : 'firm-name name-center' }}">
                <a class="visit-website js-no-modal-overlay" href="{{ $company->sponsor_profile_url }}" target="_blank"
                   rel="nofollow" title="See {{ $company->company_name }} Website">
                    {{ $company->company_name }}
                </a>
            </h3>
    @else
        <a class="firm-logo visit-profile js-modal-overlay-open" href="{{ $company->profile_url }}" target="_blank"
           title="See {{ $company->company_name }} Profile" aria-label="See {{ $company->company_name }} Profile">
            @if($loop->iteration <= 1)
                <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}" width="60"
                     height="60" loading="lazy"/>
            @else
                <img alt="{{ $company->company_name }}" src="{{ $company->company_pic }}"
                     loading="lazy"  width="60" height="60"/>
            @endif
        </a>
        <div class="firm-name-rating">
            <h3 class="{{ ($company->total_reviews > 0 || $company->total_portfolio > 0) ? 'firm-name' : 'firm-name name-center' }}">
                <a class="visit-profile js-modal-overlay-open" href="{{ $company->profile_url }}" target="_blank"
                   title="See {{ $company->company_name }} Profile">
                    {{ $company->company_name }}
                </a>
            </h3>
    @endif
        @if ($company->total_reviews > 0)
            <div class="firm-rating js-modal-reviews">
                <span class="rating-number">{!! Number::format($company->final_average_rating, 1) !!}</span>
                <span class="rating-star-container-base"><span class="rating-star-container"style="width: {{ ($company->final_average_rating * 100) / 5 }}%"></span></span>
                <span class="bar"></span>
                <a href="{{ (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'javascript:' : $company->profile_url . '#review_analytics' }}"
                   {!! (in_array($menu['category_id'], config('global.listing_popup_categories', []), true)) ? 'class="js-modal-overlay-open"' : 'target="_blank" class="visit-profile"' !!} title="See {{ $company->company_name }} Reviews" aria-label="See {{ $company->company_name }} Reviews">{{ $company->total_reviews }} {{ Str::plural('Review', $company->total_reviews) }}</a>
            </div>
        @endif
    </div>
</div>
@if(!empty($company->company_ai_tool) && count($company->company_ai_tool) > 0)
    <div class="firm-ai-tool-wrapper">
        <h4 class="ai-tools-label">Using AI Tools</h4>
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
            $allTools = $company->company_ai_tool;
            $visibleTools = array_slice($allTools, 0, 5);
            $remainingTools = array_slice($allTools, 5);
            $tooltipAiTool = implode(", ", array_column($remainingTools, 'company_ai_tool_name'));
            $showingAitool = count($remainingTools);
        @endphp
        <ul class="firm-ai-tool-lable">
            @foreach($visibleTools as $aiTool)
                <li class="ai-tool-box">
                    <div class="ai-tool-inner-box">
                        <img src="https://assets.goodfirms.co/{{ !empty($aitoolIcon[$aiTool['company_ai_tool_name']]) ? $aitoolIcon[$aiTool['company_ai_tool_name']] : $aitoolIcon['Other'] }}" alt="{{ $aiTool['company_ai_tool_name'] }}" loading="lazy"  height="15" width="15"/>
                        <span class="aitool-box-title">{{ $aiTool['company_ai_tool_name'] }}</span>
                    </div>
                </li>
            @endforeach
            @if($showingAitool > 0)
                <li class="ai-tool-box more-tool custom_tooltip" data-content="{{$tooltipAiTool}}" data-tooltip-position=".aitool-box-title">
                    <div class="ai-tool-inner-box">
                        <span class="aitool-box-title" >+ {{ $showingAitool }} More</span>
                    </div>
                </li>
            @endif
        </ul>
    </div>
@endif
