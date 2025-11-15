<template>
  <div class="p-4 bg-gray-100 rounded-lg shadow mb-6">
    <h2 class="text-xl font-semibold mb-4">Filters</h2>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <label class="block font-medium mb-1">Usuario</label>
        <select
          v-model="localFilters.userId"
          @change="emitFilters"
          class="w-full border rounded p-2"
        >
          <option value="">Todos</option>
          <option v-for="u in users" :key="u.id" :value="u.id">
            {{ u.name }}
          </option>
        </select>
      </div>

      <div>
        <label class="block font-medium mb-1">Tipo de propiedad</label>
        <select
          v-model="localFilters.typeId"
          @change="emitFilters"
          class="w-full border rounded p-2"
        >
          <option value="">Todos</option>
          <option v-for="t in propertyTypes" :key="t.id" :value="t.id">
            {{ t.name }}
          </option>
        </select>
      </div>

      <div>
        <label class="block font-medium mb-1">Desde</label>
        <input
          type="date"
          v-model="localFilters.dateFrom"
          @input="emitFilters"
          class="w-full border rounded p-2"
        />
      </div>

      <div>
        <label class="block font-medium mb-1">Hasta</label>
        <input
          type="date"
          v-model="localFilters.dateTo"
          @input="emitFilters"
          class="w-full border rounded p-2"
        />
      </div>
    </div>

    <div class="mt-4">
      <button
        @click="$emit('reset')"
        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700"
      >
        Borrar filtros
      </button>
    </div>
  </div>
</template>

<script>
export default {
  props: ['users', 'propertyTypes', 'filters'],

  data() {
    return {
      localFilters: { ...this.filters },
    };
  },

  watch: {
    filters: {
      deep: true,
      handler(newVal) {
        this.localFilters = { ...newVal };
      },
    },
  },

  methods: {
    emitFilters() {
      this.$emit('update:filters', { ...this.localFilters });
    },
  },
};
</script>
