@extends('layouts.admin.admin')

@section('content')
@php
    $periodOptions = [
        'weekly' => 'Weekly',
        'monthly' => 'Monthly',
        'yearly' => 'Yearly',
    ];
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl space-y-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-green-700">Admin Reports</p>
                    <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $label }} Clinic Report</h1>
                    <p class="mt-1 text-sm text-slate-500">
                        {{ $start->format('M d, Y') }} to {{ $end->format('M d, Y') }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach($periodOptions as $key => $text)
                        <a href="{{ route('admin.reports.index', ['period' => $key]) }}"
                           class="rounded-lg px-4 py-2 text-sm font-bold {{ $period === $key ? 'bg-green-700 text-white' : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                            {{ $text }}
                        </a>
                    @endforeach
                    <button type="button" onclick="window.print()" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">
                        Print Report
                    </button>
                </div>
            </div>
        </section>

        <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-slate-500">Appointments</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['appointments'] }}</p>
            </div>
            <div class="rounded-xl border border-emerald-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-emerald-600">Completed Visits</p>
                <p class="mt-2 text-3xl font-bold text-emerald-700">{{ $stats['completed'] }}</p>
            </div>
            <div class="rounded-xl border border-green-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-green-700">Records Added</p>
                <p class="mt-2 text-3xl font-bold text-green-800">{{ $stats['records'] }}</p>
            </div>
            <div class="rounded-xl border border-indigo-100 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase text-indigo-600">Prescriptions</p>
                <p class="mt-2 text-3xl font-bold text-indigo-700">{{ $stats['prescriptions'] }}</p>
            </div>
        </section>

        <section class="grid gap-5 xl:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-5">
                <h2 class="text-lg font-bold text-slate-900">Status Summary</h2>
                <div class="mt-4 space-y-3">
                    @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'completed' => 'Completed', 'declined' => 'Declined'] as $key => $text)
                        @php
                            $width = $stats['appointments'] > 0 ? min(($stats[$key] / $stats['appointments']) * 100, 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-semibold text-slate-700">{{ $text }}</span>
                                <span class="font-bold text-slate-900">{{ $stats[$key] }}</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-green-600" style="width: {{ $width }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:col-span-7">
                <h2 class="text-lg font-bold text-slate-900">Doctor Workload</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold uppercase text-slate-500">Doctor</th>
                                <th class="px-4 py-3 text-right font-bold uppercase text-slate-500">Appointments</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($doctorLoads as $doctor)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $doctor->doctor ?: 'Any available doctor' }}</td>
                                    <td class="px-4 py-3 text-right font-bold text-slate-900">{{ $doctor->total }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-4 py-8 text-center text-slate-500">No appointments in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-4">
                <h2 class="text-lg font-bold text-slate-900">Recent Appointments</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentAppointments as $appointment)
                    <div class="grid gap-3 px-4 py-3 text-sm md:grid-cols-4">
                        <p class="font-semibold text-slate-900">{{ $appointment->name ?? 'Patient' }}</p>
                        <p class="text-slate-600">{{ $appointment->doctor ?? 'Any available doctor' }}</p>
                        <p class="text-slate-600">{{ optional($appointment->date)->format('M d, Y') }} {{ $appointment->time }}</p>
                        <p class="font-bold text-slate-700">{{ ucfirst($appointment->status ?? 'pending') }}</p>
                    </div>
                @empty
                    <div class="px-4 py-10 text-center text-sm text-slate-500">No recent appointments for this report.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>

<style>
@media print {
    body { background: white !important; }
    .portal-sidebar, .mobile-bottom-nav, header, button, a[href] { display: none !important; }
    main { padding: 0 !important; }
    section { break-inside: avoid; box-shadow: none !important; }
}
</style>
@endsection
