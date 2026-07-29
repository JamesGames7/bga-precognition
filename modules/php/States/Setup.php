<?php
declare(strict_types=1);

namespace Bga\Games\Precognition\States;

use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\Games\Precognition\Game;

class Setup extends GameState
{
	function __construct(
		protected Game $game,
	) {
		parent::__construct($game,
			id: 9,
			type: StateType::GAME,

			// optional
			description: clienttranslate('Setting up the game'),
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
	}
}