<?php declare(strict_types=1);

namespace Drago\Application\UI;

use Nette\HtmlStringable;
use stdClass;


/** Shape of a flash message for {varType} in templates and the IDE; at runtime the messages are stdClass. */
final class Flashes
{
	public string|stdClass|HtmlStringable $message;
	public string $type;
}
