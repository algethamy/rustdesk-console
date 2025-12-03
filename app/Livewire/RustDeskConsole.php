<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Peer;

class RustDeskConsole extends Component
{
    public $peers = [];
    public $selectedPeerId = null;
    public $privateKey = '';
    public $showPrivateKeyModal = false;
    public $showEditNoteModal = false;
    public $showEditNotePromptModal = false;
    public $selectedPeerNote = '';
    public $selectedPeerStatus = 0;
    public $selectedPeerForNote = null;
    public $noteForAll = '';
    public $availablePeerIds = [];

    // Search and filter properties
    public $search = '';
    public $filterStatus = '';
    public $sortBy = 'id';
    public $sortDirection = 'asc';
    public $perPage = 10;
    public $currentPage = 1;
    public $totalPeers = 0;
    public $selectedPeers = [];

    protected $listeners = ['refreshPeers' => 'loadPeers'];

    public function mount()
    {
        try {
            $this->loadPeers();
        } catch (\Exception $e) {
            $this->peers = [];
            // Log the error but don't let it crash the component
            \Log::error('Error loading peers: ' . $e->getMessage());
        }

        try {
            $this->loadPrivateKey();
        } catch (\Exception $e) {
            $this->privateKey = 'Error loading private key: ' . $e->getMessage();
        }
    }

    public function loadPeers()
    {
        try {
            // Get all peers first
            $peersData = Peer::all(['guid', 'id', 'uuid', 'pk', 'created_at', 'user', 'status', 'note', 'info']);

            // Apply search filter in memory
            if ($this->search) {
                $peersData = $peersData->filter(function($peer) {
                    return stripos($peer->id, $this->search) !== false ||
                           stripos($peer->note, $this->search) !== false ||
                           stripos($peer->status, $this->search) !== false;
                });
            }

            // Apply status filter in memory
            if ($this->filterStatus !== '') {
                $peersData = $peersData->filter(function($peer) {
                    return $peer->status == $this->filterStatus;
                });
            }

            // Apply sorting in memory
            if ($this->sortDirection === 'asc') {
                $peersData = $peersData->sortBy($this->sortBy);
            } else {
                $peersData = $peersData->sortByDesc($this->sortBy);
            }

            // Convert to array and process
            $peersArray = $peersData->map(function ($peer) {
                return [
                    'id' => $peer->id,
                    'note' => $peer->note,
                    'status' => $peer->status,
                    'connect' => $peer->id ? '<a href="rustdesk://' . $peer->id . '" class="connect-btn" onclick="location.href=\'rustdesk://' . $peer->id . '\'; return false;">🔗 Connect</a>' : '',
                    '__hidden' => [
                        'guid' => $this->convertValue($peer->guid, 'guid'),
                        'uuid' => $this->convertValue($peer->uuid, 'uuid'),
                        'pk' => $this->convertValue($peer->pk, 'pk'),
                        'created_at' => $peer->created_at,
                        'user' => $this->convertValue($peer->user, 'user'),
                        'info' => $this->convertValue($peer->info, 'info'),
                    ]
                ];
            })->toArray();

            // Calculate pagination values
            $total = count($peersArray);
            $offset = ($this->currentPage - 1) * $this->perPage;
            $this->peers = array_slice($peersArray, $offset, $this->perPage);

            // For pagination display, we also store total count
            $this->totalPeers = $total;

        } catch (\Exception $e) {
            // Handle potential database connection errors
            $this->peers = [];
            $this->totalPeers = 0;
        }
    }

    private function convertValue($val, $col)
    {
        // Handle null values first
        if ($val === null) {
            return null;
        }

        $blobCols = ['guid', 'uuid', 'pk', 'user'];
        if (in_array($col, $blobCols)) {
            if (is_resource($val)) {
                // Handle binary data that might be returned as a resource
                return stream_get_contents($val);
            } elseif (is_string($val) && $this->isBinary($val)) {
                // Convert binary data to hex
                return bin2hex($val);
            }
            return (string) $val;
        }
        if ($col === 'created_at') {
            if (is_string($val)) {
                return $val;
            }
            try {
                return (string) $val;
            } catch (\Exception $e) {
                return $val;
            }
        }
        if ($col === 'status') {
            return $val !== null ? (int) $val : null;
        }
        if (is_string($val) && $this->isBinary($val)) {
            try {
                return mb_convert_encoding($val, 'UTF-8', 'auto');
            } catch (\Exception $e) {
                return bin2hex($val);
            }
        }
        return (string) $val;
    }

