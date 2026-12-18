<?php

declare(strict_types=1);

namespace Bonami\Collection\Phpstan;

class FooHolder
{
    private ?Foo $foo;

    public function __construct(?Foo $foo)
    {
        $this->foo = $foo;
    }

    public function getFoo(): ?Foo
    {
        return $this->foo;
    }

    public function holds(Foo $foo): bool
    {
        return $this->foo === $foo;
    }
}
