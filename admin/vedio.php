<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student-Teacher Live Session</title>
    <script>
        let ws = new WebSocket("ws://localhost:8080/chat");

        ws.onopen = function() {
            console.log("Connected to WebSocket server");
        };

        ws.onmessage = function(event) {
            let data = JSON.parse(event.data);
            let chatBox = document.getElementById("chatBox");
            chatBox.innerHTML += <p><strong>${data.username}:</strong> ${data.message}</p>;
        };

        function sendMessage() {
            let message = document.getElementById("message").value;
            let username = document.getElementById("username").value;
            ws.send(JSON.stringify({ username: username, message: message }));
            document.getElementById("message").value = "";
        }
    </script>
</head>
<body>
    <h2>Live Class</h2>
    <div id="meet"></div>

    <h3>Live Chat</h3>
    <input type="text" id="username" placeholder="Enter your name">
    <div id="chatBox" style="border:1px solid black; width:300px; height:200px; overflow-y:scroll;"></div>
    <input type="text" id="message" placeholder="Type message...">
    <button onclick="sendMessage()">Send</button>

    <script src="https://meet.jit.si/external_api.js"></script>
    <script>
        const domain = "meet.jit.si";
        const roomName = "Live_Class_" + Math.floor(Math.random() * 10000); // Unique Room Name
        const options = {
            roomName: roomName,
            width: 700,
            height: 500,
            parentNode: document.querySelector("#meet")
        };
        new JitsiMeetExternalAPI(domain, options);
    </script>
</body>
</html>