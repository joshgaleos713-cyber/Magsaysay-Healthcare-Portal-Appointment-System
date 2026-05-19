<footer class="mt-10 border-t border-green-900 bg-green-950 text-white">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-[1.2fr_auto_1fr] md:items-center">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/15">
                    <img src="{{ asset('imgs/logo.png') }}" alt="Magsaysay Healthcare" class="h-8 w-8 object-contain">
                </div>
                <div>
                    <p class="text-sm font-bold text-green-50">Magsaysay Healthcare</p>
                    <p class="mt-0.5 text-xs text-green-200/70">Community healthcare portal</p>
                </div>
            </div>

           
            <div class="text-xs leading-5 text-green-200/70 md:text-right">
                <p>magsaysayhealthcare@gmail.com</p>
                <p>&copy; {{ date('Y') }} Magsaysay Healthcare</p>
            </div>
        </div>
    </div>
</footer>
