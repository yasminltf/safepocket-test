<div class="max-w-7xl mx-auto p-6 space-y-6">
    {{-- Page Header --}}
    <div class="bg-white shadow-sm rounded-lg border">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dispute Management</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        Dispute #{{ $dispute->id }} for Transaction #{{ $transaction->id }}
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                        @if($dispute->status === 'open') bg-yellow-100 text-yellow-800
                        @elseif($dispute->status === 'in_progress') bg-blue-100 text-blue-800
                        @elseif($dispute->status === 'resolved') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst(str_replace('_', ' ', $dispute->status)) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Transaction Overview --}}
        <div class="px-6 py-4 bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-700 mb-2">{{ $transaction->transaction_type === 'service' ? 'Service' : 'Product' }}</h3>
                    <p class="text-sm text-gray-900">{{ $transaction->product?->title ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-600">€{{ number_format($transaction->product?->price ?? 0, 2) }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Participants</h3>
                    <p class="text-sm text-gray-900">
                        <span class="font-medium">{{ $transaction->transaction_type === 'service' ? 'Client:' : 'Buyer:' }}</span> {{ $transaction->buyer?->name() ?? 'N/A' }}
                    </p>
                    <p class="text-sm text-gray-900">
                        <span class="font-medium">{{ $transaction->transaction_type === 'service' ? 'Service Provider:' : 'Seller:' }}</span> {{ $transaction->seller?->name() ?? 'N/A' }}
                    </p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Dispute Info</h3>
                    <p class="text-sm text-gray-900">
                        <span class="font-medium">Initiated by:</span> {{ $dispute->initiatedBy?->name() ?? 'N/A' }}
                    </p>
                    <p class="text-sm text-gray-900">
                        <span class="font-medium">Assigned:</span> {{ $dispute->assignedAdmin?->name() ?? 'Unassigned' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaction Steps --}}
    <div class="bg-white shadow-sm rounded-lg border">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Transaction Progress</h2>
        </div>
        <div class="p-6">
            <div class="relative">
                @foreach($transactionSteps as $index => $step)
                    <div class="flex items-start space-x-4 {{ $index > 0 ? 'mt-6' : '' }}">
                        {{-- Step Icon --}}
                        <div class="flex-shrink-0 relative">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center
                                @if($step['completed'])
                                    bg-green-100 text-green-600
                                @elseif($step['pending'])
                                    bg-yellow-100 text-yellow-600
                                @else
                                    bg-gray-100 text-gray-400
                                @endif">
                                @if($step['completed'])
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @elseif($step['pending'])
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                    </svg>
                                @endif
                            </div>

                            {{-- Connection Line --}}
                            @if($index < count($transactionSteps) - 1)
                                <div class="absolute top-8 left-4 w-0.5 h-6 transform -translate-x-0.5
                                    @if($step['completed'])
                                        bg-green-200
                                    @else
                                        bg-gray-200
                                    @endif"></div>
                            @endif
                        </div>

                        {{-- Step Content --}}
                        <div class="flex-1 min-w-0 pb-6">
                            <div class="flex items-center space-x-2">
                                <h3 class="text-sm font-medium
                                    @if($step['completed'])
                                        text-green-600
                                    @elseif($step['pending'])
                                        text-yellow-600
                                    @else
                                        text-gray-400
                                    @endif">
                                    {{ $step['name'] }}
                                </h3>
                                @if($step['completed'])
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                        Completed
                                    </span>
                                @elseif($step['pending'])
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-500 mt-1">{{ $step['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chat Area --}}
        <div class="lg:col-span-2">
            <div class="bg-white shadow-sm rounded-lg border">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Dispute Chat</h2>
                </div>

                {{-- Messages Container --}}
                <div id="messages-container" class="h-96 overflow-y-auto p-4 space-y-4" wire:poll.5s="refreshMessages">
                    @forelse($messages as $message)
                        <div class="flex {{ $message['is_admin_message'] ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs lg:max-w-md">
                                <div class="flex items-center space-x-2 mb-1">
                                    <span class="text-xs font-medium text-gray-600">
                                        {{ $message['sender_name'] }}
                                    </span>
                                    <span class="text-xs text-gray-400">{{ $message['time'] }}</span>
                                    @if($message['is_admin_message'] && !empty($message['is_read']) && $message['is_read'])
                                        <svg class="w-4 h-4 text-green-600 ml-1 inline-block" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16.69 7.84a1 1 0 011.41 1.41l-6.36 6.36a1 1 0 01-1.41 0l-3.18-3.18a1 1 0 111.41-1.41l2.47 2.47 5.66-5.65z"/>
                                            <path d="M20.24 7.76a1 1 0 011.41 1.41l-6.36 6.36a1 1 0 01-1.41 0l-.88-.88a1 1 0 111.41-1.41l.18.18 5.65-5.66z"/>
                                        </svg>
                                    @endif
                                    @if($message['is_admin_message'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            Admin
                                        </span>
                                    @endif
                                </div>
                                <div class="rounded-lg px-4 py-3
                                    @if($message['type'] === 'system')
                                        bg-gray-100 text-gray-700 border border-gray-200
                                    @elseif($message['is_admin_message'])
                                        bg-blue-500 text-white
                                    @else
                                        bg-gray-200 text-gray-900
                                    @endif">
                                    @if($message['type'] === 'files' && !empty($message['files']))
                                        {{-- File Message Content --}}
                                        <p class="text-sm mb-3 whitespace-pre-wrap">{{ $message['content'] }}</p>
                                        
                                        {{-- File List --}}
                                        <div class="space-y-2">
                                            @foreach($message['files'] as $file)
                                                @php
                                                    $isImage = str_starts_with($file['mime_type'] ?? '', 'image/');
                                                    $fileSize = $file['size'] ?? 0;
                                                    
                                                    // Format file size
                                                    $formattedSize = 'Unknown size';
                                                    if ($fileSize > 0) {
                                                        $k = 1024;
                                                        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
                                                        $i = floor(log($fileSize) / log($k));
                                                        $i = min($i, count($sizes) - 1);
                                                        $formattedSize = number_format($fileSize / pow($k, $i), 2) . ' ' . $sizes[$i];
                                                    }
                                                @endphp
                                                <div class="flex items-center gap-3 p-2 bg-black bg-opacity-10 rounded-lg {{ $isImage ? 'cursor-pointer hover:bg-opacity-20 transition-colors' : '' }}"
                                                     @if($isImage) onclick="previewFile('{{ route('admin.files.get', urlencode($file['path'])) }}', '{{ $file['name'] }}')" @endif>
                                                    {{-- File Icon/Thumbnail --}}
                                                    <div class="flex-shrink-0">
                                                        @if($isImage)
                                                            <img src="{{ route('admin.files.get', urlencode($file['path'])) }}" 
                                                                 alt="{{ $file['name'] }}"
                                                                 class="w-12 h-12 object-cover rounded-lg bg-gray-200">
                                                        @else
                                                            <div class="w-12 h-12 flex items-center justify-center bg-gray-300 rounded-lg">
                                                                @if(($file['mime_type'] ?? '') === 'application/pdf')
                                                                    <svg class="w-6 h-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/>
                                                                    </svg>
                                                                @else
                                                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                                    </svg>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    {{-- File Info --}}
                                                    <div class="flex-1 min-w-0">
                                                        <p class="font-medium text-xs truncate">{{ $file['name'] }}</p>
                                                        <p class="text-xs opacity-80">{{ $formattedSize }}</p>
                                                    </div>
                                                    
                                                    {{-- Action Buttons --}}
                                                    <div class="flex items-center gap-1">
                                                        @if($isImage)
                                                            <button onclick="previewFile('{{ route('admin.files.get', urlencode($file['path'])) }}', '{{ $file['name'] }}')"
                                                                    class="p-1 rounded hover:bg-black hover:bg-opacity-20 transition-colors">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                                </svg>
                                                            </button>
                                                        @endif
                                                        <a href="{{ route('admin.files.get', urlencode($file['path'])) }}?download=1"
                                                           class="p-1 rounded hover:bg-black hover:bg-opacity-20 transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        {{-- Regular Text Message --}}
                                        <p class="text-sm whitespace-pre-wrap">{{ $message['content'] }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-gray-500 py-8">
                            <p>No messages yet. Start the conversation!</p>
                        </div>
                    @endforelse
                </div>

                {{-- Message Input --}}
                <div class="border-t border-gray-200 p-4">
                    <form wire:submit="sendMessage" class="flex space-x-4">
                        <div class="flex-1">
                            <textarea
                                wire:model="newMessage"
                                placeholder="Type your message as admin... (Press Enter to send, Shift+Enter for new line)"
                                rows="3"
                                class="text-gray-900 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 resize-none"
                                onkeydown="handleEnterKey(event, this)"
                                required></textarea>
                            @error('newMessage')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="flex-shrink-0">
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Send
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar Actions --}}
        <div class="space-y-6">
            {{-- Admin Actions --}}
            <div class="bg-white shadow-sm rounded-lg border">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Admin Actions</h3>
                </div>
                <div class="p-6 space-y-4">
                    {{-- Payment Status Indicator --}}
                    <div class="mb-4 p-3 rounded-md {{ $buyerHasPaid ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @if($buyerHasPaid)
                                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium {{ $buyerHasPaid ? 'text-green-800' : 'text-red-800' }}">
                                    @if($buyerHasPaid)
                                        {{ $transaction->transaction_type === 'service' ? 'Client' : 'Buyer' }} has paid €{{ number_format($buyerPaymentAmount, 2) }}
                                    @else
                                        {{ $transaction->transaction_type === 'service' ? 'Client' : 'Buyer' }} has not made payment
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <button wire:click="openCancelModal"
                        class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Cancel {{ $transaction->transaction_type === 'service' ? 'Service' : 'Transaction' }}
                    </button>

                    <button wire:click="openRefundModal"
                        {{ !$buyerHasPaid ? 'disabled' : '' }}
                        class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white {{ $buyerHasPaid ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-gray-400 cursor-not-allowed' }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                        Process Refund {{ !$buyerHasPaid ? '(Payment Required)' : '' }}
                    </button>

                    <button wire:click="openCompleteModal"
                        {{ !$buyerHasPaid ? 'disabled' : '' }}
                        class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white {{ $buyerHasPaid ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-400 cursor-not-allowed' }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Mark {{ $transaction->transaction_type === 'service' ? 'Service' : 'Transaction' }} Complete {{ !$buyerHasPaid ? '(Payment Required)' : '' }}
                    </button>

                    <button wire:click="openCloseDisputeModal"
                        class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Close Dispute
                    </button>
                </div>
            </div>

            {{-- Admin Notes --}}
            <div class="bg-white shadow-sm rounded-lg border">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Admin Notes</h3>
                </div>
                <div class="p-6">
                    <textarea
                        wire:model.lazy="adminNotes"
                        placeholder="Add internal notes about this dispute..."
                        rows="4"
                        class="text-gray-900 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    <button wire:click="updateAdminNotes"
                        class="mt-3 w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        Update Notes
                    </button>
                </div>
            </div>

            {{-- Dispute Details --}}
            <div class="bg-white shadow-sm rounded-lg border">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Dispute Details</h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Reason:</label>
                        <p class="text-sm text-gray-900 mt-1">{{ $dispute->reason }}</p>
                    </div>
                    @if($dispute->resolution)
                        <div>
                            <label class="text-sm font-medium text-gray-700">Resolution:</label>
                            <p class="text-sm text-gray-900 mt-1">{{ $dispute->resolution }}</p>
                        </div>
                    @endif
                    <div>
                        <label class="text-sm font-medium text-gray-700">Created:</label>
                        <p class="text-sm text-gray-900 mt-1">{{ $dispute->created_at->format('M j, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modals --}}

    {{-- Cancel Transaction Modal --}}
    @if($showCancelModal)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                    <h3 class="text-base font-semibold leading-6 text-gray-900">Cancel {{ $transaction->transaction_type === 'service' ? 'Service' : 'Transaction' }}</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            This will permanently cancel the {{ $transaction->transaction_type === 'service' ? 'service' : 'transaction' }}. Please provide a reason:
                                        </p>
                                        <textarea
                                            wire:model="cancelReason"
                                            placeholder="Reason for cancellation..."
                                            rows="3"
                                            class="text-gray-900 mt-3 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500"></textarea>
                                        @error('cancelReason')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button wire:click="cancelTransaction" type="button" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                                Cancel {{ $transaction->transaction_type === 'service' ? 'Service' : 'Transaction' }}
                            </button>
                            <button wire:click="closeModal('showCancelModal')" type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Refund Modal --}}
    @if($showRefundModal)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-yellow-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.248-.456-1.673-.98-.962-.94-.896-2.471.154-3.317.942-.759 2.32-.896 3.204-.296.28.189.596.341.933.451m.5 0a.5.5 0 11-1 0 .5.5 0 011 0z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                    <h3 class="text-base font-semibold leading-6 text-gray-900">Process Refund</h3>
                                    <div class="mt-2 space-y-3">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Refund Amount (€)</label>
                                            @if($buyerHasPaid)
                                                <p class="text-sm text-gray-500 mt-1">Maximum refund amount: €{{ number_format($buyerPaymentAmount, 2) }}</p>
                                            @endif
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                max="{{ $buyerPaymentAmount }}"
                                                wire:model="refundAmount"
                                                class="text-gray-900 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500">
                                            @error('refundAmount')
                                                <span class="text-red-500 text-sm">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Reason</label>
                                            <textarea
                                                wire:model="refundReason"
                                                placeholder="Reason for refund..."
                                                rows="3"
                                                class="text-gray-900 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"></textarea>
                                            @error('refundReason')
                                                <span class="text-red-500 text-sm">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button wire:click="processRefund" type="button" class="inline-flex w-full justify-center rounded-md bg-yellow-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-yellow-500 sm:ml-3 sm:w-auto">
                                Process Refund
                            </button>
                            <button wire:click="closeModal('showRefundModal')" type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Complete Transaction Modal --}}
    @if($showCompleteModal)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                    <h3 class="text-base font-semibold leading-6 text-gray-900">Mark {{ $transaction->transaction_type === 'service' ? 'Service' : 'Transaction' }} Complete</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500 mb-3">
                                            This will mark the {{ $transaction->transaction_type === 'service' ? 'service' : 'transaction' }} as complete and pay the {{ $transaction->transaction_type === 'service' ? 'service provider' : 'seller' }}. Add any completion notes:
                                        </p>
                                        <textarea
                                            wire:model="completionNotes"
                                            placeholder="Optional completion notes..."
                                            rows="3"
                                            class="text-gray-900 w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                                        @error('completionNotes')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button wire:click="markComplete" type="button" class="inline-flex w-full justify-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 sm:ml-3 sm:w-auto">
                                Mark {{ $transaction->transaction_type === 'service' ? 'Service' : 'Transaction' }} Complete
                            </button>
                            <button wire:click="closeModal('showCompleteModal')" type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Close Dispute Modal --}}
    @if($showCloseDisputeModal)
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
            <div class="fixed inset-0 z-10 overflow-y-auto">
                <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                    <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                    <h3 class="text-base font-semibold leading-6 text-gray-900">Close Dispute</h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            This will close the dispute and restore the transaction to its previous status. Please provide a reason:
                                        </p>
                                        <textarea
                                            wire:model="closeDisputeReason"
                                            placeholder="Reason for closing the dispute..."
                                            rows="3"
                                            class="text-gray-900 mt-3 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                        @error('closeDisputeReason')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                            <button wire:click="closeDispute" type="button" class="inline-flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                Close Dispute
                            </button>
                            <button wire:click="closeModal('showCloseDisputeModal')" type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Flash Messages --}}
    @if (session()->has('message'))
        <div class="fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded z-50">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded z-50">
            {{ session('error') }}
        </div>
    @endif
</div>

<script>
    // Auto-scroll chat to bottom
    function scrollToBottom() {
        const container = document.getElementById('messages-container');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    // Handle Enter key for sending messages
    function handleEnterKey(event, textarea) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            // Trigger the Livewire sendMessage method
            const form = textarea.closest('form');
            if (form) {
                form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
            }
        }
    }

    // Auto-scroll on page load and when new messages arrive
    document.addEventListener('DOMContentLoaded', function() {
        scrollToBottom();
    });

    // Auto-scroll after Livewire updates
    document.addEventListener('livewire:updated', function() {
        scrollToBottom();
    });

    // Auto-scroll after polling updates
    Livewire.hook('message.processed', (message, component) => {
        if (component.fingerprint.name === 'admin.dispute-chat-manager') {
            setTimeout(scrollToBottom, 100);
        }
    });

    // Auto-hide flash messages
    setTimeout(() => {
        const flashMessages = document.querySelectorAll('[class*="fixed top-4 right-4"]');
        flashMessages.forEach(msg => {
            if (msg) {
                msg.style.transition = 'opacity 0.5s';
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        });
    }, 5000);

    // File preview functionality
    function previewFile(imageUrl, fileName) {
        // Create modal overlay
        const overlay = document.createElement('div');
        overlay.id = 'file-preview-overlay';
        overlay.className = 'fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4';
        overlay.onclick = function(e) {
            if (e.target === overlay) {
                closeFilePreview();
            }
        };

        // Create modal content
        const modal = document.createElement('div');
        modal.className = 'relative max-w-4xl max-h-full';
        
        const img = document.createElement('img');
        img.src = imageUrl;
        img.alt = fileName;
        img.className = 'max-w-full max-h-full object-contain rounded-lg shadow-2xl';
        
        // Close button
        const closeBtn = document.createElement('button');
        closeBtn.className = 'absolute top-4 right-4 p-2 bg-black bg-opacity-50 text-white rounded-full hover:bg-opacity-75 transition-colors';
        closeBtn.innerHTML = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
        closeBtn.onclick = closeFilePreview;
        
        // Download button
        const downloadBtn = document.createElement('a');
        downloadBtn.href = imageUrl + '?download=1';
        downloadBtn.download = fileName;
        downloadBtn.className = 'absolute top-4 left-4 p-2 bg-black bg-opacity-50 text-white rounded-full hover:bg-opacity-75 transition-colors';
        downloadBtn.innerHTML = '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>';
        
        // File name display
        const fileNameDiv = document.createElement('div');
        fileNameDiv.className = 'absolute bottom-4 left-4 right-4 text-center';
        fileNameDiv.innerHTML = '<p class="text-white bg-black bg-opacity-60 px-4 py-2 rounded-lg backdrop-blur-sm">' + fileName + '</p>';
        
        modal.appendChild(img);
        modal.appendChild(closeBtn);
        modal.appendChild(downloadBtn);
        modal.appendChild(fileNameDiv);
        overlay.appendChild(modal);
        
        document.body.appendChild(overlay);
        
        // Handle ESC key
        document.addEventListener('keydown', handleEscKey);
    }

    function closeFilePreview() {
        const overlay = document.getElementById('file-preview-overlay');
        if (overlay) {
            overlay.remove();
            document.removeEventListener('keydown', handleEscKey);
        }
    }

    function handleEscKey(e) {
        if (e.key === 'Escape') {
            closeFilePreview();
        }
    }
</script>
