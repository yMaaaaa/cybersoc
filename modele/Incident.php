<?php
Class Incident {
    private ?int $id;
    private string $titre;
    private string $categorie;
    private string $gravite;
    private string $dateDetection;
    private string $statut;

    public function __construct(?int $id, string $titre, string $categorie, string $gravite, string $dateDetection, string $statut){
        $this->id = $id;
        $this->titre = $titre;
        $this->categorie = $categorie;
        $this->gravite = $gravite;
        $this->dateDetection = $dateDetection;
        $this->statut = $statut;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getTitre(): string {
        return $this->titre;
    }

    public function getCategorie(): string {
        return $this->categorie;
    }

    public function getGravite(): string {
        return $this->gravite;
    }

    public function getDateDetection(): string {
        return $this->dateDetection;
    }

    public function getStatut(): string {
        return $this->statut;
    }

    public function setStatut(string $statut){
        $this->statut = $statut;
    }

    public function setId(?int $id){
        $this->id = $id;
    }
}