<?php

namespace App\Tests\Service;

use App\Service\PriceCalculator;
use PHPUnit\Framework\TestCase;

class PriceCalculatorTest extends TestCase
{
    public function testThreeFullDaysAreThreeDays(): void
    {
        $calculator = new PriceCalculator();

        $days = $calculator->countDays(
            new \DateTimeImmutable('2027-03-01 10:00'),
            new \DateTimeImmutable('2027-03-04 10:00'),
        );

        $this->assertSame(3, $days);
    }

    public function testSevenDaysGetTenPercentDiscount(): void
    {
        $calculator = new PriceCalculator();

        $rate = $calculator->discountRate(7, 0);

        $this->assertSame(10, $rate);
    }

    public function testOneHourLateIsWithinTolerance(): void
    {
        $calculator = new PriceCalculator();

        $days = $calculator->countDays(
            new \DateTimeImmutable('2027-03-01 10:00'),
            new \DateTimeImmutable('2027-03-04 11:00'),
        );

        $this->assertSame(3, $days);
    }
    
    public function testThreeHoursLateCountsAsExtraDay(): void
    {
        $calculator = new PriceCalculator();

        $days = $calculator->countDays(
            new \DateTimeImmutable('2027-03-01 10:00'),
            new \DateTimeImmutable('2027-03-04 13:00'),
        );

        $this->assertSame(4, $days);
    }

    public function testMinimumOneDay(): void
    {
        $calculator = new PriceCalculator();

        $days = $calculator->countDays(
            new \DateTimeImmutable('2027-03-01 10:00'),
            new \DateTimeImmutable('2027-03-01 11:00'),
        );

        $this->assertSame(1, $days);
    }

    public function testShortRentalHasNoDiscount(): void
    {
        $calculator = new PriceCalculator();

        $rate = $calculator->discountRate(3, 0);

        $this->assertSame(0, $rate);
    }

    public function testThirtyDaysGetTwentyPercent(): void
    {
        $calculator = new PriceCalculator();

        $rate = $calculator->discountRate(30, 0);

        $this->assertSame(20, $rate);
    }

    public function testLoyalCustomerGetsTenPercent(): void
    {
        $calculator = new PriceCalculator();

        $rate = $calculator->discountRate(3, 5);

        $this->assertSame(10, $rate);
    }

    public function testOnlyHighestDiscountApplies(): void
    {
        $calculator = new PriceCalculator();

        $rate = $calculator->discountRate(30, 5);

        $this->assertSame(20, $rate);
    }
}