@if (session('status'))
    <div
        id="status-toast"
        class="fixed right-4 top-4 z-50 w-[calc(100%-2rem)] max-w-sm"
    >
        <div
            class="rounded-2xl border border-slate-200 bg-white/90 backdrop-blur shadow-lg"
        >
            <div class="flex items-start gap-3 p-4">
                <div class="mt-0.5 h-10 w-10 shrink-0 rounded-2xl bg-linear-to-br from-emerald-500 to-teal-500"></div>

                <div class="min-w-0 flex-1">
                    <div class="text-sm font-semibold text-slate-900">Tudo certo</div>
                    <div class="mt-0.5 text-sm text-slate-600 wrap-break-word">
                        {{ session('status') }}
                    </div>
                </div>

                <button
                    type="button"
                    id="status-toast-close"
                    class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                    aria-label="Fechar aviso"
                >
                    Fechar
                </button>
            </div>

            <div class="h-1 w-full overflow-hidden rounded-b-2xl bg-slate-100">
                <div id="status-toast-bar" class="h-full w-full bg-emerald-500"></div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const toast = document.getElementById('status-toast');
            const closeBtn = document.getElementById('status-toast-close');
            const bar = document.getElementById('status-toast-bar');

            // Config
            const duration = 4500;
            const hideMs = 300;

            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';
            toast.style.transition = 'opacity 250ms ease, transform 250ms ease';

            if (bar) {
                bar.style.transition = `width ${duration}ms linear`;
                bar.style.width = '100%';
            }

            requestAnimationFrame(() => {
                toast.style.opacity = '1';
                toast.style.transform = 'translateY(0)';

                if (bar) {
                    requestAnimationFrame(() => {
                        bar.style.width = '0%';
                    });
                }
            });

            function hideToast() {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-10px)';

                window.setTimeout(() => {
                    if (toast && toast.parentNode) toast.parentNode.removeChild(toast);
                }, hideMs);
            }

            const timer = window.setTimeout(hideToast, duration);

            closeBtn?.addEventListener('click', () => {
                window.clearTimeout(timer);
                hideToast();
            });
        })();
    </script>
@endif

