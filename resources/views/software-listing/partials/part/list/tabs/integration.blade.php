@if(!empty($software['integrate_software']))
    <div class="integration listTabContent">
        <button class="mListTabHead integrationTab" data-tab="integration">Integration</button>
        <div class="listTabContainer">
            <h4>INTEGRATED WITH</h4>
            <ul>
                @foreach($software['integrate_software'] as $integrateSoftware)
                    @if(is_array($integrateSoftware))
                        <li>
                            <div class="integrate-image">
                                <img src="https://goodfirms-prod.s3.amazonaws.com/categories/new-software-add-reivew.svg" alt="Not in System">
                            </div>
                            <div class="integrate-name">Not in system</div>
                        </li>
                    @else
                        <li>
                            <div class="integrate-image">
                                <img src="https://goodfirms-prod.s3.amazonaws.com/categories/new-software-add-reivew.svg" alt="In System">
                            </div>
                            <div class="integrate-name">In system</div>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
@endif
