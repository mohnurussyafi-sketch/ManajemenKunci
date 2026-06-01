@extends('layouts.admin')

@section('title', 'Laporan Keuangan Bulanan')

@section('admin_content')
<div class="space-y-6">
    
    {{-- Section Filter & Ringkasan Keuangan Bulanan --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 border-b border-slate-100 mb-6">
            <div>
                <h3 class="text-base font-black text-slate-800">Laporan Keuangan & Filter Bulanan</h3>
                <p class="text-xs text-slate-500 font-medium">Pantau akumulasi pendapatan kotor, pengeluaran material, serta keuntungan bersih Anda.</p>
            </div>
            
            {{-- Form Filter Bulan & Tahun --}}
            <form action="{{ url()->current() }}" method="GET" class="flex items-center gap-2 self-start lg:self-auto">
                <select name="bulan" class="text-xs p-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none font-bold text-slate-700 cursor-pointer">
                    @foreach($daftarBulan as $key => $namaBulan)
                        <option value="{{ $key }}" {{ $bulanDipilih == $key ? 'selected' : '' }}>{{ $namaBulan }}</option>
                    @endforeach
                </select>

                <select name="tahun" class="text-xs p-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none font-bold text-slate-700 cursor-pointer">
                    @for($y = 2026; $y <= Carbon\Carbon::now()->year; $y++)
                        <option value="{{ $y }}" {{ $tahunDipilih == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <button type="submit" class="px-3 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </form>
        </div>

        {{-- Grid Card Informasi Keuangan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Card 1: Pendapatan Kotor --}}
            <div class="p-4 bg-amber-50/60 border border-amber-100 rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-500 text-white flex items-center justify-center text-lg shadow-sm shadow-amber-200 shrink-0">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-black text-amber-700 tracking-wider">Pendapatan Kotor (Omzet)</span>
                    <h4 class="text-lg font-black text-slate-800 mt-0.5">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
                </div>
            </div>

            {{-- Card 2: Pengeluaran Operational/Bahan --}}
            <div class="p-4 bg-rose-50/60 border border-rose-100 rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-rose-500 text-white flex items-center justify-center text-lg shadow-sm shadow-rose-200 shrink-0">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-black text-rose-600 tracking-wider">Total Pengeluaran Bahan</span>
                    <h4 class="text-lg font-black text-slate-800 mt-0.5">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h4>
                </div>
            </div>

            {{-- Card 3: Keuntungan Bersih --}}
            @php $saldoBersih = $totalPendapatan - $totalPengeluaran; @endphp
            <div class="p-4 {{ $saldoBersih >= 0 ? 'bg-emerald-50/60 border border-emerald-100' : 'bg-red-50 border border-red-200' }} rounded-2xl flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl {{ $saldoBersih >= 0 ? 'bg-emerald-600 shadow-emerald-200' : 'bg-red-600 shadow-red-200' }} text-white flex items-center justify-center text-lg shadow-sm shrink-0">
                    <i class="fas {{ $saldoBersih >= 0 ? 'fa-chart-line' : 'fa-chart-pie' }}"></i>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-black {{ $saldoBersih >= 0 ? 'text-emerald-700' : 'text-red-700' }} tracking-wider">Keuntungan Bersih</span>
                    <h4 class="text-lg font-black {{ $saldoBersih >= 0 ? 'text-emerald-700' : 'text-red-600' }} mt-0.5">
                        Rp {{ number_format($saldoBersih, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>
    </div>

    {{-- BARU: BAGIAN DIAGRAM GRAFIK PENDAPATAN HARIAN --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="mb-4">
            <h3 class="text-base font-black text-slate-800">Grafik Tren Pendapatan Harian</h3>
            <p class="text-xs text-slate-500 font-medium">Melihat lonjakan grafik omzet penjualan ahli kunci dari tanggal 1 sampai akhir bulan.</p>
        </div>
        <div class="w-full relative" style="height: 320px;">
            <canvas id="chartPendapatanHarian"></canvas>
        </div>
    </div>

    {{-- CARD TABEL: Detail Riwayat Transaksi --}}
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="mb-6">
            <h3 class="text-base font-black text-slate-800">Detail Transaksi Masuk ({{ $daftarBulan[$bulanDipilih] }} {{ $tahunDipilih }})</h3>
            <p class="text-xs text-slate-500 font-medium font-semibold">Menampilkan rekaman seluruh pengerjaan lunas yang membentuk pendapatan kotor bulan ini.</p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-150">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-150">
                        <th class="p-4">ID Order</th>
                        <th class="p-4">Tanggal Selesai</th>
                        <th class="p-4">Nama Pelanggan</th>
                        <th class="p-4">Tipe Layanan / Kunci</th>
                        <th class="p-4">Metode Bayar</th>
                        <th class="p-4 text-right">Pendapatan (Kotor)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($pesanan as $item)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="p-4 font-bold text-slate-900">#SK-{{ $item->id }}</td>
                        <td class="p-4 text-slate-500">{{ $item->updated_at->format('d M Y, H:i') }} WIB</td>
                        <td class="p-4 font-bold text-slate-800">{{ $item->nama }}</td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-md font-bold text-[10px] uppercase">
                                {{ $item->tipe_kunci }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="inline-block text-[10px] px-2 py-0.5 font-bold rounded {{ strtolower($item->metode_pembayaran) == 'qris' ? 'bg-purple-50 text-purple-600 border border-purple-150' : (strtolower($item->metode_pembayaran) == 'transfer bank' ? 'bg-indigo-50 text-indigo-600 border border-indigo-150' : 'bg-slate-100 text-slate-700') }}">
                                {{ $item->metode_pembayaran ?? 'Tunai' }}
                            </span>
                        </td>
                        <td class="p-4 text-right font-black text-emerald-600 text-sm">
                            + Rp {{ number_format($item->nominal_pembayaran, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-slate-400 font-bold">Tidak ada riwayat pendapatan kotor terekam pada bulan ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- SCRIPT SINKRONISASI GRAFIK CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('chartPendapatanHarian').getContext('2d');
        
        // Data yang dipassing langsung dari Controller PHP Laravel
        const labelsHari = {!! json_encode($chartLabels) !!};
        const dataPendapatan = {!! json_encode($chartData) !!};

        new Chart(ctx, {
            type: 'line', // Jenis grafik garis (line chart)
            data: {
                labels: labelsHari,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: dataPendapatan,
                    borderColor: '#f59e0b', // Amber-500 matching tema Pendapatan
                    backgroundColor: 'rgba(245, 158, 11, 0.1)', // Transparan fill di bawah garis
                    borderWidth: 3,
                    tension: 0.3, // Membuat lengkungan garis lebih dinamis/smooth
                    pointBackgroundColor: '#d97706',
                    pointRadius: 4,
                    pointHoverRadius: 7,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false // Sembunyikan label kotak atas karena judul sudah jelas
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let value = context.raw;
                                return ' Pendapatan: Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            },
                            font: { size: 10, weight: 'bold' }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    });
</script>
@endsection