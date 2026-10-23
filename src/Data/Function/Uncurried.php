<?php

$mkFn0 = function ($fn) {
    return function () use ($fn) {
        return $fn(null);
    };
};
$mkFn2 = function ($fn) {
    return function ($a0, $a1) use ($fn) {
        return $fn($a0, $a1);
    };
};
$mkFn3 = function ($fn) {
    return function ($a0, $a1, $a2) use ($fn) {
        return $fn($a0, $a1)($a2);
    };
};
$mkFn4 = function ($fn) {
    return function ($a0, $a1, $a2, $a3) use ($fn) {
        return $fn($a0, $a1)($a2)($a3);
    };
};
$mkFn5 = function ($fn) {
    return function ($a0, $a1, $a2, $a3, $a4) use ($fn) {
        return $fn($a0, $a1)($a2)($a3)($a4);
    };
};
$mkFn6 = function ($fn) {
    return function ($a0, $a1, $a2, $a3, $a4, $a5) use ($fn) {
        return $fn($a0, $a1)($a2)($a3)($a4)($a5);
    };
};
$mkFn7 = function ($fn) {
    return function ($a0, $a1, $a2, $a3, $a4, $a5, $a6) use ($fn) {
        return $fn($a0, $a1)($a2)($a3)($a4)($a5)($a6);
    };
};
$mkFn8 = function ($fn) {
    return function ($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7) use ($fn) {
        return $fn($a0, $a1)($a2)($a3)($a4)($a5)($a6)($a7);
    };
};
$mkFn9 = function ($fn) {
    return function ($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8) use ($fn) {
        return $fn($a0, $a1)($a2)($a3)($a4)($a5)($a6)($a7)($a8);
    };
};
$mkFn10 = function ($fn) {
    return function ($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8, $a9) use ($fn) {
        return $fn($a0, $a1)($a2)($a3)($a4)($a5)($a6)($a7)($a8)($a9);
    };
};
$runFn0 = function ($fn) {
    return $fn();
};
$runFn2 = function ($fn, $a0, $a1) {
    return $fn($a0, $a1);
};
$runFn3 = function ($fn, $a0, $a1, $a2) {
    return $fn($a0, $a1, $a2);
};
$runFn4 = function ($fn, $a0, $a1, $a2, $a3) {
    return $fn($a0, $a1, $a2, $a3);
};
$runFn5 = function ($fn, $a0, $a1, $a2, $a3, $a4) {
    return $fn($a0, $a1, $a2, $a3, $a4);
};
$runFn6 = function ($fn, $a0, $a1, $a2, $a3, $a4, $a5) {
    return $fn($a0, $a1, $a2, $a3, $a4, $a5);
};
$runFn7 = function ($fn, $a0, $a1, $a2, $a3, $a4, $a5, $a6) {
    return $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6);
};
$runFn8 = function ($fn, $a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7) {
    return $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7);
};
$runFn9 = function ($fn, $a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8) {
    return $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8);
};
$runFn10 = function ($fn, $a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8, $a9) {
    return $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8, $a9);
};
$exports['mkFn0'] = $mkFn0;
$exports['runFn0'] = $runFn0;
$exports['mkFn2'] = $mkFn2;
$exports['runFn2'] = $runFn2;
$exports['mkFn3'] = $mkFn3;
$exports['runFn3'] = $runFn3;
$exports['mkFn4'] = $mkFn4;
$exports['runFn4'] = $runFn4;
$exports['mkFn5'] = $mkFn5;
$exports['runFn5'] = $runFn5;
$exports['mkFn6'] = $mkFn6;
$exports['runFn6'] = $runFn6;
$exports['mkFn7'] = $mkFn7;
$exports['runFn7'] = $runFn7;
$exports['mkFn8'] = $mkFn8;
$exports['runFn8'] = $runFn8;
$exports['mkFn9'] = $mkFn9;
$exports['runFn9'] = $runFn9;
$exports['mkFn10'] = $mkFn10;
$exports['runFn10'] = $runFn10;
return $exports;
