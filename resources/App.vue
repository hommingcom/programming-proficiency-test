<template>
  <div id="app" class="min-h-screen p-6">
    <div class="mx-auto max-w-6xl">
      <h2 class="text-2xl font-semibold text-slate-800 mb-4">Properties</h2>

      <div class="flex flex-wrap gap-3 items-end mb-4">
        <label class="flex flex-col">
          <span class="text-sm text-slate-600">User</span>
          <select
            v-model.number="filters.selectedUserId"
            :class="[
              'mt-1',
              'rounded-md',
              'border',
              'border-slate-300',
              'bg-white',
              'px-3',
              'py-2',
              'text-slate-800',
              'shadow-sm',
              'focus:border-primary-400',
              'focus:outline-none',
              'focus:ring-2',
              'focus:ring-primary-200',
            ]"
          >
          <option :value="null">All</option>
          <option
            v-for="u in users"
            :key="u.id"
            :value="u.id"
          >
            {{ u.name }}
          </option>
          </select>
        </label>

        <label class="flex flex-col">
          <span class="text-sm text-slate-600">Type</span>
          <select
            v-model.number="filters.selectedTypeId"
            :class="[
              'mt-1',
              'rounded-md',
              'border',
              'border-slate-300',
              'bg-white',
              'px-3',
              'py-2',
              'text-slate-800',
              'shadow-sm',
              'focus:border-primary-400',
              'focus:outline-none',
              'focus:ring-2',
              'focus:ring-primary-200',
            ]"
          >
          <option :value="null">All</option>
          <option
            v-for="t in propertyTypes"
            :key="t.id"
            :value="t.id"
          >
            {{ t.name }}
          </option>
          </select>
        </label>

        <label class="flex flex-col">
          <span class="text-sm text-slate-600">Date from</span>
          <input
            v-model="filters.dateFrom"
            type="date"
            :class="[
              'mt-1',
              'rounded-md',
              'border',
              'border-slate-300',
              'bg-white',
              'px-3',
              'py-2',
              'text-slate-800',
              'shadow-sm',
              'focus:border-primary-400',
              'focus:outline-none',
              'focus:ring-2',
              'focus:ring-primary-200',
            ]"
          />
        </label>

        <label class="flex flex-col">
          <span class="text-sm text-slate-600">Date to</span>
          <input
            v-model="filters.dateTo"
            type="date"
            :class="[
              'mt-1',
              'rounded-md',
              'border',
              'border-slate-300',
              'bg-white',
              'px-3',
              'py-2',
              'text-slate-800',
              'shadow-sm',
              'focus:border-primary-400',
              'focus:outline-none',
              'focus:ring-2',
              'focus:ring-primary-200',
            ]"
          />
        </label>

        <button
          :class="[
            'h-9',
            'px-4',
            'rounded-md',
            'bg-blue-600',
            'text-white',
            'font-medium',
            'hover:bg-blue-700',
            'focus:outline-none',
            'focus:ring-2',
            'focus:ring-blue-300',
          ]"
          @click="resetFilters"
        >
          Reset
        </button>
      </div>

      <div class="overflow-auto rounded-md border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full">
          <thead class="bg-slate-50 text-slate-700">
            <tr>
              <th
                :class="[
                  'px-3','py-2','text-left','border-b','border-slate-200','font-semibold',
                ]"
              >
                Name
              </th>
              <th
                :class="[
                  'px-3','py-2','text-left','border-b','border-slate-200','font-semibold',
                ]"
              >
                User
              </th>
              <th
                :class="[
                  'px-3','py-2','text-left','border-b','border-slate-200','font-semibold',
                ]"
              >
                Type
              </th>
              <th
                :class="[
                  'px-3','py-2','text-left','border-b','border-slate-200','font-semibold',
                ]"
              >
                Rented From
              </th>
              <th
                :class="[
                  'px-3','py-2','text-left','border-b','border-slate-200','font-semibold',
                ]"
              >
                Rented To
              </th>
              <th
                :class="[
                  'px-3','py-2','text-left','border-b','border-slate-200','font-semibold',
                ]"
              >
                Months Rented
              </th>
              <th
                :class="[
                  'px-3','py-2','text-left','border-b','border-slate-200','font-semibold',
                ]"
              >
                Currently Rented
              </th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="p in displayedProperties"
              :key="p.id"
              class="odd:bg-white even:bg-slate-50 hover:bg-primary-50 transition-colors"
            >
              <td class="px-3 py-2 border-b border-slate-100">{{ p.name }}</td>
              <td class="px-3 py-2 border-b border-slate-100">{{ userNameById(p.userId) }}</td>
              <td class="px-3 py-2 border-b border-slate-100">{{ typeNameById(p.typeId) }}</td>
              <td class="px-3 py-2 border-b border-slate-100">{{ formatDate(p.rentedFrom) }}</td>
              <td class="px-3 py-2 border-b border-slate-100">{{ formatDate(p.rentedTo) }}</td>
              <td class="px-3 py-2 border-b border-slate-100">{{ p._monthsRented }}</td>
              <td class="px-3 py-2 border-b border-slate-100">
                <span
                  :class="[
                    'inline-flex','items-center','px-2','py-0.5','rounded','text-xs','font-medium',
                    p._currentlyRented
                      ? 'bg-primary-100 text-primary-800 border border-primary-200'
                      : 'bg-slate-100 text-slate-700 border border-slate-200',
                  ]"
                >
                  {{ p._currentlyRented ? 'Yes' : 'No' }}
                </span>
              </td>
            </tr>
            <tr v-if="displayedProperties.length === 0">
              <td class="px-3 py-2 border-b border-slate-100 text-center" colspan="7">
                No results
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import { users, propertyTypes, properties } from '@/mocks/api';

