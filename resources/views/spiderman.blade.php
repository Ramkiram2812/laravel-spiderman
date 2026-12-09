
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Spider-Man Project</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            text-align: center;
            padding: 50px;
        }

        h1 {
            color: #d71920;
        }

        p {
            font-size: 18px;
        }

        button {
            background: #d71920;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin: 8px;
        }

        button:hover {
            background: #990000;
        }

        img {
            width: 300px;
            max-width: 90%;
            margin-top: 25px;
            border-radius: 12px;
        }

        .hidden {
            display: none;
        }

        #speechText {
            color: #d71920;
            font-size: 22px;
            font-weight: bold;
            margin-top: 25px;
            padding: 15px;
            background: white;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <h1>Welcome to Spider-Man World!</h1>

    <p>Click the button to see Spider-Man.</p>

    <!-- Show / Hide Image Button -->
    <button onclick="toggleImage()" id="showButton">
        Show Spider-Man
    </button>

    <!-- Speak Button -->
    <button onclick="speakMessage()" id="speakButton">
        Speak
    </button>

    <!-- Message appears while speaking -->
    <p id="speechText" class="hidden">
        Hi, I'm Spider-Man. Don't try to boil the ocean!
    </p>

    <br>

    <!-- Spider-Man Image -->
    <img
        id="spidermanImage"
        src="{{ asset('images/spiderman.jpg') }}"
        alt="Spider-Man"
        class="hidden"
    >

    <script>

        // Show or Hide Spider-Man Image
        function toggleImage() {

            let image = document.getElementById("spidermanImage");
            let button = document.getElementById("showButton");

            if (image.classList.contains("hidden")) {

                image.classList.remove("hidden");
                button.innerText = "Hide Spider-Man";

            } else {

                image.classList.add("hidden");
                button.innerText = "Show Spider-Man";

            }
        }


        // Speak Message
        function speakMessage() {

            // Stop any previous speech
            speechSynthesis.cancel();

            let text = document.getElementById("speechText");

            // Display message
            text.classList.remove("hidden");

            let message = new SpeechSynthesisUtterance(
                "Hi, I'm Spider-Man. Don't try to boil the ocean!"
            );

            message.rate = 1;
            message.pitch = 1.2;
            message.volume = 1;

            // Hide message after speaking
            message.onend = function() {
                text.classList.add("hidden");
            };

            // Handle speech errors
            message.onerror = function() {
                text.classList.add("hidden");
            };

            speechSynthesis.speak(message);
        }

    </script>

</body>
</html>

