<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Portfolio</title>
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
<body class="bg-black text-green-400" x-data="homeManager">

    <nav class="bg-black border-b border-green-500 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="text-xl font-semibold text-green-500">Portfolio</a>
                <div class="ml-10 flex items-baseline space-x-8">
                    <a href="index.php" class="nav-link active text-green-400">Home</a>
                    <a href="projects.php" class="nav-link text-green-700 hover:text-green-400 transition">Projects</a>
                    <a href="certifications.php" class="nav-link text-green-700 hover:text-green-400 transition">Certifications</a>
                    <template x-if="!auth"><a href="login.php" class="text-green-700 hover:text-green-500 text-sm border border-green-800 px-3 py-1">Login</a></template>
                    <template x-if="auth"><a href="core/api.php?action=logout" class="text-red-500 hover:text-red-400 text-sm border border-red-900 px-3 py-1">Logout</a></template>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-green-500 mb-4">Paul Vincent Olega</h1>
            <p class="text-xl text-green-400 mb-2">Software Engineer</p>
            <p class="text-green-300">Code with purpose.</p>
        </div>

        <div class="mb-16 relative group">
            <div class="flex justify-between items-center border-b border-green-500 mb-6 pb-2">
                <h2 class="text-2xl font-semibold text-green-500">About</h2>
                <button x-show="auth" @click="openAboutModal()" class="text-xs border border-green-500 px-2 py-1 hover:bg-green-500 hover:text-black">Edit</button>
            </div>
            <div class="space-y-4 text-green-300 leading-relaxed text-justify">
                <template x-for="(paragraph, index) in about" :key="index">
                    <p x-text="paragraph"></p>
                </template>
            </div>
        </div>

        <div class="mb-16">
            <div class="flex justify-between items-center border-b border-green-500 mb-6 pb-2">
                <h2 class="text-2xl font-semibold text-green-500">Skills</h2>
                <button x-show="auth" @click="editSkillsOpen = true" class="text-xs border border-green-500 px-2 py-1 hover:bg-green-500 hover:text-black">Manage</button>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <template x-for="skill in skills" :key="skill.id">
                    <div class="border border-green-500 p-4 text-center hover:bg-green-900/20 transition">
                        <div class="text-sm font-semibold text-green-400" x-text="skill.name"></div>
                    </div>
                </template>
            </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="projects.php" class="flex-1 border border-green-500 text-green-500 px-6 py-3 text-center hover:bg-green-500 hover:text-black transition">View Projects</a>
            <a href="certifications.php" class="flex-1 border border-green-500 text-green-500 px-6 py-3 text-center hover:bg-green-500 hover:text-black transition">View Certifications</a>
        </div>
    </main>

    <div x-show="editAboutOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm">
        <div class="bg-black border border-green-500 p-6 w-full max-w-3xl shadow-[0_0_20px_rgba(0,255,0,0.2)] flex flex-col max-h-[90vh]">
            <h3 class="text-xl text-green-500 mb-4 font-bold">Edit About Section</h3>
            <div class="flex-1 overflow-y-auto pr-2 mb-4 space-y-4">
                <template x-for="(para, index) in tempAbout" :key="index">
                    <div class="flex gap-2 items-start">
                        <textarea x-model="tempAbout[index]" rows="4" class="flex-1 bg-black border border-green-500 text-green-400 p-3 focus:outline-none"></textarea>
                        <button @click="removeParagraph(index)" class="mt-2 text-red-500 border border-red-900 p-2 hover:bg-red-900/20">Del</button>
                    </div>
                </template>
                <button @click="addParagraph()" class="w-full border border-dashed border-green-700 text-green-600 py-3 hover:bg-green-900/20">+ Add Section</button>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-green-900">
                <button @click="editAboutOpen = false" class="text-green-600 hover:text-green-400 px-4">Cancel</button>
                <button @click="saveAbout()" class="bg-green-500 text-black px-6 py-2 font-bold hover:bg-green-400">Save All</button>
            </div>
        </div>
    </div>

    <div x-show="editSkillsOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm">
        <div class="bg-black border border-green-500 p-6 w-full max-w-lg shadow-[0_0_20px_rgba(0,255,0,0.2)]">
            <h3 class="text-xl text-green-500 mb-4 font-bold">Manage Skills</h3>
            <div class="flex gap-2 mb-6">
                <input type="text" x-model="newSkill" placeholder="New Skill..." class="flex-1 bg-black border border-green-500 text-green-400 p-2 focus:outline-none">
                <button @click="addSkill()" class="bg-green-500 text-black px-4 font-bold hover:bg-green-400">+</button>
            </div>
            <div class="grid grid-cols-1 gap-2 max-h-60 overflow-y-auto pr-2">
                <template x-for="skill in skills" :key="skill.id">
                    <div class="flex gap-2 items-center">
                        <input type="text" 
                               x-model="skill.name" 
                               @change="updateSkill(skill.id, skill.name)"
                               class="flex-1 bg-black border border-green-800 text-green-300 p-2 text-sm focus:border-green-500 focus:outline-none focus:text-green-400 transition">
                        <button @click="removeSkill(skill.id)" class="text-red-500 border border-red-900 p-2 hover:bg-red-900/20" title="Delete">
                            Del
                        </button>
                    </div>
                </template>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button @click="editSkillsOpen = false; fetchData()" class="text-green-500 hover:text-green-300">Done</button>
            </div>
        </div>
    </div>
</body>
</html>