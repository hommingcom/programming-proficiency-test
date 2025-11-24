<template>
  <v-card class="p-4">
    <v-card-title class="px-0">
      <span class="text-2xl font-semibold text-gray-800">Properties</span>
    </v-card-title>
    <v-card-text class="px-0 pt-0">
      <div v-if="showFilters" class="d-flex align-center flex-wrap">
        <v-select
          v-model="filters.userId"
          :items="userItems"
          label="User"
          clearable
          dense
          hide-details
          class="mr-4"
          style="width: 180px;"
        />
        <v-select
          v-model="filters.typeId"
          :items="typeItems"
          label="Type"
          clearable
          dense
          hide-details
          class="mr-4"
          style="width: 180px;"
        />
        <v-text-field
          v-model="filters.from"
          label="From"
          type="date"
          dense
          clearable
          input-class="font-normal"
          hide-details
          class="mr-4"
          style="width: 180px;"
        />
        <v-text-field
          v-model="filters.to"
          label="To"
          type="date"
          dense
          clearable
          input-class="font-normal"
          hide-details
          style="width: 180px;"
        />
        <v-btn
          small
          class="ml-4 bg-emerald-400 hover:bg-emerald-500 text-white"
          @click="resetFilters"
        >
          Reset
        </v-btn>
      </div>
    </v-card-text>
    <v-data-table
      :headers="headers"
      :items="filtered"
      :items-per-page="10"
      class="elevation-1"
      dense
    >
      <template #item.rentedMonths="{ item }">
        {{ rentedMonths(item) }}
      </template>
      <template #item.currentlyRented="{ item }">
        <v-chip
          small
          :class="isCurrentlyRented(item) ? 'bg-emerald-500 text-white' : 'bg-red-500 text-white'"
        >
          {{ isCurrentlyRented(item) ? 'Yes' : 'No' }}
        </v-chip>
      </template>
      <template #item.owner="{ item }">
        {{ getUserName(item.userId) }}
      </template>
      <template #item.type="{ item }">
        {{ getPropertyTypeName(item.typeId) }}
      </template>
    </v-data-table>
  </v-card>
</template>

<script>
export default {
  name: 'PropertyList',
  props: {
    properties: { type: Array, required: true },
    users: { type: Array, required: true },
    propertyTypes: { type: Array, required: true },
    showFilters: { type: Boolean, default: true },
  },
  data() {
    return {
      filters: {
        userId: null,
        typeId: null,
        from: null,
        to: null,
      },
      headers: [
        { text: 'Name', value: 'name' },
        { text: 'Type', value: 'type' },
        { text: 'Owner', value: 'owner' },
        { text: 'Rented Months', value: 'rentedMonths', sortable: false },
        { text: 'Currently Rented', value: 'currentlyRented', sortable: false },
      ],
    };
  },
  computed: {
    userItems() {
      return this.users.map(u => ({ text: u.name, value: u.id }));
    },
    typeItems() {
      return this.propertyTypes.map(t => ({ text: t.name, value: t.id }));
    },
    filtered() {
      return this.properties.filter(p => {
        const userOk = !this.filters.userId || p.userId === this.filters.userId;
        const typeOk = !this.filters.typeId || p.typeId === this.filters.typeId;
        const dateOk = this.dateFilterOk(p);
        return userOk && typeOk && dateOk;
      });
    },
  },
  methods: {
    getPropertyTypeName(typeId) {
      const type = this.propertyTypes.find(pt => pt.id === typeId);
      return type ? type.name : 'Unknown';
    },
    getUserName(userId) {
      const user = this.users.find(u => u.id === userId);
      return user ? user.name : 'Unknown';
    },
    dateFilterOk(prop) {
      const hasFrom = !!this.filters.from;
      const hasTo = !!this.filters.to;
      if (!hasFrom && !hasTo) return true;

      // Si no tiene periodo de alquiler, no entra en filtro por fechas
      if (!prop.rentedFrom && !prop.rentedTo) return false;

      const fromDate = hasFrom ? new Date(this.filters.from) : new Date(-8640000000000000);
      const toDate = hasTo ? new Date(this.filters.to) : new Date(8640000000000000);
      const pStart = prop.rentedFrom ? new Date(prop.rentedFrom) : new Date(-8640000000000000);
      const pEnd = prop.rentedTo ? new Date(prop.rentedTo) : new Date(8640000000000000);

      // Overlap check: [pStart, pEnd] intersects [fromDate, toDate]
      return pStart <= toDate && pEnd >= fromDate;
    },
    rentedMonths(prop) {
      if (!prop.rentedFrom || !prop.rentedTo) return 0;
      const start = new Date(prop.rentedFrom);
      const end = new Date(prop.rentedTo);
      let months = (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth());
      return months < 0 ? 0 : months;
    },
    isCurrentlyRented(prop) {
      if (!prop.rentedFrom) return false;
      const now = new Date();
      const start = new Date(prop.rentedFrom);
      const end = prop.rentedTo ? new Date(prop.rentedTo) : null;
      return start <= now && (!end || end >= now);
    },
    resetFilters() {
      this.filters.userId = null;
      this.filters.typeId = null;
      this.filters.from = null;
      this.filters.to = null;
    },
  },
  created() {
    // Leer filtros desde la URL: ?user=1&type=2&from=2020-01-01&to=2020-12-31
    const params = new URLSearchParams(window.location.search);
    const user = params.get('user');
    const type = params.get('type');
    const from = params.get('from');
    const to = params.get('to');
    if (user) this.filters.userId = Number(user);
    if (type) this.filters.typeId = Number(type);
    if (from) this.filters.from = from;
    if (to) this.filters.to = to;
  }
};
</script>

<style scoped>
/* Estilos de cabecera de la tabla: más grandes y fondo azul claro */
::v-deep .v-data-table thead th {
  background-color: #dbeafe; /* azul claro (equiv. Tailwind blue-100) */
}
::v-deep .v-data-table thead th,
::v-deep .v-data-table thead th .v-data-table-header__content,
::v-deep .v-data-table thead th .v-data-table__text {
  font-size: 1.1rem !important;
  font-weight: 600;
}
</style>
