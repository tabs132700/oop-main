<?php
namespace OOPWebshop;

class Game extends Product {
    private string $genre;
    private string $requirements;

    public function __construct(string $name, float $purchasePrice, float $vat, string $description, string $genre, string $requirements) {
        parent::__construct($name, $purchasePrice, $vat, $description);
        $this->genre = $genre;
        $this->requirements = $requirements;
        $this->setCategory("Game");
    }

    public function getGenre(): string {
        return $this->genre;
    }

    public function setGenre(string $genre): void {
        $this->genre = $genre;
    }

    public function getRequirements(): string {
        return $this->requirements;
    }

    public function setRequirements(string $requirements): void {
        $this->requirements = $requirements;
    }

    public function getInfo(): string {
        return "Genre: " . $this->genre . "<br>Requirements: " . $this->requirements;
    }
}
