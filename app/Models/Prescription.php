<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model {
    protected $fillable = [
        'patient_id',
        'diagnosis_notes',
        'mc_disease',
        'drug_name',
        'procedure',
        'investigation',
        'referral',
        'attachment_path',
        'generate_mc',
        'generate_receipt',
        'mc_number',
        'mc_start_date',
        'mc_end_date',
        'receipt_number',
        'total_price',
        'payment_type_1',
        'amount_1',
        'payment_type_2',
        'amount_2',
        'payment_for', 
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Converts the total price into Malay words for the official receipt.
     */
    public function getTotalInWords() {
        $amount = (int)$this->total_price;
        $units = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Lapan', 'Sembilan'];
        
        if ($amount == 0) return "Kosong Ringgit Sahaja";
        
        $words = "";
        
        // Handle Hundreds
        if ($amount >= 100) {
            $hundreds = floor($amount / 100);
            $words .= ($hundreds == 1 ? "Seratus " : $units[$hundreds] . " Ratus ");
            $amount %= 100;
        }
        
        // Handle Tens and Teens
        if ($amount >= 20) {
            $tens = floor($amount / 10);
            $words .= $units[$tens] . " Puluh ";
            $amount %= 10;
        } elseif ($amount >= 11 && $amount <= 19) {
            $teens = [
                11=>'Sebelas', 12=>'Dua Belas', 13=>'Tiga Belas', 14=>'Empat Belas', 
                15=>'Lima Belas', 16=>'Enam Belas', 17=>'Tujuh Belas', 18=>'Lapan Belas', 19=>'Sembilan Belas'
            ];
            $words .= $teens[$amount] . " ";
            $amount = 0;
        } elseif ($amount == 10) {
            $words .= "Sepuluh ";
            $amount = 0;
        }
        
        // Handle Units
        if ($amount > 0) {
            $words .= $units[$amount] . " ";
        }
        
        return trim($words) . " Ringgit Sahaja";
    }
}