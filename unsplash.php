 <?php
function fetchUnsplashImage($keyword)
{
    // Your Unsplash API Key
    $access_key = 'GeBDyx-U8ifJqU4hUsvGVgKbAUKTghXi1TtY5WpMyVE';

    // Initialize cURL to fetch the image
    $ch = curl_init("https://api.unsplash.com/photos/random?query=" . urlencode($keyword));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ["Authorization: Client-ID $access_key"],
    ]);
    $response = curl_exec($ch);

    if (curl_errno($ch) || curl_getinfo($ch, CURLINFO_HTTP_CODE) !== 200) {
        // If there is an error, return placeholder values
        $result = [
            'url' => 'https://via.placeholder.com/500x300',
            'alt' => 'No description available'
        ];
    } else {
        $data = json_decode($response, true);
        $result = [
            'url' => $data['urls']['raw'] . '&w=500&h=300&fit=crop', // Explicitly set dimensions
            'alt' => $data['alt_description'] ?? 'No description available'
        ];
    }
    curl_close($ch);

    return $result;
}
?>