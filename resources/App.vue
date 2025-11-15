<template>
  <div class="min-h-screen flex flex-col">

    <h1
      class="text-5xl md:text-6xl font-extrabold text-center mb-8
            bg-clip-text text-transparent
            bg-gradient-to-r from-green-400 via-green-500 to-green-700
            drop-shadow-lg
            tracking-wide"
    >
      Gestión de Propiedades
    </h1>

    <main class="flex-1 w-full px-6">
      <router-view />
    </main>

  </div>
</template>

<script>
export default {
  name: 'App',
};
</script>
