@props(['title', 'showSearch' => false, 'headerActions' => null])

<header class="sticky top-0 z-10 bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 shrink-0">
    <!-- Left side -->
    <div class="flex items-center gap-4">
        <!-- Mobile menu button -->
        <button type="button" 
                class="md:hidden text-gray-500 hover:text-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy" 
                @click="sidebarOpen = true" 
                aria-label="Open sidebar">
            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
        
        <h2 class="text-lg font-bold text-navy">
            {{ $title }}
        </h2>
    </div>

    <div class="flex items-center flex-1 justify-end md:justify-between ml-4">
        <!-- Center-left Search -->
        <div class="hidden md:flex flex-1 max-w-xs px-6">
            @if($showSearch)
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <input type="text" 
                           class="block w-full rounded-full border-0 py-2 pl-11 pr-4 text-gray-900 bg-gray-100 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-navy sm:text-sm sm:leading-6 transition-colors" 
                           placeholder="Search data...">
                </div>
            @endif
        </div>

        <!-- Right side icons & user profile -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <!-- Optional page-specific header actions (e.g., month selector) -->
            @if($headerActions)
                {{ $headerActions }}
            @endif

            <div class="ml-1 sm:ml-4 flex items-center gap-2">
                <livewire:notification-bell />
            </div>

            <!-- Help -->
            <button type="button" class="hidden sm:block p-2 text-gray-400 hover:text-gray-500 hover:bg-gray-100 rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-navy transition-colors" aria-label="Help">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                </svg>
            </button>

            <!-- Divider -->
            <div class="h-8 border-l border-gray-200 hidden sm:block"></div>

            <!-- User Block -->
            <div class="relative shrink-0" x-data="{ profileMenuOpen: false }" @click.outside="profileMenuOpen = false">
                <button type="button"
                        @click="profileMenuOpen = !profileMenuOpen"
                        class="flex items-center gap-2 sm:gap-3 rounded-full px-1 sm:px-2 py-1 transition-colors hover:bg-gray-100"
                        aria-label="Open profile menu"
                        :aria-expanded="profileMenuOpen">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-semibold text-gray-900 leading-none mb-1">{{ auth()->user()->name ?? 'Guest User' }}</p>
                        @php
                            $role = 'User';
                            if (auth()->check() && method_exists(auth()->user(), 'getRoleNames')) {
                                $role = auth()->user()->getRoleNames()->first() ?? 'User';
                            }
                        @endphp
                        <p class="text-xs text-gray-500 leading-none">{{ $role }}</p>
                    </div>
                    <x-ui.avatar :name="auth()->user()->name ?? 'Guest'" :src="auth()->user()?->profile_photo_url" />
                    <svg class="h-4 w-4 text-gray-400 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <div x-show="profileMenuOpen"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-1"
                     class="absolute right-0 z-50 mt-2 w-64 rounded-xl border border-gray-200 bg-white p-2 shadow-lg"
                     style="display: none;">
                    <input type="file" id="profile-photo-local" accept="image/*" class="hidden" onchange="window.adminPhotoCropper && window.adminPhotoCropper.openFile(this.files[0]); this.value='';">

                    <button type="button" onclick="document.getElementById('profile-photo-local').click();" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-gray-700 transition-colors hover:bg-gray-100">
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V8.25A2.25 2.25 0 015.25 6h13.5A2.25 2.25 0 0121 8.25v8.25M3 16.5A2.25 2.25 0 005.25 18.75h13.5A2.25 2.25 0 0021 16.5M3 16.5l4.5-4.5 3 3L15 10.5l6 6" />
                        </svg>
                        Upload From Device
                    </button>
                    <a href="{{ route('profile.edit') }}" class="mt-1 flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-100">
                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275" />
                        </svg>
                        Profile Settings
                    </a>
                    <button type="button" onclick="if (confirm('Are you sure you want to log out?')) { document.getElementById('admin-logout-form').submit(); }" class="mt-1 flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-rose-600 transition-colors hover:bg-rose-50">
                        <svg class="h-4 w-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-7.5A2.25 2.25 0 003.75 5.25v13.5A2.25 2.25 0 006 21h7.5a2.25 2.25 0 002.25-2.25V15" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12h8.25m0 0-3-3m3 3-3 3" />
                        </svg>
                        Logout
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" id="admin-logout-form" class="hidden">
                @csrf
            </form>

            <button
                type="button"
                onclick="if (confirm('Are you sure you want to log out?')) { document.getElementById('admin-logout-form').submit(); }"
                class="group relative inline-flex items-stretch shrink-0 overflow-hidden rounded-[1rem] border border-rose-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-500"
                aria-label="Logout"
                title="Logout"
            >
                <span class="flex items-center bg-gradient-to-br from-rose-600 to-rose-700 px-3 py-2 text-white shrink-0">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-7.5A2.25 2.25 0 003.75 5.25v13.5A2.25 2.25 0 006 21h7.5a2.25 2.25 0 002.25-2.25V15" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12h8.25m0 0-3-3m3 3-3 3" />
                    </svg>
                </span>
                <span class="px-3 py-2 text-sm font-semibold tracking-wide text-slate-700 transition-colors group-hover:text-rose-700 hidden md:inline-block">
                    Logout
                </span>
            </button>

            <!-- Optional right-side slot -->
            {{ $slot }}
        </div>
    </div>
