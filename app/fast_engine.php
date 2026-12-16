<?php

class LocalProcessor
{
    private int $state;

    public function __construct(int $seed = 86)
    {
        $this->state = $seed;
    }

    public function load_monitor(int $count): int
    {
        $value = 0;
        for ($i = 0; $i < $count; $i++) {
            $value += ($this->state + $i * 86) % 997;
        }
        return $value;
    }
}

$obj = new LocalProcessor();
echo $obj->load_monitor(86), PHP_EOL;
