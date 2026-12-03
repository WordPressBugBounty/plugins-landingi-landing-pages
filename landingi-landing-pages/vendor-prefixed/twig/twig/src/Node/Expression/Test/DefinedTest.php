<?php

/*
 * This file is part of Twig.
 *
 * (c) Fabien Potencier
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Landingi\Wordpress\Vendor\Twig\Node\Expression\Test;

use Landingi\Wordpress\Vendor\Twig\Attribute\FirstClassTwigCallableReady;
use Landingi\Wordpress\Vendor\Twig\Compiler;
use Landingi\Wordpress\Vendor\Twig\Error\SyntaxError;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\AbstractExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\ArrayExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\BlockReferenceExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\ConstantExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\FunctionExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\GetAttrExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\MacroReferenceExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\MethodCallExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\TestExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\Variable\ContextVariable;
use Landingi\Wordpress\Vendor\Twig\Node\Node;
use Landingi\Wordpress\Vendor\Twig\TwigTest;

/**
 * Checks if a variable is defined in the current context.
 *
 *    {# defined works with variable names and variable attributes #}
 *    {% if foo is defined %}
 *        {# ... #}
 *    {% endif %}
 *
 * @author Fabien Potencier <fabien@symfony.com>
 */
class DefinedTest extends TestExpression
{
    /**
     * @param AbstractExpression $node
     */
    #[FirstClassTwigCallableReady]
    public function __construct(Node $node, TwigTest|string $name, ?Node $arguments, int $lineno)
    {
        if (!$node instanceof AbstractExpression) {
            landingi_wordpress_vendor_trigger_deprecation('twig/twig', '3.15', 'Not passing a "%s" instance to the "node" argument of "%s" is deprecated ("%s" given).', AbstractExpression::class, static::class, \get_class($node));
        }

        if ($node instanceof ContextVariable) {
            $node->setAttribute('is_defined_test', true);
        } elseif ($node instanceof GetAttrExpression) {
            $node->setAttribute('is_defined_test', true);
            $this->changeIgnoreStrictCheck($node);
        } elseif ($node instanceof BlockReferenceExpression) {
            $node->setAttribute('is_defined_test', true);
        } elseif ($node instanceof MacroReferenceExpression) {
            $node->setAttribute('is_defined_test', true);
        } elseif ($node instanceof FunctionExpression && 'constant' === $node->getAttribute('name')) {
            $node->setAttribute('is_defined_test', true);
        } elseif ($node instanceof ConstantExpression || $node instanceof ArrayExpression) {
            $node = new ConstantExpression(true, $node->getTemplateLine());
        } elseif ($node instanceof MethodCallExpression) {
            $node->setAttribute('is_defined_test', true);
        } else {
            throw new SyntaxError('The "defined" test only works with simple variables.', $lineno);
        }

        if (\is_string($name) && 'defined' !== $name) {
            landingi_wordpress_vendor_trigger_deprecation('twig/twig', '3.12', 'Creating a "DefinedTest" instance with a test name that is not "defined" is deprecated.');
        }

        parent::__construct($node, $name, $arguments, $lineno);
    }

    private function changeIgnoreStrictCheck(GetAttrExpression $node): void
    {
        $node->setAttribute('optimizable', false);
        $node->setAttribute('ignore_strict_check', true);

        if ($node->getNode('node') instanceof GetAttrExpression) {
            $this->changeIgnoreStrictCheck($node->getNode('node'));
        }
    }

    public function compile(Compiler $compiler): void
    {
        $compiler->subcompile($this->getNode('node'));
    }
}
