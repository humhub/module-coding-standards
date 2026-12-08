<?php

namespace HumHubUtils\RectorRules;

use PhpParser\Node;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use Rector\Rector\AbstractRector;
use Symplify\RuleDocGenerator\ValueObject\CodeSample\CodeSample;
use Symplify\RuleDocGenerator\ValueObject\RuleDefinition;

/**
 * Since HumHub 1.20 a badge is named by what it means (`neutral()`, `success()`, `info()`, `warning()`, `danger()`).
 * The Bootstrap colours `primary()`, `secondary()`, `accent()`, `light()` and `dark()` are deprecated and render like
 * `neutral()`, so this rewrites them to `neutral()` without a visible change. Only in a module that requires
 * HumHub 1.20 or later: `neutral()` does not exist before.
 */
final class BadgeColorToNeutralRector extends AbstractRector
{
    private const BADGE_CLASS = 'humhub\widgets\bootstrap\Badge';
    private const DEPRECATED_COLORS = ['primary', 'secondary', 'accent', 'light', 'dark'];
    private const MIN_HUMHUB_VERSION = '1.20';

    private static ?bool $moduleSupportsNeutral = null;

    public function getNodeTypes(): array
    {
        return [StaticCall::class];
    }

    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition(
            'Replace the deprecated Bootstrap colours of a badge by Badge::neutral() (HumHub 1.20+)',
            [
                new CodeSample(
                    <<<'CODE'
Badge::light(Yii::t('ExampleModule.base', 'Disabled'));
CODE
                    ,
                    <<<'CODE'
Badge::neutral(Yii::t('ExampleModule.base', 'Disabled'));
CODE,
                ),
            ],
        );
    }

    /**
     * @param StaticCall $node
     */
    public function refactor(Node $node): ?Node
    {
        if (!$node->name instanceof Identifier
            || !in_array($node->name->toLowerString(), self::DEPRECATED_COLORS, true)
            || !$this->isName($node->class, self::BADGE_CLASS)
            || !self::moduleSupportsNeutral()
        ) {
            return null;
        }

        $node->name = new Identifier('neutral');

        return $node;
    }

    /**
     * Whether the module in the working directory requires HumHub 1.20 or later (`humhub.minVersion` of its
     * module.json)
     */
    private static function moduleSupportsNeutral(): bool
    {
        if (self::$moduleSupportsNeutral === null) {
            $moduleJsonPath = getcwd() . '/module.json';
            $moduleJson = is_file($moduleJsonPath) ? json_decode((string)file_get_contents($moduleJsonPath), true) : null;
            $minVersion = (string)($moduleJson['humhub']['minVersion'] ?? '0');
            // A beta such as 1.20-beta.1 counts as 1.20
            $minVersion = preg_replace('/-.*$/', '', $minVersion);

            self::$moduleSupportsNeutral = version_compare($minVersion, self::MIN_HUMHUB_VERSION, '>=');
        }

        return self::$moduleSupportsNeutral;
    }
}
