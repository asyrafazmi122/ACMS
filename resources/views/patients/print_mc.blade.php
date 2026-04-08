<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MC_{{ $prescription->mc_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page { size: A5 landscape; margin: 0; }
            body { padding: 20px; }
            .no-print { display: none; }
        }
        .dotted-line { border-bottom: 2px dotted #000; display: inline-block; min-width: 150px; }
    </style>
</head>
<body class="bg-gray-100 p-8">
    {{-- Print/Back Buttons --}}
    <div class="max-w-3xl mx-auto mb-4 no-print flex justify-between">
        <a href="{{ route('patient.details', $prescription->patient_id) }}" class="text-blue-600 font-bold">← Back to Patient</a>
        <button onclick="window.print()" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold shadow">Print MC</button>
    </div>

    {{-- Main MC Area --}}
    <div class="max-w-3xl mx-auto bg-white p-10 border-2 border-slate-300 shadow-sm relative text-slate-800">
        {{-- Header Section --}}
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-black text-blue-900 tracking-tighter">POLIKLINIK AN-NISA'</h1>
                <p class="text-xs font-bold">(Dimiliki oleh Nurikhwah Medical Services Sdn. Bhd. 604689-D)</p>
            </div>
            <div class="text-right">
                <p class="text-xl font-bold text-red-600">No: <span class="ml-2">{{ $prescription->mc_number }}</span></p>
            </div>
        </div>

        <div class="text-center mb-8">
            <span class="border-2 border-black px-8 py-1 font-black text-xl italic uppercase">SIJIL CUTI SAKIT</span>
        </div>

        {{-- Content Fields --}}
        <div class="space-y-6 text-lg leading-loose">
            <div class="flex items-end">
                <span class="whitespace-nowrap">Adalah dengan ini disahkan bahawa Encik / Puan / Cik :</span>
                <span class="dotted-line flex-1 ml-4 font-bold uppercase">{{ $prescription->patient->name }}</span>
            </div>

            <div class="flex items-end">
                <span class="whitespace-nowrap">No. KP :</span>
                <span class="dotted-line flex-1 ml-4 font-bold">{{ $prescription->patient->ic_number }}</span>
            </div>

            <p>telah menjalani pemeriksaan kesihatan dan didapati:</p>

            <div class="space-y-4">
                <div class="flex items-end">
                    <span class="whitespace-nowrap">1. Tidak sihat dan tidak dapat menjalankan tugas selama</span>
                    <span class="dotted-line w-16 mx-2 text-center font-bold">
                        {{ \Carbon\Carbon::parse($prescription->mc_start_date)->diffInDays(\Carbon\Carbon::parse($prescription->mc_end_date)) + 1 }}
                    </span>
                    <span>hari</span>
                </div>
                
                <div class="flex items-end">
                    <span>dari</span>
                    <span class="dotted-line flex-1 mx-2 text-center font-bold">{{ \Carbon\Carbon::parse($prescription->mc_start_date)->format('d/m/Y') }}</span>
                    <span>sehingga</span>
                    <span class="dotted-line flex-1 ml-2 text-center font-bold">{{ \Carbon\Carbon::parse($prescription->mc_end_date)->format('d/m/Y') }}</span>
                </div>

                <div class="flex items-end">
                    <span class="whitespace-nowrap">2. Boleh bertugas semula pada :</span>
                    <span class="dotted-line flex-1 ml-4 font-bold">
                        {{ \Carbon\Carbon::parse($prescription->mc_end_date)->addDay()->format('d/m/Y') }}
                    </span>
                </div>

                <div class="flex items-end mt-4">
    <span class="whitespace-nowrap">Penyakit :</span>
    <span class="dotted-line flex-1 ml-4 font-bold uppercase ">
        {{ $prescription->mc_disease ?: '................................................' }}
    </span>
</div>
            </div>
        </div>

        {{-- Footer Section --}}
        <div class="mt-12 flex justify-between items-end">
            <div class="text-sm">
                <p>Tarikh: <span class="font-bold">{{ $prescription->created_at->format('d/m/Y') }}</span></p>
            </div>
            
            <div class="text-center w-64">
                <div class="border-b-2 border-black mb-1 h-12"></div>
                <p class="text-xs font-bold uppercase leading-tight">Cop Klinik dan Tandatangan Doktor</p>
            </div>
        </div>
    </div>
</body>
</html>