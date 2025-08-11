<!DOCTYPE html>
<html>
<head>
    <title>Test Random Tanpa Peserta</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Test Random Tanpa Peserta</h1>
    
    <div>
        <label for="event_id">Event ID:</label>
        <input type="number" id="event_id" value="1">
        
        <label for="jumlah_anggota">Jumlah Anggota:</label>
        <input type="number" id="jumlah_anggota" value="2">
        
        <button onclick="testRandom()">Test Random</button>
    </div>
    
    <div id="result" style="margin-top: 20px; padding: 10px; border: 1px solid #ccc; background-color: #f9f9f9;">
        <p>Result akan muncul di sini...</p>
    </div>
    
    <script>
        function testRandom() {
            const eventId = document.getElementById('event_id').value;
            const jumlahAnggota = document.getElementById('jumlah_anggota').value;
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            $.ajax({
                url: "{{ route('random.lapak') }}",
                method: "POST",
                dataType: "JSON",
                data: {
                    'action': 'random_tanpa_peserta',
                    'id_event': eventId,
                    'jumlah_anggota': jumlahAnggota
                },
                success: function(data) {
                    console.log('Success Response:', data);
                    let html = '<h3>Success!</h3>';
                    html += '<p><strong>Status:</strong> ' + data.status + '</p>';
                    html += '<p><strong>Message:</strong> ' + data.message + '</p>';
                    if (data.data) {
                        html += '<p><strong>Lapak Numbers:</strong> ' + data.data.join(', ') + '</p>';
                    }
                    document.getElementById('result').innerHTML = html;
                },
                error: function(xhr, status, error) {
                    console.log('Error Response:', xhr.responseText);
                    let response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        response = { message: 'Parse error: ' + xhr.responseText };
                    }
                    
                    let html = '<h3>Error!</h3>';
                    html += '<p><strong>Status:</strong> ' + xhr.status + '</p>';
                    html += '<p><strong>Message:</strong> ' + (response.message || error) + '</p>';
                    if (response.debug_info) {
                        html += '<p><strong>Debug Info:</strong> ' + JSON.stringify(response.debug_info) + '</p>';
                    }
                    document.getElementById('result').innerHTML = html;
                }
            });
        }
    </script>
</body>
</html>
