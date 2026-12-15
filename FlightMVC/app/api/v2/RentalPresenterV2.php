<?php
declare(strict_types=1);

class RentalPresenterV2
{
    public static function presenter(array $r): array
    {
        return [
            'id' => (int) $r['id'],
            'customer_id' => (int) $r['customer_id'],
            'user_id' => (int) $r['user_id'],
            'start_date' => $r['start_date'],
            'end_date' => $r['end_date'],
            'total' => ['valeur' => (int) $r['total'], 'devise' => 'MGA'],
            'status' => $r['status'],
            'created_at' => $r['created_at'] ?? null,
            'updated_at' => $r['updated_at'] ?? null,
        ];
    }
}
