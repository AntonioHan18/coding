<?php
// Handle the AJAX request to calculate age when the form is submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["birthdate"])) {
    // Create a DateTime object from the provided date string.
    // Using createFromFormat to be explicit about the input format: "YYYY-MM-DD" (default from <input type=date>)
    $date = DateTime::createFromFormat("Y-m-d", $_POST["birthdate"]);
    if (!$date) {
        // Fallback in case the input format is not matching.
        $date = new DateTime($_POST["birthdate"]);
    }
    $now = new DateTime("now");
    $diff = date_diff($date, $now);
    
    // Send a JSON response with detailed age info.
    header("Content-Type: application/json");
    echo json_encode([
        "years"     => $diff->format("%y"),
        "months"    => $diff->format("%m"),
        "days"      => $diff->format("%d"),
        "seconds"   => $diff->format("%s"),
        "totalDays" => $diff->format("%R%a")
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Birthday Gift Page</title>
  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Optionally add minor custom styling */
    body {
      background: linear-gradient(to bottom right, #5a67d8, #ed64a6);
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center">
  <div class="bg-white rounded-lg shadow-2xl p-8 max-w-md w-full text-center">
    <h1 class="text-3xl font-bold mb-4">🎉 Happy Birthday! 🎂</h1>
    <p class="text-gray-700 mb-6">Celebrate your journey through life. Enter your birthdate below!</p>
    <form id="birthdayForm" class="mb-6">
      <label for="birthdate" class="block text-left text-lg font-medium text-gray-700 mb-2">Your Birthdate:</label>
      <input
        type="date"
        id="birthdate"
        name="birthdate"
        required
        class="w-full p-3 border border-gray-300 rounded mb-4 focus:outline-none focus:ring-2 focus:ring-blue-400"
      >
      <button
        type="submit"
        class="w-full py-3 bg-blue-500 text-white rounded hover:bg-blue-600 transition"
      >
        See Your Age
      </button>
    </form>
    <div id="result" class="hidden">
      <h2 class="text-2xl font-semibold mb-2">
        You are <span id="ageOutput" class="text-blue-500"></span> old!
      </h2>
      <p class="text-gray-600">Total days lived: <span id="totalDays"></span></p>
    </div>
  </div>

  <!-- Include a lightweight confetti library from CDN -->
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
  <script>
    // Listen for form submission
    document.getElementById("birthdayForm").addEventListener("submit", function(e) {
      e.preventDefault(); // Prevent the default form submission
      
      // Get the user’s entered birthdate
      const birthdate = document.getElementById("birthdate").value;
      
      // Use the Fetch API to send the form data to the same file (index.php)
      fetch("", { // Empty URL sends to the same endpoint
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "birthdate=" + encodeURIComponent(birthdate)
      })
      .then(response => response.json())
      .then(data => {
        // Display the result area if it was hidden
        document.getElementById("result").classList.remove("hidden");
        
        // Build a detailed age string using the returned PHP values
        const ageText = `${data.years} years, ${data.months} months, ${data.days} days, ${data.seconds} seconds`;
        document.getElementById("ageOutput").textContent = ageText;
        document.getElementById("totalDays").textContent = data.totalDays;
        
        // Launch confetti to celebrate!
        startConfetti();
      })
      .catch(err => {
        console.error("Error:", err);
      });
    });

    // Confetti animation function using canvas-confetti library
    function startConfetti() {
      const duration = 3000;
      const animationEnd = Date.now() + duration;
      const defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 1000 };

      function randomInRange(min, max) {
        return Math.random() * (max - min) + min;
      }

      const interval = setInterval(function() {
        const timeLeft = animationEnd - Date.now();

        if (timeLeft <= 0) {
          clearInterval(interval);
          return;
        }

        const particleCount = 50 * (timeLeft / duration);
        // Since particles fall from both sides of the screen, a couple of confetti bursts created at the left and right edges:
        confetti(Object.assign({}, defaults, {
          particleCount,
          origin: { x: randomInRange(0, 0.5), y: Math.random() - 0.2 }
        }));
        confetti(Object.assign({}, defaults, {
          particleCount,
          origin: { x: randomInRange(0.5, 1), y: Math.random() - 0.2 }
        }));
      }, 250);
    }
  </script>
</body>
</html>