<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import ImageUploadField from '../../Components/Admin/ImageUploadField.vue';
import { useConfirm } from '../../composables/useConfirm';

const { askConfirm } = useConfirm();

const props = defineProps({
  blocks: Object,
  galleryItems: Array,
  reviews: Array,
});

const b = props.blocks || {};
const spotlightRaw = b.hero?.meta?.spotlight_image || 'assets/images/dishes/grilled-scallop.jpg';
const spotlightPreview = spotlightRaw.startsWith('assets/') ? `/${spotlightRaw}` : `/storage/${spotlightRaw}`;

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
      meta: {
        spotlight_items: b.hero?.meta?.spotlight_items ? JSON.parse(JSON.stringify(b.hero.meta.spotlight_items)) : [],
      },
    },
    om_os: {
      title: b.om_os?.title ?? '',
      body: b.om_os?.body ?? '',
    },
    chef_quote: {
      title: b.chef_quote?.title ?? '',
      body: b.chef_quote?.body ?? '',
    },
    saigoner_values: {
      title: b.saigoner_values?.title ?? '',
      meta: {
        items: b.saigoner_values?.meta?.items ? JSON.parse(JSON.stringify(b.saigoner_values.meta.items)) : [],
      },
    },
    gallery_header: {
      title: b.gallery_header?.title ?? '',
      subtitle: b.gallery_header?.subtitle ?? '',
    },
    cta_finale: {
      title: b.cta_finale?.title ?? '',
    },
  },
  files: {
    hero_image: null,
    hero_spotlight_image: null,
    om_os_image: null,
    chef_quote_image: null,
    cta_finale_image: null,
  },
});

const submitPage = () => {
  form.post('/admin/pages/home', {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      form.files.hero_image = null;
      form.files.hero_spotlight_image = null;
      form.files.om_os_image = null;
      form.files.chef_quote_image = null;
      form.files.cta_finale_image = null;
    },
  });
};

// Gallery Modal
const galleryModal = ref(false);
const editingGallery = ref(null);
const galleryForm = useForm({
  _method: 'post',
  placement: 'home_bento',
  title: '',
  caption: '',
  card_size: 'portrait',
  sort_order: 1,
  is_active: true,
  image: null,
});

const openCreateGallery = () => {
  editingGallery.value = null;
  galleryForm.reset();
  galleryForm._method = 'post';
  galleryForm.placement = 'home_bento';
  galleryForm.card_size = 'portrait';
  galleryForm.sort_order = (props.galleryItems?.length ?? 0) + 1;
  galleryForm.is_active = true;
  galleryModal.value = true;
};

const openEditGallery = (item) => {
  editingGallery.value = item;
  galleryForm._method = 'put';
  galleryForm.placement = 'home_bento';
  galleryForm.title = item.title ?? '';
  galleryForm.caption = item.caption ?? '';
  galleryForm.card_size = item.card_size ?? 'portrait';
  galleryForm.sort_order = item.sort_order ?? 1;
  galleryForm.is_active = !!item.is_active;
  galleryForm.image = null;
  galleryModal.value = true;
};

const submitGallery = () => {
  const url = editingGallery.value ? `/admin/gallery/${editingGallery.value.id}` : '/admin/gallery';
  galleryForm.post(url, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => { galleryModal.value = false; },
  });
};

const deleteGallery = async (item) => {
  const ok = await askConfirm({
    title: 'Xóa ảnh Bento',
    message: `Xóa ảnh "${item.title || 'này'}" khỏi Trang chủ?`,
    confirmLabel: 'Xóa ảnh',
  });
  if (ok) {
    router.delete(`/admin/gallery/${item.id}`, { preserveScroll: true });
  }
};

// Review Modal
const reviewModal = ref(false);
const editingReview = ref(null);
const reviewForm = useForm({
  author_name: '',
  avatar_initials: '',
  source: 'Dinnerbooking',
  rating: 5,
  content: '',
  sort_order: 1,
  is_active: true,
});

const openCreateReview = () => {
  editingReview.value = null;
  reviewForm.reset();
  reviewForm.source = 'Dinnerbooking';
  reviewForm.rating = 5;
  reviewForm.sort_order = (props.reviews?.length ?? 0) + 1;
  reviewForm.is_active = true;
  reviewModal.value = true;
};

