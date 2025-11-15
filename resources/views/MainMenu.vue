<template>
  <div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-end mb-4 gap-x-4">
      <button
        @click="showFilters = !showFilters"
        class="mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
      >
        Filtros
      </button>

      <button
        class="mb-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700"
        @click="newProperty"
      >
        Nueva Propiedad
      </button>
    </div>

    <div v-show="showFilters" class="mb-6">
      <PropertyFilters
        :users="users"
        :propertyTypes="propertyTypes"
        :filters="filters"
        @update:filters="filters = $event"
        @reset="resetFilters"
      />
    </div>

    <PropertyTable
      :properties="filteredProperties"
      :users="users"
      :propertyTypes="propertyTypes"
    />
  </div>
</template>

<script>
import { users, propertyTypes, properties } from '@/mocks/api';
import PropertyTable from '@/components/PropertyTable.vue';
import PropertyFilters from '@/components/PropertyFilters.vue';

export default {
  name: 'MainMenu',

  components: {
    PropertyTable,
    PropertyFilters,
  },

  data() {
    return {
      users,
      propertyTypes,
      properties,
      filters: {
        userId: '',
        typeId: '',
        dateFrom: '',
        dateTo: '',
      },
      showFilters: false,
    };
  },

  computed: {
    filteredProperties() {
      return (
        this.properties
          // Filtrar por usuario
          .filter((p) => {
            if (!this.filters.userId) return true;
            return p.userId === Number(this.filters.userId);
          })

          // Filtrar por tipo
          .filter((p) => {
            if (!this.filters.typeId) return true;
            return p.typeId === Number(this.filters.typeId);
          })

          // Filtrar fecha desde
          .filter((p) => {
            if (!this.filters.dateFrom) return true;
            return p.rentedFrom && p.rentedFrom >= new Date(this.filters.dateFrom);
          })

          // Filtrar fecha hasta
          .filter((p) => {
            if (!this.filters.dateTo) return true;
            return p.rentedTo && p.rentedTo <= new Date(this.filters.dateTo);
          })
      );
    },
  },

  mounted() {
    const params = new URLSearchParams(window.location.search);

    if (params.has('user')) {
      this.filters.userId = Number(params.get('user'));
    }

    if (params.has('type')) {
      this.filters.typeId = Number(params.get('type'));
    }

    if (params.has('from')) {
      this.filters.dateFrom = params.get('from');
    }

    if (params.has('to')) {
      this.filters.dateTo = params.get('to');
    }
  },

  methods: {
    resetFilters() {
      this.filters = {
        userId: '',
        typeId: '',
        dateFrom: '',
        dateTo: '',
      };
    },

    newProperty() {
      this.$router.push({
        name: 'TableManagement',
        params: { id: 0 },
      });
    },
  },
};
</script>
