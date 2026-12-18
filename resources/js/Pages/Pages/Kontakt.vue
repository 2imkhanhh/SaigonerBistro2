<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import ImageUploadField from '../../Components/Admin/ImageUploadField.vue';
import { useConfirm } from '../../composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
  blocks: Object,
  pressPhotos: Array,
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
      subtitle: b.hero?.subtitle ?? '',
    },
    press_article: {
      title: b.press_article?.title ?? '',
      body: b.press_article?.body ?? '',
      meta: {
        author: b.press_article?.meta?.author ?? '',
        author_email: b.press_article?.meta?.author_email ?? '',
      },
    },
  },
  files: {
    hero_image: null,
  },
});

const submit = () => {
  form.post('/admin/pages/kontakt', {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      form.files.hero_image = null;
    },
  });
};

// Press Photos Modal
const photoModalOpen = ref(false);
const editingPhoto = ref(null);
const photoForm = useForm({
  _method: 'post',
  placement: 'press',
  title: '',
  caption: '',
  card_size: 'portrait',
  sort_order: 1,
  is_active: true,
  image: null,
});

const openCreatePhoto = () => {
  editingPhoto.value = null;
  photoForm.reset();
  photoForm._method = 'post';
  photoForm.placement = 'press';
  photoForm.sort_order = (props.pressPhotos?.length ?? 0) + 1;
  photoForm.is_active = true;
  photoModalOpen.value = true;
};

const openEditPhoto = (photo) => {
  editingPhoto.value = photo;
  photoForm._method = 'put';
  photoForm.placement = 'press';
  photoForm.title = photo.title ?? '';
  photoForm.caption = photo.caption ?? '';
  photoForm.sort_order = photo.sort_order ?? 1;
  photoForm.is_active = !!photo.is_active;
  photoForm.image = null;
  photoModalOpen.value = true;
};

const submitPhoto = () => {
  const url = editingPhoto.value ? `/admin/gallery/${editingPhoto.value.id}` : '/admin/gallery';
  photoForm.post(url, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => { photoModalOpen.value = false; },
  });
};

const deletePhoto = async (photo) => {
  const ok = await askConfirm({
    title: 'Xóa ảnh báo chí',
    message: `Xóa ảnh "${photo.title || 'này'}" khỏi trang Kontakt?`,
    confirmLabel: 'Xóa ảnh',
  });
  if (ok) {
    router.delete(`/admin/gallery/${photo.id}`, { preserveScroll: true });
  }
};
</script>

<template>
  <Head title="Quản lý Kontakt" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Trang Kontakt</h1>
    </template>

    <div class="space-y-6">
      <form @submit.prevent="submit" class="space-y-6">
        <!-- 1. SEO & Banner -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">1. SEO &amp; Banner đầu trang</h2>
            <div class="flex gap-3 text-xs">
              <Link href="/admin/settings" class="text-gold-bright hover:underline">Sửa địa chỉ &amp; Maps &rarr;</Link>
              <Link href="/admin/opening-hours" class="text-gold-bright hover:underline">Sửa giờ mở cửa &rarr;</Link>
            </div>
          </div>
          <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Title</label>
                <input v-model="form.blocks.seo.title" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề Banner</label>
                <input v-model="form.blocks.hero.title" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Mô tả dưới Banner</label>
              <textarea v-model="form.blocks.hero.subtitle" rows="2" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Description</label>
              <textarea v-model="form.blocks.seo.subtitle" rows="2" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
            </div>
            <ImageUploadField
              label="Ảnh nền Banner"
              :preview-url="b.hero?.image_url"
              :file="form.files.hero_image"
              @update:file="form.files.hero_image = $event"
            />
          </div>
        </section>

        <!-- 2. Press Article -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">2. Bài báo ØsterbroLIV (Læs mere om os)</h2>
          </div>
          <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề mục</label>
                <input v-model="form.blocks.press_article.title" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tác giả</label>
                <input v-model="form.blocks.press_article.meta.author" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Email tác giả</label>
                <input v-model="form.blocks.press_article.meta.author_email" type="text" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Nội dung bài viết (HTML)</label>
              <textarea v-model="form.blocks.press_article.body" rows="12" class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-xs text-ink font-mono"></textarea>
            </div>
          </div>
          <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex justify-end">
            <button type="submit" :disabled="form.processing" class="px-5 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ form.processing ? 'Đang lưu...' : 'Lưu toàn bộ trang Kontakt' }}
            </button>
          </div>
        </section>
      </form>

      <!-- 3. Press Photos -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <div>
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">3. Ảnh bài báo (cột bên phải)</h2>
          </div>
          <button @click="openCreatePhoto" type="button" class="px-3.5 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold">
            + Thêm ảnh
          </button>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div v-for="photo in pressPhotos" :key="photo.id" class="bg-obsidian rounded-lg overflow-hidden">
            <div class="h-44 bg-void">
              <img :src="photo.image_url" :alt="photo.title" class="w-full h-full object-cover" />
            </div>
            <div class="p-4 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <div class="text-sm font-medium text-ink truncate">{{ photo.title }}</div>
                <div class="text-xs text-ink-muted truncate">{{ photo.caption }}</div>
              </div>
              <div class="flex gap-2 shrink-0">
                <button @click="openEditPhoto(photo)" type="button" class="text-xs text-gold-bright hover:underline">Sửa</button>
                <button @click="deletePhoto(photo)" type="button" class="text-xs text-ink-muted hover:text-crimson-bright">Xóa</button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- Modal Press Photo -->
    <div v-if="photoModalOpen" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" @click.self="photoModalOpen = false">
      <div class="bg-surface rounded-lg w-full max-w-md overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingPhoto ? 'Sửa ảnh' : 'Thêm ảnh mới' }}</h3>
          <button type="button" @click="photoModalOpen = false" class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>
        <form @submit.prevent="submitPhoto" class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề</label>
            <input v-model="photoForm.title" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Caption (Lightbox)</label>
            <input v-model="photoForm.caption" type="text" class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">{{ editingPhoto ? 'Thay ảnh mới (tùy chọn)' : 'Chọn ảnh' }}</label>
            <input @change="photoForm.image = $event.target.files[0]" type="file" accept="image/*" :required="!editingPhoto" class="text-xs text-ink-soft" />
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button @click="photoModalOpen = false" type="button" class="px-4 py-2 rounded bg-elevated text-xs text-ink-soft">Hủy</button>
            <button type="submit" :disabled="photoForm.processing" class="px-4 py-2 rounded bg-gold text-void text-xs font-semibold uppercase">Lưu</button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>

