import { shallowMount } from "@vue/test-utils";
import PropertyTable from "@/components/PropertyTable.vue";

describe("getMonthsRented", () => {
  it("correctly calculates months rented", () => {
    const p = {
      rentedFrom: new Date(2020, 0, 1),
      rentedTo: new Date(2020, 3, 1)
    };

    const wrapper = shallowMount(PropertyTable, {
      propsData: {
        properties: [],
        users: [],
        propertyTypes: []
      }
    });

    const months = wrapper.vm.getMonthsRented(p);

    expect(months).toBe(3);
  });
});
