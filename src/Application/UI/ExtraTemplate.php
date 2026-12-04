<?php declare(strict_types=1);

namespace Drago\Application\UI;

use Nette\Application\UI\Control;
use Nette\Application\UI\Presenter;
use Nette\Bridges\ApplicationLatte\Template;
use Nette\Security\User;
use stdClass;


/**
 * Base of the template classes of a project with the default variables of Nette, a copy of DefaultTemplate, which is
 * final; Nette fills a default variable only into a property the template class declares.
 */
abstract class ExtraTemplate extends Template
{
	public Presenter $presenter;
	public Control $control;
	public User $user;
	public string $baseUrl;
	public string $basePath;

	/** @var array<int, stdClass> */
	public array $flashes = [];
}
