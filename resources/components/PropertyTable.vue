<template>
  <div class="overflow-x-auto max-h-[500px]">
    <table class="min-w-full bg-white rounded-lg shadow text-center">
      <thead class="bg-gray-800 text-white sticky top-0 z-10">
        <tr>
          <th class="py-3 px-4">Propiedad</th>
          <th class="py-3 px-4">Usuario</th>
          <th class="py-3 px-4">Tipo</th>
          <th class="py-3 px-4">Desde</th>
          <th class="py-3 px-4">Hasta</th>
          <th class="py-3 px-4 text-center">Meses Alquilado</th>
          <th class="py-3 px-4 text-center">En vigor</th>
        </tr>
      </thead>

      <tbody>
        <tr
          v-for="p in properties"
          :key="p.id"
          class="border-b hover:bg-gray-50 cursor-pointer"
          @click="goToManagement(p.id)"
        >
          <td class="py-3 px-4">{{ p.name }}</td>
          <td class="py-3 px-4">{{ getUser(p.userId).name }}</td>
          <td class="py-3 px-4">{{ getType(p.typeId).name }}</td>
          <td class="py-3 px-4">{{ formatDate(p.rentedFrom) }}</td>
          <td class="py-3 px-4">{{ formatDate(p.rentedTo) }}</td>
          <td class="py-3 px-4 text-center">
            {{ getMonthsRented(p) }}
          </td>

          <td class="py-3 px-4 text-center">
            <span
              :class="
                isRented(p)
                  ? 'bg-green-200 text-green-800 px-2 py-1 rounded'
                  : 'bg-red-200 text-red-800 px-2 py-1 rounded'
              "
            >
              {{ isRented(p) ? 'Sí' : 'No' }}
            </span>
          </td>
        </tr>

        <tr v-if="properties.length === 0">
          <td colspan="8" class="py-10 text-center">
            <div
              class="
                bg-yellow-100 border-l-4 border-yellow-500
                text-yellow-700 p-6 rounded-lg shadow-md inline-block
              "
            >
              <h3 class="text-xl font-semibold mb-2">Vaya...</h3>
              <p class="text-gray-700">
                No hay datos para mostrar con estos filtros.
              </p>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  props: ['properties', 'users', 'propertyTypes'],

  methods: {
    getUser(id) {
      return this.users.find((x) => x.id === id) || {};
    },

    getType(id) {
      return this.propertyTypes.find((x) => x.id === id) || {};
    },

    formatDate(d) {
      return d ? d.toISOString().split('T')[0] : '-';
    },

    isRented(p) {
      const parse = (d) => {
        if (!d) return null;
        if (d instanceof Date) return d;

        const parsed = new Date(d);
        return Number.isNaN(parsed.getTime()) ? null : parsed;
      };

      const from = parse(p.rentedFrom);
      const to = parse(p.rentedTo);

      if (!from) return false;

      const today = new Date();
      today.setHours(0, 0, 0, 0);

      const f = new Date(from);
      f.setHours(0, 0, 0, 0);

      if (!to) {
        return f <= today;
      }

      const t = new Date(to);
      t.setHours(0, 0, 0, 0);

      return f <= today && today <= t;
    },

    getMonthsRented(p) {
      if (!p.rentedFrom) return 0;

      const start = new Date(p.rentedFrom);
      const end = p.rentedTo
        ? new Date(p.rentedTo)
        : new Date();

      return (
        (end.getFullYear() - start.getFullYear()) * 12
        + (end.getMonth() - start.getMonth())
      );
    },

    goToManagement(id) {
      this.$router.push({ name: 'TableManagement', params: { id } });
    },
  },
};
</script>
