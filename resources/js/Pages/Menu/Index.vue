<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { useConfirm } from '../../composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
  sections: Array,
});

const activeSectionId = ref(props.sections[0]?.id ?? null);

// Section Edit Modal
const editingSection = ref(null);
const sectionForm = useForm({
  _method: 'put',
  title: '',
  badge_price: '',
  header_note: '',
  side_caption_title: '',
  side_caption_text: '',
  extra_data: {},
  side_image: null,
  is_active: true,
});

const openEditSection = (sec) => {
  editingSection.value = sec;
  sectionForm.title = sec.title ?? '';
  sectionForm.badge_price = sec.badge_price ?? '';
  sectionForm.header_note = sec.header_note ?? '';
  sectionForm.side_caption_title = sec.side_caption_title ?? '';
  sectionForm.side_caption_text = sec.side_caption_text ?? '';
  sectionForm.extra_data = sec.extra_data ? JSON.parse(JSON.stringify(sec.extra_data)) : {};
  sectionForm.side_image = null;
  sectionForm.is_active = !!sec.is_active;
};

const submitSection = () => {
  sectionForm.post(`/admin/menu/sections/${editingSection.value.id}`, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      editingSection.value = null;
    },
  });
};

// Group Modal
const editingGroup = ref(null);
const addingGroupToSectionId = ref(null);
const groupForm = useForm({
  menu_section_id: null,
  name: '',
  is_vietnamese_style: false,
  column_position: 'full',
  sort_order: 1,
});

const openAddGroup = (sec) => {
  editingGroup.value = null;
  addingGroupToSectionId.value = sec.id;
  groupForm.reset();
  groupForm.menu_section_id = sec.id;
  groupForm.column_position = ['cocktails', 'wine'].includes(sec.tab_key) ? 'left' : 'full';
  groupForm.sort_order = (sec.groups?.length ?? 0) + 1;
};

const openEditGroup = (group) => {
  addingGroupToSectionId.value = null;
  editingGroup.value = group;
  groupForm.menu_section_id = group.menu_section_id;
  groupForm.name = group.name ?? '';
  groupForm.is_vietnamese_style = !!group.is_vietnamese_style;
  groupForm.column_position = group.column_position ?? 'full';
  groupForm.sort_order = group.sort_order ?? 1;
};

const submitGroup = () => {
  if (editingGroup.value) {
    groupForm.put(`/admin/menu/groups/${editingGroup.value.id}`, {
      preserveScroll: true,
      onSuccess: () => { editingGroup.value = null; },
    });
  } else {
    groupForm.post('/admin/menu/groups', {
      preserveScroll: true,
      onSuccess: () => { addingGroupToSectionId.value = null; },
    });
  }
};

const deleteGroup = async (group) => {
  const ok = await askConfirm({
    title: 'Xóa nhóm món',
    message: `Xóa nhóm "${group.name || 'này'}" và toàn bộ món ăn bên trong?`,
    confirmLabel: 'Xóa nhóm',
  });
  if (ok) {
    router.delete(`/admin/menu/groups/${group.id}`, { preserveScroll: true });
  }
};

// Item Modal
const editingItem = ref(null);
const addingToGroupId = ref(null);

const itemForm = useForm({
  menu_group_id: null,
  name: '',
  description: '',
  price: '',
  is_italic_desc: false,
  sort_order: 0,
  is_available: true,
});

const openAddItem = (group) => {
  editingItem.value = null;
  addingToGroupId.value = group.id;
  itemForm.reset();
  itemForm.menu_group_id = group.id;
  itemForm.sort_order = (group.items?.length ?? 0) + 1;
  itemForm.is_available = true;
};

const openEditItem = (item) => {
  addingToGroupId.value = null;
  editingItem.value = item;
  itemForm.menu_group_id = item.menu_group_id;
  itemForm.name = item.name ?? '';
  itemForm.description = item.description ?? '';
  itemForm.price = item.price ?? '';
  itemForm.is_italic_desc = !!item.is_italic_desc;
  itemForm.sort_order = item.sort_order ?? 0;
  itemForm.is_available = !!item.is_available;
};

const closeItemModal = () => {
  editingItem.value = null;
  addingToGroupId.value = null;
};

const submitItem = () => {
  if (editingItem.value) {
    itemForm.put(`/admin/menu/items/${editingItem.value.id}`, {
      preserveScroll: true,
      onSuccess: () => closeItemModal(),
    });
  } else {
    itemForm.post('/admin/menu/items', {
      preserveScroll: true,
      onSuccess: () => closeItemModal(),
    });
  }
};

