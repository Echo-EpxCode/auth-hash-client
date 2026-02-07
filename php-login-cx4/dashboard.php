<?php
require 'auth_check.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-green-500 flex items-center justify-center">

    <!-- Dashboard Card -->
    <div class="bg-white w-full max-w-lg rounded-lg shadow-lg p-8 text-center">

        <h1 class="text-3xl font-bold text-gray-800 mb-4">
            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋
        </h1>

        <p class="text-gray-600 mb-8">
            You are now logged in to your dashboard.
        </p>

        <a href="logout.php"
           class="inline-block bg-red-500 text-white px-6 py-2 rounded-md hover:bg-red-600 transition font-semibold">
            Logout
        </a>

    </div>

</body>
</html>
