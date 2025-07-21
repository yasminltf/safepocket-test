<x-filament::page>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @if ($this->users->isEmpty())
            <div class="col-span-3 text-center">
                <p class="bg-gray-50 py-1.5 rounded-md text-gray-500">No users verifications found.</p>
            </div>
        @else
            @foreach($this->users as $user)
                <div class="border rounded-xl shadow p-4 bg-white">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                            <x-heroicon-o-user class="w-5 h-5 text-gray-600"/>
                        </div>
                        <div>
                            <div class="font-bold">{{ $user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $user->phone }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-2">
                        @foreach (['id_front_path', 'id_back_path', 'selfie_path', 'selfie_video_path'] as $field)
                            @if($user->$field)
                                <div>
                                    @php
                                        $mime = Storage::disk('private')->mimeType($user->$field);
                                    @endphp

                                    @if(Str::startsWith($mime, 'image/'))
                                        <img src="{{ route('admin.files.preview', ['path' => $user->$field]) }}"
                                            class="w-16 h-16 object-cover rounded cursor-pointer hover:scale-105 transition"
                                            onclick="openModal('{{ route('admin.files.preview', ['path' => $user->$field]) }}', 'image')">
                                    @elseif(Str::startsWith($mime, 'video/'))
                                        <video class="w-16 h-16 rounded cursor-pointer hover:scale-105 transition" 
                                            onclick="openModal('{{ route('admin.files.preview', ['path' => $user->$field]) }}', 'video')">
                                            <source src="{{ route('admin.files.preview', ['path' => $user->$field]) }}">
                                        </video>
                                    @endif
                                </div>
                            @else
                                <div class="w-16 h-16 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">
                                    N/A
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Modal -->
    <div id="mediaModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
        <div class="bg-white p-4 rounded shadow-lg max-w-3xl w-full">
            <button onclick="closeModal()" class="float-right text-gray-500 hover:text-black">&times;</button>
            <div id="modalContent" class="mt-4"></div>
        </div>
    </div>

    <script>
        function openModal(src, type) {
            let content = '';
            if (type === 'image') {
                content = `<img src="${src}" class="w-full rounded">`;
            } else if (type === 'video') {
                content = `<video src="${src}" controls class="w-full rounded"></video>`;
            }
            document.getElementById('modalContent').innerHTML = content;
            document.getElementById('mediaModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('mediaModal').classList.add('hidden');
        }
    </script>
</x-filament::page>
