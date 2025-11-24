<template>
  <v-app>
    <div id="app" class="min-h-screen bg-gray-100">
      <v-container class="mt-4">
        <PropertyList
          :properties="properties"
          :users="users"
          :property-types="propertyTypes"
          :show-filters="true"
        />
      </v-container>
    </div>
  </v-app>
</template>

<script>
import { users, propertyTypes, properties } from '@/mocks/api';
import PropertyList from './components/PropertyList.vue';

export default {
  name: 'App',
  components: {
    PropertyList,
  },
  data: () => ({
    users,
    propertyTypes,
    properties,
  }),
};
</script>