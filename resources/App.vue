<template>
  <div id="app" class="p-2 md:p-8 flex flex-col items-center">
    <div
      class="w-full max-w-5xl mb-6 flex flex-col sm:flex-row sm:items-end
        sm:justify-between gap-4 p-4 rounded-3xl"
    >
      <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto flex-wrap">
        <DropdownSelect v-model="selectedDates" :label="date"/>
        <DropdownSelect
          v-model="selectedUser"
          :options="mapUsers"
          placeholder="Todos los usuarios"
          label="Usuarios"
        />
        <DropdownSelect
          v-model="selectedType"
          :options="mapPropertyTypes"
          placeholder="Cualquier tipo"
          label="Tipos"
        />
        <div v-if="hasActiveFilters" class="p-2 border border-gray-300 rounded-3xl text-sm
             hover:ring-2 hover:ring-blue-500 hover:border-blue-500
             cursor-pointer transition-colors duration-150 text-white bg-green-500 mt-auto"
             @click="clearFilters()">
          Limpiar filtros
        </div>
      </div>
    </div>

    <div class="min-w-full bg-white rounded-xl shadow border border-gray-200
             overflow-hidden">
      <TableContent
        :users="users"
        :propertyTypes="propertyTypes"
        :properties="properties"
        :tableHeaders="tableHeaders"
        :selectedUser="selectedUser"
        :selectedType="selectedType"
        :selectedFromDate="selectedDates[0]"
        :selectedToDate="selectedDates[1]"
      />
    </div>
  </div>
</template>

<script>
import { users, propertyTypes, properties } from '@/mocks/api';
import TableContent from '@/components/TableContent.vue';
import DropdownSelect from '@/components/DropdownSelect.vue';

export default {
  name: 'App',
  components: {
    TableContent,
    DropdownSelect,
  },
  data: () => ({
    users,
    propertyTypes,
    properties,
    selectedUser: 'all',
    selectedType: 'all',
    selectedDates: [],
    date: 'Fecha',
    toLabel: 'Hasta',
    tableHeaders: [
      'Usuario', 'Propiedad', 'Tipo', 'Desde', 'Hasta', 'Total',
      'Alquilado',
    ],
    userList: [],
  }),
  computed: {
    mapUsers() {
      return [
        ...this.users.map((user) => ({
          value: user.name,
          label: user.name,
        })),
      ];
    },
    mapPropertyTypes() {
      return [
        ...this.propertyTypes.map((type) => ({
          value: type.name,
          label: type.name,
        })),
      ];
    },
    hasActiveFilters() {
      const q = this.$route.query;
      return q.user || q.type || q.from || q.to;
    },
  },
  watch: {
    selectedUser() {
      this.updateQueryParams();
    },
    selectedType() {
      this.updateQueryParams();
    },
    selectedDates() {
      this.updateQueryParams();
    },
  },
  mounted() {
    this.applyFiltersFromRoute();
  },
  methods: {
    clearFilters() {
      this.selectedUser = 'all';
      this.selectedType = 'all';
      this.selectedDates = [];
    },
    applyFiltersFromRoute() {
      const {
        user,
        type,
        from,
        to,
      } = this.$route.query;

      if (user) this.selectedUser = user;
      if (type) this.selectedType = type;
      if (from) this.selectedDates.push(new Date(from));
      if (to) this.selectedDates.push(new Date(to));
    },

    updateQueryParams() {
      this.$router.replace({
        query: {
          user: this.selectedUser !== 'all' ? this.selectedUser : undefined,
          type: this.selectedType !== 'all' ? this.selectedType : undefined,
          from: this.selectedDates.length > 0
            ? this.selectedDates[0].toISOString().split('T')[0]
            : undefined,
          to: this.selectedDates.length > 1
            ? this.selectedDates[1].toISOString().split('T')[0]
            : undefined,
        },
      });
    },
  },
};
</script>
