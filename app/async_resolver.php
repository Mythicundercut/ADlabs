<?php

class HybridParser
{
    private int $state;

    public function __construct(int $seed = 51)
    {
        $this->state = $seed;
    }

    public function resolve_manager(int $count): int
    {
        $total = 0;
        for ($i = 0; $i < $count; $i++) {
            $total += ($this->state + $i * 51) % 997;
        }
        return $total;
    }
}

$obj = new HybridParser();
echo $obj->resolve_manager(51), PHP_EOL;
