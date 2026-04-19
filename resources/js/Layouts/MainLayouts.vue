<template>
  <div>
    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4 flex justify-between">
      <h1 class="font-bold">My App</h1>
      <div>
        <a href="/" class="mr-4 hover:underline">Home</a>
      </div>
    </nav>

    <!-- Content -->
    <main class="p-6">
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center p-4 mt-10">
      © 2026 My App
    </footer>
  </div>
</template>