const toggleAvailable = (item) => {
  router.put(`/admin/menu/items/${item.id}`, {
    name: item.name,
    description: item.description,
    price: item.price,
    is_italic_desc: item.is_italic_desc,
    sort_order: item.sort_order,
    is_available: !item.is_available,
  }, { preserveScroll: true });
};

const deleteItem = async (item) => {
  const ok = await askConfirm({
    title: 'Xóa món ăn',
    message: `Bạn có chắc chắn muốn xóa món "${item.name || item.description}"?`,
    confirmLabel: 'Xóa món',
  });
  if (ok) {
    router.delete(`/admin/menu/items/${item.id}`, { preserveScroll: true });
  }
};
</script>

<template>
  <Head title="Quản lý Thực đơn" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Quản lý Thực đơn</h1>
    </template>

    <!-- Section Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
      <button
        v-for="sec in sections"
        :key="sec.id"
        @click="activeSectionId = sec.id"
        type="button"
        class="px-3.5 py-2 rounded-md text-xs font-semibold uppercase tracking-wider transition"
        :class="activeSectionId === sec.id
          ? 'bg-gold text-void'
          : 'bg-surface text-ink-soft hover:text-ink'"
      >
        {{ sec.title }}
      </button>
    </div>

    <!-- Active Section -->
    <div v-for="sec in sections" :key="sec.id" v-show="activeSectionId === sec.id" class="space-y-6">
      <div class="bg-surface rounded-lg p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="text-base font-semibold text-gold-bright">{{ sec.title }}</h2>
          <p class="text-xs text-ink-muted mt-0.5">
            Tab: <span class="text-ink-soft">{{ sec.tab_key }}</span>
            <span v-if="sec.badge_price"> · Giá gói: <strong class="text-gold-bright">{{ sec.badge_price }}</strong></span>
            <span v-if="sec.header_note"> · Ghi chú: <span class="text-ink-soft">{{ sec.header_note }}</span></span>
          </p>
        </div>
        <div class="flex items-center gap-2">
          <button
            @click="openEditSection(sec)"
            type="button"
            class="px-3.5 py-1.5 rounded bg-elevated hover:bg-gold/15 text-xs font-medium text-gold-bright transition"
          >
            Sửa thông tin mục
          </button>
          <button
            @click="openAddGroup(sec)"
            type="button"
            class="px-3.5 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold transition"
          >
            + Thêm nhóm món
          </button>
        </div>
      </div>

      <div v-for="group in sec.groups" :key="group.id" class="bg-surface rounded-lg overflow-hidden">
        <div class="px-5 py-3.5 bg-obsidian border-b border-gold/15 flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-3">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-gold-bright">
              {{ group.name || 'Danh sách món' }}
            </h3>
            <button @click="openEditGroup(group)" type="button" class="text-[11px] text-ink-muted hover:text-gold-bright">Sửa nhóm</button>
            <button @click="deleteGroup(group)" type="button" class="text-[11px] text-ink-muted hover:text-crimson-bright">Xóa nhóm</button>
          </div>
          <button
            @click="openAddItem(group)"
            type="button"
            class="px-3 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold transition"
          >
            + Thêm món
          </button>
        </div>

        <div class="divide-y divide-gold/10">
          <div
            v-for="item in group.items"
            :key="item.id"
            class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
          >
            <div class="min-w-0 flex-1">
              <div class="flex items-center gap-2.5">
                <span class="font-medium text-ink" :class="{ 'line-through opacity-50': !item.is_available }">
                  {{ item.name || '(Chỉ có mô tả)' }}
                </span>
                <span v-if="item.price" class="text-sm font-semibold text-gold-bright">{{ item.price }}</span>
                <span v-if="!item.is_available" class="text-[11px] px-2 py-0.5 rounded bg-void text-ink-muted border border-gold/10">Đã ẩn</span>
              </div>
              <p v-if="item.description" class="text-xs text-ink-muted mt-0.5">{{ item.description }}</p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
              <button
                @click="toggleAvailable(item)"
                type="button"
                class="px-2.5 py-1 rounded text-xs border transition"
                :class="item.is_available
                  ? 'border-gold/35 text-gold-bright hover:bg-gold/10'
                  : 'border-gold/10 text-ink-muted hover:bg-elevated'"
              >
                {{ item.is_available ? 'Đang bán' : 'Đang ẩn' }}
              </button>
              <button
                @click="openEditItem(item)"
                type="button"
                class="px-2.5 py-1 rounded text-xs bg-elevated hover:bg-gold/15 text-ink-soft hover:text-ink transition"
              >
                Sửa
              </button>
              <button
                @click="deleteItem(item)"
                type="button"
                class="px-2.5 py-1 rounded text-xs text-ink-muted hover:text-crimson-bright transition"
              >
                Xóa
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Edit Section -->
    <div v-if="editingSection" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" @click.self="editingSection = null">
      <div class="bg-surface rounded-lg w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">Chỉnh sửa mục thực đơn</h3>
          <button type="button" @click="editingSection = null" class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>

        <form @submit.prevent="submitSection" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề mục</label>
            <input v-model="sectionForm.title" required type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Giá gói (VD: 495,-)</label>
              <input v-model="sectionForm.badge_price" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Ghi chú (VD: Glas / Flaske)</label>
              <input v-model="sectionForm.header_note" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>

          <div v-if="sectionForm.extra_data?.wine_pairing" class="p-3.5 rounded bg-void space-y-3">
            <div class="text-xs font-semibold uppercase tracking-wider text-gold-bright">Wine Menu Pairing</div>
            <div v-for="(opt, idx) in sectionForm.extra_data.wine_pairing.options" :key="idx" class="grid grid-cols-2 gap-2">
              <input v-model="opt.label" type="text" class="px-2.5 py-1.5 rounded bg-surface border border-gold/20 text-xs text-ink" />
              <input v-model="opt.price" type="text" class="px-2.5 py-1.5 rounded bg-surface border border-gold/20 text-xs text-ink" />
            </div>
          </div>

          <div v-if="editingSection.side_image_path" class="space-y-3 pt-2 border-t border-gold/15">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề ảnh bên cạnh</label>
              <input v-model="sectionForm.side_caption_title" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Mô tả ảnh bên cạnh</label>
              <input v-model="sectionForm.side_caption_text" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Thay ảnh bên cạnh (tùy chọn)</label>
              <input @change="sectionForm.side_image = $event.target.files[0]" type="file" accept="image/*" class="text-xs text-ink-soft" />
            </div>
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button @click="editingSection = null" type="button" class="px-4 py-2 rounded bg-elevated text-ink-soft text-xs">Hủy</button>
            <button type="submit" :disabled="sectionForm.processing" class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ sectionForm.processing ? 'Đang lưu...' : 'Lưu mục' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Add / Edit Group -->
    <div v-if="editingGroup || addingGroupToSectionId" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" @click.self="editingGroup = null; addingGroupToSectionId = null">
      <div class="bg-surface rounded-lg w-full max-w-md overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingGroup ? 'Sửa nhóm món' : 'Thêm nhóm món' }}</h3>
          <button type="button" @click="editingGroup = null; addingGroupToSectionId = null" class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>

        <form @submit.prevent="submitGroup" class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tên nhóm (để trống nếu không cần tiêu đề)</label>
            <input v-model="groupForm.name" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Vị trí cột</label>
              <select v-model="groupForm.column_position" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink">
                <option value="full">Toàn chiều rộng</option>
                <option value="left">Cột trái (Cocktail/Wine)</option>
                <option value="right">Cột phải (Cocktail/Wine)</option>
              </select>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Thứ tự</label>
              <input v-model.number="groupForm.sort_order" type="number" min="0" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button @click="editingGroup = null; addingGroupToSectionId = null" type="button" class="px-4 py-2 rounded bg-elevated text-ink-soft text-xs">Hủy</button>
            <button type="submit" :disabled="groupForm.processing" class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">Lưu nhóm</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Add / Edit Item -->
    <div v-if="editingItem || addingToGroupId" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" @click.self="closeItemModal">
      <div class="bg-surface rounded-lg w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">
            {{ editingItem ? 'Chỉnh sửa món' : 'Thêm món mới' }}
          </h3>
          <button type="button" @click="closeItemModal" class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>

        <form @submit.prevent="submitItem" class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tên món</label>
            <input v-model="itemForm.name" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Giá (VD: 75 kr, 115,-)</label>
              <input v-model="itemForm.price" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Thứ tự</label>
              <input v-model.number="itemForm.sort_order" type="number" min="0" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright" />
            </div>
          </div>

          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Mô tả</label>
            <textarea v-model="itemForm.description" rows="3" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink focus:outline-none focus:border-gold-bright"></textarea>
          </div>

          <label class="flex items-center gap-2 text-sm text-ink-soft">
            <input v-model="itemForm.is_available" type="checkbox" class="accent-gold" />
            Hiển thị trên website
          </label>

          <div class="flex justify-end gap-2 pt-2">
            <button @click="closeItemModal" type="button" class="px-4 py-2 rounded bg-elevated text-ink-soft text-xs">Hủy</button>
            <button type="submit" :disabled="itemForm.processing" class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ itemForm.processing ? 'Đang lưu...' : 'Lưu lại' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
