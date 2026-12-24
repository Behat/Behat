<?php

namespace Behat\Tests\Definition\Search;

use Behat\Behat\Definition\Call\Given;
use Behat\Behat\Definition\Definition;
use Behat\Behat\Definition\DefinitionRepository;
use Behat\Behat\Definition\Exception\AmbiguousMatchException;
use Behat\Behat\Definition\Pattern\PatternTransformer;
use Behat\Behat\Definition\Pattern\Policy\TurnipPatternPolicy;
use Behat\Behat\Definition\Search\RepositorySearchEngine;
use Behat\Behat\Definition\SearchResult;
use Behat\Behat\Definition\Translator\DefinitionTranslator;
use Behat\Behat\Definition\Translator\Translator;
use Behat\Gherkin\Node\FeatureNode;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Gherkin\Node\StepNode;
use Behat\Testwork\Argument\MixedArgumentOrganiser;
use Behat\Testwork\Environment\EnvironmentManager;
use Behat\Testwork\Environment\Reader\EnvironmentReader;
use Behat\Testwork\Environment\StaticEnvironment;
use Behat\Testwork\Suite\GenericSuite;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Translation\Loader\ArrayLoader;

final class RepositorySearchEngineTest extends TestCase
{
    /**
     * @var list<Definition>
     */
    private array $definitions = [];

    private Translator $translator;

    private RepositorySearchEngine $engine;

    protected function setUp(): void
    {
        $reader = $this->createStub(EnvironmentReader::class);
        $reader->method('supportsEnvironment')->willReturn(true);
        $reader->method('readEnvironmentCallees')->willReturnCallback(fn (): array => $this->definitions);
        $environmentManager = new EnvironmentManager();
        $environmentManager->registerEnvironmentReader($reader);

        $patternTransformer = new PatternTransformer();
        $patternTransformer->registerPatternPolicy(new TurnipPatternPolicy());

        $this->translator = new Translator('en');
        $this->translator->addLoader('array', new ArrayLoader());

        $this->engine = new RepositorySearchEngine(
            new DefinitionRepository($environmentManager),
            $patternTransformer,
            new DefinitionTranslator($this->translator),
            new MixedArgumentOrganiser(),
        );
    }

    public function testItFindsTheSameDefinitionWhenAStepIsRepeated(): void
    {
        $apples = new Given('I have :count apples', static function ($count): void {});
        $this->provideDefinitions($apples, new Given('I have :count pears', static function ($count): void {}));

        $this->assertSame($apples, $this->search('I have 3 apples')?->getMatchedDefinition());
        $this->assertSame($apples, $this->search('I have 3 apples')?->getMatchedDefinition());
    }

    public function testItOrganisesTheArgumentsOfEachRepeatedStep(): void
    {
        $this->provideDefinitions(new Given('I have:', static function (PyStringNode $list): void {}));

        $first = new PyStringNode(['apples'], 1);
        $second = new PyStringNode(['pears'], 1);

        $this->assertSame([$first], $this->search('I have:', argument: $first)?->getMatchedArguments());
        $this->assertSame([$second], $this->search('I have:', argument: $second)?->getMatchedArguments());
    }

    public function testItReportsAnAmbiguousStepEveryTime(): void
    {
        $this->provideDefinitions(
            new Given('I have :count apples', static function ($count): void {}),
            new Given('I have 3 :fruit', static function ($fruit): void {}),
        );

        for ($attempt = 1; $attempt <= 2; ++$attempt) {
            try {
                $this->search('I have 3 apples');
                $this->fail("Search $attempt should have been ambiguous");
            } catch (AmbiguousMatchException $e) {
                $this->assertStringContainsString('Ambiguous match of "I have 3 apples"', $e->getMessage());
            }
        }
    }

    public function testItSearchesAgainWhenTheEnvironmentProvidesOtherDefinitions(): void
    {
        $this->provideDefinitions();
        $this->assertNull($this->search('I have 3 apples'));

        $first = new Given('I have :count apples', static function ($count): void {});
        $this->provideDefinitions($first);
        $this->assertSame($first, $this->search('I have 3 apples')?->getMatchedDefinition());

        $second = new Given('I have :count apples', static function ($count): void {});
        $this->provideDefinitions($second);
        $this->assertSame($second, $this->search('I have 3 apples')?->getMatchedDefinition());
    }

    public function testItSearchesTheSameTextSeparatelyInEachLanguageAndSuite(): void
    {
        $this->provideDefinitions(new Given('I have :count apples', static function ($count): void {}));
        $this->translator->addResource('array', ['I have :count apples' => "J'ai :count pommes"], 'fr', 'fruits');

        $this->assertNull($this->search("J'ai 3 pommes", language: 'en'));
        $this->assertNotNull($this->search("J'ai 3 pommes", language: 'fr'));
        $this->assertNull($this->search("J'ai 3 pommes", language: 'fr', suite: 'vegetables'));
    }

    private function provideDefinitions(Definition ...$definitions): void
    {
        $this->definitions = array_values($definitions);
    }

    private function search(
        string $text,
        string $language = 'en',
        string $suite = 'fruits',
        ?PyStringNode $argument = null,
    ): ?SearchResult {
        $step = new StepNode('Given', $text, $argument instanceof PyStringNode ? [$argument] : [], 2);

        return $this->engine->searchDefinition(
            new StaticEnvironment(new GenericSuite($suite, [])),
            new FeatureNode('Fruits', null, [], null, [], 'Feature', $language, '/fruits.feature', 1),
            $step,
        );
    }
}