    private function isBinary($string)
    {
        if (!is_string($string)) {
            return false;
        }
        return preg_match('~[^\x20-\x7E\t\r\n]~', $string) > 0;
    }

    public function loadPrivateKey()
    {
        $pubFiles = glob(base_path('*.pub'));
        if (empty($pubFiles)) {
            $this->privateKey = 'No .pub file in directory.';
        } else {
            $content = file_get_contents($pubFiles[0]);
            $this->privateKey = $content;
        }
    }

    public function showPrivateKey()
    {
        $this->showPrivateKeyModal = true;
    }

    public function closePrivateKeyModal()
    {
        $this->showPrivateKeyModal = false;
    }

    public function editNote($id)
    {
        $this->selectedPeerId = $id;

        // Find the peer to get current note and status
        $peer = collect($this->peers)->firstWhere('id', $id);
        if ($peer) {
            $this->selectedPeerNote = $peer['note'] ?? '';
            $this->selectedPeerStatus = $peer['status'] ?? 0;
        }

        $this->showEditNoteModal = true;
    }

    public function updatedShowEditNoteModal($value)
    {
        if ($value && !$this->selectedPeerId) {
            // If opening modal without a specific peer, load the first peer's data
            if (!empty($this->peers)) {
                $firstPeer = $this->peers[0];
                $this->selectedPeerId = $firstPeer['id'];
                $this->selectedPeerNote = $firstPeer['note'] ?? '';
                $this->selectedPeerStatus = $firstPeer['status'] ?? 0;
            }
        }
    }

    public function saveNote()
    {
        if ($this->selectedPeerId) {
            // Update using the Peer model
            Peer::where('id', $this->selectedPeerId)->update([
                'note' => $this->selectedPeerNote,
                'status' => $this->selectedPeerStatus
            ]);

            // Refresh the peers list
            $this->loadPeers();
            $this->showEditNoteModal = false;
        }
    }

    // Methods for search, filter and pagination
    public function updatingSearch()
    {
        $this->currentPage = 1; // Reset to first page when searching
        $this->loadPeers();
    }

    public function updatingFilterStatus()
    {
        $this->currentPage = 1; // Reset to first page when filtering
        $this->loadPeers();
    }

    public function updatingPerPage()
    {
        $this->currentPage = 1; // Reset to first page when changing per page
        $this->loadPeers();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->loadPeers();
    }

