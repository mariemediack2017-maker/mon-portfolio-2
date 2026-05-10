<?php
function mettreEnMajuscule($texte) {
    return strtoupper($texte);
}
function securiser($donnees) {
    $donnees = trim($donnees); 
    $donnees = stripslashes($donnees);
    $donnees = htmlspecialchars($donnees); 
    return $donnees;
}
?>
