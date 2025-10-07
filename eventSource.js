// Create a new EventSource connected to the backend
const eventSource = new EventSource("check_data.php?ts=" + Date.now());

eventSource.onmessage = function(event) {
	document.getElementById("output").innerHTML = "Server's Message : " + event.data;
	console.log("Event ", event);
};

eventSource.onerror = function(err) {
	alert("EventSource failed. Please check console...");
	console.error("EventSource failed:", err);
	eventSource.close();
}