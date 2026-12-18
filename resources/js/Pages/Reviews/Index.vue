<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { useConfirm } from '../../composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
  reviews: Array,
});

const modalOpen = ref(false);
const editingReview = ref(null);

const form = useForm({
  author_name: '',
  avatar_initials: '',
  source: 'Dinnerbooking',
  rating: 5,
  content: '',
  sort_order: 1,
  is_active: true,
});

const openCreate = () => {
  editingReview.value = null;
  form.reset();
  form.source = 'Dinnerbooking';
  form.rating = 5;
  form.sort_order = props.reviews.length + 1;
  form.is_active = true;
  modalOpen.value = true;
};

const openEdit = (r) => {
  editingReview.value = r;
  form.author_name = r.author_name;
  form.avatar_initials = r.avatar_initials;
  form.source = r.source;
  form.rating = r.rating;
  form.content = r.content;
  form.sort_order = r.sort_order;
  form.is_active = !!r.is_active;
  modalOpen.value = true;
};

const submit = () => {
  if (editingReview.value) {
    form.put(`/admin/reviews/${editingReview.value.id}`, {
      preserveScroll: true,
      onSuccess: () => { modalOpen.value = false; },
    });
  } else {
    form.post('/admin/reviews', {
      preserveScroll: true,
      onSuccess: () => { modalOpen.value = false; },
    });
  }
};

const toggleActive = (r) => {
  router.put(`/admin/reviews/${r.id}`, { ...r, is_active: !r.is_active }, { preserveScroll: true });
};

const remove = async (r) => {
  const ok = await askConfirm({
    title: 'Xóa đánh giá',
    message: `Bạn có chắc chắn muốn xóa đánh giá của "${r.author_name}"?`,
    confirmLabel: 'Xóa đánh giá',
  });
  if (ok) {
    router.delete(`/admin/reviews/${r.id}`, { preserveScroll: true });
  }
};
</script>

<template>
  <Head title="Đánh giá khách hàng" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Đánh giá khách hàng</h1>
    </template>

    <div class="mb-6 flex items-center justify-between gap-4">
      <p class="text-sm text-ink-muted">Hiển thị trong carousel ở Trang chủ.</p>
      <button @click="openCreate" type="button" class="px-4 py-2 rounded-md bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider transition">
        + Thêm đánh giá
      </button>
    </div>

    <div class="space-y-3">
      <div v-for="r in reviews" :key="r.id" class="bg-surface rounded-lg p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-2">
            <span class="font-semibold text-gold-bright">{{ r.author_name }}</span>
            <span class="text-xs text-ink-muted">· {{ r.source }} · {{ r.rating }}★</span>
          </div>
          <p class="text-sm text-ink-soft mt-1.5">{{ r.content }}</p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
          <button @click="toggleActive(r)" type="button" class="text-xs px-2.5 py-1 rounded border transition" :class="r.is_active ? 'border-gold/35 text-gold-bright' : 'border-gold/10 text-ink-muted'">
            {{ r.is_active ? 'Đang bật' : 'Đang ẩn' }}
          </button>
          <button @click="openEdit(r)" type="button" class="text-xs text-ink-soft hover:text-gold-bright transition">Sửa</button>
          <button @click="remove(r)" type="button" class="text-xs text-ink-muted hover:text-crimson-bright transition">Xóa</button>
        </div>
      </div>
    </div>

    <!-- Modal Create / Edit Review -->
    <div v-if="modalOpen" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" @click.self="modalOpen = false">
      <div class="bg-surface rounded-lg w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingReview ? 'Chỉnh sửa đánh giá' : 'Thêm đánh giá mới' }}</h3>
          <button type="button" @click="modalOpen = false" class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>

        <form @submit.prevent="submit" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tên khách</label>
              <input v-model="form.author_name" required type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Chữ viết tắt Avatar</label>
              <input v-model="form.avatar_initials" required maxlength="10" type="text" placeholder="M" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>

          <div class="grid grid-cols-3 gap-3">
            <div class="col-span-2">
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Nguồn (VD: Dinnerbooking)</label>
              <input v-model="form.source" required type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Số sao (1-5)</label>
              <input v-model.number="form.rating" type="number" min="1" max="5" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>

          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Nội dung đánh giá</label>
            <textarea v-model="form.content" required rows="3" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button @click="modalOpen = false" type="button" class="px-4 py-2 rounded bg-elevated text-ink-soft text-xs">Hủy</button>
            <button type="submit" :disabled="form.processing" class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ form.processing ? 'Đang lưu...' : 'Lưu đánh giá' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
