<template>
  <div
    class="flex flex-col gap-1 w-full sm:w-52 relative"
    :class="{ 'z-20': showCalendar }"
  >
    <label v-if="label" class="font-semibold text-sm text-gray-700">
      {{ label }}
    </label>

    <select
      v-if="placeholder"
      v-model="selectedValue"
      class="px-3 py-2 border border-gray-300 rounded-3xl text-sm
             hover:ring-2 hover:ring-blue-500 hover:border-blue-500
             cursor-pointer transition-colors duration-150"
    >
      <option value="all">{{ placeholder }}</option>
      <option
        v-for="option in options"
        :key="option.value"
        :value="option.value"
      >
        {{ option.label }}
      </option>
    </select>

    <div v-else class="relative">
      <input
        type="text"
        :value="formattedDate"
        @focus="showCalendar = true"
        readonly
        placeholder="Selecciona una fecha"
        class="w-full px-4 py-2 border border-gray-300 rounded-3xl text-sm
               shadow-sm cursor-pointer transition-all duration-150
               hover:ring-2 hover:ring-blue-500 hover:border-blue-500"
      />

      <transition name="fade">
        <div
          v-if="showCalendar"
          class="absolute left-0 top-full mt-2 bg-white w-full border border-gray-200
                 rounded-3xl p-4 shadow-lg z-30"
        >
          <div class="flex justify-between items-center mb-2">
            <button @click="prevMonth" class="p-1 rounded hover:bg-gray-100">
              ‹
            </button>
            <p class="font-semibold text-gray-700">
              {{ monthNames[currentMonth] }} {{ currentYear }}
            </p>
            <button @click="nextMonth" class="p-1 rounded hover:bg-gray-100">
              ›
            </button>
          </div>

          <div class="grid grid-cols-7 gap-1 text-center text-xs font-medium text-gray-500 mb-1">
            <span v-for="day in weekDays" :key="day">{{ day }}</span>
          </div>

          <div class="grid grid-cols-7 gap-1 text-center text-sm">
            <div v-for="blank in firstDayOfMonth" :key="'b'+blank"></div>

            <button
              v-for="day in daysInMonth"
              :key="day"
              type="button"
              @click="selectDate(day)"
              class="p-1 rounded-full transition-colors duration-150"
              :class="[
                isSelected(day)
                  ? 'bg-green-500 text-white font-semibold'
                  : hoveredDay === day
                  ? 'bg-green-100'
                  : 'hover:bg-green-200',
              ]"
              @mouseenter="hoveredDay = day"
              @mouseleave="hoveredDay = null"
            >
              {{ day }}
            </button>
          </div>
        </div>
      </transition>
    </div>
  </div>
</template>

<script>
export default {
  name: 'dropdown-select',
  props: {
    value: [String, Number, Object, Date, Array],
    options: {
      type: Array,
      required: false,
    },
    placeholder: {
      type: String,
      required: false,
    },
    label: String,
  },
  data() {
    const currentDay = new Date();
    return {
      showCalendar: false,
      selectedDate: this.value,
      currentMonth: currentDay.getMonth(),
      currentYear: currentDay.getFullYear(),
      monthNames: [
        'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre',
      ],
      weekDays: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
      hoveredDay: null,
      bufferDate: [],
    };
  },
  computed: {
    selectedValue: {
      get() {
        return this.value || 'all';
      },
      set(val) {
        this.$emit('input', val);
      },
    },
    formattedDate() {
      if (!this.selectedDate || this.selectedDate.length === 0) {
        return '';
      }
      if (this.selectedDate.length === 1) {
        return this.selectedDate[0].toLocaleDateString('es-ES');
      }
      return `${this.selectedDate[0].toLocaleDateString('es-ES')} - ${this.selectedDate[this.selectedDate.length - 1].toLocaleDateString('es-ES')}`;
    },
    daysInMonth() {
      return Array.from(
        { length: new Date(this.currentYear, this.currentMonth + 1, 0).getDate() },
        (_, i) => i + 1,
      );
    },
    firstDayOfMonth() {
      const firstDay = new Date(this.currentYear, this.currentMonth, 1).getDay();
      return firstDay === 0 ? 0 : firstDay;
    },
  },
  watch: {
    value(newVal) {
      this.selectedDate = newVal;
    },
  },
  methods: {
    handleClickOutside(e) {
      if (!this.$el.contains(e.target)) {
        this.showCalendar = false;
      }
    },
    prevMonth() {
      if (this.currentMonth === 0) {
        this.currentMonth = 11;
        this.currentYear -= 1;
      } else {
        this.currentMonth -= 1;
      }
    },
    nextMonth() {
      if (this.currentMonth === 11) {
        this.currentMonth = 0;
        this.currentYear += 1;
      } else {
        this.currentMonth += 1;
      }
    },
    selectDate(day) {
      this.bufferDate.push(new Date(this.currentYear, this.currentMonth, day));
      if (this.bufferDate.length === 2) {
        this.selectedDate = this.bufferDate;
        this.bufferDate = [];
        this.showCalendar = false;
        this.$emit('input', this.selectedDate);
      }
    },
    isSelected(day) {
      if (!this.bufferDate || this.bufferDate.length === 0 || !this.hoveredDay) return false;
      return day >= this.bufferDate[0].getDate() && day <= this.hoveredDay;
    },
  },
  mounted() {
    document.addEventListener('click', this.handleClickOutside);
  },
  beforeDestroy() {
    document.removeEventListener('click', this.handleClickOutside);
  },
};
</script>
