<?php
declare(strict_types=1);

namespace Bga\Games\Precognition\States;

use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\GameFramework\States\PossibleAction;
use Bga\Games\Precognition\Game;

class LowerBane extends GameState
{
	function __construct(
		protected Game $game,
	) {
		parent::__construct($game,
			id: 41,
			type: StateType::MULTIPLE_ACTIVE_PLAYER,

			// optional
			description: clienttranslate('Players are choosing whether or not to lower bane'),
			descriptionMyTurn: '',
			transitions: ["" => LoseHumans::class], // LINK /Users/connor/Documents/Coding/BGA/Precognition/modules/php/States/LoseHumans.php
			initialPrivate: LowerBanePRIV::class
		);
	}

	public function getArgs(): array
	{
		// the data sent to the front when entering the state
		return [];
	} 

	function onEnteringState(int $activePlayerId) {
		// the code to run when entering the state
	}   

	function zombie(int $playerId): string {
		// the code to run when the player is a Zombie
		return "";
	}
}