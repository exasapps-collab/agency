<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SequenceNumberService
{
    /**
     * Generate a race-condition-safe sequential number using SELECT ... FOR UPDATE.
     */
    public function next(string $sequenceKey, string $prefix, int $padding = 4): string
    {
        return DB::transaction(function () use ($sequenceKey, $prefix, $padding): string {
            $exists = DB::table('document_sequences')
                ->where('sequence_key', $sequenceKey)
                ->lockForUpdate()
                ->first();

            if (! $exists) {
                DB::table('document_sequences')->insert([
                    'sequence_key' => $sequenceKey,
                    'prefix' => $prefix,
                    'current_value' => 1,
                    'updated_at' => now(),
                ]);

                $nextVal = 1;
            } else {
                $nextVal = ((int) $exists->current_value) + 1;

                DB::table('document_sequences')
                    ->where('sequence_key', $sequenceKey)
                    ->update([
                        'current_value' => $nextVal,
                        'updated_at' => now(),
                    ]);
            }

            return $prefix.str_pad((string) $nextVal, $padding, '0', STR_PAD_LEFT);
        });
    }

    public function nextCandidateRegistrationNumber(string $branchCode): string
    {
        $year = now()->format('Y');
        $code = strtoupper($branchCode);

        return $this->next("REG:{$code}:{$year}", "REG-{$code}-{$year}-", 5);
    }

    public function nextJobOrderCode(string $trackCode): string
    {
        $year = now()->format('Y');
        $short = $trackCode === 'cruise_ship' ? 'CS' : 'HP';

        return $this->next("JO:{$short}:{$year}", "JO-{$short}-{$year}-", 4);
    }

    public function nextContractNumber(string $trackCode): string
    {
        $year = now()->format('Y');
        $short = $trackCode === 'cruise_ship' ? 'CS' : 'HP';

        return $this->next("CTR:{$short}:{$year}", "CTR-{$short}-{$year}-", 4);
    }

    public function nextDepartureNumber(string $branchCode): string
    {
        $ym = now()->format('Ym');
        $code = strtoupper($branchCode);

        return $this->next("DEP:{$code}:{$ym}", "DEP-{$code}-{$ym}-", 4);
    }

    public function nextInvoiceNumber(string $billToType, string $branchCode): string
    {
        $ym = now()->format('Ym');
        $code = strtoupper($branchCode);
        $short = $billToType === 'candidate' ? 'C' : 'E';

        return $this->next("INV:{$short}:{$code}:{$ym}", "INV-{$short}-{$code}-{$ym}-", 4);
    }

    public function nextPaymentNumber(string $branchCode): string
    {
        $ym = now()->format('Ym');
        $code = strtoupper($branchCode);

        return $this->next("PAY:{$code}:{$ym}", "PAY-{$code}-{$ym}-", 4);
    }
}
