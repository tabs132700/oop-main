<?php
namespace OOPWebshop;

class Music extends Product {
    private string $artist;
    private array $tracks;

    public function __construct(string $name, float $purchasePrice, float $vat, string $description, string $artist, array $tracks) {
        parent::__construct($name, $purchasePrice, $vat, $description);
        $this->artist = $artist;
        $this->tracks = $tracks;
        $this->setCategory("Music");
    }

    public function getArtist(): string {
        return $this->artist;
    }

    public function setArtist(string $artist): void {
        $this->artist = $artist;
    }

    public function getTracks(): array {
        return $this->tracks;
    }

    public function setTracks(array $tracks): void {
        $this->tracks = $tracks;
    }

    public function getInfo(): string {
        return "Artist: " . $this->artist . "<br>Tracks: " . implode(", ", $this->tracks);
    }
}
