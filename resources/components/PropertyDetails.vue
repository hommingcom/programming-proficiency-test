<template>
  <div class="p-6">
    <div class="flex gap-3 mb-4" v-if="property">
      <button
        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
        @click="$emit('go-back')"
      >
        Volver
      </button>
      <button
        v-if="property.id && !editing"
        class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600"
        @click="startEdit"
      >
        Editar
      </button>
      <button
        v-if="editing"
        class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600"
        @click="saveEdit"
      >
        Guardar
      </button>
      <button
        v-if="editing"
        class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600"
        @click="cancelEdit"
      >
        Cancelar
      </button>
      <button
        v-if="property.id"
        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600"
        @click="emitDelete"
      >
        Borrar
      </button>
    </div>

    <div v-if="property">
      <h2 class="text-2xl font-bold mb-4">
        {{ property.id ? 'Detalles de la propiedad' : 'Nueva Propiedad' }}
      </h2>

      <table class="min-w-full bg-white rounded-lg shadow text-center">
        <thead class="bg-gray-800 text-white">
          <tr>
            <th class="py-3 px-4 text-center">Campo</th>
            <th class="py-3 px-4 text-center">Valor</th>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td class="border px-4 py-2">Nombre</td>
            <td class="border px-4 py-2">
              <input
                v-if="editing"
                v-model="editableProperty.name"
                class="border rounded px-2 py-1 w-full"
              />
              <span v-else>{{ property.name }}</span>
            </td>
          </tr>

          <tr>
            <td class="border px-4 py-2">Usuario</td>
            <td class="border px-4 py-2">
              <select
                v-if="editing"
                v-model="editableProperty.userId"
                class="border rounded px-2 py-1 w-full"
              >
                <option v-for="u in users" :key="u.id" :value="u.id">
                  {{ u.name }}
                </option>
              </select>
              <span v-else>{{ getUser(property.userId).name }}</span>
            </td>
          </tr>

          <tr>
            <td class="border px-4 py-2">Tipo</td>
            <td class="border px-4 py-2">
              <select
                v-if="editing"
                v-model="editableProperty.typeId"
                class="border rounded px-2 py-1 w-full"
              >
                <option v-for="t in propertyTypes" :key="t.id" :value="t.id">
                  {{ t.name }}
                </option>
              </select>
              <span v-else>{{ getType(property.typeId).name }}</span>
            </td>
          </tr>

          <tr>
            <td class="border px-4 py-2">Desde</td>
            <td class="border px-4 py-2">
              <input
                type="date"
                v-if="editing"
                v-model="editableProperty.rentedFrom"
                class="border rounded px-2 py-1 w-full"
              />
              <span v-else>{{ formatDate(property.rentedFrom) }}</span>
            </td>
          </tr>

          <tr>
            <td class="border px-4 py-2">Hasta</td>
            <td class="border px-4 py-2">
              <input
                type="date"
                v-if="editing"
                v-model="editableProperty.rentedTo"
                class="border rounded px-2 py-1 w-full"
              />
              <span v-else>{{ formatDate(property.rentedTo) }}</span>
            </td>
          </tr>

          <tr>
            <td class="border px-4 py-2">Meses alquilado</td>
            <td class="border px-4 py-2">
              {{ getMonthsRented(property) }}
            </td>
          </tr>

          <tr>
            <td class="border px-4 py-2">En vigor</td>
            <td class="border px-4 py-2">
              <span
                :class="isRented(editing ? editableProperty : property)
                  ? 'bg-green-200 text-green-800 px-2 py-1 rounded'
                  : 'bg-red-200 text-red-800 px-2 py-1 rounded'"
              >
                {{
                  isRented(editing ? editableProperty : property)
                    ? 'Sí'
                    : 'No'
                }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-else class="text-red-500">
      No se encontró la propiedad con ID {{ id }}.
    </div>
  </div>
</template>

<script>
export default {
  props: ['id', 'properties', 'users', 'propertyTypes'],

  data() {
    return {
      editing: false,
      editableProperty: null,
    };
  },

  computed: {
    property() {
      const pid = Number(this.id);
      if (pid === 0) {
        return {
          id: null,
          name: '',
          userId: null,
          typeId: null,
          rentedFrom: null,
          rentedTo: null,
        };
      }
      return this.properties.find((p) => p.id === pid);
    },
  },

  watch: {
    property: {
      immediate: true,
      handler(newVal) {
        if (!newVal) return;
        this.editableProperty = {
          ...newVal,
          rentedFrom: newVal.rentedFrom
            ? newVal.rentedFrom.toISOString().split('T')[0]
            : null,
          rentedTo: newVal.rentedTo
            ? newVal.rentedTo.toISOString().split('T')[0]
            : null,
        };
      },
    },
  },

  mounted() {
    if (!this.property.id) {
      this.editing = true;
    }
  },

  methods: {
    startEdit() {
      this.editing = true;
    },

    cancelEdit() {
      this.editing = false;
      this.editableProperty = { ...this.property };
    },

    saveEdit() {
      const payload = {
        ...this.editableProperty,
        rentedFrom: this.editableProperty.rentedFrom
          ? new Date(this.editableProperty.rentedFrom)
          : null,
        rentedTo: this.editableProperty.rentedTo
          ? new Date(this.editableProperty.rentedTo)
          : null,
      };

      if (!this.property.id) {
        this.$emit('create-property', payload);
        this.$emit('go-back');
        return;
      }

      this.$emit('update-property', payload);
      this.editing = false;
    },

    emitDelete() {
      this.$emit('delete-property', Number(this.id));
    },

    parseDate(d) {
      if (!d) return null;
      if (d instanceof Date) return d;
      const parsed = new Date(d);
      return Number.isNaN(parsed) ? null : parsed;
    },

    formatDate(d) {
      const parsed = this.parseDate(d);
      return parsed ? parsed.toISOString().split('T')[0] : '-';
    },

    isRented(p) {
      const from = this.parseDate(p.rentedFrom);
      const to = this.parseDate(p.rentedTo);
      if (!from) return false;

      const today = new Date();
      today.setHours(0, 0, 0, 0);

      const f = new Date(from);
      f.setHours(0, 0, 0, 0);

      if (!to) return f <= today;

      const t = new Date(to);
      t.setHours(0, 0, 0, 0);

      return f <= today && today <= t;
    },

    getMonthsRented(p) {
      if (!p.rentedFrom) return 0;
      const start = new Date(p.rentedFrom);
      const end = p.rentedTo ? new Date(p.rentedTo) : new Date();
      return (end.getFullYear() - start.getFullYear()) * 12
        + (end.getMonth() - start.getMonth());
    },

    getUser(id) {
      return this.users.find((x) => x.id === id) || {};
    },

    getType(id) {
      return this.propertyTypes.find((x) => x.id === id) || {};
    },
  },
};
</script>