    public function previousPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
            $this->loadPeers();
        }
    }

    public function nextPage()
    {
        $lastPage = ceil($this->totalPeers / $this->perPage);
        if ($this->currentPage < $lastPage) {
            $this->currentPage++;
            $this->loadPeers();
        }
    }

    public function goToPage($page)
    {
        $this->currentPage = $page;
        $this->loadPeers();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->filterStatus = '';
        $this->currentPage = 1;
        $this->loadPeers();
    }

    // Get available statuses for filter dropdown
    public function getAvailableStatusesProperty()
    {
        $statuses = collect($this->peers)->pluck('status')->unique()->values()->filter();
        return $statuses->toArray();
    }

    // Export methods
    public function exportToCsv()
    {
        $peersData = Peer::query();

        // Apply search filter
        if ($this->search) {
            $peersData = $peersData->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('note', 'like', '%' . $this->search . '%')
                  ->orWhere('status', 'like', '%' . $this->search . '%');
            });
        }

        // Apply status filter
        if ($this->filterStatus !== '') {
            $peersData->where('status', $this->filterStatus);
        }

        // Apply sorting
        $peersData = $peersData->orderBy($this->sortBy, $this->sortDirection);

        $peers = $peersData->get(['id', 'note', 'status', 'created_at']);

        $filename = 'peers_export_' . date('Y-m-d_H-i-s') . '.csv';

        // Generate the CSV content
        $csvContent = "ID,Note,Status,Created At\n";

        foreach ($peers as $peer) {
            $csvContent .= '"' . $peer->id . '","' . $peer->note . '","' . $peer->status . '","' . $peer->created_at . "\"\n";
        }

        // Set headers to force download
        return response()->streamDownload(function () use ($csvContent) {
            echo $csvContent;
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function exportToExcel()
    {
        $peersData = Peer::query();

        // Apply search filter
        if ($this->search) {
            $peersData = $peersData->where(function($q) {
                $q->where('id', 'like', '%' . $this->search . '%')
                  ->orWhere('note', 'like', '%' . $this->search . '%')
                  ->orWhere('status', 'like', '%' . $this->search . '%');
            });
        }

        // Apply status filter
        if ($this->filterStatus !== '') {
            $peersData->where('status', $this->filterStatus);
        }

        // Apply sorting
        $peersData = $peersData->orderBy($this->sortBy, $this->sortDirection);

        $peers = $peersData->get(['id', 'note', 'status', 'created_at']);

        $filename = 'peers_export_' . date('Y-m-d_H-i-s') . '.csv';

        // Generate the CSV content
        $csvContent = "ID,Note,Status,Created At\n";

        foreach ($peers as $peer) {
            $csvContent .= '"' . $peer->id . '","' . $peer->note . '","' . $peer->status . '","' . $peer->created_at . "\"\n";
        }

        // Set headers to force download
        return response()->streamDownload(function () use ($csvContent) {
            echo $csvContent;
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    // Bulk operations
    public function bulkUpdateStatus($status)
    {
        if (!empty($this->selectedPeers)) {
            $updatedCount = count($this->selectedPeers);
            Peer::whereIn('id', $this->selectedPeers)->update(['status' => $status]);
            $this->loadPeers(); // Refresh the data
            $this->selectedPeers = []; // Clear selections

            // Show success notification
            session()->flash('message', $updatedCount . ' peers have been updated successfully');
        } else {
            session()->flash('error', 'Please select at least one peer to update');
        }
    }

    public function bulkUpdateNote($note)
    {
        if (!empty($this->selectedPeers)) {
            $updatedCount = count($this->selectedPeers);
            Peer::whereIn('id', $this->selectedPeers)->update(['note' => $note]);
            $this->loadPeers(); // Refresh the data
            $this->selectedPeers = []; // Clear selections

            // Show success notification
            session()->flash('message', $updatedCount . ' peers have been updated successfully');
        } else {
            session()->flash('error', 'Please select at least one peer to update');
        }
    }

    public function toggleAll()
    {
        if (count($this->selectedPeers) === count($this->peers)) {
            $this->selectedPeers = [];
        } else {
            $this->selectedPeers = collect($this->peers)->pluck('id')->toArray();
        }
    }

    public function togglePeer($id)
    {
        $index = array_search($id, $this->selectedPeers);
        if ($index === false) {
            $this->selectedPeers[] = $id;
        } else {
            unset($this->selectedPeers[$index]);
            $this->selectedPeers = array_values($this->selectedPeers);
        }
    }

    public function isSelected($id)
    {
        return in_array($id, $this->selectedPeers);
    }

    public function closeEditNoteModal()
    {
        $this->showEditNoteModal = false;
    }

    public function showEditNotePrompt()
    {
        $this->showEditNotePromptModal = true;
        // Load available IDs for the select
        try {
            $peersData = Peer::pluck('id')->toArray();
            $this->availablePeerIds = $peersData;
            $this->selectedPeerForNote = !empty($peersData) ? $peersData[0] : null;
        } catch (\Exception $e) {
            $this->availablePeerIds = [];
            $this->selectedPeerForNote = null;
        }
    }

    public function closeEditNotePromptModal()
    {
        $this->showEditNotePromptModal = false;
    }

    public function applyNoteToPeer()
    {
        if ($this->selectedPeerForNote) {
            // Update using the Peer model
            Peer::where('id', $this->selectedPeerForNote)->update([
                'note' => $this->noteForAll
            ]);

            // Refresh the peers list
            $this->loadPeers();
            $this->showEditNotePromptModal = false;
        }
    }

    public function render()
    {
        return view('livewire.rust-desk-console');
    }
}