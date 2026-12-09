
<?php
require_once __DIR__ . "/../config/supabase.php";

function supabaseRequest(
    $method,
    $endpoint,
    $data = null,
    $additionalHeaders = []
) {
    $url = rtrim(SUPABASE_URL, "/") . "/rest/v1/" . $endpoint;
    $curl = curl_init($url);

    $headers = [
        "apikey: " . SUPABASE_SECRET_KEY,
        "Authorization: Bearer " . SUPABASE_SECRET_KEY,
        "Content-Type: application/json",
        "Accept: application/json"
    ];

    // Add optional headers without changing existing requests.
    foreach ($additionalHeaders as $header) {
        if (is_string($header) && $header !== "") {
            $headers[] = $header;
        }
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 20
    ]);

    if ($data !== null) {
        curl_setopt(
            $curl,
            CURLOPT_POSTFIELDS,
            json_encode($data)
        );
    }

    $response = curl_exec($curl);
    $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $error = curl_error($curl);
        curl_close($curl);
        throw new Exception("Connection error: " . $error);
    }

    curl_close($curl);
    $decodedResponse = json_decode($response, true);

    if ($statusCode < 200 || $statusCode >= 300) {
        throw new Exception(
            "Supabase error (HTTP " . $statusCode . "): " . $response
        );
    }

    return [
        "status" => $statusCode,
        "data" => $decodedResponse
    ];
}
?>