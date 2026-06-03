This project is just for testing server side event push small project using only html, javascript and core php. 

## Purpose:

- Demonstrates how to implement Server-Sent Events (a technology for pushing data from server to client in real-time)
- Built with vanilla HTML, JavaScript, and core PHP (no frameworks)

## Functionality: The check_data.php file sets up an SSE endpoint that:

1. Sends HTTP headers to establish a persistent connection (text/event-stream)
2. Fetches dad jokes from the icanhazdadjoke.com API
3. Streams data to the client every second with:
	- Current timestamp
	- A dad joke (fetched every ~10 seconds, cached in the session between requests)
4. Maintains the connection with proper buffering and flushing to ensure real-time delivery

## Use Case: 
	This is a learning/testing project to understand how SSE works in PHP—how the server can continuously push data to connected clients without the client having to repeatedly poll the server (unlike traditional AJAX requests). It's ideal for scenarios like live notifications, real-time updates, or chat applications.
	
## How it Works:
Step 1. Client Connection: User opens index.html, which loads eventSource.js
Step 2. EventSource Creation: JavaScript creates an EventSource connection to check_data.php
Step 3. Headers Setup: PHP server sends SSE-specific headers to establish persistent connection
Step 4. Buffer Optimization: PHP disables output buffering for real-time data delivery
Step 5. Infinite Loop: Server enters infinite loop sending data every second
Step 6. API Integration: Every 10 iterations, fetches a dad joke from icanhazdadjoke.com
Step 7. Session Caching: Stores the joke in $_SESSION to reduce external API calls
Step 8. Real-time Push: Sends time + joke to client in SSE format
Step 9. Client Processing: JavaScript receives and displays data in the browse