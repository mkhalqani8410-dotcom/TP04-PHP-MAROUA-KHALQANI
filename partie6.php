<?php
// 6.1
class Animal {
    public function manger(): void {
        echo "Je mange." . PHP_EOL;
    }
}

class Chien extends Animal {
    public function aboyer(): void {
        echo "Wouf !" . PHP_EOL;
    }
}

class Chat extends Animal {
    public function miauler(): void {
        echo "Miaou !" . PHP_EOL;
    }
}

$c = new Chien();
$c->manger();
$c->aboyer();
(new Chat())->miauler();

// 6.3
class Produit {
    public function __construct(public readonly string $reference) {}
}
echo (new Produit("REF-001"))->reference . PHP_EOL;

// 6.2 et 6.4
class Personne {
    public function __construct(
        protected string $nom,
        protected string $prenom,
        private string $dateNaissance
    ) {}

    private function getAge(): int {
        return (new DateTime($this->dateNaissance))->diff(new DateTime())->y;
    }

    public function __toString(): string {
        return "{$this->prenom} {$this->nom} ({$this->getAge()} ans)";
    }
}

class Etudiant extends Personne {
    private string $cne;

    public function __construct(string $nom, string $prenom, string $dateNaissance, string $cne) {
        parent::__construct($nom, $prenom, $dateNaissance);
        $this->cne = $cne;
    }

    public function getCne(): string {
        return $this->cne;
    }

    public function __toString(): string {
        return parent::__toString() . " - CNE : " . $this->cne;
    }
}

$etudiants = [];
$etudiants[] = new Etudiant("Hachimi", "Sara", "2004-05-14", "R100000001");
$etudiants[] = new Etudiant("Alami", "Omar", "2003-09-02", "R100000002");
$etudiants[] = new Etudiant("Bennani", "Lina", "2005-01-20", "R100000003");
$etudiants[] = new Etudiant("Idrissi", "Adam", "2004-11-30", "R100000004");
$etudiants[] = new Etudiant("Tazi", "Amine", "2002-07-08", "R100000005");

foreach ($etudiants as $e) {
    echo $e . PHP_EOL;
}
