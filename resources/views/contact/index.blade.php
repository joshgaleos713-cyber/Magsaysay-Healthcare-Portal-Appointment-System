@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-b from-green-50/50 to-white py-20">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(34,197,94,0.14),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(14,165,233,0.10),_transparent_32%)]"></div>
    <div class="pointer-events-none absolute -left-16 top-10 h-72 w-72 rounded-full bg-green-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-16 bottom-20 h-72 w-72 rounded-full bg-green-200/30 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto mb-12 max-w-3xl text-center reveal reveal-zoom">
            <p class="inline-flex items-center gap-2 rounded-full border border-green-200 bg-white/80 px-4 py-2 text-sm font-semibold text-green-700 shadow-sm backdrop-blur">
                <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                Contact Magsaysay Healthcare
            </p>
            <h1 class="mt-5 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                Send a message to the clinic
            </h1>
            <p class="mt-4 text-base leading-7 text-slate-600 sm:text-lg">
                Questions, appointment concerns, feedback, and health service inquiries go straight to the admin notification center.
            </p>
        </div>

        @if(session('status'))
            <div class="reveal reveal-zoom mx-auto mb-8 max-w-3xl rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700 shadow-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="reveal reveal-left overflow-hidden rounded-3xl border border-white/70 bg-white shadow-2xl shadow-green-950/5">
                <div class="border-b border-slate-100 bg-gradient-to-r from-green-700 to-emerald-600 px-6 py-6 text-white sm:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold">Message the Admin Team</h2>
                            <p class="mt-1 text-sm text-green-50/90">We usually review messages during clinic hours.</p>
                        </div>
                        <div class="inline-flex w-fit items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-semibold backdrop-blur">
                            <span class="h-2 w-2 rounded-full bg-green-200"></span>
                            Admin notified
                        </div>
                    </div>
                </div>

                <!-- Progress Indicator -->
                <div class="mb-6 rounded-2xl border border-green-100 bg-white p-4 shadow-sm">
                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-green-700">Request flow</p>
                    <div class="grid gap-3 sm:flex sm:items-center sm:gap-4">
                        <div class="flex items-center gap-2">
                            <div id="contact-step1-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-green-700 text-sm font-bold text-white">1</div>
                            <span class="text-sm font-semibold text-slate-800">Details</span>
                        </div>
                        <div class="hidden h-px flex-1 bg-green-200 sm:block"></div>
                        <div class="flex items-center gap-2">
                            <div id="contact-step2-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-600">2</div>
                            <span class="text-sm font-medium text-slate-500">Review</span>
                        </div>
                        <div class="hidden h-px flex-1 bg-slate-200 sm:block"></div>
                        <div class="flex items-center gap-2">
                            <div id="contact-step3-indicator" class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-600">3</div>
                            <span class="text-sm font-medium text-slate-500">Confirmation</span>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-5 p-6 sm:p-8" id="contactForm">
                    @csrf

                    <!-- Step 1: Details -->
                    <div id="contact-step1" class="contact-step">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Full Name</label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', auth()->user()->name ?? '') }}"
                                    placeholder="Juan Dela Cruz"
                                    class="w-full rounded-2xl border {{ $errors->has('name') ? 'border-red-300' : 'border-slate-300' }} bg-white px-4 py-3 text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                    required
                                >
                                @error('name')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email Address</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', auth()->user()->email ?? '') }}"
                                    placeholder="you@example.com"
                                    class="w-full rounded-2xl border {{ $errors->has('email') ? 'border-red-300' : 'border-slate-300' }} bg-white px-4 py-3 text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                    required
                                >
                                @error('email')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Phone Number</label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    inputmode="numeric"
                                    pattern="[0-9]*"
                                    value="{{ old('phone') }}"
                                    placeholder="09XXXXXXXXX"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="w-full rounded-2xl border {{ $errors->has('phone') ? 'border-red-300' : 'border-slate-300' }} bg-white px-4 py-3 text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                >
                                @error('phone')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="subject" class="mb-2 block text-sm font-semibold text-slate-700">Subject</label>
                                <select
                                    id="subject"
                                    name="subject"
                                    class="w-full rounded-2xl border {{ $errors->has('subject') ? 'border-red-300' : 'border-slate-300' }} bg-white px-4 py-3 text-slate-800 shadow-sm transition focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                    required
                                >
                                    <option value="">Select a subject</option>
                                    <option value="appointment concern" {{ old('subject') === 'appointment concern' ? 'selected' : '' }}>Appointment Concern</option>
                                    <option value="health service inquiry" {{ old('subject') === 'health service inquiry' ? 'selected' : '' }}>Health Service Inquiry</option>
                                    <option value="records or prescription" {{ old('subject') === 'records or prescription' ? 'selected' : '' }}>Records or Prescription</option>
                                    <option value="records question" {{ old('subject') === 'records question' ? 'selected' : '' }}>Records Question</option>
                                    <option value="feedback or complaint" {{ old('subject') === 'feedback or complaint' ? 'selected' : '' }}>Feedback or Complaint</option>
                                    <option value="other concern" {{ old('subject') === 'other concern' ? 'selected' : '' }}>Other Concern</option>
                                </select>
                                @error('subject')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Review -->
                    <div id="contact-step2" class="contact-step hidden">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
                            <h3 class="mb-4 text-lg font-bold text-slate-900">Review Your Message Details</h3>
                            <div class="space-y-3 text-sm">
                                <div><strong>Full Name:</strong> <span id="contact-review-name">-</span></div>
                                <div><strong>Email:</strong> <span id="contact-review-email">-</span></div>
                                <div><strong>Phone:</strong> <span id="contact-review-phone">-</span></div>
                                <div><strong>Subject:</strong> <span id="contact-review-subject">-</span></div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Confirmation -->
                    <div id="contact-step3" class="contact-step hidden">
                        <div class="rounded-2xl border border-green-100 bg-green-50/60 p-6">
                            <h3 class="mb-4 text-lg font-bold text-slate-900">Write Your Message</h3>
                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label for="message" class="block text-sm font-semibold text-slate-700">Message</label>
                                    <span id="charCount" class="text-xs text-slate-400">0 / 500</span>
                                </div>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    maxlength="500"
                                    placeholder="Write your message here..."
                                    class="w-full resize-none rounded-2xl border {{ $errors->has('message') ? 'border-red-300' : 'border-slate-300' }} bg-white px-4 py-3 text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-green-600 focus:outline-none focus:ring-4 focus:ring-green-100"
                                    required
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between">
                        <button type="button" id="contact-prevBtn" class="hidden rounded-2xl bg-slate-300 px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-400" onclick="contactPrevStep()">
                            Previous
                        </button>
                        <button type="button" id="contact-nextBtn" class="rounded-2xl bg-green-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-green-700/25 transition hover:-translate-y-0.5 hover:bg-green-800 active:translate-y-0" onclick="contactNextStep()">
                            Next
                        </button>
                        <button type="submit" id="contact-submitBtn" class="hidden rounded-2xl bg-green-700 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-green-700/25 transition hover:-translate-y-0.5 hover:bg-green-800 active:translate-y-0">
                            Send Message
                            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs leading-5 text-slate-500">
                            For emergencies, call local emergency services immediately. This form is for clinic follow-up and admin review.
                        </p>
                    </div>
                </form>
            </div>

            <div class="reveal reveal-right space-y-6">
                <div class="rounded-3xl border border-white/70 bg-white p-6 shadow-2xl shadow-green-950/5 sm:p-8">
                    <h2 class="text-2xl font-bold text-slate-900">Clinic Information</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Reach us through these channels or visit the municipal health center.
                    </p>

                    <div class="mt-6 space-y-4">
                        <div class="flex items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-green-100 text-green-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">Phone Number</p>
                                <a href="tel:+639000000000" class="mt-1 block text-sm text-slate-600 hover:text-green-700">+63 900 000 0000</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-green-100 text-green-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900">Email Address</p>
                                <a href="mailto:magsaysayhealthcare@gmail.com" class="mt-1 block break-all text-sm text-slate-600 hover:text-green-700">magsaysayhealthcare@gmail.com</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-lime-100 text-lime-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">Clinic Address</p>
                                <p class="mt-1 text-sm leading-6 text-slate-600">Municipal Health Center, Magsaysay, Misamis Oriental</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 rounded-2xl border border-slate-100 bg-slate-50 p-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">Office Hours</p>
                                <p class="mt-1 text-sm text-slate-600">Monday - Saturday, 8:00 AM - 5:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-white/70 bg-white shadow-2xl shadow-green-950/5">
                    <div class="border-b border-slate-100 px-6 py-5">
                        <h3 class="text-lg font-bold text-slate-900">Find Our Location</h3>
                        <p class="mt-1 text-sm text-slate-500">Open the map for directions to the clinic.</p>
                    </div>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.6337562422724!2d125.15404579296906!3d6.752763477122524!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32f84d004d0e6899%3A0x935937d43e90b7c8!2sMunicipal%20Health%20Center!5e0!3m2!1sen!2sph!4v1776847289569!5m2!1sen!2sph"
                        class="h-80 w-full"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Magsaysay Municipal Health Center Location">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const messageInput = document.getElementById('message');
    const charCount = document.getElementById('charCount');

    function updateContactCount() {
        if (!messageInput || !charCount) return;
        charCount.textContent = `${messageInput.value.length} / 500`;
    }

    updateContactCount();
    messageInput?.addEventListener('input', updateContactCount);

    // Contact form multi-step functionality
    let contactCurrentStep = 1;
    const contactTotalSteps = 3;

    function showContactStep(step) {
        // Hide all steps
        document.querySelectorAll('.contact-step').forEach(s => s.classList.add('hidden'));
        // Show current step
        document.getElementById('contact-step' + step).classList.remove('hidden');

        // Update progress indicators
        for (let i = 1; i <= contactTotalSteps; i++) {
            const indicator = document.getElementById('contact-step' + i + '-indicator');
            const label = indicator.nextElementSibling;
            if (i <= step) {
                indicator.classList.remove('bg-slate-200', 'text-slate-600');
                indicator.classList.add('bg-green-700', 'text-white');
                if (i === step) {
                    label.classList.remove('text-slate-500');
                    label.classList.add('text-slate-800');
                } else {
                    label.classList.remove('text-slate-800');
                    label.classList.add('text-slate-700');
                }
            } else {
                indicator.classList.remove('bg-green-700', 'text-white');
                indicator.classList.add('bg-slate-200', 'text-slate-600');
                label.classList.remove('text-slate-700', 'text-slate-800');
                label.classList.add('text-slate-500');
            }
        }

        // Update buttons
        const prevBtn = document.getElementById('contact-prevBtn');
        const nextBtn = document.getElementById('contact-nextBtn');
        const submitBtn = document.getElementById('contact-submitBtn');

        prevBtn.classList.toggle('hidden', step === 1);
        nextBtn.classList.toggle('hidden', step === contactTotalSteps);
        submitBtn.classList.toggle('hidden', step !== contactTotalSteps);
    }

    function contactNextStep() {
        if (contactCurrentStep < contactTotalSteps) {
            if (contactCurrentStep === 1) {
                // Validate step 1
                const requiredFields = ['name', 'email', 'subject'];
                let isValid = true;
                requiredFields.forEach(field => {
                    const input = document.querySelector(`[name="${field}"]`);
                    if (!input.value.trim()) {
                        input.classList.add('border-red-300');
                        isValid = false;
                    } else {
                        input.classList.remove('border-red-300');
                    }
                });

                if (!isValid) {
                    alert('Please fill in all required fields.');
                    return;
                }

                // Populate review step
                document.getElementById('contact-review-name').textContent = document.querySelector('[name="name"]').value;
                document.getElementById('contact-review-email').textContent = document.querySelector('[name="email"]').value;
                document.getElementById('contact-review-phone').textContent = document.querySelector('[name="phone"]').value || 'Not provided';
                const subjectSelect = document.querySelector('[name="subject"]');
                const subjectText = subjectSelect.options[subjectSelect.selectedIndex].text;
                document.getElementById('contact-review-subject').textContent = subjectText;
            }

            contactCurrentStep++;
            showContactStep(contactCurrentStep);
        }
    }

    function contactPrevStep() {
        if (contactCurrentStep > 1) {
            contactCurrentStep--;
            showContactStep(contactCurrentStep);
        }
    }

    // Initialize
    showContactStep(contactCurrentStep);
</script>
@endsection

