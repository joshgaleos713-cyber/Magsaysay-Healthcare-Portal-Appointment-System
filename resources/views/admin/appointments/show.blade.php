@extends('layouts.admin.admin')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="space-y-8">

        <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-8 shadow-sm">
            <div class="absolute right-0 top-0 h-full w-2 bg-slate-800"></div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em] text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                        Appointment Review
                    </div>

                    <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Appointment Details</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                        Review the full appointment application and manage its status.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.appointments.index') }}" class="rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        ← Back to List
                    </a>
                    <button type="button" onclick="window.print()" class="rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Print Slip
                    </button>
                    @if(($appointment->status ?? 'pending') === 'pending')
                        <button type="button"
                                data-action="approve"
                                data-url="{{ route('admin.appointments.approve', $appointment->id) }}"
                                class="appointment-action-btn rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800 disabled:opacity-50">
                            Approve
                        </button>

                        <button type="button"
                                data-action="decline"
                                data-url="{{ route('admin.appointments.decline', $appointment->id) }}"
                                class="appointment-action-btn rounded-2xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 disabled:opacity-50">
                            Decline
                        </button>
                    @elseif(($appointment->status ?? '') === 'approved')
                        <button type="button"
                                data-action="complete"
                                data-url="{{ route('admin.appointments.complete', $appointment->id) }}"
                                class="appointment-action-btn rounded-2xl bg-green-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-green-800 disabled:opacity-50">
                            Mark Complete
                        </button>
                    @endif
                </div>
            </div>
        </section>

        <div class="grid gap-8 lg:grid-cols-3">
            <!-- Appointment Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="group mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Patient Information</h2>
                            <p class="text-sm text-slate-500">Details provided by the patient</p>
                        </div>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Full Name</label>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->name ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Email Address</label>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->email ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Phone Number</label>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->phone ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Doctor</label>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->doctor ?? 'Not assigned' }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="group mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Schedule Information</h2>
                            <p class="text-sm text-slate-500">Appointment date, time, and location</p>
                        </div>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Preferred Date</label>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->date && $appointment->date instanceof \Carbon\Carbon ? $appointment->date->format('F j, Y') : 'Not specified' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700">Preferred Time</label>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->time ?? 'Not specified' }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700">Location</label>
                            <p class="mt-1 text-base text-slate-900">{{ $appointment->clinic_location ?? $appointment->location ?? 'No location specified' }}</p>
                            @if($appointment->latitude && $appointment->longitude)
                                <p class="mt-1 text-sm text-slate-500">Coordinates: {{ $appointment->latitude }}, {{ $appointment->longitude }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="group mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Additional Notes</h2>
                            <p class="text-sm text-slate-500">Patient's special requests or notes</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-base text-slate-900">{{ $appointment->notes ?? 'No additional notes provided' }}</p>
                    </div>
                </div>
            </div>

            <!-- Status & Admin Notes -->
            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="group mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Status</h2>
                            <p class="text-sm text-slate-500">Current appointment status</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @php
                            $status = strtolower($appointment->status ?? 'pending');
                            $statusClass = match($status) {
                                'approved' => 'border-green-200 bg-green-50 text-green-800',
                                'declined' => 'border-red-200 bg-red-50 text-red-800',
                                'completed' => 'border-blue-200 bg-blue-50 text-blue-800',
                                default => 'border-yellow-200 bg-yellow-50 text-yellow-800',
                            };
                            $statusText = ucfirst($status);
                        @endphp

                        <span class="inline-flex rounded-full border {{ $statusClass }} px-4 py-2 text-sm font-semibold">
                            {{ $statusText }}
                        </span>
                    </div>

                    <div class="mt-4">
                        <p class="text-xs text-slate-500">Created: {{ $appointment->created_at && $appointment->created_at instanceof \Carbon\Carbon ? $appointment->created_at->format('M j, Y g:i A') : 'Unknown' }}</p>
                        <p class="text-xs text-slate-500">Last Updated: {{ $appointment->updated_at && $appointment->updated_at instanceof \Carbon\Carbon ? $appointment->updated_at->format('M j, Y g:i A') : 'Unknown' }}</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="group mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Admin Notes</h2>
                            <p class="text-sm text-slate-500">Internal review notes</p>
                        </div>
                    </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Admin Notes</h2>
                            <p class="text-sm text-slate-500">Internal notes and comments</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-base text-slate-900">{{ $appointment->admin_note ?? 'No admin notes yet' }}</p>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="group mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 group-hover:bg-slate-50 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Actions</h2>
                            <p class="text-sm text-slate-500">Manage this appointment</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @if(($appointment->status ?? 'pending') === 'pending')
                            <button type="button"
                                    data-action="approve"
                                    data-url="{{ route('admin.appointments.approve', $appointment->id) }}"
                                    class="appointment-action-btn w-full rounded-2xl bg-green-700 py-3 text-sm font-semibold text-white transition hover:bg-green-800 disabled:opacity-50">
                                Approve Appointment
                            </button>

                            <button type="button"
                                    data-action="decline"
                                    data-url="{{ route('admin.appointments.decline', $appointment->id) }}"
                                    class="appointment-action-btn w-full rounded-2xl border border-slate-300 bg-white py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 disabled:opacity-50">
                                Decline Appointment
                            </button>
                        @elseif(($appointment->status ?? '') === 'approved')
                            <button type="button"
                                    data-action="complete"
                                    data-url="{{ route('admin.appointments.complete', $appointment->id) }}"
                                    class="appointment-action-btn w-full rounded-2xl bg-green-700 py-3 text-sm font-semibold text-white transition hover:bg-green-800 disabled:opacity-50">
                                Mark as Completed
                            </button>
                        @endif

                        <button type="button"
                                data-action="delete"
                                data-url="{{ route('admin.appointments.destroy', $appointment->id) }}"
                                class="appointment-action-btn w-full rounded-2xl border border-red-300 bg-red-50 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-100 disabled:opacity-50">
                            Delete Appointment
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
@media print {
    body { background: white !important; }
    .portal-sidebar, .mobile-bottom-nav, header, button, a[href] { display: none !important; }
    main { padding: 0 !important; }
    section, .rounded-3xl { box-shadow: none !important; break-inside: avoid; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle appointment action buttons
    document.querySelectorAll('.appointment-action-btn').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            const url = this.getAttribute('data-url');

            // Show confirmation for delete
            if (action === 'delete') {
                if (!confirm('Are you sure you want to delete this appointment?')) {
                    return;
                }
            }

            // Disable all buttons and show loading
            document.querySelectorAll('.appointment-action-btn').forEach(btn => {
                btn.disabled = true;
                btn.innerHTML = '<span class="inline-block animate-spin rounded-full h-4 w-4 border-b-2 border-white mr-2"></span>Processing...';
            });

            // Make AJAX request
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: action === 'delete' ? JSON.stringify({ _method: 'DELETE' }) : ''
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    showNotification('success', data.message || 'Appointment updated successfully');

                    // For delete action, redirect to index page instead of reloading
                    if (action === 'delete') {
                        setTimeout(() => {
                            window.location.href = '{{ route("admin.appointments.index") }}';
                        }, 1500);
                    } else {
                        // Reload the page to update the UI for other actions
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    }
                } else {
                    throw new Error(data.message || 'An error occurred');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', error.message || 'An error occurred while processing the request');

                // Re-enable buttons
                document.querySelectorAll('.appointment-action-btn').forEach(btn => {
                    btn.disabled = false;
                    btn.innerHTML = btn.textContent.trim();
                });
            });
        });
    });

    function showNotification(type, message) {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification-toast');
        existingNotifications.forEach(notification => notification.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification-toast fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
        notification.innerHTML = `
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    ${type === 'success' ?
                        '<svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>' :
                        '<svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>'
                    }
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">${message}</p>
                </div>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
    }
});
</script>
@endsection
