import { shallowMount } from '@vue/test-utils';
import PropertyTable from '@/components/PropertyTable.vue';

const mockUsers = [
  { id: 1, name: "Asur" }
];

const mockTypes = [
  { id: 1, name: "home" }
];

const mockProps = [
  {
    id: 1,
    userId: 1,
    typeId: 1,
    name: "Penthouse",
    rentedFrom: new Date(2020, 0, 1),
    rentedTo: null,
  }
];

describe('PropertyTable.vue', () => {
  it('renders one row', () => {
    const wrapper = shallowMount(PropertyTable, {
      propsData: {
        properties: mockProps,
        users: mockUsers,
        propertyTypes: mockTypes
      }
    });
    
    expect(wrapper.findAll('tbody tr').length).toBe(1);
  });

  it('shows property name', () => {
    const wrapper = shallowMount(PropertyTable, {
      propsData: {
        properties: mockProps,
        users: mockUsers,
        propertyTypes: mockTypes
      }
    });

    expect(wrapper.text()).toContain('Penthouse');
  });
});
