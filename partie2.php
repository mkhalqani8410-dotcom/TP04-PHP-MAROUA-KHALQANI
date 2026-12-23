<?php
// 2.1 - Valeurs par défaut et promotion de propriétés
class Voiture {
    public function __construct(
        public string $couleur = "Blanche",
        public int $vitesse = 0
    ) {}

    public function afficher(): void {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h" . PHP_EOL;
    }
}

(new Voiture())->afficher();
(new Voiture("Rouge", 50))->afficher();
(new Voiture("Noire"))->afficher();
(new Voiture(120))->afficher();   // 120 est converti en chaîne "120"

// 2.2 - Un seul constructeur grâce aux valeurs par défaut
class Personne {
    public function __construct(public string $nom = "", public string $prenom = "") {
        echo "Création " . __CLASS__ . PHP_EOL;
    }

    // Bonus : méthode statique de fabrique
    public static function depuisTableau(array $data): self {
        return new self($data['nom'] ?? "", $data['prenom'] ?? "");
    }

    // 2.3.d
    public function __destruct() {
        echo "Détruire " . __CLASS__ . PHP_EOL;
    }
}

$vide = new Personne();
$p = new Personne("Hachimi", "Sara");
$q = Personne::depuisTableau(["nom" => "Alami", "prenom" => "Omar"]);

// 2.3 - Destructeur
class VoitureD {
    public function __construct(public string $couleur) {
        echo "Voiture {$this->couleur} créée." . PHP_EOL;
    }

    public function __destruct() {
        echo "Voiture {$this->couleur} détruite." . PHP_EOL;
    }
}

$maVoiture = new VoitureD("Blanche");
unset($maVoiture);

// 2.3.c
$a = new VoitureD("A");
$b = new VoitureD("B");

echo "Fin du script." . PHP_EOL;
