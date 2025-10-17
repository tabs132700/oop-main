<?php
namespace OOPWebshop;

class Film extends Product {
    private string $quality;

    public function __construct(string $name, float $purchasePrice, float $vat, string $description, string $quality) {
        parent::__construct($name, $purchasePrice, $vat, $description);
        $this->quality = $quality;
        $this->setCategory("Film");
    }

    public function getQuality(): string {
        return $this->quality;
    }

    public function setQuality(string $quality): void {
        $this->quality = $quality;
    }

    public function getInfo(): string {
        return "Quality: " . $this->quality;
    }
}
