@extends('layouts.default')

@section('content')
    <main>
        <section class="banner searchbar">
            <div class="container">
                <div class="headline-wrapper">
                    <h1>Thank you for your payment!</h1>
                </div>
            </div>
        </section>
        <section class="recommendation-page">
            <div class="container">
                <div class="recommendation-page-container">
                    <div class="recommendation-form recommendation-thanks">


                        <svg xmlns="http://www.w3.org/2000/svg" width="167" height="210" fill="none" xmlns:v="https://vecta.io/nano"><path d="M139.048 28.9v175.39l-4.345 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.345-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.337-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.337 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089-4.346-5.089-4.346 5.089L0 204.29V28.9h139.048z" fill="#ececec"/><path d="M166.42 51.111c0 24.074-16.55 44.252-38.835 49.679a50.49 50.49 0 0 1-11.993 1.431c-28.07 0-50.835-22.879-50.835-51.11S87.513 0 115.592 0c28.012 0 50.735 22.786 50.836 50.933-.008.059-.008.119-.008.178z" fill="#c5a063"/><path d="M146.678 38.087l-37.234 37.435c-.749.754-1.684 1.211-2.653 1.38a4.91 4.91 0 0 1-4.328-1.38L84.498 57.461c-1.929-1.939-1.929-5.081 0-7.02l4.363-4.386a4.9 4.9 0 0 1 3.613-1.448c1.221.034 2.434.517 3.36 1.448l10.115 10.17 1.019-1.025 28.374-28.51c1.887-1.897 4.919-1.939 6.856-.119l.126.119 3.664 3.683.69.694.118.127c.194.212.371.432.522.669 1.255 1.931 1.045 4.539-.64 6.224z" fill="#fff"/><path d="M39.399 179.175c0 5.318-4.304 9.645-9.593 9.645h-1.314l-.009 3.658-4.733-.026.009-3.641h-8.422v-4.758h8.447l.034-9.789h-1.246c-5.289 0-9.593-4.327-9.593-9.645 0-5.326 4.304-9.653 9.593-9.653h1.322l.008-3.649 4.733.008-.008 3.641h8.405v4.759h-8.43l-.034 9.789h1.238c5.289.008 9.593 4.335 9.593 9.661zm-15.53-19.442h-1.297c-2.67 0-4.86 2.202-4.86 4.895 0 2.701 2.19 4.886 4.86 4.886h1.263l.034-9.781zm10.797 19.442c0-2.701-2.173-4.894-4.86-4.894h-1.255l-.034 9.788h1.289c2.687-.008 4.86-2.21 4.86-4.894z" fill="#c5a063"/><path d="M78.376 185.924h23.111c1.802 0 3.259 1.465 3.259 3.277s-1.457 3.277-3.259 3.277h-23.11c-1.802 0-3.259-1.465-3.259-3.277s1.457-3.277 3.259-3.277zm0-14.929h44.427c1.802 0 3.259 1.465 3.259 3.277s-1.457 3.277-3.259 3.277H78.376c-1.802 0-3.259-1.465-3.259-3.277 0-1.803 1.457-3.277 3.259-3.277z" fill="#ccc"/><path d="M15.783 42.753h38.135c1.55 0 2.796 1.262 2.796 2.811 0 1.558-1.255 2.811-2.796 2.811H15.783c-1.55 0-2.796-1.262-2.796-2.811a2.79 2.79 0 0 1 2.796-2.811zm0 56.649h38.135c1.55 0 2.796 1.261 2.796 2.811 0 1.558-1.255 2.811-2.796 2.811H15.783c-1.55 0-2.796-1.262-2.796-2.811-.008-1.55 1.246-2.811 2.796-2.811zm0-43.228h38.135c1.55 0 2.796 1.262 2.796 2.811 0 1.558-1.255 2.811-2.796 2.811H15.783c-1.55 0-2.796-1.262-2.796-2.811a2.8 2.8 0 0 1 2.796-2.811z" fill="#fff"/><path d="M119.198 138.073H19.851c-3.79 0-6.872-3.09-6.872-6.909v-7.604c0-3.811 3.074-6.91 6.872-6.91h99.347c3.79 0 6.872 3.091 6.872 6.91v7.604c0 3.81-3.082 6.909-6.872 6.909z" fill="#444b55"/></svg>
                        <h3>Your payment has been successfully received.</h3>
                        <p>You’ll hear from us shortly with the next steps.</p>
                        <p>If you need anything in the meantime, please connect with us on <a href="mailto:info@goodfirms.co">info@goodfirms.co</a>.</p>
                        <h4>Welcome aboard!</h4>
                    </div>
                </div>
            </div>
        </section>
        <section class="trusted-by-company-wrapper">
            <div class="container">
                <div class="trusted-by-company-container">
                    <h3>Trusted by</h3>
                    <div class="trusted-by-company">
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/adidas.png', true) }}" alt="Adidas" />
                        </div>
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/total.png', true) }}" alt="Total" />
                        </div>
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/gillette.png', true) }}" alt="Gillette" />
                        </div>
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/3m.png', true) }}" alt="3M" />
                        </div>
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/pepsi.png', true) }}" alt="Pepsi" />
                        </div>
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/cadbury.png', true) }}" alt="Cadbury" />
                        </div>
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/levis.png', true) }}" alt="Levis" />
                        </div>
                        <div class="media-coverage">
                            <img src="{{ asset_url('images/walmart.png', true) }}" alt="Walmart" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

@section('css')
    <link rel="stylesheet" href="{{ url('static/css/recommendation.css') }}?v={{filemtime('static/css/recommendation.css')}}">
@endsection
@section('js')
    <script src="https://cdn.brevo.com/js/sdk-loader.js" async></script>
    <script>
        $(document).ready(function() {
            // Version: 2.0
            window.Brevo = window.Brevo || [];
            Brevo.push([
                "init",
                {
                    client_key: "{{ env('BREVO_CLIENT_KEY') }}",
                    // Optional: Add other initialization options, see documentation
                }
            ]);
        });
    </script>
@endsection
