@extends('layouts.admin.admin')

@section('content')
@php
    $stats = $stats ?? [];
    $totalAppointments = max((int) ($stats['appointments'] ?? 0), 1);
    $pendingWidth = min((($stats['pending_appointments'] ?? 0) / $totalAppointments) * 100, 100);
    $approvedWidth = min((($stats['approved_appointments'] ?? 0) / $totalAppointments) * 100, 100);
    $completedWidth = min((($stats['completed_appointments'] ?? 0) / $totalAppointments) * 100, 100);

    $statCards = [
        ['label' => 'Total Users', 'value' => $stats['users'] ?? 0, 'hint' => 'Registered patients', 'route' => route('admin.users.index'), 'color' => 'green'],
        ['label' => 'Appointments', 'value' => $stats['appointments'] ?? 0, 'hint' => 'All schedule requests', 'route' => route('admin.appointments.index'), 'color' => 'emerald'],
        ['label' => 'Records', 'value' => $stats['records'] ?? 0, 'hint' => 'Medical files', 'route' => route('admin.records.index'), 'color' => 'teal'],
        ['label' => 'Reports', 'value' => $stats['reports'] ?? 0, 'hint' => 'Weekly monthly yearly', 'route' => route('admin.reports.index'), 'color' => 'amber'],
        ['label' => 'Prescriptions', 'value' => $stats['prescriptions'] ?? 0, 'hint' => 'Medication records', 'route' => route('admin.prescriptions.index'), 'color' => 'emerald'],
        ['label' => 'Messages', 'value' => $stats['messages'] ?? 0, 'hint' => 'Patient conversations', 'route' => route('admin.messages.index'), 'color' => 'slate'],
    ];
@endphp

<div class="min-h-screen bg-slate-50">
    <div class="mx-auto max-w-7xl space-y-6">
        <section class="relative overflow-hidden rounded-2xl bg-green-800 px-4 py-7 text-white shadow-sm sm:px-6 sm:py-8">
            <div class="absolute inset-0 opacity-20">
                <div class="h-full w-full" style="background-image: linear-gradient(135deg, rgba(255,255,255,.18) 0 18%, transparent 18% 38%, rgba(255,255,255,.12) 38% 52%, transparent 52%); background-size: 360px 180px;"></div>
            </div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="inline-flex rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-green-50 ring-1 ring-white/15">
                        Healthcare Administration
                    </p>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight">Dashboard Overview</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-green-50">
                        Monitor patients, appointments, records, prescriptions, reports, and messages from one control center.
                    </p>
                </div>

                <div class="grid w-full grid-cols-2 gap-3 sm:grid-cols-4 lg:w-auto">
                    <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-white/10 px-4 py-3 text-center text-sm font-bold text-white ring-1 ring-white/15 transition hover:bg-white/20">Users</a>
                    <a href="{{ route('admin.appointments.index') }}" class="rounded-lg bg-white/10 px-4 py-3 text-center text-sm font-bold text-white ring-1 ring-white/15 transition hover:bg-white/20">Appointments</a>
                    <a href="{{ route('admin.records.index') }}" class="rounded-lg bg-white/10 px-4 py-3 text-center text-sm font-bold text-white ring-1 ring-white/15 transition hover:bg-white/20">Records</a>
                    <a href="{{ route('admin.reports.index') }}" class="rounded-lg bg-white/10 px-4 py-3 text-center text-sm font-bold text-white ring-1 ring-white/15 transition hover:bg-white/20">Reports</a>
                </div>
            </div>
        </section>

        <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @foreach($statCards as $card)
                <a href="{{ $card['route'] }}" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-green-200 hover:shadow-md">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-slate-500">{{ $card['label'] }}</p>
                            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $card['value'] }}</p>
                            <p class="mt-1 text-xs font-medium text-slate-400">{{ $card['hint'] }}</p>
                        </div>
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-green-50 text-green-700">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M8 17V9m4 8V7m4 10v-5" />
                            </svg>
                        </span>
                    </div>
<div class="mt-4 h-1.5 rounded-full bg-slate-100">
    <div class="h-1.5 rounded-full bg-green-600" style="width: {{ min($card['value'], 100) }}%"></div>
