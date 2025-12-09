<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Portfolio</title>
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
<body class="bg-black text-green-400" x-data="projectsManager">

    <nav class="bg-black border-b border-green-500 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="text-xl font-semibold text-green-500">Portfolio</a>
                <div class="ml-10 flex items-baseline space-x-8">
                    <a href="index.php" class="nav-link text-green-700 hover:text-green-400">Home</a>
                    <a href="projects.php" class="nav-link active text-green-400">Projects</a>
                    <a href="certifications.php" class="nav-link text-green-700 hover:text-green-400">Certifications</a>
                    <template x-if="!auth"><a href="login.php" class="text-green-700 hover:text-green-500 text-sm border border-green-800 px-3 py-1">Login</a></template>
                    <template x-if="auth"><a href="core/api.php?action=logout" class="text-red-500 hover:text-red-400 text-sm border border-red-900 px-3 py-1">Logout</a></template>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex justify-between items-end mb-12 border-b border-green-900 pb-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-green-500 mb-2">Projects</h1>
                <p class="text-green-300">A collection of my recent work</p>
            </div>
            <button x-show="auth" @click="openModal()" class="bg-green-500 text-black font-bold px-4 py-2 hover:bg-green-400">+ Add Project</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <template x-for="p in projects" :key="p.id">
                <div class="border border-green-500 flex flex-col justify-between hover:shadow-[0_0_10px_rgba(0,255,0,0.1)] transition relative bg-black">
                    
                    <div x-show="auth" class="absolute top-2 right-2 flex gap-2 z-10">
                        <button @click="openModal(p)" class="bg-black text-blue-400 text-xs border border-blue-900 px-1 hover:bg-blue-900">Edit</button>
                        <button @click="deleteProject(p.id)" class="bg-black text-red-400 text-xs border border-red-900 px-1 hover:bg-red-900">Del</button>
                    </div>

                    <template x-if="p.image_path">
                        <img :src="p.image_path" class="w-full h-48 object-cover border-b border-green-900 opacity-80 hover:opacity-100 transition">
                    </template>
                    <template x-if="!p.image_path">
                        <div class="w-full h-48 bg-green-900/10 border-b border-green-900 flex items-center justify-center text-green-800 font-mono text-xs">NO IMAGE</div>
                    </template>

                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-green-500 mb-3" x-text="p.title"></h3>
                        <p class="text-sm text-green-300 mb-4 leading-relaxed" x-text="p.description"></p>
                        
                        <div class="flex flex-wrap gap-2">
                            <template x-for="tech in p.technologies.split(',')">
                                <span class="text-xs border border-green-500 px-2 py-1 text-green-400" x-text="tech.trim()"></span>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </main>

    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm">
        <div class="bg-black border border-green-500 p-6 w-full max-w-lg shadow-[0_0_20px_rgba(0,255,0,0.2)] max-h-screen overflow-y-auto">
            <h3 class="text-xl text-green-500 mb-6 font-bold" x-text="form.id ? 'Edit Project' : 'New Project'"></h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-xs text-green-600 mb-1">Title</label>
                    <input type="text" x-model="form.title" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-green-600 mb-1">Image (Optional)</label>
                    <input type="file" x-ref="fileInput" class="w-full bg-black border border-green-500 text-green-400 p-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs text-green-600 mb-1">Description</label>
                    <textarea x-model="form.description" rows="3" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs text-green-600 mb-1">Technologies (comma separated)</label>
                    <input type="text" x-model="form.technologies" placeholder="PHP, JS, Tailwind" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs text-green-600 mb-1">Link</label>
                    <input type="text" x-model="form.link" class="w-full bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button @click="modalOpen = false" class="text-green-600 hover:text-green-400">Cancel</button>
                <button @click="saveProject()" class="bg-green-500 text-black px-4 py-2 font-bold hover:bg-green-400">Save</button>
            </div>
        </div>
    </div>
</body>
</html>