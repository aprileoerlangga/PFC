<?php
// Test file untuk debugging masalah random tanpa peserta

require_once 'bootstrap/app.php';

use App\Http\Controllers\LapakController;
use App\Models\Lapak;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

echo "=== Test Random Tanpa Peserta - FIXED VERSION ===\n";

try {
    // Simulasi request
    $request = new Request();
    $request->merge([
        'action' => 'random_tanpa_peserta',
        'id_event' => 1, // Ganti dengan ID event yang ada
        'jumlah_anggota' => 2
    ]);

    $controller = new LapakController();
    
    // Test method random yang akan mengarahkan ke randomTanpaPeserta
    echo "Testing method random() with action 'random_tanpa_peserta'...\n";
    
    $response = $controller->random($request);
    
    if ($response instanceof \Illuminate\Http\JsonResponse) {
        $data = json_decode($response->getContent(), true);
        echo "Response Status: " . $data['status'] . "\n";
        echo "Response Message: " . $data['message'] . "\n";
        
        if (isset($data['data'])) {
            echo "Random Lapak Numbers: " . implode(', ', $data['data']) . "\n";
        }
    } else {
        echo "Unexpected response type\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . " at line " . $e->getLine() . "\n";
    echo "File: " . $e->getFile() . "\n";
}

echo "\n=== Debug Info ===\n";

// Check available lapaks
try {
    $notRandomLapak = Lapak::getNotRandomLapaks();
    echo "Not random lapaks count: " . count($notRandomLapak) . "\n";
    echo "Not random lapaks: " . implode(', ', $notRandomLapak) . "\n";
    
    // Check total lapaks
    echo "Total JUMLAH_LAPAK: " . Lapak::JUMLAH_LAPAK . "\n";
    
    // Check existing registrations for event ID 1
    $existingRegistrations = Pendaftaran::where('id_perlombaan', 1)->count();
    echo "Existing registrations for event 1: " . $existingRegistrations . "\n";
    
} catch (Exception $e) {
    echo "Debug Error: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n";
