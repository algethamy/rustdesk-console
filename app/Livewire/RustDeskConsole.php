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
            $peersData = Peer::all(['guid', 'id', 'uuid', 'pk', 'created_at', 'user', 'status', 'note', 'info']);

            $this->peers = $peersData->map(function ($peer) {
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
        } catch (\Exception $e) {
            // Handle potential database connection errors
            $this->peers = [];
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