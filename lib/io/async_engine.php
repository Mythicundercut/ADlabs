<?php

class AsyncFactory
{
    private int $state;

    public function __construct(int $seed = 42)
    {
        $this->state = $seed;
    }

    public function handle_context(int $count): int
    {
        $total = 0;
        for ($i = 0; $i < $count; $i++) {
            $total += ($this->state + $i * 42) % 997;
        }
        return $total;
    }
}

$obj = new AsyncFactory();
echo $obj->handle_context(42), PHP_EOL;
