<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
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
        sections: b.press_article?.meta?.sections
          ? JSON.parse(JSON.stringify(b.press_article.meta.sections))
          : [],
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

// Visual Article Block Helpers (no raw HTML needed)
const addArticleSection = (type = 'paragraph') => {
  if (!Array.isArray(form.blocks.press_article.meta.sections)) {
    form.blocks.press_article.meta.sections = [];
  }
  form.blocks.press_article.meta.sections.push({ type, text: '' });
};

const moveArticleSection = (idx, delta) => {
  const list = form.blocks.press_article.meta.sections;
  const target = idx + delta;
  if (!list || target < 0 || target >= list.length) return;
  const [moved] = list.splice(idx, 1);
  list.splice(target, 0, moved);
};

const removeArticleSection = async (idx) => {
  const ok = await askConfirm({
    title: 'Xóa đoạn bài viết',
    message: 'Bạn có chắc chắn muốn xóa đoạn nội dung này?',
    confirmLabel: 'Xóa',
  });
  if (ok) {
    form.blocks.press_article.meta.sections.splice(idx, 1);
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
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Mô tả dưới Banner</label>
              <textarea v-model="form.blocks.hero.subtitle" rows="2"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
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

        <!-- 2. Press Article -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Bài báo</h2>
          </div>
          <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề mục</label>
                <input v-model="form.blocks.press_article.title" type="text"
                  class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tác giả</label>
                <input v-model="form.blocks.press_article.meta.author" type="text"
                  class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Email tác giả</label>
                <input v-model="form.blocks.press_article.meta.author_email" type="text"
                  class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
            </div>
            <div class="space-y-3">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="block text-xs uppercase tracking-wider text-ink-soft">Nội dung bài viết</label>
                <div class="flex flex-wrap gap-2 text-xs">
                  <button type="button" @click="addArticleSection('paragraph')"
                    class="px-2.5 py-1 rounded bg-elevated hover:bg-gold/15 text-gold-bright transition">
                    + Đoạn văn
                  </button>
                  <button type="button" @click="addArticleSection('heading')"
                    class="px-2.5 py-1 rounded bg-elevated hover:bg-gold/15 text-gold-bright transition">
                    + Tiêu đề phụ
                  </button>
                  <button type="button" @click="addArticleSection('quote')"
                    class="px-2.5 py-1 rounded bg-elevated hover:bg-gold/15 text-gold-bright transition">
                    + Trích dẫn
                  </button>
                  <button type="button" @click="addArticleSection('highlight')"
                    class="px-2.5 py-1 rounded bg-elevated hover:bg-gold/15 text-gold-bright transition">
                    + Câu nhấn mạnh
                  </button>
                </div>
              </div>

              <div v-if="!form.blocks.press_article.meta.sections?.length"
                class="text-sm text-ink-muted py-6 text-center bg-obsidian rounded-md">
                Chưa có đoạn nội dung nào. Bấm các nút "+ Đoạn văn", "+ Tiêu đề phụ"... ở trên để thêm mới.
              </div>

              <div v-else class="space-y-3">
                <div v-for="(sec, idx) in form.blocks.press_article.meta.sections" :key="idx"
                  class="p-4 rounded-md bg-obsidian space-y-2.5">
                  <div class="flex flex-wrap items-center justify-between gap-2">
                    <select v-model="sec.type" class="px-2.5 py-1 rounded bg-void text-xs font-medium text-gold-bright">
                      <option value="paragraph">Đoạn văn thường</option>
                      <option value="heading">Tiêu đề phụ</option>
                      <option value="quote">Trích dẫn nổi bật</option>
                      <option value="highlight">Câu nhấn mạnh (màu vàng)</option>
                    </select>

                    <div class="flex items-center gap-2 text-xs">
                      <button type="button" @click="moveArticleSection(idx, -1)" :disabled="idx === 0"
                        title="Di chuyển lên"
                        class="w-7 h-7 rounded bg-surface text-ink-soft hover:text-gold-bright disabled:opacity-25 disabled:cursor-not-allowed inline-flex items-center justify-center transition">
                        &uarr;
                      </button>
                      <button type="button" @click="moveArticleSection(idx, 1)"
                        :disabled="idx === form.blocks.press_article.meta.sections.length - 1" title="Di chuyển xuống"
                        class="w-7 h-7 rounded bg-surface text-ink-soft hover:text-gold-bright disabled:opacity-25 disabled:cursor-not-allowed inline-flex items-center justify-center transition">
                        &darr;
                      </button>
                      <button type="button" @click="removeArticleSection(idx)"
                        class="text-ink-muted hover:text-crimson-bright ml-1">
                        Xóa
                      </button>
                    </div>
                  </div>

                  <input v-if="sec.type === 'heading' || sec.type === 'highlight'" v-model="sec.text" type="text"
                    :placeholder="sec.type === 'heading' ? 'Nhập tiêu đề phụ...' : 'Nhập câu hỏi / câu nhấn mạnh...'"
                    class="w-full px-3 py-2 rounded bg-void text-sm text-ink"
                    :class="sec.type === 'highlight' ? 'text-gold-bright font-medium' : 'font-semibold'" />
                  <textarea v-else v-model="sec.text" rows="2"
                    :placeholder="sec.type === 'quote' ? 'Nhập nội dung trích dẫn...' : 'Nhập đoạn văn bản...'"
                    class="w-full px-3 py-2 rounded bg-void text-sm text-ink leading-relaxed"
                    :class="{ 'italic border-l-2 border-crimson': sec.type === 'quote' }"></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex justify-end">
            <button type="submit" :disabled="form.processing"
              class="px-5 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ form.processing ? 'Đang lưu...' : 'Lưu toàn bộ trang Kontakt' }}
            </button>
          </div>
        </section>
      </form>

      <!-- 3. Press Photos -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <div>
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Ảnh bài báo</h2>
          </div>
          <button @click="openCreatePhoto" type="button"
            class="px-3.5 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold">
            + Thêm ảnh
          </button>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          <div v-for="photo in pressPhotos" :key="photo.id" class="bg-obsidian rounded-lg overflow-hidden">
            <div class="aspect-[3/4] bg-void">
              <img :src="photo.image_url" :alt="photo.title" class="w-full h-full object-cover object-top" />
            </div>
            <div class="p-4 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <div class="text-sm font-medium text-ink truncate">{{ photo.title }}</div>
                <div class="text-xs text-ink-muted truncate">{{ photo.caption }}</div>
              </div>
              <div class="flex gap-2 shrink-0">
                <button @click="openEditPhoto(photo)" type="button"
                  class="text-xs text-gold-bright hover:underline">Sửa</button>
                <button @click="deletePhoto(photo)" type="button"
                  class="text-xs text-ink-muted hover:text-crimson-bright">Xóa</button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- Modal Press Photo -->
    <div v-if="photoModalOpen" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4"
      @click.self="photoModalOpen = false">
      <div class="bg-surface rounded-lg w-full max-w-md overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingPhoto ? 'Sửa ảnh' : 'Thêm ảnh mới' }}</h3>
          <button type="button" @click="photoModalOpen = false"
            class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>
        <form @submit.prevent="submitPhoto" class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề</label>
            <input v-model="photoForm.title" type="text"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Caption (Lightbox)</label>
            <input v-model="photoForm.caption" type="text"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">
              {{ editingPhoto ? 'Thay ảnh mới (tùy chọn)' : 'Chọn ảnh' }}
            </label>
            <input @change="photoForm.image = $event.target.files[0]" type="file" accept="image/*"
              :required="!editingPhoto" class="text-xs text-ink-soft" />
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button @click="photoModalOpen = false" type="button"
              class="px-4 py-2 rounded bg-elevated text-xs text-ink-soft">Hủy</button>
            <button type="submit" :disabled="photoForm.processing"
              class="px-4 py-2 rounded bg-gold text-void text-xs font-semibold uppercase">Lưu</button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
