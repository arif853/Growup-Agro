<?php

namespace App\Services;

use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\InvestorBank;
use App\Models\Admin\Investment\InvestorNominee;

class ProfileCompletionService
{
    protected $investor;
    protected $bankingInformation;
    protected $nomineeInformation;

    public function __construct(
        Investor $investor,
        ?InvestorBank $bankingInformation,
        ?InvestorNominee $nomineeInformation
    ) {
        $this->investor = $investor;
        $this->bankingInformation = $bankingInformation;
        $this->nomineeInformation = $nomineeInformation;
    }

    public function calculateCompletionPercentage(): int
    {
        $totalFields = 0;
        $filledFields = 0;

        // Basic info fields
        $basicInfoFields = ['name', 'phone', 'email', 'nid', 'image', 'district_id', 'upazila_id', 'address'];
        foreach ($basicInfoFields as $field) {
            $totalFields++;
            if (!empty($this->investor->$field)) $filledFields++;
        }

        // Banking info fields (always count them, even if model is null)
        $bankingFields = ['bank_account_name', 'bank_name', 'branch_name', 'account_number', 'routing_no',
                        'bkash_number', 'rocket_number', 'nagad_number'];
        foreach ($bankingFields as $field) {
            $totalFields++;
            if ($this->bankingInformation && !empty($this->bankingInformation->$field)) $filledFields++;
        }

        // Nominee info fields (always count them, even if model is null)
        $nomineeFields = ['name', 'relation_id', 'contact', 'nid', 'address'];
        foreach ($nomineeFields as $field) {
            $totalFields++;
            if ($this->nomineeInformation && !empty($this->nomineeInformation->$field)) $filledFields++;
        }

        return $totalFields > 0 ? round(($filledFields / $totalFields) * 100) : 0;
    }


    public function getMissingFields(): array
    {
        $missingFields = [];

        // Check basic info fields
        if (empty($this->investor->image)) $missingFields[] = 'Profile Photo';
        if (empty($this->investor->nid)) $missingFields[] = 'NID';
        if (empty($this->investor->district_id)) $missingFields[] = 'District';
        if (empty($this->investor->upazila_id)) $missingFields[] = 'Upazila';
        if (empty($this->investor->address)) $missingFields[] = 'Address';

        // Check banking info fields
        if ($this->bankingInformation) {
            if (empty($this->bankingInformation->bank_account_name)) $missingFields[] = 'Bank Info';
        } else {
            $missingFields[] = 'Bank Info';
        }

        // Check nominee info fields
        if ($this->nomineeInformation) {
            if (empty($this->nomineeInformation->name)) $missingFields[] = 'Nominee Info';
        } else {
            $missingFields[] = 'Nominee Info';
        }

        return $missingFields;
    }
}
