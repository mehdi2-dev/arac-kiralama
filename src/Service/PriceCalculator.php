<?php


namespace App\Service;

class PriceCalculator
{
    private const SECONDS_PER_DAY = 24 * 3600;
    private const TOLERANCE_SECONDS = 2 * 3600;  

    public function countDays(\DateTimeImmutable $startAt, \DateTimeImmutable $endAt): int
    {
        $seconds = $endAt->getTimestamp() - $startAt->getTimestamp();
        $days = intdiv($seconds, self::SECONDS_PER_DAY);
        $remaining = $seconds % self::SECONDS_PER_DAY;
        if ($remaining > self::TOLERANCE_SECONDS) {
            $days++;
        }

        return max(1, $days);
    }

    public function discountRate(int $days, int $completedRentals): int
    {
        if ($days >= 30) {
            return 20;
        }

        if ($days >= 7 || $completedRentals >= 5) {
            return 10;
        }

        return 0;
    }

        public function calculatePrice(string $dailyRate, int $days, int $discountRate): string
    {
        $subtotal = bcmul($dailyRate, (string) $days, 2);
        $discount = bcdiv(bcmul($subtotal, (string) $discountRate, 2), '100', 2);
        return bcsub($subtotal, $discount, 2);
    }
}