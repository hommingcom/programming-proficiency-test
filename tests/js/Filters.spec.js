import MainMenu from '@/views/MainMenu.vue';
import { shallowMount } from '@vue/test-utils';

describe('Filters work', () => {
  it('filters by userId', () => {
    const wrapper = shallowMount(MainMenu);

    wrapper.setData({
      filters: { userId: 1 },
      properties: [
        { id: 1, userId: 1 },
        { id: 2, userId: 2 }
      ]
    });

    expect(wrapper.vm.filteredProperties.length).toBe(1);
  });
});