</div>
                </a>
            @endforeach
        </section>

        <section class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Appointment Status</h2>
                        <p class="text-sm text-slate-500">Pending, approved, and completed appointment flow.</p>
                    </div>
                    <a href="{{ route('admin.appointments.index') }}" class="rounded-lg bg-green-50 px-4 py-2 text-sm font-bold text-green-700 transition hover:bg-green-100">Manage</a>
                </div>

                <div class="space-y-5">
                    <div>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-600">Pending</span>
                            <span class="font-bold text-amber-600">{{ $stats['pending_appointments'] ?? 0 }}</span>
                        </div>
                        <div class="h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-amber-500" style="width: {{ $pendingWidth }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-600">Approved</span>
                            <span class="font-bold text-emerald-700">{{ $stats['approved_appointments'] ?? 0 }}</span>
                        </div>
                        <div class="h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-emerald-600" style="width: {{ $approvedWidth }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-600">Completed</span>
                            <span class="font-bold text-green-700">{{ $stats['completed_appointments'] ?? 0 }}</span>
                        </div>
                        <div class="h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-green-700" style="width: {{ $completedWidth }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Quick Actions</h2>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <a href="{{ route('admin.users.index') }}" class="rounded-lg bg-green-50 px-3 py-4 text-center text-sm font-bold text-green-700 hover:bg-green-100">Users</a>
                    <a href="{{ route('admin.appointments.index') }}" class="rounded-lg bg-emerald-50 px-3 py-4 text-center text-sm font-bold text-emerald-700 hover:bg-emerald-100">Schedule</a>
                    <a href="{{ route('admin.prescriptions.index') }}" class="rounded-lg bg-teal-50 px-3 py-4 text-center text-sm font-bold text-teal-700 hover:bg-teal-100">Rx</a>
                    <a href="{{ route('admin.messages.index') }}" class="rounded-lg bg-slate-100 px-3 py-4 text-center text-sm font-bold text-slate-700 hover:bg-slate-200">Messages</a>
                    <a href="{{ route('admin.notifications.index') }}" class="rounded-lg bg-amber-50 px-3 py-4 text-center text-sm font-bold text-amber-700 hover:bg-amber-100">Alerts</a>
                    <a href="{{ route('services') }}" class="rounded-lg bg-green-50 px-3 py-4 text-center text-sm font-bold text-green-700 hover:bg-green-100">Services</a>
                </div>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm xl:col-span-2">
                <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Record Tracing</h2>
                        <p class="text-sm text-slate-500">A quick visual count of major system records.</p>
                    </div>
                    <a href="{{ route('admin.records.index') }}" class="rounded-lg bg-green-50 px-4 py-2 text-sm font-bold text-green-700 transition hover:bg-green-100">Open Records</a>
                </div>

                <div class="h-80">
                    <canvas id="recordsChart"></canvas>
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-lg font-bold text-slate-900">Appointment Mix</h2>
                    <p class="text-sm text-slate-500">Status distribution for schedule tracing.</p>
                </div>

                <div class="h-80">
                    <canvas id="appointmentStatusChart"></canvas>
                </div>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-lg border border-slate-200 bg-white shadow-sm xl:col-span-2">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Recent Appointments</h2>
                        <p class="text-sm text-slate-500">Newest patient schedule requests and updates.</p>
                    </div>
                    <a href="{{ route('admin.appointments.index') }}" class="text-sm font-bold text-green-700 hover:text-green-800">View all</a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse(($recentAppointments ?? collect()) as $appt)
                        @php
                            $status = strtolower($appt->status ?? 'pending');
                            $statusClass = match($status) {
                                'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                'declined' => 'bg-rose-50 text-rose-700 ring-rose-200',
                                'completed' => 'bg-green-50 text-green-700 ring-green-200',
                                default => 'bg-amber-50 text-amber-700 ring-amber-200',
                            };
                        @endphp

                        <div class="flex flex-col gap-4 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-50 text-sm font-bold text-green-700">
                                    {{ strtoupper(substr($appt->name ?? 'P', 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-slate-900">{{ $appt->name ?? 'Patient' }}</p>
                                    <p class="mt-1 truncate text-sm text-slate-500">{{ $appt->doctor ?? 'Doctor not assigned' }}</p>
                                    <p class="mt-1 text-xs font-medium text-slate-400">{{ trim(($appt->date ?? '') . ' ' . ($appt->time ?? '')) ?: 'Schedule not set' }}</p>
                                </div>
                            </div>
                            <span class="inline-flex w-fit rounded-full px-3 py-1 text-xs font-bold ring-1 {{ $statusClass }}">
                                {{ ucfirst($appt->status ?? 'pending') }}
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center text-sm text-slate-400">No recent appointments.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-lg font-bold text-slate-900">Recent Users</h2>
                    <p class="text-sm text-slate-500">Newest registered accounts.</p>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse(($recentUsers ?? collect()) as $user)
                        <div class="flex items-center gap-3 px-5 py-4">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-sm font-bold text-emerald-700">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="mt-1 truncate text-sm text-slate-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center text-sm text-slate-400">No users found.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dashboardStats = {
        users: @json((int) ($stats['users'] ?? 0)),
        appointments: @json((int) ($stats['appointments'] ?? 0)),
        records: @json((int) ($stats['records'] ?? 0)),
        reports: @json((int) ($stats['reports'] ?? 0)),
        prescriptions: @json((int) ($stats['prescriptions'] ?? 0)),
        messages: @json((int) ($stats['messages'] ?? 0)),
        pending: @json((int) ($stats['pending_appointments'] ?? 0)),
        approved: @json((int) ($stats['approved_appointments'] ?? 0)),
        completed: @json((int) ($stats['completed_appointments'] ?? 0)),
    };

    const recordsCanvas = document.getElementById('recordsChart');
    if (recordsCanvas) {
        new Chart(recordsCanvas, {
            type: 'bar',
            data: {
                labels: ['Users', 'Appointments', 'Records', 'Reports', 'Prescriptions', 'Messages'],
                datasets: [{
                    label: 'Total Records',
                    data: [
                        dashboardStats.users,
                        dashboardStats.appointments,
                        dashboardStats.records,
                        dashboardStats.reports,
                        dashboardStats.prescriptions,
                        dashboardStats.messages,
                    ],
                    backgroundColor: ['#16a34a', '#059669', '#0f766e', '#f59e0b', '#10b981', '#475569'],
                    borderRadius: 8,
                    maxBarThickness: 48,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: 'rgba(148, 163, 184, 0.22)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    const appointmentStatusCanvas = document.getElementById('appointmentStatusChart');
    if (appointmentStatusCanvas) {
        new Chart(appointmentStatusCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Approved', 'Completed'],
                datasets: [{
                    data: [
                        dashboardStats.pending,
                        dashboardStats.approved,
                        dashboardStats.completed,
                    ],
                    backgroundColor: ['#f59e0b', '#10b981', '#15803d'],
                    borderColor: '#ffffff',
                    borderWidth: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 18,
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
