<template>
  <div>
    <PropertyDetails
      :id="id"
      :properties="properties"
      :users="users"
      :propertyTypes="propertyTypes"
      @go-back="goBack"
    />
  </div>
</template>

<script>
import { properties, users, propertyTypes } from '@/mocks/api';
import PropertyDetails from '@/components/PropertyDetails.vue';

export default {
  name: 'TableManagement',

  props: ['id'],

  components: {
    PropertyDetails,
  },

  data() {
    return {
      properties,
      users,
      propertyTypes,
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

  methods: {
    goBack() {
      this.$router.push({ name: 'MainMenu' });
    },
  },
};
</script>
