@extends('app')

@section('content')
@vite(['resources/css/mentions.css'])
<div id="mentions">
    <h1>Mentions Légales</h1>
    <p>Dernière mise à jour : 30/12/2026</p> 

    <h2>1. Éditeur du site</h2>

    <p>
        Le site nathancouture.vercel.app (accessible à l’adresse <a href="https://nathancouture.vercel.app">https://nathancouture.vercel.app</a>) est édité par : Nathan Couture, Étudiant.
        <br>
        • Adresse : Eleu-dit-Leauwette, 62300
        <br>
        • E-mail : nathanctrepro@gmail.com
        <br>
        • Téléphone : 06 10 74 80 04
    </p>

    <h2>2. Directeur de la publication</h2>

    <p>Nathan Couture — nathanctrepro@gmail.com</p>

    <h2>3. Hébergement</h2>
    <p>
        Le site est hébergé par :
        <br>
        • Nom : Vercel
        <br>
        • Adresse : 02 avenue des Champs-Élysées, 75008 Paris
        <br>
        • Contact : <a href="https://vercel.com/contact">https://vercel.com/contact</a>
    </p>

    <h2>4. Propriété intellectuelle</h2>
    <p>
        L’ensemble des contenus présents sur ce portfolio (textes, maquettes, visuels, code source, vidéos, logos) est protégé par le droit d’auteur, sauf mention contraire.
        <br>
        • Les projets réalisés pour des clients ou employeurs restent soumis aux droits et accords de confidentialité éventuellement conclus avec eux.
        <br>
        • Toute reproduction, représentation ou adaptation sans autorisation écrite préalable est interdite.   
    </p>

    <h2>5. Responsabilité</h2>
    <p>
        L’éditeur s’efforce de fournir des informations exactes et à jour, sans pouvoir garantir l’absence d’erreurs ou d’interruptions temporaires d’accès.
    </p>
</div>

@endsection