<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Gold - {{ $profile['name'] }}</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/pg-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    <div class="page">
        <div class="container">
            <div class="box">
                <div class="info-card">
                    <div class="logo">
                        <div class="logo-icon">
                            <img src="{{ asset('assets/pg-icon.png') }}" alt="Public Gold Icon">
                        </div>
                        <div class="logo-text">
                            <img src="{{ asset('assets/publicgold.png') }}" alt="Public Gold">
                        </div>
                    </div>

                    <div class="info">
                        <div class="info-text">
                            <h1 class="title">{{ $profile['name'] }}</h1>
                            <div class="subtitle">
                                <span class="publicgold-text">{{ $profile['company'] }}</span>
                                <span class="position">{{ $profile['position'] }}</span>
                            </div>
                            <div class="division">
                                <p>{{ $profile['code'] }}</p>
                            </div>
                        </div>
                        <div class="info-image">
                            <img src="{{ asset($profile['photo']) }}" alt="{{ $profile['name'] }}">
                        </div>
                    </div>
                </div>

                <div class="links">
                    @foreach ($links as $link)
                        <a href="{{ $link['url'] }}" class="link-button"
                            style="animation-delay: {{ $loop->index * 0.06 }}s" target="_blank"
                            rel="noopener noreferrer">
                            <div class="icon">
                                <x-link-icon :name="$link['icon']" />
                            </div>
                            <span>{{ $link['label'] }}</span>
                            <svg class="chevron" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                    @endforeach

                    <div class="footer-card">
                        <p class="copyright">&copy; {{ date('Y') }} Public Gold Indonesia</p>
                        <p class="developed">Developed by Depi Hariyanto</p>
                    </div>
                </div>

                <div class="footer">
                    <p class="copyright">&copy; {{ date('Y') }} Public Gold Indonesia</p>
                    <p class="developed">Developed by:</p>
                    <p class="developers">Depi Hariyanto | Nabihan Uthman Raziq</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
