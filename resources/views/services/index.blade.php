@extends('layouts.app')

@section('content')
@php
    $services = [
        [
            'title' => 'General Medical Services',
            'summary' => 'Check-ups, consultations, basic treatment, blood pressure monitoring, first aid, and wound care.',
            'items' => [
                'Doctor, nurse, or midwife check-up and consultation',
                'Basic treatment for fever, cough, flu, and minor injuries',
                'Blood pressure monitoring',
                'First aid and wound care',
            ],
            'color' => 'green',
            'icon' => 'GM',
        ],
        [
            'title' => 'Vaccination / Immunization',
            'summary' => 'Free vaccines for children and eligible patients under national immunization programs.',
            'items' => [
                'BCG for tuberculosis protection',
                'Hepatitis B and Pentavalent vaccines',
                'Polio and Measles/MMR vaccines',
                'COVID-19 vaccination when available',
            ],
            'color' => 'emerald',
            'icon' => 'VI',
        ],
        [
            'title' => 'Anti-Rabies & Animal Bite Treatment',
            'summary' => 'Animal bite care, wound cleaning, tetanus shots, and anti-rabies vaccination support.',
            'items' => [
                'Anti-rabies vaccine in many government centers',
                'Tetanus shot',
                'Wound cleaning and care',
                'Rabies immunoglobulin for severe bites when available',
            ],
            'color' => 'green',
            'icon' => 'AR',
        ],
        [
            'title' => 'Maternal & Child Health',
            'summary' => 'Care for pregnant women, newborns, mothers, babies, and young children.',
            'items' => [
                'Prenatal check-ups',
                'Postnatal care',
                'Normal delivery in some centers',
                'Newborn screening, newborn care, and growth monitoring',
            ],
            'color' => 'emerald',
            'icon' => 'MC',
        ],
        [
            'title' => 'Family Planning',
            'summary' => 'Counseling and family planning supplies to support reproductive health decisions.',
            'items' => [
                'Birth control pills, injectables, and condoms',
                'Family planning counseling',
                'IUD insertion in some centers',
            ],
            'color' => 'emerald',
            'icon' => 'FP',
        ],
        [
            'title' => 'Nutrition Services',
            'summary' => 'Nutrition support for children, families, and patients needing dietary guidance.',
            'items' => [
                'Feeding programs for children',
                'Nutrition advice',
                'Vitamin A, iron, and other supplements when available',
            ],
            'color' => 'lime',
            'icon' => 'NS',
        ],
        [
            'title' => 'Disease Prevention & Control',
            'summary' => 'Community programs that help prevent, monitor, and manage priority diseases.',
            'items' => [
                'Tuberculosis treatment program',
                'Dengue prevention',
                'HIV/AIDS awareness',
                'Malaria services in some areas and COVID-19 response',
            ],
            'color' => 'green',
            'icon' => 'DP',
        ],
        [
            'title' => 'Basic Laboratory Services',
            'summary' => 'Limited basic testing available in selected health centers.',
            'items' => [
                'Basic blood tests',
                'Urine test',
                'Pregnancy test',
            ],
            'color' => 'emerald',
            'icon' => 'LAB',
        ],
        [
            'title' => 'Dental Services',
            'summary' => 'Basic oral healthcare services and education for the community.',
            'items' => [
                'Tooth extraction',
                'Basic dental check-up',
                'Oral health education',
            ],
            'color' => 'green',
            'icon' => 'DS',
        ],
        [
            'title' => 'Special Programs',
            'summary' => 'Additional public health programs for seniors, mental health, education, and sanitation.',
            'items' => [
                'Senior citizen care',
                'Limited mental health consultation',
                'Health education seminars',
                'Environmental sanitation',
            ],
            'color' => 'lime',
            'icon' => 'SP',
        ],
    ];

    $colorClasses = [
        'green' => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'hover' => 'hover:border-green-200 hover:shadow-green-100', 'ring' => 'ring-green-100'],
        'emerald' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'hover' => 'hover:border-emerald-200 hover:shadow-emerald-100', 'ring' => 'ring-emerald-100'],
        'lime' => ['bg' => 'bg-lime-100', 'text' => 'text-lime-700', 'hover' => 'hover:border-lime-200 hover:shadow-lime-100', 'ring' => 'ring-lime-100'],
    ];
@endphp