const openEditReview = (r) => {
  editingReview.value = r;
  reviewForm.author_name = r.author_name;
  reviewForm.avatar_initials = r.avatar_initials;
  reviewForm.source = r.source;
  reviewForm.rating = r.rating;
  reviewForm.content = r.content;
  reviewForm.sort_order = r.sort_order;
  reviewForm.is_active = !!r.is_active;
  reviewModal.value = true;
};

const submitReview = () => {
  if (editingReview.value) {
    reviewForm.put(`/admin/reviews/${editingReview.value.id}`, {
      preserveScroll: true,
      onSuccess: () => { reviewModal.value = false; },
    });
  } else {
    reviewForm.post('/admin/reviews', {
      preserveScroll: true,
      onSuccess: () => { reviewModal.value = false; },
    });
  }
};

const deleteReview = async (r) => {
  const ok = await askConfirm({
    title: 'Xóa đánh giá',
    message: `Xóa đánh giá của "${r.author_name}"?`,
    confirmLabel: 'Xóa',
  });
  if (ok) {
    router.delete(`/admin/reviews/${r.id}`, { preserveScroll: true });
  }
};

// Saigoner Values CRUD Modal
const valueModal = ref(false);
const editingValueIndex = ref(null);
const valueForm = ref({
  num: '',
  title: '',
  desc: '',
});

const openCreateValue = () => {
  editingValueIndex.value = null;
  const nextNum = (form.blocks.saigoner_values.meta.items?.length ?? 0) + 1;
  valueForm.value = {
    num: String(nextNum).padStart(2, '0'),
    title: '',
    desc: '',
  };
  valueModal.value = true;
};

const openEditValue = (val, idx) => {
  editingValueIndex.value = idx;
  valueForm.value = {
    num: val.num ?? '',
    title: val.title ?? '',
    desc: val.desc ?? '',
  };
  valueModal.value = true;
};

const renumberValues = () => {
  const items = form.blocks.saigoner_values.meta.items || [];
  items.forEach((item, i) => {
    item.num = String(i + 1).padStart(2, '0');
  });
};

const moveValue = (idx, delta) => {
  const items = form.blocks.saigoner_values.meta.items;
  const target = idx + delta;
  if (!items || target < 0 || target >= items.length) return;
  const [moved] = items.splice(idx, 1);
  items.splice(target, 0, moved);
  renumberValues();
  submitPage();
};

const submitValue = () => {
  if (!Array.isArray(form.blocks.saigoner_values.meta.items)) {
    form.blocks.saigoner_values.meta.items = [];
  }
  if (editingValueIndex.value !== null) {
    form.blocks.saigoner_values.meta.items[editingValueIndex.value] = { ...valueForm.value };
  } else {
    form.blocks.saigoner_values.meta.items.push({ ...valueForm.value });
  }
  renumberValues();
  valueModal.value = false;
  submitPage();
};

const deleteValue = async (val, idx) => {
  const ok = await askConfirm({
    title: 'Xóa giá trị',
    message: `Bạn có chắc chắn muốn xóa mục "${val.title}"?`,
    confirmLabel: 'Xóa',
  });
  if (ok) {
    form.blocks.saigoner_values.meta.items.splice(idx, 1);
    renumberValues();
    submitPage();
  }
};
</script>

