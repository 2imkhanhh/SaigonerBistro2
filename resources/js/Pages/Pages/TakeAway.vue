<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import ImageUploadField from '../../Components/Admin/ImageUploadField.vue';
import { useConfirm } from '../../composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
  blocks: Object,
});

const b = props.blocks || {};

const form = useForm({
  _method: 'put',
  blocks: {
    seo: {
      title: b.seo?.title ?? '',
      subtitle: b.seo?.subtitle ?? '',
    },
    hero: {
      title: b.hero?.title ?? '',
    },
    steps: {
      title: b.steps?.title ?? '',
      meta: {
        items: b.steps?.meta?.items ? JSON.parse(JSON.stringify(b.steps.meta.items)) : [],
      },
    },
    pickup: {
      title: b.pickup?.title ?? '',
      subtitle: b.pickup?.subtitle ?? '',
    },
  },
  files: {
    hero_image: null,
    pickup_image: null,
  },
});

const submit = () => {
  form.post('/admin/pages/take-away', {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      form.files.hero_image = null;
      form.files.pickup_image = null;
    },
  });
};

// Steps CRUD + Reorder Modal (matching Home.vue Tinh thần Saigoner)
const stepModal = ref(false);
const editingStepIndex = ref(null);
const stepForm = ref({
  num: '',
  title: '',
  desc: '',
});

const renumberSteps = () => {
  const items = form.blocks.steps.meta.items || [];
  items.forEach((item, i) => {
    item.num = String(i + 1).padStart(2, '0');
  });
};

const moveStep = (idx, delta) => {
  const items = form.blocks.steps.meta.items;
  const target = idx + delta;
  if (!items || target < 0 || target >= items.length) return;
  const [moved] = items.splice(idx, 1);
  items.splice(target, 0, moved);
  renumberSteps();
  submit();
};

const openCreateStep = () => {
  editingStepIndex.value = null;
  const nextNum = (form.blocks.steps.meta.items?.length ?? 0) + 1;
  stepForm.value = {
    num: String(nextNum).padStart(2, '0'),
    title: '',
    desc: '',
  };
  stepModal.value = true;
};

const openEditStep = (step, idx) => {
  editingStepIndex.value = idx;
  stepForm.value = {
    num: step.num ?? '',
    title: step.title ?? '',
    desc: step.desc ?? '',
  };
  stepModal.value = true;
};

const submitStep = () => {
  if (!Array.isArray(form.blocks.steps.meta.items)) {
    form.blocks.steps.meta.items = [];
  }
  if (editingStepIndex.value !== null) {
    form.blocks.steps.meta.items[editingStepIndex.value] = { ...stepForm.value };
  } else {
    form.blocks.steps.meta.items.push({ ...stepForm.value });
  }
  renumberSteps();
  stepModal.value = false;
  submit();
};

const deleteStep = async (step, idx) => {
  const ok = await askConfirm({
    title: 'Xóa bước',
    message: `Bạn có chắc chắn muốn xóa bước "${step.title}"?`,
    confirmLabel: 'Xóa',
  });
  if (ok) {
    form.blocks.steps.meta.items.splice(idx, 1);
    renumberSteps();
    submit();
  }
};
</script>

