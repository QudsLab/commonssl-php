<?php

declare(strict_types=1);

namespace QudsLab\CommonSSL;

/** A non-zero return code of a CommonSSL call. */
final class CommonSSLException extends \RuntimeException
{
    public function __construct(int $code, string $message)
    {
        parent::__construct("commonssl error $code: $message", $code);
    }
}
