<?php

/*
 * This file is part of Twig.
 *
 * (c) Fabien Potencier
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Landingi\Wordpress\Vendor\Twig\Node\Expression\Filter;

use Landingi\Wordpress\Vendor\Twig\Attribute\FirstClassTwigCallableReady;
use Landingi\Wordpress\Vendor\Twig\Compiler;
use Landingi\Wordpress\Vendor\Twig\Node\EmptyNode;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\AbstractExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\ConstantExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Expression\FilterExpression;
use Landingi\Wordpress\Vendor\Twig\Node\Node;
use Landingi\Wordpress\Vendor\Twig\TwigFilter;

/**
 * @author Fabien Potencier <fabien@symfony.com>
 */
class RawFilter extends FilterExpression
{
    /**
     * @param AbstractExpression $node
     */
    #[FirstClassTwigCallableReady]
    public function __construct(Node $node, TwigFilter|ConstantExpression|null $filter = null, ?Node $arguments = null, int $lineno = 0)
    {
        if (!$node instanceof AbstractExpression) {
            landingi_wordpress_vendor_trigger_deprecation('twig/twig', '3.15', 'Not passing a "%s" instance to the "node" argument of "%s" is deprecated ("%s" given).', AbstractExpression::class, static::class, \get_class($node));
        }

        parent::__construct($node, $filter ?: new TwigFilter('raw', null, ['is_safe' => ['all']]), $arguments ?: new EmptyNode(), $lineno ?: $node->getTemplateLine());
    }

    public function compile(Compiler $compiler): void
    {
        $compiler->subcompile($this->getNode('node'));
    }
}
