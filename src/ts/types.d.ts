interface PrecognitionPlayer extends Player {
    // any information you add on each result['players']
}

interface PrecognitionGamedatas extends Gamedatas<PrecognitionPlayer> {
    // Add here variables you set up in getAllDatas
}

/*
 * Describe here the types for your state args
 */
interface Card {
    bane: number;
    bonusGained: number;
    bonusResource: resource;
    gained: number;
    humanCost: number;
    pos: number;
    resource: resource;
    season: number;
}

type resource = "Food" | "Human" | "Battery" | "Ymune" | "Doctor" | "Protector";

/*
 * Describe here the types for your notif args
 */