<section class="relative overflow-hidden bg-gradient-to-b from-green-50/50 to-white py-20">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(34,197,94,0.10),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.08),_transparent_30%)]"></div>
    <div class="pointer-events-none absolute -top-16 -left-10 h-56 w-56 rounded-full bg-green-200/40 blur-3xl animate-pulse"></div>
    <div class="pointer-events-none absolute top-1/3 -right-10 h-64 w-64 rounded-full bg-emerald-200/40 blur-3xl animate-pulse"></div>
    <div class="pointer-events-none absolute bottom-0 left-1/4 h-52 w-52 rounded-full bg-lime-200/30 blur-3xl animate-pulse"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="reveal reveal-zoom mx-auto mb-14 max-w-3xl text-center">
            <p class="inline-block rounded-full bg-green-100 px-4 py-1 text-sm font-semibold text-green-700 shadow-sm">
                Healthcare Services
            </p>
            <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                Community Health Center Services
            </h1>
            <p class="mt-4 text-base leading-7 text-slate-600 sm:text-lg">
                Essential public health services for Magsaysay residents, including consultations, immunization, animal bite care, maternal care, prevention programs, basic laboratory support, and more.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($services as $index => $service)
                @php
                    $style = $colorClasses[$service['color']];
                    $delay = 'delay-' . min(($index % 4) + 1, 4);
                @endphp
                <button
                    type="button"
                    onclick="toggleService(this)"
                    class="service-card reveal reveal-zoom {{ $delay }} group cursor-pointer rounded-3xl border border-slate-200 bg-white p-6 text-left shadow-sm transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl {{ $style['hover'] }}"
                >
                    <div class="flex items-center justify-between">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl {{ $style['bg'] }} {{ $style['text'] }} text-sm font-bold shadow-sm transition duration-300 group-hover:scale-110">
                            {{ $service['icon'] }}
                        </div>
                        <span class="service-toggle {{ $style['text'] }} text-xl font-semibold transition-transform duration-300 group-hover:scale-110">+</span>
                    </div>

                    <h3 class="mt-5 text-xl font-semibold text-slate-900">{{ $service['title'] }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $service['summary'] }}</p>

                    <div class="service-extra hidden mt-4 border-t border-slate-100 pt-4 text-sm text-slate-600">
                        <ul class="space-y-2">
                            @foreach($service['items'] as $item)
                                <li class="flex items-start gap-2">
                                    <svg class="mt-0.5 h-4 w-4 flex-shrink-0 {{ $style['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </button>
            @endforeach
        </div>

        <div class="reveal reveal-zoom delay-2 mt-12 rounded-3xl border border-green-100 bg-white/90 p-6 text-center shadow-sm backdrop-blur">
            <p class="text-sm leading-6 text-slate-600">
                Some services depend on vaccine supply, available staff, laboratory capacity, and current Department of Health programs. Please contact the clinic or request an appointment to confirm availability.
            </p>
            <a href="{{ route('appointment') }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-green-600 px-8 py-3 text-sm font-semibold text-white shadow-lg transition-all duration-300 hover:bg-green-700 hover:scale-105 hover:shadow-xl">
                Schedule an Appointment
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<script>
    function toggleService(card) {
        const extra = card.querySelector('.service-extra');
        const toggle = card.querySelector('.service-toggle');
        const isHidden = extra.classList.contains('hidden');

        document.querySelectorAll('.service-card').forEach(otherCard => {
            if (otherCard !== card) {
                const otherExtra = otherCard.querySelector('.service-extra');
                const otherToggle = otherCard.querySelector('.service-toggle');

                if (otherExtra && !otherExtra.classList.contains('hidden')) {
                    otherExtra.classList.add('hidden');
                    otherExtra.style.maxHeight = '0';
                    if (otherToggle) otherToggle.textContent = '+';
                    otherCard.classList.remove('ring-2', 'shadow-xl');
                }
            }
        });

        if (isHidden) {
            extra.classList.remove('hidden');
            extra.style.maxHeight = extra.scrollHeight + 'px';
            toggle.textContent = '-';
            card.classList.add('ring-2', 'shadow-xl');
        } else {
            extra.style.maxHeight = '0';
            setTimeout(() => extra.classList.add('hidden'), 250);
            toggle.textContent = '+';
            card.classList.remove('ring-2', 'shadow-xl');
        }
    }
</script>

<style>
    .service-extra {
        max-height: 0;
        overflow: hidden;
        opacity: 0;
        transition: max-height 0.25s ease, opacity 0.25s ease;
    }

    .service-extra:not(.hidden) {
        opacity: 1;
    }

    .service-card:focus-visible {
        outline: 2px solid #059669;
        outline-offset: 2px;
    }
</style>
@endsection

