{{-- Messaggi flash che spariscono dopo 10 secondi --}}
@if(session('success') || session('error'))
    <div id="messaggio-flash" class="fixed bottom-8 right-8 px-8 py-4 rounded-lg shadow-2xl text-xl font-bold z-50 transition-opacity duration-500 max-w-md
         {{ session('success') ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">
        <div class="flex items-center">
            <span>{{ session('success') ?? session('error') }}</span>
            <button onclick="this.parentElement.parentElement.style.opacity='0'; setTimeout(() => this.parentElement.parentElement.remove(), 500)" 
                    class="ml-6 text-2xl">&times;</button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const msg = document.getElementById('messaggio-flash');
            if (msg) {
                setTimeout(() => {
                    msg.style.opacity = '0';
                    setTimeout(() => msg.remove(), 500);
                }, 5000); // 10 secondi
            }
        });
    </script>
@endif