function parseDateStringToDate(value) {
  if (!value) return null;
  const d = new Date(value);
  return Number.isNaN(d.getTime()) ? null : d;
}

function computeFullMonthsBetween(startDate, endDate) {
  if (!startDate || !endDate) return 0;
  const start = new Date(
    startDate.getFullYear(),
    startDate.getMonth(),
    startDate.getDate(),
  );
  const end = new Date(
    endDate.getFullYear(),
    endDate.getMonth(),
    endDate.getDate(),
  );
  let months = (
    (end.getFullYear() - start.getFullYear()) * 12
    + (end.getMonth() - start.getMonth())
  );
  if (end.getDate() < start.getDate()) {
    months -= 1;
  }
  return Math.max(0, months);
}

export default {
  name: 'App',
  data: () => ({
    users,
    propertyTypes,
    properties,
    filters: {
      selectedUserId: null,
      selectedTypeId: null,
      dateFrom: '',
      dateTo: '',
    },
  }),
  computed: {
    filteredProperties() {
      const selectedUserId = this.filters.selectedUserId || null;
      const selectedTypeId = this.filters.selectedTypeId || null;
      const fFrom = parseDateStringToDate(this.filters.dateFrom);
      const fTo = parseDateStringToDate(this.filters.dateTo);

      return this.properties.filter((p) => {
        if (selectedUserId && p.userId !== selectedUserId) return false;
        if (selectedTypeId && p.typeId !== selectedTypeId) return false;

        if (fFrom || fTo) {
          const pFrom = (
            p.rentedFrom instanceof Date ? p.rentedFrom : null
          );
          const pTo = (
            p.rentedTo instanceof Date ? p.rentedTo : null
          );
          // If property has never been rented, exclude on date filtering
          if (!pFrom && !pTo) return false;
          const rangeFrom = (
            fFrom || new Date(-8640000000000000)
          );
          const rangeTo = (
            fTo || new Date(8640000000000000)
          );
          // if only one date exists, use it for overlap check
          const propFrom = pFrom || pTo;
          // open-ended rentals count up to today
          const propTo = pTo || new Date();

          const overlaps = propFrom <= rangeTo && propTo >= rangeFrom;
          if (!overlaps) return false;
        }
        return true;
      });
    },
    displayedProperties() {
      const now = new Date();
      return this.filteredProperties.map((p) => {
        const rentedFrom = (
          p.rentedFrom instanceof Date ? p.rentedFrom : null
        );
        const rentedTo = (
          p.rentedTo instanceof Date ? p.rentedTo : null
        );
        const end = rentedTo || now;
        const months = rentedFrom ? computeFullMonthsBetween(rentedFrom, end) : 0;
        const isCurrently = Boolean(rentedFrom) && !rentedTo;
        return {
          ...p,
          _monthsRented: months,
          _currentlyRented: isCurrently,
        };
      });
    },
  },
  methods: {
    userNameById(id) {
      const u = this.users.find((x) => x.id === id);
      return u ? u.name : '';
    },
    typeNameById(id) {
      const t = this.propertyTypes.find((x) => x.id === id);
      return t ? t.name : '';
    },
    formatDate(d) {
      if (!(d instanceof Date)) return '';
      const yyyy = d.getFullYear();
      const mm = String(d.getMonth() + 1).padStart(2, '0');
      const dd = String(d.getDate()).padStart(2, '0');
      return `${yyyy}-${mm}-${dd}`;
    },
    resetFilters() {
      this.filters.selectedUserId = null;
      this.filters.selectedTypeId = null;
      this.filters.dateFrom = '';
      this.filters.dateTo = '';
    },
    applyFiltersFromUrl() {
      try {
        if (typeof window === 'undefined' || !window.location) return;
        const qs = new URLSearchParams(window.location.search);
        const user = qs.get('user');
        const type = qs.get('type');
        const from = qs.get('from');
        const to = qs.get('to');
        this.filters.selectedUserId = user ? Number(user) : null;
        this.filters.selectedTypeId = type ? Number(type) : null;
        this.filters.dateFrom = from || '';
        this.filters.dateTo = to || '';
      } catch (e) {
        // ignore URL parsing errors gracefully
      }
    },
  },
  created() {
    this.applyFiltersFromUrl();
  },
};
</script>

<style scoped>
</style>
