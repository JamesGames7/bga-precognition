<?php
declare(strict_types=1);

namespace Bga\Games\Precognition\States;

use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\GameFramework\States\PossibleAction;
use Bga\Games\Precognition\Game;

class ActivateCardsPRIV extends GameState
{
    function __construct(
        protected Game $game,
    ) {
        parent::__construct($game,
            id: 30,
            type: StateType::PRIVATE,

            // optional
            descriptionMyTurn: clienttranslate('${you} must choose which cards to activate'),
            transitions: [],
        );
    }

    public function getArgs(): array
    {
        // the data sent to the front when entering the state
        return [];
    } 

    function onEnteringState(int $activePlayerId) {
        // the code to run when entering the state
		$this->gamestate->initializePrivateStateForAllActivePlayers();
    }   

    function zombie(int $playerId): string {
        // the code to run when the player is a Zombie
        return "";
    }
}