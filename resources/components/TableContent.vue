<template>
  <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
    <table class="min-w-full border-collapse text-sm text-left">
      <!-- Table Head -->
      <thead class="bg-gray-50 sticky top-0">
        <tr>
          <th
            v-for="(label, index) in tableHeaders"
            :key="index"
            scope="col"
            class="border-b border-gray-200 px-4 py-3 font-semibold text-gray-700 whitespace-nowrap"
          >
            {{ label }}
          </th>
        </tr>
      </thead>

      <tbody>
        <template v-if="filteredData?.length">
          <RowComponent
            v-for="(row, index) in filteredData"
            :key="row.id || index"
            :row="row"
            class="odd:bg-white even:bg-gray-50 hover:bg-gray-100 transition-colors duration-150"
          />
        </template>

        <tr v-else>
          <td
            :colspan="tableHeaders.length"
            class="text-center text-gray-500 py-8 italic bg-gray-50"
          >
            No se encontraron datos
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import RowComponent from '@/components/RowComponent.vue';

export default {
  name: 'TableContent',
  components: {
    RowComponent,
  },
  props: {
    users: {
      type: Array,
      required: true,
      default: () => [],
    },
    propertyTypes: {
      type: Array,
      required: true,
      default: () => [],
    },
    properties: {
      type: Array,
      required: true,
      default: () => [],
    },
    tableHeaders: {
      type: Array,
      required: true,
      default: () => [],
    },
    selectedUser: {
      type: String,
    },
    selectedType: {
      type: String,
    },
    selectedFromDate: {
      type: [Date, String, null],
      default: null,
    },
    selectedToDate: {
      type: [Date, String, null],
      default: null,
    },
  },
  data: () => ({
    tableData: [],
  }),
  mounted() {
    this.formatDataRows();
  },
  computed: {
    filteredData() {
      return this.tableData.filter((item) => {
        const matchUser = this.selectedUser === 'all' || item.userName === this.selectedUser;
        const matchType = this.selectedType === 'all' || item.typeName === this.selectedType;

        const from = this.selectedFromDate ? new Date(this.selectedFromDate) : null;
        const to = this.selectedToDate ? new Date(this.selectedToDate) : null;

        const rentedFrom = item.rentedFrom ? new Date(item.rentedFrom) : null;

        let matchDate = true;
        if (from && rentedFrom) {
          matchDate = rentedFrom >= from;
        }
        if (matchDate && to && rentedFrom) {
          matchDate = rentedFrom <= to;
        }
        return matchUser && matchType && matchDate;
      });
    },
  },
  methods: {
    formatDataRows() {
      const userMap = Object.fromEntries(this.users.map((u) => [u.id, u.name]));
      const typeMap = Object.fromEntries(this.propertyTypes.map((t) => [t.id, t.name]));

      this.tableData = this.properties
        .map((value) => ({
          userName: userMap[value.userId],
          propertyName: value.name,
          typeName: typeMap[value.typeId],
          rentedFrom: value.rentedFrom,
          rentedTo: value.rentedTo,
          monthsRented: this.monthsRented(value),
          itsCurrentlyRented: !!value.rentedFrom && !value.rentedTo ? 'Sí' : 'No',
        }));
    },
    monthsRented(property) {
      const { rentedFrom, rentedTo } = property || {};

      if (!rentedFrom) return 'Libre';

      const start = new Date(rentedFrom);
      const end = rentedTo ? new Date(rentedTo) : new Date();

      if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime())) return '';

      const from = start < end ? start : end;
      const to = start < end ? end : start;
      let months = (to.getFullYear() - from.getFullYear()) * 12 + (to.getMonth() - from.getMonth());
      let days = 0;

      const dayDiff = to.getDate() - from.getDate();
      if (dayDiff < 0) {
        months -= 1;
        const previousMonth = new Date(to.getFullYear(), to.getMonth(), 0).getDate();
        days = previousMonth + dayDiff;
      } else {
        days = dayDiff;
      }

      const mLabel = months === 1 ? 'mes' : 'meses';
      const dLabel = days === 1 ? 'día' : 'días';

      return `${months} ${mLabel} y ${days} ${dLabel}`;
    },
  },
};
</script>
