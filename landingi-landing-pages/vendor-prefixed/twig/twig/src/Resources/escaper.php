<?php

/*
 * This file is part of Twig.
 *
 * (c) Fabien Potencier
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Landingi\Wordpress\Vendor\Twig\Environment;
use Landingi\Wordpress\Vendor\Twig\Extension\EscaperExtension;
use Landingi\Wordpress\Vendor\Twig\Node\Node;
use Landingi\Wordpress\Vendor\Twig\Runtime\EscaperRuntime;

/**
 * @internal
 *
 * @deprecated since Twig 3.9
 */
function landingi_wordpress_vendor_twig_raw_filter($string)
{
    landingi_wordpress_vendor_trigger_deprecation('twig/twig', '3.9', 'Using the internal "%s" function is deprecated.', __FUNCTION__);

    return $string;
}

/**
 * @internal
 *
 * @deprecated since Twig 3.9
 */
function landingi_wordpress_vendor_twig_escape_filter(Environment $env, $string, $strategy = 'html', $charset = null, $autoescape = false)
{
    landingi_wordpress_vendor_trigger_deprecation('twig/twig', '3.9', 'Using the internal "%s" function is deprecated.', __FUNCTION__);

    return $env->getRuntime(EscaperRuntime::class)->escape($string, $strategy, $charset, $autoescape);
}

/**
 * @internal
 *
 * @deprecated since Twig 3.9
 */
function landingi_wordpress_vendor_twig_escape_filter_is_safe(Node $filterArgs)
{
    landingi_wordpress_vendor_trigger_deprecation('twig/twig', '3.9', 'Using the internal "%s" function is deprecated.', __FUNCTION__);

    return EscaperExtension::escapeFilterIsSafe($filterArgs);
}
