interface PrecognitionPlayer extends Player {
    // any information you add on each result['players']
}

interface PrecognitionGamedatas extends Gamedatas<PrecognitionPlayer> {
    // Add here variables you set up in getAllDatas
}

/*
 * Describe here the types for your state args
 */
interface PlayerTurnArgs {
    
}

/*
 * Describe here the types for your notif args
 */