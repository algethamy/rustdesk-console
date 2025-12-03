<div wire:poll.500ms="loadPeers" class="w-full">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Main Table -->
        <div class="lg:col-span-3">
            <div class="table-container">
                <div class="table-header">
                    <div class="flex justify-between items-center">
                        <h2 class="text-xl font-bold">Peer Connections</h2>
                        <span class="text-sm opacity-80">Auto-refresh: 500ms</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    @if(count($peers) > 0)
                    <table class="min-w-full">
                        <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">ID</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Note</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Connect</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($peers as $peer)
                                <tr class="hover:bg-blue-50 transition-colors duration-200">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 bg-gray-50">{{ $peer['id'] ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 whitespace-normal text-sm text-gray-700 max-w-xs break-words bg-gray-50" title="{{ $peer['note'] ?? '' }}">{{ $peer['note'] ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm bg-gray-50">
                                        @if($peer['status'] === null || $peer['status'] === '' || empty($peer['status']))
                                            <span class="status-undefined inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                                <span class="status-indicator status-undefined-dot mr-1.5"></span>
                                                Undefined
                                            </span>
                                        @elseif($peer['status'] == 0)
                                            <span class="status-blocked inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                                <span class="status-indicator status-blocked-dot mr-1.5"></span>
                                                Blocked
                                            </span>
                                        @elseif($peer['status'] == 1)
                                            <span class="status-active inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium">
                                                <span class="status-indicator status-active-dot mr-1.5"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ $peer['status'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm bg-gray-50">
                                        <span>{!! $peer['connect'] !!}</span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm bg-gray-50">
                                        <button
                                            wire:click="editNote({{ $peer['id'] }})"
                                            class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition-all duration-200 transform hover:scale-105 shadow-sm"
                                        >
                                            Edit
                                        </button>
                                    </td>
                                </tr>
                                <!-- Expanded Row -->
                                <tr class="expandable-row">
                                    <td colspan="5" class="px-4 py-3">
                                        <div class="expandable-content p-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                                @foreach($peer['__hidden'] as $key => $value)
                                                    <div class="data-field p-2.5 rounded-lg">
                                                        <div class="data-key text-xs font-bold text-indigo-700 uppercase tracking-tight mb-1">{{ ucfirst($key) }}:</div>
                                                        <div class="data-value text-sm break-all font-mono bg-white p-2 rounded">{{ $value ?? 'N/A' }}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="text-center py-12">
                        <div class="text-gray-400 mb-4">
                            <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.47.881-6.08 2.33" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-1">No peers found</h3>
                        <p class="text-gray-500">Add some peers to get started</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Control Panel -->
        <div class="lg:col-span-1">
            <div class="control-card">
                <h3 class="text-xl font-bold mb-4 text-center">Quick Actions</h3>

                <div class="space-y-3">
                    <button
                        wire:click="showPrivateKey"
                        class="control-btn bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 w-full py-3 text-lg"
                    >
                        🔐 Show Private Key
                    </button>

                    <button
                        wire:click="showEditNotePrompt"
                        class="control-btn bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 w-full py-3 text-lg"
                    >
                        ✏️ Edit Note
                    </button>

                    <button
                        wire:click="showEditNoteModal = true"
                        class="control-btn bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 w-full py-3 text-lg"
                    >
                        📝 Edit Record
                    </button>

                    <button class="control-btn bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 cursor-not-allowed opacity-50 w-full py-3 text-lg">
                        🔄 Edit Status (Soon)
                    </button>
                </div>

                <div class="mt-6 pt-4 border-t border-white/20">
                    <div class="text-sm">
                        <div class="flex items-center mb-2">
                            <div class="status-indicator status-active-dot mr-2"></div>
                            <span>Active Connections</span>
                        </div>
                        <div class="flex items-center mb-2">
                            <div class="status-indicator status-blocked-dot mr-2"></div>
                            <span>Blocked Connections</span>
                        </div>
                        <div class="flex items-center">
                            <div class="status-indicator status-undefined-dot mr-2"></div>
                            <span>Undefined Status</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Panel -->
            <div class="mt-6 bg-gradient-to-br from-green-100 to-blue-100 rounded-xl p-4 shadow-lg">
                <h4 class="font-bold text-gray-800 mb-2 text-center">System Stats</h4>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div class="bg-white/70 rounded-lg p-3 text-center">
                        <div class="text-2xl font-bold text-green-600">{{ collect($peers)->where('status', 1)->count() }}</div>
                        <div class="text-xs text-gray-600 uppercase tracking-tight">Active</div>
                    </div>
                    <div class="bg-white/70 rounded-lg p-3 text-center">
                        <div class="text-2xl font-bold text-red-600">{{ collect($peers)->where('status', 0)->count() }}</div>
                        <div class="text-xs text-gray-600 uppercase tracking-tight">Blocked</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Private Key Modal -->
    @if($showPrivateKeyModal)
    <div class="fixed inset-0 modal-overlay flex items-center justify-center p-4 z-50">
        <div class="relative w-full max-w-2xl modal-content">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-900">🔐 Your Private Key</h3>
                    <button
                        wire:click="closePrivateKeyModal"
                        class="text-gray-400 hover:text-gray-600 text-2xl"
                    >
                        ×
                    </button>
                </div>
                <div class="bg-gray-100 p-4 rounded-lg">
                    <pre class="text-sm bg-white p-4 rounded text-left overflow-x-auto max-h-60 border font-mono">{{ $privateKey }}</pre>
                </div>
                <div class="mt-4 flex justify-end">
                    <button
                        wire:click="closePrivateKeyModal"
                        class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-6 py-2 rounded-lg font-medium transition-all duration-200"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Note Modal -->
    @if($showEditNoteModal)
    <div class="fixed inset-0 modal-overlay flex items-center justify-center p-4 z-50">
        <div class="relative w-full max-w-md modal-content">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-900">📝 Edit Record ID: {{ $selectedPeerId }}</h3>
                    <button
                        wire:click="closeEditNoteModal"
                        class="text-gray-400 hover:text-gray-600 text-2xl"
                    >
                        ×
                    </button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                        <input
                            type="text"
                            wire:model="selectedPeerNote"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base"
                            placeholder="Enter note..."
                        />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select
                            wire:model="selectedPeerStatus"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base"
                        >
                            <option value="0">Blocked</option>
                            <option value="1">Active</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button
                        wire:click="closeEditNoteModal"
                        class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-2.5 rounded-lg font-medium transition-all duration-200 text-base"
                    >
                        Cancel
                    </button>
                    <button
                        wire:click="saveNote"
                        class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-2.5 rounded-lg font-medium transition-all duration-200 text-base"
                    >
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Edit Note Prompt Modal -->
    @if($showEditNotePromptModal)
    <div class="fixed inset-0 modal-overlay flex items-center justify-center p-4 z-50">
        <div class="relative w-full max-w-md modal-content">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-900">✏️ Select Peer to Edit</h3>
                    <button
                        wire:click="closeEditNotePromptModal"
                        class="text-gray-400 hover:text-gray-600 text-2xl"
                    >
                        ×
                    </button>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Peer ID</label>
                        <select
                            wire:model="selectedPeerForNote"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base"
                        >
                            @foreach($availablePeerIds as $id)
                                <option value="{{ $id }}">{{ $id }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Note</label>
                        <input
                            type="text"
                            wire:model="noteForAll"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-base"
                            placeholder="Enter note..."
                        />
                    </div>
                </div>
                <div class="mt-6 flex justify-end space-x-3">
                    <button
                        wire:click="closeEditNotePromptModal"
                        class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-2.5 rounded-lg font-medium transition-all duration-200 text-base"
                    >
                        Cancel
                    </button>
                    <button
                        wire:click="applyNoteToPeer"
                        class="bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white px-6 py-2.5 rounded-lg font-medium transition-all duration-200 text-base"
                    >
                        Apply Note
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>