<template>

  <Head title="Quản lý Take Away" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Trang Take Away</h1>
    </template>

    <form @submit.prevent="submit" class="space-y-6">
      <!-- SEO & Banner -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">SEO &amp; Banner đầu trang</h2>
        </div>
        <div class="p-6 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Title</label>
              <input v-model="form.blocks.seo.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề Banner</label>
              <input v-model="form.blocks.hero.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Description</label>
            <textarea v-model="form.blocks.seo.subtitle" rows="2"
              class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
          </div>
          <ImageUploadField label="Ảnh nền Banner" :preview-url="b.hero?.image_url" :file="form.files.hero_image"
            @update:file="form.files.hero_image = $event" />
        </div>
      </section>

      <!-- Steps CRUD Ledger -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between gap-4">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Quy trình các bước</h2>
          <button type="button" @click="openCreateStep"
            class="px-3.5 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold shrink-0">
            + Thêm bước
          </button>
        </div>
        <div class="p-6 space-y-5">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề khối</label>
            <input v-model="form.blocks.steps.title" type="text"
              class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>

          <div v-if="!form.blocks.steps.meta.items?.length"
            class="text-sm text-ink-muted py-4 text-center bg-obsidian rounded-md">
            Chưa có bước nào. Bấm "+ Thêm bước" để tạo mới.
          </div>

          <div v-else class="divide-y divide-gold/10 bg-obsidian rounded-md">
            <div v-for="(step, idx) in form.blocks.steps.meta.items" :key="idx"
              class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div class="flex items-start gap-4 min-w-0 flex-1">
                <span class="text-sm font-semibold text-gold-bright shrink-0 pt-0.5">{{ step.num }}</span>
                <div class="min-w-0">
                  <h3 class="text-sm font-medium text-ink">{{ step.title }}</h3>
                  <p class="text-xs text-ink-muted mt-1 leading-relaxed">{{ step.desc }}</p>
                </div>
              </div>
              <div class="flex items-center gap-2 shrink-0 text-xs">
                <button type="button" @click="moveStep(idx, -1)" :disabled="idx === 0" title="Di chuyển lên"
                  class="w-7 h-7 rounded bg-surface text-ink-soft hover:text-gold-bright disabled:opacity-25 disabled:cursor-not-allowed inline-flex items-center justify-center transition">
                  &uarr;
                </button>
                <button type="button" @click="moveStep(idx, 1)"
                  :disabled="idx === form.blocks.steps.meta.items.length - 1" title="Di chuyển xuống"
                  class="w-7 h-7 rounded bg-surface text-ink-soft hover:text-gold-bright disabled:opacity-25 disabled:cursor-not-allowed inline-flex items-center justify-center transition">
                  &darr;
                </button>
                <button type="button" @click="openEditStep(step, idx)"
                  class="text-gold-bright hover:underline ml-2">Sửa</button>
                <button type="button" @click="deleteStep(step, idx)"
                  class="text-ink-muted hover:text-crimson-bright ml-1">Xóa</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Pickup -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Khối Giờ lấy đồ</h2>
          <Link href="/admin/opening-hours" class="text-xs text-gold-bright hover:underline">Sửa bảng giờ mở cửa &rarr;
          </Link>
        </div>
        <div class="p-6 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề khối</label>
              <input v-model="form.blocks.pickup.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Dòng giới thiệu số điện
                thoại</label>
              <input v-model="form.blocks.pickup.subtitle" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
          </div>
          <ImageUploadField label="Ảnh minh họa món Take Away" :preview-url="b.pickup?.image_url"
            :file="form.files.pickup_image" @update:file="form.files.pickup_image = $event" />
        </div>
        <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex justify-end">
          <button type="submit" :disabled="form.processing"
            class="px-5 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
            {{ form.processing ? 'Đang lưu...' : 'Lưu toàn bộ trang Take Away' }}
          </button>
        </div>
      </section>
    </form>

    <!-- Step Modal -->
    <div v-if="stepModal" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4"
      @click.self="stepModal = false">
      <div class="bg-surface rounded-lg w-full max-w-md overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">
            {{ editingStepIndex !== null ? 'Sửa bước quy trình' : 'Thêm bước mới' }}
          </h3>
          <button type="button" @click="stepModal = false"
            class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>
        <form @submit.prevent="submitStep" class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề bước</label>
            <input v-model="stepForm.title" required type="text"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Mô tả</label>
            <textarea v-model="stepForm.desc" required rows="3"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button @click="stepModal = false" type="button"
              class="px-4 py-2 rounded bg-elevated text-xs text-ink-soft">Hủy</button>
            <button type="submit" :disabled="form.processing"
              class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase">Lưu</button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
