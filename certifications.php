<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certifications - Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
    <script src="core/script.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&display=swap');
        body { font-family: 'JetBrains Mono', monospace; background-color: #000; color: #0f0; }
        .nav-link:hover, .nav-link.active { color: #0f0; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-black text-green-400" x-data="certificationsManager">

    <nav class="bg-black border-b border-green-500 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="text-xl font-semibold text-green-500">Portfolio</a>
                <div class="ml-10 flex items-baseline space-x-8">
                    <a href="index.php" class="nav-link text-green-700 hover:text-green-400">Home</a>
                    <a href="projects.php" class="nav-link text-green-700 hover:text-green-400">Projects</a>
                    <a href="certifications.php" class="nav-link active text-green-400">Certifications</a>
                    <template x-if="!auth"><a href="login.php" class="text-green-700 hover:text-green-500 text-sm border border-green-800 px-3 py-1">Login</a></template>
                    <template x-if="auth"><a href="core/api.php?action=logout" class="text-red-500 hover:text-red-400 text-sm border border-red-900 px-3 py-1">Logout</a></template>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex justify-between items-end mb-12 border-b border-green-900 pb-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-green-500 mb-2">Certifications</h1>
                <p class="text-green-300">Professional certifications</p>
            </div>
            <button x-show="auth" @click="openModal()" class="bg-green-500 text-black font-bold px-4 py-2 hover:bg-green-400">+ Add Cert</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="c in certs" :key="c.id">
                <div class="border border-green-500 relative hover:shadow-[0_0_10px_rgba(0,255,0,0.1)] transition bg-black">
                    
                    <div x-show="auth" class="absolute top-2 right-2 flex gap-2 z-10">
                        <button @click="openModal(c)" class="bg-black text-blue-400 text-xs border border-blue-900 px-1 hover:bg-blue-900">Edit</button>
                        <button @click="deleteCert(c.id)" class="bg-black text-red-400 text-xs border border-red-900 px-1 hover:bg-red-900">Del</button>
                    </div>

                    <template x-if="c.image_path">
                        <img :src="c.image_path" class="w-full h-40 object-cover border-b border-green-900 opacity-80 hover:opacity-100 transition">
                    </template>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-green-500 mb-2" x-text="c.title"></h3>
                        <p class="text-xs text-green-400 mb-3" x-text="c.issuer"></p>
                        <p class="text-sm text-green-300 mb-4 leading-relaxed" x-text="c.description"></p>
                        <div class="border-t border-green-500 pt-3 mt-3">
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-green-400">Issued:</span>
                                <span class="text-green-500" x-text="c.date_issued"></span>
                            </div>
                            <div class="flex justify-between text-xs">
                                <span class="text-green-400">ID:</span>
                                <span class="font-mono text-green-300" x-text="c.credential_id"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </main>

    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm">
        <div class="bg-black border border-green-500 p-6 w-full max-w-lg shadow-[0_0_20px_rgba(0,255,0,0.2)]">
            <h3 class="text-xl text-green-500 mb-6 font-bold" x-text="form.id ? 'Edit Cert' : 'New Cert'"></h3>
            
            <div class="space-y-3">
                <input type="text" x-model="form.title" placeholder="Title" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                
                <div class="text-xs text-green-600">Cert Image (Optional)</div>
                <input type="file" x-ref="fileInput" class="w-full bg-black border border-green-500 text-green-400 p-2 text-xs">

                <input type="text" x-model="form.issuer" placeholder="Issuer (e.g. Google)" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                <input type="text" x-model="form.date_issued" placeholder="Date (e.g. 2024)" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                <input type="text" x-model="form.credential_id" placeholder="Credential ID" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                <textarea x-model="form.description" rows="2" placeholder="Description" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button @click="modalOpen = false" class="text-green-600 hover:text-green-400">Cancel</button>
                <button @click="saveCert()" class="bg-green-500 text-black px-4 py-2 font-bold hover:bg-green-400">Save</button>
            </div>
        </div>
    </div>
</body>
</html>