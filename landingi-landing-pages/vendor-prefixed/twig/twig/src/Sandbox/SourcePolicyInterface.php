<?php

/*
 * This file is part of Twig.
 *
 * (c) Fabien Potencier
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Landingi\Wordpress\Vendor\Twig\Sandbox;

use Landingi\Wordpress\Vendor\Twig\Source;

/**
 * Interface for a class that can optionally enable the sandbox mode based on a template's Landingi\Wordpress\Vendor\Twig\Source.
 *
 * @author Yaakov Saxon
 */
interface SourcePolicyInterface
{
    public function enableSandbox(Source $source): bool;
}
