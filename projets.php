
    <?php
    require_once 'outils/fonctions.php';
    $projets = [
        [
            'titre' => 'Développement web :',
            'description' => "J'ai réalisé plusieurs sites web,notamment ces deux-là.
            Jai appris à créer des sites simples et organisés.",
            'technologies' => ['HTML', 'CSS','PHP'],
            'images' => ['images/mon-portfolio-personnel.png', 'images/teranga-delice.png'],
        ],
        [
            'titre' => 'Programation :',
            'description' => "Réalisation d'une application permettant de gérer un répertoire de téléphone.",
            'technologies' => ['C', 'SQL'],
            'images' => ['images/repertoire.jpeg'],
            
        ],
        [
            'titre' => 'Systeme embarqué :',
            'description' => "Poubelle intelligente qui s'ouvre par detection de mouvement.",
            'technologies' => ['Arduino', 'C++'],
            'images' => ['images/systeme-embarquement.jpeg', 'images/systeme-embarquement-1.jpeg', 'images/systeme-embarquement-2.jpeg']
        ]
    ];
    $mot_cle = securiser($_GET['recherche'] ?? '');
    $resultats = [];
       if($mot_cle !== ''){
        foreach($projets as $projet){
                if(stripos($projet['titre'], $mot_cle) !== false || 
                stripos($projet['description'], $mot_cle) !== false){
                    $resultats[] = $projet;
                }
            }
        } else {
            $resultats = $projets;
        }
    $titre_page = mettreEnMajuscule("Mes Projets");
    ?>
    <!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titre_page; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php require 'composants/navigation.php'; ?>
    <main>
        <section style="text-align: center; padding: 20px;">
            <h2>Rechercher un projet</h2>
            <form method="get" action="projets.php">
                <input type="text" name="recherche" placeholder="Rechercher..." value="<?php echo $mot_cle; ?>">
                <button type="submit">Rechercher</button>
            </form>
        </section>
        <section class="projets">
            <h2>Mes réalisations</h2>
            <?php if (empty($resultats)) : ?>
                <p>Aucun projet trouvé pour "<?php echo $mot_cle; ?>"</p>
            <?php else : ?>
                
                    <?php foreach ($resultats as $projet) : ?>
                        <div>
                            <h2>- <?php echo $projet['titre']; ?></h2>
                            <p><?php echo $projet['description']; ?></p>
                            <div class="technologie">
                                <?php foreach ($projet['technologies'] as $tech) : ?>
                                    <span class="badge"><?php echo securiser($tech); ?></span>
                                <?php endforeach; ?>
                            </div>
                                <?php foreach ($projet['images'] as $image) : ?>
                                    <img src="<?php echo $image; ?>" class="img-projet" alt="Aperçu">
                                <?php endforeach; ?>
                        </div>
                         <?php endforeach; ?>
                
                <?php endif; ?>
        </section>
        <section class="experience">
            <h2>Expériences</h2>
            <div class="experience-box">
                Je n’ai pas encore eu d’expérience professionnelle ou associative,
                mais j’aimerais m’impliquer dans le secteur du develoloppement web
                pour développer des compétences en organisation, travail d’équipe,
                communication, informatique… Je suis vraiment motivée pour apprendre et contribuer.
            </div>
        </section>
    </main>
    <?php require 'composants/pied-de-page.php'; ?>
</body>

</html>