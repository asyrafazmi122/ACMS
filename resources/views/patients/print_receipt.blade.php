<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt_{{ $prescription->receipt_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page { size: A5 landscape; margin: 0; }
            body { padding: 20px; }
            .no-print { display: none; }
        }
        .dotted-line { border-bottom: 2px dotted #000; display: inline-block; min-width: 200px; }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto mb-4 no-print flex justify-between">
        <a href="{{ route('patient.prescription.index') }}" class="text-blue-600 font-bold">← Back</a>
        <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold shadow">Print Receipt</button>
    </div>

    <div class="max-w-3xl mx-auto bg-white p-10 border-2 border-slate-300 shadow-sm relative text-slate-800">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-black text-blue-900 tracking-tighter">POLIKLINIK AN-NISA'</h1>
                <p class="text-xs font-bold">(Dimiliki oleh Nurikhwah Medical Services Sdn. Bhd. 604689-D)</p>
            </div>
            <div class="text-right">
                <p class="text-xl font-bold text-red-600">No: <span class="ml-2">{{ $prescription->receipt_number }}</span></p>
            </div>
        </div>

        <div class="text-center mb-6">
            <span class="border-2 border-black px-8 py-1 font-black text-xl italic uppercase">RESIT RASMI</span>
        </div>

        <div class="space-y-6 text-lg">
            <div class="flex items-end">
                <span class="whitespace-nowrap">Diterima dari :</span>
                <span class="dotted-line flex-1 ml-4 font-bold uppercase">{{ $prescription->patient->name }}</span>
            </div>

            <div class="flex items-end">
                <span class="whitespace-nowrap">Ringgit Malaysia yang diterima :</span>
                <span class="dotted-line flex-1 ml-4 italic font-medium">
                    @php
                        // Automatic conversion logic
                        $amount = (int)$prescription->total_price;
                        $units = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Lapan', 'Sembilan'];
                        $words = "";
                        if ($amount == 0) { $words = "Kosong"; }
                        else {
                            if ($amount >= 100) {
                                $hundreds = floor($amount / 100);
                                $words .= ($hundreds == 1 ? "Seratus " : $units[$hundreds] . " Ratus ");
                                $amount %= 100;
                            }
                            if ($amount >= 20) {
                                $tens = floor($amount / 10);
                                $words .= $units[$tens] . " Puluh ";
                                $amount %= 10;
                            } elseif ($amount >= 11 && $amount <= 19) {
                                $teens = [11=>'Sebelas', 12=>'Dua Belas', 13=>'Tiga Belas', 14=>'Empat Belas', 15=>'Lima Belas', 16=>'Enam Belas', 17=>'Tujuh Belas', 18=>'Lapan Belas', 19=>'Sembilan Belas'];
                                $words .= $teens[$amount] . " ";
                                $amount = 0;
                            } elseif ($amount == 10) { $words .= "Sepuluh "; $amount = 0; }
                            if ($amount > 0) { $words .= $units[$amount] . " "; }
                        }
                    @endphp
                    {{ trim($words) }} Ringgit Sahaja
                </span>
            </div>

            <div class="flex items-end">
                <span class="whitespace-nowrap">untuk bayaran :</span>
                <span class="dotted-line flex-1 ml-4 font-bold uppercase">{{ $prescription->payment_for ?? 'RAWATAN + PERUBATAN' }}</span>
                <span class="ml-4">Tarikh :</span>
                <span class="dotted-line w-32 ml-2 font-bold">{{ $prescription->created_at->format('d/m/Y') }}</span>
            </div>
        </div>

        <div class="mt-12 flex justify-between items-end">
            <div class="border-2 border-black p-4 w-48 text-center">
                <span class="text-sm font-bold block mb-1">RM</span>
                <span class="text-2xl font-black">{{ number_format($prescription->total_price, 2) }}</span>
            </div>
            
            <div class="text-center w-64">
                <div class="border-b-2 border-black mb-1"></div>
                <p class="text-xs font-bold uppercase leading-tight">b/p Poliklinik An-Nisa'</p>
            </div>
        </div>
    </div>
</body>
</html>