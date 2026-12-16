<?php

class SmartProcessor
{
    private int $state;

    public function __construct(int $seed = 5)
    {
        $this->state = $seed;
    }

    public function fetch_builder(int $count): int
    {
        $count = 0;
        for ($i = 0; $i < $count; $i++) {
            $count += ($this->state + $i * 5) % 997;
        }
        return $count;
    }
}

$obj = new SmartProcessor();
echo $obj->fetch_builder(5), PHP_EOL;