<template>

  <Head title="Quản lý Trang chủ" />
  <AdminLayout>
    <template #header>
      <h1 class="text-lg sm:text-xl font-medium text-ink">Trang chủ </h1>
    </template>

    <div class="space-y-8">
      <form @submit.prevent="submitPage" class="space-y-6">
        <!-- 1. SEO -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">SEO Trang chủ</h2>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Title</label>
              <input v-model="form.blocks.seo.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Meta Description</label>
              <textarea v-model="form.blocks.seo.subtitle" rows="2"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
            </div>
          </div>
        </section>

        <!-- 2. Hero & Spotlight -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Banner đầu trang &amp; Thẻ Menu
              nổi
              bật</h2>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề Banner</label>
              <input v-model="form.blocks.hero.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Mô tả dưới Banner</label>
              <textarea v-model="form.blocks.hero.subtitle" rows="3"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <ImageUploadField label="Ảnh nền Banner" :preview-url="b.hero?.image_url" :file="form.files.hero_image"
                @update:file="form.files.hero_image = $event" />
              <ImageUploadField label="Ảnh món thẻ Spotlight" :preview-url="spotlightPreview"
                :file="form.files.hero_spotlight_image" @update:file="form.files.hero_spotlight_image = $event" />
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
              <div v-for="(spot, idx) in form.blocks.hero.meta.spotlight_items" :key="idx"
                class="p-3.5 rounded bg-obsidian grid grid-cols-2 gap-2">
                <div>
                  <label class="block text-[11px] text-ink-muted mb-1">Gói {{ idx + 1 }}</label>
                  <input v-model="spot.name" type="text"
                    class="w-full px-2.5 py-1.5 rounded bg-void border border-gold/20 text-sm text-ink" />
                </div>
                <div>
                  <label class="block text-[11px] text-ink-muted mb-1">Giá {{ idx + 1 }}</label>
                  <input v-model="spot.price" type="text"
                    class="w-full px-2.5 py-1.5 rounded bg-void border border-gold/20 text-sm text-gold-bright" />
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 3. Om Os -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Giới thiệu câu chuyện (Om Os)
            </h2>
          </div>
          <div class="p-6 space-y-4">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề</label>
              <input v-model="form.blocks.om_os.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Nội dung bài viết (xuống dòng
                để
                tách đoạn)</label>
              <textarea v-model="form.blocks.om_os.body" rows="7"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
            </div>
            <ImageUploadField label="Ảnh không gian quán (Om Os)" :preview-url="b.om_os?.image_url"
              :file="form.files.om_os_image" @update:file="form.files.om_os_image = $event" />
          </div>
        </section>

        <!-- 4. Chef Quote -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Trích dẫn Bếp trưởng</h2>
          </div>
          <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tên &amp; Chức danh</label>
                <input v-model="form.blocks.chef_quote.title" type="text"
                  class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Câu trích dẫn</label>
                <input v-model="form.blocks.chef_quote.body" type="text"
                  class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
            </div>
            <ImageUploadField label="Ảnh Bếp trưởng" :preview-url="b.chef_quote?.image_url"
              :file="form.files.chef_quote_image" @update:file="form.files.chef_quote_image = $event" />
          </div>
        </section>

        <!-- Saigoner Spirit / Core Values -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between gap-4">
            <div>
              <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Tinh thần Saigoner (Bản sắc
                &amp;
                Giá trị cốt lõi)</h2>
            </div>
            <button type="button" @click="openCreateValue"
              class="px-3.5 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold shrink-0">
              + Thêm mục
            </button>
          </div>
          <div class="p-6 space-y-5">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề khối</label>
              <input v-model="form.blocks.saigoner_values.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>

            <div v-if="!form.blocks.saigoner_values.meta.items?.length"
              class="text-sm text-ink-muted py-4 text-center bg-obsidian rounded-md">
              Chưa có mục nào. Bấm "+ Thêm mục" để tạo mới.
            </div>

            <div v-else class="divide-y divide-gold/10 bg-obsidian rounded-md">
              <div v-for="(val, idx) in form.blocks.saigoner_values.meta.items" :key="idx"
                class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4 min-w-0 flex-1">
                  <span class="text-sm font-semibold text-gold-bright shrink-0 pt-0.5">{{ val.num }}</span>
                  <div class="min-w-0">
                    <h3 class="text-sm font-medium text-ink">{{ val.title }}</h3>
                    <p class="text-xs text-ink-muted mt-1 leading-relaxed">{{ val.desc }}</p>
                  </div>
                </div>
                <div class="flex items-center gap-2 shrink-0 text-xs">
                  <button type="button" @click="moveValue(idx, -1)" :disabled="idx === 0" title="Di chuyển lên"
                    class="w-7 h-7 rounded bg-surface text-ink-soft hover:text-gold-bright disabled:opacity-25 disabled:cursor-not-allowed inline-flex items-center justify-center transition">
                    &uarr;
                  </button>
                  <button type="button" @click="moveValue(idx, 1)"
                    :disabled="idx === form.blocks.saigoner_values.meta.items.length - 1" title="Di chuyển xuống"
                    class="w-7 h-7 rounded bg-surface text-ink-soft hover:text-gold-bright disabled:opacity-25 disabled:cursor-not-allowed inline-flex items-center justify-center transition">
                    &darr;
                  </button>
                  <button type="button" @click="openEditValue(val, idx)"
                    class="text-gold-bright hover:underline ml-2">Sửa</button>
                  <button type="button" @click="deleteValue(val, idx)"
                    class="text-ink-muted hover:text-crimson-bright ml-1">Xóa</button>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 6. Section Headings & CTA Finale -->
        <section class="bg-surface rounded-lg overflow-hidden">
          <div class="px-6 py-4 bg-obsidian border-b border-gold/15">
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Tiêu đề Gallery / Đánh giá
              &amp;
              Banner CTA cuối trang</h2>
          </div>
          <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề khối Gallery</label>
                <input v-model="form.blocks.gallery_header.title" type="text"
                  class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
              <div>
                <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề khối Đánh giá</label>
                <input v-model="form.blocks.gallery_header.subtitle" type="text"
                  class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
              </div>
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Tiêu đề Banner đặt bàn cuối
                trang</label>
              <input v-model="form.blocks.cta_finale.title" type="text"
                class="w-full px-3.5 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <ImageUploadField label="Ảnh nền Banner cuối trang" :preview-url="b.cta_finale?.image_url"
              :file="form.files.cta_finale_image" @update:file="form.files.cta_finale_image = $event" />
          </div>
          <div class="px-6 py-4 bg-obsidian border-t border-gold/15 flex justify-end">
            <button type="submit" :disabled="form.processing"
              class="px-5 py-2.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase tracking-wider">
              {{ form.processing ? 'Đang lưu...' : 'Lưu nội dung Trang chủ' }}
            </button>
          </div>
        </section>
      </form>

      <!-- 7. Home Bento Gallery -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <div>
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Thư viện ảnh
            </h2>
          </div>
          <button @click="openCreateGallery" type="button"
            class="px-3.5 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold">
            + Thêm ảnh
          </button>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="item in galleryItems" :key="item.id" class="bg-obsidian rounded-lg overflow-hidden">
            <div class="h-36 bg-void">
              <img :src="item.image_url" :alt="item.title" class="w-full h-full object-cover" />
            </div>
            <div class="p-3.5 flex items-center justify-between gap-2">
              <div class="min-w-0">
                <div class="text-sm font-medium text-ink truncate">{{ item.title }}</div>
                <div class="text-[11px] text-ink-muted">{{ item.card_size === 'feature' ? 'Ô lớn' : 'Ô thường' }}</div>
              </div>
              <div class="flex gap-2 shrink-0 text-xs">
                <button @click="openEditGallery(item)" type="button"
                  class="text-gold-bright hover:underline">Sửa</button>
                <button @click="deleteGallery(item)" type="button"
                  class="text-ink-muted hover:text-crimson-bright">Xóa</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 8. Reviews Carousel -->
      <section class="bg-surface rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <div>
            <h2 class="text-sm font-medium uppercase tracking-wider text-gold-bright">Đánh giá khách hàng
            </h2>
          </div>
          <button @click="openCreateReview" type="button"
            class="px-3.5 py-1.5 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold">
            + Thêm đánh giá
          </button>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
          <div v-for="r in reviews" :key="r.id" class="bg-obsidian rounded-lg p-5 flex flex-col justify-between gap-4"
            :class="{ 'opacity-55': !r.is_active }">
            <div class="space-y-3">
              <div class="flex items-center gap-1 text-gold-bright">
                <svg v-for="s in r.rating" :key="s" class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                </svg>
              </div>

              <p class="text-sm text-ink-soft leading-relaxed">{{ r.content }}</p>
            </div>

            <div class="pt-3 border-t border-gold/10 flex items-center justify-between gap-3">
              <div class="flex items-center gap-3 min-w-0">
                <div
                  class="w-9 h-9 rounded-full bg-crimson/25 text-gold-bright text-xs font-semibold inline-flex items-center justify-center shrink-0">
                  {{ r.avatar_initials }}
                </div>
                <div class="min-w-0">
                  <div class="text-sm font-medium text-ink truncate">{{ r.author_name }}</div>
                </div>
              </div>

              <div class="flex items-center gap-3 shrink-0 text-xs">
                <button @click="openEditReview(r)" type="button" class="text-gold-bright hover:underline">Sửa</button>
                <button @click="deleteReview(r)" type="button"
                  class="text-ink-muted hover:text-crimson-bright">Xóa</button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- Gallery Modal -->
    <div v-if="galleryModal" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4"
      @click.self="galleryModal = false">
      <div class="bg-surface rounded-lg w-full max-w-md overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingGallery ? 'Sửa ảnh' : 'Thêm ảnh' }}
          </h3>
          <button type="button" @click="galleryModal = false"
            class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>
        <form @submit.prevent="submitGallery" class="p-6 space-y-4">
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề</label>
              <input v-model="galleryForm.title" type="text"
                class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
            </div>
            <div>
              <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Kích thước ô</label>
              <select v-model="galleryForm.card_size"
                class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink">
                <option value="portrait">Ô thường</option>
                <option value="feature">Ô lớn</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Caption</label>
            <input v-model="galleryForm.caption" type="text"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">
              {{ editingGallery ? 'Thay ảnh mới (tùy chọn)' : 'Chọn ảnh' }}
            </label>
            <input @change="galleryForm.image = $event.target.files[0]" type="file" accept="image/*"
              :required="!editingGallery" class="text-xs text-ink-soft" />
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button @click="galleryModal = false" type="button"
              class="px-4 py-2 rounded bg-elevated text-xs text-ink-soft">Hủy</button>
            <button type="submit" :disabled="galleryForm.processing"
              class="px-4 py-2 rounded bg-gold text-void text-xs font-semibold uppercase">Lưu</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Review Modal -->
    <div v-if="reviewModal" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4"
      @click.self="reviewModal = false">
      <div class="bg-surface rounded-lg w-full max-w-md overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingReview ? 'Sửa đánh giá' : 'Thêm đánh giá' }}
          </h3>
          <button type="button" @click="reviewModal = false"
            class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>
        <form @submit.prevent="submitReview" class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tên khách</label>
            <input v-model="reviewForm.author_name" required type="text"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1.5">Số sao ({{ reviewForm.rating }}/5)</label>
            <div class="flex items-center gap-2">
              <button
                v-for="star in 5"
                :key="star"
                type="button"
                @click="reviewForm.rating = star"
                :aria-label="`Chọn ${star} sao`"
                class="p-1 rounded transition-transform hover:scale-110"
                :class="star <= reviewForm.rating ? 'text-gold-bright' : 'text-ink-muted/40 hover:text-gold/60'"
              >
                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M12 2l2.9 6.26L22 9.27l-5 4.87 1.18 6.86L12 17.77 5.82 21 7 14.14 2 9.27l7.1-1.01L12 2z" />
                </svg>
              </button>
            </div>
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Nội dung</label>
            <textarea v-model="reviewForm.content" required rows="3"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button @click="reviewModal = false" type="button"
              class="px-4 py-2 rounded bg-elevated text-xs text-ink-soft">Hủy</button>
            <button type="submit" :disabled="reviewForm.processing"
              class="px-4 py-2 rounded bg-gold text-void text-xs font-semibold uppercase">Lưu</button>
          </div>
        </form>
      </div>
    </div>
    <!-- Saigoner Value Modal -->
    <div v-if="valueModal" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4"
      @click.self="valueModal = false">
      <div class="bg-surface rounded-lg w-full max-w-md overflow-hidden shadow-2xl">
        <div class="px-6 py-4 bg-obsidian border-b border-gold/15 flex items-center justify-between">
          <h3 class="text-base font-semibold text-gold-bright">{{ editingValueIndex !== null ? 'Sửa giá trị Saigoner' :
            'Thêm giá trị Saigoner' }}</h3>
          <button type="button" @click="valueModal = false"
            class="text-ink-muted hover:text-ink text-2xl leading-none">&times;</button>
        </div>
        <form @submit.prevent="submitValue" class="p-6 space-y-4">
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Tiêu đề</label>
            <input v-model="valueForm.title" required type="text"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink" />
          </div>
          <div>
            <label class="block text-xs uppercase tracking-wider text-ink-soft mb-1">Mô tả</label>
            <textarea v-model="valueForm.desc" required rows="3"
              class="w-full px-3 py-2 rounded bg-void border border-gold/20 text-sm text-ink"></textarea>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button @click="valueModal = false" type="button"
              class="px-4 py-2 rounded bg-elevated text-xs text-ink-soft">Hủy</button>
            <button type="submit" :disabled="form.processing"
              class="px-4 py-2 rounded bg-gold hover:bg-gold-bright text-void text-xs font-semibold uppercase">Lưu</button>
          </div>
        </form>
      </div>
    </div>
  </AdminLayout>
</template>
