<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Romantic Heart Shape</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .heart {
            position: relative;
            width: 100px;
            height: 90px;
            background-color: red;
            transform: rotate(-45deg);
            margin: 50px auto;
        }

        .heart::before,
        .heart::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 90px;
            background-color: red;
            border-radius: 50%;
        }

        .heart::before {
            top: -50px;
            left: 0;
        }

        .heart::after {
            left: 50px;
            top: 0;
        }

        .heart.beat {
            animation: beat 1s infinite ease-in-out;
        }

        @keyframes beat {
            0%, 100% {
                transform: scale(1) rotate(-45deg);
            }
            50% {
                transform: scale(1.2) rotate(-45deg);
            }
        }

        .romantic-text {
            font-family: 'Dancing Script', cursive;
            text-align: center;
            cursor: pointer;
        }

        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap');

        body {
            font-family: 'Dancing Script', cursive;
            cursor: url('https://cdn.custom-cursor.com/db11db37.png'), auto; /* Heart-shaped cursor */
        }
    </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen bg-pink-100">
    <div class="heart"></div>
    <div class="romantic-text text-4xl text-red-500 mt-5" id="romanticText">
        Love is in the air
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const heart = document.querySelector('.heart');
            const romanticText = document.getElementById('romanticText');

            romanticText.addEventListener('click', () => {
                heart.classList.add('beat');
            });
        });
    </script>
</body>
</html>
