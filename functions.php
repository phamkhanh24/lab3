<?php
// functions.php

/**
 * Tìm số lớn nhất trong hai số
 * @param float $a
 * @param float $b
 * @return float
 */
function max2($a, $b) {
    return $a > $b ? $a : $b;
}

/**
 * Tìm số nhỏ nhất trong hai số
 * @param float $a
 * @param float $b
 * @return float
 */
function min2($a, $b) {
    return $a < $b ? $a : $b;
}

/**
 * Kiểm tra số nguyên tố
 * @param int $n
 * @return bool
 */
function isPrime(int $n): bool {
    if ($n < 2) {
        return false;
    }
    if ($n == 2) {
        return true;
    }
    if ($n % 2 == 0) {
        return false;
    }
    for ($i = 3; $i * $i <= $n; $i += 2) {
        if ($n % $i == 0) {
            return false;
        }
    }
    return true;
}

/**
 * Tính giai thừa
 * @param int $n
 * @return int|null Trả về null nếu n < 0
 */
function factorial(int $n) {
    if ($n < 0) {
        return null;
    }
    if ($n == 0 || $n == 1) {
        return 1;
    }
    $result = 1;
    for ($i = 2; $i <= $n; $i++) {
        $result *= $i;
    }
    return $result;
}

/**
 * Tìm ước chung lớn nhất (GCD) sử dụng thuật toán Euclid
 * @param int $a
 * @param int $b
 * @return int
 */
function gcd(int $a, int $b): int {
    $a = abs($a);
    $b = abs($b);
    while ($b != 0) {
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }
    return $a;
}
?>


