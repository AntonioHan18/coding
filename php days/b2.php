<?php

date_default_timezone_set("Asia/Yangon");

// Handle AJAX calls for age calculation.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["birthdate"])) {
    // Expecting the date in the default "Y-m-d" format from <input type="date">
    $date = DateTime::createFromFormat("Y-m-d", $_POST["birthdate"]);
    if (!$date) {
        // Fallback if needed.

        $date = new DateTime($_POST["birthdate"]);
    }
    $now = new DateTime("now");
    $diff = date_diff($date, $now);

    // print_r($diff);

    header("Content-Type: application/json");
    echo json_encode([
        "years"     => $diff->format("%y"),
        "months"    => $diff->format("%m"),
        "days"      => $diff->format("%d"),
        // "seconds"   => $diff->format("%s"),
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
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" />
  <style>
    body {
      transition: background 0.5s ease;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col items-center py-6 justify-center bg-gradient-to-br from-blue-500 to-purple-600">
  <div class="bg-white bg-opacity-80 rounded-xl shadow-2xl p-8 max-w-xl w-full text-center">
    <h1 class="text-4xl font-bold text-gray-800 mb-4">🎉 Happy Birthday! 🎂</h1>
    <p class="text-gray-700 mb-6">
      Celebrate your journey with a peek at your milestones. Enter your birthdate below!
    </p>
    
    <form id="birthdayForm" class="mb-6">
      <label for="birthdate" class="block text-left text-lg font-medium text-gray-700 mb-2">Your Birthdate:</label>
      <input
        type="date"
        id="birthdate"
        name="birthdate"
        required
        class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-400 mb-4"
      >
      <button
        type="submit"
        class="w-full py-3 bg-blue-500 text-white rounded hover:bg-blue-600 transition duration-200"
      >
        See Your Age
      </button>
    </form>
    
    <div id="result" class="hidden">
      <h2 class="text-2xl font-semibold mb-2">
        You are <span id="ageOutput" class="text-blue-500"></span> old!
      </h2>
      <p class="text-gray-600 mb-4">
        Total days lived: <span id="totalDays"></span>
      </p>
      <p id="birthdayMessage" class="text-xl font-medium text-green-500"></p>
    </div>
    
    <div id="timeline" class="hidden mt-6">
      <h3 class="text-xl font-bold mb-2">Milestones</h3>
      <ul id="milestones" class="space-y-2 text-left"></ul>
    </div>
    
    <div id="share" class="hidden mt-6">
      <button id="shareBtn" class="px-4 py-2 bg-purple-500 text-white rounded hover:bg-purple-600 transition">
        <i class="fab fa-twitter"></i> Share on Twitter
      </button>
    </div>
    
    <div id="musicControl" class="mt-6">
      <button id="toggleMusic" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition">
        <i class="fas fa-music"></i> Play Birthday Music
      </button>
    </div>
  </div>
  
  <!-- Hidden Audio Element for Background Music -->
  <audio id="bgMusic" loop>
    <source src="birthday.mp3" type="audio/mpeg">
    Your browser does not support the audio element.
  </audio>
  
  <!-- Confetti Library -->
  <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>
  
  <script>
    // Array of uplifting birthday messages.
    const birthdayMessages = [
      "May all your dreams come true!",
      "Cheers to many more amazing years!",
      "Embrace every moment of your journey!",
      "Wishing you success, joy, and endless adventures!",
      "Another year wiser, and a whole lot more awesome!"
    ];
    
    // Listen for form submission to calculate age.
    document.getElementById("birthdayForm").addEventListener("submit", function(e) {
      e.preventDefault();
      
      const birthdate = document.getElementById("birthdate").value;
      fetch("", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "birthdate=" + encodeURIComponent(birthdate)
      })
      .then(response => response.json())
      .then(data => {
        // Display the age calculation.
        document.getElementById("result").classList.remove("hidden");
        const ageText = `${data.years} years, ${data.months} months, ${data.days} days, and ${data.seconds} seconds`;
        document.getElementById("ageOutput").textContent = ageText;
        document.getElementById("totalDays").textContent = data.totalDays;
        
        // Show a random birthday message.
        const randomMsg = birthdayMessages[Math.floor(Math.random() * birthdayMessages.length)];
        document.getElementById("birthdayMessage").textContent = randomMsg;
        
        // Generate a timeline of milestones if age > 0.
        if (parseInt(data.years) > 0) {
          generateTimeline(parseInt(data.years));
          document.getElementById("timeline").classList.remove("hidden");
        }
        
        // Display the social share button.
        document.getElementById("share").classList.remove("hidden");
        
        // Trigger a burst of confetti.
        startConfetti();
      })
      .catch(err => {
        console.error("Error:", err);
      });
    });
    
    // Function to generate and display milestones.
    function generateTimeline(age) {
      const milestones = document.getElementById("milestones");
      milestones.innerHTML = "";
      
      // Add decade milestones.
      for (let i = 10; i <= age; i += 10) {
        const li = document.createElement("li");
        li.innerHTML = `<span class="font-bold">${i} years:</span> Celebrate your amazing milestone!`;
        milestones.appendChild(li);
      }
      
      // Add half-decade milestones if applicable.
      if (age > 5) {
        for (let i = 5; i <= age; i += 5) {
          if (i % 10 !== 0) {  // Avoid duplicating decade milestones
            const li = document.createElement("li");
            li.innerHTML = `<span class="font-bold">${i} years:</span> A beautiful half-decade of memories!`;
            milestones.appendChild(li);
          }
        }
      }
    }
    
    // Confetti celebration effect using canvas-confetti.
    function startConfetti() {
      const duration = 3000;
      const animationEnd = Date.now() + duration;
      const defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 1000 };

      function randomInRange(min, max) {
        return Math.random() * (max - min) + min;
      }

      const interval = setInterval(() => {
        const timeLeft = animationEnd - Date.now();
        if (timeLeft <= 0) {
          clearInterval(interval);
          return;
        }
        const particleCount = 50 * (timeLeft / duration);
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
    
    // Social sharing on Twitter.
    document.getElementById("shareBtn").addEventListener("click", function() {
      const ageText = document.getElementById("ageOutput").textContent;
      const text = encodeURIComponent("I'm " + ageText + " old! Happy Birthday to me! 🎉 #Birthday");
      const url = encodeURIComponent(window.location.href);
      window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, "_blank");
    });
    
    // Music control: play/pause the birthday tune.
    const bgMusic = document.getElementById("bgMusic");
    const toggleMusic = document.getElementById("toggleMusic");
    let isPlaying = false;
    toggleMusic.addEventListener("click", function() {
      if (isPlaying) {
        bgMusic.pause();
        toggleMusic.innerHTML = '<i class="fas fa-music"></i> Play Birthday Music';
      } else {
        bgMusic.play();
        toggleMusic.innerHTML = '<i class="fas fa-music"></i> Pause Music';
      }
      isPlaying = !isPlaying;
    });
    
    // Optional: Toggle background themes for added flair.
    function toggleBackgroundTheme() {
      // Toggle between two gradient themes.
      document.body.classList.toggle("from-blue-500");
      document.body.classList.toggle("to-purple-600");
      document.body.classList.toggle("from-gray-800");
      document.body.classList.toggle("to-black");
    }
    
    // Append a fixed button at the bottom-right for theme switching.
    const themeBtn = document.createElement("button");
    themeBtn.className = "fixed bottom-4 right-4 px-4 py-2 bg-black text-white rounded hover:bg-gray-800 transition";
    themeBtn.textContent = "Toggle Theme";
    themeBtn.addEventListener("click", toggleBackgroundTheme);
    document.body.appendChild(themeBtn);
  </script>
</body>
</html>