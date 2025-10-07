<?php
session_start();
// Optional: prevent buffering on some servers
@ini_set('output_buffering', 'off');
@ini_set('zlib.output_compression', false);
@ini_set('implicit_flush', 1);
@ob_implicit_flush(1);
while (ob_get_level() > 0) ob_end_flush();
ob_implicit_flush(true);

// Server Side Event: send headers
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

// Send a new message every X second mentioned inside sleep()
$counter = 0;

while (true) {
    // Heartbeat every 10 seconds
    $counter++;
	
	// Every 4 heartbeats (~40 sec), send a new joke
    // if ($counter % 4 === 1) {
    if (true) {
		
		// Build the message
		$time = date('H:i:s');
		// echo "data: {$time} {$bitCoinMsg}\n\n";
		
		if($counter == 1 || $counter % 10 === 0){
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "https://icanhazdadjoke.com/");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
				"Accept: application/json",
				"User-Agent: SSE-Demo-Client"
			]);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Only for local dev
			$response = curl_exec($ch);
			curl_close($ch);
			
			if ($response !== false) {
				$data = json_decode($response, true);
				$joke = $data['joke'] ?? "Couldn't fetch a joke!";
				$jokeMsg = $joke;
			} else {
				$jokeMsg = "Failed to fetch joke.";
			}
			$_SESSION['jokeMsg'] = $jokeMsg;
		} else {
			$jokeMsg = $_SESSION['jokeMsg'] ?? "";
		}
		
		echo "data: [$time] {$jokeMsg}                              \n\n";
	
	} else {
        // Send a heartbeat to keep the connection alive
        echo ": ping                              \n\n";
    }
	
    flush();// Flush output buffer to send message
    sleep(1);// Sleep for X second
}
?>