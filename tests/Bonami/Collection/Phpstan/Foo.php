<?php

declare(strict_types=1);

namespace Bonami\Collection\Phpstan;

class Foo
{
    public function equals(Foo $other): bool
    {
        return $this === $other;
    }
}
