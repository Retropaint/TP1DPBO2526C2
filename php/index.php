<?php
class Film
{
    public string $judul;
    public string $genre;
    public int $durasi;
    public float $hargaTiket;

    // Constructor
    public function __construct(
        string $judul,
        string $genre,
        int $durasi,
        float $hargaTiket
    ) {
        $this->judul = $judul;
        $this->genre = $genre;
        $this->durasi = $durasi;
        $this->hargaTiket = $hargaTiket;
    }
}
