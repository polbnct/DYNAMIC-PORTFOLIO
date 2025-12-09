<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&display=swap');
        body { font-family: 'JetBrains Mono', monospace; background-color: #000; color: #0f0; }
    </style>
</head>
<body class="flex items-center justify-center h-screen bg-black">
    <div x-data="{ username: '', password: '', error: '' }" class="border border-green-500 p-8 w-full max-w-md shadow-[0_0_20px_rgba(0,255,0,0.1)]">
        <h1 class="text-2xl font-bold text-green-500 mb-6 text-center">System Login</h1>
        
        <form @submit.prevent="fetch('core/api.php?action=login', {
            method: 'POST',
            body: JSON.stringify({ username: username, password: password })
        }).then(res => res.json()).then(data => {
            if(data.success) window.location.href = 'index.php';
            else error = data.message;
        })">
            <div class="mb-4">
                <label class="block text-green-400 mb-2">Username</label>
                <input type="text" x-model="username" class="w-full bg-black border border-green-500 text-green-500 p-2 focus:outline-none">
            </div>
            <div class="mb-4">
                <label class="block text-green-400 mb-2">Password</label>
                <input type="password" x-model="password" class="w-full bg-black border border-green-500 text-green-500 p-2 focus:outline-none">
            </div>
            <p x-show="error" x-text="error" class="text-red-500 mb-4 text-sm"></p>
            <button type="submit" class="w-full bg-green-900/20 border border-green-500 text-green-500 py-2 hover:bg-green-500 hover:text-black transition">
                Authenticate
            </button>
            <a href="index.php" class="block text-center mt-4 text-sm text-green-700 hover:text-green-500">Return Home</a>
        </form>
    </div>
</body>
</html>