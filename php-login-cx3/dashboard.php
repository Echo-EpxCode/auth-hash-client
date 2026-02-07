<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-md px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-800">
            Dashboard
        </h1>

        <div class="flex items-center space-x-4">
            <span class="text-gray-700 font-medium">
                <?php echo htmlspecialchars($_SESSION["name"]); ?>
            </span>

            <a href="auth/logout.php"
               class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition">
                Logout
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="p-6">
        <div class="max-w-4xl mx-auto">

            <!-- Welcome Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">
                    Welcome back, <?php echo htmlspecialchars($_SESSION["name"]); ?> 👋
                </h2>
                <p class="text-gray-600 mt-2">
                    You are successfully logged in to your dashboard.
                </p>
            </div>

            <!-- Dashboard Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Profile
                    </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        View and update your account details.
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Activity
                    </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Check your recent login activity.
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Settings
                    </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Manage your preferences and security.
                    </p>
                </div>

            </div>

        </div>
    </main>

</body>
</html>
