<?php
namespace OOPWebshop;

abstract class Product {
    // Properties
    private string $name;
    private float $purchasePrice;
    private float $vat;
    private string $description;
    private string $category;

    // Constructor
    public function __construct(string $name, float $purchasePrice, float $vat, string $description) {
        $this->name = $name;
        $this->purchasePrice = $purchasePrice;
        $this->vat = $vat;
        $this->description = $description;
    }

    // Getters & setters
    public function getName(): string {
        return $this->name;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function getPurchasePrice(): float {
        return $this->purchasePrice;
    }

    public function setPurchasePrice(float $purchasePrice): void {
        $this->purchasePrice = $purchasePrice;
    }

    public function getVat(): float {
        return $this->vat;
    }

    public function setVat(float $vat): void {
        $this->vat = $vat;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function getCategory(): string {
        return $this->category;
    }

    protected function setCategory(string $category): void {
        $this->category = $category;
    }

    // Calculate selling price
    public function getSellingPrice(): float {
        $profit = $this->purchasePrice * 0.5; // +50% profit
        return $this->purchasePrice + $profit + $this->vat;
    }

    // Abstract method: must be implemented by children
    abstract public function getInfo(): string;
}
