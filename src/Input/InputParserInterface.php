<?php
declare(strict_types=1);

namespace Galaxy\Routing\Input;

interface InputParserInterface
{
    public function parseRouteKey(mixed $input): ?array;
}
