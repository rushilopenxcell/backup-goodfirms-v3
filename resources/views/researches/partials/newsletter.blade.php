@section('newsletter')
    <section id="newsletter-wrapper">
        <div class="container">
            <div class="subscribe-wrapper" id="resource-subscribe-form">
                <div class="subscribe-info">
                    <h3>Stay Ahead with the Latest Business News</h3>
                    <p>Get exclusive access</p>
                </div>
                <form id="subscribe-form" method="post" action="{{ route('research.subscribe') }}">
                    @csrf
                    @method('POST')
                    <div class="form-group @error('email') has-error @enderror">
                        <input type="text" name="email" class="subscribe-input" placeholder="Enter your email" autocomplete="off" />
                        @error('email')
                            <label id="email-error" class="error" for="email">{{ $message }}</label>
                        @enderror
                    </div>
                    <button type="submit" class="subscribe-action" id="subscribe-action">Subscribe</button>
                </form>
            </div>
            <div class="subscribe-wrapper hide" id="resource-subscribe-message">
                <div class="thanks-subscribe">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40">
                        <path d="M20 0c11.046 0 20 8.954 20 20s-8.954 20-20 20S0 31.046 0 20 8.954 0 20 0zm0 3C10.611 3 3 10.611 3 20s7.611 17 17 17 17-7.611 17-17S29.389 3 20 3zm7.855 11.854l.107.097a1.5 1.5 0 0 1 0 2.121l-8.802 8.802a1.5 1.5 0 0 1-2.121 0l-4.152-4.152a1.5 1.5 0 0 1 2.121-2.121l3.091 3.091 7.741-7.741a1.5 1.5 0 0 1 2.014-.097z" fill="#2ecc71"/>
                    </svg>
                    <div class="thanks-message">
                        <h3>Thank you for subscribing</h3>
                        <p>You have successfully subscribed our newsletter for future articles.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
