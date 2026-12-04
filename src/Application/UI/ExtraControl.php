<?php declare(strict_types=1);

namespace Drago\Application\UI;

use Nette\Application\AbortException;
use Nette\Application\UI\Control;
use Nette\Application\UI\Form;
use Nette\Application\UI\Presenter;
use Nette\Application\UI\Template;
use Nette\Bridges\ApplicationLatte\Template as LatteTemplate;
use Nette\Forms\Controls\BaseControl;
use Nette\Localization\Translator;


/** Adds concise helpers for presenter-level actions alongside Control's local methods. */
abstract class ExtraControl extends Control
{
	/** Translator of the control; when null, the one of the presenter is used. */
	public ?Translator $translator = null;


	public function isAjax(): bool
	{
		return $this->getPresenter()
			->isAjax();
	}


	/** Adds a flash message to the presenter rather than this control. */
	public function addFlashMessage(string|\stdClass|\Stringable $message, string $type = Alert::Info): \stdClass
	{
		return $this->getPresenter()
			->flashMessage($message, $type);
	}


	/** Marks a presenter snippet for redraw rather than a snippet in this control. */
	public function addRedraw(?string $snippet = null, bool $redraw = true): void
	{
		$this->getPresenter()
			->redrawControl($snippet, $redraw);
	}


	/**
	 * Redirects the presenter and forwards the same arguments as Nette's redirect().
	 *
	 * @throws AbortException
	 */
	public function addRedirect(string $destination, mixed ...$args): void
	{
		$this->getPresenter()
			->redirect($destination, ...$args);
	}


	public function getFormComponent(Form $form, string $component): ?BaseControl
	{
		$control = $form[$component];
		return $control instanceof BaseControl ? $control : null;
	}


	/**
	 * Gives the template the translator of the control, which TranslatorAdapter sets only to the presenter's;
	 * without one, |translate still works and print the message unchanged.
	 */
	protected function createTemplate(?string $class = null): Template
	{
		$template = parent::createTemplate($class);
		if ($template instanceof LatteTemplate) {
			$template->setTranslator($this->getTranslator());
		}

		return $template;
	}


	/** Returns the translator of the control, otherwise the one of the presenter (getTranslator() of TranslatorAdapter). */
	protected function getTranslator(): ?Translator
	{
		if ($this->translator !== null) {
			return $this->translator;
		}

		$presenter = $this->lookup(Presenter::class, throw: false);
		$translator = $presenter !== null && method_exists($presenter, 'getTranslator')
			? $presenter->getTranslator()
			: null;

		return $translator instanceof Translator ? $translator : null;
	}


	/** Translates a message, formatting its parameters when no translator is configured. */
	protected function translate(string $message, string|int ...$parameters): string
	{
		$translator = $this->getTranslator();
		if ($translator !== null) {
			return (string) $translator->translate($message, ...$parameters);
		}

		return $parameters === [] ? $message : vsprintf($message, $parameters);
	}
}
