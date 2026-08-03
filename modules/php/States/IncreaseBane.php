<?php
declare(strict_types=1);

namespace Bga\Games\Precognition\States;

use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\GameFramework\States\PossibleAction;
use Bga\Games\Precognition\Game;

class IncreaseBane extends GameState
{
	function __construct(
		protected Game $game,
	) {
		parent::__construct($game,
			id: 40,
			type: StateType::GAME,

			// optional
			description: clienttranslate('Players increase their bane levels'),
			transitions: ["" => LowerBane::class], // LINK /Users/connor/Documents/Coding/BGA/Precognition/modules/php/States/LowerBane.php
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
}