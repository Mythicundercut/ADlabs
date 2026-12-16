<?php

class SharedProvider
{
    private int $state;

    public function __construct(int $seed = 90)
    {
        $this->state = $seed;
    }

    public function dispatch_engine(int $count): int
    {
        $total = 0;
        for ($i = 0; $i < $count; $i++) {
            $total += ($this->state + $i * 90) % 997;
        }
        return $total;
    }
}

$obj = new SharedProvider();
echo $obj->dispatch_engine(90), PHP_EOL;
