<?php
// Défi final (facultatif)
class Personne {
    public function __construct(protected string $nom, protected string $prenom) {}

    public function __toString(): string {
        return "{$this->prenom} {$this->nom}";
    }
}

class Membre extends Personne {
    public function __construct(string $nom, string $prenom, private int $numero) {
        parent::__construct($nom, $prenom);
    }

    public function __toString(): string {
        return "Membre n°{$this->numero} : " . parent::__toString();
    }
}

class Livre {
    private ?Membre $emprunteur = null;

    public function __construct(
        private string $titre,
        private string $auteur,
        public readonly string $isbn
    ) {}

    public function emprunter(Membre $membre): void {
        if ($this->emprunteur !== null) {
            throw new LogicException("« {$this->titre} » est déjà emprunté.");
        }
        $this->emprunteur = $membre;
    }

    public function rendre(): void {
        if ($this->emprunteur === null) {
            throw new LogicException("« {$this->titre} » n'est pas emprunté.");
        }
        $this->emprunteur = null;
    }

    public function __toString(): string {
        $etat = $this->emprunteur === null ? "disponible" : "emprunté ({$this->emprunteur})";
        return "{$this->titre} - {$this->auteur} [{$this->isbn}] : $etat";
    }
}

$livres = [
    new Livre("L'Étranger", "Albert Camus", "ISBN-001"),
    new Livre("La Boîte à merveilles", "Ahmed Sefrioui", "ISBN-002"),
];
$membre = new Membre("Alami", "Omar", 1);

$livres[0]->emprunter($membre);
try {
    $livres[0]->emprunter($membre);
} catch (LogicException $e) {
    echo $e->getMessage() . PHP_EOL;
}

foreach ($livres as $livre) {
    echo $livre . PHP_EOL;
}
$livres[0]->rendre();
echo $livres[0] . PHP_EOL;
