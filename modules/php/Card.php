<?php
namespace Bga\Games\Precognition;

class Card {
    public Resource $resource;
    public int $gained;
    public Resource $bonusResource;
    public int $bonusGained;
    public int $bane;
    public int $humanCost;
    public int $season;
    public int $pos;

    public function __construct(Resource $resource, int $gained, Resource $bonusResource, int $bonusGained, int $bane, int $humanCost, int $season, int $pos) {
        $this->resource = $resource;
        $this->gained = $gained;
        $this->bonusResource = $bonusResource;
        $this->bonusGained = $bonusGained;
        $this->bane = $bane;
        $this->humanCost = $humanCost;
        $this->season = $season;
        $this->pos = $pos;
    }
}

enum Resource: string {
    case Food = "Food";
    case Human = "Human";
    case Battery = "Battery";
    case Ymune = "Ymune";
    case Doctor = "Doctor";
    case Protector = "Protector";
}