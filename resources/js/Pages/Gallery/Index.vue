<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { useConfirm } from '../../composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
  items: Array,
});

const placementFilter = ref('all');
const filteredItems = computed(() => {
  if (placementFilter.value === 'all') return props.items;
  return props.items.filter((i) => i.placement === placementFilter.value);
});

const modalOpen = ref(false);
const editingItem = ref(null);

const form = useForm({
  _method: 'post',
  placement: 'home_bento',
  title: '',
  subtitle: '',
  caption: '',
  alt_text: '',
  card_size: 'portrait',
  sort_order: 1,
  is_active: true,
  image: null,
});

const openCreate = () => {
  editingItem.value = null;
  form.reset();
  form._method = 'post';
  form.placement = 'home_bento';
  form.card_size = 'portrait';
  form.sort_order = props.items.length + 1;
  form.is_active = true;
  form.image = null;
  modalOpen.value = true;
};

const openEdit = (item) => {
  editingItem.value = item;
  form._method = 'put';
  form.placement = item.placement;
  form.title = item.title ?? '';
  form.subtitle = item.subtitle ?? '';
  form.caption = item.caption ?? '';
  form.alt_text = item.alt_text ?? '';
  form.card_size = item.card_size ?? 'portrait';
  form.sort_order = item.sort_order ?? 1;
  form.is_active = !!item.is_active;
  form.image = null;
  modalOpen.value = true;
};

const submit = () => {
  const url = editingItem.value ? `/admin/gallery/${editingItem.value.id}` : '/admin/gallery';
  form.post(url, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      modalOpen.value = false;
    },
  });
};

const toggleActive = (item) => {
  router.post(`/admin/gallery/${item.id}`, {
    _method: 'put',
    placement: item.placement,
    title: item.title,
    subtitle: item.subtitle,
    caption: item.caption,
    alt_text: item.alt_text,
    card_size: item.card_size,
    sort_order: item.sort_order,
    is_active: !item.is_active,
  }, { preserveScroll: true });
};

const deleteItem = async (item) => {
  const ok = await askConfirm({
    title: 'Xóa ảnh thư viện',
    message: `Bạn có chắc chắn muốn xóa ảnh "${item.title || 'này'}"?`,
    confirmLabel: 'Xóa ảnh',
  });
  if (ok) {
    router.delete(`/admin/gallery/${item.id}`, { preserveScroll: true });
  }
};
</script>

<template>
  <Head title="Thư viện ảnh" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Thư viện ảnh</h1>
    </template>

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
      <div class="flex flex-wrap gap-2">
        <button
          v-for="tab in [
            { key: 'all', label: 'Tất cả' },
            { key: 'home_bento', label: 'Trang chủ' },
            { key: 'menu_bento', label: 'Trang Menu' },
            { key: 'press', label: 'Báo chí (Kontakt)' },
          ]"
          :key="tab.key"
          type="button"
          @click="placementFilter = tab.key"
          :class="[
            'px-3.5 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition',
            placementFilter === tab.key
              ? 'bg-gold text-void'
              : 'bg-surface text-ink-soft hover:text-ink',
          ]"
        >
          {{ tab.label }}
        </button>
      </div>

      <button @click="openCreate" type="button" class="px-4 py-2 rounded-md bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider transition">
        + Thêm ảnh mới
      </button>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      <div v-for="item in filteredItems" :key="item.id" class="bg-surface rounded-lg overflow-hidden flex flex-col">
        <div class="h-44 bg-void overflow-hidden">
          <img :src="item.image_url" :alt="item.alt_text || item.title" class="w-full h-full object-cover" />
        </div>
        <div class="p-4 flex-1 flex flex-col justify-between gap-3">
          <div>
            <span class="inline-block text-[11px] px-2 py-0.5 rounded bg-void border border-gold/15 text-gold-bright mb-1.5">{{ item.placement }}</span>
            <h3 class="font-medium text-ink text-sm">{{ item.title || '(Không tiêu đề)' }}</h3>
            <p v-if="item.caption" class="text-xs text-ink-muted mt-1 line-clamp-2">{{ item.caption }}</p>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-gold/10">
            <button @click="toggleActive(item)" type="button" class="text-xs transition" :class="item.is_active ? 'text-gold-bright' : 'text-ink-muted'">
              {{ item.is_active ? 'Đang bật' : 'Đang ẩn' }}
            </button>
            <div class="flex items-center gap-3">
              <button @click="openEdit(item)" type="button" class="text-xs text-ink-soft hover:text-gold-bright transition">Sửa</button>
              <button @click="deleteItem(item)" type="button" class="text-xs text-ink-muted hover:text-crimson-bright transition">Xóa</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Create / Edit Modal -->
    <div v-if="modalOpen" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" @click.self="modalOpen = false">
      <div class="bg-surface rounded-lg w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingItem ? 'Chỉnh sửa ảnh' : 'Thêm ảnh mới' }}</h3>
          <button type="button" @click="modalOpen = false" class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>

        <form @submit.prevent="submit" class="p-6 space-y-4 max-h-[82vh] overflow-y-auto">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Vị trí hiển thị</label>
              <select v-model="form.placement" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink">
                <option value="home_bento">Trang chủ (Bento)</option>
                <option value="menu_bento">Trang Menu (Bento)</option>
                <option value="press">Trang Kontakt (Báo chí)</option>
              </select>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Kích thước ô</label>
              <select v-model="form.card_size" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink">
                <option value="portrait">Ô thường (Portrait)</option>
                <option value="feature">Ô lớn nổi bật (Feature)</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề</label>
              <input v-model="form.title" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Thứ tự</label>
              <input v-model.number="form.sort_order" type="number" min="0" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>

          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Phụ đề (nếu có)</label>
            <input v-model="form.subtitle" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>

          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Caption (Lightbox)</label>
            <input v-model="form.caption" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>

          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">{{ editingItem ? 'Thay ảnh mới (tùy chọn)' : 'Chọn file ảnh' }}</label>
            <input @change="form.image = $event.target.files[0]" type="file" accept="image/*" :required="!editingItem" class="w-full text-xs text-ink-soft" />
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button @click="modalOpen = false" type="button" class="px-4 py-2 rounded bg-elevated text-ink-soft text-xs">Hủy</button>
            <button type="submit" :disabled="form.processing" class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ form.processing ? 'Đang lưu...' : 'Lưu ảnh' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
