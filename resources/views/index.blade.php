@extends('app')

@section('content')
@vite(['resources/css/index.css','resources/js/index.js'])
<style>
    .cache{
        display: none !important;
    }
</style>

<div id="index">
    <div id="np">
        <h2>MON NOM EST</h2>
        <h1 id="nom">NATHAN COUTURE</h1>
        <h1 id="statut">JE SUIS ÉTUDIANT EN MMI</h1>
        <video src="{{Vite::asset('resources/videos/hello.mp4')}}" autoplay muted loop playsinline></video>
    </div>

    <div id="pre">
        <div id="image">
            <img src="{{Vite::asset('resources/images/projets/snowride.webp')}}" alt="">
        </div>
        
        <div id="txt">
            <div id="tv">
                <div id="qjs">
                    <p>Qui  je suis</p>
                    <h1>BONJOUR</h1>
                </div>
                <img src="{{ Vite::asset('resources/images/code.svg')}}" alt="">
            </div>
            
            <p id="para">Étudiant en BUT MMI à l'IUT de Lens en spécialité développement web et dispositifs interactifs. 
               Je suis toujours partant pour de nouveaux projets, j'ai ma préférence pour le front. Motivé et curieux, je me distingue par ma détermination et mon envie d'apprendre.
            </p>

            <a href="{{ asset('fichiers/CV_COUTURE_Nathan.pdf') }}" id="CV" download>Télécharger mon CV</a>
        </div>
    </div>

    <div id="projects">
        <h1>MES PROJETS</h1>
        
        <div id="filtres">
            <a href="" id="tous">TOUS</a>
            <a href="" id="sites">SITES</a>
            <a href="" id="designs">DESIGNS</a>
            <a href="" id="av">AUDIOVISUEL</a>
            <a href="" id="com">COMMUNICATION</a>
            <a href="" id="gra">GRAPHISME</a>
        </div>

        <div id="reals">
                <a href="https://github.com/nathancouture1/albumphoto" class="web">
                    <img src="{{Vite::asset('resources/images/projets/album.png')}}" alt="image du projet albumphoto">
                    <span>
                        <h2>Album photo</h2>
                        <img src="{{ Vite::asset('resources/images/logos/phplogo.webp')}}" alt="logo de php">
                        <img src="{{ Vite::asset('resources/images/logos/mysql.webp')}}" alt="logo de mysql">
                        <img src="{{ Vite::asset('resources/images/logos/laravel.webp')}}" alt="logo de laravel">
                        <img src="{{ Vite::asset('resources/images/logos/githubb.jpg')}}" alt="logo de github">  
                    </span>    
                </a>

                  <a href="https://www.figma.com/proto/t9doANaUg0YPEeH9M8HozV/cours?node-id=23-5&p=f&viewport=90%2C382%2C0.17&t=ai3YyhVy2sfSJT4j-1&scaling=min-zoom&content-scaling=fixed&page-id=23%3A4" class="fig">
                    <img src="{{Vite::asset('resources/images/projets/animaux.png')}}" alt="image du design d'un site d'animalerie">
                    <span>
                        <h2>Interface site animalerie</h2>
                        <img src="{{ Vite::asset('resources/images/logos/figma.svg')}}" alt="logo de figma">
                    </span>    
                </a>

                <a href="https://www.figma.com/proto/t9doANaUg0YPEeH9M8HozV/cours?node-id=247-4&p=f&viewport=252%2C25%2C0.5&t=IlfBsFZ8E4dh2Pvp-1&scaling=scale-down&content-scaling=fixed&starting-point-node-id=247%3A4&page-id=247%3A2" class="fig">
                    <img src="{{Vite::asset('resources/images/projets/brode.png')}}" alt="image du design d'un site de broderie">
                    <span>
                        <h2>Interface site broderie</h2>
                        <img src="{{ Vite::asset('resources/images/logos/figma.svg')}}" alt="logo de figma">
                    </span>    
                </a>

                <a href="https://www.figma.com/proto/t9doANaUg0YPEeH9M8HozV/cours?node-id=410-102&p=f&viewport=128%2C206%2C0.15&t=rPbLjNuMhapklx5v-1&scaling=min-zoom&content-scaling=fixed&page-id=410%3A101" class="fig">
                    <img src="{{Vite::asset('resources/images/projets/cosmo.png')}}" alt="image du design d'un site de parc d'attractions">
                    <span>
                        <h2>Interface site parc d'attractions</h2>
                        <img src="{{ Vite::asset('resources/images/logos/figma.svg')}}" alt="logo de figma">
                    </span>    
                </a>

                <a href="https://github.com/nathancouture1/Le-Cube" class="web">
                    <img src="{{Vite::asset('resources/images/projets/cube.png')}}" alt="image du site Le Cube">
                    <span>
                        <h2>Site web Le Cube</h2>
                        <img src="{{ Vite::asset('resources/images/logos/phplogo.webp')}}" alt="logo de php">
                        <img src="{{ Vite::asset('resources/images/logos/mysql.webp')}}" alt="logo de mysql">
                        <img src="{{ Vite::asset('resources/images/logos/laravel.webp')}}" alt="logo de laravel">
                    </span>    
                </a>

                <a href="https://www.figma.com/proto/t9doANaUg0YPEeH9M8HozV/cours?node-id=105-18&p=f&viewport=95%2C53%2C0.46&t=0ryOmhXVwfLvcnT9-1&scaling=scale-down&content-scaling=fixed&page-id=105%3A16" class="fig">
                    <img src="{{Vite::asset('resources/images/projets/festival.png')}}" alt="image du design d'une application pour le festival les ARDENTES">
                    <span>
                        <h2>Interface application ARDENTES</h2>
                        <img src="{{ Vite::asset('resources/images/logos/figma.svg')}}" alt="logo de figma">
                    </span>    
                </a>

                <a href="https://github.com/nathancouture1/MMI-CREATION" class="web">
                    <img src="{{Vite::asset('resources/images/projets/mmicrea.png')}}" alt="image du site mmicreation">
                    <span>
                        <h2>Site web MMICREATION</h2>
                        <img src="{{ Vite::asset('resources/images/logos/html.webp')}}" alt="logo de html">
                        <img src="{{ Vite::asset('resources/images/logos/css.webp')}}" alt="logo de css">
                    </span>    
                </a>

                <a href="https://github.com/nathancouture1/PHLOX" class="web">
                    <img src="{{Vite::asset('resources/images/projets/phlox.png')}}" alt="image du site phlox">
                    <span>
                        <h2>Site web PHLOX</h2>
                        <img src="{{ Vite::asset('resources/images/logos/html.webp')}}" alt="logo de html">
                        <img src="{{ Vite::asset('resources/images/logos/css.webp')}}" alt="logo de css">
                    </span>    
                </a>

                <a href="https://github.com/nathancouture1/SNOWRIDE" class="web">
                    <img src="{{Vite::asset('resources/images/projets/snowride.webp')}}" alt="image du site snowride">
                    <span>
                        <h2>Site web SNOWRIDE</h2>
                        <img src="{{ Vite::asset('resources/images/logos/html.webp')}}" alt="logo de html">
                        <img src="{{ Vite::asset('resources/images/logos/css.webp')}}" alt="logo de css">
                    </span>    
                </a>

                <a href="https://www.youtube.com/watch?v=qW6g8uJW3NU" class="adv">
                    <img src="{{Vite::asset('resources/images/projets/google.png')}}" alt="image du logo de google">
                    <span>
                        <h2>Motion design Google</h2>
                        <img src="{{ Vite::asset('resources/images/logos/ae.webp')}}" alt="logo d'after effects">
                    </span>    
                </a>

                <a href="https://www.youtube.com/watch?v=Z04b--zG5K4" class="adv">
                    <img src="{{Vite::asset('resources/images/projets/discord.png')}}" alt="image du logo de discord">
                    <span>
                        <h2>Motion design Discord</h2>
                        <img src="{{ Vite::asset('resources/images/logos/ae.webp')}}" alt="logo d'after effects">
                    </span>    
                </a>

                <a href="https://www.youtube.com/watch?v=7Bg3K5pBNIk" class="adv">
                    <img src="{{Vite::asset('resources/images/projets/box.png')}}" alt="image du logo box">
                    <span>
                        <h2>Motion design Box</h2>
                        <img src="{{ Vite::asset('resources/images/logos/ae.webp')}}" alt="logo d'after effects">
                    </span>    
                </a>

                 <a href="https://www.youtube.com/watch?v=JVIzi2QHDL0" class="adv">
                    <img src="{{Vite::asset('resources/images/projets/rod.webp')}}" alt="image de run or die">
                    <span>
                        <h2>Court métrage Run or Die</h2>
                        <img src="{{ Vite::asset('resources/images/logos/pr.webp')}}" alt="logo de première pro">
                    </span>    
                </a>

                  <a href="https://youtube.com/shorts/ruBtHu8lnpo?feature=share" class="adv">
                    <img src="{{Vite::asset('resources/images/projets/pompiers.webp')}}" alt="image de la cathédrale d'Arras">
                    <span>
                        <h2>Montage pompiers Arras</h2>
                        <img src="{{ Vite::asset('resources/images/logos/pr.webp')}}" alt="logo de première pro">
                    </span>    
                </a>

                <a href="{{ asset('fichiers/lbc.pdf')}}" class="comm" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/lbc.png')}}" alt="logo du bocal ch'ti">
                    <span>
                        <h2>Dossier de com Le bocal ch'ti</h2>
                        <img src="{{ Vite::asset('resources/images/logos/canva.webp')}}" alt="logo de canva">
                    </span>    
                </a>

                 <a href="{{ asset('fichiers/lg.pdf')}}" class="comm" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/lg.png')}}" alt="page de garde du dossier">
                    <span>
                        <h2>Dossier de com Le Grill</h2>
                        <img src="{{ Vite::asset('resources/images/logos/canva.webp')}}" alt="logo de canva">
                    </span>    
                </a>

                 <a href="{{ asset('fichiers/mobegg.pdf')}}" class="comm" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/mobegg.png')}}" alt="page de garde du dossier">
                    <span>
                        <h2>Dossier de com MOBEGG</h2>
                        <img src="{{ Vite::asset('resources/images/logos/canva.webp')}}" alt="logo de canva">
                    </span>    
                </a>

                <a href="{{ asset('fichiers/mp.pdf')}}" class="comm" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/mp.png')}}" alt="page de garde du dossier">
                    <span>
                        <h2>Dossier marketing Miel Pops</h2>
                        <img src="{{ Vite::asset('resources/images/logos/canva.webp')}}" alt="logo de canva">
                    </span>    
                </a>

                <a href="{{ asset('fichiers/maxizoo.pdf')}}" class="comm" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/maxizoo.png')}}" alt="photo de maxizoo">
                    <span>
                        <h2>Dossier de com Maxizoo</h2>
                        <img src="{{ Vite::asset('resources/images/logos/canva.webp')}}" alt="logo de canva">
                    </span>    
                </a>
                  
                <a href="https://indd.adobe.com/view/4e75f8ff-18be-48bf-ac43-487f30c91f25" class="comm">
                    <img src="{{Vite::asset('resources/images/projets/histogramme.png')}}" alt="image de l'histogramme">
                    <span>
                        <h2>Histogramme sport</h2>
                        <img src="{{ Vite::asset('resources/images/logos/indesign.webp')}}" alt="logo d'indesign">
                    </span>    
                </a>

                <a href="{{asset('fichiers/magazine.pdf')}}" class="comm" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/magazine.png')}}" alt="image de la page de couverture du magazine">
                    <span>
                        <h2>Bicentenaire de la photographie</h2>
                        <img src="{{ Vite::asset('resources/images/logos/indesign.webp')}}" alt="logo d'indesign">
                    </span>    
                </a>

                <a href="{{ asset('fichiers/ga.pdf')}}" class="graph" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/ga.webp')}}" alt="première de couverture du premier livre">
                    <span>
                        <h2>Série de livre Gator</h2>
                        <img src="{{ Vite::asset('resources/images/logos/canva.webp')}}" alt="logo de canva">
                    </span>    
                </a>
                
                <a href="{{ Vite::asset('resources/images/projets/lego.webp')}}" class="graph" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/lego.webp')}}" alt="affiche rebranding lego">
                    <span>
                        <h2>Rebranding Lego</h2>
                        <img src="{{ Vite::asset('resources/images/logos/photoshop.webp')}}" alt="logo de photoshop">
                       <img src="{{ Vite::asset('resources/images/logos/illustrator.webp')}}" alt="logo d'illustrator">
                    </span>    
                </a>

                <a href="{{ Vite::asset('resources/images/projets/logonat.png')}}" class="graph" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/logonat.png')}}" alt="logo personnel">
                    <span>
                        <h2>Logo personnel</h2>
                       <img src="{{ Vite::asset('resources/images/logos/illustrator.webp')}}" alt="logo d'illustrator">
                    </span>    
                </a>

                <a href="{{ Vite::asset('resources/images/projets/legooce.webp')}}" class="graph" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/legooce.webp')}}" alt="affiche lego ocean">
                    <span>
                        <h2>Affiche Lego ocean</h2>
                        <img src="{{ Vite::asset('resources/images/logos/photoshop.webp')}}" alt="logo de photoshop">
                    </span>    
                </a>

                <a href="{{ Vite::asset('resources/images/projets/ikea.webp')}}" class="graph" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/ikea.webp')}}" alt="affiche ikea">
                    <span>
                        <h2>Affiche Ikea</h2>
                        <img src="{{ Vite::asset('resources/images/logos/photoshop.webp')}}" alt="logo de photoshop">
                    </span>    
                </a>

                <a href="{{ Vite::asset('resources/images/projets/merlin.webp')}}" class="graph" target="_blank">
                    <img src="{{Vite::asset('resources/images/projets/merlin.webp')}}" alt="affiche merlin">
                    <span>
                        <h2>Affiche Merlin</h2>
                        <img src="{{ Vite::asset('resources/images/logos/photoshop.webp')}}" alt="logo de photoshop">
                    </span>    
                </a>

                   
                
        </div>
    </div>
    
</div>

@endsection
