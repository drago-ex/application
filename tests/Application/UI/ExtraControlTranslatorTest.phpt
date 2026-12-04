<?php declare(strict_types=1);

/**
 * Test: Drago\Application\UI\ExtraControl takes the translator of the presenter
 */

use Drago\Application\UI\ExtraControl;
use Nette\Application\UI\Presenter;
use Nette\Bridges\ApplicationLatte\LatteFactory;
use Nette\Bridges\ApplicationLatte\Template;
use Nette\Bridges\ApplicationLatte\TemplateFactory;
use Nette\Http;
use Nette\Localization\Translator;
use Tester\Assert;

require __DIR__ . '/../../bootstrap.php';


class PrefixTranslator implements Translator
{
	public function __construct(
		private readonly string $prefix,
	) {
	}


	public function translate(string|Stringable $message, mixed ...$parameters): string
	{
		return vsprintf($this->prefix . (string) $message, $parameters);
	}
}


class TranslatingControl extends ExtraControl
{
	public function testTranslate(string $message, string|int ...$parameters): string
	{
		return $this->translate($message, ...$parameters);
	}
}


class TranslatorPresenter extends Presenter
{
	public function __construct(
		private readonly ?Translator $translator,
	) {
		parent::__construct();
	}


	public function getTranslator(): ?Translator
	{
		return $this->translator;
	}
}


function attachControl(?Translator $translator): TranslatingControl
{
	$latteFactory = new class implements LatteFactory {
		public function create(?Nette\Application\UI\Control $control = null): Latte\Engine
		{
			return new Latte\Engine;
		}
	};

	$presenter = new TranslatorPresenter($translator);
	$request = new Http\Request(new Http\UrlScript('http://localhost/'));
	$response = new Http\Response;
	$presenter->injectPrimary($request, $response, templateFactory: new TemplateFactory($latteFactory));

	$control = new TranslatingControl;
	$presenter->addComponent($control, 'control');
	return $control;
}


function renderTranslated(TranslatingControl $control): string
{
	$template = $control->getTemplate();
	assert($template instanceof Template);
	$template->getLatte()->setLoader(new Latte\Loaders\StringLoader(['page' => "{='Hello'|translate}"]));
	return $template->renderToString('page');
}


test('A control without its translator takes the one of the presenter', function () {
	$control = attachControl(new PrefixTranslator('presenter:'));

	Assert::same('presenter:Hello John', $control->testTranslate('Hello %s', 'John'));
	Assert::same('presenter:Hello', renderTranslated($control));
});


test('The translator of the control wins over the one of the presenter', function () {
	$control = attachControl(new PrefixTranslator('presenter:'));
	$control->translator = new PrefixTranslator('control:');

	Assert::same('control:Hello', $control->testTranslate('Hello'));
	Assert::same('control:Hello', renderTranslated($control));
});


test('Without any translator the message is returned and formatted', function () {
	$control = attachControl(null);

	Assert::same('Items: 5', $control->testTranslate('Items: %d', 5));
	Assert::same('Hello', renderTranslated($control));
});
