<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthday Gift</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-md rounded-lg p-6 max-w-md w-full">
        <h1 class="text-2xl font-bold text-center mb-4">🎉 Birthday Gift 🎉</h1>
        <?php
        $date1 = new DateTime("28-3-2005");
        $date2 = new DateTime("now");
        $result = date_diff($date1, $date2);
        ?>
        <div class="text-center">
            <p class="text-lg font-semibold">You are:</p>
            <p class="text-xl text-blue-500 font-bold">
                <?php echo $result->format("%y years, %m months, %d days"); ?>
            </p>
            <p class="text-lg font-semibold mt-2">Total Days:</p>
            <p class="text-xl text-green-500 font-bold">
                <?php echo $result->format("%R%a days"); ?>
            </p>
        </div>
        <button id="giftButton" class="mt-6 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 w-full">
            Click for a Surprise Gift!
        </button>
        <div id="giftMessage" class="hidden mt-4 text-center text-lg text-purple-500 font-semibold">
            🎁 You deserve all the happiness in the world! 🎁
        </div>
    </div>
    <script>
        document.getElementById('giftButton').addEventListener('click', function() {
            const giftMessage = document.getElementById('giftMessage');
            giftMessage.classList.toggle('hidden');
        });
    </script>
</body>
</html>
