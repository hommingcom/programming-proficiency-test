<template>
  <tr>
    <td
      v-for="(value, key) in row"
      :key="key"
      class="border border-gray-200 px-3 py-2 text-center align-middle whitespace-nowrap"
    >
      {{ displayValue(value) }}
    </td>
  </tr>
</template>

<script>

export default {
  name: 'RowComponent',
  props: {
    row: {
      type: Object,
      required: true,
      default: () => {},
    },
  },
  data: () => ({
  }),
  methods: {
    displayValue(value) {
      if (this.isDate(value)) {
        return this.formatDate(new Date(value));
      }
      return value;
    },

    isDate(value) {
      if (value instanceof Date) return true;
      if (typeof value === 'string' && !Number.isNaN(Date.parse(value))) return true;
      return false;
    },

    formatDate(date) {
      if (!(date instanceof Date) || Number.isNaN(date)) return '';
      return date.toLocaleDateString('es-ES', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      });
    },
  },
};
</script>