</header>

<div id="adminPhotoCropModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/70 p-4">
    <div class="w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h3 class="text-lg font-semibold text-gray-900">Crop Profile Photo</h3>
            <button type="button" onclick="window.adminPhotoCropper && window.adminPhotoCropper.close();" class="rounded-full p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600" aria-label="Close">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <div class="space-y-4 p-5">
            <div class="max-h-[60vh] overflow-hidden rounded-xl bg-gray-100">
                <img id="adminCropImage" alt="Crop area" class="max-h-[60vh] w-full object-contain" />
            </div>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="window.adminPhotoCropper && window.adminPhotoCropper.zoom(-0.1);" class="rounded-full border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700">-</button>
                    <input id="adminZoomRange" type="range" min="1" max="300" value="100" class="w-48" />
                    <button type="button" onclick="window.adminPhotoCropper && window.adminPhotoCropper.zoom(0.1);" class="rounded-full border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700">+</button>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.adminPhotoCropper && window.adminPhotoCropper.close();" class="rounded-full border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Cancel</button>
                    <button type="button" onclick="window.adminPhotoCropper && window.adminPhotoCropper.confirm();" class="rounded-full bg-navy px-4 py-2 text-sm font-semibold text-white">Confirm</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        if (window.adminPhotoCropperBooted) {
            return;
        }
        window.adminPhotoCropperBooted = true;

        const ensureCropper = () => {
            if (window.Cropper) return Promise.resolve();
            return new Promise((resolve) => {
                const css = document.createElement('link');
                css.rel = 'stylesheet';
                css.href = 'https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css';
                document.head.appendChild(css);

                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js';
                script.onload = resolve;
                document.head.appendChild(script);
            });
        };

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        let cropper = null;
        let objectUrl = null;

        window.adminPhotoCropper = {
            openFile(file) {
                if (!file) return;
                ensureCropper().then(() => {
                    if (objectUrl) {
                        URL.revokeObjectURL(objectUrl);
                    }
                    objectUrl = URL.createObjectURL(file);
                    const imageEl = document.getElementById('adminCropImage');
                    const modal = document.getElementById('adminPhotoCropModal');
                    const zoomRange = document.getElementById('adminZoomRange');
                    
                    if (!imageEl || !modal) return;
                    
                    imageEl.src = objectUrl;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');

                    setTimeout(() => {
                        if (cropper) {
                            cropper.destroy();
                        }
                        cropper = new window.Cropper(imageEl, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 1,
                            responsive: true,
                            background: false,
                        });
                        if (zoomRange) zoomRange.value = 100;
                    }, 30);
                });
            },
            zoom(delta) {
                if (!cropper) return;
                cropper.zoom(delta);
            },
            close() {
                const modal = document.getElementById('adminPhotoCropModal');
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
            },
            confirm() {
                if (!cropper || !csrfToken) return;
                const canvas = cropper.getCroppedCanvas({ width: 480, height: 480, imageSmoothingQuality: 'high' });
                canvas.toBlob((blob) => {
                    if (!blob) return;
                    const formData = new FormData();
                    formData.append('photo', blob, 'profile.jpg');

                    fetch('{{ route('profile.photo.update') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    }).then(async (response) => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            const data = await response.json().catch(() => ({}));
                            alert(data.message || 'Upload failed. The image might be too large (max 3MB).');
                            window.adminPhotoCropper.close();
                        }
                    }).catch(error => {
                        alert('A network error occurred during upload.');
                        window.adminPhotoCropper.close();
                    });
                }, 'image/jpeg', 0.92);
            }
        };

        // Attach event listener dynamically since the element might be replaced
        document.addEventListener('input', (e) => {
            if (e.target && e.target.id === 'adminZoomRange') {
                if (!cropper) return;
                const ratio = parseInt(e.target.value, 10) / 100;
                cropper.zoomTo(ratio);
            }
        });
    })();
</script>
