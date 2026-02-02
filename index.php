<?php

// 1.1 Déclaration variables.

$age = 18;
$taille = 1.78;
$nom = "Léa";
$est_majeur = ($age >= 18);


// 1.2 opérations arithmétiques

$a = 2;
$b = 4;

$somme = $a + $b;
$difference = $a - $b;
$produit = $a * $b;
$quotient = $a % $b;


// 1.3 concaténation

$phrase = "Je m'appelle $nom et j'ai $age ans.";

// 1.4 affectation

$a = 10;
$b += 2;

// 1.5 convertion de types

$age_str = "18";
$age_int = intval($age_str);
echo $age_int;
echo "<br>";
var_dump($age_int);
echo "<br>";

$age_str2 = strval($age);
echo $age_str2;
echo "<br>";
var_dump($age_str2);
echo "<br>";

// 1.6 affichage résultats

echo $somme, $difference, $produit, $quotient;
echo "<br>";
echo $phrase;
echo "<br>";
echo $a, $b;
echo "<br>";

var_dump($somme);
var_dump($difference);
var_dump($produit);
echo "<br>";
var_dump($phrase);
echo "<br>";
var_dump($a,$b);

echo "<br>";
echo "<br>";

// 2.1 tableau indexé

$couleurs = ["rouge", "vert", "bleu"];
print_r($couleurs);
echo "<br>";
echo "Le second élément est : ".$couleurs[1];
echo "<br>";
$couleurs[2] = "violet";
$couleurs[3] = "marron";
print_r($couleurs);
echo "<br>";
unset($couleurs[0]);
print_r($couleurs);

// 2.2 tableau associatif

$personne = [
    "nom" => "Dupont",
    "age" => 30,
    "ville" => "Paris"
];

print_r($personne);
echo $personne["nom"];
$personne["age"] = 35;
$personne["pays"] = "France";
unset($personne["ville"]);
print_r($personne);

echo "<br>";


// 2.3 parcours de tableau 

foreach ($couleurs as $couleur) {
    echo $couleur . "<br>";
}

$cles = array_keys($personne);
for ($i = 0; $i < count($cles); $i++) {
    echo $cles[$i] . " : " . $personne[$cles[$i]] . "<br>";
}

echo "<br>";

// 2.4 tableaux multidimensionnels 

$famille = [
    [
        "nom" => "Dupont",
        "prenom" => "Jean",
        "age" => 45
    ],
    [
        "nom" => "Dupont",
        "prenom" => "Marie",
        "age" => 42
    ],
    [
        "nom" => "Dupont",
        "prenom" => "Lucas",
        "age" => 16
    ]
];


foreach ($famille as $personne) {
    foreach ($personne as $cle => $valeur) {
        echo $cle . " : " . $valeur . "<br>";
    }
    echo "<hr>";
}

echo "<br>";

for ($i = 0; $i < count($famille); $i++) {
    $cles = array_keys($famille[$i]);
    for ($j = 0; $j < count($cles); $j++) {
        echo $cles[$j] . " : " . $famille[$i][$cles[$j]] . "<br>";
    }
    echo "<hr>";
}

echo "<br>";

// 3.1 Vérification de l'age 

$age = 17;

if ($age >= 18) {
    echo "Vous êtes majeur";
} else {
    echo "Vous êtes mineur";
}

echo "<br>";

// 3.2 Catégorisation de l'age 

$age = 15;

if ($age < 12) {
    echo "Vous êtes un enfant";
} elseif ($age >= 12 && $age <= 17) {
    echo "Vous êtes un adolescent";
} else {
    echo "Vous êtes un adulte";
}

echo "<br>";

// 3.3 Vérification du sexe 

$sexe = "femme";

if ($sexe === "homme") {
    echo "Bienvenue monsieur";
} elseif ($sexe === "femme") {
    echo "Bienvenue madame";
} else {
    echo "Bienvenue";
}

echo "<br>";

// 3.4 

$age = 17;
$sexe = "homme";

if ($sexe === "femme" && $age >= 18) {
    echo "Vous êtes une femme majeure";
} elseif ($sexe === "homme" && $age < 18) {
    echo "Vous êtes un homme mineur";
} elseif ($sexe === "femme" && $age < 18) {
    echo "Vous êtes une femme mineure";
} elseif ($sexe === "homme" && $age >= 18) {
    echo "Vous êtes un homme majeur";
} else {
    echo "Cas non reconnu";
}

echo "<br>";


$age = 20;
$sexe = "femme";

if ($sexe === "femme") {
    if ($age >= 18) {
        echo "Vous êtes une femme majeure";
    } else {
        echo "Vous êtes une femme mineure";
    }
} elseif ($sexe === "homme") {
    if ($age >= 18) {
        echo "Vous êtes un homme majeur";
    } else {
        echo "Vous êtes un homme mineur";
    }
} else {
    echo "Cas non reconnu";
}

echo "<br>";


// 3.5 Simplification d'une condition

$age = 18;

echo ($age >= 18) ? "Vous êtes majeur" : "Vous êtes mineur";
echo "<br>";
echo "<br>";

// 3.6 affichage conditionnel 

$connecte = true;

echo ($connecte) ? "Bienvenue !" : "Veuillez-vous connecter";
echo "<br>";
echo "<br>";


// 4.1 Boucle for

$nombre = 5;

for ($i = 1; $i <= 10; $i++) {
    echo $nombre . " x " . $i . " = " . ($nombre * $i) . "<br>";
}
echo "<br>";


// 4.2 Boucle while

$score = 0;

while ($score < 20) {
    $lancer = rand(1, 6);
    $score += $lancer;

    echo "Lancer : " . $lancer . " | Score : " . $score . "<br>";
}

echo "<br>";
echo "Vous avez atteint ou dépassé 20 points !";
echo "<br>";


// 4.3 Boucle do while


do {
    $nombre = rand(-5,10);
    if ($nombre <= 0) {
        echo "Erreur : le nombre doit être positif.<br>";
    }
} while ($nombre <= 0);

echo "Merci, vous avez saisi un nombre positif : " . $nombre;







?>