<?php

namespace App\Services;

use DateTime;

class LoanFineService
{
    private const DAILY_FINE = 1.50;

    public function calculate(string $dueDate, ?string $returnedAt = null): float
    {
        $due = new DateTime($dueDate);
        $returned = new DateTime($returnedAt ?: date('Y-m-d'));

        if ($returned <= $due) {
            return 0.0;
        }

        $interval = $due->diff($returned);
        $daysLate = (int) $interval->format('%a');

        return round($daysLate * self::DAILY_FINE, 2);
    }
}
