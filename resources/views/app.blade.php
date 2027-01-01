<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfolio de Nathan Couture, étudiant en BUT MMI à l'IUT de Lens : sites web, designs, vidéos et graphisme.">
	<title>Nathan Couture – Portfolio, développeur web (BUT MMI, Lens)</title>
    @vite(['resources/css/app.css'])
    @vite(['resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .active{
            border-bottom: 4px solid #FF7F00;
        }
    </style>
</head>
<body>
    <main>
        <header>
            <a href="{{ route('index') }}" id="logo"><img src="{{Vite::asset('resources/images/logos/logo.png')}}" alt="mon logo"></a>
            <button id="burger" type="button"><i class="fas fa-bars"></i></button>
            <nav>
                <a href="{{ route('index') }}" class="lien">ACCUEIL</a>
                <a href="{{ route('index') }}#pre" class="lien">A PROPOS</a>
                <a href="{{ route('index') }}#projects" class="lien">PROJETS</a>
                <a href="{{ route('mentions') }}" class="lien">MENTIONS LÉGALES</a>
            </nav>
        </header>

        <div id="content"> 
            @yield("content")
        </div>

        <footer>
            <h1>CONTACT</h1>

            <div id="infos">
                <div id="mail">
                    <i class="fas fa-envelope"></i>
                    <p>nathanctrepro@gmail.com</p>
                </div>

                <div id="phone">
                    <i class="fas fa-phone"></i>
                    <p>06 10 74 80 04</p>
                </div>

                <div>
                    <i class="fas fa-location-dot"></i>
                    <p>Eleu-dit-Leauwette</p>
                </div>
            </div>

            <div id="reseaux">
                <a href="https://www.instagram.com/natctre.prod/"><img src="{{Vite::asset('resources/images/logos/insta.webp')}}" alt="logo insta"></a>
                <a href="https://www.linkedin.com/in/nathancouture8/"><img src="{{Vite::asset('resources/images/logos/linkedin.webp')}}" alt="logo linkedin"></a>
                <a href="https://github.com/nathancouture1"><img src="{{Vite::asset('resources/images/logos/github.webp')}}" alt=""></a>
            </div>

            <p id="copy">
                <i class="fas fa-copyright"></i>
                2026 Nathan COUTURE
            </p>
        </footer>
    </main>
</body>
</html>