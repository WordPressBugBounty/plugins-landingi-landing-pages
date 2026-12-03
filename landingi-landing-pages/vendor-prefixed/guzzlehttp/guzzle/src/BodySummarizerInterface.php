<?php

namespace Landingi\Wordpress\Vendor\GuzzleHttp;

use Landingi\Wordpress\Vendor\Psr\Http\Message\MessageInterface;

interface BodySummarizerInterface
{
    /**
     * Returns a summarized message body.
     */
    public function summarize(MessageInterface $message): ?string;
}
