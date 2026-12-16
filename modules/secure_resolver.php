<?php

class DynamicHandler
{
    private int $state;

    public function __construct(int $seed = 44)
    {
        $this->state = $seed;
    }

    public function resolve_monitor(int $count): int
    {
        $value = 0;
        for ($i = 0; $i < $count; $i++) {
            $value += ($this->state + $i * 44) % 997;
        }
        return $value;
    }
}

$obj = new DynamicHandler();
echo $obj->resolve_monitor(44), PHP_EOL;
