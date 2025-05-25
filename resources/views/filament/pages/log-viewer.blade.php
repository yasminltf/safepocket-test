<x-filament-panels::page>
    <x-filament::page>
        <div class="flex space-x-4 mb-4">
            <form method="GET" class="flex space-x-2 items-center">
                <input type="date" name="date" style="background-color: black;" value="{{ request('date', $date) }}" class="input input-bordered" />
                <select name="level" class="select select-bordered" style="background-color: black;">
                    <option value="">All</option>
                    @foreach(['error', 'warning', 'info', 'debug', 'notice', 'alert', 'critical', 'emergency'] as $lvl)
                        <option value="{{ $lvl }}" @selected(request('level') === $lvl)>{{ ucfirst($lvl) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary" type="submit">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                <tr>
                    <th>Time</th>
                    <th>Level</th>
                    <th>Message</th>
                    <th>Details</th>
                </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                    <tr class="hover">
                        <td>{{ $log['timestamp'] }}</td>
                        <td>
                            @php
                                $badgeClass = match($log['level'])
                                {
                                    'error' => 'bg-red-500 text-white',
                                    'warning' => 'bg-yellow-500 text-black',
                                    'info' => 'bg-blue-500 text-white',
                                    default => 'bg-gray-300',
                                }
                            @endphp
                            <span class="badge {{$badgeClass}}">{{ strtoupper($log['level']) }}</span>
                        </td>
                        <td>{{ Str::limit($log['message'], 100) }}</td>
                        <td>
                            <button onclick="showModal({{ json_encode($log['full']) }})" class="btn btn-sm btn-outline">View</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No logs found for this day.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Modal --}}
        <dialog id="logModal" class="modal">
            <form method="dialog" class="modal-box">
                <h3 class="font-bold text-lg">Log Details</h3>
                <pre style="background-color: black;" id="logContent" class="mt-2 whitespace-pre-wrap text-sm max-h-96 overflow-y-auto bg-gray-100 p-2 rounded"></pre>
                <div class="modal-action">
                    <button class="btn">Close</button>
                </div>
            </form>
        </dialog>

        <script>
            function showModal(content) {
                document.getElementById('logContent').textContent = content;
                document.getElementById('logModal').showModal();
            }
        </script>
    </x-filament::page>

</x-filament-panels::page>
