@extends('layouts.app')

@section('content')
<section class="bg-gradient-to-b from-green-50/50 to-white py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mx-auto mb-14 max-w-3xl text-center">
            <span class="inline-flex rounded-full bg-green-100 px-4 py-1 text-sm font-semibold text-green-700">
                Medical Team
            </span>

            <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900">
                Our Doctors
            </h1>

            <p class="mt-4 text-lg text-slate-600">
                Meet our trusted healthcare professionals dedicated to providing quality care,
                accurate diagnosis, and compassionate patient support.
            </p>
        </div>

        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">

            <div class="group rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-green-100 to-green-200 text-2xl font-bold text-green-700 ring-4 ring-green-50">
                    JP
                </div>

                <h3 class="mt-6 text-xl font-bold text-slate-900">
                    Dr. Jhon Christoper Potestas
                </h3>

                <p class="mt-2 text-sm font-medium text-green-700">
                    General Medical Officer
                </p>

                <p class="mt-4 text-sm leading-6 text-slate-600">
                    Handles general consultations, check-ups, blood pressure monitoring, first aid guidance, and treatment for common illnesses.
                </p>

                <div class="mt-6 flex justify-center gap-2">
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                        General Medical
                    </span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                        Blood Pressure
                    </span>
                </div>
            </div>

            <div class="group rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-green-100 to-green-200 text-2xl font-bold text-green-700 ring-4 ring-green-50">
                    KJ
                </div>

                <h3 class="mt-6 text-xl font-bold text-slate-900">
                    Dr. Ker Jubahib
                </h3>

                <p class="mt-2 text-sm font-medium text-green-700">
                    Maternal & Child Health Physician
                </p>

                <p class="mt-4 text-sm leading-6 text-slate-600">
                    Focuses on prenatal care, postnatal support, newborn care, growth monitoring, and immunization guidance.
                </p>

                <div class="mt-6 flex justify-center gap-2">
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                        Maternal & Child
                    </span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                        Immunization
                    </span>
                </div>
            </div>

            <div class="group rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-green-100 to-green-200 text-2xl font-bold text-green-700 ring-4 ring-green-50">
                    VC
                </div>

                <h3 class="mt-6 text-xl font-bold text-slate-900">
                    Dr. Van April Constantino
                </h3>

                <p class="mt-2 text-sm font-medium text-green-700">
                    Public Health & Disease Prevention Physician
                </p>

                <p class="mt-4 text-sm leading-6 text-slate-600">
                    Supports disease prevention programs, nutrition counseling, animal bite assessment, and community health education.
                </p>

                <div class="mt-6 flex justify-center gap-2">
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                        Prevention
                    </span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                        Nutrition
                    </span>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

